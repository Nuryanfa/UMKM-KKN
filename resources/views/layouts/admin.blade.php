<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'Admin Panel - Desa Mandiri')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#e9e2d2",
                        "on-error": "#ffffff",
                        "on-surface-variant": "#40493d",
                        "on-tertiary": "#ffffff",
                        "on-primary": "#ffffff",
                        "outline-variant": "#bfcaba",
                        "surface-container-high": "#e9e8e7",
                        "surface-cream": "#FFFDF7",
                        "border-low-contrast": "#E5E7EB",
                        "tertiary-fixed": "#ffe088",
                        "on-primary-container": "#cbffc2",
                        "on-error-container": "#93000a",
                        "surface-container-low": "#f5f3f2",
                        "on-primary-fixed": "#002204",
                        "tertiary-container": "#cca72f",
                        "success": "#00703C",
                        "surface-dim": "#dbdad9",
                        "inverse-primary": "#88d982",
                        "background": "#fbf9f8",
                        "on-tertiary-container": "#4e3d00",
                        "tertiary-fixed-dim": "#e9c349",
                        "surface-variant": "#e4e2e1",
                        "primary-fixed": "#a3f69c",
                        "surface-container-highest": "#e4e2e1",
                        "surface-container": "#efeded",
                        "primary-fixed-dim": "#88d982",
                        "primary": "#0d631b",
                        "surface": "#fbf9f8",
                        "primary-container": "#2e7d32",
                        "error": "#ba1a1a",
                        "surface-tint": "#1b6d24",
                        "on-tertiary-fixed": "#241a00",
                        "on-background": "#1b1c1c",
                        "on-secondary": "#ffffff",
                        "soft-beige": "#F3F2F1",
                        "secondary-fixed-dim": "#ccc6b7",
                        "inverse-surface": "#303030",
                        "tertiary": "#735c00",
                        "white": "#FFFFFF",
                        "secondary": "#625e52",
                        "on-secondary-container": "#686458",
                        "outline": "#707a6c",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed-variant": "#574500",
                        "on-surface": "#1b1c1c",
                        "on-secondary-fixed-variant": "#4a473b",
                        "secondary-fixed": "#e9e2d2",
                        "on-primary-fixed-variant": "#005312",
                        "inverse-on-surface": "#f2f0f0",
                        "surface-container-lowest": "#ffffff",
                        "surface-bright": "#fbf9f8",
                        "on-secondary-fixed": "#1e1c12"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1280px",
                        "margin-desktop": "40px",
                        "gutter": "24px",
                        "margin-mobile": "16px",
                        "unit": "4px",
                        "stack-md": "16px",
                        "stack-sm": "8px",
                        "stack-lg": "32px",
                        "section-gap": "80px"
                    },
                    "fontFamily": {
                        "label-sm": ["Inter"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "title-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "title-lg": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "700"}]
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js for interactive UI components -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .fill-icon {
            font-variation-settings: 'FILL' 1;
        }
        .shadow-level-1 {
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.04);
        }
        .shadow-level-2 {
            box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.08);
        }
        /* Mobile sidebar slide-in */
        @media (max-width: 767px) {
            #admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }
            #admin-sidebar.open {
                transform: translateX(0);
            }
            #sidebar-overlay {
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease-in-out;
            }
            #sidebar-overlay.open {
                opacity: 1;
                pointer-events: auto;
            }
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md antialiased relative">
    
    <!-- Sidebar Overlay (mobile only) -->
    <div id="sidebar-overlay" class="md:hidden fixed inset-0 bg-black/50 z-40"></div>

    <!-- SideNavBar -->
    <aside id="admin-sidebar" class="h-screen w-64 fixed left-0 top-0 border-r border-border-low-contrast dark:border-outline-variant shadow-sm dark:shadow-none flex flex-col py-6 px-4 bg-white dark:bg-inverse-surface z-50 overflow-y-auto">
        <div class="mb-8 px-4 flex flex-col items-center">
            <!-- Close button (mobile only) -->
            <button id="sidebar-close-btn" class="md:hidden absolute top-4 right-4 p-1 rounded-lg text-secondary hover:bg-soft-beige transition-colors" aria-label="Tutup menu">
                <span class="material-symbols-outlined">close</span>
            </button>
            <h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary text-center">{{ setting('nama_desa', 'Desa Mandiri') }}</h1>
            <p class="font-label-md text-label-md text-secondary mt-1">Admin Panel</p>
        </div>
        
        <nav class="flex-1 space-y-1">
            <!-- Dashboard -->
            <a class="flex items-center px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'text-primary dark:text-inverse-primary font-bold border-l-4 border-primary dark:border-inverse-primary bg-surface-container-low dark:bg-inverse-on-surface rounded-r-lg group scale-98 transition-transform duration-200' : 'text-secondary dark:text-on-secondary-fixed-variant hover:bg-soft-beige dark:hover:bg-secondary-container transition-colors rounded-lg border-l-4 border-transparent hover:border-border-low-contrast' }}" href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined mr-3">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            
            <!-- Kelola Pesanan -->
            <a class="flex items-center px-4 py-3 {{ request()->routeIs('admin.orders.*') ? 'text-primary dark:text-inverse-primary font-bold border-l-4 border-primary dark:border-inverse-primary bg-surface-container-low dark:bg-inverse-on-surface rounded-r-lg group scale-98 transition-transform duration-200' : 'text-secondary dark:text-on-secondary-fixed-variant hover:bg-soft-beige dark:hover:bg-secondary-container transition-colors rounded-lg border-l-4 border-transparent hover:border-border-low-contrast' }}" href="{{ route('admin.orders.index') }}">
                <span class="material-symbols-outlined mr-3">orders</span>
                <span class="font-label-md text-label-md">Kelola Pesanan</span>
            </a>
            
            <!-- Kelola Produk -->
            <a class="flex items-center px-4 py-3 {{ request()->routeIs('admin.products.*') ? 'text-primary dark:text-inverse-primary font-bold border-l-4 border-primary dark:border-inverse-primary bg-surface-container-low dark:bg-inverse-on-surface rounded-r-lg group scale-98 transition-transform duration-200' : 'text-secondary dark:text-on-secondary-fixed-variant hover:bg-soft-beige dark:hover:bg-secondary-container transition-colors rounded-lg border-l-4 border-transparent hover:border-border-low-contrast' }}" href="{{ route('admin.products.index') }}">
                <span class="material-symbols-outlined mr-3">inventory_2</span>
                <span class="font-label-md text-label-md">Kelola Produk</span>
            </a>
            
            <!-- Kelola Kategori -->
            <a class="flex items-center px-4 py-3 {{ request()->routeIs('admin.categories.*') ? 'text-primary dark:text-inverse-primary font-bold border-l-4 border-primary dark:border-inverse-primary bg-surface-container-low dark:bg-inverse-on-surface rounded-r-lg group scale-98 transition-transform duration-200' : 'text-secondary dark:text-on-secondary-fixed-variant hover:bg-soft-beige dark:hover:bg-secondary-container transition-colors rounded-lg border-l-4 border-transparent hover:border-border-low-contrast' }}" href="{{ route('admin.categories.index') }}">
                <span class="material-symbols-outlined mr-3">category</span>
                <span class="font-label-md text-label-md">Kelola Kategori</span>
            </a>
            
            <!-- Kelola Banner -->
            <a class="flex items-center px-4 py-3 {{ request()->routeIs('admin.banners.*') ? 'text-primary dark:text-inverse-primary font-bold border-l-4 border-primary dark:border-inverse-primary bg-surface-container-low dark:bg-inverse-on-surface rounded-r-lg group scale-98 transition-transform duration-200' : 'text-secondary dark:text-on-secondary-fixed-variant hover:bg-soft-beige dark:hover:bg-secondary-container transition-colors rounded-lg border-l-4 border-transparent hover:border-border-low-contrast' }}" href="{{ route('admin.banners.index') }}">
                <span class="material-symbols-outlined mr-3">collections</span>
                <span class="font-label-md text-label-md">Kelola Banner</span>
            </a>
            
            <!-- Kelola UMKM -->
            <a class="flex items-center px-4 py-3 {{ request()->routeIs('admin.umkms.*') ? 'text-primary dark:text-inverse-primary font-bold border-l-4 border-primary dark:border-inverse-primary bg-surface-container-low dark:bg-inverse-on-surface rounded-r-lg group scale-98 transition-transform duration-200' : 'text-secondary dark:text-on-secondary-fixed-variant hover:bg-soft-beige dark:hover:bg-secondary-container transition-colors rounded-lg border-l-4 border-transparent hover:border-border-low-contrast' }}" href="{{ route('admin.umkms.index') }}">
                <span class="material-symbols-outlined mr-3">storefront</span>
                <span class="font-label-md text-label-md">Kelola UMKM</span>
            </a>
            
            <!-- Kelola User -->
            <a class="flex items-center px-4 py-3 {{ request()->routeIs('admin.users.*') ? 'text-primary dark:text-inverse-primary font-bold border-l-4 border-primary dark:border-inverse-primary bg-surface-container-low dark:bg-inverse-on-surface rounded-r-lg group scale-98 transition-transform duration-200' : 'text-secondary dark:text-on-secondary-fixed-variant hover:bg-soft-beige dark:hover:bg-secondary-container transition-colors rounded-lg border-l-4 border-transparent hover:border-border-low-contrast' }}" href="{{ route('admin.users.index') }}">
                <span class="material-symbols-outlined mr-3">person</span>
                <span class="font-label-md text-label-md">Kelola User</span>
            </a>
            
            <!-- Pengaturan -->
            <a class="flex items-center px-4 py-3 {{ request()->routeIs('admin.settings.*') ? 'text-primary dark:text-inverse-primary font-bold border-l-4 border-primary dark:border-inverse-primary bg-surface-container-low dark:bg-inverse-on-surface rounded-r-lg group scale-98 transition-transform duration-200' : 'text-secondary dark:text-on-secondary-fixed-variant hover:bg-soft-beige dark:hover:bg-secondary-container transition-colors rounded-lg border-l-4 border-transparent hover:border-border-low-contrast' }}" href="{{ route('admin.settings.index') }}">
                <span class="material-symbols-outlined mr-3">settings</span>
                <span class="font-label-md text-label-md">Pengaturan</span>
            </a>
        </nav>
        
        <div class="mt-auto pt-6 border-t border-border-low-contrast">
            <!-- Kembali ke Website -->
            <a class="flex items-center px-4 py-2 mb-4 text-primary hover:bg-soft-beige transition-colors rounded-lg border border-primary/20 hover:border-primary/50" href="{{ route('home') }}" target="_blank">
                <span class="material-symbols-outlined mr-3 text-lg">public</span>
                <span class="font-label-md text-label-md">Kunjungi Website</span>
            </a>
            <div class="flex items-center px-4 mb-4">
                <div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center mr-3 overflow-hidden text-primary">
                    <span class="material-symbols-outlined font-bold">person</span>
                </div>
                <div>
                    <p class="font-label-md text-label-md text-on-surface">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="font-label-sm text-label-sm text-secondary">Admin</p>
                </div>
            </div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="flex items-center px-4 py-2 text-error hover:bg-error-container transition-colors rounded-lg cursor-pointer" onclick="event.preventDefault(); this.closest('form').submit();">
                    <span class="material-symbols-outlined mr-3">logout</span>
                    <span class="font-label-md text-label-md">Logout</span>
                </a>
            </form>
        </div>
    </aside>

    <!-- Main Content Area Wrapper -->
    <div class="md:ml-64 flex flex-col min-h-screen">
        
        <!-- TopAppBar -->
        <header class="fixed top-0 right-0 left-0 md:left-64 h-16 bg-surface-bright dark:bg-surface-dim border-b border-border-low-contrast dark:border-outline-variant flex justify-between items-center px-4 md:px-8 z-30">
            <div class="flex items-center gap-3">
                <!-- Mobile Hamburger -->
                <button id="admin-hamburger-btn" class="md:hidden p-2 -ml-1 rounded-lg text-secondary hover:bg-soft-beige transition-colors" aria-label="Menu">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="flex flex-col">
                    <div class="flex items-center text-secondary font-label-sm text-label-sm mb-1">
                        <span class="">Admin</span>
                        <span class="material-symbols-outlined text-[14px] mx-1">chevron_right</span>
                        <span class="text-primary font-semibold">@yield('page_title', 'Dashboard')</span>
                    </div>
                    <h2 class="font-title-lg text-title-lg text-on-surface hidden sm:block">@yield('header_title', 'Ringkasan Dashboard')</h2>
                </div>
            </div>
            
            <div class="flex items-center space-x-4 md:space-x-6 text-primary dark:text-inverse-primary">
                <a href="{{ url('/') }}" target="_blank" class="hover:text-primary dark:hover:text-inverse-primary transition-colors opacity-80 hover:opacity-100 flex items-center" title="Lihat Website">
                    <span class="material-symbols-outlined mr-1">language</span>
                    <span class="font-label-sm text-label-sm hidden sm:inline">Lihat Web</span>
                </a>
                <button class="hover:text-primary dark:hover:text-inverse-primary transition-colors opacity-80 hover:opacity-100 relative">
                    <span class="material-symbols-outlined">notifications</span>
                    <!-- <span class="absolute top-0 right-0 w-2 h-2 bg-error rounded-full"></span> -->
                </button>
                <div class="w-8 h-8 rounded-full bg-secondary-container overflow-hidden border border-border-low-contrast flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined">person</span>
                </div>
            </div>
        </header>

        <!-- Main Content Canvas -->
        <main class="flex-1 mt-16 p-4 md:p-margin-desktop bg-surface-cream">
            
            @if(session('success'))
            <div class="mb-4 bg-on-primary-container text-success p-4 rounded-lg flex items-center shadow-sm">
                <span class="material-symbols-outlined mr-2">check_circle</span>
                <span class="font-label-md text-label-md">{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-4 bg-error-container text-error p-4 rounded-lg flex items-center shadow-sm">
                <span class="material-symbols-outlined mr-2">error</span>
                <span class="font-label-md text-label-md">{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
            
        </main>
        
    </div>

    <script>
        // Admin Sidebar Mobile Toggle
        const adminSidebar = document.getElementById('admin-sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const hamburgerBtn = document.getElementById('admin-hamburger-btn');
        const closeBtn = document.getElementById('sidebar-close-btn');

        function openSidebar() {
            adminSidebar.classList.add('open');
            sidebarOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            adminSidebar.classList.remove('open');
            sidebarOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        if (hamburgerBtn) hamburgerBtn.addEventListener('click', openSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);
    </script>
</body>
</html>
