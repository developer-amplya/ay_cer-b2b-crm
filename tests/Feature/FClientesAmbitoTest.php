<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Tests\Support\GsbaseFalso;
use Tests\TestCase;
use ZipArchive;

/**
 * Fase 1, D3: un vendedor solo ve y toca sus futuros clientes (FC_VEN); el administrador (XX), todos.
 * El filtro va en el servidor: búsquedas, lupa, listado y cada acción que recibe el código de un lead.
 */
class FClientesAmbitoTest extends TestCase
{
    use GsbaseFalso;

    private const AJENO = 'No puedes ver ni cambiar futuros clientes de otro vendedor.';

    private const FCLIENTES = [
        ['id' => '00000', 'FC_VEN' => '07', 'FC_DENO' => 'Lead del 07', 'FC_FPA' => '11/12/2026', 'FC_CCL' => ''],
        ['id' => '00001', 'FC_VEN' => '08', 'FC_DENO' => 'Lead del 08', 'FC_FPA' => '20/11/2026', 'FC_CCL' => ''],
        ['id' => '00002', 'FC_VEN' => '', 'FC_DENO' => 'Lead sin vendedor', 'FC_FPA' => '', 'FC_CCL' => ''],
    ];

    private const TABLAS = [
        'fclientes' => self::FCLIENTES,
        'dfclientes' => [
            ['id' => 'D1', 'DU_FCLI' => '00000', 'DU_DENO' => 'propio.txt', 'DU_TXT' => 'aG9sYQ=='], // "hola"
            ['id' => 'D2', 'DU_FCLI' => '00001', 'DU_DENO' => 'ajeno.txt', 'DU_TXT' => 'YWplbm8='],
        ],
        'presupuestos' => [
            ['id' => 'P1', 'PC_TIPC' => 'F', 'PC_CCL' => '00000', 'PC_FEC' => '01/12/2026', 'PC_TTT' => '10', 'PC_LNA' => []],
            ['id' => 'P2', 'PC_TIPC' => 'F', 'PC_CCL' => '00001', 'PC_FEC' => '02/12/2026', 'PC_TTT' => '20', 'PC_LNA' => []],
        ],
        'visitas' => [
            ['id' => 'V1', 'VI_TIPC' => 'F', 'VI_CCL' => '00000', 'VI_FEC' => '11/12/2026', 'VI_VD' => '07'],
        ],
    ];

    protected function tearDown(): void
    {
        $this->pararGsbaseFalso();
        parent::tearDown();
    }

    private function entrarComo(string $cod): void
    {
        $this->arrancarGsbaseFalso([
            'ejercicios' => [['Ejercicio A', 'EJA']], 'cod_vendedor' => $cod,
            'tablas' => self::TABLAS, 'vendedores' => ['07' => 'COMERCIAL 7'],
            'respuesta_insert' => ['code' => '0', 'msg_error' => '', 'id' => '00009'],
            'respuesta_update' => ['code' => '0', 'msg_error' => ''],
        ]);
        $this->loginGsbase()->assertRedirect('/inicio');
        $this->get('/fclientes')->assertOk(); // fija ruta_origen
    }

    private function peticiones(): string
    {
        return (string) file_get_contents($this->ficheroPeticionesGsbase());
    }

    /** Órdenes de gsBase que cambian datos (alta, modificación, borrado). */
    private function escrituras(): array
    {
        return array_values(array_filter(explode("\n", $this->peticiones()),
            fn ($l) => preg_match('/^a_(insert|update|delete)\|ws-web/', $l)));
    }

    /** ids de una respuesta de gsBase (objeto si es uno, lista si son varios). */
    private function ids($registros): array
    {
        $registros = (array) $registros;
        if (isset($registros['id'])) {
            return [$registros['id']];
        }
        return array_values(array_map(fn ($r) => $r['id'], $registros));
    }

    private function lead(array $campos = []): array
    {
        return $campos + ['FC_DENO' => 'Lead', 'FC_CPA' => 'Ana', 'FC_FPA' => '15/12/2026', 'FC_PTP' => '00', 'FC_VEN' => '08'];
    }

    /** Un .xlsx de importación con una fila de datos (columna T = FC_VEN). */
    private function xlsx(string $ven): UploadedFile
    {
        $ruta = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($ruta, ZipArchive::OVERWRITE);
        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0"?><worksheet><sheetData>'
            . '<row r="1"><c r="A1" t="inlineStr"><v>Codigo</v></c><c r="B1"><v>Denominacion</v></c></row>'
            . '<row r="2"><c r="B2"><v>Importado</v></c><c r="T2"><v>' . $ven . '</v></c></row>'
            . '</sheetData></worksheet>');
        $zip->close();

        return new UploadedFile($ruta, 'leads.xlsx', null, null, true);
    }

    // --- Búsquedas, lupa y apertura por código ------------------------------------------------

    public function test_el_vendedor_solo_encuentra_sus_futuros_clientes(): void
    {
        $this->entrarComo('07');

        $r = $this->post('/obtener_registros_preguntas_orden/fclientes/[]/[]/*')->assertOk();
        $this->assertSame(['00000'], $this->ids($r->json('registros')));
        $this->assertSame(['00000'], $this->ids($this->get('/clave_ajena/fclientes')->assertOk()->json()));

        $this->assertStringContainsString('["FC_VEN","=","07"]', $this->peticiones());
    }

    public function test_el_vendedor_no_abre_un_futuro_cliente_ajeno_por_su_codigo(): void
    {
        $this->entrarComo('07');

        $this->assertSame([], (array) $this->post('/obtener_registro/fclientes/00001')->assertOk()->json('registro'));
        $this->assertSame([], (array) $this->post('/obtener_registro/fclientes/00002')->assertOk()->json('registro'));
        $this->assertSame('00000', $this->post('/obtener_registro/fclientes/00000')->json('registro.id'));
    }

    public function test_el_administrador_lo_encuentra_todo(): void
    {
        $this->entrarComo('XX');

        $r = $this->post('/obtener_registros_preguntas_orden/fclientes/[]/[]/*')->assertOk();
        $this->assertSame(['00000', '00001', '00002'], $this->ids($r->json('registros')));
        $this->assertSame(['00000', '00001', '00002'], $this->ids($this->get('/clave_ajena/fclientes')->json()));
        $this->assertStringNotContainsString('"FC_VEN","="', $this->peticiones());
    }

    // --- Grabar e importar --------------------------------------------------------------------

    public function test_el_vendedor_graba_siempre_con_su_codigo(): void
    {
        $this->entrarComo('07');

        $this->post('/insertar_en_fclientes', $this->lead())->assertSessionMissing('error');
        $this->post('/insertar_en_fclientes', $this->lead(['FC_VEN' => '']))->assertSessionMissing('error');
        $this->post('/actualizar_en_fclientes', $this->lead(['id' => '00000']))->assertSessionMissing('error');

        $this->assertCount(3, $this->escrituras());
        $this->assertSame(3, substr_count($this->peticiones(), '"FC_VEN":"07"'));
        $this->assertStringNotContainsString('"FC_VEN":"08"', $this->peticiones());
    }

    public function test_la_importacion_del_vendedor_graba_con_su_codigo(): void
    {
        $this->entrarComo('07');

        $this->post('/fclientes/importar_xlsx', ['modo' => 'importar', 'archivo_xlsx' => $this->xlsx('08')])
            ->assertOk()->assertJson(['ok' => true, 'importados' => 1]);

        $this->assertStringContainsString('"FC_VEN":"07"', $this->peticiones());
        $this->assertStringNotContainsString('"FC_VEN":"08"', $this->peticiones());
    }

    public function test_la_importacion_del_administrador_respeta_el_vendedor_del_fichero(): void
    {
        $this->entrarComo('XX');

        $this->post('/fclientes/importar_xlsx', ['modo' => 'importar', 'archivo_xlsx' => $this->xlsx('08')])->assertOk();

        $this->assertStringContainsString('"FC_VEN":"08"', $this->peticiones());
    }

    // --- Un futuro cliente ajeno --------------------------------------------------------------

    public function test_el_vendedor_no_cambia_ni_borra_un_futuro_cliente_ajeno(): void
    {
        $this->entrarComo('07');

        $this->post('/actualizar_en_fclientes', $this->lead(['id' => '00001', 'FC_VEN' => '07']))
            ->assertRedirect('/fclientes')->assertSessionHas('error', self::AJENO);
        $this->get('/borrar_en_fclientes/00002')
            ->assertRedirect('/fclientes')->assertSessionHas('error', self::AJENO);

        $this->assertSame([], $this->escrituras());
    }

    public function test_las_pestanas_y_acciones_de_un_futuro_cliente_ajeno_no_se_ven(): void
    {
        $this->entrarComo('07');

        $prohibido = fn ($r) => $r->assertForbidden()->assertJson(['ok' => false, 'msg' => self::AJENO]);
        $prohibido($this->post('/fclientes/documentacion/00001'));
        $prohibido($this->post('/fclientes/crm_visitas/00001'));
        $prohibido($this->post('/fclientes/presupuestos/00001'));
        $prohibido($this->post('/fclientes/lineas_presupuesto/P2'));
        $prohibido($this->post('/fclientes/archivar_visita', ['id' => '00001', 'detalle' => 'x']));
        $prohibido($this->post('/fclientes/traspasar/00001'));
        $prohibido($this->post('/fclientes/guardar_documento', ['id_fcli' => '00001', 'du_deno' => 'x']));
        $prohibido($this->post('/fclientes/borrar_documento', ['id_doc' => 'D2']));
        $prohibido($this->post('/visitas/presupuestos_cliente/F/00001'));
        $this->get('/fclientes/documento/00001/D2')->assertForbidden();

        $this->assertSame([], $this->escrituras());
    }

    public function test_un_documento_ajeno_no_se_alcanza_desde_un_lead_propio(): void
    {
        $this->entrarComo('07');

        $this->get('/fclientes/documento/00000/D2')->assertNotFound();
        $this->post('/fclientes/guardar_documento', ['id_fcli' => '00000', 'id_doc' => 'D2', 'du_deno' => 'x'])
            ->assertForbidden()->assertJson(['msg' => self::AJENO]);

        $this->assertSame([], $this->escrituras());
    }

    // --- Lo suyo y el administrador -----------------------------------------------------------

    public function test_el_vendedor_trabaja_con_sus_futuros_clientes(): void
    {
        $this->entrarComo('07');

        $this->assertSame(['D1'], array_column($this->post('/fclientes/documentacion/00000')->assertOk()->json('documentos'), 'id'));
        $this->assertSame('hola', $this->get('/fclientes/documento/00000/D1')->assertOk()->getContent());
        $this->assertSame(['V1'], array_column($this->post('/fclientes/crm_visitas/00000')->assertOk()->json('visitas'), 'id'));
        $this->assertSame(['P1'], array_column($this->post('/fclientes/presupuestos/00000')->assertOk()->json('presupuestos'), 'id'));
        $this->post('/fclientes/lineas_presupuesto/P1')->assertOk()->assertJson(['ok' => true]);
        $this->post('/visitas/presupuestos_cliente/F/00000')->assertOk();
        $this->post('/fclientes/borrar_documento', ['id_doc' => 'D1'])->assertOk()->assertJson(['ok' => true]);
        $this->get('/borrar_en_fclientes/00000')->assertSessionHas('message');
    }

    public function test_archivar_una_accion_la_graba_con_el_vendedor_y_la_anota_en_el_lead(): void
    {
        $this->entrarComo('07');

        $this->post('/fclientes/archivar_visita', ['id' => '00000', 'detalle' => 'Llamada'])
            ->assertOk()->assertJson(['ok' => true]);

        [$alta, $mod] = $this->escrituras();
        $this->assertStringContainsString('"tabla":"visitas"', $alta);
        $this->assertStringContainsString('"VI_VD":"07"', $alta);
        $this->assertStringContainsString('"tabla":"fclientes","ID":"00000","FC_TRES"', $mod);
    }

    public function test_traspasar_un_lead_propio_lo_da_de_alta_como_cliente(): void
    {
        $this->entrarComo('07');

        $this->post('/fclientes/traspasar/00000')->assertOk()->assertJson(['ok' => true, 'cliente_id' => '00009']);

        [$alta, $mod] = $this->escrituras();
        $this->assertStringContainsString('"tabla":"clientes"', $alta);
        $this->assertStringContainsString('"CL_DENO":"Lead del 07"', $alta);
        $this->assertStringContainsString('"FC_CCL":"00009"', $mod);
    }

    public function test_el_administrador_toca_cualquier_futuro_cliente(): void
    {
        $this->entrarComo('XX');

        $this->post('/fclientes/documentacion/00001')->assertOk();
        $this->assertSame('ajeno', $this->get('/fclientes/documento/00001/D2')->assertOk()->getContent());
        $this->post('/fclientes/archivar_visita', ['id' => '00001', 'detalle' => 'x'])->assertOk();
        $this->post('/actualizar_en_fclientes', $this->lead(['id' => '00001', 'FC_VEN' => '08']))->assertSessionMissing('error');
        $this->get('/borrar_en_fclientes/00002')->assertSessionHas('message');

        // la acción archivada lleva el vendedor del lead
        $this->assertStringContainsString('"tabla":"visitas"', $this->escrituras()[0]);
        $this->assertStringContainsString('"VI_VD":"08"', $this->escrituras()[0]);
        $this->assertStringContainsString('"FC_VEN":"08"', $this->peticiones());
    }

    // --- Listado ------------------------------------------------------------------------------

    public function test_el_listado_del_vendedor_solo_lleva_lo_suyo(): void
    {
        $this->entrarComo('07');

        $r = $this->post('/fclientes/listado', ['vendedor' => '08'])->assertOk();

        $this->assertSame(['00000'], array_column($r->json('registros'), 'id'));
        $this->assertStringContainsString('["FC_VEN","=","07"]', $this->peticiones());
        $this->assertStringNotContainsString('["FC_VEN","=","08"]', $this->peticiones());
    }

    public function test_el_listado_filtra_la_proxima_accion_por_fecha_como_gsbase(): void
    {
        $this->entrarComo('XX');

        $r = $this->post('/fclientes/listado', ['desde_fecha' => '01/12/2026', 'hasta_fecha' => '31/12/2026'])->assertOk();
        $this->assertSame(['00000'], $this->ids($r->json('registros')));
        $this->assertStringContainsString('["FC_FPA",">=","01\\\\12\\\\2026"]', $this->peticiones());

        // una fecha que no lo es no filtra
        $r = $this->post('/fclientes/listado', ['desde_fecha' => '31/02/2026'])->assertOk();
        $this->assertCount(3, $r->json('registros'));
    }

    // --- Pantalla -----------------------------------------------------------------------------

    public function test_la_pantalla_del_vendedor_fija_el_consultor_y_el_filtro(): void
    {
        $this->entrarComo('07');

        $html = $this->get('/fclientes')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#id="FC_VEN"[^>]*value="07"#', $html);
        $this->assertMatchesRegularExpression('#id="VD_DENO"[^>]*value="COMERCIAL 7"#', $html);
        $this->assertMatchesRegularExpression('#id="filtro-fc-ven"[^>]*value="07"[^>]*readonly#', $html);
        $this->assertStringNotContainsString('title="Buscar Consultor"', $html);
        $this->assertStringNotContainsString('title="Quitar consultor"', $html);
    }

    public function test_la_pantalla_del_administrador_deja_elegir(): void
    {
        $this->entrarComo('XX');

        $html = $this->get('/fclientes')->assertOk()->getContent();
        $this->assertStringContainsString('title="Buscar Consultor"', $html);
        $this->assertStringContainsString('title="Quitar consultor"', $html);
        $this->assertDoesNotMatchRegularExpression('#id="filtro-fc-ven"[^>]*readonly#', $html);
        $this->assertMatchesRegularExpression('#id="FC_VEN"[^>]*value=""#', $html);
    }
}
