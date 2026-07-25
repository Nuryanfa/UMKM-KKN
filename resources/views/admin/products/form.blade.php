@extends('layouts.admin')

@php
    $isEdit = isset($product);
@endphp

@section('title', $isEdit ? 'Edit Produk' : 'Tambah Produk')
@section('header', $isEdit ? 'Edit Produk' : 'Tambah Produk')

@section('content')

<div class="mb-6 flex items-center">
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <p class="text-sm text-gray-600">Formulir informasi dan detail produk UMKM.</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
    <form action="{{ $isEdit ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-8">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Nama Produk -->
            <div class="md:col-span-2">
                <label for="nama_produk" class="block text-sm font-medium text-gray-700">Nama Produk <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk', $product->nama_produk ?? '') }}" required
                        class="appearance-none block w-full px-3 py-2 border @error('nama_produk') border-red-300 @else border-gray-300 @enderror rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                @error('nama_produk')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pilih UMKM -->
            <div>
                <label for="umkm_id" class="block text-sm font-medium text-gray-700">Pilih UMKM <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <select id="umkm_id" name="umkm_id" required
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md">
                        <option value="">-- Pilih UMKM Pemilik Produk --</option>
                        @foreach($umkms as $umkm)
                            <option value="{{ $umkm->id }}" {{ old('umkm_id', $product->umkm_id ?? '') == $umkm->id ? 'selected' : '' }}>
                                {{ $umkm->nama_umkm }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if($umkms->isEmpty())
                    <p class="mt-1 text-xs text-red-500">Anda harus menambahkan UMKM aktif terlebih dahulu sebelum bisa menambahkan produk.</p>
                @endif
            </div>

            <!-- Pilih Kategori -->
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori Produk <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <select id="category_id" name="category_id" required
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->icon }} {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Harga & Satuan -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                    <div class="mt-1">
                        <input type="number" name="harga" id="harga" value="{{ old('harga', $product->harga ?? '') }}" min="0" placeholder="Kosongkan jika 'Hubungi Kami'"
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                </div>
                <div>
                    <label for="satuan" class="block text-sm font-medium text-gray-700">Satuan</label>
                    <div class="mt-1">
                        <input type="text" name="satuan" id="satuan" value="{{ old('satuan', $product->satuan ?? '') }}" placeholder="Contoh: Pcs, Kg, Pax"
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                </div>
            </div>

            <!-- Stok Status -->
            <div>
                <label for="stok_status" class="block text-sm font-medium text-gray-700">Ketersediaan <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <select id="stok_status" name="stok_status" required
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md">
                        <option value="tersedia" {{ old('stok_status', $product->stok_status ?? '') == 'tersedia' ? 'selected' : '' }}>Ready Stock</option>
                        <option value="preorder" {{ old('stok_status', $product->stok_status ?? '') == 'preorder' ? 'selected' : '' }}>Pre-Order</option>
                        <option value="habis" {{ old('stok_status', $product->stok_status ?? '') == 'habis' ? 'selected' : '' }}>Habis (Sold Out)</option>
                    </select>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi Lengkap Produk</label>
                <div class="mt-1">
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
                </div>
            </div>

            <!-- Foto Produk -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Foto Utama Produk</label>
                <div class="mt-1 flex items-center">
                    @if($isEdit && $product->foto_produk)
                        <span class="inline-block h-20 w-20 rounded-md overflow-hidden bg-gray-100 mr-4">
                            <img src="{{ $product->getFotoUrl() }}" alt="Current photo" class="h-full w-full object-cover">
                        </span>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="foto_produk" id="foto_produk" accept="image/*"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                        <p class="mt-1 text-xs text-gray-500">Format yang direkomendasikan: Persegi (1:1), JPG/PNG/WEBP, maksimal 2MB.</p>
                    </div>
                </div>
            </div>

            <!-- Opsi Tambahan -->
            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="is_active" name="is_active" type="checkbox" value="1" 
                            {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                            class="focus:ring-primary-500 h-4 w-4 text-primary-600 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="is_active" class="font-medium text-gray-700">Tampilkan Produk (Aktif)</label>
                        <p class="text-gray-500 text-xs">Centang agar produk muncul di halaman publik.</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="is_featured" name="is_featured" type="checkbox" value="1" 
                            {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                            class="focus:ring-primary-500 h-4 w-4 text-yellow-600 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="is_featured" class="font-medium text-gray-700">Jadikan Produk Unggulan 🌟</label>
                        <p class="text-gray-500 text-xs">Akan ditampilkan khusus di halaman beranda.</p>
                    </div>
                </div>

            </div>
            
            <div class="md:col-span-2 mt-2">
                 <label for="urutan" class="block text-sm font-medium text-gray-700">Nomor Urut Tampil <span class="text-red-500">*</span></label>
                <div class="mt-1 w-1/3">
                    <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $product->urutan ?? 0) }}" required min="0"
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
            </div>

        </div>

        <div class="pt-5 border-t border-gray-200 flex justify-end">
            <a href="{{ route('admin.products.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 mr-3">
                Batal
            </a>
            <button type="submit" class="bg-primary-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                Simpan Produk
            </button>
        </div>
    </form>
</div>

@endsection
