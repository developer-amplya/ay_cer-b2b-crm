<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class vendedoresRequest extends FormRequest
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
     * Esquema Dcts: vendedores (longitud_cod = 2, 19 campos).
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'           => 'nullable|string|max:2',
            'VD_DENO'      => 'required|string|max:35',
            'VD_DOM'       => 'nullable|string|max:35',
            'VD_POB'       => 'nullable|string|max:31',
            'VD_PROV'      => 'nullable|string|max:29',
            'VD_CDP'       => 'nullable|string|max:8',
            'VD_TEL'       => 'nullable|string|max:28',
            'VD_FAX'       => 'nullable|string|max:28',
            'VD_CIF'       => 'nullable|string|max:10',
            'VD_EMA'       => 'nullable|email|max:40',
            'VD_ALM'       => 'nullable|string|max:2',
            'VD_OBS'       => 'nullable|string',
            'VD_AUX'       => 'nullable|string',
            'VD_USUW'      => 'nullable|string|max:12',
            'VD_PSWW'      => 'nullable|string|max:12',
            'VD_PCOM'      => 'nullable|numeric|min:0|max:100',
            'VD_CMAX'      => 'nullable|numeric|min:0',
            'VD_HORA_JSON' => 'nullable|string',
            'VD_OBJ_JSON'  => 'nullable|string',
            'VD_OBJM_JSON' => 'nullable|string',
        ];
    }

    /**
     * Normalizar decimales con coma antes de validar.
     */
    protected function prepareForValidation()
    {
        $merge = [];
        foreach (['VD_PCOM', 'VD_CMAX'] as $campo) {
            if ($this->has($campo) && is_string($this->input($campo))) {
                $val = trim(str_replace(',', '.', $this->input($campo)));
                $merge[$campo] = $val === '' ? null : $val;
            }
        }
        if (!empty($merge)) {
            $this->merge($merge);
        }
    }

    /**
     * Mensajes de validación personalizados.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'id.max'           => 'El código de captador/gestor no puede superar los 2 caracteres.',
            'VD_DENO.required' => 'El Nombre del Captador / Gestor es obligatorio.',
            'VD_DENO.max'      => 'El Nombre del Captador / Gestor no puede superar los 35 caracteres.',
            'VD_DOM.max'       => 'El Domicilio no puede superar los 35 caracteres.',
            'VD_POB.max'       => 'La Población no puede superar los 31 caracteres.',
            'VD_PROV.max'      => 'La Provincia no puede superar los 29 caracteres.',
            'VD_CDP.max'       => 'El Código Postal no puede superar los 8 caracteres.',
            'VD_TEL.max'       => 'El Teléfono no puede superar los 28 caracteres.',
            'VD_FAX.max'       => 'El Fax no puede superar los 28 caracteres.',
            'VD_CIF.max'       => 'El CIF/DNI no puede superar los 10 caracteres.',
            'VD_EMA.email'     => 'El formato del E-mail no es válido.',
            'VD_EMA.max'       => 'El E-mail no puede superar los 40 caracteres.',
            'VD_ALM.max'       => 'El código de Almacén no puede superar los 2 caracteres.',
            'VD_USUW.max'      => 'El Usuario Web no puede superar los 12 caracteres.',
            'VD_PSWW.max'      => 'El Password Web no puede superar los 12 caracteres.',
            'VD_PCOM.numeric'  => 'El % Comisión debe ser un valor numérico.',
            'VD_PCOM.min'      => 'El % Comisión no puede ser negativo.',
            'VD_PCOM.max'      => 'El % Comisión no puede superar el 100%.',
            'VD_CMAX.numeric'  => 'La Comisión Máxima Mensual debe ser un valor numérico.',
            'VD_CMAX.min'      => 'La Comisión Máxima Mensual no puede ser negativa.',
        ];
    }
}
