<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * El listado de visitas filtra por fecha mandando a gsBase dd\mm\aaaa, que es como
 * a_select reconoce que el valor es una fecha. Con dd/mm/aaaa no salía nada.
 */
class ListadoVisitasFechasTest extends TestCase
{
    use GsbaseFalso;

    private const VISITAS = [
        ['id' => '00000', 'VI_VD' => '', 'VI_FEC' => '', 'VI_EST' => 'P'],
        ['id' => '00001', 'VI_VD' => '01', 'VI_FEC' => '30/11/2026', 'VI_EST' => 'P'],
        ['id' => '00002', 'VI_VD' => '01', 'VI_FEC' => '11/12/2026', 'VI_EST' => 'P'],
        ['id' => '00003', 'VI_VD' => '01', 'VI_FEC' => '18/12/2026', 'VI_EST' => 'P'],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->arrancarGsbaseFalso([
            'ejercicios' => [['Ejercicio A', 'EJA']], 'cod_vendedor' => 'XX',
            'tablas' => ['visitas' => self::VISITAS],
        ]);
        $this->loginGsbase()->assertRedirect('/inicio');
    }

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function idsDelListado(array $filtros): array
    {
        $datos = $this->post('/visitas/listado', $filtros)->assertOk()->json();
        return array_column($datos['registros'] ?? $datos, 'id');
    }

    public function test_manda_las_fechas_con_barra_invertida(): void
    {
        $this->post('/visitas/listado', ['desde_fec' => '01/12/2026', 'hasta_fec' => '17/12/2026'])->assertOk();

        $peticiones = (string) file_get_contents($this->ficheroPeticionesGsbase());
        $this->assertStringContainsString('["VI_FEC",">=","01\\\\12\\\\2026"]', $peticiones);
        $this->assertStringContainsString('["VI_FEC","<=","17\\\\12\\\\2026"]', $peticiones);
    }

    public function test_el_rango_saca_solo_las_visitas_de_esas_fechas(): void
    {
        $this->assertSame(['00002'], $this->idsDelListado(['desde_fec' => '01/12/2026', 'hasta_fec' => '17/12/2026']));
        $this->assertSame(['00002'], $this->idsDelListado(['desde_fec' => '11/12/2026', 'hasta_fec' => '11/12/2026']));
        $this->assertSame([], $this->idsDelListado(['desde_fec' => '12/12/2026', 'hasta_fec' => '17/12/2026']));
    }

    public function test_una_fecha_no_valida_no_filtra(): void
    {
        $this->post('/visitas/listado', ['desde_fec' => '31/02/2026', 'hasta_fec' => ''])->assertOk();

        $this->assertStringNotContainsString('["VI_FEC"', (string) file_get_contents($this->ficheroPeticionesGsbase()));
    }
}
