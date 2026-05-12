<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Barang;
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
        // Buat kategori
        $kategori = [
            ['nama' => 'Ayam', 'deskripsi' => 'Produk berbahan dasar ayam beku'],
            ['nama' => 'Seafood', 'deskripsi' => 'Produk laut beku'],
            ['nama' => 'Sapi', 'deskripsi' => 'Produk berbahan dasar daging sapi'],
            ['nama' => 'Sayuran', 'deskripsi' => 'Sayuran beku'],
            ['nama' => 'Siap Saji', 'deskripsi' => 'Makanan siap saji beku'],
        ];

        foreach ($kategori as $kat) {
            Kategori::create($kat);
        }

        // Buat barang contoh
        $barangs = [
            ['nama' => 'Ayam Bagian Dada', 'kategori_id' => 1, 'satuan' => 'kg', 'jumlah_stok' => 50, 'stok_minimum' => 10, 'harga_jual' => 75000, 'harga_beli' => 60000, 'lokasi_simpan' => 'Rak A1'],
            ['nama' => 'Ayam Bagian Paha', 'kategori_id' => 1, 'satuan' => 'kg', 'jumlah_stok' => 35, 'stok_minimum' => 10, 'harga_jual' => 65000, 'harga_beli' => 50000, 'lokasi_simpan' => 'Rak A2'],
            ['nama' => 'Udang Tiger', 'kategori_id' => 2, 'satuan' => 'kg', 'jumlah_stok' => 15, 'stok_minimum' => 5, 'harga_jual' => 150000, 'harga_beli' => 120000, 'lokasi_simpan' => 'Rak B1'],
            ['nama' => 'Ikan Salmon', 'kategori_id' => 2, 'satuan' => 'kg', 'jumlah_stok' => 8, 'stok_minimum' => 5, 'harga_jual' => 200000, 'harga_beli' => 160000, 'lokasi_simpan' => 'Rak B2'],
            ['nama' => 'Daging Sapi Premium', 'kategori_id' => 3, 'satuan' => 'kg', 'jumlah_stok' => 25, 'stok_minimum' => 5, 'harga_jual' => 180000, 'harga_beli' => 140000, 'lokasi_simpan' => 'Rak C1'],
            ['nama' => 'Wortel Potong', 'kategori_id' => 4, 'satuan' => 'kg', 'jumlah_stok' => 0, 'stok_minimum' => 5, 'harga_jual' => 25000, 'harga_beli' => 15000, 'lokasi_simpan' => 'Rak D1'],
            ['nama' => 'Brokoli Beku', 'kategori_id' => 4, 'satuan' => 'pack', 'jumlah_stok' => 18, 'stok_minimum' => 10, 'harga_jual' => 35000, 'harga_beli' => 22000, 'lokasi_simpan' => 'Rak D2'],
            ['nama' => 'Nugget Ayam', 'kategori_id' => 5, 'satuan' => 'pack', 'jumlah_stok' => 8, 'stok_minimum' => 10, 'harga_jual' => 45000, 'harga_beli' => 30000, 'lokasi_simpan' => 'Rak E1'],
            ['nama' => 'Bakso Sapi', 'kategori_id' => 5, 'satuan' => 'pack', 'jumlah_stok' => 12, 'stok_minimum' => 10, 'harga_jual' => 55000, 'harga_beli' => 40000, 'lokasi_simpan' => 'Rak E2'],
            ['nama' => 'Sotong Iris', 'kategori_id' => 2, 'satuan' => 'kg', 'jumlah_stok' => 3, 'stok_minimum' => 10, 'harga_jual' => 95000, 'harga_beli' => 75000, 'lokasi_simpan' => 'Rak B3'],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}
