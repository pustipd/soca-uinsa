<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $connection = 'soca';
    protected $table = 'kriteria_soca';

    public function ujian()
    {
        return $this->hasMany(Ujian::class, 'id_kriteria');
    }
}
