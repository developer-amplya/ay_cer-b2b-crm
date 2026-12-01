<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class mvcajaRequest extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        return [
            'id'      => 'nullable|string|max:5',
            'MV_FEC'  => 'required|date_format:d/m/Y',
            'MV_DCTO' => 'nullable|string|max:15',
            'MV_CTO'  => 'nullable|string|max:40',
            'MV_IMPO' => 'required|numeric',
            'MV_BAO'  => 'required|string|max:2',
            'MV_BAD'  => 'required|string|max:2',
            'MV_CTB'  => 'nullable|string|max:1',
        ];
    }

    public function messages()
    {
        return [
            'MV_FEC.required'    => 'La fecha del movimiento es obligatoria.',
            'MV_FEC.date_format' => 'La fecha debe tener el formato dd/mm/aaaa.',
            'MV_DCTO.max'        => 'El documento no puede superar los 15 caracteres.',
            'MV_CTO.max'         => 'El concepto no puede superar los 40 caracteres.',
            'MV_IMPO.required'   => 'El importe es obligatorio.',
            'MV_IMPO.numeric'    => 'El importe debe ser un valor numérico.',
            'MV_BAO.required'    => 'Debe seleccionar el Banco/Caja Origen.',
            'MV_BAD.required'    => 'Debe seleccionar el Banco/Caja Destino.',
        ];
    }
}
