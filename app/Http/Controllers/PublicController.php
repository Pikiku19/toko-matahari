<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class PublicController extends Controller
{
   
    public function home()
    {
        
        $produks = Produk::latest()->take(6)->get();
        return view('public.home', compact('produks'));
    }

   
    public function produkIndex()
    {
        
        $produks = Produk::paginate(10);
        return view('public.produk.index', compact('produks'));
    }


    public function produkShow($id)
    {
        
        $produk = Produk::findOrFail($id);
        return view('public.produk.show', compact('produk'));
    }
}