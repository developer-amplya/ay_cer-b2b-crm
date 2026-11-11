<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class pagosRequest extends FormRequest {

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
            'PG_CPR' => 'required|string',            
            'PG_FEC' => 'required|date_format:d/m/Y',
            'PG_TIPO' => 'required|string',
            'PG_EST' => 'required|string',
            'PG_BAN' => 'nullable|string',
            'PG_VTO' => 'nullable|date_format:d/m/Y',
            'PG_DTO' => 'nullable|string',
            'PG_TIPO' => 'nullable|string',                  
            'PG_IMPO' => 'nullable|numeric'
        ];
    }

}