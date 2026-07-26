@extends('layouts.app')

@section('title', 'Katalog Produk - ' . setting('nama_website', 'Sistem Informasi UMKM Desa'))

@section('content')
<!-- Premium Header with Pattern -->
<div class="relative bg-gradient-to-br from-primary-700 to-primary-900 py-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute inset-0 pattern-grid opacity-20"></div>
    <div class="absolute top-0 right-0 w-64 h-64 bg-primary-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    
    <div class="relative max-w-7xl mx-auto text-center z-10">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
            Katalog Produk & Jasa
        </h1>
        <p class="mt-4 text-xl text-primary-100 max-w-2xl mx-auto font-medium">
            Temukan produk unggulan dan layanan terbaik dari para pelaku usaha di desa kami.
        </p>

        <!-- Advanced Floating Search Bar -->
        <div class="mt-10 max-w-3xl mx-auto bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 shadow-2xl">
            <form action="{{ route('products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                <div class="flex-grow relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-11 pr-4 py-3.5 border-0 rounded-xl bg-white text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:outline-none transition-shadow text-base" placeholder="Cari nama produk, jasa, atau nama UMKM...">
                </div>
                <div class="sm:w-48 relative shrink-0">
                    <select name="kategori" class="block w-full py-3.5 pl-4 pr-10 border-0 rounded-xl bg-white text-gray-700 focus:ring-2 focus:ring-primary-500 focus:outline-none transition-shadow text-base appearance-none">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\Category::orderBy('nama')->get() as $category)
                            <option value="{{ $category->id }}" {{ request('kategori') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <button type="submit" class="btn-primary py-3.5 px-8 rounded-xl sm:w-auto w-full shrink-0">
                    Cari Produk
                </button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Results Info -->
    @if(request('search') || request('kategori'))
        <div class="mb-10 flex items-center justify-between bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-lg font-medium text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Menampilkan hasil untuk: 
                @if(request('search'))
                    <span class="font-bold text-primary-600 ml-1">"{{ request('search') }}"</span>
                @endif
                @if(request('kategori'))
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 ml-2">
                        Kategori: {{ \App\Models\Category::find(request('kategori'))->nama ?? 'Tidak diketahui' }}
                    </span>
                @endif
            </h2>
            <a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:text-red-500 hover:underline transition-colors">Reset Filter</a>
        </div>
    @endif

    @if($products->count() > 0)
        <!-- Modern Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
                <div class="glass-card bg-white group flex flex-col overflow-hidden h-full">
                    <div class="relative w-full aspect-w-1 aspect-h-1 bg-gray-100 overflow-hidden">
                        @if($product->getFotoUrl())
                            <img src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama }}" class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm rounded-full px-3 py-1 text-xs font-bold text-primary-700 shadow-sm border border-white/50">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </div>
                    </div>
                    
                    <div class="p-6 flex-grow flex flex-col">
                        <p class="text-xs font-medium text-secondary-600 mb-1 tracking-wide uppercase">{{ $product->category->nama ?? 'Umum' }}</p>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1 group-hover:text-primary-600 transition-colors">{{ $product->nama }}</h3>
                        <p class="text-sm text-gray-500 line-clamp-2 mb-4 flex-grow">{{ $product->deskripsi }}</p>
                        
                        <div class="mt-auto pt-4 border-t border-gray-100">
                            <a href="{{ route('umkms.show', $product->umkm->id) }}" class="flex items-center group/umkm">
                                <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden ring-2 ring-white shadow-sm">
                                    @if($product->umkm->getFotoUrl())
                                        <img src="{{ $product->umkm->getFotoUrl() }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr($product->umkm->nama_umkm, 0, 1) }}
                                    @endif
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-700 group-hover/umkm:text-primary-600 truncate transition-colors">{{ $product->umkm->nama_umkm }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Custom Pagination -->
        <div class="mt-16 flex justify-center">
            {{ $products->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm">
            <div class="mx-auto w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Tidak ada produk ditemukan</h3>
            <p class="text-gray-500 max-w-md mx-auto">
                Maaf, tidak ada produk yang cocok dengan pencarian Anda. Silakan coba kata kunci lain atau reset filter pencarian.
            </p>
            @if(request('search') || request('kategori'))
                <div class="mt-8">
                    <a href="{{ route('products.index') }}" class="btn-primary">
                        Tampilkan Semua Produk
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>

<!-- Extra styles for blob animation in this page -->
<style>
@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
  animation: blob 7s infinite;
}
.animation-delay-2000 {
  animation-delay: 2s;
}
</style>
@endsection
