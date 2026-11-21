<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonAtlet extends Model
{
    protected $table = 'calon_atlet';
    protected $fillable = ['periode_id', 'kode', 'nama', 'riot_id', 'role'];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}
