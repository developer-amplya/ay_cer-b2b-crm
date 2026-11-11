<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\presupuestosRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class presupuestosController extends Controller {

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
        $request->session()->put('ruta_origen', '/presupuestos');
        return view('layouts.presupuestos');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarPresupuestos(presupuestosRequest $request) {
        //Leemos los datos del formulario
        $pc_ccl = $request->PC_CCL;
        $pc_fec = $request->PC_FEC;
        $pc_fvt = $request->PC_FVT;
        $pc_vd = $request->PC_VD;
        $pc_alm = $request->PC_ALM;
        $pc_aten = $request->PC_ATEN;
        $pc_fp = $request->PC_FP;
        $pc_dtg = $request->PC_DTG;
        $pc_dtp = $request->PC_DTP;
        $pc_pgf = $request->PC_PGF;
        $pc_gfin = $request->PC_GFIN;
        $pc_est = $request->PC_EST;
        $pc_ctr = $request->PC_CTR;
        $pc_obs = $request->PC_OBS;
        $pc_dsc = $request->PC_DSC;
        $pc_lna = json_decode($request->PC_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pc_fvt', 'pc_aten', 'pc_dtg', 'pc_dtp', 'pc_pgf', 'pc_gfin', 'pc_ctr', 'pc_obs', 'pc_dsc');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$pc_obs" != "") {
            $obs = array(array('c0' => $pc_obs));
        }

        //Pasamos la descripción como un array de una columna
        $dsc = array();
        if ("$pc_dsc" != "") {
            $dsc = array(array('c0' => $pc_dsc));
        }
        
        $datos = array('tabla' => 'presupuestos', 'PC_CCL' => $pc_ccl, 'PC_FEC' => $pc_fec, 'PC_FVT' => $pc_fvt, 'PC_VD' => $pc_vd, 'PC_ALM' => $pc_alm, 'PC_ATEN' => $pc_aten, 'PC_FP' => $pc_fp, 'PC_DTG' => $pc_dtg, 'PC_DTP' => $pc_dtp, 'PC_PGF' => $pc_pgf, 'PC_GFIN' => $pc_gfin, 'PC_EST' => $pc_est, 'PC_CTR' => $pc_ctr, 'PC_OBS' => $obs, 'PC_DSC' => $dsc, 'PC_LNA' => $pc_lna);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar presupuestos: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de presupuestos ' . $res;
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
                    if (in_array($clave, array('PC_OBS','PC_DSC'))) {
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

    public function actualizarPresupuestos(presupuestosRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $pc_pre = $request->PC_PRE;
        $pc_ccl = $request->PC_CCL;
        $pc_fec = $request->PC_FEC;
        $pc_fvt = $request->PC_FVT;
        $pc_vd = $request->PC_VD;
        $pc_alm = $request->PC_ALM;        
        $pc_aten = $request->PC_ATEN;
        $pc_fp = $request->PC_FP;
        $pc_dtg = $request->PC_DTG;
        $pc_dtp = $request->PC_DTP;
        $pc_pgf = $request->PC_PGF;
        $pc_gfin = $request->PC_GFIN;
        $pc_est = $request->PC_EST;
        $pc_ctr = $request->PC_CTR;
        $pc_obs = $request->PC_OBS;
        $pc_dsc = $request->PC_DSC;
        $pc_lna = json_decode($request->PC_LNA);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('pc_fvt', 'pc_aten', 'pc_dtg', 'pc_dtp', 'pc_pgf', 'pc_gfin', 'pc_ctr', 'pc_obs','pc_dsc');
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
        if ("$pc_obs" != "") {
            $obs = array(array('c0' => $pc_obs));
        }
        
        //Pasamos la descripción como un array de una columna
        $dsc = array();
        if ("$pc_dsc" != "") {
            $dsc = array(array('c0' => $pc_dsc));
        }
        
        $datos = array('tabla' => 'presupuestos', 'ID' => $id, 'PC_CCL' => $pc_ccl, 'PC_FEC' => $pc_fec, 'PC_FVT' => $pc_fvt, 'PC_VD' => $pc_vd, 'PC_ALM' => $pc_alm, 'PC_ATEN' => $pc_aten, 'PC_FP' => $pc_fp, 'PC_DTG' => $pc_dtg, 'PC_DTP' => $pc_dtp, 'PC_PGF' => $pc_pgf, 'PC_GFIN' => $pc_gfin, 'PC_EST' => $pc_est, 'PC_CTR' => $pc_ctr, 'PC_OBS' => $obs, 'PC_DSC' => $dsc, 'PC_LNA' => $pc_lna);
        $datos = json_encode($datos);


        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización presupuestos: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de presupuestos ' . $res;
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
                    if (in_array($clave, array('PC_OBS','PC_DSC'))) {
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

    public function borrarPresupuestos(Request $request, $id) {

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

        $datos = array('tabla' => 'presupuestos', 'ID' => $id);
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
            //MC - 12/09/2024 - Cambio mensajes flash
            //flash('Registro eliminado satisfactoriamente.', 'success');
			$message = 'Registro eliminado satisfactoriamente.';
			$request->session()->flash('message', $message);
        } else {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al eliminar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al eliminar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
        }
        return redirect(session()->get('ruta_origen'));
    }

    public function aceptarPresupuestos($id) {

        $msg = "Llamada Ajax para aceptar Presupuesto cliente";

        //Realizamos la solicitud a gsBase          
        $datos = array('tabla' => 'presupuestos', 'id' => $id);
        $datos = json_encode($datos);
               
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Datos de envío a aceptar presupuestos en JSON: " . $datos . "\n");
        }*/
        $conexGsbase = new ConexGsbase();        
        $registro = $conexGsbase->request_gsBase('ws-web', 'a_genera_pedido_desde_presupuesto_de_cliente', $datos, TRUE);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Resultado de aceptar presupuestos en JSON: " . $registro . "\n");
        }*/
        $registro = json_decode($registro);
                    
        return response()->json(array(
                    'msg' => $msg,
                    'registro' => $registro), 200);
    }

}
