@extends('layouts.app')

@section('title', 'Keranjang Belanja - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin-desktop py-stack-lg md:py-section-gap w-full">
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

    @if(session('success'))
        <div class="bg-primary-container text-on-primary-container p-4 rounded-xl mb-stack-md flex items-center gap-2 shadow-soft">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-error-container text-on-error-container p-4 rounded-xl mb-stack-md flex items-center gap-2 shadow-soft">
            <span class="material-symbols-outlined">error</span>
            {{ session('error') }}
        </div>
    @endif

    @if(empty($cart))
        <div class="flex flex-col items-center justify-center py-20 px-4 text-center bg-white rounded-2xl border border-border-low-contrast shadow-soft">
            <span class="material-symbols-outlined text-[64px] text-outline-variant mb-4">remove_shopping_cart</span>
            <h3 class="font-headline-md text-headline-md text-on-background mb-2">Keranjang Anda masih kosong</h3>
            <p class="font-body-md text-body-md text-secondary mb-6">Mulai eksplorasi produk-produk unggulan dari {{ setting('nama_desa', 'Desa') }}.</p>
            <a href="{{ route('products.index') }}" class="bg-primary text-white px-8 py-4 rounded-full font-label-md text-label-md hover:bg-surface-tint transition-all shadow-soft hover:shadow-soft-hover">Mulai Belanja</a>
        </div>
    @else
        <div class="flex flex-col lg:flex-row gap-gutter">
            <!-- Cart Items (Left Column) -->
            <div class="w-full lg:w-2/3">
                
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
                            @foreach($cart as $key => $item)
                            <tr class="border-b border-border-low-contrast group hover:bg-surface-container-low transition-colors">
                                <td class="py-6 px-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 bg-surface-dim border border-border-low-contrast">
                                            <img class="w-full h-full object-cover" alt="{{ $item['name'] }}" src="{{ asset('storage/' . $item['image']) }}"/>
                                        </div>
                                        <div>
                                            <a href="{{ route('products.show', $item['slug'] ?? '') }}" class="font-title-lg text-title-lg text-on-surface mb-1 hover:text-primary transition-colors">{{ $item['name'] }}</a>
                                            <p class="font-label-sm text-label-sm text-secondary">Toko: {{ $item['umkm_name'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-6 px-6 font-body-md text-body-md text-right text-on-surface">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </td>
                                <td class="py-6 px-6">
                                    <div class="flex items-center justify-center">
                                        <form action="{{ route('cart.update') }}" method="POST" class="inline-flex items-center bg-soft-beige rounded-full border border-border-low-contrast p-1">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                            <button type="button" onclick="this.form.quantity.value = Math.max(1, parseInt(this.form.quantity.value) - 1); this.form.submit()" class="w-8 h-8 flex items-center justify-center text-secondary hover:text-primary transition-colors rounded-full hover:bg-white"><span class="material-symbols-outlined text-sm">remove</span></button>
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" onchange="this.form.submit()" class="w-8 text-center font-label-md text-label-md text-on-surface bg-transparent border-none p-0 focus:ring-0">
                                            <button type="button" onclick="this.form.quantity.value = parseInt(this.form.quantity.value) + 1; this.form.submit()" class="w-8 h-8 flex items-center justify-center text-secondary hover:text-primary transition-colors rounded-full hover:bg-white"><span class="material-symbols-outlined text-sm">add</span></button>
                                        </form>
                                    </div>
                                </td>
                                <td class="py-6 px-6 font-title-lg text-title-lg text-primary text-right whitespace-nowrap">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </td>
                                <td class="py-6 px-6 text-center">
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                        <button type="submit" aria-label="Hapus item" class="text-secondary hover:text-error transition-colors p-2 rounded-full hover:bg-error-container">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card Stack View -->
                <div class="md:hidden space-y-4">
                    @foreach($cart as $key => $item)
                    <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-4">
                        <div class="flex gap-4 mb-4">
                            <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 bg-surface-dim border border-border-low-contrast">
                                <img class="w-full h-full object-cover" alt="{{ $item['name'] }}" src="{{ asset('storage/' . $item['image']) }}"/>
                            </div>
                            <div class="flex-grow">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <a href="{{ route('products.show', $item['slug'] ?? '') }}" class="font-title-lg text-title-lg text-on-surface mb-1 leading-tight hover:text-primary">{{ $item['name'] }}</a>
                                        <p class="font-label-sm text-label-sm text-secondary">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                    </div>
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                        <button type="submit" aria-label="Hapus item" class="text-secondary hover:text-error transition-colors p-1 rounded-full hover:bg-error-container">
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center border-t border-border-low-contrast pt-4">
                            <form action="{{ route('cart.update') }}" method="POST" class="inline-flex items-center bg-soft-beige rounded-full border border-border-low-contrast p-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                <button type="button" onclick="this.form.quantity.value = Math.max(1, parseInt(this.form.quantity.value) - 1); this.form.submit()" class="w-8 h-8 flex items-center justify-center text-secondary hover:text-primary transition-colors rounded-full hover:bg-white"><span class="material-symbols-outlined text-sm">remove</span></button>
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" onchange="this.form.submit()" class="w-8 text-center font-label-md text-label-md text-on-surface bg-transparent border-none p-0 focus:ring-0">
                                <button type="button" onclick="this.form.quantity.value = parseInt(this.form.quantity.value) + 1; this.form.submit()" class="w-8 h-8 flex items-center justify-center text-secondary hover:text-primary transition-colors rounded-full hover:bg-white"><span class="material-symbols-outlined text-sm">add</span></button>
                            </form>
                            <span class="font-title-lg text-title-lg text-primary">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary (Right Column) -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-2xl border border-border-low-contrast shadow-soft p-6 lg:sticky lg:top-24">
                    <h2 class="font-headline-md text-headline-md text-on-surface mb-6 border-b border-border-low-contrast pb-4">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-4 mb-6 font-body-md text-body-md">
                        <div class="flex justify-between text-secondary">
                            <span>Subtotal ({{ count($cart) }} Barang)</span>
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
                    
                    <a href="{{ route('cart.checkout') }}" class="w-full bg-primary text-white py-4 px-6 rounded-full font-label-md text-label-md hover:bg-surface-tint transition-all shadow-soft flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">send</span>
                        Checkout via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
