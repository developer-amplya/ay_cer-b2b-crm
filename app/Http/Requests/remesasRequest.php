<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class remesasRequest extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        return [
            'id'      => 'nullable|string|max:6',
            'RM_BCO'  => 'required|string|max:2',
            'RM_FEC'  => 'required|date_format:d/m/Y',
            'RM_TIPO' => 'required|in:C,J,T,E,L,P,R,X,O',
            'RM_COB'  => 'nullable|string',
            'RM_TTT'  => 'nullable|numeric',
            'RM_GFIN' => 'nullable|numeric',
            'RM_CON'  => 'nullable|string|max:1',
        ];
    }

    public function messages()
    {
        return [
            'RM_BCO.required'   => 'El código de banco es obligatorio.',
            'RM_FEC.required'   => 'La fecha de remesa es obligatoria.',
            'RM_FEC.date_format'=> 'La fecha de remesa debe tener el formato dd/mm/aaaa.',
            'RM_TIPO.required'  => 'El tipo de documentos de la remesa es obligatorio.',
            'RM_TIPO.in'        => 'El tipo de documentos seleccionado no es válido.',
            'RM_TTT.numeric'    => 'El total de la remesa debe ser numérico.',
            'RM_GFIN.numeric'   => 'Los gastos financieros deben ser numéricos.',
        ];
    }
}
