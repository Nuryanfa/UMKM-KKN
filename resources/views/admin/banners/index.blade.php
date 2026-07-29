@extends('layouts.admin')

@section('title', 'Kelola Banner - Admin Panel')
@section('page_title', 'Kelola Banner')
@section('header_title', 'Daftar Banner')

@section('content')
<!-- Header Actions -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <h3 class="font-headline-md text-headline-md text-on-background">Daftar Banner</h3>
    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        <a href="{{ route('admin.banners.create') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-primary text-white hover:bg-primary-container rounded-lg font-label-md text-label-md transition-all shadow-sm">
            <span class="material-symbols-outlined mr-2">add</span>
            Tambah Banner
        </a>
    </div>
</div>

<!-- Table Card -->
<div class="bg-white rounded-xl shadow-ambient border border-border-low-contrast overflow-hidden flex flex-col">
    <!-- Table Toolbar -->
    <div class="p-6 border-b border-border-low-contrast flex justify-between items-center bg-white">
        <div class="relative w-full max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <span class="material-symbols-outlined text-primary text-[20px]">search</span>
            </div>
            <input class="block w-full pl-10 pr-3 py-2.5 border border-border-low-contrast rounded-full bg-soft-beige font-body-md text-body-md text-on-background placeholder-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Cari judul banner..." type="text">
        </div>
    </div>
    
    <!-- Table Content -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-soft-beige border-b border-border-low-contrast">
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Gambar</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Judul</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Urutan</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-low-contrast font-body-md text-body-md text-on-background">
                @forelse($banners as $banner)
                <tr class="hover:bg-surface-container-lowest transition-colors group">
                    <td class="py-4 px-6">
                        @if($banner->image_path)
                            <img src="{{ Storage::url($banner->image_path) }}" alt="{{ $banner->title }}" class="w-24 h-12 rounded-lg object-cover border border-border-low-contrast">
                        @else
                            <div class="w-24 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface-variant border border-border-low-contrast">
                                <span class="material-symbols-outlined">image</span>
                            </div>
                        @endif
                    </td>
                    <td class="py-4 px-6 font-medium text-on-background">{{ $banner->title }}</td>
                    <td class="py-4 px-6 text-on-surface-variant">{{ $banner->urutan }}</td>
                    <td class="py-4 px-6">
                        @if($banner->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#E8F5E9] text-[#1B5E20] border border-[#C8E6C9]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#1B5E20] mr-1.5"></span>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-surface-variant text-on-surface-variant border border-border-low-contrast">
                                Tidak Aktif
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.banners.edit', $banner->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white border border-border-low-contrast text-secondary hover:text-primary hover:border-primary transition-colors">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus banner ini?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white border border-border-low-contrast text-error hover:bg-error/5 transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 px-6 text-center text-on-surface-variant">Belum ada data banner.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
