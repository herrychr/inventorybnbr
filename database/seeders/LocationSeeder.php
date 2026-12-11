<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['name' => 'Kantor Pusat Jakarta', 'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan'],
            ['name' => 'Cabang Bandung', 'address' => 'Jl. Asia Afrika No. 118, Bandung'],
            ['name' => 'Gudang Cikarang', 'address' => 'Kawasan Industri Jababeka Blok C, Cikarang'],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(['name' => $location['name']], $location);
        }
    }
}
