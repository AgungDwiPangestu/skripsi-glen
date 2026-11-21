@php
    $f = fn ($x, $d = 4) => number_format($x, $d, ',', '.');
    $skala = [1 => 'sama penting', 3 => 'sedikit lebih penting', 5 => 'lebih penting', 7 => 'sangat lebih penting', 9 => 'mutlak lebih penting'];
    $n = $kriteria->count();
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Perbandingan Berpasangan AHP</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if ($n < 2)
                <div class="kartu">Tambahkan minimal 2 kriteria terlebih dahulu di menu <a class="tautan" href="{{ route('kriteria.index') }}">Kriteria</a>.</div>
            @elseif ($n > 10)
                <div class="kartu text-red-700">AHP pada aplikasi ini mendukung maksimal 10 kriteria (batas tabel Random Index Saaty).</div>
            @else
                <form class="kartu" method="POST" action="{{ route('ahp.store') }}">
                    @csrf
                    <h3 class="judul-kartu">1. Isi perbandingan (skala Saaty 1–9)</h3>
                    <p class="text-sm text-gray-600 mb-4">Pilih kriteria mana yang lebih penting dan seberapa besar. Nilai 2, 4, 6, 8 adalah nilai tengah. Sel kebalikannya dihitung otomatis.</p>
                    <div class="space-y-3">
                        @foreach ($kriteria as $i => $k1)
                            @foreach ($kriteria->slice($i + 1) as $j => $k2)
                                @php $nilai = old("nilai.{$k1->id}.{$k2->id}", $matriks[$i][$j]); @endphp
                                <div class="grid sm:grid-cols-3 gap-2 items-center">
                                    <label for="p-{{ $k1->id }}-{{ $k2->id }}" class="text-sm text-gray-800">
                                        <b>{{ $k1->kode }}</b> {{ $k1->nama }} <span class="text-gray-500">vs</span> <b>{{ $k2->kode }}</b> {{ $k2->nama }}
                                    </label>
                                    <select id="p-{{ $k1->id }}-{{ $k2->id }}" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" class="input sm:col-span-2 mt-0">
                                        @for ($s = 9; $s >= 2; $s--)
                                            <option value="{{ $s }}" @selected(abs($nilai - $s) < 1e-6)>{{ $k1->kode }} {{ $s }} — {{ $skala[$s] ?? 'nilai tengah' }} dari {{ $k2->kode }}</option>
                                        @endfor
                                        <option value="1" @selected(abs($nilai - 1) < 1e-6)>1 — sama penting</option>
                                        @for ($s = 2; $s <= 9; $s++)
                                            <option value="{{ 1 / $s }}" @selected(abs($nilai - 1 / $s) < 1e-6)>{{ $k2->kode }} {{ $s }} — {{ $skala[$s] ?? 'nilai tengah' }} dari {{ $k1->kode }}</option>
                                        @endfor
                                    </select>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->all()" class="mt-4" />
                    <button class="tombol mt-6">Hitung dan simpan bobot</button>
                </form>

                <div class="kartu">
                    <h3 class="judul-kartu">2. Matriks perbandingan berpasangan</h3>
                    <div class="overflow-x-auto">
                        <table class="tabel">
                            <thead><tr><th>Kriteria</th>@foreach ($kriteria as $k)<th class="angka">{{ $k->kode }}</th>@endforeach</tr></thead>
                            <tbody>
                                @foreach ($kriteria as $i => $k)
                                    <tr><td>{{ $k->kode }}</td>@foreach ($matriks[$i] as $v)<td class="angka">{{ $f($v) }}</td>@endforeach</tr>
                                @endforeach
                                <tr class="font-semibold"><td>Jumlah</td>@foreach ($hasil['jumlah_kolom'] as $v)<td class="angka">{{ $f($v) }}</td>@endforeach</tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="kartu">
                    <h3 class="judul-kartu">3. Matriks ternormalisasi dan bobot prioritas</h3>
                    <div class="overflow-x-auto">
                        <table class="tabel">
                            <thead><tr><th>Kriteria</th>@foreach ($kriteria as $k)<th class="angka">{{ $k->kode }}</th>@endforeach<th class="angka">Bobot (w)</th><th class="angka">(A·w)</th><th class="angka">(A·w)/w</th></tr></thead>
                            <tbody>
                                @foreach ($kriteria as $i => $k)
                                    <tr>
                                        <td>{{ $k->kode }}</td>
                                        @foreach ($hasil['normal'][$i] as $v)<td class="angka">{{ $f($v) }}</td>@endforeach
                                        <td class="angka font-semibold">{{ $f($hasil['bobot'][$i]) }}</td>
                                        <td class="angka">{{ $f($hasil['aw'][$i]) }}</td>
                                        <td class="angka">{{ $f($hasil['aw'][$i] / $hasil['bobot'][$i]) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <dl class="grid grid-cols-2 sm:grid-cols-5 gap-4 mt-4 text-sm">
                        <div><dt class="text-gray-600">n</dt><dd class="font-semibold">{{ $n }}</dd></div>
                        <div><dt class="text-gray-600">λ maks</dt><dd class="font-semibold">{{ $f($hasil['lambda_maks']) }}</dd></div>
                        <div><dt class="text-gray-600">CI</dt><dd class="font-semibold">{{ $f($hasil['ci']) }}</dd></div>
                        <div><dt class="text-gray-600">RI</dt><dd class="font-semibold">{{ $f($hasil['ri'], 2) }}</dd></div>
                        <div><dt class="text-gray-600">CR</dt><dd class="font-semibold {{ $hasil['konsisten'] ? 'text-green-700' : 'text-red-700' }}">{{ $f($hasil['cr']) }} ({{ $hasil['konsisten'] ? 'konsisten' : 'tidak konsisten' }})</dd></div>
                    </dl>
                    <p class="text-sm text-gray-600 mt-2">Tabel di atas dihitung dari perbandingan yang tersimpan. Bobot yang dipakai TOPSIS hanya disimpan jika CR ≤ 0,1.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
