@extends('layouts.admin')
@section('title', 'Manajemen Transaksi')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-receipt"></i> Daftar Transaksi</span>
        <a href="{{ route('admin.transaksi.create') }}" class="btn btn-warning btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Transaksi
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th></th><th>Tanggal</th><th>Produk</th>
                    <th>Jumlah</th><th>Total Harga</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $t)
                <tr>
                    <td>{{ $transaksis->firstItem() + $i }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $t->produk->nama_produk ?? 'Produk dihapus' }}</td>
                    <td>{{ $t->jumlah_beli }}</td>
                    <td class="text-success fw-bold">
                        Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                    </td>
                    <td>
                        <form action="{{ route('admin.transaksi.destroy', $t->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $transaksis->links() }}</div>
</div>
@endsection