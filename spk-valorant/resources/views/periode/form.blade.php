<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $periode->exists ? 'Ubah' : 'Tambah' }} periode</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form class="kartu space-y-4" method="POST" action="{{ $periode->exists ? route('periode.update', $periode) : route('periode.store') }}">
                @csrf
                @if ($periode->exists) @method('PUT') @endif

                <div>
                    <x-input-label for="nama" value="Nama periode (mis. Open Recruitment 2026)" />
                    <input id="nama" name="nama" class="input" value="{{ old('nama', $periode->nama) }}" required>
                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="tanggal_mulai" value="Tanggal mulai" />
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="input" value="{{ old('tanggal_mulai', $periode->tanggal_mulai?->format('Y-m-d')) }}">
                        <x-input-error :messages="$errors->get('tanggal_mulai')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="tanggal_selesai" value="Tanggal selesai" />
                        <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="input" value="{{ old('tanggal_selesai', $periode->tanggal_selesai?->format('Y-m-d')) }}">
                        <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-2" />
                    </div>
                </div>

                <div class="flex gap-2">
                    <button class="tombol">Simpan</button>
                    <a class="tombol-kedua" href="{{ $periode->exists ? route('periode.show', $periode) : route('periode.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
