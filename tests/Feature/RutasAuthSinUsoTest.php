<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * El acceso es contra gsBase: las rutas de registro y de restablecer contraseña de la
 * plantilla de laravel/ui no deben existir (la recuperación es /recupera_pass).
 */
class RutasAuthSinUsoTest extends TestCase
{
    public function test_registro_y_reset_de_laravel_ui_no_existen(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'x', 'email' => 'x@x.es', 'password' => 'xxxxxxxx'])->assertNotFound();
        $this->get('/password/reset')->assertNotFound();
        $this->post('/password/email', ['email' => 'x@x.es'])->assertNotFound();
        $this->get('/password/reset/un-token')->assertNotFound();
        $this->post('/password/reset', ['email' => 'x@x.es'])->assertNotFound();
    }

    public function test_login_logout_y_recuperar_siguen(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/recupera_pass')->assertOk();
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('logout'));
    }
}
