<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\albcompraRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class albcompraController extends Controller {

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
        $request->session()->put('ruta_origen', '/alb-compra');
        return view('layouts.alb-compra');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarAlbcompra(albcompraRequest $request) {
        //Leemos los datos del formulario
        $ac_npd = $request->AC_NPD;
        $ac_cpr = $request->AC_CPR;
        $ac_fec = $request->AC_FEC;
        $ac_sua = $request->AC_SUA;
        $ac_ref = $request->AC_REF;
        $ac_trs = $request->AC_TRS;
        $ac_alm = $request->AC_ALM;
        $ac_fp = $request->AC_FP;
        $ac_pes = $request->AC_PES;
        $ac_dtg = $request->AC_DTG;
        $ac_dtp = $request->AC_DTP;
        $ac_pgf = $request->AC_PGF;
        $ac_gfin = $request->AC_GFIN;
        $ac_ctr = $request->AC_CTR;
        $ac_obs = $request->AC_OBS;
        $ac_lna = json_decode($request->AC_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('ac_npd', 'ac_sua', 'ac_ref', 'ac_trs', 'ac_dtg', 'ac_dtp', 'ac_pgf', 'ac_gfin', 'ac_pes', 'ac_ctr', 'ac_obs');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$ac_obs" != "") {
            $obs = array(array('c0' => $ac_obs));
        }

        $datos = array('tabla' => 'alb-compra', 'AC_NPD' => $ac_npd, 'AC_CPR' => $ac_cpr, 'AC_FEC' => $ac_fec, 'AC_SUA' => $ac_sua, 'AC_REF' => $ac_ref, 'AC_TRS' => $ac_trs, 'AC_ALM' => $ac_alm, 'AC_FP' => $ac_fp, 'AC_PES' => $ac_pes, 'AC_DTG' => $ac_dtg, 'AC_DTP' => $ac_dtp, 'AC_PGF' => $ac_pgf, 'AC_GFIN' => $ac_gfin, 'AC_CTR' => $ac_ctr, 'AC_OBS' => $obs, 'AC_LNA' => $ac_lna);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar albcompra: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de albcompra ' . $res;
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
					if (in_array($clave, array('AC_OBS'))) {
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

    public function actualizarAlbcompra(albcompraRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $ac_npd = $request->AC_NPD;
        $ac_cpr = $request->AC_CPR;
        $ac_fec = $request->AC_FEC;
        $ac_sua = $request->AC_SUA;
        $ac_ref = $request->AC_REF;
        $ac_trs = $request->AC_TRS;
        $ac_alm = $request->AC_ALM;
        $ac_fp = $request->AC_FP;
        $ac_pes = $request->AC_PES;
        $ac_dtg = $request->AC_DTG;
        $ac_dtp = $request->AC_DTP;
        $ac_pgf = $request->AC_PGF;
        $ac_gfin = $request->AC_GFIN;
        $ac_ctr = $request->AC_CTR;
        $ac_obs = $request->AC_OBS;
        $ac_lna = json_decode($request->AC_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('ac_npd', 'ac_sua', 'ac_ref', 'ac_trs', 'ac_dtg', 'ac_dtp', 'ac_pgf', 'ac_gfin', 'ac_pes', 'ac_ctr', 'ac_obs');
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
        if ("$ac_obs" != "") {
            $obs = array(array('c0' => $ac_obs));
        }

        $datos = array('tabla' => 'alb-compra', 'ID' => $id, 'AC_NPD' => $ac_npd, 'AC_CPR' => $ac_cpr, 'AC_FEC' => $ac_fec, 'AC_SUA' => $ac_sua, 'AC_REF' => $ac_ref, 'AC_TRS' => $ac_trs, 'AC_ALM' => $ac_alm, 'AC_FP' => $ac_fp, 'AC_PES' => $ac_pes, 'AC_DTG' => $ac_dtg, 'AC_DTP' => $ac_dtp, 'AC_PGF' => $ac_pgf, 'AC_GFIN' => $ac_gfin, 'AC_CTR' => $ac_ctr, 'AC_OBS' => $obs, 'AC_LNA' => $ac_lna);
        $datos = json_encode($datos);


        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización albcompra: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de albcompra ' . $res;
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
					if (in_array($clave, array('AC_OBS'))) {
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

    public function borrarAlbcompra(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar albarán de compra: " . $id . "\n");
        }*/

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);            
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'alb-compra', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar albarán de compra: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de albarán de compra ' . $res;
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

    public function facturarAlbcompra($id, $fecha, $num_factura, $su_factura) {

        $msg = "Llamada Ajax para facturar Albarán de compra";

        //Realizamos la solicitud a gsBase          
        $datos = array('tabla' => 'alb-compra', 'id' => $id, 'fecha' => $fecha, 'num_factura' => $num_factura, 'su_factura' => $su_factura);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Datos de envío a facturar albarán de compra en JSON: " . $datos . "\n");
        }*/
        $conexGsbase = new ConexGsbase();
        $registro = $conexGsbase->request_gsBase('ws-web', 'a_genera_factura_recibida', $datos, TRUE);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Resultado de facturar albarán de compra en JSON: " . $registro . "\n");
        }*/
        $registro = json_decode($registro);

        return response()->json(array(
                    'msg' => $msg,
                    'registro' => $registro), 200);
    }

}
