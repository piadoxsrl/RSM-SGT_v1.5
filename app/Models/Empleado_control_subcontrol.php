<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empleado_control_subcontrol extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'id',
        'id_empl',
        'id_tipo_control',
        'id_tipo_subcontrol',
        'nota',
        'mes',
        'anio',
    ];
}
