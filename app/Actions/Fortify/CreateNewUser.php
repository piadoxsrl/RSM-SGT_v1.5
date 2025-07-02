<?php

namespace App\Actions\Fortify;

use App\Models\Security;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array  $input
     * @return \App\Models\User
     */

    public function create(array $input)
    {
        /* Validator::make($input, [
            'name' => ['required', 'string', 'max:150', 'regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users'],
            'password' => $this->passwordRules(),
            'rol'=> ['required'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate(); */
        $date = Carbon::now();
        $id_user = Auth::user()->id;
        $fecha = $date->format('Y-m-d');
        $hora = $date->format('h:i:s');
        $oper = 'REGISTRAR';
        $modulo = 'USUARIOS';
        $descrip = 'Se ha registrado el usuario '. mb_strtoupper($input['name']) .' con Email: '. $input['email'] .'';
        Security::create( [
            'id_user' =>  $id_user,
            'fecha' => $fecha,
            'hora' => $hora,
            'operacion' => $oper,
            'modulo' => $modulo,
            'descrip' =>  $descrip,
        ]);
        Log::info(''. $descrip.'',
        [
            'módulo' => 'USUARIOS',
            'user_id' => Auth::user()->id,
            'user_name' => Auth::user()->name
        ]);
        $user = User::create([
            'name' => mb_strtoupper($input['name']),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
        $user->roles()->attach($input['rol']);
        return $user;
    }
}
