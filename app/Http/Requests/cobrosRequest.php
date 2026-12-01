<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class cobrosRequest extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        return [
            'id'      => 'nullable|string|max:6',
            'CB_CCL'  => 'required|string|max:5',
            'CB_VD'   => 'nullable|string|max:2',
            'CB_FEC'  => 'required|date_format:d/m/Y',
            'CB_VTO'  => 'required|date_format:d/m/Y',
            'CB_DTO'  => 'nullable|string|max:14',
            'CB_TIPO' => 'required|in:C,J,T,E,L,P,R,X,O',
            'CB_BAO'  => 'nullable|string|max:30',
            'CB_IMPO' => 'nullable|numeric',
            'CB_FRAS' => 'nullable|string',
            'CB_FREM' => 'nullable|date_format:d/m/Y',
            'CB_BAN'  => 'nullable|string|max:2',
            'CB_EST'  => 'required|in:S,R,D,A,E',
            'CB_NRM'  => 'nullable|string|max:5',
            'CB_GAS'  => 'nullable|numeric',
            'CB_FDV'  => 'nullable|date_format:d/m/Y',
            'CB_CTG'  => 'nullable|string|max:10',
            'CB_OBS'  => 'nullable|string',
            'CB_OBSC' => 'nullable|string',
            'CB_CON'  => 'nullable|string|max:1',
            'CB_CDV'  => 'nullable|string|max:1',
            'CB_IMPG' => 'nullable|in:0,1',
            'CB_OB'   => 'nullable|string|max:5',
            'CB_IV'   => 'nullable|string|max:5',
        ];
    }

    public function messages()
    {
        return [
            'CB_CCL.required'    => 'El código de cliente es obligatorio.',
            'CB_FEC.required'    => 'La fecha de cobro es obligatoria.',
            'CB_FEC.date_format' => 'La fecha de cobro debe tener el formato dd/mm/aaaa.',
            'CB_VTO.required'    => 'La fecha de vencimiento es obligatoria.',
            'CB_VTO.date_format' => 'La fecha de vencimiento debe tener el formato dd/mm/aaaa.',
            'CB_TIPO.required'   => 'El tipo de documento es obligatorio.',
            'CB_TIPO.in'         => 'El tipo de documento seleccionado no es válido.',
            'CB_EST.required'    => 'El estado del cobro es obligatorio.',
            'CB_EST.in'          => 'El estado del cobro seleccionado no es válido.',
            'CB_IMPO.numeric'    => 'El importe del cobro debe ser numérico.',
            'CB_GAS.numeric'     => 'Los gastos de devolución deben ser numéricos.',
            'CB_FREM.date_format'=> 'La fecha de remesa debe tener el formato dd/mm/aaaa.',
            'CB_FDV.date_format' => 'La fecha de devolución debe tener el formato dd/mm/aaaa.',
        ];
    }
}
