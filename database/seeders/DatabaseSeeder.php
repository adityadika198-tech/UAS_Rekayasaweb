<?php

namespace Database\Seeders;

use App\Models\KendaraanParkir;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Parkir',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
        ]);

        KendaraanParkir::create([
            'nomor_plat' => 'B 1234 ABC',
            'jenis_kendaraan' => 'Mobil',
            'nama_pemilik' => 'Budi Santoso',
            'jam_masuk' => now()->subHours(5),
            'jam_keluar' => now()->subHours(2),
        ]);

        KendaraanParkir::create([
            'nomor_plat' => 'B 5678 DEF',
            'jenis_kendaraan' => 'Motor',
            'nama_pemilik' => 'Siti Rahma',
            'jam_masuk' => now()->subHours(3),
            'jam_keluar' => null,
        ]);

        KendaraanParkir::create([
            'nomor_plat' => 'F 9876 GHI',
            'jenis_kendaraan' => 'Mobil',
            'nama_pemilik' => 'Andi Pratama',
            'jam_masuk' => now()->subDay(),
            'jam_keluar' => now()->subDay()->addHours(4),
        ]);

        KendaraanParkir::create([
            'nomor_plat' => 'B 3456 JKL',
            'jenis_kendaraan' => 'Motor',
            'nama_pemilik' => 'Dewi Lestari',
            'jam_masuk' => now()->subHours(8),
            'jam_keluar' => now()->subHours(1),
        ]);

        KendaraanParkir::create([
            'nomor_plat' => 'A 1122 MNO',
            'jenis_kendaraan' => 'Mobil',
            'nama_pemilik' => 'Rizky Ramadhan',
            'jam_masuk' => now()->subHours(2),
            'jam_keluar' => null,
        ]);
    }
}
