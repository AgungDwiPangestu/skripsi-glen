<?php

namespace App\Http\Controllers;

use App\Models\Bobot;
use App\Models\Kriteria;
use App\Models\PerbandinganAhp;
use App\Services\Ahp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AhpController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::with('bobot')->orderBy('id')->get()->values();
        $matriks = $this->matriks($kriteria);
        $hasil = $kriteria->count() >= 1 && $kriteria->count() <= 10 ? Ahp::hitung($matriks) : null;

        return view('ahp.index', compact('kriteria', 'matriks', 'hasil'));
    }

    public function store(Request $request)
    {
        $kriteria = Kriteria::orderBy('id')->get()->values();
        if ($kriteria->isEmpty() || $kriteria->count() > 10) {
            return back()->with('gagal', 'AHP membutuhkan 1 sampai 10 kriteria (batas tabel RI).');
        }

        $aturan = [];
        foreach ($kriteria as $i => $k1) {
            foreach ($kriteria->slice($i + 1) as $k2) {
                $aturan["nilai.{$k1->id}.{$k2->id}"] = 'required|numeric|between:0.111,9';
            }
        }
        $input = $request->validate($aturan)['nilai'] ?? [];

        DB::transaction(function () use ($kriteria, $input) {
            foreach ($kriteria as $i => $k1) {
                foreach ($kriteria->slice($i + 1) as $k2) {
                    PerbandinganAhp::updateOrCreate(
                        ['kriteria1_id' => $k1->id, 'kriteria2_id' => $k2->id],
                        ['nilai' => $input[$k1->id][$k2->id]]
                    );
                }
            }
        });

        $hasil = Ahp::hitung($this->matriks($kriteria));

        // bobot hanya disimpan jika konsisten, supaya TOPSIS tidak memakai bobot dari matriks yang tidak valid
        DB::transaction(function () use ($kriteria, $hasil) {
            Bobot::query()->delete();
            if ($hasil['konsisten']) {
                foreach ($kriteria as $i => $k) {
                    Bobot::create(['kriteria_id' => $k->id, 'nilai' => $hasil['bobot'][$i]]);
                }
            }
        });

        $cr = number_format($hasil['cr'], 4, ',', '.');

        return $hasil['konsisten']
            ? redirect()->route('ahp.index')->with('sukses', "Konsisten (CR = $cr). Bobot disimpan.")
            : redirect()->route('ahp.index')->with('gagal', "Tidak konsisten (CR = $cr > 0,1). Perbaiki perbandingan; bobot belum disimpan.");
    }

    /** Matriks n x n dari tabel perbandingan_ahp; sel bawah = kebalikan sel atas, pasangan kosong = 1. */
    private function matriks($kriteria): array
    {
        $tersimpan = PerbandinganAhp::all()->keyBy(fn ($p) => $p->kriteria1_id.'-'.$p->kriteria2_id);
        $a = [];
        foreach ($kriteria as $i => $k1) {
            foreach ($kriteria as $j => $k2) {
                if ($i === $j) {
                    $a[$i][$j] = 1.0;
                } elseif ($i < $j) {
                    $a[$i][$j] = $tersimpan["{$k1->id}-{$k2->id}"]->nilai ?? 1.0;
                } else {
                    $a[$i][$j] = 1 / ($tersimpan["{$k2->id}-{$k1->id}"]->nilai ?? 1.0);
                }
            }
        }

        return $a;
    }
}
