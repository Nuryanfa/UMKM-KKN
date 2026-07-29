<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', setting('nama_website', 'Desa Mandiri - Desa Rancamanyar'))</title>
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
        /* Custom styles for AOS and utilities */
        .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        
        #main-nav { transition: all 0.3s ease-in-out; }
        #main-nav.scrolled { background-color: white; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04); padding-top: 16px; padding-bottom: 16px; border-bottom-color: #E5E7EB; }
        #main-nav.scrolled .nav-link { color: #625e52; }
        #main-nav.scrolled .nav-link.active { color: #1F4D2C; }
        #main-nav.scrolled .nav-brand { color: #1F4D2C; }
        #main-nav.scrolled .btn-login { color: #1F4D2C; border-color: #1F4D2C; }
        #main-nav.scrolled .btn-login:hover { background-color: #1F4D2C; color: white; }
    </style>
</head>
<body class="bg-surface text-on-background font-body-md antialiased min-h-screen flex flex-col selection:bg-primary selection:text-white">

    <!-- TopNavBar -->
    @php
        $isHome = request()->routeIs('home');
        $navClass = $isHome ? 'bg-transparent text-white border-white/20' : 'bg-white text-secondary border-border-low-contrast shadow-soft py-4';
        $brandClass = $isHome ? 'text-white' : 'text-primary';
    @endphp
    
    <nav class="fixed w-full z-50 transition-all duration-300 {{ $isHome ? 'py-6' : 'py-4' }} px-margin-mobile md:px-margin-desktop border-b {{ $navClass }}" id="main-nav" data-ishome="{{ $isHome ? 'true' : 'false' }}">
        <div class="max-w-container-max mx-auto flex justify-between items-center h-full">
            <a href="{{ route('home') }}" class="nav-brand text-title-lg font-headline-lg tracking-tight transition-colors {{ $brandClass }}">{{ setting('nama_desa', 'Desa Mandiri') }}</a>
            
            <div class="hidden md:flex items-center gap-8">
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('home') ? 'border-b-2 border-primary pb-1 font-bold active ' . ($isHome ? 'text-white' : 'text-primary') : 'opacity-80 hover:opacity-100 ' . ($isHome ? 'text-white' : 'text-secondary') }}" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('products.*') ? 'border-b-2 border-primary pb-1 font-bold active ' . ($isHome ? 'text-white' : 'text-primary') : 'opacity-80 hover:opacity-100 ' . ($isHome ? 'text-white' : 'text-secondary') }}" href="{{ route('products.index') }}">Katalog</a>
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('umkms.*') ? 'border-b-2 border-primary pb-1 font-bold active ' . ($isHome ? 'text-white' : 'text-primary') : 'opacity-80 hover:opacity-100 ' . ($isHome ? 'text-white' : 'text-secondary') }}" href="{{ route('umkms.index') }}">UMKM</a>
            </div>
            
            <div class="flex items-center gap-4">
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
                    <a class="px-6 py-2 bg-primary text-white rounded-full font-label-md text-label-md hover:bg-surface-tint transition-all" href="{{ route('admin.dashboard') }}">Dashboard</a>
                @else
                    <a class="btn-login hidden md:inline-flex px-6 py-2 border {{ $isHome ? 'border-white text-white hover:bg-white hover:text-primary' : 'border-primary text-primary hover:bg-primary hover:text-white' }} rounded-full font-label-md text-label-md transition-all" href="{{ route('login') }}">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow {{ !$isHome ? 'pt-24' : '' }}">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative mt-32">
        <!-- Layer 1: Floating Newsletter -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-4xl px-margin-mobile md:px-0 z-20">
            <div class="bg-white rounded-2xl shadow-premium p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-6" data-aos="fade-up">
                <div class="text-center md:text-left">
                    <h3 class="text-headline-md font-headline-md text-on-background mb-2">Dapatkan Kabar Terbaru</h3>
                    <p class="text-body-md font-body-md text-secondary">Cerita dari desa, produk baru, dan penawaran spesial.</p>
                </div>
                <form class="flex w-full md:w-auto gap-2">
                    <input class="flex-1 md:w-64 px-4 py-3 rounded-full border border-border-low-contrast focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary font-body-md" placeholder="Alamat email Anda" required type="email">
                    <button class="px-6 py-3 bg-primary text-white rounded-full font-label-md text-label-md hover:bg-surface-tint transition-all whitespace-nowrap" type="submit">Berlangganan</button>
                </form>
            </div>
        </div>

        <!-- Layer 2: Main Footer -->
        <div class="bg-primary text-white pt-32 pb-16 relative overflow-hidden border-t-4 border-tertiary-fixed">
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
    </script>
    @stack('scripts')
</body>
</html>
