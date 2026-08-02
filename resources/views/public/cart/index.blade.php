@extends('layouts.app')

@section('title', 'Keranjang Belanja - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="max-w-container-max mx-auto w-full px-margin-mobile md:px-margin-desktop pt-8 pb-stack-lg md:pb-section-gap">
    <!-- Breadcrumb & Title -->
    <div class="mb-stack-lg">
        <nav aria-label="Breadcrumb" class="flex text-secondary font-label-sm text-label-sm mb-stack-sm">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-sm mx-1">chevron_right</span>
                        <span class="text-on-surface font-medium">Keranjang Belanja</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h1 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-lg md:text-headline-lg text-on-surface">
            Keranjang Belanja
        </h1>
    </div>

    <div class="flex flex-col lg:flex-row gap-gutter">
        <!-- Cart Items (Left Column) -->
        <div class="w-full lg:w-2/3">
            @php
                // Dummy cart data for frontend integration
                $cartItems = [
                    [
                        'id' => 1,
                        'name' => 'Biji Vanili Organik Super',
                        'price' => 150000,
                        'qty' => 1,
                        'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLui99q2BC1UgouNVha59g314OITWoGxcsjevL8cVr_pRSRlxushGNVeqLOsADFma5CZf91QtWN94E9i8UH4jVFuEaP4lPPwfDaHCVsaWGH_4Ov0LBbS316vB_AkuwqriT4ews1F6ONvrLIXnll72SVTgOBg3My0gHceKIx0bXvhykuCBiTGvuuMbSOBpca58FQI0Zb3AESZX2eY2Sdon4tI8SEenwJ30SGyZkyKmrjajX5-IskGDl97InY'
                    ],
                    [
                        'id' => 2,
                        'name' => 'Keranjang Anyaman Bambu',
                        'price' => 85000,
                        'qty' => 2,
                        'img' => 'https://lh3.googleusercontent.com/aida/AP1WRLtTXCgzZjZgdlYY4NtUPgx2qgfWVI8y_GvxwXLq2fKruJllEIlmcDYMJkrcM3y77_hkcntqLGzhT846ikRFHHDkGBJukk6VLVYIfLQFuLHwbn9ms0pkiEDb3K3wAk9juWIqeZjjTYJ8A_HyN_y_D8B_BgEOCoXQu42yTcTET9wmjKMX9siI9z6v8u-IOe1Xy6p6S4SQuAi24oi-_uBsyGUnVfwLiKCqJhlxy4aczPpK4oY57FXazQKuig'
                    ]
                ];
                $subtotal = 320000;
            @endphp

            <!-- Desktop Table View -->
            <div class="hidden md:block bg-white rounded-2xl border border-border-low-contrast shadow-soft overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-soft-beige border-b border-border-low-contrast">
                            <th class="py-4 px-6 font-label-md text-label-md text-on-surface-variant font-semibold">Produk</th>
                            <th class="py-4 px-6 font-label-md text-label-md text-on-surface-variant font-semibold w-32 text-right">Harga</th>
                            <th class="py-4 px-6 font-label-md text-label-md text-on-surface-variant font-semibold w-40 text-center">Jumlah</th>
                            <th class="py-4 px-6 font-label-md text-label-md text-on-surface-variant font-semibold w-32 text-right">Subtotal</th>
                            <th class="py-4 px-6 w-16"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cartItems as $item)
                        <tr class="border-b border-border-low-contrast group hover:bg-surface-container-low transition-colors">
                            <td class="py-6 px-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 bg-surface-dim">
                                        <img class="w-full h-full object-cover" src="{{ $item['img'] }}">
                                    </div>
                                    <div>
                                        <h3 class="font-title-lg text-title-lg text-on-surface mb-1">{{ $item['name'] }}</h3>
                                        <p class="font-label-sm text-label-sm text-secondary">Dari {{ setting('nama_desa', 'Desa Mandiri') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-6 px-6 font-body-md text-body-md text-right text-on-surface">
                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                            </td>
                            <td class="py-6 px-6">
                                <div class="flex items-center justify-center">
                                    <div class="inline-flex items-center bg-soft-beige rounded-full border border-border-low-contrast p-1">
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item['id'] }}">
                                            <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center text-secondary hover:text-primary transition-colors rounded-full hover:bg-white"><span class="material-symbols-outlined text-sm">remove</span></button>
                                        </form>
                                        <span class="w-8 text-center font-label-md text-label-md text-on-surface">{{ $item['qty'] }}</span>
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item['id'] }}">
                                            <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center text-secondary hover:text-primary transition-colors rounded-full hover:bg-white"><span class="material-symbols-outlined text-sm">add</span></button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                            <td class="py-6 px-6 font-title-lg text-title-lg text-primary text-right">
                                Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                            </td>
                            <td class="py-6 px-6 text-center">
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item['id'] }}">
                                    <button type="submit" aria-label="Hapus item" class="text-secondary hover:text-error transition-colors p-2 rounded-full hover:bg-error-container">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-16 px-6">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-20 h-20 bg-soft-beige rounded-full flex items-center justify-center mb-4">
                                        <span class="material-symbols-outlined text-[40px] text-on-surface-variant">shopping_cart</span>
                                    </div>
                                    <h3 class="font-display text-title-lg text-on-surface mb-2">Keranjangmu masih kosong</h3>
                                    <p class="text-body-md text-on-surface-variant mb-5 max-w-xs">Yuk dukung UMKM desa! Temukan produk lokal berkualitas yang menanti kamu.</p>
                                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-full font-semibold text-label-md hover:bg-primary-dark transition-all shadow-sm active:scale-[0.98]">
                                        <span class="material-symbols-outlined text-[18px]">storefront</span>
                                        Lihat Katalog Produk
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card Stack View -->
            <div class="md:hidden space-y-4">
                @forelse($cartItems as $item)
                <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-4">
                    <div class="flex gap-4 mb-4">
                        <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 bg-surface-dim">
                            <img class="w-full h-full object-cover" src="{{ $item['img'] }}">
                        </div>
                        <div class="flex-grow">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-title-lg text-title-lg text-on-surface mb-1 leading-tight">{{ $item['name'] }}</h3>
                                    <p class="font-label-sm text-label-sm text-secondary">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                </div>
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item['id'] }}">
                                    <button type="submit" aria-label="Hapus item" class="text-secondary hover:text-error transition-colors p-1">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center border-t border-border-low-contrast pt-4">
                        <div class="inline-flex items-center bg-soft-beige rounded-full border border-border-low-contrast p-1">
                            <form action="{{ route('cart.update') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                <button type="submit" class="w-8 h-8 flex items-center justify-center text-secondary hover:text-primary transition-colors rounded-full hover:bg-white"><span class="material-symbols-outlined text-sm">remove</span></button>
                            </form>
                            <span class="w-8 text-center font-label-md text-label-md text-on-surface">{{ $item['qty'] }}</span>
                            <form action="{{ route('cart.update') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                <button type="submit" class="w-8 h-8 flex items-center justify-center text-secondary hover:text-primary transition-colors rounded-full hover:bg-white"><span class="material-symbols-outlined text-sm">add</span></button>
                            </form>
                        </div>
                        <span class="font-title-lg text-title-lg text-primary">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-16 px-6 text-center bg-white rounded-2xl border border-dashed border-border-low-contrast">
                    <div class="w-20 h-20 bg-soft-beige rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                        <span class="material-symbols-outlined text-[40px] text-on-surface-variant">shopping_cart</span>
                    </div>
                    <h3 class="font-display text-headline-md text-on-surface mb-2">Keranjangmu Masih Kosong</h3>
                    <p class="text-body-md text-on-surface-variant mb-5 max-w-xs">
                        Yuk dukung UMKM desa! Temukan produk lokal berkualitas yang menanti kamu.
                    </p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-full font-semibold text-label-md hover:bg-primary-dark transition-all shadow-sm active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">storefront</span>
                        Lihat Katalog Produk
                    </a>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Order Summary (Right Column) -->
        <div class="w-full lg:w-1/3">
            <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 lg:sticky lg:top-24">
                <h2 class="font-headline-md text-headline-md text-on-surface mb-6 border-b border-border-low-contrast pb-4">Ringkasan Pesanan</h2>
                <div class="space-y-4 mb-6 font-body-md text-body-md">
                    <div class="flex justify-between text-secondary">
                        <span>Subtotal ({{ collect($cartItems)->sum('qty') }} Barang)</span>
                        <span class="text-on-surface">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-start gap-2 text-secondary bg-soft-beige p-3 rounded-lg">
                        <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5 text-primary">info</span>
                        <span class="font-label-sm text-label-sm">Ongkir dikonfirmasi via WhatsApp setelah proses checkout.</span>
                    </div>
                </div>
                <div class="border-t border-border-low-contrast pt-4 mb-6">
                    <div class="flex justify-between items-end">
                        <span class="font-title-lg text-title-lg text-on-surface">Total</span>
                        <span class="font-headline-md text-headline-md font-bold text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
                
                <a href="{{ route('cart.checkout') }}" class="w-full bg-primary text-white py-4 px-6 rounded-full font-label-md text-label-md hover:brightness-90 transition-all shadow-[0_4px_14px_rgba(13,99,27,0.3)] hover:shadow-[0_6px_20px_rgba(13,99,27,0.4)] flex justify-center items-center">
                    Lanjutkan ke Checkout
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
