<?php

namespace Tests\Feature;

use App\Auth\GsbaseUserProvider;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

/**
 * Abrir una ficha por su código (?id=) y decidir en el servidor si el formulario da de alta
 * o modifica. Desde Futuros Clientes se abre cada visita del lead en la ventana de Visitas
 * (/clave_ajena/visitas) y "Volver" regresa al lead. Sin conexión con gsBase.
 */
class AbrirFichaPorIdTest extends TestCase
{
    private function login(): void
    {
        $this->get('/login'); // inicializa la sesión PHP ($_SESSION), que usa GsbaseUserProvider
        $_SESSION['gestora'] = 'tilepeak';
        $_SESSION['ejercicio'] = 'eja';
        $_SESSION['ls_ejercicios'] = [['Ejercicio A', 'eja']];
        $user = (new GsbaseUserProvider())->retrieveById('usuario.prueba');
        $user->ejercicio = 'eja';
        $user->accesos = [];
        Auth::login($user);
    }

    public function test_futuro_cliente_nuevo_se_envia_a_insertar(): void
    {
        $this->login();

        $this->get('/fclientes')->assertOk()
            ->assertSee('action="/insertar_en_fclientes"', false)
            ->assertSee('var idInicial = "";', false);
    }

    public function test_futuro_cliente_por_id_se_carga_y_se_envia_a_actualizar(): void
    {
        $this->login();

        $this->get('/fclientes?id=00000')->assertOk()
            ->assertSee('action="/actualizar_en_fclientes"', false)
            ->assertSee('var idInicial = "00000";', false);
    }

    public function test_tras_grabar_un_futuro_cliente_el_formulario_queda_en_actualizar(): void
    {
        $this->login();

        $this->withSession(['accion' => 'actualizar'])->get('/fclientes')->assertOk()
            ->assertSee('action="/actualizar_en_fclientes"', false);
        $this->get('/fclientes')->assertSee('action="/insertar_en_fclientes"', false); // la marca se consume
    }

    public function test_ventana_de_visitas_por_id_se_carga_y_se_envia_a_actualizar(): void
    {
        $this->login();

        $this->get('/clave_ajena/visitas?id=00007')->assertOk()
            ->assertSee('action="/actualizar_en_visitas"', false)
            ->assertSee('var idInicial = "00007";', false);
        $this->get('/clave_ajena/visitas')->assertOk()
            ->assertSee('action="/insertar_en_visitas"', false);
    }

    public function test_visitas_por_id_se_envia_a_actualizar(): void
    {
        $this->login();

        $this->get('/visitas?id=00007')->assertOk()
            ->assertSee('action="/actualizar_en_visitas"', false);
        $this->get('/visitas')->assertOk()
            ->assertSee('action="/insertar_en_visitas"', false);
    }

    public function test_un_id_no_valido_se_ignora(): void
    {
        $this->login();

        $this->get('/fclientes?id=' . urlencode('0"; alert(1); //'))->assertOk()
            ->assertSee('var idInicial = "";', false)
            ->assertDontSee('alert(1)', false);
        $this->get('/clave_ajena/visitas?id=' . urlencode('</script>'))->assertOk()
            ->assertSee('var idInicial = "";', false);
    }

    public function test_futuros_clientes_abre_cada_visita_en_la_ventana_de_visitas(): void
    {
        $this->login();

        $this->get('/fclientes')->assertOk()
            ->assertSee('btn-abrir-visita', false)
            ->assertSee("'/clave_ajena/visitas?id='", false)
            ->assertSee("sessionStorage.volver_visitas = '/fclientes?id='", false);
    }

    public function test_la_ventana_de_visitas_es_la_misma_pantalla_de_visitas_y_vuelve_al_lead(): void
    {
        $this->login();

        $this->get('/clave_ajena/visitas')->assertOk()
            ->assertSee('id="btn-vi-listados"', false)          // la pantalla completa de Visitas
            ->assertSee('class="btn btn-custom btn-custom-blue btn-volver-visitas"', false)
            ->assertSee('sessionStorage.volver_visitas', false)
            ->assertDontSee('btn-volver"', false); // el Volver genérico de scripts.js no sabe volver al lead
        $this->get('/visitas')->assertOk()
            ->assertDontSee('class="btn btn-custom btn-custom-blue btn-volver-visitas"', false); // desde el menú no hay a dónde volver
    }
}
