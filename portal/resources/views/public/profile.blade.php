@extends('layouts.public')

@section('title', 'Profil Klinik Bantuan Hukum STH')

@section('content')
    <section class="bg-primary text-on-primary border-b border-accent/40 py-12 sm:py-16">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            <span class="font-label text-label-sm text-accent uppercase tracking-wider">Sekolah Tinggi Hukum (STH)</span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-primary max-w-3xl">
                Profil Klinik Bantuan Hukum &amp; Panduan Layanan
            </h1>
            <p class="font-body text-body-lg text-accent-light max-w-3xl">
                Unit pengabdian masyarakat Sekolah Tinggi Hukum yang menyelenggarakan konsultasi bantuan hukum non-komersial serta penyebarluasan literasi hukum melalui artikel terindeks.
            </p>
        </div>
    </section>

    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        {{-- Alur & Batasan Layanan --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-6" data-reveal>
                <div class="border border-outline-variant rounded-md overflow-hidden bg-surface-container-low">
                    <img
                        src="{{ asset('images/clinic-consultation.jpg') }}"
                        alt="Ruang Pusat Riset dan Klinik Bantuan Hukum STH"
                        class="w-full h-64 sm:h-72 object-cover"
                    >
                </div>

                <x-card accent padding="lg" class="space-y-4">
                    <h2 class="font-headline text-headline-sm text-primary">Mandat &amp; Ruang Lingkup Klinik</h2>
                    <p class="font-body text-body-md text-on-surface">
                        Klinik Bantuan Hukum STH memfasilitasi masyarakat pencari keadilan melalui pemberian informasi hukum, konsultasi awal, pendampingan non-litigasi, serta penyusunan kajian hukum yang mudah diakses.
                    </p>
                    <p class="font-body text-body-md text-on-surface">
                        Seluruh layanan pada portal ini diselenggarakan secara non-komersial tanpa sistem pembayaran daring dan bukan merupakan layanan pendaftaran perkara resmi pengadilan (e-court).
                    </p>
                </x-card>

                <x-card padding="lg" class="space-y-4">
                    <h2 class="font-headline text-headline-sm text-primary">Bidang Hukum yang Ditangani</h2>
                    @if ($categories->isEmpty())
                        <p class="font-body text-body-sm text-on-surface-variant">Daftar bidang hukum sedang diperbarui.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($categories as $category)
                                <div class="p-4 rounded-sm bg-surface-container-low border border-outline-variant space-y-1">
                                    <h3 class="font-title text-title-sm text-primary">{{ $category->name }}</h3>
                                    @if ($category->description)
                                        <p class="font-body text-body-sm text-on-surface-variant">{{ $category->description }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            </div>

            <div class="lg:col-span-5 space-y-6" data-reveal data-reveal-delay="120">
                <x-card padding="lg" class="space-y-4">
                    <h2 class="font-headline text-headline-sm text-primary">Informasi &amp; Kontak Resmi</h2>
                    <dl class="space-y-3 font-body text-body-sm">
                        <div class="border-b border-outline-variant pb-3">
                            <dt class="font-label text-label-md text-on-surface-strong">Alamat Klinik Hukum</dt>
                            <dd class="text-on-surface mt-0.5">Gedung Klinik Hukum Lt. 1, Jl. Dharma Hukum No. 45, Jakarta Pusat 10110</dd>
                        </div>
                        <div class="border-b border-outline-variant pb-3">
                            <dt class="font-label text-label-md text-on-surface-strong">Jam Operasional</dt>
                            <dd class="text-on-surface mt-0.5">Senin–Jumat, 08.30–16.00 WIB (kecuali hari libur nasional)</dd>
                        </div>
                        <div class="border-b border-outline-variant pb-3">
                            <dt class="font-label text-label-md text-on-surface-strong">Telepon &amp; Email</dt>
                            <dd class="text-on-surface mt-0.5 tabular-nums">(021) 345-8900 &middot; klinik@sth.ac.id</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-md text-on-surface-strong">Biaya Layanan</dt>
                            <dd class="text-on-surface mt-0.5">Gratis / Non-Komersial</dd>
                        </div>
                    </dl>

                    <div class="pt-2">
                        <x-button :href="route('consultations.create')" variant="accent" icon="gavel" class="w-full">
                            Ajukan Konsultasi Sekarang
                        </x-button>
                    </div>
                </x-card>
            </div>
        </div>
    </section>
@endsection
