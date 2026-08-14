<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function __construct(private readonly TransaksiService $transaksiService)
    {
    }

    /**
     * GET /api/transaksi
     * List / Riwayat transaksi.
     * Kasir hanya melihat miliknya, Admin dapat memfilter berdasarkan user_id.
     */
    public function index(Request $request)
    {
        $query = Transaksi::with(['kasir', 'detailTransaksi.produk', 'pembayaran'])->latest();

        if ($request->has('tanggal') && !empty($request->tanggal)) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        } else {
            if ($request->has('user_id') && !empty($request->user_id)) {
                $query->where('user_id', $request->user_id);
            }
        }

        $transaksi = $query->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Daftar riwayat transaksi berhasil diambil',
            'data'    => $transaksi,
        ]);
    }

    /**
     * POST /api/transaksi
     * Buat transaksi baru dari API.
     */
    public function store(Request $request)
    {
        $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.id'        => 'required|exists:produk,id',
            'items.*.qty'       => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:cash,qris',
            'jumlah_dibayar'    => 'required|numeric|min:0',
        ]);

        try {
            $transaksi = $this->transaksiService->createTransaction(
                items:            $request->items,
                metodePembayaran: $request->metode_pembayaran,
                jumlahDibayar:    (float) $request->jumlah_dibayar,
                userId:           $request->user()->id
            );

            $transaksi->load(['kasir', 'detailTransaksi.produk', 'pembayaran']);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat',
                'data'    => $transaksi,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * GET /api/transaksi/{id}
     * Detail transaksi + item (untuk struk).
     */
    public function show($id)
    {
        $transaksi = Transaksi::with(['kasir', 'detailTransaksi.produk', 'pembayaran'])->find($id);

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail transaksi berhasil diambil',
            'data'    => $transaksi,
        ]);
    }
}
