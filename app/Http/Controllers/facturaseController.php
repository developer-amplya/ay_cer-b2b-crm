<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\facturaseRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class facturaseController extends Controller {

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
        $request->session()->put('ruta_origen', '/facturas-e');
        return view('layouts.facturas-e');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarFacturase(facturaseRequest $request) {
        //Leemos los datos del formulario
        $fe_ccl = $request->FE_CCL;
        $fe_fec = $request->FE_FEC;
        $fe_vd = $request->FE_VD;
        $fe_alm = $request->FE_ALM;
        $fe_dsc = json_decode($request->FE_DSC);
        $fe_alb = json_decode($request->FE_ALB);
        $fe_fp = $request->FE_FP;
        $fe_gfin = $request->FE_GFIN;
        $fe_ctr = $request->FE_CTR;
        $fe_prt = $request->FE_PRT;
        $fe_ret = $request->FE_RET;
        $fe_vtos = json_decode($request->FE_VTOS);
        $fe_dcob = json_decode($request->FE_DCOB);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('fe_gfin', 'fe_ctr', 'fe_prt', 'fe_ret');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        $datos = array('tabla' => 'facturas-e', 'FE_CCL' => $fe_ccl, 'FE_FEC' => $fe_fec, 'FE_VD' => $fe_vd, 'FE_ALM' => $fe_alm, 'FE_DSC' => $fe_dsc, 'FE_ALB' => $fe_alb, 'FE_FP' => $fe_fp, 'FE_GFIN' => $fe_gfin, 'FE_CTR' => $fe_ctr, 'FE_PRT' => $fe_prt, 'FE_RET' => $fe_ret, 'FE_VTOS' => $fe_vtos, 'FE_DCOB' => $fe_dcob);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar facturase: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de facturase ' . $res;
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

    public function actualizarFacturase(facturaseRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $fe_ccl = $request->FE_CCL;
        $fe_fec = $request->FE_FEC;
        $fe_vd = $request->FE_VD;
        $fe_alm = $request->FE_ALM;
        $fe_dsc = json_decode($request->FE_DSC);
        $fe_alb = json_decode($request->FE_ALB);
        $fe_fp = $request->FE_FP;
        $fe_gfin = $request->FE_GFIN;
        $fe_ctr = $request->FE_CTR;
        $fe_prt = $request->FE_PRT;
        $fe_ret = $request->FE_RET;
        $fe_vtos = json_decode($request->FE_VTOS);
        $fe_dcob = json_decode($request->FE_DCOB);

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar la modificación.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar la modificación.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('fe_gfin', 'fe_ctr', 'fe_prt', 'fe_ret');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        $datos = array('tabla' => 'facturas-e', 'ID' => $id, 'FE_CCL' => $fe_ccl, 'FE_FEC' => $fe_fec, 'FE_VD' => $fe_vd, 'FE_ALM' => $fe_alm, 'FE_DSC' => $fe_dsc, 'FE_ALB' => $fe_alb, 'FE_FP' => $fe_fp, 'FE_GFIN' => $fe_gfin, 'FE_CTR' => $fe_ctr, 'FE_PRT' => $fe_prt, 'FE_RET' => $fe_ret, 'FE_VTOS' => $fe_vtos, 'FE_DCOB' => $fe_dcob);
        $datos = json_encode($datos);


        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización facturase: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de facturase ' . $res;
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

    public function borrarFacturase(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar facturas-e: " . $id . "\n");
        }*/

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        //Consultamos sobre gsBase si la factura ya está cobrada
        $preg_id = array('0', '=', $id);
        $datos = array('tabla' => 'facturas-e', 'campos' => 'FE_COB', 'preguntas' => array($preg_id));
        $datos = json_encode($datos);
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_select', $datos, TRUE);
        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Consultamos a gsBase si la factura está cobrada. Datos devueltos en JSON: " . $res . "\n");
        }*/

        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $res = (array) $res;
            if ((array_key_exists('FE_COB', $res)) && ($res['FE_COB'] <> "0")) {
                //La factura ya está cobrada, no se puede eliminar
                $request->session()->put('accion', 'insertar');
				//MC - 12/09/2024 - Cambio mensajes flash
				//flash('No es posible eliminar el registro. La factura ya tiene cobros.', 'danger');
				$message = 'No es posible eliminar el registro. La factura ya tiene cobros.';
				$request->session()->flash('error', $message);
                return redirect(session()->get('ruta_origen'));
            } else {
                //La factura no está cobrada, procedemos a su borrado               
                $datos = array('tabla' => 'facturas-e', 'ID' => $id);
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
