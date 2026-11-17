<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class clientesRequest extends FormRequest {

    public function authorize() {
        return Auth::check();
    }

    public function rules() {
        return [
            'CL_DENO'  => 'required|string',
            'CL_NOM'   => 'nullable|string',
            'CL_CIF'   => 'nullable|string',
            'CL_DOM'   => 'nullable|string',
            'CL_CDP'   => 'nullable|string',
            'CL_POB'   => 'nullable|string',
            'CL_PROV'  => 'nullable|string',
            'CL_CDPA'  => 'nullable|string',
            'CL_PAIS'  => 'nullable|string',
            'CL_TEL'   => 'nullable|string',
            'CL_FAX'   => 'nullable|string',
            'CL_TIPO'  => 'nullable|string',
            'CL_WEB'   => 'nullable|string',
            'CL_EMA'   => 'nullable|string',
            'CL_ACT'   => 'nullable|string',
            'CL_ORI'   => 'nullable|string',
            'CL_TPOR'  => 'nullable|string',
            'CL_NMOR'  => 'nullable|string',
            'CL_SAC'   => 'nullable|string',
            'CL_SSA'   => 'nullable|string',
            'CL_ZONA'  => 'nullable|string',
            'CL_OBS'   => 'nullable|string',
            'CL_CCF'   => 'nullable|string',
            'CL_CCE'   => 'nullable|string',
            'CL_TARI'  => 'nullable|string',
            'CL_FPAG'  => 'nullable|string',
            'CL_DTO'   => 'nullable|numeric',
            'CL_DTPP'  => 'nullable|numeric',
            'CL_BLQ'   => 'nullable|string',
            'CL_IVAI'  => 'nullable|string',
            'CL_VLAL'  => 'nullable|string',
            'CL_PRFR'  => 'nullable|string',
            'CL_TPFR'  => 'nullable|string',
            'CL_CPFR'  => 'nullable|numeric',
            'CL_VT1'   => 'nullable|numeric',
            'CL_VT2'   => 'nullable|numeric',
            'CL_TPIVA' => 'nullable|numeric|between:0,10',
            'CL_SWI'   => 'nullable|string',
            'CL_IBAN'  => 'nullable|string',
            'CL_BAN'   => 'nullable|string',
            'CL_BAG'   => 'nullable|string',
            'CL_BDC'   => 'nullable|string',
            'CL_BCU'   => 'nullable|string',
            'CL_ORC'   => 'nullable|numeric',
            'CL_FCR'   => 'nullable|string',
            'CL_FUV'   => 'nullable|string',
            'CL_VEN'   => 'nullable|string',
            'CL_TRS'   => 'nullable|string',
            'CL_CCEN'  => 'nullable|string',
            'CL_CFAC'  => 'nullable|string',
            'CL_CCL'   => 'nullable|string',
            'CL_CRA'   => 'nullable|numeric',
            'CL_LMC'   => 'nullable|numeric',
            'CL_VFTPF' => 'nullable|string',
            'CL_VFIDT' => 'nullable|string',
            'CL_VFCID' => 'nullable|string',
        ];
    }

}
