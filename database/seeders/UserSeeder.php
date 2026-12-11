<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('demo12345');

        $users = [
            ['name' => 'Admin GA / IT', 'email' => 'admin@inventori.test', 'department' => 'General Affairs', 'role' => User::ROLE_ADMIN],
            ['name' => 'Siti Rahmawati', 'email' => 'siti.finance@inventori.test', 'department' => 'Finance', 'role' => User::ROLE_FINANCE],
            ['name' => 'Budi Santoso', 'email' => 'budi.it@inventori.test', 'department' => 'Information Technology', 'role' => User::ROLE_STAFF],
            ['name' => 'Rina Wulandari', 'email' => 'rina.marketing@inventori.test', 'department' => 'Marketing', 'role' => User::ROLE_STAFF],
            ['name' => 'Andi Pratama', 'email' => 'andi.ops@inventori.test', 'department' => 'Operational', 'role' => User::ROLE_STAFF],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.it@inventori.test', 'department' => 'Information Technology', 'role' => User::ROLE_ADMIN],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user + ['password' => $password]);
        }
    }
}
