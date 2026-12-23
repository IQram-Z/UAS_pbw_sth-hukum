@extends('layouts.public')

@section('title', $legalService->title)

@section('content')
    @php
        $wordCount = str_word_count(strip_tags($legalService->content));
        $readingMinutes = max(1, (int) ceil($wordCount / 180));
    @endphp

    {{-- Gold Reading Progress Bar --}}
    <div
        x-data="{
            progress: 0,
            update() {
                const scrollTop = window.scrollY;
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                this.progress = docHeight > 0 ? Math.min(100, Math.round((scrollTop / docHeight) * 100)) : 0;
            }
        }"
        x-init="update()"
        @scroll.window="update()"
        class="fixed top-0 left-0 right-0 z-50 h-1 bg-transparent pointer-events-none"
        aria-hidden="true"
    >
        <div class="h-full bg-accent transition-[width] duration-100 ease-out" :style="`width: ${progress}%`"></div>
    </div>

    <article class="py-10 sm:py-14">
        {{-- Editorial Reading Column (~800px) --}}
        <div class="max-w-[800px] mx-auto px-4 sm:px-6 space-y-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-label text-label-sm text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('articles.index') }}" class="hover:text-primary">Artikel Hukum</a>
                <span aria-hidden="true">/</span>
                <span class="text-primary">{{ $legalService->category?->name ?? 'Kajian' }}</span>
            </nav>

            <header class="space-y-4 border-b border-outline-variant pb-6">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge variant="accent">{{ $legalService->category?->name ?? 'Artikel Hukum' }}</x-badge>
                    @if ($legalService->published_at)
                        <span class="font-body text-body-sm text-on-surface-variant tabular-nums">
                            Terbit {{ $legalService->published_at->translatedFormat('d F Y') }}
                        </span>
                    @endif
                </div>

                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-primary">
                    {{ $legalService->title }}
                </h1>

                <p class="font-body text-body-lg text-on-surface-variant">
                    {{ $legalService->summary }}
                </p>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 font-body text-body-sm text-on-surface-variant">
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">person</span>
                            <span>Penulis: <strong class="font-semibold text-on-surface-strong">{{ $legalService->author?->name ?? 'Redaksi STH' }}</strong></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 tabular-nums">
                            <span class="material-symbols-outlined text-[18px] text-accent" aria-hidden="true">schedule</span>
                            <span>Estimasi baca {{ $readingMinutes }} menit</span>
                        </span>
                    </div>

                    <div x-data="{ copied: false }" class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="navigator.clipboard?.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm border border-outline-variant bg-surface text-primary hover:bg-primary-container hover:border-primary font-label text-label-sm transition-colors duration-150 ease-out"
                        >
                            <span class="material-symbols-outlined text-[16px]" x-text="copied ? 'check' : 'link'" aria-hidden="true">link</span>
                            <span x-text="copied ? 'Tautan Disalin' : 'Salin Tautan'">Salin Tautan</span>
                        </button>
                        <button
                            type="button"
                            onclick="window.print()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm border border-outline-variant bg-surface text-primary hover:bg-primary-container hover:border-primary font-label text-label-sm transition-colors duration-150 ease-out"
                        >
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">print</span>
                            <span>Cetak</span>
                        </button>
                    </div>
                </div>
            </header>

            @if ($legalService->thumbnailUrl())
                <figure class="border border-outline-variant rounded-md overflow-hidden bg-surface-container-low">
                    <img
                        src="{{ $legalService->thumbnailUrl() }}"
                        alt="{{ $legalService->title }}"
                        class="w-full max-h-[420px] object-cover"
                    >
                </figure>
            @endif

            <div class="font-body text-body-md text-on-surface leading-relaxed space-y-5 whitespace-pre-line">
                {{ $legalService->content }}
            </div>

            @if ($legalService->attachmentUrl())
                <div class="pt-4 border-t border-outline-variant">
                    <x-button :href="$legalService->attachmentUrl()" variant="outline" icon="download" target="_blank" rel="noopener">
                        Unduh Naskah Lampiran (PDF)
                    </x-button>
                </div>
            @endif

            {{-- Referensi Peraturan --}}
            @if ($legalService->references->isNotEmpty())
                <x-card accent padding="lg" class="space-y-4">
                    <div class="flex items-center gap-2 border-b border-outline-variant pb-3">
                        <span class="material-symbols-outlined text-accent text-[22px]" aria-hidden="true">menu_book</span>
                        <h2 class="font-headline text-title-lg text-primary">Dasar Hukum &amp; Peraturan Rujukan</h2>
                    </div>

                    <ul class="divide-y divide-outline-variant">
                        @foreach ($legalService->references as $reference)
                            <li class="py-3 first:pt-0 last:pb-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-title text-title-sm text-on-surface-strong">{{ $reference->title }}</span>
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
                            </li>
                        @endforeach
                    </ul>
                </x-card>
            @endif

            {{-- Navigasi Bawah --}}
            <div class="pt-6 border-t border-outline-variant flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <x-button :href="route('articles.index')" variant="outline" icon="arrow_back">
                    Kembali ke Indeks Artikel
                </x-button>
                <x-button :href="route('consultations.create')" variant="accent" icon="gavel">
                    Ajukan Konsultasi Hukum
                </x-button>
            </div>
        </div>

        {{-- Artikel Terkait --}}
        @if ($relatedArticles->isNotEmpty())
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 mt-14 pt-10 border-t border-outline-variant">
                <h2 class="font-headline text-headline-sm text-primary mb-6">Artikel Hukum Terkait</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedArticles as $related)
                        <x-card class="flex flex-col justify-between">
                            <div class="space-y-2">
                                <x-badge variant="neutral">{{ $related->category?->name ?? 'Kajian' }}</x-badge>
                                <h3 class="font-headline text-title-lg text-primary">
                                    <a href="{{ route('articles.show', $related) }}" class="hover:text-royal-blue">
                                        {{ $related->title }}
                                    </a>
                                </h3>
                                <p class="font-body text-body-sm text-on-surface line-clamp-2">{{ $related->summary }}</p>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection
