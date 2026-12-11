<?php

namespace Database\Seeders;

use App\Models\AssetAssignment;
use App\Models\Employee;
use App\Models\Item;
use Illuminate\Database\Seeder;

class AssetAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $items = Item::pluck('id', 'item_code');
        $employees = Employee::pluck('id', 'email');

        $assignments = [
            ['item' => 'LPT-2024-0001', 'employee' => 'budi.it@inventori.test', 'assigned_date' => '2024-03-20', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Laptop utama untuk development.'],
            ['item' => 'LPT-2024-0001', 'employee' => 'rina.marketing@inventori.test', 'assigned_date' => '2024-01-05', 'returned_date' => '2024-03-18', 'condition_on_assign' => 'baik', 'condition_on_return' => 'baik', 'notes' => 'Dikembalikan karena mutasi divisi.'],
            ['item' => 'LPT-2024-0002', 'employee' => 'andi.ops@inventori.test', 'assigned_date' => '2024-07-15', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Laptop untuk kebutuhan operasional lapangan.'],
            ['item' => 'LPT-2025-0003', 'employee' => 'siti.finance@inventori.test', 'assigned_date' => '2025-02-20', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Laptop kerja tim finance.'],
            ['item' => 'LPT-2023-0004', 'employee' => 'rina.marketing@inventori.test', 'assigned_date' => '2023-06-01', 'returned_date' => '2026-10-30', 'condition_on_assign' => 'baik', 'condition_on_return' => 'rusak_ringan', 'notes' => 'Keyboard mulai bermasalah saat dikembalikan.'],
            ['item' => 'KND-2024-0001', 'employee' => 'andi.ops@inventori.test', 'assigned_date' => '2024-04-15', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Kendaraan operasional harian.'],
            ['item' => 'MNT-2024-0001', 'employee' => 'budi.it@inventori.test', 'assigned_date' => '2024-01-15', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Monitor tambahan workstation IT.'],
            ['item' => 'MNT-2023-0002', 'employee' => 'rina.marketing@inventori.test', 'assigned_date' => '2023-09-20', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => null],
            ['item' => 'ELK-2024-0001', 'employee' => 'admin@inventori.test', 'assigned_date' => '2024-11-10', 'returned_date' => '2026-06-15', 'condition_on_assign' => 'baik', 'condition_on_return' => 'baik', 'notes' => 'Ditempatkan permanen di ruang meeting.'],
            ['item' => 'ELK-2022-0004', 'employee' => 'admin@inventori.test', 'assigned_date' => '2022-07-05', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'TV untuk presentasi ruang meeting.'],
        ];

        foreach ($assignments as $assignment) {
            AssetAssignment::firstOrCreate(
                [
                    'item_id' => $items[$assignment['item']],
                    'employee_id' => $employees[$assignment['employee']],
                    'assigned_date' => $assignment['assigned_date'],
                ],
                [
                    'returned_date' => $assignment['returned_date'],
                    'condition_on_assign' => $assignment['condition_on_assign'],
                    'condition_on_return' => $assignment['condition_on_return'],
                    'notes' => $assignment['notes'],
                ],
            );
        }
    }
}
