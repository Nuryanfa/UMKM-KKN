<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->orderBy('urutan')->get();
        
        $featuredProducts = Product::with(['umkm', 'category'])
                                   ->featured()
                                   ->latest()
                                   ->take(8)
                                   ->get();
                                   
        $stats = [
            'umkm' => Umkm::aktif()->count(),
            'produk' => Product::active()->count(),
        ];

        return view('public.home', compact('categories', 'featuredProducts', 'stats'));
    }
}
