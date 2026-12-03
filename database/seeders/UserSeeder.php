<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['nama' => 'Admin Satu', 'email' => 'admin1@simakam.test', 'role' => User::ROLE_ADMIN],
            ['nama' => 'Admin Dua', 'email' => 'admin2@simakam.test', 'role' => User::ROLE_ADMIN],
            ['nama' => 'Petugas Satu', 'email' => 'petugas@simakam.test', 'role' => User::ROLE_PETUGAS],
            ['nama' => 'Keluarga Santoso', 'email' => 'santoso@simakam.test', 'role' => User::ROLE_AHLI_WARIS],
            ['nama' => 'Keluarga Aminah', 'email' => 'aminah@simakam.test', 'role' => User::ROLE_AHLI_WARIS],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [...$data, 'password' => Hash::make('password')]
            );
        }
    }
}
