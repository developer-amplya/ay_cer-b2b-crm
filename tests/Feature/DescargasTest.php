<?php

namespace Tests\Feature;

use App\Auth\GsbaseUserProvider;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

/**
 * Las descargas de ficheros (BinaryFileResponse) pasan por el middleware cacheControl
 * sin romperse y siguen llevando las cabeceras anti-caché.
 */
class DescargasTest extends TestCase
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

    public function test_exportar_excel_descarga_el_fichero(): void
    {
        $this->login();
        $this->post('/exportar_excel_paso_1', ['htmlString' => '<table><tr><th>Código</th></tr><tr><td>00001</td></tr></table>'])->assertOk();

        $respuesta = $this->get('/exportar_excel_paso_2')->assertOk()->assertDownload('New file.xls');
        $this->assertStringContainsString('no-store', (string) $respuesta->headers->get('Cache-Control'));
        $this->assertSame('no-cache', $respuesta->headers->get('Pragma'));
    }

    public function test_plantilla_xlsx_de_futuros_clientes(): void
    {
        $this->login();

        $this->get('/fclientes/plantilla_xlsx')->assertOk()
            ->assertDownload('Plantilla_Importacion_Futuros_Clientes.xlsx');
    }

    public function test_las_paginas_normales_siguen_sin_cache(): void
    {
        $respuesta = $this->get('/login')->assertOk();
        $this->assertStringContainsString('no-store', (string) $respuesta->headers->get('Cache-Control'));
        $this->assertSame('no-cache', $respuesta->headers->get('Pragma'));
    }
}
