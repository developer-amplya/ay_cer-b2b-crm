<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class proveedoresRequest extends FormRequest {

    public function authorize() {
        return Auth::check();
    }

    public function rules() {
        return [
            // Validaciones según ay_obras_dev_11 (proveedores_client.py / Dcts proveedores.json)
            'PR_DENO'  => 'required|string|max:60',
            'PR_NOM'   => 'nullable|string|max:50',
            'PR_DOM'   => 'nullable|string|max:170',
            'PR_CDP'   => 'nullable|string|max:10',
            'PR_POB'   => 'nullable|string|max:40',
            'PR_PROV'  => 'nullable|string|max:35',
            'PR_CDPA'  => 'nullable|string|max:5',
            'PR_PAIS'  => 'nullable|string|max:35',
            'PR_TEL'   => 'nullable|string|max:100',
            'PR_FAX'   => 'nullable|string|max:30',
            'PR_CIF'   => 'nullable|string|max:20',
            'PR_FUC'   => 'nullable|string|max:15',
            'PR_EMA'   => 'nullable|string|max:100',
            'PR_WEB'   => 'nullable|string|max:100',
            'PR_USER'  => 'nullable|string|max:50',
            'PR_UPASS' => 'nullable|string|max:50',
            'PR_ACTI'  => 'nullable|string|max:60',
            'PR_TIPO'  => 'required|in:A,P',
            'PR_IDI'   => 'nullable|string|max:5',
            'PR_DTG'   => 'nullable|numeric',
            'PR_DPP'   => 'nullable|numeric',
            'PR_TIV'   => 'nullable|numeric|between:0,10',
            'PR_TIPOC' => 'nullable|string|max:2',
            'PR_TRS'   => 'nullable|string|max:50',
            'PR_BLQ'   => 'nullable|string|max:2',
            'PR_FPG'   => 'nullable|string|max:5',
            'PR_IBAN'  => 'nullable|string|max:4',
            'PR_BAN'   => 'nullable|string|max:4',
            'PR_BAG'   => 'nullable|string|max:4',
            'PR_BDC'   => 'nullable|string|max:2',
            'PR_BCU'   => 'nullable|string|max:10',
            'PR_CCF'   => 'nullable|string|max:40',
            'PR_CCG'   => 'nullable|string|max:40',
            'PR_CCE'   => 'nullable|string|max:40',
            'PR_CCR'   => 'nullable|string|max:40',
            'PR_RETEP' => 'nullable|numeric',
            'PR_SJP'   => 'nullable|numeric',
            'PR_CRCJ'  => 'nullable|numeric',
            'PR_OBS'   => 'nullable|string',
            'PR_ACTP'  => 'nullable|string',
            'PR_ACTS'  => 'nullable|string',
            'PR_CAR'   => 'nullable|string',
            'PR_DEL'   => 'nullable|string',
        ];
    }

    public function messages() {
        return [
            'PR_DENO.required' => 'La Denominación del proveedor/acreedor es obligatoria.',
            'PR_TIPO.required' => 'No puedes dejar el Tipo de Proveedor/Acreedor (P/A) en blanco.',
            'PR_TIPO.in'       => 'El Tipo debe ser P (Proveedor) o A (Acreedor).',
        ];
    }

}
