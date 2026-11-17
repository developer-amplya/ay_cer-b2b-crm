<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\articulosRequest;
use App\Auth\ConexGsbase;
use Illuminate\Support\Facades\Auth;
use File;

class articulosController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        $request->session()->put('ruta_origen', '/articulos');
        return view('layouts.articulos');
    }

    /**
     * Prepara el payload de artículo conforme al esquema Dcts/articulos.json
     * y las reglas de negocio de articulos_client.py en ay_obras_dev_11.
     */
    private function prepararDatosArticulo(Request $request, $esUpdate = false) {
        $ar_deno = (string) ($request->AR_DENO ?? '');
        $ar_ref  = (string) ($request->AR_REF ?? '');
        $ar_mod  = (string) ($request->AR_MOD ?? '');
        $ar_bar  = (string) ($request->AR_BAR ?? '');
        $ar_tipo = (string) ($request->AR_TIPO ?? 'U');
        $ar_fmv  = (string) ($request->AR_FMV ?? '');
        $ar_pst  = (string) ($request->AR_PST ?? '');
        $ar_sit  = (string) ($request->AR_SIT ?? '');
        $ar_inmo = $request->has('AR_INMO') && ($request->AR_INMO === 'X' || $request->AR_INMO === '1' || $request->AR_INMO === 'on') ? 'X' : '';
        $ar_ori  = (string) ($request->AR_ORI ?? '');
        $ar_grp  = (string) ($request->AR_GRP ?? '');
        $ar_fam  = (string) ($request->AR_FAM ?? '');
        $ar_prv  = (string) ($request->AR_PRV ?? '');
        if ($ar_prv === '') {
            $ar_prv = '00000';
        }

        $ar_pta  = $request->AR_PTA !== null && $request->AR_PTA !== '' ? $request->AR_PTA : 0;
        $ar_dto  = $request->AR_DTO !== null && $request->AR_DTO !== '' ? $request->AR_DTO : 0;
        $ar_pco  = $request->AR_PCO !== null && $request->AR_PCO !== '' ? $request->AR_PCO : 0;
        $ar_pmc  = $request->AR_PMC !== null && $request->AR_PMC !== '' ? $request->AR_PMC : 0;
        $ar_mar  = $request->AR_MAR !== null && $request->AR_MAR !== '' ? $request->AR_MAR : 0;
        $ar_tiva = $request->AR_TIVA !== null && $request->AR_TIVA !== '' ? $request->AR_TIVA : 0;
        $ar_pvp  = $request->AR_PVP !== null && $request->AR_PVP !== '' ? $request->AR_PVP : 0;
        $ar_pcom = $request->AR_PCOM !== null && $request->AR_PCOM !== '' ? $request->AR_PCOM : 0;
        $ar_web  = (string) ($request->AR_WEB ?? '');

        $ar_stok = json_decode($request->AR_STOK ?: '[]');
        $ar_pop  = json_decode($request->AR_POP ?: '[]');
        $ar_tari = json_decode($request->AR_TARI ?: '[]');
        $ar_ofv  = json_decode($request->AR_OFV ?: '[]');
        $ar_ofc  = json_decode($request->AR_OFC ?: '[]');
        $ar_des  = json_decode($request->AR_DES ?: '[]');

        if (!is_array($ar_stok)) $ar_stok = [];
        if (!is_array($ar_pop))  $ar_pop  = [];
        if (!is_array($ar_tari)) $ar_tari = [];
        if (!is_array($ar_ofv))  $ar_ofv  = [];
        if (!is_array($ar_ofc))  $ar_ofc  = [];
        if (!is_array($ar_des))  $ar_des  = [];

        // Normalizamos AR_POP para asegurar las 5 subcolumnas (% 5 2 l d): [CdPrv, Precio, %Dto, Referencia, FecUltCompra]
        foreach ($ar_pop as &$popRow) {
            if (is_object($popRow)) {
                if (!isset($popRow->c4)) {
                    $popRow->c4 = '';
                }
            } elseif (is_array($popRow)) {
                if (!isset($popRow['c4'])) {
                    $popRow['c4'] = '';
                }
            }
        }
        unset($popRow);

        // Reglas de negocio de articulos_client.py (a_inicio_grabacion):
        // 1) Si tiene líneas en AR_DES, es Descompuesto ('D') y No controla stock ('N')
        if (count($ar_des) > 0) {
            $ar_tipo = 'D';
            $ar_pst  = 'N';
        }
        // 2) Si es Descompuesto ('D'), fuerza AR_PST = 'N'
        if ($ar_tipo === 'D') {
            $ar_pst = 'N';
        }
        // 3) Si es Inmovilizado ('X'), fuerza Unitario ('U') y control de stock activo ('')
        if ($ar_inmo === 'X') {
            $ar_tipo = 'U';
            $ar_pst  = '';
        }

        // a_crea_refe (articulos_client.py L120-137): Construye AR_RFS con AR_REF + referencias de AR_POP
        $referencias = [$ar_ref];
        foreach ($ar_pop as $popRow) {
            $refPrv = '';
            if (is_object($popRow) && isset($popRow->c3)) {
                $refPrv = trim((string) $popRow->c3);
            } elseif (is_array($popRow) && isset($popRow['c3'])) {
                $refPrv = trim((string) $popRow['c3']);
            }
            if ($refPrv !== '' && !in_array($refPrv, $referencias, true)) {
                $referencias[] = $refPrv;
            }
        }
        $ar_rfs = [];
        foreach ($referencias as $r) {
            $ar_rfs[] = ['c0' => $r];
        }

        // Descripción extendida AR_DSL: limpia '|' -> 'l' y separa por líneas (máx 85 caracteres según P_MAXLIN)
        $ar_dsl_raw = (string) ($request->AR_DSL ?? '');
        $dsl = [];
        if (trim($ar_dsl_raw) !== '') {
            $ar_dsl_clean = str_replace(['|', '//'], ['l', '\\\\'], $ar_dsl_raw);
            $lineas = preg_split("/\r\n|\n|\r/", $ar_dsl_clean);
            foreach ($lineas as $linea) {
                $dsl[] = ['c0' => $linea];
            }
        }

        // Observaciones informáticas AR_OBS (lista simple de líneas)
        $ar_obs_raw = (string) ($request->AR_OBS ?? '');
        $obs = [];
        if (trim($ar_obs_raw) !== '') {
            $lineasObs = preg_split("/\r\n|\n|\r/", $ar_obs_raw);
            foreach ($lineasObs as $lObs) {
                $obs[] = ['c0' => $lObs];
            }
        }

        // Fechas relevantes AR_FECHAS (lista 1D de 4 fechas: Ult.Compra, Ult.Venta, Cambio Precio, Rotura Stock)
        $f0 = trim((string) ($request->AR_FECHAS_0 ?? ''));
        $f1 = trim((string) ($request->AR_FECHAS_1 ?? ''));
        $f2 = trim((string) ($request->AR_FECHAS_2 ?? ''));
        $f3 = trim((string) ($request->AR_FECHAS_3 ?? ''));
        $ar_fechas = null;
        if ($f0 !== '' || $f1 !== '' || $f2 !== '' || $f3 !== '') {
            $ar_fechas = [
                ['c0' => $f0],
                ['c0' => $f1],
                ['c0' => $f2],
                ['c0' => $f3],
            ];
        }

        $datos = [
            'tabla'   => 'articulos',
            'AR_DENO' => $ar_deno,
            'AR_REF'  => $ar_ref,
            'AR_MOD'  => $ar_mod,
            'AR_BAR'  => $ar_bar,
            'AR_TIPO' => $ar_tipo,
            'AR_FMV'  => $ar_fmv,
            'AR_PST'  => $ar_pst,
            'AR_SIT'  => $ar_sit,
            'AR_INMO' => $ar_inmo,
            'AR_ORI'  => $ar_ori,
            'AR_GRP'  => $ar_grp,
            'AR_FAM'  => $ar_fam,
            'AR_PRV'  => $ar_prv,
            'AR_PTA'  => $ar_pta,
            'AR_DTO'  => $ar_dto,
            'AR_PCO'  => $ar_pco,
            'AR_PMC'  => $ar_pmc,
            'AR_MAR'  => $ar_mar,
            'AR_TIVA' => $ar_tiva,
            'AR_PVP'  => $ar_pvp,
            'AR_PCOM' => $ar_pcom,
            'AR_STOK' => $ar_stok,
            'AR_POP'  => $ar_pop,
            'AR_TARI' => $ar_tari,
            'AR_OFV'  => $ar_ofv,
            'AR_OFC'  => $ar_ofc,
            'AR_DES'  => $ar_des,
            'AR_RFS'  => $ar_rfs,
            'AR_WEB'  => $ar_web,
            'AR_DSL'  => $dsl,
            'AR_OBS'  => $obs,
        ];

        if ($ar_fechas !== null) {
            $datos['AR_FECHAS'] = $ar_fechas;
        }

        if ($esUpdate) {
            $datos['ID'] = (string) $request->id;
        } elseif (!empty($request->id)) {
            $datos['ID'] = (string) $request->id;
        }

        return $datos;
    }

    /**
     * Formatea el registro devuelto por gsBase para recargar el formulario con withInput().
     */
    private function formatearRespuestaArticulo($res) {
        $res = (array) $res;
        if (isset($res['AR_FECHAS']) && is_array($res['AR_FECHAS'])) {
            $res['AR_FECHAS_0'] = $res['AR_FECHAS'][0] ?? '';
            $res['AR_FECHAS_1'] = $res['AR_FECHAS'][1] ?? '';
            $res['AR_FECHAS_2'] = $res['AR_FECHAS'][2] ?? '';
            $res['AR_FECHAS_3'] = $res['AR_FECHAS'][3] ?? '';
        }
        foreach ($res as $clave => $valor) {
            if (is_array($valor)) {
                if (in_array($clave, ['AR_DSL', 'AR_OBS', 'AR_AUDI'], true)) {
                    $lineas = [];
                    foreach ($valor as $elem) {
                        if (is_array($elem)) {
                            $lineas[] = implode(' | ', $elem);
                        } else {
                            $lineas[] = (string) $elem;
                        }
                    }
                    $res[$clave] = implode("\r\n", $lineas);
                } else {
                    $res[$clave] = json_encode($valor);
                }
            }
        }
        return $res;
    }

    /**
     * Inserta un nuevo artículo en gsBase.
     */
    public function insertarArticulos(articulosRequest $request) {
        $datos = $this->prepararDatosArticulo($request, false);
        $datosJson = json_encode($datos);

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datosJson, TRUE);

        $res = json_decode($res);
        if (is_object($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Artículo guardado satisfactoriamente.');
            $resFormateado = $this->formatearRespuestaArticulo($res);
            return redirect(session()->get('ruta_origen'))->withInput($resFormateado);
        } else {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('error', 'Hubo un problema al guardar el artículo. Inténtelo otra vez.');
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }

    /**
     * Actualiza un artículo existente en gsBase.
     */
    public function actualizarArticulos(articulosRequest $request) {
        $id = $request->id;
        if ("$id" == "") {
            $request->session()->flash('error', 'No se está enviando el ID del artículo. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen'));
        }

        $datos = $this->prepararDatosArticulo($request, true);
        $datosJson = json_encode($datos);

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datosJson, TRUE);

        $res = json_decode($res);
        if (is_object($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Artículo actualizado satisfactoriamente.');
            $resFormateado = $this->formatearRespuestaArticulo($res);
            return redirect(session()->get('ruta_origen'))->withInput($resFormateado);
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al actualizar el artículo. Inténtelo otra vez.');
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }

    /**
     * En ay_obras_dev_11 (articulos_server.py: a_check_borrado_articulo) no se permite borrar físicamente
     * un artículo ("No puedes borrar un artículo, lo pasas a inactivo"). Se marca AR_SIT = 'E'.
     */
    public function borrarArticulos(Request $request, $id) {
        if ("$id" == "") {
            $request->session()->flash('error', 'No se está enviando el ID del artículo.');
            return redirect(session()->get('ruta_origen'));
        }

        $datos = json_encode([
            'tabla'  => 'articulos',
            'ID'     => $id,
            'AR_SIT' => 'E'
        ]);

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_update', $datos, TRUE);
        $resObj = json_decode($res);

        if (is_object($resObj)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', "En ay_obras no se permite el borrado físico de artículos. El artículo {$id} ha pasado a estado Eliminado / Inactivo (AR_SIT = E).");
            $resFormateado = $this->formatearRespuestaArticulo($resObj);
            return redirect(session()->get('ruta_origen'))->withInput($resFormateado);
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'No se pudo cambiar el estado del artículo a inactivo.');
            return redirect(session()->get('ruta_origen'));
        }
    }

    public function fkArticulos(Request $request) {
        $request->session()->put('ruta_origen', '/clave_ajena/articulos');
        return view('layouts.fk_articulos');
    }

    // =========================================================================
    // FASE 2: HISTÓRICOS, DIAGRAMAS, INMOVILIZADO, DESCOMPUESTOS, IMAGEN Y DOCS
    // =========================================================================

    /**
     * Consulta Histórico de Ventas (Salidas a Obras LSSO + Albaranes de Venta LSAV)
     * y construye los datos para el Diagrama de Ventas (PN15 y PN17).
     * Replica a_historico_vta y a_ventascompras_articulos de articulos_server.py.
     */
    public function obtenerHistoricoVentas(Request $request, $id) {
        $conexGsbase = new ConexGsbase();
        $salidasObras = [];
        $albaranesVenta = [];
        $clientesResumen = [];

        $anioActual = (int) date('Y');
        $anioAnterior = $anioActual - 1;
        $mesesActual = array_fill(1, 12, ['uds' => 0.0, 'imp' => 0.0, 'ben' => 0.0]);
        $mesesAnterior = array_fill(1, 12, ['uds' => 0.0, 'imp' => 0.0, 'ben' => 0.0]);

        // 1. Salidas de Obra (sal-obras) donde SO_LNA/0 == $id
        $qSo = json_encode([
            'tabla'     => 'sal-obras',
            'campos'    => '0 SO_FEC SO_OBR SO_LNA',
            'preguntas' => [['SO_LNA/0', '=', $id]],
            'orden'     => []
        ]);
        $resSo = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qSo, TRUE), true);
        if (is_array($resSo) && isset($resSo['id'])) {
            $resSo = [$resSo];
        }

        // Cache de nombres de obra
        $obrasCache = [];
        if (is_array($resSo)) {
            foreach ($resSo as $so) {
                if (!is_array($so)) continue;
                $soId  = $so['id'] ?? '';
                $soFec = $so['SO_FEC'] ?? '';
                $soObr = $so['SO_OBR'] ?? '';
                $lnas  = $so['SO_LNA'] ?? [];
                if (!is_array($lnas)) continue;

                if ($soObr !== '' && !isset($obrasCache[$soObr])) {
                    $qObr = json_encode([
                        'tabla'     => 'obras',
                        'campos'    => '0 OB_DENO',
                        'preguntas' => [['0', '=', $soObr]]
                    ]);
                    $rObr = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qObr, TRUE), true);
                    $obrasCache[$soObr] = is_array($rObr) ? ($rObr['OB_DENO'] ?? ($rObr[0]['OB_DENO'] ?? '')) : '';
                }
                $obraDeno = $obrasCache[$soObr] ?? '';

                foreach ($lnas as $ln) {
                    if (!is_array($ln) || ($ln[0] ?? '') !== $id) continue;
                    $uds = (float) ($ln[1] ?? 0);
                    $pre = (float) ($ln[2] ?? 0);
                    $imp = round($uds * $pre, 2);

                    $salidasObras[] = [
                        'id'        => $soId,
                        'fecha'     => $soFec,
                        'cd_obra'   => $soObr,
                        'deno_obra' => $obraDeno,
                        'uds'       => $uds,
                        'precio'    => $pre,
                        'importe'   => $imp,
                    ];

                    $this->acumularMes($soFec, $uds, $imp, 0.0, $anioActual, $anioAnterior, $mesesActual, $mesesAnterior);
                }
            }
        }

        // 2. Albaranes de Venta (alb-venta y alb-oventa) donde AV_LNA/0 == $id
        $clientesCache = [];
        foreach (['alb-venta' => 'V', 'alb-oventa' => 'O'] as $tablaAv => $origenAv) {
            $qAv = json_encode([
                'tabla'     => $tablaAv,
                'campos'    => '0 AV_FEC AV_CCL AV_LNA AV_FRA',
                'preguntas' => [['AV_LNA/0', '=', $id]],
                'orden'     => []
            ]);
            $resAv = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAv, TRUE), true);
            if (is_array($resAv) && isset($resAv['id'])) {
                $resAv = [$resAv];
            }
            if (!is_array($resAv)) continue;

            foreach ($resAv as $av) {
                if (!is_array($av)) continue;
                $avId  = $av['id'] ?? '';
                $avFec = $av['AV_FEC'] ?? '';
                $avCcl = $av['AV_CCL'] ?? '';
                $avFra = $av['AV_FRA'] ?? '';
                $lnas  = $av['AV_LNA'] ?? [];
                if (!is_array($lnas)) continue;

                if ($avCcl !== '' && !isset($clientesCache[$avCcl])) {
                    $qCli = json_encode([
                        'tabla'     => 'clientes',
                        'campos'    => '0 CL_DENO',
                        'preguntas' => [['0', '=', $avCcl]]
                    ]);
                    $rCli = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qCli, TRUE), true);
                    $clientesCache[$avCcl] = is_array($rCli) ? ($rCli['CL_DENO'] ?? ($rCli[0]['CL_DENO'] ?? '')) : '';
                }
                $cliDeno = $clientesCache[$avCcl] ?? '';

                foreach ($lnas as $ln) {
                    if (!is_array($ln) || ($ln[0] ?? '') !== $id) continue;
                    $uds  = (float) ($ln[1] ?? 0);
                    $pvp  = (float) ($ln[2] ?? 0);
                    $dto  = (float) ($ln[3] ?? 0);
                    $pcos = (float) ($ln[4] ?? 0);
                    $neto = $pvp - ($pvp * $dto / 100.0);
                    $imp  = round($uds * $neto, 2);
                    $ben  = round($imp - ($uds * $pcos), 2);

                    $albaranesVenta[] = [
                        'id'       => $avId,
                        'fecha'    => $avFec,
                        'cd_cli'   => $avCcl,
                        'deno_cli' => $cliDeno,
                        'uds'      => $uds,
                        'precio'   => $pvp,
                        'dto'      => $dto,
                        'importe'  => $imp,
                        'factura'  => $avFra,
                        'origen'   => $origenAv,
                    ];

                    if ($avCcl !== '') {
                        if (!isset($clientesResumen[$avCcl])) {
                            $clientesResumen[$avCcl] = [
                                'cd_cli'   => $avCcl,
                                'deno_cli' => $cliDeno,
                                'uds'      => 0.0,
                                'importe'  => 0.0,
                                'beneficio'=> 0.0
                            ];
                        }
                        $clientesResumen[$avCcl]['uds']       = round($clientesResumen[$avCcl]['uds'] + $uds, 2);
                        $clientesResumen[$avCcl]['importe']   = round($clientesResumen[$avCcl]['importe'] + $imp, 2);
                        $clientesResumen[$avCcl]['beneficio'] = round($clientesResumen[$avCcl]['beneficio'] + $ben, 2);
                    }

                    $this->acumularMes($avFec, $uds, $imp, $ben, $anioActual, $anioAnterior, $mesesActual, $mesesAnterior);
                }
            }
        }

        return response()->json([
            'salidas_obras'    => $salidasObras,
            'albaranes_venta'  => $albaranesVenta,
            'clientes_resumen' => array_values($clientesResumen),
            'diagrama'         => [
                'anio_actual'   => $anioActual,
                'anio_anterior' => $anioAnterior,
                'actual'        => array_values($mesesActual),
                'anterior'      => array_values($mesesAnterior),
            ]
        ]);
    }

    /**
     * Consulta Histórico de Compras (Pedidos a Proveedor LSPP + Albaranes de Compra LSAC)
     * y construye los datos para el Diagrama de Compras (PN16 y PN18).
     * Replica a_historico_cmp y a_ventascompras_articulos de articulos_server.py.
     */
    public function obtenerHistoricoCompras(Request $request, $id) {
        $conexGsbase = new ConexGsbase();
        $pedidosPrv = [];
        $albaranesCompra = [];
        $prvCache = [];

        $anioActual = (int) date('Y');
        $anioAnterior = $anioActual - 1;
        $mesesActual = array_fill(1, 12, ['uds' => 0.0, 'imp' => 0.0]);
        $mesesAnterior = array_fill(1, 12, ['uds' => 0.0, 'imp' => 0.0]);

        // 1. Pedidos a Proveedor (pedidos_pr) donde PP_LNA/0 == $id
        $qPp = json_encode([
            'tabla'     => 'pedidos_pr',
            'campos'    => '0 PP_FEC PP_CPR PP_LNA PP_ALB PP_OBR',
            'preguntas' => [['PP_LNA/0', '=', $id]],
            'orden'     => []
        ]);
        $resPp = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPp, TRUE), true);
        if (is_array($resPp) && isset($resPp['id'])) {
            $resPp = [$resPp];
        }
        if (is_array($resPp)) {
            foreach ($resPp as $pp) {
                if (!is_array($pp)) continue;
                $ppId  = $pp['id'] ?? '';
                $ppFec = $pp['PP_FEC'] ?? '';
                $ppCpr = $pp['PP_CPR'] ?? '';
                $ppAlb = is_array($pp['PP_ALB'] ?? null) ? implode(',', $pp['PP_ALB']) : ($pp['PP_ALB'] ?? '');
                $ppObr = $pp['PP_OBR'] ?? '';
                $lnas  = $pp['PP_LNA'] ?? [];
                if (!is_array($lnas)) continue;

                if ($ppCpr !== '' && !isset($prvCache[$ppCpr])) {
                    $qPrv = json_encode([
                        'tabla'     => 'proveedores',
                        'campos'    => '0 PR_DENO',
                        'preguntas' => [['0', '=', $ppCpr]]
                    ]);
                    $rPrv = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPrv, TRUE), true);
                    $prvCache[$ppCpr] = is_array($rPrv) ? ($rPrv['PR_DENO'] ?? ($rPrv[0]['PR_DENO'] ?? '')) : '';
                }
                $prvDeno = $prvCache[$ppCpr] ?? '';

                foreach ($lnas as $ln) {
                    if (!is_array($ln) || ($ln[0] ?? '') !== $id) continue;
                    // En pedidos_pr.json: PP_LNA = [0:CdArt, 1:Unidades, 2:Coste, 3:Precio, 4:%Dto, 5:UdServ, ...]
                    $uds = (float) ($ln[1] ?? 0);
                    $pre = (float) ($ln[2] ?? ($ln[3] ?? 0));
                    $dto = (float) ($ln[4] ?? 0);
                    $neto = $pre - ($pre * $dto / 100.0);
                    $imp = round($uds * $neto, 2);

                    $pedidosPrv[] = [
                        'id'       => $ppId,
                        'fecha'    => $ppFec,
                        'cd_prv'   => $ppCpr,
                        'deno_prv' => $prvDeno,
                        'uds'      => $uds,
                        'precio'   => $pre,
                        'dto'      => $dto,
                        'importe'  => $imp,
                        'albaran'  => $ppAlb,
                        'cd_obra'  => $ppObr,
                    ];
                }
            }
        }

        // 2. Albaranes de Compra (alb-compra) donde AC_LNA/0 == $id
        $qAc = json_encode([
            'tabla'     => 'alb-compra',
            'campos'    => '0 AC_FEC AC_SUA AC_CPR AC_LNA AC_FRA AC_OBR',
            'preguntas' => [['AC_LNA/0', '=', $id]],
            'orden'     => []
        ]);
        $resAc = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAc, TRUE), true);
        if (is_array($resAc) && isset($resAc['id'])) {
            $resAc = [$resAc];
        }
        if (is_array($resAc)) {
            foreach ($resAc as $ac) {
                if (!is_array($ac)) continue;
                $acId  = $ac['id'] ?? '';
                $acFec = $ac['AC_FEC'] ?? '';
                $acSua = $ac['AC_SUA'] ?? '';
                $acCpr = $ac['AC_CPR'] ?? '';
                $acFra = $ac['AC_FRA'] ?? '';
                $acObr = $ac['AC_OBR'] ?? '';
                $lnas  = $ac['AC_LNA'] ?? [];
                if (!is_array($lnas)) continue;

                if ($acCpr !== '' && !isset($prvCache[$acCpr])) {
                    $qPrv = json_encode([
                        'tabla'     => 'proveedores',
                        'campos'    => '0 PR_DENO',
                        'preguntas' => [['0', '=', $acCpr]]
                    ]);
                    $rPrv = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPrv, TRUE), true);
                    $prvCache[$acCpr] = is_array($rPrv) ? ($rPrv['PR_DENO'] ?? ($rPrv[0]['PR_DENO'] ?? '')) : '';
                }
                $prvDeno = $prvCache[$acCpr] ?? '';

                foreach ($lnas as $ln) {
                    if (!is_array($ln) || ($ln[0] ?? '') !== $id) continue;
                    // En alb-compra.json: AC_LNA = [0:CdArt, 1:Unidades, 2:PrecioInicial, 3:PrecioFinal, 4:%Dto, ...]
                    $uds = (float) ($ln[1] ?? 0);
                    $pre = (float) ($ln[2] ?? ($ln[3] ?? 0));
                    $dto = (float) ($ln[4] ?? 0);
                    $neto = $pre - ($pre * $dto / 100.0);
                    $imp = round($uds * $neto, 2);

                    $albaranesCompra[] = [
                        'id'         => $acId,
                        'fecha'      => $acFec,
                        'su_albaran' => $acSua,
                        'cd_prv'     => $acCpr,
                        'deno_prv'   => $prvDeno,
                        'uds'        => $uds,
                        'precio'     => $pre,
                        'dto'        => $dto,
                        'importe'    => $imp,
                        'factura'    => $acFra,
                        'cd_obra'    => $acObr,
                    ];

                    $dummyBen = 0.0;
                    $this->acumularMes($acFec, $uds, $imp, $dummyBen, $anioActual, $anioAnterior, $mesesActual, $mesesAnterior);
                }
            }
        }

        return response()->json([
            'pedidos_proveedor' => $pedidosPrv,
            'albaranes_compra'  => $albaranesCompra,
            'diagrama'          => [
                'anio_actual'   => $anioActual,
                'anio_anterior' => $anioAnterior,
                'actual'        => array_values($mesesActual),
                'anterior'      => array_values($mesesAnterior),
            ]
        ]);
    }

    private function acumularMes($fechaStr, $uds, $imp, $ben, $anioActual, $anioAnterior, &$mesesActual, &$mesesAnterior) {
        if (!is_string($fechaStr) || strpos($fechaStr, '/') === false) return;
        $partes = explode('/', $fechaStr);
        if (count($partes) !== 3) return;
        $mes  = (int) $partes[1];
        $anio = (int) $partes[2];
        if ($mes < 1 || $mes > 12) return;

        if ($anio === $anioActual) {
            $mesesActual[$mes]['uds'] = round($mesesActual[$mes]['uds'] + $uds, 2);
            $mesesActual[$mes]['imp'] = round($mesesActual[$mes]['imp'] + $imp, 2);
            if (isset($mesesActual[$mes]['ben'])) {
                $mesesActual[$mes]['ben'] = round($mesesActual[$mes]['ben'] + $ben, 2);
            }
        } elseif ($anio === $anioAnterior) {
            $mesesAnterior[$mes]['uds'] = round($mesesAnterior[$mes]['uds'] + $uds, 2);
            $mesesAnterior[$mes]['imp'] = round($mesesAnterior[$mes]['imp'] + $imp, 2);
            if (isset($mesesAnterior[$mes]['ben'])) {
                $mesesAnterior[$mes]['ben'] = round($mesesAnterior[$mes]['ben'] + $ben, 2);
            }
        }
    }

    /**
     * Consulta las instalaciones/obras en las que está asignado un artículo de inmovilizado (Grid G2 en PN12).
     * Replica a_inm_obra de articulos_server.py.
     */
    public function obtenerInstalacionesObra(Request $request, $id) {
        $conexGsbase = new ConexGsbase();
        $instalaciones = [];

        $qPi = json_encode([
            'tabla'     => 'pedidos_inv',
            'campos'    => '0 PI_OBR PI_TSO PI_LNA',
            'preguntas' => [['PI_LNA/0', '=', $id]],
            'orden'     => []
        ]);
        $resPi = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPi, TRUE), true);
        if (is_array($resPi) && isset($resPi['id'])) {
            $resPi = [$resPi];
        }

        $obrasCache = [];
        if (is_array($resPi)) {
            foreach ($resPi as $pi) {
                if (!is_array($pi)) continue;
                $npd    = $pi['id'] ?? '';
                $numObr = $pi['PI_OBR'] ?? '';
                $salObr = is_array($pi['PI_TSO'] ?? null) ? implode(',', $pi['PI_TSO']) : ($pi['PI_TSO'] ?? '');
                $lnas   = $pi['PI_LNA'] ?? [];
                if (!is_array($lnas) || $salObr === '') continue;

                if ($numObr !== '' && !isset($obrasCache[$numObr])) {
                    $qObr = json_encode([
                        'tabla'     => 'obras',
                        'campos'    => '0 OB_DENO',
                        'preguntas' => [['0', '=', $numObr]]
                    ]);
                    $rObr = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qObr, TRUE), true);
                    $obrasCache[$numObr] = is_array($rObr) ? ($rObr['OB_DENO'] ?? ($rObr[0]['OB_DENO'] ?? '')) : '';
                }
                $nomObra = $obrasCache[$numObr] ?? '';

                foreach ($lnas as $ln) {
                    if (!is_array($ln) || ($ln[0] ?? '') !== $id) continue;
                    $uds = (float) ($ln[1] ?? 0);
                    $usv = (float) ($ln[4] ?? 0);
                    if (($uds - $usv) > 0) {
                        $instalaciones[] = [
                            'cd_obra'   => $numObr,
                            'deno_obra' => $nomObra,
                            'uds'       => $uds,
                            'pedido'    => $npd,
                            'salida'    => $salObr,
                        ];
                    }
                }
            }
        }

        return response()->json(['instalaciones' => $instalaciones]);
    }

    /**
     * Recalcula Costes y/o PVP de una partida descompuesta a partir de los artículos unitarios de AR_DES.
     * Replica a_actu_costos (BI6) y a_pvp (BI7) de articulos_server.py.
     */
    public function recalcularDescompuesto(Request $request) {
        $modo   = $request->input('modo', 'coste'); // 'coste_unitarios', 'coste_partida', 'pvp'
        $arDes  = json_decode($request->input('AR_DES', '[]'), true);
        $arMar  = (float) $request->input('AR_MAR', 0);
        $arPco  = (float) $request->input('AR_PCO', 0);
        $arPvp  = (float) $request->input('AR_PVP', 0);

        if (!is_array($arDes)) $arDes = [];

        $conexGsbase = new ConexGsbase();
        $totalCoste = 0.0;
        $totalPvp   = 0.0;
        $lineasActualizadas = [];

        foreach ($arDes as $fila) {
            $cdArt = $fila['c0'] ?? ($fila[0] ?? '');
            $cdPrv = $fila['c1'] ?? ($fila[3] ?? '00000');
            $uds   = (float) ($fila['c2'] ?? ($fila[4] ?? 0));
            $pcos  = (float) ($fila['c3'] ?? ($fila[5] ?? 0));
            $denoC = $fila['c4'] ?? ($fila[6] ?? '');
            $dto   = (float) ($fila['c5'] ?? ($fila[7] ?? 0));
            $denoArt = $fila['deno'] ?? ($fila[1] ?? '');
            $pvpUnit = 0.0;

            if ($cdArt !== '' && $cdArt !== '000000') {
                $qArt = json_encode([
                    'tabla'     => 'articulos',
                    'campos'    => '0 AR_DENO AR_PCO AR_PVP',
                    'preguntas' => [['0', '=', $cdArt]]
                ]);
                $rArt = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qArt, TRUE), true);
                if (is_array($rArt)) {
                    $regArt = isset($rArt['id']) ? $rArt : ($rArt[0] ?? null);
                    if (is_array($regArt)) {
                        $denoArt = $regArt['AR_DENO'] ?? $denoArt;
                        $pvpUnit = (float) ($regArt['AR_PVP'] ?? 0);
                        if ($modo === 'coste_unitarios') {
                            $pcos = (float) ($regArt['AR_PCO'] ?? $pcos);
                        }
                    }
                }
            }

            $neto     = round($pcos - ($pcos * $dto / 100.0), 4);
            $totLinea = round($uds * $neto, 4);
            $totalCoste += $totLinea;
            $totalPvp   += round($uds * $pvpUnit, 2);

            $lineasActualizadas[] = [
                'c0'   => $cdArt,
                'deno' => $denoArt,
                'aux'  => '',
                'c1'   => $cdPrv,
                'c2'   => $uds,
                'c3'   => $pcos,
                'c4'   => $denoC,
                'c5'   => $dto,
                'neto' => $neto,
                'tot'  => $totLinea,
            ];
        }

        $totalCoste = round($totalCoste, 2);
        $totalPvp   = round($totalPvp, 2);

        if ($modo === 'coste_unitarios' || $modo === 'coste_partida') {
            $arPco = $totalCoste;
            $arPvp = round($arPco + ($arPco * $arMar / 100.0), 2);
        } elseif ($modo === 'pvp') {
            if ($totalPvp > 0) {
                $arPvp = $totalPvp;
            }
            if ($arPco > 0) {
                $arMar = round((($arPvp - $arPco) / $arPco) * 100.0, 2);
            }
        }

        return response()->json([
            'lineas'      => $lineasActualizadas,
            'total_coste' => $totalCoste,
            'total_pvp'   => $totalPvp,
            'AR_PCO'      => $arPco,
            'AR_PVP'      => $arPvp,
            'AR_MAR'      => $arMar,
        ]);
    }

    /**
     * Consulta la documentación del artículo en la tabla darticulos (PN19).
     */
    public function obtenerDocumentacion(Request $request, $id) {
        $conexGsbase = new ConexGsbase();
        $qDoc = json_encode([
            'tabla'     => 'darticulos',
            'campos'    => '0 DA_DENO DA_FEC DA_AU DA_CDAR',
            'preguntas' => [['DA_CDAR', '=', $id]],
            'orden'     => []
        ]);
        $resDoc = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qDoc, TRUE), true);
        if (is_array($resDoc) && isset($resDoc['id'])) {
            $resDoc = [$resDoc];
        }
        $documentos = [];
        if (is_array($resDoc)) {
            foreach ($resDoc as $d) {
                if (!is_array($d)) continue;
                $documentos[] = [
                    'id'      => $d['id'] ?? '',
                    'DA_DENO' => $d['DA_DENO'] ?? '',
                    'DA_FEC'  => $d['DA_FEC'] ?? '',
                    'DA_AU'   => $d['DA_AU'] ?? '',
                    'DA_CDAR' => $d['DA_CDAR'] ?? $id,
                ];
            }
        }
        return response()->json(['documentos' => $documentos]);
    }

    /**
     * Sube y registra un documento en la tabla darticulos (PN19).
     */
    public function guardarDocumento(Request $request) {
        $cdar = trim((string) $request->input('DA_CDAR', ''));
        $deno = trim((string) $request->input('DA_DENO', ''));
        if ($cdar === '') {
            return response()->json(['ok' => false, 'msg' => 'Primero debe cargar o guardar el artículo.'], 400);
        }

        $nombreArchivo = $deno;
        if ($request->hasFile('archivo_darticulo')) {
            $file = $request->file('archivo_darticulo');
            $origName = $file->getClientOriginalName();
            if ($nombreArchivo === '') {
                $nombreArchivo = $origName;
            }
            $destDir = base_path() . '/storage/app/documental/eja/articulos';
            File::ensureDirectoryExists($destDir);
            $file->move($destDir, $cdar . '_' . $origName);
        }

        if ($nombreArchivo === '') {
            return response()->json(['ok' => false, 'msg' => 'Debe indicar una denominación o seleccionar un archivo.'], 400);
        }

        $autor = Auth::check() ? (Auth::user()->email ?? Auth::user()->name ?? 'web') : 'web';
        $fechaHoy = date('d/m/Y');
        $docId = $cdar . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreArchivo);

        $datos = json_encode([
            'tabla'   => 'darticulos',
            'ID'      => $docId,
            'DA_DENO' => $nombreArchivo,
            'DA_FEC'  => $fechaHoy,
            'DA_AU'   => $autor,
            'DA_CDAR' => $cdar,
        ]);

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);
        return response()->json(['ok' => true, 'documento' => json_decode($res, true)]);
    }

    /**
     * Elimina un documento de la tabla darticulos (PN19).
     */
    public function borrarDocumento(Request $request, $doc_id) {
        $conexGsbase = new ConexGsbase();
        $datos = json_encode([
            'tabla' => 'darticulos',
            'ID'    => $doc_id
        ]);
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);
        return response()->json(['ok' => ($res === 'ok')]);
    }

    /**
     * Obtiene la imagen del artículo (PN13 y miniatura IMG0 en PN11).
     */
    public function obtenerImagen(Request $request, $id) {
        $dir = base_path() . '/storage/app/documental/imagenes_articulos';
        if (is_dir($dir)) {
            foreach (['png', 'jpg', 'jpeg', 'gif', 'webp'] as $ext) {
                $path = $dir . '/' . $id . '.' . $ext;
                if (file_exists($path)) {
                    $mime = $ext === 'jpg' ? 'image/jpeg' : 'image/' . $ext;
                    $b64 = base64_encode(file_get_contents($path));
                    return response()->json(['ok' => true, 'src' => "data:{$mime};base64,{$b64}"]);
                }
            }
        }
        return response()->json(['ok' => false, 'src' => '']);
    }

    /**
     * Sube y guarda la imagen de un artículo (PN13).
     */
    public function subirImagen(Request $request) {
        $id = trim((string) $request->input('id', ''));
        if ($id === '' || !$request->hasFile('imagen_articulo')) {
            return response()->json(['ok' => false, 'msg' => 'Seleccione una imagen y asegúrese de que el artículo tenga código.'], 400);
        }

        $file = $request->file('imagen_articulo');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp'], true)) {
            return response()->json(['ok' => false, 'msg' => 'Formato de imagen no soportado.'], 400);
        }

        $dir = base_path() . '/storage/app/documental/imagenes_articulos';
        File::ensureDirectoryExists($dir);
        foreach (['png', 'jpg', 'jpeg', 'gif', 'webp'] as $oldExt) {
            $oldPath = $dir . '/' . $id . '.' . $oldExt;
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $destPath = $dir . '/' . $id . '.' . $ext;
        $file->move($dir, $id . '.' . $ext);
        $mime = $ext === 'jpg' ? 'image/jpeg' : 'image/' . $ext;
        $b64 = base64_encode(file_get_contents($destPath));

        return response()->json([
            'ok'  => true,
            'src' => "data:{$mime};base64,{$b64}"
        ]);
    }

    /**
     * Borra la imagen del artículo (PN13).
     */
    public function borrarImagen(Request $request, $id) {
        $dir = base_path() . '/storage/app/documental/imagenes_articulos';
        $borrado = false;
        if (is_dir($dir)) {
            foreach (['png', 'jpg', 'jpeg', 'gif', 'webp'] as $ext) {
                $path = $dir . '/' . $id . '.' . $ext;
                if (file_exists($path)) {
                    @unlink($path);
                    $borrado = true;
                }
            }
        }
        return response()->json(['ok' => $borrado]);
    }

    /**
     * Duplica un artículo existente con nuevo código libre (Botón BTD -> a_DUPLICA).
     */
    public function duplicarArticulo(Request $request, $id) {
        if ("$id" === "") {
            return response()->json(['ok' => false, 'msg' => 'Debe seleccionar un artículo para duplicar.'], 400);
        }

        $conexGsbase = new ConexGsbase();
        $qArt = json_encode([
            'tabla'     => 'articulos',
            'campos'    => '*',
            'preguntas' => [['0', '=', $id]]
        ]);
        $actual = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qArt, TRUE), true);
        if (!is_array($actual) || empty($actual)) {
            return response()->json(['ok' => false, 'msg' => 'No se encontró el artículo original.'], 404);
        }
        if (isset($actual[0]) && is_array($actual[0])) {
            $actual = $actual[0];
        }

        $nuevo = [
            'tabla'   => 'articulos',
            'AR_DENO' => ($actual['AR_DENO'] ?? '') . ' (COPIA)',
            'AR_REF'  => $actual['AR_REF'] ?? '',
            'AR_MOD'  => $actual['AR_MOD'] ?? '',
            'AR_BAR'  => '',
            'AR_TIPO' => ($actual['AR_TIPO'] ?? '') ?: 'U',
            'AR_FMV'  => $actual['AR_FMV'] ?? '',
            'AR_PST'  => $actual['AR_PST'] ?? '',
            'AR_SIT'  => '',
            'AR_INMO' => $actual['AR_INMO'] ?? '',
            'AR_ORI'  => 'DUPLICADO DE ' . $id,
            'AR_GRP'  => $actual['AR_GRP'] ?? '',
            'AR_FAM'  => $actual['AR_FAM'] ?? '',
            'AR_PRV'  => ($actual['AR_PRV'] ?? '') ?: '00000',
            'AR_PTA'  => $actual['AR_PTA'] ?? 0,
            'AR_DTO'  => $actual['AR_DTO'] ?? 0,
            'AR_PCO'  => $actual['AR_PCO'] ?? 0,
            'AR_PMC'  => 0,
            'AR_MAR'  => $actual['AR_MAR'] ?? 0,
            'AR_TIVA' => $actual['AR_TIVA'] ?? 0,
            'AR_PVP'  => $actual['AR_PVP'] ?? 0,
            'AR_PCOM' => $actual['AR_PCOM'] ?? 0,
            'AR_WEB'  => $actual['AR_WEB'] ?? '',
        ];

        $resInsert = json_decode($conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($nuevo), TRUE), true);
        if (is_array($resInsert) && isset($resInsert['id'])) {
            return response()->json(['ok' => true, 'registro' => $resInsert]);
        }
        return response()->json(['ok' => false, 'msg' => 'Error al duplicar el artículo en gsBase.'], 500);
    }

    // =========================================================================
    // BOTÓN BTW: LISTADOS (ar_lis1, ar_lis2, ar_lis3, ar_inf1 de gsImp)
    // =========================================================================

    public function generarListadoArticulos(Request $request) {
        $tipoListado = $request->input('tipo_listado', 'ar_lis1');
        $fGrupo      = trim((string) $request->input('grupo', ''));
        $fFamilia    = trim((string) $request->input('familia', ''));
        $fDeno       = trim((string) $request->input('deno', ''));
        $fPrv        = trim((string) $request->input('prv', ''));
        $fTipo       = trim((string) $request->input('tipo', ''));
        $fEstado     = trim((string) $request->input('estado', 'activos'));
        $fDesdeCod   = trim((string) $request->input('desde_cod', ''));
        $fHastaCod   = trim((string) $request->input('hasta_cod', ''));

        $conexGsbase = new ConexGsbase();

        // Caso especial: ar_lis2 (Listado de Inmovilizado en Obra -> a_inm_obra)
        if ($tipoListado === 'ar_lis2') {
            $preguntasArt = [['AR_INMO', '=', 1]];
            if ($fDesdeCod !== '') {
                $preguntasArt[] = ['0', '=', $fDesdeCod];
            }
            $qArt = json_encode([
                'tabla'     => 'articulos',
                'campos'    => '0 AR_DENO AR_INMO',
                'preguntas' => $preguntasArt,
                'orden'     => []
            ]);
            $arts = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qArt, TRUE), true);
            if (is_array($arts) && isset($arts['id'])) $arts = [$arts];
            $mapArt = [];
            if (is_array($arts)) {
                foreach ($arts as $a) {
                    if (is_array($a) && isset($a['id'])) {
                        $mapArt[$a['id']] = $a['AR_DENO'] ?? '';
                    }
                }
            }

            $qPi = json_encode([
                'tabla'     => 'pedidos_inv',
                'campos'    => '0 PI_OBR PI_TSO PI_LNA',
                'preguntas' => [],
                'orden'     => []
            ]);
            $resPi = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPi, TRUE), true);
            if (is_array($resPi) && isset($resPi['id'])) $resPi = [$resPi];

            $obrasCache = [];
            $filas = [];
            if (is_array($resPi)) {
                foreach ($resPi as $pi) {
                    if (!is_array($pi)) continue;
                    $npd = $pi['id'] ?? '';
                    $obr = $pi['PI_OBR'] ?? '';
                    $tso = is_array($pi['PI_TSO'] ?? null) ? implode(',', $pi['PI_TSO']) : ($pi['PI_TSO'] ?? '');
                    $lnas = $pi['PI_LNA'] ?? [];
                    if (!is_array($lnas) || $tso === '') continue;

                    if ($obr !== '' && !isset($obrasCache[$obr])) {
                        $qObr = json_encode(['tabla' => 'obras', 'campos' => '0 OB_DENO', 'preguntas' => [['0', '=', $obr]]]);
                        $rObr = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qObr, TRUE), true);
                        $obrasCache[$obr] = is_array($rObr) ? ($rObr['OB_DENO'] ?? ($rObr[0]['OB_DENO'] ?? '')) : '';
                    }
                    $denoObra = $obrasCache[$obr] ?? '';

                    foreach ($lnas as $ln) {
                        if (!is_array($ln)) continue;
                        $cdAr = $ln[0] ?? '';
                        if ($fDesdeCod !== '' && $cdAr !== $fDesdeCod) continue;
                        $uds = (float) ($ln[1] ?? 0);
                        $usv = (float) ($ln[4] ?? 0);
                        if (($uds - $usv) > 0) {
                            $denoAr = $mapArt[$cdAr] ?? ($ln[1] ?? '');
                            $filas[] = [
                                $cdAr,
                                $denoAr,
                                number_format($uds, 2, '.', ''),
                                $obr . ' - ' . $denoObra,
                                $npd,
                                $tso
                            ];
                        }
                    }
                }
            }

            return response()->json([
                'ok'        => true,
                'titulo'    => 'Listado de Inmovilizado en Obra (ar_lis2)',
                'cabeceras' => ['Cd Artículo', 'Nombre Artículo', 'Udes', 'Denominación de la Obra', 'NºPedido Inm', 'Salida Obra'],
                'filas'     => $filas
            ]);
        }

        // Resto de listados sobre la tabla articulos (ar_lis1, ar_lis3, ar_inf1)
        $preguntas = [];
        if ($fGrupo !== '')   $preguntas[] = ['AR_GRP', '=', $fGrupo];
        if ($fFamilia !== '') $preguntas[] = ['AR_FAM', '=', $fFamilia];
        if ($fPrv !== '')     $preguntas[] = ['AR_PRV', '=', $fPrv];
        if ($fTipo !== '')    $preguntas[] = ['AR_TIPO', '=', $fTipo];
        if ($fDesdeCod !== '') $preguntas[] = ['0', '>=', $fDesdeCod];
        if ($fHastaCod !== '') $preguntas[] = ['0', '<=', $fHastaCod];

        $campos = '0 AR_DENO AR_TIPO AR_FMV AR_REF AR_MOD AR_GRP AR_FAM AR_PRV AR_PTA AR_DTO AR_PCO AR_PMC AR_MAR AR_PVP AR_PST AR_SIT AR_STOK';
        $qArt = json_encode([
            'tabla'     => 'articulos',
            'campos'    => $campos,
            'preguntas' => $preguntas,
            'orden'     => []
        ]);
        $resArt = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qArt, TRUE), true);
        if (is_array($resArt) && isset($resArt['id'])) {
            $resArt = [$resArt];
        }
        if (!is_array($resArt)) $resArt = [];

        $filas = [];
        foreach ($resArt as $r) {
            if (!is_array($r)) continue;
            $sit = $r['AR_SIT'] ?? '';
            if ($fEstado === 'activos' && $sit === 'E') continue;
            if ($fEstado === 'eliminados' && $sit !== 'E') continue;

            $deno = (string) ($r['AR_DENO'] ?? '');
            if ($fDeno !== '' && stripos($deno, $fDeno) === false) continue;

            if ($tipoListado === 'ar_lis1') {
                $filas[] = [
                    $r['id'] ?? '',
                    $r['AR_GRP'] ?? '',
                    $r['AR_FAM'] ?? '',
                    $deno,
                    number_format((float) ($r['AR_PVP'] ?? 0), 2, '.', '')
                ];
            } elseif ($tipoListado === 'ar_lis3') {
                $filas[] = [
                    $r['id'] ?? '',
                    $deno,
                    $r['AR_TIPO'] ?? '',
                    $r['AR_FMV'] ?? '',
                    $r['AR_REF'] ?? '',
                    $r['AR_MOD'] ?? '',
                    $r['AR_PRV'] ?? '',
                    number_format((float) ($r['AR_PTA'] ?? 0), 5, '.', ''),
                    number_format((float) ($r['AR_DTO'] ?? 0), 2, '.', ''),
                    number_format((float) ($r['AR_PCO'] ?? 0), 5, '.', ''),
                    number_format((float) ($r['AR_MAR'] ?? 0), 2, '.', ''),
                    number_format((float) ($r['AR_PVP'] ?? 0), 5, '.', '')
                ];
            } elseif ($tipoListado === 'ar_inf1') {
                if (($r['AR_PST'] ?? '') === 'N') continue;
                $stokRows = $r['AR_STOK'] ?? [];
                $stkTotal = 0.0;
                if (is_array($stokRows)) {
                    foreach ($stokRows as $sr) {
                        if (is_array($sr)) {
                            // En a_select con campos explícitos sin *, AR_STOK tiene [0:Alm, 1:Ubi, 2:Stock, ...]
                            $stkVal = isset($sr[2]) && is_numeric($sr[2]) ? (float) $sr[2] : (float) ($sr[3] ?? 0);
                            $stkTotal += $stkVal;
                        }
                    }
                }
                $pmc = (float) ($r['AR_PMC'] ?? 0);
                if ($pmc == 0) $pmc = (float) ($r['AR_PCO'] ?? 0);
                $valInv = round($stkTotal * $pmc, 2);
                $filas[] = [
                    $r['AR_GRP'] ?? '',
                    $r['AR_FAM'] ?? '',
                    $r['id'] ?? '',
                    $deno,
                    number_format($stkTotal, 2, '.', ''),
                    number_format($pmc, 4, '.', ''),
                    number_format($valInv, 2, '.', '')
                ];
            }
        }

        if ($tipoListado === 'ar_lis3') {
            $cabeceras = ['Código', 'Descripción', 'Tipo', 'F.Venta', 'Referencia', 'Modelo', 'Cd.Prv', 'Tarifa', '% Dto', 'Coste', '% Margen', 'Pvp'];
            $titulo = 'Listado de Partidas CSV (ar_lis3)';
        } elseif ($tipoListado === 'ar_inf1') {
            $cabeceras = ['Grupo', 'Familia', 'CdAr', 'Denominación Partida', 'Stock', 'P.Medio Coste', 'Valor Inventario'];
            $titulo = 'Listado Inventario (ar_inf1)';
        } else {
            $cabeceras = ['Código', 'Grupo', 'Familia', 'Descripción', 'Precio Venta'];
            $titulo = 'Listado de Partidas (ar_lis1)';
        }

        return response()->json([
            'ok'        => true,
            'titulo'    => $titulo,
            'cabeceras' => $cabeceras,
            'filas'     => $filas
        ]);
    }

    // =========================================================================
    // BOTÓN BTEXCEL: IMPORTAR PARTIDAS DESDE PLANTILLA XLSX (ws-import-xlsx)
    // =========================================================================

    public function descargarPlantillaXlsx() {
        $path = base_path() . '/storage/app/plantillas/Plantilla_Importacion_Articulos.xlsx';
        if (!file_exists($path)) {
            abort(404, 'Plantilla no encontrada.');
        }
        return response()->download($path, 'Plantilla_Importacion_Articulos.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ]);
    }

    /**
     * Lee un archivo .xlsx sin librerías externas, replicando leer_xlsx_sin_librerias
     * de ws-import-xlsx_client.py (L89-149).
     */
    private function parsearArchivoXlsx($rutaArchivo, $numCols = 17) {
        $datos = [];
        $zip = new \ZipArchive();
        if ($zip->open($rutaArchivo) !== true) {
            return $datos;
        }

        $strings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $domSs = new \DOMDocument();
            if (@$domSs->loadXML($ssXml)) {
                $tNodes = $domSs->getElementsByTagName('t');
                foreach ($tNodes as $node) {
                    $strings[] = $node->textContent ?? '';
                }
            }
        }

        $sheetsList = ['xl/worksheets/sheet1.xml'];
        $wbXml = $zip->getFromName('xl/workbook.xml');
        if ($wbXml !== false) {
            $domWb = new \DOMDocument();
            if (@$domWb->loadXML($wbXml)) {
                $sheets = $domWb->getElementsByTagName('sheet');
                if ($sheets->length > 0) {
                    $sheetsList = [];
                    foreach ($sheets as $idx => $hoja) {
                        $sheetId = $hoja->getAttribute('sheetId') ?: ($idx + 1);
                        $cand = 'xl/worksheets/sheet' . $sheetId . '.xml';
                        if ($zip->locateName($cand) !== false) {
                            $sheetsList[] = $cand;
                        }
                    }
                }
            }
        }

        foreach ($sheetsList as $sheetName) {
            $sheetXml = $zip->getFromName($sheetName);
            if ($sheetXml === false) continue;
            $domSheet = new \DOMDocument();
            if (!@$domSheet->loadXML($sheetXml)) continue;

            $rows = $domSheet->getElementsByTagName('row');
            foreach ($rows as $numRow => $row) {
                if ($numRow < 2) continue; // Saltamos las 2 primeras filas de cabecera como en Python (if num_row < 2: continue)
                $filaActual = array_fill(0, $numCols, '');
                $cells = $row->getElementsByTagName('c');
                foreach ($cells as $cell) {
                    $cellRef = $cell->getAttribute('r');
                    $colLetters = preg_replace('/[^A-Z]/', '', strtoupper($cellRef));
                    $idxCol = 0;
                    $lenL = strlen($colLetters);
                    for ($c = 0; $c < $lenL; $c++) {
                        $idxCol = $idxCol * 26 + (ord($colLetters[$c]) - 64);
                    }
                    $idxCol -= 1;

                    if ($idxCol >= 0 && $idxCol < $numCols) {
                        $tipo = $cell->getAttribute('t');
                        $vNodes = $cell->getElementsByTagName('v');
                        if ($vNodes->length > 0) {
                            $val = $vNodes->item(0)->textContent;
                            if ($tipo === 's') {
                                $sIdx = (int) $val;
                                $filaActual[$idxCol] = $strings[$sIdx] ?? '';
                            } else {
                                $filaActual[$idxCol] = $val;
                            }
                        } else {
                            // Soporte inlineStr
                            $isNodes = $cell->getElementsByTagName('t');
                            if ($isNodes->length > 0) {
                                $filaActual[$idxCol] = $isNodes->item(0)->textContent;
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
        $modo = $request->input('modo', 'preview');
        $filas = [];

        if ($modo === 'preview') {
            if (!$request->hasFile('archivo_xlsx')) {
                return response()->json(['ok' => false, 'msg' => 'Seleccione un archivo Excel (.xlsx).'], 400);
            }
            $file = $request->file('archivo_xlsx');
            $filas = $this->parsearArchivoXlsx($file->getRealPath(), 17);
            return response()->json([
                'ok'    => true,
                'total' => count($filas),
                'filas' => $filas
            ]);
        }

        // Modo 'importar': recibe las filas JSON o el archivo directamente
        $filasJson = $request->input('filas_json', '');
        if ($filasJson !== '') {
            $filas = json_decode($filasJson, true) ?: [];
        } elseif ($request->hasFile('archivo_xlsx')) {
            $filas = $this->parsearArchivoXlsx($request->file('archivo_xlsx')->getRealPath(), 17);
        }

        if (empty($filas)) {
            return response()->json(['ok' => false, 'msg' => 'No hay filas válidas para importar.'], 400);
        }

        // Columnas según ws-import-xlsx_client.py L218:
        // ['0','AR_DENO','AR_TIPO','AR_PST','AR_TIVA','AR_FMV','AR_REF','AR_MOD','AR_PRV','AR_GRP','AR_FAM','AR_PTA','AR_DTO','AR_PCO','AR_MAR','AR_PVP','AR_DSL']
        $conexGsbase = new ConexGsbase();
        $importados = 0;
        $errores = [];

        foreach ($filas as $idx => $lna) {
            if (!is_array($lna)) continue;
            $codRaw = trim((string) ($lna[0] ?? ''));
            $deno   = trim((string) ($lna[1] ?? ''));
            if ($codRaw === '' && $deno === '') continue;

            $cod = $codRaw !== '' ? str_pad($codRaw, 6, '0', STR_PAD_LEFT) : '';
            $tipo = strtoupper(trim((string) ($lna[2] ?? 'U')));
            if (!in_array($tipo, ['U', 'D'], true)) $tipo = 'U';
            $pst  = strtoupper(trim((string) ($lna[3] ?? '')));
            if ($tipo === 'D') $pst = 'N';

            $tiva = (int) ($lna[4] ?? 0);
            $fmv  = strtoupper(trim((string) ($lna[5] ?? '')));
            $ref  = trim((string) ($lna[6] ?? ''));
            $mod  = trim((string) ($lna[7] ?? ''));
            $prv  = trim((string) ($lna[8] ?? '00000'));
            if ($prv !== '') $prv = str_pad($prv, 5, '0', STR_PAD_LEFT);
            else $prv = '00000';
            $grp  = trim((string) ($lna[9] ?? ''));
            $fam  = trim((string) ($lna[10] ?? ''));
            $pta  = round((float) ($lna[11] ?? 0), 5);
            $dto  = round((float) ($lna[12] ?? 0), 2);
            $pco  = round((float) ($lna[13] ?? 0), 5);
            $mar  = round((float) ($lna[14] ?? 0), 2);
            $pvp  = round((float) ($lna[15] ?? 0), 5);
            $dslRaw = (string) ($lna[16] ?? '');
            $dsl = [];
            if (trim($dslRaw) !== '') {
                foreach (preg_split("/\r\n|\n|\r/", str_replace('|', 'l', $dslRaw)) as $lnDsl) {
                    $dsl[] = ['c0' => $lnDsl];
                }
            }

            $payload = [
                'tabla'   => 'articulos',
                'AR_DENO' => $deno,
                'AR_TIPO' => $tipo,
                'AR_PST'  => $pst,
                'AR_TIVA' => $tiva,
                'AR_FMV'  => $fmv,
                'AR_REF'  => $ref,
                'AR_MOD'  => $mod,
                'AR_PRV'  => $prv,
                'AR_GRP'  => $grp,
                'AR_FAM'  => $fam,
                'AR_PTA'  => $pta,
                'AR_DTO'  => $dto,
                'AR_PCO'  => $pco,
                'AR_PMC'  => $pco,
                'AR_MAR'  => $mar,
                'AR_PVP'  => $pvp,
                'AR_DSL'  => $dsl,
                'AR_ORI'  => 'XLSX',
                'AR_RFS'  => $ref !== '' ? [['c0' => $ref]] : [],
            ];

            $accionWs = 'a_insert';
            if ($cod !== '') {
                $payload['ID'] = $cod;
                // Comprobamos si ya existe para usar a_update o a_insert
                $qCheck = json_encode(['tabla' => 'articulos', 'campos' => '0', 'preguntas' => [['0', '=', $cod]]]);
                $rCheck = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qCheck, TRUE), true);
                if (is_array($rCheck) && !empty($rCheck)) {
                    $accionWs = 'a_update';
                }
            }

            $res = json_decode($conexGsbase->request_gsBase('ws-web', $accionWs, json_encode($payload), TRUE), true);
            if (is_array($res) && isset($res['id'])) {
                $importados++;
            } else {
                $errores[] = 'Fila ' . ($idx + 1) . ' (' . ($cod ?: $deno) . ')';
            }
        }

        return response()->json([
            'ok'         => true,
            'importados' => $importados,
            'errores'    => $errores
        ]);
    }

    // =========================================================================
    // BOTÓN BIM: IMPORTACIÓN DE FICHEROS FIEBDC-3 / BC3 (dl-importa_bc3_articulos)
    // =========================================================================

    /**
     * Parsea un contenido BC3 siguiendo exactamente get_concepto, get_descompuesto y get_texto
     * de dl-importa_bc3_server.py.
     */
    private function parsearContenidoBc3($texto, $buscarCorrespondencia = false) {
        // Convertir a UTF-8 si viene en ISO-8859-1 / Windows-1252
        if (!mb_check_encoding($texto, 'UTF-8')) {
            $texto = mb_convert_encoding($texto, 'UTF-8', 'Windows-1252');
        }

        $registros = explode('~', $texto);
        $dt = [];
        $resumenProyecto = 'Proyecto BC3';
        $lsCapitulosRoot = [];

        foreach ($registros as $rawLn) {
            $ln = trim($rawLn);
            if ($ln === '') continue;
            $partes = explode('|', $ln);
            $clave = strtoupper(trim($partes[0] ?? ''));

            if ($clave === 'C') {
                $lnClean = str_replace(["\r", "\n"], '', $ln);
                $campos = explode('|', $lnClean);
                $txCodigos = $campos[1] ?? '';
                $unidad    = trim($campos[2] ?? '');
                $resumen   = trim($campos[3] ?? '');
                $txPrecios = $campos[4] ?? '0';
                $txFechas  = $campos[5] ?? '';
                $tipo      = trim($campos[6] ?? '0');

                $preciosArr = explode('\\', $txPrecios);
                $precio = round((float) str_replace(',', '.', $preciosArr[0] ?? '0'), 5);

                $codigosArr = explode('\\', $txCodigos);
                foreach ($codigosArr as $cRaw) {
                    if ($cRaw === '') continue;
                    $codigo = str_replace('#', '', $cRaw);
                    if (strpos($txCodigos, '##') !== false) {
                        $resumenProyecto = $resumen ?: $codigo;
                        $clase = 'R';
                    } elseif (strpos($txCodigos, '#') !== false) {
                        $clase = 'S';
                    } elseif ($tipo === '0' || $tipo === '') {
                        $clase = 'P';
                    } else {
                        $clase = 'U';
                    }

                    $prev = $dt[$codigo] ?? null;
                    $dt[$codigo] = [
                        'padre'    => $prev ? $prev['padre'] : '',
                        'hijos'    => $prev ? $prev['hijos'] : [],
                        'unidad'   => $unidad !== '' ? $unidad : ($prev['unidad'] ?? ''),
                        'resumen'  => $resumen !== '' ? $resumen : ($prev['resumen'] ?? ''),
                        'cantidad' => $prev ? $prev['cantidad'] : 1,
                        'precio'   => $precio > 0 ? $precio : ($prev['precio'] ?? 0),
                        'fechas'   => $txFechas,
                        'tipo'     => $tipo,
                        'clase'    => $clase,
                        'texto'    => $prev ? $prev['texto'] : [],
                    ];
                }
            } elseif ($clave === 'D') {
                $lnClean = str_replace(["\r", "\n"], '', $ln);
                $campos = explode('|', $lnClean);
                $codPadreRaw = $campos[1] ?? '';
                $esRoot = (strpos($codPadreRaw, '##') !== false);
                $codPadre = str_replace('#', '', $codPadreRaw);

                $txHijos = '';
                $version = '2012';
                if (!empty($campos[3]) && trim($campos[3]) !== '') {
                    $txHijos = $campos[3];
                    $version = '2016';
                } else {
                    $txHijos = $campos[2] ?? '';
                }

                $sub = explode('\\', $txHijos);
                $paso = ($version === '2016') ? 4 : 3;
                $ltHijos = [];
                for ($i = 0; $i + 2 < count($sub); $i += $paso) {
                    $codHijo = str_replace('#', '', trim($sub[$i]));
                    if ($codHijo === '') continue;
                    $factor = (float) str_replace(',', '.', $sub[$i + 1] ?? '1');
                    if ($factor == 0) $factor = 1.0;
                    $rend = (float) str_replace(',', '.', $sub[$i + 2] ?? '1');
                    $ltHijos[] = [
                        'codigo'      => $codHijo,
                        'factor'      => $factor,
                        'rendimiento' => $rend,
                        'uds'         => round($factor * $rend, 5),
                    ];
                }

                if ($esRoot) {
                    foreach ($ltHijos as $h) {
                        $lsCapitulosRoot[] = $h['codigo'];
                    }
                } else {
                    if (!isset($dt[$codPadre])) {
                        $dt[$codPadre] = [
                            'padre' => '', 'hijos' => [], 'unidad' => '', 'resumen' => $codPadre,
                            'cantidad' => 1, 'precio' => 0, 'fechas' => '', 'tipo' => '0', 'clase' => 'P', 'texto' => []
                        ];
                    }
                    $dt[$codPadre]['hijos'] = $ltHijos;
                }
            } elseif ($clave === 'T') {
                $campos = explode('|', $ln);
                $cod = str_replace('#', '', trim($campos[1] ?? ''));
                $txt = trim($campos[2] ?? '');
                if ($cod !== '' && isset($dt[$cod]) && $txt !== '') {
                    $dt[$cod]['texto'][] = $txt;
                }
            }
        }

        // Si el archivo BC3 no tenía ## explícito en ~D, tomamos los nodos con clase 'S' como capítulos
        if (empty($lsCapitulosRoot)) {
            foreach ($dt as $k => $v) {
                if ($v['clase'] === 'S' && !empty($v['hijos'])) {
                    $lsCapitulosRoot[] = $k;
                }
            }
        }

        $capitulos = [];
        $partidasPorCapitulo = [];
        $descompuestos = [];

        // Recolector recursivo de partidas dentro de cada capítulo/subcapítulo
        $extraerPartidas = function ($codCapRoot, $hijos) use (&$extraerPartidas, &$dt, &$partidasPorCapitulo, &$descompuestos) {
            foreach ($hijos as $h) {
                $codH = $h['codigo'];
                if (!isset($dt[$codH])) continue;
                $nodo = $dt[$codH];

                if ($nodo['clase'] === 'S' && !empty($nodo['hijos'])) {
                    $extraerPartidas($codCapRoot, $nodo['hijos']);
                } else {
                    // Es Partida ('P') o Unitario directo ('U')
                    $lineasDesc = [];
                    $costeCalc = 0.0;
                    foreach ($nodo['hijos'] as $uh) {
                        $codU = $uh['codigo'];
                        $nodoU = $dt[$codU] ?? null;
                        $denoU = $nodoU ? $nodoU['resumen'] : $codU;
                        $unidU = $nodoU ? $nodoU['unidad'] : '';
                        $pcosU = $nodoU ? (float) $nodoU['precio'] : 0.0;
                        $udsU  = (float) $uh['uds'];
                        $totU  = round($udsU * $pcosU, 5);
                        $costeCalc += $totU;

                        $lineasDesc[] = [
                            'codigo'     => $codU,
                            'deno'       => $denoU,
                            'unidad'     => $unidU,
                            'uds'        => $udsU,
                            'pcoste'     => $pcosU,
                            'dto'        => 0,
                            'neto'       => $pcosU,
                            'total_coste'=> $totU,
                            'tipo'       => $nodoU ? $nodoU['tipo'] : '3',
                        ];
                    }

                    $precioPt = (float) $nodo['precio'];
                    if ($precioPt == 0 && $costeCalc > 0) {
                        $precioPt = round($costeCalc, 5);
                    }

                    $keyComp = $codCapRoot . '__' . $codH;
                    $descompuestos[$keyComp] = $lineasDesc;

                    $partidasPorCapitulo[$codCapRoot][] = [
                        'codigo_bc3' => $codH,
                        'resumen'    => $nodo['resumen'],
                        'cd_gsbase'  => '',
                        'deno_gsbase'=> '',
                        'unidad'     => $nodo['unidad'],
                        'uds'        => $h['uds'],
                        'precio'     => $precioPt,
                        'clase'      => !empty($lineasDesc) ? 'P' : $nodo['clase'],
                        'tipo'       => $nodo['tipo'],
                        'texto'      => implode("\r\n", $nodo['texto']),
                        'key_des'    => $keyComp,
                    ];
                }
            }
        };

        foreach ($lsCapitulosRoot as $codCap) {
            if (!isset($dt[$codCap])) continue;
            $capNode = $dt[$codCap];
            if (empty($capNode['hijos'])) continue;

            $partidasPorCapitulo[$codCap] = [];
            $extraerPartidas($codCap, $capNode['hijos']);

            $capitulos[] = [
                'codigo_bc3' => $codCap,
                'resumen'    => $capNode['resumen'],
                'cd_gsbase'  => '',
                'deno_gsbase'=> '',
                'num_partidas' => count($partidasPorCapitulo[$codCap]),
            ];
        }

        return [
            'resumen_proyecto'      => $resumenProyecto,
            'capitulos'             => $capitulos,
            'partidas_por_capitulo' => $partidasPorCapitulo,
            'descompuestos'         => $descompuestos,
        ];
    }

    public function previsualizarBc3(Request $request) {
        if (!$request->hasFile('archivo_bc3')) {
            return response()->json(['ok' => false, 'msg' => 'Seleccione un fichero con formato .bc3'], 400);
        }
        $texto = file_get_contents($request->file('archivo_bc3')->getRealPath());
        $noCorresp = (bool) $request->input('no_correspondencia', false);
        $parsed = $this->parsearContenidoBc3($texto, !$noCorresp);

        return response()->json([
            'ok'                    => true,
            'resumen_proyecto'      => $parsed['resumen_proyecto'],
            'capitulos'             => $parsed['capitulos'],
            'partidas_por_capitulo' => $parsed['partidas_por_capitulo'],
            'descompuestos'         => $parsed['descompuestos'],
        ]);
    }

    /**
     * Ejecuta la creación de capítulos, unitarios y partidas desde BC3 en gsBase,
     * replicando crea_capitulos y crea_partidas de dl-importa_bc3_server.py.
     */
    public function importarBc3(Request $request) {
        $cdprv         = trim((string) $request->input('cdprv', '00000')) ?: '00000';
        $cdgrp         = trim((string) $request->input('cdgrp', '00'));
        $cdfam         = trim((string) $request->input('cdfam', '0000'));
        $creaUnitarios = (int) $request->input('crea_unitarios', 0) === 1;
        $creaCapitulos = (int) $request->input('crea_capitulos', 0) === 1;

        $capitulos     = json_decode($request->input('capitulos_json', '[]'), true) ?: [];
        $partidasMap   = json_decode($request->input('partidas_json', '{}'), true) ?: [];
        $descompMap    = json_decode($request->input('descompuestos_json', '{}'), true) ?: [];

        $conexGsbase = new ConexGsbase();
        $numCapitulos = 0;
        $numPartidas  = 0;
        $numUnitarios = 0;
        $cacheUnitariosCreados = [];

        // 1. Crear capítulos si se solicitó (C1 en dl-info_importa_bc3)
        if ($creaCapitulos) {
            foreach ($capitulos as $cap) {
                $denoCap = trim((string) ($cap['resumen'] ?? ''));
                if ($denoCap === '') continue;
                $payloadCap = [
                    'tabla'   => 'capitulos',
                    'CA_DENO' => $denoCap,
                ];
                $resCap = json_decode($conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($payloadCap), TRUE), true);
                if (is_array($resCap) && isset($resCap['id'])) {
                    $numCapitulos++;
                }
            }
        }

        // 2. Crear unitarios (si R1=1) y partidas en articulos
        foreach ($partidasMap as $codCap => $listaPartidas) {
            if (!is_array($listaPartidas)) continue;
            foreach ($listaPartidas as $pt) {
                $codBc3   = trim((string) ($pt['codigo_bc3'] ?? ''));
                $denoPt   = trim((string) ($pt['resumen'] ?? ''));
                $unidPt   = strtoupper(substr(trim((string) ($pt['unidad'] ?? '')), 0, 2));
                $precioPt = round((float) ($pt['precio'] ?? 0), 5);
                $textoPt  = (string) ($pt['texto'] ?? '');
                $keyDes   = $pt['key_des'] ?? ($codCap . '__' . $codBc3);
                $lineasU  = $descompMap[$keyDes] ?? [];

                $arDesPayload = [];
                foreach ($lineasU as $u) {
                    $denoU = trim((string) ($u['deno'] ?? ''));
                    $udsU  = round((float) ($u['uds'] ?? 1), 5);
                    $pcosU = round((float) ($u['pcoste'] ?? 0), 5);
                    $tipoU = (string) ($u['tipo'] ?? '3');
                    $unidU = strtoupper(substr(trim((string) ($u['unidad'] ?? '')), 0, 2));

                    $cdArtComp = '000000';
                    $denoComodin = $denoU;

                    if ($creaUnitarios && $denoU !== '') {
                        if (isset($cacheUnitariosCreados[$denoU])) {
                            $cdArtComp = $cacheUnitariosCreados[$denoU];
                        } else {
                            $grpU = ($tipoU === '1') ? '02' : $cdgrp;
                            $famU = ($tipoU === '1') ? '0200' : $cdfam;
                            $nuevoUnit = [
                                'tabla'   => 'articulos',
                                'AR_DENO' => $denoU,
                                'AR_TIPO' => 'U',
                                'AR_PST'  => '',
                                'AR_ORI'  => 'BC3',
                                'AR_TIVA' => 0,
                                'AR_FMV'  => in_array($unidU, ['M2', 'M3', 'ML', 'UD', 'KG', 'LT'], true) ? $unidU : 'UD',
                                'AR_GRP'  => $grpU,
                                'AR_FAM'  => $famU,
                                'AR_PRV'  => $cdprv,
                                'AR_PCO'  => $pcosU,
                                'AR_PTA'  => $pcosU,
                                'AR_PMC'  => $pcosU,
                                'AR_PVP'  => $pcosU,
                                'AR_REF'  => substr((string) ($u['codigo'] ?? ''), 0, 20),
                            ];
                            $resU = json_decode($conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($nuevoUnit), TRUE), true);
                            if (is_array($resU) && isset($resU['id'])) {
                                $cdArtComp = $resU['id'];
                                $cacheUnitariosCreados[$denoU] = $cdArtComp;
                                $numUnitarios++;
                            }
                        }
                    }

                    $arDesPayload[] = [
                        'c0' => $cdArtComp,
                        'c1' => $cdprv,
                        'c2' => $udsU,
                        'c3' => $pcosU,
                        'c4' => $denoComodin,
                        'c5' => 0,
                    ];
                }

                // Formatear AR_DSL a líneas de máx 85 caracteres
                $dslPayload = [];
                if (trim($textoPt) !== '') {
                    $cleanTxt = str_replace(['|', '//'], ['l', '\\\\'], $textoPt);
                    foreach (preg_split("/\r\n|\n|\r/", $cleanTxt) as $parrafo) {
                        $wrapped = wordwrap($parrafo, 85, "\n", true);
                        foreach (explode("\n", $wrapped) as $l85) {
                            $dslPayload[] = ['c0' => $l85];
                        }
                    }
                }

                $esDescompuesto = !empty($arDesPayload);
                $nuevaPartida = [
                    'tabla'   => 'articulos',
                    'AR_DENO' => $denoPt,
                    'AR_TIPO' => $esDescompuesto ? 'D' : 'U',
                    'AR_PST'  => $esDescompuesto ? 'N' : '',
                    'AR_ORI'  => 'BC3',
                    'AR_TIVA' => 0,
                    'AR_FMV'  => in_array($unidPt, ['M2', 'M3', 'ML', 'UD', 'KG', 'LT'], true) ? $unidPt : 'UD',
                    'AR_GRP'  => $cdgrp,
                    'AR_FAM'  => $cdfam,
                    'AR_PRV'  => $cdprv,
                    'AR_PTA'  => $precioPt,
                    'AR_PCO'  => $precioPt,
                    'AR_PMC'  => $precioPt,
                    'AR_PVP'  => $precioPt,
                    'AR_REF'  => substr($codBc3, 0, 20),
                    'AR_RFS'  => $codBc3 !== '' ? [['c0' => substr($codBc3, 0, 20)]] : [],
                    'AR_DES'  => $arDesPayload,
                    'AR_DSL'  => $dslPayload,
                ];

                $resPt = json_decode($conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($nuevaPartida), TRUE), true);
                if (is_array($resPt) && isset($resPt['id'])) {
                    $numPartidas++;
                }
            }
        }

        return response()->json([
            'ok'            => true,
            'num_capitulos' => $numCapitulos,
            'num_partidas'  => $numPartidas,
            'num_unitarios' => $numUnitarios,
        ]);
    }

}
