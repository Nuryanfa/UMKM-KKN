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
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category (support both 'category' and 'kategori' param)
        $categoryParam = $request->filled('category') ? $request->category : $request->get('kategori');
        if ($categoryParam) {
            $query->whereHas('category', function($q) use ($categoryParam) {
                $q->where('slug', $categoryParam);
            });
        }

        $products = $query->orderBy('urutan')->latest()->paginate(12);
        
        // Append query strings so pagination links work with filters
        $products->appends($request->all());

        $categories = Category::where('is_active', true)->orderBy('urutan')->get();

        return view('public.products.index', compact('products', 'categories'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['umkm', 'category', 'images'])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::with(['umkm', 'category'])
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('public.products.show', compact('product', 'relatedProducts'));
    }
}
