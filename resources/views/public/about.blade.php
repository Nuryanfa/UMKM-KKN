@extends('layouts.app')
@section('title', 'Tentang Kami - ' . setting('nama_website', 'Desa Mandiri'))

@section('content')
<!-- Hero Section -->
<section class="relative bg-surface-dim pt-20 pb-32 overflow-hidden border-b border-border-low-contrast">
    <div class="absolute inset-0 z-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop relative z-10 text-center">
        <h1 class="font-display text-display-lg text-primary font-bold mb-stack-md">
            Warisan Tradisi, <br />Masa Depan Mandiri
        </h1>
        <p class="text-body-lg text-on-surface-variant max-w-3xl mx-auto">
            Merajut kearifan lokal dengan semangat inovasi untuk kesejahteraan bersama.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-section-gap bg-surface" data-aos="fade-up">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-2 gap-gutter items-center">
        <div>
            <h2 class="font-display text-headline-lg text-primary font-bold mb-stack-md">Akar Kebersamaan</h2>
            <div class="text-body-md text-on-surface-variant space-y-4">
                <p>Kisah Desa Mandiri bermula dari sebuah kesadaran kolektif. Di tengah arus modernisasi yang deras, kami menyadari bahwa kekuatan terbesar kami justru terletak pada akar tradisi yang telah diwariskan turun-temurun. Semangat 'Gotong Royong' bukan sekadar slogan, melainkan denyut nadi kehidupan sehari-hari kami.</p>
                <p>Setiap anyaman bambu, setiap biji kopi yang dipetik, dan setiap helai kain yang ditenun membawa cerita tentang komunitas yang saling menopang. Kami percaya bahwa kerajinan tangan bukan sekadar komoditas, melainkan jembatan jiwa antara pencipta dan penikmatnya.</p>
                <p>Kini, kami membawa warisan tak ternilai ini ke panggung digital, memastikan bahwa kearifan lokal tetap hidup dan menghidupi, menjangkau hati yang peduli di seluruh penjuru negeri.</p>
            </div>
        </div>
        <div class="relative h-96 rounded-xl overflow-hidden shadow-lg border border-border-low-contrast">
            <img src="https://images.unsplash.com/photo-1596404768393-f12674e2a392?q=80&w=1200&auto=format&fit=crop" alt="Kegiatan Desa" class="w-full h-full object-cover">
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-soft-beige border-y border-border-low-contrast" data-aos="fade-up">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter text-center">
            <div class="p-6">
                <div class="text-4xl font-display font-bold text-primary mb-2">50+</div>
                <div class="text-label-md text-on-surface-variant uppercase tracking-wider">Artisan Aktif</div>
            </div>
            <div class="p-6 border-t md:border-t-0 md:border-l border-border-low-contrast">
                <div class="text-4xl font-display font-bold text-primary mb-2">100+</div>
                <div class="text-label-md text-on-surface-variant uppercase tracking-wider">Produk Lokal</div>
            </div>
            <div class="p-6 border-t md:border-t-0 md:border-l border-border-low-contrast">
                <div class="text-4xl font-display font-bold text-primary mb-2">100%</div>
                <div class="text-label-md text-on-surface-variant uppercase tracking-wider">Milik Warga Desa</div>
            </div>
        </div>
    </div>
</section>

<!-- Pillars Section -->
<section class="py-section-gap bg-surface" data-aos="fade-up">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop text-center mb-16">
        <h2 class="font-display text-headline-lg text-primary font-bold">Tiga Pilar Komitmen Kami</h2>
    </div>
    
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <!-- Tradisi -->
        <div class="bg-white rounded-xl p-8 shadow-sm border border-border-low-contrast hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-soft-beige text-primary rounded-full flex items-center justify-center mb-6">
                <span class="material-symbols-outlined">psychology</span>
            </div>
            <h3 class="font-display text-headline-md text-on-surface font-semibold mb-4">Tradisi</h3>
            <p class="text-body-md text-on-surface-variant">Melestarikan teknik dan kearifan lokal asli yang diwariskan oleh para pendahulu desa.</p>
        </div>
        
        <!-- Inovasi -->
        <div class="bg-white rounded-xl p-8 shadow-sm border border-border-low-contrast hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-soft-beige text-primary rounded-full flex items-center justify-center mb-6">
                <span class="material-symbols-outlined">lightbulb</span>
            </div>
            <h3 class="font-display text-headline-md text-on-surface font-semibold mb-4">Inovasi</h3>
            <p class="text-body-md text-on-surface-variant">Mengadaptasi desain dan manajemen modern untuk menjawab kebutuhan pasar masa kini.</p>
        </div>
        
        <!-- Keberlanjutan -->
        <div class="bg-white rounded-xl p-8 shadow-sm border border-border-low-contrast hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-soft-beige text-primary rounded-full flex items-center justify-center mb-6">
                <span class="material-symbols-outlined">eco</span>
            </div>
            <h3 class="font-display text-headline-md text-on-surface font-semibold mb-4">Keberlanjutan</h3>
            <p class="text-body-md text-on-surface-variant">Praktik produksi yang ramah lingkungan dan memastikan ekonomi sirkular di dalam desa.</p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-primary text-center" data-aos="fade-up">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop text-white">
        <h2 class="font-display text-headline-lg font-bold mb-stack-md">Jadilah Bagian dari Perjalanan Kami</h2>
        <p class="text-body-lg text-on-primary-container max-w-2xl mx-auto mb-stack-lg">
            Dukungan Anda tidak hanya membeli produk, tetapi memberdayakan seluruh komunitas desa.
        </p>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-white text-primary px-8 py-4 rounded-lg font-bold hover:bg-soft-beige transition-colors shadow-sm">
            Jelajahi Katalog Produk
            <span class="material-symbols-outlined">arrow_forward</span>
        </a>
    </div>
</section>
@endsection
