<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\tarifasRequest;
use App\Auth\ConexGsbase;

class tarifasController extends Controller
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
     * Normaliza valor numérico decimal (formato "2" de gsBase).
     */
    private function normalizarDecimal($valor)
    {
        $str = trim(str_replace(',', '.', (string) $valor));
        if ($str === '' || !is_numeric($str)) {
            return '0';
        }
        return number_format((float) $str, 2, '.', '');
    }

    /**
     * Normaliza la respuesta devuelta por gsBase para flashear en withInput().
     */
    private function formatearRespuestaTarifa($res)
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
     * Muestra la ficha de Tarifas (export_ay_obras/03_ventanas_gspgs/ventanas/tarifas.json).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/tarifas');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.tarifas', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo registro de Tarifa en gsBase.
     */
    public function insertarTarifa(tarifasRequest $request)
    {
        $id      = trim((string) $request->input('id', ''));
        $tp_deno = trim((string) $request->input('TP_DENO', ''));
        $tp_mar  = $this->normalizarDecimal($request->input('TP_MAR', '0'));
        $tp_comi = $this->normalizarDecimal($request->input('TP_COMI', '0'));

        $datos = [
            'tabla'   => 'tarifas',
            'TP_DENO' => $tp_deno,
            'TP_MAR'  => $tp_mar,
            'TP_COMI' => $tp_comi,
        ];

        // Clave de 1 carácter (longitud_cod = 1)
        if ($id !== '') {
            $datos['ID'] = substr($id, 0, 1);
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Tarifa guardada satisfactoriamente.');
            $formatted = $this->formatearRespuestaTarifa($res);
            return redirect(session()->get('ruta_origen', '/tarifas'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar la tarifa. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/tarifas'))->withInput();
    }

    /**
     * Actualiza un registro de Tarifa existente en gsBase.
     */
    public function actualizarTarifa(tarifasRequest $request)
    {
        $id      = trim((string) $request->input('id', ''));
        $tp_deno = trim((string) $request->input('TP_DENO', ''));
        $tp_mar  = $this->normalizarDecimal($request->input('TP_MAR', '0'));
        $tp_comi = $this->normalizarDecimal($request->input('TP_COMI', '0'));

        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la tarifa. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/tarifas'));
        }

        $datos = [
            'tabla'   => 'tarifas',
            'ID'      => $id,
            'TP_DENO' => $tp_deno,
            'TP_MAR'  => $tp_mar,
            'TP_COMI' => $tp_comi,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Tarifa actualizada satisfactoriamente.');
            $formatted = $this->formatearRespuestaTarifa($res);
            return redirect(session()->get('ruta_origen', '/tarifas'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar la tarifa. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/tarifas'))->withInput();
    }

    /**
     * Elimina un registro de Tarifa en gsBase.
     */
    public function borrarTarifa(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la tarifa. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/tarifas'));
        }

        $datos = [
            'tabla' => 'tarifas',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Tarifa eliminada satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar la tarifa. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/tarifas'));
    }

    /**
     * Vista de Tarifas abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkTarifas(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/tarifas');
        return view('layouts.fk_tarifas');
    }
}
