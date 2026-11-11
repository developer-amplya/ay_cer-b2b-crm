<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\vendedoresRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class vendedoresController extends Controller {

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
        $request->session()->put('ruta_origen', '/vendedores');
        return view('layouts.vendedores');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarVendedores(vendedoresRequest $request) {
        //Leemos los datos del formulario
        $vd_deno = $request->VD_DENO;
        $vd_cdp = $request->VD_CDP;
        $vd_pob = $request->VD_POB;
        $vd_tel = $request->VD_TEL;
        $vd_ema = $request->VD_EMA;
        $vd_obs = $request->VD_OBS;
        $vd_dom = $request->VD_DOM;
        $vd_prov = $request->VD_PROV;
        $vd_fax = $request->VD_FAX;
        $vd_cif = $request->VD_CIF;
        $vd_alm = $request->VD_ALM;
        $vd_ded = $request->VD_DED;

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('vd_deno', 'vd_cdp', 'vd_pob', 'vd_tel', 'vd_ema', 'vd_obs', 'vd_dom', 'vd_prov', 'vd_fax', 'vd_cif', 'vd_alm', 'vd_ded');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$vd_obs" != "") {
            $obs = array(array('c0' => $vd_obs));
        }

        $datos = array('tabla' => 'vendedores', 'VD_DENO' => $vd_deno, 'VD_CDP' => $vd_cdp, 'VD_POB' => $vd_pob, 'VD_TEL' => $vd_tel,
            'VD_EMA' => $vd_ema, 'VD_OBS' => $obs, 'VD_DOM' => $vd_dom, 'VD_PROV' => $vd_prov, 'VD_FAX' => $vd_fax, 'VD_CIF' => $vd_cif,
            'VD_ALM' => $vd_alm, 'VD_DED' => $vd_ded);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar vendedores: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de vendedores ' . $res;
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
                    if (in_array($clave, array('VD_OBS'))) {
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

    public function actualizarVendedores(vendedoresRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $vd_deno = $request->VD_DENO;
        $vd_cdp = $request->VD_CDP;
        $vd_pob = $request->VD_POB;
        $vd_tel = $request->VD_TEL;
        $vd_ema = $request->VD_EMA;
        $vd_obs = $request->VD_OBS;
        $vd_dom = $request->VD_DOM;
        $vd_prov = $request->VD_PROV;
        $vd_fax = $request->VD_FAX;
        $vd_cif = $request->VD_CIF;
        $vd_alm = $request->VD_ALM;
        $vd_ded = $request->VD_DED;

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar la modificación.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar la modificación.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('vd_deno', 'vd_cdp', 'vd_pob', 'vd_tel', 'vd_ema', 'vd_obs', 'vd_dom', 'vd_prov', 'vd_fax', 'vd_cif', 'vd_alm', 'vd_ded');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$vd_obs" != "") {
            $obs = array(array('c0' => $vd_obs));
        }

        $datos = array('tabla' => 'vendedores', 'ID' => $id, 'VD_DENO' => $vd_deno, 'VD_CDP' => $vd_cdp, 'VD_POB' => $vd_pob, 'VD_TEL' => $vd_tel,
            'VD_EMA' => $vd_ema, 'VD_OBS' => $obs, 'VD_DOM' => $vd_dom, 'VD_PROV' => $vd_prov, 'VD_FAX' => $vd_fax, 'VD_CIF' => $vd_cif,
            'VD_ALM' => $vd_alm, 'VD_DED' => $vd_ded);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualizar vendedores: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de vendedores ' . $res;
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
                    if (in_array($clave, array('VD_OBS'))) {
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

    public function borrarVendedores(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar vendedor: " . $id . "\n");
        }*/

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'vendedores', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar vendedor: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de vendedor ' . $res;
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
    
    public function fkVendedores(Request $request){
        //REVISAR
        //Si quitamos esta línea, vuelve a alb-venta correctamente pero rellena id,VD_DENO incorrectamente
        //id (código alb-venta, mal) - VD_DENO (bien, pero no es correcto)
        $request->session()->put('ruta_origen', '/clave_ajena/vendedores');
        return view('layouts.fk_vendedores');
    }

}
