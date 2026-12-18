<?php

namespace App\Http\Controllers;

/** Opciones del B2B que ya están en el menú pero aún no están hechas. */
class ProximamenteController extends Controller
{
    /** sección => [título, icono de Bootstrap Icons] */
    private const SECCIONES = [
        'catalogo' => ['Catálogo', 'bi-grid-3x3-gap'],
        'ofertas' => ['Ofertas', 'bi-tags'],
        'vencimientos' => ['Vencimientos y facturas', 'bi-receipt'],
        'estadisticas' => ['Estadísticas', 'bi-bar-chart'],
    ];

    public function show(string $seccion)
    {
        abort_unless(isset(self::SECCIONES[$seccion]), 404);
        [$titulo, $icono] = self::SECCIONES[$seccion];

        return view('b2b.proximamente', compact('titulo', 'icono'));
    }
}
