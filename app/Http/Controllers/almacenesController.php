<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\almacenesRequest;
use App\Auth\ConexGsbase;

class almacenesController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Normaliza la respuesta devuelta por gsBase para flashear en withInput().
     */
    private function formatearRespuestaAlmacen($res)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }
        return $res;
    }

    /**
     * Muestra la ficha de Almacenes (export_ay_obras/03_ventanas_gspgs/ventanas/almacenes.json).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/almacenes');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.almacenes', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo registro de Almacén en gsBase.
     */
    public function insertarAlmacenes(almacenesRequest $request)
    {
        $id      = trim((string) $request->input('id', ''));
        $am_deno = trim((string) $request->input('AM_DENO', ''));
        $am_caja = trim((string) $request->input('AM_CAJA', ''));
        $am_bco  = trim((string) $request->input('AM_BCO', ''));

        $datos = [
            'tabla'   => 'almacenes',
            'AM_DENO' => $am_deno,
            'AM_CAJA' => $am_caja,
            'AM_BCO'  => $am_bco,
        ];

        // Si el usuario indicó manualmente un código de 2 caracteres (longitud_cod = 2), se envía a gsBase
        if ($id !== '') {
            if (ctype_digit($id) && strlen($id) < 2) {
                $id = str_pad($id, 2, '0', STR_PAD_LEFT);
            }
            $datos['ID'] = $id;
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = json_decode($resRaw, true);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Almacén guardado satisfactoriamente.');
            $formatted = $this->formatearRespuestaAlmacen($res);
            return redirect(session()->get('ruta_origen', '/almacenes'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar el almacén. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/almacenes'))->withInput();
    }

    /**
     * Actualiza un registro de Almacén existente en gsBase.
     */
    public function actualizarAlmacenes(almacenesRequest $request)
    {
        $id      = trim((string) $request->input('id', ''));
        $am_deno = trim((string) $request->input('AM_DENO', ''));
        $am_caja = trim((string) $request->input('AM_CAJA', ''));
        $am_bco  = trim((string) $request->input('AM_BCO', ''));

        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del almacén. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/almacenes'));
        }

        $datos = [
            'tabla'   => 'almacenes',
            'ID'      => $id,
            'AM_DENO' => $am_deno,
            'AM_CAJA' => $am_caja,
            'AM_BCO'  => $am_bco,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = json_decode($resRaw, true);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Almacén actualizado satisfactoriamente.');
            $formatted = $this->formatearRespuestaAlmacen($res);
            return redirect(session()->get('ruta_origen', '/almacenes'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar el almacén. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/almacenes'))->withInput();
    }

    /**
     * Elimina un registro de Almacén en gsBase.
     */
    public function borrarAlmacenes(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del almacén. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/almacenes'));
        }

        $datos = [
            'tabla' => 'almacenes',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Almacén eliminado satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar el almacén. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/almacenes'));
    }

    /**
     * Vista de Almacenes abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkAlmacenes(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/almacenes');
        return view('layouts.fk_almacenes');
    }
}
