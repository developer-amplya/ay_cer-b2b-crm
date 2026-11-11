<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class exportarPDFController extends Controller {

    /**
     * Create a new controller instance.     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }
    
    public function guardarHtmlEnSesion(Request $request) {

        $data = $request->all();
        $htmlString = $data['htmlString'];
        $request->session()->put('PDFString', $htmlString);
        return $htmlString;
    }

    public function exportarPDF(Request $request) {    
        
        $htmlString = $request->session()->get('PDFString'); 
        //dd($data);
        $view = \View::make('pdf.vista_impresion', compact('htmlString'))->render();
        $pdf = \App::make('dompdf.wrapper');
        
        $pdf->loadHTML($view);

        //$pdf = PDF::loadView('pdf.factura', $data);
        return $pdf->download();
    }

}
