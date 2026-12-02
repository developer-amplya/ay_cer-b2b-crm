<?php

use App\Http\Controllers\actividadproController;
use App\Http\Controllers\ajaxController;
use App\Http\Controllers\albcompraController;
use App\Http\Controllers\albventaController;
use App\Http\Controllers\almacenController;
use App\Http\Controllers\almacenesController;
use App\Http\Controllers\archivosController;
use App\Http\Controllers\articulosController;
use App\Http\Controllers\ayudaController;
use App\Http\Controllers\bancosController;
use App\Http\Controllers\capitulosController;
use App\Http\Controllers\categoriasController;
use App\Http\Controllers\clientesController;
use App\Http\Controllers\cobrosController;
use App\Http\Controllers\comprasController;
use App\Http\Controllers\conexcontableController;
use App\Http\Controllers\crmController;
use App\Http\Controllers\enviomailController;
use App\Http\Controllers\excelController;
use App\Http\Controllers\exportarPDFController;
use App\Http\Controllers\facturaseController;
use App\Http\Controllers\facturasrController;
use App\Http\Controllers\familiasController;
use App\Http\Controllers\fcliacsController;
use App\Http\Controllers\fclientesController;
use App\Http\Controllers\fpagoController;
use App\Http\Controllers\gestiondocumentosController;
use App\Http\Controllers\hincidenciasController;
use App\Http\Controllers\hmailController;
use App\Http\Controllers\importatarifasController;
use App\Http\Controllers\impresionController;
use App\Http\Controllers\inicioController;
use App\Http\Controllers\inventarioController;
use App\Http\Controllers\llamadasController;
use App\Http\Controllers\mapawebController;
use App\Http\Controllers\maquinasController;
use App\Http\Controllers\mvcajaController;
use App\Http\Controllers\necesidadesProduccionController;
use App\Http\Controllers\obrasVisorGlobalController;
use App\Http\Controllers\pagosController;
use App\Http\Controllers\paisesController;
use App\Http\Controllers\parametrosController;
use App\Http\Controllers\partesController;
use App\Http\Controllers\partespController;
use App\Http\Controllers\pedidosclController;
use App\Http\Controllers\pedidosprController;
use App\Http\Controllers\posibilidadesProduccionController;
use App\Http\Controllers\presupuestosController;
use App\Http\Controllers\produccionController;
use App\Http\Controllers\proveedoresController;
use App\Http\Controllers\proyectosController;
use App\Http\Controllers\prtesoreriaController;
use App\Http\Controllers\recuperaPassController;
use App\Http\Controllers\remesasController;
use App\Http\Controllers\reposautoController;
use App\Http\Controllers\sectoresController;
use App\Http\Controllers\tarifasController;
use App\Http\Controllers\tesoreriaController;
use App\Http\Controllers\transferenciasController;
use App\Http\Controllers\trasvasesController;
use App\Http\Controllers\utilidadesController;
use App\Http\Controllers\vendedoresController;
use App\Http\Controllers\ventasController;
use App\Http\Controllers\visitasController;
use App\Http\Controllers\zonasController;

/*
  |--------------------------------------------------------------------------
  | Web Routes
  |--------------------------------------------------------------------------
  |
  | Here is where you can register web routes for your application. These
  | routes are loaded by the RouteServiceProvider within a group which
  | contains the "web" middleware group. Now create something great!
  |
 */

/**
 * Para que estén disponibles las páginas de la autenticación de laravel ubicadas en view/auth
 */
Auth::routes();

/**
 * Mostrar la página de inicio para el usuario autenticado
 */
Route::get('/', [inicioController::class, 'index']);
Route::get('/inicio', [inicioController::class, 'index']);
Route::post('/select_bd', [inicioController::class, 'selectbd']);
Route::get('/cambio_bd', [inicioController::class, 'changebd']);
Route::get('/recupera_pass', [recuperaPassController::class, 'index']);
Route::post('/envia_pass', [recuperaPassController::class, 'enviarPass']);
Route::get('/aviso_legal', function() {
    return view('layouts.aviso_legal');
});
Route::get('/politica_cookies', function() {
    return view('layouts.politica_cookies');
});

//Route::get('/home', [inicioController::class, 'index']);

/**
 * Todas las rutas requieren que el usuario esté logueado.
 * En el constructor de cada controlador realizamos dicha comprobación.
 */

#Route::middleware('auth')->group(function() {
#    Route::get('/archivos', function () {
#      #$user = Auth::user();
#      #echo ''. $user->role .'';#$authenticatedUser->hasRole('editor')
#      echo ''.  auth()->user()->role;
#      if (in_array(needle: auth()->user()->role, haystack: ['administrador', 'almacen', 'comercial']))
#        {
#            return view('layouts.archivos');
#        }
#      else
#        {
#          return view('layouts.inicio');
#        }
#});
#});
#Route::get('/archivos', [archivosController::class, 'index']);
// 06-11-2024 Filtramos los premisos con un middleware check.role o permiso: uso la variable acceso
/*Route::get('/archivos', [archivosController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/compras', [comprasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/ventas', [ventasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/almacen', [almacenController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/tesoreria', [tesoreriaController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/crm', [crmController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/produccion', [produccionController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/utilidades', [utilidadesController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');*/


Route::middleware(['auth', 'check.role:admin','check.ejercicio'])->group(function () {
    Route::get('/archivos', [archivosController::class, 'index']);
    Route::get('/compras', [comprasController::class, 'index']);
    Route::get('/ventas', [ventasController::class, 'index']);
    Route::get('/proyectos', [proyectosController::class, 'index']);
    Route::get('/almacen', [almacenController::class, 'index']);
    Route::get('/tesoreria', [tesoreriaController::class, 'index']);
    Route::get('/crm', [crmController::class, 'index']);
    Route::get('/produccion', [produccionController::class, 'index']);
    Route::get('/utilidades', [utilidadesController::class, 'index']);
});

/** Todas las rutas del menú Archivos * */
Route::get('/fpago', [fpagoController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_fpago', [fpagoController::class, 'insertarFpago'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_fpago', [fpagoController::class, 'actualizarFpago'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_fpago/{id}', [fpagoController::class, 'borrarFpago'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/fpago', [fpagoController::class, 'fkFpago'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

// Desactivado temporalmente: Sectores
// Route::get('/sectores', [sectoresController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
// Route::post('/insertar_en_sectores', [sectoresController::class, 'insertarSector'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
// Route::post('/actualizar_en_sectores', [sectoresController::class, 'actualizarSector'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
// Route::get('/borrar_en_sectores/{id}', [sectoresController::class, 'borrarSector'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
// Route::get('/clave_ajena/sectores', [sectoresController::class, 'fkSectores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/zonas', [zonasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_zonas', [zonasController::class, 'insertarZona'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_zonas', [zonasController::class, 'actualizarZona'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_zonas/{id}', [zonasController::class, 'borrarZona'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/zonas', [zonasController::class, 'fkZonas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/tarifas', [tarifasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_tarifas', [tarifasController::class, 'insertarTarifa'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_tarifas', [tarifasController::class, 'actualizarTarifa'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_tarifas/{id}', [tarifasController::class, 'borrarTarifa'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/tarifas', [tarifasController::class, 'fkTarifas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/familias', [familiasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_familias', [familiasController::class, 'insertarFamilias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_familias', [familiasController::class, 'actualizarFamilias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_familias/{id}', [familiasController::class, 'borrarFamilias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/familias', [familiasController::class, 'fkFamilias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/familias/importar', [familiasController::class, 'importarFamilias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/clientes', [clientesController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_clientes', [clientesController::class, 'insertarClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_clientes', [clientesController::class, 'actualizarClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_clientes/{id}', [clientesController::class, 'borrarClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/clientes', [clientesController::class, 'fkClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/fclientes', [fclientesController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_fclientes', [fclientesController::class, 'insertarFClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_fclientes', [fclientesController::class, 'actualizarFClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_fclientes/{id}', [fclientesController::class, 'borrarFClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/fclientes', [fclientesController::class, 'fkFClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/articulos', [articulosController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_articulos', [articulosController::class, 'insertarArticulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_articulos', [articulosController::class, 'actualizarArticulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_articulos/{id}', [articulosController::class, 'borrarArticulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/articulos', [articulosController::class, 'fkArticulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/vendedores', [vendedoresController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_vendedores', [vendedoresController::class, 'insertarVendedores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_vendedores', [vendedoresController::class, 'actualizarVendedores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_vendedores/{id}', [vendedoresController::class, 'borrarVendedores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/vendedores', [vendedoresController::class, 'fkVendedores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/proveedores', [proveedoresController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_proveedores', [proveedoresController::class, 'insertarProveedores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_proveedores', [proveedoresController::class, 'actualizarProveedores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_proveedores/{id}', [proveedoresController::class, 'borrarProveedores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/proveedores', [proveedoresController::class, 'fkProveedores'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/almacenes', [almacenesController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_almacenes', [almacenesController::class, 'insertarAlmacenes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_almacenes', [almacenesController::class, 'actualizarAlmacenes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_almacenes/{id}', [almacenesController::class, 'borrarAlmacenes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/almacenes', [almacenesController::class, 'fkAlmacenes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/bancos', [bancosController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_bancos', [bancosController::class, 'insertarBancos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_bancos', [bancosController::class, 'actualizarBancos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_bancos/{id}', [bancosController::class, 'borrarBancos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/bancos', [bancosController::class, 'fkBancos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/capitulos', [capitulosController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_capitulos', [capitulosController::class, 'insertarCapitulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_capitulos', [capitulosController::class, 'actualizarCapitulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_capitulos/{id}', [capitulosController::class, 'borrarCapitulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/capitulos', [capitulosController::class, 'fkCapitulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/capitulos/guardar_grupo_cap', [capitulosController::class, 'guardarGrupoCap'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/capitulos/importar', [capitulosController::class, 'importarCapitulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/categorias', [categoriasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_categorias', [categoriasController::class, 'insertarCategorias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_categorias', [categoriasController::class, 'actualizarCategorias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_categorias/{id}', [categoriasController::class, 'borrarCategorias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/categorias', [categoriasController::class, 'fkCategorias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/actividad-pro', [actividadproController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_actividad-pro', [actividadproController::class, 'insertarActividadPro'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_actividad-pro', [actividadproController::class, 'actualizarActividadPro'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_actividad-pro/{id}', [actividadproController::class, 'borrarActividadPro'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/actividad-pro', [actividadproController::class, 'fkActividadPro'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/fcli_acs', [fcliacsController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_fcli_acs', [fcliacsController::class, 'insertarFcliacs'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_fcli_acs', [fcliacsController::class, 'actualizarFcliacs'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_fcli_acs/{id}', [fcliacsController::class, 'borrarFcliacs'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/fcli_acs', [fcliacsController::class, 'fkFcliacs'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/alb-venta', [albventaController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_alb-venta', [albventaController::class, 'insertarAlbventa'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_alb-venta', [albventaController::class, 'actualizarAlbventa'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_alb-venta/{id}', [albventaController::class, 'borrarAlbventa'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/facturar_alb-venta/{id}/{fecha}/{num_factura}', [albventaController::class, 'facturarAlbventa'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/facturas-e', [facturaseController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_facturas-e', [facturaseController::class, 'insertarFacturase'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_facturas-e', [facturaseController::class, 'actualizarFacturase'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_facturas-e/{id}', [facturaseController::class, 'borrarFacturase'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/presupuestos', [presupuestosController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_presupuestos', [presupuestosController::class, 'insertarPresupuestos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_presupuestos', [presupuestosController::class, 'actualizarPresupuestos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_presupuestos/{id}', [presupuestosController::class, 'borrarPresupuestos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/aceptar_presupuestos/{id}', [presupuestosController::class, 'aceptarPresupuestos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/presupuestos/bootstrap', [presupuestosController::class, 'bootstrap'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/presupuestos/registro/{id}', [presupuestosController::class, 'obtenerRegistroLimpio'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/presupuestos/articulo-precio', [presupuestosController::class, 'obtenerPrecioArticulo'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/presupuestos/duplicar/{id}', [presupuestosController::class, 'duplicarPresupuesto'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/presupuestos/revisar/{id}', [presupuestosController::class, 'revisarPresupuesto'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/presupuestos/ultima-revision/{id}', [presupuestosController::class, 'ultimaRevision'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/presupuestos/cambiar-estado/{id}', [presupuestosController::class, 'cambiarEstado'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/presupuestos/bloqueos/{id}', [presupuestosController::class, 'consultarBloqueos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/presupuestos/documentos/{id}', [presupuestosController::class, 'obtenerDocumentacion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/presupuestos/documentos/{id}', [presupuestosController::class, 'subirDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/presupuestos/documentos/{id}/{docId}/descargar', [presupuestosController::class, 'descargarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::delete('/presupuestos/documentos/{id}/{docId}', [presupuestosController::class, 'borrarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/presupuestos/imprimir', [presupuestosController::class, 'imprimirEstudio'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/presupuestos/imprimir-gantt', [presupuestosController::class, 'imprimirGantt'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/pedidos_cl', [pedidosclController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_pedidos_cl', [pedidosclController::class, 'insertarPedidoscl'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_pedidos_cl', [pedidosclController::class, 'actualizarPedidoscl'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_pedidos_cl/{id}', [pedidosclController::class, 'borrarPedidoscl'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/servir_pedidos_cl/{id}', [pedidosclController::class, 'servirPedidoscl'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/alb-compra', [albcompraController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_alb-compra', [albcompraController::class, 'insertarAlbcompra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_alb-compra', [albcompraController::class, 'actualizarAlbcompra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_alb-compra/{id}', [albcompraController::class, 'borrarAlbcompra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/facturar_alb-compra/{id}/{fecha}/{num_factura}/{su_factura}', [albcompraController::class, 'facturarAlbcompra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/facturas-r', [facturasrController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_facturas-r', [facturasrController::class, 'insertarFacturasr'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_facturas-r', [facturasrController::class, 'actualizarFacturasr'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_facturas-r/{id}', [facturasrController::class, 'borrarFacturasr'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/pedidos_pr', [pedidosprController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_pedidos_pr', [pedidosprController::class, 'insertarPedidospr'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_pedidos_pr', [pedidosprController::class, 'actualizarPedidospr'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_pedidos_pr/{id}', [pedidosprController::class, 'borrarPedidospr'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/recepcionar_pedidos_pr/{id}/{su_alb}', [pedidosprController::class, 'recepcionarPedidospr'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/** Todas las rutas del menú Almacén * */
/** Todas las rutas del menú Proyectos * */
Route::get('/obras-visor-global', [obrasVisorGlobalController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/obras-visor-global/resumen', [obrasVisorGlobalController::class, 'obtenerResumen'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/obras-visor-global/reparto-gastos', [obrasVisorGlobalController::class, 'obtenerRepartoGastos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/inventario', [inventarioController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_inventario', [inventarioController::class, 'insertarInventario'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_inventario', [inventarioController::class, 'actualizarInventario'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_inventario/{id}', [inventarioController::class, 'borrarInventario'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/trasvases', [trasvasesController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_trasvases', [trasvasesController::class, 'insertarTrasvases'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_trasvases', [trasvasesController::class, 'actualizarTrasvases'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_trasvases/{id}', [trasvasesController::class, 'borrarTrasvases'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/reposauto', [reposautoController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/calcular_en_reposauto', [reposautoController::class, 'calcularReposauto'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_reposauto', [reposautoController::class, 'insertarReposauto'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/** Todas las rutas del menú Tesorería * */
Route::get('/cobros', [cobrosController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_cobros', [cobrosController::class, 'insertarCobros'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_cobros', [cobrosController::class, 'actualizarCobros'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_cobros/{id}', [cobrosController::class, 'borrarCobros'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/cobros/facturas_pendientes/{cdcl}', [cobrosController::class, 'facturasPendientesCliente'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/cobros/info_extra', [cobrosController::class, 'infoExtra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/remesas', [remesasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_remesas', [remesasController::class, 'insertarRemesas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_remesas', [remesasController::class, 'actualizarRemesas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_remesas/{id}', [remesasController::class, 'borrarRemesas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/remesas/cobros_pendientes', [remesasController::class, 'cobrosPendientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/remesas/info_extra', [remesasController::class, 'infoExtra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/mvcaja', [mvcajaController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_mvcaja', [mvcajaController::class, 'insertarMvcaja'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_mvcaja', [mvcajaController::class, 'actualizarMvcaja'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_mvcaja/{id}', [mvcajaController::class, 'borrarMvcaja'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/prtesoreria', [prtesoreriaController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/recalcular_en_prtesoreria', [prtesoreriaController::class, 'recalcularPrtesoreria'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/pagos', [pagosController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_pagos', [pagosController::class, 'insertarPagos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_pagos', [pagosController::class, 'actualizarPagos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_pagos/{id}', [pagosController::class, 'borrarPagos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/pagos/facturas_pendientes/{cdcpr}', [pagosController::class, 'facturasPendientesProveedor'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/pagos/info_extra', [pagosController::class, 'infoExtra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/pagos/pendientes_masivo', [pagosController::class, 'listarPendientesMasivo'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/pagos/cambio_masivo', [pagosController::class, 'cambioMasivo'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/transferencias', [transferenciasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_transferencias', [transferenciasController::class, 'insertarTransferencias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_transferencias', [transferenciasController::class, 'actualizarTransferencias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_transferencias/{id}', [transferenciasController::class, 'borrarTransferencias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/exportar_sepa_xml/{id}/{fecha_env}/{fecha_car}', [transferenciasController::class, 'exportarSEPAXML'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/transferencias/pagos_pendientes', [transferenciasController::class, 'pagosPendientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/transferencias/info_extra', [transferenciasController::class, 'infoExtra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/** Todas las rutas del menú CRM * */
Route::get('/llamadas', [llamadasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_llamadas', [llamadasController::class, 'insertarLlamadas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_llamadas', [llamadasController::class, 'actualizarLlamadas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_llamadas/{id}', [llamadasController::class, 'borrarLlamadas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/visitas', [visitasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/visitas', [visitasController::class, 'visitas_consulta'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/visitas_consulta', [visitasController::class, 'visitas_consulta'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_visitas', [visitasController::class, 'insertarVisitas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_visitas', [visitasController::class, 'actualizarVisitas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_visitas/{id}', [visitasController::class, 'borrarVisitas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clave_ajena/visitas', [visitasController::class, 'fkVisitas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/visitas/duplicar/{id}', [visitasController::class, 'duplicarVisita'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/visitas/ical/{id}', [visitasController::class, 'descargarIcal'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/visitas/listado', [visitasController::class, 'generarListadoVisitas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/visitas/facturas_cliente/{cdcl}', [visitasController::class, 'buscarFacturasCliente'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/visitas/cobros_cliente/{cdcl}', [visitasController::class, 'buscarCobrosCliente'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/visitas/presupuestos_cliente/{tipo}/{cdcl}', [visitasController::class, 'buscarPresupuestosCliente'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/visitas/tipos_gasto', [visitasController::class, 'obtenerTiposGasto'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/** Todas las rutas del menú Producción * */
Route::get('/partes', [partesController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_partes', [partesController::class, 'insertarPartes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_partes', [partesController::class, 'actualizarPartes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_partes/{id}', [partesController::class, 'borrarPartes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/maquinas', [maquinasController::class, 'index']);
Route::post('/insertar_en_maquinas', [maquinasController::class, 'insertarMaquinas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_maquinas', [maquinasController::class, 'actualizarMaquinas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_maquinas/{id}', [maquinasController::class, 'borrarMaquinas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/partes-p', [partespController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_partes-p', [partespController::class, 'insertarPartesp'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_partes-p', [partespController::class, 'actualizarPartesp'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_partes-p/{id}', [partespController::class, 'borrarPartesp'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/posibilidades-produccion', [posibilidadesProduccionController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/calcular_posibilidades_produccion', [posibilidadesProduccionController::class, 'calcularPosibilidadesProduccion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/necesidades-produccion', [necesidadesProduccionController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/calcular_necesidades_produccion', [necesidadesProduccionController::class, 'calcularNecesidadesProduccion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/** Todas las rutas del menú Utilidades * */
Route::get('/conexcontable', [conexcontableController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/contabilizar_en_conexcontable/{test}', [conexcontableController::class, 'contabilizarConexcontable'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/importatarifas', [importatarifasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_importatarifas/{test}', [importatarifasController::class, 'insertarImportatarifas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/parametros', [parametrosController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_parametros', [parametrosController::class, 'actualizarParametros'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/hmail', [hmailController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_hmail', [hmailController::class, 'insertarHmail'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_hmail', [hmailController::class, 'actualizarHmail'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_hmail/{id}', [hmailController::class, 'borrarHmail'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/hincidencias', [hincidenciasController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_hincidencias', [hincidenciasController::class, 'insertarHincidencias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_hincidencias', [hincidenciasController::class, 'actualizarHincidencias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_hincidencias/{id}', [hincidenciasController::class, 'borrarHincidencias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

Route::get('/clave_ajena/paises', [paisesController::class, 'index'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/insertar_en_paises', [paisesController::class, 'insertarPais'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/actualizar_en_paises', [paisesController::class, 'actualizarPais'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/borrar_en_paises/{id}', [paisesController::class, 'borrarPais'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/* Route::get('/ayuda', function(){
  return view('layouts.ayuda');
  }
  ); */
Route::get('/ayuda', [ayudaController::class, 'index']);

Route::get('/mapa_web', [mapawebController::class, 'index']);

// FCO - para impresión en PDF
Route::get('imprimir/{html_string}', [impresionController::class, 'convert_html_to_pdf']);


// FCO - para exportar Excel
Route::post('/exportar_excel_paso_1', [excelController::class, 'guardarHtmlEnSesion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/exportar_excel_paso_2', [excelController::class, 'exportarExcel'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

// FCO/Diego - para exportar PDF el manual
Route::post('/exportar_pdf_paso_1', [exportarPDFController::class, 'guardarHtmlEnSesion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/exportar_pdf_paso_2', [exportarPDFController::class, 'exportarPDF'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

// FCO - para subir documentos
Route::post('/subir_documento', [ajaxController::class, 'subirDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/mover_documento', [ajaxController::class, 'moverDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/**
 * Peticiones Ajax
 */
Route::post('/obtener_registros/{entidad}/{preguntas}', [ajaxController::class, 'obtenerTodosRegistros'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/obtener_registros/{entidad}/{campo}/{valor}', [ajaxController::class, 'obtenerRegistros'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/obtener_registro/{entidad}/{id}', [ajaxController::class, 'obtenerUnRegistro'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/obtener_registros_preguntas_orden/{entidad}/{preguntas}/{orden}/{campos}', [ajaxController::class, 'obtenerTodosRegistros'])->where('preguntas', '.*')->middleware('auth', 'check.role:admin', 'check.ejercicio');


Route::get('email/{html_string}', [enviomailController::class, 'enviar_pdf_email'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/ver_documento/{entidad}/{nombre_archivo}', [gestiondocumentosController::class, 'verDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');


/**
 * Rutas adicionales Ventana Artículos (ay_obras_dev_11 - Fase 1 y Fase 2)
 */
Route::post('/articulos/historico_ventas/{id}', [articulosController::class, 'obtenerHistoricoVentas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/historico_compras/{id}', [articulosController::class, 'obtenerHistoricoCompras'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/instalaciones_obra/{id}', [articulosController::class, 'obtenerInstalacionesObra'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/recalcular_descompuesto', [articulosController::class, 'recalcularDescompuesto'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/documentacion/{id}', [articulosController::class, 'obtenerDocumentacion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/guardar_documento', [articulosController::class, 'guardarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/borrar_documento/{doc_id}', [articulosController::class, 'borrarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/imagen/{id}', [articulosController::class, 'obtenerImagen'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/subir_imagen', [articulosController::class, 'subirImagen'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/borrar_imagen/{id}', [articulosController::class, 'borrarImagen'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/duplicar/{id}', [articulosController::class, 'duplicarArticulo'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/listado', [articulosController::class, 'generarListadoArticulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/articulos/plantilla_xlsx', [articulosController::class, 'descargarPlantillaXlsx'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/importar_xlsx', [articulosController::class, 'importarXlsx'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/previsualizar_bc3', [articulosController::class, 'previsualizarBc3'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/articulos/importar_bc3', [articulosController::class, 'importarBc3'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/**
 * Rutas adicionales Ventana Clientes (ay_obras_dev_11)
 */
Route::post('/clientes/documentacion/{id}', [clientesController::class, 'obtenerDocumentacion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/guardar_documento', [clientesController::class, 'guardarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/borrar_documento/{doc_id}', [clientesController::class, 'borrarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/historico_presup_pedidos/{id}', [clientesController::class, 'obtenerHistoricoPresupPedidos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/historico_ventas/{id}', [clientesController::class, 'obtenerHistoricoVentas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/lineas_documento/{tipo}/{cod}', [clientesController::class, 'obtenerLineasDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/historico_articulos/{id}', [clientesController::class, 'obtenerHistoricoArticulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/obras_asistencias/{id}', [clientesController::class, 'obtenerObrasYAsistencias'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/crm_visitas/{id}', [clientesController::class, 'obtenerVisitasCrm'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/calcular_riesgo', [clientesController::class, 'calcularRiesgoCliente'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/duplicar/{id}', [clientesController::class, 'duplicarCliente'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/listado', [clientesController::class, 'generarListadoClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/clientes/plantilla_xlsx', [clientesController::class, 'descargarPlantillaXlsx'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/clientes/importar_xlsx', [clientesController::class, 'importarXlsx'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/**
 * Rutas adicionales Ventana Proveedores (ay_obras_dev_11)
 */
Route::post('/proveedores/documentacion/{id}', [proveedoresController::class, 'obtenerDocumentacion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/proveedores/guardar_documento', [proveedoresController::class, 'guardarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/proveedores/borrar_documento/{doc_id}', [proveedoresController::class, 'borrarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/proveedores/historico_compras_facturas/{id}', [proveedoresController::class, 'obtenerHistoricoComprasFacturas'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/proveedores/lineas_documento/{tipo}/{cod}', [proveedoresController::class, 'obtenerLineasDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/proveedores/historico_articulos/{id}', [proveedoresController::class, 'obtenerHistoricoArticulos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/proveedores/duplicar/{id}', [proveedoresController::class, 'duplicarProveedor'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/proveedores/listado', [proveedoresController::class, 'generarListado'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/proveedores/plantilla_xlsx', [proveedoresController::class, 'descargarPlantillaXlsx'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/proveedores/importar_xlsx', [proveedoresController::class, 'importarXlsx'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

/**
 * Rutas adicionales Ventana Futuros Clientes (CRM - ay_obras_dev_11)
 */
Route::post('/fclientes/documentacion/{id}', [fclientesController::class, 'obtenerDocumentacion'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/fclientes/documento/{id_fcli}/{id_doc}', [fclientesController::class, 'descargarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/crm_visitas/{id}', [fclientesController::class, 'obtenerVisitasCrm'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/guardar_documento', [fclientesController::class, 'guardarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/borrar_documento', [fclientesController::class, 'borrarDocumento'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/presupuestos/{id}', [fclientesController::class, 'obtenerPresupuestos'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/lineas_presupuesto/{id}', [fclientesController::class, 'obtenerLineasPresupuesto'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/archivar_visita', [fclientesController::class, 'archivarVisita'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/traspasar/{id}', [fclientesController::class, 'traspasarACliente'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/duplicar/{id}', [fclientesController::class, 'duplicarFCliente'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/listado', [fclientesController::class, 'generarListadoFClientes'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::get('/fclientes/plantilla_xlsx', [fclientesController::class, 'descargarPlantillaXlsx'])->middleware('auth', 'check.role:admin', 'check.ejercicio');
Route::post('/fclientes/importar_xlsx', [fclientesController::class, 'importarXlsx'])->middleware('auth', 'check.role:admin', 'check.ejercicio');

