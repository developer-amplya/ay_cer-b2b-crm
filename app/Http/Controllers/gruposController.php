<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\gruposRequest;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase

class gruposController extends Controller
{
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
    public function index() {
        return view('layouts.grupos');
    }
    
    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crear
     * @param $request
     * @return redirect
     */
    public function insertarGrupos(gruposRequest $request) {

        //Leemos los datos del formulario
        $fm_deno = $request->FM_DENO;
        $fm_cme = $request->FM_CME;

        $datos = array('tabla' => 'familias', 'FM_DENO' => $fm_deno, 'FM_CME' => $fm_cme);
        $datos = json_encode($datos);

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        if ($res == 'ok') {
			//MC - 12/09/2024 - Cambio mensajes flash
			$message = 'Registro guardado satisfactoriamente.';
			$request->session()->flash('message', $message);
        } else {
			//MC - 12/09/2024 - Cambio mensajes flash
			$message = 'Hubo un problema al guardar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
        }

        return redirect('/grupos')->withInput();
    }
    
    
    public function actualizarGrupos(gruposRequest $request) {

        //Leemos los datos del formulario
        $id = $request->id;
        $fm_deno = $request->FM_DENO;
        $fm_cme = $request->FM_CME;

        if ("$id" == "") {
			//MC - 12/09/2024 - Cambio mensajes flash
			$message = 'No se está enviando el ID del registro. Imposible realizar la modificación.';
			$request->session()->flash('error', $message);
            return redirect('/grupos');
        }

        $datos = array('tabla' => 'familias', 'ID' => $id, 'FM_DENO' => $fm_deno, 'FM_CME' => $fm_cme);
        $datos = json_encode($datos);

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        if ($res == 'ok') {
			//MC - 12/09/2024 - Cambio mensajes flash
			$message = 'Registro guardado satisfactoriamente.';
			$request->session()->flash('message', $message);
        } else {
			//MC - 12/09/2024 - Cambio mensajes flash
			$message = 'Hubo un problema al guardar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
        }

        return redirect('/grupos')->withInput();
    }
    
    public function borrarGrupos(Request $request, $id) {

        $nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . "Borrar grupos: " . $id . "\n");
        }

        if ("$id" == "") {
          	//MC - 12/09/2024 - Cambio mensajes flash
			$message = 'No se está enviando el ID del registro. Imposible realizar el borrado.';
			$request->session()->flash('error', $message);
            return redirect('/grupos');
        }

        $datos = array('tabla' => 'familias', 'ID' => $id);
        $datos = json_encode($datos);

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        if ($res == 'ok') {
			//MC - 12/09/2024 - Cambio mensajes flash
			$message = 'Registro eliminado satisfactoriamente.';
			$request->session()->flash('message', $message);
        } else {
			//MC - 12/09/2024 - Cambio mensajes flash
			$message = 'Hubo un problema al eliminar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
        }
        return redirect('/grupos');
    }
}
