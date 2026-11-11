<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class presupuestosRequest extends FormRequest {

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
            'PC_CCL' => 'required|string',
            'PC_VD' => 'required|string',
            'PC_FEC' => 'required|date_format:d/m/Y',          
            'PC_ALM' => 'required|string',
            'PC_FP' => 'required|string',
            'PC_EST' => 'required|string',
            'PC_DTG' => 'nullable|numeric|between:0,99.99',
            'PC_DTP' => 'nullable|numeric|between:0,99.99',
            'PC_PGF' => 'nullable|numeric|between:0,99.99',
            'PC_GFIN' => 'nullable|numeric',
            'PC_CTR' => 'nullable|numeric',
            'PC_DSC' => 'nullable|string',
            'PC_OBS' => 'nullable|string'
            
        ];
    }

}