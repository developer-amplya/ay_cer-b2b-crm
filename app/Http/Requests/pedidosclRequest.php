<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class pedidosclRequest extends FormRequest {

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
            'PD_CCL' => 'required|string',
            'PD_VD' => 'required|string',
            'PD_FEC' => 'required|date_format:d/m/Y',          
            'PD_ALM' => 'required|string',
            'PD_FP' => 'required|string',
            'PD_EST' => 'required|string',
            'PD_PRE' => 'nullable|string',
            'AV_REF' => 'nullable|string',
            'AV_RET' => 'nullable|string',
            'PD_DEL' => 'nullable|numeric',
            'PD_TRS' => 'nullable|string',
            'PD_DTG' => 'nullable|numeric|between:0,99.99',
            'PD_DTP' => 'nullable|numeric|between:0,99.99',
            'PD_PGF' => 'nullable|numeric|between:0,99.99',
            'PD_GFIN' => 'nullable|numeric',
            'PD_CTR' => 'nullable|numeric',
            'PD_DSC' => 'nullable|string',
            'PD_OBS' => 'nullable|string'
            
        ];
    }

}