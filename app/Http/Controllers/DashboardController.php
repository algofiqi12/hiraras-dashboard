<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\KategoriProduk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Tampilkan Halaman Dashboard Utama.
     */
    public function index()
    {
        $today = Carbon::today();

        // Satu query untuk total & jumlah transaksi hari ini
        $statsHariIni = Transaksi::where('status', 'selesai')
            ->whereDate('created_at', $today)
            ->selectRaw('SUM(total) as penjualan, COUNT(*) as jumlah')
            ->first();

        $penjualanHariIni = (float) ($statsHariIni->penjualan ?? 0);
        $transaksiHariIni = (int) ($statsHariIni->jumlah ?? 0);

        $produkCount      = Produk::count();
        $kategoriCount    = KategoriProduk::count();
        $userCount        = User::count();
        $stokRendahCount  = Produk::where('stok', '<=', 10)->count();
        $stokRendahList   = Produk::with('kategori')->where('stok', '<=', 10)->orderBy('stok')->take(5)->get();

        $produkTerbaru    = Produk::with('kategori')->latest()->take(5)->get();
        $transaksiTerbaru = Transaksi::with('kasir')->latest()->take(5)->get();
        $kategoriData     = KategoriProduk::withCount('produk')->get();

        return view('dashboard', compact(
            'penjualanHariIni',
            'transaksiHariIni',
            'produkCount',
            'kategoriCount',
            'userCount',
            'stokRendahCount',
            'stokRendahList',
            'produkTerbaru',
            'transaksiTerbaru',
            'kategoriData'
        ));
    }

    /**
     * Data JSON untuk Chart Tren Penjualan 7 Hari Terakhir & Distribusi Kategori.
     * Dioptimasi: mengganti 14 loop query menjadi 1 query agregat groupBy.
     */
    public function chartData()
    {
        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $endDate   = Carbon::now()->endOfDay();

        // Satu query agregat untuk seluruh 7 hari terakhir
        $salesData = Transaksi::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total_sales'),
                DB::raw('COUNT(*) as total_count')
            )
            ->where('status', 'selesai')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get()
            ->keyBy('date');

        $dates  = collect();
        $totals = collect();
        $counts = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date    = Carbon::now()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $dates->push($date->format('d M'));

            $record = $salesData->get($dateStr);
            $totals->push($record ? (float) $record->total_sales : 0.0);
            $counts->push($record ? (int) $record->total_count : 0);
        }

        // Distribusi Kategori
        $kategoriData  = KategoriProduk::withCount('produk')->get();
        $kategoriLabels = $kategoriData->pluck('nama_kategori');
        $kategoriCounts = $kategoriData->pluck('produk_count');

        return response()->json([
            'success' => true,
            'data'    => [
                'sales_chart' => [
                    'labels' => $dates,
                    'totals' => $totals,
                    'counts' => $counts,
                ],
                'category_chart' => [
                    'labels' => $kategoriLabels,
                    'counts' => $kategoriCounts,
                ]
            ]
        ]);
    }
}
