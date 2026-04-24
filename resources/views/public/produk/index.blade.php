@extends('layouts.public')
@section('title', 'Daftar Produk')

@section('content')
<h3 class="fw-bold mb-4">Daftar Produk</h3>

<div class="table-responsive">
    <table class="table table-hover table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produks as $i => $produk)
            <tr>
                <td>{{ $produks->firstItem() + $i }}</td>
                <td>{{ $produk->nama_produk }}</td>
                <td><span class="badge bg-warning text-dark">{{ $produk->kategori }}</span></td>
                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                <td>
                    <span class="badge {{ $produk->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                        {{ $produk->stok }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('produk.show', $produk->id) }}"
                       class="btn btn-sm btn-outline-warning">Detail</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Tidak ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
{{ $produks->links() }}
@endsection