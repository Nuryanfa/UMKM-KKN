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
            'umkm_aktif'     => Umkm::where('status', 'aktif')->count(),
            'total_produk'   => Product::count(),
            'produk_aktif'   => Product::where('status', 'aktif')->count(),
            'total_kategori' => Category::count(),
            'pesanan_baru'   => \App\Models\Order::whereDate('created_at', \Carbon\Carbon::today())->count(),
            'pesanan_bulan'  => \App\Models\Order::whereMonth('created_at', \Carbon\Carbon::now()->month)->count(),
        ];

        $recentOrders = \App\Models\Order::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
