<?php

namespace App\Http\Controllers;

use App\Models\Bobot;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::with('bobot')->orderBy('id')->get();

        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('kriteria.form', ['kriteria' => new Kriteria(['jenis' => 'benefit'])]);
    }

    public function store(Request $request)
    {
        Kriteria::create($this->validasi($request));
        // jumlah kriteria berubah: bobot AHP lama tidak berlaku lagi
        Bobot::query()->delete();

        return redirect()->route('kriteria.index')->with('sukses', 'Kriteria ditambahkan. Isi ulang perbandingan AHP.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.form', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $kriteria->update($this->validasi($request, $kriteria));

        return redirect()->route('kriteria.index')->with('sukses', 'Kriteria diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        Bobot::query()->delete();

        return redirect()->route('kriteria.index')->with('sukses', 'Kriteria dihapus. Isi ulang perbandingan AHP.');
    }

    private function validasi(Request $request, ?Kriteria $kriteria = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('kriteria')->ignore($kriteria)],
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:benefit,cost',
            'keterangan' => 'nullable|string|max:255',
        ]);
    }
}
