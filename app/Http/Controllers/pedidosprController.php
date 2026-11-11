<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\pedidosprRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class pedidosprController extends Controller {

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
        $request->session()->put('ruta_origen', '/pedidos_pr');
        return view('layouts.pedidos_pr');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarPedidospr(pedidosprRequest $request) {
        //Leemos los datos del formulario       
        $pp_cpr = $request->PP_CPR;
        $pp_fec = $request->PP_FEC;
        $pp_fsv = $request->PP_FSV;
        $pp_pdp = $request->PP_PDP;
        $pp_nrf = $request->PP_NRF;
        $pp_alm = $request->PP_ALM;
        $pp_fp = $request->PP_FP;
        $pp_trs = $request->PP_TRS;
        $pp_dtg = $request->PP_DTG;
        $pp_dtp = $request->PP_DTP;
        $pp_pgf = $request->PP_PGF;
        $pp_gfin = $request->PP_GFIN;
        $pp_est = $request->PP_EST;
        $pp_ctr = $request->PP_CTR;
        $pp_obs = $request->PP_OBS;
        $pp_lna = json_decode($request->PP_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pp_fsv', 'pp_pdp', 'pp_nrf', 'pp_trs', 'pp_dtg', 'pp_dtp', 'pp_pgf', 'pp_gfin', 'pp_ctr', 'pp_obs');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$pp_obs" != "") {
            $obs = array(array('c0' => $pp_obs));
        }

        $datos = array('tabla' => 'pedidos_pr', 'PP_CPR' => $pp_cpr, 'PP_FEC' => $pp_fec, 'PP_FSV' => $pp_fsv, 'PP_PDP' => $pp_pdp, 'PP_NRF' => $pp_nrf, 'PP_ALM' => $pp_alm, 'PP_FP' => $pp_fp, 'PP_TRS' => $pp_trs, 'PP_DTG' => $pp_dtg, 'PP_DTP' => $pp_dtp, 'PP_PGF' => $pp_pgf, 'PP_GFIN' => $pp_gfin, 'PP_EST' => $pp_est, 'PP_CTR' => $pp_ctr, 'PP_OBS' => $obs, 'PP_LNA' => $pp_lna);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar pedidospr: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de pedidospr ' . $res;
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
                    if (in_array($clave, array('PP_OBS'))) {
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

        //return redirect(session()->get('ruta_origen'))->withInput();
    }

    public function actualizarPedidospr(pedidosprRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $pp_cpr = $request->PP_CPR;
        $pp_fec = $request->PP_FEC;
        $pp_fsv = $request->PP_FSV;
        $pp_pdp = $request->PP_PDP;
        $pp_nrf = $request->PP_NRF;
        $pp_trs = $request->PP_TRS;
        $pp_alm = $request->PP_ALM;
        $pp_fp = $request->PP_FP;
        $pp_dtg = $request->PP_DTG;
        $pp_dtp = $request->PP_DTP;
        $pp_pgf = $request->PP_PGF;
        $pp_gfin = $request->PP_GFIN;
        $pp_est = $request->PP_EST;
        $pp_ctr = $request->PP_CTR;
        $pp_obs = $request->PP_OBS;
        $pp_lna = json_decode($request->PP_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pp_fsv', 'pp_pdp', 'pp_nrf', 'pp_trs', 'pp_dtg', 'pp_dtp', 'pp_pgf', 'pp_gfin', 'pp_ctr', 'pp_obs');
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
        if ("$pp_obs" != "") {
            $obs = array(array('c0' => $pp_obs));
        }

        $datos = array('tabla' => 'pedidos_pr', 'ID' => $id, 'PP_CPR' => $pp_cpr, 'PP_FEC' => $pp_fec, 'PP_FSV' => $pp_fsv, 'PP_PDP' => $pp_pdp, 'PP_NRF' => $pp_nrf, 'PP_ALM' => $pp_alm, 'PP_FP' => $pp_fp, 'PP_TRS' => $pp_trs, 'PP_DTG' => $pp_dtg, 'PP_DTP' => $pp_dtp, 'PP_PGF' => $pp_pgf, 'PP_GFIN' => $pp_gfin, 'PP_EST' => $pp_est, 'PP_CTR' => $pp_ctr, 'PP_OBS' => $obs, 'PP_LNA' => $pp_lna);
        $datos = json_encode($datos);


        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización pedidospr: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de pedidospr ' . $res;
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
                    if (in_array($clave, array('PP_OBS'))) {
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

        //return redirect(session()->get('ruta_origen'))->withInput();
    }

    public function borrarPedidospr(Request $request, $id) {
        
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar pedido proveedor: " . $id . "\n");
        }*/

        if ("$id" == "") {
          	//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //Consultamos sobre gsBase si el pedido ya está recibido
        $preg_id = array('0', '=', $id);
        $datos = array('tabla' => 'pedidos_pr', 'campos' => 'PP_EST', 'preguntas' => array($preg_id));
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Consultamos a gsBase si el pedido proveedor ya se ha recibido. Datos devueltos en JSON: " . $res . "\n");
        }*/

        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $res = (array) $res;
            if ((array_key_exists('PP_EST', $res)) && ($res['PP_EST'] == "S")) {
                //El pedido ya está recibido, no se puede eliminar
                $request->session()->put('accion', 'insertar');             
				//MC - 12/09/2024 - Cambio mensajes flash
				//flash('No es posible eliminar el registro. El pedido ya se ha recibido.', 'danger');
				$message = 'No es posible eliminar el registro. El pedido ya se ha recibido.';
				$request->session()->flash('error', $message);
                return redirect(session()->get('ruta_origen'));
            } else {
                //El pedido no se ha recibido, procedemos a su borrado
                $datos = array('tabla' => 'pedidos_pr', 'ID' => $id);
                $datos = json_encode($datos);

                $nombre_archivo = config('app.log_app');
                /*if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar pedido proveedor: " . $datos . "\n");
                }*/

                //Realizamos la solicitud a gsBase 
                $conexGsbase = new ConexGsbase();
                $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

                /*$mensaje = 'Resultado del borrado de pedido proveedor ' . $res;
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
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al eliminar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al eliminar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            $request->session()->put('accion', 'actualizar');
            return redirect(session()->get('ruta_origen'));
        }

    }

    public function recepcionarPedidospr($id, $su_alb) {

        $msg = "Llamada Ajax para facturar pedido proveedor";

        //Realizamos la solicitud a gsBase          
        $datos = array('tabla' => 'pedidos_pr', 'id' => $id, 'su_albaran' => $su_alb);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Datos de envío a recepcionar pedido proveedor en JSON: " . $datos . "\n");
        }*/
        $conexGsbase = new ConexGsbase();
        $registro = $conexGsbase->request_gsBase('ws-web', 'a_genera_albaran_desde_pedido_de_compra', $datos, TRUE);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Resultado de recepcionar pedido proveedor en JSON: " . $registro . "\n");
        }*/
        $registro = json_decode($registro);

        return response()->json(array(
                    'msg' => $msg,
                    'registro' => $registro), 200);
    }

}
