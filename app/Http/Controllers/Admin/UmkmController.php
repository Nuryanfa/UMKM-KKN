<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index()
    {
        $umkms = Umkm::with('category')->latest()->paginate(10);
        return view('admin.umkms.index', compact('umkms'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('urutan')->get();
        return view('admin.umkms.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_umkm'   => 'required|max:255',
            'pemilik'     => 'required|max:255',
            'deskripsi'   => 'required',
            'telepon'     => 'nullable|max:20',
            'whatsapp'    => 'required|max:20',
            'alamat'      => 'required',
            'maps_embed'  => 'nullable',
            'status'      => 'required|in:aktif,nonaktif,menunggu',
            'foto_umkm'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($request->nama_umkm);

        if ($request->hasFile('foto_umkm')) {
            $validated['foto_umkm'] = $request->file('foto_umkm')->store('umkm', 'public');
        }

        Umkm::create($validated);

        return redirect()->route('admin.umkms.index')->with('success', 'Profil UMKM berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm)
    {
        $categories = Category::where('is_active', true)->orderBy('urutan')->get();
        return view('admin.umkms.form', compact('umkm', 'categories'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_umkm'   => 'required|max:255',
            'pemilik'     => 'required|max:255',
            'deskripsi'   => 'required',
            'telepon'     => 'nullable|max:20',
            'whatsapp'    => 'required|max:20',
            'alamat'      => 'required',
            'maps_embed'  => 'nullable',
            'status'      => 'required|in:aktif,nonaktif,menunggu',
            'foto_umkm'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($request->nama_umkm);

        if ($request->hasFile('foto_umkm')) {
            // Delete old photo
            if ($umkm->foto_umkm && Storage::disk('public')->exists($umkm->foto_umkm)) {
                Storage::disk('public')->delete($umkm->foto_umkm);
            }
            $validated['foto_umkm'] = $request->file('foto_umkm')->store('umkm', 'public');
        }

        $umkm->update($validated);

        return redirect()->route('admin.umkms.index')->with('success', 'Profil UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        // Pengecekan produk? Tergantung kebijakan. Kita pakai cascade atau batasi:
        if ($umkm->products()->count() > 0) {
            return redirect()->route('admin.umkms.index')->with('error', 'UMKM tidak dapat dihapus karena masih memiliki produk.');
        }

        if ($umkm->foto_umkm && Storage::disk('public')->exists($umkm->foto_umkm)) {
            Storage::disk('public')->delete($umkm->foto_umkm);
        }

        $umkm->delete();

        return redirect()->route('admin.umkms.index')->with('success', 'Profil UMKM berhasil dihapus.');
    }
}
