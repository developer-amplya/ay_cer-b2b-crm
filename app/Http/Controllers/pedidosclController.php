<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\pedidosclRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class pedidosclController extends Controller {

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
        $request->session()->put('ruta_origen', '/pedidos_cl');
        return view('layouts.pedidos_cl');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarPedidoscl(pedidosclRequest $request) {
        //Leemos los datos del formulario
        $pd_pre = $request->PD_PRE;
        $pd_ccl = $request->PD_CCL;
        $pd_fec = $request->PD_FEC;
        $pd_fsv = $request->PD_FSV;
        $pd_vd = $request->PD_VD;
        $pd_alm = $request->PD_ALM;        
        $pd_del = $request->PD_DEL;
        $pd_nrf = $request->PD_NRF;
        $pd_fp = $request->PD_FP;
        $pd_trs = $request->PD_TRS;
        $pd_dtg = $request->PD_DTG;
        $pd_dtp = $request->PD_DTP;
        $pd_pgf = $request->PD_PGF;
        $pd_gfin = $request->PD_GFIN;
        $pd_est = $request->PD_EST;
        $pd_ctr = $request->PD_CTR;
        $pd_obs = $request->PD_OBS;
        $pd_dsc = $request->PD_DSC;
        $pd_lna = json_decode($request->PD_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pd_fsv', 'pd_pre', 'pd_del', 'pd_nrf', 'pd_trs', 'pd_dtg', 'pd_dtp', 'pd_pgf', 'pd_gfin', 'pd_ctr', 'pd_obs', 'pd_dsc');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$pd_obs" != "") {
            $obs = array(array('c0' => $pd_obs));
        }

        //Pasamos la descripción como un array de una columna
        $dsc = array();
        if ("$pd_dsc" != "") {
            $dsc = array(array('c0' => $pd_dsc));
        }
        
        $datos = array('tabla' => 'pedidos_cl', 'PD_PRE' => $pd_pre, 'PD_CCL' => $pd_ccl, 'PD_FEC' => $pd_fec, 'PD_FSV' => $pd_fsv, 'PD_VD' => $pd_vd, 'PD_ALM' => $pd_alm, 'PD_DEL' => $pd_del, 'PD_NRF' => $pd_nrf, 'PD_FP' => $pd_fp, 'PD_TRS' => $pd_trs, 'PD_DTG' => $pd_dtg, 'PD_DTP' => $pd_dtp, 'PD_PGF' => $pd_pgf, 'PD_GFIN' => $pd_gfin, 'PD_EST' => $pd_est, 'PD_CTR' => $pd_ctr, 'PD_OBS' => $obs, 'PD_DSC' => $dsc, 'PD_LNA' => $pd_lna);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar pedidoscl: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de pedidoscl ' . $res;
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
                        if (in_array($clave, array('PD_OBS','PD_DSC'))) {
                                $obs = '';
                                foreach ($valor as $elem){
                                        $obs.=' '.$elem;
                                }
                                $res[$clave] = $obs;
                        }                                       
                        else {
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

    public function actualizarPedidoscl(pedidosclRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $pd_pre = $request->PD_PRE;
        $pd_ccl = $request->PD_CCL;
        $pd_fec = $request->PD_FEC;
        $pd_fsv = $request->PD_FSV;
        $pd_vd = $request->PD_VD;
        $pd_alm = $request->PD_ALM;        
        $pd_del = $request->PD_DEL;
        $pd_nrf = $request->PD_NRF;
        $pd_fp = $request->PD_FP;
        $pd_trs = $request->PD_TRS;
        $pd_dtg = $request->PD_DTG;
        $pd_dtp = $request->PD_DTP;
        $pd_pgf = $request->PD_PGF;
        $pd_gfin = $request->PD_GFIN;
        $pd_est = $request->PD_EST;
        $pd_ctr = $request->PD_CTR;
        $pd_obs = $request->PD_OBS;
        $pd_dsc = $request->PD_DSC;
        $pd_lna = json_decode($request->PD_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pd_fsv','pd_pre', 'pd_del', 'pd_nrf', 'pd_trs', 'pd_dtg', 'pd_dtp', 'pd_pgf', 'pd_gfin', 'pd_ctr', 'pd_obs','pd_dsc');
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

        if ("$pd_est" == 'S'){            
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('El pedido ya está servido. Imposible realizar la modificación.', 'danger');
			$message = 'El pedido ya está servido. Imposible realizar la modificación.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }
                
        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$pd_obs" != "") {
            $obs = array(array('c0' => $pd_obs));
        }
        
        //Pasamos la descripción como un array de una columna
        $dsc = array();
        if ("$pd_dsc" != "") {
            $dsc = array(array('c0' => $pd_dsc));
        }
        
        $datos = array('tabla' => 'pedidos_cl', 'ID' => $id, 'PD_PRE' => $pd_pre, 'PD_CCL' => $pd_ccl, 'PD_FEC' => $pd_fec, 'PD_FSV' => $pd_fsv, 'PD_VD' => $pd_vd, 'PD_ALM' => $pd_alm, 'PD_DEL' => $pd_del, 'PD_NRF' => $pd_nrf, 'PD_FP' => $pd_fp, 'PD_TRS' => $pd_trs, 'PD_DTG' => $pd_dtg, 'PD_DTP' => $pd_dtp, 'PD_PGF' => $pd_pgf, 'PD_GFIN' => $pd_gfin, 'PD_EST' => $pd_est, 'PD_CTR' => $pd_ctr, 'PD_OBS' => $obs, 'PD_DSC' => $dsc, 'PD_LNA' => $pd_lna);
        $datos = json_encode($datos);


        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización pedidoscl: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de pedidoscl ' . $res;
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
                    if (in_array($clave, array('PD_OBS','PD_DSC'))) {
                            $obs = '';
                            foreach ($valor as $elem){
                                    $obs.=' '.$elem;
                            }
                            $res[$clave] = $obs;
                    }                                                                            
                    else {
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

    public function borrarPedidoscl(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar pedido cliente: " . $id . "\n");
        }*/

        if ("$id" == "") {
          	//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'pedidos_cl', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar pedido cliente: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de pedido cliente ' . $res;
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

    public function servirPedidoscl($id) {

        $msg = "Llamada Ajax para servir Pedido cliente";

        //Realizamos la solicitud a gsBase          
        $datos = array('tabla' => 'pedidos_cl', 'id' => $id);
        $datos = json_encode($datos);
               
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Datos de envío a servir pedidoscl en JSON: " . $datos . "\n");
        }*/
        $conexGsbase = new ConexGsbase();        
        $registro = $conexGsbase->request_gsBase('ws-web', 'a_genera_albaran_desde_pedido_de_cliente', $datos, TRUE);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Resultado de servir pedidoscl en JSON: " . $registro . "\n");
        }*/
        $registro = json_decode($registro);
                    
        return response()->json(array(
                    'msg' => $msg,
                    'registro' => $registro), 200);
    }

}
