@extends('layouts.admin')

@section('title', 'Kategori Hukum')
@section('page-title', 'Manajemen Kategori Bidang Hukum')

@section('content')
    <x-card padding="none">
        <x-slot:header>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-headline text-title-lg text-primary">Daftar Kategori Bidang Hukum</h2>
                    <p class="font-body text-body-sm text-on-surface-variant">Kategori digunakan untuk mengelompokkan layanan bantuan hukum dan artikel hukum.</p>
                </div>
                <x-button :href="route('admin.categories.create')" variant="primary" icon="add">
                    Tambah Kategori
                </x-button>
            </div>
        </x-slot:header>

        @if ($categories->isEmpty())
            <div class="p-6">
                <x-empty-state icon="category" title="Belum ada kategori hukum" description="Tambahkan bidang hukum pertama untuk mengklasifikasikan konten.">
                    <x-button :href="route('admin.categories.create')" variant="primary" icon="add">Tambah Kategori</x-button>
                </x-empty-state>
            </div>
        @else
            <x-table caption="Daftar kategori bidang hukum" class="border-0 rounded-none">
                <x-slot:head>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Nama &amp; Slug</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Deskripsi</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong">Jumlah Konten</th>
                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-strong text-right">Aksi</th>
                </x-slot:head>

                @foreach ($categories as $category)
                    <tr class="hover:bg-surface-container-low">
                        <td class="px-4 py-3.5">
                            <div class="font-title text-title-sm text-on-surface-strong">{{ $category->name }}</div>
                            <div class="font-body text-body-sm text-on-surface-variant">{{ $category->slug }}</div>
                        </td>
                        <td class="px-4 py-3.5 font-body text-body-sm text-on-surface max-w-md">
                            {{ $category->description ?? '-' }}
                        </td>
                        <td class="px-4 py-3.5 font-body text-body-sm text-on-surface tabular-nums">
                            {{ $category->legal_services_count }}
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-button :href="route('admin.categories.edit', $category)" variant="outline" size="sm">Ubah</x-button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori hukum ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            @if ($categories->hasPages())
                <x-slot:footer>{{ $categories->links() }}</x-slot:footer>
            @endif
        @endif
    </x-card>
@endsection
