<?php

namespace Tests\Feature;

use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProdukUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_produk_with_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $kategori = KategoriProduk::create(['nama_kategori' => 'Kopi']);

        $file = UploadedFile::fake()->image('latte.jpg', 400, 400);

        $response = $this->actingAs($admin)->postJson('/produk', [
            'nama_produk' => 'Espresso Hot',
            'kategori_id' => $kategori->id,
            'harga'       => 20000,
            'stok'        => 50,
            'status'      => 'aktif',
            'gambar'      => $file,
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $produk = Produk::first();
        $this->assertNotNull($produk);
        $this->assertNotNull($produk->gambar);

        Storage::disk('public')->assertExists($produk->gambar);
    }

    public function test_admin_can_update_produk_with_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $kategori = KategoriProduk::create(['nama_kategori' => 'Kopi']);

        $produk = Produk::create([
            'nama_produk' => 'Cold Brew',
            'kategori_id' => $kategori->id,
            'harga'       => 25000,
            'stok'        => 30,
            'status'      => 'aktif',
        ]);

        $file = UploadedFile::fake()->image('coldbrew.png', 400, 400);

        $response = $this->actingAs($admin)->putJson("/produk/{$produk->id}", [
            'nama_produk' => 'Cold Brew Special',
            'kategori_id' => $kategori->id,
            'harga'       => 28000,
            'stok'        => 30,
            'status'      => 'aktif',
            'gambar'      => $file,
        ]);

        $response->assertOk();

        $produk->refresh();
        $this->assertNotNull($produk->gambar);
        Storage::disk('public')->assertExists($produk->gambar);
    }
}
