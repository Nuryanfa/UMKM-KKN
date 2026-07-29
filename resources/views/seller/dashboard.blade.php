@extends('layouts.seller')

@section('title', 'Dashboard Penjual - Desa Mandiri')
@section('header', 'Dashboard Overview')

@section('content')
@if(!$umkm)
    <div class="bg-white rounded-xl border border-border-low-contrast p-stack-lg shadow-[0px_4px_20px_rgba(0,0,0,0.04)] mb-section-gap text-center">
        <h3 class="font-display text-headline-md text-primary mb-stack-sm">Selamat datang, {{ auth()->user()->name }}!</h3>
        <p class="text-body-md text-on-surface-variant mb-stack-md">Anda belum memiliki toko UMKM. Silakan lengkapi profil UMKM Anda terlebih dahulu (Saat ini fitur ini perlu ditambahkan oleh Admin).</p>
    </div>
@else
    <!-- Stat Cards (Bento-ish Grid) -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-section-gap">
        <!-- Card 1 -->
        <div class="bg-white border border-border-low-contrast rounded-xl p-stack-lg shadow-[0px_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] transition-shadow flex flex-col justify-between">
            <div class="flex justify-between items-start mb-stack-md">
                <span class="font-display text-title-lg text-secondary">Total Produk</span>
                <div class="w-10 h-10 rounded-full bg-primary-container/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary fill">storefront</span>
                </div>
            </div>
            <div>
                <h3 class="font-display text-display-lg text-primary mb-unit">{{ $productsCount }}</h3>
                <p class="text-label-sm text-secondary flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    Live di marketplace
                </p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-border-low-contrast rounded-xl p-stack-lg shadow-[0px_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] transition-shadow flex flex-col justify-between">
            <div class="flex justify-between items-start mb-stack-md">
                <span class="font-display text-title-lg text-secondary">Pesanan (Contoh)</span>
                <div class="w-10 h-10 rounded-full bg-tertiary-container/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-tertiary fill">shopping_bag</span>
                </div>
            </div>
            <div>
                <h3 class="font-display text-display-lg text-primary mb-unit">0</h3>
                <p class="text-label-sm text-secondary flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                    Belum ada pesanan
                </p>
            </div>
        </div>
        
        <!-- Card 3 -->
        <div class="bg-white border border-border-low-contrast rounded-xl p-stack-lg shadow-[0px_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] transition-shadow flex flex-col justify-between">
            <div class="flex justify-between items-start mb-stack-md">
                <span class="font-display text-title-lg text-secondary">Total Dilihat (Contoh)</span>
                <div class="w-10 h-10 rounded-full bg-secondary-container/30 flex items-center justify-center">
                    <span class="material-symbols-outlined text-secondary fill">visibility</span>
                </div>
            </div>
            <div>
                <h3 class="font-display text-display-lg text-primary mb-unit">0</h3>
                <p class="text-label-sm text-secondary flex items-center gap-1">
                    Kunjungan produk Anda
                </p>
            </div>
        </div>
    </section>

    <!-- Recent Orders Table (Placeholder) -->
    <section class="bg-white border border-border-low-contrast rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.04)] overflow-hidden">
        <div class="p-stack-md border-b border-border-low-contrast flex justify-between items-center bg-soft-beige">
            <h3 class="font-display text-title-lg text-primary">Pesanan Terbaru</h3>
            <button class="text-label-md text-primary hover:underline flex items-center gap-1">
                Lihat Semua
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </div>
        <div class="p-stack-lg text-center">
            <p class="text-body-md text-secondary">Belum ada pesanan terbaru.</p>
        </div>
    </section>
@endif
@endsection
