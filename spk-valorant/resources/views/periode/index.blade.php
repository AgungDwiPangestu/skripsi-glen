<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Periode Rekrutmen</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kartu">
                <div class="flex justify-end mb-4">
                    <a class="tombol" href="{{ route('periode.create') }}">Tambah periode</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="tabel">
                        <thead><tr><th>Nama periode</th><th>Tanggal</th><th class="angka">Calon atlet</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($periode as $p)
                                <tr>
                                    <td><a class="tautan" href="{{ route('periode.show', $p) }}">{{ $p->nama }}</a></td>
                                    <td>{{ $p->tanggal_mulai?->format('d/m/Y') }}{{ $p->tanggal_selesai ? ' – '.$p->tanggal_selesai->format('d/m/Y') : '' }}</td>
                                    <td class="angka">{{ $p->calon_atlet_count }}</td>
                                    <td class="whitespace-nowrap space-x-3">
                                        <a class="tautan" href="{{ route('periode.edit', $p) }}">Ubah</a>
                                        <form class="inline" method="POST" action="{{ route('periode.destroy', $p) }}" onsubmit="return confirm('Hapus periode ini beserta semua calon atlet dan hasilnya?')">
                                            @csrf @method('DELETE')
                                            <button class="tautan-hapus">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-gray-500">Belum ada periode.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
