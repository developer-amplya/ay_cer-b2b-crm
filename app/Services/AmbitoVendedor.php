<?php

namespace App\Services;

use App\Auth\ConexGsbase;
use Illuminate\Support\Facades\Auth;

/**
 * Qué registros puede ver y tocar el usuario conectado (fase 1, decisión D3).
 *
 * Un vendedor (cod_vendedor de dos dígitos) solo sus visitas (VI_VD) y sus futuros clientes (FC_VEN);
 * el administrador ('XX') todo. Las demás tablas no se filtran.
 */
class AmbitoVendedor
{
    /** Campo de gsBase con el vendedor de cada tabla restringida. */
    private const CAMPOS = [
        'visitas' => 'VI_VD',
        'fclientes' => 'FC_VEN',
    ];

    /**
     * Código del vendedor al que se restringe, o null si el usuario es administrador.
     * Un usuario sin rol no debería existir (el login lo rechaza): si aparece, no ve nada.
     */
    public function vendedor(): ?string
    {
        $user = Auth::user();
        if ($user && ($user->es_admin ?? false)) {
            return null;
        }
        if ($user && ($user->es_vendedor ?? false)) {
            return (string) $user->cod_vendedor;
        }
        abort(403, 'Tu usuario no tiene un vendedor asignado en la gestión.');
    }

    public function campoVendedor(string $tabla): ?string
    {
        return self::CAMPOS[$tabla] ?? null;
    }

    /** Pregunta de gsBase que restringe $tabla al vendedor; null si no hay que restringir. */
    public function filtro(string $tabla): ?array
    {
        $campo = $this->campoVendedor($tabla);
        if ($campo === null) {
            return null;
        }
        $vendedor = $this->vendedor();

        return $vendedor === null ? null : [$campo, '=', $vendedor];
    }

    /** Las preguntas de una consulta a $tabla con el filtro del vendedor añadido (si toca). */
    public function restringir(string $tabla, array $preguntas): array
    {
        $filtro = $this->filtro($tabla);
        if ($filtro !== null) {
            $preguntas[] = $filtro;
        }

        return $preguntas;
    }

    /** ¿El registro $id de $tabla es del vendedor? Siempre sí para el administrador y en tablas sin restringir. */
    public function puedeVer(string $tabla, string $id): bool
    {
        $filtro = $this->filtro($tabla);
        if ($filtro === null) {
            return true;
        }
        $q = json_encode(['tabla' => $tabla, 'campos' => '0 ' . $filtro[0], 'preguntas' => [['0', '=', $id]]]);
        $res = json_decode((string) (new ConexGsbase())->request_gsBase('ws-web', 'a_select', $q, true), true);
        $registro = is_array($res) && isset($res['id']) ? $res : (is_array($res) ? ($res[0] ?? null) : null);

        return is_array($registro)
            && (string) ($registro['id'] ?? '') === $id
            && trim((string) ($registro[$filtro[0]] ?? '')) === $filtro[2];
    }
}
