<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class categoriasRequest extends FormRequest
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
     * Esquema Dcts: categorias (longitud_cod = 2, CAT_DENO max 40 obligatorio,
     * CAT_LNA grid 12x3, CAT_DES grid 2x3, CAT_SPRI S/N).
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'           => 'nullable|string|max:2',
            'CAT_DENO'     => 'required|string|max:40',
            'CAT_SPRI'     => 'nullable|in:S,N,',
            'CAT_LNA_JSON' => 'nullable|string',
            'CAT_DES_JSON' => 'nullable|string',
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
            'id.max'            => 'El código de categoría no puede superar los 2 caracteres.',
            'CAT_DENO.required' => 'La Denominación de la Categoría es obligatoria.',
            'CAT_DENO.max'      => 'La Denominación de la Categoría no puede superar los 40 caracteres.',
            'CAT_SPRI.in'       => 'El campo Salario Privado debe ser S o N.',
        ];
    }
}
