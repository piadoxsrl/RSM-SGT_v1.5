<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Terceriza extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_tercerizacion',
        'id_cli',
        'id_ter',
        'mes',
        'anio',
        'estado',
        'subseccion',
        'coment_emp',
        'coment_trab'
    ];
}