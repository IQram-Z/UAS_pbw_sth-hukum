<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Internal') — STH Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-surface-container-low text-on-surface font-body antialiased overflow-x-hidden">
    @php
        $user = auth()->user();
        $isAdmin = $user && (($user->role ?? null) === 'admin');
        $roleLabel = $isAdmin ? 'Admin' : 'Editor';

        $adminMenu = [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'href' => url('/admin'), 'active' => request()->is('admin')],
            ['label' => 'Layanan & Artikel Hukum', 'icon' => 'gavel', 'href' => url('/admin/layanan-artikel'), 'active' => request()->is('admin/layanan-artikel*')],
            ['label' => 'Kategori Hukum', 'icon' => 'category', 'href' => url('/admin/kategori'), 'active' => request()->is('admin/kategori*')],
            ['label' => 'Referensi Hukum', 'icon' => 'menu_book', 'href' => url('/admin/referensi'), 'active' => request()->is('admin/referensi*')],
            ['label' => 'Permohonan Konsultasi', 'icon' => 'inbox', 'href' => url('/admin/konsultasi'), 'active' => request()->is('admin/konsultasi*')],
        ];
    @endphp

    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col lg:flex-row">
        {{-- Mobile Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-deep-navy/60 lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Deep Navy Sidebar (#0D1B2A) --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-deep-navy text-on-deep-navy shrink-0 flex flex-col justify-between border-r border-secondary/40 transition-transform duration-200 lg:static"
        >
            <div>
                <div class="h-16 px-5 flex items-center justify-between border-b border-secondary/40">
                    <a href="{{ url('/admin') }}" class="flex items-center gap-3 min-w-0">
                        <span class="material-symbols-outlined text-accent text-[22px]" aria-hidden="true">balance</span>
                        <span class="font-headline text-title-md text-on-deep-navy truncate">STH Admin</span>
                    </a>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        aria-label="Tutup sidebar"
                        class="lg:hidden p-1 rounded-sm text-accent-light hover:text-on-deep-navy"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <nav aria-label="Navigasi Dashboard" class="p-3 space-y-1">
                    @foreach ($adminMenu as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @class([
                                'flex items-center gap-3 px-3 py-2.5 rounded-sm transition-colors duration-150 ease-out',
                                'bg-primary text-on-primary font-label text-label-md border-l-2 border-accent' => $item['active'],
                                'text-accent-light hover:bg-secondary/40 hover:text-on-deep-navy font-body text-body-sm' => ! $item['active'],
                            ])
                        >
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    @if ($isAdmin)
                        <div class="pt-3 mt-3 border-t border-secondary/40">
                            <span class="px-3 font-label text-label-sm text-accent uppercase tracking-wider">Khusus Admin</span>
                            <a
                                href="{{ url('/admin/pengguna') }}"
                                @class([
                                    'mt-1 flex items-center gap-3 px-3 py-2.5 rounded-sm transition-colors duration-150 ease-out',
                                    'bg-primary text-on-primary font-label text-label-md border-l-2 border-accent' => request()->is('admin/pengguna*'),
                                    'text-accent-light hover:bg-secondary/40 hover:text-on-deep-navy font-body text-body-sm' => ! request()->is('admin/pengguna*'),
                                ])
                            >
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">manage_accounts</span>
                                <span>Manajemen Pengguna</span>
                            </a>
                        </div>
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-secondary/40 space-y-3">
                <a href="{{ url('/') }}" class="flex items-center gap-2 font-body text-body-sm text-accent-light hover:text-on-deep-navy transition-colors duration-150 ease-out">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">public</span>
                    <span>Lihat Halaman Publik</span>
                </a>

                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 font-label text-label-md text-accent-light hover:text-on-deep-navy transition-colors duration-150 ease-out">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                            <span>Keluar Sesi</span>
                        </button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="flex items-center gap-2 font-label text-label-md text-accent-light hover:text-on-deep-navy transition-colors duration-150 ease-out">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar Sesi</span>
                    </a>
                @endif
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="h-16 bg-surface border-b border-outline-variant px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-sm border border-outline-variant text-primary hover:bg-surface-container-low"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="font-headline text-title-lg text-primary truncate">@yield('page-title', 'Dashboard Internal')</h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    @if ($user)
                        <x-badge variant="info">Peran: {{ $roleLabel }}</x-badge>
                        <span class="hidden sm:inline font-body text-body-sm text-on-surface">{{ $user->name }}</span>
                    @endif
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 space-y-6">
                @if (session('success'))
                    <x-alert variant="success" :message="session('success')" />
                @endif
                @if (session('warning'))
                    <x-alert variant="warning" :message="session('warning')" />
                @endif
                @if (session('error'))
                    <x-alert variant="error" :message="session('error')" />
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
