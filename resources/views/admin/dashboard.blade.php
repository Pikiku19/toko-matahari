@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
{{-- Kartu Ringkasan --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-0 text-dark">Total Produk</h6>
                    <h2 class="fw-bold text-dark mb-0">{{ $totalProduk }}</h2>
                </div>
                <i class="bi bi-box-seam fs-1 text-dark opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-0">Total Transaksi</h6>
                    <h2 class="fw-bold mb-0">{{ $totalTransaksi }}</h2>
                </div>
                <i class="bi bi-receipt fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-0">Total Supplier</h6>
                    <h2 class="fw-bold mb-0">{{ $totalSupplier }}</h2>
                </div>
                <i class="bi bi-truck fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-clock-history"></i> Transaksi Terbaru
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $t)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $t->produk->nama_produk ?? '-' }}</td>
                    <td>{{ $t->jumlah_beli }}</td>
                    <td class="text-success fw-bold">
                        Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection