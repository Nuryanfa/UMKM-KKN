@extends('layouts.app')

@section('title', 'Galeri - ' . setting('nama_website', 'Sistem Informasi UMKM Desa'))

@section('content')
<div class="bg-primary-700 py-16 sm:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-primary-800 opacity-50 pattern-dots"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl font-extrabold text-white sm:text-4xl">Galeri Kegiatan & Produk Desa</h1>
        <p class="mt-4 max-w-2xl text-xl text-primary-100 mx-auto">Dokumentasi kegiatan usaha mikro kecil dan menengah serta potensi desa kami.</p>
    </div>
</div>

<div class="bg-gray-50 py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($galleries->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($galleries as $gallery)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group">
                        <div class="aspect-w-1 aspect-h-1 bg-gray-200 overflow-hidden relative">
                            <img src="{{ $gallery->getFotoUrl() }}" alt="{{ $gallery->judul }}" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-gray-900 truncate">{{ $gallery->judul }}</h3>
                            @if($gallery->deskripsi)
                                <p class="mt-1 text-xs text-gray-500 line-clamp-2">{{ $gallery->deskripsi }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-12 flex justify-center">
                {{ $galleries->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-2xl shadow-sm border border-gray-100">
                <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Belum Ada Foto</h3>
                <p class="mt-1 text-gray-500">Galeri dokumentasi saat ini masih kosong.</p>
            </div>
        @endif
        
    </div>
</div>
@endsection
