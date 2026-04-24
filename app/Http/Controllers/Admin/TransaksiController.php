<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('produk')->latest()->paginate(10);
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $produks = Produk::all();
        return view('admin.transaksi.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'produk_id'   => 'required|exists:produks,id',
            'jumlah_beli' => 'required|integer|min:1',
        ], [
            'produk_id.required' => 'Produk wajib dipilih.',
            'produk_id.exists'   => 'Produk tidak ditemukan.',
            'jumlah_beli.min'    => 'Jumlah beli minimal 1.',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        $totalHarga = $produk->harga * $request->jumlah_beli;

        Transaksi::create([
            'tanggal'     => $request->tanggal,
            'produk_id'   => $request->produk_id,
            'jumlah_beli' => $request->jumlah_beli,
            'total_harga' => $totalHarga,
        ]);

        return redirect()->route('admin.transaksi.index')
                         ->with('success', 'Transaksi berhasil disimpan!');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')
                         ->with('success', 'Transaksi berhasil dihapus!');
    }
}