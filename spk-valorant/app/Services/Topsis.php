<?php

namespace App\Services;

class Topsis
{
    /**
     * @param array<int, array<int, float>> $x     matriks keputusan: $x[alternatif][kriteria]
     * @param array<int, float>             $w     bobot tiap kriteria (dari AHP)
     * @param array<int, string>            $jenis 'benefit' atau 'cost' tiap kriteria
     */
    public static function hitung(array $x, array $w, array $jenis): array
    {
        $alternatif = array_keys($x);
        $kriteria = array_keys($w);

        // Langkah 2: normalisasi r = x / akar(jumlah kuadrat kolom)
        $pembagi = [];
        foreach ($kriteria as $j) {
            $pembagi[$j] = sqrt(array_sum(array_map(fn ($i) => $x[$i][$j] ** 2, $alternatif)));
        }
        $r = $y = [];
        foreach ($alternatif as $i) {
            foreach ($kriteria as $j) {
                // kolom bernilai nol semua: pembagi 0, nilai dinormalisasi dianggap 0
                $r[$i][$j] = $pembagi[$j] > 0 ? $x[$i][$j] / $pembagi[$j] : 0;
                // Langkah 3: normalisasi terbobot y = w * r
                $y[$i][$j] = $w[$j] * $r[$i][$j];
            }
        }

        // Langkah 4: solusi ideal positif (A+) dan negatif (A-)
        $aPlus = $aMinus = [];
        foreach ($kriteria as $j) {
            $kolom = array_column($y, $j);
            $aPlus[$j] = $jenis[$j] === 'cost' ? min($kolom) : max($kolom);
            $aMinus[$j] = $jenis[$j] === 'cost' ? max($kolom) : min($kolom);
        }

        // Langkah 5 dan 6: jarak ke A+ / A-, lalu nilai preferensi V
        $dPlus = $dMinus = $v = [];
        foreach ($alternatif as $i) {
            $dPlus[$i] = sqrt(array_sum(array_map(fn ($j) => ($y[$i][$j] - $aPlus[$j]) ** 2, $kriteria)));
            $dMinus[$i] = sqrt(array_sum(array_map(fn ($j) => ($y[$i][$j] - $aMinus[$j]) ** 2, $kriteria)));
            $total = $dPlus[$i] + $dMinus[$i];
            // semua alternatif identik: tidak ada pembeda, V = 0
            $v[$i] = $total > 0 ? $dMinus[$i] / $total : 0;
        }

        // Ranking dari V terbesar
        $urutan = $v;
        arsort($urutan);
        $ranking = [];
        $peringkat = 1;
        foreach (array_keys($urutan) as $i) {
            $ranking[$i] = $peringkat++;
        }

        return compact('pembagi', 'r', 'y', 'aPlus', 'aMinus', 'dPlus', 'dMinus', 'v', 'ranking');
    }
}
