@extends('layouts.app')

@section('title', 'Katalog Produk - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pt-8 pb-stack-lg md:pb-section-gap">
    <!-- Header & Breadcrumb -->
    <div class="mb-stack-lg" data-aos="fade-in">
        <nav aria-label="Breadcrumb" class="flex mb-stack-sm text-secondary text-label-sm font-label-sm">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a class="hover:text-primary inline-flex items-center" href="{{ route('home') }}">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-[16px] mx-1">chevron_right</span>
                        <span class="text-on-background ml-1 md:ml-2">Produk</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-primary">Semua Produk</h1>
    </div>

    <!-- Sticky Search Bar -->
    <div class="sticky top-[80px] z-40 bg-surface/95 backdrop-blur py-stack-sm mb-stack-lg border-b border-border-low-contrast -mx-margin-mobile px-margin-mobile md:mx-0 md:px-0">
        <form action="{{ route('products.index') }}" method="GET" class="relative w-full max-w-3xl mx-auto md:mx-0">
            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                <span class="material-symbols-outlined text-primary">search</span>
            </div>
            <input name="search" value="{{ request('search') }}" class="block w-full p-4 pl-12 text-body-md font-body-md text-on-background bg-white border-none rounded-full shadow-soft focus:ring-2 focus:ring-primary focus:outline-none transition-shadow" placeholder="Cari produk kerajinan, pangan, dll..." type="search"/>
        </form>
    </div>

    <!-- Layout Container -->
    <div class="flex flex-col md:flex-row gap-gutter">
        <!-- Sidebar Filters -->
        <aside class="w-full md:w-64 flex-shrink-0" data-aos="fade-right" data-aos-delay="100">
            <form action="{{ route('products.index') }}" method="GET" id="filter-form" class="bg-white p-stack-md rounded-card border border-border-low-contrast shadow-soft sticky top-40">
                <div class="flex justify-between items-center mb-stack-md border-b border-border-low-contrast pb-stack-sm">
                    <h2 class="text-title-lg font-title-lg">Filter</h2>
                    <a href="{{ route('products.index') }}" class="text-label-sm font-label-sm text-error hover:underline transition-all">Reset Filter</a>
                </div>

                <!-- Category Filter -->
                <div class="mb-stack-lg">
                    <h3 class="text-label-md font-label-md mb-stack-sm text-secondary">Kategori</h3>
                    <div class="space-y-2">
                        @php
                            $categories = [
                                'kerajinan' => 'Kerajinan',
                                'pangan' => 'Pangan',
                                'tekstil' => 'Tekstil',
                                'hasil-bumi' => 'Hasil Bumi',
                            ];
                            $selectedCategory = request('category');
                        @endphp
                        @foreach($categories as $key => $label)
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input name="category" value="{{ $key }}" onchange="document.getElementById('filter-form').submit();" {{ $selectedCategory == $key ? 'checked' : '' }} class="form-checkbox h-5 w-5 text-primary rounded border-outline focus:ring-primary focus:ring-offset-0 transition-colors cursor-pointer" type="radio"/>
                            <span class="text-body-md font-body-md text-on-background group-hover:text-primary transition-colors">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </form>
        </aside>

        <!-- Product Grid Area -->
        <div class="flex-grow flex flex-col">
            <!-- Sorting Bar -->
            <div class="flex justify-between items-center mb-stack-md" data-aos="fade-in" data-aos-delay="200">
                <p class="text-body-md font-body-md text-secondary">Menampilkan <span class="font-bold text-on-background">8</span> produk</p>
                <div class="relative">
                    <select class="appearance-none bg-white border border-border-low-contrast text-body-md font-body-md rounded-lg pl-4 pr-10 py-2 shadow-soft focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent cursor-pointer">
                        <option>Terbaru</option>
                        <option>Termurah</option>
                        <option>Termahal</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-secondary">
                        <span class="material-symbols-outlined text-[20px]">expand_more</span>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter mb-stack-lg">
                <!-- Static Dummy Products Loop for layout integration -->
                @php
                    $dummyProducts = [
                        ['name' => 'Keranjang Anyaman Bambu Premium', 'cat' => 'Kerajinan', 'price' => 'Rp 125.000', 'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLtTXCgzZjZgdlYY4NtUPgx2qgfWVI8y_GvxwXLq2fKruJllEIlmcDYMJkrcM3y77_hkcntqLGzhT846ikRFHHDkGBJukk6VLVYIfLQFuLHwbn9ms0pkiEDb3K3wAk9juWIqeZjjTYJ8A_HyN_y_D8B_BgEOCoXQu42yTcTET9wmjKMX9siI9z6v8u-IOe1Xy6p6S4SQuAi24oi-_uBsyGUnVfwLiKCqJhlxy4aczPpK4oY57FXazQKuig'],
                        ['name' => 'Madu Hutan Asli Sialang', 'cat' => 'Pangan', 'price' => 'Rp 85.000', 'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLsYkrm5_38AaY3sL0_2mxdMo7_Me9Vf1l1qmjPaqMNcj51K4qa9KPNB6T0b09xOKQtLICIHq3eF0SF4J1DHuZQ1XE-ClGOVNABEp-_fOoWUiNuGbH87w0bI_exNbAMApqqnxvdvrM5zUITWzVt1TDMDyBe1dTQtJMERa42slM9sH2RQuY1jqLlyyOHq1mdUjVcQvzd6bVG4RBNqFHD4bJEYnksWz6fh1Jquy2E5i_Mp2OS8vq67mtaBQv0'],
                        ['name' => 'Kain Batik Tulis Motif Pedesaan', 'cat' => 'Tekstil', 'price' => 'Rp 450.000', 'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLtluubqAdqDvTZ58WwfpbgAWWTv_yVsZktLRE3Ni_37YhHP3bAWpZM2xVej29ORwbm3uUbtnKQrll4FhqvHfhovvmO4oigFz0vRBzO3PtQJmTh0LrTiPfyPOj3oTbl9vEojmJRiWvVH_VrnO8MZBFlR4ZOhtAXnGgKdEjBJx45QQ_bq2hKUVHSsYusLxhxLKzeLADQg-NHXH-6rgal1RsoJMMGg7VvFHc4w6gk3FaZDwEh0Waimr6XKP8Y'],
                        ['name' => 'Biji Kopi Arabika Petani Lokal', 'cat' => 'Hasil Bumi', 'price' => 'Rp 65.000', 'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLtyMDOUC9T9XFxdifPZbqIM8cD8n8JqaVx_-n7TPk3VzAIwqLwBGUUiB-vbJRsOcqUsSyxTnSktbqQ2fcU8WosaE17CPzGJl2oJ4nrhPdHq2qKmR3VaOT6E-4_7uSgBPqb1wB_0RtQDjpc5BReiCB0B0DjlQVmJRD0_D4Orz88oDGBIRajz2NbdNWuCPXvf04ENLZb-8Eiw7u6pz0CFTu35fGETy_JM4KjMzGlzTn1G9RyK2J3etcMX6gM'],
                        ['name' => 'Patung Kayu Ukir Klasik', 'cat' => 'Kerajinan', 'price' => 'Rp 320.000', 'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLtTXCgzZjZgdlYY4NtUPgx2qgfWVI8y_GvxwXLq2fKruJllEIlmcDYMJkrcM3y77_hkcntqLGzhT846ikRFHHDkGBJukk6VLVYIfLQFuLHwbn9ms0pkiEDb3K3wAk9juWIqeZjjTYJ8A_HyN_y_D8B_BgEOCoXQu42yTcTET9wmjKMX9siI9z6v8u-IOe1Xy6p6S4SQuAi24oi-_uBsyGUnVfwLiKCqJhlxy4aczPpK4oY57FXazQKuig'],
                        ['name' => 'Gula Aren Organik Cetak', 'cat' => 'Pangan', 'price' => 'Rp 45.000', 'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLsYkrm5_38AaY3sL0_2mxdMo7_Me9Vf1l1qmjPaqMNcj51K4qa9KPNB6T0b09xOKQtLICIHq3eF0SF4J1DHuZQ1XE-ClGOVNABEp-_fOoWUiNuGbH87w0bI_exNbAMApqqnxvdvrM5zUITWzVt1TDMDyBe1dTQtJMERa42slM9sH2RQuY1jqLlyyOHq1mdUjVcQvzd6bVG4RBNqFHD4bJEYnksWz6fh1Jquy2E5i_Mp2OS8vq67mtaBQv0'],
                        ['name' => 'Tenun Ikat Tradisional', 'cat' => 'Tekstil', 'price' => 'Rp 850.000', 'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLtluubqAdqDvTZ58WwfpbgAWWTv_yVsZktLRE3Ni_37YhHP3bAWpZM2xVej29ORwbm3uUbtnKQrll4FhqvHfhovvmO4oigFz0vRBzO3PtQJmTh0LrTiPfyPOj3oTbl9vEojmJRiWvVH_VrnO8MZBFlR4ZOhtAXnGgKdEjBJx45QQ_bq2hKUVHSsYusLxhxLKzeLADQg-NHXH-6rgal1RsoJMMGg7VvFHc4w6gk3FaZDwEh0Waimr6XKP8Y'],
                        ['name' => 'Cengkeh Kering Kualitas Super', 'cat' => 'Hasil Bumi', 'price' => 'Rp 110.000', 'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLtyMDOUC9T9XFxdifPZbqIM8cD8n8JqaVx_-n7TPk3VzAIwqLwBGUUiB-vbJRsOcqUsSyxTnSktbqQ2fcU8WosaE17CPzGJl2oJ4nrhPdHq2qKmR3VaOT6E-4_7uSgBPqb1wB_0RtQDjpc5BReiCB0B0DjlQVmJRD0_D4Orz88oDGBIRajz2NbdNWuCPXvf04ENLZb-8Eiw7u6pz0CFTu35fGETy_JM4KjMzGlzTn1G9RyK2J3etcMX6gM'],
                    ];
                @endphp
                
                @foreach($dummyProducts as $idx => $prod)
                <a href="{{ route('products.show', $idx+1) }}" class="bg-white rounded-card overflow-hidden border border-border-low-contrast shadow-soft hover:shadow-soft-hover transform transition-all duration-300 hover:-translate-y-1 group flex flex-col cursor-pointer" data-aos="fade-up" data-aos-delay="{{ ($idx % 4) * 100 }}">
                    <div class="relative w-full aspect-square overflow-hidden bg-soft-beige">
                        <img alt="{{ $prod['name'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $prod['img'] }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute top-2 left-2 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-[10px] font-bold text-primary shadow-sm border border-border-low-contrast">
                            {{ $prod['cat'] }}
                        </div>
                    </div>
                    <div class="p-4 flex-grow flex flex-col justify-between bg-white">
                        <div>
                            <h3 class="text-title-lg font-title-lg text-on-background line-clamp-2 mb-1 group-hover:text-primary transition-colors">{{ $prod['name'] }}</h3>
                        </div>
                        <p class="text-headline-md font-headline-md text-primary mt-2">{{ $prod['price'] }}</p>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Pagination (Dummy) -->
            <div class="flex justify-center items-center gap-2 mt-stack-md" data-aos="fade-up">
                <button class="w-10 h-10 flex items-center justify-center rounded-xl border border-border-low-contrast text-secondary hover:bg-surface-container-low transition-colors disabled:opacity-50" disabled>
                    <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                </button>
                <button class="w-10 h-10 flex items-center justify-center rounded-full bg-primary text-white font-label-md shadow-soft">1</button>
                <button class="w-10 h-10 flex items-center justify-center rounded-xl border border-border-low-contrast text-on-background hover:bg-surface-container-low transition-colors font-label-md">2</button>
                <button class="w-10 h-10 flex items-center justify-center rounded-xl border border-border-low-contrast text-on-background hover:bg-surface-container-low transition-colors font-label-md">3</button>
                <span class="text-secondary px-1">...</span>
                <button class="w-10 h-10 flex items-center justify-center rounded-xl border border-border-low-contrast text-on-background hover:bg-surface-container-low transition-colors font-label-md">8</button>
                <button class="w-10 h-10 flex items-center justify-center rounded-xl border border-border-low-contrast text-secondary hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
