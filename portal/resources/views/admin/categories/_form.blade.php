@php
    $isEdit = isset($legalCategory);
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-input
            label="Nama Kategori Bidang Hukum"
            name="name"
            :value="$legalCategory->name ?? ''"
            placeholder="Contoh: Hukum Perdata & Keluarga"
            required
        />

        <x-input
            label="Slug (Opsional)"
            name="slug"
            :value="$legalCategory->slug ?? ''"
            placeholder="otomatis-dari-nama-jika-kosong"
        />
    </div>

    <x-textarea
        label="Deskripsi Singkat"
        name="description"
        rows="3"
        :value="$legalCategory->description ?? ''"
        placeholder="Uraian cakupan bidang hukum ini..."
    />

    <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
        <x-button :href="route('admin.categories.index')" variant="outline">Batal</x-button>
        <x-button type="submit" variant="primary" icon="save">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
        </x-button>
    </div>
</div>
