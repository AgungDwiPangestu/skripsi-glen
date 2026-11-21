# SPK Seleksi Atlet Esports Valorant (AHP–TOPSIS)

Aplikasi web Laravel 12 untuk seleksi atlet divisi Valorant, Gaming Garage UTDI.

## Menjalankan

1. Buat database `spk_valorant` di MySQL (HeidiSQL/phpMyAdmin Laragon), lalu isi `DB_PASSWORD` di `.env` jika root memakai password.
2. `php artisan migrate --seed` — membuat tabel, akun admin, dan 7 calon kriteria.
3. `php artisan serve`, buka http://127.0.0.1:8000
4. Login: `admin@gaminggarage.test` / `password` (ganti lewat menu Profile).

Setelah mengubah tampilan: `npm run build`. Tes: `php artisan test`.

## Peta kode

| Bagian | File |
|---|---|
| Rumus AHP (normalisasi, bobot, λmaks, CI, CR) | `app/Services/Ahp.php` |
| Rumus TOPSIS (normalisasi, terbobot, A+/A−, D+/D−, V) | `app/Services/Topsis.php` |
| Uji rumus dengan contoh manual | `tests/Unit/SpkTest.php` |
| Uji alur aplikasi | `tests/Feature/AlurSpkTest.php` |
| Kelola kriteria / periode / calon atlet | `app/Http/Controllers/{Kriteria,Periode,CalonAtlet}Controller.php` |
| Input perbandingan + simpan bobot | `app/Http/Controllers/AhpController.php` |
| Proses ranking + laporan PDF | `app/Http/Controllers/TopsisController.php` |
| Struktur tabel | `database/migrations/2026_11_19_000000_create_spk_tables.php` |
| Route | `routes/web.php` |
