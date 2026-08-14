<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function __construct(private readonly TransaksiService $transaksiService)
    {
    }

    /**
     * Tampilkan Halaman Utama Kasir POS.
     */
    public function index(Request $request)
    {
        $kategori = KategoriProduk::orderBy('nama_kategori')->get();

        $produk = Produk::with('kategori')
            ->aktif()
            ->orderBy('nama_produk')
            ->get()
            ->map(function ($item) {
                $item->gambar_url = $item->gambar_url;
                return $item;
            });

        $riwayatTransaksi = Transaksi::with(['kasir', 'detailTransaksi.produk', 'pembayaran'])
            ->latest()
            ->take(50)
            ->get();

        return view('kasir.index', compact('kategori', 'produk', 'riwayatTransaksi'));
    }

    /**
     * Proses Simpan Transaksi Penjualan (Checkout).
     */
    public function store(Request $request)
    {
        $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.id'        => 'required|exists:produk,id',
            'items.*.qty'       => 'required|integer|min:1',
            'items.*.harga'     => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:cash,qris',
            'jumlah_dibayar'    => 'required|numeric|min:0',
        ], [
            'items.required'             => 'Keranjang belanja tidak boleh kosong.',
            'items.min'                  => 'Keranjang belanja tidak boleh kosong.',
            'metode_pembayaran.required' => 'Pilih metode pembayaran.',
            'metode_pembayaran.in'       => 'Metode pembayaran tidak valid.',
            'jumlah_dibayar.required'    => 'Nominal pembayaran wajib diisi.',
        ]);

        try {
            $transaksi = $this->transaksiService->createTransaction(
                items:            $request->items,
                metodePembayaran: $request->metode_pembayaran,
                jumlahDibayar:    (float) $request->jumlah_dibayar,
                userId:           auth()->id()
            );

            $transaksi->load(['kasir', 'detailTransaksi.produk', 'pembayaran']);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses!',
                'data'    => $transaksi,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Detail Transaksi untuk Struk (JSON).
     */
    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['kasir', 'detailTransaksi.produk', 'pembayaran']);

        return response()->json([
            'success' => true,
            'data'    => $transaksi,
        ]);
    }

    /**
     * Tampilan Khusus Cetak Struk (Print View).
     */
    public function printReceipt(Transaksi $transaksi)
    {
        $transaksi->load(['kasir', 'detailTransaksi.produk', 'pembayaran']);

        return view('kasir.print', compact('transaksi'));
    }
}
