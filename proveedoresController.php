<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\proveedoresRequest;
use App\Auth\ConexGsbase;

class proveedoresController extends Controller {

    public function __construct() {
        $this->middleware('auth');
    }

    public function index(Request $request) {
        $request->session()->put('ruta_origen', '/proveedores');
        return view('layouts.proveedores');
    }

    /**
     * Normaliza un grid 2D a formato [{'c0': ..., 'c1': ...}] de N subcolumnas exactas
     * según 01_schema_dcts/tablas/proveedores.json para evitar IndexError en ws-web_server.py.
     */
    private function normalizarGrid($jsonRaw, int $numSubcols, array $defaults = []): array {
        if (empty($jsonRaw)) {
            return [];
        }
        $decoded = is_string($jsonRaw) ? json_decode($jsonRaw, true) : $jsonRaw;
        if (!is_array($decoded)) {
            return [];
        }
        $resultado = [];
        foreach ($decoded as $fila) {
            if (!is_array($fila)) continue;
            $item = [];
            $esAsociativo = array_keys($fila) !== range(0, count($fila) - 1);
            for ($i = 0; $i < $numSubcols; $i++) {
                $key = 'c' . $i;
                $def = $defaults[$i] ?? '';
                if ($esAsociativo) {
                    $val = $fila[$key] ?? ($fila[$i] ?? $def);
                } else {
                    $val = $fila[$i] ?? $def;
                }
                $item[$key] = ($val === null) ? $def : $val;
            }
            $resultado[] = $item;
        }
        return $resultado;
    }

    /**
     * Construye el array de datos para insertar/actualizar en la tabla proveedores de gsBase.
     * Elimina los campos inexistentes PR_DEN, PR_SWI y PR_LDOC que corrompían rg[-1] (PR_CCG).
     */
    private function construirPayloadProveedor(proveedoresRequest $request, ?string $id = null): array {
        $pr_obs_raw = (string) ($request->PR_OBS ?? '');
        $obs = [];
        if (trim($pr_obs_raw) !== '') {
            $lineasObs = preg_split('/\r\n|\r|\n/', $pr_obs_raw);
            foreach ($lineasObs as $linea) {
                $obs[] = ['c0' => $linea];
            }
        }

        // PR_CAR (pos 27 en proveedores.json): 6 subcolumnas (l l l l l l)
        // [0:Nombre, 1:Departamento, 2:Cargo, 3:Telefono, 4:Fax, 5:Email]
        $pr_car = $this->normalizarGrid($request->PR_CAR, 6, ['', '', '', '', '', '']);

        // PR_DEL (pos 29 en proveedores.json): 10 subcolumnas (l l l l l l l l l l)
        // [0:Nombre, 1:Telefono, 2:Fax, 3:E-mail, 4:Contacto, 5:Domicilio, 6:Poblacion, 7:Cod Postal, 8:Provincia, 9:Pais]
        $pr_del = $this->normalizarGrid($request->PR_DEL, 10, ['', '', '', '', '', '', '', '', '', '']);

        // PR_ACTP (pos 35 en proveedores.json): 1 subcolumna (%) -> 0/actividad-pro
        $pr_actp = $this->normalizarGrid($request->PR_ACTP, 1, ['']);

        // PR_ACTS (pos 36 en proveedores.json): 1 subcolumna (%) -> 0/sactividad-pro
        $pr_acts = $this->normalizarGrid($request->PR_ACTS, 1, ['']);

        $pr_tiv = (int) ($request->PR_TIV ?? 0);
        $pr_tipoc = trim((string) ($request->PR_TIPOC ?? 'N'));
        if ($pr_tiv === 7) {
            $pr_tipoc = 'E';
        } elseif ($pr_tiv === 6) {
            $pr_tipoc = 'I';
        } elseif ($pr_tipoc === '') {
            $pr_tipoc = 'N';
        }

        $datos = [
            'tabla'    => 'proveedores',
            'PR_DENO'  => (string) ($request->PR_DENO ?? ''),
            'PR_NOM'   => (string) ($request->PR_NOM ?? ''),
            'PR_DOM'   => (string) ($request->PR_DOM ?? ''),
            'PR_POB'   => (string) ($request->PR_POB ?? ''),
            'PR_PROV'  => (string) ($request->PR_PROV ?? ''),
            'PR_CDP'   => (string) ($request->PR_CDP ?? ''),
            'PR_TEL'   => (string) ($request->PR_TEL ?? ''),
            'PR_FAX'   => (string) ($request->PR_FAX ?? ''),
            'PR_CIF'   => (string) ($request->PR_CIF ?? ''),
            'PR_EMA'   => (string) ($request->PR_EMA ?? ''),
            'PR_WEB'   => (string) ($request->PR_WEB ?? ''),
            'PR_PAIS'  => (string) ($request->PR_PAIS ?? ($request->PA_PAIS ?? '')),
            'PR_ACTI'  => (string) ($request->PR_ACTI ?? ''),
            'PR_TIPO'  => (string) ($request->PR_TIPO ?? 'P'),
            'PR_CCF'   => (string) ($request->PR_CCF ?? ''),
            'PR_CCE'   => (string) ($request->PR_CCE ?? ''),
            'PR_BLQ'   => (string) ($request->PR_BLQ ?? ''),
            'PR_OBS'   => $obs,
            'PR_TRS'   => (string) ($request->PR_TRS ?? ''),
            'PR_FPG'   => (string) ($request->PR_FPG ?? ''),
            'PR_BAN'   => (string) ($request->PR_BAN ?? ''),
            'PR_BAG'   => (string) ($request->PR_BAG ?? ''),
            'PR_BDC'   => (string) ($request->PR_BDC ?? ''),
            'PR_BCU'   => (string) ($request->PR_BCU ?? ''),
            'PR_DTG'   => (float)  ($request->PR_DTG ?? 0),
            'PR_DPP'   => (float)  ($request->PR_DPP ?? 0),
            'PR_TIV'   => $pr_tiv,
            'PR_CAR'   => $pr_car,
            'PR_FUC'   => (string) ($request->PR_FUC ?? ''),
            'PR_DEL'   => $pr_del,
            'PR_CDPA'  => (string) ($request->PR_CDPA ?? ''),
            'PR_TIPOC' => $pr_tipoc,
            'PR_IDI'   => (string) ($request->PR_IDI ?? ''),
            'PR_USER'  => (string) ($request->PR_USER ?? ''),
            'PR_UPASS' => (string) ($request->PR_UPASS ?? ''),
            'PR_IBAN'  => (string) ($request->PR_IBAN ?? ''),
            'PR_CCR'   => (string) ($request->PR_CCR ?? ''),
            'PR_RETEP' => (float)  ($request->PR_RETEP ?? 0),
            'PR_CCG'   => (string) ($request->PR_CCG ?? ''),
            'PR_SJP'   => $request->has('PR_SJP') ? (int) $request->PR_SJP : 0,
            'PR_CRCJ'  => $request->has('PR_CRCJ') ? (int) $request->PR_CRCJ : 0,
            'PR_ACTP'  => $pr_actp,
            'PR_ACTS'  => $pr_acts,
        ];

        if ($id !== null && $id !== '') {
            $datos['ID'] = $id;
        }

        return $datos;
    }

    /**
     * Prepara la respuesta devuelta por ws-web para redirigir con withInput().
     */
    private function prepararRegistroParaVista(array $res): array {
        foreach ($res as $clave => $valor) {
            if (is_array($valor)) {
                if ($clave === 'PR_OBS') {
                    $lineas = [];
                    foreach ($valor as $elem) {
                        $lineas[] = is_array($elem) ? implode(' ', $elem) : (string) $elem;
                    }
                    $res[$clave] = implode("\n", $lineas);
                } else {
                    $res[$clave] = json_encode($valor);
                }
            }
        }
        return $res;
    }

    public function insertarProveedores(proveedoresRequest $request) {
        $datos = json_encode($this->construirPayloadProveedor($request));
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);

        $resDecoded = json_decode($res);
        if (is_object($resDecoded)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Proveedor guardado satisfactoriamente.');
            $resArr = $this->prepararRegistroParaVista((array) $resDecoded);
            return redirect(session()->get('ruta_origen', '/proveedores'))->withInput($resArr);
        } else {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('error', 'Hubo un problema al guardar el proveedor. Inténtelo otra vez.');
            return redirect(session()->get('ruta_origen', '/proveedores'))->withInput();
        }
    }

    public function actualizarProveedores(proveedoresRequest $request) {
        $id = trim((string) $request->id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del proveedor. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/proveedores'));
        }

        $datos = json_encode($this->construirPayloadProveedor($request, $id));
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);

        $resDecoded = json_decode($res);
        if (is_object($resDecoded)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Proveedor actualizado satisfactoriamente.');
            $resArr = $this->prepararRegistroParaVista((array) $resDecoded);
            return redirect(session()->get('ruta_origen', '/proveedores'))->withInput($resArr);
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al actualizar el proveedor. Inténtelo otra vez.');
            return redirect(session()->get('ruta_origen', '/proveedores'))->withInput();
        }
    }

    public function borrarProveedores(Request $request, $id) {
        if (trim((string) $id) === '') {
            $request->session()->flash('error', 'No se está enviando el ID del registro. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/proveedores'));
        }

        $datos = json_encode(['tabla' => 'proveedores', 'ID' => $id]);
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        if ($res == 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Proveedor eliminado satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar el proveedor. Inténtelo otra vez.');
        }
        return redirect(session()->get('ruta_origen', '/proveedores'));
    }

    public function fkProveedores(Request $request) {
        $request->session()->put('ruta_origen', '/clave_ajena/proveedores');
        return view('layouts.fk_proveedores');
    }

    // =========================================================================
    // PESTAÑA 3 (PN12): DOCUMENTACIÓN DEL PROVEEDOR (Tabla independiente dprv)
    // =========================================================================

    public function obtenerDocumentacion(Request $request, $id) {
        $conexGsbase = new ConexGsbase();
        $consulta = json_encode([
            'tabla'     => 'dprv',
            'campos'    => '0 DP_DENO DP_AU DP_FEC DP_PRV',
            'preguntas' => [['DP_PRV', '=', $id]],
            'orden'     => []
        ]);
        $res = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $consulta, TRUE), true);
        if (is_array($res) && isset($res['id'])) {
            $res = [$res];
        }
        $documentos = [];
        if (is_array($res)) {
            foreach ($res as $doc) {
                if (!is_array($doc)) continue;
                $documentos[] = [
                    'id'      => $doc['id'] ?? '',
                    'DP_DENO' => $doc['DP_DENO'] ?? '',
                    'DP_AU'   => $doc['DP_AU'] ?? '',
                    'DP_FEC'  => $doc['DP_FEC'] ?? '',
                ];
            }
        }
        return response()->json(['documentos' => $documentos]);
    }

    public function guardarDocumento(Request $request) {
        $cdpr = trim((string) $request->input('DP_PRV', ''));
        $deno = trim((string) $request->input('DP_DENO', ''));
        if ($cdpr === '') {
            return response()->json(['ok' => false, 'msg' => 'Código de proveedor vacío.'], 400);
        }

        $nombreArchivo = $deno;
        if ($request->hasFile('archivo_dprv')) {
            $file = $request->file('archivo_dprv');
            $origName = $file->getClientOriginalName();
            if ($nombreArchivo === '') {
                $nombreArchivo = $origName;
            }
            $dirDestino = storage_path('app/documental/dprv/' . $cdpr);
            if (!is_dir($dirDestino)) {
                @mkdir($dirDestino, 0775, true);
            }
            $file->move($dirDestino, $origName);
        }

        if ($nombreArchivo === '') {
            return response()->json(['ok' => false, 'msg' => 'Debe indicar una descripción o seleccionar un archivo.'], 400);
        }

        $autor = Auth::check() ? (Auth::user()->email ?? Auth::user()->name ?? 'web') : 'web';
        $fechaHoy = date('d/m/Y');
        $docId = $cdpr . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreArchivo);

        $datos = json_encode([
            'tabla'   => 'dprv',
            'ID'      => $docId,
            'DP_DENO' => $nombreArchivo,
            'DP_FEC'  => $fechaHoy,
            'DP_AU'   => $autor,
            'DP_PRV'  => $cdpr,
        ]);

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);
        return response()->json(['ok' => true, 'documento' => json_decode($res, true)]);
    }

    public function borrarDocumento(Request $request, $doc_id) {
        $conexGsbase = new ConexGsbase();
        $datos = json_encode(['tabla' => 'dprv', 'ID' => $doc_id]);
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);
        return response()->json(['ok' => ($res === 'ok')]);
    }

    // =========================================================================
    // PESTAÑA 4 (PN13) Y PESTAÑA 5 (P7): HISTÓRICO COMPRAS Y FACTURAS RECIBIDAS
    // Replica a_pone_listados de proveedores_server.py (L133-179)
    // =========================================================================

    public function obtenerHistoricoComprasFacturas(Request $request, $id) {
        $conexGsbase = new ConexGsbase();

        // 1. Albaranes de Compra (alb-compra donde AC_CPR == $id)
        $qAc = json_encode([
            'tabla'     => 'alb-compra',
            'campos'    => '0 AC_FEC AC_NETO AC_IMPU AC_TTT AC_FRA AC_FFR AC_OBR',
            'preguntas' => [['AC_CPR', '=', $id]],
            'orden'     => []
        ]);
        $resAc = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAc, TRUE), true);
        if (is_array($resAc) && isset($resAc['id'])) $resAc = [$resAc];
        $albaranes = [];
        if (is_array($resAc)) {
            foreach ($resAc as $ac) {
                if (!is_array($ac)) continue;
                $albaranes[] = [
                    'id'        => $ac['id'] ?? '',
                    'fecha'     => $ac['AC_FEC'] ?? '',
                    'neto'      => (float) ($ac['AC_NETO'] ?? 0),
                    'iva'       => (float) ($ac['AC_IMPU'] ?? 0),
                    'total'     => (float) ($ac['AC_TTT'] ?? 0),
                    'factura'   => $ac['AC_FRA'] ?? '',
                    'fecha_fra' => $ac['AC_FFR'] ?? '',
                    'proyecto'  => $ac['AC_OBR'] ?? '',
                ];
            }
        }

        // 2. Pedidos a Proveedor (pedidos_pr donde PP_CPR == $id)
        $qPp = json_encode([
            'tabla'     => 'pedidos_pr',
            'campos'    => '0 PP_FEC PP_FSV PP_NETO PP_IMPU PP_TTT PP_EST PP_OBR',
            'preguntas' => [['PP_CPR', '=', $id]],
            'orden'     => []
        ]);
        $resPp = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPp, TRUE), true);
        if (is_array($resPp) && isset($resPp['id'])) $resPp = [$resPp];
        $pedidos = [];
        if (is_array($resPp)) {
            foreach ($resPp as $pp) {
                if (!is_array($pp)) continue;
                $pedidos[] = [
                    'id'        => $pp['id'] ?? '',
                    'fecha'     => $pp['PP_FEC'] ?? '',
                    'f_servido' => $pp['PP_FSV'] ?? '',
                    'neto'      => (float) ($pp['PP_NETO'] ?? 0),
                    'iva'       => (float) ($pp['PP_IMPU'] ?? 0),
                    'total'     => (float) ($pp['PP_TTT'] ?? 0),
                    'estado'    => $pp['PP_EST'] ?? '',
                    'proyecto'  => $pp['PP_OBR'] ?? '',
                ];
            }
        }

        // 3. Facturas Recibidas (facturas-r donde FR_CPR == $id)
        $qFr = json_encode([
            'tabla'     => 'facturas-r',
            'campos'    => '0 FR_FEC FR_SUFA FR_NETO FR_IMPU FR_TTT FR_PTE FR_OBR',
            'preguntas' => [['FR_CPR', '=', $id]],
            'orden'     => []
        ]);
        $resFr = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qFr, TRUE), true);
        if (is_array($resFr) && isset($resFr['id'])) $resFr = [$resFr];
        $facturas = [];
        if (is_array($resFr)) {
            foreach ($resFr as $fr) {
                if (!is_array($fr)) continue;
                $facturas[] = [
                    'id'       => $fr['id'] ?? '',
                    'tipo'     => 'COMPRA',
                    'fecha'    => $fr['FR_FEC'] ?? '',
                    'su_fra'   => $fr['FR_SUFA'] ?? '',
                    'neto'     => (float) ($fr['FR_NETO'] ?? 0),
                    'iva'      => (float) ($fr['FR_IMPU'] ?? 0),
                    'total'    => (float) ($fr['FR_TTT'] ?? 0),
                    'pte'      => (float) ($fr['FR_PTE'] ?? 0),
                    'proyecto' => $fr['FR_OBR'] ?? '',
                ];
            }
        }

        return response()->json([
            'albaranes' => $albaranes,
            'pedidos'   => $pedidos,
            'facturas'  => $facturas,
        ]);
    }

    /**
     * Devuelve el desglose de líneas (LA1) al pulsar sobre un Albarán de Compra, Pedido o Factura Recibida.
     * Replica a_pon_lnas_alb, a_pon_lnas_ped y a_pon_lnas_fra de proveedores_server.py (L427-497).
     */
    public function obtenerLineasDocumento(Request $request, $tipo, $cod) {
        $conexGsbase = new ConexGsbase();
        $lineas = [];
        $artCache = [];

        $getDenoArt = function ($cdar, $fallback = '') use (&$artCache, $conexGsbase) {
            $fallback = trim((string) $fallback);
            if ($fallback !== '' && strpos($fallback, '|') !== 0) {
                return $fallback;
            }
            if ($cdar === '') return '';
            if (!isset($artCache[$cdar])) {
                if (count($artCache) < 15) {
                    $q = json_encode(['tabla' => 'articulos', 'campos' => '0 AR_DENO', 'preguntas' => [['0', '=', $cdar]]]);
                    $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
                    $artCache[$cdar] = is_array($r) ? ($r['AR_DENO'] ?? ($r[0]['AR_DENO'] ?? ($fallback ?: 'No Definido'))) : ($fallback ?: 'No Definido');
                } else {
                    $artCache[$cdar] = $fallback ?: $cdar;
                }
            }
            return $artCache[$cdar];
        };

        if ($tipo === 'albaran') {
            // En alb-compra.json: AC_LNA = [0:CodArt, 1:Uds, 2:PrecioInicial, 3:PrecioFinal, 4:%Dto, 5:NºPedPr, 6:Actu, 7:NºSerie, 8:Deno Comodin, 9:Descripcion Extendida, ...]
            $q = json_encode(['tabla' => 'alb-compra', 'campos' => '0 AC_LNA', 'preguntas' => [['0', '=', $cod]]]);
            $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
            $reg = isset($r['id']) ? $r : ($r[0] ?? null);
            if (is_array($reg) && is_array($reg['AC_LNA'] ?? null)) {
                foreach ($reg['AC_LNA'] as $lin) {
                    if (!is_array($lin)) continue;
                    $cdar = (string) ($lin[0] ?? '');
                    $uds  = (float) ($lin[1] ?? 0);
                    $pvp  = (float) (($lin[3] ?? 0) ?: ($lin[2] ?? 0));
                    $dto  = (float) ($lin[4] ?? 0);
                    $descComodin = trim((string) ($lin[8] ?? ''));
                    $descExt     = trim((string) ($lin[9] ?? ''));
                    $desc = $descComodin !== '' ? $descComodin : $descExt;
                    $deno = $getDenoArt($cdar, $desc);
                    $neto = round($pvp - ($pvp * $dto / 100.0), 3);
                    $lineas[] = [
                        'cdar'    => $cdar,
                        'deno'    => $deno,
                        'uds'     => $uds,
                        'neto'    => $neto,
                        'importe' => round($uds * $neto, 2),
                    ];
                }
            }
        } elseif ($tipo === 'pedido') {
            // En pedidos_pr.json: PP_LNA = [0:CdArt, 1:Unidades, 2:Coste, 3:Precio, 4:%Dto, 5:UdServ, 6:Deno Comodin, ...]
            $q = json_encode(['tabla' => 'pedidos_pr', 'campos' => '0 PP_LNA', 'preguntas' => [['0', '=', $cod]]]);
            $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
            $reg = isset($r['id']) ? $r : ($r[0] ?? null);
            if (is_array($reg) && is_array($reg['PP_LNA'] ?? null)) {
                foreach ($reg['PP_LNA'] as $lin) {
                    if (!is_array($lin)) continue;
                    $cdar = (string) ($lin[0] ?? '');
                    $uds  = (float) ($lin[1] ?? 0);
                    $pvp  = (float) (($lin[2] ?? 0) ?: ($lin[3] ?? 0));
                    $dto  = (float) ($lin[4] ?? 0);
                    $desc = trim((string) ($lin[6] ?? ''));
                    $deno = $getDenoArt($cdar, $desc);
                    $neto = round($pvp - ($pvp * $dto / 100.0), 3);
                    $lineas[] = [
                        'cdar'    => $cdar,
                        'deno'    => $deno,
                        'uds'     => $uds,
                        'neto'    => $neto,
                        'importe' => round($uds * $neto, 2),
                    ];
                }
            }
        } elseif ($tipo === 'factura') {
            $q = json_encode(['tabla' => 'facturas-r', 'campos' => '0 FR_ALB FR_DSC', 'preguntas' => [['0', '=', $cod]]]);
            $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
            $reg = isset($r['id']) ? $r : ($r[0] ?? null);
            if (is_array($reg)) {
                if (is_array($reg['FR_ALB'] ?? null) && count($reg['FR_ALB']) > 0) {
                    foreach ($reg['FR_ALB'] as $albItem) {
                        $cdal = is_array($albItem) ? ($albItem[0] ?? '') : (string) $albItem;
                        if ($cdal === '') continue;
                        $qAc = json_encode(['tabla' => 'alb-compra', 'campos' => '0 AC_FEC AC_LNA', 'preguntas' => [['0', '=', $cdal]]]);
                        $rAc = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAc, TRUE), true);
                        $regAc = isset($rAc['id']) ? $rAc : ($rAc[0] ?? null);
                        if (!is_array($regAc)) continue;
                        $lineas[] = [
                            'cdar'    => '',
                            'deno'    => 'Albarán nº ' . $cdal . ' de ' . ($regAc['AC_FEC'] ?? ''),
                            'uds'     => 0,
                            'neto'    => 0,
                            'importe' => 0,
                        ];
                        foreach (($regAc['AC_LNA'] ?? []) as $lin) {
                            if (!is_array($lin)) continue;
                            $cdar = (string) ($lin[0] ?? '');
                            $uds  = (float) ($lin[1] ?? 0);
                            $pvp  = (float) (($lin[3] ?? 0) ?: ($lin[2] ?? 0));
                            $dto  = (float) ($lin[4] ?? 0);
                            $descComodin = trim((string) ($lin[8] ?? ''));
                            $descExt     = trim((string) ($lin[9] ?? ''));
                            $desc = $descComodin !== '' ? $descComodin : $descExt;
                            $deno = $getDenoArt($cdar, $desc);
                            $neto = round($pvp - ($pvp * $dto / 100.0), 3);
                            $lineas[] = [
                                'cdar'    => $cdar,
                                'deno'    => $deno,
                                'uds'     => $uds,
                                'neto'    => $neto,
                                'importe' => round($uds * $neto, 2),
                            ];
                        }
                    }
                } elseif (is_array($reg['FR_DSC'] ?? null)) {
                    foreach ($reg['FR_DSC'] as $dsc) {
                        if (!is_array($dsc)) continue;
                        $imp = (float) ($dsc[2] ?? 0);
                        $lineas[] = [
                            'cdar'    => '',
                            'deno'    => (string) ($dsc[0] ?? ''),
                            'uds'     => 1,
                            'neto'    => $imp,
                            'importe' => $imp,
                        ];
                    }
                }
            }
        }

        return response()->json(['lineas' => $lineas]);
    }

    // =========================================================================
    // PESTAÑA 6 (PN14): HISTÓRICO ARTÍCULOS Y DIAGRAMA DE COMPRAS DEL PROVEEDOR
    // Replica CalculaCompras, a_historico_pr y a_compras_articulos (proveedores_server.py)
    // =========================================================================

    public function obtenerHistoricoArticulos(Request $request, $id) {
        $conexGsbase = new ConexGsbase();

        $qAc = json_encode([
            'tabla'     => 'alb-compra',
            'campos'    => '0 AC_FEC AC_DTG AC_DTP AC_LNA',
            'preguntas' => [['AC_CPR', '=', $id]],
            'orden'     => []
        ]);
        $resAc = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAc, TRUE), true);
        if (is_array($resAc) && isset($resAc['id'])) $resAc = [$resAc];
        if (!is_array($resAc)) $resAc = [];

        // Detectamos los años con compras para mostrar siempre los dos últimos ejercicios con movimiento
        $aniosDetectados = [];
        foreach ($resAc as $ac) {
            if (!is_array($ac)) continue;
            $partesFec = explode('/', (string) ($ac['AC_FEC'] ?? ''));
            if (count($partesFec) === 3) {
                $y = (int) $partesFec[2];
                if ($y > 1990) {
                    $aniosDetectados[$y] = true;
                }
            }
        }

        $anioSistema = (int) date('Y');
        if (isset($aniosDetectados[$anioSistema]) || isset($aniosDetectados[$anioSistema - 1]) || empty($aniosDetectados)) {
            $anioActual = $anioSistema;
        } else {
            $anioActual = max(array_keys($aniosDetectados));
        }
        $anioAnterior = $anioActual - 1;

        $mesesVacio = array_fill(1, 12, ['uds' => 0.0, 'imp' => 0.0]);
        $mesesActual = $mesesVacio;
        $mesesAnterior = $mesesVacio;
        $porArticuloMeses = [];

        $resumenArt = [];
        $codigosSinDeno = [];
        $totalCompraGlobal = 0.0;
        $totalUdsGlobal = 0.0;

        foreach ($resAc as $ac) {
            if (!is_array($ac)) continue;
            $fec  = (string) ($ac['AC_FEC'] ?? '');
            $pdtg = (float) ($ac['AC_DTG'] ?? 0);
            $pdpp = (float) ($ac['AC_DTP'] ?? 0);
            $lnas = $ac['AC_LNA'] ?? [];
            if (!is_array($lnas)) continue;

            $partesFec = explode('/', $fec);
            $mes  = count($partesFec) === 3 ? (int) $partesFec[1] : 0;
            $anio = count($partesFec) === 3 ? (int) $partesFec[2] : 0;

            foreach ($lnas as $lin) {
                if (!is_array($lin)) continue;
                // En alb-compra.json: AC_LNA = [0:CodArt, 1:Uds, 2:PrecioInicial, 3:PrecioFinal, 4:%Dto, 5:NºPedPr, 6:Actu, 7:NºSerie, 8:Deno Comodin, 9:Descripcion Extendida]
                $cdar = trim((string) ($lin[0] ?? ''));
                $uds  = (float) ($lin[1] ?? 0);
                $pvpd = (float) ($lin[2] ?? 0);
                $pvp  = (float) (($lin[3] ?? 0) ?: $pvpd);
                $dto  = (float) ($lin[4] ?? 0);
                $descComodin = trim((string) ($lin[8] ?? ''));
                $descExt     = trim((string) ($lin[9] ?? ''));
                $desc = $descComodin !== '' ? $descComodin : $descExt;

                $impo = $uds * $pvp;
                $impo = $impo - ($impo * $dto / 100.0);
                $impo = $impo - ($impo * $pdtg / 100.0);
                $impo = $impo - ($impo * $pdpp / 100.0);
                $impo = round($impo, 2);

                if ($mes >= 1 && $mes <= 12) {
                    if ($anio === $anioActual) {
                        $mesesActual[$mes]['uds'] = round($mesesActual[$mes]['uds'] + $uds, 2);
                        $mesesActual[$mes]['imp'] = round($mesesActual[$mes]['imp'] + $impo, 2);
                    } elseif ($anio === $anioAnterior) {
                        $mesesAnterior[$mes]['uds'] = round($mesesAnterior[$mes]['uds'] + $uds, 2);
                        $mesesAnterior[$mes]['imp'] = round($mesesAnterior[$mes]['imp'] + $impo, 2);
                    }
                }

                if ($cdar !== '') {
                    if (!isset($resumenArt[$cdar])) {
                        $resumenArt[$cdar] = [
                            'codigo' => $cdar,
                            'deno'   => $desc,
                            'uds'    => 0.0,
                            'pct'    => 0.0,
                            'total'  => 0.0,
                        ];
                        $porArticuloMeses[$cdar] = [
                            'actual'   => $mesesVacio,
                            'anterior' => $mesesVacio,
                        ];
                    } elseif ($resumenArt[$cdar]['deno'] === '' && $desc !== '') {
                        $resumenArt[$cdar]['deno'] = $desc;
                    }

                    if ($resumenArt[$cdar]['deno'] === '') {
                        $codigosSinDeno[$cdar] = true;
                    }

                    $resumenArt[$cdar]['uds']   = round($resumenArt[$cdar]['uds'] + $uds, 2);
                    $resumenArt[$cdar]['total'] = round($resumenArt[$cdar]['total'] + $impo, 2);
                    $totalCompraGlobal = round($totalCompraGlobal + $impo, 2);
                    $totalUdsGlobal    = round($totalUdsGlobal + $uds, 2);

                    if ($mes >= 1 && $mes <= 12) {
                        if ($anio === $anioActual) {
                            $porArticuloMeses[$cdar]['actual'][$mes]['uds'] = round($porArticuloMeses[$cdar]['actual'][$mes]['uds'] + $uds, 2);
                            $porArticuloMeses[$cdar]['actual'][$mes]['imp'] = round($porArticuloMeses[$cdar]['actual'][$mes]['imp'] + $impo, 2);
                        } elseif ($anio === $anioAnterior) {
                            $porArticuloMeses[$cdar]['anterior'][$mes]['uds'] = round($porArticuloMeses[$cdar]['anterior'][$mes]['uds'] + $uds, 2);
                            $porArticuloMeses[$cdar]['anterior'][$mes]['imp'] = round($porArticuloMeses[$cdar]['anterior'][$mes]['imp'] + $impo, 2);
                        }
                    }
                }
            }
        }

        // Consultamos como máximo 10 códigos sin descripción para no bloquear nunca el socket de gsBase
        $consultados = 0;
        foreach (array_keys($codigosSinDeno) as $cdarFaltante) {
            if ($resumenArt[$cdarFaltante]['deno'] !== '') continue;
            if ($consultados >= 10) {
                $resumenArt[$cdarFaltante]['deno'] = 'Artículo ' . $cdarFaltante;
                continue;
            }
            $qA = json_encode(['tabla' => 'articulos', 'campos' => '0 AR_DENO', 'preguntas' => [['0', '=', $cdarFaltante]]]);
            $rA = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qA, TRUE), true);
            $denoArt = is_array($rA) ? ($rA['AR_DENO'] ?? ($rA[0]['AR_DENO'] ?? '')) : '';
            $resumenArt[$cdarFaltante]['deno'] = $denoArt !== '' ? $denoArt : ('Artículo ' . $cdarFaltante);
            $consultados++;
        }

        ksort($resumenArt);
        foreach ($resumenArt as &$ra) {
            $ra['pct'] = $totalCompraGlobal != 0 ? round(($ra['total'] / $totalCompraGlobal) * 100.0, 2) : 0.0;
        }
        unset($ra);

        $porArticuloFormateado = [];
        foreach ($porArticuloMeses as $cdarKey => $mData) {
            $porArticuloFormateado[$cdarKey] = [
                'actual'   => array_values($mData['actual']),
                'anterior' => array_values($mData['anterior']),
            ];
        }

        // Fila Total al inicio igual que proveedores_server.py L320: res.insert(0,['','Total',ttu,0,ttt])
        $listaArticulos = array_values($resumenArt);
        if (!empty($listaArticulos)) {
            array_unshift($listaArticulos, [
                'codigo' => '',
                'deno'   => 'Total',
                'uds'    => $totalUdsGlobal,
                'pct'    => 100.0,
                'total'  => $totalCompraGlobal,
            ]);
        }

        return response()->json([
            'articulos_resumen' => $listaArticulos,
            'diagrama'          => [
                'anio_actual'   => $anioActual,
                'anio_anterior' => $anioAnterior,
                'actual'        => array_values($mesesActual),
                'anterior'      => array_values($mesesAnterior),
                'por_articulo'  => $porArticuloFormateado,
            ]
        ]);
    }

    // =========================================================================
    // BOTÓN BTD: DUPLICAR PROVEEDOR (al_duplicar en proveedores.json: limpia PR_FUC)
    // =========================================================================

    public function duplicarProveedor(Request $request, $id) {
        $conexGsbase = new ConexGsbase();
        $qPr = json_encode([
            'tabla'     => 'proveedores',
            'campos'    => '*',
            'preguntas' => [['0', '=', $id]],
            'orden'     => []
        ]);
        $resPr = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPr, TRUE), true);
        $reg = isset($resPr['id']) ? $resPr : ($resPr[0] ?? null);
        if (!is_array($reg)) {
            return response()->json(['ok' => false, 'msg' => 'No se encontró el proveedor a duplicar.'], 404);
        }

        // según Dcts/proveedores.json -> al_duplicar: "PR_FUC"
        $reg['PR_FUC'] = '';
        unset($reg['id'], $reg['0'], $reg['ID']);
        $reg['tabla'] = 'proveedores';

        foreach (['PR_OBS', 'PR_CAR', 'PR_DEL', 'PR_ACTP', 'PR_ACTS'] as $gridKey) {
            if (isset($reg[$gridKey]) && is_array($reg[$gridKey])) {
                $nuevoGrid = [];
                foreach ($reg[$gridKey] as $f) {
                    if (is_array($f)) {
                        $item = [];
                        foreach (array_values($f) as $idx => $v) {
                            $item['c' . $idx] = $v;
                        }
                        $nuevoGrid[] = $item;
                    } else {
                        $nuevoGrid[] = ['c0' => (string) $f];
                    }
                }
                $reg[$gridKey] = $nuevoGrid;
            }
        }

        $resIns = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($reg), TRUE);
        $nuevo = json_decode($resIns, true);
        if (is_array($nuevo) && isset($nuevo['id'])) {
            return response()->json(['ok' => true, 'registro' => $nuevo]);
        }
        return response()->json(['ok' => false, 'msg' => 'Error al duplicar el proveedor en gsBase.'], 500);
    }

    // =========================================================================
    // BOTÓN BTL: LISTADOS DE PROVEEDORES (02_informes_gsimp/informes/pr_lis1..pr_lis6)
    // =========================================================================

    public function generarListado(Request $request) {
        $tipoListado = $request->input('tipo_listado', 'pr_lis4');
        $desdeCod    = trim((string) $request->input('desde_cod', ''));
        $hastaCod    = trim((string) $request->input('hasta_cod', ''));
        $deno        = trim((string) $request->input('deno', ''));
        $nom         = trim((string) $request->input('nom', ''));
        $pob         = trim((string) $request->input('pob', ''));
        $prov        = trim((string) $request->input('prov', ''));
        $tipo        = trim((string) $request->input('tipo', ''));

        $preguntas = [];
        if ($desdeCod !== '') $preguntas[] = ['0', '>=', str_pad($desdeCod, 5, '0', STR_PAD_LEFT)];
        if ($hastaCod !== '') $preguntas[] = ['0', '<=', str_pad($hastaCod, 5, '0', STR_PAD_LEFT)];
        if ($tipo !== '')     $preguntas[] = ['PR_TIPO', '=', $tipo];

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'proveedores',
            'campos'    => '0 PR_DENO PR_NOM PR_DOM PR_CDP PR_POB PR_PROV PR_TEL PR_CIF PR_EMA PR_TIPO PR_FUC PR_ACTP PR_ACTS',
            'preguntas' => $preguntas,
            'orden'     => []
        ]);
        $res = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
        if (is_array($res) && isset($res['id'])) $res = [$res];
        if (!is_array($res)) $res = [];

        $filtrados = [];
        foreach ($res as $r) {
            if (!is_array($r)) continue;
            if ($deno !== '' && stripos((string) ($r['PR_DENO'] ?? ''), $deno) === false) continue;
            if ($nom !== ''  && stripos((string) ($r['PR_NOM'] ?? ''), $nom) === false) continue;
            if ($pob !== ''  && stripos((string) ($r['PR_POB'] ?? ''), $pob) === false) continue;
            if ($prov !== '' && stripos((string) ($r['PR_PROV'] ?? ''), $prov) === false) continue;
            $filtrados[] = $r;
        }

        if ($tipoListado === 'pr_lis3') {
            usort($filtrados, function ($a, $b) {
                return strcasecmp($a['PR_DENO'] ?? '', $b['PR_DENO'] ?? '');
            });
            $titulo = 'Listado Proveedores Alfabético (pr_lis3)';
            $cabeceras = ['Código', 'Nombre Proveedor', 'Población', 'Provincia', 'Teléfono', 'CIF/DNI'];
            $filas = array_map(function ($r) {
                return [$r['id'] ?? '', $r['PR_DENO'] ?? '', $r['PR_POB'] ?? '', $r['PR_PROV'] ?? '', $r['PR_TEL'] ?? '', $r['PR_CIF'] ?? ''];
            }, $filtrados);
        } elseif ($tipoListado === 'pr_lis1') {
            usort($filtrados, function ($a, $b) {
                $cmp = strcasecmp($a['PR_POB'] ?? '', $b['PR_POB'] ?? '');
                return $cmp !== 0 ? $cmp : strcasecmp($a['PR_DENO'] ?? '', $b['PR_DENO'] ?? '');
            });
            $titulo = 'Listado Proveedores por Población (pr_lis1)';
            $cabeceras = ['Código', 'Nombre Proveedor', 'Nombre Comercial', 'Domicilio', 'C. Postal', 'Población', 'Provincia', 'Teléfono', 'CIF/DNI', 'E-mail'];
            $filas = array_map(function ($r) {
                return [$r['id'] ?? '', $r['PR_DENO'] ?? '', $r['PR_NOM'] ?? '', $r['PR_DOM'] ?? '', $r['PR_CDP'] ?? '', $r['PR_POB'] ?? '', $r['PR_PROV'] ?? '', $r['PR_TEL'] ?? '', $r['PR_CIF'] ?? '', $r['PR_EMA'] ?? ''];
            }, $filtrados);
        } elseif ($tipoListado === 'pr_lis2') {
            usort($filtrados, function ($a, $b) {
                $cmp = strcasecmp($a['PR_TIPO'] ?? '', $b['PR_TIPO'] ?? '');
                return $cmp !== 0 ? $cmp : strcasecmp($a['PR_DENO'] ?? '', $b['PR_DENO'] ?? '');
            });
            $titulo = 'Listado Proveedores por Tipo (pr_lis2)';
            $cabeceras = ['Tipo', 'Código', 'Nombre Proveedor', 'Población', 'Provincia', 'Teléfono', 'CIF/DNI'];
            $filas = array_map(function ($r) {
                return [$r['PR_TIPO'] ?? '', $r['id'] ?? '', $r['PR_DENO'] ?? '', $r['PR_POB'] ?? '', $r['PR_PROV'] ?? '', $r['PR_TEL'] ?? '', $r['PR_CIF'] ?? ''];
            }, $filtrados);
        } elseif ($tipoListado === 'pr_lis5') {
            $titulo = 'Listado Proveedores por Actividad/Subactividad (pr_lis5)';
            $cabeceras = ['Código', 'Actividad', 'Subactividad', 'Nombre Proveedor', 'Población', 'Provincia', 'Teléfono', 'CIF/DNI'];
            $filas = array_map(function ($r) {
                $actp = $r['PR_ACTP'] ?? [];
                $acts = $r['PR_ACTS'] ?? [];
                $strActp = is_array($actp) ? implode(', ', array_map(function ($x) { return is_array($x) ? implode(' ', $x) : (string) $x; }, $actp)) : (string) $actp;
                $strActs = is_array($acts) ? implode(', ', array_map(function ($x) { return is_array($x) ? implode(' ', $x) : (string) $x; }, $acts)) : (string) $acts;
                return [$r['id'] ?? '', $strActp, $strActs, $r['PR_DENO'] ?? '', $r['PR_POB'] ?? '', $r['PR_PROV'] ?? '', $r['PR_TEL'] ?? '', $r['PR_CIF'] ?? ''];
            }, $filtrados);
        } else {
            // pr_lis4 / pr_lis6
            usort($filtrados, function ($a, $b) {
                return strcmp($a['id'] ?? '', $b['id'] ?? '');
            });
            $titulo = ($tipoListado === 'pr_lis6') ? 'Listado Proveedores CSV Completo (pr_lis6)' : 'Listado Proveedores por Código (pr_lis4)';
            $cabeceras = ['Código', 'Nombre Proveedor', 'Nombre Comercial', 'Domicilio', 'C. Postal', 'Población', 'Provincia', 'Teléfono', 'CIF/DNI', 'E-mail', 'F. Últ. Compra'];
            $filas = array_map(function ($r) {
                return [$r['id'] ?? '', $r['PR_DENO'] ?? '', $r['PR_NOM'] ?? '', $r['PR_DOM'] ?? '', $r['PR_CDP'] ?? '', $r['PR_POB'] ?? '', $r['PR_PROV'] ?? '', $r['PR_TEL'] ?? '', $r['PR_CIF'] ?? '', $r['PR_EMA'] ?? '', $r['PR_FUC'] ?? ''];
            }, $filtrados);
        }

        return response()->json([
            'ok'        => true,
            'titulo'    => $titulo,
            'cabeceras' => $cabeceras,
            'filas'     => $filas,
        ]);
    }

    // =========================================================================
    // BOTÓN BTEXCEL: IMPORTACIÓN DE PROVEEDORES DESDE PLANTILLA XLSX (ws-import-xlsx)
    // =========================================================================

    public function descargarPlantillaXlsx() {
        $ruta = storage_path('app/plantillas/Plantilla_Importacion_Proveedores.xlsx');
        if (!file_exists($ruta)) {
            abort(404, 'Plantilla no encontrada.');
        }
        return response()->download(
            $ruta,
            'Plantilla_Importacion_Proveedores.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    /**
     * Lector nativo de archivos .xlsx sin dependencias externas.
     * Replica leer_xlsx_sin_librerias de ws-import-xlsx_client.py (L89-149).
     */
    private function parsearXlsxNativo(string $rutaArchivo, int $numCols): array {
        $datos = [];
        $zip = new \ZipArchive();
        if ($zip->open($rutaArchivo) !== true) {
            return [];
        }

        $strings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $domSs = new \DOMDocument();
            @$domSs->loadXML($ssXml);
            foreach ($domSs->getElementsByTagName('si') as $si) {
                $texto = '';
                foreach ($si->getElementsByTagName('t') as $tNode) {
                    $texto .= $tNode->nodeValue;
                }
                $strings[] = $texto;
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml !== false) {
            $domSheet = new \DOMDocument();
            @$domSheet->loadXML($sheetXml);
            $rows = $domSheet->getElementsByTagName('row');
            $numRow = 0;
            foreach ($rows as $row) {
                $numRow++;
                if ($numRow <= 2) continue; // Saltar las 2 filas de cabecera de la plantilla oficial

                $filaActual = array_fill(0, $numCols, '');
                foreach ($row->getElementsByTagName('c') as $cell) {
                    $cellRef = $cell->getAttribute('r');
                    $colLetters = preg_replace('/[^A-Z]/', '', strtoupper($cellRef));
                    $idxCol = 0;
                    $len = strlen($colLetters);
                    for ($i = 0; $i < $len; $i++) {
                        $idxCol = $idxCol * 26 + (ord($colLetters[$i]) - 64);
                    }
                    $idxCol -= 1;

                    if ($idxCol >= 0 && $idxCol < $numCols) {
                        $tipo = $cell->getAttribute('t');
                        $vNodes = $cell->getElementsByTagName('v');
                        if ($vNodes->length > 0) {
                            $val = $vNodes->item(0)->nodeValue;
                            if ($tipo === 's') {
                                $filaActual[$idxCol] = $strings[(int) $val] ?? '';
                            } else {
                                $filaActual[$idxCol] = $val;
                            }
                        }
                    }
                }
                if (trim((string) $filaActual[0]) !== '' || trim((string) $filaActual[1]) !== '') {
                    $datos[] = $filaActual;
                }
            }
        }
        $zip->close();
        return $datos;
    }

    public function importarXlsx(Request $request) {
        // 18 columnas definidas en ws-import-xlsx_client.py (L234) para ventana_padre == 'proveedores':
        // ['0','PR_DENO','PR_NOM','PR_DOM','PR_POB','PR_PROV','PR_CDP','PR_PAIS','PR_TEL','PR_CIF','PR_EMA','PR_WEB','PR_TIPO','PR_OBS','PR_BCU','PR_DTG','PR_DP','PR_TIV']
        $camposPlantilla = [
            '0', 'PR_DENO', 'PR_NOM', 'PR_DOM', 'PR_POB', 'PR_PROV', 'PR_CDP',
            'PR_PAIS', 'PR_TEL', 'PR_CIF', 'PR_EMA', 'PR_WEB', 'PR_TIPO',
            'PR_OBS', 'PR_BCU', 'PR_DTG', 'PR_DPP', 'PR_TIV'
        ];
        $numCols = count($camposPlantilla);
        $modo = $request->input('modo', 'preview');

        if ($modo === 'preview') {
            if (!$request->hasFile('archivo_xlsx')) {
                return response()->json(['ok' => false, 'msg' => 'Debe seleccionar un archivo .xlsx.'], 400);
            }
            $filas = $this->parsearXlsxNativo($request->file('archivo_xlsx')->getRealPath(), $numCols);
            return response()->json([
                'ok'       => true,
                'columnas' => $camposPlantilla,
                'filas'    => $filas,
            ]);
        }

        $filas = json_decode((string) $request->input('filas_json', '[]'), true);
        if (!is_array($filas) || empty($filas)) {
            if ($request->hasFile('archivo_xlsx')) {
                $filas = $this->parsearXlsxNativo($request->file('archivo_xlsx')->getRealPath(), $numCols);
            }
        }

        if (empty($filas)) {
            return response()->json(['ok' => false, 'msg' => 'No hay filas válidas para importar.'], 400);
        }

        $conexGsbase = new ConexGsbase();
        $importados = 0;
        $errores = [];

        foreach ($filas as $idx => $fila) {
            if (!is_array($fila)) continue;
            $codRaw = trim((string) ($fila[0] ?? ''));
            $deno   = trim((string) ($fila[1] ?? ''));
            if ($codRaw === '' && $deno === '') continue;

            $cod = $codRaw !== '' ? str_pad($codRaw, 5, '0', STR_PAD_LEFT) : '';
            $obsTexto = trim((string) ($fila[13] ?? ''));
            $obsArr = $obsTexto !== '' ? [['c0' => $obsTexto]] : [];
            $tipoPrv = strtoupper(trim((string) ($fila[12] ?? 'P')));
            if (!in_array($tipoPrv, ['P', 'A'])) $tipoPrv = 'P';

            $payload = [
                'tabla'   => 'proveedores',
                'PR_DENO' => $deno,
                'PR_NOM'  => trim((string) ($fila[2] ?? '')),
                'PR_DOM'  => trim((string) ($fila[3] ?? '')),
                'PR_POB'  => trim((string) ($fila[4] ?? '')),
                'PR_PROV' => trim((string) ($fila[5] ?? '')),
                'PR_CDP'  => trim((string) ($fila[6] ?? '')),
                'PR_PAIS' => trim((string) ($fila[7] ?? '')),
                'PR_TEL'  => trim((string) ($fila[8] ?? '')),
                'PR_CIF'  => trim((string) ($fila[9] ?? '')),
                'PR_EMA'  => trim((string) ($fila[10] ?? '')),
                'PR_WEB'  => trim((string) ($fila[11] ?? '')),
                'PR_TIPO' => $tipoPrv,
                'PR_OBS'  => $obsArr,
                'PR_BCU'  => trim((string) ($fila[14] ?? '')),
                'PR_DTG'  => (float) str_replace(',', '.', (string) ($fila[15] ?? 0)),
                'PR_DPP'  => (float) str_replace(',', '.', (string) ($fila[16] ?? 0)),
                'PR_TIV'  => (int) ($fila[17] ?? 0),
            ];

            $accionWs = 'a_insert';
            if ($cod !== '') {
                $payload['ID'] = $cod;
                $qCheck = json_encode(['tabla' => 'proveedores', 'campos' => '0', 'preguntas' => [['0', '=', $cod]]]);
                $rCheck = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qCheck, TRUE), true);
                if (is_array($rCheck) && !empty($rCheck)) {
                    $accionWs = 'a_update';
                }
            }

            $res = $conexGsbase->request_gsBase('ws-web', $accionWs, json_encode($payload), TRUE);
            $decoded = json_decode($res, true);
            if (is_array($decoded) && isset($decoded['id'])) {
                $importados++;
            } else {
                $errores[] = 'Fila ' . ($idx + 1) . ' (' . ($cod ?: $deno) . ')';
            }
        }

        return response()->json([
            'ok'         => true,
            'importados' => $importados,
            'errores'    => $errores,
        ]);
    }

}
