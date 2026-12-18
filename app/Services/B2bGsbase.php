<?php

namespace App\Services;

use App\Auth\ConexGsbase;

/**
 * Portal B2B dentro del CRM: llamadas a la ventana web_client de gsBase (la misma que usaba el portal
 * B2B de ay_cer) y parseo de sus respuestas de texto.
 *
 * Una respuesta vacía o con error de gsBase cuenta como «sin datos»: nunca revienta la pantalla.
 *
 * Tipos que devuelve:
 *   Cliente  = {codigo, nombre}
 *   Pedido   = {numero, fecha, estado, grupo: realizado|parcial|servido, importe: float, peso: float}
 *   Detalle  = {numero, comentario, lineas: [{codigo, descripcion, cantidad, precio, dto, palets, cajas,
 *               piezas, importe: float, peso: float}], total: {importe: float, peso: float}}
 *   Articulo = {codigo, nombre, ean, tono, unidades}
 */
class B2bGsbase
{
    /** Signos que el portal B2B quitaba de las búsquedas antes de mandarlas a gsBase. */
    private const SIGNOS = ['#', '&', ';', '!', '"', '$', '%', "'", '(', ')', '*', '+', ',', '-', '.', '/', ':',
        '<', '=', '>', '?', '[', '\\', ']', '^', '_', '`', '{', '|', '}', '~'];

    /** Respuesta de web_client, o '' si vino vacía o con error. */
    protected function llamar(string $accion, string $argumento): string
    {
        $r = (string) (new ConexGsbase())->request_gsBase('web_client', $accion, $argumento, false);

        return in_array($r, ['-1', '-2'], true) ? '' : $r;
    }

    /** @return list<array{codigo: string, nombre: string}> */
    public function clientes(?string $vendedor): array
    {
        $clientes = [];
        foreach (explode("\t", $this->llamar('a_listacli_web', $vendedor ?? '')) as $fila) {
            [$codigo, $nombre] = array_pad(explode(';', $fila, 2), 2, '');
            $codigo = trim($codigo);
            if ($codigo === '' || str_starts_with(strtoupper($codigo), 'COMERS')) {
                continue;
            }
            $clientes[] = ['codigo' => $codigo, 'nombre' => trim($nombre)];
        }

        return $clientes;
    }

    /** @return list<array> Pedidos del cliente (sin la fila de totales). */
    public function pedidos(string $cliente): array
    {
        $pedidos = [];
        foreach (explode("\t", $this->llamar('a_pedidos_web', $cliente)) as $fila) {
            $c = array_map('trim', explode(',', $fila));
            if (trim($fila) === '' || ($c[1] ?? '') === '') {
                continue;
            }
            $pedidos[] = [
                'numero' => $c[0],
                'fecha' => $c[1],
                'estado' => $c[2] ?? '',
                'grupo' => self::grupoEstado($c[2] ?? ''),
                'importe' => (float) ($c[3] ?? 0),
                'peso' => (float) ($c[4] ?? 0),
            ];
        }

        return $pedidos;
    }

    /**
     * Detalle de un pedido del cliente: false si gsBase dice que no es suyo («Hack»), null si no hay nada.
     */
    public function pedido(string $cliente, string $id): array|false|null
    {
        $r = $this->llamar('a_ver_pedidos_web', "{$cliente};{$id};");
        if (trim($r) === 'Hack') {
            return false;
        }
        if (trim($r) === '') {
            return null;
        }

        $trozos = explode("\t", $r);
        $comentario = str_replace('#', "\n", trim(array_shift($trozos)));
        $lineas = [];
        $total = ['importe' => 0.0, 'peso' => 0.0];
        foreach ($trozos as $trozo) {
            if (trim($trozo) === '' || trim($trozo) === ',') {
                continue;
            }
            $c = array_map('trim', explode(',', $trozo));
            if ($c[0] === '') {
                $total = ['importe' => (float) ($c[8] ?? 0), 'peso' => (float) ($c[9] ?? 0)];
                continue;
            }
            $lineas[] = [
                'codigo' => $c[0], 'descripcion' => $c[1] ?? '', 'cantidad' => $c[2] ?? '0',
                'precio' => $c[3] ?? '0', 'dto' => $c[4] ?? '0', 'palets' => $c[5] ?? '0',
                'cajas' => $c[6] ?? '0', 'piezas' => $c[7] ?? '0',
                'importe' => (float) ($c[8] ?? 0), 'peso' => (float) ($c[9] ?? 0),
            ];
        }

        return ['numero' => $id, 'comentario' => $comentario, 'lineas' => $lineas, 'total' => $total];
    }

    /** @return list<array{codigo: string, nombre: string, ean: string, tono: string, unidades: string}> */
    public function stock(string $texto, bool $porTonos, string $usuario): array
    {
        $texto = self::limpiarBusqueda($texto);
        if ($texto === '') {
            return [];
        }
        $r = $this->llamar('a_stock_disponible', json_encode([
            'consulta_web' => $texto,
            'parametro' => $porTonos ? 0 : 1,
            'usuario' => $usuario,
        ], JSON_UNESCAPED_UNICODE));

        $articulos = [];
        foreach (explode("\n", $r) as $linea) {
            $c = array_map('trim', explode("\t", $linea, 6));
            if (trim($linea) === '' || count($c) < 4) {
                continue;
            }
            $articulos[] = ['codigo' => $c[0], 'nombre' => $c[1], 'ean' => $c[2], 'tono' => $c[3], 'unidades' => $c[4] ?? '0'];
        }

        return $articulos;
    }

    /** Estado de gsBase → uno de los tres del panel. */
    public static function grupoEstado(string $estado): string
    {
        $e = mb_strtolower($estado);
        if (str_contains($e, 'parcial')) {
            return 'parcial';
        }

        return str_contains($e, 'servid') ? 'servido' : 'realizado';
    }

    public static function limpiarBusqueda(string $texto): string
    {
        return trim(str_replace(self::SIGNOS, '', $texto));
    }
}
