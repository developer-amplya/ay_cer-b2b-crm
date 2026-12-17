<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\visitasRequest;
use App\Auth\ConexGsbase;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Concerns\AbrirFichaPorId;
use App\Http\Controllers\Concerns\RespuestaGsbase;
use App\Services\AmbitoVendedor;
use App\Services\FechaGsbase;

class visitasController extends Controller {

    use RespuestaGsbase, AbrirFichaPorId;

    private const VISITA_AJENA = 'No puedes ver ni cambiar visitas de otro vendedor.';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Muestra la vista principal de Visitas.
     */
    public function index(Request $request) {
        $request->session()->put('ruta_origen', '/visitas');
        $valor_inicial = $this->idDeLaPeticion($request);
        $accionInicial = $this->accionInicial($request, $valor_inicial);
        $captador = $this->captadorPorDefecto();
        return view('layouts.visitas', compact('valor_inicial', 'accionInicial', 'captador'));
    }

    /**
     * Muestra la vista de consulta cargando un ID de inicio.
     */
    public function visitas_consulta(Request $request) {
        $request->session()->put('ruta_origen', '/visitas');
        $valor_inicial = $this->idDeLaPeticion($request);
        $accionInicial = $this->accionInicial($request, $valor_inicial);
        $captador = $this->captadorPorDefecto();

        return view('layouts.visitas', compact('valor_inicial', 'accionInicial', 'captador'));
    }

    /**
     * Captador por defecto de una visita nueva: el vendedor del usuario (cod_vendedor de
     * a_valida_usuario) cuando son dos dígitos. El administrador ('XX') o un usuario sin
     * vendedor lo eligen a mano.
     *
     * @return array{VI_VD: string, VD_DENO: string}
     */
    private function captadorPorDefecto(): array {
        $vd = (string) (Auth::user()->cod_vendedor ?? '');
        if (!preg_match('/^\d{2}$/', $vd)) {
            return ['VI_VD' => '', 'VD_DENO' => ''];
        }
        $conexGsbase = new ConexGsbase();
        $q = json_encode(['tabla' => 'vendedores', 'campos' => '0 VD_DENO', 'preguntas' => [['0', '=', $vd]]]);
        $r = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, true), true);
        $reg = isset($r['id']) ? $r : ($r[0] ?? null);
        return ['VI_VD' => $vd, 'VD_DENO' => (string) ($reg['VD_DENO'] ?? '')];
    }

    /**
     * Prepara el array asociativo para enviar a gsBase en alta o modificación.
     */
    private function prepararDatosVisita(Request $request, $esInsercion = false) {
        $vi_fec = trim((string)$request->input('VI_FEC', ''));
        $vi_hora = trim((string)$request->input('VI_HORA', ''));
        $vi_tpac = trim((string)$request->input('VI_TPAC', ''));
        $vi_est = trim((string)$request->input('VI_EST', 'P'));
        $vi_fres = trim((string)$request->input('VI_FRES', ''));
        $vi_visi = $request->input('VI_VISI') !== null && $request->input('VI_VISI') !== '' ? (int)$request->input('VI_VISI') : 0;
        $vi_pcon = trim((string)$request->input('VI_PCON', ''));

        $vi_usu = trim((string)$request->input('VI_USU', ''));
        if ($vi_usu === '') {
            $user = Auth::user();
            $vi_usu = $user->nombre ?? ($user->name ?? '');
        }

        $vi_tipc = trim((string)$request->input('VI_TIPC', 'C'));
        if ($vi_tipc !== 'F') $vi_tipc = 'C';

        $vi_ccl = trim((string)$request->input('VI_CCL', ''));
        $vi_vd = trim((string)$request->input('VI_VD', ''));
        $vi_horar = trim((string)$request->input('VI_HORAR', ''));
        $vi_horas = $request->input('VI_HORAS') !== null && $request->input('VI_HORAS') !== '' ? (float)$request->input('VI_HORAS') : 0.0;
        $vi_kms = $request->input('VI_KMS') !== null && $request->input('VI_KMS') !== '' ? (float)$request->input('VI_KMS') : 0.0;
        $vi_dietas = $request->input('VI_DIETAS') !== null && $request->input('VI_DIETAS') !== '' ? (float)$request->input('VI_DIETAS') : 0.0;
        $vi_int = $request->input('VI_INT') !== null && $request->input('VI_INT') !== '' ? (int)$request->input('VI_INT') : 3;
        $vi_fval = trim((string)$request->input('VI_FVAL', ''));

        // Multilíneas: se estructuran como lista de registros c0 para gsBase
        $vi_tarea = trim((string)$request->input('VI_TAREA', ''));
        $tarea = ($vi_tarea !== '') ? [['c0' => $vi_tarea]] : [];

        $vi_obs = trim((string)$request->input('VI_OBS', ''));
        $obs = ($vi_obs !== '') ? [['c0' => $vi_obs]] : [];

        // Parseo seguro de grids (pueden venir como array de PHP o como JSON string desde hidden inputs)
        $parseGrid = function($raw) {
            if (is_array($raw)) return $raw;
            if (is_string($raw) && trim($raw) !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) return $decoded;
            }
            return [];
        };

        $vi_fras = $parseGrid($request->input('VI_FRAS', []));
        $vi_dcob = $parseGrid($request->input('VI_DCOB', []));
        $vi_gtos = $parseGrid($request->input('VI_GTOS', []));
        $vi_pre  = $parseGrid($request->input('VI_PRE', []));
        $vi_pub  = $parseGrid($request->input('VI_PUB', []));

        $datos = [
            'tabla'     => 'visitas',
            'VI_FEC'    => $vi_fec,
            'VI_HORA'   => $vi_hora,
            'VI_TPAC'   => $vi_tpac,
            'VI_EST'    => $vi_est,
            'VI_FRES'   => $vi_fres,
            'VI_VISI'   => $vi_visi,
            'VI_PCON'   => $vi_pcon,
            'VI_USU'    => $vi_usu,
            'VI_TIPC'   => $vi_tipc,
            'VI_CCL'    => $vi_ccl,
            'VI_VD'     => $vi_vd,
            'VI_HORAR'  => $vi_horar,
            'VI_HORAS'  => $vi_horas,
            'VI_KMS'    => $vi_kms,
            'VI_DIETAS' => $vi_dietas,
            'VI_INT'    => $vi_int,
            'VI_FVAL'   => $vi_fval,
            'VI_TAREA'  => $tarea,
            'VI_OBS'    => $obs,
            'VI_FRAS'   => $vi_fras,
            'VI_DCOB'   => $vi_dcob,
            'VI_GTOS'   => $vi_gtos,
            'VI_PRE'    => $vi_pre,
            'VI_PUB'    => $vi_pub,
        ];

        return $datos;
    }

    /**
     * Formatea el registro devuelto por gsBase para recargar el formulario con withInput().
     * Convierte observaciones/tareas en texto y arrays/objetos complejos (grids) en strings JSON,
     * evitando el fallo TypeError / htmlspecialchars() en Blade.
     */
    private function formatearRespuestaVisitas($res) {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                if (in_array($clave, ['VI_TAREA', 'VI_OBS'])) {
                    $lineas = [];
                    foreach ((array)$valor as $elem) {
                        if (is_array($elem)) {
                            $lineas[] = $elem['c0'] ?? implode(' ', $elem);
                        } elseif (is_object($elem)) {
                            $lineas[] = $elem->c0 ?? '';
                        } else {
                            $lineas[] = (string)$elem;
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
     * Inserta una nueva Visita / Acción Comercial en gsBase.
     */
    public function insertarVisitas(visitasRequest $request) {
        $datos = $this->prepararDatosVisita($request, true);

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), true);
        $res = json_decode($resRaw);

        if ($this->esRegistroGrabado($res)) {
            $request->session()->flash('message', $this->mensajeExitoGsbase($res, '¡Listo! Visita guardada.'));
            if (trim((string) ($res->id ?? '')) === '') {
                // ws-web no devuelve el registro (sólo code/msg_error): sin id no se puede seguir
                // modificándolo, así que se deja el formulario listo para una visita nueva
                $request->session()->put('accion', 'insertar');
                return redirect(session()->get('ruta_origen'));
            }
            // Se vuelve cargando la visita creada desde gsBase (?id= → obtenerUnRegistro), en modo modificación
            $request->session()->put('accion', 'actualizar');
            $id = trim((string) $res->id);
            return redirect(session()->get('ruta_origen') . '?id=' . urlencode($id))->withInput(['id' => $id]);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = $this->mensajeErrorGsbase($resRaw, 'No hemos podido guardar la visita.');
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen'))->withInput();
    }

    /**
     * Actualiza una Visita / Acción Comercial existente en gsBase.
     */
    public function actualizarVisitas(visitasRequest $request) {
        $id = trim((string)$request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No sabemos qué visita quieres actualizar: falta su código.');
            return redirect(session()->get('ruta_origen'));
        }
        if (!app(AmbitoVendedor::class)->puedeVer('visitas', $id)) {
            $request->session()->flash('error', self::VISITA_AJENA);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = $this->prepararDatosVisita($request, false);
        $datos['ID'] = $id;

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), true);
        $res = json_decode($resRaw);

        if ($this->esRegistroGrabado($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', $this->mensajeExitoGsbase($res, '¡Listo! Visita actualizada.'));
            if (trim((string) ($res->id ?? '')) === '') {
                // ws-web no devuelve el registro: se mantiene lo que se envió (con su id)
                return redirect(session()->get('ruta_origen'))->withInput();
            }
            // el registro de gsBase no trae CL_DENO: se conserva el nombre del destinatario elegido
            return redirect(session()->get('ruta_origen'))
                ->withInput($this->formatearRespuestaVisitas($res) + ['CL_DENO' => (string) $request->input('CL_DENO', '')]);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = $this->mensajeErrorGsbase($resRaw, 'No hemos podido actualizar la visita.');
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen'))->withInput();
    }

    /**
     * Borrado de una Visita.
     */
    public function borrarVisitas(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '') {
            $request->session()->flash('error', 'No sabemos qué visita quieres borrar: falta su código.');
            return redirect(session()->get('ruta_origen'));
        }
        if (!app(AmbitoVendedor::class)->puedeVer('visitas', $id)) {
            $request->session()->flash('error', self::VISITA_AJENA);
            return redirect(session()->get('ruta_origen'));
        }

        $datos = json_encode(['tabla' => 'visitas', 'ID' => $id]);
        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, true);

        if (stripos((string)$resRaw, 'ok') !== false) {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Visita borrada.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', $this->mensajeErrorGsbase($resRaw, 'No hemos podido borrar la visita.'));
        }
        return redirect(session()->get('ruta_origen'));
    }

    /**
     * Vista popup para selección foránea.
     */
    public function fkVisitas(Request $request) {
        // La misma pantalla de Visitas, con "Volver" a la ficha desde la que se abrió
        $request->session()->put('ruta_origen', '/clave_ajena/visitas');
        $valor_inicial = $this->idDeLaPeticion($request);
        $accionInicial = $this->accionInicial($request, $valor_inicial);
        $captador = $this->captadorPorDefecto();
        $volverAFicha = true;
        return view('layouts.visitas', compact('valor_inicial', 'accionInicial', 'captador', 'volverAFicha'));
    }

    /**
     * Duplica una visita existente creando un nuevo registro (a_DUPLICA).
     */
    public function duplicarVisita(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '' || $id === '.') {
            return response()->json(['ok' => false, 'msg' => 'Falta el código de la visita.'], 400);
        }

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'visitas',
            'campos'    => '0 VI_FEC VI_HORA VI_TPAC VI_EST VI_FRES VI_VISI VI_PCON VI_USU VI_TIPC VI_CCL VI_VD VI_HORAR VI_HORAS VI_KMS VI_DIETAS VI_INT VI_FVAL VI_TAREA VI_OBS VI_FRAS VI_DCOB VI_GTOS VI_PRE VI_PUB',
            'preguntas' => [['0', '=', $id]]
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);
        $reg = isset($res['id']) ? $res : ($res[0] ?? null);

        if (!$reg) {
            return response()->json(['ok' => false, 'msg' => 'No encontramos la visita que quieres duplicar.'], 404);
        }

        unset($reg['id'], $reg['0']);
        $reg['tabla']   = 'visitas';
        $reg['VI_FEC']  = date('d/m/Y');
        $reg['VI_EST']  = 'P';
        $reg['VI_FRES'] = '';

        $insRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($reg), true);
        $ins = json_decode($insRaw);

        if (is_object($ins) && !empty($ins->id)) {
            return response()->json([
                'ok'  => true,
                'id'  => $ins->id,
                'msg' => '¡Hecho! Visita duplicada con el nº ' . $ins->id
            ]);
        }
        return response()->json(['ok' => false, 'msg' => 'No hemos podido duplicarla en gsBase: ' . $insRaw], 500);
    }

    /**
     * Genera y descarga un archivo iCalendar (.ics) para Outlook / Google Calendar (a_iCal).
     */
    public function descargarIcal(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '' || $id === '.') {
            abort(404, 'Visita no válida');
        }
        if (!app(AmbitoVendedor::class)->puedeVer('visitas', $id)) {
            abort(403, self::VISITA_AJENA);
        }

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'visitas',
            'campos'    => '0 VI_FEC VI_HORA VI_TPAC VI_EST VI_FRES VI_VISI VI_PCON VI_USU VI_TIPC VI_CCL VI_VD VI_HORAR VI_HORAS VI_KMS VI_DIETAS VI_INT VI_FVAL VI_TAREA VI_OBS',
            'preguntas' => [['0', '=', $id]]
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);
        $reg = isset($res['id']) ? $res : ($res[0] ?? null);

        if (!$reg) {
            abort(404, 'Visita no encontrada');
        }

        // Obtener cliente y accion comercial
        $cdcl = $reg['VI_CCL'] ?? '';
        $tipc = $reg['VI_TIPC'] ?? 'C';
        $clDeno = 'Cliente ' . $cdcl;
        if ($cdcl !== '') {
            $tablaCli = ($tipc === 'F') ? 'fclientes' : 'clientes';
            $campoDeno = ($tipc === 'F') ? 'FC_DENO' : 'CL_DENO';
            $qCli = json_encode(['tabla' => $tablaCli, 'campos' => '0 ' . $campoDeno, 'preguntas' => [['0', '=', $cdcl]]]);
            $resCli = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qCli, true), true);
            $regCli = isset($resCli['id']) ? $resCli : ($resCli[0] ?? null);
            if ($regCli && !empty($regCli[$campoDeno])) {
                $clDeno = $regCli[$campoDeno];
            }
        }

        $acDeno = 'Visita Comercial';
        $tpac = $reg['VI_TPAC'] ?? '';
        if ($tpac !== '') {
            $qAx = json_encode(['tabla' => 'fcli_acs', 'campos' => '0 AX_DENO', 'preguntas' => [['0', '=', $tpac]]]);
            $resAx = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $qAx, true), true);
            $regAx = isset($resAx['id']) ? $resAx : ($resAx[0] ?? null);
            if ($regAx && !empty($regAx['AX_DENO'])) {
                $acDeno = $regAx['AX_DENO'];
            }
        }

        $fec = $reg['VI_FEC'] ?? date('d/m/Y');
        $hora = $reg['VI_HORA'] ?? '09:00';
        $horasDur = (float)($reg['VI_HORAS'] ?? 1);
        if ($horasDur <= 0) $horasDur = 1.0;

        $partsFec = explode('/', $fec);
        if (count($partsFec) === 3) {
            $day = (int)$partsFec[0];
            $month = (int)$partsFec[1];
            $year = (int)$partsFec[2];
        } else {
            $day = (int)date('d');
            $month = (int)date('m');
            $year = (int)date('Y');
        }

        $partsHora = explode(':', $hora);
        $hour = isset($partsHora[0]) ? (int)$partsHora[0] : 9;
        $min  = isset($partsHora[1]) ? (int)$partsHora[1] : 0;

        $dtStart = sprintf('%04d%02d%02dT%02d%02d00', $year, $month, $day, $hour, $min);
        $tsStart = mktime($hour, $min, 0, $month, $day, $year);
        $tsEnd   = $tsStart + (int)($horasDur * 3600);
        $dtEnd   = date('Ymd\THis', $tsEnd);
        $dtStamp = gmdate('Ymd\THis\Z');

        $tareaLines = [];
        if (isset($reg['VI_TAREA']) && is_array($reg['VI_TAREA'])) {
            foreach ($reg['VI_TAREA'] as $t) {
                $tareaLines[] = is_array($t) ? ($t['c0'] ?? '') : (string)$t;
            }
        } elseif (!empty($reg['VI_TAREA'])) {
            $tareaLines[] = (string)$reg['VI_TAREA'];
        }
        $tareaStr = implode("\\n", $tareaLines);

        $asunto = $acDeno . ' - Cliente: ' . $clDeno;
        $userMail = Auth::user()->email ?? 'crm@amplya.com';
        $userName = Auth::user()->name ?? 'Amplya CRM';

        $ics  = "BEGIN:VCALENDAR\r\n";
        $ics .= "VERSION:2.0\r\n";
        $ics .= "PRODID:-//Amplya CRM//Visitas//ES\r\n";
        $ics .= "CALSCALE:GREGORIAN\r\n";
        $ics .= "METHOD:REQUEST\r\n";
        $ics .= "BEGIN:VEVENT\r\n";
        $ics .= "UID:visita-{$id}@amplya.com\r\n";
        $ics .= "DTSTAMP:{$dtStamp}\r\n";
        $ics .= "ORGANIZER;CN=\"{$userName}\":mailto:{$userMail}\r\n";
        $ics .= "DTSTART:{$dtStart}\r\n";
        $ics .= "DTEND:{$dtEnd}\r\n";
        $ics .= "SUMMARY:{$asunto}\r\n";
        $ics .= "DESCRIPTION:Visita Nº {$id}\\nDestinatario: {$clDeno}\\n{$tareaStr}\r\n";
        $ics .= "STATUS:CONFIRMED\r\n";
        $ics .= "BEGIN:VALARM\r\n";
        $ics .= "TRIGGER:-PT60M\r\n";
        $ics .= "ACTION:DISPLAY\r\n";
        $ics .= "DESCRIPTION:Recordatorio de Visita\r\n";
        $ics .= "END:VALARM\r\n";
        $ics .= "END:VEVENT\r\n";
        $ics .= "END:VCALENDAR\r\n";

        return response($ics)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="visita_' . $id . '.ics"');
    }

    /**
     * Genera el listado interactivo de visitas comerciales con filtros (a_SEL_INFO / a_inf8).
     */
    public function generarListadoVisitas(Request $request) {
        // gsBase solo filtra por fecha si va como dd\mm\aaaa; una fecha no válida no filtra
        $desdeFec = FechaGsbase::paraPregunta((string)$request->input('desde_fec', '')) ?? '';
        $hastaFec = FechaGsbase::paraPregunta((string)$request->input('hasta_fec', '')) ?? '';
        // Un vendedor solo lista lo suyo, pida el vendedor que pida
        $vendedor = app(AmbitoVendedor::class)->vendedor() ?? trim((string)$request->input('vendedor', ''));
        $estado   = trim((string)$request->input('estado', ''));
        $tipoCli  = trim((string)$request->input('tipo_cliente', ''));

        $preguntas = [];
        if ($desdeFec !== '') $preguntas[] = ['VI_FEC', '>=', $desdeFec];
        if ($hastaFec !== '') $preguntas[] = ['VI_FEC', '<=', $hastaFec];
        if ($vendedor !== '') $preguntas[] = ['VI_VD', '=', $vendedor];
        if ($estado !== '' && $estado !== 'todas') $preguntas[] = ['VI_EST', '=', $estado];
        if ($tipoCli !== '' && $tipoCli !== 'todos') $preguntas[] = ['VI_TIPC', '=', $tipoCli];

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'visitas',
            'campos'    => '0 VI_FEC VI_HORA VI_TPAC VI_EST VI_FRES VI_VISI VI_TIPC VI_CCL VI_VD VI_HORAS VI_KMS VI_DIETAS VI_INT VI_TAREA VI_OBS',
            'preguntas' => $preguntas,
            'orden'     => ['VI_FEC DESC']
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);

        $visitas = [];
        if (is_array($res)) {
            if (isset($res['id'])) {
                $visitas = [$res];
            } elseif (isset($res[0]) && is_array($res[0])) {
                $visitas = $res;
            }
        }

        $cliCache = [];
        $venCache = [];
        $axCache  = [];

        $registros = [];
        foreach ($visitas as $v) {
            if (!is_array($v)) continue;
            $idVi = $v['id'] ?? ($v['0'] ?? '');
            $tc   = $v['VI_TIPC'] ?? 'C';
            $ccl  = $v['VI_CCL'] ?? '';
            $vd   = $v['VI_VD'] ?? '';
            $ax   = $v['VI_TPAC'] ?? '';

            // Nombre cliente
            $keyCli = $tc . '_' . $ccl;
            if ($ccl !== '' && !isset($cliCache[$keyCli])) {
                if (count($cliCache) < 50) {
                    $tablaCli = ($tc === 'F') ? 'fclientes' : 'clientes';
                    $campoDeno = ($tc === 'F') ? 'FC_DENO' : 'CL_DENO';
                    $rCli = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', json_encode(['tabla' => $tablaCli, 'campos' => '0 ' . $campoDeno, 'preguntas' => [['0', '=', $ccl]]]), true), true);
                    $regC = isset($rCli['id']) ? $rCli : ($rCli[0] ?? null);
                    $cliCache[$keyCli] = $regC[$campoDeno] ?? ($tc === 'F' ? 'Lead ' : 'Cliente ') . $ccl;
                } else {
                    $cliCache[$keyCli] = ($tc === 'F' ? 'Lead ' : 'Cliente ') . $ccl;
                }
            }

            // Comercial
            if ($vd !== '' && !isset($venCache[$vd])) {
                if (count($venCache) < 30) {
                    $rVd = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', json_encode(['tabla' => 'vendedores', 'campos' => '0 VD_DENO', 'preguntas' => [['0', '=', $vd]]]), true), true);
                    $regV = isset($rVd['id']) ? $rVd : ($rVd[0] ?? null);
                    $venCache[$vd] = $regV['VD_DENO'] ?? $vd;
                } else {
                    $venCache[$vd] = $vd;
                }
            }

            // Acción comercial
            if ($ax !== '' && !isset($axCache[$ax])) {
                if (count($axCache) < 30) {
                    $rAx = json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', json_encode(['tabla' => 'fcli_acs', 'campos' => '0 AX_DENO', 'preguntas' => [['0', '=', $ax]]]), true), true);
                    $regA = isset($rAx['id']) ? $rAx : ($rAx[0] ?? null);
                    $axCache[$ax] = $regA['AX_DENO'] ?? $ax;
                } else {
                    $axCache[$ax] = $ax;
                }
            }

            $registros[] = [
                'id'         => $idVi,
                'fecha'      => $v['VI_FEC'] ?? '',
                'hora'       => $v['VI_HORA'] ?? '',
                'tipo'       => $tc === 'F' ? 'Futuro Cliente' : 'Cliente',
                'cliente'    => $cliCache[$keyCli] ?? $ccl,
                'accion'     => $axCache[$ax] ?? $ax,
                'comercial'  => $venCache[$vd] ?? $vd,
                'estado'     => ($v['VI_EST'] ?? 'P') === 'R' ? 'Resuelta' : (($v['VI_EST'] ?? 'P') === 'A' ? 'Archivada' : 'Pendiente'),
                'duracion'   => number_format((float)($v['VI_HORAS'] ?? 0), 2, ',', '.') . ' h',
                'kms'        => (int)($v['VI_KMS'] ?? 0),
            ];
        }

        return response()->json([
            'ok'        => true,
            'titulo'    => 'Listado de Visitas y Acciones Comerciales (' . count($registros) . ' registros)',
            'registros' => $registros
        ]);
    }

    /**
     * Busca facturas-e de un cliente para relacionar con la visita (VI_FRAS).
     */
    public function buscarFacturasCliente(Request $request, $cdcl) {
        $cdcl = trim((string)$cdcl);
        if ($cdcl === '') return response()->json(['ok' => false, 'facturas' => []]);

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'facturas-e',
            'campos'    => '0 FE_FEC FE_NETO FE_IMPU FE_TTT FE_CCL FE_VTOS',
            'preguntas' => [['FE_CCL', '=', $cdcl]],
            'orden'     => ['0 DESC']
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);

        $facturas = [];
        if (is_array($res)) {
            if (isset($res['id'])) $res = [$res];
            foreach ($res as $f) {
                if (!is_array($f)) continue;
                $vto = '';
                if (!empty($f['FE_VTOS']) && is_array($f['FE_VTOS'])) {
                    $vto = $f['FE_VTOS'][0][0] ?? ($f['FE_VTOS'][0]['c0'] ?? '');
                }
                $tot = (float)($f['FE_TTT'] ?? 0);
                $facturas[] = [
                    'id'            => $f['id'] ?? ($f['0'] ?? ''),
                    'fecha'         => $f['FE_FEC'] ?? '',
                    'vto'           => $vto ?: ($f['FE_FEC'] ?? ''),
                    'total'         => $tot,
                    'total_fmt'     => number_format($tot, 2, ',', '.') . ' €',
                    'pendiente'     => $tot,
                    'pendiente_fmt' => number_format($tot, 2, ',', '.') . ' €'
                ];
            }
        }
        return response()->json(['ok' => true, 'facturas' => $facturas]);
    }

    /**
     * Busca cobros de un cliente para relacionar con la visita (VI_DCOB).
     */
    public function buscarCobrosCliente(Request $request, $cdcl) {
        $cdcl = trim((string)$cdcl);
        if ($cdcl === '') return response()->json(['ok' => false, 'cobros' => []]);

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'cobros',
            'campos'    => '0 CB_VTO CB_IMPO CB_TIPO CB_EST CB_CCL',
            'preguntas' => [['CB_CCL', '=', $cdcl]],
            'orden'     => ['0 DESC']
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);

        $cobros = [];
        if (is_array($res)) {
            if (isset($res['id'])) $res = [$res];
            foreach ($res as $c) {
                if (!is_array($c)) continue;
                $imp = (float)($c['CB_IMPO'] ?? 0);
                $cobros[] = [
                    'id'          => $c['id'] ?? ($c['0'] ?? ''),
                    'vto'         => $c['CB_VTO'] ?? '',
                    'importe'     => $imp,
                    'importe_fmt' => number_format($imp, 2, ',', '.') . ' €',
                    'tipo'        => $c['CB_TIPO'] ?? '',
                    'estado'      => $c['CB_EST'] ?? ''
                ];
            }
        }
        return response()->json(['ok' => true, 'cobros' => $cobros]);
    }

    /**
     * Busca presupuestos para relacionar con la visita (VI_PRE).
     */
    public function buscarPresupuestosCliente(Request $request, $tipo, $cdcl) {
        $tipo = strtoupper(trim((string)$tipo)) === 'F' ? 'F' : 'C';
        $cdcl = trim((string)$cdcl);
        if ($cdcl === '') return response()->json(['ok' => false, 'presupuestos' => []]);

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'presupuestos',
            'campos'    => '0 PC_FEC PD_FVT PC_TTT PC_EST PC_TIPC PC_CCL',
            'preguntas' => [
                ['PC_CCL', '=', $cdcl],
                ['PC_TIPC', '=', $tipo]
            ],
            'orden'     => ['0 DESC']
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);

        $presupuestos = [];
        if (is_array($res)) {
            if (isset($res['id'])) $res = [$res];
            foreach ($res as $p) {
                if (!is_array($p)) continue;
                $tot = (float)($p['PC_TTT'] ?? 0);
                $presupuestos[] = [
                    'id'        => $p['id'] ?? ($p['0'] ?? ''),
                    'fecha'     => $p['PC_FEC'] ?? '',
                    'vto'       => $p['PD_FVT'] ?? ($p['PC_FVT'] ?? ''),
                    'total'     => $tot,
                    'total_fmt' => number_format($tot, 2, ',', '.') . ' €',
                    'estado'    => $p['PC_EST'] ?? ''
                ];
            }
        }
        return response()->json(['ok' => true, 'presupuestos' => $presupuestos]);
    }

    /**
     * Obtiene los tipos de gastos desde la tabla gastosv para el grid VI_GTOS.
     */
    public function obtenerTiposGasto(Request $request) {
        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'gastosv',
            'campos'    => '0 GV_DENO GV_CCON',
            'preguntas' => []
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);

        $tipos = [];
        if (is_array($res)) {
            if (isset($res['id'])) $res = [$res];
            foreach ($res as $g) {
                if (!is_array($g)) continue;
                $tipos[] = [
                    'id'   => $g['id'] ?? ($g['0'] ?? ''),
                    'deno' => $g['GV_DENO'] ?? ''
                ];
            }
        }
        return response()->json(['ok' => true, 'tipos' => $tipos]);
    }
}
