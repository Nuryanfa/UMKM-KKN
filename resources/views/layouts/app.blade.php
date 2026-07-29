<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', setting('nama_website', 'Desa Mandiri'))</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        .shadow-soft { box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04); }
        .hover\:shadow-soft-hover:hover { box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08); }
        .transition-transform { transition-property: transform; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 300ms; }
        .hover\:-translate-y-1:hover { transform: translateY(-4px); }
        .hover\:scale-105:hover { transform: scale(1.05); }
        
        #main-nav { transition: all 0.3s ease-in-out; }
        
        .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-surface text-on-background font-body-md antialiased min-h-screen flex flex-col selection:bg-primary selection:text-white">
    
    <!-- Unified NavBar -->
    @php
        $isHome = request()->routeIs('home');
    @endphp
    <nav class="fixed w-full z-50 transition-all duration-300 py-6 {{ $isHome ? 'bg-transparent text-white border-b border-white/20' : 'bg-white border-b border-border-low-contrast text-secondary' }}" id="main-nav" data-transparent="{{ $isHome ? 'true' : 'false' }}">
        <div class="max-w-container-max mx-auto flex justify-between items-center h-full px-margin-mobile md:px-margin-desktop">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="nav-brand text-title-lg font-headline-lg tracking-tight transition-colors {{ $isHome ? '' : 'text-primary' }}">
                {{ setting('nama_desa', 'Desa Mandiri') }}
            </a>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center gap-8">
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('home') ? ($isHome ? 'border-b-2 border-primary pb-1 font-bold' : 'text-primary font-bold') : 'opacity-80 hover:opacity-100' }}" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('products.*') ? ($isHome ? 'border-b-2 border-primary pb-1 font-bold' : 'text-primary font-bold') : 'opacity-80 hover:opacity-100' }}" href="{{ route('products.index') }}">Katalog</a>
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('umkms.*') ? ($isHome ? 'border-b-2 border-primary pb-1 font-bold' : 'text-primary font-bold') : 'opacity-80 hover:opacity-100' }}" href="{{ route('umkms.index') }}">Direktori</a>
                <a class="nav-link font-label-md text-label-md transition-colors {{ request()->routeIs('gallery.*') ? ($isHome ? 'border-b-2 border-primary pb-1 font-bold' : 'text-primary font-bold') : 'opacity-80 hover:opacity-100' }}" href="{{ route('gallery.index') }}">Galeri</a>
            </div>

            <!-- Search & Cart -->
            <div class="flex items-center gap-4">
                <div class="hidden md:flex relative">
                    <form action="{{ route('products.index') }}" method="GET">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 {{ $isHome ? 'text-white opacity-70' : 'text-primary' }} search-icon">search</span>
                        <input name="search" value="{{ request('search') }}" class="search-input bg-white/10 backdrop-blur-sm rounded-full pl-10 pr-4 py-2 text-label-md focus:outline-none focus:ring-2 focus:ring-primary border-none {{ $isHome ? 'text-white placeholder-white/70' : 'bg-soft-beige text-secondary placeholder-secondary/70' }}" placeholder="Cari produk..." type="text"/>
                    </form>
                </div>
                <a href="{{ route('cart.index') }}" class="nav-link {{ $isHome ? 'text-white' : 'text-secondary' }} opacity-80 hover:opacity-100 transition-colors flex items-center">
                    <span class="material-symbols-outlined text-[24px]">shopping_cart</span>
                    @php
                        $cartSession = Session::get('cart', []);
                        $cartCount = count($cartSession);
                    @endphp
                    @if($cartCount > 0)
                        <span class="ml-1 bg-error text-white text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-grow {{ !request()->routeIs('home') ? 'pt-24' : '' }}">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary text-white border-t border-border-low-contrast mt-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop py-section-gap max-w-container-max mx-auto">
            <div class="col-span-1 md:col-span-1">
                <div class="text-headline-md font-headline-md text-white mb-4">{{ setting('nama_desa', 'Desa Mandiri') }}</div>
                <p class="text-body-md font-body-md text-white/80 mb-6">{{ setting('nama_website', 'Sistem Informasi UMKM Desa') }}. Memberdayakan UMKM Desa melalui teknologi.</p>
            </div>
            <div class="col-span-1">
                <h4 class="text-title-lg font-title-lg font-bold mb-4">Kontak Desa</h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-white/80 text-xl">location_on</span>
                        <span class="text-body-md font-body-md text-white/80">{{ setting('alamat_desa', 'Alamat Desa') }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-white/80 text-xl">mail</span>
                        <span class="text-body-md font-body-md text-white/80">{{ setting('kontak_email', 'admin@desa.id') }}</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-white/80 text-xl">call</span>
                        <span class="text-body-md font-body-md text-white/80">{{ setting('kontak_telepon', '081234567890') }}</span>
                    </li>
                </ul>
            </div>
            <div class="col-span-1">
                <h4 class="text-title-lg font-title-lg font-bold mb-4">Akses Cepat</h4>
                <ul class="space-y-3 flex flex-col">
                    <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit" href="{{ route('home') }}">Beranda</a>
                    <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit" href="{{ route('products.index') }}">Katalog Produk</a>
                    <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit" href="{{ route('umkms.index') }}">Direktori UMKM</a>
                    <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit" href="{{ route('gallery.index') }}">Galeri</a>
                    @auth
                        <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit mt-2" href="{{ route('admin.dashboard') }}">Admin Panel</a>
                    @else
                        <a class="text-body-md font-body-md text-white/80 hover:text-white hover:underline transition-all w-fit mt-2" href="{{ route('login') }}">Admin Login</a>
                    @endauth
                </ul>
            </div>
        </div>
        <div class="border-t border-white/20 py-6 px-margin-mobile md:px-margin-desktop">
            <div class="max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-label-sm font-label-sm text-white/60">© {{ date('Y') }} {{ setting('nama_desa', 'Desa Mandiri') }}. Membangun Ekonomi dari Desa.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        // Simple script for sticky navbar background change on scroll
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-nav');
            if (nav) {
                const isTransparent = nav.getAttribute('data-transparent') === 'true';
                const searchIcon = nav.querySelector('.search-icon');
                const searchInput = nav.querySelector('.search-input');
                const navBrand = nav.querySelector('.nav-brand');
                
                if (window.scrollY > 50) {
                    nav.classList.add('shadow-soft', 'py-4');
                    nav.classList.remove('py-6');
                    
                    if (isTransparent) {
                        nav.classList.add('bg-white', 'text-secondary', 'border-border-low-contrast');
                        nav.classList.remove('bg-transparent', 'text-white', 'border-white/20');
                        navBrand.classList.add('text-primary');
                        
                        if(searchIcon) {
                            searchIcon.classList.remove('text-white', 'opacity-70');
                            searchIcon.classList.add('text-primary');
                        }
                        if(searchInput) {
                            searchInput.classList.remove('text-white', 'placeholder-white/70', 'bg-white/10');
                            searchInput.classList.add('text-secondary', 'placeholder-secondary/70', 'bg-soft-beige');
                        }
                    }
                } else {
                    nav.classList.remove('shadow-soft', 'py-4');
                    nav.classList.add('py-6');
                    
                    if (isTransparent) {
                        nav.classList.remove('bg-white', 'text-secondary', 'border-border-low-contrast');
                        nav.classList.add('bg-transparent', 'text-white', 'border-white/20');
                        navBrand.classList.remove('text-primary');
                        
                        if(searchIcon) {
                            searchIcon.classList.remove('text-primary');
                            searchIcon.classList.add('text-white', 'opacity-70');
                        }
                        if(searchInput) {
                            searchInput.classList.remove('text-secondary', 'placeholder-secondary/70', 'bg-soft-beige');
                            searchInput.classList.add('text-white', 'placeholder-white/70', 'bg-white/10');
                        }
                    }
                }
            }
        });
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ once: true });</script>
</body>
</html>
