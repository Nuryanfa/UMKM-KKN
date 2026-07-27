@extends('layouts.app')

@section('title', setting('nama_website', 'Desa Mandiri') . ' - Membangun Ekonomi dari Desa')

@section('content')

{{-- === Hero Section (Stitch: Full-width bg image, dark overlay, gradient fade to cream) === --}}
<section class="relative min-h-[600px] h-[75vh] w-full flex items-center justify-center overflow-hidden">
    @php $banners = \App\Models\Banner::active()->get(); @endphp
    @if($banners->count() > 0)
        <div class="absolute inset-0 bg-cover bg-center z-0" style="background-image: url('{{ $banners->first()->getFotoUrl() }}')"></div>
    @else
        <div class="absolute inset-0 bg-primary z-0"></div>
    @endif
    <div class="absolute inset-0 bg-black/30 z-10"></div>
    <div class="absolute bottom-0 left-0 right-0 h-1/3 hero-gradient z-10"></div>
    
    <div class="relative z-20 text-center px-margin-mobile md:px-margin-desktop max-w-4xl mx-auto flex flex-col items-center">
        <h1 class="font-display text-display-lg md:text-[64px] md:leading-[72px] text-white mb-stack-md drop-shadow-lg">
            {{ setting('hero_title', 'Membangun Ekonomi dari Desa') }}
        </h1>
        <p class="text-body-lg text-white/90 mb-stack-lg max-w-2xl drop-shadow-md">
            {{ setting('hero_subtitle', 'Temukan berbagai produk unggulan, kerajinan tangan, kuliner khas, dan layanan jasa terbaik langsung dari para pelaku UMKM di desa kami.') }}
        </p>
        <div class="flex gap-stack-md">
            <a class="bg-primary text-white text-label-md font-semibold px-8 py-3 rounded hover:bg-surface-tint transition-all shadow-lg active:scale-95" href="{{ route('products.index') }}">Lihat Katalog</a>
            <a class="bg-white text-primary text-label-md font-semibold px-8 py-3 rounded border border-white hover:bg-soft-beige transition-all shadow-lg active:scale-95" href="{{ route('umkms.index') }}">Kenali UMKM</a>
        </div>
    </div>
</section>

<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop w-full">
    
    {{-- === Bento Grid: Village Introduction === --}}
    <section class="py-section-gap">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
            <div class="md:col-span-5 flex flex-col justify-center pr-0 md:pr-stack-lg">
                <span class="text-primary text-label-md uppercase tracking-wider mb-stack-sm font-semibold">Digital Heritage</span>
                <h2 class="font-display text-headline-lg mb-stack-md">Melestarikan Tradisi, <br/>Menggerakkan Masa Depan</h2>
                <p class="text-body-md text-on-surface-variant mb-stack-md">
                    {{ setting('deskripsi_website', 'Desa Mandiri menjembatani kesenjangan antara kerajinan tradisional desa dan konsumen modern. Kami menyediakan wadah bagi pengusaha pedesaan (UMKM) untuk memamerkan produk otentik berkualitas tinggi mereka.') }}
                </p>
                <p class="text-body-md text-on-surface-variant">Setiap pembelian mendukung penghidupan yang berkelanjutan dan membantu menjaga generasi keahlian tetap hidup.</p>
            </div>
            <div class="md:col-span-7 grid grid-cols-2 gap-stack-md h-[400px]">
                <div class="bg-white rounded-xl ambient-shadow overflow-hidden relative">
                    @if($banners->count() > 1)
                        <img src="{{ $banners->skip(1)->first()->getFotoUrl() }}" alt="Kerajinan Desa" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-soft-beige flex items-center justify-center text-on-surface-variant text-body-md">Foto Kerajinan</div>
                    @endif
                </div>
                <div class="grid grid-rows-2 gap-stack-md">
                    <div class="bg-secondary-container rounded-xl p-stack-md flex flex-col justify-center items-center text-center">
                        <span class="font-display text-display-lg text-primary mb-1">{{ $stats['umkm'] }}+</span>
                        <span class="text-label-md text-on-secondary-container font-semibold">Mitra UMKM Lokal</span>
                    </div>
                    <div class="bg-white rounded-xl ambient-shadow overflow-hidden relative">
                        @if($banners->count() > 2)
                            <img src="{{ $banners->skip(2)->first()->getFotoUrl() }}" alt="Produk Desa" class="absolute inset-0 w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-soft-beige flex items-center justify-center text-on-surface-variant text-body-md">{{ $stats['produk'] }}+ Produk</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- === Categories Section === --}}
    @if($categories->count() > 0)
    <section class="py-section-gap border-t border-border-low-contrast">
        <div class="mb-stack-lg">
            <span class="text-primary text-label-md uppercase tracking-wider mb-stack-sm block font-semibold">Kategori</span>
            <h2 class="font-display text-headline-lg">Jelajahi Berdasarkan Kategori</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-gutter">
            @foreach($categories as $cat)
                <a href="{{ route('products.index', ['kategori' => $cat->slug]) }}" class="bg-white rounded-xl border border-border-low-contrast ambient-shadow hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] transition-all duration-300 p-stack-md flex flex-col items-start group">
                    @if($cat->icon)
                        <span class="material-symbols-outlined text-primary text-[32px] mb-stack-sm">{{ $cat->icon }}</span>
                    @endif
                    <h3 class="font-display text-title-lg text-on-surface group-hover:text-primary transition-colors">{{ $cat->nama }}</h3>
                    <span class="text-label-sm text-on-surface-variant mt-1">{{ $cat->products()->active()->count() }} Produk</span>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- === Featured Products === --}}
    @if($featuredProducts->count() > 0)
    <section class="py-section-gap border-t border-border-low-contrast">
        <div class="flex items-end justify-between mb-stack-lg">
            <div>
                <span class="text-primary text-label-md uppercase tracking-wider mb-stack-sm block font-semibold">Produk Unggulan</span>
                <h2 class="font-display text-headline-lg">Koleksi Terkini dari Desa</h2>
            </div>
            <a href="{{ route('products.index') }}" class="hidden md:inline-block text-label-md text-primary hover:text-surface-tint transition-colors font-semibold">Lihat Semua →</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
            @foreach($featuredProducts as $product)
                <article class="bg-white rounded-xl border border-border-low-contrast ambient-shadow hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] transition-all duration-300 flex flex-col overflow-hidden group">
                    <div class="aspect-square w-full relative overflow-hidden bg-soft-beige">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama_produk }}">
                    </div>
                    <div class="p-stack-md flex flex-col flex-grow gap-stack-sm">
                        <h3 class="font-display text-title-lg text-on-surface line-clamp-2">{{ $product->nama_produk }}</h3>
                        <p class="font-display text-headline-md text-primary font-bold">{{ $product->getHargaFormatted() }}</p>
                        <div class="flex items-center gap-2 mt-auto pt-stack-sm border-t border-soft-beige">
                            <span class="material-symbols-outlined text-on-surface-variant text-[16px]">storefront</span>
                            <a href="{{ route('umkms.show', $product->umkm->slug) }}" class="text-label-sm text-on-surface-variant hover:text-primary transition-colors">{{ $product->umkm->nama_umkm }}</a>
                        </div>
                        <a href="{{ route('umkms.show', $product->umkm->slug) }}" class="mt-stack-sm w-full text-label-md text-center bg-soft-beige text-primary hover:bg-primary hover:text-white transition-colors py-3 rounded-lg border border-primary/20 hover:border-transparent active:scale-[0.98] block">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
        
        <div class="mt-stack-lg text-center md:hidden">
            <a href="{{ route('products.index') }}" class="text-label-md text-primary font-semibold">Lihat Semua Produk →</a>
        </div>
    </section>
    @endif
</div>

@endsection
