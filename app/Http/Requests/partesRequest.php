<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;
class partesRequest extends FormRequest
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
            'PT_CCL' => 'required|string',
            'PT_TNR' => 'required|string',
            'PT_TNA' => 'required|string',
            'PT_PER' => 'nullable|string',
            'PT_ALM' => 'required|string',
            'PT_EST' => 'required|string',
            'PT_FEC' => 'nullable|date_format:d/m/Y',
            'PT_HAV' => 'nullable|date_format:H:i',
            'PT_DSI' => 'nullable|string'
        ];
    }
}
