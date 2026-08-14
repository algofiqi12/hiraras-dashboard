<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Http\Requests\KategoriRequest;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * GET /api/kategori
     * List semua kategori.
     */
    public function index()
    {
        $kategori = KategoriProduk::withCount('produk')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori produk berhasil diambil',
            'data'    => $kategori
        ]);
    }

    /**
     * POST /api/kategori
     * Tambah kategori baru.
     */
    public function store(KategoriRequest $request)
    {
        $kategori = KategoriProduk::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori produk berhasil ditambahkan',
            'data'    => $kategori
        ], 201);
    }

    /**
     * GET /api/kategori/{id}
     * Detail kategori.
     */
    public function show($id)
    {
        $kategori = KategoriProduk::with('produk')->find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori berhasil diambil',
            'data'    => $kategori
        ]);
    }

    /**
     * PUT /api/kategori/{id}
     * Update kategori.
     */
    public function update(KategoriRequest $request, $id)
    {
        $kategori = KategoriProduk::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $kategori->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui',
            'data'    => $kategori
        ]);
    }

    /**
     * DELETE /api/kategori/{id}
     * Hapus kategori.
     */
    public function destroy($id)
    {
        $kategori = KategoriProduk::find($id);

        if (!$kategori) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        if ($kategori->produk()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori ini tidak dapat dihapus karena masih digunakan oleh produk'
            ], 422);
        }

        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
