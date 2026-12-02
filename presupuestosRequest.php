<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class presupuestosRequest extends FormRequest {

    public function authorize() {
        return Auth::check();
    }

    public function rules() {
        return [
            'PC_TIPC' => 'required|in:C,F',
            'PC_CCL'  => 'required|string',
            'PC_VD'   => 'required|string',
            'PC_GES'  => 'required|string',
            'PC_ALM'  => 'nullable|string',
            'PC_FEC'  => 'required|date_format:d/m/Y',
            'PC_FVT'  => 'nullable|date_format:d/m/Y',
            'PC_TPO'  => 'required|string',
            'PC_PROB' => 'required|string',
            'PC_FP'   => 'nullable|string',
            'PC_EST'  => 'nullable|in:CF,PS,AC,NA',
            'PC_DTG'  => 'nullable|numeric|between:0,99.99',
            'PC_DTP'  => 'nullable|numeric|between:0,99.99',
            'PC_PGF'  => 'nullable|numeric|between:0,99.99',
            'PC_GFIN' => 'nullable|numeric',
            'PC_CTR'  => 'nullable|numeric',
            'PC_DSC'  => 'required|string|min:3',
            'PC_OBS'  => 'nullable|string',
            'PC_DTG1' => 'nullable|numeric|between:0,99.99',
            'PC_DTP1' => 'nullable|numeric|between:0,99.99',
            'PC_PGF1' => 'nullable|numeric|between:0,99.99',
            'PC_GFIN1'=> 'nullable|numeric',
            'PC_CTR1' => 'nullable|numeric',
            'PC_DSC1' => 'nullable|string',
            'PC_OBS1' => 'nullable|string',
            'PC_DTG2' => 'nullable|numeric|between:0,99.99',
            'PC_DTP2' => 'nullable|numeric|between:0,99.99',
            'PC_PGF2' => 'nullable|numeric|between:0,99.99',
            'PC_GFIN2'=> 'nullable|numeric',
            'PC_CTR2' => 'nullable|numeric',
            'PC_DSC2' => 'nullable|string',
            'PC_OBS2' => 'nullable|string',
        ];
    }

    public function messages() {
        return [
            'PC_TIPC.required' => 'Por favor, indica el Tipo de Cliente (Cliente o Futuro Cliente).',
            'PC_CCL.required'  => 'Por favor, indica el Cliente / Futuro Cliente.',
            'PC_VD.required'   => 'Por favor, indica el Consultor Comercial.',
            'PC_GES.required'  => 'Por favor, indica el Jefe de Obra.',
            'PC_TPO.required'  => 'Por favor, indica el Tipo de Obra / Proyecto.',
            'PC_PROB.required' => 'Por favor, indica la Probabilidad de aceptación.',
            'PC_FEC.required'  => 'Por favor, indica la Fecha del estudio.',
            'PC_FEC.date_format' => 'La Fecha debe tener el formato dd/mm/aaaa.',
            'PC_DSC.required'  => 'Por favor, indica la Descripción de la Opción A.',
            'PC_DSC.min'       => 'La Descripción de la Opción A debe tener al menos 3 caracteres.',
        ];
    }
}
