<?php

namespace Database\Seeders;

use App\Models\InventoryTransaction;
use App\Models\Item;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class InventoryTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $items = Item::pluck('id', 'item_code');
        $users = User::pluck('id', 'email');
        $rooms = Room::pluck('id', 'room_code');

        $transactions = [
            ['item' => 'LPT-2023-0004', 'user' => 'admin@inventori.test', 'from' => 'HQ-02-MKT', 'to' => 'HQ-03-IT', 'type' => 'TRANSFER', 'quantity' => 1, 'notes' => 'Laptop dipindahkan dari Marketing ke IT.', 'date' => '2026-11-01 09:30:00'],
            ['item' => 'ELK-2023-0002', 'user' => 'budi.it@inventori.test', 'from' => 'HQ-02-FIN', 'to' => 'HQ-02-FIN', 'type' => 'ADJUSTMENT', 'quantity' => 1, 'notes' => 'Status barang diubah menjadi rusak ringan.', 'date' => '2026-12-02 10:15:00'],
            ['item' => 'ATK-2025-0001', 'user' => 'admin@inventori.test', 'from' => 'BDG-01-ATK', 'to' => null, 'type' => 'OUT', 'quantity' => 2, 'notes' => 'Pemakaian kertas HVS untuk laporan bulanan.', 'date' => '2026-12-09 14:20:00'],
            ['item' => 'ATK-2025-0002', 'user' => 'admin@inventori.test', 'from' => 'BDG-01-ATK', 'to' => null, 'type' => 'OUT', 'quantity' => 5, 'notes' => 'Pengambilan pulpen oleh tim administrasi.', 'date' => '2026-12-08 11:05:00'],
            ['item' => 'ATK-2025-0003', 'user' => 'admin@inventori.test', 'from' => 'BDG-01-ATK', 'to' => 'BDG-01-ATK', 'type' => 'ADJUSTMENT', 'quantity' => 1, 'notes' => 'Koreksi stok hasil stock opname.', 'date' => '2026-12-05 16:40:00'],
            ['item' => 'ELK-2024-0001', 'user' => 'admin@inventori.test', 'from' => 'HQ-01-GDG', 'to' => 'HQ-03-MTG', 'type' => 'TRANSFER', 'quantity' => 1, 'notes' => 'Proyektor dipindahkan ke ruang meeting utama.', 'date' => '2026-06-15 13:10:00'],
            ['item' => 'ATK-2025-0004', 'user' => 'admin@inventori.test', 'from' => null, 'to' => 'BDG-01-ATK', 'type' => 'IN', 'quantity' => 24, 'notes' => 'Pembelian map folder untuk cabang Bandung.', 'date' => '2026-11-20 09:00:00'],
            ['item' => 'LPT-2025-0003', 'user' => 'admin@inventori.test', 'from' => 'HQ-02-MKT', 'to' => 'HQ-02-FIN', 'type' => 'TRANSFER', 'quantity' => 1, 'notes' => 'Penempatan laptop baru untuk tim finance.', 'date' => '2025-03-01 08:45:00'],
            ['item' => 'MNT-2024-0001', 'user' => 'admin@inventori.test', 'from' => null, 'to' => 'HQ-03-IT', 'type' => 'IN', 'quantity' => 1, 'notes' => 'Penerimaan monitor baru.', 'date' => '2024-01-10 10:00:00'],
            ['item' => 'ATK-2026-0005', 'user' => 'admin@inventori.test', 'from' => 'BDG-01-ATK', 'to' => null, 'type' => 'OUT', 'quantity' => 2, 'notes' => 'Pemakaian sticky notes untuk rapat divisi.', 'date' => '2026-12-04 15:30:00'],
            ['item' => 'LPT-2024-0001', 'user' => 'admin@inventori.test', 'from' => 'HQ-02-MKT', 'to' => 'HQ-03-IT', 'type' => 'TRANSFER', 'quantity' => 1, 'notes' => 'Laptop dipindahkan dari Marketing ke Ruang IT.', 'date' => '2026-10-01 09:15:00'],
        ];

        foreach ($transactions as $transaction) {
            InventoryTransaction::firstOrCreate(
                [
                    'item_id' => $items[$transaction['item']],
                    'transaction_date' => $transaction['date'],
                    'transaction_type' => $transaction['type'],
                ],
                [
                    'user_id' => $users[$transaction['user']],
                    'from_room_id' => $transaction['from'] ? $rooms[$transaction['from']] : null,
                    'to_room_id' => $transaction['to'] ? $rooms[$transaction['to']] : null,
                    'quantity' => $transaction['quantity'],
                    'notes' => $transaction['notes'],
                ],
            );
        }
    }
}
