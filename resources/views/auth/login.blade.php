<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - {{ setting('nama_website', 'Desa Mandiri') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>.material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }</style>
</head>
<body class="antialiased bg-surface-cream text-on-surface font-sans flex items-center justify-center min-h-screen">
    
    <div class="w-full max-w-md mx-4">
        {{-- Logo --}}
        <div class="text-center mb-stack-lg">
            <a href="{{ route('home') }}" class="font-display text-headline-lg text-primary font-bold">{{ setting('nama_desa', 'Desa Mandiri') }}</a>
        </div>
        
        {{-- Login Card --}}
        <div class="bg-white rounded-xl border border-border-low-contrast ambient-shadow p-stack-lg">
            <div class="mb-stack-lg">
                <h1 class="font-display text-headline-md text-on-surface mb-stack-sm">Selamat Datang</h1>
                <p class="text-body-md text-on-surface-variant">Masuk untuk mengelola portal desa.</p>
            </div>

            <form method="POST" action="{{ url('/login') }}" class="flex flex-col gap-stack-md">
                @csrf
                
                <div>
                    <label for="email" class="block text-label-md text-on-surface mb-stack-sm">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" 
                           class="w-full px-4 py-3 bg-soft-beige border-none rounded-lg text-body-md text-on-surface focus:ring-2 focus:ring-primary focus:bg-white transition-colors"
                           placeholder="admin@desa.com">
                    @error('email')
                        <p class="mt-1 text-label-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-label-md text-on-surface mb-stack-sm">Kata Sandi</label>
                    <input id="password" name="password" type="password" required 
                           class="w-full px-4 py-3 bg-soft-beige border-none rounded-lg text-body-md text-on-surface focus:ring-2 focus:ring-primary focus:bg-white transition-colors"
                           placeholder="••••••••">
                </div>

                <div class="flex items-center gap-2">
                    <input id="remember" name="remember" type="checkbox" class="w-5 h-5 rounded border-outline-variant text-primary focus:ring-primary bg-soft-beige">
                    <label for="remember" class="text-body-md text-on-surface cursor-pointer">Ingat saya</label>
                </div>

                <button type="submit" class="w-full text-label-md bg-primary text-white py-3 rounded hover:bg-surface-tint transition-all shadow-sm active:scale-95 mt-stack-sm">
                    Masuk
                </button>
            </form>
        </div>
        
        <div class="mt-stack-md text-center">
            <a href="{{ route('home') }}" class="text-body-md text-on-surface-variant hover:text-primary transition-colors">← Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>
