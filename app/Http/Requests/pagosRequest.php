<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class pagosRequest extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        return [
            'id'      => 'nullable|string|max:6',
            'PG_CPR'  => 'required|string|max:5',
            'PG_FEC'  => 'required|date_format:d/m/Y',
            'PG_VTO'  => 'nullable|date_format:d/m/Y',
            'PG_ALM'  => 'nullable|string|max:10',
            'PG_OBR'  => 'nullable|string|max:5',
            'PG_DTO'  => 'nullable|string|max:14',
            'PG_TIPO' => 'required|in:C,J,T,E,L,P,R,X,M,O',
            'PG_BAN'  => 'nullable|string|max:2',
            'PG_USU'  => 'nullable|string|max:40',
            'PG_IMPO' => 'nullable|numeric',
            'PG_FRAS' => 'nullable|string',
            'PG_LSPD' => 'nullable|string',
            'PG_LSAC' => 'nullable|string',
            'PG_LSLQ' => 'nullable|string',
            'PG_EST'  => 'required|in:N,P,E,F,A',
            'PG_FENV' => 'nullable|date_format:d/m/Y',
            'PG_FPG'  => 'nullable|date_format:d/m/Y',
            'PG_NRM'  => 'nullable|string|max:5',
            'PG_GFIN' => 'nullable|numeric',
            'PG_CON'  => 'nullable|string|max:1',
            'PG_OBS'  => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'PG_CPR.required'    => 'El código de proveedor es obligatorio.',
            'PG_FEC.required'    => 'La fecha de emisión es obligatoria.',
            'PG_FEC.date_format' => 'La fecha de emisión debe tener el formato dd/mm/aaaa.',
            'PG_VTO.date_format' => 'La fecha de vencimiento debe tener el formato dd/mm/aaaa.',
            'PG_TIPO.required'   => 'El tipo de documento es obligatorio.',
            'PG_TIPO.in'         => 'El tipo de documento seleccionado no es válido.',
            'PG_EST.required'    => 'El estado del pago es obligatorio.',
            'PG_EST.in'          => 'El estado del pago seleccionado no es válido.',
            'PG_IMPO.numeric'    => 'El importe del pago debe ser numérico.',
            'PG_GFIN.numeric'    => 'Los gastos financieros deben ser numéricos.',
            'PG_FENV.date_format'=> 'La fecha de envío debe tener el formato dd/mm/aaaa.',
            'PG_FPG.date_format' => 'La fecha de pago debe tener el formato dd/mm/aaaa.',
        ];
    }
}
