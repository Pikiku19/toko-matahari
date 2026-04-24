@extends('layouts.public')
@section('title', 'Beranda')

@section('content')
{{-- Hero Section --}}
<div class="p-5 mb-4 bg-warning rounded-3 text-center">
    <h1 class="display-5 fw-bold">☀️ Selamat Datang di Toko Matahari ☀️</h1>
    <p class="lead">Temukan produk berkualitas dengan harga terbaik.</p>
    <a href="{{ route('produk.index') }}" class="btn btn-dark btn-lg">
        Lihat Semua Produk
    </a>
</div>

{{-- Produk Unggulan --}}
<h4 class="fw-bold mb-3">Produk Unggulan</h4>
<div class="row row-cols-1 row-cols-md-3 g-4">
    @forelse($produks as $produk)
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <span class="badge bg-warning text-dark mb-2">{{ $produk->kategori }}</span>
                <h5 class="card-title">{{ $produk->nama_produk }}</h5>
                <p class="card-text text-success fw-bold">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </p>
                <p class="text-muted small">Stok: {{ $produk->stok }}</p>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-matahari btn-sm w-100">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <p class="text-muted">Belum ada produk tersedia.</p>
    </div>
    @endforelse
</div>
@endsection