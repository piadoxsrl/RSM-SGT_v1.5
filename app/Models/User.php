<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'id_usuario',
        'id_empresa',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];

    // ... CONFIGURACIONES DE LA BASE DE DATOS
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user', 'user_id', 'role_id')->withTimestamps();
    }

    public function mainRole()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // Para obtener el único rol asignado al usuario
    public function getMainRoleAttribute()
    {
        return $this->roles()->first(); // o cualquier lógica de rol principal
    }

    public function hasRole($roleNames)
    {
        //return $this->roles()->where('name', $roleName)->exists();
        $roleNames = is_array($roleNames) ? $roleNames : [$roleNames];

        return $this->roles()->whereIn('name', $roleNames)->exists();
    }

    public function hasRoleId($roleIds)
    {
        $roleIds = is_array($roleIds) ? $roleIds : [$roleIds];

        return $this->roles->pluck('id')->intersect($roleIds)->isNotEmpty();
    }



    /* public function hasRole(string $roleName): bool
    {
        return $this->roles->contains('name', $roleName);
    } */

    public function hasPermission(string $permissionName): bool
    {
        return $this->roles->flatMap->permissions->pluck('name')->contains($permissionName);
    }

    // Método para verificar si el usuario tiene un permiso específico
    public function hasPermissionTo($permission)
    {
        return $this->roles->pluck('permissions')->flatten()->contains('name', $permission);
    }

    // FIN DE CONFIGURACIONES
}
