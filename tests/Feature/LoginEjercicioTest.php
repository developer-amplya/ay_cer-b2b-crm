<?php

namespace Tests\Feature;

use App\Auth\miConexionGsbase;
use Tests\TestCase;

/**
 * Login completo (a_acceso_crm + p_logon en la gestora + a_valida_usuario)
 * contra un gsBase falso local (tests/Support/fake_gsbase.php).
 */
class LoginEjercicioTest extends TestCase
{
    /** @var resource|null */
    private $proceso = null;

    protected function tearDown(): void
    {
        if (is_resource($this->proceso)) {
            proc_terminate($this->proceso);
            proc_close($this->proceso);
        }
        miConexionGsbase::reiniciar();
        $_SESSION = [];
        parent::tearDown();
    }

    private function arrancarGsbaseFalso(array $escenario): void
    {
        $this->proceso = proc_open(
            [PHP_BINARY, base_path('tests/Support/fake_gsbase.php'), json_encode($escenario)],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $tuberias
        );
        $puerto = (int) trim((string) fgets($tuberias[1]));
        if ($puerto <= 0) { // stderr sólo se lee si no arrancó: si no, bloquea hasta que el proceso termine
            $this->fail('El gsBase falso no arrancó: ' . stream_get_contents($tuberias[2]));
        }

        miConexionGsbase::reiniciar();
        $_SESSION = [];
        config([
            'gsbase.acceso.host' => '127.0.0.1',
            'gsbase.acceso.port' => $puerto,
            'gsbase.acceso.gestora' => 'amplya-gestion',
            'gsbase.acceso.app' => 'gsges_amp',
            'gsbase.acceso.ejercicio' => 'eja',
        ]);
    }

    private function login()
    {
        return $this->from('/login')->post('/login', [
            'company'  => 'tilepeak',
            'email'    => 'usuario.prueba',
            'password' => 'x',
        ]);
    }

    public function test_con_varios_ejercicios_el_usuario_elige(): void
    {
        $this->arrancarGsbaseFalso(['acceso_ejercicio' => 'eja', 'ejercicios' => [['Demo', 'DMO'], ['Ejercicio A', 'EJA']]]);

        $this->login()->assertRedirect('/inicio');

        $this->assertAuthenticated();
        $this->assertSame('', auth()->user()->ejercicio);
        $this->get('/inicio')->assertOk()->assertSee('Elige la empresa o ejercicio de trabajo');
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
}
