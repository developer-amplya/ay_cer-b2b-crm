<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\transferenciasRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class transferenciasController extends Controller {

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
        $request->session()->put('ruta_origen', '/transferencias');
        return view('layouts.transferencias');
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarTransferencias(transferenciasRequest $request) {
        //Leemos los datos del formulario
        //id,XT_BCO,BA_DENO,BA_IBAN,XT_FEC,XT_NMBC,XT_TIPO,XT_REF,XT_TTT
        $xt_bco = $request->XT_BCO;
        $xt_fec = $request->XT_FEC;
        $xt_tipo = $request->XT_TIPO;
        $xt_ref = $request->XT_REF;
        $xt_pag = json_decode($request->XT_PAG);

        $datos = array('tabla' => 'transferencias', 'XT_BCO' => $xt_bco, 'XT_FEC' => $xt_fec, 'XT_TIPO' => $xt_tipo, 'XT_REF' => $xt_ref, 'XT_PAG' => $xt_pag);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar transferencias: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de transferencias ' . $res;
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

        //return redirect(session()->get('ruta_origen'))->withInput();
    }

    public function actualizarTransferencias(transferenciasRequest $request) {

        //Leemos los datos del formulario
        //id,XT_BCO,,XT_FEC,XT_NMBC,XT_TIPO,XT_REF,XT_TTT
        $id = $request->id;      
        $xt_bco = $request->XT_BCO;
        $xt_fec = $request->XT_FEC;
        $xt_tipo = $request->XT_TIPO;
        $xt_ref = $request->XT_REF;
        $xt_pag = json_decode($request->XT_PAG);

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('xt_ref');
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
        
        $datos = array('tabla' => 'transferencias', 'ID' => $id, 'XT_BCO' => $xt_bco, 'XT_FEC' => $xt_fec, 'XT_TIPO' => $xt_tipo, 'XT_REF' => $xt_ref, 'XT_PAG' => $xt_pag);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización transferencias: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de transferencias ' . $res;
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
            //flash('Hubo un problema al actualizar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al actualizar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'))->withInput();
        }

        //return redirect(session()->get('ruta_origen'))->withInput();
    }

    public function borrarTransferencias(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar transferencia: " . $id . "\n");
        }*/

        if ("$id" == "") {
          	//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'transferencias', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar transferencia: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de transferencia ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        if ($res == 'ok') {
            //MC - 12/09/2024 - Cambio mensajes flash
            //flash('Registro eliminado satisfactoriamente.', 'success');
			$message = 'Registro eliminado satisfactoriamente.';
			$request->session()->flash('message', $message);
            $request->session()->put('accion', 'insertar');
        } else {
			//MC - 12/09/2024 - Cambio mensajes flash
			//flash('Hubo un problema al eliminar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al eliminar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            $request->session()->put('accion', 'actualizar');
        }
        return redirect(session()->get('ruta_origen'));
    }
    
    public function exportarSEPAXML($id, $fecha_env, $fecha_car){
        //Trato el request normal porque para exportar solo es necesario: id, fecha envío y 
        $msg = "Llamada Ajax para exportar XML";

        //Realizamos la solicitud a gsBase          
        $datos = array('tabla' => 'transferencias', 'id' => $id, 'XT_FENV' => $fecha_env, 'XT_FCAR' => $fecha_car);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Datos de envío a exportar SEPA XML en JSON: " . $datos . "\n");
        }*/
        $conexGsbase = new ConexGsbase();
        $registro = $conexGsbase->request_gsBase('ws-web', 'a_sepa_xml', $datos, TRUE);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, "Resultado de exportar SEPA XML en JSON: " . $registro . "\n");
        }*/
        $registro = json_decode($registro);

        return response()->json(array(
                    'msg' => $msg,
                    'registro' => $registro), 200);
    }

}
