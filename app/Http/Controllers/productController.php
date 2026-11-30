<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // READ: Menampilkan semua produk
    public function index()
    {
        $products = Product::with('category')->get();
        // PERBAIKAN: Mengembalikan halaman view index
        return view('products.index', compact('products'));
    }

    // CREATE: Form tambah produk (untuk view)
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // STORE: Simpan produk baru
    public function store(Request $request)
    {
        // PERBAIKAN: Tampung hasil validasi ke dalam variabel $validated
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        // PERBAIKAN: Gunakan $validated langsung
        Product::create($validated);

        // PERBAIKAN: Redirect ke halaman index disertai pesan sukses
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // READ: Menampilkan detail produk
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        // PERBAIKAN: Mengembalikan halaman view detail
        return view('products.show', compact('product'));
    }

    // UPDATE: Form edit produk (untuk view)
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // UPDATE: Update produk
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        // PERBAIKAN: Redirect kembali ke halaman index
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // DELETE: Hapus produk
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        // PERBAIKAN: Redirect kembali ke halaman index
        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
