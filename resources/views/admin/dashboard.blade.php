@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">Overview</h1>
        <p class="text-body-md text-gray-500 mt-1">Ringkasan statistik Sistem Informasi UMKM Desa</p>
    </div>
    <div class="hidden md:flex bg-white rounded-full px-4 py-2 border border-gray-200 shadow-sm items-center">
        <span class="material-symbols-outlined text-gray-400 mr-2">search</span>
        <input type="text" placeholder="Cari..." class="border-none outline-none text-sm text-gray-700 bg-transparent w-48">
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card UMKM -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-border-low-contrast hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-label-sm text-on-surface-variant font-bold uppercase tracking-wider">Total UMKM</p>
                <h3 class="font-display text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_umkm'] }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-soft-beige text-primary flex items-center justify-center">
                <span class="material-symbols-outlined">storefront</span>
            </div>
        </div>
        <div class="flex items-center text-sm text-success">
            <span class="material-symbols-outlined text-sm mr-1">trending_up</span>
            <span>Aktif Terdaftar</span>
        </div>
    </div>

    <!-- Card Produk -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-border-low-contrast hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-label-sm text-on-surface-variant font-bold uppercase tracking-wider">Total Produk</p>
                <h3 class="font-display text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_produk'] }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-soft-beige text-primary flex items-center justify-center">
                <span class="material-symbols-outlined">inventory_2</span>
            </div>
        </div>
        <div class="flex items-center text-sm text-success">
            <span class="material-symbols-outlined text-sm mr-1">trending_up</span>
            <span>Katalog Aktif</span>
        </div>
    </div>

    <!-- Card Kategori -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-border-low-contrast hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-label-sm text-on-surface-variant font-bold uppercase tracking-wider">Total Kategori</p>
                <h3 class="font-display text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_kategori'] }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-soft-beige text-primary flex items-center justify-center">
                <span class="material-symbols-outlined">category</span>
            </div>
        </div>
        <div class="flex items-center text-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-sm mr-1">sell</span>
            <span>Pengelompokan Produk</span>
        </div>
    </div>

    <!-- Card Galeri -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-border-low-contrast hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-label-sm text-on-surface-variant font-bold uppercase tracking-wider">Total Galeri</p>
                <h3 class="font-display text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\Gallery::count() }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-soft-beige text-primary flex items-center justify-center">
                <span class="material-symbols-outlined">collections</span>
            </div>
        </div>
        <div class="flex items-center text-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-sm mr-1">photo_library</span>
            <span>Dokumentasi Desa</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Produk Terbaru -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden">
            <div class="p-6 border-b border-border-low-contrast flex justify-between items-center">
                <h3 class="font-display text-title-lg font-bold text-gray-900">Produk Terbaru</h3>
                <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-soft-beige">
                            <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Nama Produk</th>
                            <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">UMKM</th>
                            <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Harga</th>
                            <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Product::with('umkm')->latest()->take(5)->get() as $prod)
                        <tr class="hover:bg-gray-50 border-b border-gray-100 last:border-0">
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-900">{{ $prod->nama_produk }}</div>
                                <div class="text-xs text-gray-500">{{ $prod->category->nama ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6 text-sm text-gray-700">{{ $prod->umkm->nama_umkm ?? '-' }}</td>
                            <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ $prod->getHargaFormatted() }}</td>
                            <td class="py-4 px-6">
                                @if($prod->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- UMKM Terbaru -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-border-low-contrast p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-display text-title-lg font-bold text-gray-900">UMKM Terbaru</h3>
            </div>
            
            <div class="space-y-6">
                @foreach(\App\Models\Umkm::latest()->take(4)->get() as $u)
                <div class="flex items-start">
                    <div class="w-12 h-12 rounded-lg overflow-hidden shrink-0 bg-gray-100 border border-gray-200">
                        @if($u->foto_umkm)
                            <img src="{{ Storage::url($u->foto_umkm) }}" alt="{{ $u->nama_umkm }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <span class="material-symbols-outlined">storefront</span>
                            </div>
                        @endif
                    </div>
                    <div class="ml-4">
                        <h4 class="text-sm font-bold text-gray-900">{{ $u->nama_umkm }}</h4>
                        <p class="text-xs text-gray-500 mt-1 flex items-center">
                            <span class="material-symbols-outlined text-[14px] mr-1">person</span>
                            {{ $u->pemilik }}
                        </p>
                        <p class="text-xs text-primary mt-1">{{ $u->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <a href="{{ route('admin.umkms.index') }}" class="mt-8 block w-full text-center py-2 border border-border-low-contrast rounded-lg text-sm font-semibold text-on-surface-variant hover:bg-soft-beige transition-colors">
                Lihat Semua UMKM
            </a>
        </div>
    </div>
</div>
@endsection
