<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'id_cli',
        'id_ter',
        'subseccion',
        'id_documento',
        'mes',
        'anio',
        'id_tipo_doc',
        'valor',
        'estado',
    ];
}