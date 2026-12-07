<?php

namespace Tests\Feature;

use App\Auth\GsbaseUserProvider;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

/**
 * ay_CRM: solo quedan CRM -> Visitas y Futuros Clientes.
 * Estas pruebas no necesitan conexión con gsBase (usuario simulado en sesión).
 */
class CrmRutasTest extends TestCase
{
    private function loginConEjercicio(string $ejercicio = '2026'): void
    {
        $_SESSION['gestora'] = 'amplya';
        $_SESSION['app'] = 'aycloud';
        $_SESSION['url'] = '127.0.0.1';
        $_SESSION['puerto'] = '8121';
        $_SESSION['ejercicio'] = $ejercicio;
        $_SESSION['ls_ejercicios'] = [['2025', 'eja'], ['2026', 'ejb']];
        $_SESSION['iva'] = [];

        $user = (new GsbaseUserProvider())->retrieveById('usuario.prueba');
        $user->ejercicio = $ejercicio;
        $user->accesos = [];
        Auth::login($user);
    }

    public function test_pantallas_crm_requieren_login(): void
    {
        foreach (['/crm', '/visitas', '/fclientes'] as $ruta) {
            $this->get($ruta)->assertRedirect('login');
        }
    }

    public function test_pantallas_crm_se_muestran_con_usuario_y_ejercicio(): void
    {
        $this->loginConEjercicio();

        $this->get('/inicio')->assertOk()
            ->assertSee('Futuros Clientes')
            ->assertSee('Visitas')
            ->assertDontSee('Llamadas')
            ->assertDontSee('Tesorería');

        $this->get('/crm')->assertOk()->assertSee('Abrir Visitas')->assertDontSee('Abrir Llamadas');
        $this->get('/visitas')->assertOk();
        $this->get('/fclientes')->assertOk();
        $this->get('/clave_ajena/visitas')->assertOk();
        $this->get('/mapa_web')->assertOk()->assertSee('Futuros Clientes')->assertDontSee('Tesorería');
        $this->get('/ayuda')->assertOk()->assertSee('Visitas')->assertDontSee('Cartera Cobros');
    }

    public function test_modulos_eliminados_no_existen(): void
    {
        $this->loginConEjercicio();

        foreach (['/llamadas', '/clientes', '/articulos', '/proveedores', '/presupuestos',
                  '/archivos', '/compras', '/ventas', '/tesoreria', '/produccion',
                  '/utilidades', '/parametros', '/webservice/index.php'] as $ruta) {
            $this->get($ruta)->assertNotFound();
        }
    }

    /** Si gsBase no devuelve parametros (P_IVA) al elegir ejercicio, no debe dar error 500. */
    public function test_elegir_ejercicio_sin_respuesta_de_gsbase_no_da_500(): void
    {
        $this->loginConEjercicio('');
        Auth::user()->url = '127.0.0.1';
        Auth::user()->puerto = '1'; // puerto cerrado

        $this->post('/select_bd', ['ejercicio' => 'eja'])->assertRedirect('/inicio');
    }
}
