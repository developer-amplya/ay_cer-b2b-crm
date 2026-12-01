<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\pagosRequest;
use App\Auth\ConexGsbase;

class pagosController extends Controller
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
     * Ejecuta un a_select en gsBase normalizando objeto único y lista de registros.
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
     * Convierte un textarea en lista de 1 columna [{c0: linea}, ...] para ws-web.
     */
    private function textoAListaGsBase($texto)
    {
        $texto = str_replace(["\r\n", "\r"], "\n", (string) $texto);
        if (trim($texto) === '') {
            return [];
        }
        $res = [];
        foreach (explode("\n", $texto) as $ln) {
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
     * Normaliza una rejilla 2 columnas (codigo | importe) como PG_FRAS, PG_LSPD, PG_LSAC, PG_LSLQ.
     */
    private function parsearGridCodigoImporte($raw)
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
            $cod = '';
            $impo = 0.0;
            if (isset($fila['c0'])) {
                $cod = trim((string) $fila['c0']);
                $impo = isset($fila['c1']) ? (float) $fila['c1'] : 0.0;
            } elseif (isset($fila['codigo'])) {
                $cod = trim((string) $fila['codigo']);
                $impo = isset($fila['importe']) ? (float) $fila['importe'] : 0.0;
            } elseif (isset($fila[0])) {
                $cod = trim((string) $fila[0]);
                $impo = count($fila) >= 3 ? (float) $fila[2] : (isset($fila[1]) ? (float) $fila[1] : 0.0);
            }

            $impo = round($impo, 2);
            if ($cod === '' || abs($impo) < 0.0001 || isset($vistos[$cod])) {
                continue;
            }
            $vistos[$cod] = true;
            $limpias[] = ['c0' => $cod, 'c1' => $impo];
        }

        return $limpias;
    }

    /**
     * Valida la regla a_compu_pagos de pagos_client.py.
     */
    private function validarImportesPago($impoPago, array $pgFras, array $pgLslq)
    {
        $impo = round((float) $impoPago, 2);

        $sumaFras = 0.0;
        foreach ($pgFras as $f) {
            $sumaFras += (float) ($f['c1'] ?? 0);
        }
        $sumaFras = round($sumaFras, 2);

        if (($impo > 0 && $sumaFras > $impo + 0.005)
            || ($impo == 0 && abs($sumaFras) > 0.005)
            || ($impo < 0 && $sumaFras < $impo - 0.005)) {
            return 'No coincide el importe del pago (' . number_format($impo, 2, ',', '.') . ' €) con la suma de facturas canceladas (' . number_format($sumaFras, 2, ',', '.') . ' €). Revise los importes.';
        }

        $sumaLiq = 0.0;
        foreach ($pgLslq as $l) {
            $sumaLiq += (float) ($l['c1'] ?? 0);
        }
        $sumaLiq = round($sumaLiq, 2);

        if (($impo > 0 && $sumaLiq > $impo + 0.005)
            || ($impo == 0 && abs($sumaLiq) > 0.005)
            || ($impo < 0 && $sumaLiq < $impo - 0.005)) {
            return 'No coincide el importe del pago (' . number_format($impo, 2, ',', '.') . ' €) con la suma de liquidaciones canceladas (' . number_format($sumaLiq, 2, ',', '.') . ' €). Revise los importes.';
        }

        return null;
    }

    /**
     * Construye el payload completo de campos Dcts de pagos para a_insert / a_update.
     */
    private function construirDatosPago(pagosRequest $request, $incluirId = false)
    {
        $pgFras = $this->parsearGridCodigoImporte($request->input('PG_FRAS', '[]'));
        $pgLspd = $this->parsearGridCodigoImporte($request->input('PG_LSPD', '[]'));
        $pgLsac = $this->parsearGridCodigoImporte($request->input('PG_LSAC', '[]'));
        $pgLslq = $this->parsearGridCodigoImporte($request->input('PG_LSLQ', '[]'));

        $pgImpoRaw = $request->input('PG_IMPO', '');
        $pgImpo = ($pgImpoRaw === '' || $pgImpoRaw === null) ? 0.0 : round((float) $pgImpoRaw, 2);
        $pgGfinRaw = $request->input('PG_GFIN', '');
        $pgGfin = ($pgGfinRaw === '' || $pgGfinRaw === null) ? 0.0 : round((float) $pgGfinRaw, 2);

        $pgTipo = trim((string) $request->input('PG_TIPO', 'X'));
        $pgEst  = trim((string) $request->input('PG_EST', 'N'));
        $pgBan  = $this->normalizarCodigo($request->input('PG_BAN', ''), 2);
        $pgFpg  = trim((string) $request->input('PG_FPG', ''));
        $pgFec  = trim((string) $request->input('PG_FEC', ''));
        $pgVto  = trim((string) $request->input('PG_VTO', ''));

        // Regla a_compu_pagos para efectivo (C)
        if ($pgTipo === 'C') {
            $pgEst = 'P';
            if ($pgBan === '') {
                $pgBan = '00';
            }
            if ($pgFpg === '') {
                $pgFpg = $pgFec !== '' ? $pgFec : date('d/m/Y');
            }
        }

        // Regla a_pagar: si estado es P y no hay fecha pago, asignar hoy; si no es P, vaciar fecha pago
        if ($pgEst === 'P' && $pgFpg === '') {
            $pgFpg = date('d/m/Y');
        } elseif ($pgEst !== 'P') {
            $pgFpg = '';
        }

        $pgUsu = trim((string) $request->input('PG_USU', ''));
        if (!$incluirId && $pgUsu === '' && Auth::check()) {
            $pgUsu = (string) (Auth::user()->nombre ?? Auth::user()->name ?? '');
        }

        $datos = [
            'tabla'   => 'pagos',
            'PG_CPR'  => $this->normalizarCodigo($request->input('PG_CPR', ''), 5),
            'PG_FEC'  => $pgFec,
            'PG_ALM'  => trim((string) $request->input('PG_ALM', '')),
            'PG_OBR'  => $this->normalizarCodigo($request->input('PG_OBR', ''), 5),
            'PG_VTO'  => $pgVto !== '' ? $pgVto : $pgFec,
            'PG_DTO'  => trim((string) $request->input('PG_DTO', '')),
            'PG_TIPO' => $pgTipo,
            'PG_BAN'  => $pgBan,
            'PG_USU'  => $pgUsu,
            'PG_IMPO' => $pgImpo,
            'PG_FRAS' => $pgFras,
            'PG_EST'  => $pgEst,
            'PG_FENV' => trim((string) $request->input('PG_FENV', '')),
            'PG_FPG'  => $pgFpg,
            'PG_NRM'  => trim((string) $request->input('PG_NRM', '')),
            'PG_OBS'  => $this->textoAListaGsBase($request->input('PG_OBS', '')),
            'PG_CON'  => trim((string) $request->input('PG_CON', '')),
            'PG_LSPD' => $pgLspd,
            'PG_LSAC' => $pgLsac,
            'PG_LSLQ' => $pgLslq,
            'PG_GFIN' => $pgGfin,
        ];

        if ($incluirId) {
            $datos['ID'] = trim((string) $request->input('id', ''));
        }

        return [$datos, $pgFras, $pgLslq, $pgImpo];
    }

    /**
     * Formatea la respuesta de gsBase para flashear con withInput().
     */
    private function formatearRespuestaPago($res, Request $request = null)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if ($clave === 'PG_OBS') {
                $res[$clave] = $this->listaATexto($valor);
            } elseif (is_array($valor) || is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }

        if ($request !== null) {
            foreach (['PR_DENO', 'PR_POB', 'PR_TEL', 'BA_DENO', 'BA_IBAN', 'BA_CUEN', 'OB_DENO'] as $campo) {
                if ((!isset($res[$campo]) || trim((string) $res[$campo]) === '') && trim((string) $request->input($campo, '')) !== '') {
                    $res[$campo] = trim((string) $request->input($campo, ''));
                }
            }
        }

        return $res;
    }

    /**
     * Muestra la vista Cartera Pagos.
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/pagos');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.pagos', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo pago en gsBase.
     */
    public function insertarPagos(pagosRequest $request)
    {
        list($datos, $pgFras, $pgLslq, $pgImpo) = $this->construirDatosPago($request, false);

        $errImporte = $this->validarImportesPago($pgImpo, $pgFras, $pgLslq);
        if ($errImporte !== null) {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('error', $errImporte);
            return redirect(session()->get('ruta_origen', '/pagos'))->withInput();
        }

        $conexGsbase = new ConexGsbase();

        // Validación de banco si fue informado (a_antes_grabar en pagos_client.py)
        if ($datos['PG_BAN'] !== '') {
            $bancos = $this->selectGsBase($conexGsbase, 'bancos', 'BA_DENO', [['0', '=', $datos['PG_BAN']]]);
            if (count($bancos) === 0) {
                $request->session()->put('accion', 'insertar');
                $request->session()->flash('error', 'El código de banco "' . $datos['PG_BAN'] . '" no existe en la tabla de bancos.');
                return redirect(session()->get('ruta_origen', '/pagos'))->withInput();
            }
        }

        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Pago nº ' . $res['id'] . ' guardado satisfactoriamente.');
            $formatted = $this->formatearRespuestaPago($res, $request);
            return redirect(session()->get('ruta_origen', '/pagos'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al guardar el pago. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/pagos'))->withInput();
    }

    /**
     * Actualiza un pago existente en gsBase.
     */
    public function actualizarPagos(pagosRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el Nº de Pago. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/pagos'));
        }

        list($datos, $pgFras, $pgLslq, $pgImpo) = $this->construirDatosPago($request, true);

        $errImporte = $this->validarImportesPago($pgImpo, $pgFras, $pgLslq);
        if ($errImporte !== null) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', $errImporte);
            return redirect(session()->get('ruta_origen', '/pagos'))->withInput();
        }

        $conexGsbase = new ConexGsbase();

        if ($datos['PG_BAN'] !== '') {
            $bancos = $this->selectGsBase($conexGsbase, 'bancos', 'BA_DENO', [['0', '=', $datos['PG_BAN']]]);
            if (count($bancos) === 0) {
                $request->session()->put('accion', 'actualizar');
                $request->session()->flash('error', 'El código de banco "' . $datos['PG_BAN'] . '" no existe en la tabla de bancos.');
                return redirect(session()->get('ruta_origen', '/pagos'))->withInput();
            }
        }

        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Pago nº ' . $res['id'] . ' actualizado satisfactoriamente.');
            $formatted = $this->formatearRespuestaPago($res, $request);
            return redirect(session()->get('ruta_origen', '/pagos'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al actualizar el pago. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/pagos'))->withInput();
    }

    /**
     * Elimina un pago validando regla_borra (PG_NRM y PG_CON = S).
     */
    public function borrarPagos(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el Nº de Pago. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/pagos'));
        }

        $conexGsbase = new ConexGsbase();

        // Comprobar regla_borra: PG_NRM PG_CON,=,S
        $regs = $this->selectGsBase($conexGsbase, 'pagos', 'PG_NRM PG_CON', [['0', '=', $id]]);
        if (count($regs) > 0) {
            $nrm = trim((string) ($regs[0]['PG_NRM'] ?? ''));
            $con = trim((string) ($regs[0]['PG_CON'] ?? ''));
            if ($nrm !== '') {
                $request->session()->put('accion', 'actualizar');
                $request->session()->flash('error', 'No puede eliminar el pago nº ' . $id . ' porque pertenece a la remesa nº ' . $nrm . '.');
                return redirect(session()->get('ruta_origen', '/pagos') . '?id=' . urlencode($id));
            }
            if ($con === 'S') {
                $request->session()->put('accion', 'actualizar');
                $request->session()->flash('error', 'No puede eliminar el pago nº ' . $id . ' porque ya está contabilizado.');
                return redirect(session()->get('ruta_origen', '/pagos') . '?id=' . urlencode($id));
            }
        }

        $datos = json_encode(['tabla' => 'pagos', 'ID' => $id]);
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, true);

        if (trim((string) $res) === 'ok') {
            $request->session()->flash('message', 'Pago nº ' . $id . ' eliminado satisfactoriamente.');
            $request->session()->put('accion', 'insertar');
        } else {
            $request->session()->flash('error', 'Hubo un problema al eliminar el pago. Inténtelo otra vez.');
            $request->session()->put('accion', 'actualizar');
        }

        return redirect(session()->get('ruta_origen', '/pagos'));
    }

    /**
     * Devuelve facturas recibidas pendientes de pago de un proveedor (equivale a a_genera en pagos_client.py).
     */
    public function facturasPendientesProveedor(Request $request, $cdcpr)
    {
        $cdcpr = $this->normalizarCodigo($cdcpr, 5);
        if ($cdcpr === '') {
            return response()->json(['ok' => false, 'error' => 'Debe seleccionar un proveedor.'], 422);
        }

        $conex = new ConexGsbase();
        $rows = $this->selectGsBase(
            $conex,
            'facturas-r',
            'FR_FEC FR_SUFA FR_CPR FR_TTT FR_PAG FR_PTE',
            [['FR_CPR', '=', $cdcpr]]
        );

        $pendientes = [];
        foreach ($rows as $r) {
            $pte = round((float) ($r['FR_PTE'] ?? 0), 2);
            if (abs($pte) < 0.005) {
                continue;
            }
            $pendientes[] = [
                'id'      => (string) ($r['id'] ?? ''),
                'FR_FEC'  => trim((string) ($r['FR_FEC'] ?? '')),
                'FR_SUFA' => trim((string) ($r['FR_SUFA'] ?? '')),
                'FR_TTT'  => round((float) ($r['FR_TTT'] ?? 0), 2),
                'FR_PAG'  => round((float) ($r['FR_PAG'] ?? 0), 2),
                'FR_PTE'  => $pte,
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
     * Enriquece un pago cargado con:
     * - Facturas recibidas (FR_FEC, FR_SUFA, FR_PTE, FR_TTT)
     * - Pedidos a proveedor (PP_FEC, PP_TTT)
     * - Albaranes de compra (AC_FEC, AC_TTT)
     * - Liquidaciones (LQ_FEC, LQ_PTE, LQ_TTT)
     * - Obra (OB_DENO) y Banco (BA_DENO, BA_IBAN, BA_CUEN)
     */
    public function infoExtra(Request $request)
    {
        $conex = new ConexGsbase();

        $parseIds = function ($val) {
            if (is_string($val)) {
                $val = json_decode($val, true) ?: [];
            }
            if (!is_array($val)) {
                return [];
            }
            return array_values(array_unique(array_filter(array_map('trim', $val))));
        };

        $frasIds = $parseIds($request->input('facturas', []));
        $pedsIds = $parseIds($request->input('pedidos', []));
        $albsIds = $parseIds($request->input('albaranes', []));
        $liqsIds = $parseIds($request->input('liquidaciones', []));
        $pgObr   = $this->normalizarCodigo($request->input('PG_OBR', ''), 5);
        $pgBan   = $this->normalizarCodigo($request->input('PG_BAN', ''), 2);

        $res = [
            'ok'            => true,
            'facturas'      => [],
            'pedidos'       => [],
            'albaranes'     => [],
            'liquidaciones' => [],
            'obra'          => null,
            'banco'         => null,
        ];

        foreach ($frasIds as $nfr) {
            $rows = $this->selectGsBase($conex, 'facturas-r', 'FR_FEC FR_SUFA FR_CPR FR_TTT FR_PTE', [['0', '=', $nfr]]);
            if (count($rows) > 0) {
                $f = $rows[0];
                $res['facturas'][$nfr] = [
                    'id'      => $nfr,
                    'FR_FEC'  => trim((string) ($f['FR_FEC'] ?? '')),
                    'FR_SUFA' => trim((string) ($f['FR_SUFA'] ?? '')),
                    'FR_CPR'  => trim((string) ($f['FR_CPR'] ?? '')),
                    'FR_TTT'  => round((float) ($f['FR_TTT'] ?? 0), 2),
                    'FR_PTE'  => round((float) ($f['FR_PTE'] ?? 0), 2),
                ];
            }
        }

        foreach ($pedsIds as $npd) {
            $rows = $this->selectGsBase($conex, 'pedidos_pr', 'PP_FEC PP_TTT', [['0', '=', $npd]]);
            if (count($rows) > 0) {
                $p = $rows[0];
                $res['pedidos'][$npd] = [
                    'id'     => $npd,
                    'PP_FEC' => trim((string) ($p['PP_FEC'] ?? '')),
                    'PP_TTT' => round((float) ($p['PP_TTT'] ?? 0), 2),
                ];
            }
        }

        foreach ($albsIds as $nac) {
            $rows = $this->selectGsBase($conex, 'alb-compra', 'AC_FEC AC_TTT', [['0', '=', $nac]]);
            if (count($rows) > 0) {
                $a = $rows[0];
                $res['albaranes'][$nac] = [
                    'id'     => $nac,
                    'AC_FEC' => trim((string) ($a['AC_FEC'] ?? '')),
                    'AC_TTT' => round((float) ($a['AC_TTT'] ?? 0), 2),
                ];
            }
        }

        foreach ($liqsIds as $nlq) {
            $rows = $this->selectGsBase($conex, 'liquidaciones', 'LQ_FEC LQ_PTE LQ_TTT', [['0', '=', $nlq]]);
            if (count($rows) > 0) {
                $l = $rows[0];
                $res['liquidaciones'][$nlq] = [
                    'id'     => $nlq,
                    'LQ_FEC' => trim((string) ($l['LQ_FEC'] ?? '')),
                    'LQ_PTE' => round((float) ($l['LQ_PTE'] ?? 0), 2),
                    'LQ_TTT' => round((float) ($l['LQ_TTT'] ?? 0), 2),
                ];
            }
        }

        if ($pgObr !== '') {
            $obras = $this->selectGsBase($conex, 'obras', 'OB_DENO', [['0', '=', $pgObr]]);
            if (count($obras) > 0) {
                $res['obra'] = [
                    'PG_OBR'  => $pgObr,
                    'OB_DENO' => trim((string) ($obras[0]['OB_DENO'] ?? '')),
                ];
            }
        }

        if ($pgBan !== '') {
            $bcos = $this->selectGsBase($conex, 'bancos', 'BA_DENO BA_IBAN BA_CUEN', [['0', '=', $pgBan]]);
            if (count($bcos) > 0) {
                $b = $bcos[0];
                $res['banco'] = [
                    'PG_BAN'  => $pgBan,
                    'BA_DENO' => trim((string) ($b['BA_DENO'] ?? '')),
                    'BA_IBAN' => trim((string) ($b['BA_IBAN'] ?? '')),
                    'BA_CUEN' => trim((string) ($b['BA_CUEN'] ?? '')),
                ];
            }
        }

        return response()->json($res);
    }

    /**
     * Lista pagos pendientes de pago (estado N o E, no contabilizados) para la pestaña Cambios Masivos.
     */
    public function listarPendientesMasivo(Request $request)
    {
        $conex = new ConexGsbase();
        $rows = $this->selectGsBase(
            $conex,
            'pagos',
            'PG_CPR PG_NMPR PG_FEC PG_VTO PG_TIPO PG_EST PG_IMPO PG_CON PG_NRM',
            []
        );

        $pendientes = [];
        foreach ($rows as $r) {
            $est = trim((string) ($r['PG_EST'] ?? ''));
            $con = trim((string) ($r['PG_CON'] ?? ''));
            if (!in_array($est, ['N', 'E'], true) || $con === 'S') {
                continue;
            }
            $pendientes[] = [
                'id'      => trim((string) ($r['id'] ?? '')),
                'PG_CPR'  => trim((string) ($r['PG_CPR'] ?? '')),
                'PG_NMPR' => trim((string) ($r['PG_NMPR'] ?? '')),
                'PG_FEC'  => trim((string) ($r['PG_FEC'] ?? '')),
                'PG_VTO'  => trim((string) ($r['PG_VTO'] ?? '')),
                'PG_TIPO' => trim((string) ($r['PG_TIPO'] ?? '')),
                'PG_EST'  => $est,
                'PG_IMPO' => round((float) ($r['PG_IMPO'] ?? 0), 2),
                'PG_NRM'  => trim((string) ($r['PG_NRM'] ?? '')),
            ];
        }

        usort($pendientes, function ($a, $b) {
            return strcmp($b['id'], $a['id']);
        });

        return response()->json(['ok' => true, 'pagos' => $pendientes]);
    }

    /**
     * Aplica cambio masivo de fecha de pago y estado = P (equivale a a_set_fecha_pago en pagos_server.py).
     */
    public function cambioMasivo(Request $request)
    {
        $fecha = trim((string) $request->input('fecha_pago', ''));
        if (!preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fecha)) {
            return response()->json(['ok' => false, 'error' => 'Debe indicar una fecha de pago válida (dd/mm/aaaa).'], 422);
        }

        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = json_decode($ids, true) ?: [];
        }
        if (!is_array($ids) || count($ids) === 0) {
            return response()->json(['ok' => false, 'error' => 'Seleccione al menos un pago para actualizar.'], 422);
        }

        $conex = new ConexGsbase();
        $actualizados = 0;
        $errores = [];

        foreach ($ids as $idRaw) {
            $id = trim((string) $idRaw);
            if ($id === '') {
                continue;
            }
            $regs = $this->selectGsBase($conex, 'pagos', 'PG_EST PG_CON', [['0', '=', $id]]);
            if (count($regs) === 0) {
                $errores[] = 'Pago ' . $id . ': no encontrado.';
                continue;
            }
            $est = trim((string) ($regs[0]['PG_EST'] ?? ''));
            $con = trim((string) ($regs[0]['PG_CON'] ?? ''));
            if ($con === 'S') {
                $errores[] = 'Pago ' . $id . ': ya está contabilizado.';
                continue;
            }
            if ($est === 'P') {
                $errores[] = 'Pago ' . $id . ': ya estaba en estado Pagado.';
                continue;
            }

            $payload = json_encode([
                'tabla'  => 'pagos',
                'ID'     => $id,
                'PG_EST' => 'P',
                'PG_FPG' => $fecha,
            ]);
            $resRaw = $conex->request_gsBase('ws-web', 'a_update', $payload, true);
            $decoded = $this->jsonDecodeGsBase($resRaw);
            if (is_array($decoded) && (isset($decoded['id']) || (isset($decoded[0]) && is_array($decoded[0])))) {
                $actualizados++;
            } else {
                $errores[] = 'Pago ' . $id . ': no se pudo actualizar en gsBase.';
            }
        }

        return response()->json([
            'ok'           => true,
            'actualizados' => $actualizados,
            'errores'      => $errores,
        ]);
    }
}
