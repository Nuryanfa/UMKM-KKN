<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', setting('nama_website', 'UMKM Desa'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- AlpineJS untuk interaktivitas UI sederhana -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .pattern-dots {
            background-image: radial-gradient(currentColor 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col">

    <!-- Navigation (Glassmorphism) -->
    <nav x-data="{ open: false, scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20) ? true : false"
         :class="{'bg-white/80 backdrop-blur-md border-b border-gray-200/50 shadow-sm': scrolled, 'bg-white border-b border-gray-100': !scrolled}"
         class="sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 transition-all duration-300" :class="{'h-16': scrolled, 'h-20': !scrolled}">
                <!-- Logo & Desktop Menu -->
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="font-extrabold text-2xl text-primary-600 flex items-center gap-2 tracking-tight group">
                            <div class="p-2 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl text-white shadow-md group-hover:shadow-lg group-hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <span class="bg-clip-text text-transparent bg-gradient-to-r from-primary-700 to-primary-500">
                                {{ setting('nama_website', 'UMKM Desa') }}
                            </span>
                        </a>
                    </div>
                    
                    <!-- Desktop Menu -->
                    <div class="hidden md:ml-10 md:flex md:space-x-1">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'bg-primary-50 text-primary-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600 font-medium' }} px-4 py-2 rounded-lg text-sm transition-all duration-200">
                            Beranda
                        </a>
                        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'bg-primary-50 text-primary-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600 font-medium' }} px-4 py-2 rounded-lg text-sm transition-all duration-200">
                            Katalog Produk
                        </a>
                        <a href="{{ route('umkms.index') }}" class="{{ request()->routeIs('umkms.*') ? 'bg-primary-50 text-primary-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600 font-medium' }} px-4 py-2 rounded-lg text-sm transition-all duration-200">
                            Daftar Mitra
                        </a>
                        <a href="{{ route('gallery.index') }}" class="{{ request()->routeIs('gallery.*') ? 'bg-primary-50 text-primary-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600 font-medium' }} px-4 py-2 rounded-lg text-sm transition-all duration-200">
                            Galeri
                        </a>
                    </div>
                </div>

                <!-- Right Side (Auth / Login) -->
                <div class="hidden md:flex md:items-center">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent text-sm font-medium rounded-xl text-white bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 shadow hover:shadow-md transition-all duration-300">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-gray-500 hover:text-gray-900 transition-colors">
                            Login Admin
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2.5 rounded-xl text-gray-500 hover:text-primary-600 hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500 transition-colors" aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Buka menu</span>
                        <svg class="h-6 w-6" :class="{'hidden': open, 'block': !open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="h-6 w-6" :class="{'block': open, 'hidden': !open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Animated) -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden absolute top-full left-0 w-full bg-white border-b border-gray-200 shadow-xl" id="mobile-menu" style="display: none;">
            <div class="px-4 pt-2 pb-4 space-y-2">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'bg-primary-50 text-primary-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }} block px-4 py-3 rounded-xl text-base font-medium transition-colors">Beranda</a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'bg-primary-50 text-primary-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }} block px-4 py-3 rounded-xl text-base font-medium transition-colors">Katalog Produk</a>
                <a href="{{ route('umkms.index') }}" class="{{ request()->routeIs('umkms.*') ? 'bg-primary-50 text-primary-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }} block px-4 py-3 rounded-xl text-base font-medium transition-colors">Daftar Mitra UMKM</a>
                <a href="{{ route('gallery.index') }}" class="{{ request()->routeIs('gallery.*') ? 'bg-primary-50 text-primary-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }} block px-4 py-3 rounded-xl text-base font-medium transition-colors">Galeri Dokumentasi</a>
                
                <div class="pt-4 mt-2 border-t border-gray-100">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-3 border border-transparent rounded-xl shadow-sm text-base font-medium text-white bg-primary-600 hover:bg-primary-700">Dashboard Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center px-4 py-3 border border-gray-300 rounded-xl shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50">Login Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col">
        @yield('content')
    </main>

    <!-- Modern Footer -->
    <footer class="bg-dark text-white relative overflow-hidden">
        <!-- Background Decor -->
        <div class="absolute inset-0 pattern-grid opacity-10"></div>
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-primary-600 blur-3xl opacity-20"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-8 border-b border-gray-800 pb-12">
                <!-- Branding (Col 5) -->
                <div class="md:col-span-5">
                    <a href="{{ route('home') }}" class="font-extrabold text-2xl text-white flex items-center gap-2 mb-6 tracking-tight">
                        <div class="p-2 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl text-white shadow-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        {{ setting('nama_website', 'UMKM Desa') }}
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-md">
                        {{ setting('deskripsi_website', 'Sistem Informasi UMKM Desa sebagai media promosi dan pemasaran produk unggulan warga secara digital, menghubungkan potensi lokal ke kancah yang lebih luas.') }}
                    </p>
                </div>

                <!-- Quick Links (Col 3) -->
                <div class="md:col-span-3">
                    <h3 class="text-sm font-semibold tracking-wider text-gray-300 uppercase mb-6">Tautan Navigasi</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-primary-400 transition-colors inline-flex items-center"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 mr-2"></span> Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-gray-400 hover:text-primary-400 transition-colors inline-flex items-center"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 mr-2"></span> Katalog Produk</a></li>
                        <li><a href="{{ route('umkms.index') }}" class="text-gray-400 hover:text-primary-400 transition-colors inline-flex items-center"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 mr-2"></span> Daftar Mitra UMKM</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="text-gray-400 hover:text-primary-400 transition-colors inline-flex items-center"><span class="w-1.5 h-1.5 rounded-full bg-primary-500 mr-2"></span> Galeri Desa</a></li>
                    </ul>
                </div>

                <!-- Contact (Col 4) -->
                <div class="md:col-span-4">
                    <h3 class="text-sm font-semibold tracking-wider text-gray-300 uppercase mb-6">Informasi Kontak</h3>
                    <ul class="space-y-4 text-sm text-gray-400">
                        @if(setting('alamat_lengkap'))
                        <li class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center mr-3 mt-0.5">
                                <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="pt-1">{{ setting('alamat_lengkap') }}</span>
                        </li>
                        @endif
                        @if(setting('kontak_whatsapp'))
                        <li class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('kontak_whatsapp')) }}" target="_blank" class="hover:text-primary-400 transition-colors">{{ setting('kontak_whatsapp') }}</a>
                        </li>
                        @endif
                        @if(setting('kontak_email'))
                        <li class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <a href="mailto:{{ setting('kontak_email') }}" class="hover:text-primary-400 transition-colors">{{ setting('kontak_email') }}</a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-500 text-center md:text-left">
                    &copy; {{ date('Y') }} <span class="text-gray-300 font-medium">{{ setting('nama_desa', 'Desa Kita') }}</span>. Hak Cipta Dilindungi.
                </p>
                <div class="mt-4 md:mt-0 flex items-center gap-2 text-sm text-gray-500">
                    <span>Dibangun dengan bangga oleh</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-800 text-gray-300 border border-gray-700">
                        Tim KKN
                    </span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
