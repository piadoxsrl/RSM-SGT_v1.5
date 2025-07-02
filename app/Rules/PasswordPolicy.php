<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class PasswordPolicy implements Rule
{
    protected string $errorMessage = '';

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {

    }


    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */

    public function passes($attribute, $value)
    {
        $password = $value;

        if (strlen($password) < 12) {
            $this->errorMessage = 'La contraseña debe tener al menos 12 caracteres.';
            return false;
        }

        if (!preg_match('/[A-Z]/u', $password)) {
            $this->errorMessage = 'Debe contener al menos una letra mayúscula.';
            return false;
        }

        if (!preg_match('/[a-z]/u', $password)) {
            $this->errorMessage = 'Debe contener al menos una letra minúscula.';
            return false;
        }

        if (!preg_match('/[0-9]/u', $password)) {
            $this->errorMessage = 'Debe contener al menos un número.';
            return false;
        }

        if (!preg_match('/[\p{P}\p{S}]/u', $password)) {
            $this->errorMessage = 'Debe contener al menos un carácter especial.';
            return false;
        }

        if (!preg_match('/^[\p{L}\p{N}\p{P}\p{S}]+$/u', $password)) {
            $this->errorMessage = 'Contiene caracteres no imprimibles o no permitidos.';
            return false;
        }

        $passwordLower = strtolower($password);

        $secuenciasInvalidas = [
            '123456', 'abcdef', 'qwerty', '111111', '000000', 'abc123', 'password'
        ];
        foreach ($secuenciasInvalidas as $seq) {
            if (str_contains($passwordLower, $seq)) {
                $this->errorMessage = 'La contraseña contiene una secuencia fácilmente adivinable.';
                return false;
            }
        }

        $blacklistPath = storage_path('app/password-blacklist.txt');
        if (file_exists($blacklistPath)) {
            $blacklisted = array_map(
                fn($line) => trim(strtolower($line)),
                file($blacklistPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)
            );

            if (in_array($passwordLower, $blacklisted)) {
                $this->errorMessage = 'La contraseña está en la lista de contraseñas comprometidas.';
                return false;
            }
        }

        if (preg_match('/(.)\1{3,}/', $password)) {
            $this->errorMessage = 'La contraseña contiene demasiados caracteres repetidos.';
            return false;
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        //return 'The validation error message.';
        return $this->errorMessage ?: 'La contraseña no cumple con la política de seguridad.';
    }
}
