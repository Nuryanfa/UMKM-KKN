@props(['variant' => 'primary', 'type' => 'button', 'size' => 'md'])

@php
    $baseClasses = 'inline-flex items-center justify-center font-label-md rounded-lg transition-colors shadow-sm active:scale-98 gap-2 disabled:opacity-50 disabled:cursor-not-allowed';
    
    $sizeClasses = [
        'sm' => 'px-4 py-2 text-sm',
        'md' => 'px-6 py-3 text-label-md',
        'lg' => 'px-8 py-4 text-lg',
    ][$size] ?? 'px-6 py-3 text-label-md';

    $variantClasses = [
        'primary' => 'bg-primary text-white hover:bg-primary/90',
        'secondary' => 'bg-surface-container-high text-on-surface hover:bg-surface-dim',
        'danger' => 'bg-error text-white hover:bg-error/90',
        'success' => 'bg-success text-white hover:bg-success/90',
        'outline' => 'border border-outline text-primary hover:bg-surface-container-low',
    ][$variant] ?? 'bg-primary text-white hover:bg-primary/90';
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $baseClasses . ' ' . $sizeClasses . ' ' . $variantClasses]) }}>
    {{ $slot }}
</button>
