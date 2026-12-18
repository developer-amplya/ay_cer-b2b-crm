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
     * Un vendedor graba siempre con su código de consultor (AmbitoVendedor), mande lo que mande el formulario.
     */
    protected function prepareForValidation(): void {
        $vendedor = app(\App\Services\AmbitoVendedor::class)->vendedor();
        if ($vendedor !== null) {
            $this->merge(['FC_VEN' => $vendedor]);
        }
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
            'FC_CPA'    => 'required|string|max:100', // Contacto principal (obligatorio)

            // Clasificación y Comercial
            'FC_VEN'    => 'nullable|string|max:10',  // Comercial / Consultor
            'FC_SAC'    => 'nullable|string|max:10',  // Sector
            'FC_SSA'    => 'nullable|string|max:10',  // Subsector
            'FC_ZONA'   => 'nullable|string|max:10',  // Zona
            'FC_CCL'    => 'nullable|string|max:10',  // Cliente definitivo
            'FC_AEX'    => 'nullable',                // Cerrada con éxito (0/1)
            'FC_AFR'    => ['nullable', function ($attribute, $value, $fail) { // Éxito pospuesto (0/1)
                if ($this->marcado('FC_AFR') && $this->marcado('FC_AEX')) {
                    $fail('Elige solo una: "Cerrada con éxito" o "Éxito pospuesto".');
                }
            }],

            // Próxima Acción Comercial
            // Sin cerrar con éxito (también con el éxito pospuesto) el lead necesita próxima acción
            'FC_FPA'    => [$this->proximaAccionObligatoria(), 'string', 'max:15'],  // Fecha próxima acción
            'FC_HPA'    => 'nullable|string|max:10',  // Hora próxima acción
            'FC_PTP'    => [$this->proximaAccionObligatoria(), 'string', 'max:10'],  // Tipo de acción comercial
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
            'FC_DENO.required' => 'Ponle un nombre al lead: la denominación es obligatoria.',
            'FC_CPA.required'  => 'Falta el contacto principal: dinos con quién hablamos.',
            'FC_FPA.required'  => 'Ponle fecha a la próxima acción: un lead sin cerrar con éxito siempre tiene que tener una.',
            'FC_PTP.required'  => 'Elige el tipo de la próxima acción: un lead sin cerrar con éxito siempre tiene que tener una.',
        ];
    }

    /** Checkbox marcado (llega "1", 1, true u "on"). */
    private function marcado(string $campo): bool {
        return in_array($this->input($campo), ['1', 1, true, 'on'], true);
    }

    /** 'required' salvo que el lead esté cerrado con éxito; si lo está, 'nullable'. */
    private function proximaAccionObligatoria(): string {
        return $this->marcado('FC_AEX') ? 'nullable' : 'required';
    }
}
