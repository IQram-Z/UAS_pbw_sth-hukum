@php
    $isEdit = isset($legalReference);
@endphp

<div class="space-y-5">
    <x-select
        label="Layanan / Artikel Hukum Terkait"
        name="legal_service_id"
        placeholder="Pilih layanan atau artikel hukum"
        required
        :selected="$legalReference->legal_service_id ?? null"
        :options="$legalServices->pluck('title', 'id')->all()"
    />

    <x-input
        label="Judul Peraturan / Dasar Hukum"
        name="title"
        :value="$legalReference->title ?? ''"
        placeholder="Contoh: Undang-Undang tentang Bantuan Hukum"
        required
    />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-input
            label="Nomor Peraturan (Opsional)"
            name="regulation_number"
            :value="$legalReference->regulation_number ?? ''"
            placeholder="Contoh: UU No. 16 Tahun 2011"
        />

        <x-input
            label="Tahun (Opsional)"
            name="year"
            type="number"
            :value="$legalReference->year ?? ''"
            placeholder="Contoh: 2011"
        />
    </div>

    <x-textarea
        label="Ringkasan Relevansi (Opsional)"
        name="summary"
        rows="3"
        :value="$legalReference->summary ?? ''"
        placeholder="Ringkasan singkat pasal atau substansi yang dirujuk..."
    />

    <x-input
        label="Tautan Eksternal Resmi (Opsional)"
        name="external_url"
        type="url"
        :value="$legalReference->external_url ?? ''"
        placeholder="https://peraturan.bpk.go.id/..."
    />

    <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
        <x-button :href="route('admin.references.index')" variant="outline">Batal</x-button>
        <x-button type="submit" variant="primary" icon="save">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Referensi' }}
        </x-button>
    </div>
</div>
