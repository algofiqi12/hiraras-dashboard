<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'transaksi_id',
        'metode',
        'jumlah_dibayar',
        'kembalian',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'jumlah_dibayar' => 'decimal:2',
        'kembalian'      => 'decimal:2',
        'paid_at'        => 'datetime',
    ];

    /**
     * Relasi: pembayaran milik satu transaksi
     */
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }
}
