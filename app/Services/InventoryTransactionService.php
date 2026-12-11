<?php

namespace App\Services;

use App\Models\InventoryTransaction;
use App\Models\Item;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Centralises lifecycle mutations for Fase 3 so every write is atomic and
 * leaves an audit trail in inventory_transactions.
 */
class InventoryTransactionService
{
    public function transfer(Item $item, int $toRoomId, ?string $date, ?string $notes, User $user): InventoryTransaction
    {
        if ((int) $item->room_id === $toRoomId) {
            throw ValidationException::withMessages([
                'transfer_room_id' => 'Ruangan tujuan harus berbeda dari ruangan saat ini.',
            ]);
        }

        return DB::transaction(function () use ($item, $toRoomId, $date, $notes, $user) {
            $locked = Item::query()->whereKey($item->getKey())->lockForUpdate()->firstOrFail();
            $fromRoomId = $locked->room_id;

            $locked->update(['room_id' => $toRoomId]);

            return InventoryTransaction::create([
                'item_id' => $locked->id,
                'user_id' => $user->id,
                'from_room_id' => $fromRoomId,
                'to_room_id' => $toRoomId,
                'transaction_type' => 'TRANSFER',
                'quantity' => 1,
                'notes' => $notes,
                'transaction_date' => $this->resolveDateTime($date),
            ]);
        });
    }

    public function recordStock(
        Item $item,
        string $type,
        int $quantity,
        ?string $date,
        ?string $notes,
        User $user,
    ): InventoryTransaction {
        if (! $item->isConsumable()) {
            throw ValidationException::withMessages([
                'stock_item_id' => 'Transaksi stok hanya berlaku untuk barang habis pakai.',
            ]);
        }

        if ($type !== 'ADJUSTMENT' && $quantity < 1) {
            throw ValidationException::withMessages([
                'stock_quantity' => 'Jumlah transaksi minimal 1.',
            ]);
        }

        return DB::transaction(function () use ($item, $type, $quantity, $date, $notes, $user) {
            $locked = Item::query()->whereKey($item->getKey())->lockForUpdate()->firstOrFail();
            $currentStock = (int) $locked->stock;

            $newStock = match ($type) {
                'IN' => $currentStock + $quantity,
                'OUT' => $currentStock - $quantity,
                'ADJUSTMENT' => $quantity,
                default => throw ValidationException::withMessages([
                    'stock_type' => 'Jenis transaksi tidak valid.',
                ]),
            };

            if ($newStock < 0) {
                throw ValidationException::withMessages([
                    'stock_quantity' => 'Stok tidak mencukupi. Stok saat ini '.angka($currentStock).' '.$locked->unit.'.',
                ]);
            }

            $locked->update(['stock' => $newStock]);

            return InventoryTransaction::create([
                'item_id' => $locked->id,
                'user_id' => $user->id,
                'from_room_id' => $type === 'IN' ? null : $locked->room_id,
                'to_room_id' => $type === 'OUT' ? null : $locked->room_id,
                'transaction_type' => $type,
                'quantity' => $quantity,
                'notes' => $notes,
                'transaction_date' => $this->resolveDateTime($date),
            ]);
        });
    }

    private function resolveDateTime(?string $date): Carbon
    {
        if (blank($date)) {
            return Carbon::now();
        }

        return Carbon::parse($date)->setTimeFrom(Carbon::now());
    }
}
