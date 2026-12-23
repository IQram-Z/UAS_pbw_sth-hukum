@extends('layouts.public')

@section('title', 'Direktori Layanan Bantuan Hukum')

@section('content')
    <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            <span class="font-label text-label-sm text-accent uppercase tracking-wider">Klinik Bantuan Hukum STH</span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-primary">Direktori Layanan Bantuan Hukum</h1>
            <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
                Cari dan saring layanan bantuan hukum berdasarkan bidang hukum, jenis layanan, dan status ketersediaan pelayanan.
            </p>
        </div>
    </section>

    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        {{-- Filter Form --}}
        <x-card>
            <form method="GET" action="{{ route('services.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-4">
                    <x-input
                        label="Kata Kunci"
                        name="q"
                        :value="$search"
                        icon="search"
                        placeholder="Cari judul atau ringkasan layanan..."
                    />
                </div>

                <div class="lg:col-span-3">
                    <x-select
                        label="Bidang Hukum"
                        name="kategori"
                        placeholder="Semua Bidang Hukum"
                        :selected="$categorySlug"
                        :options="$categories->pluck('name', 'slug')->all()"
                    />
                </div>

                <div class="lg:col-span-2">
                    <x-select
                        label="Jenis Layanan"
                        name="jenis"
                        placeholder="Semua Jenis"
                        :selected="$serviceType"
                        :options="$serviceTypes->mapWithKeys(fn ($t) => [$t => $t])->all()"
                    />
                </div>

                <div class="lg:col-span-2">
                    <x-select
                        label="Ketersediaan"
                        name="ketersediaan"
                        placeholder="Semua Status"
                        :selected="$availability"
                        :options="[
                            \App\Models\LegalService::AVAILABILITY_AVAILABLE => 'Tersedia',
                            \App\Models\LegalService::AVAILABILITY_LIMITED => 'Terbatas',
                            \App\Models\LegalService::AVAILABILITY_CLOSED => 'Ditutup',
                        ]"
                    />
                </div>

                <div class="lg:col-span-1 flex gap-2">
                    <x-button type="submit" variant="primary" class="w-full">Cari</x-button>
                </div>
            </form>

            @if ($search !== '' || $categorySlug !== '' || $serviceType !== '' || $availability !== '')
                <div class="mt-4 pt-3 border-t border-outline-variant flex items-center justify-between gap-2">
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Menampilkan <span class="font-semibold text-primary tabular-nums">{{ $services->total() }}</span> layanan sesuai filter.
                    </p>
                    <a href="{{ route('services.index') }}" class="font-label text-label-sm text-primary hover:text-royal-blue underline">
                        Atur Ulang Filter
                    </a>
                </div>
            @endif
        </x-card>

        {{-- Listing --}}
        @if ($services->isEmpty())
            <x-empty-state
                icon="search_off"
                title="Layanan tidak ditemukan"
                description="Tidak ada layanan bantuan hukum yang cocok dengan kriteria pencarian Anda. Silakan ubah atau atur ulang filter."
            >
                <x-button :href="route('services.index')" variant="outline">Tampilkan Semua Layanan</x-button>
            </x-empty-state>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($services as $service)
                    @php
                        $availabilityVariant = match ($service->availability_status) {
                            \App\Models\LegalService::AVAILABILITY_AVAILABLE => 'success',
                            \App\Models\LegalService::AVAILABILITY_LIMITED => 'warning',
                            \App\Models\LegalService::AVAILABILITY_CLOSED => 'error',
                            default => 'neutral',
                        };
                    @endphp
                    <x-card padding="none" accent hover data-reveal data-reveal-delay="{{ ($loop->index % 3) * 80 }}" class="group flex flex-col justify-between h-full overflow-hidden">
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

                                <h2 class="font-headline text-title-lg text-primary">
                                    <a href="{{ route('services.show', $service) }}" class="hover:text-royal-blue transition-colors duration-150 ease-out">
                                        {{ $service->title }}
                                    </a>
                                </h2>

                                @if ($service->service_type)
                                    <p class="font-label text-label-sm text-on-surface-variant">{{ $service->service_type }}</p>
                                @endif

                                <p class="font-body text-body-sm text-on-surface">{{ $service->summary }}</p>
                            </div>
                        </div>

                        <div class="px-5 py-4 border-t border-outline-variant bg-surface-container-low/50 flex items-center justify-between gap-3">
                            <a href="{{ route('services.show', $service) }}" class="group/link inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-royal-blue transition-colors duration-150 ease-out">
                                <span class="sth-link-underline">Lihat Detail Layanan</span>
                                <span class="material-symbols-outlined text-[16px] transition-transform duration-150 group-hover/link:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </a>
                            <a href="{{ route('consultations.create', ['layanan' => $service->slug]) }}" class="font-label text-label-sm text-on-accent bg-accent-light/50 hover:bg-accent hover:text-on-accent px-2.5 py-1 rounded-sm transition-colors duration-150 ease-out">
                                Konsultasi
                            </a>
                        </div>
                    </x-card>
                @endforeach
            </div>

            @if ($services->hasPages())
                <div class="pt-4">
                    {{ $services->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
