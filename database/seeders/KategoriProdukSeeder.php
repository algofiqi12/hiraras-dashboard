<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriProduk;

class KategoriProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Kopi'],
            ['nama_kategori' => 'Non-Kopi'],
            ['nama_kategori' => 'Snack & Makanan'],
            ['nama_kategori' => 'Minuman Segar'],
        ];

        foreach ($kategori as $item) {
            KategoriProduk::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}
