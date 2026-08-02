@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('page_title', 'Dashboard')
@section('header_title', 'Ringkasan Dashboard')

@section('content')
<!-- Statistics Bento Grid -->
<section class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-gutter mb-8 md:mb-section-gap">
    
    <!-- Card 1 -->
    <div class="bg-white rounded-[16px] border border-border-low-contrast shadow-level-1 p-4 md:p-6 hover:shadow-level-2 transition-shadow duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-full bg-surface-container-low flex items-center justify-center text-primary">
                <span class="material-symbols-outlined fill-icon">inventory_2</span>
            </div>
            <span class="font-label-sm text-label-sm text-secondary bg-soft-beige px-2 py-1 rounded">Total</span>
        </div>
        <p class="font-label-md text-label-md text-secondary mb-1">Jumlah Produk</p>
        <p class="font-display-lg text-display-lg text-primary">{{ number_format($stats['total_produk']) }}</p>
    </div>
    
    <!-- Card 2 -->
    <div class="bg-white rounded-[16px] border border-border-low-contrast shadow-level-1 p-4 md:p-6 hover:shadow-level-2 transition-shadow duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-full bg-surface-container-low flex items-center justify-center text-primary">
                <span class="material-symbols-outlined fill-icon">storefront</span>
            </div>
            <span class="font-label-sm text-label-sm text-secondary bg-soft-beige px-2 py-1 rounded">Aktif</span>
        </div>
        <p class="font-label-md text-label-md text-secondary mb-1">Jumlah UMKM</p>
        <p class="font-display-lg text-display-lg text-primary">{{ number_format($stats['umkm_aktif']) }}</p>
    </div>
    
    <!-- Card 3 -->
    <div class="bg-white rounded-[16px] border border-border-low-contrast shadow-level-1 p-4 md:p-6 hover:shadow-level-2 transition-shadow duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-full bg-surface-container-low flex items-center justify-center text-primary">
                <span class="material-symbols-outlined fill-icon">shopping_cart</span>
            </div>
            <span class="font-label-sm text-label-sm text-success bg-on-primary-container px-2 py-1 rounded">Hari Ini</span>
        </div>
        <p class="font-label-md text-label-md text-secondary mb-1">Pesanan Baru</p>
        <p class="font-display-lg text-display-lg text-primary">{{ number_format($stats['pesanan_baru']) }}</p>
    </div>
    
    <!-- Card 4 -->
    <div class="bg-white rounded-[16px] border border-border-low-contrast shadow-level-1 p-4 md:p-6 hover:shadow-level-2 transition-shadow duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="w-10 h-10 rounded-full bg-surface-container-low flex items-center justify-center text-primary">
                <span class="material-symbols-outlined fill-icon">monitoring</span>
            </div>
            <span class="font-label-sm text-label-sm text-secondary bg-soft-beige px-2 py-1 rounded">Bulan Ini</span>
        </div>
        <p class="font-label-md text-label-md text-secondary mb-1">Total Pesanan Bulan Ini</p>
        <p class="font-display-lg text-display-lg text-primary">{{ number_format($stats['pesanan_bulan']) }}</p>
    </div>
</section>

{{-- Actionable Insights (To-Do List Operasional) --}}
@if(count($insights) > 0)
<section class="mb-8 md:mb-section-gap">
    <div class="flex items-center gap-2 mb-4">
        <span class="material-symbols-outlined text-secondary text-[20px]">task_alt</span>
        <h3 class="font-display text-title-lg text-on-surface">Yang Perlu Diperhatikan Hari Ini</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($insights as $insight)
        @php
            $isWarning = $insight['type'] === 'warning';
            $bgClass   = $isWarning ? 'bg-[#FFF8F0] border-secondary/40' : 'bg-[#F0F8FF] border-primary/20';
            $iconColor = $isWarning ? 'text-secondary' : 'text-primary';
            $badgeClass = $isWarning ? 'bg-secondary/10 text-secondary' : 'bg-primary/10 text-primary';
        @endphp
        <div class="flex items-start gap-3 md:gap-4 p-4 md:p-5 rounded-xl border {{ $bgClass }}">
            <div class="w-10 h-10 rounded-full flex items-center justify-center bg-white shrink-0 shadow-sm">
                <span class="material-symbols-outlined {{ $iconColor }} text-[20px]">{{ $insight['icon'] }}</span>
            </div>
            <div class="flex-grow min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold {{ $badgeClass }}">{{ $insight['count'] }}</span>
                    <p class="font-semibold text-body-md text-on-surface">{{ $insight['label'] }}</p>
                </div>
                <p class="text-label-sm text-on-surface-variant mb-3">{{ $insight['desc'] }}</p>
                <a href="{{ $insight['action'] }}"
                   class="inline-flex items-center gap-1.5 text-label-sm font-semibold {{ $isWarning ? 'text-secondary hover:text-secondary/80' : 'text-primary hover:text-primary-dark' }} transition-colors">
                    {{ $insight['action_label'] }}
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>
@else
<section class="mb-8 md:mb-section-gap">
    <div class="flex items-center gap-4 p-6 rounded-xl bg-on-primary-container border border-success/20">
        <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm">
            <span class="material-symbols-outlined text-success text-[28px]">check_circle</span>
        </div>
        <div>
            <h3 class="font-semibold text-body-lg text-on-surface mb-0.5">Semua Beres!</h3>
            <p class="text-body-md text-on-surface-variant">Tidak ada tugas mendesak. Semua UMKM sudah terverifikasi, produk sudah lengkap. Kerja bagus!</p>
        </div>
    </div>
</section>
@endif

<!-- Recent Orders Table Section -->
<section class="bg-white rounded-[16px] border border-border-low-contrast shadow-level-1 overflow-hidden">
    <div class="px-4 md:px-6 py-4 md:py-5 border-b border-border-low-contrast flex justify-between items-center bg-soft-beige">
        <h3 class="font-title-lg text-title-lg text-on-surface">Pesanan Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}" class="font-label-md text-label-md text-primary hover:text-primary-container transition-colors flex items-center">
            Lihat Semua <span class="material-symbols-outlined text-[18px] ml-1">arrow_forward</span>
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-border-low-contrast">
                    <th class="py-4 px-6 font-label-md text-label-md text-secondary font-semibold">ID Pesanan</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-secondary font-semibold">Pembeli</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-secondary font-semibold">Produk</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-secondary font-semibold">Total</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-secondary font-semibold">Status</th>
                    <th class="py-4 px-6 font-label-md text-label-md text-secondary font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="font-body-md text-on-surface divide-y divide-border-low-contrast">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-surface-container-low transition-colors group">
                    <td class="py-4 px-6 font-medium">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center">
                            @php
                                $initials = collect(explode(' ', $order->name))->map(fn($n) => substr($n, 0, 1))->take(2)->join('');
                            @endphp
                            <div class="w-8 h-8 rounded-full bg-primary-fixed-dim text-primary flex items-center justify-center font-label-sm mr-3 uppercase">{{ $initials }}</div>
                            {{ $order->name }}
                        </div>
                    </td>
                    <td class="py-4 px-6 text-secondary">{{ $order->items->sum('quantity') }} Item</td>
                    <td class="py-4 px-6 font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">
                        @if(strtolower($order->status) == 'baru')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-tertiary-fixed text-on-tertiary-fixed-variant">
                                Baru
                            </span>
                        @elseif(strtolower($order->status) == 'diproses')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-surface-variant text-on-surface-variant">
                                Diproses
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-on-primary-container text-success">
                                {{ $order->status }}
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-secondary hover:text-primary transition-colors p-2 rounded-full hover:bg-soft-beige">
                            <span class="material-symbols-outlined">visibility</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-16 px-6">
                        <div class="flex flex-col items-center text-center">
                            <div class="w-20 h-20 bg-soft-beige rounded-full flex items-center justify-center mb-4 shadow-inner">
                                <span class="material-symbols-outlined text-[40px] text-on-surface-variant">receipt_long</span>
                            </div>
                            <h3 class="font-display text-title-lg text-on-surface mb-2">Belum Ada Pesanan</h3>
                            <p class="text-body-md text-on-surface-variant max-w-xs">Pesanan dari pelanggan akan muncul di sini. Pastikan katalog produk sudah terisi lengkap untuk mulai mendapat pesanan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
