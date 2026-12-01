<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class tarifasRequest extends FormRequest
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
     * Normalizar decimales con coma antes de validar.
     */
    protected function prepareForValidation()
    {
        $merge = [];
        foreach (['TP_MAR', 'TP_COMI'] as $campo) {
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
     * Get the validation rules that apply to the request.
     * Esquema Dcts: tarifas (longitud_cod = 1, TP_DENO max 30 obligatorio, TP_MAR y TP_COMI formato 2).
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'      => 'nullable|string|max:1',
            'TP_DENO' => 'required|string|max:30',
            'TP_MAR'  => 'nullable|numeric|min:-9999|max:9999',
            'TP_COMI' => 'nullable|numeric|min:0|max:100',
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
            'id.max'           => 'El código de tarifa no puede superar 1 carácter.',
            'TP_DENO.required' => 'El Nombre de la Tarifa es obligatorio.',
            'TP_DENO.max'      => 'El Nombre de la Tarifa no puede superar los 30 caracteres.',
            'TP_MAR.numeric'   => 'El % Margen debe ser un valor numérico.',
            'TP_COMI.numeric'  => 'El % Comisión debe ser un valor numérico.',
            'TP_COMI.min'      => 'El % Comisión no puede ser negativo.',
            'TP_COMI.max'      => 'El % Comisión no puede superar el 100%.',
        ];
    }
}
