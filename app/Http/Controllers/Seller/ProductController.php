<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user->umkm) {
            return redirect()->route('seller.dashboard')->with('error', 'Silakan lengkapi data UMKM Anda terlebih dahulu.');
        }

        $products = $user->umkm->products()->paginate(10);
        return view('seller.products.index', compact('products'));
    }
    
    // Stub methods for create, store, edit, update, destroy
    public function create() { return view('seller.products.form'); }
    public function store(Request $request) { /* implementation */ }
    public function edit(Product $product) { return view('seller.products.form', compact('product')); }
    public function update(Request $request, Product $product) { /* implementation */ }
    public function destroy(Product $product) { /* implementation */ }
}
