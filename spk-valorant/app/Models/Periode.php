<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $table = 'periode';
    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public function calonAtlet()
    {
        return $this->hasMany(CalonAtlet::class);
    }

    public function hasilTopsis()
    {
        return $this->hasMany(HasilTopsis::class)->orderBy('ranking');
    }
}
