<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Menú superior con todo el B2B integrado; lo que aún no está hecho abre «Próximamente».
 */
class MenuB2bTest extends TestCase
{
    use GsbaseFalso;

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function entrar(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => [['Ejercicio A', 'EJA']]]);
        $this->loginGsbase()->assertRedirect('/inicio');
    }

    public function test_el_menu_tiene_todas_las_opciones_del_b2b(): void
    {
        $this->entrar();

        $this->get('/inicio')->assertOk()
            ->assertSeeInOrder(['>Inicio<', '>CRM<', '>Catálogo<', '>Ofertas<', '>Mis pedidos<', '>Stock<'], false)
            ->assertSee(url('/crm'), false)
            ->assertSee(url('/pedidos'), false)
            ->assertSee(url('/stock'), false)
            ->assertSee('Vencimientos y facturas')
            ->assertSee('Estadísticas')
            ->assertSee(url('/mapa_web'), false)
            ->assertSee(url('/ayuda'), false);
    }

    public function test_proximamente_de_cada_seccion(): void
    {
        $this->entrar();

        foreach (['catalogo' => 'Catálogo', 'ofertas' => 'Ofertas', 'vencimientos' => 'Vencimientos y facturas', 'estadisticas' => 'Estadísticas'] as $seccion => $titulo) {
            $this->get("/proximamente/{$seccion}")->assertOk()
                ->assertSee("<h2>{$titulo}</h2>", false)
                ->assertSee('Lo estamos preparando. Muy pronto lo tendrás aquí.')
                ->assertSee('Volver al inicio');
        }
    }

    public function test_seccion_desconocida_da_404(): void
    {
        $this->entrar();

        $this->get('/proximamente/otra')->assertNotFound();
    }

    public function test_proximamente_requiere_login(): void
    {
        $this->get('/proximamente/catalogo')->assertRedirect('/login');
    }
}
