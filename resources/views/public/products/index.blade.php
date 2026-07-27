@extends('layouts.app')

@section('title', 'Katalog Produk - ' . setting('nama_website', 'Desa Mandiri'))

@section('content')

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg md:py-section-gap flex flex-col gap-stack-lg">
    
    {{-- Breadcrumbs --}}
    <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant mb-4">
        <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-on-surface font-semibold">Produk</span>
    </nav>

    {{-- Page Header --}}
    <div class="mb-stack-lg">
        <h1 class="font-display text-display-lg text-on-surface mb-stack-sm">Katalog Produk Desa</h1>
        <p class="text-body-lg text-on-surface-variant max-w-2xl">Jelajahi kerajinan tangan otentik, hasil bumi segar, dan produk unik langsung dari pengrajin desa.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-gutter relative">
        
        {{-- Sidebar Filters (using $categories from controller) --}}
        <aside class="w-full lg:w-64 shrink-0 flex flex-col gap-stack-lg">
            <div class="bg-white p-stack-md rounded-xl border border-border-low-contrast ambient-shadow">
                <h3 class="font-display text-title-lg text-on-surface mb-stack-md border-b border-border-low-contrast pb-2">Kategori</h3>
                <div class="flex flex-col gap-stack-sm">
                    <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-2 py-1.5 rounded {{ !request('kategori') ? 'text-primary font-semibold bg-soft-beige' : 'text-on-surface hover:text-primary' }} transition-colors">
                        <span class="text-body-md">Semua Kategori</span>
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('products.index', ['kategori' => $category->slug]) }}" class="flex items-center justify-between gap-3 px-2 py-1.5 rounded {{ request('kategori') == $category->slug ? 'text-primary font-semibold bg-soft-beige' : 'text-on-surface hover:text-primary' }} transition-colors">
                            <span class="text-body-md">{{ $category->nama }}</span>
                            <span class="text-label-sm text-on-surface-variant">{{ $category->products()->active()->count() }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex-grow flex flex-col gap-stack-lg">
            {{-- Search Bar (filter uses 'q' per KatalogController) --}}
            <div class="flex flex-col sm:flex-row justify-between items-center gap-stack-md bg-white p-stack-md rounded-xl border border-border-low-contrast ambient-shadow">
                <form action="{{ route('products.index') }}" method="GET" class="relative w-full sm:w-96">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary">search</span>
                    <input name="q" value="{{ request('q') }}" class="w-full pl-12 pr-4 py-3 bg-soft-beige border-none rounded-full text-body-md text-on-surface focus:ring-2 focus:ring-primary focus:bg-white transition-colors" placeholder="Cari produk desa..." type="text">
                </form>
            </div>

            {{-- Active filter display --}}
            @if(request('q') || request('kategori'))
                <div class="flex items-center gap-2 text-body-md text-on-surface-variant">
                    <span>Menampilkan hasil untuk:</span>
                    @if(request('q'))
                        <span class="bg-soft-beige text-on-surface font-semibold px-3 py-1 rounded">"{{ request('q') }}"</span>
                    @endif
                    @if(request('kategori'))
                        @php $activeCat = $categories->firstWhere('slug', request('kategori')); @endphp
                        @if($activeCat)
                            <span class="bg-soft-beige text-on-surface font-semibold px-3 py-1 rounded">{{ $activeCat->nama }}</span>
                        @endif
                    @endif
                    <a href="{{ route('products.index') }}" class="text-label-sm text-primary hover:underline ml-2">Reset</a>
                </div>
            @endif

            {{-- Product Grid (Stitch: 4 cols xl, 3 lg, 2 sm) --}}
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter">
                    @foreach($products as $product)
                        <article class="bg-white rounded-xl border border-border-low-contrast ambient-shadow hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] transition-all duration-300 flex flex-col overflow-hidden group">
                            <div class="aspect-square w-full relative overflow-hidden bg-soft-beige">
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama_produk }}">
                            </div>
                            <div class="p-stack-md flex flex-col flex-grow gap-stack-sm">
                                <h3 class="font-display text-title-lg text-on-surface line-clamp-2">{{ $product->nama_produk }}</h3>
                                <p class="font-display text-headline-md text-primary font-bold">{{ $product->getHargaFormatted() }}</p>
                                @if($product->satuan)
                                    <span class="text-label-sm text-on-surface-variant">/ {{ $product->satuan }}</span>
                                @endif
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

                <div class="flex justify-center mt-stack-lg">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-section-gap bg-white rounded-xl border border-border-low-contrast ambient-shadow">
                    <span class="material-symbols-outlined text-[48px] text-surface-dim mb-4">inventory_2</span>
                    <h3 class="font-display text-title-lg text-on-surface mb-2">Produk Tidak Ditemukan</h3>
                    <p class="text-body-md text-on-surface-variant mb-stack-md">Coba sesuaikan pencarian atau filter Anda.</p>
                    <a href="{{ route('products.index') }}" class="text-label-md bg-primary text-white px-6 py-2.5 rounded hover:bg-surface-tint transition-all inline-block">Reset Filter</a>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
