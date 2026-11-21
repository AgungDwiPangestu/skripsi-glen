<?php

namespace Tests\Unit;

use App\Services\Ahp;
use App\Services\Topsis;
use PHPUnit\Framework\TestCase;

class SpkTest extends TestCase
{
    public function test_ahp_matriks_konsisten_sempurna(): void
    {
        // A > B dua kali, B > C dua kali, A > C empat kali: bobot 4/7, 2/7, 1/7 dan CR = 0
        $hasil = Ahp::hitung([
            [1, 2, 4],
            [1 / 2, 1, 2],
            [1 / 4, 1 / 2, 1],
        ]);

        $this->assertEqualsWithDelta([4 / 7, 2 / 7, 1 / 7], $hasil['bobot'], 1e-9);
        $this->assertEqualsWithDelta(3, $hasil['lambda_maks'], 1e-9);
        $this->assertEqualsWithDelta(0, $hasil['cr'], 1e-9);
        $this->assertTrue($hasil['konsisten']);
    }

    public function test_ahp_matriks_tidak_konsisten(): void
    {
        // A > B, B > C, tetapi C jauh > A: harus terdeteksi tidak konsisten
        $hasil = Ahp::hitung([
            [1, 9, 1 / 9],
            [1 / 9, 1, 9],
            [9, 1 / 9, 1],
        ]);

        $this->assertGreaterThan(0.1, $hasil['cr']);
        $this->assertFalse($hasil['konsisten']);
    }

    public function test_topsis_benefit_simetris(): void
    {
        $hasil = Topsis::hitung([[1, 2], [2, 1]], [0.5, 0.5], ['benefit', 'benefit']);

        $this->assertEqualsWithDelta([0.5, 0.5], $hasil['v'], 1e-9);
    }

    public function test_topsis_cost(): void
    {
        // Alternatif 1 lebih buruk di C1 (benefit) dan di C2 (cost, nilainya lebih besar)
        $hasil = Topsis::hitung([[1, 2], [2, 1]], [0.5, 0.5], ['benefit', 'cost']);

        $this->assertEqualsWithDelta([0, 1], $hasil['v'], 1e-9);
        $this->assertSame(2, $hasil['ranking'][0]);
        $this->assertSame(1, $hasil['ranking'][1]);
    }

    public function test_topsis_normalisasi(): void
    {
        // Kolom 3 dan 4: akar(9 + 16) = 5, jadi r = 0,6 dan 0,8
        $hasil = Topsis::hitung([[3], [4]], [1], ['benefit']);

        $this->assertEqualsWithDelta([[0.6], [0.8]], $hasil['r'], 1e-9);
        $this->assertEqualsWithDelta([0, 1], $hasil['v'], 1e-9);
    }
}
