@extends('layouts.admin')

@php $isEdit = isset($gallery); @endphp

@section('title', $isEdit ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')
@section('header', $isEdit ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
<div class="mb-8 flex items-center">
    <a href="{{ route('admin.galleries.index') }}" class="w-10 h-10 rounded-full bg-white border border-border-low-contrast flex items-center justify-center text-gray-500 hover:text-primary hover:bg-soft-beige transition-colors mr-4 shadow-sm">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">{{ $isEdit ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' }}</h1>
        <p class="text-body-md text-gray-500 mt-1">Unggah dokumentasi foto kegiatan atau produk unggulan desa.</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden max-w-2xl">
    <form action="{{ $isEdit ? route('admin.galleries.update', $gallery->id) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Judul Foto <span class="text-error">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $gallery->judul ?? '') }}" required 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">{{ old('deskripsi', $gallery->deskripsi ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">File Foto <span class="text-error">*</span></label>
                <div class="flex items-center gap-6 p-4 border border-border-low-contrast border-dashed rounded-xl bg-surface-dim">
                    @if($isEdit && $gallery->foto)
                        <div class="h-20 w-20 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shrink-0 shadow-sm">
                            <img src="{{ Storage::url($gallery->foto) }}" alt="Current photo" class="h-full w-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="foto" accept="image/*" {{ $isEdit ? '' : 'required' }}
                            class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-primary file:text-white hover:file:bg-surface-tint transition-colors cursor-pointer">
                        <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, WEBP (Max 2MB).</p>
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <div class="relative flex items-center justify-center mt-0.5">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }}
                            class="peer sr-only">
                        <div class="w-6 h-6 rounded border-2 border-gray-300 peer-checked:bg-primary peer-checked:border-primary transition-colors flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-[16px] opacity-0 peer-checked:opacity-100">check</span>
                        </div>
                    </div>
                    <div>
                        <span class="font-bold text-gray-900 block">Tampilkan di Galeri Publik</span>
                    </div>
                </label>
            </div>
        </div>

        <div class="pt-8 mt-8 border-t border-border-low-contrast flex justify-end gap-4">
            <a href="{{ route('admin.galleries.index') }}" class="px-6 py-3 rounded-lg font-bold text-gray-700 bg-white border border-border-low-contrast hover:bg-gray-50 transition-colors shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 rounded-lg font-bold text-white bg-primary hover:bg-surface-tint transition-colors shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">save</span> Simpan Foto
            </button>
        </div>
    </form>
</div>
@endsection
