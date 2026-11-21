<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $periode = Periode::withCount('calonAtlet')->latest()->get();

        return view('periode.index', compact('periode'));
    }

    public function create()
    {
        return view('periode.form', ['periode' => new Periode]);
    }

    public function store(Request $request)
    {
        $periode = Periode::create($this->validasi($request));

        return redirect()->route('periode.show', $periode)->with('sukses', 'Periode ditambahkan.');
    }

    public function show(Periode $periode)
    {
        $kriteria = Kriteria::orderBy('id')->get();
        $calon = $periode->calonAtlet()->with('nilai')->orderBy('id')->get();
        $hasil = $periode->hasilTopsis()->with('calonAtlet')->get();

        return view('periode.show', compact('periode', 'kriteria', 'calon', 'hasil'));
    }

    public function edit(Periode $periode)
    {
        return view('periode.form', compact('periode'));
    }

    public function update(Request $request, Periode $periode)
    {
        $periode->update($this->validasi($request));

        return redirect()->route('periode.show', $periode)->with('sukses', 'Periode diperbarui.');
    }

    public function destroy(Periode $periode)
    {
        $periode->delete();

        return redirect()->route('periode.index')->with('sukses', 'Periode dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);
    }
}
