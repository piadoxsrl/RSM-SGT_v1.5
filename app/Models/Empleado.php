<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empleado extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'ci',
        'nombre',
        'apellido',
        'sug_laudo',
        'sug_carne_salud',
        'sug_lic_conducir',
    ];
}
