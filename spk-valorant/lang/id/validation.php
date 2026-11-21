<?php

// Hanya aturan yang dipakai aplikasi ini; aturan lain jatuh ke bahasa Inggris (fallback_locale).
return [
    'after_or_equal' => ':attribute harus tanggal setelah atau sama dengan :date.',
    'between' => ['numeric' => ':attribute harus di antara :min dan :max.'],
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Password salah.',
    'date' => ':attribute bukan tanggal yang valid.',
    'email' => ':attribute harus alamat email yang valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'lowercase' => ':attribute harus huruf kecil.',
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'numeric' => ':attribute harus berupa angka.',
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah dipakai.',

    'attributes' => [
        'kode' => 'kode',
        'nama' => 'nama',
        'jenis' => 'jenis',
        'keterangan' => 'keterangan',
        'tanggal_mulai' => 'tanggal mulai',
        'tanggal_selesai' => 'tanggal selesai',
        'riot_id' => 'Riot ID',
        'nilai.*' => 'nilai',
        'nilai.*.*' => 'nilai perbandingan',
        'name' => 'nama',
        'password' => 'password',
    ],
];
