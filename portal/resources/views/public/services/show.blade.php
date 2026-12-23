@extends('layouts.public')

@section('title', $legalService->title)

@section('content')
    @php
        $availabilityVariant = match ($legalService->availability_status) {
            \App\Models\LegalService::AVAILABILITY_AVAILABLE => 'success',
            \App\Models\LegalService::AVAILABILITY_LIMITED => 'warning',
            \App\Models\LegalService::AVAILABILITY_CLOSED => 'error',
            default => 'neutral',
        };
    @endphp

    <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-label text-label-sm text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-primary">Layanan Hukum</a>
                <span aria-hidden="true">/</span>
                <span class="text-primary">{{ $legalService->title }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <x-badge variant="info">{{ $legalService->category?->name ?? 'Bidang Hukum' }}</x-badge>
                @if ($legalService->service_type)
                    <x-badge variant="neutral">{{ $legalService->service_type }}</x-badge>
                @endif
                @if ($legalService->availability_status)
                    <x-badge :variant="$availabilityVariant" dot>Status: {{ ucfirst($legalService->availability_status) }}</x-badge>
                @endif
            </div>

            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-primary max-w-4xl">
                {{ $legalService->title }}
            </h1>

            <p class="font-body text-body-lg text-on-surface max-w-3xl">
                {{ $legalService->summary }}
            </p>
        </div>
    </section>

    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Main Content --}}
            <div class="lg:col-span-8 space-y-8">
                @if ($legalService->thumbnailUrl())
                    <div class="border border-outline-variant rounded-md overflow-hidden bg-surface-container-low">
                        <img
                            src="{{ $legalService->thumbnailUrl() }}"
                            alt="{{ $legalService->title }}"
                            class="w-full max-h-[420px] object-cover"
                        >
                    </div>
                @endif

                <x-card padding="lg" class="space-y-4">
                    <h2 class="font-headline text-headline-sm text-primary border-b border-outline-variant pb-3">
                        Uraian &amp; Prosedur Layanan
                    </h2>
                    <div class="font-body text-body-md text-on-surface space-y-4 leading-relaxed whitespace-pre-line">
                        {{ $legalService->content }}
                    </div>

                    @if ($legalService->attachmentUrl())
                        <div class="pt-4 mt-4 border-t border-outline-variant">
                            <x-button :href="$legalService->attachmentUrl()" variant="outline" icon="download" target="_blank" rel="noopener">
                                Unduh Dokumen Lampiran Layanan
                            </x-button>
                        </div>
                    @endif
                </x-card>

                {{-- Dasar Hukum / Referensi --}}
                <x-card padding="lg" class="space-y-4">
                    <div class="flex items-center gap-2 border-b border-outline-variant pb-3">
                        <span class="material-symbols-outlined text-accent text-[22px]" aria-hidden="true">menu_book</span>
                        <h2 class="font-headline text-headline-sm text-primary">Dasar Hukum &amp; Peraturan Rujukan</h2>
                    </div>

                    @if ($legalService->references->isEmpty())
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Belum ada peraturan rujukan khusus yang ditautkan pada layanan ini.
                        </p>
                    @else
                        <ul class="divide-y divide-outline-variant">
                            @foreach ($legalService->references as $reference)
                                <li class="py-3.5 first:pt-0 last:pb-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-title text-title-sm text-on-surface-strong">{{ $reference->title }}</h3>
                                        @if ($reference->regulation_number)
                                            <x-badge variant="neutral">{{ $reference->regulation_number }}</x-badge>
                                        @endif
                                        @if ($reference->year)
                                            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">({{ $reference->year }})</span>
                                        @endif
                                    </div>
                                    @if ($reference->summary)
                                        <p class="font-body text-body-sm text-on-surface">{{ $reference->summary }}</p>
                                    @endif
                                    @if ($reference->external_url)
                                        <a href="{{ $reference->external_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 font-label text-label-sm text-primary hover:text-royal-blue">
                                            <span>Buka Tautan Peraturan</span>
                                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">open_in_new</span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </x-card>
            </div>

            {{-- Sidebar --}}
            <aside class="lg:col-span-4 space-y-6">
                <x-card accent class="space-y-4">
                    <h2 class="font-headline text-title-lg text-primary">Ajukan Konsultasi Layanan Ini</h2>
                    <p class="font-body text-body-sm text-on-surface">
                        Layanan bantuan hukum Klinik STH tidak memungut biaya pendaftaran. Lengkapi formulir konsultasi untuk penjadwalan bersama tim hukum kami.
                    </p>
                    <x-button
                        :href="route('consultations.create', ['layanan' => $legalService->slug])"
                        variant="accent"
                        icon="gavel"
                        class="w-full"
                    >
                        Ajukan Konsultasi
                    </x-button>

                    <div x-data="{ copied: false }" class="pt-1">
                        <button
                            type="button"
                            @click="navigator.clipboard?.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                            class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-sm border border-outline-variant bg-surface text-primary hover:bg-primary-container hover:border-primary font-label text-label-sm transition-colors duration-150 ease-out"
                        >
                            <span class="material-symbols-outlined text-[16px]" x-text="copied ? 'check' : 'share'" aria-hidden="true">share</span>
                            <span x-text="copied ? 'Tautan Layanan Disalin' : 'Salin Tautan Layanan'">Salin Tautan Layanan</span>
                        </button>
                    </div>
                </x-card>

                <x-card class="space-y-3" x-data="{ openItem: 1 }">
                    <h3 class="font-headline text-title-lg text-primary">Panduan Persiapan</h3>
                    <div class="divide-y divide-outline-variant">
                        <div class="py-2 first:pt-0">
                            <button type="button" @click="openItem = openItem === 1 ? 0 : 1" class="w-full flex items-center justify-between gap-2 text-left font-label text-label-md text-on-surface-strong py-1">
                                <span>Dokumen yang perlu disiapkan</span>
                                <span class="material-symbols-outlined text-[18px] text-primary transition-transform duration-150" :class="openItem === 1 ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                            </button>
                            <p x-show="openItem === 1" x-cloak class="font-body text-body-sm text-on-surface-variant pt-1.5">
                                Siapkan salinan identitas diri, kronologi singkat tertulis, serta salinan perjanjian atau surat resmi terkait permasalahan Anda.
                            </p>
                        </div>
                        <div class="py-2 last:pb-0">
                            <button type="button" @click="openItem = openItem === 2 ? 0 : 2" class="w-full flex items-center justify-between gap-2 text-left font-label text-label-md text-on-surface-strong py-1">
                                <span>Estimasi konfirmasi jadwal</span>
                                <span class="material-symbols-outlined text-[18px] text-primary transition-transform duration-150" :class="openItem === 2 ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                            </button>
                            <p x-show="openItem === 2" x-cloak class="font-body text-body-sm text-on-surface-variant pt-1.5">
                                Tim Klinik Hukum STH memverifikasi permohonan dalam 1–2 hari kerja dan mengonfirmasi jadwal melalui email atau telepon.
                            </p>
                        </div>
                    </div>
                </x-card>

                <x-card class="space-y-3">
                    <h3 class="font-headline text-title-lg text-primary">Kontak Klinik Hukum</h3>
                    <ul class="space-y-2 font-body text-body-sm text-on-surface">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-accent shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                            <span>Senin–Jumat, 08.30–16.00 WIB</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-accent shrink-0 mt-0.5" aria-hidden="true">call</span>
                            <span class="tabular-nums">(021) 345-8900</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-accent shrink-0 mt-0.5" aria-hidden="true">mail</span>
                            <span>klinik@sth.ac.id</span>
                        </li>
                    </ul>
                </x-card>

                @if ($relatedServices->isNotEmpty())
                    <x-card class="space-y-3">
                        <h3 class="font-headline text-title-lg text-primary">Layanan Terkait</h3>
                        <ul class="divide-y divide-outline-variant">
                            @foreach ($relatedServices as $related)
                                <li class="py-2.5 first:pt-0 last:pb-0">
                                    <a href="{{ route('services.show', $related) }}" class="font-title text-title-sm text-primary hover:text-royal-blue block">
                                        {{ $related->title }}
                                    </a>
                                    <span class="font-body text-body-sm text-on-surface-variant">{{ $related->service_type ?? 'Layanan Hukum' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </x-card>
                @endif
            </aside>
        </div>
    </section>
@endsection
