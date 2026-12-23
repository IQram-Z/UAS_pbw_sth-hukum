@props([
    'label' => null,
    'name',
    'id' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'icon' => null,
    'hint' => null,
    'required' => false,
])

@php
    $inputId = $id ?? $name;
    $hasError = $errors->has($name);
    $inputClasses = 'w-full rounded-sm border bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant/70 transition-colors duration-150 ease-out focus:outline-none focus:ring-2 focus:ring-royal-blue/30 focus:border-royal-blue '
        . ($icon ? 'pl-10 pr-3 py-2' : 'px-3 py-2')
        . ($hasError ? ' border-error focus:border-error focus:ring-error/25' : ' border-outline');
@endphp

<div class="flex flex-col gap-1.5">
    @if ($label)
        <label for="{{ $inputId }}" class="font-label text-label-md text-on-surface-strong">
            {{ $label }}
            @if ($required)
                <span class="text-error" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        @if ($icon)
            <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">
                {{ $icon }}
            </span>
        @endif

        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @endif
            {{ $attributes->merge(['class' => $inputClasses]) }}
        >
    </div>

    @if ($hint && ! $hasError)
        <p class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $inputId }}-error" class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
