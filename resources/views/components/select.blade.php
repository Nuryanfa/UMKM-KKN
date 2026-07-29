@props(['label' => '', 'name', 'options' => [], 'selected' => '', 'error' => false])

<div class="flex flex-col gap-2">
    @if($label)
        <label for="{{ $name }}" class="font-label-md text-label-md text-on-surface">
            {{ $label }}
        </label>
    @endif
    <div class="relative">
        <select 
            id="{{ $name }}" 
            name="{{ $name }}" 
            {{ $attributes->merge(['class' => 'w-full px-4 py-3 bg-soft-beige border rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary focus:outline-none transition-shadow appearance-none ' . ($errors->has($name) || $error ? 'border-error' : 'border-border-low-contrast')]) }}
        >
            @foreach($options as $value => $text)
                <option value="{{ $value }}" {{ old($name, $selected) == $value ? 'selected' : '' }}>
                    {{ $text }}
                </option>
            @endforeach
            {{ $slot }}
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-secondary">
            <span class="material-symbols-outlined text-[20px]">expand_more</span>
        </div>
    </div>
    @error($name)
        <span class="text-error text-xs mt-1">{{ $message }}</span>
    @enderror
</div>
