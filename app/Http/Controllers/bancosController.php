<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\bancosRequest;
use App\Auth\ConexGsbase;

class bancosController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Convierte un texto multilínea en array de líneas ['c0' => linea] para gsBase.
     */
    private function textoMultilineaAGsBase($texto)
    {
        $texto = (string) ($texto ?? '');
        if (trim($texto) === '') {
            return [];
        }
        $lineas = preg_split("/\r\n|\n|\r/", $texto);
        $res = [];
        foreach ($lineas as $linea) {
            $res[] = ['c0' => (string) $linea];
        }
        return $res;
    }

    /**
     * Normaliza un grid (JSON string o array) a formato [['c0' => ..., 'c1' => ...]]
     * ajustado exactamente al número de subcolumnas del esquema Dcts.
     */
    private function normalizarGridSubcolumnas($grid, $numSubcols)
    {
        if (empty($grid)) {
            return [];
        }
        if (is_string($grid)) {
            $dec = json_decode($grid, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return [];
            }
            $grid = $dec;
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
                    $val = is_array($col) ? json_encode($col) : (string) $col;
                    if (is_string($k) && str_starts_with($k, 'c')) {
                        $filaDict[$k] = $val;
                    } else {
                        $filaDict['c' . $colIdx] = $val;
                        $colIdx++;
                    }
                }
            } elseif (is_string($fila) || is_numeric($fila)) {
                $filaDict['c0'] = (string) $fila;
            }

            if (!empty($filaDict)) {
                $filtered = [];
                for ($i = 0; $i < $numSubcols; $i++) {
                    $filtered['c' . $i] = $filaDict['c' . $i] ?? '';
                }
                $res[] = $filtered;
            }
        }
        return $res;
    }

    /**
     * Prepara el payload completo de los 26 campos de la tabla bancos para gsBase.
     */
    private function prepararDatosBanco(Request $request, $esInsercion = false)
    {
        $ba_tipo = strtoupper(trim((string) $request->input('BA_TIPO', 'B')));
        if (!in_array($ba_tipo, ['B', 'C'], true)) {
            $ba_tipo = 'B';
        }

        $ba_mtd = strtoupper(trim((string) $request->input('BA_MTD', 'S')));
        if (!in_array($ba_mtd, ['S', 'N'], true)) {
            $ba_mtd = 'S';
        }

        $ba_ries = $request->input('BA_RIES');
        $ba_ries = ($ba_ries !== null && $ba_ries !== '') ? (float) $ba_ries : 0.0;

        $ba_sie = $request->input('BA_SIE');
        $ba_sie = ($ba_sie !== null && $ba_sie !== '') ? (float) $ba_sie : 0.0;

        $datos = [
            'tabla'   => 'bancos',
            'BA_DENO' => trim((string) $request->input('BA_DENO', '')),
            'BA_DOM'  => trim((string) $request->input('BA_DOM', '')),
            'BA_POB'  => trim((string) $request->input('BA_POB', '')),
            'BA_PROV' => trim((string) $request->input('BA_PROV', '')),
            'BA_CDP'  => trim((string) $request->input('BA_CDP', '')),
            'BA_TEL'  => trim((string) $request->input('BA_TEL', '')),
            'BA_FAX'  => trim((string) $request->input('BA_FAX', '')),
            'BA_EMA'  => trim((string) $request->input('BA_EMA', '')),
            'BA_IBAN' => strtoupper(trim((string) $request->input('BA_IBAN', ''))),
            'BA_COD'  => trim((string) $request->input('BA_COD', '')),
            'BA_OFI'  => trim((string) $request->input('BA_OFI', '')),
            'BA_DC'   => trim((string) $request->input('BA_DC', '')),
            'BA_CUEN' => trim((string) $request->input('BA_CUEN', '')),
            'BA_SWI'  => strtoupper(trim((string) $request->input('BA_SWI', ''))),
            'BA_RIES' => $ba_ries,
            'BA_TIPO' => $ba_tipo,
            'BA_MTD'  => $ba_mtd,
            'BA_SIE'  => $ba_sie,

            // Textos multilínea (num_subcols = 1)
            'BA_OBS'  => $this->textoMultilineaAGsBase($request->input('BA_OBS', '')),
            'BA_FPAG' => $this->textoMultilineaAGsBase($request->input('BA_FPAG', '')),
            'BA_FTAL' => $this->textoMultilineaAGsBase($request->input('BA_FTAL', '')),

            // Rejillas / Grids normalizadas según 01_schema_dcts/tablas/bancos.json
            'BA_CON'  => $this->normalizarGridSubcolumnas($request->input('BA_CON'), 4),
            'BA_LDTO' => $this->normalizarGridSubcolumnas($request->input('BA_LDTO'), 2),
            'BA_COND' => $this->normalizarGridSubcolumnas($request->input('BA_COND'), 4),
            'BA_CTAS' => $this->normalizarGridSubcolumnas($request->input('BA_CTAS'), 1),
            'BA_PREF' => $this->normalizarGridSubcolumnas($request->input('BA_PREF'), 2),
        ];

        $id = trim((string) $request->input('id', ''));
        if ($id !== '') {
            if ($esInsercion && ctype_digit($id) && strlen($id) < 2) {
                $id = str_pad($id, 2, '0', STR_PAD_LEFT);
            }
            $datos['ID'] = $id;
        }

        return $datos;
    }

    /**
     * Formatea la respuesta de gsBase para devolverla limpia en withInput().
     */
    private function formatearRespuestaBanco($res)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                if (in_array($clave, ['BA_OBS', 'BA_FPAG', 'BA_FTAL'], true)) {
                    $lineas = [];
                    foreach ((array) $valor as $elem) {
                        if (is_array($elem)) {
                            $lineas[] = $elem['c0'] ?? implode(' ', $elem);
                        } elseif (is_object($elem)) {
                            $lineas[] = $elem->c0 ?? '';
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
     * Muestra la ficha de Nuestros Bancos (export_ay_obras/03_ventanas_gspgs/ventanas/bancos.json).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/bancos');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.bancos', compact('valor_inicial'));
    }

    /**
     * Inserta un nuevo registro de Banco / Caja en gsBase.
     */
    public function insertarBancos(bancosRequest $request)
    {
        $datos = $this->prepararDatosBanco($request, true);

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = json_decode($resRaw, true);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Banco/Caja guardado satisfactoriamente.');
            $formatted = $this->formatearRespuestaBanco($res);
            return redirect(session()->get('ruta_origen', '/bancos'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar el banco/caja. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/bancos'))->withInput();
    }

    /**
     * Actualiza un registro existente de Banco / Caja en gsBase.
     */
    public function actualizarBancos(bancosRequest $request)
    {
        $id = trim((string) $request->input('id', ''));
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del banco. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/bancos'));
        }

        $datos = $this->prepararDatosBanco($request, false);
        $datos['ID'] = $id;

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = json_decode($resRaw, true);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Banco/Caja actualizado satisfactoriamente.');
            $formatted = $this->formatearRespuestaBanco($res);
            return redirect(session()->get('ruta_origen', '/bancos'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar el banco/caja. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/bancos'))->withInput();
    }

    /**
     * Elimina un registro de Banco / Caja en gsBase.
     */
    public function borrarBancos(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código del banco. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/bancos'));
        }

        $datos = [
            'tabla' => 'bancos',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Banco/Caja eliminado satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar el banco/caja. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/bancos'));
    }

    /**
     * Vista de Bancos abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkBancos(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/bancos');
        return view('layouts.fk_bancos');
    }
}
