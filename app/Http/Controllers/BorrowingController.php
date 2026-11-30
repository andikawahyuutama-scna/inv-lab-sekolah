<?php

namespace App\Http\Controllers;

use App\Models\Borrowings;
use App\Models\item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowings::with(['user', 'item'])->latest()->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $items = item::where('stok', '>', 0)->get();
        return view('borrowings.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        $item = item::findOrFail($request->item_id);

        if ($item->stok < $request->jumlah_pinjam) {
            return back()->withErrors([
                'jumlah_pinjam' => "Stok tidak mencukupi! Sisa stok {$item->nama_barang}: {$item->stok}"
            ])->withInput();
        }

        DB::transaction(function () use ($request, $item) {
            Borrowings::create([
                'user_id' => Auth::id(),
                'item_id' => $request->item_id,
                'jumlah_pinjam' => $request->jumlah_pinjam,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'dipinjam',
            ]);

            $item->decrement('stok', $request->jumlah_pinjam);
        });

        return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil dicatat & stok dikurangi.');
    }

    public function edit(Borrowings $borrowing)
    {
        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, Borrowings $borrowing)
    {
        $request->validate([
            'tanggal_kembali' => 'nullable|date|after_or_equal:' . $borrowing->tanggal_pinjam,
            'status' => 'required|in:dipinjam,dikembalikan,terlambat',
        ]);

        DB::transaction(function () use ($request, $borrowing) {
            $statusLama = $borrowing->status;
            $statusBaru = $request->status;

            // Jika barang dikembalikan, tambah kembali stoknya
            if ($statusLama !== 'dikembalikan' && $statusBaru === 'dikembalikan') {
                $borrowing->item->increment('stok', $borrowing->jumlah_pinjam);
            }

            // Jika status dikembalikan dibatalkan menjadi dipinjam/terlambat, kurangi stok lagi
            if ($statusLama === 'dikembalikan' && $statusBaru !== 'dikembalikan') {
                $borrowing->item->decrement('stok', $borrowing->jumlah_pinjam);
            }

            $borrowing->update([
                'tanggal_kembali' => $statusBaru === 'dikembalikan' && !$request->tanggal_kembali
                    ? now()->toDateString()
                    : $request->tanggal_kembali,
                'status' => $statusBaru,
            ]);
        });

        return redirect()->route('borrowings.index')->with('success', 'Status peminjaman berhasil diperbarui.');
    }

    public function destroy(Borrowings $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            if ($borrowing->status !== 'dikembalikan') {
                $borrowing->item->increment('stok', $borrowing->jumlah_pinjam);
            }
            $borrowing->delete();
        });

        return redirect()->route('borrowings.index')->with('success', 'Data peminjaman dihapus.');
    }
}