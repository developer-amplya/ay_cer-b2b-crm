<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Recuperar contraseña: formulario en Bootstrap 5 con el captcha Altcha en lugar de la suma «2 + 7».
 * Sin el captcha resuelto no se pide nada a gsBase ni se manda ningún correo.
 */
class RecuperarPassTest extends TestCase
{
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
        \Illuminate\Support\Facades\Mail::fake();

        $this->from('/recupera_pass')->post('/envia_pass', ['company' => 'tilepeak', 'email' => 'usuario.prueba'])
            ->assertRedirect('/recupera_pass')
            ->assertSessionHasErrors(['altcha' => 'Marca la casilla «No soy un robot» antes de enviar.']);

        \Illuminate\Support\Facades\Mail::assertNothingSent();
    }

    public function test_con_payload_falso_no_se_envia(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $this->from('/recupera_pass')->post('/envia_pass', ['company' => 'tilepeak', 'email' => 'usuario.prueba', 'altcha' => 'falso'])
            ->assertSessionHasErrors('altcha');

        \Illuminate\Support\Facades\Mail::assertNothingSent();
    }
}
