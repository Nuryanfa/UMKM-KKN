@extends('layouts.admin')

@php $isEdit = isset($gallery); @endphp

@section('title', $isEdit ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')
@section('header', $isEdit ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 max-w-2xl">
    <form action="{{ $isEdit ? route('admin.galleries.update', $gallery->id) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700">Judul Foto <span class="text-red-500">*</span></label>
            <input type="text" name="judul" value="{{ old('judul', $gallery->judul ?? '') }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ old('deskripsi', $gallery->deskripsi ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">File Foto <span class="text-red-500">*</span></label>
            <div class="mt-1 flex items-center">
                @if($isEdit && $gallery->foto)
                    <img src="{{ $gallery->getFotoUrl() }}" class="h-20 w-20 object-cover rounded-md mr-4">
                @endif
                <input type="file" name="foto" accept="image/*" {{ $isEdit ? '' : 'required' }} class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700">
            </div>
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
            <span class="ml-2 text-sm text-gray-600">Tampilkan di galeri publik</span>
        </div>

        <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
            <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
