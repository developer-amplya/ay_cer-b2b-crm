<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class pedidosprRequest extends FormRequest {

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
            'PP_CPR' => 'required|string',
            'PP_FEC' => 'required|date_format:d/m/Y',
            'PP_ALM' => 'required|string',
            'PP_FP' => 'required|string',
            'PP_EST' => 'required|string',
            'PP_FSV' => 'nullable|date_format:d/m/Y',
            'PP_PDP' => 'nullable|string',
            'PP_NRF' => 'nullable|string',                  
            'PP_TRS' => 'nullable|string',          
            'PP_CTR' => 'nullable|numeric',
            'PP_DTG' => 'nullable|numeric|between:0,99.99',
            'PP_DTP' => 'nullable|numeric|between:0,99.99',
            'PP_PGF' => 'nullable|numeric|between:0,99.99',
            'PP_GFIN' => 'nullable|numeric',        
            'PP_OBS' => 'nullable|string'
            
        ];
    }

}