<?php

namespace Tests\Feature;

use Tests\Support\AltchaResuelto;
use Tests\TestCase;

class LoginSinGsbaseTest extends TestCase
{
    use AltchaResuelto;

    /**
     * Antes, con APP_DEBUG=true y gsBase sin responder, GsbaseUserProvider
     * creaba un "Demo User" y dejaba entrar con cualquier contraseña; y si el
     * servidor no respondía, fsockopen provocaba un error 500.
     */
    public function test_sin_gsbase_no_se_puede_entrar_ni_en_debug(): void
    {
        config([
            'app.debug' => true,
            'gsbase.acceso.host' => '127.0.0.1',
            'gsbase.acceso.port' => 1, // puerto cerrado: conexión rechazada al instante
        ]);

        $respuesta = $this->from('/login')->post('/login', [
            'company'  => 'cualquiera',
            'email'    => 'intruso',
            'password' => 'lo-que-sea',
            'altcha'   => $this->payloadAltcha(),
        ]);

        $respuesta->assertRedirect('/login'); // vuelve al login, sin error 500
        $this->assertGuest();
    }
}
