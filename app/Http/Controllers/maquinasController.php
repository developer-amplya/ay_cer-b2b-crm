<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\maquinasRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class maquinasController extends Controller {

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
        $request->session()->put('ruta_origen', '/maquinas');
        return view('layouts.maquinas');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarMaquinas(maquinasRequest $request) {
        //Leemos los datos del formulario
        $id = $request->id;
        $mq_cda = $request->MQ_CDA;
        $mq_vdo = $request->MQ_VDO;
        $mq_des = $request->MQ_DES;
        $mq_gar = $request->MQ_GAR;
        $mq_ref = $request->MQ_REF;
        $mq_es = $request->MQ_ES;
        $mq_obs = $request->MQ_OBS;
        $mq_cdp = $request->MQ_CDP;
        $mq_fco = $request->MQ_FCO;
        $mq_alc = $request->MQ_ALC;
        $mq_pcos = $request->MQ_PCOS;
        $mq_ccl = $request->MQ_CCL;
        $mq_fv = $request->MQ_FV;
        $mq_alv = $request->MQ_ALV;
        $mq_pven = $request->MQ_PVEN;
        
        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('mq_des', 'mq_gar', 'mq_ref', 'mq_obs', 'mq_fco', 'mq_alc', 'mq_pcos', 'mq_ccl', 'mq_fv','mq_alv','mq_pven');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$mq_obs" != "") {
            $obs = array(array('c0' => $mq_obs));
        }

        $datos = array('tabla' => 'maquinas', 'ID' => $id, 'MQ_CDA' => $mq_cda, 'MQ_VDO' => $mq_vdo, 'MQ_DES' => $mq_des, 'MQ_GAR' => $mq_gar, 'MQ_REF' => $mq_ref, 'MQ_ES' => $mq_es, 'MQ_OBS' => $obs, 'MQ_CDP' => $mq_cdp, 'MQ_FCO' => $mq_fco, 'MQ_ALC' => $mq_alc, 'MQ_PCOS' => $mq_pcos, 'MQ_CCL' => $mq_ccl, 'MQ_FV' => $mq_fv, 'MQ_ALV' => $mq_alv, 'MQ_PVEN' => $mq_pven);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar maquinas: " . $datos . "\n");
        }*/
		
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        $mensaje = 'Resultado de la creación de maquinas ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }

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
					if (in_array($clave, array('MQ_OBS'))) {
						$obs = '';
						foreach ($valor as $elem){
							$obs.=' '.$elem;
						}
						$res[$clave] = $obs;
					} else {
						$res[$clave] = json_encode($valor);
					}
                }
                if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "\n");
                }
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

    public function actualizarMaquinas(maquinasRequest $request) {
         //Leemos los datos del formulario
        $id = $request->id;
        $mq_cda = $request->MQ_CDA;
        $mq_vdo = $request->MQ_VDO;
        $mq_des = $request->MQ_DES;
        $mq_gar = $request->MQ_GAR;
        $mq_ref = $request->MQ_REF;
        $mq_es = $request->MQ_ES;
        $mq_obs = $request->MQ_OBS;
        $mq_cdp = $request->MQ_CDP;
        $mq_fco = $request->MQ_FCO;
        $mq_alc = $request->MQ_ALC;
        $mq_pcos = $request->MQ_PCOS;
        $mq_ccl = $request->MQ_CCL;
        $mq_fv = $request->MQ_FV;
        $mq_alv = $request->MQ_ALV;
        $mq_pven = $request->MQ_PVEN;

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('mq_des', 'mq_gar', 'mq_ref', 'mq_obs', 'mq_fco', 'mq_alc', 'mq_pcos', 'mq_ccl', 'mq_fv','mq_alv','mq_pven');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar la modificación.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar la modificación.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$mq_obs" != "") {
            $obs = array(array('c0' => $mq_obs));
        }

        $datos = array('tabla' => 'maquinas', 'ID' => $id, 'MQ_CDA' => $mq_cda, 'MQ_VDO' => $mq_vdo, 'MQ_DES' => $mq_des, 'MQ_GAR' => $mq_gar, 'MQ_REF' => $mq_ref, 'MQ_ES' => $mq_es, 'MQ_OBS' => $obs, 'MQ_CDP' => $mq_cdp, 'MQ_FCO' => $mq_fco, 'MQ_ALC' => $mq_alc, 'MQ_PCOS' => $mq_pcos, 'MQ_CCL' => $mq_ccl, 'MQ_FV' => $mq_fv, 'MQ_ALV' => $mq_alv, 'MQ_PVEN' => $mq_pven);
        $datos = json_encode($datos);
		
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización maquinas: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de maquinas ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/


        //En caso de realizar la operación correctamente devuelve el registro en un object
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $request->session()->put('accion', 'actualizar');
			//MC - 12/09/2024 - Cambio mensajes flash
            //flash('Registro actualizado satisfactoriamente.', 'success');
			$message = 'Registro actualizado satisfactoriamente.';
            $request->session()->flash('message', $message);
            $res = (array) $res;
            foreach ($res as $clave => $valor) {
                $tipo = gettype($valor);
                if ($tipo === 'array') {
                    if (in_array($clave, array('MQ_OBS'))) {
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
            $request->session()->put('accion', 'actualizar');
            //MC - 12/09/2024 - Cambio mensajes flash
            //flash('Hubo un problema al actualizar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al actualizar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'))->withInput();
        }

        //return redirect(session()->get('ruta_origen'))->withInput();
    }

    public function borrarMaquinas(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar maquinas: " . $id . "\n");
        }*/

        if ("$id" == "") {
          	//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'maquinas', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar maquinas: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de maquinas ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        if ($res == 'ok') {
             //MC - 12/09/2024 - Cambio mensajes flash
            //flash('Registro eliminado satisfactoriamente.', 'success');
			$message = 'Registro eliminado satisfactoriamente.';
			$request->session()->flash('message', $message);
            $request->session()->put('accion', 'insertar');
        } else {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al eliminar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al eliminar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            $request->session()->put('accion', 'actualizar');
        }
        return redirect(session()->get('ruta_origen'));
    }

}
