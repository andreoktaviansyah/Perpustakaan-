<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder Admin
        User::create([
            'name' => 'Rayhan Haris',
            'email' => 'admin@perpustakaan.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Seeder Petugas
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@perpustakaan.com',
            'password' => bcrypt('petugas123'),
            'role' => 'petugas',
        ]);
    }
}
