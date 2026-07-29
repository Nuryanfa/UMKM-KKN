@extends('layouts.app')

@section('content')
<div class="mb-stack-lg">
    <h1 class="font-display text-headline-lg-mobile md:text-headline-lg text-on-surface mb-unit">Checkout</h1>
    <p class="text-body-md text-on-surface-variant">Selesaikan pesanan Anda. Kami akan menghubungi Anda via WhatsApp untuk konfirmasi.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
    <!-- Form: Informasi Pemesanan -->
    <div class="lg:col-span-7 space-y-stack-md">
        <div class="bg-white rounded-xl border border-border-low-contrast shadow-[0px_4px_20px_rgba(0,0,0,0.04)] p-stack-lg">
            <h2 class="font-display text-title-lg text-on-surface mb-stack-md flex items-center gap-2 border-b border-border-low-contrast pb-stack-sm">
                <span class="material-symbols-outlined text-primary">person</span>
                Informasi Pemesanan
            </h2>
            <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST" class="space-y-stack-md">
                @csrf
                <div class="space-y-unit">
                    <label class="font-bold text-label-md text-on-surface" for="name">Nama Lengkap</label>
                    <input class="w-full bg-soft-beige border-none rounded-lg py-3 px-4 focus:ring-2 focus:ring-primary text-body-md text-on-surface placeholder:text-on-surface-variant/50" id="name" name="name" placeholder="Masukkan nama lengkap Anda" type="text" required value="{{ old('name') }}" />
                    @error('name') <span class="text-error text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div class="space-y-unit">
                    <label class="font-bold text-label-md text-on-surface" for="whatsapp">Nomor WhatsApp</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-4 rounded-l-lg border-r-0 border-none bg-surface-container-high text-on-surface-variant font-bold text-label-md">
                            +62
                        </span>
                        <input class="w-full bg-soft-beige border-none rounded-r-lg py-3 px-4 focus:ring-2 focus:ring-primary text-body-md text-on-surface placeholder:text-on-surface-variant/50" id="whatsapp" name="whatsapp" placeholder="81234567890" type="tel" required value="{{ old('whatsapp') }}" />
                    </div>
                    <p class="text-label-sm text-on-surface-variant mt-1">Pastikan nomor aktif untuk konfirmasi pesanan.</p>
                    @error('whatsapp') <span class="text-error text-label-sm">{{ $message }}</span> @enderror
                </div>
                <div class="space-y-unit">
                    <label class="font-bold text-label-md text-on-surface" for="address">Alamat Pengiriman</label>
                    <textarea class="w-full bg-soft-beige border-none rounded-lg py-3 px-4 focus:ring-2 focus:ring-primary text-body-md text-on-surface placeholder:text-on-surface-variant/50 resize-none" id="address" name="address" placeholder="Masukkan alamat lengkap pengiriman..." rows="4" required></textarea>
                    @error('address') <span class="text-error text-label-sm">{{ $message }}</span> @enderror
                </div>
            </form>
        </div>
    </div>

    <!-- Summary: Ringkasan Pesanan -->
    <div class="lg:col-span-5">
        <div class="bg-white rounded-xl border border-border-low-contrast shadow-[0px_4px_20px_rgba(0,0,0,0.04)] p-stack-lg sticky top-32">
            <h2 class="font-display text-title-lg text-on-surface mb-stack-md flex items-center gap-2 border-b border-border-low-contrast pb-stack-sm">
                <span class="material-symbols-outlined text-primary">shopping_bag</span>
                Ringkasan Pesanan
            </h2>
            
            <!-- Product List -->
            <div class="space-y-stack-md mb-stack-lg">
                @foreach($cart->items as $item)
                    <div class="flex items-start gap-4">
                        <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 border border-border-low-contrast">
                            <img alt="{{ $item->product->nama_produk }}" class="w-full h-full object-cover" src="{{ $item->product->getFotoUrl() }}" />
                        </div>
                        <div class="flex-grow">
                            <h3 class="font-bold text-label-md text-on-surface line-clamp-2">{{ $item->product->nama_produk }}</h3>
                            <p class="text-body-md text-on-surface-variant mt-1">{{ $item->product->getHargaFormatted() }}</p>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-label-sm text-on-surface-variant bg-surface-container px-2 py-1 rounded">Qty: {{ $item->quantity }}</span>
                                <span class="font-bold text-label-md text-on-surface">{{ $item->getSubtotalFormatted() }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Totals -->
            <div class="border-t border-border-low-contrast pt-stack-md space-y-2 mb-stack-lg">
                <div class="flex justify-between text-body-md text-on-surface-variant">
                    <span>Subtotal</span>
                    <span>{{ $cart->getSubtotalFormatted() }}</span>
                </div>
                <div class="flex justify-between text-body-md text-on-surface-variant">
                    <span>Estimasi Ongkir</span>
                    <span>Akan dihitung via admin</span>
                </div>
                <div class="flex justify-between font-display text-title-lg text-on-surface pt-unit mt-2">
                    <span>Total</span>
                    <span class="text-primary">{{ $cart->getSubtotalFormatted() }}</span>
                </div>
            </div>
            
            <!-- CTA -->
            <button type="submit" form="checkout-form" class="w-full bg-primary hover:bg-surface-tint text-white font-bold text-label-md py-4 px-6 rounded-lg flex items-center justify-center gap-2 transition-all active:scale-98 shadow-md hover:shadow-[0px_8px_30px_rgba(0,0,0,0.08)]">
                <span class="material-symbols-outlined">chat</span>
                Konfirmasi Pesanan via WhatsApp
            </button>
            <p class="text-label-sm text-center text-on-surface-variant mt-stack-sm flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-[16px]">info</span>
                Anda akan dialihkan ke WhatsApp untuk menyelesaikan pesanan ini dengan admin.
            </p>
        </div>
    </div>
</div>
@endsection
