<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Futuros Clientes: cómo se interpreta la respuesta de gsBase al grabar
 * (mismo criterio que Visitas, ver VisitasVendedorTest).
 */
class FClientesGrabarTest extends TestCase
{
    use GsbaseFalso;

    private const UN_EJERCICIO = [['Ejercicio A', 'EJA']];
    private const LEAD = ['FC_DENO' => 'Lead de prueba', 'FC_CPA' => 'Ana', 'FC_FPA' => '15/12/2026', 'FC_PTP' => '00'];

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function grabar(array $escenario)
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO] + $escenario);
        $this->loginGsbase();
        $this->get('/fclientes'); // fija ruta_origen
        return $this->post('/insertar_en_fclientes', self::LEAD);
    }

    public function test_error_de_gsbase_se_muestra_y_no_menos_2(): void
    {
        $this->grabar(['error_insert' => "Error: a_insert|ws-web\n('algo',)\n in module gsServer_ps -> Accion -> line: 1"])
            ->assertRedirect('/fclientes')
            ->assertSessionHas('error', fn ($e) => $e !== '-2' && str_contains($e, 'a_insert|ws-web') && !str_contains($e, 'in module'));
    }

    public function test_code_distinto_de_0_no_se_da_por_grabado(): void
    {
        $this->grabar(['respuesta_insert' => ['code' => '1', 'msg_error' => 'No se pudo grabar el lead']])
            ->assertSessionMissing('message')
            ->assertSessionHas('error', fn ($e) => str_contains($e, 'No se pudo grabar el lead'));
    }

    public function test_code_0_muestra_el_mensaje_de_gsbase_y_conserva_lo_enviado_con_su_id(): void
    {
        $this->grabar(['respuesta_insert' => ['code' => '0', 'msg_error' => 'Lead grabado!!', 'id' => '00007']])
            ->assertSessionMissing('error')
            ->assertSessionHas('message', 'Lead grabado!!')
            ->assertSessionHas('accion', 'actualizar')
            ->assertSessionHasInput('id', '00007')
            ->assertSessionHasInput('FC_DENO', 'Lead de prueba');
    }

    public function test_respuesta_con_el_registro_completo_lo_vuelca_como_antes(): void
    {
        $this->grabar(['respuesta_insert' => ['id' => '00008', 'FC_DENO' => 'Lead de prueba', 'FC_TEL' => '600000000']])
            ->assertSessionHas('message', '¡Listo! Lead guardado.')
            ->assertSessionHasInput('id', '00008')
            ->assertSessionHasInput('FC_TEL', '600000000');
    }

    public function test_error_al_guardar_documento_muestra_el_de_gsbase_y_no_menos_2(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO,
            'tablas' => ['fclientes' => [['id' => '00009', 'FC_VEN' => '01']]], // lead del vendedor del login
            'error_insert' => "Error: a_insert|ws-web\n(\"'int' object has no attribute '__getitem__'\",)\n in module gsServer_ps -> insert -> line: 526"]);
        $this->loginGsbase();

        $res = $this->post('/fclientes/guardar_documento', ['id_fcli' => '00009', 'du_deno' => 'Oferta'])->assertStatus(500);
        $msg = (string) $res->json('msg');
        $this->assertStringContainsString('a_insert|ws-web', $msg);
        $this->assertStringNotContainsString('-2', $msg);
        $this->assertStringNotContainsString('in module', $msg);
    }
}
