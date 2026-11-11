<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class visitasRequest extends FormRequest {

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
            'VI_FEC' => 'required|date_format:d/m/Y',
            'VI_HORA' => 'required|date_format:H:i',
            'VI_TPAC' => 'required|string',
            'VI_EST' => 'required|string',
            'VI_USU' => 'required|string',           
            'VI_VD' => 'required|string',
            'VI_CCL' => 'nullable|string',
            'VI_FRES' => 'nullable|date_format:d/m/Y',
            'VI_VISI' => 'nullable|numeric',
            'VI_PCON' => 'nullable|string',
            'VI_HORAR' => 'nullable|date_format:H:i',
            'VI_HORAS' => 'nullable|numeric',
            'VI_KMS' => 'nullable|numeric',
            'VI_DIETAS' => 'nullable|numeric'            
        ];
    }

}