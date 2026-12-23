@php
    $isEdit = isset($legalService);
    $currentType = old('type', $legalService->type ?? \App\Models\LegalService::TYPE_SERVICE);
@endphp

<div
    x-data="{
        contentType: '{{ $currentType }}',
        slugManuallyEdited: {{ $isEdit ? 'true' : 'false' }},
        slugify(text) {
            return text.toString().toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9\s-]/g, '')
                .trim().replace(/\s+/g, '-').replace(/-+/g, '-');
        }
    }"
    class="space-y-5"
>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-select
            label="Jenis Konten"
            name="type"
            required
            x-model="contentType"
            :selected="$currentType"
            :options="[
                \App\Models\LegalService::TYPE_SERVICE => 'Layanan Bantuan Hukum',
                \App\Models\LegalService::TYPE_ARTICLE => 'Artikel Hukum',
            ]"
        />

        <x-select
            label="Kategori Bidang Hukum"
            name="legal_category_id"
            placeholder="Pilih bidang hukum"
            required
            :selected="$legalService->legal_category_id ?? null"
            :options="$categories->pluck('name', 'id')->all()"
        />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-input
            label="Judul"
            name="title"
            :value="$legalService->title ?? ''"
            placeholder="Judul layanan bantuan hukum atau artikel hukum"
            required
            @input="if (!slugManuallyEdited) { $refs.slugInput.value = slugify($event.target.value); }"
        />

        <x-input
            label="Slug URL (Opsional)"
            name="slug"
            :value="$legalService->slug ?? ''"
            placeholder="otomatis-dari-judul-jika-kosong"
            hint="Harus unik. Otomatis mengikuti judul selama belum diubah manual."
            x-ref="slugInput"
            @input="slugManuallyEdited = $event.target.value.trim().length > 0"
        />
    </div>

    <div x-show="contentType === 'service'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-sm bg-surface-container-low border border-outline-variant">
        <x-input
            label="Jenis Layanan"
            name="service_type"
            :value="$legalService->service_type ?? ''"
            placeholder="Contoh: Konsultasi Hukum, Pendampingan Non-Litigasi"
        />

        <x-select
            label="Status Ketersediaan Layanan"
            name="availability_status"
            placeholder="Pilih ketersediaan"
            :selected="$legalService->availability_status ?? \App\Models\LegalService::AVAILABILITY_AVAILABLE"
            :options="[
                \App\Models\LegalService::AVAILABILITY_AVAILABLE => 'Tersedia',
                \App\Models\LegalService::AVAILABILITY_LIMITED => 'Terbatas',
                \App\Models\LegalService::AVAILABILITY_CLOSED => 'Ditutup',
            ]"
        />
    </div>

    <x-textarea
        label="Ringkasan"
        name="summary"
        rows="3"
        :value="$legalService->summary ?? ''"
        placeholder="Ringkasan singkat yang tampil pada katalog publik..."
        required
    />

    <x-textarea
        label="Isi Artikel / Prosedur Layanan"
        name="content"
        rows="8"
        :value="$legalService->content ?? ''"
        placeholder="Uraikan isi artikel atau prosedur & syarat layanan bantuan hukum..."
        required
    />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-select
            label="Status Publikasi"
            name="status"
            required
            :selected="$legalService->status ?? \App\Models\LegalService::STATUS_DRAFT"
            :options="[
                \App\Models\LegalService::STATUS_DRAFT => 'Draf',
                \App\Models\LegalService::STATUS_PUBLISHED => 'Terpublikasi',
            ]"
        />

        <x-input
            label="Tanggal Terbit (Opsional)"
            name="published_at"
            type="date"
            :value="isset($legalService) && $legalService->published_at ? $legalService->published_at->toDateString() : ''"
            hint="Diisi otomatis saat berstatus Terpublikasi jika dikosongkan."
        />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-sm bg-surface-container-low border border-outline-variant">
        <div class="space-y-2">
            <label for="thumbnail" class="block font-label text-label-md text-on-surface-strong">Gambar Utama (JPG/PNG/WEBP, maks. 2 MB)</label>
            <input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-body-sm text-on-surface">
            @error('thumbnail')
                <p class="font-body text-body-sm text-error">{{ $message }}</p>
            @enderror
            @if ($isEdit && $legalService->thumbnail_path)
                <div class="pt-1 space-y-1">
                    <a href="{{ $legalService->thumbnailUrl() }}" target="_blank" rel="noopener" class="font-label text-label-sm text-primary underline">Lihat gambar saat ini</a>
                    <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                        <input type="checkbox" name="remove_thumbnail" value="1" class="rounded-sm border-outline">
                        <span>Hapus gambar utama saat ini</span>
                    </label>
                </div>
            @endif
        </div>

        <div class="space-y-2">
            <label for="attachment" class="block font-label text-label-md text-on-surface-strong">Lampiran Dokumen (PDF/DOC/DOCX, maks. 5 MB)</label>
            <input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx" class="block w-full text-body-sm text-on-surface">
            @error('attachment')
                <p class="font-body text-body-sm text-error">{{ $message }}</p>
            @enderror
            @if ($isEdit && $legalService->attachment_path)
                <div class="pt-1 space-y-1">
                    <a href="{{ $legalService->attachmentUrl() }}" target="_blank" rel="noopener" class="font-label text-label-sm text-primary underline">Unduh lampiran saat ini</a>
                    <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                        <input type="checkbox" name="remove_attachment" value="1" class="rounded-sm border-outline">
                        <span>Hapus lampiran saat ini</span>
                    </label>
                </div>
            @endif
        </div>
    </div>

    <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
        <x-button :href="route('admin.legal-services.index')" variant="outline">Batal</x-button>
        <x-button type="submit" variant="primary" icon="save">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Entri' }}
        </x-button>
    </div>
</div>
