<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['name' => 'Admin GA / IT', 'email' => 'admin@inventori.test'],
            ['name' => 'Siti Rahmawati', 'email' => 'siti.finance@inventori.test'],
            ['name' => 'Budi Santoso', 'email' => 'budi.it@inventori.test'],
            ['name' => 'Rina Wulandari', 'email' => 'rina.marketing@inventori.test'],
            ['name' => 'Andi Pratama', 'email' => 'andi.ops@inventori.test'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.it@inventori.test'],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['email' => strtolower($employee['email'])],
                ['name' => $employee['name']],
            );
        }
    }
}
