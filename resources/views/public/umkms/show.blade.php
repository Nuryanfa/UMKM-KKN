@extends('layouts.app')

@section('title', $umkm->nama_umkm . ' - ' . setting('nama_website', 'Sistem Informasi UMKM Desa'))

@section('content')
<!-- Premium Profile Header with Cover Image Concept -->
<div class="relative bg-gradient-to-b from-dark to-slate-900 pb-32">
    <!-- Decorative background elements -->
    <div class="absolute inset-0 pattern-grid opacity-10"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pt-24 pb-12">
        <a href="{{ route('umkms.index') }}" class="inline-flex items-center text-sm font-medium text-gray-400 hover:text-white transition-colors mb-10 group">
            <svg class="mr-2 w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Mitra
        </a>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 -mt-32 mb-20">
    <div class="glass-card bg-white p-8 sm:p-10">
        <div class="flex flex-col md:flex-row gap-10">
            <!-- Profile Info Column -->
            <div class="md:w-1/3 flex flex-col items-center md:items-start text-center md:text-left">
                <!-- Avatar -->
                <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-3xl bg-white shadow-xl border-4 border-white overflow-hidden -mt-20 md:-mt-24 mb-6 relative z-30 transform hover:scale-105 transition-transform duration-500">
                    @if($umkm->getFotoUrl())
                        <img src="{{ $umkm->getFotoUrl() }}" alt="{{ $umkm->nama_umkm }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-primary-50 text-primary-600 flex items-center justify-center text-5xl font-bold">
                            {{ substr($umkm->nama_umkm, 0, 1) }}
                        </div>
                    @endif
                </div>
                
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-2">
                    {{ $umkm->nama_umkm }}
                </h1>
                
                <div class="flex items-center text-gray-600 mb-6 bg-gray-50 px-4 py-2 rounded-xl border border-gray-100">
                    <svg class="h-5 w-5 text-primary-500 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="font-medium">Pemilik: <span class="text-gray-900">{{ $umkm->nama_pemilik }}</span></span>
                </div>

                <div class="w-full space-y-4 mb-8">
                    @if($umkm->nomor_telepon)
                    <div class="flex items-start">
                        <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center shrink-0 mr-4">
                            <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Telepon / WhatsApp</p>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->nomor_telepon) }}" target="_blank" class="text-base font-medium text-gray-900 hover:text-green-600 transition-colors">
                                {{ $umkm->nomor_telepon }}
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($umkm->alamat)
                    <div class="flex items-start">
                        <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center shrink-0 mr-4">
                            <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Alamat Lengkap</p>
                            <p class="text-base font-medium text-gray-900">{{ $umkm->alamat }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                @if($umkm->nomor_telepon)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->nomor_telepon) }}" target="_blank" class="w-full btn-primary bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 shadow-green-500/30">
                    <svg class="mr-2 -ml-1 w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    Hubungi Pemilik
                </a>
                @endif
            </div>
            
            <!-- Description & Products Column -->
            <div class="md:w-2/3 border-t md:border-t-0 md:border-l border-gray-100 pt-8 md:pt-0 md:pl-10">
                <div class="mb-12">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <span class="w-8 h-8 rounded-lg bg-primary-100 text-primary-600 flex items-center justify-center mr-3">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </span>
                        Tentang Usaha
                    </h2>
                    <div class="prose prose-primary max-w-none text-gray-600 leading-relaxed bg-gray-50 rounded-2xl p-6 border border-gray-100 shadow-inner">
                        {!! nl2br(e($umkm->deskripsi)) !!}
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-secondary-100 text-secondary-600 flex items-center justify-center mr-3">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </span>
                            Katalog Produk
                        </h2>
                        <span class="px-3 py-1 rounded-full bg-primary-50 text-primary-700 text-sm font-semibold">
                            {{ $umkm->products()->count() }} Produk
                        </span>
                    </div>
                    
                    @if($umkm->products()->count() > 0)
                        <!-- Modern Masonry-like Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($umkm->products as $product)
                                <div class="bg-white group flex flex-col overflow-hidden rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                                    <div class="relative w-full aspect-w-4 aspect-h-3 bg-gray-100 overflow-hidden">
                                        @if($product->getFotoUrl())
                                            <img src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama }}" class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm rounded-full px-3 py-1 text-xs font-bold text-primary-700 shadow-sm border border-white/50">
                                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    
                                    <div class="p-5 flex-grow flex flex-col bg-gradient-to-b from-white to-gray-50/50">
                                        <p class="text-xs font-medium text-secondary-600 mb-1 tracking-wide uppercase">{{ $product->category->nama ?? 'Umum' }}</p>
                                        <h4 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors">{{ $product->nama }}</h4>
                                        <p class="text-sm text-gray-500 mb-0 flex-grow">{{ $product->deskripsi }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State for Products -->
                        <div class="text-center py-12 bg-gray-50 rounded-2xl border border-gray-100 border-dashed">
                            <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">Belum ada produk</h3>
                            <p class="text-sm text-gray-500 max-w-xs mx-auto">
                                UMKM ini belum menambahkan produk ke dalam katalog digital.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
