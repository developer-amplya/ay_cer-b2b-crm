<?php

namespace App\Http\Controllers;

use App\Services\B2bDatos;
use App\Services\B2bGsbase;
use App\Services\ClienteActivo;
use Illuminate\Http\Request;

/** B2B: consulta de stock disponible. No exige cliente activo; si lo hay, se manda como usuario. */
class StockController extends Controller
{
    public function index(Request $request, ClienteActivo $activo, B2bDatos $datos)
    {
        $texto = (string) $request->query('texto', '');
        $tonos = $request->boolean('tonos');
        $buscado = B2bGsbase::limpiarBusqueda($texto) !== '';

        ['filas' => $articulos, 'demo' => $demo] = $buscado
            ? $datos->stock($texto, $tonos, $activo->actual()['codigo'] ?? '')
            : ['filas' => [], 'demo' => false];

        return view('b2b.stock', compact('texto', 'tonos', 'buscado', 'articulos', 'demo'));
    }
}
