<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'guard_name',
        'label',
    ];

    // CONFIGURACIONES
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'permission_role');
    }

    //FIN CONFIGURACIONES
}
