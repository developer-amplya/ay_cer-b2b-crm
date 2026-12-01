<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\zonasRequest;
use App\Auth\ConexGsbase;

class zonasController extends Controller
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
    private function formatearRespuestaZona($res)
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
     * Muestra la ficha de Zonas (export_ay_obras/03_ventanas_gspgs/ventanas/zonas.json).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/zonas');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.zonas', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo registro de Zona en gsBase.
     */
    public function insertarZona(zonasRequest $request)
    {
        $id      = trim((string) $request->input('id', ''));
        $zn_deno = trim((string) $request->input('ZN_DENO', ''));

        $datos = [
            'tabla'   => 'zonas',
            'ZN_DENO' => $zn_deno,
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
            $request->session()->flash('message', 'Zona guardada satisfactoriamente.');
            $formatted = $this->formatearRespuestaZona($res);
            return redirect(session()->get('ruta_origen', '/zonas'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar la zona. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/zonas'))->withInput();
    }

    /**
     * Actualiza un registro de Zona existente en gsBase.
     */
    public function actualizarZona(zonasRequest $request)
    {
        $id      = trim((string) $request->input('id', ''));
        $zn_deno = trim((string) $request->input('ZN_DENO', ''));

        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la zona. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/zonas'));
        }

        $datos = [
            'tabla'   => 'zonas',
            'ID'      => $id,
            'ZN_DENO' => $zn_deno,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Zona actualizada satisfactoriamente.');
            $formatted = $this->formatearRespuestaZona($res);
            return redirect(session()->get('ruta_origen', '/zonas'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar la zona. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/zonas'))->withInput();
    }

    /**
     * Elimina un registro de Zona en gsBase.
     */
    public function borrarZona(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la zona. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/zonas'));
        }

        $datos = [
            'tabla' => 'zonas',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Zona eliminada satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar la zona. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/zonas'));
    }

    /**
     * Vista de Zonas abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkZonas(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/zonas');
        return view('layouts.fk_zonas');
    }
}
