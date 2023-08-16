<?php

namespace App\Actions\Fortify;

use App\Models\Security;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;
use Illuminate\Support\Carbon;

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
        Validator::make($input, [
            'name' => ['required', 'string', 'max:150', 'regex:/^[a-zA-Z0-9ÑñÁÉÍÓÚáéíóú\s]+$/u'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users'],
            'password' => $this->passwordRules(),
            'rol'=> ['required'],
            //'permiso'=> ['required'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();
        //LOG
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
        //
        return User::create([
            'name' => mb_strtoupper($input['name']),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role_id'=> $input['rol'],
            //'role_id'=> $input['rol'],
        ]);

    }
}
