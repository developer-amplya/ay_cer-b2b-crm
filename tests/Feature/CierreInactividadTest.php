<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Fase 1, tarea 4: la sesión se cierra a los 10 minutos sin actividad (config session.inactividad = 600 s).
 * Cada petición, también las AJAX, cuenta como actividad; la barra superior lleva la cuenta atrás.
 */
class CierreInactividadTest extends TestCase
{
    use GsbaseFalso;

    private const AVISO = 'Tu sesión se ha cerrado tras 10 minutos sin actividad.';

    protected function setUp(): void
    {
        parent::setUp();
        $this->arrancarGsbaseFalso(['ejercicios' => [['Ejercicio A', 'EJA']], 'cod_vendedor' => '07',
            'tablas' => ['visitas' => [['id' => '00001', 'VI_VD' => '07']]]]);
        $this->loginGsbase()->assertRedirect('/inicio');
    }

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    public function test_dentro_de_los_10_minutos_sigue_y_cada_peticion_renueva(): void
    {
        $this->travel(599)->seconds();
        $this->get('/visitas')->assertOk();

        $this->travel(599)->seconds(); // 1198 s desde el login, pero 599 desde la última petición
        $this->post('/obtener_registro/visitas/00001', [], ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();

        $this->travel(599)->seconds(); // la petición AJAX también renovó
        $this->get('/visitas')->assertOk();
        $this->assertAuthenticated();
    }

    public function test_pasados_los_10_minutos_vuelve_al_login_con_el_aviso(): void
    {
        $this->travel(601)->seconds();

        $this->get('/visitas')->assertRedirect('/login')->assertSessionHas('error', self::AVISO);
        $this->assertGuest();
        $this->get('/login')->assertOk()->assertSee(self::AVISO);
    }

    public function test_en_una_peticion_ajax_contesta_401_con_el_login(): void
    {
        $this->travel(601)->seconds();

        $this->post('/obtener_registro/visitas/00001', [], ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->assertStatus(401)
            ->assertJson(['redirect' => url('/login'), 'error' => self::AVISO]);
        $this->assertGuest();
        $this->get('/login')->assertSee(self::AVISO); // el aviso queda para la pantalla del login
    }

    public function test_una_peticion_ajax_sin_sesion_tambien_lleva_al_login(): void
    {
        $this->post('/logout');

        $this->post('/obtener_registro/visitas/00001', [], ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->assertStatus(401)->assertJson(['redirect' => url('/login')]);
    }

    public function test_las_pantallas_de_invitado_no_se_ven_afectadas(): void
    {
        $this->post('/logout');
        $this->travel(3600)->seconds();

        $this->get('/login')->assertOk()->assertDontSee(self::AVISO);
    }

    public function test_la_barra_lleva_la_cuenta_atras(): void
    {
        $html = $this->get('/visitas')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#id="contador-inactividad"[^>]*data-segundos="600"#', $html);
        $this->assertMatchesRegularExpression('#id="contador-inactividad-texto">10:00<#', $html);
        $this->assertStringContainsString('id="logout-motivo"', $html);
    }

    public function test_el_cierre_desde_la_cuenta_atras_avisa_en_el_login(): void
    {
        $this->post('/logout', ['motivo' => 'inactividad'])->assertRedirect('/login')->assertSessionHas('error', self::AVISO);
        $this->assertGuest();
    }

    public function test_el_aviso_dice_el_tiempo_configurado(): void
    {
        config(['session.inactividad' => 60]);
        $this->assertSame('Tu sesión se ha cerrado tras 1 minuto sin actividad.', \App\Http\Middleware\CierreInactividad::aviso());
        config(['session.inactividad' => 40]);
        $this->assertSame('Tu sesión se ha cerrado tras 40 segundos sin actividad.', \App\Http\Middleware\CierreInactividad::aviso());
    }

    public function test_salir_a_mano_no_avisa(): void
    {
        $this->post('/logout')->assertRedirect('/login')->assertSessionMissing('error');
    }
}
