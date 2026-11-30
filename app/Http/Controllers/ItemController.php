<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index() {
    $items = Item::with('category')->latest()->get();
    return view('items.index', compact('items'));
    }
    public function create() {
    $categories = Category::all();
    return view('items.create', compact('categories'));
    }
    public function store(Request $request) {
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'kode_barang' => 'required|unique:items,kode_barang|max:20',
        'nama_barang' => 'required|string|max:100',
        'stok' => 'required|integer|min:0',
        'kondisi' => 'required|in:baik,rusak ringan,rusak berat',
        'deskripsi' => 'nullable|string',
    ]);
    Item::create($validated);
    return redirect()->route('items.index')->with('success', 'Data barang berhasil ditambahkan.');
    }
    public function edit(Item $item) {
    $categories = Category::all();
    return view('items.edit', compact('item', 'categories'));
    }
    public function update(Request $request, Item $item) {
        $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'kode_barang' => 'required|max:20|unique:items,kode_barang,' . $item->id,
        'nama_barang' => 'required|string|max:100',
        'stok' => 'required|integer|min:0',
        'kondisi' => 'required|in:baik,rusak ringan,rusak berat',
        'deskripsi' => 'nullable|string',
    ]);
        $item->update($validated);
        return redirect()->route('items.index')->with('success', 'Data barang berhasil diperbarui.');
    }
    public function destroy(Item $item) {
    $item->delete();
    return redirect()->route('items.index')->with('success', 'Data barang berhasil dihapus.');
    }

}
