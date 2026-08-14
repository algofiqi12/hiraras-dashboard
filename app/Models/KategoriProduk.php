<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriProduk extends Model
{
    use HasFactory;

    protected $table = 'kategori_produk';

    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi: satu kategori memiliki banyak produk
     */
    public function produk()
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }
}
