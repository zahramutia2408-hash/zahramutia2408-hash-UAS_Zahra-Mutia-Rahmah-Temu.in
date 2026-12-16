<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $this->call(CategorySeeder::class);

        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Temu.in',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // Akun User
        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'User Temu.in',
                'password' => Hash::make('12345678'),
                'role' => 'user',
            ]
        );
    }
}