<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pkbm.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => true,
            ],
        );

        User::updateOrCreate(
            ['email' => 'tutor@example.com'],
            [
                'name' => 'Tutor User',
                'password' => Hash::make('password'),
                'role' => 'tutor',
                'status' => true,
            ],
        );

        User::updateOrCreate(
            ['email' => 'siswa@example.com'],
            [
                'name' => 'Siswa User',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'status' => true,
            ],
        );
    }
}
