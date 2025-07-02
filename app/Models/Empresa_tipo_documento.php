<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa_tipo_documento extends Model
{
    use HasFactory;

    //protected $table = 'empresa_tipo_documentos'; // Asegúrate de que el nombre de la tabla es correcto

    protected $fillable = [
        'id', // <--- ¡Añade 'id' aquí!
        'id_tipo_doc',
        'mes',
        'anio',
        // Añade cualquier otro campo que puedas asignar masivamente
    ];
}