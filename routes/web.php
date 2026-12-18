<?php

use App\Http\Controllers\ajaxController;
use App\Http\Controllers\ayudaController;
use App\Http\Controllers\B2bClienteController;
use App\Http\Controllers\crmController;
use App\Http\Controllers\enviomailController;
use App\Http\Controllers\excelController;
use App\Http\Controllers\exportarPDFController;
use App\Http\Controllers\fclientesController;
use App\Http\Controllers\gestiondocumentosController;
use App\Http\Controllers\impresionController;
use App\Http\Controllers\inicioController;
use App\Http\Controllers\mapawebController;
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\ProximamenteController;
use App\Http\Controllers\recuperaPassController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\visitasController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ay_CRM - Rutas web
|--------------------------------------------------------------------------
|
| Derivado de ay-obras-nuvol (etiqueta git `base-ay-obras-nuvol`).
| Solo se conserva el módulo CRM: Visitas y Futuros Clientes, más los
| servicios comunes (login/ejercicio, lupas AJAX, impresión, Excel, PDF,
| e-mail y documentos). El resto de módulos del ERP se puede recuperar
| desde esa etiqueta: ver README.md.
|
*/

/**
 * Autenticación (laravel/ui) contra gsBase: login, logout, etc.
 */
Auth::routes(['register' => false, 'reset' => false]); // el acceso es contra gsBase: ni registro ni reset de laravel/ui (se recupera en /recupera_pass)

// Reto de Altcha para el captcha del login (público, sin sesión; limitado para no servir retos sin fin)
Route::get('/altcha/reto', fn (\App\Services\VerificadorAltcha $altcha) => response()->json($altcha->reto())
    ->header('Cache-Control', 'no-store'))->middleware('throttle:60,1');

/**
 * Inicio, selección de ejercicio y recuperación de contraseña
 */
Route::get('/', [inicioController::class, 'index']);
Route::get('/inicio', [inicioController::class, 'index']);
Route::post('/select_bd', [inicioController::class, 'selectbd']);
Route::get('/cambio_bd', [inicioController::class, 'changebd']);
Route::get('/recupera_pass', [recuperaPassController::class, 'index']);
Route::post('/envia_pass', [recuperaPassController::class, 'enviarPass'])->middleware('throttle:10,1');
Route::get('/nueva-password/{token}', [recuperaPassController::class, 'nuevaPass'])->where('token', '[A-Za-z0-9]{64}');
Route::post('/nueva-password', [recuperaPassController::class, 'guardarNuevaPass'])->middleware('throttle:10,1');
Route::get('/aviso_legal', function () {
    return view('layouts.aviso_legal');
});
Route::get('/politica_cookies', function () {
    return view('layouts.politica_cookies');
});

Route::get('/ayuda', [ayudaController::class, 'index']);
Route::get('/mapa_web', [mapawebController::class, 'index']);

// FCO - para impresión en PDF
Route::get('imprimir/{html_string}', [impresionController::class, 'convert_html_to_pdf']);

/**
 * Todas las rutas siguientes requieren usuario logueado, acceso a la opción
 * (check.role, según la lista `accesos` del usuario) y ejercicio seleccionado.
 */
Route::middleware(['auth', 'check.role:admin', 'check.ejercicio'])->group(function () {

    /** Menú CRM */
    Route::get('/crm', [crmController::class, 'index']);

    /** Visitas */
    Route::get('/visitas', [visitasController::class, 'index']);
    Route::post('/visitas', [visitasController::class, 'visitas_consulta']);
    Route::get('/visitas_consulta', [visitasController::class, 'visitas_consulta']);
    Route::post('/insertar_en_visitas', [visitasController::class, 'insertarVisitas']);
    Route::post('/actualizar_en_visitas', [visitasController::class, 'actualizarVisitas']);
    Route::get('/borrar_en_visitas/{id}', [visitasController::class, 'borrarVisitas']);
    Route::get('/clave_ajena/visitas', [visitasController::class, 'fkVisitas']);
    // Duplicar (visitasController::duplicarVisita) queda fuera de esta versión
    Route::get('/visitas/ical/{id}', [visitasController::class, 'descargarIcal']);
    Route::post('/visitas/listado', [visitasController::class, 'generarListadoVisitas']);
    Route::post('/visitas/facturas_cliente/{cdcl}', [visitasController::class, 'buscarFacturasCliente']);
    Route::post('/visitas/cobros_cliente/{cdcl}', [visitasController::class, 'buscarCobrosCliente']);
    Route::post('/visitas/presupuestos_cliente/{tipo}/{cdcl}', [visitasController::class, 'buscarPresupuestosCliente']);
    Route::post('/visitas/tipos_gasto', [visitasController::class, 'obtenerTiposGasto']);

    /** Futuros Clientes */
    Route::get('/fclientes', [fclientesController::class, 'index']);
    Route::post('/insertar_en_fclientes', [fclientesController::class, 'insertarFClientes']);
    Route::post('/actualizar_en_fclientes', [fclientesController::class, 'actualizarFClientes']);
    Route::get('/borrar_en_fclientes/{id}', [fclientesController::class, 'borrarFClientes']);
    Route::get('/clave_ajena/fclientes', [fclientesController::class, 'fkFClientes']);
    Route::post('/fclientes/documentacion/{id}', [fclientesController::class, 'obtenerDocumentacion']);
    Route::get('/fclientes/documento/{id_fcli}/{id_doc}', [fclientesController::class, 'descargarDocumento']);
    Route::post('/fclientes/crm_visitas/{id}', [fclientesController::class, 'obtenerVisitasCrm']);
    Route::post('/fclientes/guardar_documento', [fclientesController::class, 'guardarDocumento']);
    Route::post('/fclientes/borrar_documento', [fclientesController::class, 'borrarDocumento']);
    Route::post('/fclientes/presupuestos/{id}', [fclientesController::class, 'obtenerPresupuestos']);
    Route::post('/fclientes/lineas_presupuesto/{id}', [fclientesController::class, 'obtenerLineasPresupuesto']);
    Route::post('/fclientes/archivar_visita', [fclientesController::class, 'archivarVisita']);
    Route::post('/fclientes/traspasar/{id}', [fclientesController::class, 'traspasarACliente']);
    // Duplicar (fclientesController::duplicarFCliente) queda fuera de esta versión
    Route::post('/fclientes/listado', [fclientesController::class, 'generarListadoFClientes']);
    Route::get('/fclientes/plantilla_xlsx', [fclientesController::class, 'descargarPlantillaXlsx']);
    Route::post('/fclientes/importar_xlsx', [fclientesController::class, 'importarXlsx']);

    /** Comunes: exportar Excel / PDF */
    Route::post('/exportar_excel_paso_1', [excelController::class, 'guardarHtmlEnSesion']);
    Route::get('/exportar_excel_paso_2', [excelController::class, 'exportarExcel']);
    Route::post('/exportar_pdf_paso_1', [exportarPDFController::class, 'guardarHtmlEnSesion']);
    Route::get('/exportar_pdf_paso_2', [exportarPDFController::class, 'exportarPDF']);

    /** Comunes: documentos y e-mail */
    Route::post('/subir_documento', [ajaxController::class, 'subirDocumento']);
    Route::post('/mover_documento', [ajaxController::class, 'moverDocumento']);
    Route::get('/ver_documento/{entidad}/{nombre_archivo}', [gestiondocumentosController::class, 'verDocumento']);
    Route::get('email/{html_string}', [enviomailController::class, 'enviar_pdf_email']);

    /** Comunes: peticiones AJAX (lupas / búsquedas genéricas contra gsBase) */
    Route::post('/obtener_registros/{entidad}/{preguntas}', [ajaxController::class, 'obtenerTodosRegistros']);
    Route::post('/obtener_registros/{entidad}/{campo}/{valor}', [ajaxController::class, 'obtenerRegistros']);
    Route::post('/obtener_registro/{entidad}/{id}', [ajaxController::class, 'obtenerUnRegistro']);
    Route::post('/obtener_registros_preguntas_orden/{entidad}/{preguntas}/{orden}/{campos}', [ajaxController::class, 'obtenerTodosRegistros'])->where('preguntas', '.*');

    /** Inicio: datos del panel (AJAX) */
    Route::get('/inicio/datos', [inicioController::class, 'datos']);

    /** B2B: cliente activo (barra superior) */
    Route::get('/b2b/clientes', [B2bClienteController::class, 'lista']);
    Route::post('/b2b/cliente', [B2bClienteController::class, 'fijar']);
    Route::post('/b2b/cliente/quitar', [B2bClienteController::class, 'quitar']);

    /** B2B: Mis pedidos del cliente activo */
    Route::get('/pedidos', [PedidosController::class, 'index']);
    Route::get('/pedidos/{id}', [PedidosController::class, 'show'])->where('id', '[A-Za-z0-9._-]+'); // va dentro del texto que se manda a gsBase

    /** B2B: stock disponible */
    Route::get('/stock', [StockController::class, 'index']);

    /** B2B: secciones que aún no están hechas */
    Route::get('/proximamente/{seccion}', [ProximamenteController::class, 'show'])
        ->where('seccion', 'catalogo|ofertas|vencimientos|estadisticas');
});
