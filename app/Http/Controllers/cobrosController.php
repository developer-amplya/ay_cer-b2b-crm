<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\cobrosRequest;
use App\Auth\ConexGsbase;

class cobrosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Decodifica JSON de gsBase con tolerancia a juegos de caracteres mixtos.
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
     * Normaliza un código numérico con ceros a la izquierda según longitud Dcts.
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
     * Convierte un textarea en lista de 1 columna [{c0: linea}, ...] para ws-web.
     */
    private function textoAListaGsBase($texto)
    {
        $texto = str_replace(["\r\n", "\r"], "\n", (string) $texto);
        if (trim($texto) === '') {
            return [];
        }
        $lineas = explode("\n", $texto);
        $res = [];
        foreach ($lineas as $ln) {
            $res[] = ['c0' => $ln];
        }
        return $res;
    }

    /**
     * Convierte una lista simple de gsBase en texto multilínea.
     */
    private function listaATexto($valor)
    {
        if (is_array($valor)) {
            $lineas = [];
            foreach ($valor as $elem) {
                if (is_array($elem)) {
                    $lineas[] = isset($elem['c0']) ? (string) $elem['c0'] : implode(' ', $elem);
                } else {
                    $lineas[] = (string) $elem;
                }
            }
            return implode("\n", $lineas);
        }
        return (string) $valor;
    }

    /**
     * Normaliza las líneas de CB_FRAS recibidas del formulario:
     * descarta líneas vacías o con importe 0 (equivale a a_compu_cobros en cobros_client.py).
     */
    private function parsearFacturasCanceladas($raw)
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
        } elseif (is_array($raw)) {
            $decoded = $raw;
        } else {
            $decoded = [];
        }

        if (!is_array($decoded)) {
            return [];
        }

        $limpias = [];
        $vistos = [];
        foreach ($decoded as $fila) {
            if (!is_array($fila)) {
                continue;
            }
            $nfr = '';
            $impo = 0.0;
            if (isset($fila['c0'])) {
                $nfr = trim((string) $fila['c0']);
                $impo = isset($fila['c1']) ? (float) $fila['c1'] : 0.0;
            } elseif (isset($fila['factura'])) {
                $nfr = trim((string) $fila['factura']);
                $impo = isset($fila['importe']) ? (float) $fila['importe'] : 0.0;
            } elseif (isset($fila[0])) {
                $nfr = trim((string) $fila[0]);
                // Si viene con 3 elementos [nfr, rel, impo] tomar el último; si 2 [nfr, impo] tomar [1]
                $impo = count($fila) >= 3 ? (float) $fila[2] : (isset($fila[1]) ? (float) $fila[1] : 0.0);
            }

            $impo = round($impo, 2);
            if ($nfr === '' || abs($impo) < 0.0001) {
                continue;
            }
            if (isset($vistos[$nfr])) {
                continue;
            }
            $vistos[$nfr] = true;
            $limpias[] = ['c0' => $nfr, 'c1' => $impo];
        }

        return $limpias;
    }

    /**
     * Valida regla a_compu_cobros: la suma de importes cancelados no puede exceder el importe del cobro.
     */
    private function validarImportesCobro($impoCobro, array $cbFras)
    {
        $impo = round((float) $impoCobro, 2);
        $cobrado = 0.0;
        foreach ($cbFras as $f) {
            $cobrado += (float) ($f['c1'] ?? 0);
        }
        $cobrado = round($cobrado, 2);

        if (($impo > 0 && $cobrado > $impo + 0.005)
            || ($impo == 0 && abs($cobrado) > 0.005)
            || ($impo < 0 && $cobrado < $impo - 0.005)) {
            return 'No coincide el importe del documento (' . number_format($impo, 2, ',', '.') . ' €) con la suma de facturas canceladas (' . number_format($cobrado, 2, ',', '.') . ' €). Revise los importes.';
        }
        return null;
    }

    /**
     * Construye el payload de campos Dcts de cobros para a_insert / a_update.
     */
    private function construirDatosCobro(cobrosRequest $request, $incluirId = false)
    {
        $cbFras = $this->parsearFacturasCanceladas($request->input('CB_FRAS', '[]'));
        $cbImpo = $request->input('CB_IMPO', '');
        $cbImpoVal = ($cbImpo === '' || $cbImpo === null) ? 0.0 : round((float) $cbImpo, 2);
        $cbGas = $request->input('CB_GAS', '');
        $cbGasVal = ($cbGas === '' || $cbGas === null) ? 0.0 : round((float) $cbGas, 2);

        $datos = [
            'tabla'   => 'cobros',
            'CB_CCL'  => $this->normalizarCodigo($request->input('CB_CCL', ''), 5),
            'CB_VD'   => $this->normalizarCodigo($request->input('CB_VD', ''), 2),
            'CB_FEC'  => trim((string) $request->input('CB_FEC', '')),
            'CB_VTO'  => trim((string) $request->input('CB_VTO', '')),
            'CB_DTO'  => trim((string) $request->input('CB_DTO', '')),
            'CB_TIPO' => trim((string) $request->input('CB_TIPO', 'T')),
            'CB_BAO'  => trim((string) $request->input('CB_BAO', '')),
            'CB_IMPO' => $cbImpoVal,
            'CB_FRAS' => $cbFras,
            'CB_FREM' => trim((string) $request->input('CB_FREM', '')),
            'CB_BAN'  => $this->normalizarCodigo($request->input('CB_BAN', ''), 2),
            'CB_EST'  => trim((string) $request->input('CB_EST', 'S')),
            'CB_NRM'  => trim((string) $request->input('CB_NRM', '')),
            'CB_GAS'  => $cbGasVal,
            'CB_FDV'  => trim((string) $request->input('CB_FDV', '')),
            'CB_CTG'  => trim((string) $request->input('CB_CTG', '')),
            'CB_OBS'  => $this->textoAListaGsBase($request->input('CB_OBS', '')),
            'CB_OBSC' => $this->textoAListaGsBase($request->input('CB_OBSC', '')),
            'CB_CON'  => trim((string) $request->input('CB_CON', '')),
            'CB_CDV'  => trim((string) $request->input('CB_CDV', '')),
            'CB_IMPG' => (int) $request->input('CB_IMPG', 0),
            'CB_OB'   => $this->normalizarCodigo($request->input('CB_OB', ''), 5),
            'CB_IV'   => $this->normalizarCodigo($request->input('CB_IV', ''), 5),
        ];

        if ($incluirId) {
            $datos['ID'] = trim((string) $request->input('id', ''));
        }

        return [$datos, $cbFras, $cbImpoVal];
    }

    /**
     * Formatea la respuesta de gsBase para flashear con withInput().
     */
    private function formatearRespuestaCobro($res, Request $request = null)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if ($clave === 'CB_OBS' || $clave === 'CB_OBSC') {
                $res[$clave] = $this->listaATexto($valor);
            } elseif (is_array($valor) || is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }

        // Conservar campos auxiliares de UI si gsBase no los devolvió
        if ($request !== null) {
            $auxiliares = ['CL_DENO', 'CL_POB', 'CL_TEL', 'VD_DENO', 'BA_DENO', 'CB_NOB', 'OB_JFO', 'JF_DENO', 'II_DENO'];
            foreach ($auxiliares as $campo) {
                if ((!isset($res[$campo]) || trim((string) $res[$campo]) === '') && trim((string) $request->input($campo, '')) !== '') {
                    $res[$campo] = trim((string) $request->input($campo, ''));
                }
            }
        }

        return $res;
    }

    /**
     * Ejecuta un a_select simple en gsBase y devuelve array asociativo.
     */
    private function selectGsBase(ConexGsbase $conex, $tabla, $campos, array $preguntas = [])
    {
        $payload = json_encode([
            'tabla'     => $tabla,
            'campos'    => $campos,
            'preguntas' => $preguntas,
        ]);
        $raw = $conex->request_gsBase('ws-web', 'a_select', $payload, false);
        $decoded = $this->jsonDecodeGsBase($raw);
        if (!is_array($decoded) || count($decoded) === 0) {
            return [];
        }
        if (!isset($decoded[0]) || !is_array($decoded[0])) {
            return [$decoded];
        }
        return $decoded;
    }

    /**
     * Muestra la vista Cartera Cobros.
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/cobros');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.cobros', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo cobro en gsBase.
     */
    public function insertarCobros(cobrosRequest $request)
    {
        list($datos, $cbFras, $cbImpoVal) = $this->construirDatosCobro($request, false);

        $errImporte = $this->validarImportesCobro($cbImpoVal, $cbFras);
        if ($errImporte !== null) {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('error', $errImporte);
            return redirect(session()->get('ruta_origen', '/cobros'))->withInput();
        }

        $conexGsbase = new ConexGsbase();

        // Validación de banco si fue informado (a_antes_grabar en cobros_client.py)
        if ($datos['CB_BAN'] !== '') {
            $bancos = $this->selectGsBase($conexGsbase, 'bancos', 'BA_DENO', [['0', '=', $datos['CB_BAN']]]);
            if (count($bancos) === 0) {
                $request->session()->put('accion', 'insertar');
                $request->session()->flash('error', 'El código de banco "' . $datos['CB_BAN'] . '" no existe en la tabla de bancos.');
                return redirect(session()->get('ruta_origen', '/cobros'))->withInput();
            }
        }

        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Cobro nº ' . $res['id'] . ' guardado satisfactoriamente.');
            $formatted = $this->formatearRespuestaCobro($res, $request);
            return redirect(session()->get('ruta_origen', '/cobros'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al guardar el cobro. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/cobros'))->withInput();
    }

    /**
     * Actualiza un cobro existente en gsBase.
     */
    public function actualizarCobros(cobrosRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el Nº de Cobro. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/cobros'));
        }

        list($datos, $cbFras, $cbImpoVal) = $this->construirDatosCobro($request, true);

        $errImporte = $this->validarImportesCobro($cbImpoVal, $cbFras);
        if ($errImporte !== null) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', $errImporte);
            return redirect(session()->get('ruta_origen', '/cobros'))->withInput();
        }

        $conexGsbase = new ConexGsbase();

        if ($datos['CB_BAN'] !== '') {
            $bancos = $this->selectGsBase($conexGsbase, 'bancos', 'BA_DENO', [['0', '=', $datos['CB_BAN']]]);
            if (count($bancos) === 0) {
                $request->session()->put('accion', 'actualizar');
                $request->session()->flash('error', 'El código de banco "' . $datos['CB_BAN'] . '" no existe en la tabla de bancos.');
                return redirect(session()->get('ruta_origen', '/cobros'))->withInput();
            }
        }

        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Cobro nº ' . $res['id'] . ' actualizado satisfactoriamente.');
            $formatted = $this->formatearRespuestaCobro($res, $request);
            return redirect(session()->get('ruta_origen', '/cobros'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al actualizar el cobro. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/cobros'))->withInput();
    }

    /**
     * Elimina un cobro validando las reglas Dcts (regla_borra) y a_antes_de_borrar.
     */
    public function borrarCobros(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el Nº de Cobro. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/cobros'));
        }

        $conexGsbase = new ConexGsbase();

        // Comprobar estado, remesa y contabilización en gsBase antes de borrar
        $regs = $this->selectGsBase($conexGsbase, 'cobros', 'CB_EST CB_NRM CB_CON', [['0', '=', $id]]);
        if (count($regs) > 0) {
            $reg = $regs[0];
            $est = trim((string) ($reg['CB_EST'] ?? ''));
            $nrm = trim((string) ($reg['CB_NRM'] ?? ''));
            $con = trim((string) ($reg['CB_CON'] ?? ''));

            if ($est !== '' && $est !== 'S') {
                $request->session()->put('accion', 'actualizar');
                $request->session()->flash('error', 'No puede eliminar un cobro cuyo estado sea distinto de "S - En cartera".');
                return redirect(session()->get('ruta_origen', '/cobros') . '?id=' . urlencode($id));
            }
            if ($nrm !== '') {
                $request->session()->put('accion', 'actualizar');
                $request->session()->flash('error', 'No puede eliminar un cobro incluido en la remesa nº ' . $nrm . '.');
                return redirect(session()->get('ruta_origen', '/cobros') . '?id=' . urlencode($id));
            }
            if ($con === 'S' || $con === 'E') {
                $request->session()->put('accion', 'actualizar');
                $request->session()->flash('error', 'No puede eliminar un cobro que ya está contabilizado (' . $con . ').');
                return redirect(session()->get('ruta_origen', '/cobros') . '?id=' . urlencode($id));
            }
        }

        $datos = json_encode(['tabla' => 'cobros', 'ID' => $id]);
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, true);

        if (trim((string) $res) === 'ok') {
            $request->session()->flash('message', 'Cobro nº ' . $id . ' eliminado satisfactoriamente.');
            $request->session()->put('accion', 'insertar');
        } else {
            $request->session()->flash('error', 'Hubo un problema al eliminar el cobro. Inténtelo otra vez.');
            $request->session()->put('accion', 'actualizar');
        }

        return redirect(session()->get('ruta_origen', '/cobros'));
    }

    /**
     * Devuelve facturas pendientes de cobro de un cliente (equivalente a a_genera en cobros_client.py).
     */
    public function facturasPendientesCliente(Request $request, $cdcl)
    {
        $cdcl = $this->normalizarCodigo($cdcl, 5);
        if ($cdcl === '') {
            return response()->json(['ok' => false, 'error' => 'Debe seleccionar un cliente.'], 422);
        }

        $conex = new ConexGsbase();
        $rows = $this->selectGsBase(
            $conex,
            'facturas-e',
            'FE_FEC FE_CCL FE_TTT FE_COB FE_PTE',
            [['FE_CCL', '=', $cdcl]]
        );

        $pendientes = [];
        foreach ($rows as $r) {
            $pte = round((float) ($r['FE_PTE'] ?? 0), 2);
            if (abs($pte) < 0.005) {
                continue;
            }
            $pendientes[] = [
                'id'     => (string) ($r['id'] ?? ''),
                'FE_FEC' => (string) ($r['FE_FEC'] ?? ''),
                'FE_TTT' => round((float) ($r['FE_TTT'] ?? 0), 2),
                'FE_COB' => round((float) ($r['FE_COB'] ?? 0), 2),
                'FE_PTE' => $pte,
            ];
        }

        usort($pendientes, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        return response()->json([
            'ok'       => true,
            'facturas' => $pendientes,
        ]);
    }

    /**
     * Enriquece un cobro cargado con:
     * - Fecha y pendiente real de cada factura en CB_FRAS (facturas-e)
     * - Obra (OB_DENO) y Jefe de Obra (OB_JFO, JF_DENO) según a_desp_leer en cobros_client.py
     * - Inmueble en venta (II_DENO en promo-in-ven)
     * - Banco (BA_DENO en bancos)
     */
    public function infoExtra(Request $request)
    {
        $conex = new ConexGsbase();

        $facturasIds = $request->input('facturas', []);
        if (is_string($facturasIds)) {
            $facturasIds = json_decode($facturasIds, true) ?: [];
        }
        $cbOb  = $this->normalizarCodigo($request->input('CB_OB', ''), 5);
        $cbIv  = $this->normalizarCodigo($request->input('CB_IV', ''), 5);
        $cbBan = $this->normalizarCodigo($request->input('CB_BAN', ''), 2);

        $res = [
            'ok'       => true,
            'facturas' => [],
            'obra'     => null,
            'inmueble' => null,
            'banco'    => null,
        ];

        // 1. Detalle real de facturas canceladas (FE_FEC, FE_PTE, FE_TTT, FE_CCL)
        if (is_array($facturasIds) && count($facturasIds) > 0) {
            $idsLimpios = array_values(array_unique(array_filter(array_map('trim', $facturasIds))));
            foreach ($idsLimpios as $nfr) {
                $fras = $this->selectGsBase($conex, 'facturas-e', 'FE_FEC FE_CCL FE_TTT FE_PTE', [['0', '=', $nfr]]);
                if (count($fras) > 0) {
                    $f = $fras[0];
                    $res['facturas'][$nfr] = [
                        'id'     => $nfr,
                        'FE_FEC' => (string) ($f['FE_FEC'] ?? ''),
                        'FE_CCL' => (string) ($f['FE_CCL'] ?? ''),
                        'FE_TTT' => round((float) ($f['FE_TTT'] ?? 0), 2),
                        'FE_PTE' => round((float) ($f['FE_PTE'] ?? 0), 2),
                    ];
                }
            }
        }

        // 2. Obra relacionada y Jefe de Obra (a_desp_leer en cobros_client.py)
        if ($cbOb !== '') {
            $obras = $this->selectGsBase($conex, 'obras', 'OB_DENO OB_JFO', [['0', '=', $cbOb]]);
            if (count($obras) > 0) {
                $ob = $obras[0];
                $obJfo = trim((string) ($ob['OB_JFO'] ?? ''));
                $jfDeno = '';
                if ($obJfo !== '') {
                    $vds = $this->selectGsBase($conex, 'vendedores', 'VD_DENO', [['0', '=', $obJfo]]);
                    if (count($vds) > 0) {
                        $jfDeno = (string) ($vds[0]['VD_DENO'] ?? '');
                    }
                }
                $res['obra'] = [
                    'CB_OB'   => $cbOb,
                    'CB_NOB'  => (string) ($ob['OB_DENO'] ?? ''),
                    'OB_JFO'  => $obJfo,
                    'JF_DENO' => $jfDeno,
                ];
            }
        }

        // 3. Inmueble en venta (promo-in-ven)
        if ($cbIv !== '') {
            $inms = $this->selectGsBase($conex, 'promo-in-ven', 'II_DENO', [['0', '=', $cbIv]]);
            if (count($inms) > 0) {
                $res['inmueble'] = [
                    'CB_IV'   => $cbIv,
                    'II_DENO' => (string) ($inms[0]['II_DENO'] ?? ''),
                ];
            }
        }

        // 4. Banco nuestro (bancos)
        if ($cbBan !== '') {
            $bcos = $this->selectGsBase($conex, 'bancos', 'BA_DENO', [['0', '=', $cbBan]]);
            if (count($bcos) > 0) {
                $res['banco'] = [
                    'CB_BAN'  => $cbBan,
                    'BA_DENO' => (string) ($bcos[0]['BA_DENO'] ?? ''),
                ];
            }
        }

        return response()->json($res);
    }
}
