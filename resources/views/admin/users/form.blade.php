@extends('layouts.admin')

@section('title', (isset($user) ? 'Edit' : 'Tambah') . ' User - Panel Admin')
@section('page_title', (isset($user) ? 'Edit' : 'Tambah') . ' User')
@section('header_title', (isset($user) ? 'Edit' : 'Tambah') . ' Pengguna')

@section('content')
<div class="mb-stack-lg">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-secondary hover:text-primary transition-colors font-label-md">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        Kembali ke Daftar User
    </a>
</div>

<x-card class="max-w-2xl">
    <form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="p-6 md:p-8 flex flex-col gap-6">
        @csrf
        @if(isset($user))
            @method('PUT')
        @endif

        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Informasi Akun</h3>

        <x-input 
            label="Nama Lengkap" 
            name="name" 
            value="{{ isset($user) ? $user->name : '' }}" 
            placeholder="Masukkan nama lengkap" 
            required 
        />

        <x-input 
            label="Alamat Email" 
            name="email" 
            type="email" 
            value="{{ isset($user) ? $user->email : '' }}" 
            placeholder="contoh@desamandiri.com" 
            required 
        />

        <x-input 
            label="Password" 
            name="password" 
            type="password" 
            placeholder="{{ isset($user) ? 'Biarkan kosong jika tidak ingin mengubah password' : 'Buat password baru' }}" 
            {{ !isset($user) ? 'required' : '' }} 
        />

        <x-select 
            label="Peran (Role)" 
            name="role" 
            :options="['admin' => 'Admin Desa']" 
            selected="{{ isset($user) ? $user->role : 'admin' }}" 
            required 
        />

        <div class="flex items-center gap-3 pt-2">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ (isset($user) && $user->is_active) || !isset($user) ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-surface-dim peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-border-low-contrast after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-success"></div>
            </label>
            <span class="font-label-md text-label-md text-on-surface">Akun Aktif</span>
        </div>

        <div class="mt-4 pt-6 border-t border-border-low-contrast flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}">
                <x-button variant="secondary" type="button">Batal</x-button>
            </a>
            <x-button variant="primary" type="submit">
                {{ isset($user) ? 'Simpan Perubahan' : 'Tambah User' }}
            </x-button>
        </div>
    </form>
</x-card>
@endsection
