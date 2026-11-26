<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\llamadasRequest;
use App\Auth\ConexGsbase;
use Illuminate\Support\Facades\Auth;

class llamadasController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Muestra la vista principal del módulo de Llamadas.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        $request->session()->put('ruta_origen', '/llamadas');
        $valor_inicial = $request->input('id', '');
        return view('layouts.llamadas', compact('valor_inicial'));
    }

    /**
     * Prepara el array asociativo para enviar a gsBase en alta o modificación de llamadas.
     *
     * @param Request $request
     * @return array
     */
    private function prepararDatosLlamada(Request $request) {
        $ll_ccl = trim((string)$request->input('LL_CCL', ''));
        $ll_fec = trim((string)$request->input('LL_FEC', ''));
        $ll_hor = trim((string)$request->input('LL_HOR', ''));
        $ll_vd  = trim((string)$request->input('LL_VD', ''));
        $ll_inc = trim((string)$request->input('LL_INC', ''));
        $ll_res = trim((string)$request->input('LL_RES', 'N'));

        // Formateo de las observaciones (incidencia) como array de filas para gsBase
        $obs = [];
        if ($ll_inc !== '') {
            $lineas = preg_split('/\r\n|\r|\n/', $ll_inc);
            foreach ($lineas as $linea) {
                $obs[] = ['c0' => $linea];
            }
        }

        return [
            'tabla'  => 'llamadas',
            'LL_CCL' => $ll_ccl,
            'LL_FEC' => $ll_fec,
            'LL_HOR' => $ll_hor,
            'LL_VD'  => $ll_vd,
            'LL_INC' => $obs,
            'LL_RES' => $ll_res
        ];
    }

    /**
     * Formatea el registro devuelto por gsBase para recargar el formulario con withInput().
     * Convierte la incidencia multilínea en string de texto y grids/objetos en cadenas JSON,
     * previniendo el error TypeError / htmlspecialchars() en Blade.
     *
     * @param mixed $res
     * @return array
     */
    private function formatearRespuestaLlamadas($res) {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                if ($clave === 'LL_INC') {
                    $lineas = [];
                    foreach ((array)$valor as $elem) {
                        if (is_array($elem)) {
                            $lineas[] = $elem['c0'] ?? implode(' ', $elem);
                        } elseif (is_object($elem)) {
                            $lineas[] = $elem->c0 ?? '';
                        } else {
                            $lineas[] = (string)$elem;
                        }
                    }
                    $res[$clave] = implode("\r\n", $lineas);
                } else {
                    $res[$clave] = json_encode($valor);
                }
            }
        }
        return $res;
    }

    /**
     * Inserta un nuevo registro de llamada en gsBase.
     *
     * @param llamadasRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function insertarLlamadas(llamadasRequest $request) {
        $datos = $this->prepararDatosLlamada($request);

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), true);
        $res = json_decode($resRaw);

        if (is_object($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Llamada registrada satisfactoriamente.');
            return redirect(session()->get('ruta_origen'))->withInput($this->formatearRespuestaLlamadas($res));
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = is_string($resRaw) && !empty($resRaw) ? $resRaw : 'Hubo un problema al guardar la llamada. Inténtelo de nuevo.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen'))->withInput();
    }

    /**
     * Actualiza un registro existente de llamada en gsBase.
     *
     * @param llamadasRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function actualizarLlamadas(llamadasRequest $request) {
        $id = trim((string)$request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se ha proporcionado el ID del registro. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen'));
        }

        $datos = $this->prepararDatosLlamada($request);
        $datos['ID'] = $id;

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), true);
        $res = json_decode($resRaw);

        if (is_object($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Llamada actualizada satisfactoriamente.');
            return redirect(session()->get('ruta_origen'))->withInput($this->formatearRespuestaLlamadas($res));
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = is_string($resRaw) && !empty($resRaw) ? $resRaw : 'Hubo un problema al actualizar la llamada. Inténtelo de nuevo.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen'))->withInput();
    }

    /**
     * Elimina una llamada en gsBase.
     *
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function borrarLlamadas(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '') {
            $request->session()->flash('error', 'No se ha proporcionado el ID del registro. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen'));
        }

        $datos = json_encode(['tabla' => 'llamadas', 'ID' => $id]);
        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, true);

        if (stripos((string)$resRaw, 'ok') !== false) {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Llamada eliminada satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar la llamada. ' . $resRaw);
        }
        return redirect(session()->get('ruta_origen'));
    }
}
