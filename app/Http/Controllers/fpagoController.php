<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\fpagoRequest;
use App\Auth\ConexGsbase;

class fpagoController extends Controller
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
     * Normaliza el grid FP_DIAS (1 subcolumna entera) al formato [['c0' => dias], ...] para gsBase.
     */
    private function normalizarDias($raw)
    {
        if (empty($raw)) {
            return [];
        }
        if (is_string($raw)) {
            $dec = json_decode($raw, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return [];
            }
            $raw = $dec;
        }
        if (!is_array($raw)) {
            return [];
        }

        $res = [];
        foreach ($raw as $item) {
            $val = null;
            if (is_array($item)) {
                $val = $item['c0'] ?? ($item[0] ?? null);
            } elseif (is_numeric($item) || is_string($item)) {
                $val = $item;
            }
            if ($val !== null && trim((string) $val) !== '') {
                $res[] = ['c0' => (int) $val];
            }
        }
        return $res;
    }

    /**
     * Prepara los 7 campos de la tabla fpago para gsBase (a_insert / a_update).
     */
    private function prepararDatosFpago(Request $request, $esInsercion = false)
    {
        $fp_deno = trim((string) $request->input('FP_DENO', ''));
        $fp_nvt  = $request->input('FP_NVT');
        $fp_nvt  = ($fp_nvt !== null && $fp_nvt !== '') ? (int) $fp_nvt : 0;

        $fp_cart = strtoupper(trim((string) $request->input('FP_CART', 'S')));
        if (!in_array($fp_cart, ['S', 'N'], true)) {
            $fp_cart = 'S';
        }

        $fp_tipo = strtoupper(trim((string) $request->input('FP_TIPO', 'R')));
        $tiposValidos = ['C', 'J', 'T', 'E', 'L', 'P', 'R', 'X', 'O'];
        if (!in_array($fp_tipo, $tiposValidos, true)) {
            $fp_tipo = 'O';
        }

        $fp_cdpg = $request->input('FP_CDPG');
        $fp_cdpg = ($fp_cdpg !== null && $fp_cdpg !== '') ? (int) $fp_cdpg : 0;

        $fp_prq  = $request->input('FP_PRQ');
        $fp_prq  = ($fp_prq !== null && $fp_prq !== '') ? (float) $fp_prq : 0.0;

        $fp_dias = $this->normalizarDias($request->input('FP_DIAS'));
        $fp_dias_modificado = (string) $request->input('FP_DIAS_MODIFICADO', '1');

        $datos = [
            'tabla'   => 'fpago',
            'FP_DENO' => $fp_deno,
            'FP_NVT'  => $fp_nvt,
            'FP_CART' => $fp_cart,
            'FP_TIPO' => $fp_tipo,
            'FP_CDPG' => $fp_cdpg,
            'FP_PRQ'  => $fp_prq,
        ];

        // En actualización, solo enviar FP_DIAS si fue modificado o contiene valores,
        // para no sobrescribir plazos existentes cuando ws-web remoto devuelve 0 en lectura.
        if ($esInsercion || $fp_dias_modificado === '1' || !empty($fp_dias)) {
            $datos['FP_DIAS'] = $fp_dias;
        }

        $id = trim((string) $request->input('id', ''));
        if ($id !== '') {
            if ($esInsercion && ctype_digit($id) && strlen($id) < 2) {
                $id = str_pad($id, 2, '0', STR_PAD_LEFT);
            }
            $datos['ID'] = $id;
        }

        return $datos;
    }

    /**
     * Formatea la respuesta devuelta por gsBase para withInput().
     */
    private function formatearRespuestaFpago($res)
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
     * Muestra la ficha de Formas de Pago y Cobro (export_ay_obras/03_ventanas_gspgs/ventanas/fpago.json).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/fpago');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.fpago', compact('valor_inicial'));
    }

    /**
     * Inserta una nueva Forma de Pago en gsBase.
     */
    public function insertarFpago(fpagoRequest $request)
    {
        $datos = $this->prepararDatosFpago($request, true);

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = json_decode($resRaw, true);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Forma de pago guardada satisfactoriamente.');
            $formatted = $this->formatearRespuestaFpago($res);
            // Si ws-web devolvió escalar 0 en FP_DIAS pese a haberse guardado una lista, conservar los días enviados
            if ((!isset($res['FP_DIAS']) || !is_array($res['FP_DIAS'])) && !empty($datos['FP_DIAS'])) {
                $formatted['FP_DIAS'] = json_encode($datos['FP_DIAS']);
            }
            return redirect(session()->get('ruta_origen', '/fpago'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar la forma de pago. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/fpago'))->withInput();
    }

    /**
     * Actualiza una Forma de Pago existente en gsBase.
     */
    public function actualizarFpago(fpagoRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la forma de pago. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/fpago'));
        }

        $datos = $this->prepararDatosFpago($request, false);
        $datos['ID'] = $id;

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = json_decode($resRaw, true);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Forma de pago actualizada satisfactoriamente.');
            $formatted = $this->formatearRespuestaFpago($res);
            // Si ws-web devolvió escalar 0 en FP_DIAS tras guardar, conservar los días enviados
            if ((!isset($res['FP_DIAS']) || !is_array($res['FP_DIAS'])) && isset($datos['FP_DIAS'])) {
                $formatted['FP_DIAS'] = json_encode($datos['FP_DIAS']);
            }
            return redirect(session()->get('ruta_origen', '/fpago'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar la forma de pago. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/fpago'))->withInput();
    }

    /**
     * Elimina una Forma de Pago en gsBase.
     */
    public function borrarFpago(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la forma de pago. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/fpago'));
        }

        $datos = [
            'tabla' => 'fpago',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Forma de pago eliminada satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar la forma de pago. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/fpago'));
    }

    /**
     * Vista de Formas de Pago abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkFpago(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/fpago');
        return view('layouts.fk_fpago');
    }
}
