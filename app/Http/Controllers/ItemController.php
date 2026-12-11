<?php

namespace App\Http\Controllers;

use App\Support\MockData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category', 'room', 'type', 'condition']);
        $filtered = MockData::filterItems($filters);

        $perPage = 9;
        $page = Paginator::resolveCurrentPage('page');
        $items = array_slice($filtered, max(0, ($page - 1) * $perPage), $perPage);

        $paginator = new LengthAwarePaginator(
            $items,
            count($filtered),
            $perPage,
            $page,
            [
                'path' => route('items.index'),
                'query' => $request->query(),
            ],
        );

        return view('items.index', [
            'items' => $paginator,
            'filters' => $filters,
            'categories' => MockData::categories(),
            'rooms' => MockData::rooms(),
            'resultCount' => count($filtered),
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
            'categories' => MockData::categories(),
            'rooms' => MockData::rooms(),
            'locations' => MockData::locations(),
            'isEdit' => false,
        ]);
    }

    public function edit(string $item_code): View
    {
        $item = MockData::item($item_code);
        abort_if($item === null, 404, 'Barang tidak ditemukan.');

        return view('items.edit', [
            'item' => $item,
            'categories' => MockData::categories(),
            'rooms' => MockData::rooms(),
            'locations' => MockData::locations(),
            'isEdit' => true,
        ]);
    }

    public function show(string $item_code): View
    {
        $item = MockData::item($item_code);
        abort_if($item === null, 404, 'Barang tidak ditemukan.');

        return view('items.show', [
            'item' => $item,
            'assignments' => MockData::assignments($item['id']),
            'maintenances' => MockData::maintenances($item['id']),
            'transactions' => MockData::transactions($item['id']),
            'rooms' => MockData::rooms(),
            'users' => MockData::users(),
        ]);
    }

    /**
     * Landing page for a scanned QR code. In Fase 1 this simply redirects to
     * the dummy detail page; auth + scan logging arrive in Fase 3.
     */
    public function scan(string $item_code): RedirectResponse
    {
        $item = MockData::item($item_code);
        abort_if($item === null, 404, 'Kode barang tidak ditemukan.');

        return redirect()->route('items.show', ['item_code' => $item['item_code']]);
    }
}
