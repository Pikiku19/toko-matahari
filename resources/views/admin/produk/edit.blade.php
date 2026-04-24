@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-pencil-square"></i> Edit Produk
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        {{-- Method spoofing: gunakan PUT untuk update --}}
        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="nama_produk"
                       class="form-control @error('nama_produk') is-invalid @enderror"
                       value="{{ old('nama_produk', $produk->nama_produk) }}">
                @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="kategori"
                       class="form-control"
                       value="{{ old('kategori', $produk->kategori) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga"
                       class="form-control"
                       value="{{ old('harga', $produk->harga) }}" min="0">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stok"
                       class="form-control"
                       value="{{ old('stok', $produk->stok) }}" min="0">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection