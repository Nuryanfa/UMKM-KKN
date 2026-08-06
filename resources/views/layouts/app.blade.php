<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ─── SEO Basic ──────────────────────────────────────────── --}}
    <title>@yield('title', setting('nama_website', 'Desa Mandiri') . ' | UMKM Desa')</title>
    <meta name="description" content="@yield('description', 'Platform digital UMKM ' . setting('nama_desa', 'Desa Mandiri') . '. Temukan produk lokal berkualitas — kerajinan, kuliner, pertanian — langsung dari tangan pengrajin desa.')">
    <meta name="keywords" content="UMKM desa, produk lokal, kerajinan, {{ setting('nama_desa', 'Desa Mandiri') }}, belanja desa">
    <meta name="author" content="Karang Taruna {{ setting('nama_desa', 'Desa Mandiri') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- ─── Open Graph (Facebook, WhatsApp preview) ─────────────── --}}
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta property="og:title"       content="@yield('title', setting('nama_website', 'Desa Mandiri') . ' | UMKM Desa')">
    <meta property="og:description" content="@yield('description', 'Platform digital UMKM ' . setting('nama_desa', 'Desa Mandiri') . '. Temukan produk lokal berkualitas langsung dari pengrajin desa.')">
    <meta property="og:image"       content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:image:width"  content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name"   content="{{ setting('nama_website', 'Desa Mandiri') }}">
    <meta property="og:locale"      content="id_ID">

    {{-- ─── Twitter Card ──────────────────────────────────────── --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="@yield('title', setting('nama_website', 'Desa Mandiri') . ' | UMKM Desa')">
    <meta name="twitter:description" content="@yield('description', 'Platform digital UMKM desa. Produk lokal berkualitas dari pengrajin Indonesia.')">
    <meta name="twitter:image"       content="@yield('og_image', asset('images/og-default.jpg'))">

    {{-- ─── Schema.org JSON-LD ────────────────────────────────── --}}
    @yield('schema_org')

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        
        #main-nav { transition: all 0.3s ease-in-out; }
        #main-nav.scrolled { background-color: white; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04); padding-top: 16px; padding-bottom: 16px; border-bottom-color: #E5E7EB; }
        #main-nav.scrolled .nav-link { color: #625e52; }
        #main-nav.scrolled .nav-link.active { color: #1F4D2C; }
        #main-nav.scrolled .nav-brand { color: #1F4D2C; }
        #main-nav.scrolled .btn-login { color: #1F4D2C; border-color: #1F4D2C; }
        #main-nav.scrolled .btn-login:hover { background-color: #1F4D2C; color: white; }
        #main-nav.scrolled #mobile-menu-btn { color: #625e52; }

        /* Mobile menu slide */
        #mobile-menu { transition: transform 0.3s ease, opacity 0.3s ease; transform: translateY(-8px); opacity: 0; pointer-events: none; }
        #mobile-menu.open { transform: translateY(0); opacity: 1; pointer-events: all; }

        /* FAB bounce animation */
        @keyframes fab-bounce { 0%,100%{transform:scale(1)} 50%{transform:scale(1.08)} }
        #whatsapp-fab:hover { animation: fab-bounce .4s ease; }

        /* Global Page Loader */
        #page-loader { position: fixed; inset: 0; z-index: 9999; background: #FAF9F6; display: flex; flex-direction: column; align-items: center; justify-center: center; transition: opacity 0.5s ease, visibility 0.5s; justify-content: center; }
        #page-loader.hidden-loader { opacity: 0; visibility: hidden; pointer-events: none; }
        .loader-spinner { width: 48px; height: 48px; border: 4px solid #E5E7EB; border-bottom-color: #1F4D2C; border-radius: 50%; display: inline-block; box-sizing: border-box; animation: rotation 1s linear infinite; }
        @keyframes rotation { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Image Skeleton Loading (Alpine.js) */
        .img-skeleton { background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%); background-size: 200% 100%; animation: skeleton-loading 1.5s infinite; }
        @keyframes skeleton-loading { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

        /* Utilities */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-surface text-on-background font-body-md antialiased min-h-screen flex flex-col selection:bg-primary selection:text-white pb-20 md:pb-0 overflow-x-hidden">

    <!-- Page Loader -->
    <div id="page-loader">
        <span class="loader-spinner mb-4"></span>
        <p class="font-label-md text-primary animate-pulse">Memuat {{ setting('nama_desa', 'Desa Mandiri') }}...</p>
    </div>

    <!-- TopNavBar -->
    @php
        $isHome = request()->routeIs('home');
        $navClass = $isHome ? 'bg-transparent text-white border-white/20' : 'bg-white text-secondary border-border-low-contrast shadow-soft py-4';
        $brandClass = $isHome ? 'text-white' : 'text-primary';
    @endphp
    
    <nav class="fixed w-full z-50 transition-all duration-300 {{ $isHome ? 'py-6' : 'py-4' }} px-margin-mobile md:px-margin-desktop border-b {{ $navClass }}" id="main-nav" data-ishome="{{ $isHome ? 'true' : 'false' }}">
        <div class="max-w-container-max mx-auto flex justify-between items-center h-full">
            <a href="{{ route('home') }}" class="nav-brand text-title-lg font-headline-lg tracking-tight transition-colors {{ $brandClass }}">{{ setting('nama_desa', 'Desa Mandiri') }}</a>
            
            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-8">
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('home') ? 'border-b-2 border-primary pb-1 font-bold active ' . ($isHome ? 'text-white' : 'text-primary') : 'opacity-80 hover:opacity-100 ' . ($isHome ? 'text-white' : 'text-secondary') }}" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('products.*') ? 'border-b-2 border-primary pb-1 font-bold active ' . ($isHome ? 'text-white' : 'text-primary') : 'opacity-80 hover:opacity-100 ' . ($isHome ? 'text-white' : 'text-secondary') }}" href="{{ route('products.index') }}">Katalog</a>
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('umkms.*') ? 'border-b-2 border-primary pb-1 font-bold active ' . ($isHome ? 'text-white' : 'text-primary') : 'opacity-80 hover:opacity-100 ' . ($isHome ? 'text-white' : 'text-secondary') }}" href="{{ route('umkms.index') }}">UMKM</a>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="{{ route('cart.index') }}" class="nav-link {{ $isHome ? 'text-white' : 'text-secondary' }} opacity-80 hover:opacity-100 transition-colors flex items-center relative">
                    <span class="material-symbols-outlined text-[24px]">shopping_cart</span>
                    @php
                        $cartSession = Session::get('cart', []);
                        $cartCount = count($cartSession);
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-2 bg-error text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                    @endif
                </a>
                
                @auth
                    <a class="hidden md:inline-flex px-6 py-2 bg-primary text-white rounded-full font-label-md text-label-md hover:bg-surface-tint transition-all" href="{{ route('admin.dashboard') }}">Dashboard</a>
                @else
                    <a class="btn-login hidden md:inline-flex px-6 py-2 border {{ $isHome ? 'border-white text-white hover:bg-white hover:text-primary' : 'border-primary text-primary hover:bg-primary hover:text-white' }} rounded-full font-label-md text-label-md transition-all" href="{{ route('login') }}">Login Admin</a>
                @endauth

                {{-- Mobile Hamburger --}}
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg {{ $isHome ? 'text-white' : 'text-secondary' }} hover:bg-white/10 transition-colors" aria-label="Menu" aria-expanded="false">
                    <span class="material-symbols-outlined text-[24px]" id="hamburger-icon">menu</span>
                </button>
            </div>
        </div>

        {{-- Mobile Dropdown Menu --}}
        <div id="mobile-menu" class="md:hidden absolute top-full left-4 right-4 mt-2 bg-white/95 backdrop-blur-md rounded-2xl shadow-xl border border-border-low-contrast overflow-hidden">
            <div class="flex flex-col p-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-body-md font-medium {{ request()->routeIs('home') ? 'bg-primary/10 text-primary' : 'text-on-surface hover:bg-soft-beige' }} transition-colors">
                    <span class="material-symbols-outlined text-[20px]">home</span> Beranda
                </a>
                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-body-md font-medium {{ request()->routeIs('products.*') ? 'bg-primary/10 text-primary' : 'text-on-surface hover:bg-soft-beige' }} transition-colors">
                    <span class="material-symbols-outlined text-[20px]">storefront</span> Katalog Produk
                </a>
                <a href="{{ route('umkms.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-body-md font-medium {{ request()->routeIs('umkms.*') ? 'bg-primary/10 text-primary' : 'text-on-surface hover:bg-soft-beige' }} transition-colors">
                    <span class="material-symbols-outlined text-[20px]">groups</span> Direktori UMKM
                </a>
                <a href="{{ route('cart.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-body-md font-medium {{ request()->routeIs('cart.*') ? 'bg-primary/10 text-primary' : 'text-on-surface hover:bg-soft-beige' }} transition-colors">
                    <span class="material-symbols-outlined text-[20px]">shopping_cart</span> Keranjang
                    @if($cartCount > 0) <span class="ml-auto bg-error text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $cartCount }}</span> @endif
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl bg-primary text-white font-semibold text-body-md">
                        <span class="material-symbols-outlined text-[20px]">dashboard</span> Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl border border-primary text-primary font-semibold text-body-md hover:bg-primary hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-[20px]">login</span> Login Admin
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow {{ !$isHome ? 'pt-24' : '' }}">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative mt-20 md:mt-32">
        <!-- Layer 1: Floating Newsletter -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-4xl px-4 md:px-0 z-20">
            <div class="bg-white rounded-2xl shadow-premium p-6 md:p-10 flex flex-col md:flex-row items-center justify-between gap-4 md:gap-6" data-aos="fade-up">
                <div class="text-center md:text-left">
                    <h3 class="text-title-lg md:text-headline-md font-headline-md text-on-background mb-1 md:mb-2">Dapatkan Kabar Terbaru</h3>
                    <p class="text-label-sm md:text-body-md font-body-md text-secondary">Cerita dari desa, produk baru, dan penawaran spesial.</p>
                </div>
                <form class="flex flex-col sm:flex-row w-full md:w-auto gap-3 sm:gap-2 mt-4 md:mt-0">
                    <input class="flex-1 md:w-64 px-4 py-3 rounded-full border border-border-low-contrast focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary font-body-md text-base" placeholder="Alamat email Anda" required type="email">
                    <button class="px-6 py-3 bg-primary text-white rounded-full font-label-md text-label-md hover:bg-surface-tint transition-all whitespace-nowrap w-full sm:w-auto" type="submit">Berlangganan</button>
                </form>
            </div>
        </div>

        <!-- Layer 2: Main Footer -->
        <div class="bg-primary text-white pt-44 md:pt-32 pb-16 relative overflow-hidden border-t-4 border-tertiary-fixed">
            <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'#ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto relative z-10">
                <div class="col-span-1 md:col-span-4">
                    <div class="text-headline-md font-headline-md text-white mb-4">{{ setting('nama_desa', 'Desa Mandiri') }}</div>
                    <p class="text-body-md font-body-md text-white/80 mb-6 max-w-sm">Digital Heritage for Rural Prosperity. Memberdayakan UMKM Desa melalui teknologi dan semangat gotong royong.</p>
                </div>
                
                <div class="col-span-1 md:col-span-3">
                    <h4 class="text-title-lg font-title-lg font-bold mb-6 text-tertiary-fixed">Akses Cepat</h4>
                    <ul class="space-y-3 flex flex-col">
                        <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit" href="{{ route('home') }}">Beranda</a>
                        <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit" href="{{ route('products.index') }}">Katalog Produk</a>
                        <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit" href="{{ route('umkms.index') }}">Direktori UMKM</a>
                    </ul>
                </div>
                
                <div class="col-span-1 md:col-span-5">
                    <h4 class="text-title-lg font-title-lg font-bold mb-6 text-tertiary-fixed">Village Contact</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-tertiary-fixed text-xl mt-1">location_on</span>
                            <span class="text-body-md font-body-md text-white/80">{{ setting('alamat_desa', 'Jalan Raya Desa Rancamanyar No. 12, Kab. Bandung, Jawa Barat') }}</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-tertiary-fixed text-xl">call</span>
                            <span class="text-body-md font-body-md text-white/80">{{ setting('kontak_telepon', '+62 812 3456 7890') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Layer 3: Bottom Bar -->
        <div class="bg-surface-tint border-t border-white/10 py-4 px-margin-mobile md:px-margin-desktop">
            <div class="max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-2 text-center md:text-left">
                <p class="text-label-sm font-label-sm text-white/60">© {{ date('Y') }} {{ setting('nama_desa', 'Desa Mandiri') }}. All rights reserved.</p>
                <p class="text-label-sm font-label-sm text-white/80 flex items-center gap-1 justify-center">
                    Dibuat dengan <span class="text-error">♥</span> oleh Karang Taruna
                </p>
            </div>
        </div>
    </footer>

    {{-- ─── Floating Action Button (WhatsApp) ─────────────────── --}}
    @php $fabWa = setting('kontak_telepon', '081234567890'); @endphp
    @if($fabWa)
    <a id="whatsapp-fab"
       href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $fabWa) }}?text={{ urlencode('Halo, saya ingin bertanya tentang produk UMKM ' . setting('nama_desa', 'Desa Mandiri') . '.') }}"
       target="_blank"
       aria-label="Hubungi via WhatsApp"
       class="fixed bottom-24 md:bottom-6 right-6 z-40 flex items-center gap-2.5 bg-[#25D366] text-white pl-4 pr-5 py-3 rounded-full shadow-[0_4px_24px_rgba(37,211,102,0.45)] hover:shadow-[0_6px_32px_rgba(37,211,102,0.55)] transition-all duration-300 group">
        {{-- WhatsApp SVG icon --}}
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
        <span class="font-semibold text-label-md whitespace-nowrap">Hubungi Kami</span>
    </a>
    @endif

    {{-- ─── Mobile Bottom Navigation ────────────────────────────── --}}
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-border-low-contrast shadow-[0_-4px_20px_rgba(0,0,0,0.05)] z-50 px-4 pb-safe pt-2 flex justify-between items-center h-[72px]">
        @php
            $cartSession = Session::get('cart', []);
            $cartCount = count($cartSession);
        @endphp
        
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center w-1/4 h-full {{ request()->routeIs('home') ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }} transition-colors">
            <span class="material-symbols-outlined text-[24px] mb-1" style="{{ request()->routeIs('home') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">home</span>
            <span class="text-[10px] font-semibold">Beranda</span>
        </a>
        
        <a href="{{ route('products.index') }}" class="flex flex-col items-center justify-center w-1/4 h-full {{ request()->routeIs('products.*') ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }} transition-colors">
            <span class="material-symbols-outlined text-[24px] mb-1" style="{{ request()->routeIs('products.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">storefront</span>
            <span class="text-[10px] font-semibold">Katalog</span>
        </a>
        
        <a href="{{ route('umkms.index') }}" class="flex flex-col items-center justify-center w-1/4 h-full {{ request()->routeIs('umkms.*') ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }} transition-colors">
            <span class="material-symbols-outlined text-[24px] mb-1" style="{{ request()->routeIs('umkms.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">groups</span>
            <span class="text-[10px] font-semibold">UMKM</span>
        </a>
        
        <a href="{{ route('cart.index') }}" class="relative flex flex-col items-center justify-center w-1/4 h-full {{ request()->routeIs('cart.*') ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }} transition-colors">
            <div class="relative">
                <span class="material-symbols-outlined text-[24px] mb-1" style="{{ request()->routeIs('cart.*') ? 'font-variation-settings: \'FILL\' 1;' : '' }}">shopping_cart</span>
                @if($cartCount > 0)
                    <span class="absolute -top-1 -right-2 bg-error text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                @endif
            </div>
            <span class="text-[10px] font-semibold">Keranjang</span>
        </a>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            offset: 50,
            duration: 800,
            easing: 'ease-out-cubic',
        });

        // Sticky navbar
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-nav');
            if(!nav) return;
            const isHome = nav.getAttribute('data-ishome') === 'true';
            
            if (window.scrollY > 50) {
                if(isHome) {
                    nav.classList.add('scrolled');
                    nav.classList.remove('text-white', 'border-white/20');
                }
            } else {
                if(isHome) {
                    nav.classList.remove('scrolled');
                    nav.classList.add('text-white', 'border-white/20');
                }
            }
        });

        // ─── Mobile Menu Toggle ─────────────────────────────────────
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu    = document.getElementById('mobile-menu');
        const hamburgerIcon = document.getElementById('hamburger-icon');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                const isOpen = mobileMenu.classList.contains('open');
                mobileMenu.classList.toggle('open');
                hamburgerIcon.textContent = isOpen ? 'menu' : 'close';
                mobileMenuBtn.setAttribute('aria-expanded', String(!isOpen));
            });

            // Close when clicking outside
            document.addEventListener('click', (e) => {
                if (!mobileMenuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
                    mobileMenu.classList.remove('open');
                    hamburgerIcon.textContent = 'menu';
                    mobileMenuBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Hide loader on window load
        window.addEventListener('load', () => {
            const loader = document.getElementById('page-loader');
            if (loader) {
                loader.classList.add('hidden-loader');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
