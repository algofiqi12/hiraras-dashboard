<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
     * GET /api/dashboard/summary
     */
    public function summary()
    {
        $today = Carbon::today();

        // Satu query untuk total & jumlah transaksi hari ini
        $statsHariIni = Transaksi::where('status', 'selesai')
            ->whereDate('created_at', $today)
            ->selectRaw('SUM(total) as penjualan, COUNT(*) as jumlah')
            ->first();

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan data dashboard berhasil diambil',
            'data'    => [
                'penjualan_hari_ini' => (float) ($statsHariIni->penjualan ?? 0),
                'transaksi_hari_ini' => (int) ($statsHariIni->jumlah ?? 0),
                'total_produk'       => Produk::count(),
                'total_kategori'     => KategoriProduk::count(),
                'total_user'         => User::count(),
                'stok_rendah'        => Produk::where('stok', '<=', 10)->count(),
            ]
        ]);
    }

    /**
     * GET /api/dashboard/chart
     * Dioptimasi: mengganti 14 loop query menjadi 1 query agregat groupBy.
     */
    public function chart()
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

        $kategoriData = KategoriProduk::withCount('produk')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data grafik dashboard berhasil diambil',
            'data'    => [
                'sales_trend' => [
                    'labels' => $dates,
                    'totals' => $totals,
                    'counts' => $counts,
                ],
                'category_distribution' => [
                    'labels' => $kategoriData->pluck('nama_kategori'),
                    'counts' => $kategoriData->pluck('produk_count'),
                ]
            ]
        ]);
    }
}
