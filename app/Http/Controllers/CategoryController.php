<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // READ: Menampilkan semua kategori
    public function index()
    {
        $categories = Category::all();
        // PERBAIKAN: Mengembalikan tampilan halaman index, bukan JSON
        return view('categories.index', compact('categories'));
    }

    // CREATE: Form tambah kategori
    public function create()
    {
        return view('categories.create');
    }

    // STORE: Simpan kategori baru
    public function store(Request $request)
    {
        // PERBAIKAN: Tampung hasil validasi ke dalam variabel
        $validated = $request->validate([
            'name' => 'required|max:255'
        ]);

        Category::create($validated);

        // PERBAIKAN: Redirect ke halaman index disertai session pesan sukses
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // READ: Menampilkan detail kategori
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        // PERBAIKAN: Mengembalikan view show
        return view('categories.show', compact('category'));
    }

    // UPDATE: Form edit kategori
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // UPDATE: Update kategori
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255'
        ]);

        $category = Category::findOrFail($id);
        $category->update($validated);

        // PERBAIKAN: Redirect kembali ke index setelah berhasil update
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // DELETE: Hapus kategori
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        // PERBAIKAN: Redirect kembali ke index setelah data dihapus
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
