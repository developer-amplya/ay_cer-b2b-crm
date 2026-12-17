<?php

namespace Tests\Feature;

use App\Mail\RecuperarPassword;
use Illuminate\Support\Facades\Mail;
use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Recuperar contraseña contra gsBase:
 *  1. /recupera_pass pide gestora, usuario y Altcha → a_acceso_crm + a_recupera_email|ws-web.
 *     El aviso es siempre el mismo, exista o no el usuario; sólo se manda correo si gsBase da el email.
 *  2. El correo lleva un enlace /nueva-password/{token} de un solo uso que caduca a los 60 minutos.
 *  3. Allí se pone la contraseña dos veces (+ Altcha) → a_cambia_password|ws-web {user, gestora, p_pwd_nuevo, ejercicio}.
 *  4. Si gsBase contesta code 0: «Contraseña cambiada» y vuelta al login.
 */
class RecuperarPassTest extends TestCase
{
    use GsbaseFalso;

    private const AVISO = 'Si es un usuario válido, te llegará un correo electrónico con un enlace para cambiar la contraseña.';
    private const ENLACE_NO_VALIDO = 'El enlace para cambiar la contraseña ha caducado o ya se ha usado. Pide uno nuevo.';

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function solicitar(string $usuario = 'usuario.prueba', string $gestora = 'tilepeak')
    {
        return $this->from('/recupera_pass')->post('/envia_pass', [
            'company' => $gestora, 'email' => $usuario, 'altcha' => $this->payloadAltcha(),
        ]);
    }

    /** Pide el correo y devuelve el token del enlace que lleva. */
    private function tokenDelCorreo(): string
    {
        Mail::fake();
        $this->solicitar()->assertRedirect('/recupera_pass');
        $enlace = null;
        Mail::assertSent(RecuperarPassword::class, function (RecuperarPassword $m) use (&$enlace) {
            $enlace = $m->enlace;
            return true;
        });
        $this->assertMatchesRegularExpression('#^' . preg_quote(url('/nueva-password/'), '#') . '/[A-Za-z0-9]{64}$#', $enlace);

        return substr($enlace, strrpos($enlace, '/') + 1);
    }

    private function cambiar(string $token, string $pass = 'Nueva.Clave9', ?string $repetida = null)
    {
        return $this->from('/nueva-password/' . $token)->post('/nueva-password', [
            'token' => $token, 'password' => $pass, 'password_confirmation' => $repetida ?? $pass,
            'altcha' => $this->payloadAltcha(),
        ]);
    }

    private function peticiones(): string
    {
        return (string) file_get_contents($this->ficheroPeticionesGsbase());
    }

    // --- 1. Solicitud -------------------------------------------------------------------------

    public function test_el_formulario_lleva_altcha_y_no_la_suma(): void
    {
        $this->get('/recupera_pass')->assertOk()
            ->assertSee('<altcha-widget', false)
            ->assertSee('challenge="' . url('/altcha/reto') . '"', false)
            ->assertSee('vendor/altcha/altcha.min.js', false)
            ->assertDontSee('2 + 7', false)
            ->assertDontSee('name="respuesta"', false)
            ->assertSee('Recuperar contraseña', false);
    }

    public function test_sin_altcha_no_se_envia(): void
    {
        Mail::fake();

        $this->from('/recupera_pass')->post('/envia_pass', ['company' => 'tilepeak', 'email' => 'usuario.prueba'])
            ->assertRedirect('/recupera_pass')
            ->assertSessionHasErrors(['altcha' => 'Marca la casilla «No soy un robot» antes de enviar.']);

        Mail::assertNothingSent();
    }

    public function test_con_payload_falso_no_se_envia(): void
    {
        Mail::fake();

        $this->from('/recupera_pass')->post('/envia_pass', ['company' => 'tilepeak', 'email' => 'usuario.prueba', 'altcha' => 'falso'])
            ->assertSessionHasErrors('altcha');

        Mail::assertNothingSent();
    }

    public function test_sin_gestora_ni_usuario_lo_pide_tuteando(): void
    {
        $this->from('/recupera_pass')->post('/envia_pass', ['altcha' => $this->payloadAltcha()])
            ->assertSessionHasErrors(['company' => 'Escribe la gestora.', 'email' => 'Escribe tu usuario.']);
    }

    public function test_usuario_valido_recibe_el_correo_con_el_enlace(): void
    {
        $this->arrancarGsbaseFalso(['emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        Mail::fake();

        $this->solicitar()->assertRedirect('/recupera_pass')->assertSessionHas('message', self::AVISO);

        Mail::assertSent(RecuperarPassword::class, fn (RecuperarPassword $m) => $m->hasTo('usuario@ejemplo.es')
            && $m->hasSubject('ay_cer: Cambiar tu contraseña'));
        $this->assertStringContainsString('a_recupera_email|ws-web' . chr(2) . '{"user":"usuario.prueba","gestora":"tilepeak"}', $this->peticiones());
        $this->assertStringNotContainsString('a_olvido_pass_usuario', $this->peticiones());
    }

    public function test_usuario_inexistente_mismo_aviso_y_sin_correo(): void
    {
        $this->arrancarGsbaseFalso(['emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        Mail::fake();

        $this->solicitar('no.existe')->assertRedirect('/recupera_pass')->assertSessionHas('message', self::AVISO);

        Mail::assertNothingSent();
    }

    public function test_gestora_desconocida_mismo_aviso_y_sin_correo(): void
    {
        $this->arrancarGsbaseFalso(['acceso_error' => 'No existe la gestora', 'emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        Mail::fake();

        $this->solicitar('usuario.prueba', 'otra')->assertSessionHas('message', self::AVISO);

        Mail::assertNothingSent();
        $this->assertStringNotContainsString('a_recupera_email', $this->peticiones());
    }

    public function test_el_correo_lleva_el_enlace_y_la_caducidad(): void
    {
        $html = (new RecuperarPassword(url('/nueva-password/abc'), 60))->render();

        $this->assertStringContainsString('href="' . url('/nueva-password/abc') . '"', $html);
        $this->assertStringContainsString('60 minutos', $html);
        $this->assertStringNotContainsString('new-password', $html);
        $this->assertStringNotContainsString('24 horas', $html);
    }

    // --- 2. Enlace ----------------------------------------------------------------------------

    public function test_el_enlace_abre_el_formulario_de_la_nueva_contrasena(): void
    {
        $this->arrancarGsbaseFalso(['emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        $token = $this->tokenDelCorreo();

        $this->get('/nueva-password/' . $token)->assertOk()
            ->assertSee('Nueva contraseña', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('name="token" value="' . $token . '"', false)
            ->assertSee('<altcha-widget', false);
    }

    public function test_enlace_inventado_vuelve_a_pedirlo(): void
    {
        $this->get('/nueva-password/' . str_repeat('a', 64))
            ->assertRedirect('/recupera_pass')->assertSessionHas('error', self::ENLACE_NO_VALIDO);
    }

    public function test_el_enlace_caduca_a_los_60_minutos(): void
    {
        $this->arrancarGsbaseFalso(['emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        $token = $this->tokenDelCorreo();

        $this->travel(59)->minutes();
        $this->get('/nueva-password/' . $token)->assertOk();

        $this->travel(2)->minutes();
        $this->get('/nueva-password/' . $token)
            ->assertRedirect('/recupera_pass')->assertSessionHas('error', self::ENLACE_NO_VALIDO);
    }

    // --- 3 y 4. Cambio ------------------------------------------------------------------------

    public function test_cambia_la_contrasena_y_vuelve_al_login(): void
    {
        $this->arrancarGsbaseFalso(['emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        $token = $this->tokenDelCorreo();

        $this->cambiar($token, 'Nueva.Clave9')
            ->assertRedirect('/login')
            ->assertSessionHas('message', 'Contraseña cambiada. Ya puedes entrar con la nueva.');

        $this->assertStringContainsString('a_cambia_password|ws-web' . chr(2)
            . '{"user":"usuario.prueba","gestora":"tilepeak","p_pwd_nuevo":"Nueva.Clave9","ejercicio":"eja"}', $this->peticiones());
    }

    public function test_el_enlace_solo_sirve_una_vez(): void
    {
        $this->arrancarGsbaseFalso(['emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        $token = $this->tokenDelCorreo();
        $this->cambiar($token)->assertRedirect('/login');

        $this->get('/nueva-password/' . $token)->assertRedirect('/recupera_pass');
        $this->cambiar($token)->assertRedirect('/recupera_pass')->assertSessionHas('error', self::ENLACE_NO_VALIDO);
        $this->assertSame(1, substr_count($this->peticiones(), 'a_cambia_password|ws-web'));
    }

    public function test_contrasenas_distintas_o_cortas_no_llegan_a_gsbase(): void
    {
        $this->arrancarGsbaseFalso(['emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        $token = $this->tokenDelCorreo();

        $this->cambiar($token, 'Nueva.Clave9', 'Otra.Clave9')
            ->assertRedirect('/nueva-password/' . $token)
            ->assertSessionHasErrors(['password' => 'Las dos contraseñas no coinciden.']);
        $this->cambiar($token, 'corta')
            ->assertSessionHasErrors(['password' => 'La contraseña tiene que tener al menos 8 caracteres.']);

        $this->assertStringNotContainsString('a_cambia_password', $this->peticiones());
    }

    public function test_sin_altcha_no_se_cambia(): void
    {
        $this->arrancarGsbaseFalso(['emails' => ['usuario.prueba' => 'usuario@ejemplo.es']]);
        $token = $this->tokenDelCorreo();

        $this->from('/nueva-password/' . $token)->post('/nueva-password', [
            'token' => $token, 'password' => 'Nueva.Clave9', 'password_confirmation' => 'Nueva.Clave9',
        ])->assertSessionHasErrors(['altcha' => 'Marca la casilla «No soy un robot» antes de enviar.']);

        $this->assertStringNotContainsString('a_cambia_password', $this->peticiones());
    }

    public function test_si_gsbase_no_la_cambia_se_ve_el_motivo_y_el_enlace_sigue_valido(): void
    {
        $this->arrancarGsbaseFalso([
            'emails' => ['usuario.prueba' => 'usuario@ejemplo.es'],
            'respuesta_cambia_password' => ['code' => '01', 'msg_error' => 'La contraseña no cumple <b>la política</b> de la gestión'],
        ]);
        $token = $this->tokenDelCorreo();

        $this->cambiar($token)
            ->assertRedirect('/nueva-password/' . $token)
            // llega en UTF-8 desde gsBase: sin «Ã±» y escapado (el aviso flash se pinta sin escapar)
            ->assertSessionHas('error', 'La contraseña no cumple &lt;b&gt;la política&lt;/b&gt; de la gestión');

        $this->get('/nueva-password/' . $token)->assertOk();
    }
}
