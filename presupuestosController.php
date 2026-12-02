<?php

namespace App\Http\Controllers;

use App\Auth\ConexGsbase;
use App\Http\Requests\presupuestosRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class presupuestosController extends Controller
{
    /**
     * Campos completos de la tabla presupuestos (evitando campos calculados o '*' que corrompe PC_LNA en set_clave_ajena).
     */
    private const CAMPOS_PRESUPUESTO =
        '0 PC_CCL PC_VD PC_ALM PC_FEC PC_FVT PC_ATEN PC_LNA PC_DTG PC_DTP PC_PGF PC_GFIN PC_EST PC_CTR ' .
        'PC_OBS PC_BAS PC_BRU PC_TDG PC_TPP PC_NETO PC_IMPU PC_TTT PC_COV PC_BENE PC_PBN PC_PLAN PC_DESC PC_PCANT ' .
        'PC_LNA1 PC_DTG1 PC_DTP1 PC_PGF1 PC_GFIN1 PC_EST1 PC_CTR1 PC_OBS1 PC_BAS1 PC_BRU1 PC_TDG1 PC_TPP1 PC_NETO1 PC_IMPU1 PC_TTT1 PC_COV1 PC_BENE1 PC_PBN1 PC_DESC1 PC_PCANT1 ' .
        'PC_LNA2 PC_DTG2 PC_DTP2 PC_PGF2 PC_GFIN2 PC_EST2 PC_CTR2 PC_OBS2 PC_BAS2 PC_BRU2 PC_TDG2 PC_TPP2 PC_NETO2 PC_IMPU2 PC_TTT2 PC_COV2 PC_BENE2 PC_PBN2 PC_DESC2 PC_PCANT2 ' .
        'PC_DSC PC_DSC1 PC_DSC2 PC_FP PC_FP1 PC_FP2 ' .
        'PC_UBIC PC_FTER PC_INT PC_AUX PC_NIV PC_TIPC PC_ASU PC_SUCU PC_TPO PC_PROB PC_PCI PC_REV PC_UREV PC_TPA PC_OBR ' .
        'PC_TIE PC_CAR PC_CART PC_FCE PC_HEST PC_MOT PC_FEP PC_FPC PC_FPE PC_HCE PC_GES PC_NMCL PC_ACT PC_ORI PC_TPOR PC_NMOR ' .
        'PC_TPPR PC_CFPR PC_CDPR PC_NMPR PC_PTPO PC_PNMO PC_PMO PC_PMO1 PC_PMO2 ' .
        'PC_CDET PC_CCOR PC_FDC PC_FDC1 PC_FDC2 PC_CDETR PC_GOBR PC_PCC PC_OAC PC_CIND1 PC_CIND2 PC_CIND3 PC_NOTI';

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Vista principal de Estudio Obra (antes Presupuestos).
     */
    public function index(Request $request)
    {
        $menu_origen = ($request->input('menu') === 'proyectos') ? 'proyectos' : 'ventas';
        $ruta_origen = ($menu_origen === 'proyectos') ? '/presupuestos?menu=proyectos' : '/presupuestos';
        $request->session()->put('ruta_origen', $ruta_origen);
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.presupuestos', compact('valor_inicial', 'menu_origen'));
    }

    /**
     * Decodifica respuestas JSON de gsBase tolerando ISO-8859-1 / Windows-1252.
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

    private function repararCadenasGsBase($datos)
    {
        if (is_string($datos)) {
            if (str_contains($datos, 'Ã') || str_contains($datos, 'Â')) {
                return mb_convert_encoding($datos, 'ISO-8859-1', 'UTF-8');
            }
            return $datos;
        }
        if (is_array($datos)) {
            foreach ($datos as $key => $value) {
                $datos[$key] = $this->repararCadenasGsBase($value);
            }
        }
        return $datos;
    }

    /**
     * Consulta select en gsBase con manejo uniforme de lista/registro único.
     */
    private function gsSelect(ConexGsbase $conex, $tabla, $campos, array $preguntas = [], $orden = [])
    {
        $payload = json_encode([
            'tabla' => $tabla,
            'campos' => $campos,
            'preguntas' => $preguntas,
            'orden' => $orden,
        ]);
        $raw = $conex->request_gsBase('ws-web', 'a_select', $payload, true);
        $decoded = $this->jsonDecodeGsBase($raw);
        return $this->repararCadenasGsBase($decoded);
    }

    private function normalizarListaSelect($res)
    {
        if (!is_array($res) || empty($res)) {
            return [];
        }
        if (isset($res[0]) && is_array($res[0])) {
            return $res;
        }
        if (isset($res['id']) || isset($res['0'])) {
            return [$res];
        }
        return [];
    }

    /**
     * Normaliza literales Python serializados (comillas simples, u'...', None, True/False) a estructura PHP.
     */
    private function parsePythonOrJsonList($val, $default = [])
    {
        if (is_array($val)) {
            return $val;
        }
        if (!is_string($val)) {
            return $default;
        }
        $trim = trim($val);
        if ($trim === '' || $trim === 'None') {
            return $default;
        }
        $json = json_decode($trim, true);
        if ($json !== null && is_array($json)) {
            return $json;
        }

        // Conversor seguro sin eval para listas/tuplas/strings estilo repr() de Python 2
        $converted = $this->pythonLiteralToJsonString($trim);
        $json2 = json_decode($converted, true);
        if ($json2 !== null && is_array($json2)) {
            return $json2;
        }
        return $default;
    }

    private function pythonLiteralToJsonString($src)
    {
        $len = strlen($src);
        $out = '';
        $i = 0;
        while ($i < $len) {
            $ch = $src[$i];
            // Prefijo unicode Python 2: u'...' o u"..."
            if (($ch === 'u' || $ch === 'U') && $i + 1 < $len && ($src[$i + 1] === "'" || $src[$i + 1] === '"')) {
                $prev = $i > 0 ? $src[$i - 1] : '';
                if ($i === 0 || !ctype_alnum($prev)) {
                    $i++;
                    continue;
                }
            }
            if ($ch === "'" || $ch === '"') {
                $quote = $ch;
                $i++;
                $strVal = '';
                while ($i < $len) {
                    $c = $src[$i];
                    if ($c === '\\' && $i + 1 < $len) {
                        $next = $src[$i + 1];
                        if ($next === 'n') {
                            $strVal .= "\n";
                            $i += 2;
                            continue;
                        }
                        if ($next === 'r') {
                            $strVal .= "\r";
                            $i += 2;
                            continue;
                        }
                        if ($next === 't') {
                            $strVal .= "\t";
                            $i += 2;
                            continue;
                        }
                        if ($next === 'x' && $i + 3 < $len) {
                            $hex = substr($src, $i + 2, 2);
                            if (ctype_xdigit($hex)) {
                                $strVal .= mb_convert_encoding(chr(hexdec($hex)), 'UTF-8', 'ISO-8859-1');
                                $i += 4;
                                continue;
                            }
                        }
                        if ($next === "'" || $next === '"' || $next === '\\') {
                            $strVal .= $next;
                            $i += 2;
                            continue;
                        }
                        $strVal .= $next;
                        $i += 2;
                        continue;
                    }
                    if ($c === $quote) {
                        $i++;
                        break;
                    }
                    $strVal .= $c;
                    $i++;
                }
                $encoded = json_encode($strVal, JSON_UNESCAPED_UNICODE);
                $out .= ($encoded !== false ? $encoded : '""');
                continue;
            }
            if ($ch === '(') {
                $out .= '[';
                $i++;
                continue;
            }
            if ($ch === ')') {
                $out .= ']';
                $i++;
                continue;
            }
            if (substr($src, $i, 4) === 'None' && ($i + 4 >= $len || !ctype_alnum($src[$i + 4]))) {
                $out .= 'null';
                $i += 4;
                continue;
            }
            if (substr($src, $i, 4) === 'True' && ($i + 4 >= $len || !ctype_alnum($src[$i + 4]))) {
                $out .= 'true';
                $i += 4;
                continue;
            }
            if (substr($src, $i, 5) === 'False' && ($i + 5 >= $len || !ctype_alnum($src[$i + 5]))) {
                $out .= 'false';
                $i += 5;
                continue;
            }
            $out .= $ch;
            $i++;
        }
        return $out;
    }

    /**
     * Convierte una estructura de texto multilínea (PC_DSC, PC_OBS, PC_NOTI) a string plano separado por saltos de línea.
     */
    private function textoListaAString($valor)
    {
        if (is_array($valor)) {
            $lines = [];
            foreach ($valor as $el) {
                if (is_array($el) && array_key_exists('c0', $el)) {
                    $lines[] = (string) $el['c0'];
                } elseif (is_scalar($el)) {
                    $lines[] = (string) $el;
                }
            }
            return implode("\n", $lines);
        }
        return (string) ($valor ?? '');
    }

    /**
     * Convierte string multilínea del formulario en lista 1D para campos 'l' de gsBase (PC_DSC*, PC_OBS*).
     */
    private function stringATextoLista($texto)
    {
        $texto = str_replace("\r\n", "\n", (string) $texto);
        $texto = str_replace("\r", "\n", $texto);
        if (trim($texto) === '') {
            return [];
        }
        return explode("\n", $texto);
    }

    /**
     * Normaliza las 28 subcolumnas exactas de PC_LNA / PC_LNA1 / PC_LNA2 según presupuestos.json.
     */
    private function normalizarLineasPpto($rawLineas, $paraFrontend = false)
    {
        if (is_string($rawLineas)) {
            $dec = json_decode($rawLineas, true);
            $rawLineas = is_array($dec) ? $dec : [];
        }
        if (!is_array($rawLineas)) {
            return [];
        }

        $salida = [];
        $maxNumLin = 0;
        foreach ($rawLineas as $ln) {
            if (is_object($ln)) {
                $ln = (array) $ln;
            }
            if (!is_array($ln)) {
                continue;
            }
            $row = $this->extraerFilaIndexada($ln, 28);
            $n = (int) ($row[25] ?? 0);
            if ($n > $maxNumLin) {
                $maxNumLin = $n;
            }
        }

        foreach ($rawLineas as $ln) {
            if (is_object($ln)) {
                $ln = (array) $ln;
            }
            if (!is_array($ln)) {
                continue;
            }
            $row = $this->extraerFilaIndexada($ln, 28);
            $cdpt = trim((string) ($row[0] ?? ''));
            if ($cdpt === '') {
                continue;
            }
            $numLinea = (int) ($row[25] ?? 0);
            if ($numLinea <= 0) {
                $maxNumLin++;
                $numLinea = $maxNumLin;
            }

            $udsVenta = round((float) ($row[1] ?? 0), 5);
            $udsCoste = isset($row[21]) && $row[21] !== '' && $row[21] !== null
                ? round((float) $row[21], 4)
                : round($udsVenta, 4);

            $salida[] = [
                $cdpt,                                                   // 0: Código Artículo
                $udsVenta,                                               // 1: Mediciones Venta
                round((float) ($row[2] ?? 0), 5),                        // 2: Precio
                round((float) ($row[3] ?? 0), 2),                        // 3: %Dto
                round((float) ($row[4] ?? 0), 5),                        // 4: Pcoste
                trim((string) ($row[5] ?? '')),                          // 5: Capitulo
                (string) ($row[6] ?? ''),                                // 6: Descrip Extendida
                (string) ($row[7] ?? ''),                                // 7: Descompuesto (compos)
                (string) ($row[8] ?? ''),                                // 8: Deno Comodin
                round((float) ($row[9] ?? 0), 5),                        // 9: Tarifa (AR_PTA)
                round((float) ($row[10] ?? 0), 2),                       // 10: % Dto (AR_DTO)
                round((float) ($row[11] ?? 0), 2),                       // 11: % Margen (AR_MAR)
                (string) ($row[12] ?? ''),                               // 12: Num.Linea Impresión
                $this->normalizarCampoListaTexto($row[13] ?? '[]'),      // 13: Medicion
                $this->normalizarGanttLista($row[14] ?? '[]', $paraFrontend), // 14: Gantt
                (string) ($row[15] ?? ''),                               // 15: Cd. Oferta
                (string) ($row[16] ?? ''),                               // 16: Cd. Proveedor Adj.
                $this->normalizarCampoListaTexto($row[17] ?? '[]'),      // 17: Subcapítulos
                $this->normalizarCampoListaTexto($row[18] ?? '[0,0,0,0,0,0]'), // 18: Detalle Costes
                (int) ($row[19] ?? 0),                                   // 19: TipoIva
                (string) ($row[20] ?? ''),                               // 20: Unidad Medida
                $udsCoste,                                               // 21: Mediciones Coste
                (string) ($row[22] ?? ''),                               // 22: Unidad Medida Venta
                (string) ($row[23] ?? ''),                               // 23: Descripción Interna
                (int) ($row[24] ?? 0),                                   // 24: PVP Modificado Manual
                $numLinea,                                               // 25: Número Línea Presupuesto
                (string) ($row[26] ?? ''),                               // 26: Descripción Cliente
                (int) ($row[27] ?? 0),                                   // 27: No Imprimir
            ];
        }

        return $salida;
    }

    /**
     * Convierte un entero serial gsBase ((d-1) + (m-1)*31 + (y-2000)*372) a fecha 'dd/mm/yyyy'.
     */
    private function gsNumToFecha($val)
    {
        if ($val === null || $val === '' || $val === 0 || $val === '0') {
            return '';
        }
        $s = trim((string) $val);
        if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $s)) {
            [$d, $m, $y] = array_map('intval', explode('/', $s));
            return sprintf('%02d/%02d/%04d', $d, $m, $y);
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $s, $m)) {
            return sprintf('%02d/%02d/%04d', (int) $m[3], (int) $m[2], (int) $m[1]);
        }
        if (!is_numeric($s)) {
            return '';
        }
        $n = (int) $s;
        if ($n <= 0) {
            return '';
        }
        $yOff = intdiv($n, 372);
        $v = $n - 372 * $yOff;
        $m = intdiv($v, 31) + 1;
        $d = $v - 31 * ($m - 1) + 1;
        $y = $yOff + 2000;
        return sprintf('%02d/%02d/%04d', $d, $m, $y);
    }

    /**
     * Convierte una fecha 'dd/mm/yyyy' (o 'yyyy-mm-dd' o entero gsBase) al entero serial gsBase.
     */
    private function fechaToGsNum($val)
    {
        if ($val === null || $val === '') {
            return 0;
        }
        if (is_int($val) || (is_string($val) && ctype_digit(trim($val)))) {
            return (int) $val;
        }
        $s = trim((string) $val);
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $s, $m)) {
            $d = (int) $m[1];
            $mes = (int) $m[2];
            $y = (int) $m[3];
            return ($d - 1) + ($mes - 1) * 31 + ($y - 2000) * 372;
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $s, $m)) {
            $d = (int) $m[3];
            $mes = (int) $m[2];
            $y = (int) $m[1];
            return ($d - 1) + ($mes - 1) * 31 + ($y - 2000) * 372;
        }
        return 0;
    }

    /**
     * Normaliza la columna 14 (Gantt): [[fini, dias, ffin, desc], ...]
     * En gsBase (almacenamiento) las fechas son enteros seriales; en frontend son 'dd/mm/yyyy'.
     */
    private function normalizarGanttLista($valor, $paraFrontend = false)
    {
        $parsed = $this->parsePythonOrJsonList($valor, []);
        if (!is_array($parsed) || empty($parsed)) {
            return '[]';
        }
        $res = [];
        foreach ($parsed as $it) {
            if (!is_array($it)) {
                continue;
            }
            $finiRaw = $it[0] ?? '';
            $dias    = max(1, (int) ($it[1] ?? 1));
            $ffinRaw = $it[2] ?? '';
            $desc    = (string) ($it[3] ?? '');

            if ($paraFrontend) {
                $fini = $this->gsNumToFecha($finiRaw);
                $ffin = $this->gsNumToFecha($ffinRaw);
                if ($fini !== '' || $ffin !== '') {
                    $res[] = [$fini, $dias, $ffin, $desc];
                }
            } else {
                $fini = $this->fechaToGsNum($finiRaw);
                $ffin = $this->fechaToGsNum($ffinRaw);
                if ($fini > 0 || $ffin > 0) {
                    $res[] = [$fini, $dias, $ffin, $desc];
                }
            }
        }
        return json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    private function normalizarCampoListaTexto($valor)
    {
        if (is_array($valor)) {
            return json_encode($valor, JSON_UNESCAPED_UNICODE);
        }
        $str = trim((string) ($valor ?? ''));
        if ($str === '') {
            return '[]';
        }
        $parsed = $this->parsePythonOrJsonList($str, null);
        if (is_array($parsed)) {
            return json_encode($parsed, JSON_UNESCAPED_UNICODE);
        }
        return $str;
    }

    private function extraerFilaIndexada(array $fila, $maxCols)
    {
        $res = array_fill(0, $maxCols, '');
        $esAssocC = false;
        foreach (array_keys($fila) as $k) {
            if (is_string($k) && preg_match('/^c(\d+)$/i', $k)) {
                $esAssocC = true;
                break;
            }
        }
        if ($esAssocC) {
            foreach ($fila as $k => $v) {
                if (preg_match('/^c(\d+)$/i', (string) $k, $m)) {
                    $idx = (int) $m[1];
                    if ($idx >= 0 && $idx < $maxCols) {
                        $res[$idx] = $v;
                    }
                }
            }
            return $res;
        }
        $vals = array_values($fila);
        for ($i = 0; $i < $maxCols && $i < count($vals); $i++) {
            $res[$i] = $vals[$i];
        }
        return $res;
    }

    private function normalizarMatriz($raw, $numCols, array $tipos = [], $default = [])
    {
        if (is_string($raw)) {
            $dec = json_decode($raw, true);
            $raw = is_array($dec) ? $dec : [];
        }
        if (!is_array($raw) || empty($raw)) {
            return $default;
        }
        $res = [];
        foreach ($raw as $fila) {
            if (is_object($fila)) {
                $fila = (array) $fila;
            }
            if (!is_array($fila)) {
                continue;
            }
            $row = $this->extraerFilaIndexada($fila, $numCols);
            for ($c = 0; $c < $numCols; $c++) {
                $t = $tipos[$c] ?? 's';
                if ($t === 'f') {
                    $row[$c] = round((float) ($row[$c] ?? 0), 3);
                } elseif ($t === 'f2') {
                    $row[$c] = round((float) ($row[$c] ?? 0), 2);
                } elseif ($t === 'i') {
                    $row[$c] = (int) ($row[$c] ?? 0);
                } else {
                    $row[$c] = (string) ($row[$c] ?? '');
                }
            }
            $res[] = $row;
        }
        return $res;
    }

    /**
     * Calcula todos los totales en servidor/PHP para una opción (espejo de a_CALCULA en presupuestos_client.py),
     * garantizando coherencia aunque se modifique desde cliente web.
     */
    private function leerParametrosIva(ConexGsbase $conex)
    {
        $res = $this->gsSelect(
            $conex,
            'parametros',
            'P_IVA P_IVAO P_FIVA P_MODOPC P_GRAP P_SINCO P_ALM P_MAXLIN P_DECIPRINT P_IGIC P_ANXV P_COLC P_COLT',
            [['ID', '=', '0']]
        );
        $list = $this->normalizarListaSelect($res);
        if (!empty($list)) {
            return $list[0];
        }
        if (is_array($res) && (isset($res['P_IVA']) || isset($res['P_MODOPC']))) {
            return $res;
        }
        return [];
    }

    private function recalcularOpcionBackend(
        array $lineas,
        $dtg,
        $dtp,
        $transporte,
        $gfin,
        array $cind,
        $tpIvaCli,
        array $ivTable,
        array $artIvaMap
    ) {
        $ivaFijo = null;
        $eqv = false;
        switch ((int) $tpIvaCli) {
            case 1: $eqv = true; break;
            case 2: $ivaFijo = 3; break;
            case 3: $ivaFijo = 0; break;
            case 4: $ivaFijo = 1; break;
            case 7: $ivaFijo = 2; break;
            case 8: $ivaFijo = 5; break;
            case 9: $ivaFijo = 6; break;
            case 10: $ivaFijo = 4; break;
        }

        $numIvas = max(count($ivTable), 4);
        $bases = array_fill(0, $numIvas, 0.0);
        $tbru = 0.0;
        $costeLineas = 0.0;

        foreach ($lineas as $ln) {
            $cda = (string) ($ln[0] ?? '');
            if ($cda === '') {
                continue;
            }
            $uds = (float) ($ln[1] ?? 0);
            $pvp = (float) ($ln[2] ?? 0);
            $dto = (float) ($ln[3] ?? 0);
            $pcos = round((float) ($ln[4] ?? 0), 5);
            $udsCoste = (float) ($ln[21] ?? $uds);
            $tpIvaLinea = (int) ($ln[19] ?? 0);

            $impLinea = round($uds * ($pvp - round($pvp * $dto / 100.0, 5)), 2);
            $tbru += $impLinea;
            $costeLineas += round($udsCoste * $pcos, 2);

            if ($ivaFijo !== null) {
                $k = $ivaFijo;
            } else {
                $k = $tpIvaLinea;
                if ($k < 0 || $k >= $numIvas) {
                    $k = (int) ($artIvaMap[$cda] ?? 0);
                    if ($k < 0 || $k >= $numIvas) {
                        $k = 0;
                    }
                }
            }
            $bases[$k] += $impLinea;
        }

        $tbru = round($tbru, 2);
        $basesOriginal = $bases;
        $dtgVal = 0.0;
        $dtpVal = 0.0;

        if ((float) $dtg != 0.0) {
            $dtgVal = round($tbru * (float) $dtg / 100.0, 2);
            for ($k = 0; $k < $numIvas; $k++) {
                $bases[$k] -= round($bases[$k] * (float) $dtg / 100.0, 2);
            }
        }
        if ((float) $dtp != 0.0) {
            $dtpVal = round(($tbru - $dtgVal) * (float) $dtp / 100.0, 2);
            for ($k = 0; $k < $numIvas; $k++) {
                $bases[$k] -= round($bases[$k] * (float) $dtp / 100.0, 2);
            }
        }

        // Actualizar importes de PC_CINDx (6 filas)
        $cindNorm = [];
        for ($i = 0; $i < 6; $i++) {
            $pct = round((float) ($cind[$i][0] ?? 0), 2);
            $cindNorm[] = [$pct, 0.0];
        }
        $cindNorm[0][1] = round($cindNorm[0][0] * ($costeLineas / 100.0), 2);
        $cindNorm[1][1] = round($cindNorm[1][0] * ($costeLineas / 100.0), 2);
        $cindNorm[2][1] = round($cindNorm[2][0] * ($costeLineas / 100.0), 2);
        $cindNorm[3][1] = round($cindNorm[3][0] * ($tbru / 100.0), 2);
        $cindNorm[4][1] = round($cindNorm[4][0] * ($tbru / 100.0), 2);
        $ventaMasInd = $tbru + $cindNorm[3][1] + $cindNorm[4][1];
        $cindNorm[5][1] = round($cindNorm[5][0] * ($ventaMasInd / 100.0), 2);

        $tieneCind = false;
        foreach ($cindNorm as $filaCind) {
            if ((float) $filaCind[0] != 0.0 || (float) $filaCind[1] != 0.0) {
                $tieneCind = true;
                break;
            }
        }
        if ($tieneCind) {
            for ($k = 0; $k < $numIvas; $k++) {
                $gg = $basesOriginal[$k] * ($cindNorm[3][0] / 100.0);
                $bi = $basesOriginal[$k] * ($cindNorm[4][0] / 100.0);
                $ba = ($basesOriginal[$k] + $gg + $bi) * ($cindNorm[5][0] / 100.0);
                $bases[$k] += $gg + $bi + $ba;
            }
        }

        $tpIvaTr = $ivaFijo !== null ? $ivaFijo : 0;
        $bases[$tpIvaTr] += (float) $transporte;
        if (isset($bases[3])) {
            $bases[3] += (float) $gfin;
        }

        $gtoGen = $cindNorm[3][1];
        $benInd = $cindNorm[4][1];
        $bajAdj = $cindNorm[5][1];

        $neto = round($tbru - $dtgVal - $dtpVal + (float) $gfin + (float) $transporte + $gtoGen + $benInd + $bajAdj, 2);
        $costeTotal = round($costeLineas + (float) $transporte + (float) $gfin, 2);
        $bene = round($neto - $costeTotal, 2);
        $pbene = ($neto != 0.0) ? round(($bene / $neto) * 100.0, 2) : 0.0;

        $sumBases = array_sum($bases);
        $dif = round($neto - $sumBases, 2);
        $nbas = [];
        $tbas = 0.0;
        $impu = 0.0;
        for ($k = 0; $k < $numIvas; $k++) {
            if ($dif != 0.0 && $bases[$k] != 0.0) {
                $bases[$k] += $dif;
                $dif = 0.0;
            }
            if (round($bases[$k], 2) != 0.0) {
                $pctIva = (float) ($ivTable[$k][0] ?? 0);
                $pctReq = (float) ($ivTable[$k][1] ?? 0);
                $bRed = round($bases[$k], 2);
                $iva = round($bRed * $pctIva / 100.0, 2);
                $req = $eqv ? round($bRed * $pctReq / 100.0, 2) : 0.0;
                $nbas[] = [$bRed, $k, $iva, $req];
                $tbas += $bRed;
                $impu += $iva + $req;
            }
        }

        return [
            'BRU'  => $tbru,
            'TDG'  => $dtgVal,
            'TPP'  => $dtpVal,
            'NETO' => $neto,
            'IMPU' => round($impu, 2),
            'TTT'  => round($tbas + $impu, 2),
            'BAS'  => $nbas,
            'COV'  => $costeTotal,
            'BENE' => $bene,
            'PBN'  => $pbene,
            'CIND' => $cindNorm,
        ];
    }

    /**
     * Comprueba si existen capítulos vacíos en cualquiera de las opciones.
     */
    private function validarCapitulosLineas(array $lineas, $nombreOpcion)
    {
        foreach ($lineas as $idx => $ln) {
            if (trim((string) ($ln[5] ?? '')) === '') {
                return "La línea " . ($idx + 1) . " de la {$nombreOpcion} no tiene Capítulo asignado.";
            }
        }
        return null;
    }

    /**
     * Construye el payload completo para a_insert / a_update en gsBase.
     */
    private function construirPayloadPresupuesto(Request $request, ConexGsbase $conex, $esUpdate = false, array $actual = [])
    {
        $tipc = trim((string) $request->input('PC_TIPC', 'C'));
        if ($tipc !== 'C' && $tipc !== 'F') {
            $tipc = 'C';
        }
        $ccl = trim((string) $request->input('PC_CCL', ''));

        // Verificar que exista el cliente / futuro cliente (evita fallo de a_graba_presu al leer PC_NMCL)
        $tpIvaCli = 0;
        if ($tipc === 'F') {
            $cliList = $this->normalizarListaSelect($this->gsSelect($conex, 'fclientes', '0 FC_DENO FC_TPIVA', [['0', '=', $ccl]]));
            if (empty($cliList)) {
                return ['error' => "El Futuro Cliente {$ccl} no existe en gsBase."];
            }
            $nmcl = (string) ($cliList[0]['FC_DENO'] ?? '');
            $tpIvaCli = (int) ($cliList[0]['FC_TPIVA'] ?? 0);
        } else {
            $cliList = $this->normalizarListaSelect($this->gsSelect($conex, 'clientes', '0 CL_DENO CL_TPIVA', [['0', '=', $ccl]]));
            if (empty($cliList)) {
                return ['error' => "El Cliente {$ccl} no existe en gsBase."];
            }
            $nmcl = (string) ($cliList[0]['CL_DENO'] ?? '');
            $tpIvaCli = (int) ($cliList[0]['CL_TPIVA'] ?? 0);
        }

        // Líneas de las 3 opciones (28 subcolumnas exactas)
        $lnaA = $this->normalizarLineasPpto($request->input('PC_LNA', '[]'));
        $lnaB = $this->normalizarLineasPpto($request->input('PC_LNA1', '[]'));
        $lnaC = $this->normalizarLineasPpto($request->input('PC_LNA2', '[]'));

        if ($err = $this->validarCapitulosLineas($lnaA, 'Opción A')) return ['error' => $err];
        if ($err = $this->validarCapitulosLineas($lnaB, 'Opción B')) return ['error' => $err];
        if ($err = $this->validarCapitulosLineas($lnaC, 'Opción C')) return ['error' => $err];

        // Leer parámetros de IVA para cálculo exacto
        $params = $this->leerParametrosIva($conex);
        $fec = trim((string) $request->input('PC_FEC', date('d/m/Y')));
        $ivTable = $params['P_IVA'] ?? [[21, 5.2], [10, 1.4], [4, 0.5], [0, 0]];
        if (!empty($params['P_FIVA']) && !empty($params['P_IVAO'])) {
            $fivaTs = \DateTime::createFromFormat('d/m/Y', (string) $params['P_FIVA']);
            $fecTs  = \DateTime::createFromFormat('d/m/Y', $fec);
            if ($fivaTs && $fecTs && $fecTs < $fivaTs) {
                $ivTable = $params['P_IVAO'];
            }
        }

        // Coeficientes indirectos A/B/C
        $cindA = $this->normalizarMatriz($request->input('PC_CIND1', '[]'), 2, ['f2', 'f2']);
        $cindB = $this->normalizarMatriz($request->input('PC_CIND2', '[]'), 2, ['f2', 'f2']);
        $cindC = $this->normalizarMatriz($request->input('PC_CIND3', '[]'), 2, ['f2', 'f2']);

        $calcA = $this->recalcularOpcionBackend(
            $lnaA,
            $request->input('PC_DTG', 0),
            $request->input('PC_DTP', 0),
            $request->input('PC_CTR', 0),
            $request->input('PC_GFIN', 0),
            $cindA,
            $tpIvaCli,
            $ivTable,
            []
        );
        $calcB = $this->recalcularOpcionBackend(
            $lnaB,
            $request->input('PC_DTG1', 0),
            $request->input('PC_DTP1', 0),
            $request->input('PC_CTR1', 0),
            $request->input('PC_GFIN1', 0),
            $cindB,
            $tpIvaCli,
            $ivTable,
            []
        );
        $calcC = $this->recalcularOpcionBackend(
            $lnaC,
            $request->input('PC_DTG2', 0),
            $request->input('PC_DTP2', 0),
            $request->input('PC_CTR2', 0),
            $request->input('PC_GFIN2', 0),
            $cindC,
            $tpIvaCli,
            $ivTable,
            []
        );

        $est = trim((string) $request->input('PC_EST', ''));
        if ($est === '') {
            $est = 'CF';
        }
        $est1 = trim((string) $request->input('PC_EST1', $est)) ?: $est;
        $est2 = trim((string) $request->input('PC_EST2', $est)) ?: $est;

        // Estado inicial PC_HEST en alta (a_estado_inicial)
        $hest = $this->parsePythonOrJsonList($request->input('PC_HEST', '[]'), []);
        if (!$esUpdate && empty($hest)) {
            $hest = [date('d/m/Y')];
        }
        $hestClean = [];
        foreach ($hest as $f) {
            $fs = trim((string) $f);
            if ($fs !== '' && $fs !== 'null') {
                $hestClean[] = $fs;
            }
        }

        $hce = $this->normalizarMatriz($request->input('PC_HCE', '[]'), 4, ['s', 's', 's', 's']);

        $cdet = $this->normalizarMatriz($request->input('PC_CDET', '[]'), 6, ['f', 'f', 'f', 'f', 'f', 'f']);
        if (empty($cdet)) {
            $cdet = [[1.0, 1.0, 1.0, 1.0, 1.0, 1.0]];
        }
        $ccor = (float) $request->input('PC_CCOR', 1.0);
        if ($ccor == 0.0) {
            $ccor = 1.0;
        }

        $fdc  = $this->normalizarMatriz($request->input('PC_FDC', '[]'), 4, ['s', 's', 's', 's']);
        $fdc1 = $this->normalizarMatriz($request->input('PC_FDC1', '[]'), 4, ['s', 's', 's', 's']);
        $fdc2 = $this->normalizarMatriz($request->input('PC_FDC2', '[]'), 4, ['s', 's', 's', 's']);
        $cdetr = $this->normalizarMatriz($request->input('PC_CDETR', '[]'), 5, ['s', 'f2', 'f2', 'f2', 'f2']);

        $datos = [
            'tabla'    => 'presupuestos',
            'PC_TIPC'  => $tipc,
            'PC_CCL'   => $ccl,
            'PC_NMCL'  => $nmcl,
            'PC_ATEN'  => (string) $request->input('PC_ATEN', ''),
            'PC_VD'    => trim((string) $request->input('PC_VD', '')),
            'PC_GES'   => trim((string) $request->input('PC_GES', '')),
            'PC_ALM'   => trim((string) $request->input('PC_ALM', '')),
            'PC_FEC'   => $fec,
            'PC_FVT'   => trim((string) $request->input('PC_FVT', '')),
            'PC_FTER'  => trim((string) $request->input('PC_FTER', '')),
            'PC_FEP'   => trim((string) $request->input('PC_FEP', '')),
            'PC_FPC'   => trim((string) $request->input('PC_FPC', '')),
            'PC_FPE'   => trim((string) $request->input('PC_FPE', '')),
            'PC_FCE'   => trim((string) $request->input('PC_FCE', $esUpdate ? ($actual['PC_FCE'] ?? date('d/m/Y')) : date('d/m/Y'))),
            'PC_UBIC'  => (string) $request->input('PC_UBIC', ''),
            'PC_TPO'   => trim((string) $request->input('PC_TPO', '')),
            'PC_PROB'  => (string) $request->input('PC_PROB', ''),
            'PC_ASU'   => (string) $request->input('PC_ASU', ''),
            'PC_SUCU'  => (string) $request->input('PC_SUCU', ''),
            'PC_INT'   => (string) $request->input('PC_INT', ''),
            'PC_AUX'   => (string) $request->input('PC_AUX', ''),
            'PC_NIV'   => (int) $request->input('PC_NIV', 0),
            'PC_TIE'   => (string) $request->input('PC_TIE', ''),
            'PC_MOT'   => (string) $request->input('PC_MOT', ''),
            'PC_EST'   => $est,
            'PC_EST1'  => $est1,
            'PC_EST2'  => $est2,
            'PC_NOTI'  => (string) $request->input('PC_NOTI', ''),
            'PC_CART'  => (string) $request->input('PC_CART', ''),
            'PC_CAR'   => (string) $request->input('PC_CAR', ''),
            'PC_ACT'   => (string) $request->input('PC_ACT', ''),
            'PC_ORI'   => (string) $request->input('PC_ORI', ''),
            'PC_TPOR'  => (string) $request->input('PC_TPOR', ''),
            'PC_NMOR'  => (string) $request->input('PC_NMOR', ''),
            'PC_TPPR'  => (string) $request->input('PC_TPPR', ''),
            'PC_CFPR'  => (string) $request->input('PC_CFPR', ''),
            'PC_CDPR'  => (string) $request->input('PC_CDPR', ''),
            'PC_NMPR'  => (string) $request->input('PC_NMPR', ''),
            'PC_PTPO'  => (string) $request->input('PC_PTPO', ''),
            'PC_PNMO'  => (string) $request->input('PC_PNMO', ''),
            'PC_CCOR'  => $ccor,
            'PC_CDET'  => $cdet,
            'PC_CDETR' => $cdetr,
            'PC_GOBR'  => (string) $request->input('PC_GOBR', ''),
            'PC_FDC'   => $fdc,
            'PC_FDC1'  => $fdc1,
            'PC_FDC2'  => $fdc2,
            'PC_HEST'  => $hestClean,
            'PC_HCE'   => $hce,

            // Opción A
            'PC_LNA'   => $lnaA,
            'PC_FP'    => trim((string) $request->input('PC_FP', '')),
            'PC_DTG'   => round((float) $request->input('PC_DTG', 0), 2),
            'PC_DTP'   => round((float) $request->input('PC_DTP', 0), 2),
            'PC_PGF'   => round((float) $request->input('PC_PGF', 0), 2),
            'PC_GFIN'  => round((float) $request->input('PC_GFIN', 0), 2),
            'PC_CTR'   => round((float) $request->input('PC_CTR', 0), 2),
            'PC_DSC'   => $this->stringATextoLista($request->input('PC_DSC', '')),
            'PC_OBS'   => $this->stringATextoLista($request->input('PC_OBS', '')),
            'PC_BRU'   => $calcA['BRU'],
            'PC_TDG'   => $calcA['TDG'],
            'PC_TPP'   => $calcA['TPP'],
            'PC_NETO'  => $calcA['NETO'],
            'PC_IMPU'  => $calcA['IMPU'],
            'PC_TTT'   => $calcA['TTT'],
            'PC_BAS'   => $calcA['BAS'],
            'PC_COV'   => $calcA['COV'],
            'PC_BENE'  => $calcA['BENE'],
            'PC_PBN'   => $calcA['PBN'],
            'PC_CIND1' => $calcA['CIND'],

            // Opción B
            'PC_LNA1'  => $lnaB,
            'PC_FP1'   => trim((string) $request->input('PC_FP1', '')),
            'PC_DTG1'  => round((float) $request->input('PC_DTG1', 0), 2),
            'PC_DTP1'  => round((float) $request->input('PC_DTP1', 0), 2),
            'PC_PGF1'  => round((float) $request->input('PC_PGF1', 0), 2),
            'PC_GFIN1' => round((float) $request->input('PC_GFIN1', 0), 2),
            'PC_CTR1'  => round((float) $request->input('PC_CTR1', 0), 2),
            'PC_DSC1'  => $this->stringATextoLista($request->input('PC_DSC1', '')),
            'PC_OBS1'  => $this->stringATextoLista($request->input('PC_OBS1', '')),
            'PC_BRU1'  => $calcB['BRU'],
            'PC_TDG1'  => $calcB['TDG'],
            'PC_TPP1'  => $calcB['TPP'],
            'PC_NETO1' => $calcB['NETO'],
            'PC_IMPU1' => $calcB['IMPU'],
            'PC_TTT1'  => $calcB['TTT'],
            'PC_BAS1'  => $calcB['BAS'],
            'PC_COV1'  => $calcB['COV'],
            'PC_BENE1' => $calcB['BENE'],
            'PC_PBN1'  => $calcB['PBN'],
            'PC_CIND2' => $calcB['CIND'],

            // Opción C
            'PC_LNA2'  => $lnaC,
            'PC_FP2'   => trim((string) $request->input('PC_FP2', '')),
            'PC_DTG2'  => round((float) $request->input('PC_DTG2', 0), 2),
            'PC_DTP2'  => round((float) $request->input('PC_DTP2', 0), 2),
            'PC_PGF2'  => round((float) $request->input('PC_PGF2', 0), 2),
            'PC_GFIN2' => round((float) $request->input('PC_GFIN2', 0), 2),
            'PC_CTR2'  => round((float) $request->input('PC_CTR2', 0), 2),
            'PC_DSC2'  => $this->stringATextoLista($request->input('PC_DSC2', '')),
            'PC_OBS2'  => $this->stringATextoLista($request->input('PC_OBS2', '')),
            'PC_BRU2'  => $calcC['BRU'],
            'PC_TDG2'  => $calcC['TDG'],
            'PC_TPP2'  => $calcC['TPP'],
            'PC_NETO2' => $calcC['NETO'],
            'PC_IMPU2' => $calcC['IMPU'],
            'PC_TTT2'  => $calcC['TTT'],
            'PC_BAS2'  => $calcC['BAS'],
            'PC_COV2'  => $calcC['COV'],
            'PC_BENE2' => $calcC['BENE'],
            'PC_PBN2'  => $calcC['PBN'],
            'PC_CIND3' => $calcC['CIND'],
        ];

        if ($esUpdate) {
            $datos['ID'] = trim((string) $request->input('id', ''));
        } else {
            // Permitir que a_graba_presu inicialice PC_PCI / PC_REV / PC_UREV si no vienen
            $pci = trim((string) $request->input('PC_PCI', ''));
            if ($pci !== '') {
                $datos['PC_PCI'] = $pci;
            }
        }

        return ['datos' => $datos];
    }

    /**
     * Lee el registro limpio de gsBase con CAMPOS_PRESUPUESTO (sin corrupción de claves ajenas en PC_LNA*).
     */
    private function leerRegistroLimpio(ConexGsbase $conex, $id)
    {
        $res = $this->gsSelect($conex, 'presupuestos', self::CAMPOS_PRESUPUESTO, [['0', '=', (string) $id]]);
        $list = $this->normalizarListaSelect($res);
        if (empty($list)) {
            return null;
        }
        $reg = $list[0];
        $reg['id'] = (string) ($reg['id'] ?? $id);

        // Textos multilínea legibles
        $reg['PC_DSC_TXT']  = $this->textoListaAString($reg['PC_DSC'] ?? []);
        $reg['PC_DSC1_TXT'] = $this->textoListaAString($reg['PC_DSC1'] ?? []);
        $reg['PC_DSC2_TXT'] = $this->textoListaAString($reg['PC_DSC2'] ?? []);
        $reg['PC_OBS_TXT']  = $this->textoListaAString($reg['PC_OBS'] ?? []);
        $reg['PC_OBS1_TXT'] = $this->textoListaAString($reg['PC_OBS1'] ?? []);
        $reg['PC_OBS2_TXT'] = $this->textoListaAString($reg['PC_OBS2'] ?? []);

        // Normalizar líneas de las 3 opciones asegurando 28 cols limpias (fechas Gantt -> 'dd/mm/yyyy' para frontend)
        $reg['PC_LNA']  = $this->normalizarLineasPpto($reg['PC_LNA'] ?? [], true);
        $reg['PC_LNA1'] = $this->normalizarLineasPpto($reg['PC_LNA1'] ?? [], true);
        $reg['PC_LNA2'] = $this->normalizarLineasPpto($reg['PC_LNA2'] ?? [], true);

        // Resolver datos visuales de cabecera relacionados
        $tipc = trim((string) ($reg['PC_TIPC'] ?? 'C')) ?: 'C';
        $reg['PC_TIPC'] = $tipc;
        $ccl = trim((string) ($reg['PC_CCL'] ?? ''));
        $reg['CL_DENO'] = (string) ($reg['PC_NMCL'] ?? '');
        $reg['CL_POB'] = '';
        $reg['CL_TEL'] = '';
        $reg['CL_EMA'] = '';
        $reg['CL_TPIVA'] = 0;
        $reg['CONTACTOS_CLI'] = [];

        if ($ccl !== '') {
            if ($tipc === 'F') {
                $cliList = $this->normalizarListaSelect($this->gsSelect($conex, 'fclientes', '0 FC_DENO FC_POB FC_TEL FC_EMA FC_TPIVA FC_CPA', [['0', '=', $ccl]]));
                if (!empty($cliList)) {
                    $c = $cliList[0];
                    $reg['CL_DENO'] = (string) ($c['FC_DENO'] ?? $reg['CL_DENO']);
                    $reg['CL_POB'] = (string) ($c['FC_POB'] ?? '');
                    $reg['CL_TEL'] = (string) ($c['FC_TEL'] ?? '');
                    $reg['CL_EMA'] = (string) ($c['FC_EMA'] ?? '');
                    $reg['CL_TPIVA'] = (int) ($c['FC_TPIVA'] ?? 0);
                    if (!empty($c['FC_CPA'])) {
                        $txt = $c['FC_CPA'] . (!empty($c['FC_TEL']) ? ' (' . $c['FC_TEL'] . ')' : '');
                        $reg['CONTACTOS_CLI'] = [$txt];
                    }
                }
            } else {
                $cliList = $this->normalizarListaSelect($this->gsSelect($conex, 'clientes', '0 CL_DENO CL_POB CL_TEL CL_EMA CL_TPIVA CL_CAR', [['0', '=', $ccl]]));
                if (!empty($cliList)) {
                    $c = $cliList[0];
                    $reg['CL_DENO'] = (string) ($c['CL_DENO'] ?? $reg['CL_DENO']);
                    $reg['CL_POB'] = (string) ($c['CL_POB'] ?? '');
                    $reg['CL_TEL'] = (string) ($c['CL_TEL'] ?? '');
                    $reg['CL_EMA'] = (string) ($c['FC_EMA'] ?? ($c['CL_EMA'] ?? ''));
                    $reg['CL_TPIVA'] = (int) ($c['CL_TPIVA'] ?? 0);
                    if (!empty($c['CL_CAR']) && is_array($c['CL_CAR'])) {
                        foreach ($c['CL_CAR'] as $cargo) {
                            if (is_array($cargo) && !empty($cargo[0])) {
                                $reg['CONTACTOS_CLI'][] = (string) $cargo[0];
                            }
                        }
                    }
                }
            }
        }

        // Vendedor / Jefe de Obra / Almacén / Tipo Obra / Formas de Pago / Obra
        $vd = trim((string) ($reg['PC_VD'] ?? ''));
        $ges = trim((string) ($reg['PC_GES'] ?? ''));
        $reg['VD_DENO'] = '';
        $reg['PC_NGES'] = '';
        if ($vd !== '') {
            $vList = $this->normalizarListaSelect($this->gsSelect($conex, 'vendedores', '0 VD_DENO', [['0', '=', $vd]]));
            $reg['VD_DENO'] = (string) ($vList[0]['VD_DENO'] ?? '');
        }
        if ($ges !== '') {
            if ($ges === $vd && $reg['VD_DENO'] !== '') {
                $reg['PC_NGES'] = $reg['VD_DENO'];
            } else {
                $gList = $this->normalizarListaSelect($this->gsSelect($conex, 'vendedores', '0 VD_DENO', [['0', '=', $ges]]));
                $reg['PC_NGES'] = (string) ($gList[0]['VD_DENO'] ?? '');
            }
        }

        $alm = trim((string) ($reg['PC_ALM'] ?? ''));
        $reg['AM_DENO'] = '';
        if ($alm !== '') {
            $aList = $this->normalizarListaSelect($this->gsSelect($conex, 'almacenes', '0 AM_DENO', [['0', '=', $alm]]));
            $reg['AM_DENO'] = (string) ($aList[0]['AM_DENO'] ?? '');
        }

        $tpo = trim((string) ($reg['PC_TPO'] ?? ''));
        $reg['TO_DENO'] = '';
        if ($tpo !== '') {
            $tList = $this->normalizarListaSelect($this->gsSelect($conex, 't-obra', '0 TO_DENO', [['0', '=', $tpo]]));
            $reg['TO_DENO'] = (string) ($tList[0]['TO_DENO'] ?? '');
        }

        foreach (['' => 'FP_DENO', '1' => 'FP_DENO1', '2' => 'FP_DENO2'] as $suf => $dest) {
            $fp = trim((string) ($reg['PC_FP' . $suf] ?? ''));
            $reg[$dest] = '';
            if ($fp !== '') {
                $fpList = $this->normalizarListaSelect($this->gsSelect($conex, 'fpago', '0 FP_DENO', [['0', '=', $fp]]));
                $reg[$dest] = (string) ($fpList[0]['FP_DENO'] ?? '');
            }
        }

        // Opción aceptada desde obras
        $reg['OPCION_ACEPTADA_TXT'] = '';
        $obraCod = trim((string) ($reg['PC_OBR'] ?? ''));
        if ($obraCod !== '') {
            $oList = $this->normalizarListaSelect($this->gsSelect($conex, 'obras', '0 OB_PRE OB_DENO', [['0', '=', $obraCod]]));
            if (!empty($oList) && !empty($oList[0]['OB_PRE']) && is_array($oList[0]['OB_PRE'])) {
                foreach ($oList[0]['OB_PRE'] as $preObr) {
                    if (is_array($preObr) && ($preObr[0] ?? '') === $reg['id']) {
                        $reg['OPCION_ACEPTADA_TXT'] = 'OPCIÓN ' . ($preObr[1] ?? '') . ' ACEPTADA';
                        break;
                    }
                }
            }
        }

        // Bloqueos activos
        $reg['BLOQUEOS'] = $this->leerEstadoBloqueos($conex, $reg['id']);

        return $reg;
    }

    private function leerEstadoBloqueos(ConexGsbase $conex, $id)
    {
        $blqs = $this->normalizarListaSelect($this->gsSelect(
            $conex,
            'bloqueos',
            '0 BQ_USU BQ_BLQ BQ_IDCL',
            [['BQ_REG', '=', (string) $id], ['BQ_TBL', '=', 'presupuestos']]
        ));
        $usuarios = [];
        $bloqueadoPor = '';
        foreach ($blqs as $b) {
            $usu = trim((string) ($b['BQ_USU'] ?? ''));
            $blq = (int) ($b['BQ_BLQ'] ?? 0);
            if ($usu !== '') {
                $usuarios[] = $usu;
            }
            if ($blq === 1 && $usu !== '') {
                $bloqueadoPor = $usu;
            }
        }
        return [
            'usuarios' => array_values(array_unique($usuarios)),
            'bloqueado_por' => $bloqueadoPor,
        ];
    }

    /**
     * Endpoint inicial de catálogos y parámetros para Estudio Obra + Árbol dl-arbol-ppto.
     */
    public function bootstrap()
    {
        $conex = new ConexGsbase();
        $params = $this->leerParametrosIva($conex);

        $modOpc = $params['P_MODOPC'] ?? [];
        $modIvaPorLineas = isset($modOpc[1][1]) && $modOpc[1][1] === 'Instalado';
        $modCostesDetallados = isset($modOpc[2][1]) && (string) $modOpc[2][1] === 'Instalado';
        $modFamiliasCoste = isset($modOpc[3][1]) && $modOpc[3][1] === 'Instalado';

        $capitulos = $this->normalizarListaSelect($this->gsSelect($conex, 'capitulos', '0 CA_DENO'));
        $capMap = [];
        foreach ($capitulos as $c) {
            $capMap[(string) ($c['id'] ?? '')] = (string) ($c['CA_DENO'] ?? '');
        }

        $familiasMo = [];
        $fams = $this->normalizarListaSelect($this->gsSelect($conex, 'familias', '0 FM_DENO FM_MO', [['FM_MO', '=', 1]]));
        foreach ($fams as $f) {
            $familiasMo[] = (string) ($f['id'] ?? '');
        }

        $tObra = $this->normalizarListaSelect($this->gsSelect($conex, 't-obra', '0 TO_DENO'));
        $famCoste = $modFamiliasCoste
            ? $this->normalizarListaSelect($this->gsSelect($conex, 'familias-coste', '0 FT_DENO'))
            : [];
        $fcartas = $this->normalizarListaSelect($this->gsSelect($conex, 'fcartas', '0 FA_DENO'));

        return response()->json([
            'ok' => true,
            'parametros' => [
                'P_IVA'       => $params['P_IVA'] ?? [[21, 5.2], [10, 1.4], [4, 0.5], [0, 0]],
                'P_IVAO'      => $params['P_IVAO'] ?? [],
                'P_FIVA'      => $params['P_FIVA'] ?? '',
                'P_GRAP'      => $params['P_GRAP'] ?? ['Alta', 'Media', 'Baja'],
                'P_SINCO'     => !empty($params['P_SINCO']),
                'P_ALM'       => (string) ($params['P_ALM'] ?? ''),
                'P_MAXLIN'    => (int) (($params['P_MAXLIN'] ?? 95) ?: 95),
                'P_DECIPRINT' => (int) (($params['P_DECIPRINT'] ?? 2) ?: 2),
                'P_IGIC'      => !empty($params['P_IGIC']),
                'mod_iva_por_lineas'    => $modIvaPorLineas,
                'mod_costes_detallados' => $modCostesDetallados,
                'mod_familias_coste'    => $modFamiliasCoste,
            ],
            'capitulos'      => $capMap,
            'familias_mo'    => $familiasMo,
            'tipos_obra'     => $tObra,
            'familias_coste' => $famCoste,
            'fcartas'        => $fcartas,
            'usuario'        => Auth::user()->email ?? (Auth::user()->nombre ?? 'web'),
        ]);
    }

    /**
     * Devuelve un Estudio Obra completo y limpio (sin shift de columnas en PC_LNA*).
     */
    public function obtenerRegistroLimpio($id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            return response()->json(['ok' => false, 'msg' => 'Código no especificado.'], 400);
        }
        $conex = new ConexGsbase();
        $reg = $this->leerRegistroLimpio($conex, $id);
        if (!$reg) {
            return response()->json(['ok' => false, 'msg' => 'Estudio no encontrado.'], 404);
        }
        return response()->json(['ok' => true, 'registro' => $reg]);
    }

    /**
     * Resuelve datos completos de un artículo/partida al insertarla en el árbol o tabla
     * (espejo de a_lee_partida, a_CALCU_PVP, a_CALCU_DTO, a_pon_compo).
     */
    public function obtenerPrecioArticulo(Request $request)
    {
        $cdpt = trim((string) $request->input('cdpt', ''));
        $ccl  = trim((string) $request->input('ccl', ''));
        $tipc = trim((string) $request->input('tipc', 'C'));
        $fecha = trim((string) $request->input('fecha', date('d/m/Y')));
        $uds  = (float) $request->input('uds', 1);

        if ($cdpt === '') {
            return response()->json(['ok' => false, 'msg' => 'Código de artículo vacío.'], 400);
        }

        $conex = new ConexGsbase();
        $artList = $this->normalizarListaSelect($this->gsSelect(
            $conex,
            'articulos',
            '0 AR_DENO AR_PVP AR_PCO AR_PTA AR_DTO AR_MAR AR_TIVA AR_FMV AR_DSL AR_DES AR_TARI AR_OFV AR_PRV AR_FAM AR_GRP',
            [['0', '=', $cdpt]]
        ));
        if (empty($artList)) {
            return response()->json(['ok' => false, 'msg' => "Artículo {$cdpt} no encontrado."], 404);
        }
        $pt = $artList[0];

        $pvp = (float) ($pt['AR_PVP'] ?? 0);
        $pco = (float) ($pt['AR_PCO'] ?? 0);
        $dto = 0.0;
        $tiva = (int) ($pt['AR_TIVA'] ?? 0);

        // Si el cliente tiene tarifa, oferta o precio especial (solo para Clientes 'C')
        if ($tipc === 'C' && $ccl !== '') {
            $cliList = $this->normalizarListaSelect($this->gsSelect(
                $conex,
                'clientes',
                '0 CL_TARI CL_TIPO CL_PVES CL_DTF CL_TPIVA',
                [['0', '=', $ccl]]
            ));
            if (!empty($cliList)) {
                $cli = $cliList[0];
                $tari = (string) ($cli['CL_TARI'] ?? '');
                $tpcl = (string) ($cli['CL_TIPO'] ?? '');
                if ($tari !== '' && !empty($pt['AR_TARI']) && is_array($pt['AR_TARI'])) {
                    foreach ($pt['AR_TARI'] as $tRow) {
                        if (is_array($tRow) && ($tRow[0] ?? '') === $tari && isset($tRow[2])) {
                            $pvp = round((float) $tRow[2], 2);
                            break;
                        }
                    }
                }
                if (!empty($cli['CL_DTF']) && is_array($cli['CL_DTF'])) {
                    $fami = (string) ($pt['AR_FAM'] ?? '');
                    foreach ($cli['CL_DTF'] as $dtf) {
                        if (is_array($dtf) && $fami !== '' && str_starts_with($fami, (string) ($dtf[0] ?? ''))) {
                            $dto = (float) ($dtf[1] ?? 0);
                            break;
                        }
                    }
                }
                if (!empty($pt['AR_OFV']) && is_array($pt['AR_OFV'])) {
                    $fecObj = \DateTime::createFromFormat('d/m/Y', $fecha);
                    foreach ($pt['AR_OFV'] as $of) {
                        if (!is_array($of) || count($of) < 7) continue;
                        [$df, $hf, $ofPvp, $ofDto, $tariO, $udsMin, $tpclO] = $of;
                        $dfObj = \DateTime::createFromFormat('d/m/Y', (string) $df);
                        $hfObj = \DateTime::createFromFormat('d/m/Y', (string) $hf);
                        $enFecha = (!$dfObj || !$hfObj || !$fecObj) || ($fecObj >= $dfObj && $fecObj <= $hfObj);
                        if ($enFecha && ($tariO === '' || $tari === $tariO) && ((float) $udsMin == 0 || $uds >= (float) $udsMin) && ($tpclO === '' || $tpcl === $tpclO)) {
                            $pvp = round((float) $ofPvp - round((float) $ofPvp * (float) $ofDto / 100.0, 2), 2);
                            $dto = (float) $ofDto;
                            break;
                        }
                    }
                }
                if (!empty($cli['CL_PVES']) && is_array($cli['CL_PVES'])) {
                    foreach ($cli['CL_PVES'] as $pv) {
                        if (is_array($pv) && ($pv[0] ?? '') === $cdpt) {
                            if ((float) ($pv[2] ?? 0) != 0) $pvp = round((float) $pv[2], 2);
                            if ((float) ($pv[1] ?? 0) != 0) $dto = (float) $pv[1];
                            break;
                        }
                    }
                }
            }
        }

        // Procesar descompuestos (AR_DES) leyendo los unitarios para AR_PTA, AR_DTO, AR_MAR
        $desRaw = is_array($pt['AR_DES'] ?? null) ? $pt['AR_DES'] : [];
        $unitarios = [];
        $costeUnitarios = 0.0;
        $pvpUnitarios = 0.0;
        $cacheUni = [];
        foreach ($desRaw as $ln) {
            if (!is_array($ln)) continue;
            $cdar = (string) ($ln[0] ?? '');
            $prv  = (string) ($ln[1] ?? '');
            $udes = (float) ($ln[2] ?? 0);
            $uCos = (float) ($ln[3] ?? 0);
            $denoCom = (string) ($ln[4] ?? '');
            $uDto = (float) ($ln[5] ?? 0);
            if ($cdar !== '' && !isset($cacheUni[$cdar])) {
                $uList = $this->normalizarListaSelect($this->gsSelect($conex, 'articulos', '0 AR_DENO AR_PTA AR_DTO AR_MAR', [['0', '=', $cdar]]));
                $cacheUni[$cdar] = $uList[0] ?? [];
            }
            $uArt = $cacheUni[$cdar] ?? [];
            $uPta = (float) ($uArt['AR_PTA'] ?? 0);
            $uArtDto = (float) ($uArt['AR_DTO'] ?? 0);
            $uMar = (float) ($uArt['AR_MAR'] ?? 0);
            $uDeno = $denoCom !== '' ? $denoCom : (string) ($uArt['AR_DENO'] ?? $cdar);
            $netoUni = round($uCos - $uCos * $uDto / 100.0, 5);
            $uPvp = round($netoUni + $netoUni * $uMar / 100.0, 5);
            $costeUnitarios += round($udes * $netoUni, 2);
            $pvpUnitarios += round($udes * $uPvp, 2);

            $unitarios[] = [
                'cdar' => $cdar,
                'deno' => $uDeno,
                'cdprv' => $prv,
                'uds' => $udes,
                'coste' => $uCos,
                'dto' => $uDto,
                'margen' => $uMar,
                'pvp' => $uPvp,
                'tarifa' => $uPta,
                'ar_dto' => $uArtDto,
                'ar_mar' => $uMar,
                'deno_comodin' => $denoCom,
            ];
        }
        if (!empty($unitarios)) {
            $pco = round($costeUnitarios, 5);
            if ($pvp == 0.0 && $pvpUnitarios > 0) {
                $pvp = round($pvpUnitarios, 5);
            }
        }

        $dsl = is_array($pt['AR_DSL'] ?? null) ? $pt['AR_DSL'] : [];

        return response()->json([
            'ok' => true,
            'articulo' => [
                'id'        => (string) ($pt['id'] ?? $cdpt),
                'AR_DENO'   => (string) ($pt['AR_DENO'] ?? ''),
                'AR_PVP'    => $pvp,
                'AR_PCO'    => $pco,
                'dto_cli'   => $dto,
                'AR_PTA'    => (float) ($pt['AR_PTA'] ?? 0),
                'AR_DTO'    => (float) ($pt['AR_DTO'] ?? 0),
                'AR_MAR'    => (float) ($pt['AR_MAR'] ?? 0),
                'AR_TIVA'   => $tiva,
                'AR_FMV'    => (string) ($pt['AR_FMV'] ?? ''),
                'AR_PRV'    => (string) ($pt['AR_PRV'] ?? ''),
                'AR_GRP'    => (string) ($pt['AR_GRP'] ?? ''),
                'AR_FAM'    => (string) ($pt['AR_FAM'] ?? ''),
                'AR_DSL'    => $dsl,
                'unitarios' => $unitarios,
            ],
        ]);
    }

    /**
     * Inserta un nuevo Estudio Obra en gsBase (disparando trigger_graba = a_graba_presu).
     */
    public function insertarPresupuestos(presupuestosRequest $request)
    {
        $conex = new ConexGsbase();
        $prep = $this->construirPayloadPresupuesto($request, $conex, false);
        if (isset($prep['error'])) {
            return $this->respuestaError($request, $prep['error']);
        }

        $resRaw = $conex->request_gsBase('ws-web', 'a_insert', json_encode($prep['datos']), true);
        $resDec = $this->jsonDecodeGsBase($resRaw);

        if (!is_array($resDec) || empty($resDec['id'])) {
            $msgError = is_string($resRaw) && trim($resRaw) !== '' && $resRaw !== 'ko'
                ? 'gsBase rechazó el guardado: ' . strip_tags($resRaw)
                : 'Hubo un problema al guardar el Estudio Obra. Inténtelo otra vez.';
            return $this->respuestaError($request, $msgError);
        }

        $nuevoId = (string) $resDec['id'];
        $limpio = $this->leerRegistroLimpio($conex, $nuevoId) ?: $resDec;

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'msg' => 'Estudio Obra guardado satisfactoriamente (Código ' . $nuevoId . ').',
                'registro' => $limpio,
            ]);
        }

        $request->session()->put('accion', 'actualizar');
        $request->session()->flash('message', 'Estudio Obra guardado satisfactoriamente.');
        return redirect('/presupuestos?id=' . urlencode($nuevoId));
    }

    /**
     * Actualiza un Estudio Obra existente en gsBase (a_compru_servido + trigger_graba a_graba_presu).
     */
    public function actualizarPresupuestos(presupuestosRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            return $this->respuestaError($request, 'No se está enviando el Código del estudio. Imposible actualizar.');
        }

        $conex = new ConexGsbase();
        $actual = $this->leerRegistroLimpio($conex, $id);
        if (!$actual) {
            return $this->respuestaError($request, "No existe el Estudio Obra {$id} en gsBase.");
        }

        // Validación equivalente a a_compru_servido en presupuestos_client.py
        $estOld = (string) ($actual['PC_EST'] ?? '');
        $estNew = (string) ($request->input('PC_EST', $estOld) ?: $estOld);
        if ($estOld === 'AC' && $estNew === 'AC') {
            return $this->respuestaError($request, 'No se puede modificar un Estudio Obra con estado Aceptado (AC).');
        }
        if ($estOld === 'NA' && $estNew === 'NA') {
            return $this->respuestaError($request, 'No se puede modificar un Estudio Obra con estado No Aceptado (NA).');
        }
        if (!empty($actual['BLOQUEOS']['bloqueado_por'])) {
            return $this->respuestaError($request, 'El Estudio Obra está bloqueado por ' . $actual['BLOQUEOS']['bloqueado_por'] . ' en gsBase.');
        }

        $prep = $this->construirPayloadPresupuesto($request, $conex, true, $actual);
        if (isset($prep['error'])) {
            return $this->respuestaError($request, $prep['error']);
        }

        $resRaw = $conex->request_gsBase('ws-web', 'a_update', json_encode($prep['datos']), true);
        $resDec = $this->jsonDecodeGsBase($resRaw);

        if (!is_array($resDec) || empty($resDec['id'])) {
            $msgError = is_string($resRaw) && trim($resRaw) !== '' && $resRaw !== 'ko'
                ? 'gsBase rechazó la actualización: ' . strip_tags($resRaw)
                : 'Hubo un problema al actualizar el Estudio Obra.';
            return $this->respuestaError($request, $msgError);
        }

        $limpio = $this->leerRegistroLimpio($conex, $id) ?: $resDec;

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'msg' => 'Estudio Obra actualizado satisfactoriamente.',
                'registro' => $limpio,
            ]);
        }

        $request->session()->put('accion', 'actualizar');
        $request->session()->flash('message', 'Estudio Obra actualizado satisfactoriamente.');
        return redirect('/presupuestos?id=' . urlencode($id));
    }

    /**
     * Borra un Estudio Obra comprobando regla_borra (PC_OBR), a_compru_servido2 (AC/NA) y limpiando dpresupuestos.
     */
    public function borrarPresupuestos(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            return $this->respuestaError($request, 'No se está enviando el ID del registro. Imposible realizar el borrado.');
        }

        $conex = new ConexGsbase();
        $actual = $this->leerRegistroLimpio($conex, $id);
        if (!$actual) {
            return $this->respuestaError($request, "El Estudio Obra {$id} ya no existe.");
        }

        $est = (string) ($actual['PC_EST'] ?? '');
        $obr = trim((string) ($actual['PC_OBR'] ?? ''));
        if ($obr !== '') {
            return $this->respuestaError($request, "No se puede borrar el Estudio Obra porque está vinculado a la Obra {$obr} (regla PC_OBR).");
        }
        if ($est === 'AC') {
            return $this->respuestaError($request, 'No se puede eliminar un Estudio Obra con estado Aceptado (AC).');
        }
        if ($est === 'NA') {
            return $this->respuestaError($request, 'No se puede eliminar un Estudio Obra con estado No Aceptado (NA).');
        }
        if (!empty($actual['BLOQUEOS']['bloqueado_por'])) {
            return $this->respuestaError($request, 'El Estudio Obra está bloqueado por ' . $actual['BLOQUEOS']['bloqueado_por'] . '.');
        }

        // Limpiar documentos asociados en dpresupuestos (equivalente a a_borra_docs)
        $docs = $this->normalizarListaSelect($this->gsSelect($conex, 'dpresupuestos', '0', [['DPC_CDPC', '=', $id]]));
        foreach ($docs as $d) {
            $docId = (string) ($d['id'] ?? '');
            if ($docId !== '') {
                $conex->request_gsBase('ws-web', 'a_delete', json_encode(['tabla' => 'dpresupuestos', 'ID' => $docId]), true);
            }
        }

        $res = $conex->request_gsBase('ws-web', 'a_delete', json_encode(['tabla' => 'presupuestos', 'ID' => $id]), true);
        if (trim((string) $res) === 'ok') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['ok' => true, 'msg' => 'Estudio Obra eliminado satisfactoriamente.']);
            }
            $request->session()->flash('message', 'Estudio Obra eliminado satisfactoriamente.');
            return redirect('/presupuestos');
        }

        return $this->respuestaError($request, 'Hubo un problema al eliminar el Estudio Obra: ' . strip_tags((string) $res));
    }

    /**
     * Duplica un Estudio Obra replicando al_duplicar: a_duplica_presu de presupuestos_server.py.
     */
    public function duplicarPresupuesto(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            return response()->json(['ok' => false, 'msg' => 'Debe guardar o cargar un Estudio Obra antes de duplicar.'], 400);
        }

        $conex = new ConexGsbase();
        $orig = $this->gsSelect($conex, 'presupuestos', self::CAMPOS_PRESUPUESTO, [['0', '=', $id]]);
        $list = $this->normalizarListaSelect($orig);
        if (empty($list)) {
            return response()->json(['ok' => false, 'msg' => "No se encontró el Estudio {$id}."], 404);
        }
        $rg = $list[0];
        unset($rg['id'], $rg['0']);

        $hoy = date('d/m/Y');
        $usuario = Auth::user()->email ?? (Auth::user()->nombre ?? 'web');

        // Replicación exacta de a_duplica_presu (presupuestos_server.py L155-162)
        $rg['tabla']    = 'presupuestos';
        $rg['PC_PCI']   = $id;
        $rg['PC_REV']   = '';
        $rg['PC_UREV']  = '';
        $rg['PC_EST']   = 'PS';
        $rg['PC_EST1']  = 'PS';
        $rg['PC_EST2']  = 'PS';
        $rg['PC_OBR']   = '';
        $rg['PC_PCC']   = '';
        $rg['PC_OAC']   = '';
        $rg['PC_MOT']   = '';
        $rg['PC_CDETR'] = [];
        $rg['PC_FCE']   = $hoy;
        $rg['PC_FEC']   = $hoy;
        $rg['PC_HEST']  = [$hoy];
        $rg['PC_HCE']   = [[$hoy, '', 'Duplica', (string) $usuario]];

        // Garantizar campos 28-col en PC_LNA*
        $rg['PC_LNA']  = $this->normalizarLineasPpto($rg['PC_LNA'] ?? []);
        $rg['PC_LNA1'] = $this->normalizarLineasPpto($rg['PC_LNA1'] ?? []);
        $rg['PC_LNA2'] = $this->normalizarLineasPpto($rg['PC_LNA2'] ?? []);

        $resRaw = $conex->request_gsBase('ws-web', 'a_insert', json_encode($rg), true);
        $resDec = $this->jsonDecodeGsBase($resRaw);

        if (!is_array($resDec) || empty($resDec['id'])) {
            return response()->json(['ok' => false, 'msg' => 'No se pudo duplicar el estudio en gsBase: ' . strip_tags((string) $resRaw)], 500);
        }

        $nuevo = $this->leerRegistroLimpio($conex, $resDec['id']);
        return response()->json([
            'ok' => true,
            'msg' => "Estudio {$id} duplicado en el nuevo Estudio {$resDec['id']}.",
            'registro' => $nuevo,
        ]);
    }

    /**
     * Genera una nueva Revisión replicando a_revisar de presupuestos_server.py (L204-247).
     */
    public function revisarPresupuesto(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            return response()->json(['ok' => false, 'msg' => 'Código no especificado.'], 400);
        }

        $conex = new ConexGsbase();
        $origList = $this->normalizarListaSelect($this->gsSelect($conex, 'presupuestos', self::CAMPOS_PRESUPUESTO, [['0', '=', $id]]));
        if (empty($origList)) {
            return response()->json(['ok' => false, 'msg' => 'Estudio no encontrado.'], 404);
        }
        $rg = $origList[0];

        if (($rg['PC_EST'] ?? '') === 'AC' || ($rg['PC_EST1'] ?? '') === 'AC' || ($rg['PC_EST2'] ?? '') === 'AC') {
            return response()->json(['ok' => false, 'msg' => 'El estudio está Aceptado; utiliza Duplicar en su lugar.'], 422);
        }
        $lnaC = $this->normalizarLineasPpto($rg['PC_LNA2'] ?? []);
        if (empty($lnaC)) {
            return response()->json(['ok' => false, 'msg' => 'Aún tienes disponible la Opción C en el estudio actual; úsala antes de crear una revisión.'], 422);
        }

        // Leer estudio raíz PC_PCI y aumentar PC_UREV ('00' -> '01' -> ...)
        $cdini = trim((string) ($rg['PC_PCI'] ?? '')) ?: $id;
        $iniList = $this->normalizarListaSelect($this->gsSelect($conex, 'presupuestos', '0 PC_UREV', [['0', '=', $cdini]]));
        $urev = !empty($iniList) ? trim((string) ($iniList[0]['PC_UREV'] ?? '')) : '';
        if ($urev === '') {
            $urev = '00';
        }
        $nuevoRevNum = ctype_digit($urev)
            ? str_pad((string) ((int) $urev + 1), max(2, strlen($urev)), '0', STR_PAD_LEFT)
            : '01';

        if (!empty($iniList)) {
            $conex->request_gsBase('ws-web', 'a_update', json_encode([
                'tabla' => 'presupuestos',
                'ID' => $cdini,
                'PC_UREV' => $nuevoRevNum,
            ]), true);
        }

        $pc = $rg;
        unset($pc['id'], $pc['0']);
        $pc['tabla']   = 'presupuestos';
        $pc['PC_PCI']  = $cdini;
        $pc['PC_REV']  = $nuevoRevNum;
        $pc['PC_UREV'] = '';
        $pc['PC_EST']  = 'PS';
        $pc['PC_EST1'] = 'PS';
        $pc['PC_EST2'] = 'PS';
        $pc['PC_OBR']  = '';

        // Promover Opción C -> Opción A
        $pc['PC_LNA']   = $lnaC;
        $pc['PC_FP']    = (string) ($rg['PC_FP2'] ?? '');
        $pc['PC_DTG']   = (float) ($rg['PC_DTG2'] ?? 0);
        $pc['PC_DTP']   = (float) ($rg['PC_DTP2'] ?? 0);
        $pc['PC_PGF']   = (float) ($rg['PC_PGF2'] ?? 0);
        $pc['PC_GFIN']  = (float) ($rg['PC_GFIN2'] ?? 0);
        $pc['PC_CTR']   = (float) ($rg['PC_CTR2'] ?? 0);
        $pc['PC_DSC']   = is_array($rg['PC_DSC2'] ?? null) ? $rg['PC_DSC2'] : $this->stringATextoLista((string) ($rg['PC_DSC2'] ?? ''));
        $pc['PC_OBS']   = is_array($rg['PC_OBS2'] ?? null) ? $rg['PC_OBS2'] : $this->stringATextoLista((string) ($rg['PC_OBS2'] ?? ''));
        $pc['PC_BAS']   = $rg['PC_BAS2'] ?? [];
        $pc['PC_BRU']   = (float) ($rg['PC_BRU2'] ?? 0);
        $pc['PC_TDG']   = (float) ($rg['PC_TDG2'] ?? 0);
        $pc['PC_TPP']   = (float) ($rg['PC_TPP2'] ?? 0);
        $pc['PC_NETO']  = (float) ($rg['PC_NETO2'] ?? 0);
        $pc['PC_IMPU']  = (float) ($rg['PC_IMPU2'] ?? 0);
        $pc['PC_TTT']   = (float) ($rg['PC_TTT2'] ?? 0);
        $pc['PC_COV']   = (float) ($rg['PC_COV2'] ?? 0);
        $pc['PC_BENE']  = (float) ($rg['PC_BENE2'] ?? 0);
        $pc['PC_PBN']   = (float) ($rg['PC_PBN2'] ?? 0);
        $pc['PC_CIND1'] = $rg['PC_CIND3'] ?? [];
        $pc['PC_FDC']   = $rg['PC_FDC2'] ?? [];

        // Limpiar Opción B y C
        foreach (['1', '2'] as $suf) {
            $pc['PC_LNA' . $suf]  = [];
            $pc['PC_FP' . $suf]   = '';
            $pc['PC_DTG' . $suf]  = 0;
            $pc['PC_DTP' . $suf]  = 0;
            $pc['PC_PGF' . $suf]  = 0;
            $pc['PC_GFIN' . $suf] = 0;
            $pc['PC_CTR' . $suf]  = 0;
            $pc['PC_DSC' . $suf]  = [];
            $pc['PC_OBS' . $suf]  = [];
            $pc['PC_BAS' . $suf]  = [];
            $pc['PC_BRU' . $suf]  = 0;
            $pc['PC_TDG' . $suf]  = 0;
            $pc['PC_TPP' . $suf]  = 0;
            $pc['PC_NETO' . $suf] = 0;
            $pc['PC_IMPU' . $suf] = 0;
            $pc['PC_TTT' . $suf]  = 0;
            $pc['PC_COV' . $suf]  = 0;
            $pc['PC_BENE' . $suf] = 0;
            $pc['PC_PBN' . $suf]  = 0;
        }
        $pc['PC_CIND2'] = [];
        $pc['PC_CIND3'] = [];
        $pc['PC_FDC1']  = [];
        $pc['PC_FDC2']  = [];

        $resRaw = $conex->request_gsBase('ws-web', 'a_insert', json_encode($pc), true);
        $resDec = $this->jsonDecodeGsBase($resRaw);
        if (!is_array($resDec) || empty($resDec['id'])) {
            return response()->json(['ok' => false, 'msg' => 'Error al crear la revisión: ' . strip_tags((string) $resRaw)], 500);
        }

        $nuevo = $this->leerRegistroLimpio($conex, $resDec['id']);
        return response()->json([
            'ok' => true,
            'msg' => "Estudio {$id} revisado en el nuevo Estudio {$resDec['id']} (Rev. {$nuevoRevNum}).",
            'registro' => $nuevo,
        ]);
    }

    /**
     * Devuelve el código de la última revisión de un estudio (a_ver_urev).
     */
    public function ultimaRevision($id)
    {
        $id = trim((string) $id);
        $conex = new ConexGsbase();
        $cur = $this->normalizarListaSelect($this->gsSelect($conex, 'presupuestos', '0 PC_PCI', [['0', '=', $id]]));
        if (empty($cur)) {
            return response()->json(['ok' => false, 'msg' => 'Estudio no encontrado.'], 404);
        }
        $cdpci = trim((string) ($cur[0]['PC_PCI'] ?? '')) ?: $id;
        $revs = $this->normalizarListaSelect($this->gsSelect($conex, 'presupuestos', '0 PC_REV PC_FEC PC_EST', [['PC_PCI', '=', $cdpci]]));
        usort($revs, function ($a, $b) {
            return strcmp((string) ($a['PC_REV'] ?? ''), (string) ($b['PC_REV'] ?? ''));
        });
        $ultimo = !empty($revs) ? (string) ($revs[count($revs) - 1]['id'] ?? $id) : $id;
        return response()->json([
            'ok' => true,
            'ultimo_id' => $ultimo,
            'revisiones' => $revs,
        ]);
    }

    /**
     * Cambia el estado del Estudio Obra replicando a_elige_estado (CF, PS, NA) + histórico PC_HEST / PC_HCE.
     */
    public function cambiarEstado(Request $request, $id)
    {
        $id = trim((string) $id);
        $nuevoEst = trim((string) $request->input('estado', ''));
        $motivo = trim((string) $request->input('motivo', ''));

        if (!in_array($nuevoEst, ['CF', 'PS', 'NA'], true)) {
            return response()->json(['ok' => false, 'msg' => 'Estado no permitido (solo CF, PS o NA).'], 422);
        }

        $conex = new ConexGsbase();
        $actual = $this->leerRegistroLimpio($conex, $id);
        if (!$actual) {
            return response()->json(['ok' => false, 'msg' => 'Estudio no encontrado.'], 404);
        }

        $estAnt = (string) ($actual['PC_EST'] ?? 'CF');
        if ($estAnt === 'AC') {
            return response()->json(['ok' => false, 'msg' => 'No puedes cambiar el estado de un estudio Aceptado; duplícalo.'], 422);
        }

        if ($nuevoEst === 'PS') {
            $params = $this->leerParametrosIva($conex);
            $modOpc = $params['P_MODOPC'] ?? [];
            $modCostesDet = isset($modOpc[2][1]) && (string) $modOpc[2][1] === 'Instalado';
            $permitirCero = !empty($params['P_SINCO']);
            if ($modCostesDet && !$permitirCero) {
                $sinCoste = [];
                foreach ($actual['PC_LNA'] as $ln) {
                    if ((float) ($ln[21] ?? 0) == 0.0) {
                        $sinCoste[] = $ln[0];
                    }
                }
                if (!empty($sinCoste)) {
                    return response()->json([
                        'ok' => false,
                        'msg' => 'No puedes pasar a Presentado con partidas sin mediciones de coste: ' . implode(', ', $sinCoste),
                    ], 422);
                }
            }
        }

        if ($nuevoEst === 'NA' && $motivo === '') {
            return response()->json(['ok' => false, 'msg' => 'Debes indicar un motivo de rechazo.'], 422);
        }

        $hoy = date('d/m/Y');
        $usuario = Auth::user()->email ?? (Auth::user()->nombre ?? 'web');

        $mapaIdx = ['CF' => 0, 'PS' => 1, 'NA' => 2];
        $hest = is_array($actual['PC_HEST'] ?? null) ? $actual['PC_HEST'] : [];
        $idxEstado = $mapaIdx[$nuevoEst];
        while (count($hest) <= $idxEstado) {
            $hest[] = '';
        }
        if ($nuevoEst !== $estAnt) {
            $hest[$idxEstado] = $hoy;
        }
        // Filtrar vacíos al final pero conservar posiciones previas rellenables
        $hestSend = [];
        foreach ($hest as $f) {
            $fs = trim((string) $f);
            $hestSend[] = $fs !== '' ? $fs : $hoy;
        }

        $hce = is_array($actual['PC_HCE'] ?? null) ? $actual['PC_HCE'] : [];
        if ($nuevoEst !== $estAnt) {
            $hce[] = [$hoy, $estAnt, $nuevoEst, (string) $usuario];
        }

        $upd = [
            'tabla'   => 'presupuestos',
            'ID'      => $id,
            'PC_EST'  => $nuevoEst,
            'PC_FCE'  => $hoy,
            'PC_MOT'  => $nuevoEst === 'NA' ? $motivo : '',
            'PC_HEST' => $hestSend,
            'PC_HCE'  => $hce,
        ];

        $resRaw = $conex->request_gsBase('ws-web', 'a_update', json_encode($upd), true);
        $resDec = $this->jsonDecodeGsBase($resRaw);
        if (!is_array($resDec) || empty($resDec['id'])) {
            return response()->json(['ok' => false, 'msg' => 'Error al actualizar estado: ' . strip_tags((string) $resRaw)], 500);
        }

        $limpio = $this->leerRegistroLimpio($conex, $id);
        return response()->json([
            'ok' => true,
            'msg' => "Estado actualizado a {$nuevoEst}.",
            'registro' => $limpio,
        ]);
    }

    /**
     * Consulta los bloqueos en tiempo real del estudio en gsBase.
     */
    public function consultarBloqueos($id)
    {
        $conex = new ConexGsbase();
        return response()->json(['ok' => true, 'bloqueos' => $this->leerEstadoBloqueos($conex, trim((string) $id))]);
    }

    /**
     * Lista documentos adjuntos en dpresupuestos para un Estudio Obra.
     */
    public function obtenerDocumentacion($id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            return response()->json(['ok' => false, 'documentos' => []]);
        }
        $conex = new ConexGsbase();
        $docs = $this->normalizarListaSelect($this->gsSelect(
            $conex,
            'dpresupuestos',
            '0 DPC_DENO DPC_FEC DPC_AU DPC_CDPC',
            [['DPC_CDPC', '=', $id]],
            '-DPC_FEC'
        ));
        return response()->json(['ok' => true, 'documentos' => $docs]);
    }

    /**
     * Sube o actualiza un documento adjunto en dpresupuestos.
     */
    public function subirDocumento(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '' || !$request->hasFile('fichero')) {
            return response()->json(['ok' => false, 'msg' => 'Falta código de estudio o archivo.'], 400);
        }
        $file = $request->file('fichero');
        $nombreOrig = $file->getClientOriginalName();
        $docId = str_starts_with($nombreOrig, $id) ? $nombreOrig : $id . $nombreOrig;
        $deno = trim((string) $request->input('DPC_DENO', $nombreOrig)) ?: $nombreOrig;
        $autor = Auth::user()->email ?? (Auth::user()->nombre ?? 'web');
        $b64 = base64_encode(file_get_contents($file->getRealPath()));

        $conex = new ConexGsbase();
        $exist = $this->normalizarListaSelect($this->gsSelect($conex, 'dpresupuestos', '0', [['0', '=', $docId]]));
        $payload = [
            'tabla'    => 'dpresupuestos',
            'ID'       => $docId,
            'DPC_DENO' => $deno,
            'DPC_FEC'  => date('d/m/Y'),
            'DPC_AU'   => (string) $autor,
            'DPC_CDPC' => $id,
            'DPC_TXT'  => $b64,
        ];
        $accion = empty($exist) ? 'a_insert' : 'a_update';
        $resRaw = $conex->request_gsBase('ws-web', $accion, json_encode($payload), true);
        $resDec = $this->jsonDecodeGsBase($resRaw);
        if (!is_array($resDec) || empty($resDec['id'])) {
            return response()->json(['ok' => false, 'msg' => 'No se pudo subir el documento: ' . strip_tags((string) $resRaw)], 500);
        }
        return response()->json(['ok' => true, 'msg' => 'Documento guardado correctamente.']);
    }

    /**
     * Descarga un documento de dpresupuestos.
     */
    public function descargarDocumento($id, $docId)
    {
        $conex = new ConexGsbase();
        $docs = $this->normalizarListaSelect($this->gsSelect($conex, 'dpresupuestos', '0 DPC_DENO DPC_TXT', [['0', '=', (string) $docId]]));
        if (empty($docs)) {
            abort(404, 'Documento no encontrado.');
        }
        $deno = trim((string) ($docs[0]['DPC_DENO'] ?? $docId));
        $txt = (string) ($docs[0]['DPC_TXT'] ?? '');
        $bin = base64_decode($txt, true);
        if ($bin === false || $bin === '') {
            $bin = $txt;
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->buffer($bin) ?: 'application/octet-stream';
        return response($bin)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline; filename="' . addslashes($deno) . '"');
    }

    /**
     * Elimina un documento de dpresupuestos.
     */
    public function borrarDocumento($id, $docId)
    {
        $conex = new ConexGsbase();
        $res = $conex->request_gsBase('ws-web', 'a_delete', json_encode(['tabla' => 'dpresupuestos', 'ID' => (string) $docId]), true);
        return response()->json(['ok' => trim((string) $res) === 'ok']);
    }

    /**
     * Acepta el presupuesto generando Pedido de Cliente (endpoint legado conservado).
     */
    public function aceptarPresupuestos($id)
    {
        $msg = 'Llamada Ajax para aceptar Presupuesto cliente';
        $datos = json_encode(['tabla' => 'presupuestos', 'id' => $id]);
        $conexGsbase = new ConexGsbase();
        $registro = $conexGsbase->request_gsBase('ws-web', 'a_genera_pedido_desde_presupuesto_de_cliente', $datos, true);
        $registro = $this->jsonDecodeGsBase($registro);

        return response()->json([
            'msg' => $msg,
            'registro' => $registro,
        ], 200);
    }

    /**
     * Impresión HTML → PDF de Estudio Obra replicando a_imprime + diálogo D3 de presupuestos_client.py.
     */
    public function imprimirEstudio(Request $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            abort(400, 'Debe indicar un código de Estudio Obra.');
        }
        $opcion = strtoupper(trim((string) $request->input('opcion', 'A')));
        if (!in_array($opcion, ['A', 'B', 'C'], true)) {
            $opcion = 'A';
        }
        $suf = $opcion === 'B' ? '1' : ($opcion === 'C' ? '2' : '');

        $opts = [
            'valorar_presupuesto' => $request->boolean('valorar_presupuesto', true),
            'valorar_capitulos'   => $request->boolean('valorar_capitulos', true),
            'imprimir_capitulos'  => $request->boolean('imprimir_capitulos', true),
            'imprimir_mediciones' => $request->boolean('imprimir_mediciones', true),
            'imprimir_desc_ext'   => $request->boolean('imprimir_desc_ext', true),
            'imprimir_unitarios'  => $request->boolean('imprimir_unitarios', false),
            'imprimir_unidades'   => $request->boolean('imprimir_unidades', true),
            'imprimir_sin_iva'    => $request->boolean('imprimir_sin_iva', false),
            'imprimir_totales'    => $request->boolean('imprimir_totales', true),
            'imprimir_proforma'   => $request->boolean('imprimir_proforma', false),
            'imprimir_cond_gen'   => $request->boolean('imprimir_cond_gen', false),
            'imprimir_sin_logo'   => $request->boolean('imprimir_sin_logo', false),
        ];

        $conex = new ConexGsbase();
        $reg = $this->leerRegistroLimpio($conex, $id);
        if (!$reg) {
            abort(404, 'Estudio Obra no encontrado.');
        }

        $params = $this->leerParametrosIva($conex);
        $empresaList = $this->normalizarListaSelect($this->gsSelect($conex, 'parametros', '0 P_NME P_DOM P_CDP P_POB P_PRV P_TEL P_MAIL P_REG P_ANXV P_COLC P_COLT', [['ID', '=', '0']]));
        $empresa = $empresaList[0] ?? [];

        // Datos cliente completo
        $cliDatos = ['DENO' => $reg['CL_DENO'], 'CIF' => '', 'DOM' => '', 'POB' => '', 'CDP' => '', 'PROV' => ''];
        $ccl = trim((string) ($reg['PC_CCL'] ?? ''));
        if ($ccl !== '') {
            if (($reg['PC_TIPC'] ?? 'C') === 'F') {
                $cl = $this->normalizarListaSelect($this->gsSelect($conex, 'fclientes', '0 FC_DENO FC_CIF FC_DOM FC_CDP FC_POB FC_PROV', [['0', '=', $ccl]]));
                if (!empty($cl)) {
                    $cliDatos = [
                        'DENO' => $cl[0]['FC_DENO'] ?? '',
                        'CIF'  => $cl[0]['FC_CIF'] ?? '',
                        'DOM'  => $cl[0]['FC_DOM'] ?? '',
                        'POB'  => $cl[0]['FC_POB'] ?? '',
                        'CDP'  => $cl[0]['FC_CDP'] ?? '',
                        'PROV' => $cl[0]['FC_PROV'] ?? '',
                    ];
                }
            } else {
                $cl = $this->normalizarListaSelect($this->gsSelect($conex, 'clientes', '0 CL_DENO CL_CIF CL_DOM CL_CDP CL_POB CL_PROV', [['0', '=', $ccl]]));
                if (!empty($cl)) {
                    $cliDatos = [
                        'DENO' => $cl[0]['CL_DENO'] ?? '',
                        'CIF'  => $cl[0]['CL_CIF'] ?? '',
                        'DOM'  => $cl[0]['CL_DOM'] ?? '',
                        'POB'  => $cl[0]['CL_POB'] ?? '',
                        'CDP'  => $cl[0]['CL_CDP'] ?? '',
                        'PROV' => $cl[0]['CL_PROV'] ?? '',
                    ];
                }
            }
        }

        // Mapa capítulos y artículos usados
        $caps = $this->normalizarListaSelect($this->gsSelect($conex, 'capitulos', '0 CA_DENO'));
        $capDenos = [];
        foreach ($caps as $c) {
            $capDenos[(string) ($c['id'] ?? '')] = (string) ($c['CA_DENO'] ?? '');
        }

        $lna = $reg['PC_LNA' . $suf] ?? [];
        // Filtrar No Imprimir == 1 y ordenar por Num.Linea Impresión (ln[12])
        $lnaImp = [];
        $artDenos = [];
        foreach ($lna as $ln) {
            if ((int) ($ln[27] ?? 0) === 1) {
                continue;
            }
            $lnaImp[] = $ln;
        }
        usort($lnaImp, function ($a, $b) {
            return strnatcmp((string) ($a[12] ?? ''), (string) ($b[12] ?? ''));
        });

        // Renumeración limpia cuando hay líneas excluidas
        $capIdx = 0;
        $capAnt = null;
        $ptIdx = 0;
        $subDenos = [];
        $capTotales = [];
        $subTotales = [];

        foreach ($lnaImp as &$ln) {
            $cap = (string) ($ln[5] ?? '');
            if ($capAnt !== $cap) {
                $capIdx++;
                $capAnt = $cap;
                $ptIdx = 0;
            }
            $ptIdx++;
            $uds = (float) ($ln[1] ?? 0);
            $pvp = (float) ($ln[2] ?? 0);
            $dto = (float) ($ln[3] ?? 0);
            $imp = round($uds * ($pvp - round($pvp * $dto / 100.0, 5)), 2);
            $capTotales[$cap] = round(($capTotales[$cap] ?? 0) + $imp, 2);

            $subs = $this->parsePythonOrJsonList($ln[17] ?? '[]', []);
            $ln['_subs'] = $subs;
            foreach ($subs as $sb) {
                $sbId = (string) ($sb[0] ?? '');
                if ($sbId !== '') {
                    $subTotales[$cap . '|' . $sbId] = round(($subTotales[$cap . '|' . $sbId] ?? 0) + $imp, 2);
                    $subDenos[$cap . '|' . $sbId] = ltrim((string) ($sb[2] ?? ''), '|-');
                }
            }

            $cda = (string) ($ln[0] ?? '');
            if ($cda !== '' && !isset($artDenos[$cda])) {
                $al = $this->normalizarListaSelect($this->gsSelect($conex, 'articulos', '0 AR_DENO AR_FMV', [['0', '=', $cda]]));
                $artDenos[$cda] = $al[0] ?? ['AR_DENO' => $cda, 'AR_FMV' => ''];
            }
        }
        unset($ln);

        // Anexo condiciones generales (t-obra o parámetros)
        $anexoCond = '';
        if ($opts['imprimir_cond_gen']) {
            $tpo = trim((string) ($reg['PC_TPO'] ?? ''));
            if ($tpo !== '') {
                $tObr = $this->normalizarListaSelect($this->gsSelect($conex, 't-obra', '0 TO_RTF', [['0', '=', $tpo]]));
                $anexoCond = trim((string) ($tObr[0]['TO_RTF'] ?? ''));
            }
            if ($anexoCond === '') {
                $anexoCond = trim((string) ($empresa['P_ANXV'] ?? ''));
            }
        }

        $cindKey = $opcion === 'B' ? 'PC_CIND2' : ($opcion === 'C' ? 'PC_CIND3' : 'PC_CIND1');
        $cind = $reg[$cindKey] ?? [];
        $ivTable = $params['P_IVA'] ?? [[21, 5.2], [10, 1.4], [4, 0.5], [0, 0]];

        $view = \View::make('pdf.estudio_obra', [
            'reg'        => $reg,
            'opcion'     => $opcion,
            'suf'        => $suf,
            'opts'       => $opts,
            'empresa'    => $empresa,
            'cliDatos'   => $cliDatos,
            'lnaImp'     => $lnaImp,
            'capDenos'   => $capDenos,
            'capTotales' => $capTotales,
            'subTotales' => $subTotales,
            'artDenos'   => $artDenos,
            'ivTable'    => $ivTable,
            'cind'       => $cind,
            'anexoCond'  => $anexoCond,
        ])->render();

        $pdf = \App::make('dompdf.wrapper');
        $pdf->loadHTML($view);
        return $pdf->stream('Estudio_Obra_' . $id . '_Opc_' . $opcion . '.pdf');
    }

    /**
     * Genera PDF horizontal del Diagrama de Gantt (replicando a_imprimir de dl-gantt_client.py).
     */
    public function imprimirGantt(Request $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            abort(404, 'Estudio no especificado.');
        }

        $conex = new ConexGsbase();
        $reg = $this->leerRegistroLimpio($conex, $id);
        if (!$reg) {
            abort(404, 'Estudio no encontrado.');
        }

        $empList = $this->normalizarListaSelect($this->gsSelect($conex, 'empresa', '0 EMP_NM EMP_NOM EMP_NIF EMP_DOM EMP_CPO EMP_POB EMP_PRV EMP_TEL EMP_EMA'));
        $empresa = $empList[0] ?? [];

        $opcion = strtoupper(trim((string) $request->input('opcion', 'A')));
        $campoLna = $opcion === 'B' ? 'PC_LNA1' : ($opcion === 'C' ? 'PC_LNA2' : 'PC_LNA');

        $lineasSnapshot = $request->input('lineas_json', '');
        if (is_string($lineasSnapshot) && trim($lineasSnapshot) !== '') {
            $lineas = $this->normalizarLineasPpto($lineasSnapshot, true);
        } else {
            $lineas = $reg[$campoLna] ?? [];
        }

        $ordenFechas = (bool) $request->input('ordenar_fechas', false);
        $soloCapitulos = (bool) $request->input('solo_capitulos', false);

        // Agrupar capítulos y tareas con fechas válidas (en dd/mm/yyyy -> timestamp UTC para cálculos exactos)
        $caps = [];
        $tareas = [];
        $minTs = null;
        $maxTs = null;

        $parseDmyUtc = function ($dmy) {
            if (!preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', trim((string) $dmy), $m)) {
                return null;
            }
            return gmmktime(0, 0, 0, (int) $m[2], (int) $m[1], (int) $m[3]);
        };

        // Nombres de capítulos y artículos desde gsBase / FDC
        $campoFdc = $opcion === 'B' ? 'PC_FDC1' : ($opcion === 'C' ? 'PC_FDC2' : 'PC_FDC');
        $capDescMap = [];
        $fdcList = $this->parsePythonOrJsonList($reg[$campoFdc] ?? [], []);
        if (is_array($fdcList)) {
            foreach ($fdcList as $fc) {
                if (is_array($fc) && !empty($fc[0])) {
                    $capDescMap[trim((string) $fc[0])] = trim((string) ($fc[1] ?? ''));
                }
            }
        }
        $capsDb = $this->normalizarListaSelect($this->gsSelect($conex, 'capitulos', '0 CAP_DEN'));
        foreach ($capsDb as $cp) {
            $k = trim((string) ($cp['id'] ?? ''));
            if ($k !== '' && !isset($capDescMap[$k])) {
                $capDescMap[$k] = trim((string) ($cp['CAP_DEN'] ?? ''));
            }
        }

        $artsDb = $this->normalizarListaSelect($this->gsSelect($conex, 'articulos', '0 AR_DEN'));
        $artDescMap = [];
        foreach ($artsDb as $ar) {
            $k = trim((string) ($ar['id'] ?? ''));
            if ($k !== '') {
                $artDescMap[$k] = trim((string) ($ar['AR_DEN'] ?? ''));
            }
        }

        $capOrder = 0;
        $lineOrder = 0;
        foreach ($lineas as $ln) {
            $capCod = trim((string) ($ln[5] ?? ''));
            $capNom = $capDescMap[$capCod] ?? $capCod;
            if (!isset($caps[$capCod])) {
                $caps[$capCod] = [
                    'codigo' => $capCod,
                    'nombre' => $capNom ?: ($capCod ?: 'Sin Capítulo'),
                    'orden' => $capOrder++,
                    'min_ts' => null,
                    'max_ts' => null,
                ];
            }
            $gantt = $this->parsePythonOrJsonList($ln[14] ?? '[]', []);
            if (!is_array($gantt)) {
                continue;
            }
            $partCod = trim((string) ($ln[0] ?? ''));
            $partNom = trim((string) ($ln[8] ?? '')) ?: ($artDescMap[$partCod] ?? $partCod);
            $numLin = trim((string) ($ln[12] ?? '')) ?: (string) ($ln[25] ?? '');

            foreach ($gantt as $t) {
                if (!is_array($t)) {
                    continue;
                }
                $iniStr = (string) ($t[0] ?? '');
                $dias = max(1, (int) ($t[1] ?? 1));
                $finStr = (string) ($t[2] ?? '');
                $descT = trim((string) ($t[3] ?? ''));
                $tsIni = $parseDmyUtc($iniStr);
                if ($tsIni === null) {
                    continue;
                }
                $tsFin = $tsIni + (($dias - 1) * 86400);
                if ($finStr !== '') {
                    $tsFinParsed = $parseDmyUtc($finStr);
                    if ($tsFinParsed !== null && $tsFinParsed >= $tsIni) {
                        $tsFin = $tsFinParsed;
                        $dias = (int) floor(($tsFin - $tsIni) / 86400) + 1;
                    }
                }
                $minTs = $minTs === null ? $tsIni : min($minTs, $tsIni);
                $maxTs = $maxTs === null ? $tsFin : max($maxTs, $tsFin);

                if ($caps[$capCod]['min_ts'] === null || $tsIni < $caps[$capCod]['min_ts']) {
                    $caps[$capCod]['min_ts'] = $tsIni;
                }
                if ($caps[$capCod]['max_ts'] === null || $tsFin > $caps[$capCod]['max_ts']) {
                    $caps[$capCod]['max_ts'] = $tsFin;
                }

                $tareas[] = [
                    'cap' => $capCod,
                    'cap_orden' => $caps[$capCod]['orden'],
                    'orden' => $lineOrder++,
                    'num_lin' => $numLin,
                    'articulo' => $partCod,
                    'titulo' => $descT !== '' ? $descT : $partNom,
                    'ini_ts' => $tsIni,
                    'fin_ts' => $tsFin,
                    'ini_str' => gmdate('d/m/Y', $tsIni),
                    'fin_str' => gmdate('d/m/Y', $tsFin),
                    'dias' => $dias,
                ];
            }
        }

        // Construir filas ordenadas (capítulos + partidas o solo capítulos)
        $capsLista = array_values(array_filter($caps, function ($c) {
            return $c['min_ts'] !== null && $c['max_ts'] !== null;
        }));

        if ($ordenFechas) {
            usort($capsLista, function ($a, $b) {
                return ($a['min_ts'] <=> $b['min_ts']) ?: ($a['orden'] <=> $b['orden']);
            });
            usort($tareas, function ($a, $b) {
                return ($a['ini_ts'] <=> $b['ini_ts']) ?: ($a['orden'] <=> $b['orden']);
            });
        }

        $filas = [];
        if ($soloCapitulos) {
            foreach ($capsLista as $c) {
                $filas[] = [
                    'es_cap' => true,
                    'etiqueta' => trim($c['codigo'] . ' - ' . $c['nombre']),
                    'ini_ts' => $c['min_ts'],
                    'fin_ts' => $c['max_ts'],
                    'ini_str' => gmdate('d/m/Y', $c['min_ts']),
                    'fin_str' => gmdate('d/m/Y', $c['max_ts']),
                    'dias' => (int) floor(($c['max_ts'] - $c['min_ts']) / 86400) + 1,
                ];
            }
        } elseif ($ordenFechas) {
            // Igual que dl-gantt cuando Ordenar por Fechas está activo: primero capítulos o agrupado cronológico
            $capShown = [];
            foreach ($tareas as $t) {
                if (!isset($capShown[$t['cap']]) && isset($caps[$t['cap']]) && $caps[$t['cap']]['min_ts'] !== null) {
                    $c = $caps[$t['cap']];
                    $capShown[$t['cap']] = true;
                    $filas[] = [
                        'es_cap' => true,
                        'etiqueta' => trim($c['codigo'] . ' - ' . $c['nombre']),
                        'ini_ts' => $c['min_ts'],
                        'fin_ts' => $c['max_ts'],
                        'ini_str' => gmdate('d/m/Y', $c['min_ts']),
                        'fin_str' => gmdate('d/m/Y', $c['max_ts']),
                        'dias' => (int) floor(($c['max_ts'] - $c['min_ts']) / 86400) + 1,
                    ];
                }
                $filas[] = [
                    'es_cap' => false,
                    'etiqueta' => trim(($t['num_lin'] ?: $t['articulo']) . ' ' . $t['titulo']),
                    'ini_ts' => $t['ini_ts'],
                    'fin_ts' => $t['fin_ts'],
                    'ini_str' => $t['ini_str'],
                    'fin_str' => $t['fin_str'],
                    'dias' => $t['dias'],
                ];
            }
        } else {
            foreach ($capsLista as $c) {
                $filas[] = [
                    'es_cap' => true,
                    'etiqueta' => trim($c['codigo'] . ' - ' . $c['nombre']),
                    'ini_ts' => $c['min_ts'],
                    'fin_ts' => $c['max_ts'],
                    'ini_str' => gmdate('d/m/Y', $c['min_ts']),
                    'fin_str' => gmdate('d/m/Y', $c['max_ts']),
                    'dias' => (int) floor(($c['max_ts'] - $c['min_ts']) / 86400) + 1,
                ];
                foreach ($tareas as $t) {
                    if ($t['cap'] === $c['codigo']) {
                        $filas[] = [
                            'es_cap' => false,
                            'etiqueta' => trim(($t['num_lin'] ?: $t['articulo']) . ' ' . $t['titulo']),
                            'ini_ts' => $t['ini_ts'],
                            'fin_ts' => $t['fin_ts'],
                            'ini_str' => $t['ini_str'],
                            'fin_str' => $t['fin_str'],
                            'dias' => $t['dias'],
                        ];
                    }
                }
            }
        }

        $totalDiasProyecto = ($minTs !== null && $maxTs !== null)
            ? ((int) floor(($maxTs - $minTs) / 86400) + 1)
            : 0;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.gantt_estudio', [
            'reg' => $reg,
            'empresa' => $empresa,
            'opcion' => $opcion,
            'orden_fechas' => $ordenFechas,
            'solo_capitulos' => $soloCapitulos,
            'min_ts' => $minTs,
            'max_ts' => $maxTs,
            'total_dias' => $totalDiasProyecto,
            'filas' => $filas,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Gantt_Estudio_' . $id . '_Opc_' . $opcion . '.pdf');
    }

    private function respuestaError(Request $request, $mensaje)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => false, 'msg' => $mensaje], 422);
        }
        $request->session()->flash('error', $mensaje);
        return redirect(session()->get('ruta_origen', '/presupuestos'))->withInput();
    }
}
