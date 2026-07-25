@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard Utama')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    
    <!-- Card UMKM -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center">
        <div class="p-4 rounded-full bg-primary-100 text-primary-600 mr-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total UMKM</p>
            <h4 class="text-2xl font-bold text-gray-900">{{ $stats['total_umkm'] }}</h4>
            <p class="text-xs text-green-600 mt-1">{{ $stats['umkm_aktif'] }} UMKM Aktif</p>
        </div>
    </div>
    
    <!-- Card Produk -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center">
        <div class="p-4 rounded-full bg-secondary-100 text-secondary-600 mr-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Produk</p>
            <h4 class="text-2xl font-bold text-gray-900">{{ $stats['total_produk'] }}</h4>
            <p class="text-xs text-green-600 mt-1">{{ $stats['produk_aktif'] }} Produk Aktif</p>
        </div>
    </div>
    
    <!-- Card Kategori -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center">
        <div class="p-4 rounded-full bg-blue-100 text-blue-600 mr-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Kategori UMKM</p>
            <h4 class="text-2xl font-bold text-gray-900">{{ $stats['total_kategori'] }}</h4>
        </div>
    </div>

</div>

<!-- Welcome Message -->
<div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100 text-center md:text-left">
    <h3 class="text-xl font-bold text-gray-900 mb-2">Selamat Datang di Panel Admin! 🎉</h3>
    <p class="text-gray-600">
        Anda login sebagai <span class="font-semibold text-primary-600">{{ auth()->user()->name }}</span>. 
        Gunakan menu di sebelah kiri untuk mengelola konten website seperti daftar UMKM, katalog produk, galeri, dan pengaturan website.
    </p>
</div>

@endsection
