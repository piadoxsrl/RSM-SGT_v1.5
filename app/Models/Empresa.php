<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empresa extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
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
        'fecha_bps',
        'fecha_dgi',
        'estado',
    ];

    public function usuarios()
    {
        return $this->hasMany(User::class, 'id_empresa');
    }
}
