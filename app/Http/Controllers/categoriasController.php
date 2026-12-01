<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\categoriasRequest;
use App\Auth\ConexGsbase;

class categoriasController extends Controller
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
     * Decodifica con tolerancia a juegos de caracteres mixtos de gsBase.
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
     * Normaliza código con ceros a la izquierda cuando es numérico.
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
     * Normaliza valor decimal (formato "2" de gsBase).
     */
    private function normalizarDecimal($valor)
    {
        $str = trim(str_replace(',', '.', (string) $valor));
        if ($str === '' || !is_numeric($str)) {
            return '0.00';
        }
        return number_format((float) $str, 2, '.', '');
    }

    /**
     * Parsea CAT_LNA (12 filas posicionales x 3 subcolumnas: Cod/Ar [%], Precio/Hora [2], Coste/Hora [2]).
     */
    private function parseGridLna($jsonRaw)
    {
        $filas = json_decode((string) $jsonRaw, true);
        if (!is_array($filas)) {
            return [];
        }
        $tieneDatos = false;
        $out = [];
        for ($i = 0; $i < 12; $i++) {
            $fila = isset($filas[$i]) && is_array($filas[$i]) ? $filas[$i] : [];
            $cod = trim((string) ($fila[0] ?? $fila['c0'] ?? ''));
            if ($cod !== '' && ctype_digit($cod) && strlen($cod) < 6) {
                $cod = str_pad($cod, 6, '0', STR_PAD_LEFT);
            }
            $cod = substr($cod, 0, 6);
            $precio = $this->normalizarDecimal($fila[1] ?? $fila['c1'] ?? '0');
            $coste  = $this->normalizarDecimal($fila[2] ?? $fila['c2'] ?? '0');

            if ($cod !== '' || (float) $precio != 0.0 || (float) $coste != 0.0) {
                $tieneDatos = true;
            }
            $out[] = [
                'c0' => $cod,
                'c1' => $precio,
                'c2' => $coste,
            ];
        }
        return $tieneDatos ? $out : [];
    }

    /**
     * Parsea CAT_DES (2 filas posicionales: Desayuno, Comida x 3 subcolumnas: L-V, Sábados, Domingos [2]).
     */
    private function parseGridDes($jsonRaw)
    {
        $filas = json_decode((string) $jsonRaw, true);
        if (!is_array($filas)) {
            return [];
        }
        $tieneDatos = false;
        $out = [];
        for ($i = 0; $i < 2; $i++) {
            $fila = isset($filas[$i]) && is_array($filas[$i]) ? $filas[$i] : [];
            $lv  = $this->normalizarDecimal($fila[0] ?? $fila['c0'] ?? '0');
            $sab = $this->normalizarDecimal($fila[1] ?? $fila['c1'] ?? '0');
            $dom = $this->normalizarDecimal($fila[2] ?? $fila['c2'] ?? '0');

            if ((float) $lv != 0.0 || (float) $sab != 0.0 || (float) $dom != 0.0) {
                $tieneDatos = true;
            }
            $out[] = [
                'c0' => $lv,
                'c1' => $sab,
                'c2' => $dom,
            ];
        }
        return $tieneDatos ? $out : [];
    }

    /**
     * Normaliza la respuesta devuelta por gsBase para flashear en withInput().
     */
    private function formatearRespuestaCategoria($res, Request $request = null)
    {
        $res = (array) $res;
        foreach ($res as $clave => $valor) {
            if (is_array($valor) || is_object($valor)) {
                $res[$clave] = json_encode($valor);
            }
        }

        if (isset($res['CAT_LNA']) && is_string($res['CAT_LNA'])) {
            $res['CAT_LNA_JSON'] = $res['CAT_LNA'];
        } elseif ($request !== null) {
            $res['CAT_LNA_JSON'] = (string) $request->input('CAT_LNA_JSON', '[]');
        }

        if (isset($res['CAT_DES']) && is_string($res['CAT_DES'])) {
            $res['CAT_DES_JSON'] = $res['CAT_DES'];
        } elseif ($request !== null) {
            $res['CAT_DES_JSON'] = (string) $request->input('CAT_DES_JSON', '[]');
        }

        return $res;
    }

    /**
     * Muestra la ficha de Categorías Profesionales (export_ay_obras/03_ventanas_gspgs/ventanas/categorias.json).
     */
    public function index(Request $request)
    {
        $request->session()->put('ruta_origen', '/categorias');
        $valor_inicial = trim((string) $request->input('id', ''));
        return view('layouts.categorias', compact('valor_inicial'));
    }

    /**
     * Inserta una nueva Categoría Profesional en gsBase.
     */
    public function insertarCategorias(categoriasRequest $request)
    {
        $id       = $this->normalizarCodigo($request->input('id', ''), 2);
        $cat_deno = trim((string) $request->input('CAT_DENO', ''));
        $cat_spri = strtoupper(trim((string) $request->input('CAT_SPRI', 'N')));
        if ($cat_spri !== 'S') {
            $cat_spri = 'N';
        }

        $datos = [
            'tabla'    => 'categorias',
            'CAT_DENO' => $cat_deno,
            'CAT_LNA'  => $this->parseGridLna($request->input('CAT_LNA_JSON', '[]')),
            'CAT_DES'  => $this->parseGridDes($request->input('CAT_DES_JSON', '[]')),
            'CAT_SPRI' => $cat_spri,
        ];

        if ($id !== '') {
            $datos['ID'] = $id;
        }

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_insert', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Categoría profesional guardada satisfactoriamente.');
            $formatted = $this->formatearRespuestaCategoria($res, $request);
            return redirect(session()->get('ruta_origen', '/categorias'))->withInput($formatted);
        }

        $request->session()->put('accion', 'insertar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al guardar la categoría profesional. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/categorias'))->withInput();
    }

    /**
     * Actualiza una Categoría Profesional existente en gsBase.
     */
    public function actualizarCategorias(categoriasRequest $request)
    {
        $id       = trim((string) $request->input('id', ''));
        $cat_deno = trim((string) $request->input('CAT_DENO', ''));
        $cat_spri = strtoupper(trim((string) $request->input('CAT_SPRI', 'N')));
        if ($cat_spri !== 'S') {
            $cat_spri = 'N';
        }

        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la categoría profesional. Imposible realizar la modificación.');
            return redirect(session()->get('ruta_origen', '/categorias'));
        }

        $datos = [
            'tabla'    => 'categorias',
            'ID'       => $id,
            'CAT_DENO' => $cat_deno,
            'CAT_LNA'  => $this->parseGridLna($request->input('CAT_LNA_JSON', '[]')),
            'CAT_DES'  => $this->parseGridDes($request->input('CAT_DES_JSON', '[]')),
            'CAT_SPRI' => $cat_spri,
        ];

        $conexGsbase = new ConexGsbase();
        $resRaw = $conexGsbase->request_gsBase('ws-web', 'a_update', json_encode($datos), TRUE);
        $res = $this->jsonDecodeGsBase($resRaw);

        if (is_array($res) && isset($res['id'])) {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('message', 'Categoría profesional actualizada satisfactoriamente.');
            $formatted = $this->formatearRespuestaCategoria($res, $request);
            return redirect(session()->get('ruta_origen', '/categorias'))->withInput($formatted);
        }

        $request->session()->put('accion', 'actualizar');
        $errorMsg = (is_string($resRaw) && trim($resRaw) !== '' && trim($resRaw) !== '-2')
            ? $resRaw
            : 'Hubo un problema al actualizar la categoría profesional. Inténtelo otra vez.';
        $request->session()->flash('error', $errorMsg);
        return redirect(session()->get('ruta_origen', '/categorias'))->withInput();
    }

    /**
     * Elimina una Categoría Profesional en gsBase.
     */
    public function borrarCategorias(Request $request, $id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            $request->session()->flash('error', 'No se está enviando el código de la categoría profesional. Imposible realizar el borrado.');
            return redirect(session()->get('ruta_origen', '/categorias'));
        }

        $datos = [
            'tabla' => 'categorias',
            'ID'    => $id,
        ];

        $conexGsbase = new ConexGsbase();
        $res = $conexGsbase->request_gsBase('ws-web', 'a_delete', json_encode($datos), TRUE);

        if (trim((string) $res) === 'ok') {
            $request->session()->put('accion', 'insertar');
            $request->session()->flash('message', 'Categoría profesional eliminada satisfactoriamente.');
        } else {
            $request->session()->put('accion', 'actualizar');
            $request->session()->flash('error', 'Hubo un problema al eliminar la categoría profesional. Inténtelo otra vez.');
        }

        return redirect(session()->get('ruta_origen', '/categorias'));
    }

    /**
     * Vista de Categorías Profesionales abierta en modo Clave Ajena desde otro formulario.
     */
    public function fkCategorias(Request $request)
    {
        $request->session()->put('ruta_origen', '/clave_ajena/categorias');
        return view('layouts.fk_categorias');
    }
}
