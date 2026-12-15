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

    /** Bootstrap 5, sus iconos y la tipografía se sirven desde el propio servidor (tarea 6). */
    private const BS5_LOCAL = ['vendor/bootstrap-5.3.3/js/bootstrap.bundle.min.js', 'vendor/bootstrap-5.3.3/css/bootstrap.min.css', 'vendor/bootstrap-icons-1.11.3/bootstrap-icons.min.css', 'vendor/inter/inter.css'];

    /** Lo que ya no debe cargar ninguna pantalla: CDN, fuentes de Google y el puente BS3→BS5 de la migración. */
    private const FUERA = ['cdn.jsdelivr.net', 'fonts.googleapis.com', 'fonts.gstatic.com', 'bs5-compat'];

    private function assertBs5Local(string $html, string $donde): void
    {
        foreach (self::BS5_LOCAL as $fichero) {
            $this->assertStringContainsString($fichero, $html, "No se carga $fichero en $donde");
            $this->assertFileExists(public_path($fichero));
        }
        foreach (array_merge(self::FUERA, self::MARCAS_BS3) as $marca) {
            $this->assertStringNotContainsString($marca, $html, "Queda '$marca' en $donde");
        }
        $this->assertDoesNotMatchRegularExpression('#(?<!bootstrap-5\.3\.3)/css/bootstrap\.min\.css#', $html, "Se sigue cargando el Bootstrap 3 local en $donde");
    }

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
        $this->assertBs5Local($respuesta->getContent(), $ruta);
    }

    /** Pantallas para quien aún no ha iniciado sesión. */
    public static function rutasSinSesionBs5(): array
    {
        return [
            'Login' => ['/login'],
            'Recuperar contraseña' => ['/recupera_pass'],
        ];
    }

    #[DataProvider('rutasSinSesionBs5')]
    public function test_pantalla_sin_sesion_en_bootstrap_5(string $ruta): void
    {
        $this->assertBs5Local($this->get($ruta)->assertOk()->getContent(), $ruta);
    }

    /** Un solo layout: el de Bootstrap 5 ocupa el sitio del antiguo y no quedan copias BS3 ni vistas sin uso. */
    public function test_un_solo_layout_y_sin_restos_de_bootstrap_3(): void
    {
        foreach (['layouts/marco_bs5', 'layouts/bs5/menu', 'layouts/bs5/crm_menu', 'layouts/bs5/formulario_busqueda',
                  'errors/bs5/errors', 'errors/bs5/errors-and-messages', 'layouts/fk_fclientes',
                  'errors/error_sesion', 'errors/error_conexion_gsBase'] as $vista) {
            $this->assertFileDoesNotExist(resource_path("views/$vista.blade.php"), "Sobra la vista $vista");
        }
        foreach (['public/js/bs5-compat.js', 'public/css/bs5-compat.css', 'public/css/bootstrap.min.css'] as $fichero) {
            $this->assertFileDoesNotExist(base_path($fichero), "Sobra $fichero");
        }
        $this->assertStringContainsString('vendor/bootstrap-5.3.3', file_get_contents(resource_path('views/layouts/marco.blade.php')));
    }

    /** El JS compartido genera ya marcado de Bootstrap 5 (sin el puente bs5-compat). */
    public function test_el_js_compartido_genera_bootstrap_5(): void
    {
        foreach (['scripts.js', 'functions.js', 'datagrids.js'] as $js) {
            $codigo = file_get_contents(public_path("js/$js"));
            foreach (['data-dismiss', 'data-toggle', 'class=\\"close\\"', 'class="close"', 'glyphicon', '.modal()', "removeClass('in')", "addClass('in')"] as $bs3) {
                $this->assertStringNotContainsString($bs3, $codigo, "Queda '$bs3' en js/$js");
            }
        }
    }

    #[DataProvider('rutasBs3')]
    public function test_pantalla_aun_en_bootstrap_3(string $ruta): void
    {
        $this->login();

        $this->get($ruta)->assertOk()
            ->assertSee('js/bootstrap.min.js', false)
            ->assertDontSee('bootstrap-5.3.3', false);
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
        $this->assertBs5Local((string) $this->view($vista), $vista);
    }

    public function test_login_sin_sesion_en_bootstrap_5(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('vendor/bootstrap-5.3.3/js/bootstrap.bundle.min.js', false)
            ->assertDontSee('form-group', false);
    }

    public function test_con_varios_ejercicios_se_elige_uno(): void
    {
        $this->login();
        Auth::user()->ejercicio = '';
        Auth::user()->lista_ejercicios = $_SESSION['ls_ejercicios'];

        $this->get('/inicio')->assertOk()
            ->assertSee('vendor/bootstrap-5.3.3', false)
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
