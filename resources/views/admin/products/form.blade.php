@extends('layouts.admin')

@section('title', (isset($product) ? 'Edit' : 'Tambah') . ' Produk - Panel Admin')
@section('page_title', (isset($product) ? 'Edit' : 'Tambah') . ' Produk')
@section('header_title', (isset($product) ? 'Edit' : 'Tambah') . ' Produk')

@section('content')
<div class="mb-stack-lg">
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-secondary hover:text-primary transition-colors font-label-md">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        Kembali ke Daftar Produk
    </a>
</div>

<x-card class="max-w-3xl">
    <form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 flex flex-col gap-6">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif

        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Informasi Produk</h3>

        <x-input 
            label="Nama Produk" 
            name="nama_produk" 
            value="{{ isset($product) ? $product->nama_produk : '' }}" 
            placeholder="Masukkan nama produk" 
            required 
        />

        <div class="flex flex-col gap-2">
            <label for="deskripsi" class="font-label-md text-label-md text-on-surface">Deskripsi Produk</label>
            <textarea 
                id="deskripsi" 
                name="deskripsi" 
                rows="4" 
                class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow"
                placeholder="Tuliskan deskripsi produk yang menarik..."
            >{{ old('deskripsi', isset($product) ? $product->deskripsi : '') }}</textarea>
            @error('deskripsi')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-input 
                label="Harga (Rp)" 
                name="harga" 
                type="number" 
                value="{{ isset($product) ? (int)$product->harga : '' }}" 
                placeholder="0" 
                required 
            />

            <x-input 
                label="Satuan" 
                name="satuan" 
                value="{{ isset($product) ? $product->satuan : '' }}" 
                placeholder="Misal: Pcs, Kg, Botol" 
                required 
            />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                // Usually these come from controller compact(), but we fetch directly for simplicity in the view right now.
                $categories = \App\Models\Category::where('is_active', true)->pluck('name', 'id')->toArray();
                $umkms = \App\Models\Umkm::where('status', 'aktif')->pluck('nama_umkm', 'id')->toArray();
            @endphp
            
            <x-select 
                label="Kategori" 
                name="category_id" 
                :options="$categories" 
                selected="{{ isset($product) ? $product->category_id : '' }}" 
                required 
            >
                <option value="" disabled {{ !isset($product) ? 'selected' : '' }}>Pilih Kategori</option>
            </x-select>

            <x-select 
                label="UMKM Pemilik" 
                name="umkm_id" 
                :options="$umkms" 
                selected="{{ isset($product) ? $product->umkm_id : '' }}" 
                required 
            >
                <option value="" disabled {{ !isset($product) ? 'selected' : '' }}>Pilih UMKM</option>
            </x-select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-select 
                label="Status Stok" 
                name="stok_status" 
                :options="['tersedia' => 'Tersedia', 'habis' => 'Habis']" 
                selected="{{ isset($product) ? $product->stok_status : 'tersedia' }}" 
                required 
            />
        </div>

        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2 mt-4 border-t border-border-low-contrast pt-6">Media</h3>

        <div class="flex flex-col gap-2">
            <label class="font-label-md text-label-md text-on-surface">Foto Utama Produk</label>
            @if(isset($product) && $product->foto_produk)
                <div class="mb-2">
                    <img src="{{ Storage::url($product->foto_produk) }}" alt="Foto Produk" class="h-32 rounded-lg object-cover border border-border-low-contrast">
                </div>
            @endif
            <input type="file" name="foto_produk" accept="image/*" class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
            <span class="text-xs text-secondary">Maksimal ukuran 2MB. Format JPG, PNG, atau WEBP.</span>
            @error('foto_produk')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="flex items-center gap-3 pt-2">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" class="sr-only peer" {{ (isset($product) && $product->is_featured) ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-surface-dim peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-border-low-contrast after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-success"></div>
            </label>
            <div>
                <span class="font-label-md text-label-md text-on-surface block">Jadikan Produk Unggulan</span>
                <span class="text-xs text-secondary">Produk akan tampil di halaman Beranda</span>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ (isset($product) && $product->is_active) || !isset($product) ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-surface-dim peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-border-low-contrast after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-success"></div>
            </label>
            <span class="font-label-md text-label-md text-on-surface block">Aktif (Tampil di Katalog)</span>
        </div>

        <div class="mt-4 pt-6 border-t border-border-low-contrast flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}">
                <x-button variant="secondary" type="button">Batal</x-button>
            </a>
            <x-button variant="primary" type="submit">
                {{ isset($product) ? 'Simpan Perubahan' : 'Simpan Produk' }}
            </x-button>
        </div>
    </form>
</x-card>
@endsection
