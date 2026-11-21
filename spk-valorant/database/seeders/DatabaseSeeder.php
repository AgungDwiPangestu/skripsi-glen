<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin awal: ganti password setelah login pertama (menu Profile)
        User::firstOrCreate(
            ['email' => 'admin@gaminggarage.test'],
            ['name' => 'Admin', 'password' => 'password', 'email_verified_at' => now()]
        );

        // Calon kriteria (belum final, menunggu hasil wawancara); bisa diubah dari menu Kriteria
        $skalaPengurus = 'Penilaian pengurus: 1 sangat kurang, 2 kurang, 3 cukup, 4 baik, 5 sangat baik';
        $kriteria = [
            ['C1', 'Rank', 'benefit', 'Iron 1, Bronze 2, Silver 3, Gold 4, Platinum 5, Diamond 6, Ascendant 7, Immortal 8, Radiant 9'],
            ['C2', 'ACS (Average Combat Score)', 'benefit', 'Angka ACS dari tracker.gg'],
            ['C3', 'K/D ratio', 'benefit', 'Angka K/D dari tracker.gg, mis. 1.15'],
            ['C4', 'Headshot %', 'benefit', 'Persentase headshot dari tracker.gg, mis. 24.5'],
            ['C5', 'Penguasaan role', 'benefit', $skalaPengurus],
            ['C6', 'Komitmen latihan', 'benefit', $skalaPengurus],
            ['C7', 'Komunikasi', 'benefit', $skalaPengurus],
        ];
        foreach ($kriteria as [$kode, $nama, $jenis, $keterangan]) {
            Kriteria::firstOrCreate(['kode' => $kode], ['nama' => $nama, 'jenis' => $jenis, 'keterangan' => $keterangan]);
        }
    }
}
