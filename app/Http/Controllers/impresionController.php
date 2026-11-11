<?php

namespace App\Http\Controllers;

use PDF;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class impresionController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    public function convert_html_to_pdf($datos) {
        
        $htmlString = $datos;
        //Si se trata de una impresión de documentos de venta
        if(preg_match('/CCL/', $datos) == 1){
            //Realizamos la solicitud a gsBase 
            $conexGsbase = new ConexGsbase();
            $htmlString = $conexGsbase->request_gsBase('ws-web', 'a_genera_impresion_html', $datos, TRUE);
        }
        //PDF::setOptions(['fontDir' => 'aycloud/public/fonts/']); no funciona
        $view = \View::make('pdf.vista_impresion', compact('htmlString'))->render();
        $pdf = \App::make('dompdf.wrapper');
        $pdf->loadHTML($view);

        //$pdf = PDF::loadView('pdf.factura', $data);

        return $pdf->stream('invoice');
    }
    

}
