<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\conexcontableRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class conexcontableController extends Controller {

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
        $request->session()->put('ruta_origen', '/conexcontable');
        return view('layouts.conexcontable');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name calcular
     * @param $request
     * @return redirect
     */
    public function contabilizarConexcontable(conexcontableRequest $request, $test) {

        //Leemos los datos del formulario
        $v_0 = $request->V_0;
        $v_1 = $request->V_1;
        $v_2 = $request->V_2;
        $v_3 = $request->V_3;
        $c_0 = $request->C_0;
        $c_1 = $request->C_1;
        $c_2 = $request->C_2;
        $f_0 = $request->F_0;
        $f_1 = $request->F_1;
        $f_4 = $request->F_4;
        //TEST es una variable que indicará si se trata de una prueba de contabilización de registros o no
        if ("$test" == "") {
            $test = 0;
        }

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error en gsBase
        $ls_campos = array('v_0', 'v_1', 'v_2', 'v_3', 'c_0', 'c_1', 'c_2', 'f_0', 'f_1', 'f_4');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }
        
        //Si los checks vienen vacíos vamos a enviar un -1, sino al volver de gsBase quedan checkeados
        $ls_campos = array('v_0', 'v_1', 'v_2', 'v_3', 'c_0', 'c_1', 'c_2');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = -1;
            }
        }        

        $datos = array('V_0' => $v_0, 'V_1' => $v_1, 'V_2' => $v_2, 'V_3' => $v_3, 'C_0' => $c_0, 'C_1' => $c_1, 'C_2' => $c_2, 'F_0' => $f_0, 'F_1' => $f_1, 'F_4' => $f_4, 'TEST' => $test);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada contabilizar en conexión contable: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_conex', $datos, TRUE);

        /*$mensaje = 'Resultado de contabilizar en conexión contable ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        //En caso de realizar la operación correctamente devuelve el registro en un object
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $request->session()->put('accion', 'insertar');         
			//MC - 12/09/2024 - Cambio mensajes flash
            //flash('Contabilización de registros realizada satisfactoriamente.', 'success');
			$message = 'Contabilización de registros realizada satisfactoriamente.';
			$request->session()->flash('message', $message);
            $res = (array) $res;
            foreach ($res as $clave => $valor) {
                $tipo = gettype($valor);
                if ($tipo === 'array') {
                    $res[$clave] = json_encode($valor);
                }
                if (in_array($clave, array('F_0', 'F_1', 'F_4'))) {
                    $res[$clave] = str_replace('\\', '', $valor);
                }
                /*if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "\n");
                }*/
            }
            return redirect(session()->get('ruta_origen'))->withInput($res);
        } else {
            $request->session()->put('accion', 'insertar');            
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al realizar la contabilización de registros. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al realizar la contabilización de registros. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }

}
