<?php

namespace App\Http\Controllers;

use App\Services\ClienteActivo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Elegir el cliente activo del B2B desde la barra superior. */
class B2bClienteController extends Controller
{
    public function lista(ClienteActivo $activo): JsonResponse
    {
        return response()->json($activo->cartera());
    }

    public function fijar(Request $request, ClienteActivo $activo): JsonResponse
    {
        if (!$activo->fijar((string) $request->input('codigo', ''))) {
            return response()->json(['error' => 'Ese cliente no es de tu cartera.'], 403);
        }

        return response()->json(['ok' => true, 'cliente' => $activo->actual()]);
    }

    public function quitar(ClienteActivo $activo): JsonResponse
    {
        $activo->quitar();

        return response()->json(['ok' => true]);
    }
}
