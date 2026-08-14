<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use App\Http\Requests\KategoriRequest;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Tampilkan halaman kategori & data JSON AJAX.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $kategori = KategoriProduk::withCount('produk')->latest()->get();
            return response()->json([
                'success' => true,
                'data'    => $kategori
            ]);
        }

        return view('kategori.index');
    }

    /**
     * Simpan kategori baru.
     */
    public function store(KategoriRequest $request)
    {
        $kategori = KategoriProduk::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori produk berhasil ditambahkan!',
            'data'    => $kategori
        ]);
    }

    /**
     * Ambil detail kategori untuk edit modal.
     */
    public function show(KategoriProduk $kategori)
    {
        return response()->json([
            'success' => true,
            'data'    => $kategori
        ]);
    }

    /**
     * Update kategori.
     */
    public function update(KategoriRequest $request, KategoriProduk $kategori)
    {
        $kategori->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori produk berhasil diperbarui!',
            'data'    => $kategori
        ]);
    }

    /**
     * Hapus kategori.
     */
    public function destroy(KategoriProduk $kategori)
    {
        if ($kategori->produk()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori ini tidak dapat dihapus karena masih digunakan oleh produk!'
            ], 422);
        }

        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori produk berhasil dihapus!'
        ]);
    }
}
