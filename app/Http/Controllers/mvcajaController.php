<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\mvcajaRequest;
use App\Auth\ConexGsbase;

class mvcajaController extends Controller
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
     * Normaliza códigos numéricos con ceros a la izquierda según longitud Dcts.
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
     * Formatea la respuesta de gsBase para flashear en withInput().
     */
    private function formatearRespuestaMvcaja($res, Request $request = null)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }

        // Asegurar denominaciones de banco origen y destino para la vista
        if (empty($res['MV_BAO_DENO']) && !empty($res['MV_BOD'])) {
            $res['MV_BAO_DENO'] = trim((string) $res['MV_BOD']);
        }
        if (empty($res['MV_BAD_DENO']) && !empty($res['MV_BDD'])) {
            $res['MV_BAD_DENO'] = trim((string) $res['MV_BDD']);
        }
        if ($request !== null) {
            foreach (['MV_BAO_DENO', 'MV_BAD_DENO'] as $campo) {
                if ((!isset($res[$campo]) || trim((string) $res[$campo]) === '') && trim((string) $request->input($campo, '')) !== '') {
                    $res[$campo] = trim((string) $request->input($campo, ''));
                }
            }
        }

        return $res;
    }

    /**
     * Muestra la vista Movimientos Caja/Bancos.
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/mvcaja');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.mvcaja', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo movimiento Caja/Banco en gsBase.
     */
    public function insertarMvcaja(mvcajaRequest $request)
    {
        $mvBao = $this->normalizarCodigo($request->input('MV_BAO', ''), 2);
        $mvBad = $this->normalizarCodigo($request->input('MV_BAD', ''), 2);

        if ($mvBao !== '' && $mvBao === $mvBad) {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('error', 'El Banco/Caja Origen y el Banco/Caja Destino no pueden ser el mismo.');
            return redirect(session()->get('ruta_origen', '/mvcaja'))->withInput();
        }

        $datos = [
            'tabla'   => 'mvcaja',
            'MV_FEC'  => trim((string) $request->input('MV_FEC', '')),
            'MV_DCTO' => trim((string) $request->input('MV_DCTO', '')),
            'MV_CTO'  => trim((string) $request->input('MV_CTO', '')),
            'MV_IMPO' => round((float) $request->input('MV_IMPO', 0), 2),
            'MV_BAO'  => $mvBao,
            'MV_BAD'  => $mvBad,
            'MV_CTB'  => trim((string) $request->input('MV_CTB', '')),
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Movimiento nº ' . $res['id'] . ' guardado satisfactoriamente.');
            $formatted = $this->formatearRespuestaMvcaja($res, $request);
            return redirect(session()->get('ruta_origen', '/mvcaja'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al guardar el movimiento. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/mvcaja'))->withInput();
    }

    /**
     * Actualiza un movimiento Caja/Banco existente en gsBase.
     */
    public function actualizarMvcaja(mvcajaRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del movimiento. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/mvcaja'));
        }

        $mvBao = $this->normalizarCodigo($request->input('MV_BAO', ''), 2);
        $mvBad = $this->normalizarCodigo($request->input('MV_BAD', ''), 2);

        if ($mvBao !== '' && $mvBao === $mvBad) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'El Banco/Caja Origen y el Banco/Caja Destino no pueden ser el mismo.');
            return redirect(session()->get('ruta_origen', '/mvcaja'))->withInput();
        }

        $datos = [
            'tabla'   => 'mvcaja',
            'ID'      => $id,
            'MV_FEC'  => trim((string) $request->input('MV_FEC', '')),
            'MV_DCTO' => trim((string) $request->input('MV_DCTO', '')),
            'MV_CTO'  => trim((string) $request->input('MV_CTO', '')),
            'MV_IMPO' => round((float) $request->input('MV_IMPO', 0), 2),
            'MV_BAO'  => $mvBao,
            'MV_BAD'  => $mvBad,
            'MV_CTB'  => trim((string) $request->input('MV_CTB', '')),
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), true);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res[0]) && is_array($res[0])) {
            $res = $res[0];
        }

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Movimiento nº ' . $res['id'] . ' actualizado satisfactoriamente.');
            $formatted = $this->formatearRespuestaMvcaja($res, $request);
            return redirect(session()->get('ruta_origen', '/mvcaja'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? trim($resRaw)
            : 'Hubo un problema al actualizar el movimiento. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/mvcaja'))->withInput();
    }

    /**
     * Elimina un movimiento validando regla_borra (MV_CTB = S bloquea borrado).
     */
    public function borrarMvcaja(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del movimiento. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/mvcaja'));
        }

        $conexGsbase = new ConexGsbase();

        // Validar regla_borra: MV_CTB,=,S
        $regs = $this->selectGsBase($conexGsbase, 'mvcaja', 'MV_CTB', [['0', '=', $id]]);
        if (count($regs) > 0 && trim((string) ($regs[0]['MV_CTB'] ?? '')) === 'S') {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'No puede eliminar el movimiento nº ' . $id . ' porque ya está contabilizado.');
            return redirect(session()->get('ruta_origen', '/mvcaja') . '?id=' . urlencode($id));
        }

        $datos = json_encode(['tabla' => 'mvcaja', 'ID' => $id]);
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', $datos, true);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Movimiento nº ' . $id . ' eliminado satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar el movimiento. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/mvcaja'));
    }

    /**
     * Vista en modo Clave Ajena.
     */
    public function fkMvcaja(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/mvcaja');
        return view('layouts.fk_mvcaja');
    }
}
