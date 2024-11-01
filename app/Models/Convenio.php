<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Convenio extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_grupo',
        'sector',
        'categoria',
        'cargo',
        'lau_min_men',
        'lau_min_h',
        'jornada_d',
        'jornada_h',
    ];
}
