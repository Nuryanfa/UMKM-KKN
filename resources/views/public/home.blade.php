@extends('layouts.app')

@section('title', 'Beranda - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<!-- Hero Section -->
@php
    $heroSetting = setting('hero_image');
    $heroImage = $heroSetting && file_exists(storage_path('app/public/' . $heroSetting))
                 ? asset('storage/' . $heroSetting)
                 : 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1920&h=1080&fit=crop&q=80';
@endphp
<section class="relative h-screen min-h-[600px] flex items-center justify-center pt-20 overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat w-full h-full" style="background-image: url('{{ $heroImage }}')"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
    <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full flex flex-col items-center">
        <h1 class="text-display-lg font-display-lg text-white max-w-[640px] mb-6 drop-shadow-lg" data-aos="fade-up" data-aos-duration="1000">Membangun Ekonomi dari {{ setting('nama_desa', 'Desa Mandiri') }}</h1>
        <p class="text-body-lg font-body-lg text-white/90 max-w-[500px] mb-10 drop-shadow-md" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">Marketplace UMKM Desa, Memberdayakan Komunitas Lokal dan melestarikan warisan digital untuk kemakmuran bersama.</p>
        <div class="flex flex-col sm:flex-row gap-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
            <a class="px-8 py-3 bg-primary text-white rounded-full font-label-md text-label-md hover:bg-surface-tint transition-all shadow-lg hover:shadow-xl text-center" href="{{ route('products.index') }}">Belanja Sekarang</a>
            <a class="px-8 py-3 border-2 border-white text-white rounded-full font-label-md text-label-md hover:bg-white hover:text-primary transition-all text-center backdrop-blur-sm" href="#kategori">Jelajah Kategori</a>
        </div>
    </div>
</section>

<!-- Trust Bar (Floating) -->
<section class="relative z-20 -mt-10 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-premium p-8 text-center flex flex-col items-center gap-4 transition-transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">verified</span>
            </div>
            <h3 class="font-headline-md text-headline-md text-on-background">Kualitas Tinggi</h3>
            <p class="font-body-md text-body-md text-secondary">Produk pilihan dari pengrajin terbaik.</p>
        </div>
        <div class="bg-white rounded-xl shadow-premium p-8 text-center flex flex-col items-center gap-4 transition-transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
            </div>
            <h3 class="font-headline-md text-headline-md text-on-background">Dukung Lokal</h3>
            <p class="font-body-md text-body-md text-secondary">Memberdayakan ekonomi masyarakat desa.</p>
        </div>
        <div class="bg-white rounded-xl shadow-premium p-8 text-center flex flex-col items-center gap-4 transition-transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
            </div>
            <h3 class="font-headline-md text-headline-md text-on-background">Langsung Sumber</h3>
            <p class="font-body-md text-body-md text-secondary">Harga terbaik tanpa perantara.</p>
        </div>
    </div>
</section>

<!-- Kategori Produk -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto" id="kategori">
    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-headline-lg font-headline-lg text-on-background mb-4">Kategori Pilihan</h2>
        <p class="text-body-md font-body-md text-secondary max-w-2xl mx-auto">Temukan beragam karya otentik dan hasil bumi berkualitas dari {{ setting('nama_desa', 'Desa Mandiri') }}.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-4">
        @php
            $defaultImages = [
                'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&h=600&fit=crop&q=80',
                'https://images.unsplash.com/photo-1587393855524-087f83d95bc9?w=800&h=600&fit=crop&q=80',
                'https://images.unsplash.com/photo-1518544837583-1627c2443a99?w=800&h=600&fit=crop&q=80',
                'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&h=600&fit=crop&q=80',
            ];
            $catIndex = 0;
            $delay = 100;
        @endphp
        
        @foreach($categories as $category)
            <a class="group block relative h-[360px] rounded-2xl overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="{{ $delay }}" href="{{ route('products.index', ['category' => $category->slug]) }}">
                <img alt="{{ $category->nama }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="{{ $defaultImages[$catIndex % 4] }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                    <span class="text-label-sm font-label-md text-primary">{{ $category->products_count ?? 0 }} Produk</span>
                </div>
                <div class="absolute bottom-6 left-6 right-6">
                    <h3 class="text-title-lg font-title-lg text-white font-bold mb-1">{{ $category->nama }}</h3>
                    <p class="text-label-sm font-label-sm text-white/80">Karya Lokal</p>
                </div>
            </a>
            @php 
                $catIndex++; 
                $delay += 100;
            @endphp
        @endforeach
    </div>
</section>

<!-- Impact Stats Section -->
<section class="bg-primary py-20 relative overflow-hidden">
    <!-- Subtle Pattern overlay -->
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop relative z-10">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-headline-lg font-headline-lg text-white mb-4">Dampak Kami</h2>
            <p class="text-body-md font-body-md text-white/80 max-w-2xl mx-auto">Bersama membangun ekosistem digital untuk kesejahteraan warga desa.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-white/20">
            <div class="py-6 md:py-0 flex flex-col items-center justify-center" data-aos="fade-up" data-aos-delay="100">
                <div class="text-display-lg font-display-lg text-tertiary-fixed mb-2 flex items-baseline justify-center">
                    <span class="count-up" data-target="120">120</span><span class="text-headline-lg">+</span>
                </div>
                <p class="text-title-lg font-title-lg text-white">Pengrajin</p>
            </div>
            <div class="py-6 md:py-0 flex flex-col items-center justify-center" data-aos="fade-up" data-aos-delay="200">
                <div class="text-display-lg font-display-lg text-tertiary-fixed mb-2 flex items-baseline justify-center">
                    <span class="count-up" data-target="500">500</span><span class="text-headline-lg">+</span>
                </div>
                <p class="text-title-lg font-title-lg text-white">Produk Lokal</p>
            </div>
            <div class="py-6 md:py-0 flex flex-col items-center justify-center" data-aos="fade-up" data-aos-delay="300">
                <div class="text-display-lg font-display-lg text-tertiary-fixed mb-2 flex items-baseline justify-center">
                    <span class="count-up" data-target="1">1</span>
                </div>
                <p class="text-title-lg font-title-lg text-white">Desa Terhubung</p>
            </div>
        </div>
    </div>
</section>

<!-- Produk Pilihan Teratas -->
@if(isset($featuredProducts) && $featuredProducts->count() > 0)
<section class="bg-surface py-section-gap px-margin-mobile md:px-margin-desktop">
    <div class="max-w-container-max mx-auto">
        <div class="flex justify-between items-end mb-10" data-aos="fade-up">
            <div>
                <h2 class="text-headline-lg font-headline-lg text-on-background mb-2">Produk Unggulan</h2>
                <p class="text-body-md font-body-md text-secondary">Pilihan terbaik minggu ini dari UMKM lokal.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-primary font-label-md text-label-md hover:underline flex items-center">Lihat Semua <span class="material-symbols-outlined ml-1 text-[20px]">arrow_forward</span></a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php $delay = 100; @endphp
            @foreach($featuredProducts as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="bg-white rounded-xl overflow-hidden shadow-soft hover:shadow-soft-hover transition-all hover:-translate-y-1 group flex flex-col h-full border border-border-low-contrast" data-aos="fade-up" data-aos-delay="{{ $delay }}">
                <div class="relative h-60 bg-soft-beige overflow-hidden">
                    <img src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5 flex-grow flex flex-col">
                    <div class="text-label-sm font-label-sm text-primary mb-2">{{ $product->category->nama ?? 'Umum' }}</div>
                    <h3 class="font-title-lg text-title-lg text-on-background mb-1 line-clamp-2">{{ $product->nama_produk }}</h3>
                    <p class="text-label-sm text-secondary mb-4">{{ $product->umkm->nama_umkm ?? '-' }}</p>
                    <div class="mt-auto flex justify-between items-center">
                        <span class="font-bold text-title-lg text-primary">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                        <div class="w-10 h-10 rounded-full bg-soft-beige flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                        </div>
                    </div>
                </div>
            </a>
            @php $delay += 100; @endphp
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
