<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\RiwayatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. Kasir
Route::controller(KasirController::class)->group(function () {
    Route::get('/kasir', 'index')->name('kasir.index');
    Route::post('/kasir/checkout', 'store')->name('kasir.store');
});

// 3. Stok Produk
Route::resource('produk', App\Http\Controllers\ProdukController::class)->except(['show', 'create', 'edit']);

// 4. Semua Pelanggan
Route::resource('pelanggan', App\Http\Controllers\PelangganController::class)->except(['show', 'create', 'edit']);

// 5. Riwayat Penjualan
Route::controller(RiwayatController::class)->group(function () {
    Route::get('/riwayat', 'index')->name('riwayat.index');
    Route::get('/riwayat/{id}', 'show')->name('riwayat.show'); // Untuk AJAX Detail
});