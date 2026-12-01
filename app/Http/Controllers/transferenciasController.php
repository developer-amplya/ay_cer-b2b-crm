<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\transferenciasRequest;
use App\Auth\ConexGsbase;

class transferenciasController extends Controller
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
     * Convierte fecha dd/mm/yyyy a yyyy-mm-dd para comparaciones seguras en PHP.
     */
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
     * Normaliza XT_PAG (3 subcolumnas: c0=NºPago, c1=Documento, c2=Importe Remesado) y calcula XT_TTT.
     */
    private function parsearPagosRemesa($raw)
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
        } elseif (is_array($raw)) {
            $decoded = $raw;
        } else {
            $decoded = [];
        }

        if (!is_array($decoded)) {
            return [[], 0.0];
        }

        $limpios = [];
        $vistos = [];
        $total = 0.0;

        foreach ($decoded as $fila) {
            if (!is_array($fila)) {
                continue;
            }
            $npg = '';
            $doc = '';
            $impo = 0.0;

            if (isset($fila['c0'])) {
                $npg  = trim((string) $fila['c0']);
                $doc  = trim((string) ($fila['c1'] ?? ''));
                $impo = isset($fila['c2']) ? (float) $fila['c2'] : 0.0;
            } elseif (isset($fila['pago'])) {
                $npg  = trim((string) $fila['pago']);
                $doc  = trim((string) ($fila['documento'] ?? ''));
                $impo = isset($fila['importe']) ? (float) $fila['importe'] : 0.0;
            } elseif (isset($fila[0])) {
                $npg = trim((string) $fila[0]);
                if (count($fila) >= 4) {
                    // [npg, PG_CPR, doc, impo] devuelto por ws-web set_clave_ajena
                    $doc  = trim((string) $fila[2]);
                    $impo = (float) $fila[3];
                } elseif (count($fila) === 3) {
                    $doc  = trim((string) $fila[1]);
                    $impo = (float) $fila[2];
                } else {
                    $impo = isset($fila[1]) ? (float) $fila[1] : 0.0;
                }
            }

            if ($npg === '' || isset($vistos[$npg])) {
                continue;
            }
            $vistos[$npg] = true;
            $impo = round($impo, 2);
            $total += $impo;
            $limpios[] = ['c0' => $npg, 'c1' => substr($doc, 0, 14), 'c2' => $impo];
        }

        return [$limpios, round($total, 2)];
    }

    /**
     * Formatea la respuesta de gsBase para flashear con withInput().
     */
    private function formatearRespuestaTransferencia($res, Request $request = null)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }

        if ($request !== null) {
            foreach (['BA_DENO', 'BA_IBAN', 'BA_CUEN'] as $campo) {
                if ((!isset($res[$campo]) || trim((string) $res[$campo]) === '') && trim((string) $request->input($campo, '')) !== '') {
                    $res[$campo] = trim((string) $request->input($campo, ''));
                }
            }
        }

        return $res;
    }

    /**
     * Muestra la vista Remesas Pagos.
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/transferencias');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.transferencias', compact('valor_inicial'));
    }

    /**
     * Inserta una nueva remesa de pagos en gsBase (a_graba_transferencias actualiza los pagos).
     */
    public function insertarTransferencias(transferenciasRequest $request)
    {
        list($xtPag, $totalCalc) = $this->parsearPagosRemesa($request->input('XT_PAG', '[]'));

        $datos = [
            'tabla'   => 'transferencias',
            'XT_BCO'  => $this->normalizarCodigo($request->input('XT_BCO', ''), 2),
            'XT_FEC'  => trim((string) $request->input('XT_FEC', '')),
            'XT_TIPO' => trim((string) $request->input('XT_TIPO', 'X')),
            'XT_REF'  => trim((string) $request->input('XT_REF', '')),
            'XT_PAG'  => $xtPag,
            'XT_TTT'  => $totalCalc,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Remesa de pagos nº ' . $res['id'] . ' guardada satisfactoriamente.');
            $formatted = $this->formatearRespuestaTransferencia($res, $request);
            return redirect(session()->get('ruta_origen', '/transferencias'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al guardar la remesa de pagos. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/transferencias'))->withInput();
    }

    /**
     * Actualiza una remesa de pagos existente en gsBase.
     */
    public function actualizarTransferencias(transferenciasRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el Nº de Remesa. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/transferencias'));
        }

        list($xtPag, $totalCalc) = $this->parsearPagosRemesa($request->input('XT_PAG', '[]'));

        $datos = [
            'tabla'   => 'transferencias',
            'ID'      => $id,
            'XT_BCO'  => $this->normalizarCodigo($request->input('XT_BCO', ''), 2),
            'XT_FEC'  => trim((string) $request->input('XT_FEC', '')),
            'XT_TIPO' => trim((string) $request->input('XT_TIPO', 'X')),
            'XT_REF'  => trim((string) $request->input('XT_REF', '')),
            'XT_PAG'  => $xtPag,
            'XT_TTT'  => $totalCalc,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Remesa de pagos nº ' . $res['id'] . ' actualizada satisfactoriamente.');
            $formatted = $this->formatearRespuestaTransferencia($res, $request);
            return redirect(session()->get('ruta_origen', '/transferencias'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al actualizar la remesa de pagos. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/transferencias'))->withInput();
    }

    /**
     * Elimina una remesa de pagos (a_graba_transferencias devuelve los pagos a estado N).
     */
    public function borrarTransferencias(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el Nº de Remesa. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/transferencias'));
        }

        $datos = json_encode(['tabla' => 'transferencias', 'ID' => $id]);
        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, true);

        if (trim((string) $res) === 'ok') {
            $request->session()->flash('message', 'Remesa de pagos nº ' . $id . ' eliminada satisfactoriamente. Los pagos incluidos vuelven a estado "No pagado".');
            $request->session()->put('accion', 'insertar');
        } else {
            $request->session()->flash('error', 'Hubo un problema al eliminar la remesa de pagos. Inténtelo otra vez.');
            $request->session()->put('accion', 'actualizar');
        }

        return redirect(session()->get('ruta_origen', '/transferencias'));
    }

    /**
     * Exporta la remesa a fichero SEPA-XML mediante ws-web (a_sepa_xml).
     */
    public function exportarSEPAXML($id, $fecha_env, $fecha_car)
    {
        $msg = 'Llamada Ajax para exportar XML';
        $datos = json_encode([
            'tabla'   => 'transferencias',
            'id'      => $id,
            'XT_FENV' => $fecha_env,
            'XT_FCAR' => $fecha_car,
        ]);

        $conexGsbase = new ConexGsbase();
        $registroRaw = $conexGsbase->request_gsBase('ws-web', 'a_sepa_xml', $datos, true);
        $registro = json_decode($registroRaw);

        return response()->json([
            'msg'      => $msg,
            'registro' => $registro,
        ], 200);
    }

    /**
     * Busca pagos pendientes elegibles para generar la remesa (equivale a a_genera en transferencias_client.py).
     */
    public function pagosPendientes(Request $request)
    {
        $tipo = trim((string) $request->input('XT_TIPO', ''));
        $fecha = trim((string) $request->input('XT_FEC', ''));

        if ($tipo === '' || $fecha === '') {
            return response()->json(['ok' => false, 'error' => 'Debe indicar la fecha y el tipo de documento de la remesa.'], 422);
        }

        $fechaIso = $this->fechaAIso($fecha);
        if ($fechaIso === '') {
            return response()->json(['ok' => false, 'error' => 'La fecha de remesa no tiene formato válido (dd/mm/aaaa).'], 422);
        }

        $conex = new ConexGsbase();
        $rows = $this->selectGsBase(
            $conex,
            'pagos',
            'PG_CPR PG_NMPR PG_DTO PG_FEC PG_VTO PG_TIPO PG_EST PG_NRM PG_IMPO',
            [
                ['PG_TIPO', '=', $tipo],
                ['PG_EST', '=', 'N'],
            ]
        );

        $elegibles = [];
        foreach ($rows as $r) {
            $nrm = trim((string) ($r['PG_NRM'] ?? ''));
            if ($nrm !== '') {
                continue;
            }
            $fecIso = $this->fechaAIso($r['PG_FEC'] ?? '');
            if ($fecIso !== '' && $fecIso > $fechaIso) {
                continue;
            }
            $elegibles[] = [
                'id'      => trim((string) ($r['id'] ?? '')),
                'PG_CPR'  => trim((string) ($r['PG_CPR'] ?? '')),
                'PG_NMPR' => trim((string) ($r['PG_NMPR'] ?? '')),
                'PG_DTO'  => trim((string) ($r['PG_DTO'] ?? '')),
                'PG_FEC'  => trim((string) ($r['PG_FEC'] ?? '')),
                'PG_VTO'  => trim((string) ($r['PG_VTO'] ?? '')),
                'PG_IMPO' => round((float) ($r['PG_IMPO'] ?? 0), 2),
            ];
        }

        usort($elegibles, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        return response()->json([
            'ok'    => true,
            'pagos' => $elegibles,
        ]);
    }

    /**
     * Enriquece una remesa de pagos cargada con:
     * - Datos del banco (BA_DENO, BA_IBAN, BA_CUEN)
     * - Detalle real de cada pago en XT_PAG (PG_CPR, PG_NMPR, PG_DTO, PG_FEC, PG_VTO, PG_IMPO)
     */
    public function infoExtra(Request $request)
    {
        $conex = new ConexGsbase();

        $pagosIds = $request->input('pagos', []);
        if (is_string($pagosIds)) {
            $pagosIds = json_decode($pagosIds, true) ?: [];
        }
        $xtBco = $this->normalizarCodigo($request->input('XT_BCO', ''), 2);

        $res = [
            'ok'    => true,
            'banco' => null,
            'pagos' => [],
        ];

        if ($xtBco !== '') {
            $bcos = $this->selectGsBase($conex, 'bancos', 'BA_DENO BA_IBAN BA_CUEN', [['0', '=', $xtBco]]);
            if (count($bcos) > 0) {
                $b = $bcos[0];
                $res['banco'] = [
                    'XT_BCO'  => $xtBco,
                    'BA_DENO' => trim((string) ($b['BA_DENO'] ?? '')),
                    'BA_IBAN' => trim((string) ($b['BA_IBAN'] ?? '')),
                    'BA_CUEN' => trim((string) ($b['BA_CUEN'] ?? '')),
                ];
            }
        }

        if (is_array($pagosIds) && count($pagosIds) > 0) {
            $idsLimpios = array_values(array_unique(array_filter(array_map('trim', $pagosIds))));
            foreach ($idsLimpios as $npg) {
                $pgs = $this->selectGsBase($conex, 'pagos', 'PG_CPR PG_NMPR PG_DTO PG_FEC PG_VTO PG_TIPO PG_EST PG_IMPO', [['0', '=', $npg]]);
                if (count($pgs) > 0) {
                    $p = $pgs[0];
                    $res['pagos'][$npg] = [
                        'id'      => $npg,
                        'PG_CPR'  => trim((string) ($p['PG_CPR'] ?? '')),
                        'PG_NMPR' => trim((string) ($p['PG_NMPR'] ?? ($p['PR_DENO'] ?? ''))),
                        'PG_DTO'  => trim((string) ($p['PG_DTO'] ?? '')),
                        'PG_FEC'  => trim((string) ($p['PG_FEC'] ?? '')),
                        'PG_VTO'  => trim((string) ($p['PG_VTO'] ?? '')),
                        'PG_TIPO' => trim((string) ($p['PG_TIPO'] ?? '')),
                        'PG_EST'  => trim((string) ($p['PG_EST'] ?? '')),
                        'PG_IMPO' => round((float) ($p['PG_IMPO'] ?? 0), 2),
                    ];
                }
            }
        }

        return response()->json($res);
    }
}
