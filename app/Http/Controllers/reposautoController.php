<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\reposautoRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class reposautoController extends Controller {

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
        $request->session()->put('ruta_origen', '/reposauto');
        return view('layouts.reposauto');
    }

     /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarReposauto(reposautoRequest $request) {
        //Leemos los datos del formulario
        $rp_alm = $request->RP_ALMG;        
        $rp_lnas = json_decode($request->RP_LNAS);
        
        if ("$rp_alm" == ""){
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el almacén de generación de pedidos.', 'danger');
			$message = 'No se está enviando el almacén de generación de pedidos.';
			$request->session()->flash('error', $message);       
            return redirect(session()->get('ruta_origen'))->withInput();
        }
        
        if (empty($rp_lnas)){
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando la información referente a los artículos a reponer.', 'danger');
			$message = 'No se está enviando la información referente a los artículos a reponer.';
			$request->session()->flash('error', $message);             
            return redirect(session()->get('ruta_origen'))->withInput();
        } 
        
        //Preparamos los datos
        $datos = array('RP_ALM' => $rp_alm, 'RP_LNAS' => $rp_lnas);
        $datos = json_encode($datos);
          
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada generación automática de pedidos proveedor: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_genera_reposicion_automatica', $datos, TRUE);

        /*$mensaje = 'Resultado de la generación automática de pedidos proveedor: ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        //En caso de realizar la operación correctamente devuelve el registro en un object
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $request->session()->put('accion', 'insertar');            
			//MC - 12/09/2024 - Cambio mensajes flash
            //flash($res->res, 'success');
			$message = $res->res;
			$request->session()->flash('message', $message);
            return redirect(session()->get('ruta_origen'));
        } else {
            $request->session()->put('accion', 'insertar');
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema en la generación automática de pedidos proveedor. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema en la generación automática de pedidos proveedor. Inténtelo otra vez.';
			$request->session()->flash('error', $message);             
            return redirect(session()->get('ruta_origen'))->withInput();
        }

        //return redirect(session()->get('ruta_origen'))->withInput();
    }
    
    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name calcular
     * @param $request
     * @return redirect
     */
    public function calcularReposauto(reposautoRequest $request) {

        //Leemos los datos del formulario
        $rp_cal = $request->RP_CAL;
        $rp_pre = $request->RP_PRE;
        $rp_dar = $request->RP_DAR;
        $rp_dar_deno = $request->RP_DAR_DENO;
        $rp_har = $request->RP_HAR;
        $rp_har_deno = $request->RP_HAR_DENO;
        $rp_dfam = $request->RP_DFAM;
        $rp_dfam_deno = $request->RP_DFAM;
        $rp_hfam = $request->RP_HFAM;
        $rp_hfam_deno = $request->RP_HFAM;
        $rp_dpr = $request->RP_DPR;
        $rp_dpr_deno = $request->RP_DPR_DENO;
        $rp_hpr = $request->RP_HPR;
        $rp_hpr_deno = $request->RP_HPR_DENO;
        $rp_alm = $request->RP_ALM;
        $am_deno = $request->AM_DENO;

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error en gsBase
        $ls_campos = array('rp_dar','rp_har','rp_dfam','rp_hfam','rp_dpr','rp_hpr','rp_alm','rp_dar_deno','rp_har_deno','rp_dfam_deno', 'rp_hfam_deno','rp_dpr_deno','rp_hpr_deno','am_deno');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        $datos = array('RP_CAL' => $rp_cal, 'RP_PRE' => $rp_pre, 'RP_DAR' => $rp_dar, 'RP_HAR' => $rp_har, 'RP_DFAM' => $rp_dfam, 'RP_HFAM' => $rp_hfam, 'RP_DPR' => $rp_dpr,  'RP_HPR' => $rp_hpr,  'RP_ALM' => $rp_alm, 'RP_DAR_DENO' => $rp_dar_deno,  'RP_HAR_DENO' => $rp_har_deno, 'RP_DFAM_DENO'=> $rp_dfam_deno, 'RP_HFAM_DENO'=> $rp_hfam_deno, 'RP_DPR_DENO'=> $rp_dpr_deno, 'RP_HPR_DENO'=> $rp_hpr_deno, 'AM_DENO'=> $am_deno);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada calcular reposición automática: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_obtiene_reposicion_automatica', $datos, TRUE);

        /*$mensaje = 'Resultado del cálculo de la reposición automática ' . $res;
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
                /*if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "\n");
                }*/
            }
            return redirect(session()->get('ruta_origen'))->withInput($res);
        } else {
            $request->session()->put('accion', 'insertar');
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al realizar el cálculo de la reposición automática. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al realizar el cálculo de la reposición automática. Inténtelo otra vez.';
			$request->session()->flash('error', $message);            
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }

}