@extends('layouts.admin')

@section('title', 'Layanan & Artikel Hukum')
@section('page-title', 'Layanan Bantuan Hukum & Artikel Hukum')

@section('content')
    <x-card>
        <form method="GET" action="{{ route('admin.legal-services.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
            <div class="lg:col-span-5">
                <x-input label="Cari Judul / Slug" name="q" :value="$search" icon="search" placeholder="Ketik kata kunci..." />
            </div>
            <div class="lg:col-span-3">
                <x-select
                    label="Jenis"
                    name="type"
                    placeholder="Semua Jenis"
                    :selected="$type"
                    :options="[
                        \App\Models\LegalService::TYPE_SERVICE => 'Layanan Bantuan Hukum',
                        \App\Models\LegalService::TYPE_ARTICLE => 'Artikel Hukum',
                    ]"
                />
            </div>
            <div class="lg:col-span-2">
                <x-select
                    label="Status"
                    name="status"
                    placeholder="Semua Status"
                    :selected="$status"
                    :options="[
                        \App\Models\LegalService::STATUS_PUBLISHED => 'Terpublikasi',
                        \App\Models\LegalService::STATUS_DRAFT => 'Draf',
                    ]"
                />
            </div>
            <div class="lg:col-span-2 flex gap-2">
                <x-button type="submit" variant="primary" class="w-full">Saring</x-button>
            </div>
        </form>
    </x-card>

    <x-card padding="none">
        <x-slot:header>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-headline text-title-lg text-primary">Daftar Layanan &amp; Artikel</h2>
                    <p class="font-body text-body-sm text-on-surface-variant">Kelola entri layanan bantuan hukum dan artikel akademik terindeks.</p>
                </div>
                <x-button :href="route('admin.legal-services.create')" variant="primary" icon="add">
                    Tambah Entri Baru
                </x-button>
            </div>
        </x-slot:header>

        @if ($items->isEmpty())
            <div class="p-6">
                <x-empty-state
                    icon="gavel"
                    title="Belum ada entri konten"
                    description="Tambahkan layanan bantuan hukum atau artikel hukum baru untuk mulai mempublikasikan konten."
                >
                    <x-button :href="route('admin.legal-services.create')" variant="primary" icon="add">Tambah Entri</x-button>
                </x-empty-state>
            </div>
        @else
            <x-table caption="Daftar layanan bantuan hukum dan artikel hukum" class="border-0 rounded-none">
                <x-slot:head>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Judul &amp; Slug</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Jenis</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Kategori</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Status</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong text-right">Aksi</th>
                </x-slot:head>

                @foreach ($items as $item)
                    <tr class="hover:bg-surface-container-low">
                        <td class="px-4 py-3.5">
                            <div class="font-title text-title-sm text-on-surface-strong">{{ $item->title }}</div>
                            <div class="font-body text-body-sm text-on-surface-variant">/{{ $item->type === 'service' ? 'layanan' : 'artikel' }}/{{ $item->slug }}</div>
                        </td>
                        <td class="px-4 py-3.5">
                            <x-badge :variant="$item->type === 'service' ? 'info' : 'accent'">
                                {{ $item->type === 'service' ? 'Layanan' : 'Artikel' }}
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
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-button :href="route('admin.legal-services.edit', $item)" variant="outline" size="sm">Ubah</x-button>
                                <form method="POST" action="{{ route('admin.legal-services.destroy', $item) }}" onsubmit="return confirm('Hapus entri ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            @if ($items->hasPages())
                <x-slot:footer>
                    {{ $items->links() }}
                </x-slot:footer>
            @endif
        @endif
    </x-card>
@endsection
