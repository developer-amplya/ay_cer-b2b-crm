<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class almacenesRequest extends FormRequest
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
            'AM_DENO' => 'required|string|max:40',
            'AM_CAJA' => 'nullable|string|max:2',
            'AM_BCO'  => 'nullable|string|max:2',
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
            'id.max'           => 'El código de almacén no puede superar los 2 caracteres.',
            'AM_DENO.required' => 'El Nombre del Almacén es obligatorio.',
            'AM_DENO.max'      => 'El Nombre del Almacén no puede superar los 40 caracteres.',
            'AM_CAJA.max'      => 'El código de Caja no puede superar los 2 caracteres.',
            'AM_BCO.max'       => 'El código de Banco no puede superar los 2 caracteres.',
        ];
    }
}
