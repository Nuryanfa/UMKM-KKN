@extends('layouts.admin')

@section('title', 'Kelola Produk - Admin Panel')
@section('page_title', 'Kelola Produk')
@section('header_title', 'Daftar Produk')

@section('content')
<!-- Header Actions -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <h3 class="font-headline-md text-headline-md text-on-background">Daftar Produk</h3>
    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-primary text-white hover:bg-primary-container rounded-lg font-label-md text-label-md transition-all shadow-sm">
            <span class="material-symbols-outlined mr-2">add</span>
            Tambah Produk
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
            <input class="block w-full pl-10 pr-3 py-2.5 border border-border-low-contrast rounded-full bg-soft-beige font-body-md text-body-md text-on-background placeholder-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Cari nama produk..." type="text">
        </div>
    </div>
    
    <!-- Table Content -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-soft-beige border-b border-border-low-contrast">
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Produk</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Kategori</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">UMKM</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Harga</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-low-contrast font-body-md text-body-md text-on-background">
                @forelse($products as $product)
                <tr class="hover:bg-surface-container-lowest transition-colors group">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-4">
                            @if($product->image_url)
                                <img src="{{ Storage::url($product->image_url) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover border border-border-low-contrast">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface-variant border border-border-low-contrast">
                                    <span class="material-symbols-outlined">image</span>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-on-background">{{ $product->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-on-surface-variant">{{ $product->category->name ?? '-' }}</td>
                    <td class="py-4 px-6 text-on-surface-variant">{{ $product->umkm->nama_umkm ?? '-' }}</td>
                    <td class="py-4 px-6 font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">
                        @if($product->status == 'aktif')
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
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white border border-border-low-contrast text-secondary hover:text-primary hover:border-primary transition-colors">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" class="inline-block">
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
                    <td colspan="6" class="py-12 px-6">
                        <div class="flex flex-col items-center text-center">
                            <div class="w-16 h-16 bg-soft-beige rounded-full flex items-center justify-center mb-3 shadow-inner">
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant">inventory_2</span>
                            </div>
                            <h3 class="font-display text-title-lg text-on-surface mb-1">Belum Ada Data Produk</h3>
                            <p class="text-body-md text-on-surface-variant mb-4 max-w-xs">Tambahkan produk pertama agar muncul di katalog publik.</p>
                            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl font-semibold text-label-md hover:bg-primary-dark transition-all">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                                Tambah Produk
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t border-border-low-contrast bg-white">
        {{ $products->links() }}
    </div>
</div>
@endsection
