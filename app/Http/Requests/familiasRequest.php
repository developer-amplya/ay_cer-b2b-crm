<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class familiasRequest extends FormRequest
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
     * Esquema Dcts: familias (CDFM hasta 6 car., FM_DENO max 40 obligatorio,
     * FM_CTAS 4 cuentas contables, FM_MO, FM_MAP, FM_CLASS 0..5).
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'           => 'nullable|string|max:6',
            'FM_DENO'      => 'required|string|max:40',
            'FM_CLASS'     => 'nullable|integer|in:0,1,2,3,4,5',
            'FM_MO'        => 'nullable|in:0,1',
            'FM_MAP'       => 'nullable|in:0,1',
            'FM_CTAS_0'    => 'nullable|string|max:10',
            'FM_CTAS_1'    => 'nullable|string|max:10',
            'FM_CTAS_2'    => 'nullable|string|max:10',
            'FM_CTAS_3'    => 'nullable|string|max:10',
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
            'id.max'           => 'El código de grupo/familia no puede superar los 6 caracteres.',
            'FM_DENO.required' => 'El Nombre del Grupo/Familia es obligatorio.',
            'FM_DENO.max'      => 'El Nombre del Grupo/Familia no puede superar los 40 caracteres.',
            'FM_CLASS.in'      => 'La clasificación seleccionada no es válida.',
            'FM_CTAS_0.max'    => 'La cuenta contable de Ventas no puede superar los 10 caracteres.',
            'FM_CTAS_1.max'    => 'La cuenta contable de Devol/Ventas no puede superar los 10 caracteres.',
            'FM_CTAS_2.max'    => 'La cuenta contable de Compras no puede superar los 10 caracteres.',
            'FM_CTAS_3.max'    => 'La cuenta contable de Devol/Compras no puede superar los 10 caracteres.',
        ];
    }
}
