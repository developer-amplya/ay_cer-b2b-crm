<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Mis pedidos: pedidos del cliente activo (a_pedidos_web) y su detalle (a_ver_pedidos_web).
 */
class PedidosTest extends TestCase
{
    use GsbaseFalso;

    private const AVISO_DEMO = 'Datos de demostración';

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function entrar(array $webClient = [], bool $conCliente = true): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => [['Ejercicio A', 'EJA']],
            'web_client' => $webClient + [
                'a_listacli_web' => ['01' => "ES00018;AZTECA PRODUCTS\tES00021;KALE"],
                'a_pedidos_web' => ['ES00018' => "P001,01/12/2026,Pendiente,1200.50,800,x\tP002,05/12/2026,Parcialmente servido,300,90,x\t,,,1500.50,890,"],
                'a_ver_pedidos_web' => [
                    'ES00018;P001;' => "Entregar por la mañana\tA1,Gres 60x60,10,20.5,0,1,2,3,205,300\t,Total,,,,,,,205,300",
                    'ES00018;P999;' => 'Hack',
                ],
            ],
        ]);
        $this->loginGsbase()->assertRedirect('/inicio');
        if ($conCliente) {
            $this->postJson('/b2b/cliente', ['codigo' => 'ES00018'])->assertOk();
        }
    }

    public function test_sin_cliente_activo_pide_elegirlo(): void
    {
        $this->entrar([], false);

        $this->get('/pedidos')->assertOk()
            ->assertSee('Elige un cliente para ver sus pedidos')
            ->assertSee('abrirSelectorCliente()', false);
    }

    public function test_lista_los_pedidos_reales_del_cliente_activo(): void
    {
        config(['b2b.demo' => true]);
        $this->entrar();

        $this->get('/pedidos')->assertOk()
            ->assertSee('ES00018 · AZTECA PRODUCTS')
            ->assertSee('P001')->assertSee('P002')
            ->assertSee('1.200,50 €')->assertSee('800,00 Kg')
            ->assertSee(url('/pedidos/P001'), false)
            ->assertDontSee(self::AVISO_DEMO);
    }

    public function test_en_movil_cada_pedido_es_una_tarjeta_con_etiquetas(): void
    {
        $this->entrar();

        $this->get('/pedidos')->assertOk()
            ->assertSee('tabla-apilable', false)
            ->assertSee('data-label="Fecha"', false)
            ->assertSee('data-label="Importe"', false)
            ->assertSee('<a href="' . url('/pedidos/P001') . '" class="enlace-pedido">P001</a>', false);
        $this->get('/pedidos/P001')->assertOk()
            ->assertSee('tabla-apilable', false)
            ->assertSee('data-label="Descripción"', false)
            ->assertSee('data-label="Peso"', false);
    }

    public function test_mis_pedidos_tiene_el_aspecto_del_crm(): void
    {
        $this->entrar();

        $this->get('/pedidos')->assertOk()
            ->assertSee('class="unified-subbar"', false)
            ->assertSee('<span class="subbar-label"><i class="bi bi-box-seam"></i> B2B</span>', false)
            ->assertSee('<li class="nav-item active"><a class="nav-link" href="' . url('/pedidos') . '">Mis pedidos</a></li>', false)
            ->assertSee('B2B <span class="bi bi-chevron-right"></span> Mis pedidos', false)
            ->assertSee('<ul class="nav nav-tabs gs-tabs" id="tabs">', false)
            ->assertSee('class="tab-content', false);
        $this->get('/pedidos/P001')->assertOk()
            ->assertSee('class="unified-subbar"', false)
            ->assertSee('B2B <span class="bi bi-chevron-right"></span> Mis pedidos <span class="bi bi-chevron-right"></span> Pedido P001', false)
            ->assertSee('class="buttons-area', false);
    }

    public function test_filtra_por_estado(): void
    {
        $this->entrar();

        $this->get('/pedidos?estado=parcial')->assertOk()->assertSee('P002')->assertDontSee('P001');
    }

    public function test_filtra_por_fechas(): void
    {
        $this->entrar();

        $this->get('/pedidos?desde=02/12/2026&hasta=31/12/2026')->assertOk()->assertSee('P002')->assertDontSee('P001');
    }

    public function test_estado_y_fechas_raros_no_rompen(): void
    {
        $this->entrar();

        $this->get('/pedidos?estado=xx&desde=zz&hasta=99/99/9999')->assertOk()->assertSee('P001')->assertSee('P002');
    }

    public function test_sin_resultados_lo_dice(): void
    {
        $this->entrar();

        $this->get('/pedidos?estado=servido')->assertOk()->assertSee('No hay pedidos con estos filtros');
    }

    public function test_sin_pedidos_y_demo_activo_muestra_el_ejemplo_marcado(): void
    {
        config(['b2b.demo' => true]);
        $this->entrar(['a_pedidos_web' => []]);

        $this->get('/pedidos')->assertOk()->assertSee('D26001')->assertSee(self::AVISO_DEMO);
    }

    public function test_detalle_del_pedido(): void
    {
        $this->entrar();

        $this->get('/pedidos/P001')->assertOk()
            ->assertSee('Pedido P001')
            ->assertSee('AZTECA PRODUCTS')
            ->assertSee('Entregar por la mañana')
            ->assertSee('Gres 60x60')
            ->assertSee('205,00 €')->assertSee('300,00 Kg')
            ->assertSee('window.print()', false);
    }

    public function test_pedido_de_otro_cliente_da_404(): void
    {
        config(['b2b.demo' => true]);
        $this->entrar();

        $this->get('/pedidos/P999')->assertNotFound()->assertSee('Ese pedido no está entre los de este cliente.');
    }

    public function test_numero_de_pedido_con_signos_no_llega_a_gsbase(): void
    {
        $this->entrar();

        $this->get('/pedidos/' . rawurlencode('P001;editar'))->assertNotFound();
        $this->get('/pedidos/' . rawurlencode("P001\tX"))->assertNotFound();

        $this->assertStringNotContainsString('P001;editar', (string) file_get_contents($this->ficheroPeticionesGsbase()));
    }

    public function test_detalle_sin_cliente_activo_vuelve_a_la_lista(): void
    {
        $this->entrar([], false);

        $this->get('/pedidos/P001')->assertRedirect('/pedidos');
    }

    public function test_pedidos_requiere_login(): void
    {
        $this->get('/pedidos')->assertRedirect('/login');
    }
}
