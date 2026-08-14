<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Http\Requests\ProdukRequest;
use App\Traits\HandlesFileUploads;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    use HandlesFileUploads;

    /**
     * Tampilkan halaman kelola produk & data JSON AJAX.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Produk::with('kategori')->latest();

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
                'data'    => $produk
            ]);
        }

        $kategori = KategoriProduk::orderBy('nama_kategori')->get();
        return view('produk.index', compact('kategori'));
    }

    /**
     * Simpan produk baru.
     */
    public function store(ProdukRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadFile($request->file('gambar'), 'produk');
        }

        $produk = Produk::create($data);
        
        if ($produk->stok > 0) {
            \App\Models\StokLog::create([
                'produk_id'        => $produk->id,
                'user_id'          => auth()->id(),
                'jumlah_perubahan' => $produk->stok,
                'tipe'             => 'penyesuaian_manual',
                'keterangan'       => 'Stok awal produk baru',
            ]);
        }

        $produk->load('kategori');
        $produk->gambar_url = $produk->gambar_url;

        return response()->json([
            'success' => true,
            'message' => 'Produk baru berhasil ditambahkan!',
            'data'    => $produk
        ]);
    }

    /**
     * Ambil detail produk.
     */
    public function show(Produk $produk)
    {
        $produk->load('kategori');
        $produk->gambar_url = $produk->gambar_url;

        return response()->json([
            'success' => true,
            'data'    => $produk
        ]);
    }

    /**
     * Update data produk.
     */
    public function update(ProdukRequest $request, Produk $produk)
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadFile($request->file('gambar'), 'produk', $produk->gambar);
        }

        $produk->update($data);
        $produk->load('kategori');
        $produk->gambar_url = $produk->gambar_url;

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil diperbarui!',
            'data'    => $produk
        ]);
    }

    /**
     * Hapus produk.
     */
    public function destroy(Produk $produk)
    {
        $this->deleteFileIfExists($produk->gambar);

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus!'
        ]);
    }

    /**
     * Penyesuaian stok produk secara cepat (restock).
     */
    public function adjustStock(Request $request, Produk $produk)
    {
        $request->validate([
            'stok' => 'required|integer|min:0',
        ], [
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.integer'  => 'Stok harus berupa bilangan bulat.',
            'stok.min'      => 'Stok minimal 0.',
        ]);

        $stokAwal = $produk->stok;
        $selisih = $request->stok - $stokAwal;

        $produk->update(['stok' => $request->stok]);

        if ($selisih != 0) {
            \App\Models\StokLog::create([
                'produk_id'        => $produk->id,
                'user_id'          => auth()->id(),
                'jumlah_perubahan' => $selisih,
                'tipe'             => 'penyesuaian_manual',
                'keterangan'       => "Penyesuaian manual (dari {$stokAwal} ke {$request->stok})",
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Stok produk berhasil diperbarui menjadi ' . $produk->stok . ' item!',
            'data'    => $produk
        ]);
    }

    /**
     * Ambil riwayat stok produk.
     */
    public function stockLogs(Produk $produk)
    {
        $logs = $produk->stokLogs()->with('user')->get();

        return response()->json([
            'success' => true,
            'data'    => $logs
        ]);
    }
}
