@extends('layouts.public')

@section('title', 'Akses Ditolak (403)')

@section('content')
    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="max-w-xl mx-auto">
            <x-card accent padding="lg" class="text-center space-y-5">
                <div class="w-14 h-14 mx-auto rounded-sm bg-error-container border border-error/20 flex items-center justify-center text-error">
                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">gpp_bad</span>
                </div>

                <div class="space-y-2">
                    <x-badge variant="error">HTTP 403 &mdash; Akses Ditolak</x-badge>
                    <h1 class="font-headline text-headline-md text-primary">Anda Tidak Memiliki Izin Mengakses Halaman Ini</h1>
                    <p class="font-body text-body-md text-on-surface-variant">
                        Modul yang Anda tuju dibatasi khusus untuk peran Administrator. Silakan kembali ke halaman sebelumnya atau ke Dashboard Internal.
                    </p>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                    @auth
                        <x-button :href="route('admin.dashboard')" variant="primary" icon="dashboard">
                            Kembali ke Dashboard
                        </x-button>
                    @endauth
                    <x-button :href="url('/')" variant="outline" icon="home">
                        Ke Beranda Publik
                    </x-button>
                </div>
            </x-card>
        </div>
    </section>
@endsection
