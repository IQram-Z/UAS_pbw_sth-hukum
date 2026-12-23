@extends('layouts.public')

@section('title', 'Permohonan Konsultasi Hukum')

@section('content')
    <section class="bg-surface-container-low border-b border-outline-variant py-10">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            <span class="font-label text-label-sm text-accent uppercase tracking-wider">Klinik Bantuan Hukum STH</span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-primary">Permohonan Konsultasi Hukum</h1>
            <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
                Ajukan permohonan konsultasi atau penjadwalan bantuan hukum non-komersial. Tidak ada biaya pendaftaran atau pembayaran daring pada layanan ini.
            </p>
        </div>
    </section>

    <section class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Form Column --}}
            <div class="lg:col-span-8 space-y-6">
                @if (session('success'))
                    <x-alert variant="success" :message="session('success')" />
                @endif

                <x-card accent padding="lg">
                    <form method="POST" action="{{ route('consultations.store') }}" class="space-y-5" novalidate>
                        @csrf

                        <div class="border-b border-outline-variant pb-4">
                            <h2 class="font-headline text-headline-sm text-primary">Formulir Pengajuan Konsultasi</h2>
                            <p class="font-body text-body-sm text-on-surface-variant mt-1">
                                Seluruh informasi yang Anda sampaikan dijaga kerahasiaannya oleh tim Klinik Bantuan Hukum STH.
                            </p>
                        </div>

                        <x-select
                            label="Layanan Bantuan Hukum Terkait (Opsional)"
                            name="legal_service_id"
                            placeholder="Pilih layanan jika sudah sesuai kebutuhan Anda"
                            :selected="$selectedServiceId"
                            :options="$services->pluck('title', 'id')->all()"
                        />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-input
                                label="Nama Lengkap Pemohon"
                                name="applicant_name"
                                placeholder="Contoh: Ahmad Fauzi"
                                required
                            />
                            <x-input
                                label="Nomor Telepon / WhatsApp"
                                name="applicant_phone"
                                type="tel"
                                placeholder="Contoh: 081234567890"
                                required
                            />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-input
                                label="Alamat Email"
                                name="applicant_email"
                                type="email"
                                placeholder="nama@email.com"
                                required
                            />
                            <x-input
                                label="Usulan Tanggal Konsultasi (Opsional)"
                                name="preferred_schedule"
                                type="date"
                                min="{{ now()->toDateString() }}"
                                hint="Konfirmasi jadwal akhir akan disampaikan oleh tim klinik."
                            />
                        </div>

                        <x-input
                            label="Topik / Pokok Permasalahan"
                            name="topic"
                            placeholder="Contoh: Konsultasi sengketa perjanjian sewa tempat usaha"
                            required
                        />

                        <div x-data="{ count: {{ mb_strlen((string) old('description', '')) }} }" class="space-y-1">
                            <x-textarea
                                label="Uraian Singkat Kronologi & Pertanyaan Hukum"
                                name="description"
                                rows="5"
                                placeholder="Jelaskan kronologi singkat, pihak terkait, serta pertanyaan hukum yang ingin dikonsultasikan..."
                                hint="Minimal 20 karakter. Hindari mencantumkan nomor rekening atau sandi pribadi."
                                required
                                @input="count = $event.target.value.length"
                            />
                            <div class="flex items-center justify-end font-body text-body-sm tabular-nums">
                                <span :class="count >= 20 ? 'text-success' : 'text-on-surface-variant'" x-text="count >= 20 ? `${count} karakter (memenuhi syarat)` : `${count} / 20 karakter minimal`"></span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <p class="font-body text-body-sm text-on-surface-variant">
                                Layanan ini bersifat non-komersial dan tidak menggantikan pendaftaran perkara resmi pengadilan.
                            </p>
                            <x-button type="submit" variant="accent" size="lg" icon="send" class="shrink-0">
                                Kirim Permohonan Konsultasi
                            </x-button>
                        </div>
                    </form>
                </x-card>
            </div>

            {{-- Guidance Sidebar --}}
            <aside class="lg:col-span-4 space-y-6">
                <x-card class="space-y-4">
                    <h2 class="font-headline text-title-lg text-primary">Syarat &amp; Persiapan Konsultasi</h2>
                    <ul class="space-y-2.5 font-body text-body-sm text-on-surface">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-success shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span>Menyiapkan identitas diri yang sah saat sesi tatap muka/daring.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-success shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span>Menyiapkan salinan dokumen pendukung relevan (perjanjian, surat pemberitahuan, atau kronologi).</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-success shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span>Tidak dipungut biaya pendaftaran ataupun pembayaran jasa konsultasi.</span>
                        </li>
                    </ul>
                </x-card>

                <x-card class="space-y-3" x-data="{ faq: 1 }">
                    <h2 class="font-headline text-title-lg text-primary">Pertanyaan Umum</h2>
                    <div class="divide-y divide-outline-variant">
                        <div class="py-2 first:pt-0">
                            <button type="button" @click="faq = faq === 1 ? 0 : 1" class="w-full flex items-center justify-between gap-2 text-left font-label text-label-md text-on-surface-strong py-1">
                                <span>Apakah layanan ini berbayar?</span>
                                <span class="material-symbols-outlined text-[18px] text-primary transition-transform duration-150" :class="faq === 1 ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                            </button>
                            <p x-show="faq === 1" x-cloak class="font-body text-body-sm text-on-surface-variant pt-1">
                                Tidak. Seluruh layanan Klinik Bantuan Hukum STH bersifat non-komersial dan tidak memungut biaya pendaftaran.
                            </p>
                        </div>
                        <div class="py-2">
                            <button type="button" @click="faq = faq === 2 ? 0 : 2" class="w-full flex items-center justify-between gap-2 text-left font-label text-label-md text-on-surface-strong py-1">
                                <span>Bagaimana kerahasiaan data saya?</span>
                                <span class="material-symbols-outlined text-[18px] text-primary transition-transform duration-150" :class="faq === 2 ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                            </button>
                            <p x-show="faq === 2" x-cloak class="font-body text-body-sm text-on-surface-variant pt-1">
                                Data pemohon hanya dapat diakses oleh Admin dan Editor Klinik Hukum STH untuk keperluan verifikasi dan penjadwalan.
                            </p>
                        </div>
                        <div class="py-2 last:pb-0">
                            <button type="button" @click="faq = faq === 3 ? 0 : 3" class="w-full flex items-center justify-between gap-2 text-left font-label text-label-md text-on-surface-strong py-1">
                                <span>Kapan saya akan dihubungi?</span>
                                <span class="material-symbols-outlined text-[18px] text-primary transition-transform duration-150" :class="faq === 3 ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                            </button>
                            <p x-show="faq === 3" x-cloak class="font-body text-body-sm text-on-surface-variant pt-1">
                                Tim klinik akan menghubungi Anda melalui email atau telepon dalam 1–2 hari kerja setelah permohonan masuk.
                            </p>
                        </div>
                    </div>
                </x-card>

                <x-card class="space-y-3">
                    <h2 class="font-headline text-title-lg text-primary">Kontak Klinik Hukum STH</h2>
                    <ul class="space-y-2.5 font-body text-body-sm text-on-surface">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-accent shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                            <span>Jl. Dharma Hukum No. 45, Jakarta Pusat 10110</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-accent shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                            <span>Senin–Jumat, 08.30–16.00 WIB</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-accent shrink-0 mt-0.5" aria-hidden="true">call</span>
                            <span class="tabular-nums">(021) 345-8900</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-accent shrink-0 mt-0.5" aria-hidden="true">mail</span>
                            <span>klinik@sth.ac.id</span>
                        </li>
                    </ul>
                </x-card>
            </aside>
        </div>
    </section>
@endsection
