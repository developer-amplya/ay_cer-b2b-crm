<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;

class hincidenciasRequest extends FormRequest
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
            'HN_ENT' => 'required|string',
            'HN_EST' => 'required|string',
            'HN_IDX' => 'nullable|string',
            'HN_FEC' => 'nullable|date_format:d/m/Y',
            'HN_USU' => 'nullable|string',
            'HN_OBS' => 'nullable|string'
        ];
    }
}
