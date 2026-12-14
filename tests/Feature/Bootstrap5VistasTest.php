<?php

namespace Tests\Feature;

use App\Auth\GsbaseUserProvider;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Migración a Bootstrap 5 (docs/superpowers/plans/2026-12-11-migracion-bootstrap-5.md).
 * Cada tarea mueve sus rutas de rutasBs3() a rutasBs5(). Sin conexión con gsBase.
 */
class Bootstrap5VistasTest extends TestCase
{
    /** Marcado de Bootstrap 3 que no debe quedar en una pantalla migrada. */
    private const MARCAS_BS3 = ['data-toggle=', 'data-target=', 'data-dismiss=', 'btn-default', 'form-group', 'class="close"', 'glyphicon '];

    public static function rutasBs5(): array
    {
        return [
            'Visitas' => ['/visitas'],
            'Futuros Clientes' => ['/fclientes'],
            'Selección de Visitas' => ['/clave_ajena/visitas'],
        ];
    }

    public static function rutasBs3(): array
    {
        return [
            'Inicio' => ['/inicio'],
            'Menú CRM' => ['/crm'],
        ];
    }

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

    #[DataProvider('rutasBs5')]
    public function test_pantalla_en_bootstrap_5(string $ruta): void
    {
        $this->login();

        $html = $this->get($ruta)->assertOk()
            ->assertSee('bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertSee('bootstrap-icons', false)
            ->getContent();

        $this->assertDoesNotMatchRegularExpression('#href="(?!https://cdn)[^"]*css/bootstrap\.min\.css"#', $html, 'Se sigue cargando el Bootstrap 3 local');
        foreach (self::MARCAS_BS3 as $bs3) {
            $this->assertStringNotContainsString($bs3, $html, "Queda '$bs3' en $ruta");
        }
    }

    #[DataProvider('rutasBs3')]
    public function test_pantalla_aun_en_bootstrap_3(string $ruta): void
    {
        $this->login();

        $this->get($ruta)->assertOk()
            ->assertSee('css/bootstrap.min.css', false)
            ->assertDontSee('bootstrap@5.3.3', false);
    }

    public function test_el_interruptor_de_la_poc_ya_no_existe(): void
    {
        $this->login();

        $this->get('/poc-bs5/on')->assertNotFound();
    }
}
