@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'icon' => null,
    'iconPosition' => 'left',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-sm font-label cursor-pointer transition-colors duration-150 ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue focus-visible:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed';

    $variantClasses = match ($variant) {
        'accent' => 'bg-accent text-on-accent border border-accent hover:bg-accent-light hover:border-accent hover:text-on-accent',
        'secondary' => 'bg-secondary text-on-secondary border border-secondary hover:bg-royal-blue hover:border-royal-blue hover:text-on-royal-blue',
        'outline' => 'bg-surface text-primary border border-outline hover:bg-primary-container hover:border-primary hover:text-primary',
        'outline-dark' => 'bg-transparent text-on-primary border border-accent-light/60 hover:bg-secondary hover:border-accent hover:text-on-primary',
        'ghost' => 'bg-transparent text-primary border border-transparent hover:bg-surface-container-low hover:text-royal-blue',
        'danger' => 'bg-error text-on-error border border-error hover:bg-on-error-container hover:border-on-error-container hover:text-on-error',
        default => 'bg-primary text-on-primary border border-primary hover:bg-secondary hover:border-secondary hover:text-on-primary',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-3 py-1.5 text-label-md',
        'lg' => 'px-6 py-3 text-label-lg',
        default => 'px-4 py-2.5 text-label-lg',
    };

    $classes = trim("{$baseClasses} {$variantClasses} {$sizeClasses}");
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
    </button>
@endif
