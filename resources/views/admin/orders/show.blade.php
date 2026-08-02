@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('header', 'Detail Pesanan')

@section('content')
<div class="mb-stack-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.orders.index') }}" class="p-2 text-on-surface-variant hover:bg-soft-beige rounded-full transition-colors flex items-center justify-center">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <div>
            <h1 class="text-title-lg font-bold text-on-surface flex items-center gap-2">
                Order #ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                
                @if($order->status === 'pending')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 ml-2">Pending</span>
                @elseif($order->status === 'processing')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 ml-2">Diproses</span>
                @elseif($order->status === 'completed')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 ml-2">Selesai</span>
                @elseif($order->status === 'cancelled')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 ml-2">Dibatalkan</span>
                @endif
            </h1>
            <p class="text-body-md text-on-surface-variant">{{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="bg-primary-container text-on-primary-container p-4 rounded-lg mb-stack-md flex items-center gap-2">
    <span class="material-symbols-outlined">check_circle</span>
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <div class="lg:col-span-2 space-y-stack-md">
        <!-- Order Items -->
        <div class="bg-white rounded-xl border border-border-low-contrast shadow-sm p-stack-lg">
            <h2 class="font-display text-title-md text-on-surface mb-stack-md border-b border-border-low-contrast pb-2">Daftar Produk</h2>
            
            <div class="space-y-4">
                @foreach($order->items as $item)
                <div class="flex items-start gap-4 pb-4 {{ !$loop->last ? 'border-b border-border-low-contrast' : '' }}">
                    @if($item->product && $item->product->foto_produk)
                    <div class="w-16 h-16 rounded-lg overflow-hidden shrink-0 border border-border-low-contrast">
                        <img alt="{{ $item->product_name }}" class="w-full h-full object-cover" src="{{ asset('storage/' . $item->product->foto_produk) }}" />
                    </div>
                    @else
                    <div class="w-16 h-16 rounded-lg bg-soft-beige flex items-center justify-center shrink-0 border border-border-low-contrast text-on-surface-variant">
                        <span class="material-symbols-outlined">image</span>
                    </div>
                    @endif
                    <div class="flex-grow">
                        <h3 class="font-bold text-body-lg text-on-surface">{{ $item->product_name }}</h3>
                        <p class="text-body-sm text-on-surface-variant">{{ $item->getPriceFormatted() }} x {{ $item->quantity }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-label-md text-on-surface">{{ $item->getSubtotalFormatted() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-stack-md pt-stack-sm border-t border-border-low-contrast flex justify-between items-center">
                <span class="text-label-lg font-bold text-on-surface-variant">Total Keseluruhan</span>
                <span class="text-title-lg font-bold text-primary">{{ $order->getSubtotalFormatted() }}</span>
            </div>
        </div>
    </div>
    
    <div class="space-y-stack-md">
        <!-- Customer Info -->
        <div class="bg-white rounded-xl border border-border-low-contrast shadow-sm p-stack-lg">
            <h2 class="font-display text-title-md text-on-surface mb-stack-md border-b border-border-low-contrast pb-2">Informasi Pemesan</h2>
            
            <div class="space-y-3">
                <div>
                    <p class="text-label-sm text-on-surface-variant">Nama Pemesan</p>
                    <p class="text-body-md font-bold text-on-surface">{{ $order->name }}</p>
                </div>
                <div>
                    <p class="text-label-sm text-on-surface-variant">WhatsApp</p>
                    <div class="flex items-center gap-2">
                        <p class="text-body-md font-bold text-on-surface">{{ $order->whatsapp }}</p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->whatsapp) }}" target="_blank" class="text-primary hover:bg-soft-beige p-1 rounded transition-colors" title="Hubungi Pemesan">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                        </a>
                    </div>
                </div>
                <div>
                    <p class="text-label-sm text-on-surface-variant">Alamat Pengiriman</p>
                    <p class="text-body-md text-on-surface whitespace-pre-wrap">{{ $order->address }}</p>
                </div>
                @if($order->notes)
                <div>
                    <p class="text-label-sm text-on-surface-variant">Catatan</p>
                    <p class="text-body-md text-on-surface whitespace-pre-wrap">{{ $order->notes }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Update Status -->
        <div class="bg-white rounded-xl border border-border-low-contrast shadow-sm p-stack-lg">
            <h2 class="font-display text-title-md text-on-surface mb-stack-md border-b border-border-low-contrast pb-2">Update Status</h2>
            
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                
                <div class="relative">
                    <select name="status" class="w-full bg-soft-beige border border-border-low-contrast rounded-lg py-2.5 pl-4 pr-10 focus:ring-2 focus:ring-primary/20 focus:border-primary focus:outline-none text-body-md text-on-surface appearance-none cursor-pointer transition-all">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses (Konfirmasi)</option>
                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai (Dikirim/Diterima)</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
                </div>
                
                <button type="submit" class="w-full bg-primary text-white py-2.5 px-4 rounded-lg font-bold text-label-md hover:bg-surface-tint transition-colors">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
