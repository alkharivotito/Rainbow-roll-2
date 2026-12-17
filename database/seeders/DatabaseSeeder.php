<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Barang;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Demo (sesuai Lampiran F)
        User::create([
            'nama' => 'Pelanggan Demo1',
            'nomer_telepon' => '081234567890',
            'password' => Hash::make('pelanggan123'),
            'role' => 'pelanggan',
        ]);
        User::create([
            'nama' => 'Kasir Toko',
            'nomer_telepon' => 'kasir',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);
        User::create([
            'nama' => 'Manager Toko',
            'nomer_telepon' => 'manager',
            'password' => Hash::make('manager123'),
            'role' => 'manajer',
        ]);

        // Produk Awal (sesuai Lampiran F)
        $produk = [
            ['nama' => 'Rainbow Snack Roll Original', 'harga_beli' => 7000, 'harga_jual' => 15000, 'deskripsi' => 'Gulungan snack renyah berlapis warna pelangi dengan rasa vanila lembut.'],
            ['nama' => 'Rainbow Snack Roll Cokelat', 'harga_beli' => 10500, 'harga_jual' => 17000, 'deskripsi' => 'Rainbow roll dengan isian cokelat leleh yang manis dan gurih.'],
            ['nama' => 'Rainbow Snack Roll Keju', 'harga_beli' => 11000, 'harga_jual' => 18000, 'deskripsi' => 'Perpaduan keju gurih dan tekstur renyah dalam gulungan warna-warni.'],
            ['nama' => 'Rainbow Snack Roll Strawberry', 'harga_beli' => 10500, 'harga_jual' => 17000, 'deskripsi' => 'Isian selai stroberi segar dengan aroma manis yang khas.'],
        ];

        foreach ($produk as $p) {
            Barang::create($p);
        }
    }
}