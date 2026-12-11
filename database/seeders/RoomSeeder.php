<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $locations = Location::pluck('id', 'name');
        $rooms = [
            ['location' => 'Kantor Pusat Jakarta', 'room_code' => 'HQ-03-IT', 'name' => 'Ruang IT', 'floor' => 'Lantai 3', 'description' => 'Ruang kerja tim IT dan penyimpanan perangkat.'],
            ['location' => 'Kantor Pusat Jakarta', 'room_code' => 'HQ-02-MKT', 'name' => 'Marketing', 'floor' => 'Lantai 2', 'description' => 'Area kerja divisi marketing.'],
            ['location' => 'Kantor Pusat Jakarta', 'room_code' => 'HQ-02-FIN', 'name' => 'Finance', 'floor' => 'Lantai 2', 'description' => 'Area kerja divisi finance dan accounting.'],
            ['location' => 'Kantor Pusat Jakarta', 'room_code' => 'HQ-01-GDG', 'name' => 'Gudang Perlengkapan', 'floor' => 'Lantai 1', 'description' => 'Penyimpanan aset dan perlengkapan kantor.'],
            ['location' => 'Kantor Pusat Jakarta', 'room_code' => 'HQ-03-MTG', 'name' => 'Ruang Meeting Utama', 'floor' => 'Lantai 3', 'description' => 'Ruang meeting kapasitas 20 orang.'],
            ['location' => 'Kantor Pusat Jakarta', 'room_code' => 'HQ-01-SRV', 'name' => 'Ruang Server', 'floor' => 'Lantai 1', 'description' => 'Ruang server dan infrastruktur jaringan.'],
            ['location' => 'Cabang Bandung', 'room_code' => 'BDG-01-ATK', 'name' => 'Gudang ATK Bandung', 'floor' => 'Lantai 1', 'description' => 'Stok ATK cabang Bandung.'],
            ['location' => 'Gudang Cikarang', 'room_code' => 'CKR-01-GDG', 'name' => 'Gudang Cikarang', 'floor' => 'Lantai 1', 'description' => 'Gudang penyimpanan aset cadangan.'],
            ['location' => 'Kantor Pusat Jakarta', 'room_code' => 'HQ-01-PRK', 'name' => 'Area Parkir', 'floor' => 'Lantai 1', 'description' => 'Area parkir kendaraan operasional.'],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(['room_code' => $room['room_code']], [
                'location_id' => $locations[$room['location']],
                'name' => $room['name'],
                'floor' => $room['floor'],
                'description' => $room['description'],
            ]);
        }
    }
}
