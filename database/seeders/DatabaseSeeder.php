<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Plutonium',
            'email' => 'admin@plutonium.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create editor user
        User::create([
            'name' => 'Editor Cosplay',
            'email' => 'editor@plutonium.com',
            'password' => Hash::make('password123'),
            'role' => 'editor',
            'email_verified_at' => now(),
        ]);

        $this->call([
            // Tambah seeder lain jika ada
        ]);
    }
}
