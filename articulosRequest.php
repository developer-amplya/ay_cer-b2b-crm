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
            // Validaciones según ay_obras_dev_11 (articulos_client.py / Dcts articulos.json)
            'AR_DENO' => 'required|string|max:240',
            'AR_TIPO' => 'required|in:U,D',
            'AR_FMV' => 'nullable|string|max:10',
            'AR_MOD' => 'nullable|string|max:100',
            'AR_SIT' => 'nullable|string|max:5',
            'AR_INMO' => 'nullable|string|max:5',
            'AR_ORI' => 'nullable|string|max:50',
            'AR_GRP' => 'nullable|string|max:6',
            'AR_FAM' => 'nullable|string|max:6',
            'AR_PRV' => 'nullable|string|max:5',
            'AR_REF' => 'nullable|string|max:45',
            'AR_BAR' => 'nullable|string|max:30',
            'AR_PST' => 'nullable|string|max:5',
            'AR_PTA' => 'nullable|numeric',
            'AR_DTO' => 'nullable|numeric|between:-99.99,99.99',
            'AR_PCO' => 'nullable|numeric',
            'AR_PMC' => 'nullable|numeric',
            'AR_MAR' => 'nullable|numeric',
            'AR_TIVA' => 'nullable|numeric',
            'AR_PVP' => 'nullable|numeric',
            'AR_PCOM' => 'nullable|numeric',
            'AR_WEB' => 'nullable|string',
            'AR_DSL' => 'nullable|string'
        ];
    }

    public function messages() {
        return [
            'AR_DENO.required' => 'La Denominación del artículo es obligatoria.',
            'AR_TIPO.required' => 'Debe indicar el Tipo de Artículo (Unitario o Descompuesto).',
            'AR_TIPO.in' => 'El Tipo de Artículo debe ser U (Unitario) o D (Descompuesto).',
        ];
    }

}
