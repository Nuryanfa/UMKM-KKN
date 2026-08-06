@extends('layouts.app')

@section('title', 'Checkout - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="flex-grow max-w-3xl mx-auto w-full px-margin-mobile md:px-margin-desktop py-section-gap flex flex-col gap-section-gap">
    <div class="text-center space-y-stack-sm">
        <h1 class="font-headline-lg text-headline-lg text-on-background">Checkout Pesanan</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi data di bawah ini untuk melanjutkan pesanan Anda.</p>
    </div>
    
    @if(session('error'))
    <div class="bg-error-container text-error px-4 py-3 rounded-lg flex items-start gap-2 shadow-sm">
        <span class="material-symbols-outlined shrink-0">error</span>
        <span class="font-body-md text-body-md mt-0.5">{{ session('error') }}</span>
    </div>
    @endif
    
    @if(session('success'))
    <div class="bg-success/10 text-success px-4 py-3 rounded-lg flex items-start gap-2 shadow-sm">
        <span class="material-symbols-outlined shrink-0">check_circle</span>
        <span class="font-body-md text-body-md mt-0.5">{{ session('success') }}</span>
    </div>
    @endif
    
    <form action="{{ route('cart.process') }}" method="POST" class="flex flex-col gap-stack-lg">
        @csrf
        <!-- Data Pembeli Section -->
        <section class="bg-white rounded-xl border border-border-low-contrast shadow-[0px_4px_20px_rgba(0,0,0,0.04)] p-6 md:p-8 space-y-stack-md">
            <h2 class="font-title-lg text-title-lg text-on-background pb-4 border-b border-border-low-contrast">Data Pembeli</h2>
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="nama_pembeli">Nama Lengkap</label>
                    <input name="nama_pembeli" required class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="nama_pembeli" placeholder="Masukkan nama lengkap" type="text" value="{{ old('nama_pembeli') }}"/>
                    @error('nama_pembeli')
                        <p class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="telepon">Nomor WhatsApp</label>
                    <div class="flex rounded-lg overflow-hidden bg-soft-beige focus-within:ring-2 focus-within:ring-primary">
                        <span class="flex items-center justify-center px-4 bg-surface-container-high border-r border-border-low-contrast text-on-surface-variant font-body-md text-body-md">+62</span>
                        <input name="telepon" required class="w-full bg-transparent border-none px-4 py-3 font-body-md text-body-md text-on-background focus:ring-0" id="telepon" placeholder="81234567890" type="tel" value="{{ old('telepon') }}"/>
                    </div>
                    @error('telepon')
                        <p class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p>
                    @else
                        <p class="font-label-sm text-label-sm text-on-surface-variant mt-1">Gunakan format tanpa angka 0 di depan, misal: 81234567890</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="alamat">Alamat Pengiriman</label>
                    <textarea name="alamat" required class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="alamat" placeholder="Detail alamat pengiriman (Jalan, RT/RW, Kecamatan, Kota)" rows="3">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="catatan">Catatan Tambahan <span class="text-outline text-[12px] font-normal">(Opsional)</span></label>
                    <textarea name="catatan" class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="catatan" placeholder="Contoh: titip di warung depan gang" rows="2">{{ old('catatan') }}</textarea>
                </div>
            </div>
        </section>
        
        <!-- Ringkasan Pesanan Section -->
        <section class="bg-white rounded-xl border border-border-low-contrast shadow-[0px_4px_20px_rgba(0,0,0,0.04)] p-6 md:p-8 space-y-stack-md">
            <h2 class="font-title-lg text-title-lg text-on-background pb-4 border-b border-border-low-contrast">Ringkasan Pesanan</h2>
            <div class="space-y-4">
                @foreach($cart as $id => $details)
                <div class="flex items-start gap-4 pb-4 border-b border-border-low-contrast">
                    @if(isset($details['image']) && $details['image'])
                        <img alt="{{ $details['name'] }}" class="w-20 h-20 object-cover rounded-lg bg-soft-beige" src="{{ asset('storage/' . $details['image']) }}" onerror="this.style.display='none'"/>
                    @else
                        <div class="w-20 h-20 rounded-lg bg-soft-beige flex items-center justify-center text-secondary">
                            <span class="material-symbols-outlined text-[32px]">image</span>
                        </div>
                    @endif
                    <div class="flex-grow">
                        <h3 class="font-label-md text-label-md text-on-background">{{ $details['name'] }}</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant">Qty: {{ $details['quantity'] }}</p>
                        <p class="font-label-sm text-label-sm text-primary mt-1">{{ $details['umkm_name'] }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-label-md text-label-md text-on-background">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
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
        <section class="space-y-4 pt-8">
            <button type="submit" class="w-full bg-primary text-white rounded-full py-4 px-8 flex items-center justify-center gap-3 hover:bg-primary-container transition-colors duration-200 shadow-md transform hover:scale-[0.99]">
                <span class="material-symbols-outlined text-2xl">chat</span>
                <span class="font-label-md text-label-md text-lg">Lanjutkan ke WhatsApp UMKM</span>
            </button>
            <p class="text-center font-label-sm text-label-sm text-on-surface-variant max-w-lg mx-auto">
                Pesanan kamu akan dicatat dan diteruskan ke WhatsApp penjual UMKM secara langsung.
            </p>
        </section>
    </form>
</div>
@endsection
