@extends('layouts.admin')
@section('title', 'Manajemen Produk')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-box-seam"></i> Daftar Produk</span>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-warning btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th></th><th>Nama Produk</th><th>Kategori</th>
                    <th>Harga</th><th>Stok</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $i => $produk)
                <tr>
                    <td>{{ $produks->firstItem() + $i }}</td>
                    <td>{{ $produk->nama_produk }}</td>
                    <td><span class="badge bg-secondary">{{ $produk->kategori }}</span></td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $produk->stok }}</td>
                    <td>
                        <a href="{{ route('admin.produk.edit', $produk->id) }}"
                           class="btn btn-sm btn-primary">Edit</a>
                        {{-- Form hapus menggunakan method DELETE --}}
                        <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Tidak ada data produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $produks->links() }}</div>
</div>
@endsection