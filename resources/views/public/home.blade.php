@extends('layouts.app')

@section('title', 'Beranda - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<!-- Hero Section -->
<section class="relative h-screen min-h-[600px] flex items-center justify-center pt-20 overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat w-full h-full" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCpq2mRrb-Aq3HxovIRENxj2Rxj9hRefcdETgKzj10YLFx43NrdQQ7-1Us_8ptGjzlaq7sME-oy1F8yKoynriY6YaMDh93iwLJ4qkLAWpWX6AjuYJOptaz30Sw_cUoWqHa38JkXynuupk2zx3EUqMOSXjglvvUNsjo3Ccr0MP7CuVHj92JRkLebWjZmgeoxhUJwM7vPVbou_fYN3TH6hr4Ytl7aSDOxoJA68q28pB0QiarnUVsNUUxy')"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
    
    <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full flex flex-col items-center">
        <h1 class="text-display-lg font-display-lg text-white max-w-[640px] mb-6 drop-shadow-lg" data-aos="fade-up" data-aos-duration="1000">
            Membangun Ekonomi dari Desa Rancamanyar
        </h1>
        <p class="text-body-lg font-body-lg text-white/90 max-w-[500px] mb-10 drop-shadow-md" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
            Marketplace UMKM Desa, Memberdayakan Komunitas Lokal dan melestarikan warisan digital untuk kemakmuran bersama.
        </p>
        <div class="flex flex-col sm:flex-row gap-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
            <x-button variant="primary" size="md" tag="a" href="{{ route('products.index') }}" class="shadow-lg hover:shadow-xl text-center">
                Belanja Sekarang
            </x-button>
            <x-button variant="ghost" size="md" tag="a" href="#cerita" class="backdrop-blur-sm text-center">
                Cerita Kami
            </x-button>
        </div>
    </div>
</section>

<!-- Trust Bar (Floating) -->
<section class="relative z-20 -mt-10 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-premium p-8 text-center flex flex-col items-center gap-4 transition-transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">verified</span>
            </div>
            <h3 class="font-headline-md text-headline-md text-on-background">Kualitas Tinggi</h3>
            <p class="font-body-md text-body-md text-secondary">Produk pilihan dari pengrajin terbaik.</p>
        </div>
        <div class="bg-white rounded-xl shadow-premium p-8 text-center flex flex-col items-center gap-4 transition-transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
            </div>
            <h3 class="font-headline-md text-headline-md text-on-background">Dukung Lokal</h3>
            <p class="font-body-md text-body-md text-secondary">Memberdayakan ekonomi masyarakat desa.</p>
        </div>
        <div class="bg-white rounded-xl shadow-premium p-8 text-center flex flex-col items-center gap-4 transition-transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
            <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
            </div>
            <h3 class="font-headline-md text-headline-md text-on-background">Langsung Sumber</h3>
            <p class="font-body-md text-body-md text-secondary">Harga terbaik tanpa perantara.</p>
        </div>
    </div>
</section>

<!-- Kategori Produk -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto" id="kategori">
    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-headline-lg font-headline-lg text-on-background mb-4">Kategori Pilihan</h2>
        <p class="text-body-md font-body-md text-secondary max-w-2xl mx-auto">Temukan beragam karya otentik dan hasil bumi berkualitas dari Desa Rancamanyar.</p>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-4">
        <!-- Kerajinan -->
        <a class="group block relative h-[360px] rounded-card overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100" href="{{ route('products.index', ['category' => 'kerajinan']) }}">
            <img alt="Kerajinan" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA13hiR8siZh5ULx2CS-Zi3wzFETgH5z5aLQDH1bVOg82vvyFx5UxHC93znKQY8g62KT7jVElTx-BNEyciW6h6bS99AVWVAmtYFLZi829JEE5_BWrROXv0in4s4eatnIuV7IWaoG3XXjkLh1lSebmWcYU-quBU1j-wxaWIXDDd4a6CQz216RHcO_fX56S3-qazzZvMWiDS-I5nSYSvf1KdxfGtSFRSuBkDpsuhgRzgQxI2TDNfpvmBC">
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                <span class="text-label-sm font-label-md text-primary">124 Produk</span>
            </div>
            <div class="absolute bottom-6 left-6 right-6">
                <h3 class="text-title-lg font-title-lg text-white font-bold mb-1">Kerajinan</h3>
                <p class="text-label-sm font-label-sm text-white/80">Karya Tangan Asli</p>
            </div>
        </a>
        
        <!-- Pangan -->
        <a class="group block relative h-[360px] rounded-card overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200" href="{{ route('products.index', ['category' => 'pangan']) }}">
            <img alt="Pangan" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYAWKXN1XKe0pYMR7wSakARqJ_WwNxzPhMZiikrNHEtp58H1V1J6j4Z3Jr4YLht_dvTMxsL_ZUquKW4nh2Nl4Cl6gEe_YxJQEIajOS1nqyKEJoZXl8eF22cy7OtstaTs4VoeRf1hWRul08skmP0dROnoUqXclTVz8w1UQ7rULa9GdBpAKxr1acL-pLG53VeT7_qR6O1R3H7rAfFLDePCvuehalvmWZcW_YJzeYRNPWYALypg3471dX">
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                <span class="text-label-sm font-label-md text-primary">86 Produk</span>
            </div>
            <div class="absolute bottom-6 left-6 right-6">
                <h3 class="text-title-lg font-title-lg text-white font-bold mb-1">Pangan</h3>
                <p class="text-label-sm font-label-sm text-white/80">Cita Rasa Desa</p>
            </div>
        </a>
        
        <!-- Tekstil -->
        <a class="group block relative h-[360px] rounded-card overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300" href="{{ route('products.index', ['category' => 'tekstil']) }}">
            <img alt="Tekstil" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSjZkLYXnEpS3AHEmGIczck_5lO8eI44KKK7ZVrTJf2N2AxGDAy_19PQzjGpluDMsvD_QweQLFbX67ulTfPgrt__JqyU13FbuvFyGOPCDEKJaebcf1wBFg_XFU9DTrMxPLJO1XuxmLJvXrsCV4Ae_hFxhymghbm0IHpSV4AFHqbZQqJafjbw5WCDlxZeV1h_Il4hz7FmMbFvtW7H4MrCBxEoX3ZNRNaD8z3rLBzv9hgZOapDqyK3GT">
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                <span class="text-label-sm font-label-md text-primary">42 Produk</span>
            </div>
            <div class="absolute bottom-6 left-6 right-6">
                <h3 class="text-title-lg font-title-lg text-white font-bold mb-1">Tekstil</h3>
                <p class="text-label-sm font-label-sm text-white/80">Tenun &amp; Batik</p>
            </div>
        </a>
        
        <!-- Hasil Bumi -->
        <a class="group block relative h-[360px] rounded-card overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400" href="{{ route('products.index', ['category' => 'hasil-bumi']) }}">
            <img alt="Hasil Bumi" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKjmf-GpyZdEApvNG8x_FZewHpr3KZT-5TCBc3lk-7t6_4-rYhe2P5VzYR6WXWssF4UtkzsZO6vkwBPrtXPI7bvp2cSZyclGak5ncTz7hIqsKIu9QQTuszORMbbOdRiudWhbYrfS5KBpEFWh3jI6PKL7W-4rANGfkGIgDTwKQ9Ov4GE3EXzrA6M6765dy_v170wxxK8GR8mFCm6raTvOAfoi-7_6Edb5INW8DcOOiB_21UTViYjAiz">
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full">
                <span class="text-label-sm font-label-md text-primary">215 Produk</span>
            </div>
            <div class="absolute bottom-6 left-6 right-6">
                <h3 class="text-title-lg font-title-lg text-white font-bold mb-1">Hasil Bumi</h3>
                <p class="text-label-sm font-label-sm text-white/80">Segar dari Kebun</p>
            </div>
        </a>
    </div>
</section>

<!-- Impact Stats Section -->
<section class="bg-primary py-20 relative overflow-hidden">
    <!-- Subtle Pattern overlay -->
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
    
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop relative z-10">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-headline-lg font-headline-lg text-white mb-4">Dampak Kami</h2>
            <p class="text-body-md font-body-md text-white/80 max-w-2xl mx-auto">Bersama membangun ekosistem digital untuk kesejahteraan warga desa.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-white/20">
            <div class="py-6 md:py-0 flex flex-col items-center justify-center" data-aos="fade-up" data-aos-delay="100">
                <div class="text-display-lg font-display-lg text-tertiary-fixed mb-2 flex items-baseline justify-center">
                    <span class="count-up" data-target="58">0</span><span class="text-headline-lg">+</span>
                </div>
                <p class="text-title-lg font-title-lg text-white">Pengrajin</p>
            </div>
            <div class="py-6 md:py-0 flex flex-col items-center justify-center" data-aos="fade-up" data-aos-delay="200">
                <div class="text-display-lg font-display-lg text-tertiary-fixed mb-2 flex items-baseline justify-center">
                    <span class="count-up" data-target="180">0</span><span class="text-headline-lg">+</span>
                </div>
                <p class="text-title-lg font-title-lg text-white">Produk Lokal</p>
            </div>
            <div class="py-6 md:py-0 flex flex-col items-center justify-center" data-aos="fade-up" data-aos-delay="300">
                <div class="text-display-lg font-display-lg text-tertiary-fixed mb-2 flex items-baseline justify-center">
                    <span class="count-up" data-target="5">0</span>
                </div>
                <p class="text-title-lg font-title-lg text-white">Desa Terhubung</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Count Up Animation Vanilla JS
    const animateCountUp = (el) => {
        const target = parseInt(el.getAttribute('data-target'));
        const duration = 2000; // 2 seconds
        const stepTime = Math.abs(Math.floor(duration / target));
        let current = 0;
        
        const timer = setInterval(() => {
            current += Math.ceil(target / 100);
            if (current >= target) {
                el.innerText = target;
                clearInterval(timer);
            } else {
                el.innerText = current;
            }
        }, stepTime > 10 ? stepTime : 10);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                if (!entry.target.classList.contains('counted')) {
                    animateCountUp(entry.target);
                    entry.target.classList.add('counted');
                }
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.count-up').forEach(el => observer.observe(el));
</script>
@endpush
