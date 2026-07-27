@extends('layouts.admin')

@php
    $isEdit = isset($umkm);
@endphp

@section('title', $isEdit ? 'Edit Profil UMKM - ' . ($umkm->nama_umkm ?? '') : 'Tambah Profil UMKM')
@section('header', $isEdit ? 'Edit Profil UMKM' : 'Tambah Profil UMKM')

@section('content')

<div class="mb-8 flex items-center">
    <a href="{{ route('admin.umkms.index') }}" class="w-10 h-10 rounded-full bg-white border border-border-low-contrast flex items-center justify-center text-gray-500 hover:text-primary hover:bg-soft-beige transition-colors mr-4 shadow-sm">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-display text-headline-lg font-bold text-gray-900">{{ $isEdit ? 'Edit Profil UMKM' : 'Tambah Profil UMKM' }}</h1>
        <p class="text-body-md text-gray-500 mt-1">Lengkapi formulir di bawah ini untuk mengelola data UMKM.</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden max-w-4xl">
    <form action="{{ $isEdit ? route('admin.umkms.update', $umkm->id) : route('admin.umkms.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Nama UMKM -->
            <div class="md:col-span-2">
                <label for="nama_umkm" class="block text-sm font-bold text-gray-900 mb-2">Nama Toko / UMKM <span class="text-error">*</span></label>
                <input type="text" name="nama_umkm" id="nama_umkm" value="{{ old('nama_umkm', $umkm->nama_umkm ?? '') }}" required
                    class="w-full px-4 py-3 rounded-lg border @error('nama_umkm') border-error @else border-border-low-contrast @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
                @error('nama_umkm')
                    <p class="mt-2 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="category_id" class="block text-sm font-bold text-gray-900 mb-2">Kategori Usaha <span class="text-error">*</span></label>
                <select id="category_id" name="category_id" required
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim appearance-none">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $umkm->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Pemilik -->
            <div>
                <label for="pemilik" class="block text-sm font-bold text-gray-900 mb-2">Nama Pemilik <span class="text-error">*</span></label>
                <input type="text" name="pemilik" id="pemilik" value="{{ old('pemilik', $umkm->pemilik ?? '') }}" required
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>

            <!-- WhatsApp -->
            <div>
                <label for="whatsapp" class="block text-sm font-bold text-gray-900 mb-2">Nomor WhatsApp <span class="text-error">*</span></label>
                <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $umkm->whatsapp ?? '') }}" required placeholder="Contoh: 08123456789"
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
                <p class="mt-2 text-xs text-gray-500">Gunakan awalan 0 atau 62. Contoh: 08123456789</p>
            </div>

            <!-- Telepon Biasa -->
            <div>
                <label for="telepon" class="block text-sm font-bold text-gray-900 mb-2">Telepon (Opsional)</label>
                <input type="text" name="telepon" id="telepon" value="{{ old('telepon', $umkm->telepon ?? '') }}"
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-bold text-gray-900 mb-2">Deskripsi Toko / Usaha <span class="text-error">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">{{ old('deskripsi', $umkm->deskripsi ?? '') }}</textarea>
            </div>

            <!-- Alamat Lengkap -->
            <div class="md:col-span-2">
                <label for="alamat" class="block text-sm font-bold text-gray-900 mb-2">Alamat Lengkap <span class="text-error">*</span></label>
                <textarea id="alamat" name="alamat" rows="2" required
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">{{ old('alamat', $umkm->alamat ?? '') }}</textarea>
            </div>

            <!-- Maps Embed -->
            <div class="md:col-span-2">
                <label for="maps_embed" class="block text-sm font-bold text-gray-900 mb-2">Google Maps Embed URL (Opsional)</label>
                <textarea id="maps_embed" name="maps_embed" rows="3" placeholder='<iframe src="..."></iframe>'
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim font-mono text-xs">{{ old('maps_embed', $umkm->maps_embed ?? '') }}</textarea>
                <p class="mt-2 text-xs text-gray-500">Paste kode HTML iframe dari Google Maps (Bagikan -> Sematkan Peta).</p>
            </div>

            <!-- Foto UMKM -->
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-900 mb-2">Foto Profil UMKM / Toko</label>
                <div class="flex items-center gap-6 p-4 border border-border-low-contrast border-dashed rounded-xl bg-surface-dim">
                    @if($isEdit && $umkm->foto_umkm)
                        <div class="h-24 w-24 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shrink-0 shadow-sm">
                            <img src="{{ Storage::url($umkm->foto_umkm) }}" alt="Current photo" class="h-full w-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="foto_umkm" id="foto_umkm" accept="image/*"
                            class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-primary file:text-white hover:file:bg-surface-tint transition-colors cursor-pointer">
                        <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, WEBP (Max 2MB). Rekomendasi rasio 1:1.</p>
                    </div>
                </div>
            </div>

            <!-- Opsi Tambahan -->
            <div class="md:col-span-2 p-5 rounded-xl border border-border-low-contrast bg-gray-50">
                <h3 class="font-bold text-gray-900 mb-4 text-sm uppercase tracking-wider">Status & Visibilitas</h3>
                <div>
                    <label for="status" class="block text-sm font-bold text-gray-900 mb-2">Status UMKM <span class="text-error">*</span></label>
                    <select id="status" name="status" required
                        class="w-full md:w-1/2 px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim appearance-none">
                        <option value="aktif" {{ old('status', $umkm->status ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="menunggu" {{ old('status', $umkm->status ?? '') == 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                        <option value="nonaktif" {{ old('status', $umkm->status ?? '') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

        </div>

        <div class="pt-8 mt-8 border-t border-border-low-contrast flex flex-col-reverse sm:flex-row justify-end gap-4">
            <a href="{{ route('admin.umkms.index') }}" class="px-6 py-3 rounded-lg font-bold text-gray-700 bg-white border border-border-low-contrast hover:bg-gray-50 transition-colors text-center shadow-sm">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 rounded-lg font-bold text-white bg-primary hover:bg-surface-tint transition-colors shadow-sm flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">save</span>
                Simpan Profil UMKM
            </button>
        </div>
    </form>
</div>

@endsection
