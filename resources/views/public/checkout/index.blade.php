@extends('layouts.app')

@section('title', 'Checkout - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="max-w-3xl mx-auto w-full px-margin-mobile md:px-margin-desktop pt-8 pb-section-gap flex flex-col gap-stack-lg">
    <div class="text-center space-y-stack-sm">
        <h1 class="font-headline-lg text-headline-lg text-on-background">Checkout Pesanan</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi data di bawah ini untuk melanjutkan pesanan Anda.</p>
    </div>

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

    <form action="{{ route('cart.process') }}" method="POST" class="flex flex-col gap-stack-lg" id="checkout-form">
        @csrf
        
        <!-- Data Pembeli Section -->
        <section class="bg-white rounded-xl border border-border-low-contrast shadow-soft p-6 md:p-8 space-y-stack-md">
            <h2 class="font-title-lg text-title-lg text-on-background pb-4 border-b border-border-low-contrast">Data Pembeli</h2>
            
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="name">Nama Lengkap <span class="text-error">*</span></label>
                    <input class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="name" name="name" placeholder="Masukkan nama lengkap" type="text" required>
                </div>
                
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="phone">Nomor WhatsApp <span class="text-error">*</span></label>
                    <div class="flex rounded-lg overflow-hidden bg-soft-beige focus-within:ring-2 focus-within:ring-primary">
                        <span class="flex items-center justify-center px-4 bg-surface-container-high border-r border-border-low-contrast text-on-surface-variant font-body-md text-body-md">+62</span>
                        <input class="w-full bg-transparent border-none px-4 py-3 font-body-md text-body-md text-on-background focus:ring-0" id="phone" name="phone" placeholder="81234567890" type="tel" required>
                    </div>
                    <p class="font-label-sm text-label-sm text-error mt-1 hidden" id="phone-error">Nomor WhatsApp wajib diisi.</p>
                </div>
                
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="address">Alamat Pengiriman <span class="text-error">*</span></label>
                    <textarea class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="address" name="address" placeholder="Detail alamat pengiriman (Jalan, RT/RW, Kecamatan, Kota)" rows="3" required></textarea>
                </div>
                
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="notes">Catatan Tambahan <span class="text-outline">(Opsional)</span></label>
                    <textarea class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="notes" name="notes" placeholder="Contoh: titip di warung depan gang" rows="2"></textarea>
                </div>
            </div>
        </section>

        <!-- Ringkasan Pesanan Section -->
        <section class="bg-white rounded-xl border border-border-low-contrast shadow-soft p-6 md:p-8 space-y-stack-md">
            <h2 class="font-title-lg text-title-lg text-on-background pb-4 border-b border-border-low-contrast">Ringkasan Pesanan</h2>
            
            <div class="space-y-4">
                @foreach($cartItems as $item)
                <div class="flex items-start gap-4 pb-4 border-b border-border-low-contrast">
                    <img class="w-20 h-20 object-cover rounded-lg bg-soft-beige" src="{{ $item['img'] }}">
                    <div class="flex-grow">
                        <h3 class="font-label-md text-label-md text-on-background">{{ $item['name'] }}</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant">Qty: {{ $item['qty'] }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-label-md text-label-md text-on-background">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="flex justify-between items-center pt-4">
                <p class="font-title-lg text-title-lg text-on-background">Total</p>
                <p class="font-headline-md text-headline-md text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="space-y-4 pt-4">
            <button type="submit" class="w-full bg-primary text-white rounded-full py-4 px-8 flex items-center justify-center gap-3 hover:bg-primary-container transition-colors duration-200 shadow-md transform hover:scale-[0.99]">
                <span class="material-symbols-outlined text-2xl">chat</span>
                <span class="font-label-md text-label-md text-lg">Lanjutkan ke WhatsApp Admin Desa</span>
            </button>
            <p class="text-center font-label-sm text-label-sm text-on-surface-variant max-w-lg mx-auto">
                Pesanan kamu akan diteruskan ke WhatsApp Admin Desa untuk dikoordinasikan ke UMKM terkait dan konfirmasi pembayaran.
            </p>
        </section>
    </form>
</div>
@endsection
