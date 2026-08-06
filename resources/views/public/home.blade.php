@extends('layouts.app')

@section('title', 'Beranda - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[100dvh] md:min-h-[600px] flex items-center justify-center pt-20 overflow-hidden">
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
    
    <div class="flex overflow-x-auto snap-x sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-4 py-4 scrollbar-hide">
        <!-- Kerajinan -->
        <a class="flex-shrink-0 w-[75vw] sm:w-auto snap-start group block relative isolate h-[360px] rounded-card overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100" href="{{ route('products.index', ['category' => 'kerajinan']) }}">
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
        <a class="flex-shrink-0 w-[75vw] sm:w-auto snap-start group block relative isolate h-[360px] rounded-card overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200" href="{{ route('products.index', ['category' => 'pangan']) }}">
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
        <a class="flex-shrink-0 w-[75vw] sm:w-auto snap-start group block relative isolate h-[360px] rounded-card overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300" href="{{ route('products.index', ['category' => 'tekstil']) }}">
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
        <a class="flex-shrink-0 w-[75vw] sm:w-auto snap-start group block relative isolate h-[360px] rounded-card overflow-hidden shadow-soft hover:shadow-premium transition-all duration-500 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400" href="{{ route('products.index', ['category' => 'hasil-bumi']) }}">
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

<!-- Seasonal Campaign / Produk Unggulan -->
<section class="py-section-gap bg-soft-beige relative overflow-hidden" id="produk-unggulan">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4">
            <div data-aos="fade-right">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-tertiary-fixed text-primary rounded-full mb-3 shadow-sm border border-border-low-contrast">
                    <span class="material-symbols-outlined text-[16px]">local_fire_department</span>
                    <span class="text-label-sm font-bold tracking-wide uppercase">Spesial Bulan Ini</span>
                </div>
                <h2 class="text-headline-lg font-headline-lg text-on-background">Karya Unggulan Desa</h2>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-primary hover:text-primary-dark font-label-md transition-colors" data-aos="fade-left">
                Lihat Semua
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
            </a>
        </div>

        @if(isset($featuredProducts) && $featuredProducts->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter">
            @php $delay = 0; @endphp
            @foreach($featuredProducts as $product)
            <article class="bg-white rounded-2xl overflow-hidden border border-border-low-contrast shadow-soft hover:shadow-soft-hover transform transition-all duration-300 hover:-translate-y-1 group flex flex-col" data-aos="fade-up" data-aos-delay="{{ $delay }}">
                <a href="{{ route('products.show', $product->slug) }}" class="block">
                    <div class="relative w-full aspect-square overflow-hidden bg-soft-beige img-skeleton isolate" x-data="{ loaded: false }">
                        <img 
                            alt="{{ $product->nama_produk }}" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" 
                            src="{{ $product->getFotoUrl() }}"
                            x-on:load="loaded = true"
                            x-bind:class="loaded ? 'opacity-100' : 'opacity-0'"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        @if($product->category)
                        <div class="absolute top-2 left-2 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-[10px] font-bold text-primary shadow-sm border border-border-low-contrast">
                            {{ $product->category->nama }}
                        </div>
                        @endif
                    </div>
                </a>
                <div class="p-4 flex-grow flex flex-col justify-between bg-white">
                    <div>
                        <a href="{{ route('products.show', $product->slug) }}" class="hover:text-primary transition-colors">
                            <h3 class="text-title-lg font-title-lg text-on-background line-clamp-2 mb-1 group-hover:text-primary transition-colors">{{ $product->nama_produk }}</h3>
                        </a>
                        @if($product->umkm)
                            <p class="text-label-sm text-on-surface-variant mb-1 truncate">{{ $product->umkm->nama_umkm }}</p>
                        @endif
                    </div>
                    <div class="flex items-center justify-between mt-2 gap-2">
                        <p class="text-headline-md font-headline-md text-primary">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        <button
                            onclick="quickAddToCart({{ $product->id }}, this)"
                            title="Tambah ke Keranjang"
                            class="w-9 h-9 bg-primary text-white rounded-full flex items-center justify-center hover:bg-primary-dark transition-all shadow-sm active:scale-[0.90] shrink-0">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                        </button>
                    </div>
                </div>
            </article>
            @php $delay += 50; @endphp
            @endforeach
        </div>
        @else
        <div class="text-center py-12 bg-white rounded-2xl border border-dashed border-border-low-contrast">
            <p class="text-body-md text-secondary">Belum ada produk unggulan saat ini.</p>
        </div>
        @endif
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

<script>
/**
 * Quick Add to Cart
 */
async function quickAddToCart(productId, btn) {
    const icon = btn.querySelector('.material-symbols-outlined');
    const original = icon.textContent;
    btn.disabled = true;
    icon.textContent = 'hourglass_empty';

    try {
        const response = await fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        });

        const data = await response.json();

        if (data.status === 'success') {
            icon.textContent = 'check';
            btn.classList.replace('bg-primary', 'bg-success');
            showCartToast('✓ Ditambahkan ke keranjang!');
            setTimeout(() => {
                icon.textContent = original;
                btn.classList.replace('bg-success', 'bg-primary');
                btn.disabled = false;
            }, 1800);
        } else if (data.status === 'conflict') {
            icon.textContent = original;
            btn.disabled = false;
            
            if (confirm(`Keranjang Anda berisi produk dari UMKM ${data.current_umkm}. Ingin mengosongkan keranjang dan menggantinya dengan produk dari UMKM ${data.new_umkm}?`)) {
                replaceCart(productId, 1, btn, icon, original);
            }
        } else {
            icon.textContent = original;
            btn.disabled = false;
            showCartToast((data.message || 'Gagal menambahkan.'), true);
        }
    } catch (e) {
        icon.textContent = original;
        btn.disabled = false;
        showCartToast('Koneksi bermasalah.', true);
    }
}

async function replaceCart(productId, quantity, btn, icon, original) {
    icon.textContent = 'hourglass_empty';
    btn.disabled = true;
    try {
        const response = await fetch('{{ route("cart.replace") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ product_id: productId, quantity: quantity })
        });
        const data = await response.json();
        if (data.status === 'success') {
            icon.textContent = 'check';
            btn.classList.replace('bg-primary', 'bg-success');
            showCartToast('✓ Keranjang berhasil diganti!');
            setTimeout(() => {
                icon.textContent = original;
                btn.classList.replace('bg-success', 'bg-primary');
                btn.disabled = false;
                window.location.reload(); 
            }, 1000);
        } else {
            icon.textContent = original;
            btn.disabled = false;
            showCartToast((data.message || 'Gagal mengganti.'), true);
        }
    } catch(e) {
        icon.textContent = original;
        btn.disabled = false;
        showCartToast('Koneksi bermasalah.', true);
    }
}

function showCartToast(msg, isError = false) {
    const t = document.createElement('div');
    t.textContent = msg;
    t.className = `fixed top-6 left-1/2 -translate-x-1/2 text-white text-label-md px-5 py-3 rounded-full shadow-xl z-[100] transition-all whitespace-nowrap ${isError ? 'bg-error' : 'bg-primary'}`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2500);
}
</script>
@endpush
