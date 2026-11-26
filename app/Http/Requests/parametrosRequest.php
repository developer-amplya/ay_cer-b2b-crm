<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class parametrosRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     * Esquema oficial Dcts/parametros.json y ventanas ay_obras.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id' => 'nullable',

            // Tab 1: General / Empresa
            'P_NME'   => 'nullable|string|max:100',
            'P_NMC'   => 'nullable|string|max:100',
            'P_CIF'   => 'nullable|string|max:20',
            'P_DOM'   => 'nullable|string|max:150',
            'P_CDP'   => 'nullable|string|max:15',
            'P_POB'   => 'nullable|string|max:60',
            'P_PRV'   => 'nullable|string|max:60',
            'P_PAIS'  => 'nullable|string|max:60',
            'P_TEL'   => 'nullable|string|max:50',
            'P_FAX'   => 'nullable|string|max:50',
            'P_MAIL'  => 'nullable|string|max:100',
            'P_WEB'   => 'nullable|string|max:150',
            'P_REG'   => 'nullable|string',
            'P_URLL'  => 'nullable|string|max:250',
            'P_CAR'   => 'nullable',

            // Parámetros Generales ay_obras
            'P_FHI'   => 'nullable|string|max:15',
            'P_FHF'   => 'nullable|string|max:15',
            'P_EJA'   => 'nullable|string|max:20',
            'P_EJA-'  => 'nullable|string|max:20',
            'P_EGSM'  => 'nullable|string|max:40',
            'P_ARCS'  => 'nullable|string|max:20',
            'P_FIVA'  => 'nullable|string|max:15',
            'P_PGE'   => 'nullable|numeric',
            'P_DMAX'  => 'nullable|numeric',
            'P_ALM'   => 'nullable|string|max:10',
            'AM_DENO' => 'nullable|string|max:60',
            'P_PASS'  => 'nullable|string|max:50',
            'P_FPP'   => 'nullable|numeric',
            'P_USRAA' => 'nullable|string|max:50',
            'P_LOGO'  => 'nullable|string|max:100',
            'P_CAPREDONDEOS' => 'nullable|string|max:10',
            'P_PAREDONDEOS'  => 'nullable|string|max:20',
            'P_RET'   => 'nullable',
            'P_IGIC'  => 'nullable',
            'P_SERIE' => 'nullable',
            'P_AUTSAL'=> 'nullable',
            'P_SINCO' => 'nullable',
            'P_IVA'   => 'nullable',
            'P_IVAO'  => 'nullable',
            'P_TPOG'  => 'nullable',
            'P_IMGF'  => 'nullable',
            'P_APC'   => 'nullable|string|max:40',
            'P_EJC'   => 'nullable|string|max:40',
            'P_EJC-'  => 'nullable|string|max:40',
            'P_FTPTG' => 'nullable|string|max:150',
            'P_TGUSER'=> 'nullable|string|max:50',
            'P_TGPWD' => 'nullable|string|max:50',

            // Tab 2: Contabilidad Venta
            'P_CUV'   => 'nullable',
            'P_ASV'   => 'nullable',
            'P_CTV'   => 'nullable',
            'P_EFV'   => 'nullable',
            'P_CCSER' => 'nullable',

            // Tab 3: Contabilidad Compra
            'P_CUC'   => 'nullable',
            'P_ASC'   => 'nullable',
            'P_CTC'   => 'nullable',
            'P_EFC'   => 'nullable',
            'P_EFPM'  => 'nullable',
            'P_CEFC'  => 'nullable',

            // Tab 4: Textos Pie
            'P_PIE'   => 'nullable|string',
            'P_TXCCC' => 'nullable|string',
            'P_PIEF'  => 'nullable|string',
            'P_BCO1'  => 'nullable|string|max:10',
            'BA_DENO1'=> 'nullable|string|max:60',
            'P_BCO2'  => 'nullable|string|max:10',
            'BA_DENO2'=> 'nullable|string|max:60',
            'P_TPCT'  => 'nullable',

            // Tab 5: Compras y Ventas
            'P_ANXC'  => 'nullable|string',
            'P_ANXV'  => 'nullable|string',
            'P_ANXP'  => 'nullable|string',
            'P_CCC'   => 'nullable|string|max:50',
            'P_ICER'  => 'nullable',
            'P_PIEX'  => 'nullable',

            // Tab 6: Plantillas
            'P_PLAI'     => 'nullable',
            'P_DOCPOR'   => 'nullable|string|max:10',
            'P_TITDOC'   => 'nullable|string|max:60',
            'P_DOCPOR2'  => 'nullable|string|max:10',
            'P_TITDOC2'  => 'nullable|string|max:60',
            'P_COLC'     => 'nullable|string|max:30',
            'P_COLT'     => 'nullable|string|max:30',
            'P_FMTCAP'   => 'nullable|string|max:100',
            'P_FMTSUB'   => 'nullable|string|max:100',
            'P_FMTDES'   => 'nullable|string|max:100',
            'P_FMTMED'   => 'nullable|string|max:100',
            'P_FMTPAR'   => 'nullable|string|max:100',
            'P_FMTTPAR'  => 'nullable|string|max:100',
            'P_MAXLIN'   => 'nullable|numeric',
            'P_DECIPRINT'=> 'nullable',
            'P_GRAP'     => 'nullable',
            'P_LSPT'     => 'nullable',

            // Tab 7: Personal
            'P_TPLQ'  => 'nullable',
            'P_UPP'   => 'nullable',
            'P_GREPI' => 'nullable|string|max:15',
            'FM_DENO' => 'nullable|string|max:60',

            // Tab 8: Módulos Opcionales
            'P_APS+'           => 'nullable',
            'P_MYSQL'          => 'nullable',
            'P_MODOPC'         => 'nullable',
            'P_URLCO'          => 'nullable|string|max:150',
            'P_NOMCO'          => 'nullable|string|max:60',
            'P_SVDCO'          => 'nullable|string|max:100',
            'P_USUCO'          => 'nullable|string|max:60',
            'P_PWDCO'          => 'nullable|string|max:60',
            'P_FEPATH'         => 'nullable|string|max:150',
            'P_TMAX'           => 'nullable|numeric',
            'P_ESCC'           => 'nullable|numeric',
            'P_PEAV'           => 'nullable|numeric',
            'P_FUAV'           => 'nullable|string|max:15',
            'P_UNIC_EJECUCION' => 'nullable|string|max:15',
            'P_LISTA_EJ'       => 'nullable',

            // Tab 9: VeriFactu / TicketBAI
            'P_VFEJV'    => 'nullable|string|max:30',
            'P_VFNCV'    => 'nullable|string|max:10',
            'P_VFOCO'    => 'nullable',
            'P_SII'      => 'nullable',
            'P_OTRO'     => 'nullable',
            'P_FINIAE'   => 'nullable|string|max:15',
            'P_SHACIEND' => 'nullable|string|max:5',
            'P_PREAET'   => 'nullable',
            'P_PBORRAD'  => 'nullable',
            'CERT_SAVE'  => 'nullable',
            'P_SERIES'   => 'nullable',
            'NIF_SOFT'   => 'nullable|string|max:20',
            'NOM_SOFT'   => 'nullable|string|max:100',
            'VER_SOFT'   => 'nullable|string|max:30',
            'EMP_SOFT'   => 'nullable|string|max:100',
            'LIC_SOFT'   => 'nullable|string|max:50',

            // Tab 10: Correo Saliente
            'P_ESCS'  => 'nullable|string|max:100',
            'P_ENMU'  => 'nullable|string|max:60',
            'P_ECC'   => 'nullable|string|max:100',
            'P_EUSU'  => 'nullable|string|max:60',
            'P_EPAS'  => 'nullable|string|max:60',
        ];
    }
}
