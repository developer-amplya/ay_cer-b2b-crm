<?php

namespace App\Http\Controllers;

use App\Auth\ConexGsbase;
use App\Http\Requests\fclientesRequest;
use Illuminate\Http\Request;
use Storage;

#Librería de conexión con gsBase
//use App\Http\Controllers\ajaxController; //Es para llamar a la función del controlador
//use Illuminate\Support\Facades\Route;

class fclientesController extends Controller {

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

        $request->session()->put('ruta_origen', '/fclientes');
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
        return view('layouts.fclientes');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarFClientes(fclientesRequest $request) {

        //Leemos los datos del formulario
        $fc_deno = $request->FC_DENO;
        $fc_nom = $request->FC_NOM;
        $fc_cif = $request->FC_CIF;
        $fc_dom = $request->FC_DOM;
        $fc_cdp = $request->FC_CDP;
        $fc_pob = $request->FC_POB;
        $fc_prov = $request->FC_PROV;
        $fc_cdpa = $request->FC_CDPA;
        $fc_tel = $request->FC_TEL;
        $fc_fax = $request->FC_FAX;
        $fc_tipo = $request->FC_TIPO;
        $fc_web = $request->FC_WEB;
        $fc_ema = $request->FC_EMA;
        $fc_sac = $request->FC_SAC;
        $fc_ssa = $request->FC_SSA;
        $fc_zona = $request->FC_ZONA;
        $fc_obs = $request->FC_OBS;
        $fc_car = json_decode($request->FC_CAR);
        $fc_del = json_decode($request->FC_DEL);
        $fc_ldoc = json_decode($request->FC_LDOC);
        $fc_ccf = $request->FC_CCF;
        $fc_cce = $request->FC_CCE;
        $fc_tari = $request->FC_TARI;
        $fc_fpag = $request->FC_FPAG;
        $fc_dto = $request->FC_DTO;
        $fc_dtpp = $request->FC_DTPP;
        $fc_blq = $request->FC_BLQ;
        $fc_tpiva = $request->FC_TPIVA;
        $fc_iban = $request->FC_IBAN;
        $fc_ven = $request->FC_VEN;
        $fc_trs = $request->FC_TRS;
        $fc_lmc = $request->FC_LMC;
        $fc_pves = json_decode($request->FC_PVES);
        $fc_dtf = json_decode($request->FC_DTF);
        $fc_ctd = $request->FC_CTD;
        $fc_cal = $request->FC_CAL;

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('fc_deno', 'fc_nom', 'fc_cif', 'fc_dom', 'fc_cdp', 'fc_pob', 'fc_prov', 'fc_cdpa', 'fc_tel', 'fc_fax', 'fc_tipo', 'fc_web',
                           'fc_ema', 'fc_sac', 'fc_ssa', 'fc_obs', 'fc_ccf', 'fc_cce', 'fc_tari', 'fc_dto', 'fc_dtpp', 'fc_blq', 'fc_iban', 'fc_tpiva',
                           'fc_trs', 'fc_lmc', 'fc_ldoc','fc_ctd','fc_cal');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$fc_obs" != "") {
            $obs = array(array('c0' => $fc_obs));
        }

        $datos = array('tabla' => 'fclientes', 'FC_DENO' => $fc_deno, 'FC_NOM' => $fc_nom, 'FC_CIF' => $fc_cif, 'FC_DOM' => $fc_dom, 'FC_CDP' => $fc_cdp, 'FC_POB' => $fc_pob,
                                  'FC_PROV' => $fc_prov, 'FC_CDPA' => $fc_cdpa, 'FC_TEL' => $fc_tel, 'FC_FAX' => $fc_fax, 'FC_TIPO' => $fc_tipo, 'FC_WEB' => $fc_web,
                                  'FC_EMA' => $fc_ema, 'FC_SAC' => $fc_sac, 'FC_SSA' => $fc_ssa, 'FC_ZONA' => $fc_zona, 'FC_OBS' => $obs, 'FC_CAR' => $fc_car, 'FC_DEL' => $fc_del,
                                  'FC_CCF' => $fc_ccf, 'FC_CCE' => $fc_cce, 'FC_TARI' => $fc_tari, 'FC_FPAG' => $fc_fpag, 'FC_DTO' => $fc_dto, 'FC_DTPP' => $fc_dtpp,
                                  'FC_BLQ' => $fc_blq, 'FC_TPIVA' => $fc_tpiva, 'FC_IBAN' => $fc_iban, 'FC_VEN' => $fc_ven, 'FL_TRS' => $fc_trs, 'FC_LMC' => $fc_lmc,
                                  'FC_PVES' => $fc_pves, 'FC_DTF' => $fc_dtf, 'FC_LDOC' => $fc_ldoc, 'FC_CTD' => $fc_ctd, 'FC_CAL' => $fc_cal);
        //$datos = json_encode($datos, JSON_UNESCAPED_SLASHES);
        $datos = json_encode($datos);

        /* $nombre_archivo = config('app.log_app');
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar fclientes: " . $datos . "\n");
          } */
        //Realizamos la solicitud a gsBase
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /* $mensaje = 'Resultado de la creación de fclientes ' . $res;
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
                    if (in_array($clave, array('FC_OBS'))) {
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

    public function actualizarFClientes(fclientesRequest $request) {
        //Leemos los datos del formulario
        $id = $request->id;
        $fc_deno = $request->FC_DENO;
        $fc_nom = $request->FC_NOM;
        $fc_cif = $request->FC_CIF;
        $fc_dom = $request->FC_DOM;
        $fc_cdp = $request->FC_CDP;
        $fc_pob = $request->FC_POB;
        $fc_prov = $request->FC_PROV;
        $fc_cdpa = $request->FC_CDPA;
        $fc_tel = $request->FC_TEL;
        $fc_fax = $request->FC_FAX;
        $fc_tipo = $request->FC_TIPO;
        $fc_web = $request->FC_WEB;
        $fc_ema = $request->FC_EMA;
        $fc_sac = $request->FC_SAC;
        $fc_ssa = $request->FC_SSA;
        $fc_zona = $request->FC_ZONA;
        $fc_obs = $request->FC_OBS;
        $fc_car = json_decode($request->FC_CAR);
        $fc_del = json_decode($request->FC_DEL);
        $fc_ldoc = json_decode($request->FC_LDOC);
        $fc_ccf = $request->FC_CCF;
        $fc_cce = $request->FC_CCE;
        $fc_tari = $request->FC_TARI;
        $fc_fpag = $request->FC_FPAG;
        $fc_dto = $request->FC_DTO;
        $fc_dtpp = $request->FC_DTPP;
        $fc_blq = $request->FC_BLQ;
        $fc_tpiva = $request->FC_TPIVA;
        $fc_iban = $request->FC_IBAN;
        $fc_ven = $request->FC_VEN;
        $fc_trs = $request->FC_TRS;
        $fc_lmc = $request->FC_LMC;
        $fc_pves = json_decode($request->FC_PVES);
        $fc_dtf = json_decode($request->FC_DTF);
        $fc_ctd = $request->FC_CTD;
        $fc_cal = $request->FC_CAL;
        $fc_fpa = $request->FC_FPA;
        $fc_hpa = $request->FC_HPA;
        $fc_ptp = $request->FC_PTP;
        $gr_visitas = json_decode($request->GR_VISITAS);

        if ("$id" == "") {
            //MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar la modificación.', 'danger');
            $message = 'No se está enviando el ID del registro. Imposible realizar la modificación.';
            $request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        // A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('fc_deno', 'fc_nom', 'fc_cif', 'fc_dom', 'fc_cdp', 'fc_pob', 'fc_prov', 'fc_cdpa', 'fc_tel', 'fc_fax', 'fc_tipo', 'fc_web', 'fc_ema',
            'fc_sac', 'fc_ssa', 'fc_obs', 'fc_ccf', 'fc_cce', 'fc_tari', 'fc_dto', 'fc_dtpp', 'fc_blq', 'fc_iban', 'fc_tpiva', 'fc_trs', 'fc_lmc',
            'fc_ldoc', 'fc_ctd', 'fc_cal', 'fc_fpa', 'fc_hpa','fc_ptp','fc_car','gr_visitas');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$fc_obs" != "") {
            $obs = array(array('c0' => $fc_obs));
        }

        $datos = array('tabla' => 'fclientes', 'ID' => $id, 'FC_DENO' => $fc_deno, 'FC_NOM' => $fc_nom, 'FC_CIF' => $fc_cif, 'FC_DOM' => $fc_dom, 'FC_CDP' => $fc_cdp,
            'FC_POB' => $fc_pob, 'FC_PROV' => $fc_prov, 'FC_CDPA' => $fc_cdpa, 'FC_TEL' => $fc_tel, 'FC_FAX' => $fc_fax, 'FC_TIPO' => $fc_tipo,
            'FC_WEB' => $fc_web, 'FC_EMA' => $fc_ema, 'FC_SAC' => $fc_sac, 'FC_SSA' => $fc_ssa, 'FC_ZONA' => $fc_zona, 'FC_OBS' => $obs,
            'FC_CAR' => $fc_car, 'FC_DEL' => $fc_del, 'FC_CCF' => $fc_ccf, 'FC_CCE' => $fc_cce, 'FC_TARI' => $fc_tari, 'FC_FPAG' => $fc_fpag,
            'FC_DTO' => $fc_dto, 'FC_DTPP' => $fc_dtpp, 'FC_BLQ' => $fc_blq, 'FC_TPIVA' => $fc_tpiva, 'FC_IBAN' => $fc_iban, 'FC_VEN' => $fc_ven,
            'FC_TRS' => $fc_trs, 'FC_LMC' => $fc_lmc, 'FC_PVES' => $fc_pves, 'FC_DTF' => $fc_dtf, 'FC_LDOC' => $fc_ldoc, 'FC_CTD' => $fc_ctd, 'FC_CAL' => $fc_cal,
            'FC_FPA' => $fc_fpa, 'FC_HPA' => $fc_hpa, 'FC_PTP' => $fc_ptp, 'FC_CAR'=> $fc_car, 'GR_VISITAS'=> $gr_visitas);
        //$datos = json_encode($datos, JSON_UNESCAPED_UNICODE);
        $datos = json_encode($datos);
        /* $nombre_archivo = config('app.log_app');
          if ($archivo = fopen($nombre_archivo, "a+")) {
          fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualizar fclientes: " . $datos . "\n");
          } */

        //Realizamos la solicitud a gsBase
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /* $mensaje = 'Resultado de la actualización de fclientes ' . $res;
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
                    if (in_array($clave, array('FC_OBS'))) {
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

    public function borrarFClientes(Request $request, $id) {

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

        $datos = array('tabla' => 'fclientes', 'ID' => $id);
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

    public function fkFClientes(Request $request) {
        $request->session()->put('ruta_origen', '/clave_ajena/fclientes');
        return view('layouts.fk_fclientes');
    }

}
