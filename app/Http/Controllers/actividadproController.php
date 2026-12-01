<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\actividadproRequest;
use App\Auth\ConexGsbase;

class actividadproController extends Controller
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
     * Decodifica con tolerancia a juegos de caracteres mixtos de gsBase.
     */
    private function jsonDecodeGsBase($raw)
    {
        if (!is_string($raw)) {
            return $raw;
        }
        $decoded = json_decode($raw, true);
        if ($decoded !== null) {
            return $decoded;
        }
        if (trim($raw) === '') {
            return null;
        }
        $utf8 = mb_convert_encoding($raw, 'UTF-8', 'ISO-8859-1, Windows-1252, UTF-8');
        $decoded = json_decode($utf8, true);
        if ($decoded !== null) {
            return $decoded;
        }
        return json_decode(utf8_encode($raw), true);
    }

    /**
     * Normaliza la respuesta devuelta por gsBase para flashear en withInput().
     */
    private function formatearRespuestaActividad($res)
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
     * Muestra la ficha de Actividad del Proveedor (export_ay_obras/03_ventanas_gspgs/ventanas/actividad-pro.json).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/actividad-pro');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.actividad-pro', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo registro de Actividad del Proveedor en gsBase.
     */
    public function insertarActividadPro(actividadproRequest $request)
    {
        $id       = trim((string) $request->input('id', ''));
        $atp_deno = trim((string) $request->input('ATP_DENO', ''));

        $datos = [
            'tabla'    => 'actividad-pro',
            'ATP_DENO' => $atp_deno,
        ];

        // Clave de 3 caracteres (longitud_cod = 3, formato %)
        if ($id !== '') {
            if (ctype_digit($id) && strlen($id) < 3) {
                $id = str_pad($id, 3, '0', STR_PAD_LEFT);
            }
            $datos['ID'] = substr($id, 0, 3);
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Actividad del proveedor guardada satisfactoriamente.');
            $formatted = $this->formatearRespuestaActividad($res);
            return redirect(session()->get('ruta_origen', '/actividad-pro'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar la actividad del proveedor. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/actividad-pro'))->withInput();
    }

    /**
     * Actualiza un registro de Actividad del Proveedor existente en gsBase.
     */
    public function actualizarActividadPro(actividadproRequest $request)
    {
        $id       = trim((string) $request->input('id', ''));
        $atp_deno = trim((string) $request->input('ATP_DENO', ''));

        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la actividad. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/actividad-pro'));
        }

        $datos = [
            'tabla'    => 'actividad-pro',
            'ID'       => $id,
            'ATP_DENO' => $atp_deno,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Actividad del proveedor actualizada satisfactoriamente.');
            $formatted = $this->formatearRespuestaActividad($res);
            return redirect(session()->get('ruta_origen', '/actividad-pro'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar la actividad del proveedor. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/actividad-pro'))->withInput();
    }

    /**
     * Elimina un registro de Actividad del Proveedor en gsBase.
     */
    public function borrarActividadPro(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la actividad. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/actividad-pro'));
        }

        $datos = [
            'tabla' => 'actividad-pro',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Actividad del proveedor eliminada satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar la actividad del proveedor. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/actividad-pro'));
    }

    /**
     * Vista de Actividad del Proveedor abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkActividadPro(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/actividad-pro');
        return view('layouts.fk_actividad-pro');
    }
}
