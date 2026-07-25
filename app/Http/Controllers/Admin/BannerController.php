<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('urutan')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => 'required|max:255',
            'deskripsi' => 'nullable',
            'link_url'  => 'nullable|url',
            'urutan'    => 'required|integer|min:0',
            'foto'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['foto'] = $request->file('foto')->store('banners', 'public');

        Banner::create($validated);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'judul'     => 'required|max:255',
            'deskripsi' => 'nullable',
            'link_url'  => 'nullable|url',
            'urutan'    => 'required|integer|min:0',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto')) {
            if ($banner->foto && Storage::disk('public')->exists($banner->foto)) {
                Storage::disk('public')->delete($banner->foto);
            }
            $validated['foto'] = $request->file('foto')->store('banners', 'public');
        }

        $banner->update($validated);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->foto && Storage::disk('public')->exists($banner->foto)) {
            Storage::disk('public')->delete($banner->foto);
        }

        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil dihapus.');
    }
}
