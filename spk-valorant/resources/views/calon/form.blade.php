<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $calon->exists ? 'Ubah' : 'Tambah' }} calon atlet — {{ $periode->nama }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form class="kartu space-y-4" method="POST" action="{{ $calon->exists ? route('calon.update', $calon) : route('periode.calon.store', $periode) }}">
                @csrf
                @if ($calon->exists) @method('PUT') @endif

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="kode" value="Kode (mis. A1)" />
                        <input id="kode" name="kode" class="input" value="{{ old('kode', $calon->kode) }}" required maxlength="10">
                        <x-input-error :messages="$errors->get('kode')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="nama" value="Nama" />
                        <input id="nama" name="nama" class="input" value="{{ old('nama', $calon->nama) }}" required>
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="riot_id" value="Riot ID (opsional)" />
                        <input id="riot_id" name="riot_id" class="input" value="{{ old('riot_id', $calon->riot_id) }}" placeholder="nama#tag">
                        <x-input-error :messages="$errors->get('riot_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="role" value="Role utama (opsional)" />
                        <select id="role" name="role" class="input">
                            <option value="">–</option>
                            @foreach (['Duelist', 'Initiator', 'Controller', 'Sentinel', 'Flex'] as $r)
                                <option @selected(old('role', $calon->role) === $r)>{{ $r }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>
                </div>

                <fieldset class="border-t pt-4">
                    <legend class="font-semibold text-gray-800">Nilai per kriteria</legend>
                    @if ($kriteria->isEmpty())
                        <p class="text-sm text-gray-500 mt-2">Belum ada kriteria.</p>
                    @endif
                    <div class="grid sm:grid-cols-2 gap-4 mt-2">
                        @foreach ($kriteria as $k)
                            <div>
                                <x-input-label for="nilai-{{ $k->id }}" value="{{ $k->kode }} — {{ $k->nama }} ({{ $k->jenis }})" />
                                <input type="number" step="any" min="0" id="nilai-{{ $k->id }}" name="nilai[{{ $k->id }}]" class="input" value="{{ old("nilai.{$k->id}", isset($nilai[$k->id]) ? $nilai[$k->id] + 0 : '') }}" required>
                                @if ($k->keterangan)<p class="text-xs text-gray-500 mt-1">{{ $k->keterangan }}</p>@endif
                                <x-input-error :messages="$errors->get('nilai.'.$k->id)" class="mt-2" />
                            </div>
                        @endforeach
                    </div>
                </fieldset>

                <div class="flex gap-2">
                    <button class="tombol">Simpan</button>
                    <a class="tombol-kedua" href="{{ route('periode.show', $periode) }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
