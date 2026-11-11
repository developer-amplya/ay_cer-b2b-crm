<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class mvcajaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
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
    public function rules()
    {
        return [
            //Definimos las validaciones de los campos
            'MV_FEC' => 'required|date_format:d/m/Y',
            'MV_IMPO' => 'required|numeric|between:0,99999999.99',
            'MV_BAO' => 'required|string',
            'MV_BAD' => 'required|string'
        ];
    }
}
