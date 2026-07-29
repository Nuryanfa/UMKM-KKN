@extends('layouts.admin')

@section('title', (isset($category) ? 'Edit' : 'Tambah') . ' Kategori - Panel Admin')
@section('page_title', (isset($category) ? 'Edit' : 'Tambah') . ' Kategori')
@section('header_title', (isset($category) ? 'Edit' : 'Tambah') . ' Kategori')

@section('content')
<div class="mb-stack-lg">
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-secondary hover:text-primary transition-colors font-label-md">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        Kembali ke Daftar Kategori
    </a>
</div>

<x-card class="max-w-2xl">
    <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="p-6 md:p-8 flex flex-col gap-6">
        @csrf
        @if(isset($category))
            @method('PUT')
        @endif

        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Informasi Kategori</h3>

        <x-input 
            label="Nama Kategori" 
            name="name" 
            value="{{ isset($category) ? $category->name : '' }}" 
            placeholder="Masukkan nama kategori" 
            required 
        />
        
        <x-input 
            label="Ikon (Nama Material Icon)" 
            name="icon" 
            value="{{ isset($category) ? $category->icon : '' }}" 
            placeholder="Misal: agriculture, restaurant, spa" 
        />

        <x-input 
            label="Urutan Tampil" 
            name="urutan" 
            type="number"
            value="{{ isset($category) ? $category->urutan : '0' }}" 
            placeholder="0" 
            required 
        />

        <div class="flex items-center gap-3 pt-2">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ (isset($category) && $category->is_active) || !isset($category) ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-surface-dim peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-border-low-contrast after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-success"></div>
            </label>
            <span class="font-label-md text-label-md text-on-surface">Kategori Aktif</span>
        </div>

        <div class="mt-4 pt-6 border-t border-border-low-contrast flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}">
                <x-button variant="secondary" type="button">Batal</x-button>
            </a>
            <x-button variant="primary" type="submit">
                {{ isset($category) ? 'Simpan Perubahan' : 'Tambah Kategori' }}
            </x-button>
        </div>
    </form>
</x-card>
@endsection
