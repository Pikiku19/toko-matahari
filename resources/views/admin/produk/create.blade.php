@extends('layouts.admin')
@section('title', 'Tambah Produk')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-plus-circle"></i> Form Tambah Produk
    </div>
    <div class="card-body">
        {{-- Tampilkan error validasi jika ada --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produk.store') }}" method="POST">
            @csrf {{-- Token keamanan CSRF wajib ada --}}

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="nama_produk"
                       class="form-control @error('nama_produk') is-invalid @enderror"
                       value="{{ old('nama_produk') }}" placeholder="Masukkan nama produk">
                @error('nama_produk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="kategori"
                       class="form-control @error('kategori') is-invalid @enderror"
                       value="{{ old('kategori') }}" placeholder="Contoh: Elektronik, Makanan">
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga"
                       class="form-control @error('harga') is-invalid @enderror"
                       value="{{ old('harga') }}" min="0">
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stok"
                       class="form-control @error('stok') is-invalid @enderror"
                       value="{{ old('stok') }}" min="0">
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection