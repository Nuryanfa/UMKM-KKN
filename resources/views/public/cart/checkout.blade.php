@extends('layouts.app')

@section('title', 'Checkout - ' . setting('nama_desa', 'Desa Mandiri'))

@section('content')
<div class="flex-grow max-w-3xl mx-auto w-full px-margin-mobile md:px-margin-desktop py-section-gap flex flex-col gap-section-gap">
    <div class="text-center space-y-stack-sm">
        <h1 class="font-headline-lg text-headline-lg text-on-background">Checkout Pesanan</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi data di bawah ini untuk melanjutkan pesanan Anda.</p>
    </div>
    
    <form action="{{ route('cart.process') }}" method="POST" class="flex flex-col gap-stack-lg">
        @csrf
        <!-- Data Pembeli Section -->
        <section class="bg-white rounded-xl border border-border-low-contrast shadow-[0px_4px_20px_rgba(0,0,0,0.04)] p-6 md:p-8 space-y-stack-md">
            <h2 class="font-title-lg text-title-lg text-on-background pb-4 border-b border-border-low-contrast">Data Pembeli</h2>
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="namaLengkap">Nama Lengkap</label>
                    <input name="namaLengkap" required class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="namaLengkap" placeholder="Masukkan nama lengkap" type="text" value="{{ old('namaLengkap') }}"/>
                    @error('namaLengkap')
                        <p class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="noWhatsapp">Nomor WhatsApp</label>
                    <div class="flex rounded-lg overflow-hidden bg-soft-beige focus-within:ring-2 focus-within:ring-primary">
                        <span class="flex items-center justify-center px-4 bg-surface-container-high border-r border-border-low-contrast text-on-surface-variant font-body-md text-body-md">+62</span>
                        <input name="noWhatsapp" required class="w-full bg-transparent border-none px-4 py-3 font-body-md text-body-md text-on-background focus:ring-0" id="noWhatsapp" placeholder="81234567890" type="tel" value="{{ old('noWhatsapp') }}"/>
                    </div>
                    @error('noWhatsapp')
                        <p class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p>
                    @else
                        <p class="font-label-sm text-label-sm text-on-surface-variant mt-1">Gunakan format tanpa angka 0 di depan, misal: 81234567890</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="alamatLengkap">Alamat Pengiriman</label>
                    <textarea name="alamatLengkap" required class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="alamatLengkap" placeholder="Detail alamat pengiriman (Jalan, RT/RW, Kecamatan, Kota)" rows="3">{{ old('alamatLengkap') }}</textarea>
                    @error('alamatLengkap')
                        <p class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="catatanTambahan">Catatan Tambahan <span class="text-outline text-[12px] font-normal">(Opsional)</span></label>
                    <textarea name="catatanTambahan" class="w-full bg-soft-beige border-none rounded-lg px-4 py-3 font-body-md text-body-md text-on-background focus:ring-2 focus:ring-primary" id="catatanTambahan" placeholder="Contoh: titip di warung depan gang" rows="2">{{ old('catatanTambahan') }}</textarea>
                </div>
            </div>
        </section>
        
        <!-- Ringkasan Pesanan Section -->
        <section class="bg-white rounded-xl border border-border-low-contrast shadow-[0px_4px_20px_rgba(0,0,0,0.04)] p-6 md:p-8 space-y-stack-md">
            <h2 class="font-title-lg text-title-lg text-on-background pb-4 border-b border-border-low-contrast">Ringkasan Pesanan</h2>
            <div class="space-y-4">
                @foreach($cart as $id => $details)
                <div class="flex items-start gap-4 pb-4 border-b border-border-low-contrast">
                    <img alt="{{ $details['name'] }}" class="w-20 h-20 object-cover rounded-lg bg-soft-beige" src="{{ asset('storage/' . $details['image']) }}" onerror="this.src='https://placehold.co/400x400?text=No+Image'"/>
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
                <span class="font-label-md text-label-md text-lg">Lanjutkan ke WhatsApp Admin Desa</span>
            </button>
            <p class="text-center font-label-sm text-label-sm text-on-surface-variant max-w-lg mx-auto">
                Pesanan kamu akan dicatat dan diteruskan ke WhatsApp Admin Desa untuk dikoordinasikan ke UMKM terkait dan konfirmasi pembayaran.
            </p>
        </section>
    </form>
</div>
@endsection
