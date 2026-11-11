<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\bancosRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class bancosController extends Controller {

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
        $request->session()->put('ruta_origen', '/bancos');
        return view('layouts.bancos');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarBancos(bancosRequest $request) {
        //Leemos los datos del formulario
        $ba_deno = $request->BA_DENO;
        $ba_dom = $request->BA_DOM;
        $ba_cdp = $request->BA_CDP;
        $ba_pob = $request->BA_POB;
        $ba_prov = $request->BA_PROV;
        $ba_tel = $request->BA_TEL;
        $ba_fax = $request->BA_FAX;
        $ba_ema = $request->BA_EMA;
        $ba_iban = $request->BA_IBAN;
        $ba_swi = $request->BA_SWI;
        $ba_ries = $request->BA_RIES;
        $ba_tipo = $request->BA_TIPO;
        $ba_obs = $request->BA_OBS;
        $ba_con = json_decode($request->BA_CON);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('ba_deno', 'ba_dom', 'ba_cdp', 'ba_pob', 'ba_prov', 'ba_pob', 'ba_tel', 'ba_fax', 'ba_ema', 'ba_iban', 'ba_swi', 'ba_ries');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$ba_obs" != "") {
            $obs = array(array('c0' => $ba_obs));
        }

        $datos = array('tabla' => 'bancos', 'BA_DENO' => $ba_deno, 'BA_DOM' => $ba_dom, 'BA_CDP' => $ba_cdp, 'BA_POB' => $ba_pob, 'BA_PROV' => $ba_prov, 'BA_TEL' => $ba_tel, 'BA_FAX' => $ba_fax, 'BA_EMA' => $ba_ema, 'BA_IBAN' => $ba_iban, 'BA_SWI' => $ba_swi, 'BA_RIES' => $ba_ries, 'BA_TIPO' => $ba_tipo, 'BA_OBS' => $obs, 'BA_CON' => $ba_con);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar bancos: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de bancos ' . $res;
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
					if (in_array($clave, array('BA_OBS'))) {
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
    }

    public function actualizarBancos(bancosRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $ba_deno = $request->BA_DENO;
        $ba_dom = $request->BA_DOM;
        $ba_cdp = $request->BA_CDP;
        $ba_pob = $request->BA_POB;
        $ba_prov = $request->BA_PROV;
        $ba_tel = $request->BA_TEL;
        $ba_fax = $request->BA_FAX;
        $ba_ema = $request->BA_EMA;
        $ba_iban = $request->BA_IBAN;
        $ba_swi = $request->BA_SWI;
        $ba_ries = $request->BA_RIES;
        $ba_tipo = $request->BA_TIPO;
        $ba_obs = $request->BA_OBS;
        $ba_con = json_decode($request->BA_CON);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('ba_deno', 'ba_dom', 'ba_cdp', 'ba_pob', 'ba_prov', 'ba_pob', 'ba_tel', 'ba_fax', 'ba_ema', 'ba_iban', 'ba_swi', 'ba_ries');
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
        if ("$ba_obs" != "") {
            $obs = array(array('c0' => $ba_obs));
        }

        $datos = array('tabla' => 'bancos', 'ID' => $id, 'BA_DENO' => $ba_deno, 'BA_DOM' => $ba_dom, 'BA_CDP' => $ba_cdp, 'BA_POB' => $ba_pob, 'BA_PROV' => $ba_prov, 'BA_TEL' => $ba_tel, 'BA_FAX' => $ba_fax, 'BA_EMA' => $ba_ema, 'BA_IBAN' => $ba_iban, 'BA_SWI' => $ba_swi, 'BA_RIES' => $ba_ries, 'BA_TIPO' => $ba_tipo, 'BA_OBS' => $obs, 'BA_CON' => $ba_con);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización bancos: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de bancos ' . $res;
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
                    if (in_array($clave, array('BA_OBS'))) {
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
    }

    public function borrarBancos(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar banco: " . $id . "\n");
        }*/

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'bancos', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar banco: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de banco ' . $res;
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
    
    public function fkBancos(Request $request){
        $request->session()->put('ruta_origen', '/clave_ajena/bancos');
        return view('layouts.fk_bancos');
    }

}
