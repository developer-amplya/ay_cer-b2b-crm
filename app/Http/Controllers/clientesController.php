<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\clientesRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase
//use App\Http\Controllers\ajaxController; //Es para llamar a la función del controlador
//use Illuminate\Support\Facades\Route;
use Storage;

class clientesController extends Controller {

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

        $request->session()->put('ruta_origen', '/clientes');
        /* 			
          if(session()->has('datos_formulario')){
          $datos = session()->pull('datos_formulario');
          //Dejamos en sesión para el siguiente request los valores del formulario
          foreach ($datos as $campo=>$valor){
          $nom_campo = '_old_input.'.$campo;
          session()->flash($nom_campo, $valor);
          }
          }
         */
        return view('layouts.clientes');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarClientes(clientesRequest $request) {

        //Leemos los datos del formulario
        $cl_deno = $request->CL_DENO;
        $cl_nom = $request->CL_NOM;
        $cl_cif = $request->CL_CIF;
        $cl_dom = $request->CL_DOM;
        $cl_cdp = $request->CL_CDP;
        $cl_pob = $request->CL_POB;
        $cl_prov = $request->CL_PROV;
        $cl_cdpa = $request->CL_CDPA;
        $cl_tel = $request->CL_TEL;
        $cl_fax = $request->CL_FAX;
        $cl_tipo = $request->CL_TIPO;
        $cl_web = $request->CL_WEB;
        $cl_ema = $request->CL_EMA;
        $cl_sac = $request->CL_SAC;
        $cl_ssa = $request->CL_SSA;
        $cl_zona = $request->CL_ZONA;
        $cl_obs = $request->CL_OBS;
        $cl_car = json_decode($request->CL_CAR);
        $cl_del = json_decode($request->CL_DEL);
        $cl_ldoc = json_decode($request->CL_LDOC);
        $cl_ccf = $request->CL_CCF;
        $cl_cce = $request->CL_CCE;
        $cl_tari = $request->CL_TARI;
        $cl_fpag = $request->CL_FPAG;
        $cl_dto = $request->CL_DTO;
        $cl_dtpp = $request->CL_DTPP;
        $cl_blq = $request->CL_BLQ;
        $cl_tpiva = $request->CL_TPIVA;
        $cl_iban = $request->CL_IBAN;
        $cl_ven = $request->CL_VEN;
        $cl_trs = $request->CL_TRS;
        $cl_lmc = $request->CL_LMC;
        $cl_pves = json_decode($request->CL_PVES);
        $cl_dtf = json_decode($request->CL_DTF);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('cl_deno', 'cl_nom', 'cl_cif', 'cl_dom', 'cl_cdp', 'cl_pob', 'cl_prov', 'cl_cdpa', 'cl_tel', 'cl_fax', 'cl_tipo', 'cl_web', 'cl_ema', 'cl_sac', 'cl_ssa', 'cl_obs', 'cl_ccf', 'cl_cce', 'cl_tari', 'cl_dto', 'cl_dtpp', 'cl_blq', 'cl_iban', 'cl_tpiva', 'cl_trs', 'cl_lmc', 'cl_ldoc');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$cl_obs" != "") {
            $obs = array(array('c0' => $cl_obs));
        }

        $datos = array('tabla' => 'clientes', 'CL_DENO' => $cl_deno, 'CL_NOM' => $cl_nom, 'CL_CIF' => $cl_cif, 'CL_DOM' => $cl_dom, 'CL_CDP' => $cl_cdp, 'CL_POB' => $cl_pob, 'CL_PROV' => $cl_prov, 'CL_CDPA' => $cl_cdpa, 'CL_TEL' => $cl_tel, 'CL_FAX' => $cl_fax, 'CL_TIPO' => $cl_tipo, 'CL_WEB' => $cl_web, 'CL_EMA' => $cl_ema, 'CL_SAC' => $cl_sac, 'CL_SSA' => $cl_ssa, 'CL_ZONA' => $cl_zona, 'CL_OBS' => $obs, 'CL_CAR' => $cl_car, 'CL_DEL' => $cl_del, 'CL_CCF' => $cl_ccf, 'CL_CCE' => $cl_cce, 'CL_TARI' => $cl_tari, 'CL_FPAG' => $cl_fpag, 'CL_DTO' => $cl_dto, 'CL_DTPP' => $cl_dtpp, 'CL_BLQ' => $cl_blq, 'CL_TPIVA' => $cl_tpiva, 'CL_IBAN' => $cl_iban, 'CL_VEN' => $cl_ven, 'CL_TRS' => $cl_trs, 'CL_LMC' => $cl_lmc, 'CL_PVES' => $cl_pves, 'CL_DTF' => $cl_dtf, 'CL_LDOC' => $cl_ldoc);
        //$datos = json_encode($datos, JSON_UNESCAPED_SLASHES);
        $datos = json_encode($datos);

        /* $nombre_archivo = config('app.log_app');
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar clientes: " . $datos . "\n");
          } */
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /* $mensaje = 'Resultado de la creación de clientes ' . $res;
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
          } */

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
                    if (in_array($clave, array('CL_OBS'))) {
                        $obs = '';
                        foreach ($valor as $elem) {
                            $obs .= ' ' . $elem;
                        }
                        $res[$clave] = $obs;
                    } else {
                        $res[$clave] = json_encode($valor);
                    }
                }
                /* if ($archivo = fopen($nombre_archivo, "a+")) {
                  fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "\n");
                  } */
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

    public function actualizarClientes(clientesRequest $request) {
        //Leemos los datos del formulario
        $id = $request->id;
        $cl_deno = $request->CL_DENO;
        $cl_nom = $request->CL_NOM;
        $cl_cif = $request->CL_CIF;
        $cl_dom = $request->CL_DOM;
        $cl_cdp = $request->CL_CDP;
        $cl_pob = $request->CL_POB;
        $cl_prov = $request->CL_PROV;
        $cl_cdpa = $request->CL_CDPA;
        $cl_tel = $request->CL_TEL;
        $cl_fax = $request->CL_FAX;
        $cl_tipo = $request->CL_TIPO;
        $cl_web = $request->CL_WEB;
        $cl_ema = $request->CL_EMA;
        $cl_sac = $request->CL_SAC;
        $cl_ssa = $request->CL_SSA;
        $cl_zona = $request->CL_ZONA;
        $cl_obs = $request->CL_OBS;
        $cl_car = json_decode($request->CL_CAR);
        $cl_del = json_decode($request->CL_DEL);
        $cl_ldoc = json_decode($request->CL_LDOC);
        $cl_ccf = $request->CL_CCF;
        $cl_cce = $request->CL_CCE;
        $cl_tari = $request->CL_TARI;
        $cl_fpag = $request->CL_FPAG;
        $cl_dto = $request->CL_DTO;
        $cl_dtpp = $request->CL_DTPP;
        $cl_blq = $request->CL_BLQ;
        $cl_tpiva = $request->CL_TPIVA;
        $cl_iban = $request->CL_IBAN;
        $cl_ven = $request->CL_VEN;
        $cl_trs = $request->CL_TRS;
        $cl_lmc = $request->CL_LMC;
        $cl_pves = json_decode($request->CL_PVES);
        $cl_dtf = json_decode($request->CL_DTF);


        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar la modificación.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar la modificación.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('cl_deno', 'cl_nom', 'cl_cif', 'cl_dom', 'cl_cdp', 'cl_pob', 'cl_prov', 'cl_cdpa', 'cl_tel', 'cl_fax', 'cl_tipo', 'cl_web', 'cl_ema', 'cl_sac', 'cl_ssa', 'cl_obs', 'cl_ccf', 'cl_cce', 'cl_tari', 'cl_dto', 'cl_dtpp', 'cl_blq', 'cl_iban', 'cl_tpiva', 'cl_trs', 'cl_lmc', 'cl_ldoc');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$cl_obs" != "") {
            $obs = array(array('c0' => $cl_obs));
        }

        $datos = array('tabla' => 'clientes', 'ID' => $id, 'CL_DENO' => $cl_deno, 'CL_NOM' => $cl_nom, 'CL_CIF' => $cl_cif, 'CL_DOM' => $cl_dom, 'CL_CDP' => $cl_cdp, 'CL_POB' => $cl_pob, 'CL_PROV' => $cl_prov, 'CL_CDPA' => $cl_cdpa, 'CL_TEL' => $cl_tel, 'CL_FAX' => $cl_fax, 'CL_TIPO' => $cl_tipo, 'CL_WEB' => $cl_web, 'CL_EMA' => $cl_ema, 'CL_SAC' => $cl_sac, 'CL_SSA' => $cl_ssa, 'CL_ZONA' => $cl_zona, 'CL_OBS' => $obs, 'CL_CAR' => $cl_car, 'CL_DEL' => $cl_del, 'CL_CCF' => $cl_ccf, 'CL_CCE' => $cl_cce, 'CL_TARI' => $cl_tari, 'CL_FPAG' => $cl_fpag, 'CL_DTO' => $cl_dto, 'CL_DTPP' => $cl_dtpp, 'CL_BLQ' => $cl_blq, 'CL_TPIVA' => $cl_tpiva, 'CL_IBAN' => $cl_iban, 'CL_VEN' => $cl_ven, 'CL_TRS' => $cl_trs, 'CL_LMC' => $cl_lmc, 'CL_PVES' => $cl_pves, 'CL_DTF' => $cl_dtf, 'CL_LDOC' => $cl_ldoc);
        //$datos = json_encode($datos, JSON_UNESCAPED_UNICODE);
        $datos = json_encode($datos);
        /* $nombre_archivo = config('app.log_app');
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualizar clientes: " . $datos . "\n");
          } */

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /* $mensaje = 'Resultado de la actualización de clientes ' . $res;
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
          } */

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
                    if (in_array($clave, array('CL_OBS'))) {
                        $obs = '';
                        foreach ($valor as $elem) {
                            $obs .= ' ' . $elem;
                        }
                        $res[$clave] = $obs;
                    } else {
                        $res[$clave] = json_encode($valor);
                    }
                }
                /* if ($archivo = fopen($nombre_archivo, "a+")) {
                  fwrite($archivo, date("d m Y h:i:sa") . " CAMPO " . $clave . " TIPO " . $tipo . "\n");
                  } */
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

    public function borrarClientes(Request $request, $id) {

        /* $nombre_archivo = config('app.log_app');
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . "Borrar cliente: " . $id . "\n");
          } */

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'clientes', 'ID' => $id);
        $datos = json_encode($datos);

        /* $nombre_archivo = config('app.log_app');
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar cliente: " . $datos . "\n");
          } */

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /* $mensaje = 'Resultado del borrado de cliente ' . $res;
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
          } */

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

    public function fkClientes(Request $request) {
        $request->session()->put('ruta_origen', '/clave_ajena/clientes');
        return view('layouts.fk_clientes');
    }

}
