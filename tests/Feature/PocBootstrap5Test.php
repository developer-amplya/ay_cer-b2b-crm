<?php

namespace Tests\Feature;

use App\Auth\GsbaseUserProvider;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

/**
 * PoC Bootstrap 5 (rama poc/bootstrap-5): /poc-bs5/on pinta la copia migrada de Visitas
 * y /poc-bs5/off vuelve a la original en Bootstrap 3. Sin conexión con gsBase.
 */
class PocBootstrap5Test extends TestCase
{
    private function login(): void
    {
        $this->get('/login'); // inicializa la sesión PHP ($_SESSION), que usa GsbaseUserProvider
        $_SESSION['gestora'] = 'tilepeak';
        $_SESSION['ejercicio'] = 'eja';
        $_SESSION['ls_ejercicios'] = [['Ejercicio A', 'eja'], ['Demo', 'dmo']];
        $user = (new GsbaseUserProvider())->retrieveById('usuario.prueba');
        $user->ejercicio = 'eja';
        $user->accesos = [];
        Auth::login($user);
    }

    public function test_visitas_en_bootstrap_5_con_el_interruptor(): void
    {
        $this->login();

        $this->get('/poc-bs5/on')->assertRedirect('/visitas');
        $html = $this->get('/visitas')->assertOk()
            ->assertSee('bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertSee('bootstrap-icons', false)
            ->getContent();

        $this->assertDoesNotMatchRegularExpression('#href="(?!https://cdn)[^"]*css/bootstrap\.min\.css"#', $html, 'Se sigue cargando el Bootstrap 3 local');

        // Ningún atributo ni clase de BS3 en el marcado (las cadenas del JS compartido no están en la vista)
        foreach (['data-toggle=', 'data-target=', 'data-dismiss=', 'btn-default', 'form-group', 'class="close"', 'glyphicon '] as $bs3) {
            $this->assertStringNotContainsString($bs3, $html, "Queda '$bs3' en la vista BS5");
        }
    }

    public function test_sin_interruptor_visitas_sigue_en_bootstrap_3(): void
    {
        $this->login();

        $this->get('/poc-bs5/off')->assertRedirect('/visitas');
        $this->get('/visitas')->assertOk()
            ->assertSee('css/bootstrap.min.css', false)
            ->assertDontSee('bootstrap@5.3.3', false);
    }
}
