<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa_informe extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_informe',
        'id_cli',
        'fecha',
        'creacion',
        'nombre_archivo',
    ];
}