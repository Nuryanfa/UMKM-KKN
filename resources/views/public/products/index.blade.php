@extends('layouts.app')

@section('title', 'Katalog Produk - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full pt-10 pb-section-gap">
    <!-- Header & Breadcrumb -->
    <div class="mb-stack-lg" data-aos="fade-in">
        <nav aria-label="Breadcrumb" class="flex text-label-sm font-label-sm text-secondary mb-stack-sm">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a class="inline-flex items-center hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-[16px] mx-1">chevron_right</span>
                        <span class="text-primary font-bold">Produk</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-primary">Semua Produk</h1>
    </div>
    
    <!-- Sticky Search Bar -->
    <div class="sticky top-20 z-40 bg-surface/95 backdrop-blur py-stack-sm mb-stack-lg border-b border-border-low-contrast -mx-margin-mobile px-margin-mobile md:mx-0 md:px-0">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="relative w-full max-w-3xl mx-auto md:mx-0">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <span class="material-symbols-outlined text-primary">search</span>
                </div>
                <input name="search" value="{{ request('search') }}" class="block w-full p-4 pl-12 text-body-md font-body-md text-on-background bg-white border border-border-low-contrast rounded-full focus:ring-2 focus:ring-primary focus:outline-none transition-shadow shadow-soft" placeholder="Cari produk kerajinan, pangan, dll..." type="search"/>
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
            </div>
        </form>
    </div>

    <!-- Layout Container -->
    <div class="flex flex-col md:flex-row gap-gutter">
        <!-- Sidebar Filters -->
        <aside class="w-full md:w-64 flex-shrink-0" data-aos="fade-right" data-aos-delay="100">
            <form action="{{ route('products.index') }}" method="GET" id="filter-form">
                <div class="bg-white p-stack-md rounded-4 border border-border-low-contrast shadow-soft sticky top-40">
                    <div class="flex justify-between items-center mb-stack-md border-b border-border-low-contrast pb-stack-sm">
                        <h2 class="text-title-lg font-title-lg">Filter</h2>
                        <a href="{{ route('products.index') }}" class="text-label-sm font-label-sm text-error hover:underline transition-all">Reset Filter</a>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="mb-stack-lg">
                        <h3 class="text-label-md font-label-md mb-stack-sm text-secondary">Kategori</h3>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="radio" name="category" value="" onchange="this.form.submit()" class="form-checkbox h-5 w-5 text-primary rounded-full border-outline focus:ring-primary focus:ring-offset-0 transition-colors cursor-pointer" {{ !request('category') ? 'checked' : '' }}/>
                                <span class="text-body-md font-body-md text-on-background group-hover:text-primary transition-colors {{ !request('category') ? 'font-bold text-primary' : '' }}">Semua Kategori</span>
                            </label>
                            @foreach(\App\Models\Category::orderBy('nama')->get() as $cat)
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="radio" name="category" value="{{ $cat->slug }}" onchange="this.form.submit()" class="form-checkbox h-5 w-5 text-primary rounded-full border-outline focus:ring-primary focus:ring-offset-0 transition-colors cursor-pointer" {{ request('category') == $cat->slug ? 'checked' : '' }}/>
                                <span class="text-body-md font-body-md text-on-background group-hover:text-primary transition-colors {{ request('category') == $cat->slug ? 'font-bold text-primary' : '' }}">{{ $cat->nama }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                </div>
            </form>
        </aside>

        <!-- Product Grid Area -->
        <div class="flex-grow flex flex-col">
            <!-- Sorting Bar -->
            <div class="flex justify-between items-center mb-stack-md" data-aos="fade-in" data-aos-delay="200">
                <p class="text-body-md font-body-md text-secondary">Menampilkan <span class="font-bold text-on-background">{{ $products->total() }}</span> produk</p>
                <div class="relative hidden sm:block">
                    <select class="appearance-none bg-white border border-border-low-contrast text-body-md font-body-md rounded-lg pl-4 pr-10 py-2 shadow-soft focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent cursor-pointer">
                        <option>Terbaru</option>
                        <option>Termurah</option>
                        <option>Termahal</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-secondary">
                        <span class="material-symbols-outlined text-[20px]">expand_more</span>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            @if($products->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter mb-stack-lg">
                    @php $delay = 0; @endphp
                    @foreach($products as $product)
                    <a href="{{ route('products.show', $product->slug) }}" class="bg-white rounded-2xl overflow-hidden border border-border-low-contrast shadow-soft hover:shadow-soft-hover transform transition-all duration-300 hover:-translate-y-1 group flex flex-col cursor-pointer" data-aos="fade-up" data-aos-delay="{{ $delay }}">
                        <div class="relative w-full aspect-square overflow-hidden bg-soft-beige">
                            <img alt="{{ $product->nama_produk }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $product->getFotoUrl() }}"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            @if($product->category)
                            <div class="absolute top-2 left-2 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-[10px] font-bold text-primary shadow-sm border border-border-low-contrast">
                                {{ $product->category->nama }}
                            </div>
                            @endif
                        </div>
                        <div class="p-4 flex-grow flex flex-col justify-between bg-white">
                            <div>
                                <h3 class="text-title-lg font-title-lg text-on-background line-clamp-2 mb-1 group-hover:text-primary transition-colors">{{ $product->nama_produk }}</h3>
                            </div>
                            <p class="text-headline-md font-headline-md text-primary mt-2">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        </div>
                    </a>
                    @php $delay += 50; @endphp
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if($products->hasPages())
                    <div class="mt-8 flex justify-center">
                        {{ $products->links() }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="flex flex-col items-center justify-center py-20 px-4 text-center bg-white rounded-2xl border border-border-low-contrast mt-4 shadow-soft">
                    <span class="material-symbols-outlined text-[64px] text-outline-variant mb-4">inventory_2</span>
                    <h3 class="font-headline-md text-headline-md text-on-background mb-2">Tidak ada produk ditemukan</h3>
                    <p class="font-body-md text-body-md text-secondary mb-6">Coba sesuaikan filter kategori atau kata kunci pencarian Anda.</p>
                    <a href="{{ route('products.index') }}" class="bg-primary text-white px-6 py-3 rounded-full font-label-md text-label-md hover:bg-surface-tint transition-all">Reset Filter</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
