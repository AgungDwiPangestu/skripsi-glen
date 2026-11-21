<?php

namespace Tests\Feature;

use App\Models\Bobot;
use App\Models\Kriteria;
use App\Models\Periode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurSpkTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_lengkap_ahp_topsis_laporan(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/kriteria', ['kode' => 'C1', 'nama' => 'ACS', 'jenis' => 'benefit'])->assertRedirect();
        $this->post('/kriteria', ['kode' => 'C2', 'nama' => 'Deaths', 'jenis' => 'cost'])->assertRedirect();
        [$c1, $c2] = Kriteria::orderBy('id')->get();

        // C1 3x lebih penting dari C2: bobot 0,75 dan 0,25
        $this->post('/ahp', ['nilai' => [$c1->id => [$c2->id => 3]]])->assertSessionHas('sukses');
        $this->assertEqualsWithDelta(0.75, Bobot::where('kriteria_id', $c1->id)->value('nilai'), 1e-9);

        $this->post('/periode', ['nama' => 'Uji'])->assertRedirect();
        $periode = Periode::first();
        $this->post("/periode/{$periode->id}/calon", ['kode' => 'A1', 'nama' => 'Satu', 'nilai' => [$c1->id => 100, $c2->id => 20]]);
        $this->post("/periode/{$periode->id}/calon", ['kode' => 'A2', 'nama' => 'Dua', 'nilai' => [$c1->id => 200, $c2->id => 10]]);

        $this->get("/periode/{$periode->id}/topsis")->assertOk()->assertSee('A2');
        $this->post("/periode/{$periode->id}/topsis")->assertSessionHas('sukses');

        // A2 unggul di kedua kriteria
        $this->assertSame('A2', $periode->hasilTopsis()->first()->calonAtlet->kode);
        $this->get("/periode/{$periode->id}")->assertOk();
        $this->get("/periode/{$periode->id}/laporan")->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_bobot_tidak_disimpan_jika_tidak_konsisten(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['C1', 'C2', 'C3'] as $kode) {
            Kriteria::create(['kode' => $kode, 'nama' => $kode, 'jenis' => 'benefit']);
        }
        [$a, $b, $c] = Kriteria::orderBy('id')->pluck('id');

        $this->post('/ahp', ['nilai' => [$a => [$b => 9, $c => 1 / 9], $b => [$c => 9]]])->assertSessionHas('gagal');
        $this->assertSame(0, Bobot::count());

        $periode = Periode::create(['nama' => 'Uji']);
        $this->post("/periode/{$periode->id}/topsis")->assertSessionHas('gagal');
    }

    public function test_halaman_wajib_login(): void
    {
        $this->get('/kriteria')->assertRedirect('/login');
        $this->get('/register')->assertNotFound();
    }
}
