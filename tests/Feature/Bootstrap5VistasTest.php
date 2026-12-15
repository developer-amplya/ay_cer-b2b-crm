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
            'Inicio' => ['/inicio'],
            'Menú CRM' => ['/crm'],
            'Aviso legal' => ['/aviso_legal'],
            'Política de cookies' => ['/politica_cookies'],
            'Página inexistente (404)' => ['/esta-pagina-no-existe'],
        ];
    }

    public static function rutasBs3(): array
    {
        return [
            'Ayuda' => ['/ayuda'],
            'Mapa web' => ['/mapa_web'],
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

        $respuesta = $this->get($ruta);
        $this->assertContains($respuesta->getStatusCode(), [200, 404], "Respuesta inesperada en $ruta");
        $html = $respuesta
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
            ->assertSee('js/bootstrap.min.js', false)
            ->assertDontSee('bootstrap@5.3.3', false);
    }

    public function test_el_interruptor_de_la_poc_ya_no_existe(): void
    {
        $this->login();

        $this->get('/poc-bs5/on')->assertNotFound();
    }

    /** Pantallas fuera de la sesión o que no tienen ruta propia (las de error las pinta bootstrap/app.php). */
    public static function vistasSueltasBs5(): array
    {
        return [
            'Login' => ['auth.login', false],
            'Error general' => ['errors.error_general', false],
            'Sesión caducada' => ['errors.error_sesion', false],
            'Sin conexión con gsBase' => ['errors.error_conexion_gsBase', false],
            'Elegir ejercicio' => ['auth.select_bd', true],
        ];
    }

    #[DataProvider('vistasSueltasBs5')]
    public function test_vista_suelta_en_bootstrap_5(string $vista, bool $conSesion): void
    {
        if ($conSesion) {
            $this->login();
            Auth::user()->ejercicio = '';
            Auth::user()->lista_ejercicios = $_SESSION['ls_ejercicios'];
        }
        $this->withViewErrors([]);
        $html = (string) $this->view($vista);

        $this->assertStringContainsString('bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', $html);
        foreach (self::MARCAS_BS3 as $bs3) {
            $this->assertStringNotContainsString($bs3, $html, "Queda '$bs3' en $vista");
        }
    }

    public function test_login_sin_sesion_en_bootstrap_5(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('form-group', false);
    }

    public function test_con_varios_ejercicios_se_elige_uno(): void
    {
        $this->login();
        Auth::user()->ejercicio = '';
        Auth::user()->lista_ejercicios = $_SESSION['ls_ejercicios'];

        $this->get('/inicio')->assertOk()
            ->assertSee('bootstrap@5.3.3', false)
            ->assertSee('<select id="ejercicio" name="ejercicio" class="form-select" required="required">', false)
            ->assertSee('<option value="eja">Ejercicio A</option>', false)
            ->assertSee('<option value="dmo">Demo</option>', false)
            ->assertSee('Elige el ejercicio', false);
    }

    public function test_el_titulo_de_la_pestana_es_el_del_crm(): void
    {
        $this->login();

        $this->get('/inicio')->assertSee('<title>ay_cer · CRM Tile Peak</title>', false);
        $this->get('/ayuda')->assertSee('<title>ay_cer · CRM Tile Peak | Documentación</title>', false);
        $this->get('/mapa_web')->assertSee('<title>ay_cer · CRM Tile Peak | Mapa web</title>', false);
    }

    /** Marca de Tile Peak arriba a la izquierda y en el favicon; Amplya queda en el pie como desarrollador. */
    public function test_logotipo_y_favicon_de_tile_peak(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('images/logo-tilepeak.png', false)
            ->assertSee('images/favicon.ico?v=tilepeak', false)
            ->assertDontSee('images/logo-1.png', false)
            ->assertSee('Amplya, S.L.', false);

        $this->login();
        $this->get('/inicio')->assertOk()
            ->assertSee('images/logo-tilepeak.png', false)
            ->assertDontSee('images/logo-1.png', false);
        $this->assertFileExists(public_path('images/logo-tilepeak.png'));
    }
}
