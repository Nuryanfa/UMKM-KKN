@extends('layouts.app')

@section('title', 'Direktori UMKM - ' . setting('nama_website', 'Desa Mandiri'))

@section('content')

<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pt-8 pb-stack-lg md:pb-section-gap">
    
    {{-- Breadcrumbs --}}
    <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant mb-4">
        <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-on-surface font-semibold">Direktori UMKM</span>
    </nav>

    {{-- Page Header --}}
    <div class="mb-stack-md" data-aos="fade-in">
        <h1 class="font-display text-display-lg text-on-surface mb-stack-sm">Direktori UMKM Desa</h1>
        <p class="text-body-lg text-on-surface-variant max-w-2xl">Kenali para pengrajin dan pengusaha lokal yang menjadi tulang punggung ekonomi desa kami.</p>
    </div>

    {{-- Search & Filter --}}
    <div class="flex flex-col sm:flex-row justify-between items-center gap-stack-md mb-stack-sm">
        <form action="{{ route('umkms.index') }}" method="GET" class="relative w-full sm:w-96">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary">search</span>
            <input name="q" value="{{ request('q') }}" class="w-full pl-12 pr-4 py-3 bg-white border border-border-low-contrast rounded-full shadow-soft text-body-md text-on-surface focus:ring-2 focus:ring-primary transition-colors" placeholder="Cari UMKM..." type="text">
        </form>
        <div class="flex items-center gap-stack-sm w-full sm:w-auto">
            <span class="text-label-md text-on-surface-variant whitespace-nowrap">Kategori:</span>
            <select onchange="window.location.href='{{ route('umkms.index') }}?kategori=' + this.value + '{{ request('q') ? '&q='.request('q') : '' }}'" class="bg-white border border-border-low-contrast shadow-soft text-body-md text-on-surface rounded-lg py-2 pl-4 pr-10 focus:ring-2 focus:ring-primary cursor-pointer w-full sm:w-auto">
                <option value="">Semua</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" {{ request('kategori') == $category->slug ? 'selected' : '' }}>{{ $category->nama }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Results count --}}
    <div class="flex items-center justify-between border-b border-border-low-contrast pb-stack-md">
        <p class="text-body-md text-on-surface-variant">Menampilkan <span class="font-semibold text-on-surface">{{ $umkms->total() }}</span> mitra UMKM</p>
    </div>

    @if($umkms->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter">
            @foreach($umkms as $umkm)
                <article class="bg-white rounded-xl border border-border-low-contrast ambient-shadow hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] transition-all duration-300 flex flex-col overflow-hidden group">
                    <div class="aspect-video w-full relative overflow-hidden bg-soft-beige">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $umkm->getFotoUrl() }}" alt="{{ $umkm->nama_umkm }}">
                    </div>
                    <div class="p-stack-md flex flex-col flex-grow gap-stack-sm">
                        <div class="flex items-center gap-2">
                            <h3 class="font-display text-title-lg text-on-surface line-clamp-1">{{ $umkm->nama_umkm }}</h3>
                        </div>
                        @if($umkm->pemilik)
                            <span class="text-label-sm text-on-surface-variant">Pemilik: {{ $umkm->pemilik }}</span>
                        @endif
                        <p class="text-body-md text-on-surface-variant line-clamp-2">{{ $umkm->deskripsi }}</p>
                        
                        <div class="flex flex-wrap gap-stack-md mt-auto pt-stack-sm border-t border-soft-beige">
                            @if($umkm->alamat)
                                <div class="flex items-center gap-1 text-label-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                                    {{ Str::limit($umkm->alamat, 30) }}
                                </div>
                            @endif
                            <div class="flex items-center gap-1 text-label-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-[16px]">inventory_2</span>
                                {{ $umkm->products()->count() }} Produk
                            </div>
                            @if($umkm->category)
                                <div class="flex items-center gap-1 text-label-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[16px]">category</span>
                                    {{ $umkm->category->nama }}
                                </div>
                            @endif
                        </div>
                        
                        <a href="{{ route('umkms.show', $umkm->slug) }}" class="mt-stack-sm w-full text-label-md text-center bg-soft-beige text-primary hover:bg-primary hover:text-white transition-colors py-3 rounded-lg border border-primary/20 hover:border-transparent active:scale-[0.98] block">
                            Lihat Profil
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="flex justify-center mt-stack-lg">
            {{ $umkms->links() }}
        </div>
    @else
        <div class="flex flex-col items-center justify-center py-20 px-6 text-center bg-white rounded-2xl border border-dashed border-border-low-contrast mt-4">
            <div class="w-24 h-24 bg-soft-beige rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <span class="material-symbols-outlined text-[48px] text-on-surface-variant">storefront</span>
            </div>
            @if(request('q'))
                <h3 class="font-display text-headline-md text-on-surface mb-2">UMKM Tidak Ditemukan</h3>
                <p class="text-body-md text-on-surface-variant mb-2 max-w-sm">
                    Kami tidak menemukan UMKM untuk "<strong>{{ request('q') }}</strong>"
                </p>
                <p class="text-label-sm text-on-surface-variant mb-6">Coba kata kunci lain atau hapus filter kategori.</p>
                <a href="{{ route('umkms.index') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-full font-label-md hover:bg-primary-dark transition-all shadow-sm active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    Lihat Semua UMKM
                </a>
            @else
                <h3 class="font-display text-headline-md text-on-surface mb-2">Belum Ada UMKM Terdaftar</h3>
                <p class="text-body-md text-on-surface-variant mb-2 max-w-sm">
                    Daftar mitra UMKM desa akan segera hadir. Kami terus bekerja untuk mendigitalisasi para pengrajin lokal.
                </p>
                <p class="text-label-sm text-on-surface-variant mb-6">Kunjungi lagi nanti ya! 🙏</p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-full font-label-md hover:bg-primary-dark transition-all shadow-sm active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[18px]">home</span>
                    Kembali ke Beranda
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
