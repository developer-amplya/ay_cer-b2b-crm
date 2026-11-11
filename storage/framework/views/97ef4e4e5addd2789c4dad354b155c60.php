

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('layouts.archivos_menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Artículos</h2>
    <br>
                <!-- Formulario de articulos -->
    <form method="POST" class="form-horizontal" id="form-articulos" data-entidad="articulos" onsubmit="guardarForm()">
    <!-- Pestañas -->
    <ul class="nav nav-tabs nav-justified" id="tabs">
        <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">GENERAL</h3></a></li>
        <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">PRECIOS</h3></a></li>
        <li><a href="#tab3" data-toggle="tab"><h3 class="titulo-pestanya">OFERTAS</h3></a></li>
        <li><a href="#tab4" data-toggle="tab"><h3 class="titulo-pestanya">WEB</h3></a></li>
        <li><a href="#tab5" data-toggle="tab"><h3 class="titulo-pestanya">DOCUMENTAL</h3></a></li>
        <li><a href="#tab6" data-toggle="tab"><h3 class="titulo-pestanya">ESCANDALLOS</h3></a></li>
    </ul>

    <!-- Contenido de las pestañas -->
    <div class="tab-content clearfix">
        <!-- Pestaña 1 ----------------------------------------------------- -->
        <div id="tab1" class="tab-pane fade in active">

            <!-- Este include muestra los errores de validación a nivel de servidor -->
            <?php echo $__env->make('errors.errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        	<!-- Aquí se mostrarán los mensajes flash -->
			<?php echo $__env->make('errors.errors-and-messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>



                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a class="borrar-articulos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="articulos">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>

                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_8">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>

                <!-- Token para prevenir el cross-site request forgery o falsificación
                de petición en sitios cruzados -->
                <?php echo e(csrf_field()); ?>


                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">

                    <!-- Código -->
                    <div class="form-group">
                        <label for="id">Código:</label>
                        <input type="text" id="id" name="id"  class="form-control" value="<?php echo e(old('id')); ?>" readonly="readonly">
                    </div>

                    <!-- Nombre  -->
                    <div class="form-group">
                        <label for="AR_DENO">Denominación:</label>
                        <input type="text" id="AR_DENO" name="AR_DENO"  class="form-control" value="<?php echo e(old('AR_DENO')); ?>">
                    </div>

                    <!-- Referencia -->
                    <div class="form-group">
                        <label for="AR_REF">Referencia:</label>
                        <input type="text" id="AR_REF" name="AR_REF"  class="form-control" value="<?php echo e(old('AR_REF')); ?>">
                    </div>

                    <!-- Código Barras -->
                    <div class="form-group">
                        <label for="AR_BAR">Código Barras:</label>
                        <input type="text" id="AR_BAR" name="AR_BAR"  class="form-control" value="<?php echo e(old('AR_BAR')); ?>">
                    </div>

                    <!-- Stock -->
                    <div class="form-group">
                        <label for="AR_PST">¿Stock?:</label>
                        <select id="AR_PST" name="AR_PST" class="form-control">
                            <option value="">Seleccione una opción</option>
                            <option value="N" <?php echo e((old("AR_PST") == "N" ? "selected":"")); ?>>N</option>
                        </select>                    </div>

                    <div class="form-group">
                        <label for="AR_GRP_DENO"><span class="asterisco">(*)</span> Grupo:</label>
                        <!--Quito el required de aquí y lo dejo en la DENO, ya que el validador w3c lo requiere-->
                        <input type="hidden" id="AR_GRP" name="AR_GRP" class="form-control" value="<?php echo e(old('AR_GRP')); ?>">
                        <input type="text" aria-labelledby="AR_GRP" required="required" name="AR_GRP_DENO" id="AR_GRP_DENO" class="form-control" value="<?php echo e(old('AR_GRP_DENO')); ?>" readonly="readonly">
                        <button type="button" aria-labelledby="AR_GRP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-entidad-e="grupos" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="Familia, Nombre Familia" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="AR_GRP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="familias" data-formulario="form-articulos" data-clave-ajena="AR_GRP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="AR_GRP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="grupos">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Familia -->
                    <div class="form-group">
                        <label for="AR_FAM_DENO"><span class="asterisco">(*)</span> Familia:</label>
                        <input type="hidden" id="AR_FAM" name="AR_FAM" class="form-control" value="<?php echo e(old('AR_FAM')); ?>">
                        <input type="text" aria-labelledby="AR_FAM" required="required" name="AR_FAM_DENO" id="AR_FAM_DENO" class="form-control" value="<?php echo e(old('AR_FAM_DENO')); ?>" readonly="readonly">
                        <button type="button" aria-labelledby="AR_FAM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="Familia, Nombre Familia" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="AR_FAM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="familias" data-formulario="form-articulos" data-clave-ajena="AR_FAM">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="AR_FAM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="familias">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">

                    <div class="form-group">
                        <label for="AR_PRV_DENO"><span class="asterisco">(*)</span> Proveedor:</label>
                        <input type="hidden" id="AR_PRV" name="AR_PRV" class="form-control" value="<?php echo e(old('AR_PRV')); ?>">
                        <input type="text" aria-labelledby="AR_PRV" name="AR_PRV_DENO" id="AR_PRV_DENO" class="form-control" value="<?php echo e(old('AR_PRV_DENO')); ?>" readonly="readonly">
                        <button type="button" aria-labelledby="AR_PRV" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="AR_PRV" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-articulos" data-clave-ajena="AR_PRV">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="AR_PRV" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Precio Tarifa -->
                    <div class="form-group">
                        <label for="AR_PTA">Precio Tarifa:</label>
                        <input type="number" step="0.01" min="0" id="AR_PTA" name="AR_PTA"  class="form-control" value="<?php echo e(old('AR_PTA')); ?>">
                    </div>

                    <!-- Dto -->
                    <div class="form-group">
                        <label for="AR_DTO"><abbr title="Descuento">Dto</abbr>:</label>
                        <input type="number" step="0.01" min="0" max="100" id="AR_DTO" name="AR_DTO"  class="form-control" value="<?php echo e(old('AR_DTO')); ?>">
                    </div>

                    <!-- Precio Coste -->
                    <div class="form-group">
                        <label for="AR_PCO">Precio Coste:</label>
                        <input type="number" step="0.01" min="0" id="AR_PCO" name="AR_PCO"  class="form-control" value="<?php echo e(old('AR_PCO')); ?>">
                    </div>

                    <!-- Precio Medio Coste -->
                    <div class="form-group">
                        <label for="AR_PMC">Precio Medio Coste:</label>
                        <input type="number" step="0.01" min="0" id="AR_PMC" name="AR_PMC"  class="form-control" value="<?php echo e(old('AR_PMC')); ?>">
                    </div>

                    <!-- Tipo IVA  -->
                    <div class="form-group">
                        <label for="AR_TIVA">Tipo <abbr title="Impuesto Valor Añadido">IVA</abbr>:</label>
                        <select id="AR_TIVA" name="AR_TIVA" class="form-control">
                            <option value="">Seleccione una opción</option>
                            <option value="0" <?php echo e((old("AR_TIVA") == "0" ? "selected":"")); ?>>0 - Normal</option>
                            <option value="1" <?php echo e((old("AR_TIVA") == "1" ? "selected":"")); ?>>1 - Reducido</option>
                            <option value="2" <?php echo e((old("AR_TIVA") == "2" ? "selected":"")); ?>>2 - Super-Reducido</option>
                            <option value="3" <?php echo e((old("AR_TIVA") == "3" ? "selected":"")); ?>>3 - Exento</option>
                        </select>
                    </div>

                    <!-- PVP -->
                    <div class="form-group">
                        <label for="AR_PVP"><abbr title="Precio de Venta al Público">PVP</abbr>:</label>
                        <input type="number" step="0.1" min="0" id="AR_PVP" name="AR_PVP"  class="form-control" value="<?php echo e(old('AR_PVP')); ?>">
                    </div>

                </div>

                <div class="contenido-pestanya col-sm-12">
                    <!-- Stock por Almacenes -->
                    <div class="form-group">
                        <label for="id_alm">Stock por Almacenes:</label>
                        <input type="hidden" id="AR_STOK_" name="AR_STOK_" class="form-control" value="<?php echo e(old('AR_STOK_')); ?>">
                        <input type="hidden" id="AR_STOK" name="AR_STOK" class="form-control" value="<?php echo e(old('AR_STOK')); ?>" data-tabla="tabla_ar_stok">
                        <table class="table" id="form_ar_stok">
                            <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="form_ar_stok" type="text" id="id_alm" value="" placeholder="Cd Alm" data-requerido="required" readonly="readonly"></td>
                                    <td><button aria-labelledby="form_ar_stok" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input aria-labelledby="form_ar_stok" type="text" id="almdeno" value="" placeholder="Nombre Alm" readonly="readonly"></td>
                                    <td><input aria-labelledby="form_ar_stok" type="text" id="id_ubi" value="" placeholder="Ubicación"></td>
                                    <td><input aria-labelledby="form_ar_stok" type="number" id="id_stk" value="" step="0.01" placeholder="Stock"></td>
                                    <td><input aria-labelledby="form_ar_stok" type="number" id="id_min" value="" step="0.01" placeholder="Mínimo"></td>
                                    <td><input aria-labelledby="form_ar_stok" type="number" id="id_pedir" value="" step="0.01" placeholder="Pedir de"></td>
                                    <td><input aria-labelledby="form_ar_stok" type="number" id="id_max" value="" step="0.01" placeholder="Máximo"></td>
                                    <td><button aria-labelledby="form_ar_stok" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_stok" data-tabla="tabla_ar_stok"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="form_ar_stok" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_stok" data-tabla="tabla_ar_stok"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_ar_stok" class="datagrid" data-form="form_ar_stok" data-campo-rel="AR_STOK" data-cols-nograbables="1" data-cols-novisibles="">
                            <thead>
                                <tr>
                                    <th>Cd Alm</th>
                                    <th>Nombre Alm</th>
                                    <th>Ubicación</th>
                                    <th>Stock</th>
                                    <th>Mínimo</th>
                                    <th>Pedir de</th>
                                    <th>Máximo</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>
                </div>

        </div>

        <!-- Pestaña 2 ----------------------------------------------------- -->
        <div id="tab2" class="tab-pane fade" style="padding: 25px">

            <div class="buttons-area clearfix">
                <!-- borrar -->
                <a class="borrar-articulos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> Borrar
                </a>

                <!-- buscar -->
                <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </button>

                <!-- nuevo -->
                <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- guardar -->
                <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="articulos">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>

                <!-- Ayuda del formulario -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_8">
                    <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </a>
            </div>

            <!-- Izquierda -->
            <div class="entity-form-left col-sm-6">

                <!-- Precios Otros Proveedores -->
                <div class="form-group">
                    <label for="ar_pop_id">Precios Otros Proveedores:</label>
                    <input type="hidden" id="AR_POP_" name="AR_POP_" class="form-control" value="<?php echo e(old('AR_POP_')); ?>">
                    <input type="hidden" id="AR_POP" name="AR_POP" class="form-control" value="<?php echo e(old('AR_POP')); ?>" data-tabla="tabla_ar_pop">
                    <table class="table" id="form_ar_pop">
                        <tbody><tr data-tipo=form>
                                <td><input aria-labelledby="form_ar_pop" type="text" id="ar_pop_id" name="ar_pop_id" value="" placeholder="Prov" readonly="readonly" data-requerido="required"></td>
                                <td><button aria-labelledby="form_ar_pop" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-entidad-e="ar_pop" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                </td>
                                <td><input aria-labelledby="form_ar_pop" type="text" id="ar_pop_deno" name="ar_pop_deno" value="" placeholder="Nombre Prov" readonly="readonly"></td>
                                <td><input aria-labelledby="form_ar_pop" type="number" id="ar_pop_tar" name="ar_pop_tar" value="" step="0.01" placeholder="Precio Tarifa"></td>
                                <td><input aria-labelledby="form_ar_pop" type="number" id="ar_pop_dto" name="ar_pop_dto" value="" step="0.01" placeholder="%Dto"></td>
                                <td><input aria-labelledby="form_ar_pop" type="text" id="ar_pop_ref" name="ar_pop_ref" value="" placeholder="Referencia"></td>
                                <td><button aria-labelledby="form_ar_pop" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_pop" data-tabla="tabla_ar_pop"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="form_ar_pop" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_pop" data-tabla="tabla_ar_pop"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>

                    <table id="tabla_ar_pop" class="datagrid" data-form="form_ar_pop" data-campo-rel="AR_POP" data-cols-nograbables="1" data-cols-novisibles="">
                        <thead>
                            <tr>
                                <th>Prov</th>
                                <th>Nombre Prov</th>
                                <th>Precio Tarifa</th>
                                <th><abbr title="Descuento">%Dto</abbr></th>
                                <th>Referencia</th>
                            </tr>
                        </thead>

                        <tbody class="tbody-grids">
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- Derecha -->
            <div class="entity-form-right col-sm-6">
                <!-- Tarifas de Precios Especiales -->
                <div class="form-group">
                    <label for="id_tar">Tarifas de Precios Especiales:</label>
                    <input type="hidden" id="AR_TARI_" name="AR_TARI_" class="form-control" value="<?php echo e(old('AR_TARI_')); ?>">
                    <input type="hidden" id="AR_TARI" name="AR_TARI" class="form-control" value="<?php echo e(old('AR_TARI')); ?>" data-tabla="tabla_ar_tari">
                    <table class="table" id="form_ar_tari">
                        <tbody><tr data-tipo=form>
                                <td><input aria-labelledby="form_ar_tari" type="text" id="id_tar" value="" placeholder="Cd Tarifa" readonly="readonly" data-requerido="required"></td>
                                <td><button aria-labelledby="form_ar_tari" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO" data-campos-cabecera="Tarifa, Nombre Tarifa" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                </td>
                                <td><input aria-labelledby="form_ar_tari" type="text" id="tp_deno" value="" placeholder="Nombre Tarifa" readonly="readonly"></td>
                                <td><input aria-labelledby="form_ar_tari" type="hidden" id="cambiar" value=""></td>
                                <td><input aria-labelledby="form_ar_tari" type="number" id="tp_pvp" value="" step="0.01" placeholder="PVP"></td>
                                <td><input aria-labelledby="form_ar_tari" type="hidden" id="cambiar2" value=""></td>
                                <td><button aria-labelledby="form_ar_tari" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_tari" data-tabla="tabla_ar_tari"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="form_ar_tari" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_tari" data-tabla="tabla_ar_tari"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>

                    <table id="tabla_ar_tari" class="datagrid" data-form="form_ar_tari" data-campo-rel="AR_TARI" data-cols-nograbables="1" data-cols-novisibles="2,4">
                        <thead>
                            <tr>
                                <th>Cd Tarifa</th>
                                <th>Nombre Tarifa</th>
                                <th></th>
                                <th><abbr title="Precio de Venta al Público">PVP</abbr>:</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody class="tbody-grids">
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

        <!-- Pestaña 3 ----------------------------------------------------- -->
        <div id="tab3" class="tab-pane fade" style="padding: 25px">

            <div class="buttons-area clearfix">
                <!-- borrar -->
                <a class="borrar-articulos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> Borrar
                </a>

                <!-- buscar -->
                <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </button>

                <!-- nuevo -->
                <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- guardar -->
                <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="articulos">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>

                <!-- Ayuda del formulario -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_8">
                    <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </a>
            </div>

            <!-- Izquierda -->
            <!--<div class="entity-form-left col-sm-6">-->
            <!-- Fechas -->
            <!-- A petición de Juan Carlos, se oculta este campo
            <div class="form-group">
                <label for="AR_FECHAS">Fechas:</label>
                <input type="hidden" id="AR_FECHAS_" name="AR_FECHAS_"  class="form-control" value="<?php echo e(old('AR_FECHAS_')); ?>">
                <input type="hidden" id="AR_FECHAS" name="AR_FECHAS"  class="form-control" value="<?php echo e(old('AR_FECHAS')); ?>" data-tabla="tabla_ar_fechas">
                <table id="tabla_ar_fechas" class="datagrid"  data-form="form_ar_fechas" data-campo-rel="AR_FECHAS" data-cols-nograbables="" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>Última Compra/Última venta</th>
                        </tr>
                    </thead>

                    <tbody>
                    </tbody>
                </table>
            </div>-->

            <!-- Ofertas de Venta -->
            <div class="form-group">
                <label for="ofv_pvp">Ofertas de Venta:</label>
                <input type="hidden" id="AR_OFV_" name="AR_OFV_" class="form-control" value="<?php echo e(old('AR_OFV_')); ?>">
                <input type="hidden" id="AR_OFV" name="AR_OFV" class="form-control" value="<?php echo e(old('AR_OFV')); ?>" data-tabla="tabla_ar_ofv">
                <table class="table" id="form_ar_ofv">
                    <tbody>
                        <tr data-tipo=form>
                            <td><!--<input type="date" id="desde_fecha" value="" placeholder="Desde Fecha">-->
                                <div class="span10 col-md-11 calendario">
                                    <input aria-labelledby="form_ar_ofv" type="text" id="desde_fecha" name="desde_fecha" value="" placeholder="Desde Fecha" class="form-control">
                                </div>
                            </td>
                            <td><!--<input type="date" id="hasta_fecha" value="" placeholder="Hasta Fecha">-->
                                <div class="span10 col-md-11 calendario">
                                    <input aria-labelledby="form_ar_ofv" type="text" id="hasta_fecha" name="hasta_fecha" value="" placeholder="Hasta Fecha" class="form-control">
                                </div>
                            </td>
                            <td><input aria-labelledby="form_ar_ofv" type="number" id="ofv_pvp" value="" step="0.01" min="0" placeholder="PVP"></td>
                            <td><input aria-labelledby="form_ar_ofv" type="number" id="ofv_dto" value="" step="0.01" min="0" max="100" placeholder="%Dto"></td>
                            <td><input aria-labelledby="form_ar_ofv" type="text" id="ofv_tari" value="" placeholder="Tarifa"></td>
                            <td><input aria-labelledby="form_ar_ofv" type="number" id="ofv_min" value="" min="0" step="0.01" placeholder="Uds. Mínimo"></td>
                            <td><input aria-labelledby="form_ar_ofv" type="text" id="ofv_cli" value="" placeholder="Tipo Cliente"></td>
                            <td><button aria-labelledby="form_ar_ofv" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_ofv" data-tabla="tabla_ar_ofv"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button aria-labelledby="form_ar_ofv" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_ofv" data-tabla="tabla_ar_ofv"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_ar_ofv" class="datagrid" data-form="form_ar_ofv" data-campo-rel="AR_OFV" data-cols-nograbables="" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>Desde Fecha</th>
                            <th>Hasta Fecha</th>
                            <th><abbr title="Precio de Venta al Público">PVP</abbr>:</th>
                            <th><abbr title="Descuento">%Dto</abbr></th>
                            <th>Tarifa</th>
                            <th>Uds. Mínimo</th>
                            <th>Tipo Cliente</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>

            <!-- Ofertas de Compra -->
            <div class="form-group">
                <label for="ar_ofc_pvp">Ofertas de Compra:</label>
                <input type="hidden" id="AR_OFC_" name="AR_OFC_" class="form-control" value="<?php echo e(old('AR_OFC_')); ?>">
                <input type="hidden" id="AR_OFC" name="AR_OFC" class="form-control" value="<?php echo e(old('AR_OFC')); ?>" data-tabla="tabla_ar_ofc">
                <table class="table" id="form_ar_ofc">
                    <tbody><tr data-tipo=form>
                            <td><input aria-labelledby="form_ar_ofc" type="text" id="ar_ofc_id" name="ar_ofc_id" value="" placeholder="Prov" data-requerido="required" readonly="readonly"></td>
                            <td><button aria-labelledby="form_ar_ofc" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-entidad-e="ar_ofc" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </td>
                            <td><input aria-labelledby="form_ar_ofc" type="text" id="ar_ofc_deno" name="ar_ofc_deno" value="" placeholder="Nombre Prov" readonly="readonly"></td>
                            <td>
                                <div class="span10 col-md-11 calendario">
                                    <input aria-labelledby="form_ar_ofc" type="text" id="ar_ofc_desde" name="ar_ofc_desde" value="Desde Fecha"  class="form-control">
                                </div>
                            </td>
                            <td>
                                <div class="span10 col-md-11 calendario">
                                    <input aria-labelledby="form_ar_ofc" type="text" id="ar_ofc_hasta" name="ar_ofc_hasta" value="Hasta Fecha"  class="form-control">
                                </div>
                            </td>
                            <td><input aria-labelledby="form_ar_ofc" type="number" id="ar_ofc_pvp" name="ar_ofc_pvp" value="" step="0.01" placeholder="PVP"></td>
                            <td><input aria-labelledby="form_ar_ofc" type="number" id="ar_ofc_dto" name="ar_ofc_dto" value="" step="0.01" placeholder="%Dto"></td>
                            <td><button aria-labelledby="form_ar_ofc" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_ofc" data-tabla="tabla_ar_ofc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button aria-labelledby="form_ar_ofc" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_ofc" data-tabla="tabla_ar_ofc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_ar_ofc" class="datagrid" data-form="form_ar_ofc" data-campo-rel="AR_OFC" data-cols-nograbables="1" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>Prov</th>
                            <th>Nombre Prov</th>
                            <th>Desde Fecha</th>
                            <th>Hasta Fecha</th>
                            <th><abbr title="Precio de Venta al Público">PVP</abbr>:</th>
                            <th><abbr title="Descuento">%Dto</abbr></th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>

            <!-- Composición en caso de ser kit -->
            <!-- OCULTO A PETICIÓN DE JUAN CARLOS
            <div class="form-group">
                 <label for="AR_KIT">Composición en caso de ser kit:</label>
                 <input type="hidden" id="AR_KIT_" name="AR_KIT_"  class="form-control" value="<?php echo e(old('AR_KIT_')); ?>">
                 <input type="hidden" id="AR_KIT" name="AR_KIT"  class="form-control" value="<?php echo e(old('AR_KIT')); ?>" data-tabla="tabla_ar_kit">
                 <table class="table" id="form_ar_kit">
                     <tbody><tr data-tipo=form>
                             <td><input type="text" id="kit_cdar" name="kit_cdar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                             <td><button type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO" data-campos-clave-ajena="">
                                         <i class="glyphicon glyphicon-search"></i>
                                 </button>
                             </td>
                             <td><input type="text" id="kit_ar_deno" name="kit_ar_deno" value="" placeholder="Nombre Artículo" readonly="readonly"></td>
                             <td><input type="number" id="kit_uds" name="kit_uds" value="" step="0.01" placeholder="Unidades"></td>
                             <td><input type="number" id="kit_pvp" name="kit_pvp" value="" step="0.01" placeholder="PVP"></td>
                             <td><button type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_kit" data-tabla="tabla_ar_kit"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                             <td><button type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_kit" data-tabla="tabla_ar_kit"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                         </tr>
                     </tbody>
                 </table>

                 <table id="tabla_ar_kit" class="datagrid"  data-form="form_ar_kit" data-campo-rel="AR_KIT" data-cols-nograbables="1" data-cols-novisibles="">
                     <thead>
                         <tr>
                             <th>Artículo</th>
                             <th>Nombre Artículo</th>
                             <th>Unidades</th>
                             <th><abbr title="Precio de Venta al Público">PVP</abbr>:</th>
                         </tr>
                     </thead>

                     <tbody>
                     </tbody>
                 </table>
             </div>-->

            <!--</div>-->

            <!-- Derecha -->
            <!--<div class="entity-form-right col-sm-6">

            </div>-->

        </div>

        <!-- Pestaña 4 ----------------------------------------------------- -->
        <div id="tab4" class="tab-pane fade" style="padding: 25px">
            <div class="buttons-area clearfix">
                <!-- borrar -->
                <a class="borrar-articulos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> Borrar
                </a>

                <!-- buscar -->
                <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </button>

                <!-- nuevo -->
                <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- guardar -->
                <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="articulos">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>

                <!-- Ayuda del formulario -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_8">
                    <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </a>
            </div>

            <!-- Izquierda -->
            <div class="entity-form-left col-sm-6">
                <!-- Sitio web para descripción detalle -->
                <div class="form-group">
                    <label for="AR_WEB">Sitio web para descripción detalle:</label>
                    <input type="text" id="AR_WEB" name="AR_WEB"  class="form-control" value="<?php echo e(old('AR_WEB')); ?>">
                </div>

                <!-- Comercio electrónico  -->
                <div class="form-group">
                    <label for="AR_CME">¿Comercio Electrónico?:</label>
                    <div class="input-box">
                        <fieldset>
                            <legend>
                                <input type="radio"  aria-labelledby="form-articulos" id="AR_CME" name="AR_CME" value="1" <?php echo e(old('AR_CME')=="1" ? 'checked='.'"'.'checked'.'"' : ''); ?> > Sí
                                       &nbsp;&nbsp;&nbsp;
                                       <input type="radio" aria-labelledby="form-articulos" name="AR_CME" value="0" <?php echo e(old('AR_CME')=="0" ? 'checked='.'"'.'checked'.'"' : ''); ?> > No
                            </legend>
                        </fieldset>
                    </div>
                </div>

                <!-- Descripción Extendida -->
                <div class="form-group">
                    <label for="AR_DSL">Descripción Extendida:</label>
                    <textarea id="AR_DSL" name="AR_DSL" rows="2" cols="42"> <?php echo e(old('AR_DSL')); ?></textarea>
                </div>

            </div>

            <!-- Derecha -->
            <div class="entity-form-right col-sm-6">
                <!-- Descripción Técnica Comercio Electrónico -->
                <div class="form-group">
                    <label for="ar_tcn_item">Descripción Técnica Comercio Electrónico:</label>
                    <input type="hidden" id="AR_TCN_" name="AR_TCN_" class="form-control" value="<?php echo e(old('AR_TCN_')); ?>">
                    <input type="hidden" id="AR_TCN" name="AR_TCN" class="form-control" value="<?php echo e(old('AR_TCN')); ?>" data-tabla="tabla_ar_tcn">
                    <table class="table" id="form_ar_tcn">
                        <tbody><tr data-tipo=form>
                                <td><input aria-labelledby="form_ar_tcn" type="text" id="ar_tcn_item" name="ar_tcn_item" value="" placeholder="Item" data-requerido="required"></td>
                                <td><input aria-labelledby="form_ar_tcn" type="text" id="ar_tcn_des" name="ar_tcn_des" value="" placeholder="Descripción"></td>
                                <td><button aria-labelledby="form_ar_tcn" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_tcn" data-tabla="tabla_ar_tcn"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="form_ar_tcn" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_tcn" data-tabla="tabla_ar_tcn"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>

                    <table id="tabla_ar_tcn" class="datagrid"  data-form="form_ar_tcn" data-campo-rel="AR_TCN" data-cols-nograbables="" data-cols-novisibles="">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Descripción</th>
                            </tr>
                        </thead>

                        <tbody class="tbody-grids">
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Pestaña 5 ----------------------------------------------------- -->
        <div id="tab5" class="tab-pane fade" style="padding: 25px">
            <!-- Gestión Documental-->
            <div id="ar_ldoc_grid" class="form-group">
                <label for="id_deno">Gestión Documental</label>
                <input aria-labelledby="ar_ldoc_grid" type="hidden" id="AR_LDOC_" name="AR_LDOC_" class="form-control" value="<?php echo e(old('AR_LDOC_')); ?>">
                <input aria-labelledby="ar_ldoc_grid" type="hidden" id="AR_LDOC" name="AR_LDOC" class="form-control" value="<?php echo e(old('AR_LDOC')); ?>" data-tabla="tabla_ar_ldoc">
                <table class="table" id="form_ar_ldoc">
                    <tbody>
                        <tr data-tipo=form>
                            <td><input aria-labelledby="ar_ldoc_grid" type="text" id="id_deno" name="id_deno" value="" placeholder="Denominación" data-requerido="required"></td>
                            <td><input aria-labelledby="ar_ldoc_grid" type="text" id="id_fecha" name="id_fecha" value="" placeholder="Fecha" data-requerido="required" readonly="readonly"></td>
                            <td><input aria-labelledby="ar_ldoc_grid" type="text" id="id_autor" name="id_autor" value="" placeholder="Autor" data-requerido="required" readonly="readonly"></td>
                            <td><input aria-labelledby="ar_ldoc_grid" type="text" id="id_path" name="id_path" value="" placeholder="Ruta" data-requerido="required" readonly="readonly"></td>
                            <td><label class="in-form-btn documentacion" title="Abre el diálogo para selección de ficheros"><u>C</u>argar archivo <input aria-labelledby="ar_ldoc_grid" type="file" id="archivo-doc" class="documental" data-form="form_ar_ldoc" data-tabla="tabla_ar_ldoc" data-documental="articulos" data-campo-documental="AR_LDOC"/><i class="glyphicon glyphicon-folder-open"></i></label></td>
                            <td><button aria-labelledby="ar_ldoc_grid" type="button" class="in-form-btn datagrid-ver-fichero" data-form="form_ar_ldoc" data-tabla="tabla_ar_ldoc" data-entidad="articulos" title="Ver el fichero seleccionado"><i class="glyphicon glyphicon-eye-open"></i>
                                </button></td>
                            <td><button aria-labelledby="ar_ldoc_grid" type="button" class="in-form-btn datagrid-add-documental" data-form="form_ar_ldoc" data-tabla="tabla_ar_ldoc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button aria-labelledby="ar_ldoc_grid" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_ldoc" data-tabla="tabla_ar_ldoc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_ar_ldoc" class="datagrid"  data-form="form_ar_ldoc" data-campo-rel="AR_LDOC" data-cols-nograbables="4" data-cols-novisibles="" data-cols-calculadas="4">
                    <thead>
                        <tr>
                            <th>Denominación</th>
                            <th>Fecha</th>
                            <th>Autor</th>
                            <th>Ruta</th>
                            <th data-formula="">Fichero</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Pestaña 6 ----------------------------------------------------- -->
        <div id="tab6" class="tab-pane fade" style="padding: 25px">

            <div class="entity-form-left col-sm-6">
                <!-- Nº Unidades Escandallo -->
                <div class="form-group">
                    <label for="AR_UES">Nº Unidades Escandallo:</label>
                    <input type="number" step="0.01" min="0" id="AR_UES" name="AR_UES"  class="form-control" value="<?php echo e(old('AR_UES')); ?>">
                </div>
            </div>

            <div class="entity-form-right col-sm-6">
                <!-- Verificado  -->
                <div class="form-group">
                    <label for="AR_VERI">¿Verificado?:</label>
                    <div class="input-box">
                        <fieldset>
                            <legend>
                                <input type="radio"  aria-labelledby="form-articulos" id="AR_VERI" name="AR_VERI" value="1" <?php echo e(old('AR_VERI')=="1" ? 'checked='.'"'.'checked'.'"' : ''); ?> > Sí
                                       &nbsp;&nbsp;&nbsp;
                                       <input type="radio" aria-labelledby="form-articulos" name="AR_VERI" value="0" <?php echo e(old('AR_VERI')=="0" ? 'checked='.'"'.'checked'.'"' : ''); ?> > No
                            </legend>
                        </fieldset>
                    </div>
                </div>
            </div>

            <div class="entity-form-left col-sm-12">
                <!-- Fórmula de composición del producto -->
                <div class="form-group">
                    <label for="id_codar">Fórmula de composición del producto:</label>
                    <input type="hidden" id="AR_ESC_" name="AR_ESC_" class="form-control" value="<?php echo e(old('AR_ESC_')); ?>">
                    <input type="hidden" id="AR_ESC" name="AR_ESC" class="form-control" value="<?php echo e(old('AR_ESC')); ?>" data-tabla="tabla_ar_esc">
                    <table class="table" id="form_ar_esc">
                        <tbody><tr data-tipo=form>
                                <td><input aria-labelledby="form_ar_esc" type="text" id="id_codar" value="" placeholder="Cd/Mp" data-requerido="required" readonly="readonly"></td>
                                <td><button aria-labelledby="form_ar_esc" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-entidad-e="ar_esc" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                </td>
                                <td><input aria-labelledby="form_ar_esc" type="text" id="id_denoar" value="" placeholder="Denominación" readonly="readonly"></td>
                                <td><input aria-labelledby="form_ar_esc" type="number" id="id_uds" value="" step="0.0001" placeholder="Unidades" data-requerido="required" onblur="calculaTotalCoste()"></td>
                                <td><input aria-labelledby="form_ar_esc" type="number" id="id_pcoste" value="" step="0.0001" placeholder="P.Coste" readonly="readonly"></td>
                                <td><input aria-labelledby="form_ar_esc" type="number" id="id_totcoste" value="" step="any" placeholder="Total Coste" readonly="readonly"></td>
                                <td><button aria-labelledby="form_ar_esc" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_esc" data-tabla="tabla_ar_esc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="form_ar_esc" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_esc" data-tabla="tabla_ar_esc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>

                    <table id="tabla_ar_esc" class="datagrid"  data-form="form_ar_esc" data-campo-rel="AR_ESC" data-cols-nograbables="1,4" data-cols-novisibles="" data-cols-calculadas="4">
                        <thead>
                            <tr>
                                <th>Cd/Mp</th>
                                <th>Denominación</th>
                                <th>Unidades</th>
                                <th>P.Coste</th>
                                <th data-formula="c[2]*c[3]">Total Coste</th>
                            </tr>
                        </thead>

                        <tbody class="tbody-grids">
                        </tbody>
                    </table>
                </div>

                <!-- Artículos Alternativos -->
                <div class="form-group">
                    <label for="id_altcodar">Artículos Alternativos:</label>
                    <input type="hidden" id="AR_ALT_" name="AR_ALT_" class="form-control" value="<?php echo e(old('AR_ALT_')); ?>">
                    <input type="hidden" id="AR_ALT" name="AR_ALT" class="form-control" value="<?php echo e(old('AR_ALT')); ?>" data-tabla="tabla_ar_alt">
                    <table class="table" id="form_ar_alt">
                        <tbody><tr data-tipo=form>
                                <td><input aria-labelledby="form_ar_alt" type="text" id="id_altcodar" value="" placeholder="CdAr" data-requerido="required" readonly="readonly"></td>
                                <td><button aria-labelledby="form_ar_alt" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-entidad-e="ar_alt" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                </td>
                                <td><input aria-labelledby="form_ar_alt" type="text" id="id_altdenoar" value="" placeholder="Denominación Artículo" readonly="readonly"></td>
                                <td><button aria-labelledby="form_ar_alt" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ar_alt" data-tabla="tabla_ar_alt"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="form_ar_alt" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ar_alt" data-tabla="tabla_ar_alt"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>

                    <table id="tabla_ar_alt" class="datagrid"  data-form="form_ar_alt" data-campo-rel="AR_ALT" data-cols-nograbables="1,4" data-cols-novisibles="">
                        <thead>
                            <tr>
                                <th>CdAr</th>
                                <th>Denominación Artículo</th>
                            </tr>
                        </thead>

                        <tbody class="tbody-grids">
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <input type="hidden" data-entidad="articulos" data-campos="id,AR_DENO,AR_REF,AR_BAR,AR_GRP,AR_GRP_DENO,AR_FAM,AR_FAM_DENO,AR_PRV,AR_PRV_DENO,AR_PTA,AR_DTO,AR_PCO,AR_PMC,AR_PVP,AR_WEB,AR_UES" data-campos-boleanos="AR_CME,AR_VERI" data-campos-select="AR_PST,AR_TIVA" data-campos-grid="AR_STOK,AR_POP,AR_TARI,AR_OFV,AR_OFC,AR_TCN,AR_LDOC,AR_ESC,AR_ALT" data-campos-textarea="AR_DSL" data-campos-ajenas="">
        <input type="hidden" data-entidad="familias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AR_FAM,FM_DENO|AR_FAM_DENO">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AR_PRV,PR_DENO|AR_PRV_DENO">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_alm,AM_DENO|almdeno">
        <input type="hidden" data-entidad="tarifas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_tar,TP_DENO|tp_deno">
        <input type="hidden" data-entidad="ar_pop" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|ar_pop_id,PR_DENO|ar_pop_deno">
        <input type="hidden" data-entidad="ar_ofc" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|ar_ofc_id,PR_DENO|ar_ofc_deno">
        <input type="hidden" data-entidad="grupos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AR_GRP,FM_DENO|AR_GRP_DENO">
        <input type="hidden" data-entidad="ar_esc" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_codar,AR_DENO|id_denoar,AR_PCO|id_pcoste">
        <input type="hidden" data-entidad="ar_alt" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_altcodar,AR_DENO|id_altdenoar">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-articulos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="articulos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_8">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>


        <!-- Fin del formulario de articulos -->
    </div>
       </form>
</div>
<script>
    $(document).ready(function () {
        var rutas_origen = JSON.parse(sessionStorage.rutas_origen);
        //console.log(('Rutas origen >>', rutas_origen);
        ruta_actual = window.location.href;
        ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }
        // establecemos la entidad activa
        sessionStorage.entidad = 'articulos';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
// tras un submit se setea 'accion' según corresponda
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>

        ////////////////////////////////////////////////////////////////////////
        // se carga la página tras haber hecho clic en el botón "volver" de una
        //  vista de edición--> Main()
        //NOTA: registro_activo_empleados ha sido sustituido por registro_activo. REVISAR
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'articulos') {

            datos = JSON.parse(sessionStorage.formulario_obj);
            //console.log((datos);
            entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, entidad);
        }

        ////////////////////////////////////////////////////////////////////////
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-articulos').attr('action', '/' + sessionStorage.accion + '_en_articulos');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "<?php echo e(old('id')); ?>";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
<?php echo $__env->make('layouts.formulario_busqueda', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marco', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/layouts/articulos.blade.php ENDPATH**/ ?>