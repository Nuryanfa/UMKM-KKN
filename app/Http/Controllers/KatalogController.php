<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['umkm', 'category'])->active();

        // Filter by keyword
        if ($request->filled('q')) {
            $query->search($request->q);
        }

        // Filter by category
        if ($request->filled('kategori')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        $products = $query->latest()->paginate(12);
        
        // Append query strings so pagination links work with filters
        $products->appends($request->all());

        $categories = Category::where('is_active', true)->orderBy('urutan')->get();

        return view('public.products.index', compact('products', 'categories'));
    }
}
