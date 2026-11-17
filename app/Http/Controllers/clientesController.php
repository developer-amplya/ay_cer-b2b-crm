<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\clientesRequest;
use App\Auth\ConexGsbase;
use Illuminate\Support\Facades\Auth;
use File;

class clientesController extends Controller {

    public function __construct() {
        $this->middleware('auth');
    }

    public function index(Request $request) {
        $request->session()->put('ruta_origen', '/clientes');
        return view('layouts.clientes');
    }

    /**
     * Prepara el payload de cliente conforme a Dcts/clientes.json (80 campos)
     * y las reglas de negocio de clientes_client.py y clientes_server.py.
     */
    private function prepararDatosCliente(Request $request, $esUpdate = false) {
        $cl_deno  = (string) ($request->CL_DENO ?? '');
        $cl_nom   = (string) ($request->CL_NOM ?? '');
        $cl_dom   = (string) ($request->CL_DOM ?? '');
        $cl_cdp   = (string) ($request->CL_CDP ?? '');
        $cl_pob   = (string) ($request->CL_POB ?? '');
        $cl_prov  = (string) ($request->CL_PROV ?? '');
        $cl_cdpa  = (string) ($request->CL_CDPA ?? '');
        $cl_pais  = (string) ($request->CL_PAIS ?? ($request->PA_PAIS ?? ''));
        $cl_web   = (string) ($request->CL_WEB ?? '');
        $cl_tel   = (string) ($request->CL_TEL ?? '');
        $cl_fax   = (string) ($request->CL_FAX ?? '');
        $cl_vftpf = (string) ($request->CL_VFTPF ?? '');
        $cl_vfidt = (string) ($request->CL_VFIDT ?? '');
        $cl_cif   = (string) ($request->CL_CIF ?? '');
        $cl_vfcid = $cl_cif; // En clientes_server.py L93: rg<CL_VFCID> = rg<CL_CIF>
        $cl_ema   = (string) ($request->CL_EMA ?? '');
        $cl_tipo  = (string) ($request->CL_TIPO ?? '');

        $cl_act   = (string) ($request->CL_ACT ?? '');
        $cl_ori   = (string) ($request->CL_ORI ?? '');
        $cl_tpor  = (string) ($request->CL_TPOR ?? 'N');
        $cl_nmor  = (string) ($request->CL_NMOR ?? '');
        $cl_sac   = (string) ($request->CL_SAC ?? '');
        $cl_ssa   = (string) ($request->CL_SSA ?? '');
        $cl_zona  = (string) ($request->CL_ZONA ?? '');

        $cl_ven   = (string) ($request->CL_VEN ?? '');
        $cl_fpag  = (string) ($request->CL_FPAG ?? '');
        $cl_ccf   = (string) ($request->CL_CCF ?? '');
        $cl_cce   = (string) ($request->CL_CCE ?? '');
        $cl_tari  = (string) ($request->CL_TARI ?? '');
        $cl_tpiva = $request->CL_TPIVA !== null && $request->CL_TPIVA !== '' ? (int) $request->CL_TPIVA : 0;
        $cl_lmc   = $request->CL_LMC !== null && $request->CL_LMC !== '' ? (float) $request->CL_LMC : 0;
        $cl_cra   = $request->CL_CRA !== null && $request->CL_CRA !== '' ? (float) $request->CL_CRA : 0;

        $cl_blq   = (string) ($request->CL_BLQ ?? '');
        $cl_ivai  = (string) ($request->CL_IVAI ?? '');
        $cl_vlal  = (string) ($request->CL_VLAL ?? '');
        $cl_prfr  = (string) ($request->CL_PRFR ?? '');
        $cl_tpfr  = (string) ($request->CL_TPFR ?? '');
        $cl_cpfr  = $request->CL_CPFR !== null && $request->CL_CPFR !== '' ? (int) $request->CL_CPFR : 0;
        $cl_vt1   = $request->CL_VT1 !== null && $request->CL_VT1 !== '' ? (int) $request->CL_VT1 : 0;
        $cl_vt2   = $request->CL_VT2 !== null && $request->CL_VT2 !== '' ? (int) $request->CL_VT2 : 0;

        $cl_dto   = $request->CL_DTO !== null && $request->CL_DTO !== '' ? (float) $request->CL_DTO : 0;
        $cl_dtpp  = $request->CL_DTPP !== null && $request->CL_DTPP !== '' ? (float) $request->CL_DTPP : 0;
        $cl_swi   = (string) ($request->CL_SWI ?? '');
        $cl_iban  = (string) ($request->CL_IBAN ?? '');
        $cl_ban   = (string) ($request->CL_BAN ?? '');
        $cl_bag   = (string) ($request->CL_BAG ?? '');
        $cl_bdc   = (string) ($request->CL_BDC ?? '');
        $cl_bcu   = (string) ($request->CL_BCU ?? '');

        $cl_orc   = $request->CL_ORC !== null && $request->CL_ORC !== '' ? (int) $request->CL_ORC : 0;
        $cl_fcr   = (string) ($request->CL_FCR ?? '');
        if (!$esUpdate && $cl_fcr === '') {
            $cl_fcr = date('d/m/Y');
        }
        $cl_fuv   = (string) ($request->CL_FUV ?? '');
        $cl_trs   = (string) ($request->CL_TRS ?? '');
        $cl_ccen  = (string) ($request->CL_CCEN ?? '');
        $cl_cfac  = (string) ($request->CL_CFAC ?? '');
        $cl_ccl   = (string) ($request->CL_CCL ?? '');

        $cl_sjp   = $request->has('CL_SJP') && ($request->CL_SJP === '1' || $request->CL_SJP === 'on') ? 1 : 0;
        $cl_crcj  = $request->has('CL_CRCJ') && ($request->CL_CRCJ === '1' || $request->CL_CRCJ === 'on') ? 1 : 0;

        // Campos de próxima acción comercial CRM (P19)
        $cl_fpa   = (string) ($request->CL_FPA ?? '');
        $cl_hpa   = (string) ($request->CL_HPA ?? '');
        $cl_ptp   = (string) ($request->CL_PTP ?? '');
        $cl_pds   = (string) ($request->CL_PDS ?? '');
        $cl_hrs   = $request->CL_HRS !== null && $request->CL_HRS !== '' ? (float) $request->CL_HRS : 0;
        $cl_kms   = $request->CL_KMS !== null && $request->CL_KMS !== '' ? (float) $request->CL_KMS : 0;
        $cl_die   = $request->CL_DIE !== null && $request->CL_DIE !== '' ? (float) $request->CL_DIE : 0;

        // Observaciones (lista 1D)
        $obsRaw = (string) ($request->CL_OBS ?? '');
        $obs = [];
        if (trim($obsRaw) !== '') {
            foreach (preg_split("/\r\n|\n|\r/", $obsRaw) as $linea) {
                $obs[] = ['c0' => $linea];
            }
        }

        // Grids 2D
        $cl_car  = json_decode($request->CL_CAR ?: '[]', true);
        $cl_del  = json_decode($request->CL_DEL ?: '[]', true);
        $cl_dtf  = json_decode($request->CL_DTF ?: '[]', true);
        $cl_pves = json_decode($request->CL_PVES ?: '[]', true);
        $cl_nser = json_decode($request->CL_NSER ?: '[]', true);

        if (!is_array($cl_car))  $cl_car  = [];
        if (!is_array($cl_del))  $cl_del  = [];
        if (!is_array($cl_dtf))  $cl_dtf  = [];
        if (!is_array($cl_pves)) $cl_pves = [];
        if (!is_array($cl_nser)) $cl_nser = [];

        // Normalizar CL_CAR a 6 subcolumnas (l l l l l l): [Nombre, Departamento, Cargo, Teléfono, Fax, E-mail]
        foreach ($cl_car as &$rowCar) {
            if (is_array($rowCar)) {
                for ($k = 0; $k < 6; $k++) {
                    if (!isset($rowCar['c' . $k])) {
                        $rowCar['c' . $k] = '';
                    }
                }
            }
        }
        unset($rowCar);

        $datos = [
            'tabla'    => 'clientes',
            'CL_DENO'  => $cl_deno,
            'CL_NOM'   => $cl_nom,
            'CL_DOM'   => $cl_dom,
            'CL_CDP'   => $cl_cdp,
            'CL_POB'   => $cl_pob,
            'CL_PROV'  => $cl_prov,
            'CL_CDPA'  => $cl_cdpa,
            'CL_PAIS'  => $cl_pais,
            'CL_WEB'   => $cl_web,
            'CL_TEL'   => $cl_tel,
            'CL_FAX'   => $cl_fax,
            'CL_VFTPF' => $cl_vftpf,
            'CL_VFIDT' => $cl_vfidt,
            'CL_CIF'   => $cl_cif,
            'CL_VFCID' => $cl_vfcid,
            'CL_EMA'   => $cl_ema,
            'CL_TIPO'  => $cl_tipo,
            'CL_ACT'   => $cl_act,
            'CL_ORI'   => $cl_ori,
            'CL_TPOR'  => $cl_tpor,
            'CL_NMOR'  => $cl_nmor,
            'CL_SAC'   => $cl_sac,
            'CL_SSA'   => $cl_ssa,
            'CL_ZONA'  => $cl_zona,
            'CL_OBS'   => $obs,
            'CL_VEN'   => $cl_ven,
            'CL_FPAG'  => $cl_fpag,
            'CL_CCF'   => $cl_ccf,
            'CL_CCE'   => $cl_cce,
            'CL_TARI'  => $cl_tari,
            'CL_TPIVA' => $cl_tpiva,
            'CL_LMC'   => $cl_lmc,
            'CL_CRA'   => $cl_cra,
            'CL_BLQ'   => $cl_blq,
            'CL_IVAI'  => $cl_ivai,
            'CL_VLAL'  => $cl_vlal,
            'CL_PRFR'  => $cl_prfr,
            'CL_TPFR'  => $cl_tpfr,
            'CL_CPFR'  => $cl_cpfr,
            'CL_VT1'   => $cl_vt1,
            'CL_VT2'   => $cl_vt2,
            'CL_DTO'   => $cl_dto,
            'CL_DTPP'  => $cl_dtpp,
            'CL_SWI'   => $cl_swi,
            'CL_IBAN'  => $cl_iban,
            'CL_BAN'   => $cl_ban,
            'CL_BAG'   => $cl_bag,
            'CL_BDC'   => $cl_bdc,
            'CL_BCU'   => $cl_bcu,
            'CL_ORC'   => $cl_orc,
            'CL_TRS'   => $cl_trs,
            'CL_CCEN'  => $cl_ccen,
            'CL_CFAC'  => $cl_cfac,
            'CL_CCL'   => $cl_ccl,
            'CL_SJP'   => $cl_sjp,
            'CL_CRCJ'  => $cl_crcj,
            'CL_HPA'   => $cl_hpa,
            'CL_PTP'   => $cl_ptp,
            'CL_PDS'   => $cl_pds,
            'CL_HRS'   => $cl_hrs,
            'CL_KMS'   => $cl_kms,
            'CL_DIE'   => $cl_die,
            'CL_CAR'   => $cl_car,
            'CL_DEL'   => $cl_del,
            'CL_DTF'   => $cl_dtf,
            'CL_PVES'  => $cl_pves,
            'CL_NSER'  => $cl_nser,
        ];

        if ($cl_fcr !== '') $datos['CL_FCR'] = $cl_fcr;
        if ($cl_fuv !== '') $datos['CL_FUV'] = $cl_fuv;
        if ($cl_fpa !== '') $datos['CL_FPA'] = $cl_fpa;

        if ($esUpdate || !empty($request->id)) {
            $datos['ID'] = (string) $request->id;
        }

        return $datos;
    }

    private function formatearRespuestaCliente($res) {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor)) {
                if ($clave === 'CL_OBS') {
                    $lineas = [];
                    foreach ($valor as $elem) {
                        $lineas[] = is_array($elem) ? implode(' ', $elem) : (string) $elem;
                    }
                    $res[$clave] = implode("\r\n", $lineas);
                } else {
                    $res[$clave] = json_encode($valor);
                }
            }
        }
        return $res;
    }

    public function insertarClientes(clientesRequest $request) {
        $datos = $this->prepararDatosCliente($request, false);
        $conexGsbase = new ConexGsbase();
        $res = json_decode($conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE));

        if (is_object($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Cliente guardado satisfactoriamente.');
            return redirect(session()->get('ruta_origen'))->withInput($this->formatearRespuestaCliente($res));
        } else {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('error', 'Hubo un problema al guardar el cliente. Inténtelo otra vez.');
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }

    public function actualizarClientes(clientesRequest $request) {
        $id = $request->id;
        if ("$id" == "") {
            $request->session()->flash('error', 'No se está enviando el ID del cliente. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen'));
        }

        $datos = $this->prepararDatosCliente($request, true);
        $conexGsbase = new ConexGsbase();
        $res = json_decode($conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE));

        if (is_object($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Cliente actualizado satisfactoriamente.');
            return redirect(session()->get('ruta_origen'))->withInput($this->formatearRespuestaCliente($res));
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al actualizar el cliente. Inténtelo otra vez.');
            return redirect(session()->get('ruta_origen'))->withInput();
        }
    }

    public function borrarClientes(Request $request, $id) {
        if ("$id" == "") {
            $request->session()->flash('error', 'No se está enviando el ID del registro. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen'));
        }

        $datos = json_encode(['tabla' => 'clientes', 'ID' => $id]);
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);

        if ($res == 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Registro eliminado satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar el registro. Inténtelo otra vez.');
        }
        return redirect(session()->get('ruta_origen'));
    }

    public function fkClientes(Request $request) {
        $request->session()->put('ruta_origen', '/clave_ajena/clientes');
        return view('layouts.fk_clientes');
    }

    // =========================================================================
    // PESTAÑA 4 (PN14): DOCUMENTACIÓN DEL CLIENTE (Tabla dclientes)
    // =========================================================================

    public function obtenerDocumentacion(Request $request, $id) {
        $conexGsbase = new ConexGsbase();
        $qDoc = json_encode([
            'tabla'     => 'dclientes',
            'campos'    => '0 DC_DENO DC_FEC DC_AU DC_CLI',
            'preguntas' => [['DC_CLI', '=', $id]],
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
                    'DC_DENO' => $d['DC_DENO'] ?? '',
                    'DC_FEC'  => $d['DC_FEC'] ?? '',
                    'DC_AU'   => $d['DC_AU'] ?? '',
                    'DC_CLI'  => $d['DC_CLI'] ?? $id,
                ];
            }
        }
        return response()->json(['documentos' => $documentos]);
    }

    public function guardarDocumento(Request $request) {
        $cdcl = trim((string) $request->input('DC_CLI', ''));
        $deno = trim((string) $request->input('DC_DENO', ''));
        if ($cdcl === '') {
            return response()->json(['ok' => false, 'msg' => 'Primero debe cargar o guardar el cliente.'], 400);
        }

        $nombreArchivo = $deno;
        if ($request->hasFile('archivo_dcliente')) {
            $file = $request->file('archivo_dcliente');
            $origName = $file->getClientOriginalName();
            if ($nombreArchivo === '') {
                $nombreArchivo = $origName;
            }
            $destDir = base_path() . '/storage/app/documental/eja/clientes';
            File::ensureDirectoryExists($destDir);
            $file->move($destDir, $cdcl . '_' . $origName);
        }

        if ($nombreArchivo === '') {
            return response()->json(['ok' => false, 'msg' => 'Debe indicar una descripción o seleccionar un archivo.'], 400);
        }

        $autor = Auth::check() ? (Auth::user()->email ?? Auth::user()->name ?? 'web') : 'web';
        $fechaHoy = date('d/m/Y');
        $docId = $cdcl . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreArchivo);

        $datos = json_encode([
            'tabla'   => 'dclientes',
            'ID'      => $docId,
            'DC_DENO' => $nombreArchivo,
            'DC_FEC'  => $fechaHoy,
            'DC_AU'   => $autor,
            'DC_CLI'  => $cdcl,
        ]);

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_insert', $datos, TRUE);
        return response()->json(['ok' => true, 'documento' => json_decode($res, true)]);
    }

    public function borrarDocumento(Request $request, $doc_id) {
        $conexGsbase = new ConexGsbase();
        $datos = json_encode(['tabla' => 'dclientes', 'ID' => $doc_id]);
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, TRUE);
        return response()->json(['ok' => ($res === 'ok')]);
    }

    // =========================================================================
    // PESTAÑA 5 (PN14B): HISTÓRICO PRESUPUESTOS (LS4) Y PEDIDOS (LS5)
    // =========================================================================

    public function obtenerHistoricoPresupPedidos(Request $request, $id) {
        $conexGsbase = new ConexGsbase();

        // 1. Presupuestos (presupuestos donde PC_CCL == $id)
        $qPre = json_encode([
            'tabla'     => 'presupuestos',
            'campos'    => '0 PC_FEC PD_FVT PC_NETO PC_IMPU PC_TTT PC_EST',
            'preguntas' => [['PC_CCL', '=', $id]],
            'orden'     => []
        ]);
        $resPre = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPre, TRUE), true);
        if (is_array($resPre) && isset($resPre['id'])) $resPre = [$resPre];
        $presupuestos = [];
        if (is_array($resPre)) {
            foreach ($resPre as $p) {
                if (!is_array($p)) continue;
                $presupuestos[] = [
                    'id'      => $p['id'] ?? '',
                    'fecha'   => $p['PC_FEC'] ?? '',
                    'vto'     => $p['PD_FVT'] ?? '',
                    'neto'    => (float) ($p['PC_NETO'] ?? 0),
                    'iva'     => (float) ($p['PC_IMPU'] ?? 0),
                    'total'   => (float) ($p['PC_TTT'] ?? 0),
                    'estado'  => $p['PC_EST'] ?? '',
                ];
            }
        }

        // 2. Pedidos de Cliente (pedidos_cl donde PD_CCL == $id)
        $qPed = json_encode([
            'tabla'     => 'pedidos_cl',
            'campos'    => '0 PD_PRE PD_FEC PD_FSV PD_NETO PD_IMPU PD_TTT PD_EST',
            'preguntas' => [['PD_CCL', '=', $id]],
            'orden'     => []
        ]);
        $resPed = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qPed, TRUE), true);
        if (is_array($resPed) && isset($resPed['id'])) $resPed = [$resPed];
        $pedidos = [];
        if (is_array($resPed)) {
            foreach ($resPed as $pd) {
                if (!is_array($pd)) continue;
                $pedidos[] = [
                    'id'       => $pd['id'] ?? '',
                    'presu'    => $pd['PD_PRE'] ?? '',
                    'fecha'    => $pd['PD_FEC'] ?? '',
                    'f_servir' => $pd['PD_FSV'] ?? '',
                    'neto'     => (float) ($pd['PD_NETO'] ?? 0),
                    'iva'      => (float) ($pd['PD_IMPU'] ?? 0),
                    'total'    => (float) ($pd['PD_TTT'] ?? 0),
                    'estado'   => $pd['PD_EST'] ?? '',
                ];
            }
        }

        return response()->json([
            'presupuestos' => $presupuestos,
            'pedidos'      => $pedidos,
        ]);
    }

    // =========================================================================
    // PESTAÑA 6 (PN15): HISTÓRICO VENTAS — ALBARANES (LS2) Y FACTURAS (LS3)
    // =========================================================================

    public function obtenerHistoricoVentas(Request $request, $id) {
        $conexGsbase = new ConexGsbase();

        // 1. Albaranes de Venta (alb-venta donde AV_CCL == $id)
        $qAv = json_encode([
            'tabla'     => 'alb-venta',
            'campos'    => '0 AV_FEC AV_NETO AV_IMPU AV_TTT AV_FRA AV_FFR',
            'preguntas' => [['AV_CCL', '=', $id]],
            'orden'     => []
        ]);
        $resAv = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAv, TRUE), true);
        if (is_array($resAv) && isset($resAv['id'])) $resAv = [$resAv];
        $albaranes = [];
        if (is_array($resAv)) {
            foreach ($resAv as $av) {
                if (!is_array($av)) continue;
                $albaranes[] = [
                    'id'        => $av['id'] ?? '',
                    'tipo'      => 'VENTA',
                    'fecha'     => $av['AV_FEC'] ?? '',
                    'neto'      => (float) ($av['AV_NETO'] ?? 0),
                    'iva'       => (float) ($av['AV_IMPU'] ?? 0),
                    'total'     => (float) ($av['AV_TTT'] ?? 0),
                    'factura'   => $av['AV_FRA'] ?? '',
                    'fecha_fra' => $av['AV_FFR'] ?? '',
                ];
            }
        }

        // 2. Facturas Emitidas (facturas-e donde FE_CCL == $id)
        $qFe = json_encode([
            'tabla'     => 'facturas-e',
            'campos'    => '0 FE_FEC FE_NETO FE_IMPU FE_TTT FE_PTE',
            'preguntas' => [['FE_CCL', '=', $id]],
            'orden'     => []
        ]);
        $resFe = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qFe, TRUE), true);
        if (is_array($resFe) && isset($resFe['id'])) $resFe = [$resFe];
        $facturas = [];
        if (is_array($resFe)) {
            foreach ($resFe as $fe) {
                if (!is_array($fe)) continue;
                $facturas[] = [
                    'id'    => $fe['id'] ?? '',
                    'fecha' => $fe['FE_FEC'] ?? '',
                    'neto'  => (float) ($fe['FE_NETO'] ?? 0),
                    'iva'   => (float) ($fe['FE_IMPU'] ?? 0),
                    'total' => (float) ($fe['FE_TTT'] ?? 0),
                    'pte'   => (float) ($fe['FE_PTE'] ?? 0),
                ];
            }
        }

        return response()->json([
            'albaranes' => $albaranes,
            'facturas'  => $facturas,
        ]);
    }

    /**
     * Devuelve el desglose de líneas (LA2 o LA3) al pulsar sobre un Presupuesto, Pedido, Albarán o Factura.
     * Replica a_pon_lnas_presu, a_pon_lnas_ped, a_pon_lnas_alb y a_pon_lnas_fra de clientes_server.py.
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

        if ($tipo === 'presupuesto') {
            $q = json_encode(['tabla' => 'presupuestos', 'campos' => '0 PC_LNA', 'preguntas' => [['0', '=', $cod]]]);
            $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
            $reg = isset($r['id']) ? $r : ($r[0] ?? null);
            if (is_array($reg) && is_array($reg['PC_LNA'] ?? null)) {
                foreach ($reg['PC_LNA'] as $lin) {
                    if (!is_array($lin)) continue;
                    $cdar = (string) ($lin[0] ?? '');
                    $uds  = (float) ($lin[1] ?? 0);
                    $pvp  = (float) ($lin[2] ?? 0);
                    $dto  = (float) ($lin[3] ?? 0);
                    // En presupuestos.json: col 8 es Deno Comodín y col 6 es Descrip Extendida
                    $descComodin = trim((string) ($lin[8] ?? ''));
                    $descExt     = trim((string) ($lin[6] ?? ''));
                    $desc = $descComodin !== '' ? $descComodin : $descExt;
                    $deno = $getDenoArt($cdar, $desc);
                    $neto = round($pvp - ($pvp * $dto / 100.0), 3);
                    $lineas[] = [
                        'cdar'    => $cdar,
                        'deno'    => $deno,
                        'uds'     => $uds,
                        'servidas'=> 0,
                        'neto'    => $neto,
                        'importe' => round($uds * $neto, 2),
                    ];
                }
            }
        } elseif ($tipo === 'pedido') {
            $q = json_encode(['tabla' => 'pedidos_cl', 'campos' => '0 PD_LNA', 'preguntas' => [['0', '=', $cod]]]);
            $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
            $reg = isset($r['id']) ? $r : ($r[0] ?? null);
            if (is_array($reg) && is_array($reg['PD_LNA'] ?? null)) {
                foreach ($reg['PD_LNA'] as $lin) {
                    if (!is_array($lin)) continue;
                    $cdar = (string) ($lin[0] ?? '');
                    $uds  = (float) ($lin[1] ?? 0);
                    $pvp  = (float) ($lin[2] ?? 0);
                    $dto  = (float) ($lin[3] ?? 0);
                    $udss = (float) ($lin[4] ?? 0);
                    // En pedidos_cl.json: col 6 es Deno Comodin y col 7 es Descripcion Extendida
                    $descComodin = trim((string) ($lin[6] ?? ''));
                    $descExt     = trim((string) ($lin[7] ?? ''));
                    $desc = $descComodin !== '' ? $descComodin : $descExt;
                    $deno = $getDenoArt($cdar, $desc);
                    $neto = round($pvp - ($pvp * $dto / 100.0), 3);
                    $lineas[] = [
                        'cdar'    => $cdar,
                        'deno'    => $deno,
                        'uds'     => $uds,
                        'servidas'=> $udss,
                        'neto'    => $neto,
                        'importe' => round($uds * $neto, 2),
                    ];
                }
            }
        } elseif ($tipo === 'albaran') {
            $q = json_encode(['tabla' => 'alb-venta', 'campos' => '0 AV_LNA', 'preguntas' => [['0', '=', $cod]]]);
            $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
            $reg = isset($r['id']) ? $r : ($r[0] ?? null);
            if (is_array($reg) && is_array($reg['AV_LNA'] ?? null)) {
                foreach ($reg['AV_LNA'] as $lin) {
                    if (!is_array($lin)) continue;
                    $cdar = (string) ($lin[0] ?? '');
                    $uds  = (float) ($lin[1] ?? 0);
                    $pvp  = (float) ($lin[2] ?? 0);
                    $dto  = (float) ($lin[3] ?? 0);
                    // En alb-venta.json: col 6 es Descr Comodin y col 5 es Descrip Extendida (col 7 es Nº Orden)
                    $descComodin = trim((string) ($lin[6] ?? ''));
                    $descExt     = trim((string) ($lin[5] ?? ''));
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
        } elseif ($tipo === 'factura') {
            $q = json_encode(['tabla' => 'facturas-e', 'campos' => '0 FE_ALB', 'preguntas' => [['0', '=', $cod]]]);
            $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, TRUE), true);
            $reg = isset($r['id']) ? $r : ($r[0] ?? null);
            if (is_array($reg) && is_array($reg['FE_ALB'] ?? null)) {
                foreach ($reg['FE_ALB'] as $albItem) {
                    $cdal = is_array($albItem) ? ($albItem[0] ?? '') : (string) $albItem;
                    if ($cdal === '') continue;
                    $qAv = json_encode(['tabla' => 'alb-venta', 'campos' => '0 AV_FEC AV_LNA', 'preguntas' => [['0', '=', $cdal]]]);
                    $rAv = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAv, TRUE), true);
                    $regAv = isset($rAv['id']) ? $rAv : ($rAv[0] ?? null);
                    if (!is_array($regAv)) continue;
                    $lineas[] = [
                        'cdar'    => '',
                        'deno'    => 'Albarán nº ' . $cdal . ' de ' . ($regAv['AV_FEC'] ?? ''),
                        'uds'     => 0,
                        'neto'    => 0,
                        'importe' => 0,
                    ];
                    foreach (($regAv['AV_LNA'] ?? []) as $lin) {
                        if (!is_array($lin)) continue;
                        $cdar = (string) ($lin[0] ?? '');
                        $uds  = (float) ($lin[1] ?? 0);
                        $pvp  = (float) ($lin[2] ?? 0);
                        $dto  = (float) ($lin[3] ?? 0);
                        $descComodin = trim((string) ($lin[6] ?? ''));
                        $descExt     = trim((string) ($lin[5] ?? ''));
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
            }
        }

        return response()->json(['lineas' => $lineas]);
    }

    // =========================================================================
    // PESTAÑA 7 (PN16): HIST. ARTÍCULOS Y DIAGRAMA DE VENTAS DEL CLIENTE
    // =========================================================================

    public function obtenerHistoricoArticulos(Request $request, $id) {
        $conexGsbase = new ConexGsbase();

        // 1. Leemos albaranes oficiales (alb-venta) del cliente
        $qAv = json_encode([
            'tabla'     => 'alb-venta',
            'campos'    => '0 AV_FEC AV_DTG AV_DTP AV_LNA',
            'preguntas' => [['AV_CCL', '=', $id]],
            'orden'     => []
        ]);
        $resAv = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAv, TRUE), true);
        if (is_array($resAv) && isset($resAv['id'])) $resAv = [$resAv];
        if (!is_array($resAv)) $resAv = [];

        // 2. Leemos previsiones / albaranes de venta* (alb-oventa) del cliente (como en clientes_server.py L524)
        $qOv = json_encode([
            'tabla'     => 'alb-oventa',
            'campos'    => '0 OV_FEC OV_DTG OV_DTP OV_LNA',
            'preguntas' => [['OV_CCL', '=', $id]],
            'orden'     => []
        ]);
        $resOv = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qOv, TRUE), true);
        if (is_array($resOv) && isset($resOv['id'])) $resOv = [$resOv];
        if (!is_array($resOv)) $resOv = [];

        // Unificamos los documentos de venta en una estructura común
        $docsVenta = [];
        foreach ($resAv as $av) {
            if (!is_array($av)) continue;
            $docsVenta[] = [
                'fec'  => (string) ($av['AV_FEC'] ?? ''),
                'pdtg' => (float) ($av['AV_DTG'] ?? 0),
                'pdpp' => (float) ($av['AV_DTP'] ?? 0),
                'lnas' => is_array($av['AV_LNA'] ?? null) ? $av['AV_LNA'] : [],
            ];
        }
        foreach ($resOv as $ov) {
            if (!is_array($ov)) continue;
            $docsVenta[] = [
                'fec'  => (string) ($ov['OV_FEC'] ?? ''),
                'pdtg' => (float) ($ov['OV_DTG'] ?? 0),
                'pdpp' => (float) ($ov['OV_DTP'] ?? 0),
                'lnas' => is_array($ov['OV_LNA'] ?? null) ? $ov['OV_LNA'] : [],
            ];
        }

        // Detectamos los años con ventas para que si el cliente tiene histórico en años anteriores
        // (ej. 2022/2023) se muestren automáticamente los dos últimos ejercicios con movimiento
        $aniosDetectados = [];
        foreach ($docsVenta as $doc) {
            $partesFec = explode('/', $doc['fec']);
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

        $mesesVacio = array_fill(1, 12, ['uds' => 0.0, 'imp' => 0.0, 'ben' => 0.0]);
        $mesesActual = $mesesVacio;
        $mesesAnterior = $mesesVacio;
        $porArticuloMeses = [];

        $resumenArt = [];
        $codigosSinDeno = [];
        $totalVentaGlobal = 0.0;
        $totalUdsGlobal = 0.0;

        foreach ($docsVenta as $doc) {
            $fec  = $doc['fec'];
            $pdtg = $doc['pdtg'];
            $pdpp = $doc['pdpp'];
            $lnas = $doc['lnas'];

            $partesFec = explode('/', $fec);
            $mes  = count($partesFec) === 3 ? (int) $partesFec[1] : 0;
            $anio = count($partesFec) === 3 ? (int) $partesFec[2] : 0;

            foreach ($lnas as $lin) {
                if (!is_array($lin)) continue;
                $cdar = trim((string) ($lin[0] ?? ''));
                $uds  = (float) ($lin[1] ?? 0);
                $pvp  = (float) ($lin[2] ?? 0);
                $dto  = (float) ($lin[3] ?? 0);
                $pcos = (float) ($lin[4] ?? 0);
                // En AV_LNA y OV_LNA: col 6 es Descr Comodin y col 5 es Descrip Extendida (col 7 es Nº Orden/Serie)
                $descComodin = trim((string) ($lin[6] ?? ''));
                $descExt     = trim((string) ($lin[5] ?? ''));
                $desc = $descComodin !== '' ? $descComodin : ((strpos($descExt, '|') === 0) ? '' : $descExt);

                $impo = $uds * $pvp;
                $impo = $impo - ($impo * $dto / 100.0);
                $impo = $impo - ($impo * $pdtg / 100.0);
                $impo = $impo - ($impo * $pdpp / 100.0);
                $impo = round($impo, 2);
                $coste = round($uds * $pcos, 2);
                $ben   = round($impo - $coste, 2);

                if ($mes >= 1 && $mes <= 12) {
                    if ($anio === $anioActual) {
                        $mesesActual[$mes]['uds'] = round($mesesActual[$mes]['uds'] + $uds, 2);
                        $mesesActual[$mes]['imp'] = round($mesesActual[$mes]['imp'] + $impo, 2);
                        $mesesActual[$mes]['ben'] = round($mesesActual[$mes]['ben'] + $ben, 2);
                    } elseif ($anio === $anioAnterior) {
                        $mesesAnterior[$mes]['uds'] = round($mesesAnterior[$mes]['uds'] + $uds, 2);
                        $mesesAnterior[$mes]['imp'] = round($mesesAnterior[$mes]['imp'] + $impo, 2);
                        $mesesAnterior[$mes]['ben'] = round($mesesAnterior[$mes]['ben'] + $ben, 2);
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
                    $totalVentaGlobal = round($totalVentaGlobal + $impo, 2);
                    $totalUdsGlobal   = round($totalUdsGlobal + $uds, 2);

                    if ($mes >= 1 && $mes <= 12) {
                        if ($anio === $anioActual) {
                            $porArticuloMeses[$cdar]['actual'][$mes]['uds'] = round($porArticuloMeses[$cdar]['actual'][$mes]['uds'] + $uds, 2);
                            $porArticuloMeses[$cdar]['actual'][$mes]['imp'] = round($porArticuloMeses[$cdar]['actual'][$mes]['imp'] + $impo, 2);
                            $porArticuloMeses[$cdar]['actual'][$mes]['ben'] = round($porArticuloMeses[$cdar]['actual'][$mes]['ben'] + $ben, 2);
                        } elseif ($anio === $anioAnterior) {
                            $porArticuloMeses[$cdar]['anterior'][$mes]['uds'] = round($porArticuloMeses[$cdar]['anterior'][$mes]['uds'] + $uds, 2);
                            $porArticuloMeses[$cdar]['anterior'][$mes]['imp'] = round($porArticuloMeses[$cdar]['anterior'][$mes]['imp'] + $impo, 2);
                            $porArticuloMeses[$cdar]['anterior'][$mes]['ben'] = round($porArticuloMeses[$cdar]['anterior'][$mes]['ben'] + $ben, 2);
                        }
                    }
                }
            }
        }

        // Solo si algún artículo carecía de descripción en el albarán, consultamos hasta un máximo de 10 códigos
        // para no bloquear nunca el socket de gsBase ni superar el tiempo de ejecución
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
            $ra['pct'] = $totalVentaGlobal != 0 ? round(($ra['total'] / $totalVentaGlobal) * 100.0, 2) : 0.0;
        }
        unset($ra);

        $porArticuloFormateado = [];
        foreach ($porArticuloMeses as $cdarKey => $mData) {
            $porArticuloFormateado[$cdarKey] = [
                'actual'   => array_values($mData['actual']),
                'anterior' => array_values($mData['anterior']),
            ];
        }

        // Insertamos en primera posición la fila Total igual que clientes_server.py L646: res.insert(0,['','Total',ttu,0,ttt])
        $listaArticulos = array_values($resumenArt);
        if (!empty($listaArticulos)) {
            array_unshift($listaArticulos, [
                'codigo' => '',
                'deno'   => 'Total',
                'uds'    => $totalUdsGlobal,
                'pct'    => 100.0,
                'total'  => $totalVentaGlobal,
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
    // PESTAÑA 3 (PN13) Y PESTAÑA 8 (P5): OBRAS (LS8), ASISTENCIAS (L10) Y MÁQUINAS (L11)
    // =========================================================================

    public function obtenerObrasYAsistencias(Request $request, $id) {
        $conexGsbase = new ConexGsbase();

        // 1. Obras (obras donde OB_CCL == $id)
        $qObr = json_encode([
            'tabla'     => 'obras',
            'campos'    => '0 OB_DENO OB_FEC OB_FECF OB_FFG OB_EST OB_NETO OB_IMPU OB_TTT OB_IMPC',
            'preguntas' => [['OB_CCL', '=', $id]],
            'orden'     => []
        ]);
        $resObr = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qObr, TRUE), true);
        if (is_array($resObr) && isset($resObr['id'])) $resObr = [$resObr];
        $obras = [];
        if (is_array($resObr)) {
            foreach ($resObr as $ob) {
                if (!is_array($ob)) continue;
                $obras[] = [
                    'id'          => $ob['id'] ?? '',
                    'deno'        => $ob['OB_DENO'] ?? '',
                    'f_ini'       => $ob['OB_FEC'] ?? '',
                    'f_fin'       => $ob['OB_FECF'] ?? '',
                    'f_garantia'  => $ob['OB_FFG'] ?? '',
                    'estado'      => $ob['OB_EST'] ?? '',
                    'neto'        => (float) ($ob['OB_NETO'] ?? 0),
                    'iva'         => (float) ($ob['OB_IMPU'] ?? 0),
                    'total'       => (float) ($ob['OB_TTT'] ?? 0),
                    'certificado' => (float) ($ob['OB_IMPC'] ?? 0),
                ];
            }
        }

        // 2. Máquinas Externas (maquinas donde MQ_CCL == $id -> L11 en PN13)
        $qMaq = json_encode([
            'tabla'     => 'maquinas',
            'campos'    => '0 MQ_DES MQ_MAR MQ_MAN MQ_ES',
            'preguntas' => [['MQ_CCL', '=', $id]],
            'orden'     => []
        ]);
        $resMaq = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qMaq, TRUE), true);
        if (is_array($resMaq) && isset($resMaq['id'])) $resMaq = [$resMaq];
        $maquinas = [];
        $estadosMaq = [
            0 => 'En cliente',
            1 => 'Averiada en cliente',
            2 => 'En SAT',
            3 => 'En SAT Fabricante',
            4 => 'En almacén',
            5 => 'Alquilada',
        ];
        if (is_array($resMaq)) {
            foreach ($resMaq as $mq) {
                if (!is_array($mq)) continue;
                $estIdx = (int) ($mq['MQ_ES'] ?? 0);
                $maquinas[] = [
                    'id'     => $mq['id'] ?? '',
                    'modelo' => $mq['MQ_DES'] ?? '',
                    'marca'  => $mq['MQ_MAR'] ?? '',
                    'mant'   => ((int) ($mq['MQ_MAN'] ?? 0) === 1) ? 'SI' : 'NO',
                    'estado' => $estadosMaq[$estIdx] ?? 'En cliente',
                ];
            }
        }

        return response()->json([
            'obras'    => $obras,
            'maquinas' => $maquinas,
        ]);
    }

    // =========================================================================
    // PESTAÑA 9 (PN18 / P19): CRM — VISITAS Y ACCIONES COMERCIALES (GR_VISITAS)
    // =========================================================================

    public function obtenerVisitasCrm(Request $request, $id) {
        $conexGsbase = new ConexGsbase();
        $filtroEst  = trim((string) $request->input('estado', ''));
        $filtroTipo = trim((string) $request->input('tipo_acc', ''));

        $preg = [['VI_CCL', '=', $id], ['VI_TIPC', '=', 'C']];
        if ($filtroEst !== '') {
            $preg[] = ['VI_EST', '=', $filtroEst];
        }

        $qVi = json_encode([
            'tabla'     => 'visitas',
            'campos'    => '0 VI_FEC VI_HORA VI_TPAC VI_TAREA VI_PCON VI_INT VI_EST',
            'preguntas' => $preg,
            'orden'     => []
        ]);
        $resVi = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qVi, TRUE), true);
        if (is_array($resVi) && isset($resVi['id'])) $resVi = [$resVi];
        if (!is_array($resVi)) $resVi = [];

        $accCache = [];
        $visitas = [];
        foreach ($resVi as $vi) {
            if (!is_array($vi)) continue;
            $tacc = (string) ($vi['VI_TPAC'] ?? '');
            if ($tacc !== '' && !isset($accCache[$tacc])) {
                $qAx = json_encode(['tabla' => 'fcli_acs', 'campos' => '0 AX_DENO AX_TIPO', 'preguntas' => [['0', '=', $tacc]]]);
                $rAx = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAx, TRUE), true);
                $regAx = isset($rAx['id']) ? $rAx : ($rAx[0] ?? null);
                $accCache[$tacc] = [
                    'deno' => is_array($regAx) ? ($regAx['AX_DENO'] ?? '') : '',
                    'tipo' => is_array($regAx) ? ($regAx['AX_TIPO'] ?? '') : '',
                ];
            }
            $infoAx = $accCache[$tacc] ?? ['deno' => '', 'tipo' => ''];
            if ($filtroTipo !== '' && $infoAx['tipo'] !== $filtroTipo) {
                continue;
            }
            $tarea = $vi['VI_TAREA'] ?? '';
            if (is_array($tarea)) {
                $tarea = implode(' ', array_map(function ($x) { return is_array($x) ? implode(' ', $x) : (string) $x; }, $tarea));
            }
            $visitas[] = [
                'id'       => $vi['id'] ?? '',
                'fecha'    => $vi['VI_FEC'] ?? '',
                'hora'     => $vi['VI_HORA'] ?? '',
                'tp'       => $tacc,
                'deno_acc' => $infoAx['deno'],
                'detalle'  => (string) $tarea,
                'contacto' => $vi['VI_PCON'] ?? '',
                'interes'  => $vi['VI_INT'] ?? 0,
                'estado'   => $vi['VI_EST'] ?? '',
            ];
        }

        return response()->json(['visitas' => $visitas]);
    }

    // =========================================================================
    // BOTÓN BTR (DL0): CÁLCULO CRÉDITO / RIESGO DEL CLIENTE (a_calcu_riesgo)
    // =========================================================================

    public function calcularRiesgoCliente(Request $request) {
        $id       = trim((string) $request->input('id', ''));
        $incAlb   = (int) $request->input('inc_albaranes', 1) === 1;
        $incFras  = (int) $request->input('inc_facturas', 1) === 1;
        $incCart  = (int) $request->input('inc_cartera', 1) === 1;
        $incAnti  = (int) $request->input('inc_anticipos', 1) === 1;

        if ($id === '') {
            return response()->json(['ok' => false, 'msg' => 'Seleccione primero un cliente.'], 400);
        }

        $conexGsbase = new ConexGsbase();
        $riesgo = 0.0;

        // 1. Albaranes pendientes de facturar (AV_FRA == '')
        if ($incAlb) {
            $qAv = json_encode([
                'tabla'     => 'alb-venta',
                'campos'    => '0 AV_TTT AV_FRA',
                'preguntas' => [['AV_CCL', '=', $id]],
                'orden'     => []
            ]);
            $resAv = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAv, TRUE), true);
            if (is_array($resAv) && isset($resAv['id'])) $resAv = [$resAv];
            if (is_array($resAv)) {
                foreach ($resAv as $av) {
                    if (!is_array($av)) continue;
                    if (trim((string) ($av['AV_FRA'] ?? '')) === '') {
                        $riesgo += (float) ($av['AV_TTT'] ?? 0);
                    }
                }
            }
        }

        // 2. Facturas pendientes de cobro (FE_PTE <> 0)
        if ($incFras) {
            $qFe = json_encode([
                'tabla'     => 'facturas-e',
                'campos'    => '0 FE_PTE',
                'preguntas' => [['FE_CCL', '=', $id]],
                'orden'     => []
            ]);
            $resFe = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qFe, TRUE), true);
            if (is_array($resFe) && isset($resFe['id'])) $resFe = [$resFe];
            if (is_array($resFe)) {
                foreach ($resFe as $fe) {
                    if (!is_array($fe)) continue;
                    $riesgo += (float) ($fe['FE_PTE'] ?? 0);
                }
            }
        }

        // 3. Cobros en cartera / anticipos (cobros donde CB_CCL == $id)
        if ($incCart || $incAnti) {
            $qCb = json_encode([
                'tabla'     => 'cobros',
                'campos'    => '0 CB_IMPO CB_FRAS',
                'preguntas' => [['CB_CCL', '=', $id]],
                'orden'     => []
            ]);
            $resCb = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qCb, TRUE), true);
            if (is_array($resCb) && isset($resCb['id'])) $resCb = [$resCb];
            if (is_array($resCb)) {
                foreach ($resCb as $cb) {
                    if (!is_array($cb)) continue;
                    $impo = (float) ($cb['CB_IMPO'] ?? 0);
                    $fras = $cb['CB_FRAS'] ?? [];
                    $cancelado = 0.0;
                    if (is_array($fras)) {
                        foreach ($fras as $fRow) {
                            if (is_array($fRow)) {
                                $cancelado += (float) ($fRow[1] ?? ($fRow[3] ?? 0));
                            }
                        }
                    }
                    $anticipo = $impo - $cancelado;
                    if ($incAnti && $anticipo > 0) {
                        $riesgo -= $anticipo;
                    }
                }
            }
        }

        $riesgo = round($riesgo, 2);

        // Actualizamos CL_CRA en la ficha del cliente
        $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode([
            'tabla'  => 'clientes',
            'ID'     => $id,
            'CL_CRA' => $riesgo,
        ]), TRUE);

        return response()->json([
            'ok'     => true,
            'CL_CRA' => $riesgo,
        ]);
    }

    // =========================================================================
    // BOTÓN BTD: DUPLICAR CLIENTE (a_DUPLICA)
    // =========================================================================

    public function duplicarCliente(Request $request, $id) {
        if ("$id" === "") {
            return response()->json(['ok' => false, 'msg' => 'Seleccione un cliente para duplicar.'], 400);
        }

        $conexGsbase = new ConexGsbase();
        $qCli = json_encode(['tabla' => 'clientes', 'campos' => '*', 'preguntas' => [['0', '=', $id]]]);
        $actual = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qCli, TRUE), true);
        if (!is_array($actual) || empty($actual)) {
            return response()->json(['ok' => false, 'msg' => 'No se encontró el cliente original.'], 404);
        }
        if (isset($actual[0]) && is_array($actual[0])) {
            $actual = $actual[0];
        }

        // Según Dcts/clientes.json (al_duplicar: "CL_CRA CL_FUV CL_FCR CL_TIE CL_CCL" se limpian al duplicar)
        $nuevo = [
            'tabla'    => 'clientes',
            'CL_DENO'  => ($actual['CL_DENO'] ?? '') . ' (COPIA)',
            'CL_NOM'   => $actual['CL_NOM'] ?? '',
            'CL_DOM'   => $actual['CL_DOM'] ?? '',
            'CL_CDP'   => $actual['CL_CDP'] ?? '',
            'CL_POB'   => $actual['CL_POB'] ?? '',
            'CL_PROV'  => $actual['CL_PROV'] ?? '',
            'CL_CDPA'  => $actual['CL_CDPA'] ?? '',
            'CL_PAIS'  => $actual['CL_PAIS'] ?? '',
            'CL_TEL'   => $actual['CL_TEL'] ?? '',
            'CL_FAX'   => $actual['CL_FAX'] ?? '',
            'CL_CIF'   => '',
            'CL_EMA'   => $actual['CL_EMA'] ?? '',
            'CL_WEB'   => $actual['CL_WEB'] ?? '',
            'CL_TIPO'  => $actual['CL_TIPO'] ?? '',
            'CL_ACT'   => $actual['CL_ACT'] ?? '',
            'CL_ORI'   => $actual['CL_ORI'] ?? '',
            'CL_TPOR'  => $actual['CL_TPOR'] ?? 'N',
            'CL_VEN'   => $actual['CL_VEN'] ?? '',
            'CL_FPAG'  => $actual['CL_FPAG'] ?? '',
            'CL_TARI'  => $actual['CL_TARI'] ?? '',
            'CL_TPIVA' => $actual['CL_TPIVA'] ?? 0,
            'CL_DTO'   => $actual['CL_DTO'] ?? 0,
            'CL_DTPP'  => $actual['CL_DTPP'] ?? 0,
            'CL_LMC'   => $actual['CL_LMC'] ?? 0,
            'CL_CRA'   => 0,
            'CL_FCR'   => date('d/m/Y'),
        ];

        $resInsert = json_decode($conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($nuevo), TRUE), true);
        if (is_array($resInsert) && isset($resInsert['id'])) {
            return response()->json(['ok' => true, 'registro' => $resInsert]);
        }
        return response()->json(['ok' => false, 'msg' => 'Error al duplicar el cliente en gsBase.'], 500);
    }

    // =========================================================================
    // BOTÓN BTL: LISTADOS DE CLIENTES (cl_lis1..cl_lis5 de gsImp)
    // =========================================================================

    public function generarListadoClientes(Request $request) {
        $tipoListado = $request->input('tipo_listado', 'cl_lis3');
        $fDesdeCod   = trim((string) $request->input('desde_cod', ''));
        $fHastaCod   = trim((string) $request->input('hasta_cod', ''));
        $fDeno       = trim((string) $request->input('deno', ''));
        $fPob        = trim((string) $request->input('pob', ''));
        $fProv       = trim((string) $request->input('prov', ''));
        $fVen        = trim((string) $request->input('ven', ''));
        $fTipo       = trim((string) $request->input('tipo', ''));

        $preguntas = [];
        if ($fDesdeCod !== '') $preguntas[] = ['0', '>=', $fDesdeCod];
        if ($fHastaCod !== '') $preguntas[] = ['0', '<=', $fHastaCod];
        if ($fVen !== '')      $preguntas[] = ['CL_VEN', '=', $fVen];
        if ($fTipo !== '')     $preguntas[] = ['CL_TIPO', '=', $fTipo];

        $conexGsbase = new ConexGsbase();
        $qCli = json_encode([
            'tabla'     => 'clientes',
            'campos'    => '0 CL_DENO CL_NOM CL_DOM CL_CDP CL_POB CL_PROV CL_TEL CL_CIF CL_EMA CL_TIPO CL_VEN CL_LMC CL_CRA',
            'preguntas' => $preguntas,
            'orden'     => []
        ]);
        $resCli = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qCli, TRUE), true);
        if (is_array($resCli) && isset($resCli['id'])) $resCli = [$resCli];
        if (!is_array($resCli)) $resCli = [];

        // Filtrado adicional en memoria
        $filtrados = [];
        foreach ($resCli as $c) {
            if (!is_array($c)) continue;
            if ($fDeno !== '' && stripos((string) ($c['CL_DENO'] ?? ''), $fDeno) === false) continue;
            if ($fPob !== '' && stripos((string) ($c['CL_POB'] ?? ''), $fPob) === false) continue;
            if ($fProv !== '' && stripos((string) ($c['CL_PROV'] ?? ''), $fProv) === false) continue;
            $filtrados[] = $c;
        }

        if ($tipoListado === 'cl_lis2') {
            usort($filtrados, function ($a, $b) {
                return strcasecmp((string) ($a['CL_DENO'] ?? ''), (string) ($b['CL_DENO'] ?? ''));
            });
        } elseif ($tipoListado === 'cl_lis1') {
            usort($filtrados, function ($a, $b) {
                return strcasecmp((string) ($a['CL_POB'] ?? ''), (string) ($b['CL_POB'] ?? ''));
            });
        }

        $filas = [];
        if ($tipoListado === 'cl_lis5') {
            // cl_lis5: Listado de Riesgos de Clientes (a_lista_riesgo)
            foreach ($filtrados as $c) {
                $lmc = (float) ($c['CL_LMC'] ?? 0);
                $cra = (float) ($c['CL_CRA'] ?? 0);
                $dif = round($lmc - $cra, 2);
                $filas[] = [
                    $c['id'] ?? '',
                    $c['CL_DENO'] ?? '',
                    $c['CL_TEL'] ?? '',
                    number_format($lmc, 2, '.', ''),
                    number_format($cra, 2, '.', ''),
                    number_format($dif, 2, '.', ''),
                ];
            }
            return response()->json([
                'ok'        => true,
                'titulo'    => 'Listado de Riesgos de Clientes (cl_lis5)',
                'cabeceras' => ['Código', 'Denominación Cliente', 'Teléfono', 'Límite Crédito', 'Crédito Actual', 'Disponible (Límite - Actual)'],
                'filas'     => $filas,
            ]);
        }

        foreach ($filtrados as $c) {
            $filas[] = [
                $c['id'] ?? '',
                $c['CL_DENO'] ?? '',
                $c['CL_CIF'] ?? '',
                $c['CL_DOM'] ?? '',
                $c['CL_CDP'] ?? '',
                $c['CL_POB'] ?? '',
                $c['CL_PROV'] ?? '',
                $c['CL_TEL'] ?? '',
                $c['CL_EMA'] ?? '',
                $c['CL_TIPO'] ?? '',
            ];
        }

        $titulos = [
            'cl_lis1' => 'Listado Clientes por Población (cl_lis1)',
            'cl_lis2' => 'Listado Clientes Alfabético (cl_lis2)',
            'cl_lis3' => 'Listado Clientes por Código (cl_lis3)',
            'cl_lis4' => 'Listado Clientes por Tipo (cl_lis4)',
        ];

        return response()->json([
            'ok'        => true,
            'titulo'    => $titulos[$tipoListado] ?? 'Listado de Clientes',
            'cabeceras' => ['Código', 'Denominación', 'CIF/DNI', 'Domicilio', 'C.P.', 'Población', 'Provincia', 'Teléfono', 'E-mail', 'Tipo'],
            'filas'     => $filas,
        ]);
    }

    // =========================================================================
    // BOTÓN BTEXCEL: IMPORTACIÓN DE CLIENTES DESDE PLANTILLA XLSX (ws-import-xlsx)
    // =========================================================================

    public function descargarPlantillaXlsx() {
        $path = base_path() . '/storage/app/plantillas/Plantilla_Importacion_Clientes.xlsx';
        if (!file_exists($path)) {
            abort(404, 'Plantilla no encontrada.');
        }
        return response()->download($path, 'Plantilla_Importacion_Clientes.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        ]);
    }

    private function parsearArchivoXlsx($rutaArchivo, $numCols = 20) {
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
                foreach ($domSs->getElementsByTagName('t') as $node) {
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

            foreach ($domSheet->getElementsByTagName('row') as $numRow => $row) {
                if ($numRow < 2) continue; // Saltamos las 2 primeras filas de cabecera como en ws-import-xlsx_client.py
                $filaActual = array_fill(0, $numCols, '');
                foreach ($row->getElementsByTagName('c') as $cell) {
                    $cellRef = $cell->getAttribute('r');
                    $colLetters = preg_replace('/[^A-Z]/', '', strtoupper($cellRef));
                    $idxCol = 0;
                    for ($c = 0; $c < strlen($colLetters); $c++) {
                        $idxCol = $idxCol * 26 + (ord($colLetters[$c]) - 64);
                    }
                    $idxCol -= 1;

                    if ($idxCol >= 0 && $idxCol < $numCols) {
                        $tipo = $cell->getAttribute('t');
                        $vNodes = $cell->getElementsByTagName('v');
                        if ($vNodes->length > 0) {
                            $val = $vNodes->item(0)->textContent;
                            $filaActual[$idxCol] = ($tipo === 's') ? ($strings[(int) $val] ?? '') : $val;
                        } else {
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
            $filas = $this->parsearArchivoXlsx($request->file('archivo_xlsx')->getRealPath(), 20);
            return response()->json([
                'ok'    => true,
                'total' => count($filas),
                'filas' => $filas,
            ]);
        }

        $filasJson = $request->input('filas_json', '');
        if ($filasJson !== '') {
            $filas = json_decode($filasJson, true) ?: [];
        } elseif ($request->hasFile('archivo_xlsx')) {
            $filas = $this->parsearArchivoXlsx($request->file('archivo_xlsx')->getRealPath(), 20);
        }

        if (empty($filas)) {
            return response()->json(['ok' => false, 'msg' => 'No hay filas válidas para importar.'], 400);
        }

        // Columnas según ws-import-xlsx_client.py L226:
        // ['0','CL_DENO','CL_NOM','CL_DOM','CL_CDP','CL_POB','CL_PROV','CL_PAIS','CL_TEL','CL_CIF','CL_EMA','CL_OBS','CL_TPIVA','CL_FPAG','CL_DTO','CL_ACT','CL_ORI','CL_TIPO','CL_CCL','CL_VEN']
        $conexGsbase = new ConexGsbase();
        $importados = 0;
        $errores = [];

        foreach ($filas as $idx => $lna) {
            if (!is_array($lna)) continue;
            $codRaw = trim((string) ($lna[0] ?? ''));
            $deno   = trim((string) ($lna[1] ?? ''));
            if ($codRaw === '' && $deno === '') continue;

            $cod = $codRaw !== '' ? str_pad($codRaw, 5, '0', STR_PAD_LEFT) : '';
            $obsRaw = (string) ($lna[11] ?? '');
            $obs = [];
            if (trim($obsRaw) !== '') {
                foreach (preg_split("/\r\n|\n|\r/", $obsRaw) as $lnObs) {
                    $obs[] = ['c0' => $lnObs];
                }
            }

            $cif = trim((string) ($lna[9] ?? ''));
            $payload = [
                'tabla'    => 'clientes',
                'CL_DENO'  => $deno,
                'CL_NOM'   => trim((string) ($lna[2] ?? '')),
                'CL_DOM'   => trim((string) ($lna[3] ?? '')),
                'CL_CDP'   => trim((string) ($lna[4] ?? '')),
                'CL_POB'   => trim((string) ($lna[5] ?? '')),
                'CL_PROV'  => trim((string) ($lna[6] ?? '')),
                'CL_PAIS'  => trim((string) ($lna[7] ?? '')),
                'CL_TEL'   => trim((string) ($lna[8] ?? '')),
                'CL_CIF'   => $cif,
                'CL_VFCID' => $cif,
                'CL_EMA'   => trim((string) ($lna[10] ?? '')),
                'CL_OBS'   => $obs,
                'CL_TPIVA' => (int) ($lna[12] ?? 0),
                'CL_FPAG'  => trim((string) ($lna[13] ?? '')),
                'CL_DTO'   => round((float) ($lna[14] ?? 0), 2),
                'CL_ACT'   => trim((string) ($lna[15] ?? '')),
                'CL_ORI'   => trim((string) ($lna[16] ?? '')),
                'CL_TIPO'  => trim((string) ($lna[17] ?? '')),
                'CL_CCL'   => trim((string) ($lna[18] ?? '')),
                'CL_VEN'   => trim((string) ($lna[19] ?? '')),
            ];

            $accionWs = 'a_insert';
            if ($cod !== '') {
                $payload['ID'] = $cod;
                $qCheck = json_encode(['tabla' => 'clientes', 'campos' => '0', 'preguntas' => [['0', '=', $cod]]]);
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
            'errores'    => $errores,
        ]);
    }

}
