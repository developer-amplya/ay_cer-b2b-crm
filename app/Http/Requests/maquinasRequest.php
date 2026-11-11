<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class maquinasRequest extends FormRequest {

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
            'id' => 'required|string',
            'MQ_CDA' => 'required|string',
            'MQ_VDO' => 'required|string',
            'MQ_ES' => 'required|numeric',
            'MQ_CDP' => 'required|string',
            'MQ_DES' => 'nullable|string',
            'MQ_GAR' => 'nullable|date_format:d/m/Y',
            'MQ_REF' => 'nullable|string',
            'MQ_OBS' => 'nullable|string',
            'MQ_FCO' => 'nullable|date_format:d/m/Y',
            'MQ_ALC' => 'nullable|string',
            'MQ_PCOS' => 'nullable|numeric',
            'MQ_CCL' => 'nullable|string',
            'MQ_FV' => 'nullable|date_format:d/m/Y',
            'MQ_ALV' => 'nullable|string',
            'MQ_PVEN' => 'nullable|numeric'
        ];
    }

}