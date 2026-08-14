<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'total',
        'jumlah_dibayar',
        'kembalian',
        'metode_pembayaran',
        'status',
    ];

    protected $casts = [
        'total'          => 'decimal:2',
        'jumlah_dibayar' => 'decimal:2',
        'kembalian'      => 'decimal:2',
    ];

    /**
     * Relasi: transaksi dilakukan oleh satu kasir (user)
     */
    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: transaksi memiliki banyak detail item
     */
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    /**
     * Relasi: transaksi memiliki satu pembayaran
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'transaksi_id');
    }
}
