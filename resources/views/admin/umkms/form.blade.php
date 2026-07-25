@extends('layouts.admin')

@php
    $isEdit = isset($umkm);
@endphp

@section('title', $isEdit ? 'Edit Profil UMKM' : 'Tambah Profil UMKM')
@section('header', $isEdit ? 'Edit Profil UMKM' : 'Tambah Profil UMKM')

@section('content')

<div class="mb-6 flex items-center">
    <a href="{{ route('admin.umkms.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <p class="text-sm text-gray-600">Lengkapi formulir di bawah ini untuk mengelola data UMKM.</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
    <form action="{{ $isEdit ? route('admin.umkms.update', $umkm->id) : route('admin.umkms.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-8">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Nama UMKM -->
            <div class="md:col-span-2">
                <label for="nama_umkm" class="block text-sm font-medium text-gray-700">Nama Toko / UMKM <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <input type="text" name="nama_umkm" id="nama_umkm" value="{{ old('nama_umkm', $umkm->nama_umkm ?? '') }}" required
                        class="appearance-none block w-full px-3 py-2 border @error('nama_umkm') border-red-300 @else border-gray-300 @enderror rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                @error('nama_umkm')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori Usaha <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <select id="category_id" name="category_id" required
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $umkm->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->icon }} {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Pemilik -->
            <div>
                <label for="pemilik" class="block text-sm font-medium text-gray-700">Nama Pemilik <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <input type="text" name="pemilik" id="pemilik" value="{{ old('pemilik', $umkm->pemilik ?? '') }}" required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
            </div>

            <!-- WhatsApp -->
            <div>
                <label for="whatsapp" class="block text-sm font-medium text-gray-700">Nomor WhatsApp <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $umkm->whatsapp ?? '') }}" required placeholder="Contoh: 08123456789"
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
                <p class="mt-1 text-xs text-gray-500">Gunakan awalan 0 atau 62.</p>
            </div>

            <!-- Telepon Biasa -->
            <div>
                <label for="telepon" class="block text-sm font-medium text-gray-700">Telepon (Opsional)</label>
                <div class="mt-1">
                    <input type="text" name="telepon" id="telepon" value="{{ old('telepon', $umkm->telepon ?? '') }}"
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi Toko / Usaha <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <textarea id="deskripsi" name="deskripsi" rows="4" required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ old('deskripsi', $umkm->deskripsi ?? '') }}</textarea>
                </div>
            </div>

            <!-- Alamat Lengkap -->
            <div class="md:col-span-2">
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat Lengkap <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <textarea id="alamat" name="alamat" rows="2" required
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ old('alamat', $umkm->alamat ?? '') }}</textarea>
                </div>
            </div>

            <!-- Maps Embed -->
            <div class="md:col-span-2">
                <label for="maps_embed" class="block text-sm font-medium text-gray-700">Google Maps Embed URL (Opsional)</label>
                <div class="mt-1">
                    <textarea id="maps_embed" name="maps_embed" rows="2" placeholder='<iframe src="..."></iframe>'
                        class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm font-mono text-xs">{{ old('maps_embed', $umkm->maps_embed ?? '') }}</textarea>
                </div>
                <p class="mt-1 text-xs text-gray-500">Paste kode HTML iframe dari Google Maps (Bagikan -> Sematkan Peta).</p>
            </div>

            <!-- Foto UMKM -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Foto Profil UMKM / Toko</label>
                <div class="mt-1 flex items-center">
                    @if($isEdit && $umkm->foto_umkm)
                        <span class="inline-block h-16 w-16 rounded-md overflow-hidden bg-gray-100 mr-4">
                            <img src="{{ $umkm->getFotoUrl() }}" alt="Current photo" class="h-full w-full object-cover">
                        </span>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="foto_umkm" id="foto_umkm" accept="image/*"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                        <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, WEBP. Maks: 2MB.</p>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">Status UMKM <span class="text-red-500">*</span></label>
                <div class="mt-1">
                    <select id="status" name="status" required
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md">
                        <option value="aktif" {{ old('status', $umkm->status ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="menunggu" {{ old('status', $umkm->status ?? '') == 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                        <option value="nonaktif" {{ old('status', $umkm->status ?? '') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

        </div>

        <div class="pt-5 border-t border-gray-200 flex justify-end">
            <a href="{{ route('admin.umkms.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 mr-3">
                Batal
            </a>
            <button type="submit" class="bg-primary-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                Simpan Profil UMKM
            </button>
        </div>
    </form>
</div>

@endsection
