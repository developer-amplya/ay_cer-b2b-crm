<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class albventaRequest extends FormRequest {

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
            'AV_CCL' => 'required|string',
            'AV_VD' => 'required|string',
            'AV_FEC' => 'required|date_format:d/m/Y',
            'AV_TIP' => 'required|string',
            'AV_ALM' => 'required|string',
            'AV_FP' => 'required|string',
            'AV_NPD' => 'nullable|string',
            'AV_REF' => 'nullable|string',
            'AV_RET' => 'nullable|string',
            'AV_DEL' => 'nullable|numeric',
            'AV_TRS' => 'nullable|string',
            'AV_PAQ' => 'nullable|numeric',
            'AV_PES' => 'nullable|numeric',
            'AV_DTG' => 'nullable|numeric|between:0,99.99',
            'AV_DTP' => 'nullable|numeric|between:0,99.99',
            'AV_PGF' => 'nullable|numeric|between:0,99.99',
            'AV_GFIN' => 'nullable|numeric',
            'AV_CTR' => 'nullable|numeric',
            'AV_OBS' => 'nullable|string'
            
        ];
    }

}