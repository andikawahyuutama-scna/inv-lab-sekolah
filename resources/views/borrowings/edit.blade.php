@extends('layouts.app')

@section('content')
<h3>Update Status Peminjaman</h3>
<div class="card col-md-6">
    <div class="card-body">
        <p><strong>Peminjam:</strong> {{ $borrowing->user->name }}</p>
        <p><strong>Barang:</strong> {{ $borrowing->item->nama_barang }} ({{ $borrowing->jumlah_pinjam }} unit)</p>
        <p><strong>Tanggal Pinjam:</strong> {{ $borrowing->tanggal_pinjam }}</p>

        <form action="{{ route('borrowings.update', $borrowing->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control" value="{{ old('tanggal_kembali', $borrowing->tanggal_kembali ?? date('Y-m-d')) }}">
            </div>
            <div class="mb-3">
                <label>Status Peminjaman</label>
                <select name="status" class="form-select" required>
                    <option value="dipinjam" {{ $borrowing->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ $borrowing->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="terlambat" {{ $borrowing->status == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection