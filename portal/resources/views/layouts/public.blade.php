<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sekolah Tinggi Hukum (STH)') — Layanan &amp; Artikel Hukum</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-surface text-on-surface font-body antialiased overflow-x-hidden">
    <div
        x-data="{ mobileMenuOpen: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 12"
        class="min-h-screen flex flex-col"
    >
        {{-- Sticky White Header --}}
        <header
            :class="scrolled ? 'border-outline shadow-[0_6px_18px_-14px_rgba(20,43,73,0.35)]' : 'border-outline-variant'"
            class="sticky top-0 z-40 bg-surface border-b transition-all duration-200"
        >
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
                {{-- Brand --}}
                <a href="{{ url('/') }}" class="flex items-center gap-3 min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue rounded-sm">
                    <div class="w-10 h-10 rounded-sm bg-primary flex items-center justify-center border border-accent shrink-0">
                        <span class="material-symbols-outlined text-accent text-[22px]" aria-hidden="true">balance</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-primary leading-tight truncate">Sekolah Tinggi Hukum</span>
                        <span class="font-label text-label-sm text-on-surface-variant truncate">Layanan &amp; Artikel Hukum</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                @php
                    $navItems = [
                        ['label' => 'Beranda', 'href' => url('/'), 'active' => request()->is('/')],
                        ['label' => 'Layanan Hukum', 'href' => url('/layanan'), 'active' => request()->is('layanan*')],
                        ['label' => 'Artikel Hukum', 'href' => url('/artikel'), 'active' => request()->is('artikel*')],
                        ['label' => 'Konsultasi', 'href' => url('/konsultasi'), 'active' => request()->is('konsultasi*')],
                        ['label' => 'Profil Klinik', 'href' => url('/profil'), 'active' => request()->is('profil*')],
                    ];
                @endphp
                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-6">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @class([
                                'font-label text-label-lg py-1 transition-colors duration-150 ease-out',
                                'text-primary border-b-2 border-accent' => $item['active'],
                                'text-on-surface hover:text-primary sth-link-underline' => ! $item['active'],
                            ])
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                {{-- Actions + Mobile Toggle --}}
                <div class="flex items-center gap-3 shrink-0">
                    <a
                        href="{{ url('/konsultasi') }}"
                        class="hidden sm:inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-sm bg-accent text-on-accent hover:bg-accent-light font-label text-label-lg transition-colors duration-150 ease-out"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">gavel</span>
                        <span>Ajukan Konsultasi</span>
                    </a>

                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="public-mobile-menu"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-sm border border-outline-variant text-primary hover:bg-surface-container-low transition-colors duration-150 ease-out"
                    >
                        <span class="material-symbols-outlined text-[22px]" x-text="mobileMenuOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
                    </button>
                </div>
            </div>

            {{-- Mobile Drawer (360px ready) --}}
            <div
                id="public-mobile-menu"
                x-show="mobileMenuOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150 ease-out"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1"
                class="lg:hidden bg-surface border-t border-outline-variant"
            >
                <nav aria-label="Navigasi Seluler" class="px-4 py-4 space-y-1">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @click="mobileMenuOpen = false"
                            @class([
                                'block px-3 py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150 ease-out',
                                'bg-primary-container text-primary border-l-2 border-accent' => $item['active'],
                                'text-on-surface hover:bg-surface-container-low hover:text-primary' => ! $item['active'],
                            ])
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <div class="pt-3 mt-2 border-t border-outline-variant">
                        <a
                            href="{{ url('/konsultasi') }}"
                            @click="mobileMenuOpen = false"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-sm bg-accent text-on-accent hover:bg-accent-light font-label text-label-lg transition-colors duration-150 ease-out"
                        >
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">gavel</span>
                            <span>Ajukan Konsultasi</span>
                        </a>
                    </div>
                </nav>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1">
            @yield('content')
        </main>

        {{-- Footer Deep Navy (#0D1B2A) --}}
        <footer class="bg-deep-navy text-on-deep-navy pt-12 pb-8 border-t border-accent/30">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-secondary/40">
                    <div>
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="material-symbols-outlined text-accent text-[24px]" aria-hidden="true">balance</span>
                            <span class="font-headline text-title-lg text-on-deep-navy">Sekolah Tinggi Hukum</span>
                        </div>
                        <p class="font-body text-body-sm text-accent-light mb-4">
                            Pusat layanan bantuan hukum non-komersial dan publikasi artikel hukum Sekolah Tinggi Hukum.
                        </p>
                        <a href="{{ url('/login') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-accent hover:text-accent-light transition-colors duration-150 ease-out">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">lock</span>
                            <span>Portal Internal Admin/Editor</span>
                        </a>
                    </div>

                    <div>
                        <h3 class="font-title text-title-sm text-on-deep-navy mb-4">Layanan Bantuan Hukum</h3>
                        <ul class="space-y-2.5 font-body text-body-sm text-accent-light">
                            <li><a href="{{ url('/layanan') }}" class="hover:text-on-deep-navy transition-colors duration-150 ease-out">Direktori Layanan Hukum</a></li>
                            <li><a href="{{ url('/konsultasi') }}" class="hover:text-on-deep-navy transition-colors duration-150 ease-out">Pengajuan Konsultasi</a></li>
                            <li><a href="{{ url('/profil') }}" class="hover:text-on-deep-navy transition-colors duration-150 ease-out">Alur &amp; Syarat Bantuan Hukum</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="font-title text-title-sm text-on-deep-navy mb-4">Publikasi Hukum</h3>
                        <ul class="space-y-2.5 font-body text-body-sm text-accent-light">
                            <li><a href="{{ url('/artikel') }}" class="hover:text-on-deep-navy transition-colors duration-150 ease-out">Indeks Artikel Hukum</a></li>
                            <li><a href="{{ url('/profil') }}" class="hover:text-on-deep-navy transition-colors duration-150 ease-out">Profil Klinik Hukum STH</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="font-title text-title-sm text-on-deep-navy mb-4">Kontak Klinik Hukum</h3>
                        <ul class="space-y-2.5 font-body text-body-sm text-accent-light">
                            <li>Jl. Dharma Hukum No. 45, Jakarta Pusat 10110</li>
                            <li class="tabular-nums">Telp: (021) 345-8900</li>
                            <li>Email: klinik@sth.ac.id</li>
                            <li>Jam Layanan: Senin–Jumat, 08.30–16.00 WIB</li>
                        </ul>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 font-body text-body-sm text-accent-light">
                    <p>&copy; {{ date('Y') }} Sekolah Tinggi Hukum (STH). Seluruh hak cipta dilindungi.</p>
                    <p>Layanan Bantuan Hukum Non-Komersial</p>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
