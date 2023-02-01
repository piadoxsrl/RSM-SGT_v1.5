<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        //
        //Control de Roles para las vistas y contoladores
        Gate::define('show-content',function(User $user)
        {
            if ($user->role_id ==0)
            {
                $rol = 'Admin';
                return $rol;
            }elseif ($user->role_id ==1){
                $rol = 'Usuario';
                return $rol;
            }elseif ($user->role_id ==2){
                $rol = 'Cliente';
                return $rol;
            }elseif ($user->role_id ==3){
                $rol = 'Tercerizada';
                return $rol;
            }
        });
    }
}
