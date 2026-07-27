<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard') - {{ setting('nama_website', 'Desa Mandiri') }}</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="font-sans antialiased text-on-surface bg-surface-dim selection:bg-primary-container selection:text-on-primary-container">
    
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-border-low-contrast hidden md:flex md:flex-col shadow-sm z-20">
            <div class="h-16 flex items-center px-6 border-b border-border-low-contrast bg-white">
                <span class="font-display text-xl font-bold text-primary flex items-center gap-2">
                    <span class="material-symbols-outlined">storefront</span>
                    Warung Desa
                </span>
            </div>
            
            <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
                <p class="px-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Seller Portal</p>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-soft-beige hover:text-primary' }}">
                    <span class="material-symbols-outlined mr-3 text-[20px] {{ request()->routeIs('admin.dashboard') ? 'text-white' : '' }}">dashboard</span>
                    Dashboard
                </a>
                
                <a href="{{ route('admin.products.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-soft-beige hover:text-primary' }}">
                    <span class="material-symbols-outlined mr-3 text-[20px] {{ request()->routeIs('admin.products.*') ? 'text-white' : '' }}">inventory_2</span>
                    Produk Saya
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-soft-beige hover:text-primary' }}">
                    <span class="material-symbols-outlined mr-3 text-[20px] {{ request()->routeIs('admin.categories.*') ? 'text-white' : '' }}">category</span>
                    Kategori
                </a>

                <a href="{{ route('admin.umkms.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.umkms.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-soft-beige hover:text-primary' }}">
                    <span class="material-symbols-outlined mr-3 text-[20px] {{ request()->routeIs('admin.umkms.*') ? 'text-white' : '' }}">group</span>
                    Data UMKM
                </a>

                <div class="pt-6 pb-2">
                    <p class="px-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Media & Promosi</p>
                </div>
                
                <a href="{{ route('admin.banners.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.banners.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-soft-beige hover:text-primary' }}">
                    <span class="material-symbols-outlined mr-3 text-[20px] {{ request()->routeIs('admin.banners.*') ? 'text-white' : '' }}">view_carousel</span>
                    Banner Slider
                </a>
                
                <a href="{{ route('admin.galleries.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.galleries.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-soft-beige hover:text-primary' }}">
                    <span class="material-symbols-outlined mr-3 text-[20px] {{ request()->routeIs('admin.galleries.*') ? 'text-white' : '' }}">photo_library</span>
                    Galeri Desa
                </a>
                
                <div class="pt-6 pb-2">
                    <p class="px-3 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Sistem</p>
                </div>
                
                <a href="{{ route('admin.settings.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-variant hover:bg-soft-beige hover:text-primary' }}">
                    <span class="material-symbols-outlined mr-3 text-[20px] {{ request()->routeIs('admin.settings.*') ? 'text-white' : '' }}">settings</span>
                    Pengaturan
                </a>

                <a href="/" target="_blank" class="flex items-center px-3 py-2.5 text-sm font-semibold text-on-surface-variant rounded-lg transition-colors hover:bg-soft-beige hover:text-primary">
                    <span class="material-symbols-outlined mr-3 text-[20px]">open_in_new</span>
                    Lihat Website
                </a>
            </nav>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
            
            <!-- Topbar -->
            <header class="bg-white border-b border-border-low-contrast h-16 flex items-center justify-between px-4 sm:px-6 z-10 sticky top-0 shadow-sm">
                <div class="flex items-center">
                    <button type="button" class="md:hidden p-2 rounded-lg text-on-surface-variant hover:bg-soft-beige hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary mr-2">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <div class="hidden md:block">
                        <!-- Breadcrumbs or minor title could go here -->
                        <span class="text-sm font-medium text-on-surface-variant">Admin / <span class="text-primary font-bold">@yield('header', 'Dashboard')</span></span>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('contact') }}" target="_blank" class="hidden sm:flex items-center text-sm font-semibold text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined mr-1 text-[20px]">help</span> Bantuan
                    </a>
                    
                    <div class="h-6 w-px bg-border-low-contrast hidden sm:block"></div>
                    
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-soft-beige flex items-center justify-center text-primary font-bold">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <span class="text-sm font-bold text-on-surface hidden md:block">{{ auth()->user()->name ?? 'Admin' }}</span>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit" class="flex items-center text-sm font-semibold text-error hover:text-error-container hover:bg-error/10 px-3 py-2 rounded-lg transition-colors">
                            <span class="material-symbols-outlined mr-1 text-[20px]">logout</span> <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Main Scrollable Content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 relative">
                <!-- Background Pattern -->
                <div class="absolute inset-0 z-0 opacity-[0.03] pointer-events-none bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                
                <div class="relative z-10 max-w-container-max mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
