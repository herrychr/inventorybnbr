<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Fase 1 only: in-memory mock data. No database, no Eloquent, no persistence.
 * These arrays intentionally mirror the column names from PRD.md so they can
 * be swapped for real queries in Fase 2.
 */
class MockData
{
    public static function locations(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Kantor Pusat Jakarta',
                'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan',
            ],
            [
                'id' => 2,
                'name' => 'Cabang Bandung',
                'address' => 'Jl. Asia Afrika No. 118, Bandung',
            ],
            [
                'id' => 3,
                'name' => 'Gudang Cikarang',
                'address' => 'Kawasan Industri Jababeka Blok C, Cikarang',
            ],
        ];
    }

    public static function rooms(): array
    {
        return [
            ['id' => 1, 'location_id' => 1, 'room_code' => 'HQ-03-IT', 'name' => 'Ruang IT', 'floor' => 'Lantai 3', 'description' => 'Ruang kerja tim IT dan penyimpanan perangkat.'],
            ['id' => 2, 'location_id' => 1, 'room_code' => 'HQ-02-MKT', 'name' => 'Marketing', 'floor' => 'Lantai 2', 'description' => 'Area kerja divisi marketing.'],
            ['id' => 3, 'location_id' => 1, 'room_code' => 'HQ-02-FIN', 'name' => 'Finance', 'floor' => 'Lantai 2', 'description' => 'Area kerja divisi finance dan accounting.'],
            ['id' => 4, 'location_id' => 1, 'room_code' => 'HQ-01-GDG', 'name' => 'Gudang Perlengkapan', 'floor' => 'Lantai 1', 'description' => 'Penyimpanan aset dan perlengkapan kantor.'],
            ['id' => 5, 'location_id' => 1, 'room_code' => 'HQ-03-MTG', 'name' => 'Ruang Meeting Utama', 'floor' => 'Lantai 3', 'description' => 'Ruang meeting kapasitas 20 orang.'],
            ['id' => 6, 'location_id' => 1, 'room_code' => 'HQ-01-SRV', 'name' => 'Ruang Server', 'floor' => 'Lantai 1', 'description' => 'Ruang server dan infrastruktur jaringan.'],
            ['id' => 7, 'location_id' => 2, 'room_code' => 'BDG-01-ATK', 'name' => 'Gudang ATK Bandung', 'floor' => 'Lantai 1', 'description' => 'Stok ATK cabang Bandung.'],
            ['id' => 8, 'location_id' => 3, 'room_code' => 'CKR-01-GDG', 'name' => 'Gudang Cikarang', 'floor' => 'Lantai 1', 'description' => 'Gudang penyimpanan aset cadangan.'],
            ['id' => 9, 'location_id' => 1, 'room_code' => 'HQ-01-PRK', 'name' => 'Area Parkir', 'floor' => 'Lantai 1', 'description' => 'Area parkir kendaraan operasional.'],
        ];
    }

    public static function categories(): array
    {
        return [
            ['id' => 1, 'code' => 'LPT', 'name' => 'Laptop & Komputer', 'description' => 'Laptop, PC, dan perangkat komputasi portabel.'],
            ['id' => 2, 'code' => 'MNT', 'name' => 'Monitor & Display', 'description' => 'Monitor, layar, dan perangkat display.'],
            ['id' => 3, 'code' => 'MEB', 'name' => 'Mebel & Furnitur', 'description' => 'Meja, kursi, lemari, dan furnitur kantor.'],
            ['id' => 4, 'code' => 'ATK', 'name' => 'Alat Tulis Kantor', 'description' => 'Barang habis pakai untuk kebutuhan administrasi.'],
            ['id' => 5, 'code' => 'ELK', 'name' => 'Elektronik', 'description' => 'Proyektor, printer, AC, dan perangkat elektronik lain.'],
            ['id' => 6, 'code' => 'KND', 'name' => 'Kendaraan', 'description' => 'Kendaraan operasional perusahaan.'],
        ];
    }

    public static function users(): array
    {
        return [
            ['id' => 1, 'name' => 'Admin GA / IT', 'email' => 'admin@inventori.test', 'department' => 'General Affairs', 'role' => 'admin'],
            ['id' => 2, 'name' => 'Siti Rahmawati', 'email' => 'siti.finance@inventori.test', 'department' => 'Finance', 'role' => 'finance'],
            ['id' => 3, 'name' => 'Budi Santoso', 'email' => 'budi.it@inventori.test', 'department' => 'Information Technology', 'role' => 'staff'],
            ['id' => 4, 'name' => 'Rina Wulandari', 'email' => 'rina.marketing@inventori.test', 'department' => 'Marketing', 'role' => 'staff'],
            ['id' => 5, 'name' => 'Andi Pratama', 'email' => 'andi.ops@inventori.test', 'department' => 'Operational', 'role' => 'staff'],
            ['id' => 6, 'name' => 'Dewi Lestari', 'email' => 'dewi.it@inventori.test', 'department' => 'Information Technology', 'role' => 'admin'],
        ];
    }

    protected static function itemRows(): array
    {
        return [
            ['id' => 1, 'item_code' => 'LPT-2024-0001', 'serial_number' => 'C02X9A1LMD6M', 'name' => 'MacBook Pro 14 M3', 'category_id' => 1, 'room_id' => 1, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-03-15', 'price' => 32000000, 'useful_life_months' => 48, 'salvage_value' => 4000000, 'depreciation_method' => 'straight_line', 'notes' => 'Laptop utama tim IT.'],
            ['id' => 2, 'item_code' => 'LPT-2024-0002', 'serial_number' => 'PF4X1K2A', 'name' => 'Lenovo ThinkPad T14 Gen 5', 'category_id' => 1, 'room_id' => 2, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-07-01', 'price' => 24500000, 'useful_life_months' => 48, 'salvage_value' => 3000000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['id' => 3, 'item_code' => 'LPT-2025-0003', 'serial_number' => '5CD5012KQ', 'name' => 'Dell Latitude 5450', 'category_id' => 1, 'room_id' => 3, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2025-02-10', 'price' => 18750000, 'useful_life_months' => 36, 'salvage_value' => 2000000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['id' => 4, 'item_code' => 'LPT-2023-0004', 'serial_number' => 'ASNB9X220', 'name' => 'Asus ExpertBook B9', 'category_id' => 1, 'room_id' => 1, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_ringan', 'purchase_date' => '2023-05-20', 'price' => 14000000, 'useful_life_months' => 36, 'salvage_value' => 1400000, 'depreciation_method' => 'straight_line', 'notes' => 'Keyboard beberapa tombol kurang responsif.'],
            ['id' => 5, 'item_code' => 'MNT-2024-0001', 'serial_number' => 'LG27UP2024', 'name' => 'Monitor LG UltraFine 27UP850', 'category_id' => 2, 'room_id' => 1, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-01-10', 'price' => 3200000, 'useful_life_months' => 60, 'salvage_value' => 200000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['id' => 6, 'item_code' => 'MNT-2023-0002', 'serial_number' => 'DL24P2422', 'name' => 'Monitor Dell P2422H 24"', 'category_id' => 2, 'room_id' => 2, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_ringan', 'purchase_date' => '2023-09-12', 'price' => 2400000, 'useful_life_months' => 60, 'salvage_value' => 150000, 'depreciation_method' => 'straight_line', 'notes' => 'Ada dead pixel di sudut kanan bawah.'],
            ['id' => 7, 'item_code' => 'MEB-2022-0001', 'serial_number' => null, 'name' => 'Meja Kerja Ergonomis 140cm', 'category_id' => 3, 'room_id' => 1, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2022-04-01', 'price' => 4500000, 'useful_life_months' => 96, 'salvage_value' => 450000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['id' => 8, 'item_code' => 'MEB-2022-0002', 'serial_number' => null, 'name' => 'Kursi Ergonomis Mesh', 'category_id' => 3, 'room_id' => 1, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2022-04-01', 'price' => 2800000, 'useful_life_months' => 96, 'salvage_value' => 280000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['id' => 9, 'item_code' => 'MEB-2021-0003', 'serial_number' => null, 'name' => 'Lemari Arsip Besi 4 Pintu', 'category_id' => 3, 'room_id' => 4, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_berat', 'purchase_date' => '2021-08-17', 'price' => 3100000, 'useful_life_months' => 120, 'salvage_value' => 310000, 'depreciation_method' => 'straight_line', 'notes' => 'Pintu lemari macet, sedang menunggu jadwal perbaikan.'],
            ['id' => 10, 'item_code' => 'ELK-2024-0001', 'serial_number' => 'EPSX06-4412', 'name' => 'Proyektor Epson EB-X06', 'category_id' => 5, 'room_id' => 5, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-11-05', 'price' => 7500000, 'useful_life_months' => 60, 'salvage_value' => 750000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['id' => 11, 'item_code' => 'ELK-2023-0002', 'serial_number' => 'HPM404-8821', 'name' => 'Printer HP LaserJet Pro M404dn', 'category_id' => 5, 'room_id' => 3, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_ringan', 'purchase_date' => '2023-02-14', 'price' => 4200000, 'useful_life_months' => 60, 'salvage_value' => 420000, 'depreciation_method' => 'straight_line', 'notes' => 'Sering paper jam, sedang dalam perbaikan vendor.'],
            ['id' => 12, 'item_code' => 'ELK-2025-0003', 'serial_number' => 'DKN15-2025', 'name' => 'AC Split 1.5 PK Daikin', 'category_id' => 5, 'room_id' => 6, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2025-01-20', 'price' => 5800000, 'useful_life_months' => 120, 'salvage_value' => 580000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['id' => 13, 'item_code' => 'ELK-2022-0004', 'serial_number' => 'SM55TV-9921', 'name' => 'TV Meeting Samsung 55"', 'category_id' => 5, 'room_id' => 5, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'rusak_ringan', 'purchase_date' => '2022-06-30', 'price' => 8900000, 'useful_life_months' => 60, 'salvage_value' => 890000, 'depreciation_method' => 'straight_line', 'notes' => null],
            ['id' => 14, 'item_code' => 'KND-2024-0001', 'serial_number' => 'MH1KC521XPK', 'name' => 'Motor Operasional Honda Vario 160', 'category_id' => 6, 'room_id' => 9, 'item_type' => 'asset', 'stock' => 1, 'min_stock' => 0, 'unit' => 'Unit', 'item_condition' => 'baik', 'purchase_date' => '2024-04-10', 'price' => 22000000, 'useful_life_months' => 48, 'salvage_value' => 4000000, 'depreciation_method' => 'straight_line', 'notes' => 'Kendaraan operasional tim marketing dan operasional.'],
            ['id' => 15, 'item_code' => 'ATK-2025-0001', 'serial_number' => null, 'name' => 'Kertas HVS A4 80gsm', 'category_id' => 4, 'room_id' => 7, 'item_type' => 'consumable', 'stock' => 8, 'min_stock' => 20, 'unit' => 'Rim', 'item_condition' => 'baik', 'purchase_date' => '2025-01-10', 'price' => 65000, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => 'Stok di bawah minimum, perlu restock.'],
            ['id' => 16, 'item_code' => 'ATK-2025-0002', 'serial_number' => null, 'name' => 'Pulpen Gel Hitam 0.5mm', 'category_id' => 4, 'room_id' => 7, 'item_type' => 'consumable', 'stock' => 45, 'min_stock' => 30, 'unit' => 'Pcs', 'item_condition' => 'baik', 'purchase_date' => '2025-01-10', 'price' => 12000, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => null],
            ['id' => 17, 'item_code' => 'ATK-2025-0003', 'serial_number' => null, 'name' => 'Toner Printer HP 85A', 'category_id' => 4, 'room_id' => 7, 'item_type' => 'consumable', 'stock' => 2, 'min_stock' => 5, 'unit' => 'Pcs', 'item_condition' => 'baik', 'purchase_date' => '2025-03-22', 'price' => 850000, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => null],
            ['id' => 18, 'item_code' => 'ATK-2025-0004', 'serial_number' => null, 'name' => 'Map Folder Plastik F4', 'category_id' => 4, 'room_id' => 7, 'item_type' => 'consumable', 'stock' => 60, 'min_stock' => 25, 'unit' => 'Pcs', 'item_condition' => 'baik', 'purchase_date' => '2025-04-02', 'price' => 4500, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => null],
            ['id' => 19, 'item_code' => 'ATK-2026-0005', 'serial_number' => null, 'name' => 'Sticky Notes 76x76mm', 'category_id' => 4, 'room_id' => 7, 'item_type' => 'consumable', 'stock' => 3, 'min_stock' => 10, 'unit' => 'Pack', 'item_condition' => 'baik', 'purchase_date' => '2026-01-08', 'price' => 18000, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => null],
            ['id' => 20, 'item_code' => 'ATK-2026-0006', 'serial_number' => null, 'name' => 'Spidol Whiteboard Hitam', 'category_id' => 4, 'room_id' => 7, 'item_type' => 'consumable', 'stock' => 12, 'min_stock' => 12, 'unit' => 'Pcs', 'item_condition' => 'baik', 'purchase_date' => '2026-02-11', 'price' => 9500, 'useful_life_months' => 0, 'salvage_value' => 0, 'depreciation_method' => 'none', 'notes' => 'Stok tepat di batas minimum.'],
        ];
    }

    protected static function assignmentRows(): array
    {
        return [
            ['id' => 1, 'item_id' => 1, 'user_id' => 3, 'assigned_date' => '2024-03-20', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Laptop utama untuk development.'],
            ['id' => 2, 'item_id' => 1, 'user_id' => 4, 'assigned_date' => '2024-01-05', 'returned_date' => '2024-03-18', 'condition_on_assign' => 'baik', 'condition_on_return' => 'baik', 'notes' => 'Dikembalikan karena mutasi divisi.'],
            ['id' => 3, 'item_id' => 2, 'user_id' => 5, 'assigned_date' => '2024-07-15', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Laptop untuk kebutuhan operasional lapangan.'],
            ['id' => 4, 'item_id' => 3, 'user_id' => 2, 'assigned_date' => '2025-02-20', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Laptop kerja tim finance.'],
            ['id' => 5, 'item_id' => 4, 'user_id' => 4, 'assigned_date' => '2023-06-01', 'returned_date' => '2026-10-30', 'condition_on_assign' => 'baik', 'condition_on_return' => 'rusak_ringan', 'notes' => 'Keyboard mulai bermasalah saat dikembalikan.'],
            ['id' => 6, 'item_id' => 14, 'user_id' => 5, 'assigned_date' => '2024-04-15', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Kendaraan operasional harian.'],
            ['id' => 7, 'item_id' => 5, 'user_id' => 3, 'assigned_date' => '2024-01-15', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'Monitor tambahan workstation IT.'],
            ['id' => 8, 'item_id' => 6, 'user_id' => 4, 'assigned_date' => '2023-09-20', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => null],
            ['id' => 9, 'item_id' => 10, 'user_id' => 1, 'assigned_date' => '2024-11-10', 'returned_date' => '2026-06-15', 'condition_on_assign' => 'baik', 'condition_on_return' => 'baik', 'notes' => 'Ditempatkan permanen di ruang meeting.'],
            ['id' => 10, 'item_id' => 13, 'user_id' => 1, 'assigned_date' => '2022-07-05', 'returned_date' => null, 'condition_on_assign' => 'baik', 'condition_on_return' => null, 'notes' => 'TV untuk presentasi ruang meeting.'],
        ];
    }

    protected static function maintenanceRows(): array
    {
        return [
            ['id' => 1, 'item_id' => 11, 'reported_by' => 2, 'service_date' => '2026-12-02', 'completion_date' => null, 'vendor_name' => 'CV Mitra Servis', 'issue_description' => 'Printer sering paper jam dan hasil cetak bergaris.', 'action_taken' => 'Pengecekan roller dan cleaning unit.', 'cost' => 450000, 'status' => 'in_progress'],
            ['id' => 2, 'item_id' => 4, 'reported_by' => 3, 'service_date' => '2026-11-25', 'completion_date' => null, 'vendor_name' => null, 'issue_description' => 'Keyboard beberapa tombol tidak berfungsi.', 'action_taken' => null, 'cost' => 0, 'status' => 'pending'],
            ['id' => 3, 'item_id' => 6, 'reported_by' => 4, 'service_date' => '2026-10-12', 'completion_date' => '2026-10-16', 'vendor_name' => 'Servis Elektronik Sejahtera', 'issue_description' => 'Monitor berkedip saat brightness dinaikkan.', 'action_taken' => 'Penggantian kabel internal dan kalibrasi panel.', 'cost' => 300000, 'status' => 'completed'],
            ['id' => 4, 'item_id' => 9, 'reported_by' => 1, 'service_date' => '2026-09-05', 'completion_date' => null, 'vendor_name' => 'Tukang Besi Mandiri', 'issue_description' => 'Pintu lemari macet dan engsel longgar.', 'action_taken' => null, 'cost' => 0, 'status' => 'pending'],
            ['id' => 5, 'item_id' => 13, 'reported_by' => 1, 'service_date' => '2026-08-20', 'completion_date' => '2026-08-24', 'vendor_name' => 'Samsung Service Center', 'issue_description' => 'Ada garis vertikal pada panel layar.', 'action_taken' => 'Pemeriksaan panel, disarankan penggantian bila memberat.', 'cost' => 750000, 'status' => 'completed'],
            ['id' => 6, 'item_id' => 1, 'reported_by' => 3, 'service_date' => '2025-12-10', 'completion_date' => '2025-12-12', 'vendor_name' => 'iBox Service', 'issue_description' => 'Baterai cepat habis dan panas berlebih.', 'action_taken' => 'Penggantian baterai original.', 'cost' => 1200000, 'status' => 'completed'],
            ['id' => 7, 'item_id' => 12, 'reported_by' => 1, 'service_date' => '2026-06-01', 'completion_date' => '2026-06-01', 'vendor_name' => 'Daikin Authorized Service', 'issue_description' => 'AC kurang dingin dan filter berdebu.', 'action_taken' => 'Cuci AC dan pengisian freon.', 'cost' => 250000, 'status' => 'completed'],
            ['id' => 8, 'item_id' => 10, 'reported_by' => 1, 'service_date' => '2026-04-18', 'completion_date' => null, 'vendor_name' => 'Epson Service Center', 'issue_description' => 'Lampu proyektor redup, rencana penggantian lampu.', 'action_taken' => 'Dibatalkan, menunggu anggaran penggantian.', 'cost' => 0, 'status' => 'cancelled'],
        ];
    }

    protected static function transactionRows(): array
    {
        return [
            ['id' => 1, 'item_id' => 4, 'user_id' => 1, 'from_room_id' => 2, 'to_room_id' => 1, 'transaction_type' => 'TRANSFER', 'quantity' => 1, 'notes' => 'Laptop dipindahkan dari Marketing ke IT.', 'transaction_date' => '2026-11-01 09:30:00'],
            ['id' => 2, 'item_id' => 11, 'user_id' => 3, 'from_room_id' => 3, 'to_room_id' => 3, 'transaction_type' => 'ADJUSTMENT', 'quantity' => 1, 'notes' => 'Status barang diubah menjadi rusak ringan.', 'transaction_date' => '2026-12-02 10:15:00'],
            ['id' => 3, 'item_id' => 15, 'user_id' => 1, 'from_room_id' => 7, 'to_room_id' => null, 'transaction_type' => 'OUT', 'quantity' => 2, 'notes' => 'Pemakaian kertas HVS untuk laporan bulanan.', 'transaction_date' => '2026-12-09 14:20:00'],
            ['id' => 4, 'item_id' => 16, 'user_id' => 1, 'from_room_id' => 7, 'to_room_id' => null, 'transaction_type' => 'OUT', 'quantity' => 5, 'notes' => 'Pengambilan pulpen oleh tim administrasi.', 'transaction_date' => '2026-12-08 11:05:00'],
            ['id' => 5, 'item_id' => 17, 'user_id' => 1, 'from_room_id' => 7, 'to_room_id' => 7, 'transaction_type' => 'ADJUSTMENT', 'quantity' => 1, 'notes' => 'Koreksi stok hasil stock opname.', 'transaction_date' => '2026-12-05 16:40:00'],
            ['id' => 6, 'item_id' => 10, 'user_id' => 1, 'from_room_id' => 4, 'to_room_id' => 5, 'transaction_type' => 'TRANSFER', 'quantity' => 1, 'notes' => 'Proyektor dipindahkan ke ruang meeting utama.', 'transaction_date' => '2026-06-15 13:10:00'],
            ['id' => 7, 'item_id' => 18, 'user_id' => 1, 'from_room_id' => null, 'to_room_id' => 7, 'transaction_type' => 'IN', 'quantity' => 24, 'notes' => 'Pembelian map folder untuk cabang Bandung.', 'transaction_date' => '2026-11-20 09:00:00'],
            ['id' => 8, 'item_id' => 3, 'user_id' => 1, 'from_room_id' => 2, 'to_room_id' => 3, 'transaction_type' => 'TRANSFER', 'quantity' => 1, 'notes' => 'Penempatan laptop baru untuk tim finance.', 'transaction_date' => '2025-03-01 08:45:00'],
            ['id' => 9, 'item_id' => 5, 'user_id' => 1, 'from_room_id' => null, 'to_room_id' => 1, 'transaction_type' => 'IN', 'quantity' => 1, 'notes' => 'Penerimaan monitor baru.', 'transaction_date' => '2024-01-10 10:00:00'],
            ['id' => 10, 'item_id' => 19, 'user_id' => 1, 'from_room_id' => 7, 'to_room_id' => null, 'transaction_type' => 'OUT', 'quantity' => 2, 'notes' => 'Pemakaian sticky notes untuk rapat divisi.', 'transaction_date' => '2026-12-04 15:30:00'],
            ['id' => 11, 'item_id' => 1, 'user_id' => 1, 'from_room_id' => 2, 'to_room_id' => 1, 'transaction_type' => 'TRANSFER', 'quantity' => 1, 'notes' => 'Laptop dipindahkan dari Marketing ke Ruang IT.', 'transaction_date' => '2026-10-01 09:15:00'],
        ];
    }

    public static function items(): array
    {
        $categories = collect(self::categories())->keyBy('id');
        $rooms = collect(self::rooms())->keyBy('id');
        $locations = collect(self::locations())->keyBy('id');
        $users = collect(self::users())->keyBy('id');
        $assignmentRows = self::assignmentRows();
        $maintenanceRows = self::maintenanceRows();
        $now = Carbon::now();

        return array_map(function (array $item) use ($categories, $rooms, $locations, $users, $assignmentRows, $maintenanceRows, $now) {
            $category = $categories->get($item['category_id']);
            $room = $rooms->get($item['room_id']);
            $location = $room ? $locations->get($room['location_id']) : null;

            $activeAssignment = collect($assignmentRows)->first(
                fn (array $assignment) => $assignment['item_id'] === $item['id'] && $assignment['returned_date'] === null,
            );

            $holder = $activeAssignment ? $users->get($activeAssignment['user_id']) : null;

            $activeService = collect($maintenanceRows)->first(
                fn (array $maintenance) => $maintenance['item_id'] === $item['id']
                    && in_array($maintenance['status'], ['pending', 'in_progress'], true),
            );

            $monthlyDepreciation = null;
            $bookValue = null;
            $elapsedMonths = null;
            $depreciationPercent = null;

            if (
                $item['item_type'] === 'asset'
                && $item['depreciation_method'] === 'straight_line'
                && (int) $item['useful_life_months'] > 0
            ) {
                $price = (float) $item['price'];
                $salvage = (float) $item['salvage_value'];
                $life = (int) $item['useful_life_months'];

                $monthlyDepreciation = ($price - $salvage) / $life;
                $purchaseDate = Carbon::parse($item['purchase_date']);
                $elapsedMonths = min((int) $purchaseDate->diffInMonths($now), $life);
                $bookValue = max($price - ($monthlyDepreciation * $elapsedMonths), $salvage);
                $depreciationPercent = $price > $salvage
                    ? min(100, max(0, (($price - $bookValue) / ($price - $salvage)) * 100))
                    : 100;
            }

            $isConsumable = $item['item_type'] === 'consumable';

            return array_merge($item, [
                'category_code' => $category['code'] ?? 'UNK',
                'category_name' => $category['name'] ?? 'Tanpa Kategori',
                'room_name' => $room['name'] ?? 'Belum ditempatkan',
                'room_code' => $room['room_code'] ?? null,
                'location_name' => $location['name'] ?? 'Belum ditempatkan',
                'floor' => $room['floor'] ?? null,
                'location_id' => $room['location_id'] ?? null,
                'holder_id' => $holder['id'] ?? null,
                'holder_name' => $holder['name'] ?? null,
                'assigned_since' => $activeAssignment['assigned_date'] ?? null,
                'service_status' => $activeService['status'] ?? null,
                'in_service' => $activeService !== null,
                'monthly_depreciation' => $monthlyDepreciation,
                'book_value' => $bookValue,
                'elapsed_months' => $elapsedMonths,
                'depreciation_percent' => $depreciationPercent,
                'is_low_stock' => $isConsumable && (int) $item['stock'] <= (int) $item['min_stock'],
                'scan_url' => route('items.scan', ['item_code' => $item['item_code']]),
            ]);
        }, self::itemRows());
    }

    public static function item(string $itemCode): ?array
    {
        foreach (self::items() as $item) {
            if (strcasecmp($item['item_code'], $itemCode) === 0) {
                return $item;
            }
        }

        return null;
    }

    public static function filterItems(array $filters = []): array
    {
        $items = self::items();
        $query = strtolower(trim((string) ($filters['q'] ?? '')));

        return array_values(array_filter($items, function (array $item) use ($filters, $query) {
            if ($query !== '') {
                $haystack = strtolower(implode(' ', [
                    $item['item_code'],
                    $item['name'],
                    (string) $item['serial_number'],
                    $item['category_name'],
                    $item['room_name'],
                ]));

                if (! str_contains($haystack, $query)) {
                    return false;
                }
            }

            foreach ([
                'category' => 'category_id',
                'room' => 'room_id',
                'type' => 'item_type',
                'condition' => 'item_condition',
            ] as $filterKey => $itemKey) {
                $value = $filters[$filterKey] ?? null;

                if ($value !== null && $value !== '' && (string) $item[$itemKey] !== (string) $value) {
                    return false;
                }
            }

            return true;
        }));
    }

    public static function assignments(?int $itemId = null): array
    {
        $items = collect(self::items())->keyBy('id');
        $users = collect(self::users())->keyBy('id');

        $assignments = array_map(function (array $assignment) use ($items, $users) {
            $item = $items->get($assignment['item_id']);
            $user = $users->get($assignment['user_id']);

            return array_merge($assignment, [
                'item_code' => $item['item_code'] ?? '-',
                'item_name' => $item['name'] ?? '-',
                'user_name' => $user['name'] ?? '-',
                'department' => $user['department'] ?? '-',
                'is_active' => $assignment['returned_date'] === null,
            ]);
        }, self::assignmentRows());

        if ($itemId !== null) {
            $assignments = array_values(array_filter(
                $assignments,
                fn (array $assignment) => $assignment['item_id'] === $itemId,
            ));
        }

        usort($assignments, fn (array $a, array $b) => strcmp($b['assigned_date'], $a['assigned_date']));

        return $assignments;
    }

    public static function maintenances(?int $itemId = null): array
    {
        $items = collect(self::items())->keyBy('id');
        $users = collect(self::users())->keyBy('id');

        $maintenances = array_map(function (array $maintenance) use ($items, $users) {
            $item = $items->get($maintenance['item_id']);
            $reporter = $users->get($maintenance['reported_by']);

            return array_merge($maintenance, [
                'item_code' => $item['item_code'] ?? '-',
                'item_name' => $item['name'] ?? '-',
                'item_condition' => $item['item_condition'] ?? null,
                'room_name' => $item['room_name'] ?? '-',
                'reporter_name' => $reporter['name'] ?? '-',
                'status_label' => maintenance_status_label($maintenance['status']),
            ]);
        }, self::maintenanceRows());

        if ($itemId !== null) {
            $maintenances = array_values(array_filter(
                $maintenances,
                fn (array $maintenance) => $maintenance['item_id'] === $itemId,
            ));
        }

        usort($maintenances, fn (array $a, array $b) => strcmp($b['service_date'], $a['service_date']));

        return $maintenances;
    }

    public static function transactions(?int $itemId = null, ?int $limit = null): array
    {
        $items = collect(self::items())->keyBy('id');
        $rooms = collect(self::rooms())->keyBy('id');
        $users = collect(self::users())->keyBy('id');

        $transactions = array_map(function (array $transaction) use ($items, $rooms, $users) {
            $item = $items->get($transaction['item_id']);
            $fromRoom = $transaction['from_room_id'] ? $rooms->get($transaction['from_room_id']) : null;
            $toRoom = $transaction['to_room_id'] ? $rooms->get($transaction['to_room_id']) : null;
            $user = $transaction['user_id'] ? $users->get($transaction['user_id']) : null;

            return array_merge($transaction, [
                'item_code' => $item['item_code'] ?? '-',
                'item_name' => $item['name'] ?? '-',
                'from_room_name' => $fromRoom['name'] ?? null,
                'to_room_name' => $toRoom['name'] ?? null,
                'user_name' => $user['name'] ?? 'Sistem',
                'type_label' => transaction_type_label($transaction['transaction_type']),
            ]);
        }, self::transactionRows());

        if ($itemId !== null) {
            $transactions = array_values(array_filter(
                $transactions,
                fn (array $transaction) => $transaction['item_id'] === $itemId,
            ));
        }

        usort($transactions, fn (array $a, array $b) => strcmp($b['transaction_date'], $a['transaction_date']));

        return $limit ? array_slice($transactions, 0, $limit) : $transactions;
    }

    public static function dashboard(): array
    {
        $items = self::items();
        $assets = collect($items)->where('item_type', 'asset');
        $consumables = collect($items)->where('item_type', 'consumable');
        $lowStock = $consumables
            ->filter(fn (array $item) => $item['is_low_stock'])
            ->sortBy('stock')
            ->values()
            ->all();
        $maintenances = self::maintenances();
        $activeServices = collect($maintenances)
            ->whereIn('status', ['pending', 'in_progress'])
            ->sortBy('service_date')
            ->values()
            ->all();
        $activeAssignments = collect(self::assignments())
            ->where('is_active', true)
            ->values()
            ->all();

        $conditionCounts = [];
        $assetTotal = max($assets->count(), 1);

        foreach (['baik', 'rusak_ringan', 'rusak_berat', 'hilang'] as $condition) {
            $count = $assets->where('item_condition', $condition)->count();
            $conditionCounts[] = [
                'key' => $condition,
                'label' => condition_label($condition),
                'count' => $count,
                'percent' => round(($count / $assetTotal) * 100, 1),
            ];
        }

        $categoryBreakdown = collect(self::categories())
            ->map(function (array $category) use ($assets) {
                $categoryAssets = $assets->where('category_id', $category['id']);

                return [
                    'id' => $category['id'],
                    'code' => $category['code'],
                    'name' => $category['name'],
                    'count' => $categoryAssets->count(),
                    'book_value' => (float) $categoryAssets->sum('book_value'),
                ];
            })
            ->sortByDesc('count')
            ->values()
            ->all();

        return [
            'stats' => [
                'total_assets' => $assets->count(),
                'total_items' => count($items),
                'consumable_stock' => (int) $consumables->sum('stock'),
                'consumable_types' => $consumables->count(),
                'low_stock' => count($lowStock),
                'in_service' => count($activeServices),
                'book_value' => (float) $assets->sum('book_value'),
                'assigned' => count($activeAssignments),
            ],
            'lowStock' => $lowStock,
            'activeServices' => $activeServices,
            'recentTransactions' => self::transactions(null, 6),
            'conditionCounts' => $conditionCounts,
            'categoryBreakdown' => $categoryBreakdown,
            'categoryMax' => max(array_column($categoryBreakdown, 'count') ?: [1]),
            'activeAssignments' => $activeAssignments,
        ];
    }

    public static function locationsWithCounts(): array
    {
        $rooms = self::rooms();
        $items = self::items();

        return array_map(function (array $location) use ($rooms, $items) {
            $locationRooms = array_filter(
                $rooms,
                fn (array $room) => $room['location_id'] === $location['id'],
            );
            $roomIds = array_column($locationRooms, 'id');
            $locationItems = array_filter(
                $items,
                fn (array $item) => in_array($item['room_id'], $roomIds, true),
            );

            return array_merge($location, [
                'room_count' => count($locationRooms),
                'item_count' => count($locationItems),
                'asset_count' => count(array_filter(
                    $locationItems,
                    fn (array $item) => $item['item_type'] === 'asset',
                )),
            ]);
        }, self::locations());
    }

    public static function roomsWithCounts(?int $locationId = null): array
    {
        $locations = collect(self::locations())->keyBy('id');
        $items = self::items();
        $rooms = self::rooms();

        if ($locationId !== null) {
            $rooms = array_values(array_filter(
                $rooms,
                fn (array $room) => $room['location_id'] === $locationId,
            ));
        }

        return array_map(function (array $room) use ($locations, $items) {
            $roomItems = array_filter($items, fn (array $item) => $item['room_id'] === $room['id']);

            return array_merge($room, [
                'location_name' => $locations->get($room['location_id'])['name'] ?? '-',
                'item_count' => count($roomItems),
                'asset_count' => count(array_filter(
                    $roomItems,
                    fn (array $item) => $item['item_type'] === 'asset',
                )),
            ]);
        }, $rooms);
    }

    public static function categoriesWithCounts(): array
    {
        $items = self::items();

        return array_map(function (array $category) use ($items) {
            $categoryItems = array_filter(
                $items,
                fn (array $item) => $item['category_id'] === $category['id'],
            );

            return array_merge($category, [
                'item_count' => count($categoryItems),
                'asset_count' => count(array_filter(
                    $categoryItems,
                    fn (array $item) => $item['item_type'] === 'asset',
                )),
                'consumable_count' => count(array_filter(
                    $categoryItems,
                    fn (array $item) => $item['item_type'] === 'consumable',
                )),
                'book_value' => (float) collect($categoryItems)->sum('book_value'),
            ]);
        }, self::categories());
    }

    public static function usersWithCounts(): array
    {
        $assignments = collect(self::assignments())->where('is_active', true);

        return array_map(function (array $user) use ($assignments) {
            $userAssignments = $assignments->where('user_id', $user['id'])->values();

            return array_merge($user, [
                'assigned_count' => $userAssignments->count(),
                'assigned_items' => $userAssignments->pluck('item_code')->all(),
            ]);
        }, self::users());
    }

    public static function labelItems(): array
    {
        return array_map(fn (array $item) => [
            'code' => $item['item_code'],
            'name' => $item['name'],
            'room' => $item['room_name'],
            'category' => $item['category_name'],
            'type' => $item['item_type'],
            'condition' => $item['item_condition'],
        ], self::items());
    }

    public static function scanSamples(): array
    {
        return array_map(fn (array $item) => [
            'code' => $item['item_code'],
            'name' => $item['name'],
            'room' => $item['room_name'],
            'type' => $item['item_type'],
            'url' => route('items.show', ['item_code' => $item['item_code']]),
        ], self::items());
    }
}
