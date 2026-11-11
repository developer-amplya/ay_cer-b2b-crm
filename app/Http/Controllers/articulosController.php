<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\articulosRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class articulosController extends Controller {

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
        $request->session()->put('ruta_origen', '/articulos');
        return view('layouts.articulos');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarArticulos(articulosRequest $request) {

        //Leemos los datos del formulario
        $ar_deno = $request->AR_DENO;
        $ar_ref = $request->AR_REF;
        $ar_bar = $request->AR_BAR;
        $ar_pst = $request->AR_PST;
        $ar_grp = $request->AR_GRP;
        $ar_fam = $request->AR_FAM;
        $ar_prv = $request->AR_PRV;
        $ar_pta = $request->AR_PTA;
        $ar_dto = $request->AR_DTO;
        $ar_pco = $request->AR_PCO;
        $ar_pmc = $request->AR_PMC;
        $ar_tiva = $request->AR_TIVA;
        $ar_pvp = $request->AR_PVP;
        $ar_stok = json_decode($request->AR_STOK);
        $ar_pop = json_decode($request->AR_POP);
        $ar_tari = json_decode($request->AR_TARI);
        $ar_ofv = json_decode($request->AR_OFV);
        $ar_ofc = json_decode($request->AR_OFC);
        $ar_web = $request->AR_WEB;
        $ar_cme = $request->AR_CME;
        $ar_dsl = $request->AR_DSL;
        $ar_tcn = json_decode($request->AR_TCN);
        $ar_ldoc = json_decode($request->AR_LDOC);
        $ar_ues = $request->AR_UES;
        $ar_veri = $request->AR_VERI;
        $ar_esc = json_decode($request->AR_ESC);
        $ar_alt = json_decode($request->AR_ALT);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('ar_deno', 'ar_ref', 'ar_bar', 'ar_pst', 'ar_pta', 'ar_dto', 'ar_pco', 'ar_pmc', 'ar_tiva', 'ar_pvp', 'ar_web', 'ar_cme', 'ar_ues', 'ar_veri', 'ar_ldoc');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos la descripción extendida como un array de una columna
        $dsl = array();
        if ("$ar_dsl" != "") {
            $dsl = array(array('c0' => $ar_dsl));
        }

        $datos = array('tabla' => 'articulos', 'AR_DENO' => $ar_deno, 'AR_REF' => $ar_ref, 'AR_BAR' => $ar_bar, 'AR_PST' => $ar_pst, 'AR_GRP' => $ar_grp, 'AR_FAM' => $ar_fam, 'AR_PRV' => $ar_prv, 'AR_PTA' => $ar_pta, 'AR_DTO' => $ar_dto, 'AR_PCO' => $ar_pco, 'AR_PMC' => $ar_pmc, 'AR_TIVA' => $ar_tiva, 'AR_PVP' => $ar_pvp, 'AR_STOK' => $ar_stok, 'AR_POP' => $ar_pop, 'AR_TARI' => $ar_tari, 'AR_OFV' => $ar_ofv, 'AR_OFC' => $ar_ofc, 'AR_WEB' => $ar_web, 'AR_CME' => $ar_cme, 'AR_DSL' => $dsl, 'AR_TCN' => $ar_tcn, 'AR_LDOC' => $ar_ldoc, 'AR_UES' => $ar_ues, 'AR_VERI' => $ar_veri, 'AR_ESC' => $ar_esc, 'AR_ALT' => $ar_alt);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar artículos: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de artículos ' . $res;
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
					if (in_array($clave, array('AR_DSL'))) {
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

    public function actualizarArticulos(articulosRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $ar_deno = $request->AR_DENO;
        $ar_ref = $request->AR_REF;
        $ar_bar = $request->AR_BAR;
        $ar_pst = $request->AR_PST;
        $ar_grp = $request->AR_GRP;
        $ar_fam = $request->AR_FAM;
        $ar_prv = $request->AR_PRV;
        $ar_pta = $request->AR_PTA;
        $ar_dto = $request->AR_DTO;
        $ar_pco = $request->AR_PCO;
        $ar_pmc = $request->AR_PMC;
        $ar_tiva = $request->AR_TIVA;
        $ar_pvp = $request->AR_PVP;
        $ar_stok = json_decode($request->AR_STOK);
        $ar_pop = json_decode($request->AR_POP);
        $ar_tari = json_decode($request->AR_TARI);
        $ar_ofv = json_decode($request->AR_OFV);
        $ar_ofc = json_decode($request->AR_OFC);
        $ar_web = $request->AR_WEB;
        $ar_cme = $request->AR_CME;
        $ar_dsl = $request->AR_DSL;        
        $ar_tcn = json_decode($request->AR_TCN);
        $ar_ldoc = json_decode($request->AR_LDOC);
        $ar_ues = $request->AR_UES;
        $ar_veri = $request->AR_VERI;
        $ar_esc = json_decode($request->AR_ESC);
        $ar_alt = json_decode($request->AR_ALT);
        
        if ("$id" == "") {
            //MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar la modificación.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar la modificación.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('ar_deno', 'ar_ref', 'ar_bar', 'ar_pst', 'ar_pta', 'ar_dto', 'ar_pco', 'ar_pmc', 'ar_tiva', 'ar_pvp', 'ar_web', 'ar_cme', 'ar_ues', 'ar_veri', 'ar_ldoc');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos la descripción extendida como un array de una columna
        $dsl = array();
        if ("$ar_dsl" != "") {
            $dsl = array(array('c0' => $ar_dsl));
        }

        $datos = array('tabla' => 'articulos', 'ID' => $id, 'AR_DENO' => $ar_deno, 'AR_REF' => $ar_ref, 'AR_BAR' => $ar_bar, 'AR_PST' => $ar_pst, 'AR_GRP' => $ar_grp, 'AR_FAM' => $ar_fam, 'AR_PRV' => $ar_prv, 'AR_PTA' => $ar_pta, 'AR_DTO' => $ar_dto, 'AR_PCO' => $ar_pco, 'AR_PMC' => $ar_pmc, 'AR_TIVA' => $ar_tiva, 'AR_PVP' => $ar_pvp, 'AR_STOK' => $ar_stok, 'AR_POP' => $ar_pop, 'AR_TARI' => $ar_tari, 'AR_OFV' => $ar_ofv, 'AR_OFC' => $ar_ofc, 'AR_WEB' => $ar_web, 'AR_CME' => $ar_cme, 'AR_DSL' => $dsl, 'AR_TCN' => $ar_tcn, 'AR_LDOC' => $ar_ldoc, 'AR_UES' => $ar_ues, 'AR_VERI' => $ar_veri, 'AR_ESC' => $ar_esc, 'AR_ALT' => $ar_alt);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar artículos: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de artículos ' . $res;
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
					if (in_array($clave, array('AR_DSL'))) {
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

    public function borrarArticulos(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar artículo: " . $id . "\n");
        }*/

        if ("$id" == "") {
          	//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'articulos', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar artículo: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de artículo ' . $res;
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
    
    public function fkArticulos(Request $request){
        $request->session()->put('ruta_origen', '/clave_ajena/articulos');
        return view('layouts.fk_articulos');
    }

}
