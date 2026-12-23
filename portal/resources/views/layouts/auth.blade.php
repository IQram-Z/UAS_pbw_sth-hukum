<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk Portal Internal') — Sekolah Tinggi Hukum (STH)</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-surface text-on-surface font-body antialiased overflow-x-hidden">
    <div class="min-h-screen flex flex-col">
        {{-- Minimal White Top Bar --}}
        <header class="bg-surface border-b border-outline-variant">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-sm bg-primary flex items-center justify-center border border-accent shrink-0">
                        <span class="material-symbols-outlined text-accent text-[22px]" aria-hidden="true">balance</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-primary leading-tight truncate">Sekolah Tinggi Hukum</span>
                        <span class="font-label text-label-sm text-on-surface-variant truncate">Layanan &amp; Artikel Hukum</span>
                    </div>
                </a>

                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-on-surface hover:text-primary sth-link-underline transition-colors duration-150 ease-out shrink-0">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </header>

        {{-- Clean White 2-Column Layout with Distinct Asymmetric Editorial Collage --}}
        <main class="flex-1 flex items-center py-10 sm:py-14 lg:py-16">
            <div class="w-full max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                    {{-- Left Column: Minimalist Login Form --}}
                    <div class="lg:col-span-5 max-w-[440px] w-full mx-auto lg:mx-0">
                        @yield('content')
                    </div>

                    {{-- Right Column: Distinct Asymmetric 2-Tier Legal Editorial Frame --}}
                    <div class="lg:col-span-7 hidden sm:block">
                        <div class="max-w-[620px] mx-auto lg:ml-auto space-y-4">
                            {{-- Top Wide Frame: Classic Law Library --}}
                            <div class="group rounded-md overflow-hidden border border-outline-variant bg-surface-container-low sth-hero-panel-1 sth-card-hover">
                                <div class="aspect-[16/9] overflow-hidden">
                                    <img
                                        src="{{ asset('images/login-library.jpg') }}"
                                        alt="Perpustakaan Literatur Hukum STH"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                    >
                                </div>
                            </div>

                            {{-- Bottom Asymmetric Split: Marble Gavel + Institutional Seal Tile --}}
                            <div class="grid grid-cols-12 gap-4 items-stretch">
                                <div class="col-span-7 group rounded-md overflow-hidden border border-outline-variant bg-surface-container-low sth-hero-panel-2 sth-card-hover">
                                    <div class="aspect-[16/10] h-full overflow-hidden">
                                        <img
                                            src="{{ asset('images/login-gavel.jpg') }}"
                                            alt="Palu Hakim di Meja Marmer"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                        >
                                    </div>
                                </div>

                                <div class="col-span-5 rounded-md border border-outline-variant border-t-2 border-t-accent bg-surface-container-low p-5 flex flex-col justify-between sth-hero-panel-3 sth-card-hover">
                                    <div class="w-9 h-9 rounded-sm bg-primary flex items-center justify-center border border-accent">
                                        <span class="material-symbols-outlined text-accent text-[20px]" aria-hidden="true">verified_user</span>
                                    </div>
                                    <div class="space-y-1 pt-4">
                                        <p class="font-headline text-title-md text-primary leading-snug">
                                            Integritas &amp; Akses Keadilan
                                        </p>
                                        <p class="font-body text-body-sm text-on-surface-variant">
                                            Ruang kerja internal Admin &amp; Editor STH.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- Quiet Minimal Footer --}}
        <footer class="border-t border-outline-variant py-6">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant">
                <span>&copy; {{ date('Y') }} Sekolah Tinggi Hukum (STH)</span>
                <span>Portal Internal Admin &amp; Editor</span>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
