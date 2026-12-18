<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Panel de inicio: tarta de pedidos por estado (del cliente activo o de ejemplo) y barras de oportunidades
 * y visitas (simuladas, D6).
 */
class InicioPanelTest extends TestCase
{
    use GsbaseFalso;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function entrar(bool $conCliente = false): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => [['Ejercicio A', 'EJA']],
            'web_client' => [
                'a_listacli_web' => ['01' => 'ES00018;AZTECA PRODUCTS'],
                'a_pedidos_web' => ['ES00018' => "P001,01/12/2026,Pendiente,1200.50,800,x\tP002,05/12/2026,Parcialmente servido,300,90,x\tP003,20/11/2026,Servido,50,5,x"],
            ],
        ]);
        $this->loginGsbase()->assertRedirect('/inicio');
        if ($conCliente) {
            $this->postJson('/b2b/cliente', ['codigo' => 'ES00018'])->assertOk();
        }
    }

    public function test_datos_del_panel_por_defecto_son_del_mes_actual(): void
    {
        $this->entrar();

        $this->getJson('/inicio/datos')->assertOk()->assertJson([
            'desde' => Carbon::today()->startOfMonth()->format('d/m/Y'),
            'hasta' => Carbon::today()->endOfMonth()->format('d/m/Y'),
        ]);
    }

    public function test_cuenta_por_estado_los_pedidos_del_cliente(): void
    {
        $this->entrar(true);

        $this->getJson('/inicio/datos?desde=01/12/2026&hasta=31/12/2026')->assertOk()
            ->assertJson(['pedidos' => ['realizado' => 1, 'parcial' => 1, 'servido' => 0, 'demo' => false]]);
        $this->getJson('/inicio/datos?desde=01/11/2026&hasta=31/12/2026')->assertOk()
            ->assertJson(['pedidos' => ['realizado' => 1, 'parcial' => 1, 'servido' => 1]]);
    }

    public function test_sin_cliente_y_demo_activo_usa_el_ejemplo(): void
    {
        config(['b2b.demo' => true]);
        $this->entrar();

        $p = $this->getJson('/inicio/datos?desde=' . Carbon::today()->subDays(90)->format('d/m/Y') . '&hasta=' . Carbon::today()->format('d/m/Y'))
            ->assertOk()->json('pedidos');

        $this->assertTrue($p['demo']);
        $this->assertSame(12, $p['realizado'] + $p['parcial'] + $p['servido']);
    }

    public function test_sin_cliente_y_demo_apagado_todo_a_cero(): void
    {
        config(['b2b.demo' => false]);
        $this->entrar();

        $this->getJson('/inicio/datos')->assertOk()
            ->assertJson(['pedidos' => ['realizado' => 0, 'parcial' => 0, 'servido' => 0, 'demo' => false]]);
    }

    public function test_fechas_ilegibles_usan_el_mes_actual(): void
    {
        $this->entrar();

        $this->getJson('/inicio/datos?desde=zz&hasta=31/02/2026')->assertOk()->assertJson([
            'desde' => Carbon::today()->startOfMonth()->format('d/m/Y'),
            'hasta' => Carbon::today()->endOfMonth()->format('d/m/Y'),
        ]);
    }

    public function test_actividad_trae_seis_meses(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 18));
        $this->entrar();

        $a = $this->getJson('/inicio/datos')->assertOk()->json('actividad');

        $this->assertSame(['jul', 'ago', 'sep', 'oct', 'nov', 'dic'], $a['meses']);
        $this->assertCount(6, $a['oportunidades']);
        $this->assertCount(6, $a['visitas']);
        $this->assertTrue($a['demo']);
    }

    public function test_la_pagina_de_inicio_lleva_los_dos_graficos(): void
    {
        $this->entrar();

        $this->get('/inicio')->assertOk()
            ->assertSee('id="grafico-pedidos"', false)
            ->assertSee('id="grafico-actividad"', false)
            ->assertSee('vendor/chartjs-4.4.7/chart.umd.min.js', false)
            ->assertSee(url('/fclientes'), false)
            ->assertSee(url('/pedidos'), false);
    }

    public function test_datos_requiere_login(): void
    {
        $this->getJson('/inicio/datos')->assertStatus(401);
    }
}
