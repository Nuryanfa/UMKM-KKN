@extends('layouts.admin')

@section('title', 'Galeri Desa')
@section('header', 'Galeri Desa')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <p class="text-sm text-gray-600">Kelola foto-foto dokumentasi UMKM dan kegiatan desa.</p>
    </div>
    <a href="{{ route('admin.galleries.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors inline-flex items-center">
        Tambah Foto
    </a>
</div>

@if (session('success'))
    <div class="mb-4 bg-green-50 text-green-700 p-4 rounded-md text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    @if($galleries->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($galleries as $gallery)
                <div class="group relative rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                    <div class="aspect-w-1 aspect-h-1 bg-gray-200">
                        <img src="{{ $gallery->getFotoUrl() }}" alt="{{ $gallery->judul }}" class="object-cover w-full h-48">
                        @if(!$gallery->is_active)
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                            <span class="px-2 py-1 bg-white text-gray-800 text-xs font-bold rounded">Tidak Aktif</span>
                        </div>
                        @endif
                    </div>
                    <div class="p-3">
                        <h3 class="text-sm font-medium text-gray-900 truncate">{{ $gallery->judul }}</h3>
                        <p class="text-xs text-gray-500 truncate mt-1">{{ $gallery->deskripsi ?? 'Tanpa deskripsi' }}</p>
                    </div>
                    <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="p-1.5 bg-white text-primary-600 rounded shadow hover:bg-primary-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 bg-white text-red-600 rounded shadow hover:bg-red-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-10">
            <p class="text-gray-500">Belum ada foto galeri.</p>
        </div>
    @endif
</div>
@endsection
