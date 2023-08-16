<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Security extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_user',
        'fecha',
        'hora',
        'operacion',
        'modulo',
        'descrip',
        'url',
        'ip',
    ];
}