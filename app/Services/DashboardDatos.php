<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Datos del panel de inicio (fase 4): un método por gráfico.
 */
class DashboardDatos
{
    private const MESES = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    /** Cifras simuladas de los últimos 6 meses (D6: aún no hay datos reales). */
    private const OPORTUNIDADES = [8, 11, 9, 14, 12, 16];
    private const VISITAS = [5, 7, 6, 9, 8, 11];

    public function __construct(private B2bDatos $datos, private B2bDemo $demo)
    {
    }

    /**
     * Pedidos por estado entre dos fechas: los del cliente activo (reales o de ejemplo); sin cliente, los de
     * ejemplo si config b2b.demo está activo, y si no, todo a cero.
     *
     * @return array{realizado: int, parcial: int, servido: int, demo: bool}
     */
    public function pedidosPorEstado(?array $cliente, Carbon $desde, Carbon $hasta): array
    {
        if ($cliente) {
            ['filas' => $pedidos, 'demo' => $demo] = $this->datos->pedidos($cliente['codigo']);
        } else {
            $demo = (bool) config('b2b.demo');
            $pedidos = $demo ? $this->demo->pedidos() : [];
        }
        $cuenta = ['realizado' => 0, 'parcial' => 0, 'servido' => 0];
        foreach (B2bDatos::filtrarPedidos($pedidos, null, $desde, $hasta) as $p) {
            $cuenta[$p['grupo']]++;
        }

        return $cuenta + ['demo' => $demo];
    }

    /** @return array{meses: list<string>, oportunidades: list<int>, visitas: list<int>, demo: true} */
    public function oportunidadesYVisitas(): array
    {
        $meses = [];
        for ($i = 5; $i >= 0; $i--) {
            $meses[] = self::MESES[Carbon::today()->startOfMonth()->subMonths($i)->month - 1];
        }

        return ['meses' => $meses, 'oportunidades' => self::OPORTUNIDADES, 'visitas' => self::VISITAS, 'demo' => true];
    }
}
