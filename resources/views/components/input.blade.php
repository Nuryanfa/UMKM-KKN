@props(['label' => '', 'name', 'type' => 'text', 'placeholder' => '', 'value' => '', 'error' => false])

<div class="flex flex-col gap-2">
    @if($label)
        <label for="{{ $name }}" class="font-label-md text-label-md text-on-surface">
            {{ $label }}
        </label>
    @endif
    <input 
        type="{{ $type }}" 
        id="{{ $name }}" 
        name="{{ $name }}" 
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'w-full px-4 py-3 bg-soft-beige border rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow ' . ($errors->has($name) || $error ? 'border-error' : 'border-border-low-contrast')]) }}
    >
    @error($name)
        <span class="text-error text-xs mt-1">{{ $message }}</span>
    @enderror
</div>
