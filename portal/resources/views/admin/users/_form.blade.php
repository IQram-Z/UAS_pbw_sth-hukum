@php
    $isEdit = isset($user);
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-input
            label="Nama Lengkap"
            name="name"
            :value="$user->name ?? ''"
            placeholder="Contoh: Dr. Ratna Kusuma, S.H., M.H."
            required
        />

        <x-input
            label="Alamat Email Institusi"
            name="email"
            type="email"
            :value="$user->email ?? ''"
            placeholder="nama@sth.ac.id"
            required
        />
    </div>

    <x-select
        label="Peran Pengguna"
        name="role"
        required
        :selected="$user->role ?? \App\Models\User::ROLE_EDITOR"
        :options="[
            \App\Models\User::ROLE_ADMIN => 'Admin (Akses Penuh)',
            \App\Models\User::ROLE_EDITOR => 'Editor (Konten & Konsultasi)',
        ]"
    />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-input
            :label="$isEdit ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi'"
            name="password"
            type="password"
            placeholder="Minimal 8 karakter"
            :required="! $isEdit"
            :hint="$isEdit ? 'Biarkan kosong jika tidak ingin mengganti kata sandi.' : null"
        />

        <x-input
            :label="$isEdit ? 'Konfirmasi Kata Sandi Baru' : 'Konfirmasi Kata Sandi'"
            name="password_confirmation"
            type="password"
            placeholder="Ulangi kata sandi"
            :required="! $isEdit"
        />
    </div>

    <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
        <x-button :href="route('admin.users.index')" variant="outline">Batal</x-button>
        <x-button type="submit" variant="primary" icon="save">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
        </x-button>
    </div>
</div>
