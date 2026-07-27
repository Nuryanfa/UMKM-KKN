@extends('layouts.app')

@section('title', 'Galeri - ' . setting('nama_website', 'Desa Mandiri'))

@section('content')

<main class="flex-grow w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg md:py-section-gap flex flex-col gap-stack-lg">
    
    {{-- Breadcrumbs --}}
    <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant mb-4">
        <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-on-surface font-semibold">Galeri</span>
    </nav>

    {{-- Page Header --}}
    <div class="mb-stack-lg">
        <span class="text-primary text-label-md uppercase tracking-wider mb-stack-sm block font-semibold">Dokumentasi Desa</span>
        <h1 class="font-display text-display-lg text-on-surface mb-stack-sm">Galeri Kegiatan & Produk</h1>
        <p class="text-body-lg text-on-surface-variant max-w-2xl">Menampilkan potret kehidupan, kegiatan produktif masyarakat, serta keunggulan lokal desa kami melalui lensa.</p>
    </div>

    @if($galleries->count() > 0)
        {{-- Modern Grid Layout for Gallery --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter">
            @foreach($galleries as $gallery)
                <div class="bg-white rounded-xl border border-border-low-contrast ambient-shadow overflow-hidden group cursor-pointer">
                    <div class="aspect-square relative overflow-hidden bg-soft-beige">
                        <img src="{{ $gallery->getFotoUrl() }}" alt="{{ $gallery->judul }}" class="object-cover w-full h-full transform group-hover:scale-105 transition-transform duration-500">
                    </div>
                    
                    <div class="p-stack-md flex flex-col gap-stack-sm">
                        <h3 class="font-display text-title-lg text-on-surface line-clamp-1">{{ $gallery->judul }}</h3>
                        @if($gallery->keterangan)
                            <p class="text-body-md text-on-surface-variant line-clamp-2">{{ $gallery->keterangan }}</p>
                        @endif
                        <div class="mt-2 flex items-center text-label-sm text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px] mr-1">calendar_today</span>
                            {{ $gallery->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="flex justify-center mt-stack-lg">
            {{ $galleries->links() }}
        </div>
    @else
        {{-- Empty State --}}
        <div class="text-center py-section-gap bg-white rounded-xl border border-border-low-contrast ambient-shadow">
            <span class="material-symbols-outlined text-[48px] text-surface-dim mb-4">photo_library</span>
            <h3 class="font-display text-title-lg text-on-surface mb-2">Album Galeri Kosong</h3>
            <p class="text-body-md text-on-surface-variant max-w-sm mx-auto">
                Saat ini belum ada dokumentasi foto yang diunggah. Silakan cek kembali nanti untuk melihat aktivitas desa kami.
            </p>
        </div>
    @endif
    
</main>

@endsection
