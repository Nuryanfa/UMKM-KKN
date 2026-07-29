@extends('layouts.admin')

@section('title', 'Kelola Pesanan - Admin Panel')
@section('page_title', 'Kelola Pesanan')
@section('header_title', 'Daftar Pesanan')

@section('content')
<!-- Header Actions -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <h3 class="font-headline-md text-headline-md text-on-background">Daftar Pesanan</h3>
    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        <!-- Status Filter (UI Placeholder) -->
        <div class="relative">
            <select class="appearance-none bg-white border border-border-low-contrast rounded-lg pl-4 pr-10 py-2.5 font-label-md text-label-md text-on-background shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all cursor-pointer w-full sm:w-48">
                <option value="semua">Semua Status</option>
                <option value="baru">Baru</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
        </div>
    </div>
</div>

<!-- Table Card -->
<x-card class="flex-1">
    <!-- Table Toolbar -->
    <div class="p-6 border-b border-border-low-contrast flex justify-between items-center bg-white">
        <div class="relative w-full max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <span class="material-symbols-outlined text-primary text-[20px]">search</span>
            </div>
            <input class="block w-full pl-10 pr-3 py-2.5 border border-border-low-contrast rounded-full bg-soft-beige font-body-md text-body-md text-on-background placeholder-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Cari no. pesanan atau nama pembeli..." type="text">
        </div>
        <button class="flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md">
            <span class="material-symbols-outlined text-[20px]">filter_list</span>
            Filter Lanjutan
        </button>
    </div>
    
    <!-- Table Content -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-soft-beige border-b border-border-low-contrast">
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">No. Pesanan</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Pembeli</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">No. WhatsApp</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Produk</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Total</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider">Tanggal</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-on-secondary-container uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-low-contrast font-body-md text-body-md text-on-background">
                @forelse($orders as $order)
                <tr class="hover:bg-surface-container-lowest transition-colors group">
                    <td class="py-4 px-6 font-medium">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            @php
                                $initials = collect(explode(' ', $order->name))->map(fn($n) => substr($n, 0, 1))->take(2)->join('');
                            @endphp
                            <div class="w-8 h-8 rounded-full bg-primary-container/20 flex items-center justify-center text-primary font-bold text-sm uppercase">{{ $initials }}</div>
                            <span class="">{{ $order->name }}</span>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-on-surface-variant">{{ $order->whatsapp }}</td>
                    <td class="py-4 px-6 text-on-surface-variant">{{ $order->items->sum('quantity') }} Item</td>
                    <td class="py-4 px-6 font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">
                        @if(strtolower($order->status) == 'baru' || strtolower($order->status) == 'pending')
                            <x-badge variant="warning">{{ ucfirst($order->status) }}</x-badge>
                        @elseif(strtolower($order->status) == 'diproses' || strtolower($order->status) == 'processing')
                            <x-badge variant="info">{{ ucfirst($order->status) }}</x-badge>
                        @else
                            <x-badge variant="success">{{ ucfirst($order->status) }}</x-badge>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-on-surface-variant text-sm">{{ $order->created_at->format('d M Y, H:i') }}</td>
                    <td class="py-4 px-6 text-right">
                        <a href="{{ route('admin.orders.show', $order->id) }}">
                            <x-button variant="outline" size="sm">Lihat Detail</x-button>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-8 px-6 text-center text-on-surface-variant">Belum ada data pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t border-border-low-contrast bg-white">
        {{ $orders->links() }}
    </div>
</x-card>
@endsection
