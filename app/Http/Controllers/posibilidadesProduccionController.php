<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Auth\ConexGsbase; #Librería de conexión con gsBase
use App\Http\Requests\posibilidadesProduccionRequest;
class posibilidadesProduccionController extends Controller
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
    public function index(Request $request) {
        //Ruta Origen
        $request->session()->put('ruta_origen', '/posibilidades-produccion');
        return view('layouts.posibilidades_produccion');
    }
    
    public function calcularPosibilidadesProduccion(posibilidadesProduccionRequest $request){
        $id = $request->id;
        $ar_deno = $request->AR_DENO;
        $ar_alm = $request->AR_ALM;
        $am_deno = $request->AM_DENO;
        $ar_ues = $request->AR_UES;
        
        $ls_campos = array('ar_ues');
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


        $datos = array('tabla' => 'articulos', 'id' => $id, 'AR_DENO' => $ar_deno, 'AR_ALM' => $ar_alm, 'AM_DENO' => $am_deno, 'AR_UES' => $ar_ues);
        $datos = json_encode($datos);

        /*$nombre_archivo = config('app.log_app');
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " DATOS de entrada calcular posibilidades" . $datos . "\n");
        }*/

        //Realizamos la solicitud a gsBase 
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_posibilidades_de_produccion', $datos, TRUE);

        /*$mensaje = 'Resultado del cálculo de posibilidades de producción ' . $res;
        if ($archivo = fopen($nombre_archivo, "a+")) {
            fwrite($archivo, date("d m Y h:i:sa") . " " . $mensaje . "\n");
        }*/

        //En caso de realizar la operación correctamente devuelve el registro en un object
        $res = json_decode($res);
        $tipo = gettype($res);
        if ($tipo === 'object') {
            $res = (array) $res;
            foreach ($res as $clave => $valor) {
                $tipo = gettype($valor);
                if ($tipo === 'array') {
                    $res[$clave] = json_encode($valor);
                }
            }
			//MC - 12/09/2024 - Cambio mensajes flash
            //flash('Registro actualizado satisfactoriamente.', 'success');
			$message = 'Registro actualizado satisfactoriamente.';
            $request->session()->flash('message', $message);
            return redirect(session()->get('ruta_origen'))->withInput($res);
        } else {
            //MC - 12/09/2024 - Cambio mensajes flash
            //flash('Hubo un problema al actualizar el registro. Inténtelo otra vez.', 'danger');
			$message = 'Hubo un problema al actualizar el registro. Inténtelo otra vez.';
			$request->session()->flash('error', $message);
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }
}
