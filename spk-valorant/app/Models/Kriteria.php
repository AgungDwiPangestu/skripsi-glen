<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $fillable = ['kode', 'nama', 'jenis', 'keterangan'];

    public function bobot()
    {
        return $this->hasOne(Bobot::class);
    }
}
