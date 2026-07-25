@extends('layouts.app')

@section('title', $umkm->nama_umkm . ' - ' . setting('nama_website', 'Sistem Informasi UMKM Desa'))

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-4">
                <li>
                    <div>
                        <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-500">
                            <svg class="flex-shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" /></svg>
                            <span class="sr-only">Beranda</span>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                        <a href="{{ route('umkms.index') }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">UMKM</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                        <span class="ml-4 text-sm font-medium text-gray-900" aria-current="page">{{ $umkm->nama_umkm }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: UMKM Info -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Profile Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="h-32 bg-primary-600 relative">
                        <div class="absolute inset-0 bg-primary-700 opacity-20 pattern-dots"></div>
                    </div>
                    <div class="px-6 pb-6 relative">
                        <div class="-mt-12 flex justify-center">
                            <div class="h-24 w-24 rounded-full border-4 border-white overflow-hidden bg-white shadow-md">
                                <img src="{{ $umkm->getFotoUrl() }}" alt="{{ $umkm->nama_umkm }}" class="h-full w-full object-cover">
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $umkm->nama_umkm }}</h1>
                            <p class="text-sm text-gray-500 mt-1 flex items-center justify-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                {{ $umkm->pemilik }}
                            </p>
                            <div class="mt-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary-50 text-primary-700">
                                    {{ $umkm->category->icon ?? '' }} {{ $umkm->category->nama ?? 'Kategori Umum' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <h3 class="text-sm font-medium text-gray-900 mb-2">Tentang Kami</h3>
                            <p class="text-sm text-gray-600 whitespace-pre-line">{{ $umkm->deskripsi }}</p>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-gray-100 space-y-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </div>
                                <div class="ml-3">
                                    <h4 class="text-xs font-medium text-gray-900 uppercase tracking-wider">Alamat Lengkap</h4>
                                    <p class="mt-1 text-sm text-gray-600">{{ $umkm->alamat }}</p>
                                </div>
                            </div>
                            
                            @if($umkm->telepon)
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                </div>
                                <div class="ml-3">
                                    <h4 class="text-xs font-medium text-gray-900 uppercase tracking-wider">Telepon</h4>
                                    <p class="mt-1 text-sm text-gray-600">{{ $umkm->telepon }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <div class="mt-8">
                            <a href="{{ $umkm->whatsappUrl() }}" target="_blank" class="w-full flex justify-center items-center px-4 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 21.055a8.96 8.96 0 01-4.577-1.258l-.33-.195-3.393.89.904-3.308-.215-.34a8.963 8.963 0 01-1.378-4.79C3.042 7.03 7.07 3 12.031 3c4.962 0 8.99 4.029 8.99 8.99 0 4.962-4.028 8.99-8.99 8.99h-.001v.075zm0-16.326c-4.032 0-7.31 3.277-7.31 7.31 0 1.58.5 3.09 1.455 4.3l.115.148-.532 1.944 1.996-.523.155.092a7.288 7.288 0 003.882 1.114v-.001c4.032 0 7.31-3.277 7.31-7.31 0-4.031-3.278-7.31-7.31-7.31zm3.834 10.02c-.21-.105-1.24-.613-1.433-.683-.192-.07-.333-.105-.473.105-.14.21-.543.682-.665.823-.122.14-.245.157-.455.052-2.124-1.064-3.28-2.115-4.58-4.32-.122-.21-.013-.323.091-.428.095-.095.21-.245.315-.367.105-.122.14-.21.21-.35.07-.14.035-.262-.017-.367-.052-.105-.473-1.137-.648-1.557-.17-.41-.34-.356-.473-.362-.122-.006-.263-.007-.403-.007a.774.774 0 00-.56.262c-.193.21-.735.717-.735 1.75 0 1.032.753 2.03 8.58 2.152.122.14 1.557 2.379 3.78 3.324.524.223.935.355 1.255.455.526.166 1.004.142 1.385.087.426-.062 1.24-.507 1.415-1.002.175-.495.175-.92.122-1.002-.052-.082-.192-.128-.402-.234z"/></svg>
                                Hubungi via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Google Maps (If Available) -->
                @if($umkm->maps_embed)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-1 overflow-hidden">
                    <div class="aspect-w-16 aspect-h-9 w-full">
                        {!! $umkm->maps_embed !!}
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column: Products -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Katalog Produk & Jasa</h2>
                    
                    @if($umkm->products->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($umkm->products as $product)
                                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col hover:border-primary-300 hover:shadow-md transition-all group">
                                    <div class="aspect-w-4 aspect-h-3 bg-gray-200 overflow-hidden relative">
                                        <img src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama_produk }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                        @if($product->stok_status == 'preorder')
                                            <div class="absolute top-2 right-2 bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded-md">PRE-ORDER</div>
                                        @elseif($product->stok_status == 'habis')
                                            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                                <span class="bg-red-500 text-white font-bold px-3 py-1 rounded-md">HABIS</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4 flex-1 flex flex-col">
                                        <h3 class="text-lg font-bold text-gray-900 mb-1 leading-tight">{{ $product->nama_produk }}</h3>
                                        <p class="text-sm text-gray-500 mb-4 line-clamp-2 flex-1">{{ $product->deskripsi }}</p>
                                        
                                        <div class="flex items-center justify-between mt-auto pt-3 border-t border-gray-100">
                                            <span class="text-lg font-bold text-gray-900">
                                                {{ $product->getHargaFormatted() }}
                                                @if($product->satuan)
                                                    <span class="text-xs font-normal text-gray-500">/{{ $product->satuan }}</span>
                                                @endif
                                            </span>
                                            
                                            <a href="{{ $product->whatsappOrderUrl() }}" target="_blank" class="text-sm font-medium text-primary-600 hover:text-primary-700 bg-primary-50 px-3 py-1.5 rounded-md hover:bg-primary-100 transition-colors">
                                                Pesan
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 bg-gray-50 rounded-xl border border-gray-100 border-dashed">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <p class="text-gray-500 font-medium">Belum ada produk yang ditambahkan oleh UMKM ini.</p>
                        </div>
                    @endif
                </div>
            </div>
            
        </div>
    </div>
</div>

<style>
/* Ensure iframe maps fit the container */
.aspect-w-16 iframe {
    width: 100% !important;
    height: 100% !important;
    min-height: 250px;
}
</style>
@endsection
