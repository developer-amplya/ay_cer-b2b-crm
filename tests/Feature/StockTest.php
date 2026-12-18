<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Stock: búsqueda de artículos con existencias (a_stock_disponible).
 */
class StockTest extends TestCase
{
    use GsbaseFalso;

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function entrar(array $webClient = [], array $errores = []): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => [['Ejercicio A', 'EJA']],
            'web_client' => $webClient + [
                'a_listacli_web' => ['01' => "ES00018;AZTECA PRODUCTS"],
                'a_stock_disponible' => [
                    'porcelana' => "A1\tPorcelánico 60x60\t8400000000001\tT1/C2\t120",
                    'gres' => "0000000\tARTICULO COMODIN\t\t\t0.0",
                ],
            ],
            'web_client_errores' => $errores,
        ]);
        $this->loginGsbase()->assertRedirect('/inicio');
    }

    private function peticiones(): string
    {
        return (string) file_get_contents($this->ficheroPeticionesGsbase());
    }

    public function test_sin_busqueda_no_llama_a_gsbase(): void
    {
        $this->entrar();

        $this->get('/stock')->assertOk()->assertSee('Escribe parte del nombre o del código para buscar');
        $this->assertStringNotContainsString('a_stock_disponible', $this->peticiones());
    }

    public function test_stock_tiene_el_aspecto_del_crm(): void
    {
        $this->entrar();

        $this->get('/stock')->assertOk()
            ->assertSee('class="unified-subbar"', false)
            ->assertSee('<li class="nav-item active"><a class="nav-link" href="' . url('/stock') . '">Stock</a></li>', false)
            ->assertSee('B2B <span class="bi bi-chevron-right"></span> Stock', false)
            ->assertSee('<ul class="nav nav-tabs gs-tabs" id="tabs">', false);
    }

    public function test_busqueda_real(): void
    {
        config(['b2b.demo' => true]);
        $this->entrar();

        $this->get('/stock?texto=porcelana')->assertOk()
            ->assertSee('Porcelánico 60x60')->assertSee('8400000000001')->assertSee('T1/C2')->assertSee('120')
            ->assertDontSee('Datos de demostración')
            ->assertSee('tabla-apilable', false)
            ->assertSee('data-label="Uds. disponibles"', false);
    }

    public function test_manda_el_cliente_activo_como_usuario(): void
    {
        $this->entrar();
        $this->postJson('/b2b/cliente', ['codigo' => 'ES00018'])->assertOk();

        $this->get('/stock?texto=porcelana')->assertOk();

        $this->assertStringContainsString('"usuario":"ES00018"', $this->peticiones());
    }

    public function test_busqueda_con_signos_se_limpia(): void
    {
        $this->entrar();

        $this->get('/stock?texto=' . urlencode('porce;la"na'))->assertOk()->assertSee('Porcelánico 60x60');
        $this->assertStringContainsString('"consulta_web":"porcelana"', $this->peticiones());
    }

    public function test_solo_signos_no_llama(): void
    {
        $this->entrar();

        $this->get('/stock?texto=' . urlencode(';%"'))->assertOk()->assertSee('Escribe parte del nombre o del código para buscar');
        $this->assertStringNotContainsString('a_stock_disponible', $this->peticiones());
    }

    public function test_tonos_manda_parametro_cero(): void
    {
        $this->entrar();

        $this->get('/stock?texto=porcelana&tonos=1')->assertOk()->assertSee('checked', false);
        $this->assertStringContainsString('"parametro":0', $this->peticiones());
    }

    public function test_sin_resultados_lo_dice(): void
    {
        $this->entrar();

        $this->get('/stock?texto=nada')->assertOk()->assertSee('No hemos encontrado artículos con esa búsqueda');
    }

    public function test_solo_comodin_y_demo_activo_muestra_ejemplo(): void
    {
        config(['b2b.demo' => true]);
        $this->entrar();

        $this->get('/stock?texto=gres')->assertOk()->assertSee('Datos de demostración')->assertDontSee('ARTICULO COMODIN');
    }

    public function test_error_de_gsbase_no_rompe(): void
    {
        $this->entrar([], ['a_stock_disponible' => 'Fallo']);

        $this->get('/stock?texto=porcelana')->assertOk()->assertSee('No hemos encontrado artículos con esa búsqueda');
    }
}
