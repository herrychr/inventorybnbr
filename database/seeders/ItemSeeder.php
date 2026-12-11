<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemCodeSequence;
use App\Models\Room;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'code');
        $rooms = Room::pluck('id', 'room_code');

        $items = [
            ['item_code' => 'LPT-2024-0001', 'serial_number' => 'C02X9A1LMD6M', 'name' => 'MacBook Pro 14 M3', 'category' => 'LPT', 'room' => 'HQ-03-IT', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-03-15', 'price' => 32000000, 'useful_life_months' => 48, 'salvage_value' => 4000000, 'depreciation_method' => 'straight_line', 'notes' => 'Laptop utama tim IT.'],
            ['item_code' => 'LPT-2024-0002', 'serial_number' => 'PF4X1K2A', 'name' => 'Lenovo ThinkPad T14 Gen 5', 'category' => 'LPT', 'room' => 'HQ-02-MKT', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-07-01', 'price' => 24500000, 'useful_life_months' => 48, 'salvage_value' => 3000000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['item_code' => 'LPT-2025-0003', 'serial_number' => '5CD5012KQ', 'name' => 'Dell Latitude 5450', 'category' => 'LPT', 'room' => 'HQ-02-FIN', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2025-02-10', 'price' => 18750000, 'useful_life_months' => 36, 'salvage_value' => 2000000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['item_code' => 'LPT-2023-0004', 'serial_number' => 'ASNB9X220', 'name' => 'Asus ExpertBook B9', 'category' => 'LPT', 'room' => 'HQ-03-IT', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_ringan', 'purchase_date' => '2023-05-20', 'price' => 14000000, 'useful_life_months' => 36, 'salvage_value' => 1400000, 'depreciation_method' => 'straight_line', 'notes' => 'Keyboard beberapa tombol kurang responsif.'],
            ['item_code' => 'MNT-2024-0001', 'serial_number' => 'LG27UP2024', 'name' => 'Monitor LG UltraFine 27UP850', 'category' => 'MNT', 'room' => 'HQ-03-IT', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-01-10', 'price' => 3200000, 'useful_life_months' => 60, 'salvage_value' => 200000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['item_code' => 'MNT-2023-0002', 'serial_number' => 'DL24P2422', 'name' => 'Monitor Dell P2422H 24"', 'category' => 'MNT', 'room' => 'HQ-02-MKT', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_ringan', 'purchase_date' => '2023-09-12', 'price' => 2400000, 'useful_life_months' => 60, 'salvage_value' => 150000, 'depreciation_method' => 'straight_line', 'notes' => 'Ada dead pixel di sudut kanan bawah.'],
            ['item_code' => 'MEB-2022-0001', 'serial_number' => null, 'name' => 'Meja Kerja Ergonomis 140cm', 'category' => 'MEB', 'room' => 'HQ-03-IT', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2022-04-01', 'price' => 4500000, 'useful_life_months' => 96, 'salvage_value' => 450000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['item_code' => 'MEB-2022-0002', 'serial_number' => null, 'name' => 'Kursi Ergonomis Mesh', 'category' => 'MEB', 'room' => 'HQ-03-IT', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2022-04-01', 'price' => 2800000, 'useful_life_months' => 96, 'salvage_value' => 280000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['item_code' => 'MEB-2021-0003', 'serial_number' => null, 'name' => 'Lemari Arsip Besi 4 Pintu', 'category' => 'MEB', 'room' => 'HQ-01-GDG', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_berat', 'purchase_date' => '2021-08-17', 'price' => 3100000, 'useful_life_months' => 120, 'salvage_value' => 310000, 'depreciation_method' => 'straight_line', 'notes' => 'Pintu lemari macet, sedang menunggu jadwal perbaikan.'],
            ['item_code' => 'ELK-2024-0001', 'serial_number' => 'EPSX06-4412', 'name' => 'Proyektor Epson EB-X06', 'category' => 'ELK', 'room' => 'HQ-03-MTG', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-11-05', 'price' => 7500000, 'useful_life_months' => 60, 'salvage_value' => 750000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['item_code' => 'ELK-2023-0002', 'serial_number' => 'HPM404-8821', 'name' => 'Printer HP LaserJet Pro M404dn', 'category' => 'ELK', 'room' => 'HQ-02-FIN', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_ringan', 'purchase_date' => '2023-02-14', 'price' => 4200000, 'useful_life_months' => 60, 'salvage_value' => 420000, 'depreciation_method' => 'straight_line', 'notes' => 'Sering paper jam, sedang dalam perbaikan vendor.'],
            ['item_code' => 'ELK-2025-0003', 'serial_number' => 'DKN15-2025', 'name' => 'AC Split 1.5 PK Daikin', 'category' => 'ELK', 'room' => 'HQ-01-SRV', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2025-01-20', 'price' => 5800000, 'useful_life_months' => 120, 'salvage_value' => 580000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['item_code' => 'ELK-2022-0004', 'serial_number' => 'SM55TV-9921', 'name' => 'TV Meeting Samsung 55"', 'category' => 'ELK', 'room' => 'HQ-03-MTG', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_ringan', 'purchase_date' => '2022-06-30', 'price' => 8900000, 'useful_life_months' => 60, 'salvage_value' => 890000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['item_code' => 'KND-2024-0001', 'serial_number' => 'MH1KC521XPK', 'name' => 'Motor Operasional Honda Vario 160', 'category' => 'KND', 'room' => 'HQ-01-PRK', 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-04-10', 'price' => 22000000, 'useful_life_months' => 48, 'salvage_value' => 4000000, 'depreciation_method' => 'straight_line', 'notes' => 'Kendaraan operasional tim marketing dan operasional.'],
            ['item_code' => 'ATK-2025-0001', 'serial_number' => null, 'name' => 'Kertas HVS A4 80gsm', 'category' => 'ATK', 'room' => 'BDG-01-ATK', 'item_type' => 'consumable', 'stock' => 8, 'min_stock' => 20, 'unit' => 'Rim', 'item_condition' => 'baik', 'purchase_date' => '2025-01-10', 'price' => 65000, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => 'Stok di bawah minimum, perlu restock.'],
            ['item_code' => 'ATK-2025-0002', 'serial_number' => null, 'name' => 'Pulpen Gel Hitam 0.5mm', 'category' => 'ATK', 'room' => 'BDG-01-ATK', 'item_type' => 'consumable', 'stock' => 45, 'min_stock' => 30, 'unit' => 'Pcs', 'item_condition' => 'baik', 'purchase_date' => '2025-01-10', 'price' => 12000, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => null],
            ['item_code' => 'ATK-2025-0003', 'serial_number' => null, 'name' => 'Toner Printer HP 85A', 'category' => 'ATK', 'room' => 'BDG-01-ATK', 'item_type' => 'consumable', 'stock' => 2, 'min_stock' => 5, 'unit' => 'Pcs', 'item_condition' => 'baik', 'purchase_date' => '2025-03-22', 'price' => 850000, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => null],
            ['item_code' => 'ATK-2025-0004', 'serial_number' => null, 'name' => 'Map Folder Plastik F4', 'category' => 'ATK', 'room' => 'BDG-01-ATK', 'item_type' => 'consumable', 'stock' => 60, 'min_stock' => 25, 'unit' => 'Pcs', 'item_condition' => 'baik', 'purchase_date' => '2025-04-02', 'price' => 4500, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => null],
            ['item_code' => 'ATK-2026-0005', 'serial_number' => null, 'name' => 'Sticky Notes 76x76mm', 'category' => 'ATK', 'room' => 'BDG-01-ATK', 'item_type' => 'consumable', 'stock' => 3, 'min_stock' => 10, 'unit' => 'Pack', 'item_condition' => 'baik', 'purchase_date' => '2026-01-08', 'price' => 18000, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => null],
            ['item_code' => 'ATK-2026-0006', 'serial_number' => null, 'name' => 'Spidol Whiteboard Hitam', 'category' => 'ATK', 'room' => 'BDG-01-ATK', 'item_type' => 'consumable', 'stock' => 12, 'min_stock' => 12, 'unit' => 'Pcs', 'item_condition' => 'baik', 'purchase_date' => '2026-02-11', 'price' => 9500, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => 'Stok tepat di batas minimum.'],
        ];

        $sequences = [];

        foreach ($items as $row) {
            $categoryId = $categories[$row['category']];
            $item = Item::updateOrCreate(
                ['item_code' => $row['item_code']],
                [
                    'serial_number' => $row['serial_number'],
                    'name' => $row['name'],
                    'category_id' => $categoryId,
                    'room_id' => $rooms[$row['room']],
                    'item_type' => $row['item_type'],
                    'stock' => $row['stock'],
                    'min_stock' => $row['min_stock'],
                    'unit' => $row['unit'],
                    'item_condition' => $row['item_condition'],
                    'purchase_date' => $row['purchase_date'],
                    'price' => $row['price'],
                    'useful_life_months' => $row['useful_life_months'],
                    'salvage_value' => $row['salvage_value'],
                    'depreciation_method' => $row['depreciation_method'],
                    'notes' => $row['notes'],
                ],
            );

            if (preg_match('/^[A-Z]+-(\d{4})-(\d+)$/', $item->item_code, $matches)) {
                $year = (int) $matches[1];
                $sequence = (int) $matches[2];
                $key = $categoryId.'-'.$year;
                $sequences[$key] = max($sequences[$key] ?? 0, $sequence);
            }
        }

        foreach ($sequences as $key => $lastSequence) {
            [$categoryId, $year] = explode('-', $key);

            ItemCodeSequence::updateOrCreate(
                ['category_id' => (int) $categoryId, 'year' => (int) $year],
                ['last_sequence' => $lastSequence],
            );
        }
    }
}
