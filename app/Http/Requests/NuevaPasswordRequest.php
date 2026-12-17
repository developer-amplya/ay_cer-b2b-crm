<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/** /nueva-password: token del enlace, la contraseña dos veces y Altcha. */
class NuevaPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'token' => 'required|string',
            'password' => 'required|string|min:8|max:100|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'password.required' => 'Escribe la contraseña nueva.',
            'password.min' => 'La contraseña tiene que tener al menos 8 caracteres.',
            'password.max' => 'La contraseña no puede pasar de 100 caracteres.',
            'password.confirmed' => 'Las dos contraseñas no coinciden.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (!app(\App\Services\VerificadorAltcha::class)->esValido($this->input('altcha'))) {
                $validator->errors()->add('altcha', 'Marca la casilla «No soy un robot» antes de enviar.');
            }
        });
    }
}
