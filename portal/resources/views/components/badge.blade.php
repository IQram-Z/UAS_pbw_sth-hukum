@props([
    'variant' => 'neutral',
    'dot' => false,
])

@php
    $variantClasses = match ($variant) {
        'info' => 'bg-primary-container text-on-primary-container border border-primary/15',
        'success' => 'bg-success-container text-on-success-container border border-success/20',
        'warning' => 'bg-warning-container text-on-warning-container border border-warning/20',
        'error' => 'bg-error-container text-on-error-container border border-error/20',
        'accent' => 'bg-accent-light/40 text-on-accent border border-accent/60',
        default => 'bg-surface-container text-on-surface border border-outline-variant',
    };

    $dotClasses = match ($variant) {
        'info' => 'bg-primary',
        'success' => 'bg-success',
        'warning' => 'bg-warning',
        'error' => 'bg-error',
        'accent' => 'bg-accent',
        default => 'bg-on-surface-variant',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-sm font-label text-label-sm {$variantClasses}"]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-sm {{ $dotClasses }}" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
