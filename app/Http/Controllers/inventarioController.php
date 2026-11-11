<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\inventarioRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class inventarioController extends Controller {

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
        $request->session()->put('ruta_origen', '/inventario');
        return view('layouts.inventario');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarInventario(inventarioRequest $request) {
        //Leemos los datos del formulario
        $in_alm = $request->IN_ALM;
        $in_fec = $request->IN_FEC;
        $in_des = $request->IN_DES;
        $in_usu = $request->IN_USU;
        $in_lna = json_decode($request->IN_LNA);
        $in_obs = $request->IN_OBS;

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('in_des');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        $obs = array();
        if ("$in_obs" != "") {
            $obs = array(array('c0' => $in_obs));
        }

        $datos = array('tabla' => 'inventario', 'IN_FEC' => $in_fec, 'IN_ALM' => $in_alm, 'IN_DES' => $in_des, 'IN_USU' => $in_usu, 'IN_LNA' => $in_lna,  'IN_OBS' => $obs);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar inventario: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de inventario ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        //En caso de realizar la operación correctamente devuelve el registro en un object
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $request->session()->put('accion', 'actualizar');
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Registro guardado satisfactoriamente.', 'success');
			$message = 'Registro guardado satisfactoriamente.';
			$request->session()->flash('message', $message);
            $res = (array) $res;
            foreach ($res as $clave => $valor) {
                $tipo = gettype($valor);
                if ($tipo === 'array') {
                    if (in_array($clave, array('IN_OBS'))) {
                            $obs = '';
                            foreach ($valor as $elem){
                                    $obs.=' '.$elem;
                            }
                            $res[$clave] = $obs;
                    } else {
                            $res[$clave] = json_encode($valor);
                    }
                }
                /*if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "\n");
                }*/
            }
            return redirect(session()->get('ruta_origen'))->withInput($res);
        } else {
            $request->session()->put('accion', 'insertar');
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al guardar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al guardar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'))->withInput();
        }

        //return redirect(session()->get('ruta_origen'))->withInput();
    }

    public function actualizarInventario(inventarioRequest $request) {
        //No vamos a permitir modificar un inventario                
		//MC - 12/09/2024 - Cambio mensajes flash
		//flash('No es posible realizar una modificación de inventario.', 'danger');
		$message = 'No es posible realizar una modificación de inventario.';
		$request->session()->flash('error', $message);
        $request->session()->put('accion', 'insertar');
        return redirect(session()->get('ruta_origen'));
    }

    public function borrarInventario(Request $request, $id) {
        //No vamos a permitir eliminar un inventario        
		//MC - 12/09/2024 - Cambio mensajes flash
		//flash('No es posible eliminar un inventario.', 'danger');
		$message = 'No es posible eliminar un inventario.';
		$request->session()->flash('error', $message);
        $request->session()->put('accion', 'insertar');
        return redirect(session()->get('ruta_origen'));
    }

}
