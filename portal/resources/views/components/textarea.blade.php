@props([
    'label' => null,
    'name',
    'id' => null,
    'rows' => 4,
    'value' => null,
    'placeholder' => '',
    'hint' => null,
    'required' => false,
])

@php
    $textareaId = $id ?? $name;
    $hasError = $errors->has($name);
    $textareaClasses = 'w-full px-3 py-2 rounded-sm border bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant/70 transition-colors duration-150 ease-out focus:outline-none focus:ring-2 focus:ring-royal-blue/30 focus:border-royal-blue '
        . ($hasError ? 'border-error focus:border-error focus:ring-error/25' : 'border-outline');
@endphp

<div class="flex flex-col gap-1.5">
    @if ($label)
        <label for="{{ $textareaId }}" class="font-label text-label-md text-on-surface-strong">
            {{ $label }}
            @if ($required)
                <span class="text-error" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <textarea
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $textareaId }}-error" @endif
        {{ $attributes->merge(['class' => $textareaClasses]) }}
    >{{ old($name, $value) }}</textarea>

    @if ($hint && ! $hasError)
        <p class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $textareaId }}-error" class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
