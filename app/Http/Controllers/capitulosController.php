<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\capitulosRequest;
use App\Auth\ConexGsbase;

class capitulosController extends Controller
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
    private function formatearRespuestaCapitulo($res, Request $request = null)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }

        // Conservar denominaciones de grupos si gsBase no las devolvió en a_insert / a_update
        if ($request !== null) {
            if ((!isset($res['CA_NMGT']) || trim((string) $res['CA_NMGT']) === '') && trim((string) ($res['CA_GTS'] ?? '')) !== '') {
                $res['CA_NMGT'] = trim((string) $request->input('CA_NMGT', ''));
            }
            if ((!isset($res['CA_NMGM']) || trim((string) $res['CA_NMGM']) === '') && trim((string) ($res['CA_GMG'] ?? '')) !== '') {
                $res['CA_NMGM'] = trim((string) $request->input('CA_NMGM', ''));
            }
        }

        return $res;
    }

    /**
     * Normaliza código de clave con relleno de ceros a la izquierda cuando es numérico.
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
     * Muestra la ficha de Capítulos (export_ay_obras/03_ventanas_gspgs/ventanas/capitulos.json).
     */
    public function index(Request $request)
    {
        $menu_origen = ($request->input('menu') === 'proyectos') ? 'proyectos' : 'archivos';
        $ruta_origen = ($menu_origen === 'proyectos') ? '/capitulos?menu=proyectos' : '/capitulos';
        $request->session()->put('ruta_origen', $ruta_origen);
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.capitulos', compact('valor_inicial', 'menu_origen'));
    }

    /**
     * Inserta un nuevo registro de Capítulo en gsBase.
     */
    public function insertarCapitulos(capitulosRequest $request)
    {
        $id      = $this->normalizarCodigo($request->input('id', ''), 2);
        $ca_deno = trim((string) $request->input('CA_DENO', ''));
        $ca_gts  = $this->normalizarCodigo($request->input('CA_GTS', ''), 3);
        $ca_gmg  = $this->normalizarCodigo($request->input('CA_GMG', ''), 3);

        $datos = [
            'tabla'   => 'capitulos',
            'CA_DENO' => $ca_deno,
            'CA_GTS'  => $ca_gts,
            'CA_GMG'  => $ca_gmg,
        ];

        if ($id !== '') {
            $datos['ID'] = $id;
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Capítulo guardado satisfactoriamente.');
            $formatted = $this->formatearRespuestaCapitulo($res, $request);
            return redirect(session()->get('ruta_origen', '/capitulos'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar el capítulo. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/capitulos'))->withInput();
    }

    /**
     * Actualiza un registro de Capítulo existente en gsBase.
     */
    public function actualizarCapitulos(capitulosRequest $request)
    {
        $id      = trim((string) $request->input('id', ''));
        $ca_deno = trim((string) $request->input('CA_DENO', ''));
        $ca_gts  = $this->normalizarCodigo($request->input('CA_GTS', ''), 3);
        $ca_gmg  = $this->normalizarCodigo($request->input('CA_GMG', ''), 3);

        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del capítulo. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/capitulos'));
        }

        $datos = [
            'tabla'   => 'capitulos',
            'ID'      => $id,
            'CA_DENO' => $ca_deno,
            'CA_GTS'  => $ca_gts,
            'CA_GMG'  => $ca_gmg,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Capítulo actualizado satisfactoriamente.');
            $formatted = $this->formatearRespuestaCapitulo($res, $request);
            return redirect(session()->get('ruta_origen', '/capitulos'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar el capítulo. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/capitulos'))->withInput();
    }

    /**
     * Elimina un registro de Capítulo en gsBase.
     */
    public function borrarCapitulos(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del capítulo. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/capitulos'));
        }

        $datos = [
            'tabla' => 'capitulos',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Capítulo eliminado satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar el capítulo. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/capitulos'));
    }

    /**
     * Vista de Capítulos abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkCapitulos(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/capitulos');
        return view('layouts.fk_capitulos');
    }

    /**
     * Alta rápida de un Grupo de Capítulos en tabla gsBase "grupos-cap"
     * (longitud_cod = 3, campo GC_DENO max 40).
     */
    public function guardarGrupoCap(Request $request)
    {
        $gc_id   = $this->normalizarCodigo($request->input('GC_ID', ''), 3);
        $gc_deno = trim((string) $request->input('GC_DENO', ''));

        if ($gc_deno === '') {
            return response()->json([
                'ok'    => false,
                'error' => 'La denominación del grupo de capítulos es obligatoria.',
            ], 422);
        }
        if (mb_strlen($gc_deno) > 40) {
            return response()->json([
                'ok'    => false,
                'error' => 'La denominación del grupo no puede superar los 40 caracteres.',
            ], 422);
        }

        $datos = [
            'tabla'   => 'grupos-cap',
            'GC_DENO' => $gc_deno,
        ];
        if ($gc_id !== '') {
            $datos['ID'] = $gc_id;
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            return response()->json([
                'ok'       => true,
                'registro' => [
                    'id'      => (string) $res['id'],
                    'GC_DENO' => (string) ($res['GC_DENO'] ?? $gc_deno),
                ],
            ]);
        }

        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'No se pudo guardar el grupo de capítulos en gsBase.';

        return response()->json([
            'ok'    => false,
            'error' => $errorMsg,
        ], 400);
    }

    /**
     * Importación masiva de capítulos desde fichero delimitado por tabulador o punto y coma
     * (equivalente a a_importar_capitulos / a_importa_capitulos en capitulos_client.py / capitulos_server.py).
     */
    public function importarCapitulos(Request $request)
    {
        $lineas = [];

        if ($request->hasFile('fichero_capitulos') && $request->file('fichero_capitulos')->isValid()) {
            $contenido = file_get_contents($request->file('fichero_capitulos')->getRealPath());
            if ($contenido === false) {
                return response()->json(['ok' => false, 'error' => 'No se pudo leer el fichero seleccionado.'], 400);
            }
            if (!mb_check_encoding($contenido, 'UTF-8')) {
                $contenido = mb_convert_encoding($contenido, 'UTF-8', 'Windows-1252, ISO-8859-1');
            }
            // Eliminar posible BOM UTF-8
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
                            trim((string) ($f['gts'] ?? '')),
                            trim((string) ($f['gmg'] ?? '')),
                        ]);
                    }
                }
            }
        } else {
            return response()->json(['ok' => false, 'error' => 'Seleccione un fichero de capítulos para importar.'], 422);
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
            $gts  = trim((string) ($partes[2] ?? ''));
            $gmg  = trim((string) ($partes[3] ?? ''));

            // Omitir cabecera ("cod", "codigo", "código") o filas vacías
            $codLower = mb_strtolower($cod);
            if ($cod === '' || in_array($codLower, ['cod', 'codigo', 'código', 'id'], true)) {
                $omitidos++;
                continue;
            }
            if ($deno === '') {
                $errores[] = 'Línea ' . ($idx + 1) . ' (' . $cod . '): denominación vacía.';
                continue;
            }

            $codNorm = $this->normalizarCodigo($cod, 2);
            $denoNorm = mb_substr($deno, 0, 40);
            $gtsNorm = $this->normalizarCodigo($gts, 3);
            $gmgNorm = $this->normalizarCodigo($gmg, 3);

            // Comprobar si ya existe en gsBase
            $checkPayload = json_encode([
                'tabla'     => 'capitulos',
                'campos'    => '0',
                'preguntas' => [['0', '=', $codNorm]],
            ]);
            $checkRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $checkPayload, TRUE);
            $checkData = $this->jsonDecodeGsBase($checkRaw);
            $existe = is_array($checkData) && count($checkData) > 0 && isset($checkData[0]['id']);

            $datos = [
                'tabla'   => 'capitulos',
                'ID'      => $codNorm,
                'CA_DENO' => $denoNorm,
                'CA_GTS'  => $gtsNorm,
                'CA_GMG'  => $gmgNorm,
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
