<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\prtesoreriaRequest;
use App\Auth\ConexGsbase;

class prtesoreriaController extends Controller
{
    private const MESES = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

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

    private function fechaAIso($fecha)
    {
        $fecha = trim((string) $fecha);
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $fecha, $m)) {
            return $m[3] . '-' . $m[2] . '-' . $m[1];
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $fecha)) {
            return $fecha;
        }
        return '';
    }

    private function isoAFechaEs($iso)
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string) $iso, $m)) {
            return $m[3] . '/' . $m[2] . '/' . $m[1];
        }
        return (string) $iso;
    }

    /**
     * Ajusta una lista de vencimientos [[fecha, impo], ...] descontando lo ya cobrado/pagado
     * (equivalente a cancela_importe en rs-tesoreria_server.py).
     */
    private function cancelaImporte(array $vtos, $saldo)
    {
        $saldo = (float) $saldo;
        $res = [];
        foreach ($vtos as $ln) {
            if (!is_array($ln) || count($ln) < 2) {
                continue;
            }
            $fec = trim((string) $ln[0]);
            $impo = round((float) $ln[1], 2);
            if ($saldo > 0 && $impo > 0) {
                if ($impo <= $saldo) {
                    $saldo = round($saldo - $impo, 2);
                    $impo = 0.0;
                } else {
                    $impo = round($impo - $saldo, 2);
                    $saldo = 0.0;
                }
            }
            if (abs($impo) >= 0.005) {
                $res[] = [$fec, $impo];
            }
        }
        return $res;
    }

    /**
     * Obtiene lista de bancos con saldo inicial, límite de riesgo y flag BA_MTD.
     */
    private function obtenerBancos(ConexGsbase $conex)
    {
        $rows = $this->selectGsBase($conex, 'bancos', 'BA_DENO BA_SIE BA_RIES BA_MTD', []);
        $bancos = [
            [
                'id'            => '',
                'deno'          => 'Sin Asignar',
                'saldo_inicial' => 0.0,
                'riesgo'        => 0.0,
                'visible'       => true,
            ],
        ];
        foreach ($rows as $r) {
            $id = trim((string) ($r['id'] ?? ''));
            if ($id === '') {
                continue;
            }
            $mtd = strtoupper(trim((string) ($r['BA_MTD'] ?? 'S')));
            $bancos[] = [
                'id'            => $id,
                'deno'          => trim((string) ($r['BA_DENO'] ?? ('Banco ' . $id))),
                'saldo_inicial' => round((float) ($r['BA_SIE'] ?? 0), 2),
                'riesgo'        => round((float) ($r['BA_RIES'] ?? 0), 2),
                'visible'       => ($mtd !== 'N'),
            ];
        }
        return $bancos;
    }

    /**
     * Muestra la pantalla Previsión Tesorería (rs-tesoreria).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/prtesoreria');

        $conex = new ConexGsbase();
        $bancos = $this->obtenerBancos($conex);

        $desde_defecto = date('d/m/Y');
        $hasta_defecto = date('d/m/Y', strtotime('+60 days'));

        return view('layouts.prtesoreria', compact('bancos', 'desde_defecto', 'hasta_defecto'));
    }

    /**
     * Recalcula la Previsión de Tesorería (equivalente a a_recalcula de rs-tesoreria_server.py).
     */
    public function recalcularPrtesoreria(prtesoreriaRequest $request)
    {
        $desdeStr = trim((string) $request->input('desde_fecha', date('d/m/Y')));
        $hastaStr = trim((string) $request->input('hasta_fecha', date('d/m/Y', strtotime('+60 days'))));
        $desdeIso = $this->fechaAIso($desdeStr);
        $hastaIso = $this->fechaAIso($hastaStr);

        if ($desdeIso !== '' && $hastaIso !== '' && $hastaIso < $desdeIso) {
            return response()->json([
                'ok'    => false,
                'error' => 'La fecha hasta debe ser igual o posterior a la fecha desde.',
            ], 422);
        }

        $chkPvob     = filter_var($request->input('chk_pvob', false), FILTER_VALIDATE_BOOLEAN);
        $chkCierto   = filter_var($request->input('chk_cierto', true), FILTER_VALIDATE_BOOLEAN);
        $chkFlexible = filter_var($request->input('chk_flexible', true), FILTER_VALIDATE_BOOLEAN);
        $chkAcumular = filter_var($request->input('chk_acumular', false), FILTER_VALIDATE_BOOLEAN);
        $chkSinNom   = filter_var($request->input('chk_sin_nom', false), FILTER_VALIDATE_BOOLEAN);

        $obrasRaw = trim((string) $request->input('obras', ''));
        $obrasFiltro = [];
        if ($obrasRaw !== '') {
            foreach (preg_split('/[,\s;?]+/', $obrasRaw) as $ob) {
                $ob = trim($ob);
                if ($ob !== '') {
                    if (ctype_digit($ob) && strlen($ob) < 5) {
                        $ob = str_pad($ob, 5, '0', STR_PAD_LEFT);
                    }
                    $obrasFiltro[$ob] = true;
                }
            }
        }
        $hayFiltroObras = count($obrasFiltro) > 0;

        $conex = new ConexGsbase();
        $bancosBase = $this->obtenerBancos($conex);

        // Aplicar overrides enviados por la pestaña Bancos (saldo_inicial simulado y visible S/N)
        $cfgRaw = $request->input('bancos_config', '');
        $cfgMap = [];
        if (is_string($cfgRaw) && trim($cfgRaw) !== '') {
            $decodedCfg = json_decode($cfgRaw, true);
            if (is_array($decodedCfg)) {
                foreach ($decodedCfg as $item) {
                    if (is_array($item) && array_key_exists('id', $item)) {
                        $cfgMap[(string) $item['id']] = $item;
                    }
                }
            }
        }

        $bancos = [];
        $bancoMap = [];
        foreach ($bancosBase as $b) {
            $bid = (string) $b['id'];
            if (isset($cfgMap[$bid])) {
                if (isset($cfgMap[$bid]['saldo_inicial']) && is_numeric($cfgMap[$bid]['saldo_inicial'])) {
                    $b['saldo_inicial'] = round((float) $cfgMap[$bid]['saldo_inicial'], 2);
                }
                if (isset($cfgMap[$bid]['visible'])) {
                    $b['visible'] = (bool) $cfgMap[$bid]['visible'];
                }
            }
            $b['mov_periodo'] = 0.0;
            $b['mov_previo']  = 0.0;
            $b['saldo_final'] = $b['saldo_inicial'];
            $bancos[] = $b;
            $bancoMap[$bid] = $b['deno'];
        }

        $visibleIds = [];
        foreach ($bancos as $b) {
            if ($b['visible']) {
                $visibleIds[(string) $b['id']] = true;
            }
        }

        // Acumulador por fecha ISO y lista de movimientos detalle
        $porFecha = [];   // [iso => [bancoId => neto]]
        $detalles = [];   // lista de movimientos dentro del rango [desdeIso, hastaIso]
        $previoPorBanco = []; // movimientos anteriores a desdeIso (para saldo acumulado)

        $registrar = function ($origen, $docId, $fechaStr, $bcoId, $concepto, $debe, $haber, $tipo, $estado, $url = '') use (
            &$porFecha, &$detalles, &$previoPorBanco, $desdeIso, $hastaIso, $bancoMap, $visibleIds, $chkAcumular
        ) {
            $iso = $this->fechaAIso($fechaStr);
            if ($iso === '') {
                return;
            }
            $debe = round((float) $debe, 2);
            $haber = round((float) $haber, 2);
            if (abs($debe) < 0.005 && abs($haber) < 0.005) {
                return;
            }
            $neto = round($debe - $haber, 2);

            $bcoNorm = trim((string) $bcoId);
            if (!isset($bancoMap[$bcoNorm])) {
                $bcoNorm = '';
            }
            // Si el banco está oculto en la configuración, no lo incluimos en el cálculo
            if (count($visibleIds) > 0 && !isset($visibleIds[$bcoNorm])) {
                return;
            }

            if ($desdeIso !== '' && $iso < $desdeIso) {
                if ($chkAcumular) {
                    $previoPorBanco[$bcoNorm] = round(($previoPorBanco[$bcoNorm] ?? 0.0) + $neto, 2);
                }
                return;
            }
            if ($hastaIso !== '' && $iso > $hastaIso) {
                return;
            }

            if (!isset($porFecha[$iso])) {
                $porFecha[$iso] = [];
            }
            $porFecha[$iso][$bcoNorm] = round(($porFecha[$iso][$bcoNorm] ?? 0.0) + $neto, 2);

            $detalles[] = [
                'origen'          => $origen,
                'documento'       => (string) $docId,
                'vencimiento'     => $this->isoAFechaEs($iso),
                'vencimiento_iso' => $iso,
                'banco'           => $bcoNorm,
                'banco_deno'      => $bancoMap[$bcoNorm] ?? 'Sin Asignar',
                'concepto'        => trim((string) $concepto),
                'debe'            => $debe,
                'haber'           => $haber,
                'neto'            => $neto,
                'tipo'            => $tipo,
                'estado'          => (string) $estado,
                'url'             => $url,
            ];
        };

        // 1. CARTERA DE COBROS (Cierto + Flexible)
        if ($chkCierto || $chkFlexible) {
            $cobros = $this->selectGsBase($conex, 'cobros', 'CB_VTO CB_IMPO CB_BAN CB_TIPO CB_EST CB_OB CB_NMCL', []);
            $tiposCiertoCb = ['P', 'E', 'T', 'R', 'L', 'C', 'J', 'X'];
            foreach ($cobros as $c) {
                $est = trim((string) ($c['CB_EST'] ?? ''));
                if (!in_array($est, ['R', 'E', 'S'], true)) {
                    continue;
                }
                if ($hayFiltroObras) {
                    $ob = trim((string) ($c['CB_OB'] ?? ''));
                    if (!isset($obrasFiltro[$ob])) {
                        continue;
                    }
                }
                $tp = trim((string) ($c['CB_TIPO'] ?? ''));
                $esCierto = in_array($tp, $tiposCiertoCb, true);
                if ($esCierto && !$chkCierto) {
                    continue;
                }
                if (!$esCierto && !$chkFlexible) {
                    continue;
                }
                $id = trim((string) ($c['id'] ?? ''));
                $nmcl = trim((string) ($c['CB_NMCL'] ?? ''));
                $registrar(
                    'cobros',
                    $id,
                    $c['CB_VTO'] ?? '',
                    $c['CB_BAN'] ?? '',
                    'Cartera Cobros' . ($nmcl !== '' ? (' · ' . $nmcl) : ''),
                    (float) ($c['CB_IMPO'] ?? 0),
                    0.0,
                    $esCierto ? 'Cierto' : 'Flexible',
                    $est,
                    '/cobros?id=' . urlencode($id)
                );
            }
        }

        // 2. CARTERA DE PAGOS (Cierto + Flexible)
        if ($chkCierto || $chkFlexible) {
            $pagos = $this->selectGsBase($conex, 'pagos', 'PG_VTO PG_FPG PG_IMPO PG_BAN PG_TIPO PG_EST PG_OBR PG_NMPR', []);
            $tiposCiertoPg = ['P', 'E', 'T', 'R', 'C', 'J'];
            foreach ($pagos as $p) {
                if ($hayFiltroObras) {
                    $ob = trim((string) ($p['PG_OBR'] ?? ''));
                    if (!isset($obrasFiltro[$ob])) {
                        continue;
                    }
                }
                $tp = trim((string) ($p['PG_TIPO'] ?? ''));
                $est = trim((string) ($p['PG_EST'] ?? ''));

                // Reglas exactas de getObtenCarteraPagos en rs-tesoreria_server.py
                $esCierto = in_array($tp, $tiposCiertoPg, true) && !($tp === 'P' && $est === 'N');
                if ($esCierto && !$chkCierto) {
                    continue;
                }
                if (!$esCierto && !$chkFlexible) {
                    continue;
                }

                $fecPago = trim((string) ($p['PG_FPG'] ?? ''));
                if ($fecPago === '') {
                    $fecPago = trim((string) ($p['PG_VTO'] ?? ''));
                }
                $id = trim((string) ($p['id'] ?? ''));
                $nmpr = trim((string) ($p['PG_NMPR'] ?? ''));
                $registrar(
                    'pagos',
                    $id,
                    $fecPago,
                    $p['PG_BAN'] ?? '',
                    'Cartera Pagos' . ($nmpr !== '' ? (' · ' . $nmpr) : ''),
                    0.0,
                    (float) ($p['PG_IMPO'] ?? 0),
                    $esCierto ? 'Cierto' : 'Flexible',
                    $est,
                    '/pagos?id=' . urlencode($id)
                );
            }
        }

        // 3. MOVIMIENTOS CAJA/BANCOS, FACTURAS DE GASTOS Y REMESAS DE NÓMINAS (Cierto)
        if ($chkCierto) {
            // 3a. Movimientos Caja-Banco (sin filtro obra)
            if (!$hayFiltroObras) {
                $mvs = $this->selectGsBase($conex, 'mvcaja', 'MV_FEC MV_IMPO MV_BAO MV_BAD MV_CTO', []);
                foreach ($mvs as $mv) {
                    $id = trim((string) ($mv['id'] ?? ''));
                    $fec = $mv['MV_FEC'] ?? '';
                    $impo = (float) ($mv['MV_IMPO'] ?? 0);
                    $cto = trim((string) ($mv['MV_CTO'] ?? ''));
                    $lbl = 'Movimiento Caja/Banco' . ($cto !== '' ? (' · ' . $cto) : '');
                    $url = '/mvcaja?id=' . urlencode($id);

                    $registrar('mvcaja', $id, $fec, $mv['MV_BAO'] ?? '', $lbl . ' (Salida)', 0.0, $impo, 'Cierto', '', $url);
                    $registrar('mvcaja', $id, $fec, $mv['MV_BAD'] ?? '', $lbl . ' (Entrada)', $impo, 0.0, 'Cierto', '', $url);
                }
            }

            // 3b. Facturas de Gastos
            $gastos = $this->selectGsBase($conex, 'gastos', 'GA_FEC GA_TTF GA_BAN GA_OBRA GA_CTO GA_SUFA', []);
            foreach ($gastos as $g) {
                if ($hayFiltroObras) {
                    $ob = trim((string) ($g['GA_OBRA'] ?? ''));
                    if (!isset($obrasFiltro[$ob])) {
                        continue;
                    }
                }
                $id = trim((string) ($g['id'] ?? ''));
                $cto = trim((string) ($g['GA_CTO'] ?? ($g['GA_SUFA'] ?? '')));
                $registrar(
                    'gastos',
                    $id,
                    $g['GA_FEC'] ?? '',
                    $g['GA_BAN'] ?? '',
                    'Factura de Gastos' . ($cto !== '' ? (' · ' . $cto) : ''),
                    0.0,
                    (float) ($g['GA_TTF'] ?? 0),
                    'Cierto',
                    ''
                );
            }

            // 3c. Remesas de Nóminas (pagos-trab) salvo que se marque Evitar Remesas Nóminas
            if (!$chkSinNom && !$hayFiltroObras) {
                $nomTipos = [
                    'LQ' => 'Líquido',
                    'SS' => 'Seg. Social',
                    'IR' => 'I.R.P.F.',
                    'EX' => 'Paga Extra',
                    'IN' => 'Indemnización',
                    'EF' => 'Efectivo',
                ];
                $noms = $this->selectGsBase($conex, 'pagos-trab', 'PJ_VTO PJ_TTT PJ_BCO PJ_TIPO PJ_REF', []);
                foreach ($noms as $n) {
                    $id = trim((string) ($n['id'] ?? ''));
                    $tp = trim((string) ($n['PJ_TIPO'] ?? ''));
                    $txt = 'Remesa Nómina ' . ($nomTipos[$tp] ?? $tp);
                    $registrar(
                        'pagos-trab',
                        $id,
                        $n['PJ_VTO'] ?? '',
                        $n['PJ_BCO'] ?? '',
                        $txt,
                        0.0,
                        (float) ($n['PJ_TTT'] ?? 0),
                        'Cierto',
                        ''
                    );
                }
            }
        }

        // 4. FACTURAS EMITIDAS Y RECIBIDAS PENDIENTES SIN DOCUMENTO (Flexible)
        if ($chkFlexible) {
            // 4a. Facturas Emitidas pendientes (FE_PTE != 0)
            $frasE = $this->selectGsBase($conex, 'facturas-e', 'FE_FEC FE_VTOS FE_COB FE_PTE FE_OBR FE_NMCL', []);
            foreach ($frasE as $fe) {
                $pte = round((float) ($fe['FE_PTE'] ?? 0), 2);
                if (abs($pte) < 0.005) {
                    continue;
                }
                if ($hayFiltroObras) {
                    $ob = trim((string) ($fe['FE_OBR'] ?? ''));
                    if (!isset($obrasFiltro[$ob])) {
                        continue;
                    }
                }
                $id = trim((string) ($fe['id'] ?? ''));
                $nmcl = trim((string) ($fe['FE_NMCL'] ?? ''));
                $vtos = is_array($fe['FE_VTOS'] ?? null) ? $fe['FE_VTOS'] : [];
                $vtosPte = count($vtos) > 0
                    ? $this->cancelaImporte($vtos, (float) ($fe['FE_COB'] ?? 0))
                    : [[$fe['FE_FEC'] ?? '', $pte]];

                foreach ($vtosPte as $v) {
                    $registrar(
                        'facturas-e',
                        $id,
                        $v[0],
                        '',
                        'Factura Venta Pte.' . ($nmcl !== '' ? (' · ' . $nmcl) : ''),
                        $v[1],
                        0.0,
                        'Flexible',
                        ''
                    );
                }
            }

            // 4b. Facturas Recibidas pendientes (FR_PTE != 0)
            $frasR = $this->selectGsBase($conex, 'facturas-r', 'FR_FEC FR_VTOS FR_PAG FR_PTE FR_OBRA FR_BCO FR_NMPR FR_SUFA', []);
            foreach ($frasR as $fr) {
                $pte = round((float) ($fr['FR_PTE'] ?? 0), 2);
                if (abs($pte) < 0.005) {
                    continue;
                }
                if ($hayFiltroObras) {
                    $ob = trim((string) ($fr['FR_OBRA'] ?? ''));
                    if (!isset($obrasFiltro[$ob])) {
                        continue;
                    }
                }
                $id = trim((string) ($fr['id'] ?? ''));
                $nmpr = trim((string) ($fr['FR_NMPR'] ?? ''));
                $vtos = is_array($fr['FR_VTOS'] ?? null) ? $fr['FR_VTOS'] : [];
                $vtosPte = count($vtos) > 0
                    ? $this->cancelaImporte($vtos, (float) ($fr['FR_PAG'] ?? 0))
                    : [[$fr['FR_FEC'] ?? '', $pte]];

                foreach ($vtosPte as $v) {
                    $registrar(
                        'facturas-r',
                        $id,
                        $v[0],
                        $fr['FR_BCO'] ?? '',
                        'Factura Compra Pte.' . ($nmpr !== '' ? (' · ' . $nmpr) : ''),
                        0.0,
                        $v[1],
                        'Flexible',
                        ''
                    );
                }
            }
        }

        // 5. PREVISIÓN DE OBRA (Albaranes de compra sin factura con salida a obra + OB_PVOB)
        if ($chkPvob) {
            // 5a. Albaranes de compra ejecutados sin factura
            $albs = $this->selectGsBase($conex, 'alb-compra', 'AC_FEC AC_TSO AC_FRA AC_VTOS AC_BCO AC_OBR AC_NMPR AC_PTE', []);
            foreach ($albs as $ac) {
                if (trim((string) ($ac['AC_TSO'] ?? '')) === '' || trim((string) ($ac['AC_FRA'] ?? '')) !== '') {
                    continue;
                }
                if ($hayFiltroObras) {
                    $ob = trim((string) ($ac['AC_OBR'] ?? ''));
                    if (!isset($obrasFiltro[$ob])) {
                        continue;
                    }
                }
                $id = trim((string) ($ac['id'] ?? ''));
                $nmpr = trim((string) ($ac['AC_NMPR'] ?? ''));
                $vtos = is_array($ac['AC_VTOS'] ?? null) ? $ac['AC_VTOS'] : [];
                if (count($vtos) === 0 && abs((float) ($ac['AC_PTE'] ?? 0)) >= 0.005) {
                    $vtos = [[$ac['AC_FEC'] ?? '', (float) $ac['AC_PTE']]];
                }
                foreach ($vtos as $v) {
                    if (!is_array($v) || count($v) < 2) {
                        continue;
                    }
                    $registrar(
                        'alb-compra',
                        $id,
                        $v[0],
                        $ac['AC_BCO'] ?? '',
                        'Albarán Compra Sin Fra.' . ($nmpr !== '' ? (' · ' . $nmpr) : ''),
                        0.0,
                        (float) $v[1],
                        'Previsión Obra',
                        ''
                    );
                }
            }

            // 5b. Previsiones del jefe de obra (OB_PVOB)
            $obrasRows = $this->selectGsBase($conex, 'obras', 'OB_DENO OB_PVOB', []);
            foreach ($obrasRows as $ob) {
                $obId = trim((string) ($ob['id'] ?? ''));
                if ($hayFiltroObras && !isset($obrasFiltro[$obId])) {
                    continue;
                }
                $pvob = $ob['OB_PVOB'] ?? [];
                if (!is_array($pvob) || count($pvob) === 0) {
                    continue;
                }
                $obDeno = trim((string) ($ob['OB_DENO'] ?? ('Obra ' . $obId)));
                foreach ($pvob as $ln) {
                    if (!is_array($ln)) {
                        continue;
                    }
                    // Buscar la fecha dd/mm/yyyy y el coste en la fila de OB_PVOB (tolerante a columnas insertadas por set_clave_ajena)
                    $fecVto = '';
                    $impoPrev = 0.0;
                    $bcoPrev = '';
                    foreach ($ln as $val) {
                        $s = is_scalar($val) ? trim((string) $val) : '';
                        if ($fecVto === '' && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $s)) {
                            $fecVto = $s;
                        } elseif ($impoPrev == 0.0 && is_numeric($val) && abs((float) $val) >= 0.01 && !preg_match('/^0\d+$/', $s)) {
                            $impoPrev = (float) $val;
                        }
                    }
                    if ($fecVto !== '' && abs($impoPrev) >= 0.005) {
                        $registrar(
                            'obras',
                            $obId,
                            $fecVto,
                            $bcoPrev,
                            'Previsión Obra · ' . $obDeno,
                            0.0,
                            $impoPrev,
                            'Previsión Obra',
                            ''
                        );
                    }
                }
            }
        }

        // Ordenar fechas y detalles cronológicamente
        ksort($porFecha);
        usort($detalles, function ($a, $b) {
            $cmp = strcmp($a['vencimiento_iso'], $b['vencimiento_iso']);
            if ($cmp !== 0) {
                return $cmp;
            }
            return strcmp($a['documento'], $b['documento']);
        });

        // Bancos visibles ordenados
        $bancosVisibles = array_values(array_filter($bancos, function ($b) {
            return $b['visible'];
        }));

        // Construir matriz G1 con subtotales por mes y acumulados (set_acumulados_mes)
        $acumMes = [];
        $acumSaldo = [];
        $saldoAnterior = [];
        foreach ($bancosVisibles as $b) {
            $bid = (string) $b['id'];
            $ini = round($b['saldo_inicial'] + ($previoPorBanco[$bid] ?? 0.0), 2);
            $saldoAnterior[$bid] = $ini;
            $acumMes[$bid] = $ini;
            $acumSaldo[$bid] = $ini;
        }

        $filas = [];
        if ($chkAcumular) {
            $totAnt = round(array_sum($saldoAnterior), 2);
            $filas[] = [
                'tipo'        => 'saldo_inicial',
                'fecha'       => '',
                'fecha_iso'   => '',
                'descripcion' => 'Saldo Anterior',
                'valores'     => $saldoAnterior,
                'total'       => $totAnt,
            ];
        }

        $mesActual = null;
        $anioActual = null;
        foreach ($porFecha as $iso => $mapaBcos) {
            $anio = (int) substr($iso, 0, 4);
            $mes  = (int) substr($iso, 5, 2);

            if ($mesActual !== null && ($anio !== $anioActual || $mes !== $mesActual)) {
                $filas[] = [
                    'tipo'        => 'subtotal_mes',
                    'fecha'       => '',
                    'fecha_iso'   => '',
                    'descripcion' => 'Total ' . (self::MESES[$mesActual] ?? $mesActual) . ' ' . $anioActual,
                    'valores'     => $acumMes,
                    'total'       => round(array_sum($acumMes), 2),
                ];
            }
            $anioActual = $anio;
            $mesActual = $mes;

            $valsFila = [];
            foreach ($bancosVisibles as $b) {
                $bid = (string) $b['id'];
                $mov = round((float) ($mapaBcos[$bid] ?? 0.0), 2);
                $acumMes[$bid] = round($acumMes[$bid] + $mov, 2);
                $acumSaldo[$bid] = round($acumSaldo[$bid] + $mov, 2);
                $valsFila[$bid] = $chkAcumular ? $acumSaldo[$bid] : $mov;
            }

            $filas[] = [
                'tipo'        => 'dia',
                'fecha'       => $this->isoAFechaEs($iso),
                'fecha_iso'   => $iso,
                'descripcion' => (self::MESES[$mes] ?? '') . ' ' . $anio,
                'valores'     => $valsFila,
                'total'       => round(array_sum($valsFila), 2),
            ];
        }

        if ($mesActual !== null) {
            $filas[] = [
                'tipo'        => 'subtotal_mes',
                'fecha'       => '',
                'fecha_iso'   => '',
                'descripcion' => 'Total ' . (self::MESES[$mesActual] ?? $mesActual) . ' ' . $anioActual,
                'valores'     => $acumMes,
                'total'       => round(array_sum($acumMes), 2),
            ];
        }

        if ($chkAcumular && count($porFecha) > 0) {
            $filas[] = [
                'tipo'        => 'saldo_final',
                'fecha'       => '',
                'fecha_iso'   => '',
                'descripcion' => 'Saldo a Fecha (' . $hastaStr . ')',
                'valores'     => $acumSaldo,
                'total'       => round(array_sum($acumSaldo), 2),
            ];
        }

        // KPIs globales y actualización de saldos por banco
        $totEntradas = 0.0;
        $totSalidas = 0.0;
        $movPorBanco = [];
        foreach ($detalles as $d) {
            $totEntradas += $d['debe'];
            $totSalidas += $d['haber'];
            $bid = (string) $d['banco'];
            $movPorBanco[$bid] = round(($movPorBanco[$bid] ?? 0.0) + $d['neto'], 2);
        }
        $totEntradas = round($totEntradas, 2);
        $totSalidas  = round($totSalidas, 2);
        $flujoNeto   = round($totEntradas - $totSalidas, 2);

        $saldoIniTotal = 0.0;
        foreach ($bancos as &$b) {
            $bid = (string) $b['id'];
            $b['mov_previo']  = round($previoPorBanco[$bid] ?? 0.0, 2);
            $b['mov_periodo'] = round($movPorBanco[$bid] ?? 0.0, 2);
            $b['saldo_final'] = round($b['saldo_inicial'] + $b['mov_previo'] + $b['mov_periodo'], 2);
            if ($b['visible']) {
                $saldoIniTotal += $b['saldo_inicial'] + $b['mov_previo'];
            }
        }
        unset($b);
        $saldoIniTotal = round($saldoIniTotal, 2);

        return response()->json([
            'ok'             => true,
            'desde_fecha'    => $desdeStr,
            'hasta_fecha'    => $hastaStr,
            'acumular'       => $chkAcumular,
            'bancos'         => $bancos,
            'bancos_visibles'=> $bancosVisibles,
            'filas'          => $filas,
            'detalles'       => $detalles,
            'kpis'           => [
                'saldo_inicial' => $saldoIniTotal,
                'entradas'      => $totEntradas,
                'salidas'       => $totSalidas,
                'flujo_neto'    => $flujoNeto,
                'saldo_final'   => round($saldoIniTotal + $flujoNeto, 2),
                'movimientos'   => count($detalles),
            ],
        ]);
    }
}
