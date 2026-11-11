<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class llamadasRequest extends FormRequest {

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
            'LL_CCL' => 'required|string',            
            'LL_FEC' => 'required|date_format:d/m/Y',
            'LL_VD' => 'required|string',
            'LL_RES' => 'required|string',
            'LL_HOR' => 'nullable|date_format:H:i',            
            'LL_INC' => 'nullable|string'
            
        ];
    }

}