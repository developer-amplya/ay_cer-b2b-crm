<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class articulosRequest extends FormRequest {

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
            'AR_GRP' => 'required|string',
            'AR_FAM' => 'required|string',
            'AR_PRV' => 'required|string',
            'AR_DENO' => 'nullable|string',
            'AR_REF' => 'nullable|string',
            'AR_BAR' => 'nullable|string',
            'AR_PST' => 'nullable|string',
            'AR_PTA' => 'nullable|numeric',
            'AR_DTO' => 'nullable|numeric|between:0,99.99',
            'AR_PCO' => 'nullable|numeric',
            'AR_PMC' => 'nullable|numeric',
            'AR_TIVA' => 'nullable|numeric',
            'AR_PVP' => 'nullable|numeric',
            'AR_WEB' => 'nullable|string',
            'AR_CME' => 'nullable|numeric',
            'AR_DSL' => 'nullable|string'
        ];
    }

}
