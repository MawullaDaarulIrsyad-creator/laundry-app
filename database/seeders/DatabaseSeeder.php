<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@laundry.test'],
            ['name' => 'Admin Laundry', 'password' => Hash::make('password')]
        );

        $kiloan = Kategori::firstOrCreate(['nama' => 'Cuci Kiloan']);
        $setrika = Kategori::firstOrCreate(['nama' => 'Setrika Saja']);

        $reguler = Layanan::firstOrCreate(
            ['kategori_id' => $kiloan->id, 'nama' => 'Cuci Reguler (3 hari)'],
            ['harga_per_kg' => 6000]
        );
        $express = Layanan::firstOrCreate(
            ['kategori_id' => $kiloan->id, 'nama' => 'Cuci Express (1 hari)'],
            ['harga_per_kg' => 10000]
        );
        Layanan::firstOrCreate(
            ['kategori_id' => $setrika->id, 'nama' => 'Setrika Reguler'],
            ['harga_per_kg' => 4000]
        );

        $budi = Pelanggan::firstOrCreate(
            ['no_hp' => '081234567890'],
            ['nama' => 'Budi Santoso', 'alamat' => 'Jl. Dago No. 10, Bandung']
        );
        $sari = Pelanggan::firstOrCreate(
            ['no_hp' => '081298765432'],
            ['nama' => 'Sari Wulandari', 'alamat' => 'Jl. Cihampelas No. 5, Bandung']
        );

        if (Pesanan::count() === 0) {
            Pesanan::create([
                'pelanggan_id' => $budi->id, 'layanan_id' => $reguler->id,
                'berat' => 3, 'total_harga' => 3 * $reguler->harga_per_kg,
                'status' => 'diproses', 'tanggal_masuk' => now()->toDateString(),
            ]);
            Pesanan::create([
                'pelanggan_id' => $sari->id, 'layanan_id' => $express->id,
                'berat' => 2.5, 'total_harga' => 2.5 * $express->harga_per_kg,
                'status' => 'diterima', 'tanggal_masuk' => now()->toDateString(),
            ]);
        }
    }
}