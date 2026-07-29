<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $umkm = $user->umkm;

        if (!$umkm) {
            // Jika belum punya UMKM, bisa diarahkan ke halaman setup profile UMKM
            // return redirect()->route('seller.setup');
            $productsCount = 0;
        } else {
            $productsCount = $umkm->products()->count();
        }

        return view('seller.dashboard', compact('umkm', 'productsCount'));
    }
}
