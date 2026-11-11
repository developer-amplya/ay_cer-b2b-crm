<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\facturasrRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class facturasrController extends Controller {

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
        $request->session()->put('ruta_origen', '/facturas-r');
        return view('layouts.facturas-r');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarFacturasr(facturasrRequest $request) {
        //Leemos los datos del formulario
        $fr_cpr = $request->FR_CPR;
        $fr_fec = $request->FR_FEC;
        $fr_alm = $request->FR_ALM;
        $fr_dsc = json_decode($request->FR_DSC);
        $fr_alb = json_decode($request->FR_ALB);
        $fr_fp = $request->FR_FP;
        $fr_gfin = $request->FR_GFIN;
        $fr_ctr = $request->FR_CTR;
        $fr_prt = $request->FR_PRT;
        $fr_ret = $request->FR_RET;
        $fr_vtos = json_decode($request->FR_VTOS);
        $fr_dpag = json_decode($request->FR_DPAG);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('fr_gfin', 'fr_ctr', 'fr_prt', 'fr_ret');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        $datos = array('tabla' => 'facturas-r', 'FR_CPR' => $fr_cpr, 'FR_FEC' => $fr_fec, 'FR_ALM' => $fr_alm, 'FR_DSC' => $fr_dsc, 'FR_ALB' => $fr_alb, 'FR_FP' => $fr_fp, 'FR_GFIN' => $fr_gfin, 'FR_CTR' => $fr_ctr, 'FR_PRT' => $fr_prt, 'FR_RET' => $fr_ret, 'FR_VTOS' => $fr_vtos, 'FR_DPAG' => $fr_dpag);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar facturasr: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de facturasr ' . $res;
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
                    $res[$clave] = json_encode($valor);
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

    public function actualizarFacturasr(facturasrRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $fr_cpr = $request->FR_CPR;
        $fr_fec = $request->FR_FEC;
        $fr_alm = $request->FR_ALM;
        $fr_dsc = json_decode($request->FR_DSC);
        $fr_alb = json_decode($request->FR_ALB);
        $fr_fp = $request->FR_FP;
        $fr_gfin = $request->FR_GFIN;
        $fr_ctr = $request->FR_CTR;
        $fr_prt = $request->FR_PRT;
        $fr_ret = $request->FR_RET;
        $fr_vtos = json_decode($request->FR_VTOS);
        $fr_dpag = json_decode($request->FR_DPAG);

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar la modificación.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar la modificación.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('fr_gfin', 'fr_ctr', 'fr_prt', 'fr_ret');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        $datos = array('tabla' => 'facturas-r', 'ID' => $id, 'FR_CPR' => $fr_cpr, 'FR_FEC' => $fr_fec, 'FR_ALM' => $fr_alm, 'FR_DSC' => $fr_dsc, 'FR_ALB' => $fr_alb, 'FR_FP' => $fr_fp, 'FR_GFIN' => $fr_gfin, 'FR_CTR' => $fr_ctr, 'FR_PRT' => $fr_prt, 'FR_RET' => $fr_ret, 'FR_VTOS' => $fr_vtos, 'FR_DPAG' => $fr_dpag);
        $datos = json_encode($datos);


        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización facturasr: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de facturasr ' . $res;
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
                    $res[$clave] = json_encode($valor);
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
    }

    public function borrarFacturasr(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar facturas-r: " . $id . "\n");
        }*/

        if ("$id" == "") {            
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //Consultamos sobre gsBase si la factura ya está pagada
        $preg_id = array('0', '=', $id);
        $datos = array('tabla' => 'facturas-r', 'campos' => 'FR_PAG', 'preguntas' => array($preg_id));
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Consultamos a gsBase si la factura está pagada. Datos devueltos en JSON: " . $res . "\n");
        }*/

        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $res = (array) $res;
            if ((array_key_exists('FR_PAG', $res)) && ($res['FR_PAG'] <> "0")) {
                //La factura ya está pagada, no se puede eliminar
                $request->session()->put('accion', 'actualizar');
				//MC - 12/09/2024 - Cambio mensajes flash				
				//flash('No es posible eliminar el registro. La factura ya tiene pagos.', 'danger');
				$message = 'No es posible eliminar el registro. La factura ya tiene pagos.';
				$request->session()->flash('error', $message);
                return redirect(session()->get('ruta_origen'));
            } else {
                //La factura no está pagada, procedemos a su borrado               
                $datos = array('tabla' => 'facturas-r', 'ID' => $id);
                $datos = json_encode($datos);

                /*$nombre_archivo = config('app.log_app');
                if ($archivo = fopen($nombre_archivo, "a+")) {
                    fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar facturas-r: " . $datos . "\n");
                }*/

                //Realizamos la solicitud a gsBase 
                $conexGsbase = new ConexGsbase();
                $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

                /*$mensaje = 'Resultado del borrado de facturas-r ' . $res;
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

}
