@extends('layouts.app')

@section('title', 'Katalog Produk - ' . setting('nama_website', 'Sistem Informasi UMKM Desa'))

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Search -->
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="flex-1 min-w-0">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Katalog Produk</h2>
                <p class="mt-2 text-lg text-gray-500">Temukan barang dan jasa terbaik dari desa kami.</p>
            </div>
            
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <form action="{{ route('products.index') }}" method="GET" class="flex w-full md:w-auto shadow-sm rounded-md">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="relative flex-grow focus-within:z-10">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="q" id="search" value="{{ request('q') }}" class="focus:ring-primary-500 focus:border-primary-500 block w-full rounded-none rounded-l-md pl-10 sm:text-sm border-gray-300 py-2 border" placeholder="Cari produk...">
                    </div>
                    <button type="submit" class="-ml-px relative inline-flex items-center space-x-2 px-4 py-2 border border-gray-300 text-sm font-medium rounded-r-md text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-primary-500 focus:border-primary-500">
                        Cari
                    </button>
                </form>
            </div>
        </div>

        <!-- Filters (Categories) -->
        @if($categories->count() > 0)
        <div class="mb-10 pb-5 border-b border-gray-200 overflow-x-auto">
            <nav class="flex space-x-4 min-w-max" aria-label="Tabs">
                <a href="{{ route('products.index', ['q' => request('q')]) }}" class="{{ !request('kategori') ? 'bg-primary-100 text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }} px-4 py-2 font-medium text-sm rounded-md transition-colors">
                    Semua Kategori
                </a>
                
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['kategori' => $category->slug, 'q' => request('q')]) }}" class="{{ request('kategori') == $category->slug ? 'bg-primary-100 text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }} px-4 py-2 font-medium text-sm rounded-md flex items-center gap-2 transition-colors">
                        <span>{{ $category->icon }}</span>
                        {{ $category->nama }}
                    </a>
                @endforeach
            </nav>
        </div>
        @endif

        <!-- Product Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($products as $product)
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
            
            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-gray-50 rounded-2xl border border-gray-100">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900">Tidak ada produk ditemukan</h3>
                <p class="mt-1 text-sm text-gray-500">Coba sesuaikan filter atau kata kunci pencarian Anda.</p>
                @if(request('q') || request('kategori'))
                    <div class="mt-6">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                            Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        @endif
        
    </div>
</div>
@endsection
