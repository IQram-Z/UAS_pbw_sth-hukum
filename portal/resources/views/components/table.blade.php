@props([
    'caption' => null,
])

<div {{ $attributes->merge(['class' => 'overflow-x-auto bg-surface border border-outline-variant rounded-md']) }}>
    <table class="w-full text-left border-collapse">
        @if ($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif

        @isset($head)
            <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant">
                    {{ $head }}
                </tr>
            </thead>
        @endisset

        <tbody class="divide-y divide-outline-variant">
            {{ $slot }}
        </tbody>
    </table>
</div>
