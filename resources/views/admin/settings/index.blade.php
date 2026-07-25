@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('header', 'Pengaturan Website')

@section('content')
<div class="mb-6">
    <p class="text-sm text-gray-600">Sesuaikan informasi identitas utama website dan kontak desa.</p>
</div>

@if (session('success'))
    <div class="mb-4 bg-green-50 text-green-700 p-4 rounded-md text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 max-w-4xl">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="p-6 space-y-8">
            
            <!-- Section 1: Identitas -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">Identitas Website</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Website</label>
                        <input type="text" name="nama_website" value="{{ $settings['nama_website'] ?? '' }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Desa</label>
                        <input type="text" name="nama_desa" value="{{ $settings['nama_desa'] ?? '' }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Deskripsi Singkat (Footer)</label>
                        <textarea name="deskripsi_website" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ $settings['deskripsi_website'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 2: Kontak -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">Kontak Utama</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">WhatsApp Admin (Utama)</label>
                        <input type="text" name="kontak_whatsapp" value="{{ $settings['kontak_whatsapp'] ?? '' }}" placeholder="08..." class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email Utama</label>
                        <input type="email" name="kontak_email" value="{{ $settings['kontak_email'] ?? '' }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                        <textarea name="alamat_lengkap" rows="2" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ $settings['alamat_lengkap'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 3: Tampilan Depan -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 border-b border-gray-100 pb-2 mb-4">Tampilan Beranda (Hero)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Judul Hero (Headline)</label>
                        <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Subjudul Hero (Deskripsi)</label>
                        <textarea name="hero_subtitle" rows="2" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Gambar Latar Hero (Background)</label>
                        <div class="mt-2 flex items-center">
                            @if(isset($settings['hero_image']) && Storage::disk('public')->exists($settings['hero_image']))
                                <img src="{{ asset('storage/'.$settings['hero_image']) }}" class="h-16 w-32 object-cover rounded mr-4 shadow">
                            @endif
                            <input type="file" name="hero_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-md text-sm font-medium shadow-sm transition-colors">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
