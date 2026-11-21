<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Seleksi — {{ $periode->nama }}</title>
    <style>
        /* DejaVu Serif bawaan dompdf: font Times bawaan PDF tidak punya karakter seperti − dan — */
        body { font-family: "DejaVu Serif", serif; font-size: 12pt; color: #000; }
        h1 { font-size: 14pt; text-align: center; margin: 0; }
        h2 { font-size: 12pt; text-align: center; margin: 4px 0 16px; font-weight: normal; }
        table { width: 100%; border-collapse: collapse; font-size: 10pt; }
        th, td { border: 1px solid #000; padding: 4px 6px; }
        th { background: #eee; }
        .angka { text-align: right; }
        .kecil { font-size: 10pt; margin-top: 16px; }
    </style>
</head>
<body>
    <h1>Laporan Hasil Seleksi Atlet Esports Valorant</h1>
    <h2>Gaming Garage Universitas Teknologi Digital Indonesia — {{ $periode->nama }}</h2>

    <table>
        <thead>
            <tr><th>Ranking</th><th>Kode</th><th>Nama</th><th>Role</th><th>D+</th><th>D−</th><th>Nilai preferensi (V)</th></tr>
        </thead>
        <tbody>
            @foreach ($hasil as $h)
                <tr>
                    <td class="angka">{{ $h->ranking }}</td>
                    <td>{{ $h->calonAtlet->kode }}</td>
                    <td>{{ $h->calonAtlet->nama }}</td>
                    <td>{{ $h->calonAtlet->role }}</td>
                    <td class="angka">{{ number_format($h->d_plus, 4, ',', '.') }}</td>
                    <td class="angka">{{ number_format($h->d_minus, 4, ',', '.') }}</td>
                    <td class="angka">{{ number_format($h->preferensi, 4, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="kecil">Diproses dengan metode AHP (pembobotan) dan TOPSIS (perangkingan) pada {{ $hasil->first()->created_at->format('d/m/Y H:i') }}. Dicetak {{ now()->format('d/m/Y H:i') }}.</p>
</body>
</html>
