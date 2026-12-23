@props([
    'icon' => 'folder_open',
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia saat ini.',
])

<div {{ $attributes->merge(['class' => 'bg-surface border border-outline-variant rounded-md px-6 py-12 text-center']) }}>
    <div class="w-12 h-12 mx-auto rounded-sm bg-surface-container-low border border-outline-variant flex items-center justify-center text-primary mb-4">
        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $icon }}</span>
    </div>
    <h3 class="font-headline text-title-lg text-primary">{{ $title }}</h3>
    <p class="font-body text-body-sm text-on-surface-variant max-w-md mx-auto mt-1.5">{{ $description }}</p>

    @if (trim($slot) !== '')
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
