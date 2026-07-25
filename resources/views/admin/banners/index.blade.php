@extends('layouts.admin')

@section('title', 'Banner Promosi')
@section('header', 'Banner Utama')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <p class="text-sm text-gray-600">Kelola gambar slide banner yang tampil di halaman depan.</p>
    </div>
    <a href="{{ route('admin.banners.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors inline-flex items-center">
        Tambah Banner
    </a>
</div>

@if (session('success'))
    <div class="mb-4 bg-green-50 text-green-700 p-4 rounded-md text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto & Judul</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($banners as $banner)
            <tr>
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <img src="{{ $banner->getFotoUrl() }}" alt="Banner" class="w-32 h-16 object-cover rounded-md mr-4 shadow-sm">
                        <div>
                            <div class="text-sm font-medium text-gray-900">{{ $banner->judul }}</div>
                            <div class="text-xs text-gray-500 line-clamp-1">{{ $banner->deskripsi }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $banner->urutan }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($banner->is_active)
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                    @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Tidak Aktif</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('admin.banners.edit', $banner->id) }}" class="text-primary-600 hover:text-primary-900 mr-3">Edit</a>
                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus banner ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-10 text-center text-gray-500">Belum ada data banner.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
