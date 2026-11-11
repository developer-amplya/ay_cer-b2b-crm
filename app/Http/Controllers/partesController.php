<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\partesRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class partesController extends Controller {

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
        $request->session()->put('ruta_origen', '/partes');
        return view('layouts.partes');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarPartes(partesRequest $request) {

        //Leemos los datos del formulario
        $pt_ccl = $request->PT_CCL;
        $pt_tnr = $request->PT_TNR;
        $pt_tna = $request->PT_TNA;
        $pt_per = $request->PT_PER;
        $pt_alm = $request->PT_ALM;
        $pt_est = $request->PT_EST;
        $pt_fec = $request->PT_FEC;
        $pt_hav = $request->PT_HAV;
        $pt_dsi = $request->PT_DSI;
        $pt_maq = json_decode($request->PT_MAQ);
        $pt_lna = json_decode($request->PT_LNA);
        $pt_lsfi = json_decode($request->PT_LSFI);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pt_per', 'pt_fec', 'pt_hav', 'pt_dsi', 'pt_maq', 'pt_lna', 'pt_lsfi');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $dsi = array();
        if ("$pt_dsi" != "") {
            $dsi = array(array('c0' => $pt_dsi));
        }

        $datos = array('tabla' => 'partes', 'PT_CCL' => $pt_ccl, 'PT_TNR' => $pt_tnr, 'PT_TNA' => $pt_tna, 'PT_PER' => $pt_per, 'PT_ALM' => $pt_alm, 'PT_EST' => $pt_est, 'PT_FEC' => $pt_fec, 'PT_HAV' => $pt_hav, 'PT_DSI' => $dsi, 'PT_MAQ' => $pt_maq, 'PT_LNA' => $pt_lna, 'PT_LSFI' => $pt_lsfi);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar partes: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de partes ' . $res;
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
                    if (in_array($clave, array('PT_DSI'))) {
                        $obs = '';
                        foreach ($valor as $elem) {
                            $obs .= ' ' . $elem;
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
    }

    public function actualizarPartes(partesRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $pt_ccl = $request->PT_CCL;
        $pt_tnr = $request->PT_TNR;
        $pt_tna = $request->PT_TNA;
        $pt_per = $request->PT_PER;
        $pt_alm = $request->PT_ALM;
        $pt_est = $request->PT_EST;
        $pt_fec = $request->PT_FEC;
        $pt_hav = $request->PT_HAV;
        $pt_dsi = $request->PT_DSI;
        $pt_maq = json_decode($request->PT_MAQ);
        $pt_lna = json_decode($request->PT_LNA);
        $pt_lsfi = json_decode($request->PT_LSFI);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pt_per', 'pt_fec', 'pt_hav', 'pt_dsi', 'pt_maq', 'pt_lna', 'pt_lsfi');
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
        $dsi = array();
        if ("$pt_dsi" != "") {
            $dsi = array(array('c0' => $pt_dsi));
        }

        $datos = array('tabla' => 'partes', 'ID' => $id, 'PT_CCL' => $pt_ccl, 'PT_TNR' => $pt_tnr, 'PT_TNA' => $pt_tna, 'PT_PER' => $pt_per, 'PT_ALM' => $pt_alm, 'PT_EST' => $pt_est, 'PT_FEC' => $pt_fec, 'PT_HAV' => $pt_hav, 'PT_DSI' => $dsi, 'PT_MAQ' => $pt_maq, 'PT_LNA' => $pt_lna, 'PT_LSFI' => $pt_lsfi);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualizar partes: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de partes ' . $res;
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
                    if (in_array($clave, array('PT_DSI'))) {
                        $obs = '';
                        foreach ($valor as $elem) {
                            $obs .= ' ' . $elem;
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
    }

    public function borrarPartes(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar partes: " . $id . "\n");
        }*/

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'partes', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar partes: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de partes ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        if ($res == 'ok') {
            $request->session()->put('accion', 'insertar');
            //MC - 12/09/2024 - Cambio mensajes flash
            //flash('Registro eliminado satisfactoriamente.', 'success');
			$message = 'Registro eliminado satisfactoriamente.';
			$request->session()->flash('message', $message);
        } else {
            $request->session()->put('accion', 'actualizar');
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al eliminar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al eliminar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
        }
        return redirect(session()->get('ruta_origen'));
    }

}
