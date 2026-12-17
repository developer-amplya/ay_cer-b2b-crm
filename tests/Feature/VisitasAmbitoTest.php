<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Fase 1, D3: un vendedor solo ve y toca sus visitas (VI_VD); el administrador (XX), todas.
 * El filtro va en el servidor: también en las búsquedas genéricas (/obtener_registro…).
 */
class VisitasAmbitoTest extends TestCase
{
    use GsbaseFalso;

    private const AJENA = 'No puedes ver ni cambiar visitas de otro vendedor.';

    private const VISITAS = [
        ['id' => '00000', 'VI_VD' => '', 'VI_FEC' => '01/12/2026', 'VI_EST' => 'P'],
        ['id' => '00001', 'VI_VD' => '07', 'VI_FEC' => '02/12/2026', 'VI_EST' => 'P'],
        ['id' => '00002', 'VI_VD' => '08', 'VI_FEC' => '03/12/2026', 'VI_EST' => 'P'],
    ];

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function entrarComo(string $cod, array $escenario = []): void
    {
        $this->arrancarGsbaseFalso($escenario + [
            'ejercicios' => [['Ejercicio A', 'EJA']], 'cod_vendedor' => $cod,
            'tablas' => ['visitas' => self::VISITAS], 'vendedores' => ['07' => 'COMERCIAL 7'],
            'respuesta_insert' => ['code' => '0', 'msg_error' => ''],
            'respuesta_update' => ['code' => '0', 'msg_error' => ''],
        ]);
        $this->loginGsbase()->assertRedirect('/inicio');
        $this->get('/visitas')->assertOk(); // fija ruta_origen
    }

    private function peticiones(): string
    {
        return (string) file_get_contents($this->ficheroPeticionesGsbase());
    }

    /** ids de la respuesta de las búsquedas genéricas (objeto si es uno, lista si son varios). */
    private function ids($registros): array
    {
        $registros = (array) $registros;
        if (isset($registros['id'])) {
            return [$registros['id']];
        }
        return array_values(array_map(fn ($r) => $r['id'], $registros));
    }

    private function visita(array $campos = []): array
    {
        return $campos + ['VI_FEC' => '11/12/2026', 'VI_HORA' => '10:00', 'VI_TPAC' => '00', 'VI_EST' => 'P', 'VI_VD' => '08'];
    }

    // --- Búsquedas genéricas ------------------------------------------------------------------

    public function test_el_vendedor_solo_encuentra_sus_visitas(): void
    {
        $this->entrarComo('07');

        $r = $this->post('/obtener_registros_preguntas_orden/visitas/[]/[]/*')->assertOk();
        $this->assertSame(['00001'], $this->ids($r->json('registros')));

        $r = $this->post('/obtener_registros/visitas/VI_EST/P')->assertOk();
        $this->assertSame(['00001'], $this->ids($r->json('registros')));

        $this->assertStringContainsString('["VI_VD","=","07"]', $this->peticiones());
    }

    public function test_el_vendedor_no_abre_una_visita_ajena_por_su_codigo(): void
    {
        $this->entrarComo('07');

        $this->assertSame([], (array) $this->post('/obtener_registro/visitas/00002')->assertOk()->json('registro'));
        $this->assertSame([], (array) $this->post('/obtener_registro/visitas/00000')->assertOk()->json('registro'));
        $this->assertSame('00001', $this->post('/obtener_registro/visitas/00001')->json('registro.id'));
    }

    public function test_el_administrador_encuentra_todas(): void
    {
        $this->entrarComo('XX');

        $r = $this->post('/obtener_registros_preguntas_orden/visitas/[]/[]/*')->assertOk();
        $this->assertSame(['00000', '00001', '00002'], $this->ids($r->json('registros')));
        $this->assertSame('00002', $this->post('/obtener_registro/visitas/00002')->json('registro.id'));
        $this->assertStringNotContainsString('"VI_VD","="', $this->peticiones());
    }

    public function test_el_filtro_no_toca_otras_tablas(): void
    {
        $this->entrarComo('07', ['tablas' => ['visitas' => self::VISITAS, 'paises' => [['id' => 'ES'], ['id' => 'FR']]]]);

        $r = $this->post('/obtener_registros_preguntas_orden/paises/[]/[]/*')->assertOk();
        $this->assertSame(['ES', 'FR'], $this->ids($r->json('registros')));
    }

    // --- Grabar, borrar, iCal -----------------------------------------------------------------

    public function test_el_vendedor_graba_siempre_con_su_codigo(): void
    {
        $this->entrarComo('07');

        $this->post('/insertar_en_visitas', $this->visita(['VI_VD' => '08']))->assertSessionMissing('error');
        $this->post('/insertar_en_visitas', $this->visita(['VI_VD' => '']))->assertSessionHasNoErrors();
        $this->post('/actualizar_en_visitas', $this->visita(['id' => '00001', 'VI_VD' => '08']))->assertSessionMissing('error');

        $this->assertSame(2, substr_count($this->peticiones(), 'a_insert|ws-web'));
        $this->assertSame(3, substr_count($this->peticiones(), '"VI_VD":"07"'));
        $this->assertStringNotContainsString('"VI_VD":"08"', $this->peticiones());
    }

    public function test_el_vendedor_no_cambia_ni_borra_visitas_ajenas(): void
    {
        $this->entrarComo('07');

        $this->post('/actualizar_en_visitas', $this->visita(['id' => '00002', 'VI_VD' => '07']))
            ->assertRedirect('/visitas')->assertSessionHas('error', self::AJENA);
        $this->get('/borrar_en_visitas/00002')
            ->assertRedirect('/visitas')->assertSessionHas('error', self::AJENA);
        $this->get('/visitas/ical/00002')->assertForbidden();

        $this->assertStringNotContainsString('a_update|ws-web', $this->peticiones());
        $this->assertStringNotContainsString('a_delete|ws-web', $this->peticiones());
    }

    public function test_el_vendedor_borra_y_descarga_las_suyas(): void
    {
        $this->entrarComo('07');

        $this->get('/visitas/ical/00001')->assertOk();
        $this->get('/borrar_en_visitas/00001')->assertSessionHas('message', 'Visita borrada.');
        $this->assertStringContainsString('a_delete|ws-web', $this->peticiones());
    }

    public function test_el_administrador_cambia_cualquiera_con_el_captador_que_elija(): void
    {
        $this->entrarComo('XX');

        $this->post('/actualizar_en_visitas', $this->visita(['id' => '00002', 'VI_VD' => '08']))->assertSessionMissing('error');
        $this->get('/borrar_en_visitas/00000')->assertSessionHas('message', 'Visita borrada.');

        $this->assertStringContainsString('"VI_VD":"08"', $this->peticiones());
    }

    // --- Listado y pantalla -------------------------------------------------------------------

    public function test_el_listado_del_vendedor_solo_lleva_lo_suyo(): void
    {
        $this->entrarComo('07');

        $this->post('/visitas/listado', ['vendedor' => '08'])->assertOk();

        $this->assertStringContainsString('["VI_VD","=","07"]', $this->peticiones());
        $this->assertStringNotContainsString('["VI_VD","=","08"]', $this->peticiones());
    }

    public function test_la_pantalla_del_vendedor_fija_el_captador_y_el_filtro(): void
    {
        $this->entrarComo('07');

        $html = $this->get('/visitas')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#id="filtro-vi-ven"[^>]*value="07"[^>]*readonly#', $html);
        $this->assertStringNotContainsString('title="Buscar vendedor"', $html);
        $this->assertStringNotContainsString('title="Quitar vendedor"', $html);
    }

    public function test_la_pantalla_del_administrador_deja_elegir(): void
    {
        $this->entrarComo('XX');

        $html = $this->get('/visitas')->assertOk()->getContent();
        $this->assertStringContainsString('title="Buscar vendedor"', $html);
        $this->assertDoesNotMatchRegularExpression('#id="filtro-vi-ven"[^>]*readonly#', $html);
    }
}
