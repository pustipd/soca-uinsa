<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ujian extends Model
{
    use HasFactory;

    protected $connection = 'soca';
    protected $table = 'ujian_soca';

    public function peserta()
    {
        return $this->hasMany(Peserta::class, 'id_ujian_soca');
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria');
    }
}
