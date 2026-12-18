<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Cliente activo del B2B: el vendedor elige uno de SUS clientes (a_listacli_web con su código) y se
 * guarda en la sesión; el administrador ve todos.
 */
class ClienteActivoTest extends TestCase
{
    use GsbaseFalso;

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function entrarComo(string $cod = '01'): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => [['Ejercicio A', 'EJA']], 'cod_vendedor' => $cod,
            'web_client' => ['a_listacli_web' => [
                '01' => "ES00018;AZTECA PRODUCTS\tES00021;KALE",
                '' => "ES00018;AZTECA PRODUCTS\tES00021;KALE\tES00099;OTRO",
            ]],
        ]);
        $this->loginGsbase()->assertRedirect('/inicio');
    }

    public function test_lista_de_clientes_del_vendedor(): void
    {
        $this->entrarComo('01');

        $this->getJson('/b2b/clientes')->assertOk()->assertExactJson([
            ['codigo' => 'ES00018', 'nombre' => 'AZTECA PRODUCTS'],
            ['codigo' => 'ES00021', 'nombre' => 'KALE'],
        ]);
        $this->assertMatchesRegularExpression('/a_listacli_web\|web_client.01/', (string) file_get_contents($this->ficheroPeticionesGsbase()));
    }

    public function test_administrador_ve_todos(): void
    {
        $this->entrarComo('XX');

        $this->getJson('/b2b/clientes')->assertOk()->assertJsonCount(3);
    }

    public function test_fijar_un_cliente_propio_lo_guarda_y_se_ve_en_la_barra(): void
    {
        $this->entrarComo('01');
        $this->get('/inicio')->assertSee('Elige cliente');

        $this->postJson('/b2b/cliente', ['codigo' => 'ES00018'])->assertOk()
            ->assertJson(['ok' => true, 'cliente' => ['codigo' => 'ES00018', 'nombre' => 'AZTECA PRODUCTS']]);

        $this->assertSame(['codigo' => 'ES00018', 'nombre' => 'AZTECA PRODUCTS'], session('b2b_cliente'));
        $this->get('/inicio')->assertSee('Cliente: AZTECA PRODUCTS')->assertSee('id="modal-cliente"', false);
    }

    public function test_fijar_un_cliente_ajeno_da_403_y_no_cambia_nada(): void
    {
        $this->entrarComo('01');

        $this->postJson('/b2b/cliente', ['codigo' => 'ES00099'])->assertStatus(403)
            ->assertJson(['error' => 'Ese cliente no es de tu cartera.']);
        $this->assertNull(session('b2b_cliente'));
    }

    public function test_quitar_cliente(): void
    {
        $this->entrarComo('01');
        $this->postJson('/b2b/cliente', ['codigo' => 'ES00018'])->assertOk();

        $this->postJson('/b2b/cliente/quitar')->assertOk()->assertJson(['ok' => true]);

        $this->assertNull(session('b2b_cliente'));
        $this->get('/inicio')->assertSee('Elige cliente');
    }

    public function test_sin_login_no_hay_lista(): void
    {
        $this->getJson('/b2b/clientes')->assertStatus(401);
        $this->get('/b2b/clientes')->assertRedirect('/login');
    }
}
