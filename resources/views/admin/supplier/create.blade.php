@extends('layouts.admin')
@section('title', 'Tambah Supplier')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header bg-white fw-bold">Form Tambah Supplier</div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
            </div>
        @endif
        <form action="{{ route('admin.supplier.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Supplier</label>
                <input type="text" name="nama_supplier"
                       class="form-control @error('nama_supplier') is-invalid @enderror"
                       value="{{ old('nama_supplier') }}">
                @error('nama_supplier')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat"
                          class="form-control @error('alamat') is-invalid @enderror"
                          rows="3">{{ old('alamat') }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">No. Telepon</label>
                <input type="text" name="no_telp"
                       class="form-control @error('no_telp') is-invalid @enderror"
                       value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx">
                @error('no_telp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">Simpan</button>
                <a href="{{ route('admin.supplier.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection