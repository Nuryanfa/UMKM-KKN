@extends('layouts.admin')
@section('title', 'Banner Promosi')
@section('header', 'Banner Utama')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">Banner Promosi</h1>
        <p class="text-body-md text-gray-500 mt-1">Kelola gambar slide banner yang tampil di halaman utama.</p>
    </div>
    <a href="{{ route('admin.banners.create') }}" class="bg-primary hover:bg-surface-tint text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px] mr-1">add</span> Tambah Banner
    </a>
</div>

@if (session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 p-4 rounded-xl flex items-start gap-3">
        <span class="material-symbols-outlined text-green-500">check_circle</span>
        <p class="text-sm text-green-800 font-medium mt-0.5">{{ session('success') }}</p>
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-soft-beige">
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Foto & Judul</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Urutan</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Status</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($banners as $banner)
                <tr class="hover:bg-gray-50 border-b border-gray-100 last:border-0 transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-32 h-16 rounded-lg overflow-hidden border border-gray-200 bg-gray-100">
                                @if($banner->foto)
                                    <img class="h-full w-full object-cover" src="{{ Storage::url($banner->foto) }}" alt="{{ $banner->judul }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-soft-beige">
                                        <span class="material-symbols-outlined text-[24px] text-primary">image</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $banner->judul ?: '(Tanpa Judul)' }}</div>
                                <div class="text-xs text-gray-500 mt-1 line-clamp-1 max-w-[200px]">{{ $banner->deskripsi }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-bold">{{ $banner->urutan }}</span>
                    </td>
                    <td class="py-4 px-6">
                        @if($banner->is_active)
                            <span class="px-2.5 py-0.5 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800 w-max border border-green-200">
                                Aktif
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-800 w-max border border-gray-200">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.banners.edit', $banner->id) }}" class="p-2 text-primary hover:bg-soft-beige rounded transition-colors" title="Edit">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus banner ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-error hover:bg-error-container hover:text-on-error-container rounded transition-colors" title="Hapus">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-12 px-6 text-center text-gray-500">
                        <span class="material-symbols-outlined text-4xl mb-3 block text-gray-300">view_carousel</span>
                        Belum ada data banner.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
