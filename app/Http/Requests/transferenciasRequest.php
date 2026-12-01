<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class transferenciasRequest extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        return [
            'id'      => 'nullable|string|max:6',
            'XT_BCO'  => 'required|string|max:2',
            'XT_FEC'  => 'required|date_format:d/m/Y',
            'XT_TIPO' => 'required|in:C,J,T,E,L,P,R,X,M,O',
            'XT_REF'  => 'nullable|string|max:14',
            'XT_PAG'  => 'nullable|string',
            'XT_TTT'  => 'nullable|numeric',
        ];
    }

    public function messages()
    {
        return [
            'XT_BCO.required'   => 'El código de banco es obligatorio.',
            'XT_FEC.required'   => 'La fecha de la remesa es obligatoria.',
            'XT_FEC.date_format'=> 'La fecha de la remesa debe tener el formato dd/mm/aaaa.',
            'XT_TIPO.required'  => 'El tipo de documentos de la remesa es obligatorio.',
            'XT_TIPO.in'        => 'El tipo de documentos seleccionado no es válido.',
            'XT_REF.max'        => 'La referencia no puede superar los 14 caracteres.',
            'XT_TTT.numeric'    => 'El total de la remesa debe ser numérico.',
        ];
    }
}
