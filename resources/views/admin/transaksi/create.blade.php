@extends('layouts.admin')
@section('title', 'Tambah Transaksi')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header bg-white fw-bold">Form Tambah Transaksi</div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('admin.transaksi.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Transaksi</label>
                <input type="date" name="tanggal"
                       class="form-control @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal', date('Y-m-d')) }}">
                @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Produk</label>
                <select name="produk_id"
                        class="form-select @error('produk_id') is-invalid @enderror"
                        id="selectProduk" onchange="tampilHarga()">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($produks as $p)
                        <option value="{{ $p->id }}"
                                data-harga="{{ $p->harga }}"
                                {{ old('produk_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_produk }} (Rp {{ number_format($p->harga, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                @error('produk_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Tampilkan harga satuan --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Harga Satuan</label>
                <input type="text" id="hargaSatuan" class="form-control" readonly
                       placeholder="Otomatis terisi setelah pilih produk">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Beli</label>
                <input type="number" name="jumlah_beli"
                       class="form-control @error('jumlah_beli') is-invalid @enderror"
                       value="{{ old('jumlah_beli', 1) }}" min="1"
                       id="jumlahBeli" onchange="hitungTotal()">
                @error('jumlah_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Total harga dihitung otomatis via JavaScript --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Total Harga (Otomatis)</label>
                <input type="text" id="totalHargaDisplay" class="form-control bg-light fw-bold text-success"
                       readonly placeholder="Rp 0">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Simpan Transaksi
                </button>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

{{-- JavaScript: hitung total harga otomatis --}}
<script>
    // Fungsi tampilkan harga satuan ketika produk dipilih
    function tampilHarga() {
        const select = document.getElementById('selectProduk');
        const option = select.options[select.selectedIndex];
        const harga  = option.getAttribute('data-harga') || 0;

        // Format ke Rupiah
        document.getElementById('hargaSatuan').value =
            'Rp ' + parseFloat(harga).toLocaleString('id-ID');

        hitungTotal(); // Hitung ulang total
    }

    // Fungsi hitung total = harga × jumlah
    function hitungTotal() {
        const select  = document.getElementById('selectProduk');
        const option  = select.options[select.selectedIndex];
        const harga   = parseFloat(option.getAttribute('data-harga') || 0);
        const jumlah  = parseInt(document.getElementById('jumlahBeli').value || 0);
        const total   = harga * jumlah;

        document.getElementById('totalHargaDisplay').value =
            'Rp ' + total.toLocaleString('id-ID');
    }
</script>
@endsection