@extends('layouts.admin')
@section('title', 'Data UMKM')
@section('header', 'Profil UMKM Desa')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">Data UMKM</h1>
        <p class="text-body-md text-gray-500 mt-1">Kelola daftar pelaku UMKM beserta informasi tokonya.</p>
    </div>
    <div class="flex items-center gap-4 w-full sm:w-auto">
        <div class="flex-grow sm:flex-grow-0 bg-white rounded-lg px-4 py-2 border border-border-low-contrast shadow-sm flex items-center">
            <span class="material-symbols-outlined text-gray-400 mr-2 text-sm">search</span>
            <input type="text" placeholder="Cari UMKM..." class="border-none outline-none text-sm text-gray-700 bg-transparent w-full sm:w-48">
        </div>
        <a href="{{ route('admin.umkms.create') }}" class="bg-primary hover:bg-surface-tint text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center whitespace-nowrap">
            <span class="material-symbols-outlined text-[18px] mr-1">add</span> Tambah
        </a>
    </div>
</div>

@if (session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 p-4 rounded-xl flex items-start gap-3">
        <span class="material-symbols-outlined text-green-500">check_circle</span>
        <p class="text-sm text-green-800 font-medium mt-0.5">{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 p-4 rounded-xl flex items-start gap-3">
        <span class="material-symbols-outlined text-red-500">error</span>
        <p class="text-sm text-red-800 font-medium mt-0.5">{{ session('error') }}</p>
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-soft-beige">
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Nama UMKM</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Kategori</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Pemilik</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Status</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($umkms as $umkm)
                <tr class="hover:bg-gray-50 border-b border-gray-100 last:border-0 transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 h-12 w-12 rounded-lg overflow-hidden border border-gray-200 bg-gray-100">
                                @if($umkm->foto_umkm)
                                    <img class="h-full w-full object-cover" src="{{ Storage::url($umkm->foto_umkm) }}" alt="{{ $umkm->nama_umkm }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-soft-beige">
                                        <span class="material-symbols-outlined text-[20px] text-primary">storefront</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $umkm->nama_umkm }}</div>
                                <div class="text-xs text-gray-500 mt-1 flex items-center">
                                    <span class="material-symbols-outlined text-[12px] mr-1">call</span>
                                    {{ $umkm->whatsapp }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-2.5 py-0.5 inline-flex text-xs font-semibold rounded-full bg-soft-beige text-primary border border-border-low-contrast">
                            {{ $umkm->category->nama ?? 'Umum' }}
                        </span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="text-sm font-bold text-gray-900">{{ $umkm->pemilik }}</div>
                    </td>
                    <td class="py-4 px-6">
                        @if($umkm->status == 'aktif')
                            <span class="px-2.5 py-0.5 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800 w-max border border-green-200">
                                Aktif
                            </span>
                        @elseif($umkm->status == 'menunggu')
                            <span class="px-2.5 py-0.5 inline-flex text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 w-max border border-yellow-200">
                                Menunggu
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-800 w-max border border-gray-200">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.umkms.edit', $umkm->id) }}" class="p-2 text-primary hover:bg-soft-beige rounded transition-colors" title="Edit">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            <form action="{{ route('admin.umkms.destroy', $umkm->id) }}" method="POST" class="inline" onsubmit="return confirm('Menghapus UMKM juga akan memindahkan status datanya ke tempat sampah. Yakin?');">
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
                    <td colspan="5" class="py-12 px-6 text-center text-gray-500">
                        <span class="material-symbols-outlined text-4xl mb-3 block text-gray-300">group</span>
                        Belum ada data UMKM terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($umkms->hasPages())
    <div class="px-6 py-4 border-t border-border-low-contrast bg-gray-50">
        {{ $umkms->links() }}
    </div>
    @endif
</div>

@endsection
