@extends('layouts.admin')

@section('title', 'Referensi Hukum')
@section('page-title', 'Dasar Hukum & Peraturan Rujukan')

@section('content')
    <x-card padding="none">
        <x-slot:header>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-headline text-title-lg text-primary">Daftar Referensi Peraturan</h2>
                    <p class="font-body text-body-sm text-on-surface-variant">Peraturan perundang-undangan yang dirujuk oleh layanan bantuan hukum maupun artikel hukum.</p>
                </div>
                <x-button :href="route('admin.references.create')" variant="primary" icon="add">
                    Tambah Referensi
                </x-button>
            </div>
        </x-slot:header>

        @if ($references->isEmpty())
            <div class="p-6">
                <x-empty-state icon="menu_book" title="Belum ada referensi hukum" description="Tambahkan peraturan perundang-undangan yang menjadi dasar hukum layanan atau artikel.">
                    <x-button :href="route('admin.references.create')" variant="primary" icon="add">Tambah Referensi</x-button>
                </x-empty-state>
            </div>
        @else
            <x-table caption="Daftar referensi dasar hukum" class="border-0 rounded-none">
                <x-slot:head>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Peraturan &amp; Nomor</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Tahun</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Tertaut Pada</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong text-right">Aksi</th>
                </x-slot:head>

                @foreach ($references as $reference)
                    <tr class="hover:bg-surface-container-low">
                        <td class="px-4 py-3.5">
                            <div class="font-title text-title-sm text-on-surface-strong">{{ $reference->title }}</div>
                            @if ($reference->regulation_number)
                                <div class="font-body text-body-sm text-on-surface-variant">{{ $reference->regulation_number }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 font-body text-body-sm text-on-surface tabular-nums">
                            {{ $reference->year ?? '-' }}
                        </td>
                        <td class="px-4 py-3.5 font-body text-body-sm text-on-surface">
                            {{ $reference->legalService?->title ?? '-' }}
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-button :href="route('admin.references.edit', $reference)" variant="outline" size="sm">Ubah</x-button>
                                <form method="POST" action="{{ route('admin.references.destroy', $reference) }}" onsubmit="return confirm('Hapus referensi hukum ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            @if ($references->hasPages())
                <x-slot:footer>{{ $references->links() }}</x-slot:footer>
            @endif
        @endif
    </x-card>
@endsection
