@extends('layouts.app')
@section('title', 'Kontak & Pusat Bantuan - ' . setting('nama_website', 'Desa Mandiri'))

@section('content')
<!-- Hero Section -->
<section class="bg-surface-dim pt-16 pb-24 border-b border-border-low-contrast">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop text-center">
        <h1 class="font-display text-display-lg text-primary font-bold mb-4">Pusat Bantuan & Kontak</h1>
        <p class="text-body-lg text-on-surface-variant max-w-2xl mx-auto">Ada yang bisa kami bantu? Hubungi kami atau jelajahi panduan di bawah ini.</p>
    </div>
</section>

<section class="py-section-gap bg-surface" data-aos="fade-up">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Left: Kontak Form & Info -->
            <div>
                <h2 class="font-display text-headline-md text-primary font-semibold mb-6">Hubungi Kami</h2>
                
                <div class="space-y-6 mb-8">
                    @if(setting('kontak_telepon') || setting('kontak_whatsapp'))
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-soft-beige text-primary rounded-full flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">call</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-on-surface">Telepon / WhatsApp</h3>
                            <p class="text-on-surface-variant">{{ setting('kontak_telepon', setting('kontak_whatsapp')) }}</p>
                        </div>
                    </div>
                    @endif

                    @if(setting('kontak_email'))
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-soft-beige text-primary rounded-full flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">mail</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-on-surface">Email</h3>
                            <p class="text-on-surface-variant">{{ setting('kontak_email') }}</p>
                        </div>
                    </div>
                    @endif

                    @if(setting('alamat_lengkap'))
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-soft-beige text-primary rounded-full flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">location_on</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-on-surface">Alamat</h3>
                            <p class="text-on-surface-variant">{{ setting('alamat_lengkap') }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Google Maps Embed -->
                @if(setting('google_maps'))
                <div class="w-full h-64 rounded-xl overflow-hidden border border-border-low-contrast shadow-sm">
                    {!! setting('google_maps') !!}
                </div>
                @else
                <div class="w-full h-64 rounded-xl overflow-hidden border border-border-low-contrast shadow-sm bg-gray-100 flex items-center justify-center">
                    <p class="text-on-surface-variant">Peta belum diatur</p>
                </div>
                @endif
            </div>

            <!-- Right: Kategori Bantuan -->
            <div>
                <h2 class="font-display text-headline-md text-primary font-semibold mb-6">Kategori Bantuan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white p-6 rounded-xl border border-border-low-contrast shadow-sm hover:shadow-md transition-shadow">
                        <span class="material-symbols-outlined text-primary text-3xl mb-4 block">shopping_bag</span>
                        <h3 class="font-bold text-on-surface mb-2">Panduan Pembeli</h3>
                        <p class="text-body-md text-on-surface-variant text-sm">Cara mencari, memesan, dan melacak produk desa.</p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl border border-border-low-contrast shadow-sm hover:shadow-md transition-shadow">
                        <span class="material-symbols-outlined text-primary text-3xl mb-4 block">storefront</span>
                        <h3 class="font-bold text-on-surface mb-2">Panduan Penjual</h3>
                        <p class="text-body-md text-on-surface-variant text-sm">Kelola profil UMKM dan katalog produk.</p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl border border-border-low-contrast shadow-sm hover:shadow-md transition-shadow">
                        <span class="material-symbols-outlined text-primary text-3xl mb-4 block">verified_user</span>
                        <h3 class="font-bold text-on-surface mb-2">Keamanan Transaksi</h3>
                        <p class="text-body-md text-on-surface-variant text-sm">Informasi transaksi langsung dengan WhatsApp penjual.</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl border border-border-low-contrast shadow-sm hover:shadow-md transition-shadow">
                        <span class="material-symbols-outlined text-primary text-3xl mb-4 block">help</span>
                        <h3 class="font-bold text-on-surface mb-2">Pertanyaan Umum (FAQ)</h3>
                        <p class="text-body-md text-on-surface-variant text-sm">Cari jawaban cepat untuk kendala Anda.</p>
                    </div>
                </div>

                <div class="mt-8 bg-soft-beige p-6 rounded-xl border border-primary-100 flex items-center gap-4">
                    <span class="material-symbols-outlined text-primary text-4xl shrink-0">support_agent</span>
                    <div>
                        <h3 class="font-bold text-primary">Masih butuh bantuan?</h3>
                        <p class="text-on-surface-variant text-sm">Tim kami siap membantu setiap hari kerja (08:00 - 17:00 WIB).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
