<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="kartu">
                    <p class="text-sm text-gray-600">Kriteria</p>
                    <p class="text-3xl font-semibold">{{ $jumlahKriteria }}</p>
                    <p class="text-sm mt-1 {{ $bobotLengkap ? 'text-green-700' : 'text-red-700' }}">
                        {{ $bobotLengkap ? 'Bobot AHP sudah konsisten' : 'Bobot AHP belum ada' }}
                    </p>
                </div>
                <div class="kartu">
                    <p class="text-sm text-gray-600">Periode rekrutmen</p>
                    <p class="text-3xl font-semibold">{{ $jumlahPeriode }}</p>
                </div>
                <div class="kartu">
                    <p class="text-sm text-gray-600">Calon atlet (semua periode)</p>
                    <p class="text-3xl font-semibold">{{ $jumlahCalon }}</p>
                </div>
            </div>

            <div class="kartu">
                <h3 class="judul-kartu">Alur penggunaan</h3>
                <ol class="list-decimal ms-5 space-y-1 text-gray-700">
                    <li><a class="tautan" href="{{ route('kriteria.index') }}">Kelola kriteria</a> beserta jenisnya (benefit/cost).</li>
                    <li><a class="tautan" href="{{ route('ahp.index') }}">Isi perbandingan berpasangan AHP</a> sampai CR ≤ 0,1.</li>
                    <li><a class="tautan" href="{{ route('periode.index') }}">Buat periode rekrutmen</a>, lalu masukkan calon atlet dan nilainya.</li>
                    <li>Proses TOPSIS pada periode tersebut, lalu cetak laporan PDF.</li>
                </ol>
                @if ($periodeTerbaru)
                    <p class="mt-4 text-gray-700">
                        Periode terbaru:
                        <a class="tautan" href="{{ route('periode.show', $periodeTerbaru) }}">{{ $periodeTerbaru->nama }}</a>
                        ({{ $periodeTerbaru->calon_atlet_count }} calon atlet)
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
