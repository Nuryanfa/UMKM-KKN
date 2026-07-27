@extends('layouts.admin')

@php $isEdit = isset($banner); @endphp

@section('title', $isEdit ? 'Edit Banner' : 'Tambah Banner')
@section('header', $isEdit ? 'Edit Banner' : 'Tambah Banner')

@section('content')
<div class="mb-8 flex items-center">
    <a href="{{ route('admin.banners.index') }}" class="w-10 h-10 rounded-full bg-white border border-border-low-contrast flex items-center justify-center text-gray-500 hover:text-primary hover:bg-soft-beige transition-colors mr-4 shadow-sm">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">{{ $isEdit ? 'Edit Banner' : 'Tambah Banner' }}</h1>
        <p class="text-body-md text-gray-500 mt-1">Lengkapi informasi untuk banner slide utama website.</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden max-w-3xl">
    <form action="{{ $isEdit ? route('admin.banners.update', $banner->id) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Judul Banner <span class="text-error">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $banner->judul ?? '') }}" required 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">{{ old('deskripsi', $banner->deskripsi ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Link URL (Opsional)</label>
                <input type="url" name="link_url" value="{{ old('link_url', $banner->link_url ?? '') }}" placeholder="https://..." 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
                <p class="mt-2 text-xs text-gray-500">Tautan jika banner ini dapat diklik.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">Nomor Urut Tampil <span class="text-error">*</span></label>
                    <input type="number" name="urutan" value="{{ old('urutan', $banner->urutan ?? 0) }}" required min="0" 
                        class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
                </div>
                
                <div class="flex items-end pb-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <div class="relative flex items-center justify-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}
                                class="peer sr-only">
                            <div class="w-6 h-6 rounded border-2 border-gray-300 peer-checked:bg-primary peer-checked:border-primary transition-colors flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-[16px] opacity-0 peer-checked:opacity-100">check</span>
                            </div>
                        </div>
                        <span class="font-bold text-gray-900">Aktifkan Banner</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Foto Banner <span class="text-error">*</span></label>
                <div class="flex items-center gap-6 p-4 border border-border-low-contrast border-dashed rounded-xl bg-surface-dim">
                    @if($isEdit && $banner->foto)
                        <div class="h-20 w-32 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shrink-0 shadow-sm">
                            <img src="{{ Storage::url($banner->foto) }}" alt="Current photo" class="h-full w-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="foto" accept="image/*" {{ $isEdit ? '' : 'required' }}
                            class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-primary file:text-white hover:file:bg-surface-tint transition-colors cursor-pointer">
                        <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, WEBP (Max 2MB). Rekomendasi rasio lanskap (16:9).</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-8 mt-8 border-t border-border-low-contrast flex justify-end gap-4">
            <a href="{{ route('admin.banners.index') }}" class="px-6 py-3 rounded-lg font-bold text-gray-700 bg-white border border-border-low-contrast hover:bg-gray-50 transition-colors shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 rounded-lg font-bold text-white bg-primary hover:bg-surface-tint transition-colors shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">save</span> Simpan Banner
            </button>
        </div>
    </form>
</div>
@endsection
