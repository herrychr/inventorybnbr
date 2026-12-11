<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\TransferItemRequest;
use App\Models\Item;
use App\Services\InventoryTransactionService;
use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'type', 'room']);
        $transactions = InventoryData::paginateTransactions($filters, 15);

        return view('transactions.index', [
            'transactions' => $transactions,
            'filters' => $filters,
            'rooms' => InventoryData::rooms(),
            'consumables' => InventoryData::consumables(),
            'resultCount' => $transactions->total(),
        ]);
    }

    public function store(
        StoreTransactionRequest $request,
        InventoryTransactionService $service,
    ): RedirectResponse {
        $data = $request->validated();
        $item = Item::query()->findOrFail($data['stock_item_id']);

        $service->recordStock(
            $item,
            $data['stock_type'],
            (int) $data['stock_quantity'],
            $data['stock_date'] ?? null,
            $data['stock_notes'] ?? null,
            $request->user(),
        );

        $item->refresh();

        $message = $data['stock_type'] === 'ADJUSTMENT'
            ? 'Stok opname '.$item->name.' tersimpan. Stok sekarang '.angka($item->stock).' '.$item->unit.'.'
            : 'Transaksi '.transaction_type_label($data['stock_type']).' '.$item->name.' tersimpan. Stok sekarang '.angka($item->stock).' '.$item->unit.'.';

        return $this->redirectAfter($request, $item, $message);
    }

    public function transfer(
        TransferItemRequest $request,
        Item $item,
        InventoryTransactionService $service,
    ): RedirectResponse {
        $data = $request->validated();

        $service->transfer(
            $item,
            (int) $data['transfer_room_id'],
            $data['transfer_date'] ?? null,
            $data['transfer_notes'] ?? null,
            $request->user(),
        );

        return redirect()
            ->route('items.show', ['item_code' => $item->item_code])
            ->with('status', 'Mutasi ruangan '.$item->name.' berhasil dicatat.');
    }

    private function redirectAfter(Request $request, Item $item, string $message): RedirectResponse
    {
        if ($request->input('redirect_to') === 'transactions') {
            return redirect()->route('transactions.index')->with('status', $message);
        }

        return redirect()
            ->route('items.show', ['item_code' => $item->item_code])
            ->with('status', $message);
    }
}
