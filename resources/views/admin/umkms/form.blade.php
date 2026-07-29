@extends('layouts.admin')

@section('title', (isset($umkm) ? 'Edit' : 'Tambah') . ' UMKM - Panel Admin')
@section('page_title', (isset($umkm) ? 'Edit' : 'Tambah') . ' UMKM')
@section('header_title', (isset($umkm) ? 'Edit' : 'Tambah') . ' UMKM')

@section('content')
<div class="mb-stack-lg">
    <a href="{{ route('admin.umkms.index') }}" class="inline-flex items-center gap-2 text-secondary hover:text-primary transition-colors font-label-md">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        Kembali ke Daftar UMKM
    </a>
</div>

<x-card class="max-w-3xl">
    <form action="{{ isset($umkm) ? route('admin.umkms.update', $umkm) : route('admin.umkms.store') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 flex flex-col gap-6">
        @csrf
        @if(isset($umkm))
            @method('PUT')
        @endif

        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Informasi Toko / UMKM</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-input 
                label="Nama UMKM" 
                name="nama_umkm" 
                value="{{ isset($umkm) ? $umkm->nama_umkm : '' }}" 
                placeholder="Masukkan nama UMKM" 
                required 
            />

            <x-input 
                label="Nama Pemilik" 
                name="nama_pemilik" 
                value="{{ isset($umkm) ? $umkm->nama_pemilik : '' }}" 
                placeholder="Nama pemilik toko" 
                required 
            />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $categories = \App\Models\Category::where('is_active', true)->pluck('name', 'id')->toArray();
            @endphp
            
            <x-select 
                label="Kategori Utama" 
                name="category_id" 
                :options="$categories" 
                selected="{{ isset($umkm) ? $umkm->category_id : '' }}" 
                required 
            >
                <option value="" disabled {{ !isset($umkm) ? 'selected' : '' }}>Pilih Kategori</option>
            </x-select>

            <x-input 
                label="Nomor WhatsApp" 
                name="whatsapp" 
                value="{{ isset($umkm) ? $umkm->whatsapp : '' }}" 
                placeholder="Misal: 628123456789" 
            />
        </div>

        <div class="flex flex-col gap-2">
            <label for="deskripsi" class="font-label-md text-label-md text-on-surface">Deskripsi UMKM</label>
            <textarea 
                id="deskripsi" 
                name="deskripsi" 
                rows="4" 
                class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow"
                placeholder="Tuliskan deskripsi singkat tentang UMKM..."
            >{{ old('deskripsi', isset($umkm) ? $umkm->deskripsi : '') }}</textarea>
            @error('deskripsi')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2 mt-4 border-t border-border-low-contrast pt-6">Media & Status</h3>

        <div class="flex flex-col gap-2">
            <label class="font-label-md text-label-md text-on-surface">Logo UMKM</label>
            @if(isset($umkm) && $umkm->logo_url)
                <div class="mb-2">
                    <img src="{{ Storage::url($umkm->logo_url) }}" alt="Logo UMKM" class="h-24 w-24 rounded-full object-cover border border-border-low-contrast">
                </div>
            @endif
            <input type="file" name="logo_url" accept="image/*" class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow">
            <span class="text-xs text-secondary">Disarankan rasio 1:1. Maksimal ukuran 2MB. Format JPG, PNG, atau WEBP.</span>
            @error('logo_url')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <x-select 
                label="Status UMKM" 
                name="status" 
                :options="['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']" 
                selected="{{ isset($umkm) ? $umkm->status : 'aktif' }}" 
                required 
            />
        </div>

        <div class="mt-4 pt-6 border-t border-border-low-contrast flex justify-end gap-3">
            <a href="{{ route('admin.umkms.index') }}">
                <x-button variant="secondary" type="button">Batal</x-button>
            </a>
            <x-button variant="primary" type="submit">
                {{ isset($umkm) ? 'Simpan Perubahan' : 'Simpan UMKM' }}
            </x-button>
        </div>
    </form>
</x-card>
@endsection
