@extends('layouts.app')

@section('title', 'Daftar UMKM - ' . setting('nama_website', 'Sistem Informasi UMKM Desa'))

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Search -->
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="flex-1 min-w-0">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Daftar UMKM</h2>
                <p class="mt-2 text-lg text-gray-500">Kenali lebih dekat pelaku usaha penggerak ekonomi desa kami.</p>
            </div>
            
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <form action="{{ route('umkms.index') }}" method="GET" class="flex w-full md:w-auto shadow-sm rounded-md">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="relative flex-grow focus-within:z-10">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="q" id="search" value="{{ request('q') }}" class="focus:ring-primary-500 focus:border-primary-500 block w-full rounded-none rounded-l-md pl-10 sm:text-sm border-gray-300 py-2 border" placeholder="Cari nama toko/pemilik...">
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
                <a href="{{ route('umkms.index', ['q' => request('q')]) }}" class="{{ !request('kategori') ? 'bg-primary-100 text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }} px-4 py-2 font-medium text-sm rounded-md transition-colors">
                    Semua Kategori
                </a>
                
                @foreach($categories as $category)
                    <a href="{{ route('umkms.index', ['kategori' => $category->slug, 'q' => request('q')]) }}" class="{{ request('kategori') == $category->slug ? 'bg-primary-100 text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }} px-4 py-2 font-medium text-sm rounded-md flex items-center gap-2 transition-colors">
                        <span>{{ $category->icon }}</span>
                        {{ $category->nama }}
                    </a>
                @endforeach
            </nav>
        </div>
        @endif

        <!-- UMKM Grid -->
        @if($umkms->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($umkms as $umkm)
                    <a href="{{ route('umkms.show', $umkm->slug) }}" class="flex flex-col bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg hover:border-primary-200 transition-all group">
                        <div class="flex items-center mb-4">
                            <div class="h-16 w-16 rounded-full overflow-hidden bg-gray-100 flex-shrink-0 border-2 border-white shadow-sm group-hover:border-primary-100 transition-colors">
                                <img class="h-full w-full object-cover" src="{{ $umkm->getFotoUrl() }}" alt="{{ $umkm->nama_umkm }}">
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary-600 transition-colors">{{ $umkm->nama_umkm }}</h3>
                                <p class="text-sm text-gray-500 font-medium">{{ $umkm->pemilik }}</p>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-50 text-primary-700">
                                {{ $umkm->category->icon ?? '' }} {{ $umkm->category->nama ?? 'Umum' }}
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4 flex-1">
                            {{ $umkm->deskripsi }}
                        </p>
                        
                        <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="truncate max-w-[200px]">{{ $umkm->alamat }}</span>
                            </div>
                            
                            <span class="text-primary-600 group-hover:translate-x-1 transition-transform">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-12">
                {{ $umkms->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-gray-50 rounded-2xl border border-gray-100">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900">Tidak ada UMKM ditemukan</h3>
                <p class="mt-1 text-sm text-gray-500">Coba sesuaikan filter atau kata kunci pencarian Anda.</p>
                @if(request('q') || request('kategori'))
                    <div class="mt-6">
                        <a href="{{ route('umkms.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                            Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        @endif
        
    </div>
</div>
@endsection
