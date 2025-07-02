<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado_empresa extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_cli',
        'id_ter',
        'subseccion',
        'id_empl',
        'ingreso',
        'egreso',
        'cargo',
        'standby',
        'fecha_csalud',
        'fecha_didentidad',
        'fecha_altabps',
        'fecha_bajabps',
        'fecha_lconducir',
        'fecha_cbconducta',
        'fecha_dparentesco',
        'fecha_cmanipulacion',
        'fecha_fingreso',
    ];
}
