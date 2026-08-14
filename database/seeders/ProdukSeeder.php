<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\KategoriProduk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kopi      = KategoriProduk::where('nama_kategori', 'Kopi')->first();
        $nonKopi   = KategoriProduk::where('nama_kategori', 'Non-Kopi')->first();
        $snack     = KategoriProduk::where('nama_kategori', 'Snack & Makanan')->first();
        $segar     = KategoriProduk::where('nama_kategori', 'Minuman Segar')->first();

        $produk = [
            // Kopi
            ['kategori_id' => $kopi->id,    'nama_produk' => 'Espresso',            'harga' => 18000,  'stok' => 100, 'status' => 'aktif'],
            ['kategori_id' => $kopi->id,    'nama_produk' => 'Americano',           'harga' => 20000,  'stok' => 100, 'status' => 'aktif'],
            ['kategori_id' => $kopi->id,    'nama_produk' => 'Cappuccino',          'harga' => 25000,  'stok' => 100, 'status' => 'aktif'],
            ['kategori_id' => $kopi->id,    'nama_produk' => 'Latte',               'harga' => 27000,  'stok' => 100, 'status' => 'aktif'],
            ['kategori_id' => $kopi->id,    'nama_produk' => 'Caramel Macchiato',   'harga' => 32000,  'stok' => 80,  'status' => 'aktif'],
            ['kategori_id' => $kopi->id,    'nama_produk' => 'V60 Pour Over',       'harga' => 30000,  'stok' => 60,  'status' => 'aktif'],

            // Non-Kopi
            ['kategori_id' => $nonKopi->id, 'nama_produk' => 'Matcha Latte',        'harga' => 28000,  'stok' => 80,  'status' => 'aktif'],
            ['kategori_id' => $nonKopi->id, 'nama_produk' => 'Chocolate Milk',      'harga' => 25000,  'stok' => 80,  'status' => 'aktif'],
            ['kategori_id' => $nonKopi->id, 'nama_produk' => 'Taro Latte',          'harga' => 28000,  'stok' => 60,  'status' => 'aktif'],
            ['kategori_id' => $nonKopi->id, 'nama_produk' => 'Chai Tea Latte',      'harga' => 26000,  'stok' => 60,  'status' => 'aktif'],

            // Snack & Makanan
            ['kategori_id' => $snack->id,   'nama_produk' => 'Croissant',           'harga' => 22000,  'stok' => 40,  'status' => 'aktif'],
            ['kategori_id' => $snack->id,   'nama_produk' => 'Banana Bread',        'harga' => 20000,  'stok' => 30,  'status' => 'aktif'],
            ['kategori_id' => $snack->id,   'nama_produk' => 'Sandwich Club',       'harga' => 35000,  'stok' => 25,  'status' => 'aktif'],
            ['kategori_id' => $snack->id,   'nama_produk' => 'Waffle',              'harga' => 30000,  'stok' => 30,  'status' => 'aktif'],

            // Minuman Segar
            ['kategori_id' => $segar->id,   'nama_produk' => 'Lemon Squash',        'harga' => 20000,  'stok' => 70,  'status' => 'aktif'],
            ['kategori_id' => $segar->id,   'nama_produk' => 'Es Kelapa Muda',      'harga' => 18000,  'stok' => 50,  'status' => 'aktif'],
            ['kategori_id' => $segar->id,   'nama_produk' => 'Strawberry Mojito',   'harga' => 25000,  'stok' => 50,  'status' => 'aktif'],
        ];

        foreach ($produk as $item) {
            Produk::updateOrCreate(
                ['nama_produk' => $item['nama_produk'], 'kategori_id' => $item['kategori_id']],
                $item
            );
        }
    }
}
