@extends('layouts.admin')

@section('title', 'Permohonan Konsultasi')
@section('page-title', 'Permohonan Konsultasi Hukum Masuk')

@section('content')
    @php
        $statusLabels = \App\Models\ConsultationRequest::statusLabels();
    @endphp

    <x-card>
        <form method="GET" action="{{ route('admin.consultations.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            <div class="sm:col-span-6">
                <x-input label="Cari Pemohon / Topik" name="q" :value="$search" icon="search" placeholder="Nama pemohon, email, atau topik..." />
            </div>
            <div class="sm:col-span-4">
                <x-select label="Status Tindak Lanjut" name="status" placeholder="Semua Status" :selected="$status" :options="$statusLabels" />
            </div>
            <div class="sm:col-span-2">
                <x-button type="submit" variant="primary" class="w-full">Saring</x-button>
            </div>
        </form>
    </x-card>

    <x-card padding="none">
        <x-slot:header>
            <div>
                <h2 class="font-headline text-title-lg text-primary">Daftar Permohonan Konsultasi</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Tinjau berkas permohonan masuk dan perbarui jadwal atau status tindak lanjutnya.</p>
            </div>
        </x-slot:header>

        @if ($consultations->isEmpty())
            <div class="p-6">
                <x-empty-state icon="inbox" title="Belum ada permohonan konsultasi" description="Permohonan konsultasi yang diajukan masyarakat akan tampil di sini." />
            </div>
        @else
            <x-table caption="Daftar permohonan konsultasi hukum" class="border-0 rounded-none">
                <x-slot:head>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Pemohon</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Topik &amp; Layanan</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Jadwal Usulan</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Status</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong text-right">Aksi</th>
                </x-slot:head>

                @foreach ($consultations as $item)
                    @php
                        $badgeVariant = match ($item->status) {
                            \App\Models\ConsultationRequest::STATUS_PENDING => 'warning',
                            \App\Models\ConsultationRequest::STATUS_SCHEDULED, \App\Models\ConsultationRequest::STATUS_IN_PROGRESS => 'info',
                            \App\Models\ConsultationRequest::STATUS_COMPLETED => 'success',
                            \App\Models\ConsultationRequest::STATUS_REJECTED => 'error',
                            default => 'neutral',
                        };
                    @endphp
                    <tr class="hover:bg-surface-container-low">
                        <td class="px-4 py-3.5">
                            <div class="font-title text-title-sm text-on-surface-strong">{{ $item->applicant_name }}</div>
                            <div class="font-body text-body-sm text-on-surface-variant">{{ $item->applicant_email }}</div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="font-body text-body-sm text-on-surface-strong">{{ $item->topic }}</div>
                            <div class="font-body text-body-sm text-on-surface-variant">{{ $item->legalService?->title ?? 'Konsultasi Umum' }}</div>
                        </td>
                        <td class="px-4 py-3.5 font-body text-body-sm text-on-surface tabular-nums">
                            {{ $item->preferred_schedule ? $item->preferred_schedule->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td class="px-4 py-3.5">
                            <x-badge :variant="$badgeVariant" dot>{{ $statusLabels[$item->status] ?? $item->status }}</x-badge>
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-button :href="route('admin.consultations.show', $item)" variant="outline" size="sm">Tindak Lanjut</x-button>
                                <form method="POST" action="{{ route('admin.consultations.destroy', $item) }}" onsubmit="return confirm('Hapus permohonan konsultasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            @if ($consultations->hasPages())
                <x-slot:footer>{{ $consultations->links() }}</x-slot:footer>
            @endif
        @endif
    </x-card>
@endsection
