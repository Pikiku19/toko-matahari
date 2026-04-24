@extends('layouts.public')
@section('title', $produk->nama_produk)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <span class="badge bg-warning text-dark mb-3">{{ $produk->kategori }}</span>
                <h2 class="fw-bold">{{ $produk->nama_produk }}</h2>
                <hr>
                <table class="table">
                    <tr>
                        <th>Harga</th>
                        <td class="text-success fw-bold fs-5">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>
                            <span class="badge {{ $produk->stok > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                                {{ $produk->stok }} unit
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $produk->kategori }}</td>
                    </tr>
                </table>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary mt-2">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection