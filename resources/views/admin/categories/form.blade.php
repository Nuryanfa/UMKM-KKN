@extends('layouts.admin')

@php
    $isEdit = isset($category);
@endphp

@section('title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')
@section('header', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')

<div class="mb-6 flex items-center">
    <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <p class="text-sm text-gray-600">Formulir data kategori UMKM dan Produk.</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
    <form action="{{ $isEdit ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Kategori -->
            <div class="md:col-span-2">
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Kategori <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $category->nama ?? '') }}" required
                        class="appearance-none block w-full px-3 py-2 border @error('nama') border-red-300 @else border-gray-300 @enderror rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                @error('nama')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Icon -->
            <div>
                <label for="icon" class="block text-sm font-medium text-gray-700">Icon (Emoji/Teks)</label>
                <div class="mt-1">
                    <input type="text" name="icon" id="icon" value="{{ old('icon', $category->icon ?? '') }}" placeholder="Contoh: 🍔 atau 👕"
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                <p class="mt-1 text-xs text-gray-500">Bisa menggunakan emoji atau singkatan.</p>
            </div>

            <!-- Urutan -->
            <div>
                <label for="urutan" class="block text-sm font-medium text-gray-700">Nomor Urut <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <input type="number" name="urutan" id="urutan" value="{{ old('urutan', $category->urutan ?? 0) }}" required min="0"
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                <p class="mt-1 text-xs text-gray-500">Angka kecil akan tampil lebih dulu.</p>
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
                <div class="mt-1">
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ old('deskripsi', $category->deskripsi ?? '') }}</textarea>
                </div>
            </div>

            <!-- Status Aktif -->
            <div class="md:col-span-2">
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="is_active" name="is_active" type="checkbox" value="1" 
                            {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}
                            class="focus:ring-primary-500 h-4 w-4 text-primary-600 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="is_active" class="font-medium text-gray-700">Kategori Aktif</label>
                        <p class="text-gray-500">Centang jika kategori ini ingin ditampilkan di halaman publik.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-5 border-t border-gray-200 flex justify-end">
            <a href="{{ route('admin.categories.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 mr-3">
                Batal
            </a>
            <button type="submit" class="bg-primary-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                Simpan Data
            </button>
        </div>
    </form>
</div>

@endsection
