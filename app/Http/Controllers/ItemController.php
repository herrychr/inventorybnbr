<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\ScanLog;
use App\Services\ItemCodeGenerator;
use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category', 'room', 'type', 'condition', 'low_stock']);
        $items = InventoryData::paginateItems($filters, 9);

        return view('items.index', [
            'items' => $items,
            'filters' => $filters,
            'categories' => InventoryData::categories(),
            'rooms' => InventoryData::rooms(),
            'resultCount' => $items->total(),
        ]);
    }

    public function create(): View
    {
        return view('items.create', [
            'item' => [
                'id' => null,
                'item_code' => '',
                'serial_number' => '',
                'name' => '',
                'category_id' => '',
                'room_id' => '',
                'item_type' => 'asset',
                'stock' => 1,
                'min_stock' => 0,
                'unit' => 'Unit',
                'item_condition' => 'baik',
                'purchase_date' => '',
                'price' => 0,
                'useful_life_months' => 0,
                'salvage_value' => 0,
                'depreciation_method' => 'straight_line',
                'notes' => '',
            ],
            'categories' => InventoryData::categories(),
            'rooms' => InventoryData::rooms(),
            'locations' => InventoryData::locations(),
            'isEdit' => false,
        ]);
    }

    public function store(ItemRequest $request, ItemCodeGenerator $generator): RedirectResponse
    {
        $data = $request->validated();
        $category = Category::findOrFail($data['category_id']);

        $item = DB::transaction(function () use ($data, $category, $generator) {
            $data['item_code'] = $generator->generate($category);

            return Item::create($data);
        });

        return redirect()
            ->route('items.show', ['item_code' => $item->item_code])
            ->with('status', 'Barang '.$item->name.' berhasil disimpan.');
    }

    public function edit(string $item_code): View
    {
        $item = InventoryData::item($item_code);
        abort_if($item === null, 404, 'Barang tidak ditemukan.');

        return view('items.edit', [
            'item' => $item,
            'categories' => InventoryData::categories(),
            'rooms' => InventoryData::rooms(),
            'locations' => InventoryData::locations(),
            'isEdit' => true,
        ]);
    }

    public function update(ItemRequest $request, string $item_code): RedirectResponse
    {
        $item = Item::query()
            ->whereRaw('LOWER(item_code) = ?', [mb_strtolower($item_code)])
            ->firstOrFail();

        $item->update($request->validated());

        return redirect()
            ->route('items.show', ['item_code' => $item->item_code])
            ->with('status', 'Data barang '.$item->name.' berhasil diperbarui.');
    }

    public function destroy(string $item_code): RedirectResponse
    {
        $item = Item::query()
            ->whereRaw('LOWER(item_code) = ?', [mb_strtolower($item_code)])
            ->firstOrFail();

        $name = $item->name;
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('status', 'Barang '.$name.' berhasil dihapus.');
    }

    public function show(string $item_code): View
    {
        $item = InventoryData::item($item_code);
        abort_if($item === null, 404, 'Barang tidak ditemukan.');

        return view('items.show', [
            'item' => $item,
            'assignments' => InventoryData::assignments($item['id']),
            'maintenances' => InventoryData::maintenances($item['id']),
            'transactions' => InventoryData::transactions($item['id']),
            'rooms' => InventoryData::rooms(),
            'employees' => InventoryData::employees(),
        ]);
    }

    /**
     * Landing page for a scanned QR code. Each visit is written to scan_logs.
     */
    public function scan(Request $request, string $item_code): RedirectResponse
    {
        $item = InventoryData::item($item_code);
        abort_if($item === null, 404, 'Kode barang tidak ditemukan.');

        ScanLog::create([
            'item_id' => $item['id'],
            'user_id' => $request->user()?->id,
            'scanned_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        return redirect()->route('items.show', ['item_code' => $item['item_code']]);
    }
}
