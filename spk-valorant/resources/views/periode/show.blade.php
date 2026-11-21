@php $f = fn ($x) => number_format($x, 4, ',', '.'); @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $periode->nama }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="kartu">
                <div class="flex flex-wrap gap-2 justify-between items-center mb-4">
                    <h3 class="judul-kartu mb-0">Calon atlet dan nilai</h3>
                    <div class="flex flex-wrap gap-2">
                        <a class="tombol-kedua" href="{{ route('periode.edit', $periode) }}">Ubah periode</a>
                        <a class="tombol-kedua" href="{{ route('topsis.show', $periode) }}">Lihat perhitungan TOPSIS</a>
                        <a class="tombol" href="{{ route('periode.calon.create', $periode) }}">Tambah calon atlet</a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="tabel">
                        <thead>
                            <tr>
                                <th>Kode</th><th>Nama</th><th>Role</th>
                                @foreach ($kriteria as $k)<th class="angka" title="{{ $k->nama }}">{{ $k->kode }}</th>@endforeach
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($calon as $c)
                                @php $nilai = $c->nilai->pluck('nilai', 'kriteria_id'); @endphp
                                <tr>
                                    <td>{{ $c->kode }}</td>
                                    <td>{{ $c->nama }}</td>
                                    <td>{{ $c->role }}</td>
                                    @foreach ($kriteria as $k)<td class="angka">{{ isset($nilai[$k->id]) ? $nilai[$k->id] + 0 : '–' }}</td>@endforeach
                                    <td class="whitespace-nowrap space-x-3">
                                        <a class="tautan" href="{{ route('calon.edit', $c) }}">Ubah</a>
                                        <form class="inline" method="POST" action="{{ route('calon.destroy', $c) }}" onsubmit="return confirm('Hapus calon atlet ini?')">
                                            @csrf @method('DELETE')
                                            <button class="tautan-hapus">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="{{ $kriteria->count() + 4 }}" class="text-gray-500">Belum ada calon atlet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="kartu">
                <div class="flex flex-wrap gap-2 justify-between items-center mb-4">
                    <h3 class="judul-kartu mb-0">Hasil ranking TOPSIS</h3>
                    <div class="flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('topsis.store', $periode) }}">
                            @csrf
                            <button class="tombol">Proses TOPSIS</button>
                        </form>
                        @if ($hasil->isNotEmpty())
                            <a class="tombol-kedua" href="{{ route('topsis.laporan', $periode) }}">Cetak laporan PDF</a>
                        @endif
                    </div>
                </div>
                @if ($hasil->isEmpty())
                    <p class="text-gray-500">Belum ada hasil. Klik "Proses TOPSIS" setelah bobot AHP konsisten dan semua nilai calon terisi.</p>
                @else
                    <p class="text-sm text-gray-600 mb-2">Diproses: {{ $hasil->first()->created_at->format('d/m/Y H:i') }}</p>
                    <div class="overflow-x-auto">
                        <table class="tabel">
                            <thead><tr><th class="angka">Ranking</th><th>Kode</th><th>Nama</th><th class="angka">D+</th><th class="angka">D−</th><th class="angka">Nilai preferensi (V)</th></tr></thead>
                            <tbody>
                                @foreach ($hasil as $h)
                                    <tr>
                                        <td class="angka font-semibold">{{ $h->ranking }}</td>
                                        <td>{{ $h->calonAtlet->kode }}</td>
                                        <td>{{ $h->calonAtlet->nama }}</td>
                                        <td class="angka">{{ $f($h->d_plus) }}</td>
                                        <td class="angka">{{ $f($h->d_minus) }}</td>
                                        <td class="angka font-semibold">{{ $f($h->preferensi) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
