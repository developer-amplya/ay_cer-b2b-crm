<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class llamadasRequest extends FormRequest {

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        return [
            'id'     => 'nullable|string',
            'LL_CCL' => 'required|string',
            'LL_FEC' => 'required|date_format:d/m/Y',
            'LL_VD'  => 'required|string',
            'LL_RES' => 'required|string|in:S,N',
            'LL_HOR' => 'nullable|string|max:10',
            'LL_INC' => 'nullable|string'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes() {
        return [
            'id'     => 'Código de Llamada',
            'LL_CCL' => 'Cliente',
            'LL_FEC' => 'Fecha de la llamada',
            'LL_VD'  => 'Comercial / Vendedor',
            'LL_RES' => 'Estado de resolución',
            'LL_HOR' => 'Hora',
            'LL_INC' => 'Incidencia / Observaciones'
        ];
    }

    /**
     * Custom messages for validation.
     *
     * @return array
     */
    public function messages() {
        return [
            'LL_CCL.required' => 'Debe seleccionar un Cliente para la llamada.',
            'LL_FEC.required' => 'La fecha de la llamada es obligatoria.',
            'LL_FEC.date_format' => 'El formato de fecha debe ser dd/mm/aaaa.',
            'LL_VD.required'  => 'Debe asignar un Comercial / Vendedor a la llamada.',
            'LL_RES.required' => 'Debe indicar si la llamada está resuelta o no.'
        ];
    }
}
