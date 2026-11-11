<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\visitasRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class visitasController extends Controller {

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
        $request->session()->put('ruta_origen', '/visitas');
        //$request->session()->put('accion', '');
        //$valor_inicial=$request->input('Id');
        return view('layouts.visitas');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function visitas_consulta(Request $request) {
        //Ruta Origen
        $request->session()->put('ruta_origen', '/visitas');
        $request->session()->put('accion', 'inicio');
        $valor_inicial=$request->input('id');

        return view('layouts.visitas',compact('valor_inicial'));
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarVisitas(visitasRequest $request) {
        //Leemos los datos del formulario
        $vi_fec = $request->VI_FEC;
        $vi_hora = $request->VI_HORA;
        $vi_tpac = $request->VI_TPAC;
        $vi_est = $request->VI_EST;
        $vi_fres = $request->VI_FRES;
        $vi_visi = $request->VI_VISI;
        $vi_pcon = $request->VI_PCON;
        $vi_usu = $request->VI_USU;
        $vi_ccl = $request->VI_CCL;
        $vi_vd = $request->VI_VD;
        $vi_horar = $request->VI_HORAR;
        $vi_horas = $request->VI_HORAS;
        $vi_kms = $request->VI_KMS;
        $vi_dietas = $request->VI_DIETAS;
        $vi_tarea = $request->VI_TAREA;
        $vi_obs = $request->VI_OBS;

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('vi_fres', 'vi_visi', 'vi_pcon', 'vi_ccl', 'vi_horar', 'vi_horas', 'vi_kms', 'vi_dietas', 'vi_tarea', 'vi_obs');
        foreach ($ls_campos as $campo) {
            $valor = $$campo;
            if ($valor == "") {
                $$campo = '';
            }
        }

        //Pasamos las observaciones como un array de una columna
        $tarea = array();
        if ("$vi_tarea" != "") {
            $tarea = array(array('c0' => $vi_tarea));
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$vi_obs" != "") {
            $obs = array(array('c0' => $vi_obs));
        }

        $datos = array('tabla' => 'visitas', 'VI_FEC' => $vi_fec, 'VI_HORA' => $vi_hora, 'VI_TPAC' => $vi_tpac, 'VI_EST' => $vi_est, 'VI_FRES' => $vi_fres, 'VI_VISI' => $vi_visi, 'VI_PCON' => $vi_pcon, 'VI_USU' => $vi_usu, 'VI_CCL' => $vi_ccl, 'VI_VD' => $vi_vd, 'VI_HORAR' => $vi_horar, 'VI_HORAS' => $vi_horas, 'VI_KMS' => $vi_kms, 'VI_DIETAS' => $vi_dietas, 'VI_TAREA' => $tarea, 'VI_OBS' => $obs);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada insertar visitas: " . $datos . "\n");
        }*/
        //Realizamos la solicitud a gsBase
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        /*$mensaje = 'Resultado de la creación de visitas ' . $res;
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
                   if (in_array($clave, array('VI_TAREA','VI_OBS'))) {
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

    public function actualizarVisitas(visitasRequest $request) {
        //Leemos los datos del formulario
        $id = $request->id;
        $vi_fec = $request->VI_FEC;
        $vi_hora = $request->VI_HORA;
        $vi_tpac = $request->VI_TPAC;
        $vi_est = $request->VI_EST;
        $vi_fres = $request->VI_FRES;
        $vi_visi = $request->VI_VISI;
        $vi_pcon = $request->VI_PCON;
        $vi_usu = $request->VI_USU;
        $vi_ccl = $request->VI_CCL;
        $vi_vd = $request->VI_VD;
        $vi_horar = $request->VI_HORAR;
        $vi_horas = $request->VI_HORAS;
        $vi_kms = $request->VI_KMS;
        $vi_dietas = $request->VI_DIETAS;
        $vi_tarea = $request->VI_TAREA;
        $vi_obs = $request->VI_OBS;

        //A los campos que vengan vacíos debemos asignarles el valor vacío sino al hacer el JSON los convierte a null y da error al insertar en gsBase
        $ls_campos = array('vi_fres', 'vi_visi', 'vi_pcon', 'vi_ccl', 'vi_horar', 'vi_horas', 'vi_kms', 'vi_dietas', 'vi_tarea', 'vi_obs');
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
        $tarea = array();
        if ("$vi_tarea" != "") {
            $tarea = array(array('c0' => $vi_tarea));
        }

        //Pasamos las observaciones como un array de una columna
        $obs = array();
        if ("$vi_obs" != "") {
            $obs = array(array('c0' => $vi_obs));
        }

        $datos = array('tabla' => 'visitas', 'ID' => $id,  'VI_FEC' => $vi_fec, 'VI_HORA' => $vi_hora, 'VI_TPAC' => $vi_tpac, 'VI_EST' => $vi_est, 'VI_FRES' => $vi_fres, 'VI_VISI' => $vi_visi, 'VI_PCON' => $vi_pcon, 'VI_USU' => $vi_usu, 'VI_CCL' => $vi_ccl, 'VI_VD' => $vi_vd, 'VI_HORAR' => $vi_horar, 'VI_HORAS' => $vi_horas, 'VI_KMS' => $vi_kms, 'VI_DIETAS' => $vi_dietas, 'VI_TAREA' => $tarea, 'VI_OBS' => $obs);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada actualización visitas: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        /*$mensaje = 'Resultado de la actualización de visitas ' . $res;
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
                    if (in_array($clave, array('VI_TAREA','VI_OBS'))) {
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

    public function borrarVisitas(Request $request, $id) {

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar visitas: " . $id . "\n");
        }*/

        if ("$id" == "") {
          	//MC - 12/09/2024 - Cambio mensajes flash
            //flash('No se está enviando el ID del registro. Imposible realizar el borrado.', 'danger');
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = array('tabla' => 'visitas', 'ID' => $id);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada borrar visitas: " . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        /*$mensaje = 'Resultado del borrado de visitas ' . $res;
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

    public function fkVisitas(Request $request) {
        $request->session()->put('ruta_origen', '/clave_ajena/visitas');
        return view('layouts.fk_visitas');
    }

}
