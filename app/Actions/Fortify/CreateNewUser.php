<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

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

        return User::create([
            'name' => mb_strtoupper($input['name']),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role_id'=> $input['rol'],
            //'role_id'=> $input['rol'],
        ]);
    }
}