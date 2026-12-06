<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Perpustakaan Taman Barang',
                'email' => 'admin@perpus-tamanbarang.local',
                'password' => Hash::make('perpus123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['username' => 'petugas1'],
            [
                'name' => 'Petugas Layanan 01',
                'email' => 'petugas1@perpus-tamanbarang.local',
                'password' => Hash::make('tamanbarang0987'),
                'role' => 'petugas',
                'is_active' => true,
            ]
        );
    }
}
