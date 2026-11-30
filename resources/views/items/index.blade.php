@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Barang Inventaris</h3>
    <a href="{{ route('items.create') }}" class="btn btn-primary">+ Tambah Barang</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th width="50">No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Kondisi</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($items as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td><code>{{ $item->kode_barang }}</code></td>
            <td>{{ $item->nama_barang }}</td>
            <td>{{ $item->category->name ?? '-' }}</td>
            <td>
                @if ($item->stok > 0)
                    <span class="badge bg-primary">{{ $item->stok }}</span>
                @else
                    <span class="badge bg-danger">Habis (0)</span>
                @endif
            </td>
            <td>
                @if ($item->kondisi == 'Baik')
                    <span class="badge bg-success">Baik</span>
                @elseif ($item->kondisi == 'Rusak Ringan')
                    <span class="badge bg-warning text-dark">Rusak Ringan</span>
                @else
                    <span class="badge bg-danger">{{ $item->kondisi }}</span>
                @endif
            </td>
            <td>
                <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus barang ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Belum ada data barang.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection