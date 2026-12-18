<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Datos del B2B para las pantallas: los reales de gsBase y, si gsBase no devuelve nada y config b2b.demo
 * está activo, los de ejemplo (marcados con demo = true para que la vista lo avise).
 */
class B2bDatos
{
    /** Artículo comodín de gsBase: si es lo único que devuelve el stock, cuenta como vacío. */
    private const COMODIN = '0000000';

    public function __construct(private B2bGsbase $gsbase, private B2bDemo $demo)
    {
    }

    private function hayDemo(): bool
    {
        return (bool) config('b2b.demo');
    }

    /** @return array{filas: list<array>, demo: bool} */
    public function pedidos(string $cliente): array
    {
        $reales = $this->gsbase->pedidos($cliente);
        if ($reales !== [] || !$this->hayDemo()) {
            return ['filas' => $reales, 'demo' => false];
        }

        return ['filas' => $this->demo->pedidos(), 'demo' => true];
    }

    /**
     * Detalle del pedido + ['demo' => bool], o null si no existe o no es de ese cliente. Un pedido que gsBase
     * marca como ajeno («Hack») nunca se sustituye por uno de ejemplo.
     */
    public function pedido(string $cliente, string $id): ?array
    {
        $real = $this->gsbase->pedido($cliente, $id);
        if ($real === false) {
            return null;
        }
        if ($real !== null) {
            return $real + ['demo' => false];
        }
        $ejemplo = $this->hayDemo() ? $this->demo->pedido($id) : null;

        return $ejemplo === null ? null : $ejemplo + ['demo' => true];
    }

    /** @return array{filas: list<array>, demo: bool} */
    public function stock(string $texto, bool $porTonos, string $usuario): array
    {
        if (B2bGsbase::limpiarBusqueda($texto) === '') {
            return ['filas' => [], 'demo' => false];
        }
        $reales = array_values(array_filter(
            $this->gsbase->stock($texto, $porTonos, $usuario),
            fn ($a) => $a['codigo'] !== self::COMODIN
        ));
        if ($reales !== [] || !$this->hayDemo()) {
            return ['filas' => $reales, 'demo' => false];
        }

        return ['filas' => $this->demo->stock(B2bGsbase::limpiarBusqueda($texto)), 'demo' => true];
    }

    /**
     * Pedidos del grupo indicado y entre las dos fechas (inclusive). Un pedido con fecha que no se puede
     * leer se queda: mejor de más que esconder un pedido.
     */
    public static function filtrarPedidos(array $pedidos, ?string $grupo, ?Carbon $desde, ?Carbon $hasta): array
    {
        return array_values(array_filter($pedidos, function ($p) use ($grupo, $desde, $hasta) {
            if ($grupo !== null && ($p['grupo'] ?? '') !== $grupo) {
                return false;
            }
            $fecha = self::leerFecha((string) ($p['fecha'] ?? ''));
            if ($fecha === null) {
                return true;
            }

            return !($desde && $fecha->lt($desde->copy()->startOfDay())) && !($hasta && $fecha->gt($hasta->copy()->startOfDay()));
        }));
    }

    /** dd/mm/aaaa, dd-mm-aaaa o dd/mm/aa → fecha; cualquier otra cosa → null. */
    public static function leerFecha(string $texto): ?Carbon
    {
        if (!preg_match('#^(\d{1,2})[/-](\d{1,2})[/-](\d{2}|\d{4})$#', trim($texto), $m)) {
            return null;
        }
        $anio = strlen($m[3]) === 2 ? 2000 + (int) $m[3] : (int) $m[3];
        if (!checkdate((int) $m[2], (int) $m[1], $anio)) {
            return null;
        }

        return Carbon::create($anio, (int) $m[2], (int) $m[1])->startOfDay();
    }
}
