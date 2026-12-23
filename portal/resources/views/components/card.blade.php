@props([
    'padding' => 'md',
    'accent' => false,
    'hover' => false,
])

@php
    $paddingClasses = match ($padding) {
        'none' => '',
        'sm' => 'p-4',
        'lg' => 'p-6 sm:p-8',
        default => 'p-5',
    };

    $borderClasses = $accent
        ? 'border border-outline-variant border-t-2 border-t-accent'
        : 'border border-outline-variant';

    $hoverClasses = $hover
        ? 'sth-card-hover'
        : '';
@endphp

<div {{ $attributes->merge(['class' => trim("bg-surface rounded-md {$borderClasses} {$hoverClasses}")]) }}>
    @isset($header)
        <div class="px-5 py-4 border-b border-outline-variant">
            {{ $header }}
        </div>
    @endisset

    <div class="{{ $paddingClasses }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="px-5 py-4 border-t border-outline-variant bg-surface-container-low rounded-b-md">
            {{ $footer }}
        </div>
    @endisset
</div>
