<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class recuperaPassRequest extends FormRequest
{
   /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() {

     
        if (Auth::check()) {
            // The user is logged in...
            return true;
        } else {
            return true;
        }

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'company' => 'required|string|max:100',
            'email' => 'required|string|max:100', // el usuario: el nombre del campo viene del login
        ];
    }

    public function messages()
    {
        return [
            'company.required' => 'Escribe la gestora.',
            'email.required' => 'Escribe tu usuario.',
        ];
    }

    /**
     * Antes de pedir nada a gsBase ni mandar el correo, el captcha Altcha tiene que estar resuelto (y sin usar).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (!app(\App\Services\VerificadorAltcha::class)->esValido($this->input('altcha'))) {
                $validator->errors()->add('altcha', 'Marca la casilla «No soy un robot» antes de enviar.');
            }
        });
    }
}
