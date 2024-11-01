<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria_cliente extends Model
{
    use HasFactory;
    protected $fillable = [
        'valor',
        'estado',
        'descrip',
        'color',
    ];
}
