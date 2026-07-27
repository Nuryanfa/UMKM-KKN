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
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-primary-container selection:text-on-primary-container">
    
    {{-- === TopNavBar (Exact Stitch: sticky white, border-b, shadow-sm) === --}}
    <nav x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 w-full bg-white border-b border-border-low-contrast shadow-sm">
        <div class="flex items-center justify-between px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
            {{-- Left: Logo + Nav Links --}}
            <div class="flex items-center gap-stack-lg">
                <a class="font-display text-headline-md font-bold text-primary" href="{{ route('home') }}">
                    {{ setting('nama_desa', 'Desa Mandiri') }}
                </a>
                <div class="hidden md:flex items-center gap-stack-md ml-stack-lg">
                    <a class="text-body-md {{ request()->routeIs('products.*') ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary hover:bg-soft-beige' }} transition-colors px-3 py-2 rounded-lg" href="{{ route('products.index') }}">Katalog</a>
                    <a class="text-body-md {{ request()->routeIs('umkms.*') ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary hover:bg-soft-beige' }} transition-colors px-3 py-2 rounded-lg" href="{{ route('umkms.index') }}">Direktori</a>
                    <a class="text-body-md {{ request()->routeIs('gallery.index') ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary hover:bg-soft-beige' }} transition-colors px-3 py-2 rounded-lg" href="{{ route('gallery.index') }}">Galeri</a>
                </div>
            </div>

            {{-- Right: Auth --}}
            <div class="hidden md:flex items-center gap-stack-md">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-label-md text-primary hover:bg-soft-beige transition-colors px-4 py-2 rounded">Admin Panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-label-md text-on-surface-variant hover:text-primary transition-colors px-4 py-2">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-label-md text-on-surface-variant hover:text-primary transition-colors px-4 py-2">Masuk</a>
                    <a href="{{ route('login') }}" class="text-label-md bg-primary text-white px-6 py-2.5 rounded hover:bg-surface-tint transition-all shadow-sm active:scale-95">Daftar</a>
                @endauth
            </div>

            {{-- Mobile Menu Button --}}
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-on-surface p-2">
                <span class="material-symbols-outlined" x-show="!mobileMenuOpen">menu</span>
                <span class="material-symbols-outlined" x-show="mobileMenuOpen" style="display: none;">close</span>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenuOpen" x-transition @click.away="mobileMenuOpen = false" class="md:hidden border-t border-border-low-contrast bg-white" style="display: none;">
            <div class="px-margin-mobile py-4 space-y-2">
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-lg text-body-md {{ request()->routeIs('home') ? 'bg-soft-beige text-primary font-semibold' : 'text-on-surface hover:bg-soft-beige' }}">Beranda</a>
                <a href="{{ route('products.index') }}" class="block px-4 py-3 rounded-lg text-body-md {{ request()->routeIs('products.*') ? 'bg-soft-beige text-primary font-semibold' : 'text-on-surface hover:bg-soft-beige' }}">Katalog Produk</a>
                <a href="{{ route('umkms.index') }}" class="block px-4 py-3 rounded-lg text-body-md {{ request()->routeIs('umkms.*') ? 'bg-soft-beige text-primary font-semibold' : 'text-on-surface hover:bg-soft-beige' }}">Direktori UMKM</a>
                <a href="{{ route('gallery.index') }}" class="block px-4 py-3 rounded-lg text-body-md {{ request()->routeIs('gallery.index') ? 'bg-soft-beige text-primary font-semibold' : 'text-on-surface hover:bg-soft-beige' }}">Galeri</a>
            </div>
            <div class="px-margin-mobile py-4 border-t border-border-low-contrast">
                @auth
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="w-full text-center px-4 py-3 bg-soft-beige text-on-surface rounded-lg font-semibold">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center bg-primary text-white py-3 rounded font-semibold">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- === Footer (Exact Stitch: bg-surface-container, border-t) === --}}
    <footer class="w-full bg-surface-container border-t border-border-low-contrast mt-auto">
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-section-gap flex flex-col md:flex-row justify-between gap-gutter">
            <div class="flex flex-col gap-4 max-w-sm">
                <span class="font-display text-headline-md text-primary font-bold">{{ setting('nama_desa', 'Desa Mandiri') }}</span>
                <p class="text-body-md text-on-surface-variant">
                    &copy; {{ date('Y') }} {{ setting('nama_website', 'Sistem Informasi UMKM Desa') }}. Membangun Ekonomi dari Desa.
                </p>
                @if(setting('kontak_telepon'))
                    <p class="text-body-md text-on-surface-variant">📞 {{ setting('kontak_telepon') }}</p>
                @endif
                @if(setting('kontak_email'))
                    <p class="text-body-md text-on-surface-variant">✉️ {{ setting('kontak_email') }}</p>
                @endif
            </div>
            <nav class="flex flex-wrap gap-x-8 gap-y-4 items-start">
                <div class="flex flex-col gap-stack-sm">
                    <a class="text-body-md text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100" href="{{ route('home') }}">Beranda</a>
                    <a class="text-body-md text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100" href="{{ route('products.index') }}">Katalog Produk</a>
                </div>
                <div class="flex flex-col gap-stack-sm">
                    <a class="text-body-md text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100" href="{{ route('umkms.index') }}">Direktori UMKM</a>
                    <a class="text-body-md text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100" href="{{ route('gallery.index') }}">Galeri Desa</a>
                </div>
            </nav>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
