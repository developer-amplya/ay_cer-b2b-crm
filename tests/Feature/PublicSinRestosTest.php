<?php

namespace Tests\Feature;

use Tests\TestCase;

/** En public/ no quedan copias viejas servibles: jQuery antiguos (con vulnerabilidades conocidas) ni ficheros «BORRAR» o de prueba. */
class PublicSinRestosTest extends TestCase
{
    public function test_sin_jquery_antiguos_ni_ficheros_de_prueba(): void
    {
        $restos = array_merge(
            glob(public_path('js/jquery-1.*')), glob(public_path('js/jquery-2.*')),
            glob(public_path('js/*BORRAR*')), glob(public_path('js/prueba*')), glob(public_path('css/prueba*')),
            glob(public_path('js/scripts_[0-9]*')),
        );
        $this->assertSame([], $restos);
    }
}
