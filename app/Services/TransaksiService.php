<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\StokLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiService
{
    /**
     * Proses pembuatan transaksi penjualan secara atomik.
     *
     * @param  array  $items            [{id, qty}, ...]
     * @param  string $metodePembayaran cash|qris
     * @param  float  $jumlahDibayar
     * @param  int    $userId           ID kasir yang sedang login
     * @return Transaksi
     *
     * @throws \Exception Jika stok tidak mencukupi, produk nonaktif, atau pembayaran kurang
     */
    public function createTransaction(
        array $items,
        string $metodePembayaran,
        float $jumlahDibayar,
        int $userId
    ): Transaksi {
        return DB::transaction(function () use ($items, $metodePembayaran, $jumlahDibayar, $userId) {
            $totalBelanja   = 0;
            $itemsToProcess = [];

            // 1. Verifikasi stok, status aktif, & hitung total belanja
            foreach ($items as $itemData) {
                /** @var Produk $produk */
                $produk = Produk::lockForUpdate()->find($itemData['id']);

                if (!$produk) {
                    throw new \Exception("Produk ID {$itemData['id']} tidak ditemukan.");
                }

                if ($produk->status !== 'aktif') {
                    throw new \Exception("Produk '{$produk->nama_produk}' sedang nonaktif.");
                }

                $qty = (int) $itemData['qty'];

                if ($produk->stok < $qty) {
                    throw new \Exception(
                        "Stok '{$produk->nama_produk}' tidak mencukupi! (Sisa stok: {$produk->stok})"
                    );
                }

                $subtotal      = $qty * $produk->harga;
                $totalBelanja += $subtotal;

                $itemsToProcess[] = [
                    'produk'       => $produk,
                    'qty'          => $qty,
                    'harga_satuan' => $produk->harga,
                    'subtotal'     => $subtotal,
                ];
            }

            // 2. Validasi jumlah dibayar untuk metode cash
            if ($metodePembayaran === 'cash' && $jumlahDibayar < $totalBelanja) {
                throw new \Exception(
                    'Uang pembayaran kurang! (Total: Rp ' . number_format($totalBelanja, 0, ',', '.') . ')'
                );
            }

            $jumlahDibayarFinal = $metodePembayaran === 'qris' ? $totalBelanja : $jumlahDibayar;
            $kembalian          = max(0, $jumlahDibayarFinal - $totalBelanja);

            // 3. Generate kode transaksi unik
            $kodeTrx = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            // 4. Buat record Transaksi
            $transaksi = Transaksi::create([
                'kode_transaksi'    => $kodeTrx,
                'user_id'           => $userId,
                'total'             => $totalBelanja,
                'jumlah_dibayar'    => $jumlahDibayarFinal,
                'kembalian'         => $kembalian,
                'metode_pembayaran' => $metodePembayaran,
                'status'            => 'selesai',
            ]);

            // 5. Buat Detail Transaksi, potong stok, & catat StokLog
            foreach ($itemsToProcess as $proc) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $proc['produk']->id,
                    'qty'          => $proc['qty'],
                    'harga_satuan' => $proc['harga_satuan'],
                    'subtotal'     => $proc['subtotal'],
                ]);

                $proc['produk']->decrement('stok', $proc['qty']);

                StokLog::create([
                    'produk_id'        => $proc['produk']->id,
                    'user_id'          => $userId,
                    'jumlah_perubahan' => -$proc['qty'],
                    'tipe'             => 'transaksi',
                    'keterangan'       => "Penjualan POS ({$kodeTrx})",
                ]);
            }

            // 6. Buat record Pembayaran
            Pembayaran::create([
                'transaksi_id'   => $transaksi->id,
                'metode'         => $metodePembayaran,
                'jumlah_dibayar' => $jumlahDibayarFinal,
                'kembalian'      => $kembalian,
                'status'         => 'berhasil',
                'paid_at'        => now(),
            ]);

            return $transaksi;
        });
    }
}
