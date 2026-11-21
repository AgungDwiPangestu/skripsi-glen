<?php

namespace App\Services;

use InvalidArgumentException;

class Ahp
{
    // Random Index (Saaty) untuk n = 1..10
    public const RI = [1 => 0, 2 => 0, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49];

    /**
     * @param array<int, array<int, float>> $a matriks perbandingan berpasangan n x n (indeks 0..n-1)
     */
    public static function hitung(array $a): array
    {
        $n = count($a);
        if ($n < 1 || $n > 10) {
            throw new InvalidArgumentException('Jumlah kriteria harus 1 sampai 10 (batas tabel RI Saaty).');
        }

        // Langkah 2: jumlah tiap kolom, lalu bagi tiap elemen dengan jumlah kolomnya
        $jumlahKolom = [];
        for ($j = 0; $j < $n; $j++) {
            $jumlahKolom[$j] = array_sum(array_column($a, $j));
        }
        $normal = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normal[$i][$j] = $a[$i][$j] / $jumlahKolom[$j];
            }
        }

        // Langkah 3: bobot prioritas = rata-rata baris matriks ternormalisasi
        $bobot = array_map(fn ($baris) => array_sum($baris) / $n, $normal);

        // Langkah 4: lambda maks = rata-rata dari (A.w)i / wi
        $aw = [];
        for ($i = 0; $i < $n; $i++) {
            $aw[$i] = 0;
            for ($j = 0; $j < $n; $j++) {
                $aw[$i] += $a[$i][$j] * $bobot[$j];
            }
        }
        $lambdaMaks = array_sum(array_map(fn ($i) => $aw[$i] / $bobot[$i], range(0, $n - 1))) / $n;

        // Langkah 5: CI dan CR (untuk n <= 2 matriks selalu konsisten, RI = 0)
        $ci = $n > 1 ? ($lambdaMaks - $n) / ($n - 1) : 0;
        $ri = self::RI[$n];
        $cr = $ri > 0 ? $ci / $ri : 0;

        return [
            'jumlah_kolom' => $jumlahKolom,
            'normal' => $normal,
            'bobot' => $bobot,
            'aw' => $aw,
            'lambda_maks' => $lambdaMaks,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
            'konsisten' => $cr <= 0.1,
        ];
    }
}
