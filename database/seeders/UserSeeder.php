<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        User::firstOrCreate(
    ['email' => 'admin@example.com'], // cek berdasarkan email
    [
        'name' => 'Admin User',
        'password' => Hash::make('password'),
        'role' => 'admin',
    ]
);

User::firstOrCreate(
    ['email' => 'user@example.com'],
    [
        'name' => 'Regular User',
        'password' => Hash::make('password'),
        'role' => 'user',
    ]
);

    }
}
