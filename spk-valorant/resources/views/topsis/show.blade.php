@php $f = fn ($x) => number_format($x, 4, ',', '.'); @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Perhitungan TOPSIS — {{ $periode->nama }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <a class="tautan" href="{{ route('periode.show', $periode) }}">← Kembali ke periode</a>

            @if ($error)
                <div class="kartu text-red-700">{{ $error }}</div>
            @else
                @php
                    // tabel matriks per alternatif: [judul, data]
                    $tabel = [
                        ['1. Matriks keputusan (X)', $hasil['x']],
                        ['2. Matriks ternormalisasi (R), r = x / √Σx²', $hasil['r']],
                        ['3. Matriks ternormalisasi terbobot (Y), y = w · r', $hasil['y']],
                    ];
                @endphp

                <div class="kartu">
                    <h3 class="judul-kartu">Bobot kriteria dari AHP</h3>
                    <div class="overflow-x-auto">
                        <table class="tabel">
                            <thead><tr>@foreach ($kriteria as $k)<th class="angka">{{ $k->kode }} ({{ $k->jenis }})</th>@endforeach</tr></thead>
                            <tbody><tr>@foreach ($kriteria as $k)<td class="angka">{{ $f($k->bobot->nilai) }}</td>@endforeach</tr></tbody>
                        </table>
                    </div>
                </div>

                @foreach ($tabel as [$judul, $data])
                    <div class="kartu">
                        <h3 class="judul-kartu">{{ $judul }}</h3>
                        <div class="overflow-x-auto">
                            <table class="tabel">
                                <thead><tr><th>Alternatif</th>@foreach ($kriteria as $k)<th class="angka">{{ $k->kode }}</th>@endforeach</tr></thead>
                                <tbody>
                                    @foreach ($calon as $i => $c)
                                        <tr><td>{{ $c->kode }}</td>@foreach ($data[$i] as $v)<td class="angka">{{ $f($v) }}</td>@endforeach</tr>
                                    @endforeach
                                    @if ($loop->index === 1)
                                        <tr class="text-gray-600"><td>√Σx²</td>@foreach ($hasil['pembagi'] as $v)<td class="angka">{{ $f($v) }}</td>@endforeach</tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

                <div class="kartu">
                    <h3 class="judul-kartu">4. Solusi ideal positif (A+) dan negatif (A−)</h3>
                    <div class="overflow-x-auto">
                        <table class="tabel">
                            <thead><tr><th></th>@foreach ($kriteria as $k)<th class="angka">{{ $k->kode }}</th>@endforeach</tr></thead>
                            <tbody>
                                <tr><td>A+</td>@foreach ($hasil['aPlus'] as $v)<td class="angka">{{ $f($v) }}</td>@endforeach</tr>
                                <tr><td>A−</td>@foreach ($hasil['aMinus'] as $v)<td class="angka">{{ $f($v) }}</td>@endforeach</tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="kartu">
                    <h3 class="judul-kartu">5–6. Jarak ke solusi ideal dan nilai preferensi</h3>
                    <div class="overflow-x-auto">
                        <table class="tabel">
                            <thead><tr><th>Alternatif</th><th>Nama</th><th class="angka">D+</th><th class="angka">D−</th><th class="angka">V = D− / (D+ + D−)</th><th class="angka">Ranking</th></tr></thead>
                            <tbody>
                                @foreach ($calon->sortBy(fn ($c, $i) => $hasil['ranking'][$i]) as $i => $c)
                                    <tr>
                                        <td>{{ $c->kode }}</td>
                                        <td>{{ $c->nama }}</td>
                                        <td class="angka">{{ $f($hasil['dPlus'][$i]) }}</td>
                                        <td class="angka">{{ $f($hasil['dMinus'][$i]) }}</td>
                                        <td class="angka font-semibold">{{ $f($hasil['v'][$i]) }}</td>
                                        <td class="angka font-semibold">{{ $hasil['ranking'][$i] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <form class="mt-4" method="POST" action="{{ route('topsis.store', $periode) }}">
                        @csrf
                        <button class="tombol">Simpan hasil ranking</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
