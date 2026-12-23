@extends('layouts.public')

@section('title', 'Indeks Artikel Hukum')

@section('content')
    <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            <span class="font-label text-label-sm text-accent uppercase tracking-wider">Publikasi Akademik STH</span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-primary">Indeks Artikel Hukum</h1>
            <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
                Telusuri artikel dan kajian hukum terindeks berdasarkan topik/kategori bidang hukum dan tahun publikasi.
            </p>
        </div>
    </section>

    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        {{-- Filter Form --}}
        <x-card>
            <form method="GET" action="{{ route('articles.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-5">
                    <x-input
                        label="Cari Artikel"
                        name="q"
                        :value="$search"
                        icon="search"
                        placeholder="Cari judul atau ringkasan artikel hukum..."
                    />
                </div>

                <div class="lg:col-span-4">
                    <x-select
                        label="Topik / Kategori Hukum"
                        name="kategori"
                        placeholder="Semua Kategori"
                        :selected="$categorySlug"
                        :options="$categories->pluck('name', 'slug')->all()"
                    />
                </div>

                <div class="lg:col-span-2">
                    <x-select
                        label="Tahun Terbit"
                        name="tahun"
                        placeholder="Semua Tahun"
                        :selected="$year"
                        :options="$availableYears->mapWithKeys(fn ($y) => [$y => (string) $y])->all()"
                    />
                </div>

                <div class="lg:col-span-1">
                    <x-button type="submit" variant="primary" class="w-full">Saring</x-button>
                </div>
            </form>

            @if ($search !== '' || $categorySlug !== '' || $year !== null)
                <div class="mt-4 pt-3 border-t border-outline-variant flex items-center justify-between gap-2">
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Menampilkan <span class="font-semibold text-primary tabular-nums">{{ $articles->total() }}</span> artikel sesuai filter.
                    </p>
                    <a href="{{ route('articles.index') }}" class="font-label text-label-sm text-primary hover:text-royal-blue underline">
                        Atur Ulang Filter
                    </a>
                </div>
            @endif
        </x-card>

        {{-- Listing --}}
        @if ($articles->isEmpty())
            <x-empty-state
                icon="article"
                title="Artikel hukum tidak ditemukan"
                description="Belum ada artikel hukum terpublikasi yang sesuai dengan filter pencarian Anda."
            >
                <x-button :href="route('articles.index')" variant="outline">Lihat Semua Artikel</x-button>
            </x-empty-state>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($articles as $article)
                    <x-card padding="none" hover data-reveal data-reveal-delay="{{ ($loop->index % 3) * 80 }}" class="group flex flex-col justify-between h-full overflow-hidden">
                        <div>
                            @if ($article->thumbnailUrl())
                                <a href="{{ route('articles.show', $article) }}" class="block aspect-[16/9] overflow-hidden border-b border-outline-variant bg-surface-container-low">
                                    <img
                                        src="{{ $article->thumbnailUrl() }}"
                                        alt="{{ $article->title }}"
                                        class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-[1.03]"
                                    >
                                </a>
                            @endif

                            <div class="p-5 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <x-badge variant="accent">{{ $article->category?->name ?? 'Kajian Hukum' }}</x-badge>
                                    @if ($article->published_at)
                                        <span class="font-body text-body-sm text-on-surface-variant tabular-nums">
                                            {{ $article->published_at->translatedFormat('d M Y') }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="font-headline text-title-lg text-primary">
                                    <a href="{{ route('articles.show', $article) }}" class="hover:text-royal-blue transition-colors duration-150 ease-out">
                                        {{ $article->title }}
                                    </a>
                                </h2>

                                <p class="font-body text-body-sm text-on-surface">{{ $article->summary }}</p>
                            </div>
                        </div>

                        <div class="px-5 py-4 border-t border-outline-variant bg-surface-container-low/50 flex items-center justify-between gap-3">
                            <span class="font-body text-body-sm text-on-surface-variant truncate">
                                {{ $article->author?->name ?? 'Redaksi STH' }}
                            </span>
                            <a href="{{ route('articles.show', $article) }}" class="group/link inline-flex items-center gap-1 font-label text-label-md text-primary hover:text-royal-blue transition-colors duration-150 ease-out shrink-0">
                                <span class="sth-link-underline">Baca Artikel</span>
                                <span class="material-symbols-outlined text-[16px] transition-transform duration-150 group-hover/link:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </x-card>
                @endforeach
            </div>

            @if ($articles->hasPages())
                <div class="pt-4">
                    {{ $articles->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
