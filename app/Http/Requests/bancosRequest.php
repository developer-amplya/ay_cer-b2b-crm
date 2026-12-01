<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class bancosRequest extends FormRequest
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
            'BA_DENO' => 'required|string|max:40',
            'BA_DOM'  => 'nullable|string|max:40',
            'BA_POB'  => 'nullable|string|max:30',
            'BA_PROV' => 'nullable|string|max:30',
            'BA_CDP'  => 'nullable|string|max:10',
            'BA_TEL'  => 'nullable|string|max:25',
            'BA_FAX'  => 'nullable|string|max:20',
            'BA_EMA'  => 'nullable|email|max:60',
            'BA_IBAN' => 'nullable|string|max:34',
            'BA_COD'  => 'nullable|string|max:4',
            'BA_OFI'  => 'nullable|string|max:4',
            'BA_DC'   => 'nullable|string|max:2',
            'BA_CUEN' => 'nullable|string|max:10',
            'BA_SWI'  => 'nullable|string|max:15',
            'BA_RIES' => 'nullable|numeric',
            'BA_TIPO' => 'required|in:B,C',
            'BA_MTD'  => 'nullable|in:S,N',
            'BA_SIE'  => 'nullable|numeric',
            'BA_OBS'  => 'nullable|string',
            'BA_FPAG' => 'nullable|string',
            'BA_FTAL' => 'nullable|string',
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
            'id.max'           => 'El código del banco no puede superar los 2 caracteres.',
            'BA_DENO.required' => 'El Nombre del Banco/Caja es obligatorio.',
            'BA_DENO.max'      => 'El Nombre del Banco/Caja no puede superar los 40 caracteres.',
            'BA_TIPO.required' => 'Debe seleccionar el Tipo (Banco o Caja).',
            'BA_TIPO.in'       => 'El Tipo debe ser B (Banco) o C (Caja).',
            'BA_EMA.email'     => 'El formato del correo electrónico no es válido.',
            'BA_RIES.numeric'  => 'El campo Riesgo Total debe ser un valor numérico.',
            'BA_SIE.numeric'   => 'El Saldo de Inicio de Ejercicio debe ser un valor numérico.',
        ];
    }
}
