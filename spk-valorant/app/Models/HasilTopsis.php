<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilTopsis extends Model
{
    protected $table = 'hasil_topsis';
    protected $fillable = ['periode_id', 'calon_atlet_id', 'd_plus', 'd_minus', 'preferensi', 'ranking'];

    public function calonAtlet()
    {
        return $this->belongsTo(CalonAtlet::class);
    }
}
