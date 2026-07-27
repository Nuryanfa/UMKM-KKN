@extends('layouts.admin')
@section('title', 'Manajemen Kategori')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">Manajemen Kategori</h1>
        <p class="text-body-md text-gray-500 mt-1">Kelola kategori produk untuk memudahkan pembeli menemukan hasil karya desa.</p>
    </div>
    <div class="flex items-center gap-4 w-full sm:w-auto">
        <div class="flex-grow sm:flex-grow-0 bg-white rounded-lg px-4 py-2 border border-border-low-contrast shadow-sm flex items-center">
            <span class="material-symbols-outlined text-gray-400 mr-2 text-sm">search</span>
            <input type="text" placeholder="Cari kategori..." class="border-none outline-none text-sm text-gray-700 bg-transparent w-full sm:w-48">
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-primary hover:bg-surface-tint text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center whitespace-nowrap">
            <span class="material-symbols-outlined text-[18px] mr-1">add</span> Tambah
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-soft-beige">
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Nama Kategori</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Deskripsi Singkat</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Jumlah Produk</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast">Status</th>
                    <th class="py-4 px-6 font-semibold text-sm text-on-surface-variant border-b border-border-low-contrast text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr class="hover:bg-gray-50 border-b border-gray-100 last:border-0 transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-soft-beige text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]">{{ $category->icon ?: 'category' }}</span>
                            </div>
                            <span class="font-medium text-gray-900">{{ $category->nama }}</span>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-sm text-gray-600 max-w-xs truncate" title="{{ $category->deskripsi }}">
                        {{ $category->deskripsi ?: '-' }}
                    </td>
                    <td class="py-4 px-6 text-sm text-gray-900 font-medium">
                        {{ $category->products_count ?? $category->products()->count() }} Produk
                    </td>
                    <td class="py-4 px-6">
                        @if($category->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-2 text-primary hover:bg-soft-beige rounded transition-colors" title="Edit">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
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
                        <span class="material-symbols-outlined text-4xl mb-3 block text-gray-300">inbox</span>
                        Belum ada data kategori.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($categories->hasPages())
    <div class="px-6 py-4 border-t border-border-low-contrast bg-gray-50">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
