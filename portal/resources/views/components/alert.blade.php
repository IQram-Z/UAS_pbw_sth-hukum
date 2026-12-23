@props([
    'variant' => 'info',
    'message' => null,
    'dismissible' => true,
])

@php
    $styles = match ($variant) {
        'success' => [
            'box' => 'bg-success-container text-on-success-container border-success/30',
            'icon' => 'check_circle',
        ],
        'warning' => [
            'box' => 'bg-warning-container text-on-warning-container border-warning/30',
            'icon' => 'warning',
        ],
        'error' => [
            'box' => 'bg-error-container text-on-error-container border-error/30',
            'icon' => 'error',
        ],
        default => [
            'box' => 'bg-primary-container text-on-primary-container border-primary/20',
            'icon' => 'info',
        ],
    };
@endphp

<div
    x-data="{ visible: true }"
    x-show="visible"
    role="alert"
    {{ $attributes->merge(['class' => "flex items-start justify-between gap-3 px-4 py-3 rounded-sm border {$styles['box']}"]) }}
>
    <div class="flex items-start gap-2.5 min-w-0">
        <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">{{ $styles['icon'] }}</span>
        <div class="font-body text-body-sm">
            {{ $message ?? $slot }}
        </div>
    </div>

    @if ($dismissible)
        <button
            type="button"
            @click="visible = false"
            aria-label="Tutup notifikasi"
            class="p-0.5 rounded-sm opacity-75 hover:opacity-100 transition-opacity duration-150 ease-out shrink-0"
        >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    @endif
</div>
