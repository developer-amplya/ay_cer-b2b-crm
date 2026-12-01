<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class actividadproRequest extends FormRequest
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
     * Esquema Dcts: actividad-pro (longitud_cod = 3, ATP_DENO max 40 obligatorio).
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'       => 'nullable|string|max:3',
            'ATP_DENO' => 'required|string|max:40',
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
            'id.max'            => 'El código de actividad no puede superar los 3 caracteres.',
            'ATP_DENO.required' => 'La Denominación de la Actividad es obligatoria.',
            'ATP_DENO.max'      => 'La Denominación de la Actividad no puede superar los 40 caracteres.',
        ];
    }
}
