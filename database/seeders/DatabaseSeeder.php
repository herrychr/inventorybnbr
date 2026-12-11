<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            RoomSeeder::class,
            CategorySeeder::class,
            UserSeeder::class,
            EmployeeSeeder::class,
            ItemSeeder::class,
            AssetAssignmentSeeder::class,
            AssetMaintenanceSeeder::class,
            InventoryTransactionSeeder::class,
        ]);
    }
}
