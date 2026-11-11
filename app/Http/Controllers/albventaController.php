<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\albventaRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class albventaController extends Controller {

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
        $request->session()->put('ruta_origen', '/alb-venta');
        return view('layouts.alb-venta');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarAlbventa(albventaRequest $request) {
        //Leemos los datos del formulario
        $av_npd = $request->AV_NPD;
        $av_ccl = $request->AV_CCL;
        $av_fec = $request->AV_FEC;
        $av_tip = $request->AV_TIP;
        $av_ref = $request->AV_REF;
        $av_vd = $request->AV_VD;
        $av_alm = $request->AV_ALM;
        $av_ret = $request->AV_RET;
        $av_del = $request->AV_DEL;
        $av_fp = $request->AV_FP;
        $av_trs = $request->AV_TRS;
        $av_paq = $request->AV_PAQ;
        $av_pes = $request->AV_PES;
        $av_dtg = $request->AV_DTG;
        $av_dtp = $request->AV_DTP;
        $av_pgf = $request->AV_PGF;
        $av_gfin = $request->AV_GFIN;
        $av_ctr = $request->AV_CTR;
        $av_obs = $request->AV_OBS;
        $av_lna = json_decode($request->AV_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('av_npd', 'av_ref', 'av_ret', 'av_del', 'av_trs', 'av_paq', 'av_pes', 'av_dtg', 'av_dtp', 'av_pgf', 'av_gfin', 'av_ctr', 'av_obs');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$av_obs" != "") {
            $obs = array(array('c0' => $av_obs));
        }

        $datos = array('tabla' => 'alb-venta', 'AV_NPD' => $av_npd, 'AV_CCL' => $av_ccl, 'AV_FEC' => $av_fec, 'AV_TIP' => $av_tip, 'AV_REF' => $av_ref, 'AV_VD' => $av_vd, 'AV_ALM' => $av_alm, 'AV_RET' => $av_ret, 'AV_DEL' => $av_del, 'AV_FP' => $av_fp, 'AV_TRS' => $av_trs, 'AV_PAQ' => $av_paq, 'AV_PES' => $av_pes, 'AV_DTG' => $av_dtg, 'AV_DTP' => $av_dtp, 'AV_PGF' => $av_pgf, 'AV_GFIN' => $av_gfin, 'AV_CTR' => $av_ctr, 'AV_OBS' => $obs, 'AV_LNA' => $av_lna);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar albventa: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de albventa ' . $res;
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
					if (in_array($clave, array('AV_OBS'))) {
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

    public function actualizarAlbventa(albventaRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $av_npd = $request->AV_NPD;
        $av_ccl = $request->AV_CCL;
        $av_fec = $request->AV_FEC;
        $av_tip = $request->AV_TIP;
        $av_ref = $request->AV_REF;
        $av_vd = $request->AV_VD;
        $av_alm = $request->AV_ALM;
        $av_ret = $request->AV_RET;
        $av_del = $request->AV_DEL;
        $av_fp = $request->AV_FP;
        $av_trs = $request->AV_TRS;
        $av_paq = $request->AV_PAQ;
        $av_pes = $request->AV_PES;
        $av_dtg = $request->AV_DTG;
        $av_dtp = $request->AV_DTP;
        $av_pgf = $request->AV_PGF;
        $av_gfin = $request->AV_GFIN;
        $av_ctr = $request->AV_CTR;
        $av_obs = $request->AV_OBS;
        $av_lna = json_decode($request->AV_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('av_npd', 'av_ref', 'av_ret', 'av_del', 'av_trs', 'av_paq', 'av_pes', 'av_dtg', 'av_dtp', 'av_pgf', 'av_gfin', 'av_ctr', 'av_obs');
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
        if ("$av_obs" != "") {
            $obs = array(array('c0' => $av_obs));
        }

        $datos = array('tabla' => 'alb-venta', 'ID' => $id, 'AV_NPD' => $av_npd, 'AV_CCL' => $av_ccl, 'AV_FEC' => $av_fec, 'AV_TIP' => $av_tip, 'AV_REF' => $av_ref, 'AV_VD' => $av_vd, 'AV_ALM' => $av_alm, 'AV_RET' => $av_ret, 'AV_DEL' => $av_del, 'AV_FP' => $av_fp, 'AV_TRS' => $av_trs, 'AV_PAQ' => $av_paq, 'AV_PES' => $av_pes, 'AV_DTG' => $av_dtg, 'AV_DTP' => $av_dtp, 'AV_PGF' => $av_pgf, 'AV_GFIN' => $av_gfin, 'AV_CTR' => $av_ctr, 'AV_OBS' => $obs, 'AV_LNA' => $av_lna);
        $datos = json_encode($datos);


        //$nombre_archivo = config('app.log_app');
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización albventa: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de albventa ' . $res;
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
					if (in_array($clave, array('AV_OBS'))) {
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

    public function borrarAlbventa(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar albventa: " . $id . "\n");
        }*/

        if ("$id" == "") {            
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message); 
            return redirect(session()->get('ruta_origen'));
        }

        //Consultamos sobre gsBase si el albarán ya está facturado
        $preg_id = array('0', '=', $id);
        $datos = array('tabla' => 'alb-venta', 'campos' => 'AV_FRA', 'preguntas' => array($preg_id));
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Consultamos a gsBase si el albarán ya está facturado. Datos devueltos en JSON: " . $res . "\n");
        }*/
        
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $res = (array) $res;
            if ((array_key_exists('AV_FRA', $res)) && ($res['AV_FRA'] <> "")) {
                //El albarán ya está facturado, no se puede eliminar
                $request->session()->put('accion', 'insertar');                
				//MC - 12/09/2024 - Cambio mensajes flash
				//flash('No es posible eliminar el registro. El albarán ya está facturado.', 'danger');
				$message = 'No es posible eliminar el registro. El albarán ya está facturado.';
				$request->session()->flash('error', $message); 
                return redirect(session()->get('ruta_origen'));
            } else {
                //El albarán no está facturado, procedemos a su borrado
                $datos = array('tabla' => 'alb-venta', 'ID' => $id);
                $datos = json_encode($datos);

                /*$nombre_archivo = config('app.log_app');
                if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar albventa: " . $datos . "\n");
                }*/

                //Realizamos la solicitud a gsBase 
                $conexGsbase = new ConexGsbase();
                $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

                /*$mensaje = 'Resultado del borrado de albventa ' . $res;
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
        } else {
            $request->session()->put('accion', 'actualizar');
           //MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al eliminar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al eliminar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

    }

    public function facturarAlbventa($id, $fecha, $num_factura) {

        $msg = "Llamada Ajax para facturar Albarán de venta";

        //Realizamos la solicitud a gsBase          
        $datos = array('tabla' => 'alb-venta', 'id' => $id, 'fecha' => $fecha, 'num_factura' => $num_factura);
        $datos = json_encode($datos);
               
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Datos de envío a facturar albarán de venta en JSON: " . $datos . "\n");
        }*/
        $conexGsbase = new ConexGsbase();        
        $registro = $conexGsbase->request_gsBase('ws-web', 'a_genera_factura_emitida', $datos, TRUE);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Resultado de facturar albarán de venta en JSON: " . $registro . "\n");
        }*/
        $registro = json_decode($registro);
                    
        return response()->json(array(
                    'msg' => $msg,
                    'registro' => $registro), 200);
    }

}
