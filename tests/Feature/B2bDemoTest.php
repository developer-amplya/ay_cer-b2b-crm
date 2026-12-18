<?php

namespace Tests\Feature;

use App\Services\B2bDatos;
use App\Services\B2bDemo;
use Carbon\Carbon;
use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Datos de ejemplo del B2B (B2B_DEMO) y la decisión real / ejemplo de B2bDatos.
 */
class B2bDemoTest extends TestCase
{
    use GsbaseFalso;

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function conectar(array $webClient = []): B2bDatos
    {
        $this->arrancarGsbaseFalso(['ejercicios' => [['Ejercicio A', 'EJA']], 'web_client' => $webClient]);
        $this->loginGsbase()->assertRedirect('/inicio');

        return app(B2bDatos::class);
    }

    public function test_demo_apagado_por_defecto(): void
    {
        $this->assertFalse(config('b2b.demo'));
    }

    public function test_demo_tiene_doce_pedidos_cuatro_por_grupo_y_siempre_los_mismos(): void
    {
        $demo = new B2bDemo();
        $p = $demo->pedidos();

        $this->assertCount(12, $p);
        $this->assertSame('D26001', $p[0]['numero']);
        $this->assertSame(Carbon::today()->format('d/m/Y'), $p[0]['fecha']);
        $grupos = array_count_values(array_column($p, 'grupo'));
        $this->assertSame(['realizado' => 4, 'parcial' => 4, 'servido' => 4], array_merge(['realizado' => 0, 'parcial' => 0, 'servido' => 0], $grupos));
        $this->assertSame($p, (new B2bDemo())->pedidos());
        foreach ($p as $pedido) {
            $this->assertGreaterThan(0, $pedido['importe']);
            $this->assertGreaterThan(0, $pedido['peso']);
        }
    }

    public function test_demo_detalle_suma_sus_lineas(): void
    {
        $d = (new B2bDemo())->pedido('D26003');

        $this->assertSame('D26003', $d['numero']);
        $this->assertGreaterThanOrEqual(3, count($d['lineas']));
        $this->assertEqualsWithDelta(array_sum(array_column($d['lineas'], 'importe')), $d['total']['importe'], 0.001);
        $this->assertEqualsWithDelta(array_sum(array_column($d['lineas'], 'peso')), $d['total']['peso'], 0.001);
        $this->assertNull((new B2bDemo())->pedido('P999'));
    }

    public function test_demo_stock_busca_sin_acentos_ni_mayusculas(): void
    {
        $demo = new B2bDemo();
        $s = $demo->stock('PORCELANICO');

        $this->assertNotEmpty($s);
        foreach ($s as $a) {
            $this->assertStringContainsString('porcelanico', mb_strtolower(\Illuminate\Support\Str::ascii($a['codigo'] . ' ' . $a['nombre'])));
        }
        $this->assertSame([], $demo->stock(''));
        $this->assertGreaterThanOrEqual(20, count($demo->stock('a')));
    }

    public function test_datos_usa_los_reales_cuando_hay(): void
    {
        config(['b2b.demo' => true]);
        $datos = $this->conectar(['a_pedidos_web' => ['ES00018' => 'P001,01/12/2026,Servido,10,5,x']]);

        $r = $datos->pedidos('ES00018');

        $this->assertFalse($r['demo']);
        $this->assertCount(1, $r['filas']);
    }

    public function test_datos_usa_el_ejemplo_si_gsbase_no_trae_nada_y_demo_activo(): void
    {
        config(['b2b.demo' => true]);
        $r = $this->conectar()->pedidos('ES00018');

        $this->assertTrue($r['demo']);
        $this->assertCount(12, $r['filas']);
    }

    public function test_datos_vacio_si_demo_apagado(): void
    {
        config(['b2b.demo' => false]);
        $r = $this->conectar()->pedidos('ES00018');

        $this->assertSame(['filas' => [], 'demo' => false], $r);
    }

    public function test_detalle_de_ejemplo_marcado(): void
    {
        config(['b2b.demo' => true]);
        $d = $this->conectar()->pedido('ES00018', 'D26001');

        $this->assertTrue($d['demo']);
        $this->assertSame('D26001', $d['numero']);
    }

    public function test_pedido_ajeno_nunca_cae_en_el_ejemplo(): void
    {
        config(['b2b.demo' => true]);
        $datos = $this->conectar(['a_ver_pedidos_web' => ['ES00018;D26001;' => 'Hack']]);

        $this->assertNull($datos->pedido('ES00018', 'D26001'));
    }

    public function test_stock_solo_comodin_cuenta_como_vacio(): void
    {
        config(['b2b.demo' => true]);
        $datos = $this->conectar(['a_stock_disponible' => ['gres' => "0000000\tARTICULO COMODIN\t\t\t0.0"]]);

        $r = $datos->stock('gres', false, '');

        $this->assertTrue($r['demo']);
        $this->assertNotEmpty($r['filas']);
        $this->assertNotContains('0000000', array_column($r['filas'], 'codigo'));
    }

    public function test_stock_sin_texto_util_no_trae_nada(): void
    {
        config(['b2b.demo' => true]);
        $this->assertSame(['filas' => [], 'demo' => false], $this->conectar()->stock(';%', false, ''));
    }

    public function test_filtrar_por_grupo_y_fechas(): void
    {
        $p = [
            ['numero' => 'A', 'fecha' => '01/12/2026', 'grupo' => 'servido'],
            ['numero' => 'B', 'fecha' => '15/12/2026', 'grupo' => 'servido'],
            ['numero' => 'C', 'fecha' => '10/12/2026', 'grupo' => 'parcial'],
            ['numero' => 'D', 'fecha' => '30-11-2026', 'grupo' => 'servido'],
            ['numero' => 'E', 'fecha' => 'sin fecha', 'grupo' => 'servido'],
            ['numero' => 'F', 'fecha' => '10/12/26', 'grupo' => 'servido'],
        ];
        $desde = Carbon::create(2026, 12, 1);
        $hasta = Carbon::create(2026, 12, 10);

        $this->assertSame(['A', 'E', 'F'], array_column(B2bDatos::filtrarPedidos($p, 'servido', $desde, $hasta), 'numero'));
        $this->assertSame(['C'], array_column(B2bDatos::filtrarPedidos($p, 'parcial', null, null), 'numero'));
        $this->assertCount(6, B2bDatos::filtrarPedidos($p, null, null, null));
    }
}
