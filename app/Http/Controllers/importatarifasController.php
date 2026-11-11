<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\importatarifasRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class importatarifasController extends Controller {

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
        $request->session()->put('ruta_origen', '/importatarifas');
        return view('layouts.importatarifas');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarImportatarifas(importatarifasRequest $request, $test) {

        //Leemos los datos del formulario
        $tx_lnas = $request->TX_LNAS; //Contenido del fichero
        $r1 = $request->R1; //Separador
        $ls_lnas = json_decode($request->LS_LNAS);
                
        if ("$test" == "") {
            $test = 0;
        }

        if ("$test" == 1) {
            if ("$tx_lnas" == "") {                
				//MC - 12/09/2024 - Cambio mensajes flash
				//flash('No se está enviando el contenido del fichero. Imposible realizar la operación.', 'danger');
				$message = 'No se está enviando el contenido del fichero. Imposible realizar la operación.';
				$request->session()->flash('error', $message);
                return redirect(session()->get('ruta_origen'));
            }

            $tx_lnas = str_replace("\r", "", $tx_lnas);
            $tx_lnas = str_replace("\n", "¬", $tx_lnas);

            $datos = array('TX_LNAS' => $tx_lnas, 'R1' => $r1, 'TEST' => $test);
            $datos = json_encode($datos);
            
        } else {
            $datos = array('LS_LNAS' => $ls_lnas, 'R1' => $r1, 'TEST' => $test);
            $datos = json_encode($datos);            
        }
        
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada en cargar/guardar importatarifas: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_importa_tarifas', $datos, TRUE);

        /*$mensaje = 'Resultado de la carga/inserción de importatarifas ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        //En caso de realizar la operación correctamente devuelve el registro en un object
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $request->session()->put('accion', 'actualizar');
            if ("$test" == "1") {                
				//MC - 12/09/2024 - Cambio mensajes flash
				//flash('Carga de fichero realizada satisfactoriamente.', 'success');
				$message = 'Carga de fichero realizada satisfactoriamente.';
				$request->session()->flash('message', $message);
            } else {                
				//MC - 12/09/2024 - Cambio mensajes flash
				//flash('Precios de los artículos guardados satisfactoriamente.', 'success');
				$message = 'Precios de los artículos guardados satisfactoriamente.';
				$request->session()->flash('message', $message);
            }
            $res = (array) $res;
            foreach ($res as $clave => $valor) {
                $tipo = gettype($valor);
                if ($tipo === 'array') {
                    $res[$clave] = json_encode($valor);
                }
                /*if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "\n");
                }*/
            }
            return redirect(session()->get('ruta_origen'))->withInput($res);
        } else {
            $request->session()->put('accion', 'insertar');
            if ("$test" == "1") {                
				//MC - 12/09/2024 - Cambio mensajes flash
				//flash('Hubo un problema al realizar la carga del fichero. Inténtelo otra vez.', 'danger');
				$message = 'Hubo un problema al realizar la carga del fichero. Inténtelo otra vez.';
				$request->session()->flash('error', $message);
            } else {                
				//MC - 12/09/2024 - Cambio mensajes flash
				//flash('Hubo un problema al guardar los precios de los artículos. Inténtelo otra vez.', 'danger');
				$message = 'Hubo un problema al guardar los precios de los artículos. Inténtelo otra vez.';
				$request->session()->flash('error', $message);
            }
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }

}
