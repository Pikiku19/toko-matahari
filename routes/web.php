<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TransaksiController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK — Tidak perlu login
| Siapa pun bisa mengakses halaman ini
|--------------------------------------------------------------------------
*/

// Halaman utama publik
Route::get('/', [PublicController::class, 'home'])->name('home');

// Daftar produk publik (read only)
Route::get('/produk', [PublicController::class, 'produkIndex'])->name('produk.index');
Route::get('/produk/{id}', [PublicController::class, 'produkShow'])->name('produk.show');


Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Produk
    Route::resource('produk', ProdukController::class);

    // CRUD Supplier
    Route::resource('supplier', SupplierController::class);

    // CRUD Transaksi (tanpa edit, karena transaksi tidak diubah)
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES — Login/Register dari Laravel Breeze
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';