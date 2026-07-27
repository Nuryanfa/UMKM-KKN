@extends('layouts.app')

@section('title', $umkm->nama_umkm . ' - ' . setting('nama_website', 'Desa Mandiri'))

@section('content')

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg md:py-section-gap flex flex-col gap-stack-lg">
    
    {{-- Breadcrumbs --}}
    <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant mb-4">
        <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="{{ route('umkms.index') }}">Direktori</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-on-surface font-semibold">{{ $umkm->nama_umkm }}</span>
    </nav>

    {{-- Profile Header --}}
    <div class="bg-white rounded-xl border border-border-low-contrast ambient-shadow p-stack-lg">
        <div class="flex flex-col md:flex-row gap-gutter items-start">
            {{-- Avatar --}}
            <div class="w-32 h-32 md:w-40 md:h-40 rounded-xl overflow-hidden bg-soft-beige shrink-0 ambient-shadow">
                <img src="{{ $umkm->getFotoUrl() }}" alt="{{ $umkm->nama_umkm }}" class="w-full h-full object-cover">
            </div>
            
            {{-- Info --}}
            <div class="flex-grow">
                <div class="flex items-center gap-2 mb-stack-sm">
                    <h1 class="font-display text-headline-lg text-on-surface">{{ $umkm->nama_umkm }}</h1>
                </div>
                
                @if($umkm->pemilik)
                    <p class="text-label-md text-on-surface-variant mb-stack-sm">Pemilik: <span class="text-on-surface font-semibold">{{ $umkm->pemilik }}</span></p>
                @endif
                
                <p class="text-body-lg text-on-surface-variant mb-stack-md max-w-2xl whitespace-pre-line">{{ $umkm->deskripsi }}</p>
                
                <div class="flex flex-wrap gap-stack-md">
                    @if($umkm->alamat)
                        <div class="flex items-center gap-2 text-body-md text-on-surface-variant bg-soft-beige px-4 py-2 rounded-lg">
                            <span class="material-symbols-outlined text-primary text-[20px]">location_on</span>
                            {{ $umkm->alamat }}
                        </div>
                    @endif
                    @if($umkm->telepon)
                        <div class="flex items-center gap-2 text-body-md text-on-surface-variant bg-soft-beige px-4 py-2 rounded-lg">
                            <span class="material-symbols-outlined text-primary text-[20px]">call</span>
                            {{ $umkm->telepon }}
                        </div>
                    @endif
                    @if($umkm->category)
                        <div class="flex items-center gap-2 text-body-md text-on-surface-variant bg-soft-beige px-4 py-2 rounded-lg">
                            <span class="material-symbols-outlined text-primary text-[20px]">category</span>
                            {{ $umkm->category->nama }}
                        </div>
                    @endif
                    <div class="flex items-center gap-2 text-body-md text-on-surface-variant bg-soft-beige px-4 py-2 rounded-lg">
                        <span class="material-symbols-outlined text-primary text-[20px]">inventory_2</span>
                        {{ $umkm->products->count() }} Produk
                    </div>
                </div>
                
                @if($umkm->whatsapp)
                    <a href="{{ $umkm->whatsappUrl() }}" target="_blank" class="mt-stack-md inline-block text-label-md bg-primary text-white px-8 py-3 rounded hover:bg-surface-tint transition-all shadow-sm active:scale-95">
                        Hubungi via WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Maps Embed --}}
    @if($umkm->maps_embed)
    <div class="bg-white rounded-xl border border-border-low-contrast ambient-shadow overflow-hidden">
        <div class="p-stack-md border-b border-border-low-contrast">
            <h2 class="font-display text-title-lg text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">map</span>
                Lokasi
            </h2>
        </div>
        <div class="aspect-video">
            {!! $umkm->maps_embed !!}
        </div>
    </div>
    @endif

    {{-- Products Section --}}
    <section>
        <div class="mb-stack-lg border-b border-border-low-contrast pb-stack-md">
            <h2 class="font-display text-headline-lg text-on-surface">Produk dari {{ $umkm->nama_umkm }}</h2>
        </div>
        
        @if($umkm->products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter">
                @foreach($umkm->products as $product)
                    <article id="produk-{{ $product->id }}" class="bg-white rounded-xl border border-border-low-contrast ambient-shadow hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] transition-all duration-300 flex flex-col overflow-hidden group">
                        <div class="aspect-square w-full relative overflow-hidden bg-soft-beige">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama_produk }}">
                        </div>
                        <div class="p-stack-md flex flex-col flex-grow gap-stack-sm">
                            @if($product->category)
                                <span class="text-label-sm text-on-surface-variant">{{ $product->category->nama }}</span>
                            @endif
                            <h3 class="font-display text-title-lg text-on-surface line-clamp-2">{{ $product->nama_produk }}</h3>
                            <p class="text-body-md text-on-surface-variant line-clamp-2">{{ $product->deskripsi }}</p>
                            <div class="flex items-center gap-2 mt-auto">
                                <p class="font-display text-headline-md text-primary font-bold">{{ $product->getHargaFormatted() }}</p>
                                @if($product->satuan)
                                    <span class="text-label-sm text-on-surface-variant">/ {{ $product->satuan }}</span>
                                @endif
                            </div>
                            @if($product->stok_status)
                                <span class="text-label-sm {{ $product->stok_status === 'tersedia' ? 'text-success' : 'text-error' }}">
                                    {{ ucfirst($product->stok_status) }}
                                </span>
                            @endif
                            
                            @if($umkm->whatsapp)
                                <a href="{{ $product->whatsappOrderUrl() }}" target="_blank" class="mt-stack-sm w-full text-label-md text-center bg-soft-beige text-primary hover:bg-primary hover:text-white transition-colors py-3 rounded-lg border border-primary/20 hover:border-transparent active:scale-[0.98] block">
                                    Pesan via WhatsApp
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="text-center py-section-gap bg-white rounded-xl border border-border-low-contrast ambient-shadow">
                <span class="material-symbols-outlined text-[48px] text-surface-dim mb-4">inventory_2</span>
                <h3 class="font-display text-title-lg text-on-surface mb-2">Belum Ada Produk</h3>
                <p class="text-body-md text-on-surface-variant">UMKM ini belum menambahkan produk ke dalam katalog.</p>
            </div>
        @endif
    </section>
</main>
@endsection
