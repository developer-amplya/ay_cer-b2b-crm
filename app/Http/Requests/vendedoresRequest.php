<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class vendedoresRequest extends FormRequest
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
            //
            'VD_DENO' => 'nullable|string',
            'VD_CDP' => 'nullable|string',
            'VD_POB' => 'nullable|string',
            'VD_TEL' => 'nullable|string',
            'VD_EMA' => 'nullable|email',
            'VD_OBS' => 'nullable|string',
            'VD_DOM' => 'nullable|string',
            'VD_PROV' => 'nullable|string',
            'VD_FAX' => 'nullable|string',
            'VD_CIF' => 'nullable|string',
            'VD_ALM' => 'nullable|string',
            'VD_DED' => 'nullable|string'
        ];
    }
}
