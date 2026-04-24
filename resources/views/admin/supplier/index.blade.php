@extends('layouts.admin')
@section('title', 'Manajemen Supplier')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-truck"></i> Daftar Supplier</span>
        <a href="{{ route('admin.supplier.create') }}" class="btn btn-warning btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Supplier
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr><th></th><th>Nama</th><th>Alamat</th><th>No. Telp</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($suppliers as $i => $s)
                <tr>
                    <td>{{ $suppliers->firstItem() + $i }}</td>
                    <td>{{ $s->nama_supplier }}</td>
                    <td>{{ $s->alamat }}</td>
                    <td>{{ $s->no_telp }}</td>
                    <td>
                        <a href="{{ route('admin.supplier.edit', $s->id) }}"
                           class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.supplier.destroy', $s->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus supplier ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Tidak ada data supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $suppliers->links() }}</div>
</div>
@endsection