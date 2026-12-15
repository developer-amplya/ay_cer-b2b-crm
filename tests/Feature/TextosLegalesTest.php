<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Aviso legal y política de cookies: de Tile Peak, S.L. (datos de la tabla parametros de
 * gsBase), tuteando y sin restos de los textos heredados de otras webs.
 */
class TextosLegalesTest extends TestCase
{
    private const RESTOS = ['amplya.es', 'turronesartesanos', 'usted', 'Google Analytics', 'Puerto Seguro', 'blog', 'le rogamos', 'Railway'];

    public function test_aviso_legal_de_tile_peak(): void
    {
        $html = $this->get('/aviso_legal')->assertOk()
            ->assertSee('Tile Peak, S.L.')
            ->assertSee('B42721449')
            ->assertSee('Calle Juan Pablo II, 6, 2º E')
            ->assertSee('12003 Castellón de la Plana')
            ->assertSee('info@tilepeak.com')
            ->assertSee('Inscrita en el Registro Mercantil de Castellón, tomo 1830, folio 128, hoja CS-43765, inscripción 1.ª')
            ->getContent();

        foreach (self::RESTOS as $resto) {
            $this->assertStringNotContainsStringIgnoringCase($resto, $html, "Queda '$resto' en el aviso legal");
        }
    }

    public function test_politica_de_cookies_con_las_cookies_reales(): void
    {
        $html = $this->get('/politica_cookies')->assertOk()
            ->assertSee('Tile Peak, S.L.')
            ->assertSee('laravel_session')
            ->assertSee('XSRF-TOKEN')
            ->assertSee('PHPSESSID')
            ->getContent();

        foreach (self::RESTOS as $resto) {
            $this->assertStringNotContainsStringIgnoringCase($resto, $html, "Queda '$resto' en la política de cookies");
        }
    }
}
