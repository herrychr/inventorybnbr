<?php

namespace Database\Seeders;

use App\Models\AssetMaintenance;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssetMaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $items = Item::pluck('id', 'item_code');
        $users = User::pluck('id', 'email');

        $maintenances = [
            ['item' => 'ELK-2023-0002', 'reporter' => 'siti.finance@inventori.test', 'service_date' => '2026-12-02', 'completion_date' => null, 'vendor_name' => 'CV Mitra Servis', 'issue_description' => 'Printer sering paper jam dan hasil cetak bergaris.', 'action_taken' => 'Pengecekan roller dan cleaning unit.', 'cost' => 450000, 'status' => 'in_progress'],
            ['item' => 'LPT-2023-0004', 'reporter' => 'budi.it@inventori.test', 'service_date' => '2026-11-25', 'completion_date' => null, 'vendor_name' => null, 'issue_description' => 'Keyboard beberapa tombol tidak berfungsi.', 'action_taken' => null, 'cost' => 0, 'status' => 'pending'],
            ['item' => 'MNT-2023-0002', 'reporter' => 'rina.marketing@inventori.test', 'service_date' => '2026-10-12', 'completion_date' => '2026-10-16', 'vendor_name' => 'Servis Elektronik Sejahtera', 'issue_description' => 'Monitor berkedip saat brightness dinaikkan.', 'action_taken' => 'Penggantian kabel internal dan kalibrasi panel.', 'cost' => 300000, 'status' => 'completed'],
            ['item' => 'MEB-2021-0003', 'reporter' => 'admin@inventori.test', 'service_date' => '2026-09-05', 'completion_date' => null, 'vendor_name' => 'Tukang Besi Mandiri', 'issue_description' => 'Pintu lemari macet dan engsel longgar.', 'action_taken' => null, 'cost' => 0, 'status' => 'pending'],
            ['item' => 'ELK-2022-0004', 'reporter' => 'admin@inventori.test', 'service_date' => '2026-08-20', 'completion_date' => '2026-08-24', 'vendor_name' => 'Samsung Service Center', 'issue_description' => 'Ada garis vertikal pada panel layar.', 'action_taken' => 'Pemeriksaan panel, disarankan penggantian bila memberat.', 'cost' => 750000, 'status' => 'completed'],
            ['item' => 'LPT-2024-0001', 'reporter' => 'budi.it@inventori.test', 'service_date' => '2025-12-10', 'completion_date' => '2025-12-12', 'vendor_name' => 'iBox Service', 'issue_description' => 'Baterai cepat habis dan panas berlebih.', 'action_taken' => 'Penggantian baterai original.', 'cost' => 1200000, 'status' => 'completed'],
            ['item' => 'ELK-2025-0003', 'reporter' => 'admin@inventori.test', 'service_date' => '2026-06-01', 'completion_date' => '2026-06-01', 'vendor_name' => 'Daikin Authorized Service', 'issue_description' => 'AC kurang dingin dan filter berdebu.', 'action_taken' => 'Cuci AC dan pengisian freon.', 'cost' => 250000, 'status' => 'completed'],
            ['item' => 'ELK-2024-0001', 'reporter' => 'admin@inventori.test', 'service_date' => '2026-04-18', 'completion_date' => null, 'vendor_name' => 'Epson Service Center', 'issue_description' => 'Lampu proyektor redup, rencana penggantian lampu.', 'action_taken' => 'Dibatalkan, menunggu anggaran penggantian.', 'cost' => 0, 'status' => 'cancelled'],
        ];

        foreach ($maintenances as $maintenance) {
            AssetMaintenance::firstOrCreate(
                [
                    'item_id' => $items[$maintenance['item']],
                    'service_date' => $maintenance['service_date'],
                    'issue_description' => $maintenance['issue_description'],
                ],
                [
                    'reported_by' => $users[$maintenance['reporter']],
                    'completion_date' => $maintenance['completion_date'],
                    'vendor_name' => $maintenance['vendor_name'],
                    'action_taken' => $maintenance['action_taken'],
                    'cost' => $maintenance['cost'],
                    'status' => $maintenance['status'],
                ],
            );
        }
    }
}
