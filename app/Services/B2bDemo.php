<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Datos de ejemplo del portal B2B para la beta (config b2b.demo): siempre los mismos, con las fechas
 * contadas desde hoy para que el panel del mes actual tenga pedidos. Mismos tipos que B2bGsbase.
 */
class B2bDemo
{
    /** Días hacia atrás de cada pedido de ejemplo. */
    private const DIAS = [0, 1, 2, 4, 6, 9, 15, 22, 30, 41, 55, 70];

    private const ESTADOS = ['Pendiente', 'Parcialmente servido', 'Servido'];

    /** Catálogo de ejemplo: [código, nombre, tono/calibre, unidades, precio m², kg por m²]. */
    private const CATALOGO = [
        ['GR6060BE', 'Gres porcelánico Arena 60x60 beige', 'T2/C1', '1840', 18.90, 22.0],
        ['GR6060GR', 'Gres porcelánico Arena 60x60 gris', 'T1/C2', '960', 18.90, 22.0],
        ['GR120BL', 'Porcelánico Marmol Calacatta 120x120 pulido', 'T3/C1', '312', 42.50, 26.5],
        ['GR120NE', 'Porcelánico Marquina 120x120 negro pulido', 'T1/C1', '148', 44.00, 26.5],
        ['GR3060BL', 'Pasta blanca Nordic 30x60 blanco mate', 'T1/C3', '2650', 12.40, 15.0],
        ['GR3060RT', 'Pasta blanca Nordic 30x60 relieve tile', 'T2/C3', '780', 13.90, 15.5],
        ['GR2012MD', 'Porcelánico madera Roble 20x120 natural', 'T4/C2', '1320', 24.80, 21.0],
        ['GR2012NG', 'Porcelánico madera Nogal 20x120', 'T2/C2', '540', 24.80, 21.0],
        ['GR4545TE', 'Gres rústico Terra 45x45 cotto', 'T5/C1', '2210', 9.75, 19.0],
        ['GR3333AN', 'Gres rústico Anticato 33x33', 'T1/C1', '0', 8.60, 18.0],
        ['EX6060AN', 'Porcelánico exterior Piedra 60x60 antideslizante', 'T2/C2', '1105', 21.30, 23.0],
        ['EX4590PI', 'Porcelánico exterior Pizarra 45x90 C3', 'T1/C3', '430', 26.10, 24.0],
        ['HD7575CE', 'Porcelánico Cemento 75x75 hidráulico', 'T3/C2', '690', 23.40, 24.5],
        ['HD2020DE', 'Hidráulico decorado Sevilla 20x20', 'T1/C1', '3600', 29.90, 17.0],
        ['MZ3030VI', 'Mosaico vítreo Mar 30x30 malla', 'T2/C1', '210', 34.00, 9.0],
        ['RV2560BR', 'Revestimiento Brillo 25x60 blanco', 'T1/C2', '4120', 10.20, 14.0],
        ['RV2575MT', 'Revestimiento Metro 7,5x15 biselado', 'T2/C1', '2875', 15.60, 13.5],
        ['RV3090LI', 'Revestimiento Lino 30x90 rectificado', 'T3/C2', '1015', 17.80, 16.0],
        ['RD0860BE', 'Rodapié porcelánico Arena 8x60 beige', 'T2/C1', '5200', 4.20, 2.0],
        ['RD0860GR', 'Rodapié porcelánico Arena 8x60 gris', 'T1/C2', '3100', 4.20, 2.0],
        ['PE3360BO', 'Peldaño porcelánico Boston 33x60 con nariz', 'T2/C2', '640', 19.50, 6.5],
        ['GR8080TR', 'Porcelánico Travertino 80x80 apomazado', 'T4/C1', '820', 31.20, 25.0],
        ['GR6012ST', 'Porcelánico Statuario 60x120 mate', 'T1/C2', '470', 36.70, 26.0],
        ['GR1010ZE', 'Gres Zellige 10x10 esmaltado verde', 'T6/C1', '1580', 38.40, 15.0],
        ['GR6060CO', 'Porcelánico Concrete 60x60 lappato', 'T2/C3', '1270', 20.60, 22.5],
    ];

    /** @return list<array> Pedidos de ejemplo (tipo Pedido de B2bGsbase). */
    public function pedidos(): array
    {
        $pedidos = [];
        foreach (self::DIAS as $i => $dias) {
            $detalle = $this->detalle($i);
            $estado = self::ESTADOS[$i % 3];
            $pedidos[] = [
                'numero' => $detalle['numero'],
                'fecha' => Carbon::today()->subDays($dias)->format('d/m/Y'),
                'estado' => $estado,
                'grupo' => B2bGsbase::grupoEstado($estado),
                'importe' => $detalle['total']['importe'],
                'peso' => $detalle['total']['peso'],
            ];
        }

        return $pedidos;
    }

    /** Detalle (tipo Detalle de B2bGsbase) de un pedido de ejemplo, o null si no es de ellos. */
    public function pedido(string $id): ?array
    {
        $i = array_search($id, array_map(fn ($n) => $this->numero($n), array_keys(self::DIAS)), true);

        return $i === false ? null : $this->detalle($i);
    }

    /** @return list<array> Artículos de ejemplo cuyo código o nombre contiene el texto (tipo Articulo). */
    public function stock(string $texto): array
    {
        $buscado = self::normalizar($texto);
        if ($buscado === '') {
            return [];
        }
        $articulos = [];
        foreach (self::CATALOGO as $i => [$codigo, $nombre, $tono, $unidades]) {
            if (str_contains(self::normalizar($codigo . ' ' . $nombre), $buscado)) {
                $articulos[] = ['codigo' => $codigo, 'nombre' => $nombre, 'ean' => sprintf('84%011d', 3100000 + $i * 7919),
                    'tono' => $tono, 'unidades' => $unidades];
            }
        }

        return $articulos;
    }

    private function numero(int $i): string
    {
        return sprintf('D26%03d', $i + 1);
    }

    private function detalle(int $i): array
    {
        $lineas = [];
        $total = ['importe' => 0.0, 'peso' => 0.0];
        for ($l = 0; $l < 3 + $i % 3; $l++) {
            [$codigo, $nombre, , , $precio, $kg] = self::CATALOGO[($i * 4 + $l * 7) % count(self::CATALOGO)];
            $m2 = 21.6 * (1 + ($i + $l) % 4);   // múltiplos de un palé pequeño
            $importe = round($m2 * $precio, 2);
            $peso = round($m2 * $kg, 2);
            $lineas[] = [
                'codigo' => $codigo, 'descripcion' => $nombre, 'cantidad' => number_format($m2, 2, '.', ''),
                'precio' => number_format($precio, 2, '.', ''), 'dto' => '0', 'palets' => '0',
                'cajas' => (string) (int) round($m2 / 1.44), 'piezas' => '0', 'importe' => $importe, 'peso' => $peso,
            ];
            $total['importe'] += $importe;
            $total['peso'] += $peso;
        }
        $total = ['importe' => round($total['importe'], 2), 'peso' => round($total['peso'], 2)];

        return [
            'numero' => $this->numero($i),
            'comentario' => "Pedido de ejemplo para la demostración.\nEntrega en obra por la mañana.",
            'lineas' => $lineas,
            'total' => $total,
        ];
    }

    private static function normalizar(string $texto): string
    {
        return trim(mb_strtolower(Str::ascii($texto)));
    }
}
