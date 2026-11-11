<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class inventarioRequest extends FormRequest {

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
            'IN_FEC' => 'required|date_format:d/m/Y',
            'IN_ALM' => 'required|string',            
            'IN_USU' => 'required|string', 
            'IN_DES' => 'nullable|string',
            'IN_OBS' => 'nullable|string'
        ];
    }

}