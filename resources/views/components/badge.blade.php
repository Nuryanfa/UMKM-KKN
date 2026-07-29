@props(['variant' => 'info'])

@php
    $variantClasses = [
        'info' => 'bg-secondary-container text-on-secondary-container border border-outline-variant',
        'success' => 'bg-primary-container/20 text-primary border border-primary/20',
        'warning' => 'bg-tertiary-container/30 text-tertiary-dark border border-tertiary/20',
        'danger' => 'bg-error-container text-error border border-error/20',
        'primary' => 'bg-primary-container text-on-primary-container border border-primary/20',
    ][$variant] ?? 'bg-secondary-container text-on-secondary-container border border-outline-variant';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $variantClasses]) }}>
    {{ $slot }}
</span>
