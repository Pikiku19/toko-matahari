<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk     = Produk::count();
        $totalTransaksi  = Transaksi::count();
        $totalSupplier   = Supplier::count();

        $transaksiTerbaru = Transaksi::with('produk')
                                     ->latest()
                                     ->take(5)
                                     ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalTransaksi',
            'totalSupplier',
            'transaksiTerbaru'
        ));
    }
}