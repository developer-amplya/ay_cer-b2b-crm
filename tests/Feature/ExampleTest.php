<?php

namespace Tests\Feature;

use App\Exports\HtmlViewExport;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Unauthenticated access to "/" redirects to "/login", and "/login" loads with 200 OK.
     */
    public function test_login_page_loads_and_root_redirects_unauthenticated_users(): void
    {
        $this->get('/')->assertRedirect('login');

        $this->get('/login')->assertStatus(200);
    }

    /**
     * Public pages (password recovery, legal notice, cookies policy, health check) render properly.
     */
    public function test_public_pages_and_custom_404_render_properly(): void
    {
        $this->get('/recupera_pass')->assertStatus(200);
        $this->get('/aviso_legal')->assertStatus(200);
        $this->get('/politica_cookies')->assertStatus(200);
        $this->get('/up')->assertStatus(200);
        $this->get('/ruta-que-no-existe-404')->assertStatus(404);
    }

    /**
     * DomPDF wrapper and Maatwebsite Excel v3 export work on Laravel 13.
     */
    public function test_pdf_and_excel_exports_work(): void
    {
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML('<h1>Test PDF</h1>');
        $output = $pdf->output();
        $this->assertStringStartsWith('%PDF', $output);

        $response = Excel::download(new HtmlViewExport('<table><tr><td>Test</td></tr></table>'), 'test.xls', \Maatwebsite\Excel\Excel::XLS);
        $this->assertEquals(200, $response->getStatusCode());
    }

    /**
     * GsbaseUserProvider GenericUser has all required Authenticatable attributes for SessionGuard::login().
     */
    public function test_gsbase_user_provider_login_does_not_throw_missing_password_key(): void
    {
        $_SESSION['gestora'] = 'amplya';
        $_SESSION['app'] = 'aycloud';
        $_SESSION['url'] = '127.0.0.1';
        $_SESSION['puerto'] = '8121';
        $_SESSION['ejercicio'] = '';
        $_SESSION['ls_ejercicios'] = [['2025', 'eja'], ['2026', 'ejb']];
        $_SESSION['iva'] = [];

        $provider = new \App\Auth\GsbaseUserProvider();
        $user = $provider->retrieveById('kike.chesa');

        \Illuminate\Support\Facades\Auth::login($user);

        $this->get('/inicio')->assertStatus(200);
    }
}
