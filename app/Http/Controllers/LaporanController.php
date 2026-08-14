<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\KategoriProduk;
use App\Exports\LaporanPenjualanExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Halaman Ringkasan Laporan & Penjualan.
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Query transaksi terfilter
        $transaksi = Transaksi::with(['kasir', 'pembayaran'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung Ringkasan Metrik
        $totalOmset = $transaksi->sum('total');
        $totalTransaksi = $transaksi->count();
        $rataRataTransaksi = $totalTransaksi > 0 ? $totalOmset / $totalTransaksi : 0;

        return view('laporan.index', compact(
            'transaksi',
            'startDate',
            'endDate',
            'totalOmset',
            'totalTransaksi',
            'rataRataTransaksi'
        ));
    }

    /**
     * Export Laporan Penjualan ke Format PDF (DomPDF).
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $transaksi = Transaksi::with(['kasir'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'selesai')
            ->orderBy('created_at', 'asc')
            ->get();

        $totalOmset = $transaksi->sum('total');
        $totalTransaksi = $transaksi->count();

        $pdf = Pdf::loadView('laporan.pdf', compact('transaksi', 'startDate', 'endDate', 'totalOmset', 'totalTransaksi'))
            ->setPaper('a4', 'portrait');

        $fileName = 'laporan_penjualan_' . $startDate . '_to_' . $endDate . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Export Laporan Penjualan ke Format Excel.
     */
    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $fileName = 'laporan_penjualan_' . $startDate . '_to_' . $endDate . '.xlsx';
        return Excel::download(new LaporanPenjualanExport($startDate, $endDate), $fileName);
    }
}
