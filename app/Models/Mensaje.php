<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mensaje extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'id_userE',
        'id_userR',
        'fecha_env',
        'fecha_rec',
        'subject',
        'body',
        'estado',
        'destacado',
    ];
}