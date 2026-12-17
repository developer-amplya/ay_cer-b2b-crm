<?php

namespace Tests\Feature;

use Tests\Support\GsbaseFalso;
use Tests\TestCase;

/**
 * cod_vendedor de a_valida_usuario: captador por defecto en una visita nueva,
 * y el error real de gsBase (no "-2") cuando falla la grabación.
 */
class VisitasVendedorTest extends TestCase
{
    use GsbaseFalso;

    private const UN_EJERCICIO = [['Ejercicio A', 'EJA']];

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    public function test_el_login_guarda_el_cod_vendedor(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01']);

        $this->loginGsbase();

        $this->assertAuthenticated();
        $this->assertSame('01', auth()->user()->cod_vendedor);
    }

    public function test_visita_nueva_lleva_el_vendedor_como_captador(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01', 'vendedores' => ['01' => 'COMERCIAL']]);
        $this->loginGsbase();

        $this->get('/visitas')->assertOk()
            ->assertSee('id="VI_VD" name="VI_VD" class="form-control gs-fk-code" value="01"', false)
            ->assertSee('value="COMERCIAL"', false);
    }

    public function test_el_administrador_no_lleva_captador_por_defecto(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => 'XX']);
        $this->loginGsbase();

        $this->get('/visitas')->assertOk()
            ->assertSee('id="VI_VD" name="VI_VD" class="form-control gs-fk-code" value=""', false);
    }

    public function test_si_gsbase_falla_al_grabar_se_muestra_su_error_y_no_menos_2(): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01',
            'error_insert' => "Error: a_insert|ws-web\n(('tilepeak', 'ay_cer', 'eja', 'delegaciones'),)\n in module gsServer_ps -> Accion -> line: 4328",
        ]);
        $this->loginGsbase();
        $this->get('/visitas'); // fija ruta_origen

        $this->post('/insertar_en_visitas', [
            'VI_FEC' => '11/12/2026', 'VI_HORA' => '10:00', 'VI_TPAC' => '00', 'VI_EST' => 'P', 'VI_VD' => '01',
        ])->assertRedirect('/visitas')
          ->assertSessionHas('error', function ($error) {
              return $error !== '-2'
                  && str_contains($error, 'a_insert|ws-web')
                  && str_contains($error, 'delegaciones')
                  && !str_contains($error, 'in module');   // sin la traza interna de gsBase
          });
    }

    public function test_respuesta_con_code_de_error_no_se_da_por_grabada(): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01',
            'respuesta_insert' => ['code' => '1', 'msg_error' => 'raise: exception class must be a subclass of BaseException'],
        ]);
        $this->loginGsbase();
        $this->get('/visitas');

        $this->post('/insertar_en_visitas', [
            'VI_FEC' => '11/12/2026', 'VI_HORA' => '10:00', 'VI_TPAC' => '00', 'VI_EST' => 'P', 'VI_VD' => '01',
        ])->assertRedirect('/visitas')
          ->assertSessionMissing('message')
          ->assertSessionHas('error', fn ($e) => str_contains($e, 'exception class must be a subclass of BaseException'));
    }

    /** Con el id grabado, la pantalla vuelve cargando esa visita desde gsBase (obtenerUnRegistro). */
    public function test_alta_con_id_vuelve_cargando_la_visita_creada(): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01',
            'respuesta_insert' => ['code' => '0', 'msg_error' => 'Visita / Acción Comercial registrada satisfactoriamente!!', 'id' => '00001'],
        ]);
        $this->loginGsbase();
        $this->get('/visitas');

        $this->post('/insertar_en_visitas', [
            'VI_FEC' => '11/12/2026', 'VI_HORA' => '10:00', 'VI_TPAC' => '00', 'VI_EST' => 'P', 'VI_VD' => '01',
        ])->assertRedirect('/visitas?id=00001')
          ->assertSessionMissing('error')
          ->assertSessionHas('message', 'Visita / Acción Comercial registrada satisfactoriamente!!')
          ->assertSessionHas('accion', 'actualizar');

        $this->get('/visitas?id=00001')->assertOk()
            ->assertSee('var idInicial = "00001";', false)
            ->assertSee('sessionStorage.accion = "actualizar";', false);
    }

    /** Respuesta real de ws-web al grabar: code "0" y el aviso de éxito en msg_error, sin el registro. */
    public function test_code_0_con_aviso_en_msg_error_es_grabado_y_deja_formulario_nuevo(): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01',
            'respuesta_insert' => ['code' => '0', 'msg_error' => 'Visita / Acción Comercial registrada satisfactoriamente!!'],
        ]);
        $this->loginGsbase();
        $this->get('/visitas');

        $this->post('/insertar_en_visitas', [
            'VI_FEC' => '11/12/2026', 'VI_HORA' => '10:00', 'VI_TPAC' => '00', 'VI_EST' => 'P', 'VI_VD' => '01',
        ])->assertRedirect('/visitas')
          ->assertSessionMissing('error')
          ->assertSessionHas('message', 'Visita / Acción Comercial registrada satisfactoriamente!!')   // el texto de gsBase
          ->assertSessionHas('accion', 'insertar');   // sin id no se puede pasar a modificar ese registro
    }

    /** Duplicar queda fuera de esta versión, también en Visitas. */
    public function test_visitas_no_tiene_duplicar(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01']);
        $this->loginGsbase();

        $this->get('/visitas')->assertOk()->assertDontSee('btn-vi-duplicar', false);
        $this->post('/visitas/duplicar/00001')->assertNotFound();
    }

    /** gsBase devuelve el registro grabado sin CL_DENO: el nombre del destinatario elegido no se pierde. */
    public function test_al_actualizar_se_conserva_el_nombre_del_destinatario(): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01',
            'respuesta_update' => ['code' => '0', 'msg_error' => '', 'id' => '00001', '0' => '00001', 'VI_CCL' => '00001', 'VI_TIPC' => 'C', 'VI_NOMC' => 'ITALICA GRANITO'],
            'tablas' => ['visitas' => [['id' => '00001', 'VI_VD' => '01']]], // la visita es del vendedor
        ]);
        $this->loginGsbase();
        $this->get('/visitas');

        $this->post('/actualizar_en_visitas', [
            'id' => '00001', 'VI_FEC' => '11/12/2026', 'VI_HORA' => '10:00', 'VI_TPAC' => '00', 'VI_EST' => 'P', 'VI_VD' => '01',
            'VI_TIPC' => 'C', 'VI_CCL' => '00001', 'CL_DENO' => 'ITALICA GRANITO PRIVATE LIMITED',
        ])->assertRedirect('/visitas')->assertSessionMissing('error');

        $this->get('/visitas')->assertSee('value="ITALICA GRANITO PRIVATE LIMITED"', false);
    }

    /** Al cargar una visita, el nombre sale de VI_NOMC (cliente) o de la ficha del lead (gsBase da en VI_NOMC el cliente con ese código). */
    public function test_al_cargar_una_visita_se_escribe_el_nombre_del_destinatario(): void
    {
        $this->arrancarGsbaseFalso(['ejercicios' => self::UN_EJERCICIO, 'cod_vendedor' => '01']);
        $this->loginGsbase();

        $this->get('/visitas')->assertOk()
            ->assertSee('function escribirNombreDestinatario(registro)', false)
            ->assertSee("'/obtener_registro/fclientes/'", false)
            ->assertSee('registro.VI_NOMC', false);
    }
}
