<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Admin - {{ setting('nama_desa', 'Desa Mandiri') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#0d631b",
                        "on-surface": "#1b1c1c",
                        "on-surface-variant": "#40493d",
                        "surface-dim": "#dbdad9",
                        "soft-beige": "#F3F2F1",
                        "border-low-contrast": "#E5E7EB",
                        "error": "#ba1a1a",
                    },
                    "fontFamily": {
                        "headline-lg": ["Plus Jakarta Sans"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}]
                    },
                    "spacing": {
                        "stack-lg": "32px",
                        "stack-sm": "8px",
                        "stack-md": "16px",
                        "unit": "4px"
                    }
                }
            }
        }
    </script>
    <style>
        .shadow-ambient {
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.04);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-[#FAF8F3] min-h-screen flex items-center justify-center p-4 antialiased text-on-surface">
    <div class="w-full max-w-[420px]">
        
        <!-- Header -->
        <div class="text-center mb-stack-lg">
            <a href="{{ url('/') }}">
                <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">{{ setting('nama_desa', 'Desa Mandiri') }}</h1>
            </a>
            <p class="font-label-md text-label-md text-on-surface-variant mt-unit">Portal Admin</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-xl shadow-ambient border border-border-low-contrast p-8 w-full">
            <form method="POST" action="{{ url('/login') }}" class="space-y-stack-md" id="loginForm">
                @csrf
                
                <!-- Honeypot Field -->
                <div style="display:none;">
                    <label for="username_website">Leave this field blank</label>
                    <input type="text" name="username_website" id="username_website" value="" autocomplete="off">
                </div>
                
                <!-- Email/Username Field -->
                <div>
                    <label class="block font-label-md text-label-md text-on-surface mb-unit" for="username">Email</label>
                    <div class="relative">
                        <input name="email" value="{{ old('email') }}" required class="w-full bg-soft-beige border-none rounded-lg py-3 px-4 font-body-md text-body-md text-on-surface placeholder:text-surface-dim focus:ring-2 focus:ring-primary focus:outline-none transition-shadow" id="username" placeholder="Masukkan email Anda" type="email"/>
                        @error('email')
                            <p class="text-error font-label-sm text-label-sm mt-unit">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label class="block font-label-md text-label-md text-on-surface mb-unit" for="password">Password</label>
                    <div class="relative">
                        <input name="password" required class="w-full bg-soft-beige border-none rounded-lg py-3 pl-4 pr-12 font-body-md text-body-md text-on-surface placeholder:text-surface-dim focus:ring-2 focus:ring-primary focus:outline-none transition-shadow" id="password" placeholder="Masukkan password" type="password"/>
                        <button class="absolute inset-y-0 right-0 px-4 flex items-center text-on-surface-variant hover:text-primary transition-colors" onclick="togglePassword()" type="button">
                            <span class="material-symbols-outlined text-[20px]" id="eyeIcon">visibility</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-error font-label-sm text-label-sm mt-unit">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-stack-sm">
                    <button class="w-full bg-[#1F4D2C] hover:bg-primary text-white font-label-md text-label-md py-3 px-6 rounded-full transition-all duration-200 active:scale-98 shadow-sm" type="submit">
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>
