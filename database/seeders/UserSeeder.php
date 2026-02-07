<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pelanggan;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@cateringmuim.com',
            'password' => Hash::make('admin123'),
            'level' => 'admin',
        ]);

        // Owner
        User::create([
            'name' => 'Owner Catering',
            'email' => 'owner@cateringmuim.com',
            'password' => Hash::make('owner123'),
            'level' => 'owner',
        ]);

        // Kurir 1
        User::create([
            'name' => 'Kurir Ahmad',
            'email' => 'kurir1@cateringmuim.com',
            'password' => Hash::make('kurir123'),
            'level' => 'kurir',
        ]);

        // Kurir 2
        User::create([
            'name' => 'Kurir Budi',
            'email' => 'kurir2@cateringmuim.com',
            'password' => Hash::make('kurir123'),
            'level' => 'kurir',
        ]);

        // Pelanggan Test
        Pelanggan::create([
            'nama_pelanggan' => 'Pelanggan Test',
            'email' => 'pelanggan@test.com',
            'password' => Hash::make('pelanggan123'),
            'telepon' => '081234567890',
            'alamat1' => 'Jl. Test No. 123',
        ]);
    }
}