<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class fclientesRequest extends FormRequest {

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     *
     */
    public function authorize() {

        if (Auth::check()) {
            // The user is logged in...
            return true;
        } else {
            return false;
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        return [
            //Definimos las validaciones de los campos
            'FC_DENO' => 'required|string',
            'FC_NOM' => 'nullable|string',
            'FC_CIF' => 'nullable|string',
            'FC_DOM' => 'nullable|string',
            'FC_CDP' => 'nullable|string',
            'FC_POB' => 'nullable|string',
            'FC_PROV' => 'nullable|string',
            'FC_CDPA' => 'nullable|string',
            'FC_TEL' => 'required|string',
            'FC_FAX' => 'nullable|string',
            'FC_TIPO' => 'nullable|string',
            'FC_WEB' => 'nullable|string',
            'FC_EMA' => 'required|email',
            'FC_SAC' => 'required|string',
            'FC_SSA' => 'required|string',
            //El código de la zona en gsBase se gestionan como 'l' required
            'FC_ZONA' => 'nullable|string',
            'FC_OBS' => 'nullable|string',
            'FC_CCF' => 'nullable|string',
            'FC_CCE' => 'nullable|string',
            'FC_TARI' => 'nullable|string',
            //% gsBase ajusa 0's a la izquierda.
            'FC_FPAG' => 'nullable|string',
            'FC_DTO' => 'nullable|numeric|between:0,99.99',
            'FC_DTPP' => 'nullable|numeric|between:0,99.99',
            'FC_BLQ' => 'nullable|string',
            'FC_TIVA' => 'nullable|numeric|between:0,4',
            'FC_IBAN' => 'nullable|string',
            'FC_FCR' => 'nullable|date_format:d/m/Y',
            'FC_FUV' => 'nullable|date_format:d/m/Y',
            //% gsBase ajusa 0's a la izquierda.
            'FC_VEN' => 'nullable|string',
            'FC_TRS' => 'nullable|string',
            //Decimales positivos (2 dec)
            'FC_CRA' => 'nullable|numeric',
            'FC_LMC' => 'nullable|numeric',
            'FC_CTD' => 'nullable|numeric|between:0,1',
            'FC_CAL' => 'nullable|string',
            'FC_AEX' => 'nullable|numeric',
            'FC_PDS' => 'nullable|string',
            'FC_OCT' => 'nullable|string',
            'FC_CAR' => 'nullable|string',	
            'GR_VISITAS' => 'nullable|string',
        ];
    }

}
