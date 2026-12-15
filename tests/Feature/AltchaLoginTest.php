<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Altcha (captcha de prueba de trabajo, sin terceros ni cookies) en el inicio de sesión:
 * sin el reto resuelto no se llega a gsBase, y cada reto vale una sola vez.
 */
class AltchaLoginTest extends TestCase
{
    use GsbaseFalso;

    private const UN_EJERCICIO = [['Ejercicio A', 'EJA']];

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function postLogin(array $extra): \Illuminate\Testing\TestResponse
    {
        return $this->from('/login')->post('/login', [
            'company' => 'tilepeak', 'email' => 'usuario.prueba', 'password' => 'x',
        ] + $extra);
    }

    public function test_el_reto_es_un_json_firmado_que_caduca(): void
    {
        $reto = $this->getJson('/altcha/reto')->assertOk()->json();

        $this->assertSame('PBKDF2/SHA-256', $reto['parameters']['algorithm']);
        $this->assertNotEmpty($reto['signature']);
        $this->assertGreaterThan(time(), $reto['parameters']['expiresAt']);
        $this->assertLessThanOrEqual(time() + 600, $reto['parameters']['expiresAt']);
    }

    public function test_el_login_lleva_el_widget_servido_desde_el_propio_servidor(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('<altcha-widget', false)
            ->assertSee('challenge="' . url('/altcha/reto') . '"', false)
            ->assertSee('language="es-es"', false)
            ->assertSee('vendor/altcha/altcha.min.js', false)
            ->assertSee('js/altcha-es.js', false)
            ->assertDontSee('cdn.jsdelivr.net/npm/altcha', false);
        $this->assertFileExists(public_path('vendor/altcha/altcha.min.js'));
        $this->assertFileExists(public_path('js/altcha-es.js'));
    }

    public function test_sin_altcha_no_entra_ni_llama_a_gsbase(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO]);

        $this->postLogin([])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['altcha' => 'Marca la casilla «No soy un robot» antes de entrar.']);

        $this->assertGuest();
        $this->assertSame('', trim((string) @file_get_contents($this->ficheroPeticionesGsbase())), 'No debe llegar ninguna petición a gsBase');
    }

    public function test_con_altcha_resuelto_entra(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO]);

        $this->postLogin(['altcha' => $this->payloadAltcha()])->assertRedirect('/inicio');

        $this->assertAuthenticated();
    }

    public function test_un_reto_resuelto_no_se_puede_reutilizar(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO]);
        $payload = $this->payloadAltcha();

        $this->postLogin(['altcha' => $payload])->assertRedirect('/inicio');
        $this->post('/logout');
        $this->postLogin(['altcha' => $payload])->assertSessionHasErrors('altcha');
    }

    public function test_un_reto_caducado_no_vale(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO]);
        config(['altcha.caduca_segundos' => -1]);

        $this->postLogin(['altcha' => $this->payloadAltcha()])->assertSessionHasErrors('altcha');
        $this->assertGuest();
    }

    public function test_un_payload_manipulado_o_basura_no_vale(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO]);
        $datos = json_decode(base64_decode($this->payloadAltcha()), true);
        $datos['challenge']['parameters']['cost'] = 1000000; // cambia lo firmado

        $this->postLogin(['altcha' => base64_encode(json_encode($datos))])->assertSessionHasErrors('altcha');
        $this->postLogin(['altcha' => 'esto-no-es-un-payload'])->assertSessionHasErrors('altcha');
        $this->assertGuest();
    }
}
