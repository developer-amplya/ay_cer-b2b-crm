<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Auth\ConexGsbase;

class obrasVisorGlobalController extends Controller
{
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
     * Repara cadenas con doble conversión UTF-8/ISO-8859-1 procedentes de gsBase.
     */
    private function repararCadenas($datos)
    {
        if (is_string($datos)) {
            if (str_contains($datos, 'Ã') || str_contains($datos, 'Â')) {
                return mb_convert_encoding($datos, 'ISO-8859-1', 'UTF-8');
            }
            return $datos;
        }
        if (is_array($datos)) {
            foreach ($datos as $k => $v) {
                $datos[$k] = $this->repararCadenas($v);
            }
        }
        return $datos;
    }

    /**
     * Ejecuta un a_select contra ws-web y devuelve siempre una lista de registros asociativos.
     * Nota: ws-web añade automáticamente el campo '0' como 'id', por lo que no hace falta prefijar '0 '.
     */
    private function selectGsBase(ConexGsbase $conex, $tabla, $campos = '*', $preguntas = [], $orden = [])
    {
        $payload = json_encode([
            'tabla'     => $tabla,
            'campos'    => $campos,
            'preguntas' => $preguntas,
            'orden'     => $orden,
        ]);
        $raw = $conex->request_gsBase('ws-web', 'a_select', $payload, TRUE);

        if (is_string($raw) && (stripos($raw, 'Numero maximo de usuarios') !== false || trim($raw) === '-1')) {
            throw new \RuntimeException('gsBase ha alcanzado el número máximo de usuarios conectados. Espere unos segundos y pulse Actualizar.');
        }

        $decoded = $this->jsonDecodeGsBase($raw);
        if (!is_array($decoded)) {
            return [];
        }
        $decoded = $this->repararCadenas($decoded);
        if (isset($decoded['id'])) {
            return [$decoded];
        }
        $out = [];
        foreach ($decoded as $item) {
            if (is_array($item)) {
                $out[] = $item;
            }
        }
        return $out;
    }

    /**
     * Convierte un valor numérico de gsBase (coma o punto) a float seguro.
     */
    private function toFloat($val)
    {
        if (is_int($val) || is_float($val)) {
            return (float) $val;
        }
        if (is_string($val)) {
            $s = trim($val);
            if ($s === '') {
                return 0.0;
            }
            if (strpos($s, ',') !== false && strpos($s, '.') !== false) {
                $s = str_replace('.', '', $s);
                $s = str_replace(',', '.', $s);
            } elseif (strpos($s, ',') !== false) {
                $s = str_replace(',', '.', $s);
            }
            return is_numeric($s) ? (float) $s : 0.0;
        }
        return 0.0;
    }

    /**
     * Extrae el valor de una subcolumna en una fila grid (acepta índice numérico o cN).
     */
    private function cell($fila, $idx, $default = '')
    {
        if (!is_array($fila)) {
            return $default;
        }
        if (array_key_exists($idx, $fila)) {
            return $fila[$idx];
        }
        $ckey = 'c' . $idx;
        if (array_key_exists($ckey, $fila)) {
            return $fila[$ckey];
        }
        return $default;
    }

    /**
     * Normaliza fechas a formato dd/mm/yyyy e ISO yyyy-mm-dd para comparaciones seguras en PHP.
     */
    private function parseFecha($str)
    {
        $s = trim((string) $str);
        if ($s === '' || $s === '0' || $s === '00/00/0000') {
            return null;
        }
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $s, $m)) {
            $d = (int) $m[1];
            $mo = (int) $m[2];
            $y = (int) $m[3];
            if (checkdate($mo, $d, $y)) {
                return [
                    'es'  => sprintf('%02d/%02d/%04d', $d, $mo, $y),
                    'iso' => sprintf('%04d-%02d-%02d', $y, $mo, $d),
                    'y'   => $y,
                    'm'   => $mo,
                    'd'   => $d,
                ];
            }
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $s, $m)) {
            $y = (int) $m[1];
            $mo = (int) $m[2];
            $d = (int) $m[3];
            if (checkdate($mo, $d, $y)) {
                return [
                    'es'  => sprintf('%02d/%02d/%04d', $d, $mo, $y),
                    'iso' => sprintf('%04d-%02d-%02d', $y, $mo, $d),
                    'y'   => $y,
                    'm'   => $mo,
                    'd'   => $d,
                ];
            }
        }
        return null;
    }

    /**
     * Comprueba si una fecha parseada entra dentro del rango [iniIso, finIso].
     */
    private function fechaEnRango($fechaParsed, $iniIso, $finIso)
    {
        if ($fechaParsed === null) {
            return false;
        }
        if ($iniIso !== '' && $fechaParsed['iso'] < $iniIso) {
            return false;
        }
        if ($finIso !== '' && $fechaParsed['iso'] > $finIso) {
            return false;
        }
        return true;
    }

    /**
     * Obtiene las fechas de ejercicio P_FHI y P_FHF desde la tabla parametros.
     */
    private function obtenerFechasEjercicio(ConexGsbase $conex)
    {
        $anio = (int) date('Y');
        $fhi = '01/01/' . $anio;
        $fhf = '31/12/' . $anio;

        try {
            $regs = $this->selectGsBase($conex, 'parametros', 'P_FHI P_FHF', []);
            if (!empty($regs)) {
                $p = $regs[0];
                $pIni = $this->parseFecha($p['P_FHI'] ?? '');
                $pFin = $this->parseFecha($p['P_FHF'] ?? '');
                if ($pIni !== null) {
                    $fhi = $pIni['es'];
                }
                if ($pFin !== null) {
                    $fhf = $pFin['es'];
                }
            }
        } catch (\Throwable $e) {
            // Mantener fechas por defecto del año en curso
        }

        return [$fhi, $fhf];
    }

    /**
     * Construye preguntas de códigos con operador '?' de gsBase cuando hay varios códigos.
     */
    private function unirCodigosGsBase(array $codigos)
    {
        $limpios = [];
        foreach ($codigos as $c) {
            $c = trim((string) $c);
            if ($c !== '') {
                $limpios[$c] = true;
            }
        }
        return implode('?', array_keys($limpios));
    }

    /**
     * Muestra la pantalla principal del Visor Global de Proyectos (obras-visor-global).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/obras-visor-global');
        $conex = new ConexGsbase();
        [$fechaInicio, $fechaFin] = $this->obtenerFechasEjercicio($conex);

        return view('layouts.obras-visor-global', [
            'fechaInicio' => $fechaInicio,
            'fechaFin'    => $fechaFin,
        ]);
    }

    /**
     * Calcula y devuelve el resumen completo del Visor Global de Proyectos.
     * Importante: los filtros por rango de fechas se aplican en PHP sobre fechas ISO porque
     * ws-web solo convierte fechas a número gsBase si contienen contrabarras escapadas '\/'.
     */
    public function obtenerResumen(Request $request)
    {
        try {
            $conex = new ConexGsbase();

            $modo = trim((string) $request->input('modo', 'proyectos')); // proyectos | clientes | industriales
            $estado = trim((string) $request->input('estado', 'EJ'));
            $fIniParsed = $this->parseFecha($request->input('fecha_inicio', ''));
            $fFinParsed = $this->parseFecha($request->input('fecha_fin', ''));

            if ($fIniParsed === null || $fFinParsed === null) {
                [$fhiDef, $fhfDef] = $this->obtenerFechasEjercicio($conex);
                $fIniParsed = $fIniParsed ?? $this->parseFecha($fhiDef);
                $fFinParsed = $fFinParsed ?? $this->parseFecha($fhfDef);
            }

            $fechaInicio    = $fIniParsed['es'];
            $fechaFin       = $fFinParsed['es'];
            $fechaInicioIso = $fIniParsed['iso'];
            $fechaFinIso    = $fFinParsed['iso'];

            $codObrasFiltro        = $this->parseListaCodigos($request->input('cod_obras', []));
            $codClientesFiltro     = $this->parseListaCodigos($request->input('cod_clientes', []));
            $codIndustrialesFiltro = $this->parseListaCodigos($request->input('cod_industriales', []));

            // 1. Consulta de obras (sin OB_LNA para carga ultraligera; fechas filtradas en PHP)
            $pregObras = [];
            if ($estado !== '' && strtoupper($estado) !== 'TODAS') {
                $pregObras[] = ['OB_EST', '=', $estado];
            }
            if ($modo === 'clientes' && !empty($codClientesFiltro)) {
                $pregObras[] = ['OB_CCL', '=', $this->unirCodigosGsBase($codClientesFiltro)];
            }
            if ($modo === 'proyectos' && !empty($codObrasFiltro)) {
                $pregObras[] = ['0', '=', $this->unirCodigosGsBase($codObrasFiltro)];
            }

            $camposObras = 'OB_DENO OB_CCL OB_EST OB_FCT OB_FINI OB_FECF OB_NETO OB_IMPC OB_DTG OB_PTEC OB_NJFO OB_COV OB_PVOB OB_DOM OB_NUM OB_POB OB_PRV OB_UBIC';
            $regObrasRaw = $this->selectGsBase($conex, 'obras', $camposObras, $pregObras);

            // Filtrar obras por rango de OB_FINI en PHP (100% inmune al parseo de fechas de ws-web)
            $regObras = [];
            foreach ($regObrasRaw as $ob) {
                $cod = trim((string) ($ob['id'] ?? ''));
                if ($cod === '') {
                    continue;
                }
                $fIniOb = $this->parseFecha($ob['OB_FINI'] ?? '');
                if (!$this->fechaEnRango($fIniOb, $fechaInicioIso, $fechaFinIso)) {
                    continue;
                }
                $regObras[] = $ob;
            }

            $codigosObrasActivas = [];
            foreach ($regObras as $ob) {
                $codigosObrasActivas[trim((string) $ob['id'])] = true;
            }

            // 2. Crédito a industriales (y filtrado por industrial si modo === 'industriales')
            $creditoPorObra = [];
            $obrasFiltradasPorIndustrial = null;

            if (!empty($codigosObrasActivas)) {
                $regsCred = $this->selectGsBase($conex, 'credito-industr', 'CI_OBRA CI_PROV CI_CONC CI_ACTUAL CI_FECHA', []);
                $setInd = array_flip($codIndustrialesFiltro);

                if ($modo === 'industriales' && !empty($codIndustrialesFiltro)) {
                    $obrasFiltradasPorIndustrial = [];
                    foreach ($regsCred as $ci) {
                        $obCod = trim((string) ($ci['CI_OBRA'] ?? ''));
                        $prCod = trim((string) ($ci['CI_PROV'] ?? ''));
                        $fCi   = $this->parseFecha($ci['CI_FECHA'] ?? '');
                        if (
                            isset($codigosObrasActivas[$obCod]) &&
                            isset($setInd[$prCod]) &&
                            $this->fechaEnRango($fCi, $fechaInicioIso, $fechaFinIso)
                        ) {
                            $obrasFiltradasPorIndustrial[$obCod] = true;
                        }
                    }
                }

                foreach ($regsCred as $ci) {
                    $obCod = trim((string) ($ci['CI_OBRA'] ?? ''));
                    if (!isset($codigosObrasActivas[$obCod])) {
                        continue;
                    }
                    if ($obrasFiltradasPorIndustrial !== null && !isset($obrasFiltradasPorIndustrial[$obCod])) {
                        continue;
                    }
                    if (!isset($creditoPorObra[$obCod])) {
                        $creditoPorObra[$obCod] = ['concedido' => 0.0, 'consumido' => 0.0];
                    }
                    $creditoPorObra[$obCod]['concedido'] += $this->toFloat($ci['CI_CONC'] ?? 0);
                    $creditoPorObra[$obCod]['consumido'] += $this->toFloat($ci['CI_ACTUAL'] ?? 0);
                }
            }

            if ($obrasFiltradasPorIndustrial !== null) {
                $regObras = array_values(array_filter($regObras, function ($ob) use ($obrasFiltradasPorIndustrial) {
                    return isset($obrasFiltradasPorIndustrial[trim((string) ($ob['id'] ?? ''))]);
                }));
            }

            $codigosFinales = [];
            foreach ($regObras as $ob) {
                $codigosFinales[trim((string) $ob['id'])] = true;
            }

            // 3. Costes Ejecutados desde sal-obras (SO_AC / SO_TRA / SO_GAS / SO_FAC > '')
            $ejecutadoPorObra = [];
            if (!empty($codigosFinales)) {
                foreach (array_chunk(array_keys($codigosFinales), 80) as $chunk) {
                    $salidas = $this->selectGsBase($conex, 'sal-obras', 'SO_OBR SO_TTT SO_AC SO_TRA SO_GAS SO_FAC', [
                        ['SO_OBR', '=', $this->unirCodigosGsBase($chunk)],
                    ]);
                    foreach ($salidas as $so) {
                        $obCod = trim((string) ($so['SO_OBR'] ?? ''));
                        if (!isset($codigosFinales[$obCod])) {
                            continue;
                        }
                        $ttt = $this->toFloat($so['SO_TTT'] ?? 0);
                        $hits = 0;
                        if (trim((string) ($so['SO_AC'] ?? '')) !== '')  $hits++;
                        if (trim((string) ($so['SO_TRA'] ?? '')) !== '') $hits++;
                        if (trim((string) ($so['SO_GAS'] ?? '')) !== '') $hits++;
                        if (trim((string) ($so['SO_FAC'] ?? '')) !== '') $hits++;
                        if ($hits > 0) {
                            $ejecutadoPorObra[$obCod] = ($ejecutadoPorObra[$obCod] ?? 0.0) + ($ttt * $hits);
                        }
                    }
                }
            }

            // 4. Costes Provisionales de Partes de Trabajo (partes-tp con PTP_EST <> 'S')
            $provPartesPorObra = [];
            $trabajadoresACero = [];
            if (!empty($codigosFinales)) {
                $partesProv = $this->selectGsBase($conex, 'partes-tp', 'PTP_OBR PTP_EST PTP_LNA', [
                    ['PTP_EST', '<>', 'S'],
                ]);

                $partesRelevantes = [];
                $codsTrabajadores = [];
                foreach ($partesProv as $pt) {
                    $obCod = trim((string) ($pt['PTP_OBR'] ?? ''));
                    if (!isset($codigosFinales[$obCod])) {
                        continue;
                    }
                    $partesRelevantes[] = $pt;
                    $lna = $pt['PTP_LNA'] ?? [];
                    if (is_array($lna)) {
                        foreach ($lna as $row) {
                            $cdtb = trim((string) $this->cell($row, 0, ''));
                            if ($cdtb !== '') {
                                $codsTrabajadores[$cdtb] = true;
                            }
                        }
                    }
                }

                $costeHoraTrab = [];
                if (!empty($codsTrabajadores)) {
                    $trabs = $this->selectGsBase($conex, 'trabajadores', 'TB_COS TB_CAT TB_DENO', [
                        ['0', '=', $this->unirCodigosGsBase(array_keys($codsTrabajadores))],
                    ]);
                    $codsCategorias = [];
                    $trabsPorId = [];
                    foreach ($trabs as $tb) {
                        $tid = trim((string) ($tb['id'] ?? ''));
                        $trabsPorId[$tid] = $tb;
                        $cat = trim((string) ($tb['TB_CAT'] ?? ''));
                        if ($cat !== '') {
                            $codsCategorias[$cat] = true;
                        }
                    }

                    $catsPorId = [];
                    if (!empty($codsCategorias)) {
                        $cats = $this->selectGsBase($conex, 'categorias', 'CAT_LNA', [
                            ['0', '=', $this->unirCodigosGsBase(array_keys($codsCategorias))],
                        ]);
                        foreach ($cats as $ct) {
                            $catsPorId[trim((string) ($ct['id'] ?? ''))] = $ct;
                        }
                    }

                    foreach ($codsTrabajadores as $tid => $_) {
                        $tb = $trabsPorId[$tid] ?? null;
                        $coste = -1.0;
                        if ($tb !== null) {
                            $tbCos = $tb['TB_COS'] ?? [];
                            if (is_array($tbCos) && !empty($tbCos) && isset($tbCos[0])) {
                                $coste = $this->toFloat($this->cell($tbCos[0], 1, -1));
                            } else {
                                $catId = trim((string) ($tb['TB_CAT'] ?? ''));
                                $catReg = $catsPorId[$catId] ?? null;
                                $catLna = ($catReg && is_array($catReg['CAT_LNA'] ?? null)) ? $catReg['CAT_LNA'] : [];
                                if (!empty($catLna) && isset($catLna[0])) {
                                    $coste = $this->toFloat($this->cell($catLna[0], 2, -1));
                                }
                            }
                        }
                        $costeHoraTrab[$tid] = $coste;
                    }
                }

                foreach ($partesRelevantes as $pt) {
                    $obCod = trim((string) ($pt['PTP_OBR'] ?? ''));
                    $lna = $pt['PTP_LNA'] ?? [];
                    if (!is_array($lna)) {
                        continue;
                    }
                    $costeParte = 0.0;
                    foreach ($lna as $row) {
                        $cdtb = trim((string) $this->cell($row, 0, ''));
                        if ($cdtb === '') {
                            continue;
                        }
                        $ttHoras = 0.0;
                        for ($d = 2; $d <= 32; $d++) {
                            $ttHoras += $this->toFloat($this->cell($row, $d, 0));
                        }
                        $costeHt = $costeHoraTrab[$cdtb] ?? -1.0;
                        if ($costeHt < 0) {
                            $trabajadoresACero[$cdtb] = true;
                        }
                        $costeParte += ($costeHt * $ttHoras);
                    }
                    $provPartesPorObra[$obCod] = ($provPartesPorObra[$obCod] ?? 0.0) + $costeParte;
                }
            }

            // 5. Cargar OB_LNA únicamente para las obras filtradas (para getCosteProyecto + reparto_gastos)
            $lnaPorObra = [];
            if (!empty($codigosFinales)) {
                foreach (array_chunk(array_keys($codigosFinales), 20) as $chunk) {
                    $obrasLna = $this->selectGsBase($conex, 'obras', 'OB_LNA', [
                        ['0', '=', $this->unirCodigosGsBase($chunk)],
                    ]);
                    foreach ($obrasLna as $ol) {
                        $oid = trim((string) ($ol['id'] ?? ''));
                        if ($oid !== '' && is_array($ol['OB_LNA'] ?? null)) {
                            $lnaPorObra[$oid] = $ol['OB_LNA'];
                        }
                    }
                }
            }

            // 6. Ensamblar filas de proyectos, totales, series mensuales y mapa
            $proyectos = [];
            $totales = [
                'previsto'               => 0.0,
                'certificado'            => 0.0,
                'dto_proyecto'           => 0.0,
                'pendiente_certificar'   => 0.0,
                'costes_ejecutados'      => 0.0,
                'resultado_consolidado'  => 0.0,
                'costes_provisionales'   => 0.0,
                'resultado_previsto'     => 0.0,
                'credito_concedido'      => 0.0,
                'credito_consumido'      => 0.0,
                'coste_proyecto'         => 0.0,
                'credito_disponible'     => 0.0,
            ];
            $mensualPorAnio = [];
            $ubicaciones = [];

            foreach ($regObras as $ob) {
                $cod = trim((string) ($ob['id'] ?? ''));
                if ($cod === '') {
                    continue;
                }

                $deno = trim((string) ($ob['OB_DENO'] ?? ''));
                $est  = trim((string) ($ob['OB_EST'] ?? ''));
                $jefe = trim((string) ($ob['OB_NJFO'] ?? ''));
                $ccl  = trim((string) ($ob['OB_CCL'] ?? ''));
                $fCtt = $this->parseFecha($ob['OB_FCT'] ?? '');
                $fIni = $this->parseFecha($ob['OB_FINI'] ?? '');
                $fFin = $this->parseFecha($ob['OB_FECF'] ?? '');

                $previsto    = round($this->toFloat($ob['OB_NETO'] ?? 0), 2);
                $certificado = round($this->toFloat($ob['OB_IMPC'] ?? 0), 2);
                $dtgPct      = $this->toFloat($ob['OB_DTG'] ?? 0);
                $pendiente   = round($this->toFloat($ob['OB_PTEC'] ?? ($previsto - $certificado)), 2);

                $importeDto = round(-$certificado * $dtgPct / 100.0, 2);
                $ejecutado  = round($ejecutadoPorObra[$cod] ?? 0.0, 2);

                $provPvob = 0.0;
                $pvob = $ob['OB_PVOB'] ?? [];
                if (is_array($pvob)) {
                    foreach ($pvob as $pRow) {
                        $provPvob += $this->toFloat($this->cell($pRow, 7, 0));
                    }
                }
                $costesProv = round($provPvob + ($provPartesPorObra[$cod] ?? 0.0), 2);

                $resConsolidado = round($certificado - $ejecutado + $importeDto, 2);
                $resPrevisto    = round($previsto - ($ejecutado + $costesProv), 2);

                $credConc = round($creditoPorObra[$cod]['concedido'] ?? 0.0, 2);
                $credCons = round($creditoPorObra[$cod]['consumido'] ?? 0.0, 2);
                $credDisp = round($credConc - $credCons, 2);

                $costeProyecto = 0.0;
                $lna = $lnaPorObra[$cod] ?? [];
                if (!empty($lna)) {
                    foreach ($lna as $lnRow) {
                        $unid  = $this->toFloat($this->cell($lnRow, 1, 0));
                        $pcost = $this->toFloat($this->cell($lnRow, 5, 0));
                        $costeProyecto += round($unid * $pcost, 2);
                    }
                    $costeProyecto = round($costeProyecto, 2);
                } else {
                    $costeProyecto = round($this->toFloat($ob['OB_COV'] ?? 0), 2);
                }

                $proyectos[] = [
                    'codigo'                => $cod,
                    'denominacion'          => $deno,
                    'estado'                => $est,
                    'cliente'               => $ccl,
                    'fecha'                 => $fCtt ? $fCtt['es'] : '',
                    'fecha_iso'             => $fCtt ? $fCtt['iso'] : '',
                    'fecha_inicio'          => $fIni ? $fIni['es'] : '',
                    'fecha_inicio_iso'      => $fIni ? $fIni['iso'] : '',
                    'fecha_fin'             => $fFin ? $fFin['es'] : '',
                    'fecha_fin_iso'         => $fFin ? $fFin['iso'] : '',
                    'previsto'              => $previsto,
                    'certificado'           => $certificado,
                    'dto_proyecto'          => $importeDto,
                    'pendiente_certificar'  => $pendiente,
                    'costes_ejecutados'     => $ejecutado,
                    'resultado_consolidado' => $resConsolidado,
                    'costes_provisionales'  => $costesProv,
                    'resultado_previsto'    => $resPrevisto,
                    'credito_concedido'     => $credConc,
                    'credito_consumido'     => $credCons,
                    'jefe_obra'             => $jefe,
                    'coste_proyecto'        => $costeProyecto,
                    'credito_disponible'    => $credDisp,
                ];

                $totales['previsto']              += $previsto;
                $totales['certificado']           += $certificado;
                $totales['dto_proyecto']          += $importeDto;
                $totales['pendiente_certificar']  += $pendiente;
                $totales['costes_ejecutados']     += $ejecutado;
                $totales['resultado_consolidado'] += $resConsolidado;
                $totales['costes_provisionales']  += $costesProv;
                $totales['resultado_previsto']    += $resPrevisto;
                $totales['credito_concedido']     += $credConc;
                $totales['credito_consumido']     += $credCons;
                $totales['coste_proyecto']        += $costeProyecto;
                $totales['credito_disponible']    += $credDisp;

                if ($fIni !== null) {
                    $anio = (string) $fIni['y'];
                    $mesIdx = $fIni['m'] - 1;
                    if (!isset($mensualPorAnio[$anio])) {
                        $mensualPorAnio[$anio] = [
                            'certificado' => array_fill(0, 12, 0.0),
                            'costes'      => array_fill(0, 12, 0.0),
                            'resultado'   => array_fill(0, 12, 0.0),
                        ];
                    }
                    $mensualPorAnio[$anio]['certificado'][$mesIdx] += $certificado;
                    $mensualPorAnio[$anio]['costes'][$mesIdx]      += $ejecutado;
                    $mensualPorAnio[$anio]['resultado'][$mesIdx]   += $resConsolidado;
                }

                $dom = trim((string) ($ob['OB_DOM'] ?? ''));
                $num = trim((string) ($ob['OB_NUM'] ?? ''));
                $pob = trim((string) ($ob['OB_POB'] ?? ''));
                $prv = trim((string) ($ob['OB_PRV'] ?? ''));
                $ubicRaw = trim((string) ($ob['OB_UBIC'] ?? ''));
                $lat = null;
                $lon = null;
                if ($ubicRaw !== '' && strpos($ubicRaw, '@') !== false) {
                    [$latS, $lonS] = array_map('trim', explode('@', $ubicRaw, 2));
                    if (is_numeric($latS) && is_numeric($lonS)) {
                        $lat = (float) $latS;
                        $lon = (float) $lonS;
                    }
                }
                if ($dom !== '' || ($lat !== null && $lon !== null)) {
                    $ubicaciones[] = [
                        'codigo'      => $cod,
                        'nombre'      => $deno !== '' ? $deno : ('Obra ' . $cod),
                        'calle'       => $dom,
                        'numero'      => $num,
                        'poblacion'   => $pob,
                        'provincia'   => $prv,
                        'lat'         => $lat,
                        'lon'         => $lon,
                        'previsto'    => $previsto,
                        'certificado' => $certificado,
                        'jefe_obra'   => $jefe,
                    ];
                }
            }

            foreach ($totales as $k => $v) {
                $totales[$k] = round($v, 2);
            }
            ksort($mensualPorAnio);
            foreach ($mensualPorAnio as $anio => $series) {
                for ($m = 0; $m < 12; $m++) {
                    $mensualPorAnio[$anio]['certificado'][$m] = round($series['certificado'][$m], 2);
                    $mensualPorAnio[$anio]['costes'][$m]      = round($series['costes'][$m], 2);
                    $mensualPorAnio[$anio]['resultado'][$m]   = round($series['resultado'][$m], 2);
                }
            }

            usort($proyectos, function ($a, $b) {
                return strcmp($a['codigo'], $b['codigo']);
            });

            // 7. Tasa de aceptación de estudios (filtrada en PHP por PC_FEC)
            $tasaExito = $this->calcularTasaAceptacion($conex, $fechaInicioIso, $fechaFinIso);

            // 8. Distribución de gastos global por naturaleza
            $repartoGastos = $this->calcularRepartoDesdeLineas($conex, $lnaPorObra);

            $leyendaBase = 'Proyectos - ' . ($estado === '' || strtoupper($estado) === 'TODAS' ? 'Todos' : ($estado === 'EJ' ? 'Ejecución' : $estado));
            if ($modo === 'clientes') {
                $leyendaBase = 'Proyectos / Cliente';
            } elseif ($modo === 'industriales') {
                $leyendaBase = 'Proyectos / Industrial';
            }

            return response()->json([
                'ok'                 => true,
                'leyenda'            => $leyendaBase . ' · Fecha: ' . $fechaInicio . ' - ' . $fechaFin,
                'fecha_inicio'       => $fechaInicio,
                'fecha_fin'          => $fechaFin,
                'estado'             => $estado,
                'modo'               => $modo,
                'proyectos'          => $proyectos,
                'totales'            => $totales,
                'tasa_exito'         => $tasaExito,
                'reparto_gastos'     => $repartoGastos,
                'mensual'            => $mensualPorAnio,
                'ubicaciones'        => $ubicaciones,
                'trabajadores_acero' => array_keys($trabajadoresACero),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'    => false,
                'error' => 'No se pudo cargar el Visor Global de Proyectos: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Endpoint ligero para recalcular la distribución de gastos al seleccionar una obra concreta o todas.
     */
    public function obtenerRepartoGastos(Request $request)
    {
        try {
            $codigos = $this->parseListaCodigos($request->input('cod_obras', []));
            if (empty($codigos)) {
                return response()->json([
                    'ok'             => true,
                    'reparto_gastos' => $this->repartoVacio(),
                ]);
            }

            $conex = new ConexGsbase();
            $obras = $this->selectGsBase($conex, 'obras', 'OB_LNA', [
                ['0', '=', $this->unirCodigosGsBase($codigos)],
            ]);

            $lnaPorObra = [];
            foreach ($obras as $ob) {
                $cod = trim((string) ($ob['id'] ?? ''));
                if ($cod !== '' && is_array($ob['OB_LNA'] ?? null)) {
                    $lnaPorObra[$cod] = $ob['OB_LNA'];
                }
            }

            return response()->json([
                'ok'             => true,
                'reparto_gastos' => $this->calcularRepartoDesdeLineas($conex, $lnaPorObra),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'    => false,
                'error' => 'Error al calcular la distribución de gastos: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calcula la tasa de aceptación de estudios (presupuestos con PC_EST == 'AC' / total en rango)
     * filtrando fechas en PHP para evitar problemas de formato de fecha en ws-web.
     */
    private function calcularTasaAceptacion(ConexGsbase $conex, $fechaInicioIso, $fechaFinIso)
    {
        $presus = $this->selectGsBase($conex, 'presupuestos', 'PC_EST PC_FEC', []);
        $ac = 0;
        $total = 0;
        foreach ($presus as $p) {
            $fPc = $this->parseFecha($p['PC_FEC'] ?? '');
            if (!$this->fechaEnRango($fPc, $fechaInicioIso, $fechaFinIso)) {
                continue;
            }
            $total++;
            if (strtoupper(trim((string) ($p['PC_EST'] ?? ''))) === 'AC') {
                $ac++;
            }
        }
        return [
            'porcentaje' => $total > 0 ? round(($ac / $total) * 100.0, 2) : 0.0,
            'aceptados'  => $ac,
            'total'      => $total,
        ];
    }

    /**
     * Estructura vacía de distribución de gastos por naturaleza.
     */
    private function repartoVacio()
    {
        return [
            'labels'      => ['M. Obra', 'Materiales', 'Subcontrata', 'Alquiler', 'Auxiliar', 'Otros'],
            'porcentajes' => [0.0, 0.0, 0.0, 0.0, 0.0, 0.0],
            'importes'    => [0.0, 0.0, 0.0, 0.0, 0.0, 0.0],
            'total'       => 0.0,
        ];
    }

    /**
     * Calcula el reparto de gastos por naturaleza de familia (M. Obra, Materiales, Subcontrata, Alquiler, Auxiliar, Otros).
     */
    private function calcularRepartoDesdeLineas(ConexGsbase $conex, array $lnaPorObra)
    {
        $codsArticulos = [];
        foreach ($lnaPorObra as $lna) {
            foreach ($lna as $row) {
                $cdar = trim((string) $this->cell($row, 0, ''));
                if ($cdar !== '') {
                    $codsArticulos[$cdar] = true;
                }
            }
        }

        if (empty($codsArticulos)) {
            return $this->repartoVacio();
        }

        $artFamMap = [];
        foreach (array_chunk(array_keys($codsArticulos), 150) as $chunk) {
            $arts = $this->selectGsBase($conex, 'articulos', 'AR_FAM', [
                ['0', '=', $this->unirCodigosGsBase($chunk)],
            ]);
            foreach ($arts as $a) {
                $aid = trim((string) ($a['id'] ?? ''));
                $artFamMap[$aid] = trim((string) ($a['AR_FAM'] ?? ''));
            }
        }

        $codsFamilias = [];
        foreach ($artFamMap as $fam) {
            if ($fam !== '') {
                $codsFamilias[$fam] = true;
            }
        }

        $famMap = [];
        if (!empty($codsFamilias)) {
            $fams = $this->selectGsBase($conex, 'familias', 'FM_MO FM_MAP FM_CLASS', [
                ['0', '=', $this->unirCodigosGsBase(array_keys($codsFamilias))],
            ]);
            foreach ($fams as $f) {
                $fid = trim((string) ($f['id'] ?? ''));
                $famMap[$fid] = [
                    'mo'    => (int) ($f['FM_MO'] ?? 0),
                    'map'   => (int) ($f['FM_MAP'] ?? 0),
                    'class' => (int) ($f['FM_CLASS'] ?? 0),
                ];
            }
        }

        $totalesCat = [0.0, 0.0, 0.0, 0.0, 0.0, 0.0];
        $totalGeneral = 0.0;

        foreach ($lnaPorObra as $lna) {
            foreach ($lna as $row) {
                $cdar = trim((string) $this->cell($row, 0, ''));
                if ($cdar === '' || !isset($artFamMap[$cdar])) {
                    continue;
                }
                $famId = $artFamMap[$cdar];
                if ($famId === '' || !isset($famMap[$famId])) {
                    continue;
                }

                $unid  = $this->toFloat($this->cell($row, 1, 0));
                $pcost = $this->toFloat($this->cell($row, 5, 0));
                $coste = round($unid * $pcost, 2);
                if ($coste == 0.0) {
                    continue;
                }

                $f = $famMap[$famId];
                $clas = $f['class'];
                if ($clas === 0) {
                    if ($f['mo'] === 1 && $f['map'] !== 1) {
                        $clas = 1;
                    } elseif ($f['map'] === 1 && $f['mo'] !== 1) {
                        $clas = 2;
                    }
                }

                $totalGeneral += $coste;
                if ($clas === 1) {
                    $totalesCat[0] += $coste;
                } elseif ($clas === 2) {
                    $totalesCat[1] += $coste;
                } elseif ($clas === 3) {
                    $totalesCat[2] += $coste;
                } elseif ($clas === 4) {
                    $totalesCat[3] += $coste;
                } elseif ($clas === 5) {
                    $totalesCat[4] += $coste;
                } else {
                    $totalesCat[5] += $coste;
                }
            }
        }

        $porcentajes = [];
        $importes = [];
        foreach ($totalesCat as $val) {
            $vRound = round($val, 2);
            $importes[] = $vRound;
            $porcentajes[] = $totalGeneral != 0.0 ? round(($vRound / $totalGeneral) * 100.0, 2) : 0.0;
        }

        return [
            'labels'      => ['M. Obra', 'Materiales', 'Subcontrata', 'Alquiler', 'Auxiliar', 'Otros'],
            'porcentajes' => $porcentajes,
            'importes'    => $importes,
            'total'       => round($totalGeneral, 2),
        ];
    }

    /**
     * Normaliza listas de códigos procedentes de array o cadena separada por comas.
     */
    private function parseListaCodigos($input)
    {
        if (is_string($input)) {
            $input = explode(',', $input);
        }
        if (!is_array($input)) {
            return [];
        }
        $out = [];
        foreach ($input as $v) {
            $s = trim((string) $v);
            if ($s !== '') {
                $out[$s] = true;
            }
        }
        return array_keys($out);
    }
}
