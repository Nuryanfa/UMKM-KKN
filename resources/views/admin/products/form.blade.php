@extends('layouts.admin')

@php
    $isEdit = isset($product);
@endphp

@section('title', $isEdit ? 'Edit Produk - ' . ($product->nama_produk ?? '') : 'Tambah Produk')
@section('header', $isEdit ? 'Edit Produk' : 'Tambah Produk')

@section('content')

<div class="mb-8 flex items-center">
    <a href="{{ route('admin.products.index') }}" class="w-10 h-10 rounded-full bg-white border border-border-low-contrast flex items-center justify-center text-gray-500 hover:text-primary hover:bg-soft-beige transition-colors mr-4 shadow-sm">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">{{ $isEdit ? 'Edit Produk' : 'Tambah Produk' }}</h1>
        <p class="text-body-md text-gray-500 mt-1">Formulir informasi dan detail produk UMKM.</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden max-w-4xl">
    <form action="{{ $isEdit ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Nama Produk -->
            <div class="md:col-span-2">
                <label for="nama_produk" class="block text-sm font-bold text-gray-900 mb-2">Nama Produk <span class="text-error">*</span></label>
                <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk', $product->nama_produk ?? '') }}" required
                    class="w-full px-4 py-3 rounded-lg border @error('nama_produk') border-error @else border-border-low-contrast @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
                @error('nama_produk')
                    <p class="mt-2 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pilih UMKM -->
            <div>
                <label for="umkm_id" class="block text-sm font-bold text-gray-900 mb-2">Pilih UMKM <span class="text-error">*</span></label>
                <select id="umkm_id" name="umkm_id" required
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim appearance-none">
                    <option value="">-- Pilih UMKM Pemilik Produk --</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}" {{ old('umkm_id', $product->umkm_id ?? '') == $umkm->id ? 'selected' : '' }}>
                            {{ $umkm->nama_umkm }}
                        </option>
                    @endforeach
                </select>
                @if($umkms->isEmpty())
                    <p class="mt-2 text-xs text-error font-medium">Anda harus menambahkan UMKM aktif terlebih dahulu.</p>
                @endif
            </div>

            <!-- Pilih Kategori -->
            <div>
                <label for="category_id" class="block text-sm font-bold text-gray-900 mb-2">Kategori Produk <span class="text-error">*</span></label>
                <select id="category_id" name="category_id" required
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim appearance-none">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Harga & Satuan -->
            <div class="grid grid-cols-2 gap-4 md:col-span-2">
                <div>
                    <label for="harga" class="block text-sm font-bold text-gray-900 mb-2">Harga (Rp)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">Rp</span>
                        </div>
                        <input type="number" name="harga" id="harga" value="{{ old('harga', $product->harga ?? '') }}" min="0" placeholder="Kosongkan jika 'Hubungi Kami'"
                            class="w-full pl-10 pr-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
                    </div>
                </div>
                <div>
                    <label for="satuan" class="block text-sm font-bold text-gray-900 mb-2">Satuan</label>
                    <input type="text" name="satuan" id="satuan" value="{{ old('satuan', $product->satuan ?? '') }}" placeholder="Contoh: Pcs, Kg, Pax"
                        class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
                </div>
            </div>

            <!-- Stok Status -->
            <div class="md:col-span-2">
                <label for="stok_status" class="block text-sm font-bold text-gray-900 mb-2">Ketersediaan <span class="text-error">*</span></label>
                <div class="grid grid-cols-3 gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="stok_status" value="tersedia" class="peer sr-only" {{ old('stok_status', $product->stok_status ?? 'tersedia') == 'tersedia' ? 'checked' : '' }}>
                        <div class="text-center px-4 py-3 rounded-lg border border-border-low-contrast bg-white peer-checked:border-primary peer-checked:bg-soft-beige peer-checked:text-primary transition-all font-medium text-sm">
                            Ready Stock
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="stok_status" value="preorder" class="peer sr-only" {{ old('stok_status', $product->stok_status ?? '') == 'preorder' ? 'checked' : '' }}>
                        <div class="text-center px-4 py-3 rounded-lg border border-border-low-contrast bg-white peer-checked:border-primary peer-checked:bg-soft-beige peer-checked:text-primary transition-all font-medium text-sm">
                            Pre-Order
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="stok_status" value="habis" class="peer sr-only" {{ old('stok_status', $product->stok_status ?? '') == 'habis' ? 'checked' : '' }}>
                        <div class="text-center px-4 py-3 rounded-lg border border-border-low-contrast bg-white peer-checked:border-primary peer-checked:bg-soft-beige peer-checked:text-primary transition-all font-medium text-sm">
                            Habis (Sold Out)
                        </div>
                    </label>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-bold text-gray-900 mb-2">Deskripsi Lengkap Produk</label>
                <textarea id="deskripsi" name="deskripsi" rows="5"
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
            </div>

            <!-- Foto Produk -->
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-900 mb-2">Foto Utama Produk</label>
                <div class="flex items-center gap-6 p-4 border border-border-low-contrast border-dashed rounded-xl bg-surface-dim">
                    @if($isEdit && $product->foto_produk)
                        <div class="h-24 w-24 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shrink-0 shadow-sm">
                            <img src="{{ Storage::url($product->foto_produk) }}" alt="Current photo" class="h-full w-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="foto_produk" id="foto_produk" accept="image/*"
                            class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-primary file:text-white hover:file:bg-surface-tint transition-colors cursor-pointer">
                        <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, WEBP (Max 2MB). Rekomendasi rasio 1:1.</p>
                    </div>
                </div>
            </div>

            <!-- Opsi Tambahan -->
            <div class="md:col-span-2 p-5 rounded-xl border border-border-low-contrast bg-gray-50">
                <h3 class="font-bold text-gray-900 mb-4 text-sm uppercase tracking-wider">Opsi Tambahan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <label class="flex items-start gap-4 cursor-pointer">
                        <div class="relative flex items-center justify-center mt-0.5">
                            <input id="is_active" name="is_active" type="checkbox" value="1" 
                                {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                                class="peer sr-only">
                            <div class="w-6 h-6 rounded border-2 border-gray-300 peer-checked:bg-primary peer-checked:border-primary transition-colors flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-[16px] opacity-0 peer-checked:opacity-100">check</span>
                            </div>
                        </div>
                        <div>
                            <span class="font-bold text-gray-900 block">Tampilkan Produk</span>
                            <span class="text-gray-500 text-sm mt-0.5 block">Produk akan muncul di halaman publik.</span>
                        </div>
                    </label>
                    
                    <label class="flex items-start gap-4 cursor-pointer">
                        <div class="relative flex items-center justify-center mt-0.5">
                            <input id="is_featured" name="is_featured" type="checkbox" value="1" 
                                {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                                class="peer sr-only">
                            <div class="w-6 h-6 rounded border-2 border-gray-300 peer-checked:bg-yellow-500 peer-checked:border-yellow-500 transition-colors flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-[16px] opacity-0 peer-checked:opacity-100">star</span>
                            </div>
                        </div>
                        <div>
                            <span class="font-bold text-gray-900 block">Produk Unggulan</span>
                            <span class="text-gray-500 text-sm mt-0.5 block">Tampilkan secara khusus di beranda.</span>
                        </div>
                    </label>
                </div>
            </div>
            
            <!-- Urutan -->
            <div>
                 <label for="urutan" class="block text-sm font-bold text-gray-900 mb-2">Nomor Urut Tampil <span class="text-error">*</span></label>
                 <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $product->urutan ?? 0) }}" required min="0"
                    class="w-full sm:w-32 px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>

        </div>

        <div class="pt-8 mt-8 border-t border-border-low-contrast flex flex-col-reverse sm:flex-row justify-end gap-4">
            <a href="{{ route('admin.products.index') }}" class="px-6 py-3 rounded-lg font-bold text-gray-700 bg-white border border-border-low-contrast hover:bg-gray-50 transition-colors text-center shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 rounded-lg font-bold text-white bg-primary hover:bg-surface-tint transition-colors shadow-sm flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">save</span>
                Simpan Produk
            </button>
        </div>
    </form>
</div>

@endsection
