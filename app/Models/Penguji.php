<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penguji extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'penguji';

    public function peserta()
    {
        return $this->hasMany(Peserta::class, 'id_penguji1');
    }
}
