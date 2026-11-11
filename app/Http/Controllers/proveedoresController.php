<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\proveedoresRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class proveedoresController extends Controller {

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
        $request->session()->put('ruta_origen', '/proveedores');
        return view('layouts.proveedores');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarProveedores(proveedoresRequest $request) {
        //Leemos los datos del formulario
        $pr_deno = $request->PR_DENO;
        $pr_nom = $request->PR_NOM;
        $pr_cif = $request->PR_CIF;
        $pr_dom = $request->PR_DOM;
        $pr_cdp = $request->PR_CDP;
        $pr_pob = $request->PR_POB;
        $pr_prov = $request->PR_PROV;
        $pr_cdpa = $request->PR_CDPA;
        $pr_tel = $request->PR_TEL;
        $pr_fax = $request->PR_FAX;
        $pr_tipo = $request->PR_TIPO;
        $pr_acti = $request->PR_ACTI;
        $pr_web = $request->PR_WEB;
        $pr_ema = $request->PR_EMA;
        $pr_ccf = $request->PR_CCF;
        $pr_cce = $request->PR_CCE;
        $pr_blq = $request->PR_BLQ;
        $pr_tiv = $request->PR_TIV;
        $pr_trs = $request->PR_TRS;
        $pr_den = $request->PR_DEN;
        $pr_iban = $request->PR_IBAN;
        $pr_swi = $request->PR_SWI;
        $pr_dtg = $request->PR_DTG;
        $pr_dpp = $request->PR_DPP;
        $pr_fpg = $request->PR_FPG;
        $pr_obs = $request->PR_OBS;
        $pr_car = json_decode($request->PR_CAR);
        $pr_ldoc = json_decode($request->PR_LDOC);
        
        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pr_deno', 'pr_nom', 'pr_cif', 'pr_dom', 'pr_cdp', 'pr_pob', 'pr_prov', 'pr_cdpa', 'pr_tel', 'pr_fax', 'pr_tipo', 'pr_acti', 'pr_web', 'pr_ema', 'pr_ccf', 'pr_cce', 'pr_blq', 'pr_tiv', 'pr_trs', 'pr_den', 'pr_iban', 'pr_swi', 'pr_dtg', 'pr_dpp', 'pr_obs', 'pr_ldoc');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$pr_obs" != "") {
            $obs = array(array('c0' => $pr_obs));
        }

        $datos = array('tabla' => 'proveedores', 'PR_DENO' => $pr_deno, 'PR_NOM' => $pr_nom, 'PR_CIF' => $pr_cif, 'PR_DOM' => $pr_dom, 'PR_CDP' => $pr_cdp, 'PR_POB' => $pr_pob, 'PR_PROV' => $pr_prov, 'PR_CDPA' => $pr_cdpa, 'PR_TEL' => $pr_tel, 'PR_FAX' => $pr_fax, 'PR_TIPO' => $pr_tipo, 'PR_ACTI' => $pr_acti, 'PR_WEB' => $pr_web, 'PR_EMA' => $pr_ema, 'PR_CCF' => $pr_ccf, 'PR_CCE' => $pr_cce, 'PR_BLQ' => $pr_blq, 'PR_TIV' => $pr_tiv, 'PR_TRS'=> $pr_trs, 'PR_DEN'=> $pr_den, 'PR_IBAN' => $pr_iban, 'PR_SWI' => $pr_swi, 'PR_DTG' => $pr_dtg, 'PR_DPP' => $pr_dpp, 'PR_FPG' => $pr_fpg, 'PR_OBS' => $obs, 'PR_CAR' => $pr_car, 'PR_LDOC' => $pr_ldoc);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar proveedores: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de proveedores ' . $res;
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
                    if (in_array($clave, array('PR_OBS'))) {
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

    public function actualizarProveedores(proveedoresRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $pr_deno = $request->PR_DENO;
        $pr_nom = $request->PR_NOM;
        $pr_cif = $request->PR_CIF;
        $pr_dom = $request->PR_DOM;
        $pr_cdp = $request->PR_CDP;
        $pr_pob = $request->PR_POB;
        $pr_prov = $request->PR_PROV;
        $pr_cdpa = $request->PR_CDPA;
        $pr_tel = $request->PR_TEL;
        $pr_fax = $request->PR_FAX;
        $pr_tipo = $request->PR_TIPO;
        $pr_acti = $request->PR_ACTI;
        $pr_web = $request->PR_WEB;
        $pr_ema = $request->PR_EMA;
        $pr_ccf = $request->PR_CCF;
        $pr_cce = $request->PR_CCE;
        $pr_blq = $request->PR_BLQ;
        $pr_tiv = $request->PR_TIV;
        $pr_trs = $request->PR_TRS;
        $pr_den = $request->PR_DEN;
        $pr_iban = $request->PR_IBAN;
        $pr_swi = $request->PR_SWI;
        $pr_dtg = $request->PR_DTG;
        $pr_dpp = $request->PR_DPP;
        $pr_fpg = $request->PR_FPG;
        $pr_obs = $request->PR_OBS;
        $pr_car = json_decode($request->PR_CAR);
        $pr_ldoc = json_decode($request->PR_LDOC);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pr_deno', 'pr_nom', 'pr_cif', 'pr_dom', 'pr_cdp', 'pr_pob', 'pr_prov', 'pr_cdpa', 'pr_tel', 'pr_fax', 'pr_tipo', 'pr_acti', 'pr_web', 'pr_ema', 'pr_ccf', 'pr_cce', 'pr_blq', 'pr_tiv', 'pr_trs', 'pr_den', 'pr_iban', 'pr_swi', 'pr_dtg', 'pr_dpp', 'pr_obs', 'pr_ldoc');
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
        if ("$pr_obs" != "") {
            $obs = array(array('c0' => $pr_obs));
        }

        $datos = array('tabla' => 'proveedores', 'ID' => $id, 'PR_DENO' => $pr_deno, 'PR_NOM' => $pr_nom, 'PR_CIF' => $pr_cif, 'PR_DOM' => $pr_dom, 'PR_CDP' => $pr_cdp, 'PR_POB' => $pr_pob, 'PR_PROV' => $pr_prov, 'PR_CDPA' => $pr_cdpa, 'PR_TEL' => $pr_tel, 'PR_FAX' => $pr_fax, 'PR_TIPO' => $pr_tipo, 'PR_ACTI' => $pr_acti, 'PR_WEB' => $pr_web, 'PR_EMA' => $pr_ema, 'PR_CCF' => $pr_ccf, 'PR_CCE' => $pr_cce, 'PR_BLQ' => $pr_blq, 'PR_TIV' => $pr_tiv, 'PR_TRS'=> $pr_trs, 'PR_DEN'=> $pr_den, 'PR_IBAN' => $pr_iban, 'PR_SWI' => $pr_swi, 'PR_DTG' => $pr_dtg, 'PR_DPP' => $pr_dpp, 'PR_FPG' => $pr_fpg, 'PR_OBS' => $obs, 'PR_CAR' => $pr_car, 'PR_LDOC' => $pr_ldoc);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización proveedores: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de proveedores ' . $res;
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
                    if (in_array($clave, array('PR_OBS'))) {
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

    public function borrarProveedores(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar proveedor: " . $id . "\n");
        }*/

        if ("$id" == "") {
          	//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'proveedores', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar proveedor: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de proveedor ' . $res;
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
    public function fkProveedores(Request $request){
        $request->session()->put('ruta_origen', '/clave_ajena/proveedores');
        return view('layouts.fk_proveedores');
    }

}