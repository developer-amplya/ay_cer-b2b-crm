<?php

namespace Tests\Unit;

use App\Auth\GsbaseUserProvider;
use PHPUnit\Framework\TestCase;

/**
 * Ejercicio en el que entra el usuario al hacer login (lista de a_valida_usuario):
 * si sólo tiene uno, ese y en minúsculas (como lo acepta el p_logon de gsBase);
 * si tiene varios o ninguno, '' (el usuario elige en /select_bd).
 */
class EjercicioInicialTest extends TestCase
{
    public function test_con_un_ejercicio_entra_en_el_en_minusculas(): void
    {
        $this->assertSame('eja', GsbaseUserProvider::ejercicioInicial([['Ejercicio A', 'EJA']]));
    }

    public function test_con_varios_ejercicios_debe_elegir(): void
    {
        $this->assertSame('', GsbaseUserProvider::ejercicioInicial([['Demo', 'DMO'], ['Ejercicio A', 'EJA']]));
    }

    public function test_sin_ejercicios_devuelve_vacio(): void
    {
        $this->assertSame('', GsbaseUserProvider::ejercicioInicial([]));
    }
}
