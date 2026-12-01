<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Auth\ConexGsbase;
use App\Http\Requests\parametrosRequest;

class parametrosController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Normaliza un array de subcolumnas (grid) estructurado con claves c0, c1... para compatibilidad con parsea_lista() en gsBase.
     */
    private function normalizarArraySubcolumnas($grid, $numSubcolsEsperadas = 0) {
        if (empty($grid)) {
            return [];
        }
        if (is_string($grid)) {
            $dec = json_decode($grid, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $grid = $dec;
            } else {
                return [];
            }
        }
        if (!is_array($grid)) {
            return [];
        }

        $res = [];
        foreach ($grid as $fila) {
            $filaDict = [];
            if (is_array($fila)) {
                $colIdx = 0;
                foreach ($fila as $k => $col) {
                    $val = is_array($col) ? json_encode($col) : (string)$col;
                    if (is_string($k) && str_starts_with($k, 'c')) {
                        $filaDict[$k] = $val;
                    } else {
                        $filaDict['c' . $colIdx] = $val;
                        $colIdx++;
                    }
                }
            } elseif (is_string($fila) || is_numeric($fila)) {
                $filaDict['c0'] = (string)$fila;
            }

            if (!empty($filaDict)) {
                if ($numSubcolsEsperadas > 0) {
                    $filtered = [];
                    for ($k = 0; $k < $numSubcolsEsperadas; $k++) {
                        $filtered['c' . $k] = $filaDict['c' . $k] ?? '';
                    }
                    $filaDict = $filtered;
                }
                $res[] = $filaDict;
            }
        }
        return $res;
    }

    /**
     * Convierte un texto RTF (Rich Text Format) a formato HTML limpio para visualización y edición web.
     */
    private function rtfToHtml($rtf) {
        if (empty($rtf) || !is_string($rtf)) return '';
        $trimmed = trim($rtf);
        if (!str_starts_with($trimmed, '{\\rtf') && !str_starts_with($trimmed, '{\rtf')) {
            return nl2br(htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8'));
        }

        $len = strlen($trimmed);
        $html = '';
        $stack = [];
        $groupLevel = 0;
        $skipGroupLevel = 0;

        $inBold = false;
        $inItalic = false;
        $inUnderline = false;

        $i = 0;
        while ($i < $len) {
            $c = $trimmed[$i];

            if ($c === '{') {
                $groupLevel++;
                if ($skipGroupLevel === 0) {
                    $sub = substr($trimmed, $i + 1, 20);
                    if (preg_match('/^(\\\\\\*|\\\\fonttbl|\\\\colortbl|\\\\stylesheet|\\\\info|\\\\pict|\\\\themedata)/', $sub)) {
                        $skipGroupLevel = $groupLevel;
                    }
                }
                array_push($stack, ['b' => $inBold, 'i' => $inItalic, 'u' => $inUnderline]);
                $i++;
                continue;
            }

            if ($c === '}') {
                if ($groupLevel === $skipGroupLevel) {
                    $skipGroupLevel = 0;
                }
                $groupLevel--;
                if (!empty($stack)) {
                    $prev = array_pop($stack);
                    if ($inBold && !$prev['b']) { $html .= '</b>'; $inBold = false; }
                    if ($inItalic && !$prev['i']) { $html .= '</i>'; $inItalic = false; }
                    if ($inUnderline && !$prev['u']) { $html .= '</u>'; $inUnderline = false; }
                }
                $i++;
                continue;
            }

            if ($skipGroupLevel > 0) {
                $i++;
                continue;
            }

            if ($c === '\\') {
                $i++;
                if ($i >= $len) break;
                $next = $trimmed[$i];

                if ($next === '\\' || $next === '{' || $next === '}') {
                    $html .= htmlspecialchars($next, ENT_QUOTES, 'UTF-8');
                    $i++;
                    continue;
                }

                if ($next === "'") {
                    $hex = substr($trimmed, $i + 1, 2);
                    $byte = hexdec($hex);
                    $char = mb_convert_encoding(chr($byte), 'UTF-8', 'Windows-1252');
                    $html .= htmlspecialchars($char, ENT_QUOTES, 'UTF-8');
                    $i += 3;
                    continue;
                }

                if (ctype_alpha($next)) {
                    $word = '';
                    while ($i < $len && ctype_alpha($trimmed[$i])) {
                        $word .= $trimmed[$i];
                        $i++;
                    }
                    $param = '';
                    if ($i < $len && ($trimmed[$i] === '-' || ctype_digit($trimmed[$i]))) {
                        if ($trimmed[$i] === '-') {
                            $param .= '-';
                            $i++;
                        }
                        while ($i < $len && ctype_digit($trimmed[$i])) {
                            $param .= $trimmed[$i];
                            $i++;
                        }
                    }
                    if ($i < $len && $trimmed[$i] === ' ') {
                        $i++;
                    }

                    switch ($word) {
                        case 'par':
                        case 'line':
                            $html .= "<br>\n";
                            break;
                        case 'tab':
                            $html .= "&emsp;";
                            break;
                        case 'b':
                            if ($param === '0') {
                                if ($inBold) { $html .= '</b>'; $inBold = false; }
                            } else {
                                if (!$inBold) { $html .= '<b>'; $inBold = true; }
                            }
                            break;
                        case 'i':
                            if ($param === '0') {
                                if ($inItalic) { $html .= '</i>'; $inItalic = false; }
                            } else {
                                if (!$inItalic) { $html .= '<i>'; $inItalic = true; }
                            }
                            break;
                        case 'ul':
                            if (!$inUnderline) { $html .= '<u>'; $inUnderline = true; }
                            break;
                        case 'ulnone':
                            if ($inUnderline) { $html .= '</u>'; $inUnderline = false; }
                            break;
                        case 'bullet':
                            $html .= "&bull; ";
                            break;
                        case 'u':
                            if ($param !== '') {
                                $code = intval($param);
                                if ($code < 0) $code += 65536;
                                $html .= htmlspecialchars(mb_chr($code, 'UTF-8'), ENT_QUOTES, 'UTF-8');
                                if ($i < $len && $trimmed[$i] === '?') $i++;
                            }
                            break;
                    }
                    continue;
                }

                if ($next === '~') { $html .= '&nbsp;'; $i++; continue; }
                if ($next === '_') { $html .= '&#8209;'; $i++; continue; }
                $i++;
                continue;
            }

            if ($c === "\r" || $c === "\n") {
                $i++;
                continue;
            }

            $html .= htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
            $i++;
        }

        if ($inBold) $html .= '</b>';
        if ($inItalic) $html .= '</i>';
        if ($inUnderline) $html .= '</u>';

        return trim($html);
    }

    /**
     * Convierte texto formateado en HTML a formato RTF estándar para gsBase y generación de informes.
     */
    private function htmlToRtf($html) {
        if (empty($html) || !is_string($html)) return '';
        $trimmed = trim($html);
        if (str_starts_with($trimmed, '{\\rtf') || str_starts_with($trimmed, '{\rtf')) {
            return $trimmed;
        }

        $clean = str_replace(["\r\n", "\r", "\n"], ' ', $trimmed);
        $clean = preg_replace('/<br\s*\/?>/i', "\n", $clean);
        $clean = preg_replace('/<\/p>/i', "\n", $clean);
        $clean = preg_replace('/<p[^>]*>/i', '', $clean);
        $clean = preg_replace('/<\/div>/i', "\n", $clean);
        $clean = preg_replace('/<div[^>]*>/i', '', $clean);
        $clean = preg_replace('/<\/li>/i', "\n", $clean);
        $clean = preg_replace('/<li[^>]*>/i', "- ", $clean);
        $clean = preg_replace('/<\/?ul[^>]*>/i', '', $clean);
        $clean = preg_replace('/<\/?ol[^>]*>/i', '', $clean);

        $tokens = preg_split('/(<[^>]+>)/', $clean, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        $rtfBody = '';
        foreach ($tokens as $token) {
            if ($token === '') continue;
            if ($token[0] === '<') {
                $tag = strtolower(trim($token));
                if ($tag === '<b>' || $tag === '<strong>') {
                    $rtfBody .= '\\b ';
                } elseif ($tag === '</b>' || $tag === '</strong>') {
                    $rtfBody .= '\\b0 ';
                } elseif ($tag === '<i>' || $tag === '<em>') {
                    $rtfBody .= '\\i ';
                } elseif ($tag === '</i>' || $tag === '</em>') {
                    $rtfBody .= '\\i0 ';
                } elseif ($tag === '<u>' || $tag === '<ins>') {
                    $rtfBody .= '\\ul ';
                } elseif ($tag === '</u>' || $tag === '</ins>') {
                    $rtfBody .= '\\ulnone ';
                } elseif (preg_match('/^<h[1-3][^>]*>/i', $tag)) {
                    $rtfBody .= '\\b\\fs26 ';
                } elseif (preg_match('/^<\/h[1-3]>/i', $tag)) {
                    $rtfBody .= '\\b0\\fs20\\par\r\n';
                }
            } else {
                $text = html_entity_decode($token, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $lines = explode("\n", $text);
                for ($k = 0; $k < count($lines); $k++) {
                    $line = $lines[$k];
                    $escaped = '';
                    $len = mb_strlen($line, 'UTF-8');
                    for ($j = 0; $j < $len; $j++) {
                        $ch = mb_substr($line, $j, 1, 'UTF-8');
                        if ($ch === '\\') {
                            $escaped .= '\\\\';
                        } elseif ($ch === '{') {
                            $escaped .= '\\{';
                        } elseif ($ch === '}') {
                            $escaped .= '\\}';
                        } else {
                            $code = mb_ord($ch, 'UTF-8');
                            if ($code < 128) {
                                $escaped .= $ch;
                            } elseif ($code <= 255) {
                                $escaped .= "\\'" . dechex($code);
                            } else {
                                $escaped .= "\\u" . $code . "?";
                            }
                        }
                    }
                    $rtfBody .= $escaped;
                    if ($k < count($lines) - 1) {
                        $rtfBody .= "\\par\r\n";
                    }
                }
            }
        }

        $rtf = "{\\rtf1\\ansi\\ansicpg1252\\deff0\\deflang1034\r\n";
        $rtf .= "{\\fonttbl{\\f0\\fswiss Calibri;}{\\f1\\fswiss\\fcharset0 Calibri;}}\r\n";
        $rtf .= "{\\colortbl ;\\red0\\green0\\blue0;\\red255\\green255\\blue255;}\r\n";
        $rtf .= "\\viewkind4\\uc1\\pard\\lang1034\\f1\\fs20 " . $rtfBody . "\\par\r\n}\r\n";

        return $rtf;
    }

    /**
     * Formatea el registro devuelto por gsBase para el formulario en Blade.
     */
    private function formatearRespuestaParametros($res) {
        $res = (array) $res;
        $camposGrids = [
            'P_CAR', 'P_IVA', 'P_IVAO', 'P_TPOG', 'P_IMGF', 'P_CCSER', 'P_CEFC',
            'P_PIEX', 'P_PLAI', 'P_GRAP', 'P_LSPT', 'P_APS+', 'P_MYSQL', 'P_MODOPC',
            'P_SERIES', 'P_VFOCO', 'P_CUV', 'P_ASV', 'P_CUC', 'P_ASC',
            'P_SEG', 'P_HEJ', 'P_FTPSQL', 'P_OBJM', 'P_OBJ'
        ];

        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                if (in_array($clave, ['P_REG', 'P_PIE', 'P_TXCCC', 'P_PIEF'])) {
                    $lineas = [];
                    foreach ((array)$valor as $elem) {
                        if (is_array($elem)) {
                            $lineas[] = $elem['c0'] ?? (is_array($elem[0] ?? '') ? implode(' ', $elem[0]) : implode(' ', $elem));
                        } elseif (is_object($elem)) {
                            $lineas[] = $elem->c0 ?? '';
                        } else {
                            $lineas[] = (string)$elem;
                        }
                    }
                    $res[$clave] = implode("\r\n", $lineas);
                } elseif (in_array($clave, $camposGrids)) {
                    $res[$clave] = json_encode($valor);
                } else {
                    // Si es un escalar que viene de una relación [codigo, denominacion]
                    if (is_array($valor)) {
                        $primer = reset($valor);
                        while (is_array($primer)) {
                            $primer = reset($primer);
                        }
                        $res[$clave] = is_scalar($primer) ? (string)$primer : '';
                        if (isset($valor[1]) && is_scalar($valor[1])) {
                            $res[$clave . '_DENO'] = (string)$valor[1];
                        }
                    } else {
                        $res[$clave] = json_encode($valor);
                    }
                }
            }
            if ($clave === 'P_URLL' && is_string($res[$clave])) {
                $res[$clave] = str_replace('\\/', '/', $res[$clave]);
            }
        }

        // Conversión RTF a HTML para los campos de texto enriquecido (anexos de compras y ventas)
        foreach (['P_ANXC', 'P_ANXV', 'P_ANXP'] as $campoRtf) {
            $valRtf = $res[$campoRtf] ?? '';
            if (is_array($valRtf)) {
                $valRtf = implode("\r\n", $valRtf);
                $res[$campoRtf] = $valRtf;
            }
            $res[$campoRtf . '_HTML'] = $this->rtfToHtml($valRtf);
        }

        return $res;
    }

    /**
     * Muestra la ficha de Parámetros de la Aplicación.
     */
    public function index(Request $request) {
        $request->session()->put('ruta_origen', '/parametros');
        $request->session()->put('accion', 'actualizar');

        $registro = [];
        try {
            $conexGsbase = new ConexGsbase();
            $query = json_encode([
                'tabla'     => 'parametros',
                'campos'    => '*',
                'preguntas' => [['0', '=', '0']]
            ]);
            $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $query, TRUE);
            $res = json_decode($resRaw, true);
            if (is_array($res)) {
                $registro = isset($res['id']) ? $res : ($res[0] ?? []);
                $registro = $this->formatearRespuestaParametros($registro);
            }
        } catch (\Exception $e) {
            $registro = [];
        }

        return view('layouts.parametros', ['registro' => $registro]);
    }

    /**
     * Actualiza el registro de Parámetros de Aplicación en gsBase.
     */
    public function actualizarParametros(parametrosRequest $request) {
        $id = '0';

        // 1. Datos escalares principales
        $datos = [
            'tabla'            => 'parametros',
            'ID'               => $id,
            'CDP'              => $id,

            // Tab 1: General / Empresa
            'P_NME'            => trim((string)$request->input('P_NME', '')),
            'P_NMC'            => trim((string)$request->input('P_NMC', '')),
            'P_CIF'            => trim((string)$request->input('P_CIF', '')),
            'P_DOM'            => trim((string)$request->input('P_DOM', '')),
            'P_CDP'            => trim((string)$request->input('P_CDP', '')),
            'P_POB'            => trim((string)$request->input('P_POB', '')),
            'P_PRV'            => trim((string)$request->input('P_PRV', '')),
            'P_PAIS'           => trim((string)$request->input('P_PAIS', '')),
            'P_TEL'            => trim((string)$request->input('P_TEL', '')),
            'P_FAX'            => trim((string)$request->input('P_FAX', '')),
            'P_WEB'            => trim((string)$request->input('P_WEB', '')),
            'P_MAIL'           => trim((string)$request->input('P_MAIL', '')),
            'P_URLL'           => trim((string)$request->input('P_URLL', '')),
            'P_REG'            => trim((string)$request->input('P_REG', '')),

            // Parámetros Generales ay_obras
            'P_FHI'            => trim((string)$request->input('P_FHI', '')),
            'P_FHF'            => trim((string)$request->input('P_FHF', '')),
            'P_EJA'            => trim((string)$request->input('P_EJA', '')),
            'P_EJA-'           => trim((string)$request->input('P_EJA-', '')),
            'P_EGSM'           => trim((string)$request->input('P_EGSM', '')),
            'P_ARCS'           => trim((string)$request->input('P_ARCS', '')),
            'P_FIVA'           => trim((string)$request->input('P_FIVA', '')),
            'P_PGE'            => $request->input('P_PGE') !== null && $request->input('P_PGE') !== '' ? (float)$request->input('P_PGE') : 0.0,
            'P_DMAX'           => $request->input('P_DMAX') !== null && $request->input('P_DMAX') !== '' ? (float)$request->input('P_DMAX') : 0.0,
            'P_ALM'            => trim((string)$request->input('P_ALM', '')),
            'P_PASS'           => trim((string)$request->input('P_PASS', '')),
            'P_FPP'            => $request->input('P_FPP') !== null && $request->input('P_FPP') !== '' ? (float)$request->input('P_FPP') : 0.0,
            'P_USRAA'          => trim((string)$request->input('P_USRAA', '')),
            'P_LOGO'           => trim((string)$request->input('P_LOGO', '')),
            'P_CAPREDONDEOS'   => trim((string)$request->input('P_CAPREDONDEOS', '')),
            'P_PAREDONDEOS'    => trim((string)$request->input('P_PAREDONDEOS', '')),

            // Opciones y Checkboxes Generales
            'P_RET'            => $request->has('P_RET') && in_array($request->input('P_RET'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_IGIC'           => $request->has('P_IGIC') && in_array($request->input('P_IGIC'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_SERIE'          => $request->has('P_SERIE') && in_array($request->input('P_SERIE'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_AUTSAL'         => $request->has('P_AUTSAL') && in_array($request->input('P_AUTSAL'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_SINCO'          => $request->has('P_SINCO') && in_array($request->input('P_SINCO'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,

            // Contabilidad General
            'P_APC'            => trim((string)$request->input('P_APC', '')),
            'P_EJC'            => trim((string)$request->input('P_EJC', '')),
            'P_EJC-'           => trim((string)$request->input('P_EJC-', '')),

            // Ficheros BC3
            'P_FTPTG'          => trim((string)$request->input('P_FTPTG', '')),
            'P_TGUSER'         => trim((string)$request->input('P_TGUSER', '')),
            'P_TGPWD'          => trim((string)$request->input('P_TGPWD', '')),

            // Tab 2: Contabilidad Venta
            'P_CTV'            => $request->input('P_CTV') !== null && $request->input('P_CTV') !== '' ? (int)$request->input('P_CTV') : 0,
            'P_EFV'            => $request->has('P_EFV') && in_array($request->input('P_EFV'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,

            // Tab 3: Contabilidad Compra
            'P_CTC'            => $request->input('P_CTC') !== null && $request->input('P_CTC') !== '' ? (int)$request->input('P_CTC') : 0,
            'P_EFC'            => $request->has('P_EFC') && in_array($request->input('P_EFC'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_EFPM'           => $request->has('P_EFPM') && in_array($request->input('P_EFPM'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,

            // Tab 4: Textos Pie
            'P_BCO1'           => trim((string)$request->input('P_BCO1', '')),
            'P_BCO2'           => trim((string)$request->input('P_BCO2', '')),
            'P_TPCT'           => $request->input('P_TPCT') !== null && $request->input('P_TPCT') !== '' ? (int)$request->input('P_TPCT') : 0,

            // Tab 5: Compras y Ventas
            'P_CCC'            => trim((string)$request->input('P_CCC', '')),
            'P_ICER'           => $request->input('P_ICER') !== null && $request->input('P_ICER') !== '' ? (int)$request->input('P_ICER') : 0,

            // Tab 6: Plantillas
            'P_DOCPOR'         => trim((string)$request->input('P_DOCPOR', '')),
            'P_DOCPOR2'        => trim((string)$request->input('P_DOCPOR2', '')),
            'P_COLC'           => trim((string)$request->input('P_COLC', '0')),
            'P_COLT'           => trim((string)$request->input('P_COLT', '0')),
            'P_FMTCAP'         => trim((string)$request->input('P_FMTCAP', '')),
            'P_FMTSUB'         => trim((string)$request->input('P_FMTSUB', '')),
            'P_FMTDES'         => trim((string)$request->input('P_FMTDES', '')),
            'P_FMTMED'         => trim((string)$request->input('P_FMTMED', '')),
            'P_FMTPAR'         => trim((string)$request->input('P_FMTPAR', '')),
            'P_FMTTPAR'        => trim((string)$request->input('P_FMTTPAR', '')),
            'P_MAXLIN'         => $request->input('P_MAXLIN') !== null && $request->input('P_MAXLIN') !== '' ? (int)$request->input('P_MAXLIN') : 80,
            'P_DECIPRINT'      => $request->input('P_DECIPRINT') !== null && $request->input('P_DECIPRINT') !== '' ? (int)$request->input('P_DECIPRINT') : 2,

            // Tab 7: Personal
            'P_TPLQ'           => $request->input('P_TPLQ') !== null && $request->input('P_TPLQ') !== '' ? (int)$request->input('P_TPLQ') : 0,
            'P_UPP'            => $request->has('P_UPP') && in_array($request->input('P_UPP'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_GREPI'          => trim((string)$request->input('P_GREPI', '')),

            // Tab 8: Módulos Opcionales
            'P_URLCO'          => trim((string)$request->input('P_URLCO', '')),
            'P_NOMCO'          => trim((string)$request->input('P_NOMCO', '')),
            'P_SVDCO'          => trim((string)$request->input('P_SVDCO', '')),
            'P_USUCO'          => trim((string)$request->input('P_USUCO', '')),
            'P_PWDCO'          => trim((string)$request->input('P_PWDCO', '')),
            'P_FEPATH'         => trim((string)$request->input('P_FEPATH', 'C:\\FacturasE\\')),
            'P_TMAX'           => $request->input('P_TMAX') !== null && $request->input('P_TMAX') !== '' ? (int)$request->input('P_TMAX') : 1,
            'P_ESCC'           => $request->input('P_ESCC') !== null && $request->input('P_ESCC') !== '' ? (float)$request->input('P_ESCC') : 5.0,
            'P_PEAV'           => $request->input('P_PEAV') !== null && $request->input('P_PEAV') !== '' ? (int)$request->input('P_PEAV') : 80,
            'P_FUAV'           => trim((string)$request->input('P_FUAV', '')),
            'P_UNIC_EJECUCION' => trim((string)$request->input('P_UNIC_EJECUCION', '')),

            // Tab 9: VeriFactu / TicketBAI
            'P_VFEJV'          => trim((string)$request->input('P_VFEJV', '')),
            'P_VFNCV'          => trim((string)$request->input('P_VFNCV', '')),
            'P_SII'            => $request->has('P_SII') && in_array($request->input('P_SII'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_OTRO'           => $request->has('P_OTRO') && in_array($request->input('P_OTRO'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_FINIAE'         => trim((string)$request->input('P_FINIAE', '')),
            'P_SHACIEND'       => trim((string)$request->input('P_SHACIEND', 'X')),
            'P_PREAET'         => $request->has('P_PREAET') && in_array($request->input('P_PREAET'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'P_PBORRAD'        => $request->has('P_PBORRAD') && in_array($request->input('P_PBORRAD'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'CERT_SAVE'        => $request->has('CERT_SAVE') && in_array($request->input('CERT_SAVE'), ['1', 1, 'on', 'true', true], true) ? 1 : 0,
            'NIF_SOFT'         => trim((string)$request->input('NIF_SOFT', 'B97842298')),
            'NOM_SOFT'         => trim((string)$request->input('NOM_SOFT', 'ay_Obras - Software de Obras y Reformas')),
            'VER_SOFT'         => trim((string)$request->input('VER_SOFT', '6.10.13')),
            'EMP_SOFT'         => trim((string)$request->input('EMP_SOFT', 'AMPLYA - Ingenieria del Software S.L.')),
            'LIC_SOFT'         => trim((string)$request->input('LIC_SOFT', 'TBAIBItf9YUOJaxTyZ+5')),

            // Tab 10: Correo Saliente
            'P_ESCS'           => trim((string)$request->input('P_ESCS', '')),
            'P_ENMU'           => trim((string)$request->input('P_ENMU', '')),
            'P_ECC'            => trim((string)$request->input('P_ECC', '')),
            'P_EUSU'           => trim((string)$request->input('P_EUSU', '')),
            'P_EPAS'           => trim((string)$request->input('P_EPAS', '')),
        ];

        // 2. Textos multilínea con subcolumnas en gsBase (P_PIE, P_TXCCC, P_PIEF)
        $textosMulti = [
            'P_PIE'   => $request->input('P_PIE', ''),
            'P_TXCCC' => $request->input('P_TXCCC', ''),
            'P_PIEF'  => $request->input('P_PIEF', ''),
        ];
        foreach ($textosMulti as $campo => $txt) {
            $txt = (string)$txt;
            $lineasArr = [];
            if (trim($txt) !== '') {
                foreach (preg_split("/\r\n|\n|\r/", $txt) as $linea) {
                    $lineasArr[] = ['c0' => (string)$linea];
                }
            }
            $datos[$campo] = $lineasArr;
        }

        // 2.1 Anexos de Compras y Ventas (Campos RTF tipo 'X' en gsBase: escalares con código RTF)
        $datos['P_ANXC'] = $this->htmlToRtf($request->input('P_ANXC', ''));
        $datos['P_ANXV'] = $this->htmlToRtf($request->input('P_ANXV', ''));
        $datos['P_ANXP'] = $this->htmlToRtf($request->input('P_ANXP', ''));

        // 3. Rejillas / Grids normalizadas estructuradas con ['c0' => ..., 'c1' => ...]
        $datos['P_CAR']    = $this->normalizarArraySubcolumnas($request->input('P_CAR'), 4);
        $datos['P_IVA']    = $this->normalizarArraySubcolumnas($request->input('P_IVA'), 2);
        $datos['P_IVAO']   = $this->normalizarArraySubcolumnas($request->input('P_IVAO'), 2);
        $datos['P_TPOG']   = $this->normalizarArraySubcolumnas($request->input('P_TPOG'), 1);
        $datos['P_IMGF']   = $this->normalizarArraySubcolumnas($request->input('P_IMGF'), 1);
        $datos['P_CCSER']  = $this->normalizarArraySubcolumnas($request->input('P_CCSER'), 3);
        $datos['P_CEFC']   = $this->normalizarArraySubcolumnas($request->input('P_CEFC'), 4);
        $datos['P_PIEX']   = $this->normalizarArraySubcolumnas($request->input('P_PIEX'), 1);
        $datos['P_PLAI']   = $this->normalizarArraySubcolumnas($request->input('P_PLAI'), 1);
        $datos['P_GRAP']   = $this->normalizarArraySubcolumnas($request->input('P_GRAP'), 1);
        $datos['P_LSPT']   = $this->normalizarArraySubcolumnas($request->input('P_LSPT'), 1);
        $datos['P_APS+']   = $this->normalizarArraySubcolumnas($request->input('P_APS+'), 3);
        $datos['P_MYSQL']  = $this->normalizarArraySubcolumnas($request->input('P_MYSQL'), 1);
        $datos['P_MODOPC'] = $this->normalizarArraySubcolumnas($request->input('P_MODOPC'), 4);
        $datos['P_SERIES'] = $this->normalizarArraySubcolumnas($request->input('P_SERIES'), 1);
        $datos['P_VFOCO']  = $this->normalizarArraySubcolumnas($request->input('P_VFOCO'), 1);

        // 4. Cuentas Contables y Asientos Tipo requeridos por ws-web en formato aplanado
        // Cuentas Venta: CUV_0 a CUV_19 (máximo 20 elementos reconocidos en ws-web_server.py)
        $cuvRows = $request->input('P_CUV');
        if (is_string($cuvRows)) {
            $cuvRows = json_decode($cuvRows, true) ?: [];
        }
        for ($i = 0; $i < 20; $i++) {
            $val = '';
            if (isset($cuvRows[$i])) {
                $val = is_array($cuvRows[$i]) ? ($cuvRows[$i][0] ?? '') : (string)$cuvRows[$i];
            } elseif ($request->has("CUV_$i")) {
                $val = (string)$request->input("CUV_$i");
            }
            $datos["CUV_$i"] = trim($val);
        }

        // Asientos Venta: ASV_0 a ASV_11 (máximo 12 elementos en ws-web_server.py)
        $asvRows = $request->input('P_ASV');
        if (is_string($asvRows)) {
            $asvRows = json_decode($asvRows, true) ?: [];
        }
        for ($i = 0; $i < 12; $i++) {
            $val = '';
            if (isset($asvRows[$i])) {
                $val = is_array($asvRows[$i]) ? ($asvRows[$i][0] ?? '') : (string)$asvRows[$i];
            } elseif ($request->has("ASV_$i")) {
                $val = (string)$request->input("ASV_$i");
            }
            $datos["ASV_$i"] = trim($val);
        }

        // Cuentas Compra: CUC_0 a CUC_19 (máximo 20 elementos en ws-web_server.py)
        $cucRows = $request->input('P_CUC');
        if (is_string($cucRows)) {
            $cucRows = json_decode($cucRows, true) ?: [];
        }
        for ($i = 0; $i < 20; $i++) {
            $val = '';
            if (isset($cucRows[$i])) {
                $val = is_array($cucRows[$i]) ? ($cucRows[$i][0] ?? '') : (string)$cucRows[$i];
            } elseif ($request->has("CUC_$i")) {
                $val = (string)$request->input("CUC_$i");
            }
            $datos["CUC_$i"] = trim($val);
        }

        // Asientos Compra: ASC_0 a ASC_7 (máximo 8 elementos en ws-web_server.py)
        $ascRows = $request->input('P_ASC');
        if (is_string($ascRows)) {
            $ascRows = json_decode($ascRows, true) ?: [];
        }
        for ($i = 0; $i < 8; $i++) {
            $val = '';
            if (isset($ascRows[$i])) {
                $val = is_array($ascRows[$i]) ? ($ascRows[$i][0] ?? '') : (string)$ascRows[$i];
            } elseif ($request->has("ASC_$i")) {
                $val = (string)$request->input("ASC_$i");
            }
            $datos["ASC_$i"] = trim($val);
        }

        // 5. Envío a gsBase mediante a_update
        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = json_decode($resRaw, true);

        if (is_array($res) || is_object($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Parámetros de aplicación guardados satisfactoriamente.');
            return redirect(session()->get('ruta_origen', '/parametros'));
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = is_string($resRaw) && !empty($resRaw) ? $resRaw : 'Hubo un problema al guardar los parámetros.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/parametros'))->withInput();
    }
}
