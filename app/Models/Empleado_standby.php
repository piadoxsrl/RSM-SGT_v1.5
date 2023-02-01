<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado_standby extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_cli',
        'id_ter',
        'id_empl',
        'subseccion',
        'fecha',
        'accion',
        'ingreso',
        'standby',
    ];
}
