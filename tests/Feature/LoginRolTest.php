<?php

namespace Tests\Feature;

use App\Auth\GsbaseUserProvider;
use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * Fase 1, D1: el rol sale de cod_vendedor (a_valida_usuario).
 * 'XX' = administrador, dos dígitos = vendedor; cualquier otro valor no entra.
 */
class LoginRolTest extends TestCase
{
    use GsbaseFalso;

    private const UN_EJERCICIO = [['Ejercicio A', 'EJA']];
    private const AVISO = 'Tu usuario no tiene un vendedor asignado en la gestión. Habla con el administrador.';

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    public function test_xx_entra_como_administrador(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => 'XX']);

        $this->loginGsbase()->assertRedirect('/inicio');

        $this->assertAuthenticated();
        $this->assertSame('XX', auth()->user()->cod_vendedor);
        $this->assertTrue(auth()->user()->es_admin);
        $this->assertFalse(auth()->user()->es_vendedor);
    }

    public function test_dos_digitos_entra_como_vendedor(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => ' 07 ']);

        $this->loginGsbase()->assertRedirect('/inicio');

        $this->assertSame('07', auth()->user()->cod_vendedor);
        $this->assertFalse(auth()->user()->es_admin);
        $this->assertTrue(auth()->user()->es_vendedor);
    }

    public function test_xx_en_minusculas_tambien_es_administrador(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => 'xx']);

        $this->loginGsbase()->assertRedirect('/inicio');

        $this->assertTrue(auth()->user()->es_admin);
    }

    public static function codigosNoValidos(): array
    {
        return [
            'vacío' => [''],
            'un dígito' => ['7'],
            'tres dígitos' => ['007'],
            'letras' => ['AB'],
            'sin la clave' => [null],
        ];
    }

    /** @dataProvider codigosNoValidos */
    #[\PHPUnit\Framework\Attributes\DataProvider('codigosNoValidos')]
    public function test_sin_cod_vendedor_valido_no_entra(?string $cod): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => $cod]);

        $this->loginGsbase()
            ->assertRedirect('/login')
            ->assertSessionHas('error', self::AVISO);

        $this->assertGuest();
        $this->get('/login')->assertSee(self::AVISO);
    }

    public function test_codigo_valido(): void
    {
        foreach (['XX', '00', '01', '99'] as $cod) {
            $this->assertTrue(GsbaseUserProvider::codVendedorValido($cod), $cod);
        }
        foreach (['', 'X', 'XY', '1', '100', 'A1', ' 01'] as $cod) {
            $this->assertFalse(GsbaseUserProvider::codVendedorValido($cod), "'$cod'");
        }
    }
}
