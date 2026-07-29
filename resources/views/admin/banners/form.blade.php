@extends('layouts.admin')

@section('title', (isset($banner) ? 'Edit' : 'Tambah') . ' Banner - Panel Admin')
@section('page_title', (isset($banner) ? 'Edit' : 'Tambah') . ' Banner')
@section('header_title', (isset($banner) ? 'Edit' : 'Tambah') . ' Banner')

@section('content')
<div class="mb-stack-lg">
    <a href="{{ route('admin.banners.index') }}" class="inline-flex items-center gap-2 text-secondary hover:text-primary transition-colors font-label-md">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        Kembali ke Daftar Banner
    </a>
</div>

<x-card class="max-w-2xl">
    <form action="{{ isset($banner) ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 flex flex-col gap-6">
        @csrf
        @if(isset($banner))
            @method('PUT')
        @endif

        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Informasi Banner</h3>

        <x-input 
            label="Judul Banner" 
            name="title" 
            value="{{ isset($banner) ? $banner->title : '' }}" 
            placeholder="Masukkan judul banner" 
            required 
        />
        
        <x-input 
            label="Urutan Tampil" 
            name="urutan" 
            type="number"
            value="{{ isset($banner) ? $banner->urutan : '0' }}" 
            placeholder="0" 
            required 
        />

        <div class="flex flex-col gap-2">
            <label class="font-label-md text-label-md text-on-surface">Gambar Banner</label>
            @if(isset($banner) && $banner->image_path)
                <div class="mb-2">
                    <img src="{{ Storage::url($banner->image_path) }}" alt="Gambar Banner" class="h-32 rounded-lg object-cover border border-border-low-contrast">
                </div>
            @endif
            <input type="file" name="image_path" accept="image/*" class="w-full px-4 py-3 bg-soft-beige border border-border-low-contrast rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow" {{ !isset($banner) ? 'required' : '' }}>
            <span class="text-xs text-secondary">Maksimal ukuran 2MB. Format JPG, PNG, atau WEBP.</span>
            @error('image_path')
                <span class="text-error text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ (isset($banner) && $banner->is_active) || !isset($banner) ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-surface-dim peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-border-low-contrast after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-success"></div>
            </label>
            <span class="font-label-md text-label-md text-on-surface">Banner Aktif</span>
        </div>

        <div class="mt-4 pt-6 border-t border-border-low-contrast flex justify-end gap-3">
            <a href="{{ route('admin.banners.index') }}">
                <x-button variant="secondary" type="button">Batal</x-button>
            </a>
            <x-button variant="primary" type="submit">
                {{ isset($banner) ? 'Simpan Perubahan' : 'Tambah Banner' }}
            </x-button>
        </div>
    </form>
</x-card>
@endsection
