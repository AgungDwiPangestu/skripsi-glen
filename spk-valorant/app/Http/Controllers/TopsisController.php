<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Periode;
use App\Services\Topsis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class TopsisController extends Controller
{
    public function show(Periode $periode)
    {
        [$kriteria, $calon, $hasil, $error] = $this->hitung($periode);

        return view('topsis.show', compact('periode', 'kriteria', 'calon', 'hasil', 'error'));
    }

    public function store(Periode $periode)
    {
        [, $calon, $hasil, $error] = $this->hitung($periode);
        if ($error) {
            return back()->with('gagal', $error);
        }

        DB::transaction(function () use ($periode, $calon, $hasil) {
            $periode->hasilTopsis()->delete();
            foreach ($calon as $i => $c) {
                $periode->hasilTopsis()->create([
                    'calon_atlet_id' => $c->id,
                    'd_plus' => $hasil['dPlus'][$i],
                    'd_minus' => $hasil['dMinus'][$i],
                    'preferensi' => $hasil['v'][$i],
                    'ranking' => $hasil['ranking'][$i],
                ]);
            }
        });

        return redirect()->route('periode.show', $periode)->with('sukses', 'Hasil TOPSIS disimpan.');
    }

    public function laporan(Periode $periode)
    {
        $hasil = $periode->hasilTopsis()->with('calonAtlet')->get();
        if ($hasil->isEmpty()) {
            return back()->with('gagal', 'Belum ada hasil TOPSIS untuk periode ini.');
        }

        return Pdf::loadView('topsis.laporan', compact('periode', 'hasil'))
            ->download('laporan-seleksi-'.str($periode->nama)->slug().'.pdf');
    }

    /** Menyusun matriks keputusan dari database lalu menjalankan TOPSIS. */
    private function hitung(Periode $periode): array
    {
        $kriteria = Kriteria::with('bobot')->orderBy('id')->get()->values();
        $calon = $periode->calonAtlet()->with('nilai')->orderBy('id')->get()->values();

        $error = match (true) {
            $kriteria->isEmpty() => 'Belum ada kriteria.',
            $kriteria->contains(fn ($k) => ! $k->bobot) => 'Bobot belum lengkap. Isi perbandingan AHP sampai konsisten (CR maksimal 0,1).',
            $calon->isEmpty() => 'Belum ada calon atlet pada periode ini.',
            default => null,
        };
        if ($error) {
            return [$kriteria, $calon, null, $error];
        }

        $x = [];
        foreach ($calon as $i => $c) {
            $nilai = $c->nilai->pluck('nilai', 'kriteria_id');
            foreach ($kriteria as $j => $k) {
                if (! isset($nilai[$k->id])) {
                    return [$kriteria, $calon, null, "Nilai {$c->kode} untuk {$k->kode} belum diisi."];
                }
                $x[$i][$j] = $nilai[$k->id];
            }
        }

        $hasil = Topsis::hitung($x, $kriteria->map(fn ($k) => $k->bobot->nilai)->all(), $kriteria->pluck('jenis')->all());
        $hasil['x'] = $x;

        return [$kriteria, $calon, $hasil, null];
    }
}
