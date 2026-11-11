<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class proveedoresRequest extends FormRequest {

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
            'PR_DENO' => 'nullable|string',
            'PR_CIF' => 'nullable|string',
            'PR_DOM' => 'nullable|string',
            'PR_CDP' => 'nullable|string',
            'PR_POB' => 'nullable|string',
            'PR_PROV' => 'nullable|string',
            'PR_CDPA' => 'nullable|string',
            'PR_TEL' => 'nullable|string',
            'PR_FAX' => 'nullable|string',
            'PR_ACTI' => 'nullable|string',
            'PR_FUC' => 'nullable|date_format:d/m/Y',
            'PR_WEB' => 'nullable|string',
            'PR_EMAI' => 'nullable|email',
            'PR_CCF' => 'nullable|string',
            'PR_CCE' => 'nullable|string',
            'PR_TRS' => 'nullable|string',
            'PR_DEN' => 'nullable|numeric',
            'PR_IBAN' => 'nullable|string',
            'PR_DTG' => 'nullable|numeric',
            'PR_DPP' => 'nullable|numeric',
            'PR_FPG' => 'required|string',
            
            'PR_CAR' => 'nullable|string',
            'PR_OBS' => 'nullable|string',
            
            //Claves ajenas (sólo comprueba que el código sea correcto)
            'PR_TIPO' => 'nullable|string',
            'PR_BLQ' => 'nullable|string',
            'PR_TIV' => 'nullable|numeric'
            
        ];
    }

}