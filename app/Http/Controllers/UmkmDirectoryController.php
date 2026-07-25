<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Umkm;
use App\Models\Category;

class UmkmDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Umkm::with('category')->aktif();

        // Filter by keyword
        if ($request->filled('q')) {
            $query->where('nama_umkm', 'like', '%' . $request->q . '%')
                  ->orWhere('pemilik', 'like', '%' . $request->q . '%');
        }

        // Filter by category
        if ($request->filled('kategori')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        $umkms = $query->latest()->paginate(12);
        
        $umkms->appends($request->all());

        $categories = Category::where('is_active', true)->orderBy('urutan')->get();

        return view('public.umkms.index', compact('umkms', 'categories'));
    }

    public function show($slug)
    {
        $umkm = Umkm::with(['category', 'products' => function($q) {
            $q->active()->orderBy('urutan');
        }])->where('slug', $slug)->firstOrFail();

        return view('public.umkms.show', compact('umkm'));
    }
}
