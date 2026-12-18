<?php

namespace App\Http\Controllers;

use App\Services\B2bDatos;
use App\Services\ClienteActivo;
use Illuminate\Http\Request;

/** B2B: Mis pedidos del cliente activo (lista, detalle e impresión). Sin crear ni editar. */
class PedidosController extends Controller
{
    /** grupo => [texto, clase del badge] */
    public const GRUPOS = [
        'realizado' => ['Realizado', 'bg-secondary'],
        'parcial' => ['Parcialmente servido', 'bg-warning text-dark'],
        'servido' => ['Servido', 'bg-success'],
    ];

    public function index(Request $request, ClienteActivo $activo, B2bDatos $datos)
    {
        $cliente = $activo->actual();
        $estado = array_key_exists((string) $request->query('estado'), self::GRUPOS) ? (string) $request->query('estado') : null;
        $desde = B2bDatos::leerFecha((string) $request->query('desde', ''));
        $hasta = B2bDatos::leerFecha((string) $request->query('hasta', ''));

        $pedidos = [];
        $demo = false;
        if ($cliente) {
            ['filas' => $todos, 'demo' => $demo] = $datos->pedidos($cliente['codigo']);
            $pedidos = B2bDatos::filtrarPedidos($todos, $estado, $desde, $hasta);
        }

        return view('b2b.pedidos', [
            'cliente' => $cliente,
            'pedidos' => $pedidos,
            'demo' => $demo,
            'grupos' => self::GRUPOS,
            'estado' => $estado,
            'desde' => $desde?->format('d/m/Y') ?? '',
            'hasta' => $hasta?->format('d/m/Y') ?? '',
        ]);
    }

    public function show(string $id, ClienteActivo $activo, B2bDatos $datos)
    {
        $cliente = $activo->actual();
        if (!$cliente) {
            return redirect('/pedidos');
        }
        $pedido = $datos->pedido($cliente['codigo'], $id);
        if ($pedido === null) {
            return response()->view('b2b.aviso', [
                'icono' => 'bi-search',
                'titulo' => 'Pedido no encontrado',
                'texto' => 'Ese pedido no está entre los de este cliente.',
                'enlace' => url('/pedidos'),
                'textoEnlace' => 'Volver a Mis pedidos',
            ], 404);
        }

        return view('b2b.pedido', ['cliente' => $cliente, 'pedido' => $pedido, 'demo' => $pedido['demo']]);
    }
}
