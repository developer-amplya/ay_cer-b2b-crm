<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\prtesoreriaRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class prtesoreriaController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        //Ruta Origen
        $request->session()->put('ruta_origen', '/prtesoreria');
        return view('layouts.prtesoreria');
    }
    
    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name calcular
     * @param $request
     * @return redirect
     */
    public function recalcularPrtesoreria(prtesoreriaRequest $request) {

        //Leemos los datos del formulario
        $cc_0 = $request->CC_0;
        $cc_1 = $request->CC_1;
        $cc_2 = $request->CC_2;
        $cc_3 = $request->CC_3;
        $cp_0 = $request->CP_0;
        $cp_1 = $request->CP_1;
        $cp_2 = $request->CP_2;
        $cp_3 = $request->CP_3;
        $cp_4 = $request->CP_4;
        $cp_5 = $request->CP_5;

        $pt_dfec = $request->PT_DFEC;
        $pt_hfec = $request->PT_HFEC;
        $pt_sini = $request->PT_SINI;
        
        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error en gsBase
        $ls_campos = array('cc_0','cc_1','cc_2','cc_3','cp_0','cp_1','cp_2','cp_3','cp_4','cp_5','pt_dfec','pt_hfec','pt_sini');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        $datos = array('PT_SINI' => $pt_sini, 'PT_DFEC' => $pt_dfec, 'PT_HFEC' => $pt_hfec, 'CC_0' => $cc_0, 'CC_1' => $cc_1, 'CC_2' => $cc_2, 'CC_3' => $cc_3, 'CP_0' => $cp_0,  'CP_1' => $cp_1, 'CP_2' => $cp_2, 'CP_3' => $cp_3, 'CP_4' => $cp_4, 'CP_5' => $cp_5 );
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada calcular previsión tesorería: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_prevision_tesoreria', $datos, TRUE);

        /*$mensaje = 'Resultado del cálculo de la previsión tesorería ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        //En caso de realizar la operación correctamente devuelve el registro en un object
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $request->session()->put('accion', 'insertar');
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Cálculo realizado satisfactoriamente.', 'success');
			$message = 'Cálculo realizado satisfactoriamente.';
			$request->session()->flash('message', $message);            
            $res = (array) $res;
            foreach ($res as $clave => $valor) {                
                $tipo = gettype($valor); 
                if ($tipo === 'array'){
                    $res[$clave] = json_encode($valor);
                }                
                if (in_array($clave, array('PT_DFEC','PT_HFEC'))) {
                    $res[$clave] = str_replace('\\','',$valor);
                }
                if (in_array($clave, array('CC_0','CC_1','CC_2','CC_3','CP_0','CP_1','CP_2','CP_3','CP_4','CP_5'))) {
                    if ($valor === "") { $valor = "2"; } //Como viene con valor vacío, al volver aparece siempre marcado en el formulario
                    $res[$clave] = $valor;
                }
                /*if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "VALOR ". json_encode($valor). "\n");
                }*/
            }
            return redirect(session()->get('ruta_origen'))->withInput($res);
        } else {
            $request->session()->put('accion', 'insertar');         
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al realizar el cálculo de la previsión tesorería. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al realizar el cálculo de la previsión tesorería. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }

}