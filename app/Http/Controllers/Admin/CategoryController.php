<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('urutan')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|max:100|unique:categories,nama',
            'deskripsi' => 'nullable',
            'icon'      => 'nullable|max:255',
            'urutan'    => 'required|integer',
        ]);

        Category::create([
            'nama'      => $request->nama,
            'slug'      => Str::slug($request->nama),
            'deskripsi' => $request->deskripsi,
            'icon'      => $request->icon,
            'urutan'    => $request->urutan,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nama'      => 'required|max:100|unique:categories,nama,' . $category->id,
            'deskripsi' => 'nullable',
            'icon'      => 'nullable|max:255',
            'urutan'    => 'required|integer',
        ]);

        $category->update([
            'nama'      => $request->nama,
            'slug'      => Str::slug($request->nama),
            'deskripsi' => $request->deskripsi,
            'icon'      => $request->icon,
            'urutan'    => $request->urutan,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        // Pastikan tidak menghapus kategori yang masih memiliki UMKM atau Produk
        if ($category->umkms()->count() > 0 || $category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh UMKM atau Produk.');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
