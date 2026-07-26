@extends('layouts.app')

@section('title', setting('nama_website', 'Sistem Informasi UMKM Desa') . ' - Beranda')

@section('content')

@php
    $banners = \App\Models\Banner::active()->get();
@endphp

<!-- Immersive Hero Section -->
<div class="relative bg-dark overflow-hidden min-h-[90vh] flex items-center">
    @if($banners->count() > 0)
        <!-- Slider Implementation (Fading instead of snapping for premium feel) -->
        <div class="absolute inset-0 w-full h-full" x-data="{ activeSlide: 0, slides: {{ $banners->count() }} }" x-init="setInterval(() => { activeSlide = activeSlide === slides - 1 ? 0 : activeSlide + 1 }, 5000)">
            @foreach($banners as $index => $banner)
                <div class="absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out" 
                     x-show="activeSlide === {{ $index }}"
                     x-transition:enter="opacity-0"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="opacity-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     style="display: {{ $index === 0 ? 'block' : 'none' }};">
                    <img src="{{ $banner->getFotoUrl() }}" alt="{{ $banner->judul }}" class="absolute inset-0 w-full h-full object-cover transform scale-105 transition-transform duration-[10000ms] ease-out" :class="{'scale-100': activeSlide === {{ $index }}}">
                    <!-- Premium Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-r from-dark/90 via-dark/60 to-transparent"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-dark via-transparent to-transparent opacity-80"></div>
                </div>
            @endforeach
            
            <!-- Banner Content over the slider -->
            <div class="absolute inset-0 flex items-center z-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    @foreach($banners as $index => $banner)
                        <div x-show="activeSlide === {{ $index }}" 
                             x-transition:enter="transition ease-out duration-700 delay-300"
                             x-transition:enter-start="opacity-0 translate-y-8"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             style="display: {{ $index === 0 ? 'block' : 'none' }};"
                             class="max-w-3xl">
                            <span class="inline-block py-1 px-3 rounded-full bg-primary-500/20 text-primary-300 text-sm font-semibold tracking-wider uppercase mb-4 border border-primary-500/30 backdrop-blur-sm">
                                UMKM Unggulan
                            </span>
                            <h2 class="text-4xl md:text-5xl lg:text-7xl font-extrabold text-white leading-tight mb-6 drop-shadow-lg tracking-tight">
                                {{ $banner->judul }}
                            </h2>
                            @if($banner->deskripsi)
                                <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl leading-relaxed">
                                    {{ $banner->deskripsi }}
                                </p>
                            @endif
                            @if($banner->link_url)
                                <a href="{{ $banner->link_url }}" class="btn-primary rounded-full px-8 py-4 text-lg">
                                    Lihat Selengkapnya
                                    <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Indicators -->
            @if($banners->count() > 1)
            <div class="absolute bottom-10 left-0 right-0 flex justify-center space-x-3 z-20">
                @foreach($banners as $index => $banner)
                    <button @click="activeSlide = {{ $index }}" 
                            class="w-12 h-1.5 rounded-full transition-all duration-300 focus:outline-none"
                            :class="{'bg-primary-500 w-12': activeSlide === {{ $index }}, 'bg-white/30 hover:bg-white/50 w-6': activeSlide !== {{ $index }}}">
                    </button>
                @endforeach
            </div>
            @endif
        </div>
    @else
        <!-- Fallback to static hero if no banners -->
        <div class="absolute inset-0">
            @php $heroImage = setting('hero_image'); @endphp
            @if($heroImage && \Illuminate\Support\Facades\Storage::disk('public')->exists($heroImage))
                <img class="w-full h-full object-cover" src="{{ asset('storage/'.$heroImage) }}" alt="Hero">
            @else
                <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1556761175-5973dc0f32d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1600&q=80" alt="UMKM">
            @endif
            <div class="absolute inset-0 bg-gradient-to-r from-dark/95 via-dark/80 to-dark/40"></div>
            <div class="absolute inset-0 pattern-grid opacity-20"></div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center pt-20">
            <div class="md:w-3/5 text-center md:text-left mb-12 md:mb-0 animate-fade-in-up">
                <span class="inline-block py-1 px-3 rounded-full bg-primary-500/20 text-primary-300 text-sm font-semibold tracking-wider uppercase mb-4 border border-primary-500/30 backdrop-blur-sm">
                    Jelajahi Potensi Lokal
                </span>
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white tracking-tight leading-tight mb-6">
                    <span class="block">{{ setting('hero_title', 'Pusat Produk & Jasa') }}</span>
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-primary-200">{{ setting('nama_desa', 'Desa Kita') }}</span>
                </h1>
                <p class="mt-4 text-lg md:text-xl text-gray-300 max-w-2xl mx-auto md:mx-0 mb-8 leading-relaxed">
                    {{ setting('hero_subtitle', 'Temukan berbagai produk unggulan, kerajinan tangan, kuliner khas, dan layanan jasa terbaik langsung dari para pelaku UMKM di desa kami.') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('products.index') }}" class="btn-primary px-8 py-4 rounded-full text-lg shadow-primary-500/30">
                        Mulai Belanja
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </a>
                    <a href="{{ route('umkms.index') }}" class="inline-flex justify-center items-center px-8 py-4 border-2 border-white/20 text-lg font-medium rounded-full text-white bg-white/5 hover:bg-white/10 backdrop-blur-sm transition-all duration-300">
                        Lihat Daftar UMKM
                    </a>
                </div>
            </div>
            
            <!-- Glassmorphism Floating Card -->
            <div class="md:w-2/5 hidden md:block">
                <div class="relative w-full max-w-sm mx-auto animate-float">
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary-500 to-secondary-500 rounded-3xl blur-2xl opacity-40"></div>
                    <div class="relative bg-white/10 backdrop-blur-xl border border-white/20 p-8 rounded-3xl shadow-2xl">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-white font-semibold text-lg">Statistik Desa</h3>
                            <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-primary-500/20 flex items-center justify-center text-primary-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-3xl font-bold text-white">{{ \App\Models\Umkm::count() }}</p>
                                    <p class="text-gray-400 text-sm">UMKM Terdaftar</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-secondary-500/20 flex items-center justify-center text-secondary-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-3xl font-bold text-white">{{ \App\Models\Product::count() }}</p>
                                    <p class="text-gray-400 text-sm">Produk Tersedia</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modern Categories Section -->
<div class="py-20 bg-slate-50 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-primary-600 font-semibold tracking-wide uppercase text-sm mb-2">Kategori</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Jelajahi Berdasarkan Kategori
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-primary-500 to-primary-200 mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6">
            @foreach(\App\Models\Category::all() as $category)
                <a href="{{ route('products.index', ['kategori' => $category->id]) }}" class="group block">
                    <div class="bg-white rounded-2xl p-6 text-center shadow-soft hover:shadow-xl hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                        <div class="mx-auto h-16 w-16 bg-primary-50 text-primary-600 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-primary-600 group-hover:text-white transition-colors duration-300">
                            <!-- Icon logic (Fallback to generic if specific not found) -->
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if(stripos($category->nama, 'makan') !== false || stripos($category->nama, 'kulin') !== false)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15a2 2 0 01-2 2H5a2 2 0 01-2-2v-4a2 2 0 012-2h14a2 2 0 012 2v4zM21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"></path>
                                @elseif(stripos($category->nama, 'minum') !== false)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.958 17.958 0 0112 21a17.958 17.958 0 01-8.716-6.747m0 0A8.959 8.959 0 013 12c0-.778.099-1.533.284-2.253"></path>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                @endif
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900 group-hover:text-primary-600 transition-colors">{{ $category->nama }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $category->products()->count() }} Produk</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Premium Featured Products Section -->
@php
    $featuredProducts = \App\Models\Product::with('umkm')->latest()->take(8)->get();
@endphp
@if($featuredProducts->count() > 0)
<div class="py-24 bg-white relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-0 right-0 -mr-32 -mt-32 w-96 h-96 rounded-full bg-primary-50 opacity-50 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-32 -mb-32 w-96 h-96 rounded-full bg-secondary-50 opacity-50 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div>
                <h2 class="text-primary-600 font-semibold tracking-wide uppercase text-sm mb-2">Terbaru</h2>
                <h3 class="text-3xl font-extrabold text-gray-900 tracking-tight">Produk Unggulan</h3>
            </div>
            <a href="{{ route('products.index') }}" class="group text-primary-600 font-medium hover:text-primary-700 flex items-center transition-colors">
                Lihat semua produk
                <svg class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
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
                        <h4 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1 group-hover:text-primary-600 transition-colors">{{ $product->nama }}</h4>
                        <p class="text-sm text-gray-500 line-clamp-2 mb-4 flex-grow">{{ $product->deskripsi }}</p>
                        
                        <div class="mt-auto pt-4 border-t border-gray-100">
                            <a href="{{ route('umkms.show', $product->umkm->id) }}" class="flex items-center group/umkm">
                                <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden">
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
    </div>
</div>
@endif

@endsection
