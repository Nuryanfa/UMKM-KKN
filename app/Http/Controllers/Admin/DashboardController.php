<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_umkm'     => Umkm::count(),
            'umkm_aktif'     => Umkm::aktif()->count(),
            'total_produk'   => Product::count(),
            'produk_aktif'   => Product::active()->count(),
            'total_kategori' => Category::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
