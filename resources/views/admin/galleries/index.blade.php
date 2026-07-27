@extends('layouts.admin')
@section('title', 'Galeri Desa')
@section('header', 'Galeri Desa')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">Galeri Desa</h1>
        <p class="text-body-md text-gray-500 mt-1">Kelola foto-foto dokumentasi UMKM dan kegiatan desa.</p>
    </div>
    <a href="{{ route('admin.galleries.create') }}" class="bg-primary hover:bg-surface-tint text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px] mr-1">add</span> Tambah Foto
    </a>
</div>

@if (session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 p-4 rounded-xl flex items-start gap-3">
        <span class="material-symbols-outlined text-green-500">check_circle</span>
        <p class="text-sm text-green-800 font-medium mt-0.5">{{ session('success') }}</p>
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-border-low-contrast p-6">
    @if($galleries->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($galleries as $gallery)
                <div class="group relative rounded-xl border border-border-low-contrast overflow-hidden hover:shadow-md transition-shadow bg-surface-dim flex flex-col">
                    <div class="aspect-w-1 aspect-h-1 bg-gray-200 relative overflow-hidden">
                        @if($gallery->foto)
                            <img src="{{ Storage::url($gallery->foto) }}" alt="{{ $gallery->judul }}" class="object-cover w-full h-48 transition-transform duration-300 group-hover:scale-105">
                        @else
                            <div class="w-full h-48 flex items-center justify-center text-gray-400 bg-soft-beige">
                                <span class="material-symbols-outlined text-4xl text-primary">image</span>
                            </div>
                        @endif
                        
                        @if(!$gallery->is_active)
                        <div class="absolute inset-0 bg-gray-900/60 flex items-center justify-center backdrop-blur-sm">
                            <span class="px-3 py-1 bg-white text-gray-800 text-xs font-bold rounded-full shadow-sm">Tidak Aktif</span>
                        </div>
                        @endif
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="font-bold text-gray-900 truncate" title="{{ $gallery->judul }}">{{ $gallery->judul }}</h3>
                        <p class="text-xs text-gray-500 line-clamp-2 mt-1 flex-1">{{ $gallery->deskripsi ?? 'Tanpa deskripsi' }}</p>
                    </div>
                    <div class="absolute top-2 right-2 flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="w-8 h-8 flex items-center justify-center bg-white/90 backdrop-blur text-primary rounded-full shadow-sm hover:bg-white hover:scale-110 transition-all">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </a>
                        <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center bg-white/90 backdrop-blur text-error rounded-full shadow-sm hover:bg-white hover:scale-110 transition-all">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <span class="material-symbols-outlined text-5xl mb-3 block text-gray-300">photo_library</span>
            <p class="text-gray-500">Belum ada foto galeri.</p>
        </div>
    @endif
</div>
@endsection
