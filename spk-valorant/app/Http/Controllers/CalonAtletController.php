<?php

namespace App\Http\Controllers;

use App\Models\CalonAtlet;
use App\Models\Kriteria;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CalonAtletController extends Controller
{
    public function create(Periode $periode)
    {
        return view('calon.form', [
            'periode' => $periode,
            'calon' => new CalonAtlet,
            'kriteria' => Kriteria::orderBy('id')->get(),
            'nilai' => [],
        ]);
    }

    public function store(Request $request, Periode $periode)
    {
        $this->simpan($request, $periode, new CalonAtlet(['periode_id' => $periode->id]));

        return redirect()->route('periode.show', $periode)->with('sukses', 'Calon atlet ditambahkan.');
    }

    public function edit(CalonAtlet $calon)
    {
        return view('calon.form', [
            'periode' => $calon->periode,
            'calon' => $calon,
            'kriteria' => Kriteria::orderBy('id')->get(),
            'nilai' => $calon->nilai->pluck('nilai', 'kriteria_id')->all(),
        ]);
    }

    public function update(Request $request, CalonAtlet $calon)
    {
        $this->simpan($request, $calon->periode, $calon);

        return redirect()->route('periode.show', $calon->periode)->with('sukses', 'Calon atlet diperbarui.');
    }

    public function destroy(CalonAtlet $calon)
    {
        $periode = $calon->periode;
        DB::transaction(function () use ($calon, $periode) {
            $calon->delete();
            $periode->hasilTopsis()->delete();
        });

        return redirect()->route('periode.show', $periode)->with('sukses', 'Calon atlet dihapus. Proses ulang TOPSIS.');
    }

    private function simpan(Request $request, Periode $periode, CalonAtlet $calon): void
    {
        $kriteria = Kriteria::orderBy('id')->get();
        $aturan = [
            'kode' => ['required', 'string', 'max:10', Rule::unique('calon_atlet')->where('periode_id', $periode->id)->ignore($calon)],
            'nama' => 'required|string|max:255',
            'riot_id' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:50',
        ];
        foreach ($kriteria as $k) {
            $aturan["nilai.{$k->id}"] = 'required|numeric|min:0';
        }
        $data = $request->validate($aturan, [], ['nilai.*' => 'nilai']);

        DB::transaction(function () use ($calon, $data, $kriteria, $periode) {
            $calon->fill($data)->save();
            foreach ($kriteria as $k) {
                $calon->nilai()->updateOrCreate(['kriteria_id' => $k->id], ['nilai' => $data['nilai'][$k->id]]);
            }
            // data berubah: ranking lama tidak berlaku lagi
            $periode->hasilTopsis()->delete();
        });
    }
}
