<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\remesasRequest;
use App\Auth\ConexGsbase;

class remesasController extends Controller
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
     * Normaliza las líneas de RM_COB recibidas del formulario y calcula RM_TTT.
     */
    private function parsearCobrosRemesa($raw)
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
            $ncb = '';
            $impo = 0.0;
            if (isset($fila['c0'])) {
                $ncb = trim((string) $fila['c0']);
                $impo = isset($fila['c1']) ? (float) $fila['c1'] : 0.0;
            } elseif (isset($fila['cobro'])) {
                $ncb = trim((string) $fila['cobro']);
                $impo = isset($fila['importe']) ? (float) $fila['importe'] : 0.0;
            } elseif (isset($fila[0])) {
                $ncb = trim((string) $fila[0]);
                $impo = count($fila) >= 3 ? (float) $fila[2] : (isset($fila[1]) ? (float) $fila[1] : 0.0);
            }

            if ($ncb === '' || isset($vistos[$ncb])) {
                continue;
            }
            $vistos[$ncb] = true;
            $impo = round($impo, 2);
            $total += $impo;
            $limpios[] = ['c0' => $ncb, 'c1' => $impo];
        }

        return [$limpios, round($total, 2)];
    }

    /**
     * Formatea la respuesta de gsBase para flashear con withInput().
     */
    private function formatearRespuestaRemesa($res, Request $request = null)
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
     * Muestra la vista Remesas Cobros.
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/remesas');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.remesas', compact('valor_inicial'));
    }

    /**
     * Inserta una nueva remesa en gsBase (a_graba_remesas actualiza los cobros a estado R).
     */
    public function insertarRemesas(remesasRequest $request)
    {
        list($rmCob, $totalCalc) = $this->parsearCobrosRemesa($request->input('RM_COB', '[]'));
        $rmGfinRaw = $request->input('RM_GFIN', '');
        $rmGfin = ($rmGfinRaw === '' || $rmGfinRaw === null) ? 0.0 : round((float) $rmGfinRaw, 2);

        $datos = [
            'tabla'   => 'remesas',
            'RM_BCO'  => $this->normalizarCodigo($request->input('RM_BCO', ''), 2),
            'RM_FEC'  => trim((string) $request->input('RM_FEC', '')),
            'RM_TIPO' => trim((string) $request->input('RM_TIPO', 'T')),
            'RM_COB'  => $rmCob,
            'RM_TTT'  => $totalCalc,
            'RM_GFIN' => $rmGfin,
            'RM_CON'  => trim((string) $request->input('RM_CON', '')),
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Remesa nº ' . $res['id'] . ' guardada satisfactoriamente.');
            $formatted = $this->formatearRespuestaRemesa($res, $request);
            return redirect(session()->get('ruta_origen', '/remesas'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al guardar la remesa. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/remesas'))->withInput();
    }

    /**
     * Actualiza una remesa existente en gsBase.
     */
    public function actualizarRemesas(remesasRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el Nº de Remesa. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/remesas'));
        }

        list($rmCob, $totalCalc) = $this->parsearCobrosRemesa($request->input('RM_COB', '[]'));
        $rmGfinRaw = $request->input('RM_GFIN', '');
        $rmGfin = ($rmGfinRaw === '' || $rmGfinRaw === null) ? 0.0 : round((float) $rmGfinRaw, 2);

        $datos = [
            'tabla'   => 'remesas',
            'ID'      => $id,
            'RM_BCO'  => $this->normalizarCodigo($request->input('RM_BCO', ''), 2),
            'RM_FEC'  => trim((string) $request->input('RM_FEC', '')),
            'RM_TIPO' => trim((string) $request->input('RM_TIPO', 'T')),
            'RM_COB'  => $rmCob,
            'RM_TTT'  => $totalCalc,
            'RM_GFIN' => $rmGfin,
            'RM_CON'  => trim((string) $request->input('RM_CON', '')),
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Remesa nº ' . $res['id'] . ' actualizada satisfactoriamente.');
            $formatted = $this->formatearRespuestaRemesa($res, $request);
            return redirect(session()->get('ruta_origen', '/remesas'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al actualizar la remesa. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/remesas'))->withInput();
    }

    /**
     * Elimina una remesa validando regla_borra (RM_CON = S bloquea el borrado).
     */
    public function borrarRemesas(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el Nº de Remesa. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/remesas'));
        }

        $conexGsbase = new ConexGsbase();

        // Validar regla_borra: RM_CON,=,S
        $regs = $this->selectGsBase($conexGsbase, 'remesas', 'RM_CON', [['0', '=', $id]]);
        if (count($regs) > 0) {
            $con = trim((string) ($regs[0]['RM_CON'] ?? ''));
            if ($con === 'S') {
                $request->session()->put('accion', 'actualizar');
                $request->session()->flash('error', 'No puede eliminar la remesa nº ' . $id . ' porque ya está contabilizada.');
                return redirect(session()->get('ruta_origen', '/remesas') . '?id=' . urlencode($id));
            }
        }

        $datos = json_encode(['tabla' => 'remesas', 'ID' => $id]);
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, true);

        if (trim((string) $res) === 'ok') {
            $request->session()->flash('message', 'Remesa nº ' . $id . ' eliminada satisfactoriamente. Los cobros incluidos vuelven a estado "En cartera".');
            $request->session()->put('accion', 'insertar');
        } else {
            $request->session()->flash('error', 'Hubo un problema al eliminar la remesa. Inténtelo otra vez.');
            $request->session()->put('accion', 'actualizar');
        }

        return redirect(session()->get('ruta_origen', '/remesas'));
    }

    /**
     * Busca cobros en cartera elegibles para generar la remesa (equivale a a_genera en remesas_client.py).
     */
    public function cobrosPendientes(Request $request)
    {
        $tipo = trim((string) $request->input('RM_TIPO', ''));
        $fecha = trim((string) $request->input('RM_FEC', ''));
        $dias = (int) $request->input('dias', 0);

        if ($tipo === '' || $fecha === '') {
            return response()->json(['ok' => false, 'error' => 'Debe indicar la fecha y el tipo de documento de la remesa.'], 422);
        }

        $fechaIso = $this->fechaAIso($fecha);
        if ($fechaIso === '') {
            return response()->json(['ok' => false, 'error' => 'La fecha de remesa no tiene formato válido (dd/mm/aaaa).'], 422);
        }

        $limiteTs = strtotime($fechaIso . ($dias !== 0 ? (' ' . ($dias > 0 ? '+' : '') . $dias . ' days') : ''));
        $limiteIso = date('Y-m-d', $limiteTs);

        $conex = new ConexGsbase();
        // Filtramos por CB_TIPO y CB_EST='S' (compatible con a_graba_remesas que exige CB_EST=='S')
        $rows = $this->selectGsBase(
            $conex,
            'cobros',
            'CB_CCL CB_NMCL CB_FEC CB_VTO CB_TIPO CB_EST CB_NRM CB_IMPO',
            [
                ['CB_TIPO', '=', $tipo],
                ['CB_EST', '=', 'S'],
            ]
        );

        $elegibles = [];
        foreach ($rows as $r) {
            $nrm = trim((string) ($r['CB_NRM'] ?? ''));
            if ($nrm !== '') {
                continue;
            }
            $vtoIso = $this->fechaAIso($r['CB_VTO'] ?? '');
            if ($vtoIso !== '' && $vtoIso > $limiteIso) {
                continue;
            }
            $elegibles[] = [
                'id'      => (string) ($r['id'] ?? ''),
                'CB_CCL'  => trim((string) ($r['CB_CCL'] ?? '')),
                'CB_NMCL' => trim((string) ($r['CB_NMCL'] ?? '')),
                'CB_FEC'  => trim((string) ($r['CB_FEC'] ?? '')),
                'CB_VTO'  => trim((string) ($r['CB_VTO'] ?? '')),
                'CB_IMPO' => round((float) ($r['CB_IMPO'] ?? 0), 2),
            ];
        }

        usort($elegibles, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        return response()->json([
            'ok'           => true,
            'fecha_limite' => date('d/m/Y', $limiteTs),
            'cobros'       => $elegibles,
        ]);
    }

    /**
     * Enriquece una remesa cargada con:
     * - Datos del banco (BA_DENO, BA_CUEN, BA_IBAN, BA_LDTO, BA_COND) para mostrar cuenta y calcular RM_GFIN (a_CALCULA)
     * - Detalle completo de cada cobro en RM_COB (CB_CCL, CB_NMCL, CB_FEC, CB_VTO, CB_IMPO)
     */
    public function infoExtra(Request $request)
    {
        $conex = new ConexGsbase();

        $cobrosIds = $request->input('cobros', []);
        if (is_string($cobrosIds)) {
            $cobrosIds = json_decode($cobrosIds, true) ?: [];
        }
        $rmBco = $this->normalizarCodigo($request->input('RM_BCO', ''), 2);

        $res = [
            'ok'     => true,
            'banco'  => null,
            'cobros' => [],
        ];

        // 1. Datos completos del banco (incluyendo BA_LDTO y BA_COND para cálculo financiero)
        if ($rmBco !== '') {
            $bcos = $this->selectGsBase($conex, 'bancos', 'BA_DENO BA_CUEN BA_IBAN BA_LDTO BA_COND', [['0', '=', $rmBco]]);
            if (count($bcos) > 0) {
                $b = $bcos[0];
                $res['banco'] = [
                    'RM_BCO'  => $rmBco,
                    'BA_DENO' => (string) ($b['BA_DENO'] ?? ''),
                    'BA_CUEN' => (string) ($b['BA_CUEN'] ?? ''),
                    'BA_IBAN' => (string) ($b['BA_IBAN'] ?? ''),
                    'BA_LDTO' => is_array($b['BA_LDTO'] ?? null) ? $b['BA_LDTO'] : [],
                    'BA_COND' => is_array($b['BA_COND'] ?? null) ? $b['BA_COND'] : [],
                ];
            }
        }

        // 2. Detalle real de cada cobro incluido en la remesa
        if (is_array($cobrosIds) && count($cobrosIds) > 0) {
            $idsLimpios = array_values(array_unique(array_filter(array_map('trim', $cobrosIds))));
            foreach ($idsLimpios as $ncb) {
                $cbs = $this->selectGsBase($conex, 'cobros', 'CB_CCL CB_NMCL CB_FEC CB_VTO CB_TIPO CB_EST CB_IMPO', [['0', '=', $ncb]]);
                if (count($cbs) > 0) {
                    $c = $cbs[0];
                    $res['cobros'][$ncb] = [
                        'id'      => $ncb,
                        'CB_CCL'  => trim((string) ($c['CB_CCL'] ?? '')),
                        'CB_NMCL' => trim((string) ($c['CB_NMCL'] ?? ($c['CL_DENO'] ?? ''))),
                        'CB_FEC'  => trim((string) ($c['CB_FEC'] ?? '')),
                        'CB_VTO'  => trim((string) ($c['CB_VTO'] ?? '')),
                        'CB_TIPO' => trim((string) ($c['CB_TIPO'] ?? '')),
                        'CB_EST'  => trim((string) ($c['CB_EST'] ?? '')),
                        'CB_IMPO' => round((float) ($c['CB_IMPO'] ?? 0), 2),
                    ];
                }
            }
        }

        return response()->json($res);
    }
}
