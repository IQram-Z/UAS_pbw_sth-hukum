@extends('layouts.admin')

@section('title', 'Detail Permohonan Konsultasi')
@section('page-title', 'Tindak Lanjut Permohonan Konsultasi')

@section('content')
    @php
        $statusLabels = \App\Models\ConsultationRequest::statusLabels();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            <x-card accent padding="lg" class="space-y-4">
                <div class="border-b border-outline-variant pb-4 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-headline text-headline-sm text-primary">{{ $consultationRequest->topic }}</h2>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Diajukan {{ $consultationRequest->created_at->translatedFormat('d F Y, H:i') }} WIB
                        </p>
                    </div>
                    <x-badge variant="info">{{ $statusLabels[$consultationRequest->status] ?? $consultationRequest->status }}</x-badge>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-body text-body-sm">
                    <div>
                        <dt class="font-label text-label-md text-on-surface-variant">Nama Pemohon</dt>
                        <dd class="text-on-surface-strong font-medium mt-0.5">{{ $consultationRequest->applicant_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-md text-on-surface-variant">Email</dt>
                        <dd class="text-on-surface mt-0.5">{{ $consultationRequest->applicant_email }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-md text-on-surface-variant">Telepon / WhatsApp</dt>
                        <dd class="text-on-surface tabular-nums mt-0.5">{{ $consultationRequest->applicant_phone }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-md text-on-surface-variant">Layanan Terkait</dt>
                        <dd class="text-on-surface mt-0.5">{{ $consultationRequest->legalService?->title ?? 'Konsultasi Umum' }}</dd>
                    </div>
                </dl>

                <div class="pt-4 border-t border-outline-variant space-y-2">
                    <h3 class="font-label text-label-md text-on-surface-strong">Uraian Permasalahan Pemohon</h3>
                    <p class="font-body text-body-md text-on-surface whitespace-pre-line">{{ $consultationRequest->description }}</p>
                </div>
            </x-card>
        </div>

        <div class="lg:col-span-5">
            <x-card padding="lg" class="space-y-5">
                <div class="border-b border-outline-variant pb-3">
                    <h2 class="font-headline text-title-lg text-primary">Pembaruan Status &amp; Jadwal</h2>
                    @if ($consultationRequest->handler)
                        <p class="font-body text-body-sm text-on-surface-variant mt-1">
                            Terakhir ditangani oleh: {{ $consultationRequest->handler->name }}
                        </p>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.consultations.update', $consultationRequest) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <x-select
                        label="Status Tindak Lanjut"
                        name="status"
                        required
                        :selected="$consultationRequest->status"
                        :options="$statusLabels"
                    />

                    <x-input
                        label="Tanggal Jadwal Konsultasi"
                        name="preferred_schedule"
                        type="date"
                        :value="$consultationRequest->preferred_schedule ? $consultationRequest->preferred_schedule->toDateString() : ''"
                    />

                    <x-textarea
                        label="Catatan Tindak Lanjut Internal"
                        name="admin_notes"
                        rows="4"
                        :value="$consultationRequest->admin_notes ?? ''"
                        placeholder="Catat hasil verifikasi, jadwal pasti, atau rekomendasi tindak lanjut..."
                    />

                    <div class="pt-3 border-t border-outline-variant flex items-center justify-between gap-3">
                        <x-button :href="route('admin.consultations.index')" variant="outline">Kembali</x-button>
                        <x-button type="submit" variant="primary" icon="save">Simpan Tindak Lanjut</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
@endsection
