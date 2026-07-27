@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('header', 'Pengaturan Website')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-headline-lg font-bold text-gray-900">Pengaturan</h1>
    <p class="text-body-md text-gray-500 mt-1">Kelola informasi profil, kontak desa, dan preferensi tampilan website Anda.</p>
</div>

@if (session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 p-4 rounded-xl flex items-start gap-3">
        <span class="material-symbols-outlined text-green-500">check_circle</span>
        <p class="text-sm text-green-800 font-medium mt-0.5">{{ session('success') }}</p>
    </div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
    @csrf
    
    <!-- Section 1: Identitas -->
    <div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden">
        <div class="p-6 border-b border-border-low-contrast bg-gray-50">
            <h3 class="font-bold text-gray-900 text-title-md flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">storefront</span> Identitas Website
            </h3>
        </div>
        <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Nama Website</label>
                <input type="text" name="nama_website" value="{{ $settings['nama_website'] ?? '' }}" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Nama Desa</label>
                <input type="text" name="nama_desa" value="{{ $settings['nama_desa'] ?? '' }}" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-900 mb-2">Deskripsi Singkat (Footer)</label>
                <textarea name="deskripsi_website" rows="3" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">{{ $settings['deskripsi_website'] ?? '' }}</textarea>
            </div>
        </div>
    </div>

    <!-- Section 2: Kontak -->
    <div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden">
        <div class="p-6 border-b border-border-low-contrast bg-gray-50">
            <h3 class="font-bold text-gray-900 text-title-md flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">contacts</span> Kontak Utama
            </h3>
        </div>
        <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">WhatsApp Admin (Utama)</label>
                <input type="text" name="kontak_whatsapp" value="{{ $settings['kontak_whatsapp'] ?? '' }}" placeholder="08..." 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-900 mb-2">Email Utama</label>
                <input type="email" name="kontak_email" value="{{ $settings['kontak_email'] ?? '' }}" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-900 mb-2">Alamat Lengkap</label>
                <textarea name="alamat_lengkap" rows="2" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">{{ $settings['alamat_lengkap'] ?? '' }}</textarea>
            </div>
        </div>
    </div>

    <!-- Section 3: Tampilan Depan -->
    <div class="bg-white rounded-xl shadow-sm border border-border-low-contrast overflow-hidden">
        <div class="p-6 border-b border-border-low-contrast bg-gray-50">
            <h3 class="font-bold text-gray-900 text-title-md flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">web</span> Tampilan Beranda (Hero)
            </h3>
        </div>
        <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-900 mb-2">Judul Hero (Headline)</label>
                <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-900 mb-2">Subjudul Hero (Deskripsi)</label>
                <textarea name="hero_subtitle" rows="2" 
                    class="w-full px-4 py-3 rounded-lg border border-border-low-contrast focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors bg-surface-dim">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-900 mb-2">Gambar Latar Hero (Background)</label>
                <div class="flex items-center gap-6 p-4 border border-border-low-contrast border-dashed rounded-xl bg-surface-dim">
                    @if(isset($settings['hero_image']) && Storage::disk('public')->exists($settings['hero_image']))
                        <div class="h-24 w-40 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shrink-0 shadow-sm">
                            <img src="{{ asset('storage/'.$settings['hero_image']) }}" alt="Hero Background" class="h-full w-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="hero_image" accept="image/*"
                            class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-primary file:text-white hover:file:bg-surface-tint transition-colors cursor-pointer">
                        <p class="mt-2 text-xs text-gray-500">Format: JPG, PNG, WEBP (Max 2MB). Rekomendasi rasio 16:9.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex justify-end gap-4">
        <button type="submit" class="px-8 py-3 rounded-lg font-bold text-white bg-primary hover:bg-surface-tint transition-colors shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[20px]">save</span>
            Simpan Pengaturan
        </button>
    </div>
</form>

@endsection
