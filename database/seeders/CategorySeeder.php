<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['code' => 'LPT', 'name' => 'Laptop & Komputer', 'description' => 'Laptop, PC, dan perangkat komputasi portabel.'],
            ['code' => 'MNT', 'name' => 'Monitor & Display', 'description' => 'Monitor, layar, dan perangkat display.'],
            ['code' => 'MEB', 'name' => 'Mebel & Furnitur', 'description' => 'Meja, kursi, lemari, dan furnitur kantor.'],
            ['code' => 'ATK', 'name' => 'Alat Tulis Kantor', 'description' => 'Barang habis pakai untuk kebutuhan administrasi.'],
            ['code' => 'ELK', 'name' => 'Elektronik', 'description' => 'Proyektor, printer, AC, dan perangkat elektronik lain.'],
            ['code' => 'KND', 'name' => 'Kendaraan', 'description' => 'Kendaraan operasional perusahaan.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['code' => $category['code']], $category);
        }
    }
}
