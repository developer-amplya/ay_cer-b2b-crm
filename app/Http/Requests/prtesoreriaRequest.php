<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class prtesoreriaRequest extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        return [
            'desde_fecha'   => 'nullable|date_format:d/m/Y',
            'hasta_fecha'   => 'nullable|date_format:d/m/Y',
            'obras'         => 'nullable|string|max:200',
            'chk_pvob'      => 'nullable',
            'chk_cierto'    => 'nullable',
            'chk_flexible'  => 'nullable',
            'chk_acumular'  => 'nullable',
            'chk_sin_nom'   => 'nullable',
            'bancos_config' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'desde_fecha.date_format' => 'La fecha desde debe tener el formato dd/mm/aaaa.',
            'hasta_fecha.date_format' => 'La fecha hasta debe tener el formato dd/mm/aaaa.',
        ];
    }
}
