@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Peminjaman Barang</h3>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">+ Pinjam Barang</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Peminjam</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($borrowings as $index => $borrow)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $borrow->user->name ?? '-' }}</td>
            <td>{{ $borrow->item->nama_barang ?? '-' }}</td>
            <td>{{ $borrow->jumlah_pinjam }}</td>
            <td>{{ $borrow->tanggal_pinjam }}</td>
            <td>{{ $borrow->tanggal_kembali ?? '-' }}</td>
            <td>
                @if ($borrow->status == 'dipinjam')
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                @elseif ($borrow->status == 'dikembalikan')
                    <span class="badge bg-success">Dikembalikan</span>
                @else
                    <span class="badge bg-danger">Terlambat</span>
                @endif
            </td>
            <td>
                <a href="{{ route('borrowings.edit', $borrow->id) }}" class="btn btn-info btn-sm text-white">Update</a>
                <form action="{{ route('borrowings.destroy', $borrow->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data peminjaman ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Belum ada transaksi peminjaman.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection