<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kriteria</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kartu">
                <div class="flex flex-wrap gap-2 justify-between items-center mb-4">
                    <p class="text-sm text-gray-600">Menambah atau menghapus kriteria akan mereset bobot AHP.</p>
                    <a class="tombol" href="{{ route('kriteria.create') }}">Tambah kriteria</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="tabel">
                        <thead>
                            <tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Keterangan</th><th class="angka">Bobot</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($kriteria as $k)
                                <tr>
                                    <td>{{ $k->kode }}</td>
                                    <td>{{ $k->nama }}</td>
                                    <td>{{ ucfirst($k->jenis) }}</td>
                                    <td>{{ $k->keterangan }}</td>
                                    <td class="angka">{{ $k->bobot ? number_format($k->bobot->nilai, 4, ',', '.') : '–' }}</td>
                                    <td class="whitespace-nowrap space-x-3">
                                        <a class="tautan" href="{{ route('kriteria.edit', $k) }}">Ubah</a>
                                        <form class="inline" method="POST" action="{{ route('kriteria.destroy', $k) }}" onsubmit="return confirm('Hapus kriteria ini? Nilai calon atlet untuk kriteria ini ikut terhapus.')">
                                            @csrf @method('DELETE')
                                            <button class="tautan-hapus">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-gray-500">Belum ada kriteria.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
