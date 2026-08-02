@extends('layouts.app')

@section('title', $umkm->nama_umkm . ' — ' . setting('nama_website', 'Desa Mandiri'))
@section('description', Str::limit(strip_tags($umkm->deskripsi ?? $umkm->kisah_usaha), 155))
@section('og_image', $umkm->foto_umkm ? asset('storage/' . $umkm->foto_umkm) : asset('images/og-default.jpg'))

@section('schema_org')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "{{ addslashes($umkm->nama_umkm) }}",
  "description": "{{ addslashes(Str::limit(strip_tags($umkm->deskripsi), 200)) }}",
  "image": "{{ $umkm->foto_umkm ? asset('storage/' . $umkm->foto_umkm) : asset('images/og-default.jpg') }}",
  "url": "{{ route('umkms.show', $umkm->slug) }}",
  @if($umkm->alamat)
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "{{ addslashes($umkm->alamat) }}",
    "addressCountry": "ID"
  },
  @endif
  @if($umkm->whatsapp)
  "telephone": "{{ $umkm->whatsapp }}",
  @endif
  @if($umkm->tahun_berdiri)
  "foundingDate": "{{ $umkm->tahun_berdiri }}",
  @endif
  "employee": {
    "@type": "Person",
    "name": "{{ addslashes($umkm->pemilik ?? '') }}"
  }
}
</script>
@endsection

@section('content')

<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pt-8 pb-stack-lg md:pb-section-gap">

    {{-- Breadcrumbs --}}
    <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant mb-6">
        <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="{{ route('umkms.index') }}">Direktori</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-on-surface font-semibold line-clamp-1">{{ $umkm->nama_umkm }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-gutter">

        {{-- ─── LEFT COLUMN ─── --}}
        <div class="flex-grow flex flex-col gap-stack-lg min-w-0">

            {{-- Profile Header Card --}}
            <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 md:p-8">
                <div class="flex flex-col sm:flex-row gap-6 items-start">
                    {{-- Avatar --}}
                    <div class="w-28 h-28 md:w-36 md:h-36 rounded-xl overflow-hidden bg-soft-beige shrink-0 shadow-soft">
                        <img src="{{ $umkm->getFotoUrl() }}" alt="{{ $umkm->nama_umkm }}" class="w-full h-full object-cover">
                    </div>

                    {{-- Info --}}
                    <div class="flex-grow min-w-0">
                        {{-- Trust Badge --}}
                        @if($umkm->is_verified)
                        <div class="inline-flex items-center gap-1.5 bg-primary/10 text-primary text-label-sm font-semibold px-3 py-1 rounded-full mb-3">
                            <span class="material-symbols-outlined text-[14px]">verified</span>
                            Terverifikasi Karang Taruna
                        </div>
                        @endif

                        <h1 class="font-display text-headline-lg text-on-surface mb-2">{{ $umkm->nama_umkm }}</h1>

                        @if($umkm->pemilik)
                            <p class="text-body-md text-on-surface-variant mb-4">
                                <span class="material-symbols-outlined text-[16px] align-middle text-primary">person</span>
                                Pemilik: <span class="font-semibold text-on-surface">{{ $umkm->pemilik }}</span>
                            </p>
                        @endif

                        {{-- Meta pills --}}
                        <div class="flex flex-wrap gap-2 mb-5">
                            @if($umkm->alamat)
                                <span class="inline-flex items-center gap-1.5 bg-soft-beige text-on-surface-variant text-label-sm px-3 py-1.5 rounded-lg">
                                    <span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
                                    {{ Str::limit($umkm->alamat, 40) }}
                                </span>
                            @endif
                            @if($umkm->tahun_berdiri)
                                <span class="inline-flex items-center gap-1.5 bg-soft-beige text-on-surface-variant text-label-sm px-3 py-1.5 rounded-lg">
                                    <span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
                                    Berdiri sejak {{ $umkm->tahun_berdiri }}
                                </span>
                            @endif
                            @if($umkm->category)
                                <span class="inline-flex items-center gap-1.5 bg-soft-beige text-on-surface-variant text-label-sm px-3 py-1.5 rounded-lg">
                                    <span class="material-symbols-outlined text-[16px] text-primary">category</span>
                                    {{ $umkm->category->nama }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 bg-soft-beige text-on-surface-variant text-label-sm px-3 py-1.5 rounded-lg">
                                <span class="material-symbols-outlined text-[16px] text-primary">inventory_2</span>
                                {{ $umkm->products->count() }} Produk
                            </span>
                            @if($umkm->jam_operasional)
                                <span class="inline-flex items-center gap-1.5 bg-soft-beige text-on-surface-variant text-label-sm px-3 py-1.5 rounded-lg">
                                    <span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
                                    {{ $umkm->jam_operasional }}
                                </span>
                            @endif
                        </div>

                        {{-- Description --}}
                        @if($umkm->deskripsi)
                            <p class="text-body-md text-on-surface-variant leading-relaxed mb-5 max-w-2xl">{{ $umkm->deskripsi }}</p>
                        @endif

                        {{-- CTA --}}
                        @if($umkm->whatsapp)
                            <a href="{{ $umkm->whatsappUrl() }}" target="_blank"
                               class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-xl font-semibold text-label-md hover:bg-primary-dark transition-all shadow-sm active:scale-[0.98]">
                                <span class="material-symbols-outlined text-[20px]">chat</span>
                                Hubungi via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kisah Usaha (Storytelling) --}}
            @if($umkm->kisah_usaha)
            <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 md:p-8">
                <div class="flex items-center gap-3 mb-5 border-b border-border-low-contrast pb-4">
                    <span class="material-symbols-outlined text-primary text-[24px]">auto_stories</span>
                    <h2 class="font-display text-title-lg text-on-surface">Kisah Kami</h2>
                </div>
                <blockquote class="border-l-4 border-secondary pl-5 mb-4">
                    <p class="text-body-lg text-on-surface-variant leading-relaxed italic whitespace-pre-line">{{ $umkm->kisah_usaha }}</p>
                </blockquote>
                <p class="text-label-sm text-on-surface-variant">— {{ $umkm->pemilik ?? $umkm->nama_umkm }}</p>
            </div>
            @endif

            {{-- Maps Embed --}}
            @if($umkm->maps_embed)
            <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft overflow-hidden">
                <div class="px-6 py-4 border-b border-border-low-contrast flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">map</span>
                    <h2 class="font-display text-title-lg text-on-surface">Lokasi</h2>
                </div>
                <div class="aspect-video">
                    {!! $umkm->maps_embed !!}
                </div>
            </div>
            @endif

            {{-- Products Section --}}
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-display text-headline-lg text-on-surface">Produk dari {{ $umkm->nama_umkm }}</h2>
                </div>

                @if($umkm->products->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter">
                        @foreach($umkm->products as $product)
                            <article class="bg-white rounded-xl border border-border-low-contrast shadow-soft hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden group">
                                <a href="{{ route('products.show', $product->slug) }}" class="block">
                                    <div class="aspect-square w-full relative overflow-hidden bg-soft-beige">
                                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                             src="{{ $product->getFotoUrl() }}" alt="{{ $product->nama_produk }}">
                                        @if($product->category)
                                            <div class="absolute top-2 left-2">
                                                <span class="bg-white/90 backdrop-blur-sm text-primary text-[11px] font-semibold px-2 py-1 rounded-full">
                                                    {{ $product->category->nama }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                <div class="p-4 flex flex-col flex-grow gap-2">
                                    <a href="{{ route('products.show', $product->slug) }}" class="hover:text-primary transition-colors">
                                        <h3 class="font-display text-title-lg text-on-surface line-clamp-2 leading-snug">{{ $product->nama_produk }}</h3>
                                    </a>
                                    <div class="flex items-baseline gap-1 mt-auto">
                                        <p class="font-display text-title-lg text-primary font-bold">{{ $product->getHargaFormatted() }}</p>
                                        @if($product->satuan)
                                            <span class="text-label-sm text-on-surface-variant">/ {{ $product->satuan }}</span>
                                        @endif
                                    </div>
                                    @if($umkm->whatsapp)
                                        <a href="{{ $product->whatsappOrderUrl() }}" target="_blank"
                                           class="mt-1 w-full text-label-md text-center bg-soft-beige text-primary hover:bg-primary hover:text-white transition-colors py-2.5 rounded-lg border border-primary/20 hover:border-transparent active:scale-[0.98] block font-semibold">
                                            Pesan via WhatsApp
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    {{-- Empty State yang Menarik --}}
                    <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-border-low-contrast">
                        <div class="w-20 h-20 bg-soft-beige rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="material-symbols-outlined text-[40px] text-on-surface-variant">inventory_2</span>
                        </div>
                        <h3 class="font-display text-title-lg text-on-surface mb-2">Belum Ada Produk</h3>
                        <p class="text-body-md text-on-surface-variant max-w-sm mx-auto">UMKM ini belum menambahkan produk. Hubungi langsung via WhatsApp untuk mengetahui produk yang tersedia.</p>
                        @if($umkm->whatsapp)
                            <a href="{{ $umkm->whatsappUrl() }}" target="_blank"
                               class="mt-5 inline-flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-xl text-label-md font-semibold hover:bg-primary-dark transition-all">
                                <span class="material-symbols-outlined text-[18px]">chat</span>
                                Tanya via WhatsApp
                            </a>
                        @endif
                    </div>
                @endif
            </section>
        </div>

        {{-- ─── RIGHT SIDEBAR ─── --}}
        <aside class="w-full lg:w-72 xl:w-80 shrink-0 flex flex-col gap-stack-md">

            {{-- Digital Business Card --}}
            <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 lg:sticky lg:top-24">
                <h3 class="font-display text-title-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">qr_code_2</span>
                    Kartu Digital
                </h3>

                {{-- QR Code --}}
                <div class="flex justify-center mb-4">
                    <div class="p-3 bg-soft-beige rounded-xl border border-border-low-contrast inline-block">
                        <img src="{{ $umkm->getQrCodeUrl() }}"
                             alt="QR Code {{ $umkm->nama_umkm }}"
                             class="w-36 h-36"
                             loading="lazy">
                    </div>
                </div>
                <p class="text-center text-label-sm text-on-surface-variant mb-5">Scan untuk membuka profil UMKM ini</p>

                {{-- Share Buttons --}}
                <div class="space-y-2.5">
                    {{-- Web Share API (Mobile) --}}
                    <button id="btn-share-native"
                            onclick="shareUmkm()"
                            class="hidden w-full flex items-center justify-center gap-2 bg-primary text-white py-2.5 rounded-xl text-label-md font-semibold hover:bg-primary-dark transition-all active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">share</span>
                        Bagikan Profil
                    </button>

                    {{-- WhatsApp Share --}}
                    <a href="https://wa.me/?text={{ urlencode($umkm->nama_umkm . ' — Temukan produk lokal berkualitas dari desa kami. ' . route('umkms.show', $umkm->slug)) }}"
                       target="_blank"
                       class="w-full flex items-center justify-center gap-2 bg-[#25D366] text-white py-2.5 rounded-xl text-label-md font-semibold hover:brightness-95 transition-all active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        Bagikan ke WhatsApp
                    </a>

                    {{-- Copy Link --}}
                    <button onclick="copyLink('{{ route('umkms.show', $umkm->slug) }}')"
                            class="w-full flex items-center justify-center gap-2 bg-soft-beige text-on-surface border border-border-low-contrast py-2.5 rounded-xl text-label-md font-semibold hover:bg-surface-container transition-all active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px] text-primary">link</span>
                        Salin Tautan
                    </button>
                </div>
            </div>

            {{-- Contact Info Card --}}
            @if($umkm->telepon || $umkm->whatsapp)
            <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6">
                <h3 class="font-display text-title-md text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">contacts</span>
                    Kontak
                </h3>
                <div class="space-y-3">
                    @if($umkm->telepon)
                        <div class="flex items-center gap-3 text-body-md text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px] text-primary">call</span>
                            <a href="tel:{{ $umkm->telepon }}" class="hover:text-primary transition-colors">{{ $umkm->telepon }}</a>
                        </div>
                    @endif
                    @if($umkm->whatsapp)
                        <div class="flex items-center gap-3 text-body-md text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px] text-[#25D366]">chat</span>
                            <a href="{{ $umkm->whatsappUrl() }}" target="_blank" class="hover:text-primary transition-colors">{{ $umkm->whatsapp }}</a>
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </aside>
    </div>
</div>

@push('scripts')
<script>
// Show native share button only if Web Share API is available (mobile)
if (navigator.share) {
    document.getElementById('btn-share-native').classList.remove('hidden');
    document.getElementById('btn-share-native').classList.add('flex');
}

async function shareUmkm() {
    try {
        await navigator.share({
            title: '{{ $umkm->nama_umkm }} — UMKM Desa',
            text: 'Temukan produk lokal berkualitas dari {{ $umkm->nama_umkm }}.',
            url: '{{ route("umkms.show", $umkm->slug) }}'
        });
    } catch(err) {
        console.log('Share dibatalkan.');
    }
}

async function copyLink(url) {
    try {
        await navigator.clipboard.writeText(url);
        // Toast notification sederhana
        const toast = document.createElement('div');
        toast.textContent = '✓ Tautan berhasil disalin!';
        toast.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 bg-on-surface text-white text-label-md px-5 py-3 rounded-full shadow-xl z-50 transition-all';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2500);
    } catch(err) {
        alert('Tautan: ' + url);
    }
}
</script>
@endpush

@endsection
