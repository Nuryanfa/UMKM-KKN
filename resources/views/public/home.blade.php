@extends('layouts.app')

@section('title', setting('nama_website', 'Sistem Informasi UMKM Desa') . ' - Beranda')

@section('content')

@php
    $banners = \App\Models\Banner::active()->get();
@endphp

<!-- Hero Section with Banners -->
<div class="relative bg-white overflow-hidden border-b border-gray-100">
    @if($banners->count() > 0)
        <!-- Slider Implementation -->
        <div class="relative h-[400px] sm:h-[500px] lg:h-[600px] w-full bg-gray-100 overflow-hidden flex snap-x snap-mandatory overflow-x-auto" style="scrollbar-width: none;">
            @foreach($banners as $banner)
                <div class="flex-none w-full h-full relative snap-center">
                    <img src="{{ $banner->getFotoUrl() }}" alt="{{ $banner->judul }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                    <div class="absolute inset-0 flex items-center">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center sm:text-left">
                            <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl max-w-3xl drop-shadow-md">
                                {{ $banner->judul }}
                            </h2>
                            @if($banner->deskripsi)
                                <p class="mt-4 text-xl text-gray-100 max-w-2xl drop-shadow">
                                    {{ $banner->deskripsi }}
                                </p>
                            @endif
                            @if($banner->link_url)
                                <div class="mt-8">
                                    <a href="{{ $banner->link_url }}" class="inline-flex rounded-md shadow">
                                        <span class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary-700 bg-white hover:bg-gray-50">
                                            Selengkapnya
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- Scroll instruction -->
        @if($banners->count() > 1)
        <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2">
            <span class="text-white text-xs bg-black bg-opacity-30 px-3 py-1 rounded-full backdrop-blur-sm">Geser untuk melihat banner lain →</span>
        </div>
        @endif
    @else
        <!-- Fallback to static hero if no banners -->
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 pt-16 sm:pt-24 lg:pt-32">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">{{ setting('hero_title', 'Pusat Produk & Jasa') }}</span>
                            <span class="block text-primary-600">{{ setting('nama_desa', 'Desa Kita') }}</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            {{ setting('hero_subtitle', 'Temukan berbagai produk unggulan, kerajinan tangan, kuliner khas, dan layanan jasa terbaik langsung dari para pelaku UMKM di desa kami.') }}
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                            <div class="rounded-md shadow">
                                <a href="{{ route('products.index') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 md:py-4 md:text-lg md:px-10 transition-colors">
                                    Lihat Katalog
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <a href="{{ route('umkms.index') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-primary-700 bg-primary-50 hover:bg-primary-100 md:py-4 md:text-lg md:px-10 transition-colors">
                                    Daftar UMKM
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
            @php $heroImage = setting('hero_image'); @endphp
            @if($heroImage && \Illuminate\Support\Facades\Storage::disk('public')->exists($heroImage))
                <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="{{ asset('storage/'.$heroImage) }}" alt="Hero">
            @else
                <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1556761175-5973dc0f32d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1600&q=80" alt="UMKM">
            @endif
        </div>
    @endif
</div>

<!-- Stats Section -->
<div class="bg-primary-700">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:py-16 sm:px-6 lg:px-8 lg:py-16">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                Tumbuh Bersama Ekonomi Desa
            </h2>
            <p class="mt-3 text-xl text-primary-200 sm:mt-4">
                Dukung terus pelaku usaha mikro, kecil, dan menengah lokal.
            </p>
        </div>
        <dl class="mt-10 text-center sm:max-w-3xl sm:mx-auto sm:grid sm:grid-cols-2 sm:gap-8">
            <div class="flex flex-col">
                <dt class="order-2 mt-2 text-lg leading-6 font-medium text-primary-200">
                    UMKM Terdaftar
                </dt>
                <dd class="order-1 text-5xl font-extrabold text-white">
                    {{ $stats['umkm'] }}
                </dd>
            </div>
            <div class="flex flex-col mt-10 sm:mt-0">
                <dt class="order-2 mt-2 text-lg leading-6 font-medium text-primary-200">
                    Produk & Jasa
                </dt>
                <dd class="order-1 text-5xl font-extrabold text-white">
                    {{ $stats['produk'] }}
                </dd>
            </div>
        </dl>
    </div>
</div>

<!-- Categories Section -->
@if($categories->count() > 0)
<div class="bg-gray-50 py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-base font-semibold text-primary-600 tracking-wide uppercase">Kategori</h2>
            <p class="mt-1 text-3xl font-extrabold text-gray-900 sm:text-4xl sm:tracking-tight">Pilihan Produk & Jasa</p>
            <p class="max-w-xl mt-5 mx-auto text-xl text-gray-500">Jelajahi berbagai penawaran menarik dari warga desa berdasarkan kategorinya.</p>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['kategori' => $category->slug]) }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-primary-300 transition-all group">
                    <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">{{ $category->icon ?? '🛍️' }}</div>
                    <h3 class="text-sm font-medium text-gray-900 group-hover:text-primary-600">{{ $category->nama }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Featured Products Section -->
@if($featuredProducts->count() > 0)
<div class="bg-white py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="text-base font-semibold text-primary-600 tracking-wide uppercase">Rekomendasi</h2>
                <p class="mt-1 text-3xl font-extrabold text-gray-900 sm:text-4xl sm:tracking-tight">Produk Unggulan</p>
            </div>
            <a href="{{ route('products.index') }}" class="hidden sm:inline-flex items-center text-primary-600 hover:text-primary-500 font-medium">
                Lihat Semua
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-lg transition-shadow">
                    <!-- Image -->
                    <div class="aspect-w-1 aspect-h-1 bg-gray-200 overflow-hidden group relative">
                        <img src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama_produk }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                        @if($product->stok_status == 'preorder')
                            <div class="absolute top-2 right-2 bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded-md">PRE-ORDER</div>
                        @elseif($product->stok_status == 'habis')
                            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                <span class="bg-red-500 text-white font-bold px-3 py-1 rounded-md">HABIS</span>
                            </div>
                        @endif
                        <div class="absolute top-2 left-2 bg-white/90 backdrop-blur-sm text-gray-800 text-xs font-semibold px-2 py-1 rounded-md shadow-sm">
                            {{ $product->category->nama ?? 'Umum' }}
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="mb-2">
                            <a href="{{ route('umkms.show', $product->umkm->slug) }}" class="text-xs text-primary-600 font-medium hover:underline">{{ $product->umkm->nama_umkm }}</a>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1 leading-tight">{{ $product->nama_produk }}</h3>
                        <p class="text-sm text-gray-500 mb-4 line-clamp-2 flex-1">{{ $product->deskripsi }}</p>
                        
                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                            <span class="text-lg font-bold text-gray-900">
                                {{ $product->getHargaFormatted() }}
                                @if($product->satuan)
                                    <span class="text-xs font-normal text-gray-500">/{{ $product->satuan }}</span>
                                @endif
                            </span>
                            
                            <a href="{{ $product->whatsappOrderUrl() }}" target="_blank" class="w-10 h-10 rounded-full bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-600 hover:text-white transition-colors" title="Pesan via WhatsApp">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 21.055a8.96 8.96 0 01-4.577-1.258l-.33-.195-3.393.89.904-3.308-.215-.34a8.963 8.963 0 01-1.378-4.79C3.042 7.03 7.07 3 12.031 3c4.962 0 8.99 4.029 8.99 8.99 0 4.962-4.028 8.99-8.99 8.99h-.001v.075zm0-16.326c-4.032 0-7.31 3.277-7.31 7.31 0 1.58.5 3.09 1.455 4.3l.115.148-.532 1.944 1.996-.523.155.092a7.288 7.288 0 003.882 1.114v-.001c4.032 0 7.31-3.277 7.31-7.31 0-4.031-3.278-7.31-7.31-7.31zm3.834 10.02c-.21-.105-1.24-.613-1.433-.683-.192-.07-.333-.105-.473.105-.14.21-.543.682-.665.823-.122.14-.245.157-.455.052-2.124-1.064-3.28-2.115-4.58-4.32-.122-.21-.013-.323.091-.428.095-.095.21-.245.315-.367.105-.122.14-.21.21-.35.07-.14.035-.262-.017-.367-.052-.105-.473-1.137-.648-1.557-.17-.41-.34-.356-.473-.362-.122-.006-.263-.007-.403-.007a.774.774 0 00-.56.262c-.193.21-.735.717-.735 1.75 0 1.032.753 2.03 8.58 2.152.122.14 1.557 2.379 3.78 3.324.524.223.935.355 1.255.455.526.166 1.004.142 1.385.087.426-.062 1.24-.507 1.415-1.002.175-.495.175-.92.122-1.002-.052-.082-.192-.128-.402-.234z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-8 text-center sm:hidden">
            <a href="{{ route('products.index') }}" class="inline-flex items-center text-primary-600 hover:text-primary-500 font-medium">
                Lihat Semua Produk
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</div>
@endif

@endsection
