<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class fclientesRequest extends FormRequest {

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
     * Alineado con esquema fclientes.json y ventanas de GsBase.
     *
     * @return array
     */
    public function rules() {
        return [
            // Identificación y Datos Generales del Lead (fclientes.json)
            'FC_DENO'   => 'required|string|max:100',
            'FC_NOM'    => 'nullable|string|max:100',
            'FC_CIF'    => 'nullable|string|max:15',
            'FC_DOM'    => 'nullable|string|max:200',
            'FC_CDP'    => 'nullable|string|max:10',
            'FC_POB'    => 'nullable|string|max:50',
            'FC_PROV'   => 'nullable|string|max:50',
            'FC_CDPA'   => 'nullable|string|max:10',
            'FC_TEL'    => 'nullable|string|max:25',
            'FC_FAX'    => 'nullable|string|max:25',
            'FC_TIPO'   => 'nullable|string|max:10',
            'FC_WEB'    => 'nullable|string|max:150',
            'FC_EMA'    => 'nullable|string|max:100',
            'FC_CPA'    => 'nullable|string|max:100', // Contacto principal

            // Clasificación y Comercial
            'FC_VEN'    => 'nullable|string|max:10',  // Comercial / Consultor
            'FC_SAC'    => 'nullable|string|max:10',  // Sector
            'FC_SSA'    => 'nullable|string|max:10',  // Subsector
            'FC_ZONA'   => 'nullable|string|max:10',  // Zona
            'FC_CCL'    => 'nullable|string|max:10',  // Cliente definitivo
            'FC_AEX'    => 'nullable',                // Cerrada con éxito (0/1)
            'FC_AFR'    => 'nullable',                // Éxito pospuesto (0/1)

            // Próxima Acción Comercial
            'FC_FPA'    => 'nullable|string|max:15',  // Fecha próxima acción
            'FC_HPA'    => 'nullable|string|max:10',  // Hora próxima acción
            'FC_PTP'    => 'nullable|string|max:10',  // Tipo de acción comercial
            'FC_PDS'    => 'nullable|string',         // Observaciones del consultor

            // Condiciones comerciales y bancarias (+Datos)
            'FC_TARI'   => 'nullable|string|max:10',  // Tarifa
            'FC_TPIVA'  => 'nullable|string|max:5',   // Tipo IVA (0..10)
            'FC_FPAG'   => 'nullable|string|max:10',  // Forma de Pago
            'FC_DTO'    => 'nullable|numeric|between:0,100',
            'FC_DTPP'   => 'nullable|numeric|between:0,100',
            'FC_IBAN'   => 'nullable|string|max:34',
            'FC_BAN'    => 'nullable|string|max:10',
            'FC_BAG'    => 'nullable|string|max:10',
            'FC_BDC'    => 'nullable|string|max:5',
            'FC_BCU'    => 'nullable|string|max:20',
            'FC_CCF'    => 'nullable|string|max:20',
            'FC_CCE'    => 'nullable|string|max:20',
            'FC_BLQ'    => 'nullable|string|max:5',
            'FC_TRS'    => 'nullable|string|max:10',
            'FC_LMC'    => 'nullable|numeric',
            'FC_CRA'    => 'nullable|numeric',
            'FC_CTD'    => 'nullable',
            'FC_CAL'    => 'nullable',

            // Origen del cliente
            'FC_ORI'    => 'nullable|string|max:10',
            'FC_TPOR'   => 'nullable|string|max:5',
            'FC_NMOR'   => 'nullable|string|max:10',
            'FC_OBS'    => 'nullable|string',

            // Rejillas serializadas en JSON y visor
            'FC_CAR'    => 'nullable|string',
            'FC_DEL'    => 'nullable|string',
            'GR_VISITAS'=> 'nullable|string',
            'FC_TRES'   => 'nullable|string',
            'VISOR'     => 'nullable|string',
        ];
    }

    /**
     * Mensajes personalizados de error.
     *
     * @return array
     */
    public function messages() {
        return [
            'FC_DENO.required' => 'La denominación del Lead (Futuro Cliente) es obligatoria.',
        ];
    }
}
