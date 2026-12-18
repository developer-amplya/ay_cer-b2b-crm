<?php

namespace App\Http\Controllers;

use App\Auth\ConexGsbase;
use App\Http\Requests\fclientesRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleXMLElement;
use ZipArchive;
use App\Http\Controllers\Concerns\AbrirFichaPorId;
use App\Http\Controllers\Concerns\RespuestaGsbase;
use App\Services\AmbitoVendedor;
use App\Services\FechaGsbase;

class fclientesController extends Controller {

    use RespuestaGsbase, AbrirFichaPorId;

    /** Aviso cuando un vendedor pide un futuro cliente de otro (AmbitoVendedor, decisión D3). */
    public const AJENO = 'No puedes ver ni cambiar futuros clientes de otro vendedor.';

    public function __construct() {
        $this->middleware('auth');
    }

    /** ¿El futuro cliente $id es de otro vendedor? Nunca para el administrador. */
    private function esAjeno(string $id): bool {
        return !app(AmbitoVendedor::class)->puedeVer('fclientes', $id);
    }

    /** ¿El documento $idDoc es de un futuro cliente de otro vendedor (o no existe)? Nunca para el administrador. */
    private function documentoAjeno(string $idDoc): bool {
        if (app(AmbitoVendedor::class)->vendedor() === null) {
            return false;
        }
        $q = json_encode(['tabla' => 'dfclientes', 'campos' => '0 DU_FCLI', 'preguntas' => [['0', '=', $idDoc]]]);
        $doc = $this->registroUnico(json_decode((string) (new ConexGsbase())->request_gsBase('ws-web', 'a_select', $q, true), true));
        $lead = trim((string) ($doc['DU_FCLI'] ?? ''));

        return $lead === '' || $this->esAjeno($lead);
    }

    private function respuestaAjeno() {
        return response()->json(['ok' => false, 'msg' => self::AJENO], 403);
    }

    private function redirigirAjeno(Request $request) {
        $request->session()->flash('error', self::AJENO);
        return redirect(session()->get('ruta_origen', '/fclientes'));
    }

    /** El registro de un a_select que pide uno: gsBase da un objeto si encuentra uno y una lista si son varios. */
    private function registroUnico($res): ?array {
        if (!is_array($res)) {
            return null;
        }
        if (isset($res['id'])) {
            return $res;
        }
        return isset($res[0]) && is_array($res[0]) ? $res[0] : null;
    }

    /**
     * Pantalla principal de Futuros Clientes (CRM)
     */
    public function index(Request $request) {
        $request->session()->put('ruta_origen', '/fclientes');
        $valor_inicial = $this->idDeLaPeticion($request);
        $accionInicial = $this->accionInicial($request, $valor_inicial);
        $consultor = app(AmbitoVendedor::class)->porDefecto(); // un vendedor: el suyo y fijo
        return view('layouts.fclientes', compact('valor_inicial', 'accionInicial', 'consultor'));
    }

    /**
     * Normaliza un array de subcolumnas (grid) a matriz bidimensional de strings.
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
            $filaNormalizada = [];
            if (is_array($fila)) {
                $keys = array_keys($fila);
                $sonClavesC = true;
                foreach ($keys as $k) {
                    if (!preg_match('/^c\d+$/i', (string)$k)) {
                        $sonClavesC = false;
                        break;
                    }
                }
                if ($sonClavesC && count($keys) > 0) {
                    usort($keys, function($a, $b) {
                        return (int)substr($a, 1) - (int)substr($b, 1);
                    });
                    foreach ($keys as $k) {
                        $filaNormalizada[] = (string)($fila[$k] ?? '');
                    }
                } else {
                    foreach ($fila as $val) {
                        $filaNormalizada[] = is_scalar($val) ? (string)$val : '';
                    }
                }
            } elseif (is_object($fila)) {
                $arr = (array)$fila;
                $keys = array_keys($arr);
                usort($keys, function($a, $b) {
                    $ai = preg_match('/^c(\d+)$/i', $a, $ma) ? (int)$ma[1] : 999;
                    $bi = preg_match('/^c(\d+)$/i', $b, $mb) ? (int)$mb[1] : 999;
                    return $ai - $bi;
                });
                foreach ($keys as $k) {
                    $filaNormalizada[] = (string)($arr[$k] ?? '');
                }
            } else {
                continue;
            }

            if ($numSubcolsEsperadas > 0) {
                while (count($filaNormalizada) < $numSubcolsEsperadas) {
                    $filaNormalizada[] = '';
                }
                if (count($filaNormalizada) > $numSubcolsEsperadas) {
                    $filaNormalizada = array_slice($filaNormalizada, 0, $numSubcolsEsperadas);
                }
            }

            $hayContenido = false;
            foreach ($filaNormalizada as $c) {
                if (trim($c) !== '') {
                    $hayContenido = true;
                    break;
                }
            }
            if ($hayContenido) {
                $res[] = $filaNormalizada;
            }
        }
        return $res;
    }

    /**
     * Construye y sanea el payload para gsBase según fclientes.json.
     * Elimina campos inexistentes (ej: FC_LDOC) que corrompían la última columna.
     */
    private function construirPayloadFCliente(Request $request, $esInsercion = false) {
        $datos = [
            'tabla'    => 'fclientes',
            'FC_DENO'  => trim((string)$request->input('FC_DENO', '')),
            'FC_NOM'   => trim((string)$request->input('FC_NOM', '')),
            'FC_CIF'   => trim((string)$request->input('FC_CIF', '')),
            'FC_DOM'   => trim((string)$request->input('FC_DOM', '')),
            'FC_CDP'   => trim((string)$request->input('FC_CDP', '')),
            'FC_POB'   => trim((string)$request->input('FC_POB', '')),
            'FC_PROV'  => trim((string)$request->input('FC_PROV', '')),
            'FC_CDPA'  => trim((string)$request->input('FC_CDPA', '')),
            'FC_TEL'   => trim((string)$request->input('FC_TEL', '')),
            'FC_FAX'   => trim((string)$request->input('FC_FAX', '')),
            'FC_TIPO'  => trim((string)$request->input('FC_TIPO', '')),
            'FC_WEB'   => trim((string)$request->input('FC_WEB', '')),
            'FC_EMA'   => trim((string)$request->input('FC_EMA', '')),
            'FC_CPA'   => trim((string)$request->input('FC_CPA', '')),
            'FC_VEN'   => trim((string)$request->input('FC_VEN', '')),
            'FC_SAC'   => trim((string)$request->input('FC_SAC', '')),
            'FC_SSA'   => trim((string)$request->input('FC_SSA', '')),
            'FC_ZONA'  => trim((string)$request->input('FC_ZONA', '')),
            'FC_CCL'   => trim((string)$request->input('FC_CCL', '')),
            'FC_AEX'   => $request->input('FC_AEX') !== null && $request->input('FC_AEX') !== '' ? (int)$request->input('FC_AEX') : 0,
            'FC_AFR'   => $request->input('FC_AFR') !== null && $request->input('FC_AFR') !== '' ? (int)$request->input('FC_AFR') : 0,
            'FC_FPA'   => trim((string)$request->input('FC_FPA', '')),
            'FC_HPA'   => trim((string)$request->input('FC_HPA', '')),
            'FC_PTP'   => trim((string)$request->input('FC_PTP', '')),
            'FC_PDS'   => trim((string)$request->input('FC_PDS', '')),
            'FC_TARI'  => trim((string)$request->input('FC_TARI', '')),
            'FC_TPIVA' => $request->input('FC_TPIVA') !== null && $request->input('FC_TPIVA') !== '' ? (int)$request->input('FC_TPIVA') : 0,
            'FC_FPAG'  => trim((string)$request->input('FC_FPAG', '')),
            'FC_DTO'   => $request->input('FC_DTO') !== null && $request->input('FC_DTO') !== '' ? (float)$request->input('FC_DTO') : 0.0,
            'FC_DTPP'  => $request->input('FC_DTPP') !== null && $request->input('FC_DTPP') !== '' ? (float)$request->input('FC_DTPP') : 0.0,
            'FC_IBAN'  => trim((string)$request->input('FC_IBAN', '')),
            'FC_BAN'   => trim((string)$request->input('FC_BAN', '')),
            'FC_BAG'   => trim((string)$request->input('FC_BAG', '')),
            'FC_BDC'   => trim((string)$request->input('FC_BDC', '')),
            'FC_BCU'   => trim((string)$request->input('FC_BCU', '')),
            'FC_CCF'   => trim((string)$request->input('FC_CCF', '')),
            'FC_CCE'   => trim((string)$request->input('FC_CCE', '')),
            'FC_BLQ'   => trim((string)$request->input('FC_BLQ', '')),
            'FC_TRS'   => trim((string)$request->input('FC_TRS', '')),
            'FC_LMC'   => $request->input('FC_LMC') !== null && $request->input('FC_LMC') !== '' ? (float)$request->input('FC_LMC') : 0.0,
            'FC_CRA'   => $request->input('FC_CRA') !== null && $request->input('FC_CRA') !== '' ? (float)$request->input('FC_CRA') : 0.0,
            'FC_CTD'   => $request->input('FC_CTD') !== null && $request->input('FC_CTD') !== '' ? (int)$request->input('FC_CTD') : 0,
            'FC_CAL'   => $request->input('FC_CAL') !== null && $request->input('FC_CAL') !== '' ? (int)$request->input('FC_CAL') : 0,
            'FC_ORI'   => trim((string)$request->input('FC_ORI', '')),
            'FC_TPOR'  => trim((string)$request->input('FC_TPOR', 'N')),
            'FC_NMOR'  => trim((string)$request->input('FC_NMOR', '')),
        ];

        // Observaciones (array de texto en gsBase)
        $obs = trim((string)$request->input('FC_OBS', ''));
        $datos['FC_OBS'] = ($obs !== '') ? [['c0' => $obs]] : [];

        // Grid FC_CAR: 6 subcolumnas oficiales [Nombre, Departamento, Cargo, Telefono, Fax, Email]
        $carRaw = $request->input('FC_CAR');
        $datos['FC_CAR'] = $this->normalizarArraySubcolumnas($carRaw, 6);

        // Grid FC_DEL: 8 subcolumnas oficiales [Nombre, Telefono, Fax, Email, Contacto, Domicilio, Poblacion, Provincia]
        $delRaw = $request->input('FC_DEL');
        $datos['FC_DEL'] = $this->normalizarArraySubcolumnas($delRaw, 8);

        // Grid FC_TRES / GR_VISITAS: Acciones comerciales realizadas
        $tresRaw = $request->input('FC_TRES', $request->input('GR_VISITAS'));
        $datos['FC_TRES'] = $this->normalizarArraySubcolumnas($tresRaw, 9);

        // Fecha creación (si es nuevo y viene vacía, fecha actual)
        if ($esInsercion) {
            $fcr = trim((string)$request->input('FC_FCR', ''));
            $datos['FC_FCR'] = ($fcr !== '') ? $fcr : date('d/m/Y');
        }

        return $datos;
    }

    /**
     * Formatea el registro devuelto por gsBase para recargar el formulario con withInput().
     * Convierte observaciones en texto y arrays/objetos complejos (grids) en strings JSON,
     * evitando el fallo Type Error / htmlspecialchars() en Blade.
     */
    private function formatearRespuestaFCliente($res) {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                if ($clave === 'FC_OBS' || $clave === 'VISOR') {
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
        // Descripciones de sector/subsector: gsBase las da como FC_SAC_DENO / FC_SSA_DENO
        // (SC_DENO viene pisado por la del subsector, misma tabla sectores)
        if (isset($res['FC_SAC_DENO'])) $res['SC_DENO'] = $res['FC_SAC_DENO'];
        if (isset($res['FC_SSA_DENO'])) $res['SSA_DENO'] = $res['FC_SSA_DENO'];
        return $res;
    }

    /**
     * Inserta un nuevo Futuro Cliente (Lead) en gsBase.
     */
    public function insertarFClientes(fclientesRequest $request) {
        $datos = $this->construirPayloadFCliente($request, true);

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), true);
        $res = json_decode($resRaw);

        if ($this->esRegistroGrabado($res)) {
            $request->session()->flash('message', $this->mensajeExitoGsbase($res, '¡Listo! Lead guardado.'));
            if ($this->respuestaTraeRegistro($res)) {
                $request->session()->put('accion', 'actualizar');
                return redirect(session()->get('ruta_origen'))->withInput($this->formatearRespuestaFCliente($res));
            }
            $id = trim((string) ($res->id ?? ''));
            if ($id === '') {
                // ws-web no devuelve ni el registro ni su id: no se puede seguir modificándolo
                $request->session()->put('accion', 'insertar');
                return redirect(session()->get('ruta_origen'));
            }
            // Sólo devuelve el id: se queda en pantalla lo enviado, ya con su código, en modo modificación
            $request->session()->put('accion', 'actualizar');
            return redirect(session()->get('ruta_origen'))->withInput(['id' => $id] + $request->except('_token'));
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = $this->mensajeErrorGsbase($resRaw, 'No hemos podido guardar el lead.');
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen'))->withInput();
    }

    /**
     * Actualiza un Futuro Cliente existente en gsBase.
     */
    public function actualizarFClientes(fclientesRequest $request) {
        $id = trim((string)$request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No sabemos qué lead quieres actualizar: falta su código.');
            return redirect(session()->get('ruta_origen'));
        }
        if ($this->esAjeno($id)) {
            return $this->redirigirAjeno($request);
        }

        $datos = $this->construirPayloadFCliente($request, false);
        $datos['ID'] = $id;

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), true);
        $res = json_decode($resRaw);

        if ($this->esRegistroGrabado($res)) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', $this->mensajeExitoGsbase($res, '¡Listo! Lead actualizado.'));
            if (!$this->respuestaTraeRegistro($res)) {
                return redirect(session()->get('ruta_origen'))->withInput(); // se mantiene lo enviado (con su id)
            }
            return redirect(session()->get('ruta_origen'))->withInput($this->formatearRespuestaFCliente($res));
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = $this->mensajeErrorGsbase($resRaw, 'No hemos podido actualizar el lead.');
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen'))->withInput();
    }

    /**
     * Borrado de Futuro Cliente.
     */
    public function borrarFClientes(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '') {
            $request->session()->flash('error', 'Ese código de lead no es válido.');
            return redirect(session()->get('ruta_origen', '/fclientes'));
        }
        if ($this->esAjeno($id)) {
            return $this->redirigirAjeno($request);
        }

        $payload = json_encode(['tabla' => 'fclientes', 'ID' => $id]);
        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_delete', $payload, true);
        $res = json_decode($resRaw);

        if ($this->esRegistroGrabado($res) || (!is_object($res) && is_string($resRaw) && stripos($resRaw, 'ok') !== false)) {
            $request->session()->flash('message', $this->mensajeExitoGsbase($res, 'Lead borrado.'));
        } else {
            $request->session()->flash('error', $this->mensajeErrorGsbase($resRaw, 'No hemos podido borrar el lead.'));
        }
        return redirect(session()->get('ruta_origen', '/fclientes'));
    }

    /**
     * Duplica un Futuro Cliente (BTD).
     */
    public function duplicarFCliente(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '') {
            return response()->json(['ok' => false, 'msg' => 'Elige un lead para duplicar.'], 400);
        }

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'fclientes',
            'campos'    => '0 FC_DENO FC_NOM FC_DOM FC_POB FC_PROV FC_CDP FC_CDPA FC_TEL FC_FAX FC_CIF FC_EMA FC_WEB FC_TIPO FC_SAC FC_SSA FC_VEN FC_TARI FC_TPIVA FC_FPAG FC_DTO FC_DTPP FC_IBAN FC_OBS FC_CAR FC_DEL FC_ORI FC_TPOR FC_NMOR',
            'preguntas' => [['0', '=', $id]]
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);

        if (!is_array($res) || count($res) === 0) {
            return response()->json(['ok' => false, 'msg' => 'No se encontró el lead original en gsBase.'], 404);
        }

        $fcli = $res[0];
        unset($fcli['id'], $fcli['0'], $fcli['FC_CCL'], $fcli['FC_AEX'], $fcli['FC_AFR']);
        $fcli['tabla'] = 'fclientes';
        $fcli['FC_DENO'] = trim(($fcli['FC_DENO'] ?? '') . ' (Copia)');
        $fcli['FC_FCR'] = date('d/m/Y');

        $insRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($fcli), true);
        $ins = json_decode($insRaw);

        if (is_object($ins) && isset($ins->id)) {
            return response()->json([
                'ok'  => true,
                'id'  => $ins->id,
                'msg' => 'Lead duplicado con éxito con el código ' . $ins->id
            ]);
        }

        return response()->json(['ok' => false, 'msg' => 'Error al duplicar el lead: ' . $insRaw], 500);
    }

    /**
     * Traspasa el Futuro Cliente a la tabla definitiva de Clientes (a_pasa_a_cliente en fclientes_server.py).
     */
    public function traspasarACliente(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '') {
            return response()->json(['ok' => false, 'msg' => 'Falta el código del lead.'], 400);
        }
        if ($this->esAjeno($id)) {
            return $this->respuestaAjeno();
        }

        $conexGsbase = new ConexGsbase();

        // 1. Comprobar si ya ha sido traspasado
        $qLead = json_encode([
            'tabla'     => 'fclientes',
            'campos'    => '0 FC_DENO FC_NOM FC_DOM FC_POB FC_PROV FC_CDP FC_TEL FC_FAX FC_CIF FC_EMA FC_WEB FC_PAIS FC_TARI FC_TPIVA FC_FPAG FC_DTO FC_DTPP FC_IBAN FC_VEN FC_SAC FC_SSA FC_CDPA FC_TPOR FC_NMOR FC_CCL FC_AEX',
            'preguntas' => [['0', '=', $id]]
        ]);
        $resLeadRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qLead, true);
        $lead = $this->registroUnico(json_decode($resLeadRaw, true));

        if ($lead === null) {
            return response()->json(['ok' => false, 'msg' => 'No encontramos ese futuro cliente en gsBase.'], 404);
        }
        $cclExistente = trim((string)($lead['FC_CCL'] ?? ''));
        if ($cclExistente !== '' && $cclExistente !== '0') {
            return response()->json([
                'ok'  => false,
                'msg' => 'Este lead ya está traspasado: es el cliente nº ' . $cclExistente . '.'
            ], 400);
        }

        // 2. Comprobar si el CIF ya existe en clientes
        $cif = trim((string)($lead['FC_CIF'] ?? ''));
        if ($cif !== '') {
            $qCif = json_encode([
                'tabla'     => 'clientes',
                'campos'    => '0 CL_DENO CL_CIF',
                'preguntas' => [['CL_CIF', '=', $cif]]
            ]);
            $resCifRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qCif, true);
            $cliCif = $this->registroUnico(json_decode($resCifRaw, true));
            if ($cliCif !== null) {
                $nomRep = $cliCif['CL_DENO'] ?? $cliCif['id'];
                return response()->json([
                    'ok'  => false,
                    'msg' => 'No podemos traspasar este lead: su CIF ya lo tiene el cliente ' . $cliCif['id'] . ' (' . $nomRep . ').'
                ], 400);
            }
        }

        // 3. Crear el nuevo registro en clientes
        $nuevoCliente = [
            'tabla'    => 'clientes',
            'CL_DENO'  => $lead['FC_DENO'] ?? '',
            'CL_NOM'   => $lead['FC_NOM'] ?? '',
            'CL_DOM'   => $lead['FC_DOM'] ?? '',
            'CL_POB'   => $lead['FC_POB'] ?? '',
            'CL_PROV'  => $lead['FC_PROV'] ?? '',
            'CL_CDP'   => $lead['FC_CDP'] ?? '',
            'CL_TEL'   => $lead['FC_TEL'] ?? '',
            'CL_FAX'   => $lead['FC_FAX'] ?? '',
            'CL_CIF'   => $lead['FC_CIF'] ?? '',
            'CL_EMA'   => $lead['FC_EMA'] ?? '',
            'CL_WEB'   => $lead['FC_WEB'] ?? '',
            'CL_PAIS'  => $lead['FC_PAIS'] ?? '',
            'CL_TARI'  => $lead['FC_TARI'] ?? '',
            'CL_TPIVA' => $lead['FC_TPIVA'] ?? 0,
            'CL_FPAG'  => $lead['FC_FPAG'] ?? '',
            'CL_DTO'   => $lead['FC_DTO'] ?? 0,
            'CL_DTPP'  => $lead['FC_DTPP'] ?? 0,
            'CL_IBAN'  => $lead['FC_IBAN'] ?? '',
            'CL_VEN'   => $lead['FC_VEN'] ?? '',
            'CL_SAC'   => $lead['FC_SAC'] ?? '',
            'CL_SSA'   => $lead['FC_SSA'] ?? '',
            'CL_CDPA'  => $lead['FC_CDPA'] ?? '',
            'CL_FCCL'  => $id, // Enlace con el código de fclientes de origen
            'CL_TPOR'  => $lead['FC_TPOR'] ?? 'N',
            'CL_NMOR'  => $lead['FC_NMOR'] ?? '',
            'CL_FCR'   => date('d/m/Y')
        ];

        $insCliRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($nuevoCliente), true);
        $insCli = json_decode($insCliRaw);

        if (!is_object($insCli) || empty($insCli->id)) {
            return response()->json(['ok' => false, 'msg' => 'No hemos podido dar de alta el cliente en gsBase: ' . $insCliRaw], 500);
        }

        $nuevoCodCliente = $insCli->id;

        // 4. Actualizar el futuro cliente vinculándolo con el código de cliente y marcándolo como Éxito
        $updFcli = [
            'tabla'  => 'fclientes',
            'ID'     => $id,
            'FC_CCL' => $nuevoCodCliente,
            'FC_AEX' => 1,
            'FC_AFR' => 0
        ];
        $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($updFcli), true);

        return response()->json([
            'ok'         => true,
            'cliente_id' => $nuevoCodCliente,
            'msg'        => '¡Hecho! Ahora es el cliente nº ' . $nuevoCodCliente
        ]);
    }

    /**
     * Pestaña 3: Obtiene los presupuestos asociados al Futuro Cliente.
     */
    public function obtenerPresupuestos(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '') {
            return response()->json(['ok' => false, 'presupuestos' => []]);
        }
        if ($this->esAjeno($id)) {
            return $this->respuestaAjeno();
        }

        $conexGsbase = new ConexGsbase();

        // 1. Consultar presupuestos como Futuro Cliente (PC_TIPC = 'F')
        $qF = json_encode([
            'tabla'     => 'presupuestos',
            'campos'    => '0 PC_FEC PD_FVT PC_TTT PC_EST PC_TIPC PC_CCL',
            'preguntas' => [
                ['PC_CCL', '=', $id],
                ['PC_TIPC', '=', 'F']
            ]
        ]);
        $resFRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qF, true);
        $resF = json_decode($resFRaw, true);

        $normalizeList = function ($raw) {
            if (!is_array($raw) || empty($raw)) return [];
            if (isset($raw['id']) || isset($raw['PC_FEC']) || isset($raw['PC_CCL'])) {
                return [$raw];
            }
            if (isset($raw[0]) && is_array($raw[0])) {
                return $raw;
            }
            return [];
        };

        $presupuestos = $normalizeList($resF);

        // 2. Si tiene cliente definitivo asignado (FC_CCL), consultar también presupuestos como Cliente (PC_TIPC = 'C')
        $cdcl = trim((string)$request->input('fc_ccl', ''));
        if ($cdcl !== '' && $cdcl !== '0') {
            $qC = json_encode([
                'tabla'     => 'presupuestos',
                'campos'    => '0 PC_FEC PD_FVT PC_TTT PC_EST PC_TIPC PC_CCL',
                'preguntas' => [
                    ['PC_CCL', '=', $cdcl],
                    ['PC_TIPC', '=', 'C']
                ]
            ]);
            $resCRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qC, true);
            $resC = json_decode($resCRaw, true);
            $listC = $normalizeList($resC);
            if (!empty($listC)) {
                $presupuestos = array_merge($presupuestos, $listC);
            }
        }

        // Ordenar por fecha descendente
        usort($presupuestos, function($a, $b) {
            $fa = $a['PC_FEC'] ?? '';
            $fb = $b['PC_FEC'] ?? '';
            return strcmp($fb, $fa);
        });

        $total = 0;
        foreach ($presupuestos as &$p) {
            $imp = (float)($p['PC_TTT'] ?? 0);
            $total += $imp;
            $p['importe_fmt'] = number_format($imp, 2, ',', '.') . ' €';
        }

        return response()->json([
            'ok'            => true,
            'presupuestos'  => $presupuestos,
            'total_importe' => number_format($total, 2, ',', '.') . ' €'
        ]);
    }

    /**
     * Pestaña 3: Obtiene las líneas de un presupuesto seleccionado (PC_LNA).
     */
    public function obtenerLineasPresupuesto(Request $request, $idPresupuesto) {
        $idPresupuesto = trim((string)$idPresupuesto);
        if ($idPresupuesto === '') {
            return response()->json(['ok' => false, 'lineas' => []]);
        }

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'presupuestos',
            'campos'    => '0 PC_FEC PC_LNA PC_TTT PC_TIPC PC_CCL',
            'preguntas' => [['0', '=', $idPresupuesto]]
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $res = json_decode($resRaw, true);

        $reg = null;
        if (is_array($res)) {
            if (isset($res['PC_LNA']) || isset($res['id'])) {
                $reg = $res;
            } elseif (isset($res[0]) && is_array($res[0])) {
                $reg = $res[0];
            }
        }

        if (!$reg) {
            return response()->json(['ok' => false, 'lineas' => []]);
        }
        // Presupuesto de un futuro cliente: solo si es del vendedor (los de clientes no se restringen)
        if (($reg['PC_TIPC'] ?? '') === 'F' && $this->esAjeno(trim((string) ($reg['PC_CCL'] ?? '')))) {
            return $this->respuestaAjeno();
        }

        $lnaRaw = $reg['PC_LNA'] ?? [];
        $lineas = [];

        $artCache = [];
        $getDenoArt = function ($cdar, $fallback = '') use (&$artCache, $conexGsbase) {
            $fallback = trim((string)$fallback);
            if ($fallback !== '' && strpos($fallback, '|') !== 0) {
                return $fallback;
            }
            if ($cdar === '') return '';
            if (!isset($artCache[$cdar])) {
                if (count($artCache) < 20) {
                    $qArt = json_encode(['tabla' => 'articulos', 'campos' => '0 AR_DENO', 'preguntas' => [['0', '=', $cdar]]]);
                    $rArtRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qArt, true);
                    $rArt = json_decode($rArtRaw, true);
                    $deno = null;
                    if (is_array($rArt)) {
                        $deno = $rArt['AR_DENO'] ?? ($rArt[0]['AR_DENO'] ?? null);
                    }
                    $artCache[$cdar] = $deno ?: ($fallback ?: $cdar);
                } else {
                    $artCache[$cdar] = $fallback ?: $cdar;
                }
            }
            return $artCache[$cdar];
        };

        if (is_array($lnaRaw)) {
            foreach ($lnaRaw as $lin) {
                if (!is_array($lin) && is_object($lin)) {
                    $lin = (array)$lin;
                }
                if (!is_array($lin)) continue;

                $c0 = (string)($lin['c0'] ?? ($lin[0] ?? ''));
                $c1 = (float)($lin['c1'] ?? ($lin[1] ?? 0)); // uds
                $c2 = (float)($lin['c2'] ?? ($lin[2] ?? 0)); // pvp
                $c3 = (float)($lin['c3'] ?? ($lin[3] ?? 0)); // dto

                $descComodin = trim((string)($lin['c8'] ?? ($lin[8] ?? '')));
                $descExt     = trim((string)($lin['c6'] ?? ($lin[6] ?? '')));

                $desc = $descComodin !== '' ? $descComodin : $descExt;
                if (strpos($desc, '//') !== false) {
                    $parts = explode('//', $desc);
                    $desc = trim($parts[0]);
                }
                $denominacion = $getDenoArt($c0, $desc);
                if ($denominacion === '' || strpos($denominacion, '|') === 0) {
                    $denominacion = $c0;
                }

                $pneto = round($c2 - ($c2 * $c3 / 100), 3);
                $importe = round($pneto * $c1, 2);

                $c4 = (float)($lin['c4'] ?? ($lin[4] ?? 0));
                if ($importe == 0 && $c4 > 0) {
                    $importe = $c4;
                }

                $lineas[] = [
                    'cdar'            => $c0,
                    'denominacion'    => $denominacion,
                    'deno'            => $denominacion,
                    'uds'             => $c1,
                    'uds_servidas'    => 0,
                    'precio_neto_fmt' => number_format($pneto, 2, ',', '.') . ' €',
                    'neto_fmt'        => number_format($pneto, 2, ',', '.') . ' €',
                    'importe_fmt'     => number_format($importe, 2, ',', '.') . ' €',
                    'importe'         => $importe
                ];
            }
        }

        return response()->json(['ok' => true, 'lineas' => $lineas]);
    }

    /**
     * Pestaña 4: Obtiene la lista de documentos asociados al Futuro Cliente (dfclientes).
     */
    public function obtenerDocumentacion(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '') {
            return response()->json(['ok' => false, 'documentos' => []]);
        }
        if ($this->esAjeno($id)) {
            return $this->respuestaAjeno();
        }

        $conexGsbase = new ConexGsbase();
        $qDoc = json_encode([
            'tabla'     => 'dfclientes',
            'campos'    => '0 DU_DENO DU_FEC DU_AU DU_FCLI DU_NM',
            'preguntas' => [['DU_FCLI', '=', $id]]
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qDoc, true);
        $docs = json_decode($resRaw, true);

        // Normalizar resultado de gsBase:
        // Puede venir como:
        // 1) Lista de registros: [ 0 => [ 'id' => ..., 'DU_DENO' => ... ], 1 => [ ... ] ]
        // 2) Un solo registro asociativo: [ 'id' => ..., 'DU_DENO' => ..., '0' => ... ]
        // 3) Vacío o null
        if (is_array($docs) && !empty($docs)) {
            if (isset($docs[0]) && is_array($docs[0])) {
                // Ya es una lista de registros devuelta por gsBase
            } elseif (isset($docs['id']) || isset($docs['DU_DENO']) || isset($docs['DU_FEC']) || (isset($docs[0]) && !is_array($docs[0]))) {
                // Registro asociativo único devuelto por gsBase
                $docs = [$docs];
            } else {
                $docs = [];
            }
        } else {
            $docs = [];
        }

        $documentos = [];
        foreach ($docs as $d) {
            if (!is_array($d)) continue;
            $rawId = $d['id'] ?? ($d['0'] ?? '');
            $docId = is_scalar($rawId) ? (string)$rawId : '';
            $documentos[] = [
                'id'      => $docId,
                '0'       => $docId,
                'DU_DENO' => is_scalar($d['DU_DENO'] ?? null) ? (string)$d['DU_DENO'] : '',
                'DU_NM'   => is_scalar($d['DU_NM'] ?? null) ? (string)$d['DU_NM'] : '',
                'DU_FEC'  => is_scalar($d['DU_FEC'] ?? null) ? (string)$d['DU_FEC'] : '',
                'DU_AU'   => is_scalar($d['DU_AU'] ?? null) ? (string)$d['DU_AU'] : '',
                'DU_FCLI' => is_scalar($d['DU_FCLI'] ?? null) ? (string)$d['DU_FCLI'] : $id,
            ];
        }

        return response()->json([
            'ok'         => true,
            'documentos' => $documentos
        ]);
    }

    /**
     * Pestaña 4: Descarga o visualiza un documento adjunto de dfclientes.
     */
    public function descargarDocumento(Request $request, $id_fcli, $id_doc) {
        $id_fcli = trim((string)$id_fcli);
        $id_doc  = trim((string)$id_doc);
        if ($id_fcli === '' || $id_doc === '') {
            abort(404, 'Parámetros no válidos.');
        }
        if ($this->esAjeno($id_fcli)) {
            abort(403, self::AJENO);
        }

        $conexGsbase = new ConexGsbase();
        $qDoc = json_encode([
            'tabla'     => 'dfclientes',
            'campos'    => '0 DU_DENO DU_NM DU_TXT DU_FCLI',
            'preguntas' => [
                ['DU_FCLI', '=', $id_fcli],
                ['0', '=', $id_doc]
            ]
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qDoc, true);
        $res = $this->registroUnico(json_decode($resRaw, true));

        if (!$res) {
            // Reintento buscando solo por ID
            $qDoc2 = json_encode([
                'tabla'     => 'dfclientes',
                'campos'    => '0 DU_DENO DU_NM DU_TXT DU_FCLI',
                'preguntas' => [
                    ['0', '=', $id_doc]
                ]
            ]);
            $resRaw2 = $conexGsbase->request_gsBase('ws-web', 'a_select', $qDoc2, true);
            $res = $this->registroUnico(json_decode($resRaw2, true));
        }

        // El documento tiene que ser de ese futuro cliente (el reintento busca solo por su código)
        if (!$res || trim((string) ($res['DU_FCLI'] ?? '')) !== $id_fcli) {
            abort(404, 'Documento no encontrado.');
        }

        $deno = trim((string)($res['DU_DENO'] ?? ($res['DU_NM'] ?? 'documento')));
        $b64  = trim((string)($res['DU_TXT'] ?? ''));

        if ($b64 !== '') {
            $bin = base64_decode($b64);
            if ($bin !== false) {
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->buffer($bin) ?: 'application/octet-stream';

                return response($bin)
                    ->header('Content-Type', $mimeType)
                    ->header('Content-Disposition', 'inline; filename="' . addslashes($deno) . '"');
            }
        }

        // Si no está en DU_TXT, comprobar si existe en storage local
        $localPath = base_path() . '/storage/app/documental/eja/fclientes/' . $id_fcli . '_' . $deno;
        if (file_exists($localPath)) {
            return response()->file($localPath);
        }

        abort(404, 'El documento no contiene datos legibles.');
    }

    /**
     * Pestaña 4: Guarda o actualiza un documento en dfclientes.
     */
    public function guardarDocumento(Request $request) {
        $idDoc     = trim((string)$request->input('id_doc', ''));
        $idFcli    = trim((string)$request->input('id_fcli', ''));
        $denoDoc   = trim((string)$request->input('du_deno', ''));
        $autor     = (string) (Auth::user()->nombre ?? Auth::user()->name); // siempre el usuario: no se puede cambiar
        $fecha     = trim((string)$request->input('du_fec', date('d/m/Y')));

        if ($idFcli === '') {
            return response()->json(['ok' => false, 'msg' => 'Falta el código del lead.'], 400);
        }
        $esModificacion = $idDoc !== '' && $idDoc !== '.';
        if ($this->esAjeno($idFcli) || ($esModificacion && $this->documentoAjeno($idDoc))) {
            return $this->respuestaAjeno();
        }

        $contenidoB64 = '';
        if ($request->hasFile('fichero')) {
            $file = $request->file('fichero');
            $contenidoB64 = base64_encode(file_get_contents($file->getRealPath()));
            if ($denoDoc === '') {
                $denoDoc = $file->getClientOriginalName();
            }

            // Copia local por seguridad
            try {
                $destDir = base_path() . '/storage/app/documental/eja/fclientes';
                \Illuminate\Support\Facades\File::ensureDirectoryExists($destDir);
                copy($file->getRealPath(), $destDir . '/' . $idFcli . '_' . $denoDoc);
            } catch (\Exception $e) {
                // Silencioso si falla la copia local
            }
        }

        $payload = [
            'tabla'   => 'dfclientes',
            'DU_DENO' => $denoDoc,
            'DU_FEC'  => $fecha,
            'DU_AU'   => $autor,
            'DU_FCLI' => $idFcli
        ];

        if ($contenidoB64 !== '') {
            $payload['DU_TXT'] = $contenidoB64;
        }

        $conexGsbase = new ConexGsbase();
        if ($esModificacion) {
            $payload['ID'] = $idDoc;
            $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($payload), true);
        } else {
            $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($payload), true);
        }

        $res = json_decode($resRaw);
        if ($this->esRegistroGrabado($res) || (!is_object($res) && is_string($resRaw) && stripos($resRaw, 'ok') !== false)) {
            return response()->json(['ok' => true, 'msg' => $this->mensajeExitoGsbase($res, '¡Listo! Documento guardado.')]);
        }
        return response()->json(['ok' => false, 'msg' => $this->mensajeErrorGsbase($resRaw, 'No hemos podido guardar el documento.')], 500);
    }

    /**
     * Pestaña 4: Elimina un documento de dfclientes.
     */
    public function borrarDocumento(Request $request) {
        $idDoc = trim((string)$request->input('id_doc', ''));
        if ($idDoc === '') {
            return response()->json(['ok' => false, 'msg' => 'Falta el código del documento.'], 400);
        }
        if ($this->documentoAjeno($idDoc)) {
            return $this->respuestaAjeno();
        }

        $conexGsbase = new ConexGsbase();
        $payload = json_encode(['tabla' => 'dfclientes', 'ID' => $idDoc]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_delete', $payload, true);

        return response()->json(['ok' => true, 'msg' => 'Documento borrado.']);
    }

    /**
     * Obtiene las acciones comerciales / visitas de CRM para este futuro cliente (tabla visitas con VI_TIPC = 'F').
     * También busca en el grid FC_TRES / GR_VISITAS si existiesen datos previos en fclientes.
     */
    public function obtenerVisitasCrm(Request $request, $id) {
        $id = trim((string)$id);
        if ($id === '' || $id === '.') {
            return response()->json(['visitas' => []]);
        }
        if ($this->esAjeno($id)) {
            return $this->respuestaAjeno();
        }

        $conexGsbase = new ConexGsbase();
        $filtroEst  = trim((string) $request->input('estado', '')); // 'todas', 'pendientes', 'resueltas' o '', 'P', 'R', 'A'
        $filtroTipo = trim((string) $request->input('tipo_acc', ''));

        // Normalizar filtro estado
        if ($filtroEst === 'pendientes') $filtroEst = 'P';
        else if ($filtroEst === 'resueltas') $filtroEst = 'R';
        else if ($filtroEst === 'todas') $filtroEst = '';

        $preg = [['VI_CCL', '=', $id], ['VI_TIPC', '=', 'F']];
        if ($filtroEst !== '') {
            $preg[] = ['VI_EST', '=', $filtroEst];
        }

        $qVi = json_encode([
            'tabla'     => 'visitas',
            'campos'    => '0 VI_FEC VI_HORA VI_TPAC VI_TAREA VI_HORAS VI_KMS VI_DIETAS VI_PCON VI_OBS VI_INT VI_EST',
            'preguntas' => $preg,
            'orden'     => []
        ]);
        $resViRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qVi, TRUE);
        $resVi = json_decode($resViRaw, true);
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
            $obs = $vi['VI_OBS'] ?? '';
            if (is_array($obs)) {
                $obs = implode(' ', array_map(function ($x) { return is_array($x) ? implode(' ', $x) : (string) $x; }, $obs));
            }

            $visitas[] = [
                'id'       => $vi['id'] ?? ($vi['0'] ?? ''),
                'fecha'    => $vi['VI_FEC'] ?? '',
                'hora'     => $vi['VI_HORA'] ?? '',
                'tp'       => $tacc,
                'deno_acc' => $infoAx['deno'],
                'detalle'  => (string) $tarea,
                'horas'    => (string) ($vi['VI_HORAS'] ?? '0.00'),
                'km'       => (string) ($vi['VI_KMS'] ?? '0'),
                'dietas'   => (string) ($vi['VI_DIETAS'] ?? '0.00'),
                'contacto' => (string) ($vi['VI_PCON'] ?? ''),
                'obs'      => (string) $obs,
                'interes'  => $vi['VI_INT'] ?? 0,
                'estado'   => $vi['VI_EST'] ?? 'R',
            ];
        }

        // Si la tabla visitas no devuelve registros para este lead, comprobar si están en fclientes (FC_TRES)
        if (count($visitas) === 0) {
            $qFc = json_encode(['tabla' => 'fclientes', 'campos' => '0 FC_TRES GR_VISITAS', 'preguntas' => [['0', '=', $id]]]);
            $resFcRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $qFc, TRUE);
            $resFc = json_decode($resFcRaw, true);
            $regFc = isset($resFc['id']) ? $resFc : ($resFc[0] ?? null);
            if (is_array($regFc)) {
                // Revisar GR_VISITAS inyectado o FC_TRES
                $grRaw = $regFc['GR_VISITAS'] ?? [];
                if (!empty($grRaw) && is_array($grRaw)) {
                    foreach ($grRaw as $row) {
                        if (!is_array($row)) continue;
                        // Formato GR_VISITAS gsBase: [cdvi, fec, hora, tacc, deno_acc, tarea, pcon, interes, est, ...]
                        $est = $row[8] ?? 'R';
                        if ($filtroEst !== '' && $est !== $filtroEst) continue;
                        $visitas[] = [
                            'id'       => (string) ($row[0] ?? ''),
                            'fecha'    => (string) ($row[1] ?? ''),
                            'hora'     => (string) ($row[2] ?? ''),
                            'tp'       => (string) ($row[3] ?? ''),
                            'deno_acc' => (string) ($row[4] ?? ''),
                            'detalle'  => (string) ($row[5] ?? ''),
                            'horas'    => '0.00',
                            'km'       => '0',
                            'dietas'   => '0.00',
                            'contacto' => (string) ($row[6] ?? ''),
                            'obs'      => '',
                            'interes'  => $row[7] ?? 0,
                            'estado'   => $est,
                        ];
                    }
                }
                if (count($visitas) === 0 && !empty($regFc['FC_TRES'])) {
                    $tres = $this->normalizarArraySubcolumnas($regFc['FC_TRES'], 9);
                    foreach ($tres as $idx => $f) {
                        $est = $f[8] ?? 'R';
                        if ($filtroEst !== '' && $est !== $filtroEst) continue;
                        $visitas[] = [
                            'id'       => (string) ($idx + 1),
                            'fecha'    => (string) ($f[0] ?? ''),
                            'hora'     => (string) ($f[1] ?? ''),
                            'tp'       => (string) ($f[2] ?? ''),
                            'deno_acc' => '',
                            'detalle'  => (string) ($f[3] ?? ''),
                            'horas'    => (string) ($f[4] ?? '0.00'),
                            'km'       => (string) ($f[5] ?? '0'),
                            'dietas'   => (string) ($f[6] ?? '0.00'),
                            'contacto' => (string) ($f[7] ?? ''),
                            'obs'      => '',
                            'interes'  => 0,
                            'estado'   => $est,
                        ];
                    }
                }
            }
        }

        $lineasVisor = [];
        foreach ($visitas as $acc) {
            $fec = $acc['fecha'] ?? '';
            $hor = $acc['hora'] ?? '';
            $tp = $acc['tp'] ?? '';
            $desc = !empty($acc['deno_acc']) ? $acc['deno_acc'] : $tp;
            $det = $acc['detalle'] ?? '';
            $contac = $acc['contacto'] ?? '';
            $resul = $acc['obs'] ?? '';

            $lineasVisor[] = 'Fecha: ' . $fec . '   Hora: ' . $hor . '   Tipo: ' . $tp;
            if ($desc !== '') $lineasVisor[] = 'Descripcion: ' . $desc;
            if ($det !== '') $lineasVisor[] = 'Detalle: ' . $det;
            if ($contac !== '') $lineasVisor[] = 'Contacto: ' . $contac;
            if ($resul !== '') $lineasVisor[] = 'Resultado: ' . $resul;
            $lineasVisor[] = '--------------------------------------------------------------------------------';
        }
        $textoVisor = implode("\n", $lineasVisor);

        return response()->json([
            'visitas' => $visitas,
            'visor'   => $textoVisor
        ]);
    }

    /**
     * Archiva la acción comercial actual en tabla visitas (VI_TIPC='F') y programa la siguiente en fclientes (FC_FPA, FC_HPA, FC_PTP, FC_PDS).
     */
    public function archivarVisita(Request $request) {
        $id = trim((string)$request->input('id', ''));
        if ($id === '') {
            return response()->json(['ok' => false, 'msg' => 'Falta el código del lead.'], 400);
        }
        if ($this->esAjeno($id)) {
            return $this->respuestaAjeno();
        }

        $fecha      = trim((string)$request->input('fecha', date('d/m/Y')));
        $hora       = trim((string)$request->input('hora', date('H:i')));
        $tipo       = trim((string)$request->input('tipo', '00'));
        $detalle    = trim((string)$request->input('detalle', ''));
        $contacto   = trim((string)$request->input('contacto', ''));
        $horas      = trim((string)$request->input('horas', '0.00'));
        $kms        = trim((string)$request->input('km', '0'));
        $dietas     = trim((string)$request->input('dietas', '0.00'));
        $interes    = (int)$request->input('interes', 0);
        $resuelta   = trim((string)$request->input('resuelta', 'R')); // P, R, A

        $proxFecha  = trim((string)$request->input('prox_fecha', ''));
        $proxHora   = trim((string)$request->input('prox_hora', ''));
        $proxTipo   = trim((string)$request->input('prox_tipo', ''));
        $proxObs    = trim((string)$request->input('prox_obs', ''));

        $conexGsbase = new ConexGsbase();

        $q = json_encode([
            'tabla'     => 'fclientes',
            'campos'    => '0 FC_TRES FC_DENO FC_VEN',
            'preguntas' => [['0', '=', $id]]
        ]);
        $fcli = $this->registroUnico(json_decode($conexGsbase->request_gsBase('ws-web', 'a_select', $q, true), true));

        // 1. Grabar la acción archivada en la tabla visitas (VI_TIPC='F'), del vendedor que la hace
        //    o, si la archiva el administrador, del vendedor del lead: así sale en sus Visitas
        $dtVisita = [
            'tabla'     => 'visitas',
            'VI_TIPC'   => 'F',
            'VI_CCL'    => $id,
            'VI_VD'     => app(AmbitoVendedor::class)->vendedor() ?? trim((string) ($fcli['FC_VEN'] ?? '')),
            'VI_FEC'    => $fecha,
            'VI_HORA'   => $hora,
            'VI_TPAC'   => $tipo,
            'VI_TAREA'  => $detalle,
            'VI_HORAS'  => (float) $horas,
            'VI_KMS'    => (int) $kms,
            'VI_DIETAS' => (float) $dietas,
            'VI_PCON'   => $contacto,
            'VI_EST'    => $resuelta ?: 'R',
            'VI_INT'    => $interes,
            'VI_FRES'   => date('d/m/Y')
        ];
        $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($dtVisita), true);

        // 2. También mantener fclientes.FC_TRES actualizado como respaldo
        if ($fcli !== null) {
            $tresRaw = $fcli['FC_TRES'] ?? [];
            $tres = $this->normalizarArraySubcolumnas($tresRaw, 9);
            $tres[] = [
                $fecha,
                $hora,
                $tipo,
                $detalle,
                $horas,
                $kms,
                $dietas,
                $contacto,
                $resuelta ?: 'R'
            ];

            // 3. Grabar en fclientes actualizando FC_TRES y programando la próxima acción
            $upd = [
                'tabla'   => 'fclientes',
                'ID'      => $id,
                'FC_TRES' => $tres,
            ];
            // La próxima acción sólo se cambia si llega una nueva: un lead nunca se queda
            // sin próxima acción en gsBase (la nueva se pone en el formulario y se guarda)
            if ($proxFecha !== '' && $proxTipo !== '') {
                $upd += ['FC_FPA' => $proxFecha, 'FC_HPA' => $proxHora, 'FC_PTP' => $proxTipo, 'FC_PDS' => $proxObs];
            }
            $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($upd), true);
        }

        return response()->json(['ok' => true, 'msg' => 'Acción archivada.']);
    }

    /**
     * Generación de listados oficiales de Futuros Clientes (fc_lis1 a fc_lis3, fc_carta, fc_etiq, fc_visitas).
     */
    public function generarListadoFClientes(Request $request) {
        $tipoListado = $request->input('tipo_listado', 'fc_lis1');
        $fDesdeCod   = trim((string)$request->input('desde_cod', ''));
        $fHastaCod   = trim((string)$request->input('hasta_cod', ''));
        $fDeno       = trim((string)$request->input('deno', ''));
        $fPob        = trim((string)$request->input('pob', ''));
        // Un vendedor solo lista lo suyo, pida el vendedor que pida
        $fVen        = app(AmbitoVendedor::class)->vendedor() ?? trim((string)$request->input('vendedor', ''));
        // gsBase solo filtra por fecha si va como dd\mm\aaaa; una fecha no válida no filtra
        $fDesdeFec   = FechaGsbase::paraPregunta((string)$request->input('desde_fecha', '')) ?? '';
        $fHastaFec   = FechaGsbase::paraPregunta((string)$request->input('hasta_fecha', '')) ?? '';

        $preguntas = [];
        if ($fDesdeCod !== '') {
            $preguntas[] = ['0', '>=', $fDesdeCod];
        }
        if ($fHastaCod !== '') {
            $preguntas[] = ['0', '<=', $fHastaCod];
        }
        if ($fDeno !== '') {
            $preguntas[] = ['FC_DENO', 'contiene', $fDeno];
        }
        if ($fPob !== '') {
            $preguntas[] = ['FC_POB', 'contiene', $fPob];
        }
        if ($fVen !== '') {
            $preguntas[] = ['FC_VEN', '=', $fVen];
        }
        if ($fDesdeFec !== '') {
            $preguntas[] = ['FC_FPA', '>=', $fDesdeFec];
        }
        if ($fHastaFec !== '') {
            $preguntas[] = ['FC_FPA', '<=', $fHastaFec];
        }

        $conexGsbase = new ConexGsbase();
        $q = json_encode([
            'tabla'     => 'fclientes',
            'campos'    => '0 FC_DENO FC_CPA FC_DOM FC_CDP FC_POB FC_PROV FC_TEL FC_EMA FC_VEN FC_FPA FC_HPA FC_PTP FC_PDS FC_AEX FC_CCL',
            'preguntas' => $preguntas
        ]);
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        $registros = json_decode($resRaw, true);

        if (!is_array($registros)) {
            $registros = [];
        } elseif (isset($registros['id'])) {
            $registros = [$registros]; // un solo registro: gsBase lo da como objeto
        }

        // Ordenar alfabéticamente por denominación o código
        usort($registros, function($a, $b) {
            return strcmp($a['FC_DENO'] ?? '', $b['FC_DENO'] ?? '');
        });

        $titulos = [
            'fc_lis1'    => 'Listado General de Futuros Clientes',
            'fc_lis2'    => 'Lista de Acciones Comerciales Programadas',
            'fc_lis3'    => 'Lista de Futuros Clientes por Vendedor / Consultor',
            'fc_etiq'    => 'Etiquetas de Envío de Futuros Clientes',
            'fc_carta'   => 'Documento Carta para Futuros Clientes',
            'fc_visitas' => 'Partes de Visitas y Seguimiento Comercial'
        ];

        return response()->json([
            'ok'           => true,
            'tipo_listado' => $tipoListado,
            'titulo'       => $titulos[$tipoListado] ?? 'Listado de Futuros Clientes',
            'total'        => count($registros),
            'registros'    => $registros
        ]);
    }

    /**
     * Descarga la plantilla oficial Excel de Futuros Clientes.
     */
    public function descargarPlantillaXlsx() {
        $ruta = storage_path('app/plantillas/Plantilla_Importacion_Futuros_Clientes.xlsx');
        if (!file_exists($ruta)) {
            abort(404, 'Plantilla no encontrada.');
        }
        return response()->download(
            $ruta,
            'Plantilla_Importacion_Futuros_Clientes.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    /**
     * Lector nativo de archivos .xlsx sin dependencias externas.
     */
    private function parsearXlsxNativo($archivoPath, $numColumnasEsperadas = 20) {
        $zip = new ZipArchive();
        if ($zip->open($archivoPath) !== true) {
            return [];
        }

        $sharedStrings = [];
        $xmlStrings = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlStrings !== false) {
            $sxml = simplexml_load_string($xmlStrings);
            if ($sxml) {
                foreach ($sxml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string)$si->t;
                    } elseif (isset($si->r)) {
                        $txt = '';
                        foreach ($si->r as $r) {
                            $txt .= (string)$r->t;
                        }
                        $sharedStrings[] = $txt;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $sxmlSheet = simplexml_load_string($sheetXml);
        if (!$sxmlSheet || !isset($sxmlSheet->sheetData)) {
            return [];
        }

        $filas = [];
        foreach ($sxmlSheet->sheetData->row as $row) {
            $filaArray = [];
            foreach ($row->c as $c) {
                $ref = (string)$c['r'];
                preg_match('/^([A-Z]+)(\d+)$/', $ref, $m);
                $colLetters = $m[1] ?? 'A';
                $colIdx = 0;
                for ($i = 0; $i < strlen($colLetters); $i++) {
                    $colIdx = $colIdx * 26 + (ord($colLetters[$i]) - 64);
                }
                $colIdx -= 1;

                $tipo = (string)$c['t'];
                $val = isset($c->v) ? (string)$c->v : '';
                if ($tipo === 's' && isset($sharedStrings[(int)$val])) {
                    $val = $sharedStrings[(int)$val];
                }

                $filaArray[$colIdx] = trim($val);
            }

            if (!empty($filaArray)) {
                $maxCol = max(array_keys($filaArray));
                $limite = max($maxCol + 1, $numColumnasEsperadas);
                $normalizada = [];
                for ($j = 0; $j < $limite; $j++) {
                    $normalizada[$j] = $filaArray[$j] ?? '';
                }
                $filas[] = $normalizada;
            }
        }
        return $filas;
    }

    /**
     * Importador masivo desde archivo Excel .xlsx.
     */
    public function importarXlsx(Request $request) {
        $camposPlantilla = [
            '0', 'FC_DENO', 'FC_NOM', 'FC_DOM', 'FC_CDP', 'FC_POB', 'FC_PROV',
            'FC_PAIS', 'FC_TEL', 'FC_CIF', 'FC_EMA', 'FC_OBS', 'FC_TPIVA',
            'FC_FPAG', 'FC_DTO', 'FC_CPA', 'FC_ORI', 'FC_TIPO', 'FC_CCL', 'FC_VEN'
        ];
        $numCols = count($camposPlantilla);
        $modo = $request->input('modo', 'preview');

        if ($modo === 'preview') {
            if (!$request->hasFile('archivo_xlsx')) {
                return response()->json(['ok' => false, 'msg' => 'Elige un archivo .xlsx.'], 400);
            }
            $filas = $this->parsearXlsxNativo($request->file('archivo_xlsx')->getRealPath(), $numCols);

            if (count($filas) <= 1) {
                return response()->json(['ok' => false, 'msg' => 'El archivo no tiene filas que importar.'], 400);
            }

            $preview = [];
            for ($i = 1; $i < min(6, count($filas)); $i++) {
                $fila = $filas[$i];
                $preview[] = [
                    'codigo'        => $fila[0] ?? '',
                    'denominacion'  => $fila[1] ?? '',
                    'nombre_com'    => $fila[2] ?? '',
                    'poblacion'     => $fila[5] ?? '',
                    'telefono'      => $fila[8] ?? '',
                    'email'         => $fila[10] ?? '',
                    'contacto'      => $fila[15] ?? ''
                ];
            }

            return response()->json([
                'ok'            => true,
                'total_filas'   => count($filas) - 1,
                'preview'       => $preview,
                'campos'        => $camposPlantilla
            ]);
        }

        // Modo ejecución de importación
        if (!$request->hasFile('archivo_xlsx')) {
            return response()->json(['ok' => false, 'msg' => 'No nos ha llegado el archivo. Prueba a subirlo otra vez.'], 400);
        }
        $filas = $this->parsearXlsxNativo($request->file('archivo_xlsx')->getRealPath(), $numCols);
        $conexGsbase = new ConexGsbase();
        $importados = 0;
        $errores = [];

        for ($i = 1; $i < count($filas); $i++) {
            $f = $filas[$i];
            $deno = trim($f[1] ?? '');
            if ($deno === '') {
                continue;
            }

            $payload = [
                'tabla'    => 'fclientes',
                'FC_DENO'  => $deno,
                'FC_NOM'   => trim($f[2] ?? ''),
                'FC_DOM'   => trim($f[3] ?? ''),
                'FC_CDP'   => trim($f[4] ?? ''),
                'FC_POB'   => trim($f[5] ?? ''),
                'FC_PROV'  => trim($f[6] ?? ''),
                'FC_CDPA'  => trim($f[7] ?? ''),
                'FC_TEL'   => trim($f[8] ?? ''),
                'FC_CIF'   => trim($f[9] ?? ''),
                'FC_EMA'   => trim($f[10] ?? ''),
                'FC_OBS'   => !empty($f[11]) ? [['c0' => trim($f[11])]] : [],
                'FC_TPIVA' => is_numeric($f[12] ?? '') ? (int)$f[12] : 0,
                'FC_FPAG'  => trim($f[13] ?? ''),
                'FC_DTO'   => is_numeric($f[14] ?? '') ? (float)$f[14] : 0,
                'FC_CPA'   => trim($f[15] ?? ''),
                'FC_ORI'   => trim($f[16] ?? ''),
                'FC_TIPO'  => trim($f[17] ?? ''),
                'FC_VEN'   => app(AmbitoVendedor::class)->vendedor() ?? trim($f[19] ?? ''), // un vendedor, siempre el suyo
                'FC_FCR'   => date('d/m/Y')
            ];

            $cod = trim($f[0] ?? '');
            if ($cod !== '' && $cod !== '.') {
                $payload['id'] = $cod;
            }

            $insRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($payload), true);
            $ins = json_decode($insRaw);

            if (is_object($ins) && isset($ins->id)) {
                $importados++;
            } else {
                $errores[] = "Fila $i ($deno): " . substr($insRaw, 0, 100);
            }
        }

        return response()->json([
            'ok'         => true,
            'importados' => $importados,
            'errores'    => $errores
        ]);
    }

    /**
     * Búsqueda clave ajena compatible.
     */
    public function fkFClientes(Request $request) {
        $q = json_encode([
            'tabla'     => 'fclientes',
            'campos'    => '0 FC_DENO FC_POB FC_TEL FC_EMA',
            'preguntas' => app(AmbitoVendedor::class)->restringir('fclientes', [])
        ]);
        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_select', $q, true);
        return response($resRaw)->header('Content-Type', 'application/json');
    }
}
