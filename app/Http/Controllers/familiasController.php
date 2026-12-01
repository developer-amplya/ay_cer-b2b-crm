<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\familiasRequest;
use App\Auth\ConexGsbase;

class familiasController extends Controller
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
     * Construye el array FM_CTAS (4 filas: Ventas, Devol/Ventas, Compras, Devol/Compras)
     * en formato gsBase de 1 subcolumna: [['c0' => ...], ...].
     */
    private function construirCtasContables(Request $request)
    {
        $ctas = [];
        $hayAlguno = false;
        for ($i = 0; $i < 4; $i++) {
            $val = trim((string) $request->input('FM_CTAS_' . $i, ''));
            if ($val !== '') {
                $hayAlguno = true;
            }
            $ctas[] = ['c0' => $val];
        }
        return $hayAlguno ? $ctas : [];
    }

    /**
     * Normaliza la respuesta devuelta por gsBase para flashear en withInput().
     */
    private function formatearRespuestaFamilia($res, Request $request = null)
    {
        $res = (array) $res;

        // Extraer las 4 filas de FM_CTAS para repoblar FM_CTAS_0..3 tras redirect
        $rawCtas = $res['FM_CTAS'] ?? [];
        if (is_string($rawCtas)) {
            $decoded = json_decode($rawCtas, true);
            $rawCtas = is_array($decoded) ? $decoded : [];
        }
        for ($i = 0; $i < 4; $i++) {
            $fila = $rawCtas[$i] ?? '';
            if (is_array($fila)) {
                $res['FM_CTAS_' . $i] = (string) ($fila['c0'] ?? ($fila[0] ?? ''));
            } elseif (is_object($fila)) {
                $res['FM_CTAS_' . $i] = (string) ($fila->c0 ?? '');
            } else {
                $res['FM_CTAS_' . $i] = (string) $fila;
            }
        }

        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }

        // Mantener consistencia entre FM_CLASS, FM_MO y FM_MAP
        $fmClass = (int) ($res['FM_CLASS'] ?? ($request ? $request->input('FM_CLASS', 0) : 0));
        $res['FM_CLASS'] = (string) $fmClass;
        $res['FM_MO']    = $fmClass === 1 ? '1' : '0';
        $res['FM_MAP']   = $fmClass === 2 ? '1' : '0';

        return $res;
    }

    /**
     * Muestra la ficha de Familias y Grupos (export_ay_obras/03_ventanas_gspgs/ventanas/familias.json).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/familias');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.familias', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo registro de Familia / Grupo en gsBase.
     */
    public function insertarFamilias(familiasRequest $request)
    {
        $id       = trim((string) $request->input('id', ''));
        $fm_deno  = trim((string) $request->input('FM_DENO', ''));
        $fm_class = (int) $request->input('FM_CLASS', 0);
        // Sincronización fiel a a_cambio_clasificacion en familias_client.py
        $fm_mo    = ($fm_class === 1) ? 1 : 0;
        $fm_map   = ($fm_class === 2) ? 1 : 0;
        $fm_ctas  = $this->construirCtasContables($request);

        $datos = [
            'tabla'    => 'familias',
            'FM_DENO'  => $fm_deno,
            'FM_CTAS'  => $fm_ctas,
            'FM_MO'    => $fm_mo,
            'FM_MAP'   => $fm_map,
            'FM_CLASS' => $fm_class,
        ];

        // Código jerárquico alfanumérico de hasta 6 caracteres (longitud_cod = 0 en Dcts)
        if ($id !== '') {
            $datos['ID'] = substr($id, 0, 6);
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Familia / Grupo guardado satisfactoriamente.');
            $formatted = $this->formatearRespuestaFamilia($res, $request);
            return redirect(session()->get('ruta_origen', '/familias'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar la familia/grupo. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/familias'))->withInput();
    }

    /**
     * Actualiza un registro de Familia / Grupo existente en gsBase.
     */
    public function actualizarFamilias(familiasRequest $request)
    {
        $id       = trim((string) $request->input('id', ''));
        $fm_deno  = trim((string) $request->input('FM_DENO', ''));
        $fm_class = (int) $request->input('FM_CLASS', 0);
        $fm_mo    = ($fm_class === 1) ? 1 : 0;
        $fm_map   = ($fm_class === 2) ? 1 : 0;
        $fm_ctas  = $this->construirCtasContables($request);

        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la familia/grupo. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/familias'));
        }

        $datos = [
            'tabla'    => 'familias',
            'ID'       => $id,
            'FM_DENO'  => $fm_deno,
            'FM_CTAS'  => $fm_ctas,
            'FM_MO'    => $fm_mo,
            'FM_MAP'   => $fm_map,
            'FM_CLASS' => $fm_class,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Familia / Grupo actualizado satisfactoriamente.');
            $formatted = $this->formatearRespuestaFamilia($res, $request);
            return redirect(session()->get('ruta_origen', '/familias'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar la familia/grupo. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/familias'))->withInput();
    }

    /**
     * Elimina un registro de Familia / Grupo en gsBase.
     */
    public function borrarFamilias(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la familia/grupo. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/familias'));
        }

        $datos = [
            'tabla' => 'familias',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Familia / Grupo eliminado satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar la familia/grupo. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/familias'));
    }

    /**
     * Vista de Familias y Grupos abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkFamilias(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/familias');
        return view('layouts.fk_familias');
    }

    /**
     * Importación masiva de grupos y familias desde fichero delimitado por tabulador o punto y coma
     * (equivalente a a_importar_familia_grupo / a_importa_familia_grupo en familias_client.py / familias_server.py).
     */
    public function importarFamilias(Request $request)
    {
        $lineas = [];

        if ($request->hasFile('fichero_familias') && $request->file('fichero_familias')->isValid()) {
            $contenido = file_get_contents($request->file('fichero_familias')->getRealPath());
            if ($contenido === false) {
                return response()->json(['ok' => false, 'error' => 'No se pudo leer el fichero seleccionado.'], 400);
            }
            if (!mb_check_encoding($contenido, 'UTF-8')) {
                $contenido = mb_convert_encoding($contenido, 'UTF-8', 'Windows-1252, ISO-8859-1');
            }
            $contenido = preg_replace('/^\xEF\xBB\xBF/', '', $contenido);
            $lineas = preg_split('/\r\n|\r|\n/', $contenido);
        } elseif ($request->filled('filas_json')) {
            $filas = json_decode((string) $request->input('filas_json'), true);
            if (is_array($filas)) {
                foreach ($filas as $f) {
                    if (is_array($f)) {
                        $lineas[] = implode("\t", [
                            trim((string) ($f['cod'] ?? '')),
                            trim((string) ($f['deno'] ?? '')),
                            trim((string) ($f['clas'] ?? '0')),
                        ]);
                    }
                }
            }
        } else {
            return response()->json(['ok' => false, 'error' => 'Seleccione un fichero de grupos y familias para importar.'], 422);
        }

        $conexGsbase = new ConexGsbase();
        $insertados = 0;
        $actualizados = 0;
        $omitidos = 0;
        $errores = [];

        foreach ($lineas as $idx => $lineaRaw) {
            $linea = trim((string) $lineaRaw);
            if ($linea === '') {
                continue;
            }

            $sep = (strpos($linea, "\t") !== false) ? "\t" : ';';
            $partes = explode($sep, $linea);

            $cod  = trim((string) ($partes[0] ?? ''));
            $deno = trim((string) ($partes[1] ?? ''));
            $clas = isset($partes[2]) && is_numeric(trim((string) $partes[2])) ? (int) trim((string) $partes[2]) : 0;
            if ($clas < 0 || $clas > 5) {
                $clas = 0;
            }

            $codLower = mb_strtolower($cod);
            if ($cod === '' || in_array($codLower, ['cod', 'codigo', 'código', 'id'], true)) {
                $omitidos++;
                continue;
            }
            if ($deno === '') {
                $errores[] = 'Línea ' . ($idx + 1) . ' (' . $cod . '): denominación vacía.';
                continue;
            }

            $codNorm  = substr($cod, 0, 6);
            $denoNorm = mb_substr($deno, 0, 40);

            // Comprobar si existe
            $checkPayload = json_encode([
                'tabla'     => 'familias',
                'campos'    => '0',
                'preguntas' => [['0', '=', $codNorm]],
            ]);
            $checkRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $checkPayload, TRUE);
            $checkData = $this->jsonDecodeGsBase($checkRaw);
            $existe = is_array($checkData) && count($checkData) > 0 && isset($checkData[0]['id']);

            $datos = [
                'tabla'    => 'familias',
                'ID'       => $codNorm,
                'FM_DENO'  => $denoNorm,
                'FM_CLASS' => $clas,
                'FM_MO'    => ($clas === 1) ? 1 : 0,
                'FM_MAP'   => ($clas === 2) ? 1 : 0,
            ];

            $accion = $existe ? 'a_update' : 'a_insert';
            $resRaw = $conexGsbase->request_gsBase('ws-web', $accion, json_encode($datos), TRUE);
            $res = $this->jsonDecodeGsBase($resRaw);

            if (is_array($res) && isset($res['id'])) {
                if ($existe) {
                    $actualizados++;
                } else {
                    $insertados++;
                }
            } else {
                $errores[] = 'Línea ' . ($idx + 1) . ' (' . $codNorm . '): no se pudo guardar en gsBase.';
            }
        }

        return response()->json([
            'ok'           => true,
            'total'        => $insertados + $actualizados,
            'insertados'   => $insertados,
            'actualizados' => $actualizados,
            'omitidos'     => $omitidos,
            'errores'      => $errores,
        ]);
    }
}
