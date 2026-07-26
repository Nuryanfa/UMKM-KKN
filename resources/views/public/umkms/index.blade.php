@extends('layouts.app')

@section('title', 'Direktori UMKM - ' . setting('nama_website', 'Sistem Informasi UMKM Desa'))

@section('content')
<!-- Premium Header -->
<div class="relative bg-dark py-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute inset-0 pattern-dots opacity-20 text-primary-500"></div>
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-72 h-72 rounded-full bg-primary-600 blur-3xl opacity-30"></div>
    
    <div class="relative max-w-7xl mx-auto text-center z-10 animate-fade-in-up">
        <span class="inline-block py-1 px-3 rounded-full bg-white/10 text-white text-sm font-semibold tracking-wider uppercase mb-4 border border-white/20 backdrop-blur-sm">
            Mitra Kami
        </span>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
            Direktori UMKM Desa
        </h1>
        <p class="mt-4 text-xl text-gray-300 max-w-2xl mx-auto">
            Mengenal lebih dekat para pelaku usaha mikro, kecil, dan menengah yang menjadi penggerak ekonomi desa kami.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Sleek Search Bar -->
    <div class="max-w-3xl mx-auto mb-16 relative z-20 -mt-24">
        <form action="{{ route('umkms.index') }}" method="GET" class="bg-white p-2 rounded-2xl shadow-xl flex border border-gray-100">
            <div class="relative flex-grow flex items-center">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-12 pr-4 py-4 border-0 bg-transparent text-gray-900 placeholder-gray-400 focus:ring-0 text-lg" placeholder="Cari nama UMKM atau pemilik...">
            </div>
            <button type="submit" class="btn-primary py-3 px-8 rounded-xl shrink-0">
                Cari
            </button>
        </form>
    </div>

    @if(request('search'))
        <div class="mb-10 flex items-center justify-between bg-white p-4 rounded-xl shadow-sm border border-gray-100 max-w-7xl mx-auto">
            <h2 class="text-lg font-medium text-gray-800">
                Pencarian untuk: <span class="font-bold text-primary-600">"{{ request('search') }}"</span>
            </h2>
            <a href="{{ route('umkms.index') }}" class="text-sm text-gray-500 hover:text-red-500 hover:underline transition-colors">Reset Filter</a>
        </div>
    @endif

    @if($umkms->count() > 0)
        <!-- Premium UMKM Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($umkms as $umkm)
                <div class="glass-card bg-white group flex flex-col h-full border border-gray-100 overflow-hidden relative">
                    <!-- Top accent line -->
                    <div class="h-1 w-full bg-gradient-to-r from-primary-400 to-primary-600 absolute top-0 left-0"></div>
                    
                    <div class="p-8 flex flex-col items-center text-center">
                        <div class="w-24 h-24 rounded-full bg-gray-50 mb-6 p-1 border-2 border-primary-100 shadow-sm relative group-hover:scale-110 group-hover:border-primary-400 transition-all duration-500 z-10">
                            @if($umkm->getFotoUrl())
                                <img src="{{ $umkm->getFotoUrl() }}" alt="{{ $umkm->nama_umkm }}" class="w-full h-full object-cover rounded-full">
                            @else
                                <div class="w-full h-full rounded-full bg-primary-50 text-primary-600 flex items-center justify-center text-2xl font-bold">
                                    {{ substr($umkm->nama_umkm, 0, 1) }}
                                </div>
                            @endif
                            <div class="absolute inset-0 rounded-full shadow-inner pointer-events-none"></div>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-primary-600 transition-colors mb-2">{{ $umkm->nama_umkm }}</h3>
                        <p class="text-sm font-medium text-primary-600 mb-4 bg-primary-50 px-3 py-1 rounded-full inline-block">{{ $umkm->nama_pemilik }}</p>
                        
                        <p class="text-gray-500 text-sm line-clamp-3 mb-6 flex-grow leading-relaxed">
                            {{ $umkm->deskripsi }}
                        </p>
                        
                        <div class="w-full flex items-center justify-center space-x-2 text-sm text-gray-500 mb-6 pt-6 border-t border-gray-50">
                            <svg class="h-5 w-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <span>{{ $umkm->products()->count() }} Produk Tersedia</span>
                        </div>
                        
                        <a href="{{ route('umkms.show', $umkm->id) }}" class="w-full inline-flex justify-center items-center px-6 py-3 border border-gray-200 shadow-sm text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 hover:text-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors">
                            Kunjungi Profil UMKM
                            <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    
                    <!-- Decorative background curve -->
                    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-gray-50 to-transparent pointer-events-none opacity-50"></div>
                </div>
            @endforeach
        </div>

        <div class="mt-16 flex justify-center">
            {{ $umkms->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm">
            <div class="mx-auto w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">UMKM tidak ditemukan</h3>
            <p class="text-gray-500 max-w-md mx-auto">
                Maaf, tidak ada UMKM yang cocok dengan kata kunci pencarian Anda.
            </p>
            @if(request('search'))
                <div class="mt-8">
                    <a href="{{ route('umkms.index') }}" class="btn-primary">
                        Tampilkan Semua UMKM
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
