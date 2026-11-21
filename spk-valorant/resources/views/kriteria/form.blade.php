<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $kriteria->exists ? 'Ubah' : 'Tambah' }} kriteria</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form class="kartu space-y-4" method="POST" action="{{ $kriteria->exists ? route('kriteria.update', $kriteria) : route('kriteria.store') }}">
                @csrf
                @if ($kriteria->exists) @method('PUT') @endif

                <div>
                    <x-input-label for="kode" value="Kode (mis. C1)" />
                    <input id="kode" name="kode" class="input" value="{{ old('kode', $kriteria->kode) }}" required maxlength="10">
                    <x-input-error :messages="$errors->get('kode')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="nama" value="Nama kriteria" />
                    <input id="nama" name="nama" class="input" value="{{ old('nama', $kriteria->nama) }}" required>
                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="jenis" value="Jenis" />
                    <select id="jenis" name="jenis" class="input">
                        <option value="benefit" @selected(old('jenis', $kriteria->jenis) === 'benefit')>Benefit (makin besar makin baik)</option>
                        <option value="cost" @selected(old('jenis', $kriteria->jenis) === 'cost')>Cost (makin kecil makin baik)</option>
                    </select>
                    <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="keterangan" value="Keterangan / cara penilaian (opsional)" />
                    <input id="keterangan" name="keterangan" class="input" value="{{ old('keterangan', $kriteria->keterangan) }}">
                    <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                </div>

                <div class="flex gap-2">
                    <button class="tombol">Simpan</button>
                    <a class="tombol-kedua" href="{{ route('kriteria.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
