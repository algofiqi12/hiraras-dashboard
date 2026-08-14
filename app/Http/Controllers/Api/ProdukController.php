<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Http\Requests\ProdukRequest;
use App\Traits\HandlesFileUploads;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    use HandlesFileUploads;

    /**
     * GET /api/produk
     * List produk (support search query & filter kategori & status).
     */
    public function index(Request $request)
    {
        $query = Produk::with('kategori')->latest();

        if ($request->has('search') && !empty($request->search)) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kategori_id') && !empty($request->kategori_id)) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $produk = $query->get()->map(function ($item) {
            $item->gambar_url = $item->gambar_url;
            return $item;
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil',
            'data'    => $produk
        ]);
    }

    /**
     * POST /api/produk
     * Tambah produk baru.
     */
    public function store(ProdukRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadFile($request->file('gambar'), 'produk');
        }

        $produk = Produk::create($data);
        $produk->load('kategori');
        $produk->gambar_url = $produk->gambar_url;

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $produk
        ], 201);
    }

    /**
     * GET /api/produk/{id}
     * Detail produk.
     */
    public function show($id)
    {
        $produk = Produk::with('kategori')->find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->gambar_url = $produk->gambar_url;

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil',
            'data'    => $produk
        ]);
    }

    /**
     * PUT/POST /api/produk/{id}
     * Update produk.
     */
    public function update(ProdukRequest $request, $id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadFile($request->file('gambar'), 'produk', $produk->gambar);
        }

        $produk->update($data);
        $produk->load('kategori');
        $produk->gambar_url = $produk->gambar_url;

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data'    => $produk
        ]);
    }

    /**
     * DELETE /api/produk/{id}
     * Hapus produk.
     */
    public function destroy($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $this->deleteFileIfExists($produk->gambar);

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
