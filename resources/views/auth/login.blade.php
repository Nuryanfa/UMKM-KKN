<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ setting('nama_website', 'Sistem Informasi UMKM Desa') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="max-w-4xl w-full mx-4 bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row">
        
        <!-- Left Side: Image/Branding (Hidden on mobile) -->
        <div class="md:w-1/2 bg-primary-600 p-8 flex flex-col justify-between relative overflow-hidden hidden md:flex">
            <!-- Decorative circle -->
            <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full bg-primary-500 opacity-50"></div>
            <div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-primary-500 opacity-50"></div>
            
            <div class="relative z-10">
                <a href="/" class="flex items-center gap-2 text-white font-bold text-2xl mb-12">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span>UMKM Desa</span>
                </a>
                
                <h2 class="text-3xl font-bold text-white leading-tight mb-4">
                    Pusat Informasi<br>Produk Unggulan<br>Desa Kita
                </h2>
                <p class="text-primary-100 text-lg">
                    Masuk ke panel admin untuk mengelola katalog, UMKM, dan konten website.
                </p>
            </div>
            
            <div class="relative z-10 text-primary-200 text-sm">
                &copy; {{ date('Y') }} {{ setting('nama_website', 'Sistem Informasi UMKM Desa') }}.
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="md:w-1/2 p-8 md:p-12">
            <div class="mb-10 text-center md:text-left">
                <h3 class="text-2xl font-bold text-gray-900">Selamat Datang</h3>
                <p class="text-gray-500 mt-2 text-sm">Silakan masukkan email dan kata sandi Anda</p>
            </div>

            <form method="POST" action="{{ route('login.post') }}" class="space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" 
                               class="appearance-none block w-full px-3 py-2 border @error('email') border-red-300 @else border-gray-300 @enderror rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                               class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-900">
                            Ingat saya
                        </label>
                    </div>

                    <!--
                    <div class="text-sm">
                        <a href="#" class="font-medium text-primary-600 hover:text-primary-500">
                            Lupa kata sandi?
                        </a>
                    </div>
                    -->
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors">
                        Masuk
                    </button>
                </div>
            </form>
            
            <!-- Mobile Footer -->
            <div class="mt-10 md:hidden text-center text-sm text-gray-500">
                <a href="/" class="text-primary-600 hover:underline">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>

</body>
</html>
