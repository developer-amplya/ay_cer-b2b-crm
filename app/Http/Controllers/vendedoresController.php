<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\vendedoresRequest;
use App\Auth\ConexGsbase;

class vendedoresController extends Controller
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
     * Normaliza código con ceros a la izquierda si es numérico.
     */
    private function normalizarCodigo($codigo, $longitud)
    {
        $codigo = trim((string) $codigo);
        if ($codigo === '') {
            return '';
        }
        if (ctype_digit($codigo) && strlen($codigo) < $longitud) {
            $codigo = str_pad($codigo, $longitud, '0', STR_PAD_LEFT);
        }
        return substr($codigo, 0, $longitud);
    }

    /**
     * Normaliza campo numérico decimal para gsBase (formato "2").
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
     * Convierte un textarea multilínea al formato gsBase de 1 subcolumna: [['c0' => linea], ...].
     */
    private function parseTextoMultilinea($texto)
    {
        $texto = str_replace(["\r\n", "\r"], "\n", (string) $texto);
        if (trim($texto) === '') {
            return [];
        }
        $lineas = explode("\n", $texto);
        $out = [];
        foreach ($lineas as $linea) {
            $out[] = ['c0' => $linea];
        }
        return $out;
    }

    /**
     * Parsea VD_HORA (2 subcolumnas: Desde Hora | Hasta Hora) validando HH:MM y orden.
     */
    private function parseGridHora($jsonRaw)
    {
        $filas = json_decode((string) $jsonRaw, true);
        if (!is_array($filas)) {
            return ['ok' => true, 'data' => []];
        }
        $out = [];
        foreach ($filas as $idx => $fila) {
            if (!is_array($fila)) {
                continue;
            }
            $dhora = trim((string) ($fila[0] ?? $fila['c0'] ?? ''));
            $hhora = trim((string) ($fila[1] ?? $fila['c1'] ?? ''));
            if ($dhora === '' && $hhora === '') {
                continue;
            }
            if ($dhora !== '' && $hhora === '') {
                return ['ok' => false, 'error' => 'Horario fila ' . ($idx + 1) . ': debe indicar Hasta Hora.'];
            }
            foreach (['Desde Hora' => $dhora, 'Hasta Hora' => $hhora] as $etiq => $hora) {
                if ($hora !== '' && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $hora)) {
                    return ['ok' => false, 'error' => 'Horario fila ' . ($idx + 1) . ' (' . $etiq . '): formato de hora incorrecto (HH:MM).'];
                }
            }
            if ($dhora !== '' && $hhora !== '' && $hhora < $dhora) {
                return ['ok' => false, 'error' => 'Horario fila ' . ($idx + 1) . ': Hasta Hora debe ser posterior a ' . $dhora . '.'];
            }
            $out[] = ['c0' => $dhora, 'c1' => $hhora];
        }
        return ['ok' => true, 'data' => $out];
    }

    /**
     * Parsea VD_OBJ (2 subcolumnas: Objetivo [2] | Vacío [l], 9 filas fijas).
     */
    private function parseGridObj($jsonRaw)
    {
        $filas = json_decode((string) $jsonRaw, true);
        if (!is_array($filas)) {
            return [];
        }
        $tieneDatos = false;
        $out = [];
        for ($i = 0; $i < 9; $i++) {
            $fila = isset($filas[$i]) && is_array($filas[$i]) ? $filas[$i] : [];
            $obj = $this->normalizarDecimal($fila[0] ?? $fila['c0'] ?? '0');
            $vac = trim((string) ($fila[1] ?? $fila['c1'] ?? ''));
            if ((float) $obj != 0.0 || $vac !== '') {
                $tieneDatos = true;
            }
            $out[] = ['c0' => $obj, 'c1' => $vac];
        }
        return $tieneDatos ? $out : [];
    }

    /**
     * Parsea VD_OBJM (8 subcolumnas numéricas [2], 12 filas Enero..Diciembre).
     */
    private function parseGridObjm($jsonRaw)
    {
        $filas = json_decode((string) $jsonRaw, true);
        if (!is_array($filas)) {
            return [];
        }
        $tieneDatos = false;
        $out = [];
        for ($m = 0; $m < 12; $m++) {
            $fila = isset($filas[$m]) && is_array($filas[$m]) ? $filas[$m] : [];
            $rowObj = [];
            for ($c = 0; $c < 8; $c++) {
                $val = $this->normalizarDecimal($fila[$c] ?? $fila['c' . $c] ?? '0');
                if ((float) $val != 0.0) {
                    $tieneDatos = true;
                }
                $rowObj['c' . $c] = $val;
            }
            $out[] = $rowObj;
        }
        return $tieneDatos ? $out : [];
    }

    /**
     * Construye el payload completo de los campos de la tabla vendedores (Dcts).
     */
    private function construirPayloadVendedor(vendedoresRequest $request, $incluirId = false)
    {
        $horaCheck = $this->parseGridHora($request->input('VD_HORA_JSON', '[]'));
        if (!$horaCheck['ok']) {
            return ['ok' => false, 'error' => $horaCheck['error']];
        }

        $datos = [
            'tabla'   => 'vendedores',
            'VD_DENO' => trim((string) $request->input('VD_DENO', '')),
            'VD_DOM'  => trim((string) $request->input('VD_DOM', '')),
            'VD_POB'  => trim((string) $request->input('VD_POB', '')),
            'VD_PROV' => trim((string) $request->input('VD_PROV', '')),
            'VD_CDP'  => trim((string) $request->input('VD_CDP', '')),
            'VD_TEL'  => trim((string) $request->input('VD_TEL', '')),
            'VD_FAX'  => trim((string) $request->input('VD_FAX', '')),
            'VD_CIF'  => strtoupper(trim((string) $request->input('VD_CIF', ''))),
            'VD_EMA'  => trim((string) $request->input('VD_EMA', '')),
            'VD_ALM'  => $this->normalizarCodigo($request->input('VD_ALM', ''), 2),
            'VD_OBS'  => $this->parseTextoMultilinea($request->input('VD_OBS', '')),
            'VD_HORA' => $horaCheck['data'],
            'VD_AUX'  => trim((string) $request->input('VD_AUX', '')),
            'VD_USUW' => trim((string) $request->input('VD_USUW', '')),
            'VD_PSWW' => trim((string) $request->input('VD_PSWW', '')),
            'VD_PCOM' => $this->normalizarDecimal($request->input('VD_PCOM', '0')),
            'VD_CMAX' => $this->normalizarDecimal($request->input('VD_CMAX', '0')),
        ];

        // Incluir grids de objetivos solo si se cargaron o modificaron en el formulario
        if ($request->input('VD_OBJ_MODIFICADO') === '1' || !$incluirId) {
            $obj = $this->parseGridObj($request->input('VD_OBJ_JSON', '[]'));
            if (!empty($obj) || $request->input('VD_OBJ_MODIFICADO') === '1') {
                $datos['VD_OBJ'] = $obj;
            }
        }
        if ($request->input('VD_OBJM_MODIFICADO') === '1' || !$incluirId) {
            $objm = $this->parseGridObjm($request->input('VD_OBJM_JSON', '[]'));
            if (!empty($objm) || $request->input('VD_OBJM_MODIFICADO') === '1') {
                $datos['VD_OBJM'] = $objm;
            }
        }

        $id = $this->normalizarCodigo($request->input('id', ''), 2);
        if ($incluirId) {
            $datos['ID'] = trim((string) $request->input('id', ''));
        } elseif ($id !== '') {
            $datos['ID'] = $id;
        }

        return ['ok' => true, 'datos' => $datos];
    }

    /**
     * Normaliza la respuesta devuelta por gsBase para flashear en withInput().
     */
    private function formatearRespuestaVendedor($res, Request $request = null)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor)) {
                if ($clave === 'VD_OBS') {
                    $lineas = [];
                    foreach ($valor as $elem) {
                        if (is_array($elem)) {
                            $lineas[] = (string) ($elem['c0'] ?? ($elem[0] ?? ''));
                        } else {
                            $lineas[] = (string) $elem;
                        }
                    }
                    $res[$clave] = implode("\n", $lineas);
                } else {
                    $res[$clave] = json_encode($valor);
                }
            } elseif (is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }

        // Mapear grids a los inputs JSON usados por la vista para repoblar tras redirect
        if (isset($res['VD_HORA']) && is_string($res['VD_HORA'])) {
            $res['VD_HORA_JSON'] = $res['VD_HORA'];
        } elseif ($request !== null) {
            $res['VD_HORA_JSON'] = (string) $request->input('VD_HORA_JSON', '[]');
        }

        if (isset($res['VD_OBJ']) && is_string($res['VD_OBJ'])) {
            $res['VD_OBJ_JSON'] = $res['VD_OBJ'];
        } elseif ($request !== null) {
            $res['VD_OBJ_JSON'] = (string) $request->input('VD_OBJ_JSON', '[]');
        }

        if (isset($res['VD_OBJM']) && is_string($res['VD_OBJM'])) {
            $res['VD_OBJM_JSON'] = $res['VD_OBJM'];
        } elseif ($request !== null) {
            $res['VD_OBJM_JSON'] = (string) $request->input('VD_OBJM_JSON', '[]');
        }

        if ($request !== null && (!isset($res['AM_DENO']) || trim((string) $res['AM_DENO']) === '')) {
            $res['AM_DENO'] = trim((string) ($res['VD_ALM_DENO'] ?? $request->input('AM_DENO', '')));
        }

        return $res;
    }

    /**
     * Muestra la ficha de Captadores / Gestores (tabla vendedores).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/vendedores');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.vendedores', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo registro de Captador / Gestor en gsBase.
     */
    public function insertarVendedores(vendedoresRequest $request)
    {
        $payload = $this->construirPayloadVendedor($request, false);
        if (!$payload['ok']) {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('error', $payload['error']);
            return redirect(session()->get('ruta_origen', '/vendedores'))->withInput();
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($payload['datos']), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Captador / Gestor guardado satisfactoriamente.');
            $formatted = $this->formatearRespuestaVendedor($res, $request);
            return redirect(session()->get('ruta_origen', '/vendedores'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar el captador/gestor. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/vendedores'))->withInput();
    }

    /**
     * Actualiza un registro de Captador / Gestor existente en gsBase.
     */
    public function actualizarVendedores(vendedoresRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del captador/gestor. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/vendedores'));
        }

        $payload = $this->construirPayloadVendedor($request, true);
        if (!$payload['ok']) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', $payload['error']);
            return redirect(session()->get('ruta_origen', '/vendedores'))->withInput();
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($payload['datos']), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Captador / Gestor actualizado satisfactoriamente.');
            $formatted = $this->formatearRespuestaVendedor($res, $request);
            return redirect(session()->get('ruta_origen', '/vendedores'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar el captador/gestor. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/vendedores'))->withInput();
    }

    /**
     * Elimina un registro de Captador / Gestor en gsBase.
     */
    public function borrarVendedores(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del captador/gestor. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/vendedores'));
        }

        $datos = [
            'tabla' => 'vendedores',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Captador / Gestor eliminado satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar el captador/gestor. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/vendedores'));
    }

    /**
     * Vista de Captadores / Gestores abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkVendedores(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/vendedores');
        return view('layouts.fk_vendedores');
    }
}
