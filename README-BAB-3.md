# Kerangka dan Rincian Penyusunan BAB III: Metode Penelitian
**Naskah Skripsi:** *Sistem Pendukung Keputusan Seleksi Atlet Esports Valorant Menggunakan Metode AHP dan TOPSIS (Studi Kasus: Gaming Garage Universitas Teknologi Digital Indonesia)*  
**Penulis:** Glen Maulana Jacobus (NIM: 235610016)  
**Program Studi:** Sistem Informasi, FTI, Universitas Teknologi Digital Indonesia (UTDI)

---

## 1. Ikhtisar Struktur Bab III
Berdasarkan pedoman resmi template FTI UTDI 2026 dan aturan kerja naskah pada `CLAUDE.md`, Bab III disajikan secara lengkap dalam format **kalimat pasif** (tanpa kata ganti "saya/kami") yang memuat 4 pilar utama:

```
BAB III METODE PENELITIAN
├── 3.1 Alur Penelitian (Bagan & Penjelasan Prosedural)
├── 3.2 Bahan dan Data Penelitian (Data Primer, Sekunder, & Tabel 3.1 Kriteria)
├── 3.3 Peralatan Penelitian (Tabel 3.2 Hardware, Software, & Lingkungan Dev)
├── 3.4 Prosedur Pengumpulan dan Pengolahan Data
│   ├── 3.4.1 Teknik Pengumpulan Data (Wawancara, Observasi, Kuesioner, Tracker.gg)
│   ├── 3.4.2 Tahapan Algoritma Komputasi AHP (Matriks, Normalisasi, Bobot, Uji CR)
│   └── 3.4.3 Tahapan Algoritma Komputasi TOPSIS (Normalisasi, Solusi Ideal, Jarak, Vi)
└── 3.5 Analisis dan Perancangan Sistem
    ├── 3.5.1 Analisis Sistem Berjalan (Flowchart Manual & Masalah Subjektivitas)
    ├── 3.5.2 Analisis Sistem Usulan (Flowchart SPK Terkomputerisasi)
    ├── 3.5.3 Analisis Kebutuhan Sistem (Fungsional & Non-Fungsional)
    ├── 3.5.4 Perancangan Arsitektur Sistem (Three-Tier MVC Laravel)
    ├── 3.5.5 Pemodelan Perangkat Lunak (Use Case Diagram & Activity Diagram)
    ├── 3.5.6 Perancangan Basis Data (ERD & Struktur Tabel Database)
    ├── 3.5.7 Perancangan Antarmuka Pengguna (Mockup UI)
    └── 3.5.8 Rencana Pengujian Sistem (Black Box, Akurasi Excel, SUS)
```

---

## 2. Rincian Per Bagian Bab III

### 3.1 Alur Penelitian
Menggambarkan diagram alir tahapan penelitian dari awal hingga akhir dalam bentuk bagan terstruktur:
1. **Identifikasi Masalah & Studi Literatur**: Menelaah kendala seleksi di Gaming Garage UTDI dan mengkaji teori SPK, AHP, TOPSIS, serta metrik Valorant.
2. **Pengumpulan Data Awal**: Wawancara pengurus Gaming Garage UTDI dan observasi *open recruitment* atlet divisi Valorant.
3. **Perumusan Kriteria & Pembobotan AHP**: Menetapkan kriteria seleksi, menyebarkan kuesioner perbandingan berpasangan ke pengurus, serta menguji konsistensi ($CR \le 0,10$).
4. **Pengumpulan Data Alternatif**: Mengumpulkan data statistik calon atlet dari *tracker.gg* (dengan persetujuan) dan penilaian non-teknis tim.
5. **Analisis & Perancangan Sistem**: Merancang alur sistem, kebutuhan fungsional, pemodelan UML (*Use Case*, *Activity Diagram*), dan skema basis data ERD.
6. **Implementasi Sistem**: Mengembangkan aplikasi web menggunakan PHP 8.2, *framework* Laravel 11, dan MySQL.
7. **Pengujian & Validasi**:
   - *Black Box Testing* (uji fungsional tombol dan modul).
   - *Uji Akurasi* (mencocokkan komputasi sistem dengan perhitungan manual di Excel).
   - *System Usability Scale* (kuesioner kepuasan pengguna pengurus).
8. **Penarikan Kesimpulan & Penyusunan Laporan**: Menyusun hasil temuan ke dalam naskah skripsi.

---

### 3.2 Bahan dan Data Penelitian
Mengelompokkan data yang digunakan sesuai fungsinya:
- **Data Primer**:
  - Hasil wawancara mendalam dengan pengurus/kapten divisi Valorant.
  - Hasil kuesioner perbandingan berpasangan AHP (skala 1–9) yang diisi pengurus.
  - Data pendaftar *open recruitment* 2026 yang **dianonimkan** (A1, A2, dst.) untuk menjaga privasi mahasiswa.
  - Statistik performa *in-game* (Rank, ACS, K/D, Headshot %) dari *tracker.gg*.
- **Data Sekunder**:
  - Dokumen pedoman kompetisi resmi dari PBESI.
  - 14 literatur jurnal dan buku teks ilmiah terverifikasi.
  - Publikasi media sosial resmi Instagram `@gaminggarage.utdi`.

#### Tabel 3.1 Kriteria Seleksi Atlet Valorant
| Kode | Kriteria | Deskripsi & Indikator | Sumber Data | Jenis (Sifat) |
|---|---|---|---|---|
| **C1** | Rank / Tier Kompetitif | Peringkat akun pemain (Iron s.d. Radiant) | tracker.gg / Tangkapan Layar Akun | Benefit |
| **C2** | Average Combat Score (ACS) | Rata-rata skor kontribusi tempur per ronde | tracker.gg | Benefit |
| **C3** | Kill/Death (K/D) Ratio | Rasio efisiensi eliminasi terhadap kematian | tracker.gg | Benefit |
| **C4** | Headshot Percentage (HS %) | Persentase akurasi tembakan tepat di kepala | tracker.gg | Benefit |
| **C5** | Penguasaan Role | Fleksibilitas & keahlian peran (Duelist/Initiator/dll) | Observasi / Form Pendaftaran | Benefit |
| **C6** | Komitmen Latihan | Kesediaan menghadiri jadwal latihan & scrim | Kuesioner Komitmen Pendaftar | Benefit |
| **C7** | Kemampuan Komunikasi | Kualitas koordinasi info & *callout* saat bermain | Observasi Tryout / Scrim Internal | Benefit |

---

### 3.3 Peralatan Penelitian
Menjelaskan seluruh instrumen perangkat keras dan perangkat lunak yang digunakan secara spesifik:

#### Tabel 3.2 Kebutuhan Perangkat Keras dan Perangkat Lunak
| Kategori | Nama Perangkat / Spesifikasi | Versi | Kegunaan |
|---|---|---|---|
| **Perangkat Keras** | Laptop ASUS (AMD Ryzen / Intel Core, RAM 16GB, SSD 512GB) | - | Lingkungan komputasi, pengembangan kode, dan pengujian |
| **Sistem Operasi** | Microsoft Windows 11 Home 64-bit | Build 26100+ | Sistem operasi lingkungan kerja pengembangan |
| **Bahasa Pemrograman** | PHP (Hypertext Preprocessor) | 8.2 / 8.3 | Bahasa pemrograman sisi server (*backend logic*) |
| **Web Framework** | Laravel Framework | 11.x | Kerangka kerja pengembangan MVC aplikasi web |
| **Basis Data** | MySQL Database Server | 8.0+ | Penyimpanan data relasional pengguna, kriteria, dan hasil SPK |
| **Text Editor / IDE** | Visual Studio Code | 1.95+ | Editor teks dan penulisan kode program |
| **Web Browser** | Google Chrome / Microsoft Edge | Terbaru | Media eksekusi dan peninjauan antarmuka sistem |
| **Alat Pemodelan** | draw.io / StarUML | - | Pembuatan diagram visual UML dan skema ERD |
| **Perhitungan Manual** | Microsoft Excel | 2021 / 365 | Lembar kerja simulasi validasi akurasi perhitungan matematis |
| **Pustaka Pendukung** | `barryvdh/laravel-dompdf` | Terbaru | Pustaka konversi tampilan HTML menjadi laporan cetak PDF |

---

### 3.4 Prosedur Pengumpulan dan Pengolahan Data

#### 3.4.1 Teknik Pengumpulan Data
1. **Wawancara**: Tanya jawab terstruktur dengan pengurus Gaming Garage UTDI mengenai kendala seleksi dan kebutuhan standar atlet.
2. **Observasi Lapangan**: Pengamatan alur pendaftaran *open recruitment* 9–30 November 2026.
3. **Kuesioner AHP**: Pengisian matriks perbandingan berpasangan kriteria oleh pengambil keputusan menggunakan skala Saaty 1–9.
4. **Ekstraksi Metrik tracker.gg**: Pengambilan data profil publik pendaftar dengan persetujuan (*consent*).
5. **Studi Kepustakaan**: Penelaahan jurnal dan referensi ilmiah pendukung.

#### 3.4.2 Tahapan Algoritma AHP
1. Pembentukan Matriks Perbandingan Berpasangan ($n \times n$).
2. Normalisasi kolom matriks.
3. Perhitungan bobot prioritas kriteria ($w_j$).
4. Perhitungan nilai eigen maksimum ($\lambda_{\text{maks}}$).
5. Uji konsistensi: $CI = \frac{\lambda_{\text{maks}} - n}{n - 1}$ dan $CR = \frac{CI}{RI}$.
   - Ambang batas: $CR \le 0,10$.

#### 3.4.3 Tahapan Algoritma TOPSIS
1. Pembentukan Matriks Keputusan ($X_{m \times n}$) dari alternatif $A_i$ dan kriteria $C_j$.
2. Normalisasi matriks $R$ dengan rumus Euclidean: $r_{ij} = \frac{x_{ij}}{\sqrt{\sum_{i=1}^m x_{ij}^2}}$.
3. Pembentukan matriks normalisasi terbobot: $y_{ij} = w_j \times r_{ij}$.
4. Penentuan Solusi Ideal Positif ($A^+$) dan Negatif ($A^-$).
5. Perhitungan jarak separasi Euclidean ($D_i^+$ dan $D_i^-$).
6. Perhitungan nilai preferensi relatif: $V_i = \frac{D_i^-}{D_i^+ + D_i^-}$.
7. Pengurutan *ranking* dari nilai $V_i$ terbesar ke terkecil.

---

### 3.5 Analisis dan Perancangan Sistem

#### 3.5.1 Analisis Sistem Berjalan vs Sistem Usulan
- **Sistem Berjalan**: Pendaftar mengisi form -> Pengurus membaca tanpa kriteria baku -> Penilaian subjektif/diskusi tanpa data terukur -> Keputusan rentan bias dan tidak terdokumentasi rapi.
- **Sistem Usulan**: Pendaftar memasukkan data & ID tracker.gg -> Pengurus mengisi matriks bobot AHP (sistem memvalidasi CR $\le$ 0,1) -> Sistem mengalkulasi TOPSIS otomatis -> Sistem menyajikan rekomendasi *ranking* objektif dan ekspor laporan PDF.

#### 3.5.2 Kebutuhan Fungsional & Non-Fungsional
- **Kebutuhan Fungsional (Functional Requirements)**:
  1. Modul Autentikasi Pengguna (Login/Logout pengurus & kapten tim via Laravel Breeze).
  2. Modul Manajemen Kriteria (Tambah, ubah, hapus, lihat kriteria C1–C7).
  3. Modul Matriks Perbandingan AHP (Input matriks perbandingan berpasangan, kalkulasi otomatis bobot $w_j$, dan validasi konsistensi $CR \le 0,1$).
  4. Modul Manajemen Calon Atlet (Input profil pendaftar, data akun Valorant, dan nilai performa).
  5. Modul Kalkulasi TOPSIS & Perangkingan (Normalisasi, matriks terbobot, jarak ideal, dan pemeringkatan nilai $V_i$).
  6. Modul Laporan & Cetak PDF (Mencetak rekapitulasi keputusan perankingan atlet resmi).
  7. Modul Riwayat Periode Rekrutmen (Mengarsipkan hasil seleksi per angkatan/periode).
- **Kebutuhan Non-Fungsional**: Kinerja responsif (< 3 detik per kalkulasi), keamanan sandi terenkripsi Bcrypt, antarmuka intuitif, dan kompabilitas lintas peramban (*cross-browser*).

#### 3.5.3 Pemodelan UML
1. **Use Case Diagram**: Aktor Admin/Pengurus berinteraksi dengan Use Case Kelola Kriteria, Input Matriks AHP, Kelola Calon Atlet, Proses TOPSIS, dan Cetak Laporan.
2. **Activity Diagram**: Menggambarkan alur aktivitas kalkulasi AHP-TOPSIS dari input matriks hingga muncul daftar peringkat.
3. **Class Diagram**: Menggambarkan relasi antar class Controller, Model Eloquent, dan Service komputasi matematis.

#### 3.5.4 Perancangan Basis Data (ERD)
Daftar 8 entitas tabel relasional MySQL:
1. `users` (id, name, email, password, role, timestamps)
2. `periode` (id, nama_periode, tahun, status_aktif, timestamps)
3. `kriteria` (id, kode_kriteria, nama_kriteria, jenis, deskripsi, timestamps)
4. `perbandingan_ahp` (id, periode_id, kriteria_1_id, kriteria_2_id, nilai_perbandingan, timestamps)
5. `bobot_kriteria` (id, periode_id, kriteria_id, nilai_bobot, timestamps)
6. `calon_atlet` (id, periode_id, kode_alternatif, nama_samaran, riot_id, timestamps)
7. `nilai_alternatif` (id, calon_atlet_id, kriteria_id, nilai_asli, timestamps)
8. `hasil_topsis` (id, periode_id, calon_atlet_id, d_plus, d_minus, nilai_preferensi_v, ranking, timestamps)

#### 3.5.5 Rencana Pengujian
1. **Black Box Testing**: Menguji fungsionalitas seluruh form input, validasi input numerik, dan respon tombol.
2. **Uji Validasi Akurasi Komputasi**: Mencocokkan hasil perhitungan sistem dengan perhitungan manual di Microsoft Excel dengan toleransi selisih pembulatan $\le 0,0001$.
3. **System Usability Scale (SUS)**: Menguji tingkat kepuasan dan kemudahan penggunaan oleh pengurus Gaming Garage UTDI melalui kuesioner 10 butir pertanyaan terstandar.
