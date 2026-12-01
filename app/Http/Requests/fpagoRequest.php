<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class fpagoRequest extends FormRequest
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
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'      => 'nullable|string|max:2',
            'FP_DENO' => 'required|string|max:40',
            'FP_NVT'  => 'nullable|integer|min:0|max:999',
            'FP_CART' => 'required|in:S,N',
            'FP_TIPO' => 'required|in:C,J,T,E,L,P,R,X,O',
            'FP_CDPG' => 'nullable|integer|min:0|max:999',
            'FP_PRQ'  => 'nullable|numeric|min:0|max:100',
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
            'id.max'           => 'El código de forma de pago no puede superar los 2 caracteres.',
            'FP_DENO.required' => 'La descripción de la Forma de Pago/Cobro es obligatoria.',
            'FP_DENO.max'      => 'La descripción no puede superar los 40 caracteres.',
            'FP_NVT.integer'   => 'El Nº de Vencimientos debe ser un número entero.',
            'FP_CART.required' => 'Debe indicar si pasa a cartera (S / N).',
            'FP_CART.in'       => 'El campo ¿A Cartera? debe ser S o N.',
            'FP_TIPO.required' => 'Debe seleccionar el Tipo de Forma de Pago.',
            'FP_TIPO.in'       => 'El Tipo seleccionado no es válido.',
            'FP_CDPG.integer'  => 'La Cadencia de Pago debe ser un número entero.',
            'FP_PRQ.numeric'   => 'El % Recargo Financiero debe ser numérico.',
        ];
    }
}
