<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Login completo (a_acceso_crm + p_logon en la gestora + a_valida_usuario)
 * contra un gsBase falso local (tests/Support/fake_gsbase.php).
 */
class LoginEjercicioTest extends TestCase
{
    use GsbaseFalso;

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function login()
    {
        return $this->loginGsbase();
    }

    public function test_con_varios_ejercicios_el_usuario_elige(): void
    {
        $this->arrancarGsbaseFalso(['acceso_ejercicio' => 'eja', 'ejercicios' => [['Demo', 'DMO'], ['Ejercicio A', 'EJA']]]);

        $this->login()->assertRedirect('/inicio');

        $this->assertAuthenticated();
        $this->assertSame('', auth()->user()->ejercicio);
        $this->get('/inicio')->assertOk()->assertSee('Elige el ejercicio de trabajo');
    }

    public function test_con_un_ejercicio_entra_en_el_y_en_minusculas(): void
    {
        $this->arrancarGsbaseFalso(['acceso_ejercicio' => 'eja', 'ejercicios' => [['Demo', 'DMO']]]);

        $this->login();

        $this->assertAuthenticated();
        $this->assertSame('dmo', auth()->user()->ejercicio);
    }

    public function test_si_falla_el_logon_en_la_gestora_se_muestra_el_error_de_gsbase(): void
    {
        // a_acceso_crm devuelve el ejercicio vacío: gsBase rechaza el p_logon en la gestora
        $this->arrancarGsbaseFalso(['acceso_ejercicio' => '', 'ejercicios' => [['Demo', 'DMO']]]);

        $this->login()
            ->assertRedirect('/login')
            ->assertSessionHas('error', fn ($error) => str_contains($error, 'No existe tilepeak,ay_cer,'));

        $this->assertGuest();
    }

    /** Login fallido: el motivo de gsBase y el aviso bajo el campo, tuteando y sin repetirlo en un resumen. */
    public function test_login_fallido_tutea_y_no_repite_el_error(): void
    {
        $this->arrancarGsbaseFalso(['acceso_ejercicio' => '', 'ejercicios' => [['Demo', 'DMO']]]);

        $this->login()->assertRedirect('/login');

        $this->get('/login')->assertOk()
            ->assertSee('El usuario o la contraseña no son correctos.')
            ->assertSee('No existe tilepeak,ay_cer,')
            ->assertDontSee('Por favor, revise')
            ->assertDontSee('no coinciden con nuestros registros');
    }

    public function test_el_acceso_lleva_el_titulo_del_crm(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('<h3 class="auth-card-title">ay_cer: CRM de Tile Peak S.L.</h3>', false)
            ->assertSee('<title>ay_cer · CRM Tile Peak</title>', false);
    }
}
