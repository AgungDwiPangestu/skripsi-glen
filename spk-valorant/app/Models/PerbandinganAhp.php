<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerbandinganAhp extends Model
{
    protected $table = 'perbandingan_ahp';
    protected $fillable = ['kriteria1_id', 'kriteria2_id', 'nilai'];
}
