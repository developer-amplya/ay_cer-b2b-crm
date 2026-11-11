<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class bancosRequest extends FormRequest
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
            return false;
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
            //Definimos las validaciones de los campos 
            //Al crear un 'banco' desde gsBase, éste pone en Tipo el valor de 'B', entonces obligamos que tenga valor en el formulario.
            'BA_TIPO' => 'required|string',
            'BA_DENO' => 'nullable|string',
            'BA_DOM' => 'nullable|string',
            'BA_CDP' => 'nullable|string',
            'BA_POB' => 'nullable|string',
            'BA_PROV' => 'nullable|string',
            'BA_TEL' => 'nullable|string',
            'BA_FAX' => 'nullable|string',
            'BA_EMA' => 'nullable|email',
            'BA_IBAN' => 'nullable|string',
            'BA_RIES' => 'nullable|numeric|between:0,99.99',
            'BA_TIPO' => 'nullable|string',
            'BA_OBS' => 'nullable|string'
        ];
    }
}
