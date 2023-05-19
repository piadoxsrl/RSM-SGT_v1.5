<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empresat extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'id',
        'nombre',
        'rut',
        'razon',
        'seccion',
        'usuario',
        'clave',
        'tipo',
        'nro_poliza',
        'nro_licit',
        'nro_pedido',
        'estado',
        'id_cli',
    ];
}
