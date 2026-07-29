<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Checkout - ' . setting('nama_website', 'Desa Mandiri'))</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col antialiased">
    <!-- TopAppBar Navigation Shell Suppressed as this is a linear/transactional flow (Checkout) -->
    <header class="w-full bg-white border-b border-border-low-contrast py-stack-md flex justify-center items-center fixed top-0 z-50">
        <a class="font-display text-headline-md font-bold text-primary flex items-center gap-2" href="{{ route('home') }}">
            <span class="material-symbols-outlined">eco</span>
            {{ setting('nama_desa', 'Desa Mandiri') }}
        </a>
    </header>

    <main class="flex-grow pt-24 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
