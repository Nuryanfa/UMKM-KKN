@extends('layouts.admin')

@section('title', 'Kelola User - Panel Admin')
@section('page_title', 'Kelola User')
@section('header_title', 'Daftar Pengguna')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-stack-lg gap-4">
    <div>
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Kelola User</h2>
        <p class="font-body-md text-body-md text-secondary">Kelola akun pengguna Panel Admin</p>
    </div>
    <a href="{{ route('admin.users.create') }}">
        <x-button variant="primary">
            <span class="material-symbols-outlined text-[20px]">add</span>
            Tambah User
        </x-button>
    </a>
</div>

<x-card class="flex-1">
    <div class="p-4 border-b border-border-low-contrast bg-surface-cream/50 flex gap-4">
        <form class="relative flex-1 max-w-md" action="{{ route('admin.users.index') }}" method="GET">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary">search</span>
            <input name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 bg-soft-beige border-none rounded-full font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none placeholder:text-secondary" placeholder="Cari user..." type="text">
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-soft-beige border-b border-border-low-contrast">
                    <th class="py-4 px-6 font-label-md text-label-md text-on-surface font-semibold">Nama</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-surface font-semibold">Peran</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-surface font-semibold">Status</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-surface font-semibold">Tanggal Bergabung</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-surface font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-low-contrast font-body-md text-body-md">
                @forelse($users as $user)
                    <tr class="hover:bg-surface-cream/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold font-title-lg text-title-lg text-sm">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-medium text-on-surface">{{ $user->name }}</div>
                                    <div class="text-sm text-secondary">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <x-badge variant="info">
                                {{ ucfirst($user->role) }}
                            </x-badge>
                        </td>
                        <td class="py-4 px-6">
                            @if($user->is_active)
                                <x-badge variant="success">Aktif</x-badge>
                            @else
                                <x-badge variant="danger">Nonaktif</x-badge>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-secondary">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex justify-end gap-2 opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.users.edit', $user) }}" class="p-2 text-secondary hover:text-primary transition-colors rounded-full hover:bg-soft-beige">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>
                                @if(auth()->id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-secondary hover:text-error transition-colors rounded-full hover:bg-error-container">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-secondary">
                            Belum ada user yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-border-low-contrast">
        {{ $users->links() }}
    </div>
</x-card>
@endsection
