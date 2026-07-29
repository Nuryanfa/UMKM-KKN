@extends('layouts.app')

@section('title', 'Biji Vanili Organik - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg md:py-section-gap">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="mb-stack-lg">
        <ol class="flex items-center space-x-2 font-label-md text-label-md text-on-surface-variant">
            <li><a class="hover:text-primary" href="{{ route('home') }}">Beranda</a></li>
            <li><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
            <li><a class="hover:text-primary" href="{{ route('products.index') }}">Produk</a></li>
            <li><span class="material-symbols-outlined text-[16px]">chevron_right</span></li>
            <li aria-current="page" class="text-primary font-bold">Biji Vanili Organik</li>
        </ol>
    </nav>

    <!-- Product Section (Two-column) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter mb-section-gap">
        <!-- Left Column: Images -->
        <div class="lg:col-span-7 flex flex-col gap-stack-sm">
            <div class="w-full bg-white rounded-2xl shadow-ambient-1 border border-border-low-contrast overflow-hidden aspect-[4/3] relative">
                <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDOegWNGoCJCIDHN4aBwMAzBYCqC5nLj5TG3wPh6D6hh3WpLApjTb2bpFUcCywWSH3VYMihqU7fZTJUEdWmpFwV9B8dVEeqngkFmPjFhvQwvhaoAbNhWANDCIDdHhruj_pyU77yVNPrYSasnZSJF74AI8y5FTmu3jGKeBZUJyAEctT2TfLdx8EajeodAq0L2zf09y0Q6fyxASr84ePSJEQ3AHJ5V7fCQUjjWojS7yB3bLUmcTvGCW2h')"></div>
            </div>
            
            <!-- Thumbnails -->
            <div class="grid grid-cols-3 gap-stack-sm">
                <div class="bg-white rounded-xl shadow-ambient-1 border border-border-low-contrast overflow-hidden aspect-square cursor-pointer hover:shadow-ambient-2 transition-shadow">
                    <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDOegWNGoCJCIDHN4aBwMAzBYCqC5nLj5TG3wPh6D6hh3WpLApjTb2bpFUcCywWSH3VYMihqU7fZTJUEdWmpFwV9B8dVEeqngkFmPjFhvQwvhaoAbNhWANDCIDdHhruj_pyU77yVNPrYSasnZSJF74AI8y5FTmu3jGKeBZUJyAEctT2TfLdx8EajeodAq0L2zf09y0Q6fyxASr84ePSJEQ3AHJ5V7fCQUjjWojS7yB3bLUmcTvGCW2h')"></div>
                </div>
                <div class="bg-white rounded-xl shadow-ambient-1 border border-border-low-contrast overflow-hidden aspect-square cursor-pointer hover:shadow-ambient-2 transition-shadow opacity-60">
                    <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDOegWNGoCJCIDHN4aBwMAzBYCqC5nLj5TG3wPh6D6hh3WpLApjTb2bpFUcCywWSH3VYMihqU7fZTJUEdWmpFwV9B8dVEeqngkFmPjFhvQwvhaoAbNhWANDCIDdHhruj_pyU77yVNPrYSasnZSJF74AI8y5FTmu3jGKeBZUJyAEctT2TfLdx8EajeodAq0L2zf09y0Q6fyxASr84ePSJEQ3AHJ5V7fCQUjjWojS7yB3bLUmcTvGCW2h')"></div>
                </div>
                <div class="bg-white rounded-xl shadow-ambient-1 border border-border-low-contrast overflow-hidden aspect-square cursor-pointer hover:shadow-ambient-2 transition-shadow opacity-60 flex items-center justify-center bg-soft-beige">
                    <span class="material-symbols-outlined text-primary text-3xl">add_photo_alternate</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Details -->
        <div class="lg:col-span-5 flex flex-col pt-stack-sm lg:pt-0">
            <div class="mb-stack-md">
                <span class="inline-block px-3 py-1 bg-primary/10 text-primary font-label-sm text-label-sm rounded-full mb-stack-sm">Hasil Bumi</span>
                <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-stack-sm">Biji Vanili Organik Super (50g)</h1>
                <p class="font-display-lg text-display-lg text-primary">Rp 300.000</p>
            </div>
            
            <div class="flex items-center gap-2 mb-stack-lg">
                <span class="w-3 h-3 rounded-full bg-success"></span>
                <span class="font-label-md text-label-md text-on-surface-variant">Tersedia</span>
            </div>
            
            <div class="mb-stack-lg pb-stack-lg border-b border-border-low-contrast">
                <p class="font-body-md text-body-md text-on-surface-variant line-clamp-5 mb-2">
                    Biji vanili organik kualitas super hasil panen petani lokal Desa Sindang. Dibudidayakan tanpa bahan kimia sintetis, dikeringkan perlahan di bawah sinar matahari untuk menghasilkan aroma yang kaya, manis, dan tahan lama. Sangat cocok untuk kebutuhan baking premium, pembuatan ekstrak vanili, maupun kreasi kuliner lainnya yang membutuhkan profil rasa vanili yang otentik.
                </p>
                <a class="font-label-md text-label-md text-primary underline hover:text-primary-container" href="#">Baca Selengkapnya</a>
            </div>
            
            <div class="flex items-center gap-stack-md mb-stack-lg bg-soft-beige p-stack-md rounded-xl border border-border-low-contrast">
                <div class="w-12 h-12 rounded-full bg-surface-variant flex-shrink-0 overflow-hidden">
                    <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDw5hoNi-XD73PEGiIuV5W2YCFrur-qB9_o1n5m-1azVrxhFnJHlq_Jxs2WXJbINzQzTHSbWP7vYPn0P02lYoBzxJnMbnI4YTZe0wKjVe4f5wZen89dyIKyahblQOwvJtInLIN20nIa7PrP4LBt9SRarCK2kt6Hw-nEgiLB-WVKJMq9pO6b6stUiPCMR7S9ksQBhkIcuUicx8Sj0v_qt5fsYy4e6_2QJgJ3YhWfq5Z_ZpK2uTkzB9l">
                </div>
                <div>
                    <p class="font-title-lg text-title-lg text-primary">Kebun Rempah Nusantara</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">location_on</span> Desa Sindang
                    </p>
                </div>
            </div>
            
            <div class="flex flex-col gap-stack-sm mt-auto">
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="1">
                    <button type="submit" class="w-full py-4 rounded-xl font-label-md text-label-md text-white bg-primary hover:bg-primary-container transition-colors shadow-ambient-1 hover:shadow-ambient-2 flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        Tambah ke Keranjang
                    </button>
                </form>
                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20Biji%20Vanili%20Organik%20Super" target="_blank" class="w-full py-4 rounded-xl font-label-md text-label-md text-primary bg-transparent border border-primary hover:bg-soft-beige transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">chat</span>
                    Tanya via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <!-- Similar Products Section -->
    <section class="mt-section-gap pt-stack-lg border-t border-border-low-contrast">
        <h2 class="font-headline-md text-headline-md text-primary mb-stack-lg">Produk Serupa dari Desa</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
            @php
                $similarProducts = [
                    ['name' => 'Keranjang Bambu Anyam', 'cat' => 'Kerajinan', 'price' => 'Rp 85.000', 'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAkvXLOUl6Ex9COEeZ8vx-tkZ6TppSp-Qjk7LtQ6yLywH3CtVNWZso0M1jZyl4ZyZhs1N4xCmWLXA7NQGQhUSwsDoi7W3pHc7SNyc-GRQax_zK1qwh6coGfX7FXGK57DcdWp57jFZQjuNdKyfioKpezuWmK-Qp04PYh00ag-Ltrx_hoo-kc5d5yzFqtrS9A-dJyp024fwqU0I9LPeUfY1A1g9_J7jtwmsElgEcZls_w9r_IXHhq7L5z'],
                    ['name' => 'Kain Tenun Ikat Tradisional', 'cat' => 'Tekstil', 'price' => 'Rp 350.000', 'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuANdzQwf_O64D65SB5S2zXdD0ljbkWljyyuRiPEUmetsxC49sYgiRLZajCwTFXFFy88FB3Tt-5qELXRL2ytpQ-FQCqsPZhWO858F19aOzP7B6740xDrwKQua64dlkcw5-NOVzOvM7LzMdmuGO9kSvahZ0wda3rttu7xGqd_UBKOdHR8SDihzNEFaUKQpRRwrJgmhmgIEQP4vyqS7gtdq0zYjYl77_ncyYqtXnS5YMW6q_f81rvh_9rO'],
                    ['name' => 'Madu Hutan Asli Liar', 'cat' => 'Makanan', 'price' => 'Rp 120.000', 'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDZToZFwvl2y4nbBnW07DN1jnzmyYT4Q7pxtxumnbbsLRcZ69_-Y-8YnwMyZjQ7iJ_yJuzWUpO8K6_yXkPXjgh-UbuS-T-iMpFTo9EjF68iih0XMzqX-ZGS3c7WELUcnIbaMNo0RawvQ_r9mtxmL7Im_QW40eON9E8Ny3T8eqZnNf124dPg44UA-d_hzCJQcQQQ9PxEgC0t4GM1NWJXOR9v9W6WnXbbShz1RRq2vhTd2rjiyMR0cm-e'],
                    ['name' => 'Biji Kopi Arabika Premium', 'cat' => 'Hasil Bumi', 'price' => 'Rp 90.000', 'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD-iyL1C4gLiU9uw3pWYl286OJvdFlu-8IJmv9f0vMDuKZU-bwoWj-1VMNY3fXP-P3U98j8a2SU1uRc-v06WhFwXEQyusBEY4bUoitw_00NfQSxU1v_anh_TIeq9SR5C_4N64mIggezVeQYA031cWiWs6z5AnoY-GiBl6G8Xy2Y65DDs5E_MgBA4MuSTQvLm4kXPQDc_71nRJNsoxu3_WKvfHPbalpdSjLAZ1Vcqt0QeLzbyuuW7Nz2'],
                ];
            @endphp
            
            @foreach($similarProducts as $idx => $prod)
            <a href="{{ route('products.show', $idx+1) }}" class="bg-white rounded-card shadow-ambient-1 border border-border-low-contrast overflow-hidden hover:shadow-ambient-2 transition-all hover:-translate-y-1 flex flex-col group">
                <div class="aspect-square relative bg-surface-container-low overflow-hidden">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $prod['img'] }}">
                </div>
                <div class="p-stack-md flex flex-col flex-grow bg-white">
                    <span class="font-label-sm text-label-sm text-on-surface-variant mb-1">{{ $prod['cat'] }}</span>
                    <h3 class="font-title-lg text-title-lg text-primary mb-2 line-clamp-2 group-hover:text-primary">{{ $prod['name'] }}</h3>
                    <p class="font-label-md text-label-md text-primary mt-auto">{{ $prod['price'] }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
</div>
@endsection
