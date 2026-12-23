@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna (Khusus Admin)')

@section('content')
    <x-card padding="none">
        <x-slot:header>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-headline text-title-lg text-primary">Daftar Akun Internal</h2>
                    <p class="font-body text-body-sm text-on-surface-variant">Kelola akun Administrator dan Editor STH. Akses modul ini dibatasi khusus untuk peran Admin.</p>
                </div>
                <x-button :href="route('admin.users.create')" variant="primary" icon="person_add">
                    Tambah Pengguna
                </x-button>
            </div>
        </x-slot:header>

        <x-table caption="Daftar akun pengguna internal STH" class="border-0 rounded-none">
            <x-slot:head>
                <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Nama</th>
                <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Email</th>
                <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Peran</th>
                <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong text-right">Aksi</th>
            </x-slot:head>

            @foreach ($users as $account)
                <tr class="hover:bg-surface-container-low">
                    <td class="px-4 py-3.5 font-title text-title-sm text-on-surface-strong">{{ $account->name }}</td>
                    <td class="px-4 py-3.5 font-body text-body-sm text-on-surface">{{ $account->email }}</td>
                    <td class="px-4 py-3.5">
                        @if ($account->isAdmin())
                            <x-badge variant="info">Admin</x-badge>
                        @else
                            <x-badge variant="accent">Editor</x-badge>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <x-button :href="route('admin.users.edit', $account)" variant="outline" size="sm">Ubah</x-button>
                            @if (auth()->id() !== $account->id)
                                <form method="POST" action="{{ route('admin.users.destroy', $account) }}" onsubmit="return confirm('Hapus akun pengguna ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        @if ($users->hasPages())
            <x-slot:footer>
                {{ $users->links() }}
            </x-slot:footer>
        @endif
    </x-card>
@endsection
