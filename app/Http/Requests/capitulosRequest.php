<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class capitulosRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     * Esquema Dcts: capitulos (longitud_cod = 2, CA_DENO max 40, CA_GTS max 3, CA_GMG max 3).
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'      => 'nullable|string|max:2',
            'CA_DENO' => 'required|string|max:40',
            'CA_GTS'  => 'nullable|string|max:3',
            'CA_GMG'  => 'nullable|string|max:3',
        ];
    }

    /**
     * Mensajes de validación personalizados.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'id.max'           => 'El código de capítulo no puede superar los 2 caracteres.',
            'CA_DENO.required' => 'La Denominación del Capítulo es obligatoria.',
            'CA_DENO.max'      => 'La Denominación del Capítulo no puede superar los 40 caracteres.',
            'CA_GTS.max'       => 'El código de Grupo de Tesorería (G.T.) no puede superar los 3 caracteres.',
            'CA_GMG.max'       => 'El código de Grupo de Margen (G.M.) no puede superar los 3 caracteres.',
        ];
    }
}
