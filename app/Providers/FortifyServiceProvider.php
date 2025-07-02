<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class FortifyServiceProvider extends ServiceProvider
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
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;

            return Limit::perMinute(5)->by($email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        //NUEVO - Control de usuario para el Estado
        Fortify::loginView(function () {
            return view('auth.login');
        });
        /*
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', $request->email)
                        ->where('estado', 1)
                        ->first();
            if ($user &&
                Hash::check($request->password, $user->password)) {
                session(['id_transaccion' => MD5(NOW())]);
                // Carga los roles explícitamente
                $user->load('roles');

                // Establecer el valor en la sesión
                $mainRole = $user->roles()->first();
                if ($mainRole) {
                    session([
                        'user_main_role_id' => $mainRole->id,
                    ]);
                }
                return $user;
            }
        });
 */


        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', $request->email)
                        ->where('estado', 1)
                        ->first();

            if ($user && Hash::check($request->password, $user->password)) {
                session(['id_transaccion' => md5(now())]);
                $user->load('roles');
                $mainRole = $user->roles()->first();
                if ($mainRole) {
                    session(['user_main_role_id' => $mainRole->id]);
                }
                return $user;
            }

            if (!$user || !Hash::check($request->password, $user->password)) {
                throw ValidationException::withMessages([
                    'email' => ['Estas credenciales no coinciden con nuestros registros.'],
                ]);
            }
        });

        Fortify::registerView(function () {
            return view('auth.register');
        });
        //
    }
}
