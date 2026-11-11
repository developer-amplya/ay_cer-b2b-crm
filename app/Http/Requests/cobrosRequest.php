<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class cobrosRequest extends FormRequest {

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
            'CB_CCL' => 'required|string',
            'CB_VD' => 'required|string',
            'CB_FEC' => 'required|date_format:d/m/Y',
            'CB_TIPO' => 'required|string',
            'CB_EST' => 'required|string',
            'CB_VTO' => 'required|date_format:d/m/Y',
            'CB_DTO' => 'nullable|string',
            'CB_BAO' => 'nullable|string',         
            'CB_IMPO' => 'nullable|numeric',          
            'CB_NRM' => 'nullable|string',
            'CB_FREM' => 'nullable|date_format:d/m/Y',
            'CB_BAN' => 'nullable|string',
            'CB_GAS' => 'nullable|numeric',
            'CB_FDV' => 'nullable|date_format:d/m/Y',
            'CB_OBS' => 'nullable|string'        
        ];
    }

}