@extends('layouts.admin')

@section('title', 'Dashboard Internal')
@section('page-title', 'Ringkasan Portal Layanan & Artikel Hukum')

@section('content')
    @php
        $totalContent = $stats['services_total'] + $stats['articles_total'];
        $publishedTotal = $stats['services_published'] + $stats['articles_published'];
        $publishedPercent = $totalContent > 0 ? (int) round(($publishedTotal / $totalContent) * 100) : 0;
        $statusLabels = \App\Models\ConsultationRequest::statusLabels();
    @endphp

    {{-- Summary Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <x-card accent hover>
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-on-surface-variant">Layanan Bantuan Hukum</span>
                <span class="material-symbols-outlined text-[20px] text-accent" aria-hidden="true">gavel</span>
            </div>
            <p class="font-headline text-headline-md text-primary tabular-nums mt-1">{{ $stats['services_total'] }}</p>
            <p class="font-body text-body-sm text-on-surface-variant mt-1">
                {{ $stats['services_published'] }} terpublikasi
            </p>
        </x-card>

        <x-card accent hover>
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-on-surface-variant">Artikel Hukum</span>
                <span class="material-symbols-outlined text-[20px] text-accent" aria-hidden="true">article</span>
            </div>
            <p class="font-headline text-headline-md text-primary tabular-nums mt-1">{{ $stats['articles_total'] }}</p>
            <p class="font-body text-body-sm text-on-surface-variant mt-1">
                {{ $stats['articles_published'] }} terpublikasi &middot; {{ $stats['drafts_total'] }} draf
            </p>
        </x-card>

        <x-card hover>
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-on-surface-variant">Kategori &amp; Referensi</span>
                <span class="material-symbols-outlined text-[20px] text-royal-blue" aria-hidden="true">menu_book</span>
            </div>
            <p class="font-headline text-headline-md text-primary tabular-nums mt-1">{{ $stats['categories_total'] }}</p>
            <p class="font-body text-body-sm text-on-surface-variant mt-1">
                {{ $stats['references_total'] }} dasar hukum terdaftar
            </p>
        </x-card>

        <x-card hover>
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-on-surface-variant">Permohonan Konsultasi</span>
                <span class="material-symbols-outlined text-[20px] text-warning" aria-hidden="true">inbox</span>
            </div>
            <p class="font-headline text-headline-md text-primary tabular-nums mt-1">{{ $stats['consultations_total'] }}</p>
            <p class="font-body text-body-sm text-on-surface-variant mt-1">
                {{ $stats['consultations_pending'] }} menunggu verifikasi
            </p>
        </x-card>
    </div>

    {{-- Quick Actions + Publication Ratio --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <x-card class="lg:col-span-8 space-y-3">
            <h2 class="font-headline text-title-lg text-primary">Aksi Cepat Pengelola</h2>
            <div class="flex flex-wrap gap-2.5">
                <x-button :href="route('admin.legal-services.create')" variant="primary" size="sm" icon="add">
                    Tambah Layanan / Artikel
                </x-button>
                <x-button :href="route('admin.consultations.index')" variant="accent" size="sm" icon="inbox">
                    Tindak Lanjut Konsultasi
                </x-button>
                <x-button :href="route('admin.references.create')" variant="outline" size="sm" icon="menu_book">
                    Tambah Dasar Hukum
                </x-button>
                <x-button :href="route('admin.categories.create')" variant="outline" size="sm" icon="category">
                    Tambah Kategori
                </x-button>
                @if (auth()->user()?->isAdmin())
                    <x-button :href="route('admin.users.index')" variant="outline" size="sm" icon="manage_accounts">
                        Manajemen Pengguna
                    </x-button>
                @endif
            </div>
        </x-card>

        <x-card class="lg:col-span-4 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-title-lg text-primary">Rasio Publikasi</h2>
                <span class="font-label text-label-md text-primary tabular-nums">{{ $publishedPercent }}%</span>
            </div>
            <div class="w-full h-2.5 rounded-sm bg-surface-container overflow-hidden border border-outline-variant">
                <div class="h-full bg-primary transition-all duration-300" style="width: {{ $publishedPercent }}%"></div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                {{ $publishedTotal }} dari {{ $totalContent }} entri konten telah dipublikasikan.
            </p>
        </x-card>
    </div>

    {{-- Interactive Tabs: Recent Contents & Recent Consultations --}}
    <div x-data="{ activeTab: 'contents' }">
        <x-card padding="none">
            <x-slot:header>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-2 border-b sm:border-b-0 border-outline-variant pb-2 sm:pb-0">
                        <button
                            type="button"
                            @click="activeTab = 'contents'"
                            :class="activeTab === 'contents' ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:bg-surface-container-low'"
                            class="px-3.5 py-2 rounded-sm border font-label text-label-md transition-colors duration-150 ease-out"
                        >
                            Konten Terbaru ({{ $recentContents->count() }})
                        </button>
                        <button
                            type="button"
                            @click="activeTab = 'consultations'"
                            :class="activeTab === 'consultations' ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:bg-surface-container-low'"
                            class="px-3.5 py-2 rounded-sm border font-label text-label-md transition-colors duration-150 ease-out"
                        >
                            Konsultasi Masuk ({{ $recentConsultations->count() }})
                        </button>
                    </div>

                    <a
                        x-show="activeTab === 'contents'"
                        href="{{ route('admin.legal-services.index') }}"
                        class="font-label text-label-md text-primary hover:text-royal-blue"
                    >
                        Kelola Semua Konten &rarr;
                    </a>
                    <a
                        x-show="activeTab === 'consultations'"
                        x-cloak
                        href="{{ route('admin.consultations.index') }}"
                        class="font-label text-label-md text-primary hover:text-royal-blue"
                    >
                        Kelola Semua Konsultasi &rarr;
                    </a>
                </div>
            </x-slot:header>

            {{-- Tab 1: Recent Contents --}}
            <div x-show="activeTab === 'contents'">
                @if ($recentContents->isEmpty())
                    <div class="p-6">
                        <x-empty-state
                            icon="gavel"
                            title="Belum ada layanan atau artikel"
                            description="Tambahkan layanan bantuan hukum atau artikel hukum melalui modul pengelolaan konten."
                        />
                    </div>
                @else
                    <x-table caption="Daftar pembaruan konten hukum terakhir" class="border-0 rounded-none">
                        <x-slot:head>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Judul &amp; Slug</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Jenis</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Kategori</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong text-right">Aksi</th>
                        </x-slot:head>

                        @foreach ($recentContents as $item)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-4 py-3.5">
                                    <div class="font-title text-title-sm text-on-surface-strong">{{ $item->title }}</div>
                                    <div class="font-body text-body-sm text-on-surface-variant">{{ $item->slug }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <x-badge :variant="$item->type === \App\Models\LegalService::TYPE_SERVICE ? 'info' : 'accent'">
                                        {{ $item->type === \App\Models\LegalService::TYPE_SERVICE ? 'Layanan' : 'Artikel' }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-sm text-on-surface">
                                    {{ $item->category?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($item->status === \App\Models\LegalService::STATUS_PUBLISHED)
                                        <x-badge variant="success" dot>Terpublikasi</x-badge>
                                    @else
                                        <x-badge variant="neutral" dot>Draf</x-badge>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <x-button :href="route('admin.legal-services.edit', $item)" variant="outline" size="sm">Ubah</x-button>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </div>

            {{-- Tab 2: Recent Consultations --}}
            <div x-show="activeTab === 'consultations'" x-cloak>
                @if ($recentConsultations->isEmpty())
                    <div class="p-6">
                        <x-empty-state
                            icon="inbox"
                            title="Belum ada permohonan konsultasi"
                            description="Permohonan konsultasi dari masyarakat akan tampil di sini."
                        />
                    </div>
                @else
                    <x-table caption="Daftar permohonan konsultasi terbaru" class="border-0 rounded-none">
                        <x-slot:head>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Pemohon</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Topik</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong text-right">Aksi</th>
                        </x-slot:head>

                        @foreach ($recentConsultations as $consultation)
                            @php
                                $badgeVariant = match ($consultation->status) {
                                    \App\Models\ConsultationRequest::STATUS_PENDING => 'warning',
                                    \App\Models\ConsultationRequest::STATUS_SCHEDULED, \App\Models\ConsultationRequest::STATUS_IN_PROGRESS => 'info',
                                    \App\Models\ConsultationRequest::STATUS_COMPLETED => 'success',
                                    \App\Models\ConsultationRequest::STATUS_REJECTED => 'error',
                                    default => 'neutral',
                                };
                            @endphp
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-4 py-3.5">
                                    <div class="font-title text-title-sm text-on-surface-strong">{{ $consultation->applicant_name }}</div>
                                    <div class="font-body text-body-sm text-on-surface-variant">{{ $consultation->applicant_email }}</div>
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-sm text-on-surface">{{ $consultation->topic }}</td>
                                <td class="px-4 py-3.5">
                                    <x-badge :variant="$badgeVariant" dot>{{ $statusLabels[$consultation->status] ?? $consultation->status }}</x-badge>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <x-button :href="route('admin.consultations.show', $consultation)" variant="outline" size="sm">Tindak Lanjut</x-button>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </div>
        </x-card>
    </div>
@endsection
