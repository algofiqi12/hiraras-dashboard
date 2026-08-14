<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard/login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chart');

    // Pengaturan Profil & Kata Sandi
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    // Halaman Kasir POS (Admin & Kasir)
    Route::middleware(['role:admin,kasir'])->group(function () {
        Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
        Route::post('/kasir/checkout', [KasirController::class, 'store'])->name('kasir.checkout');
        Route::get('/kasir/transaksi/{transaksi}', [KasirController::class, 'show'])->name('kasir.show');
        Route::get('/kasir/transaksi/{transaksi}/print', [KasirController::class, 'printReceipt'])->name('kasir.print');
    });

    // Admin Only Routes
    Route::middleware(['role:admin'])->group(function () {
        // Kelola User / Kasir
        Route::resource('users', UserController::class)->except(['create', 'edit', 'show']);

        // Master Data Kategori & Produk (Fase 3)
        Route::get('/kategori/data', [KategoriController::class, 'index'])->name('kategori.data');
        Route::resource('kategori', KategoriController::class)->except(['create', 'edit']);

        // Kelola Produk & Stok
        Route::get('/produk/data', [ProdukController::class, 'index'])->name('produk.data');
        Route::get('/produk/{produk}/stok-logs', [ProdukController::class, 'stockLogs'])->name('produk.stok-logs');
        Route::patch('/produk/{produk}/stok', [ProdukController::class, 'adjustStock'])->name('produk.stok');
        Route::resource('produk', ProdukController::class)->except(['create', 'edit']);

        // Laporan Penjualan (Fase 5)
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    });
});

require __DIR__.'/auth.php';
