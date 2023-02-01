<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Control_empleado extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_empl',
        'estado',
        'dir_img',
        'valor',
        'mes',
        'anio',
        'id_cli',
        'id_ter',
        'subseccion',
        'id_tipo_control',
    ];
}
