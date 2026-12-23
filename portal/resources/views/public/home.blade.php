@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    {{-- 1. Clean White Hero + 3-Panel Staggered Architecture Collage (contekan design.png) --}}
    <section class="bg-surface border-b border-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <div class="w-12 h-0.5 bg-accent sth-animate-rule" aria-hidden="true"></div>

                    <span class="inline-block font-label text-label-sm text-royal-blue uppercase tracking-wider sth-animate-hero">
                        Klinik Bantuan Hukum &amp; Publikasi Ilmiah STH
                    </span>

                    <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-primary sth-animate-hero-delay-1">
                        Menegakkan Marwah Hukum melalui Layanan &amp; Kajian
                    </h1>

                    <p class="font-body text-body-lg text-on-surface max-w-xl sth-animate-hero-delay-2">
                        Sekolah Tinggi Hukum (STH) memadukan layanan bantuan hukum non-komersial yang terstruktur dengan publikasi artikel hukum terindeks bagi masyarakat pencari keadilan.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2 sth-animate-hero-delay-3">
                        <x-button :href="route('consultations.create')" variant="primary" size="lg" icon="gavel">
                            Ajukan Konsultasi
                        </x-button>
                        <x-button :href="route('services.index')" variant="outline" size="lg" icon="menu_book">
                            Direktori Layanan
                        </x-button>
                    </div>

                    <dl class="grid grid-cols-3 gap-4 pt-6 border-t border-outline-variant max-w-md sth-animate-hero-delay-3">
                        <div x-data="sthCounter({{ $stats['services_count'] }})">
                            <dt class="font-label text-label-sm text-on-surface-variant">Layanan Aktif</dt>
                            <dd class="font-headline text-headline-sm text-primary tabular-nums mt-0.5" x-text="current">{{ $stats['services_count'] }}</dd>
                        </div>
                        <div x-data="sthCounter({{ $stats['articles_count'] }})">
                            <dt class="font-label text-label-sm text-on-surface-variant">Artikel Hukum</dt>
                            <dd class="font-headline text-headline-sm text-primary tabular-nums mt-0.5" x-text="current">{{ $stats['articles_count'] }}</dd>
                        </div>
                        <div x-data="sthCounter({{ $stats['categories_count'] }})">
                            <dt class="font-label text-label-sm text-on-surface-variant">Bidang Hukum</dt>
                            <dd class="font-headline text-headline-sm text-primary tabular-nums mt-0.5" x-text="current">{{ $stats['categories_count'] }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- 3-Panel Staggered Architectural Collage --}}
                <div class="lg:col-span-6">
                    <div class="grid grid-cols-3 gap-3 sm:gap-4 items-start">
                        <div class="mt-8 sm:mt-10 aspect-[3/5] rounded-sm overflow-hidden border border-outline-variant bg-surface-container-low sth-hero-panel-1 transition-transform duration-300 hover:-translate-y-1">
                            <img
                                src="{{ asset('images/hero-law-building.jpg') }}"
                                alt="Fasad sisi kiri Gedung Sekolah Tinggi Hukum"
                                class="w-full h-full object-cover object-left"
                            >
                        </div>
                        <div class="aspect-[3/5] rounded-sm overflow-hidden border border-accent/60 bg-surface-container-low sth-hero-panel-2 transition-transform duration-300 hover:-translate-y-1">
                            <img
                                src="{{ asset('images/hero-law-building.jpg') }}"
                                alt="Pilar utama Gedung Sekolah Tinggi Hukum"
                                class="w-full h-full object-cover object-center"
                            >
                        </div>
                        <div class="mt-4 sm:mt-6 aspect-[3/5] rounded-sm overflow-hidden border border-outline-variant bg-surface-container-low sth-hero-panel-3 transition-transform duration-300 hover:-translate-y-1">
                            <img
                                src="{{ asset('images/hero-law-building.jpg') }}"
                                alt="Fasad sisi kanan Gedung Sekolah Tinggi Hukum"
                                class="w-full h-full object-cover object-right"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Layanan Bantuan Hukum --}}
    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div class="space-y-1.5">
                <span class="font-label text-label-sm text-accent uppercase tracking-wider">Klinik &amp; Bantuan Hukum</span>
                <h2 class="font-headline text-headline-md text-primary">Layanan Bantuan Hukum</h2>
                <p class="font-body text-body-md text-on-surface-variant max-w-2xl">
                    Pilih layanan bantuan hukum sesuai bidang permasalahan Anda untuk melihat prosedur, syarat, dan dasar hukumnya.
                </p>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-royal-blue transition-colors duration-150 ease-out shrink-0">
                <span>Lihat Semua Layanan</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($featuredServices->isEmpty())
            <x-empty-state
                icon="gavel"
                title="Belum ada layanan bantuan hukum terpublikasi"
                description="Daftar layanan bantuan hukum akan tampil di sini setelah dipublikasikan oleh pengelola klinik."
            />
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featuredServices as $service)
                    @php
                        $availabilityVariant = match ($service->availability_status) {
                            \App\Models\LegalService::AVAILABILITY_AVAILABLE => 'success',
                            \App\Models\LegalService::AVAILABILITY_LIMITED => 'warning',
                            \App\Models\LegalService::AVAILABILITY_CLOSED => 'error',
                            default => 'neutral',
                        };
                    @endphp
                    <x-card padding="none" accent hover data-reveal data-reveal-delay="{{ $loop->index * 90 }}" class="group flex flex-col justify-between h-full overflow-hidden">
                        <div>
                            @if ($service->thumbnailUrl())
                                <a href="{{ route('services.show', $service) }}" class="block aspect-[16/9] overflow-hidden border-b border-outline-variant bg-surface-container-low">
                                    <img
                                        src="{{ $service->thumbnailUrl() }}"
                                        alt="{{ $service->title }}"
                                        class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-[1.03]"
                                    >
                                </a>
                            @endif

                            <div class="p-5 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <x-badge variant="info">{{ $service->category?->name ?? 'Umum' }}</x-badge>
                                    @if ($service->availability_status)
                                        <x-badge :variant="$availabilityVariant" dot>{{ ucfirst($service->availability_status) }}</x-badge>
                                    @endif
                                </div>

                                <h3 class="font-headline text-title-lg text-primary">
                                    <a href="{{ route('services.show', $service) }}" class="hover:text-royal-blue transition-colors duration-150 ease-out">
                                        {{ $service->title }}
                                    </a>
                                </h3>

                                @if ($service->service_type)
                                    <p class="font-label text-label-sm text-on-surface-variant">{{ $service->service_type }}</p>
                                @endif

                                <p class="font-body text-body-sm text-on-surface line-clamp-3">{{ $service->summary }}</p>
                            </div>
                        </div>

                        <div class="px-5 py-4 border-t border-outline-variant bg-surface-container-low/50 flex items-center justify-between gap-3">
                            <a href="{{ route('services.show', $service) }}" class="group/link inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-royal-blue transition-colors duration-150 ease-out">
                                <span class="sth-link-underline">Lihat Detail Layanan</span>
                                <span class="material-symbols-outlined text-[16px] transition-transform duration-150 group-hover/link:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 3. Editorial Split: Klinik Bantuan Hukum & Panduan Alur --}}
    <section class="bg-surface-container-low border-y border-outline-variant py-12 sm:py-16">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-5" data-reveal>
                    <div class="p-2 bg-surface border border-outline-variant rounded-md">
                        <div class="aspect-[4/3] rounded-sm overflow-hidden border border-accent/40">
                            <img
                                src="{{ asset('images/clinic-consultation.jpg') }}"
                                alt="Pusat Riset dan Klinik Bantuan Hukum STH"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-6" data-reveal data-reveal-delay="100">
                    <div class="space-y-2">
                        <span class="font-label text-label-sm text-accent uppercase tracking-wider">Alur Pelayanan Klinik Hukum</span>
                        <h2 class="font-headline text-headline-md text-primary">Panduan Singkat Pengajuan Bantuan Hukum</h2>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Seluruh layanan Klinik Bantuan Hukum STH bersifat non-komersial tanpa sistem pembayaran daring.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-surface border border-outline-variant rounded-md">
                            <span class="w-8 h-8 rounded-sm bg-primary text-on-primary font-label text-label-md flex items-center justify-center shrink-0">01</span>
                            <div>
                                <h3 class="font-title text-title-md text-primary">Pilih Bidang &amp; Layanan</h3>
                                <p class="font-body text-body-sm text-on-surface mt-0.5">Telusuri direktori layanan bantuan hukum untuk memahami cakupan, syarat dokumen, serta status ketersediaan klinik.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-surface border border-outline-variant rounded-md">
                            <span class="w-8 h-8 rounded-sm bg-primary text-on-primary font-label text-label-md flex items-center justify-center shrink-0">02</span>
                            <div>
                                <h3 class="font-title text-title-md text-primary">Kirim Permohonan Konsultasi</h3>
                                <p class="font-body text-body-sm text-on-surface mt-0.5">Lengkapi formulir permohonan konsultasi dengan ringkasan kronologi permasalahan serta usulan tanggal pertemuan.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-surface border border-outline-variant rounded-md">
                            <span class="w-8 h-8 rounded-sm bg-primary text-on-primary font-label text-label-md flex items-center justify-center shrink-0">03</span>
                            <div>
                                <h3 class="font-title text-title-md text-primary">Verifikasi &amp; Penjadwalan</h3>
                                <p class="font-body text-body-sm text-on-surface mt-0.5">Tim Klinik Hukum STH memverifikasi permohonan Anda dan menghubungi melalui email atau telepon untuk jadwal konsultasi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Artikel Hukum Terbaru (Editorial Featured + Compact List) --}}
    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div class="space-y-1.5">
                <span class="font-label text-label-sm text-accent uppercase tracking-wider">Kajian &amp; Publikasi Hukum</span>
                <h2 class="font-headline text-headline-md text-primary">Artikel Hukum Terbaru</h2>
                <p class="font-body text-body-md text-on-surface-variant max-w-2xl">
                    Telaah akademik dan panduan praktis hukum yang disusun oleh sivitas Sekolah Tinggi Hukum.
                </p>
            </div>
            <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-royal-blue transition-colors duration-150 ease-out shrink-0">
                <span>Indeks Artikel Hukum</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($latestArticles->isEmpty())
            <x-empty-state
                icon="article"
                title="Belum ada artikel hukum terpublikasi"
                description="Artikel hukum terbaru akan ditampilkan di sini setelah diterbitkan."
            />
        @else
            @php
                $primaryArticle = $latestArticles->first();
                $secondaryArticles = $latestArticles->slice(1);
            @endphp
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Featured Article --}}
                <x-card padding="none" hover data-reveal class="group lg:col-span-7 overflow-hidden">
                    @if ($primaryArticle->thumbnailUrl())
                        <a href="{{ route('articles.show', $primaryArticle) }}" class="block aspect-[16/9] overflow-hidden border-b border-outline-variant bg-surface-container-low">
                            <img
                                src="{{ $primaryArticle->thumbnailUrl() }}"
                                alt="{{ $primaryArticle->title }}"
                                class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-[1.03]"
                            >
                        </a>
                    @endif
                    <div class="p-6 space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge variant="accent">Artikel Utama</x-badge>
                            <x-badge variant="neutral">{{ $primaryArticle->category?->name ?? 'Kajian Hukum' }}</x-badge>
                            @if ($primaryArticle->published_at)
                                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">
                                    {{ $primaryArticle->published_at->translatedFormat('d F Y') }}
                                </span>
                            @endif
                        </div>

                        <h3 class="font-headline text-headline-sm text-primary">
                            <a href="{{ route('articles.show', $primaryArticle) }}" class="hover:text-royal-blue transition-colors duration-150 ease-out">
                                {{ $primaryArticle->title }}
                            </a>
                        </h3>

                        <p class="font-body text-body-md text-on-surface">{{ $primaryArticle->summary }}</p>

                        <div class="pt-3 flex items-center justify-between gap-3 border-t border-outline-variant">
                            <span class="font-body text-body-sm text-on-surface-variant">
                                {{ $primaryArticle->author?->name ?? 'Redaksi STH' }}
                            </span>
                            <a href="{{ route('articles.show', $primaryArticle) }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-royal-blue transition-colors duration-150 ease-out">
                                <span>Baca Selengkapnya</span>
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </x-card>

                {{-- Secondary Articles --}}
                <div class="lg:col-span-5 space-y-4">
                    @foreach ($secondaryArticles as $article)
                        <x-card padding="sm" hover data-reveal data-reveal-delay="{{ ($loop->index + 1) * 90 }}" class="group">
                            <div class="flex gap-4 items-start">
                                @if ($article->thumbnailUrl())
                                    <a href="{{ route('articles.show', $article) }}" class="w-24 h-20 rounded-sm overflow-hidden border border-outline-variant shrink-0 bg-surface-container-low">
                                        <img
                                            src="{{ $article->thumbnailUrl() }}"
                                            alt="{{ $article->title }}"
                                            class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-[1.04]"
                                        >
                                    </a>
                                @endif
                                <div class="min-w-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2 text-body-sm text-on-surface-variant">
                                        <span class="font-label text-label-sm text-royal-blue">{{ $article->category?->name ?? 'Kajian' }}</span>
                                        @if ($article->published_at)
                                            <span class="tabular-nums">&middot; {{ $article->published_at->translatedFormat('d M Y') }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-headline text-title-md text-primary leading-snug">
                                        <a href="{{ route('articles.show', $article) }}" class="hover:text-royal-blue transition-colors duration-150 ease-out">
                                            {{ $article->title }}
                                        </a>
                                    </h3>
                                    <p class="font-body text-body-sm text-on-surface line-clamp-2">{{ $article->summary }}</p>
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- 5. Dark Navy Band: Pilar Pelayanan Hukum STH (contekan design.png) --}}
    <section class="bg-primary text-on-primary py-14 border-t border-accent/30">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="font-label text-label-sm text-accent uppercase tracking-wider">Pilar Pengabdian STH</span>
                <h2 class="font-headline text-headline-md text-on-primary">Komitmen Layanan &amp; Literasi Hukum</h2>
                <p class="font-body text-body-md text-accent-light">
                    Menghadirkan pendampingan hukum yang objektif, berbasis dasar hukum yang jelas, dan terbuka bagi masyarakat.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div data-reveal data-reveal-delay="0" class="p-6 rounded-md bg-deep-navy/45 border border-secondary/70 hover:border-accent/70 hover:bg-secondary/50 hover:-translate-y-0.5 transition-all duration-200 ease-out space-y-3">
                    <span class="material-symbols-outlined text-accent text-[26px]" aria-hidden="true">balance</span>
                    <h3 class="font-headline text-title-lg text-on-primary">Klinik Bantuan Hukum</h3>
                    <p class="font-body text-body-sm text-accent-light">Akses konsultasi dan telaah awal non-komersial bagi pencari keadilan.</p>
                </div>

                <div data-reveal data-reveal-delay="0" class="p-6 rounded-md bg-deep-navy/45 border border-secondary/70 hover:border-accent/70 hover:bg-secondary/50 hover:-translate-y-0.5 transition-all duration-200 ease-out space-y-3">
                    <span class="material-symbols-outlined text-accent text-[26px]" aria-hidden="true">menu_book</span>
                    <h3 class="font-headline text-title-lg text-on-primary">Kajian &amp; Peraturan</h3>
                    <p class="font-body text-body-sm text-accent-light">Setiap layanan dan artikel ditautkan dengan dasar peraturan perundang-undangan.</p>
                </div>

                <div data-reveal data-reveal-delay="0" class="p-6 rounded-md bg-deep-navy/45 border border-secondary/70 hover:border-accent/70 hover:bg-secondary/50 hover:-translate-y-0.5 transition-all duration-200 ease-out space-y-3">
                    <span class="material-symbols-outlined text-accent text-[26px]" aria-hidden="true">event_available</span>
                    <h3 class="font-headline text-title-lg text-on-primary">Penjadwalan Terstruktur</h3>
                    <p class="font-body text-body-sm text-accent-light">Permohonan konsultasi diverifikasi dan dijadwalkan secara transparan oleh tim klinik.</p>
                </div>

                <div data-reveal data-reveal-delay="0" class="p-6 rounded-md bg-deep-navy/45 border border-secondary/70 hover:border-accent/70 hover:bg-secondary/50 hover:-translate-y-0.5 transition-all duration-200 ease-out space-y-3">
                    <span class="material-symbols-outlined text-accent text-[26px]" aria-hidden="true">verified_user</span>
                    <h3 class="font-headline text-title-lg text-on-primary">Integritas &amp; Kerahasiaan</h3>
                    <p class="font-body text-body-sm text-accent-light">Menjunjung etika profesi hukum serta perlindungan kerahasiaan data pemohon.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Consultation CTA Band --}}
    <section class="bg-surface-container-low border-t border-outline-variant py-12">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div data-reveal class="bg-primary text-on-primary rounded-md border border-accent/40 p-6 sm:p-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div class="max-w-2xl space-y-2">
                    <h2 class="font-headline text-headline-md text-on-primary">Membutuhkan Pendampingan atau Konsultasi Hukum?</h2>
                    <p class="font-body text-body-md text-accent-light">
                        Ajukan permohonan konsultasi secara daring tanpa biaya pendaftaran. Tim Klinik Bantuan Hukum STH siap menelaah permohonan Anda.
                    </p>
                </div>
                <x-button :href="route('consultations.create')" variant="accent" size="lg" icon="arrow_forward" icon-position="right" class="shrink-0">
                    Ajukan Konsultasi Sekarang
                </x-button>
            </div>
        </div>
    </section>
@endsection
