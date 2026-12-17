<?php

namespace Tests\Unit;

use App\Services\FechaGsbase;
use PHPUnit\Framework\TestCase;

/**
 * En las preguntas de a_select, gsBase solo trata el valor como fecha si va como dd\mm\aaaa
 * (con barra invertida); dd/mm/aaaa lo compara como texto y no encuentra nada.
 */
class FechaGsbaseTest extends TestCase
{
    public function test_pasa_dd_mm_aaaa_a_barras_invertidas(): void
    {
        $this->assertSame('11\\12\\2026', FechaGsbase::paraPregunta('11/12/2026'));
    }

    public function test_completa_dia_y_mes_de_una_cifra_y_quita_espacios(): void
    {
        $this->assertSame('01\\02\\2026', FechaGsbase::paraPregunta(' 1/2/2026 '));
    }

    /** @dataProvider fechasNoValidas */
    #[\PHPUnit\Framework\Attributes\DataProvider('fechasNoValidas')]
    public function test_lo_que_no_es_una_fecha_valida_da_null(string $fecha): void
    {
        $this->assertNull(FechaGsbase::paraPregunta($fecha));
    }

    public static function fechasNoValidas(): array
    {
        return [
            'vacía' => [''],
            'texto' => ['hola'],
            'no existe' => ['31/02/2026'],
            'año corto' => ['11/12/26'],
            'formato ISO' => ['2026-12-11'],
            'ya invertida' => ['11\\12\\2026'],
        ];
    }
}
