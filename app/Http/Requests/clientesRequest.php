<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class clientesRequest extends FormRequest {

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
            'CL_DENO' => 'nullable|string',
            'CL_NOM' => 'nullable|string',
            'CL_CIF' => 'nullable|string',
            'CL_DOM' => 'nullable|string',
            'CL_CDP' => 'nullable|string',
            'CL_POB' => 'nullable|string',
            'CL_PROV' => 'nullable|string',
            'CL_CDPA' => 'nullable|string',
            'CL_TEL' => 'nullable|string',
            'CL_FAX' => 'nullable|string',
            'CL_TIPO' => 'nullable|string',
            'CL_WEB' => 'nullable|string',
            'CL_EMA' => 'nullable|email',
            'CL_SAC' => 'nullable|string',
            'CL_SSA' => 'nullable|string',
            //El código de la zona en gsBase se gestionan como 'l'
            'CL_ZONA' => 'required|string',
            'CL_OBS' => 'nullable|string',
            'CL_CCF' => 'nullable|string',
            'CL_CCE' => 'nullable|string',
            'CL_TARI' => 'nullable|string',
            //% gsBase ajusa 0's a la izquierda.
            'CL_FPAG' => 'required|string',
            'CL_DTO' => 'nullable|numeric|between:0,99.99',
            'CL_DTPP' => 'nullable|numeric|between:0,99.99',
            'CL_BLQ' => 'nullable|string',
            'CL_TIVA' => 'nullable|numeric|between:0,4',
            'CL_IBAN' => 'nullable|string',
            'CL_FCR' => 'nullable|date_format:d/m/Y',
            'CL_FUV' => 'nullable|date_format:d/m/Y',
            //% gsBase ajusa 0's a la izquierda.
            'CL_VEN' => 'required|string',
            'CL_TRS' => 'nullable|string',
            //Decimales positivos (2 dec)
            'CL_CRA' => 'nullable|numeric',
            'CL_LMC' => 'nullable|numeric',
        ];
    }

}