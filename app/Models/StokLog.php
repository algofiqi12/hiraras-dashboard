<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokLog extends Model
{
    use HasFactory;

    protected $table = 'stok_logs';

    protected $fillable = [
        'produk_id',
        'user_id',
        'jumlah_perubahan',
        'tipe',
        'keterangan',
    ];

    /**
     * Relasi ke Produk.
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    /**
     * Relasi ke User (Kasir/Admin).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
