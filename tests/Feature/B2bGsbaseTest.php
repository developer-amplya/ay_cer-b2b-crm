<?php

namespace Tests\Feature;

use App\Services\B2bGsbase;
use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * B2bGsbase: llamadas a la ventana web_client de gsBase (portal B2B) y su parseo.
 */
class B2bGsbaseTest extends TestCase
{
    use GsbaseFalso;

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function conectar(array $webClient = [], array $errores = []): B2bGsbase
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => [['Ejercicio A', 'EJA']],
            'web_client' => $webClient + [
                'a_listacli_web' => [
                    '01' => "ES00018;AZTECA PRODUCTS\tCOMERS01;Comercial\tES00021;KALE",
                    '' => "ES00018;AZTECA PRODUCTS\tES00021;KALE\tES00099;OTRO",
                ],
            ],
            'web_client_errores' => $errores,
        ]);
        $this->loginGsbase()->assertRedirect('/inicio');

        return app(B2bGsbase::class);
    }

    private function peticiones(): string
    {
        return (string) file_get_contents($this->ficheroPeticionesGsbase());
    }

    public function test_clientes_del_vendedor_sin_filas_comers(): void
    {
        $b2b = $this->conectar();

        $this->assertSame([
            ['codigo' => 'ES00018', 'nombre' => 'AZTECA PRODUCTS'],
            ['codigo' => 'ES00021', 'nombre' => 'KALE'],
        ], $b2b->clientes('01'));
        $this->assertStringContainsString('a_listacli_web|web_client', $this->peticiones());
    }

    public function test_administrador_pide_la_lista_con_codigo_vacio(): void
    {
        $b2b = $this->conectar();

        $this->assertCount(3, $b2b->clientes(null));
    }

    public function test_pedidos_parsea_y_descarta_la_fila_de_totales(): void
    {
        $b2b = $this->conectar(['a_pedidos_web' => [
            'ES00018' => "P001,01/12/2026,Pendiente,1200.50,800,x\tP002,05/12/2026,Parcialmente servido,300,90,x\t,,,1500.50,890,",
        ]]);

        $p = $b2b->pedidos('ES00018');

        $this->assertCount(2, $p);
        $this->assertSame(['numero' => 'P001', 'fecha' => '01/12/2026', 'estado' => 'Pendiente', 'grupo' => 'realizado', 'importe' => 1200.5, 'peso' => 800.0], $p[0]);
        $this->assertSame('parcial', $p[1]['grupo']);
    }

    public function test_pedido_hack_es_false_y_vacio_es_null(): void
    {
        $b2b = $this->conectar(['a_ver_pedidos_web' => ['ES00018;P999;' => 'Hack']]);

        $this->assertFalse($b2b->pedido('ES00018', 'P999'));
        $this->assertNull($b2b->pedido('ES00018', 'P123'));
    }

    public function test_pedido_parsea_comentario_lineas_y_totales(): void
    {
        $b2b = $this->conectar(['a_ver_pedidos_web' => [
            'ES00018;P001;' => "Primera#Segunda\tA1,Gres 60x60,10,20.5,0,1,2,3,205,300\t,Total,,,,,,,205,300",
        ]]);

        $d = $b2b->pedido('ES00018', 'P001');

        $this->assertSame('P001', $d['numero']);
        $this->assertSame("Primera\nSegunda", $d['comentario']);
        $this->assertCount(1, $d['lineas']);
        $this->assertSame('A1', $d['lineas'][0]['codigo']);
        $this->assertSame('Gres 60x60', $d['lineas'][0]['descripcion']);
        $this->assertSame(205.0, $d['lineas'][0]['importe']);
        $this->assertSame(['importe' => 205.0, 'peso' => 300.0], $d['total']);
    }

    public function test_stock_limpia_el_texto_y_manda_el_json(): void
    {
        $b2b = $this->conectar(['a_stock_disponible' => [
            'porcelana' => "A1\tPorcelanico 60x60\t8400000000001\tT1/C2\t120\nX\tcorta",
        ]]);

        $s = $b2b->stock('porce;"lana%', true, 'ES00018');

        $this->assertSame([['codigo' => 'A1', 'nombre' => 'Porcelanico 60x60', 'ean' => '8400000000001', 'tono' => 'T1/C2', 'unidades' => '120']], $s);
        $log = $this->peticiones();
        $this->assertStringContainsString('a_stock_disponible|web_client', $log);
        $this->assertStringContainsString('"consulta_web":"porcelana","parametro":0,"usuario":"ES00018"', $log);
    }

    public function test_stock_sin_texto_util_no_llama_a_gsbase(): void
    {
        $b2b = $this->conectar();

        $this->assertSame([], $b2b->stock(';;%', false, ''));
        $this->assertStringNotContainsString('a_stock_disponible', $this->peticiones());
    }

    public function test_error_de_gsbase_devuelve_lista_vacia(): void
    {
        $b2b = $this->conectar([], ['a_pedidos_web' => 'Fallo en a_pedidos_web']);

        $this->assertSame([], $b2b->pedidos('ES00018'));
    }

    public function test_grupo_estado(): void
    {
        $this->assertSame('servido', B2bGsbase::grupoEstado('Servido'));
        $this->assertSame('parcial', B2bGsbase::grupoEstado('PARCIAL'));
        $this->assertSame('parcial', B2bGsbase::grupoEstado('Parcialmente servido'));
        $this->assertSame('realizado', B2bGsbase::grupoEstado('Pendiente'));
        $this->assertSame('realizado', B2bGsbase::grupoEstado(''));
    }
}
