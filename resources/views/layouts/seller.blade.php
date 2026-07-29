<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Seller Portal - Desa Mandiri')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .material-symbols-outlined.fill { font-variation-settings: 'FILL' 1; }
    </style>
</head>
<body class="bg-background text-on-background font-body-md flex min-h-screen">
    <!-- SideNavBar Component -->
    <nav class="hidden md:flex h-screen w-64 flex-col rounded-r-xl bg-surface-cream shadow-sm flex-shrink-0 relative z-10">
        <div class="p-stack-md flex flex-col items-center border-b border-border-low-contrast pb-stack-lg">
            <h1 class="font-display text-headline-md font-bold text-primary text-center mt-2">{{ setting('nama_desa', 'Desa Mandiri') }}</h1>
            <p class="text-label-sm text-secondary">Seller Portal</p>
        </div>
        <ul class="flex flex-col p-stack-md space-y-unit flex-grow">
            <li>
                <a class="flex items-center gap-3 p-3 {{ request()->routeIs('seller.dashboard') ? 'bg-primary-container text-on-primary-container font-bold' : 'text-secondary hover:bg-secondary-container hover:text-on-secondary-container' }} rounded-lg transition-transform scale-98 active:scale-95" href="{{ route('seller.dashboard') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('seller.dashboard') ? 'fill' : '' }}">dashboard</span>
                    <span class="text-label-md">Dashboard</span>
                </a>
            </li>
            <li>
                <a class="flex items-center gap-3 p-3 {{ request()->routeIs('seller.products.*') ? 'bg-primary-container text-on-primary-container font-bold' : 'text-secondary hover:bg-secondary-container hover:text-on-secondary-container' }} rounded-lg transition-all scale-98 active:scale-95" href="{{ route('seller.products.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('seller.products.*') ? 'fill' : '' }}">inventory_2</span>
                    <span class="text-label-md">Produk</span>
                </a>
            </li>
        </ul>
        <div class="p-stack-md mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 p-3 text-error hover:bg-error-container hover:text-on-error-container rounded-lg transition-all text-label-md border border-error">
                    <span class="material-symbols-outlined">logout</span>
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content Canvas -->
    <main class="flex-grow p-margin-mobile md:p-margin-desktop overflow-y-auto h-screen">
        <!-- Desktop Header -->
        <header class="hidden md:flex justify-between items-center mb-stack-lg">
            <h2 class="font-display text-headline-lg text-primary">@yield('header', 'Dashboard')</h2>
            <div class="flex items-center gap-4">
                <span class="text-body-md font-bold text-on-surface">{{ auth()->user()->name }}</span>
            </div>
        </header>
        
        <!-- Mobile Header -->
        <header class="md:hidden mb-stack-lg flex justify-between items-center">
            <h2 class="font-display text-headline-lg-mobile text-primary">@yield('header', 'Dashboard')</h2>
        </header>

        @yield('content')
    </main>
</body>
</html>
