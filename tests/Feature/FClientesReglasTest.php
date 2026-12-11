<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Reglas de Futuros Clientes (11/12/2026):
 *  - el contacto principal es obligatorio;
 *  - "Cerrada con éxito" y "Éxito pospuesto" son excluyentes;
 *  - un lead no cerrado con éxito (también con el éxito pospuesto) necesita próxima acción
 *    (fecha y tipo de acción);
 *  - archivar la acción no deja el lead sin próxima acción en gsBase.
 */
class FClientesReglasTest extends TestCase
{
    use GsbaseFalso;

    private const UN_EJERCICIO = [['Ejercicio A', 'EJA']];
    private const LEAD_OK = ['FC_DENO' => 'Lead de prueba', 'FC_CPA' => 'Ana', 'FC_FPA' => '15/12/2026', 'FC_PTP' => '00'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->arrancarGsbaseFalso([
            'ejercicios' => self::UN_EJERCICIO,
            'respuesta_insert' => ['code' => '0', 'id' => '00009'],
            'selects' => ['fclientes' => [['0' => '00009', 'id' => '00009', 'FC_TRES' => [], 'FC_DENO' => 'Lead de prueba', 'FC_VEN' => '01']]],
        ]);
        $this->loginGsbase();
        $this->get('/fclientes');
    }

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function grabar(array $cambios, array $quitar = [])
    {
        $datos = array_diff_key(array_merge(self::LEAD_OK, $cambios), array_flip($quitar));
        return $this->from('/fclientes')->post('/insertar_en_fclientes', $datos);
    }

    /** Los mensajes van tuteando: nada de "Seleccione", "Indique", "Debe"... */
    private function assertTuteo(string $mensaje): void
    {
        $this->assertDoesNotMatchRegularExpression('/\b(Seleccione|Indique|Introduzca|Debe|Desea|usted)\b/u', $mensaje);
    }

    public function test_lead_completo_se_graba(): void
    {
        $this->grabar([])->assertSessionHasNoErrors()->assertSessionHas('message');
    }

    public function test_el_contacto_principal_es_obligatorio(): void
    {
        $this->grabar([], ['FC_CPA'])->assertSessionHasErrors('FC_CPA');
        $this->assertTuteo(session('errors')->first('FC_CPA'));
    }

    public function test_sin_cerrar_con_exito_hace_falta_proxima_accion(): void
    {
        $this->grabar([], ['FC_FPA', 'FC_PTP'])->assertSessionHasErrors(['FC_FPA', 'FC_PTP']);
        $this->assertTuteo(session('errors')->first('FC_FPA'));
    }

    public function test_con_exito_pospuesto_tambien_hace_falta_proxima_accion(): void
    {
        $this->grabar(['FC_AFR' => '1'], ['FC_FPA', 'FC_PTP'])->assertSessionHasErrors(['FC_FPA', 'FC_PTP']);
    }

    public function test_cerrada_con_exito_no_necesita_proxima_accion(): void
    {
        $this->grabar(['FC_AEX' => '1'], ['FC_FPA', 'FC_PTP'])->assertSessionHasNoErrors();
    }

    public function test_cerrada_con_exito_y_exito_pospuesto_son_excluyentes(): void
    {
        $this->grabar(['FC_AEX' => '1', 'FC_AFR' => '1'])->assertSessionHasErrors('FC_AFR');
        $this->assertTuteo(session('errors')->first('FC_AFR'));
    }

    public function test_el_autor_del_documento_es_siempre_el_usuario(): void
    {
        $this->post('/fclientes/guardar_documento', ['id_fcli' => '00009', 'du_deno' => 'Oferta', 'du_au' => 'Otra persona']);

        $log = (string) @file_get_contents($this->ficheroPeticionesGsbase());
        $this->assertStringContainsString('"DU_AU":"usuario.prueba"', $log);
        $this->assertStringNotContainsString('Otra persona', $log);
    }

    public function test_archivar_no_vacia_la_proxima_accion_en_gsbase(): void
    {
        $this->post('/fclientes/archivar_visita', [
            'id' => '00009', 'fecha' => '15/12/2026', 'hora' => '10:00', 'tipo' => '00', 'detalle' => 'Llamada', 'resuelta' => 'R',
        ])->assertOk();

        $log = (string) @file_get_contents($this->ficheroPeticionesGsbase());
        $this->assertStringNotContainsString('"FC_FPA":""', $log);
        $this->assertStringNotContainsString('"FC_PTP":""', $log);
    }
}
