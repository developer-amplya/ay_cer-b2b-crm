<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class visitasRequest extends FormRequest {

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() {
        return Auth::check();
    }

    /**
     * Un vendedor graba siempre con su código de captador (AmbitoVendedor), mande lo que mande el formulario.
     */
    protected function prepareForValidation(): void {
        $vendedor = app(\App\Services\AmbitoVendedor::class)->vendedor();
        if ($vendedor !== null) {
            $this->merge(['VI_VD' => $vendedor]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
        return [
            // Identificación y Planificación
            'id'        => 'nullable|string|max:10',
            'VI_FEC'    => 'required|string|max:15',
            'VI_HORA'   => 'required|string|max:10',
            'VI_TPAC'   => 'required|string|max:10',
            'VI_EST'    => 'required|string|in:P,R,A',
            'VI_FRES'   => 'nullable|string|max:15',
            'VI_VISI'   => 'nullable',
            'VI_INT'    => 'nullable',

            // Entidad y Contacto
            'VI_TIPC'   => 'nullable|string|in:C,F',
            'VI_CCL'    => 'nullable|string|max:10',
            'VI_PCON'   => 'nullable|string|max:100',
            'VI_VD'     => 'required|string|max:10',
            'VI_USU'    => 'nullable|string|max:50',
            'VI_FVAL'   => 'nullable|string|max:15',

            // Ejecución y Gastos
            'VI_HORAR'  => 'nullable|string|max:10',
            'VI_HORAS'  => 'nullable|numeric',
            'VI_KMS'    => 'nullable|numeric',
            'VI_DIETAS' => 'nullable|numeric',

            // Textos descriptivos
            'VI_TAREA'  => 'nullable|string',
            'VI_OBS'    => 'nullable|string',
        ];
    }

    /**
     * Nombres de atributos amigables para los mensajes de validación.
     */
    public function attributes() {
        return [
            'VI_FEC'  => 'Fecha de Visita',
            'VI_HORA' => 'Hora de Visita',
            'VI_TPAC' => 'Acción Comercial',
            'VI_EST'  => 'Estado de la Visita',
            'VI_VD'   => 'Comercial / Captador',
            'VI_CCL'  => 'Código de Cliente o Lead',
            'VI_TIPC' => 'Tipo de Entidad',
        ];
    }
}
