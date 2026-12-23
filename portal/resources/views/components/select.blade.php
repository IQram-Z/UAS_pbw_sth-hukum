@props([
    'label' => null,
    'name',
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'hint' => null,
    'required' => false,
])

@php
    $selectId = $id ?? $name;
    $hasError = $errors->has($name);
    $currentValue = old($name, $selected);
    $selectClasses = 'w-full px-3 py-2 rounded-sm border bg-surface text-body-md text-on-surface transition-colors duration-150 ease-out focus:outline-none focus:ring-2 focus:ring-royal-blue/30 focus:border-royal-blue '
        . ($hasError ? 'border-error focus:border-error focus:ring-error/25' : 'border-outline');
@endphp

<div class="flex flex-col gap-1.5">
    @if ($label)
        <label for="{{ $selectId }}" class="font-label text-label-md text-on-surface-strong">
            {{ $label }}
            @if ($required)
                <span class="text-error" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $selectId }}-error" @endif
        {{ $attributes->merge(['class' => $selectClasses]) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @forelse ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $currentValue === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @empty
            {{ $slot }}
        @endforelse
    </select>

    @if ($hint && ! $hasError)
        <p class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $selectId }}-error" class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
