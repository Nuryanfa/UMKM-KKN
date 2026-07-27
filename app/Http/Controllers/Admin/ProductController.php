<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['umkm', 'category'])->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $umkms = Umkm::where('status', 'aktif')->orderBy('nama_umkm')->get();
        $categories = Category::where('is_active', true)->orderBy('urutan')->get();
        return view('admin.products.form', compact('umkms', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'umkm_id'     => 'required|exists:umkms,id',
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|max:255',
            'deskripsi'   => 'nullable',
            'harga'       => 'nullable|numeric|min:0',
            'satuan'      => 'nullable|max:50',
            'stok_status' => 'required|in:tersedia,habis,preorder',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'urutan'      => 'required|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($request->nama_produk);
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto_produk')) {
            $validated['foto_produk'] = $request->file('foto_produk')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $umkms = Umkm::where('status', 'aktif')->orderBy('nama_umkm')->get();
        $categories = Category::where('is_active', true)->orderBy('urutan')->get();
        return view('admin.products.form', compact('product', 'umkms', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'umkm_id'     => 'required|exists:umkms,id',
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|max:255',
            'deskripsi'   => 'nullable',
            'harga'       => 'nullable|numeric|min:0',
            'satuan'      => 'nullable|max:50',
            'stok_status' => 'required|in:tersedia,habis,preorder',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'urutan'      => 'required|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($request->nama_produk);
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto_produk')) {
            if ($product->foto_produk && Storage::disk('public')->exists($product->foto_produk)) {
                Storage::disk('public')->delete($product->foto_produk);
            }
            $validated['foto_produk'] = $request->file('foto_produk')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->foto_produk && Storage::disk('public')->exists($product->foto_produk)) {
            Storage::disk('public')->delete($product->foto_produk);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
