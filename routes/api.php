<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KategoriController as ApiKategoriController;
use App\Http\Controllers\Api\ProdukController as ApiProdukController;
use App\Http\Controllers\Api\DashboardController as ApiDashboardController;
use App\Http\Controllers\Api\TransaksiController as ApiTransaksiController;

/*
|--------------------------------------------------------------------------
| API Routes — Hirara's Coffee POS
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    // REST API Dashboard
    Route::get('/dashboard/summary', [ApiDashboardController::class, 'summary'])->name('dashboard.summary');
    Route::get('/dashboard/chart', [ApiDashboardController::class, 'chart'])->name('dashboard.chart');

    // REST API Kategori Produk (Read-only for kasir, CRUD for admin)
    Route::middleware('role:admin')->group(function () {
        Route::post('/kategori', [ApiKategoriController::class, 'store']);
        Route::put('/kategori/{kategori}', [ApiKategoriController::class, 'update']);
        Route::delete('/kategori/{kategori}', [ApiKategoriController::class, 'destroy']);
    });
    Route::get('/kategori', [ApiKategoriController::class, 'index']);
    Route::get('/kategori/{kategori}', [ApiKategoriController::class, 'show']);

    // REST API Produk (Read-only for kasir, CRUD for admin)
    Route::middleware('role:admin')->group(function () {
        Route::post('/produk', [ApiProdukController::class, 'store']);
        Route::put('/produk/{produk}', [ApiProdukController::class, 'update']);
        Route::delete('/produk/{produk}', [ApiProdukController::class, 'destroy']);
    });
    Route::get('/produk', [ApiProdukController::class, 'index']);
    Route::get('/produk/{produk}', [ApiProdukController::class, 'show']);

    // REST API Transaksi Penjualan
    Route::apiResource('transaksi', ApiTransaksiController::class)->only(['index', 'store', 'show']);
});
