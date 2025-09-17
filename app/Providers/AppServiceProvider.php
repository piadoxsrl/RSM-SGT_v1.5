<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        JsonResource::withoutWrapping();

        Blade::if('hasRole', function ($roles) {
            $user = Auth::user();
            if (!$user) {
                return false;
            }
            $roles = is_array($roles) ? $roles : [$roles];
            return $user->roles->pluck('name')->intersect($roles)->isNotEmpty();
        });

        Blade::if('hasRoleId', function ($roles) {
            $user = Auth::user();
            if (!$user) {
                return false;
            }
            $roles = is_array($roles) ? $roles : [$roles];
            return $user->roles->pluck('id')->intersect($roles)->isNotEmpty();
        });

        Blade::if('hasPermission', function ($permission) {
            return Auth::check() && Auth::user()->hasPermission($permission);
        });
    }
}