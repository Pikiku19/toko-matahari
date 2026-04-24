@extends('layouts.admin')
@section('title', 'Edit Supplier')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header bg-white fw-bold">Edit Supplier</div>
    <div class="card-body">
        <form action="{{ route('admin.supplier.update', $supplier->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Supplier</label>
                <input type="text" name="nama_supplier" class="form-control"
                       value="{{ old('nama_supplier', $supplier->nama_supplier) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $supplier->alamat) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control"
                       value="{{ old('no_telp', $supplier->no_telp) }}">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.supplier.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection