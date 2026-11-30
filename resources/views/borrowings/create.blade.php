@extends('layouts.app')

@section('content')
<h3>Form Peminjaman Barang</h3>
<div class="card col-md-6">
    <div class="card-body">
        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Pilih Barang</label>
                <select name="item_id" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->kode_barang }} - {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Jumlah Pinjam</label>
                <input type="number" name="jumlah_pinjam" class="form-control" min="1" value="{{ old('jumlah_pinjam', 1) }}" required>
            </div>
            <div class="mb-3">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
            </div>
            <div class="mb-3">
                <label>Rencana Tanggal Kembali (Opsional)</label>
                <input type="date" name="tanggal_kembali" class="form-control" value="{{ old('tanggal_kembali') }}">
            </div>
            <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection