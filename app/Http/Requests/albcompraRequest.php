<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class albcompraRequest extends FormRequest {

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
            'AC_CPR' => 'required|string',         
            'AC_FEC' => 'required|date_format:d/m/Y',            
            'AC_ALM' => 'required|string',
            'AC_FP' => 'required|string',
            'AC_NPD' => 'nullable|string',
            'AC_SUA' => 'nullable|string',
            'AC_REF' => 'nullable|string',            
            'AC_TRS' => 'nullable|string',            
            'AC_PES' => 'nullable|numeric',
            'AC_CTR' => 'nullable|numeric',
            'AC_DTG' => 'nullable|numeric|between:0,99.99',
            'AC_DTP' => 'nullable|numeric|between:0,99.99',
            'AC_PGF' => 'nullable|numeric|between:0,99.99',
            'AC_GFIN' => 'nullable|numeric',        
            'AC_OBS' => 'nullable|string'
            
        ];
    }

}