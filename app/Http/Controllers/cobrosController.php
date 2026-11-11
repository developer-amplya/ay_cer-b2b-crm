<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\cobrosRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class cobrosController extends Controller {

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
        $request->session()->put('ruta_origen', '/cobros');
        return view('layouts.cobros');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarCobros(cobrosRequest $request) {
        //Leemos los datos del formulario
        $cb_dto = $request->CB_DTO;
        $cb_ccl = $request->CB_CCL;
        $cb_fec = $request->CB_FEC;
        $cb_vto = $request->CB_VTO;
        $cb_tipo = $request->CB_TIPO;
        $cb_bao = $request->CB_BAO;
        $cb_vd = $request->CB_VD;
        $cb_est = $request->CB_EST;
        $cb_nrm = $request->CB_NRM;
        $cb_frem = $request->CB_FREM;
        $cb_ban = $request->CB_BAN;
        $cb_impo = $request->CB_IMPO;
        $cb_gas = $request->CB_GAS;
        $cb_fdv = $request->CB_FDV;
        $cb_obs = $request->CB_OBS;
        $cb_fras = json_decode($request->CB_FRAS);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('cb_dto', 'cb_bao', 'cb_impo', 'cb_nrm', 'cb_frem', 'cb_ban', 'cb_gas', 'cb_fdv', 'cb_obs');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$cb_obs" != "") {
            $obs = array(array('c0' => $cb_obs));
        }

        $datos = array('tabla' => 'cobros', 'CB_DTO' => $cb_dto, 'CB_CCL' => $cb_ccl, 'CB_FEC' => $cb_fec, 'CB_VTO' => $cb_vto, 'CB_TIPO' => $cb_tipo, 'CB_BAO' => $cb_bao, 'CB_VD' => $cb_vd, 'CB_EST' => $cb_est, 'CB_NRM' => $cb_nrm, 'CB_FREM' => $cb_frem, 'CB_BAN' => $cb_ban, 'CB_IMPO' => $cb_impo, 'CB_GAS' => $cb_gas, 'CB_FDV' => $cb_fdv, 'CB_OBS' => $obs, 'CB_FRAS' => $cb_fras);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar cobros: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de cobros ' . $res;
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
                    if (in_array($clave, array('CB_OBS'))) {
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

    public function actualizarCobros(cobrosRequest $request) {
        //Leemos los datos del formulario
        $id = $request->id;
        $cb_dto = $request->CB_DTO;
        $cb_ccl = $request->CB_CCL;
        $cb_fec = $request->CB_FEC;
        $cb_vto = $request->CB_VTO;
        $cb_tipo = $request->CB_TIPO;
        $cb_bao = $request->CB_BAO;
        $cb_vd = $request->CB_VD;
        $cb_est = $request->CB_EST;
        $cb_nrm = $request->CB_NRM;
        $cb_frem = $request->CB_FREM;
        $cb_ban = $request->CB_BAN;
        $cb_impo = $request->CB_IMPO;
        $cb_gas = $request->CB_GAS;
        $cb_fdv = $request->CB_FDV;
        $cb_obs = $request->CB_OBS;
        $cb_fras = json_decode($request->CB_FRAS);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('cb_dto', 'cb_bao', 'cb_impo', 'cb_nrm', 'cb_frem', 'cb_ban', 'cb_gas', 'cb_fdv', 'cb_obs');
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
        if ("$cb_obs" != "") {
            $obs = array(array('c0' => $cb_obs));
        }

        $datos = array('tabla' => 'cobros', 'ID' => $id, 'CB_DTO' => $cb_dto, 'CB_CCL' => $cb_ccl, 'CB_FEC' => $cb_fec, 'CB_VTO' => $cb_vto, 'CB_TIPO' => $cb_tipo, 'CB_BAO' => $cb_bao, 'CB_VD' => $cb_vd, 'CB_EST' => $cb_est, 'CB_NRM' => $cb_nrm, 'CB_FREM' => $cb_frem, 'CB_BAN' => $cb_ban, 'CB_IMPO' => $cb_impo, 'CB_GAS' => $cb_gas, 'CB_FDV' => $cb_fdv, 'CB_OBS' => $obs, 'CB_FRAS' => $cb_fras);
        $datos = json_encode($datos);
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización cobros: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de cobros ' . $res;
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
                    if (in_array($clave, array('CB_OBS'))) {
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
			//flash('Hubo un problema al guardar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al guardar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'))->withInput();
        }

        //return redirect(session()->get('ruta_origen'))->withInput();
    }

    public function borrarCobros(Request $request, $id) {

        $nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar cobro: " . $id . "\n");
        }

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'cobros', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar cobro: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de cobro ' . $res;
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
