<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('layouts.menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('layouts.crm_menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container" id="bodyContent">

        <!-- Encabezado de página -->
        <h2 class="page-title">CRM <span class="glyphicon glyphicon-menu-right"></span> Futuros Clientes</h2>
        <br>
        <!-- Formulario de fclientes -->
        <form method="POST" class="form-horizontal" id="form-fclientes" data-entidad="fclientes" onsubmit="guardarForm()">
            <!-- Pestañas -->
            <ul class="nav nav-tabs nav-justified" id="tabs">
                <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">LEAD</h3></a></li>
                <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">+Datos</h3></a></li>
                <!--<li><a href="#tab3" data-toggle="tab"><h3 class="titulo-pestanya">Presupuesto</h3></a></li>-->
                <!--<li><a href="#tab4" data-toggle="tab"><h3 class="titulo-pestanya">PRESUPUESTOS</h3></a></li>-->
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
                        <a class="borrar-fclientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                            <i class="glyphicon glyphicon-trash"></i> Borrar
                        </a>

                        <!-- buscar -->
                        <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fclientes" data-campos-mostrar="id,FC_DENO, FC_POB, FC_EMA, FC_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-filtrar="FC_SAC, FC_FPA" data-campos-filtrar-nombre="Sector, Fecha Próxima Acción" data-preguntas="FC_POB|=|valencia,FC_EMA|=|.com">
                            <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                        </button>

                        <!-- nuevo -->
                        <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                            <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                        </button>

                        <!-- guardar -->
                        <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  title="Abre una nueva ventana emergente" data-entidad="fclientes">
                            <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                        </button>

                        <!-- Ayuda del formulario -->
                        <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6">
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

                        <!-- Denominación Lead  -->
                        <div class="form-group">
                            <label for="FC_DENO">Denominación Lead:</label>
                            <input type="text" id="FC_DENO" name="FC_DENO" class="form-control" value="<?php echo e(old('FC_DENO')); ?>">
                        </div>

                        <!-- Contacto Principal-->
                        <div class="form-group">
                            <label for="FC_CPA">Contacto Principal:</label>
                            <input type="text" id="FC_CPA" name="FC_CPA"  class="form-control" value="<?php echo e(old('FC_CPA')); ?>">
                        </div>
                        <!-- Vendedor -->
                        <div class="form-group">
                            <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                            <input type="hidden" id="FC_VEN" name="FC_VEN" class="form-control" value="<?php echo e(old('FC_VEN')); ?>">
                            <input type="text" aria-labelledby="FC_VEN" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="<?php echo e(old('VD_DENO')); ?>" readonly="readonly">
                            <button type="button" aria-labelledby="FC_VEN" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_VEN" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-fclientes" data-clave-ajena="FC_VEN">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_VEN" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>
                        <!-- Sector -->
                        <div class="form-group">
                            <label for="FC_SAC_DENO">Sector:</label>
                            <input type="hidden" name="FC_SAC" id="FC_SAC" class="form-control" value="<?php echo e(old('FC_SAC')); ?>">
                            <input type="text" aria-labelledby="FC_SAC" required="required" name="FC_SAC_DENO" id="FC_SAC_DENO" class="form-control" value="<?php echo e(old('FC_SAC_DENO')); ?>" readonly="readonly">
                            <button type="button" aria-labelledby="FC_SAC" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="sectores" data-campos-mostrar="id,SC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_SAC" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="sectores" data-formulario="form-fclientes" data-clave-ajena="FC_SAC">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_SAC" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="sectores">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>
                        <!-- Cerrado con Éxito -->
                        <div class="form-group">
                            <label for="FC_AEX">¿Cerrada Éxito?:</label>
                            <select id="FC_AEX" name="FC_AEX" class="form-control">
                                <option value="">Seleccione una opción</option>
                                <option value="1" <?php echo e((old("FC_AEX") == "1" ? "selected":"")); ?>>S - Sí</option>
                                <option value="0" <?php echo e((old("FC_AEX") == "0" ? "selected":"")); ?>>N - No</option>
                            </select>
                        </div>
                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">

                        <!-- Teléfono Móvil -->
                        <div class="form-group">
                            <label for="FC_TEL">Teléfono Móvil:</label>
                            <input type="text" id="FC_TEL" name="FC_TEL"  class="form-control" value="<?php echo e(old('FC_TEL')); ?>">
                        </div>

                        <!-- Otro Teléfono -->
                        <div class="form-group">
                            <label for="FC_FAX">Otro Teléfono:</label>
                            <input type="text" id="FC_FAX" name="FC_FAX"  class="form-control" value="<?php echo e(old('FC_FAX')); ?>">
                        </div>

                        <!-- Tipo - ->
                        <div class="form-group">
                            <label for="FC_TIPO">Tipo:</label>
                            <input type="text" id="FC_TIPO" name="FC_TIPO"  class="form-control" value="<?php echo e(old('FC_TIPO')); ?>" maxlength="1">
                        </div>-->

                        <!-- Web -->
                        <div class="form-group">
                            <label for="FC_WEB">Web:</label>
                            <input type="text" id="FC_WEB" name="FC_WEB"  class="form-control" value="<?php echo e(old('FC_WEB')); ?>">
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="FC_EMA">Email:</label>
                            <input type="email" id="FC_EMA" name="FC_EMA"  class="form-control" value="<?php echo e(old('FC_EMA')); ?>">
                        </div>

                        <!-- Sector -->
                        <!--<div class="form-group">
                        <label>Sector:</label>
                        <input type="text" id="FC_SAC" name="FC_SAC"  class="form-control" value="<?php echo e(old('FC_SAC')); ?>">
                        </div>-->

                        <div class="form-group">
                            <label for="FC_SSA_DENO">SubSector:</label>
                            <input type="hidden" name="FC_SSA" id="FC_SSA" class="form-control" value="<?php echo e(old('FC_SSA')); ?>">
                            <input type="text" aria-labelledby="FC_SSA" required="required" name="FC_SSA_DENO" id="FC_SSA_DENO" class="form-control" value="<?php echo e(old('FC_SSA_DENO')); ?>" readonly="readonly">
                            <button type="button" aria-labelledby="FC_SSA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="sectores" data-entidad-e="actividad" data-campos-mostrar="id,SC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_SSA" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="sectores" data-formulario="form-fclientes" data-clave-ajena="FC_SSA">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_SSA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="actividad">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>
                        <!-- Éxito pospuesto -->
                        <div class="form-group">
                            <label for="FC_AFR">¿Éxito pospuesto?:</label>
                            <select id="FC_AFR" name="FC_AFR" class="form-control">
                                <option value="">Seleccione una opción</option>
                                <option value="1" <?php echo e((old("FC_AFR") == "1" ? "selected":"")); ?>>S - Sí</option>
                                <option value="0" <?php echo e((old("FC_AFR") == "0" ? "selected":"")); ?>>N - No</option>
                            </select>
                        </div>

                    </div>

                    <div class="contenido-pestanya col-sm-12">
                        <div class="section-banner">Próxima acción comercial</div>
                        <div style="row">
                            <div class="entity-form-left col-sm-6">
                                <!-- Fecha -->
                                <div class="form-group">
                                    <label for="FC_FPA"><span class="asterisco">(*)</span> Fecha:</label>
                                    <div class="calendario">
                                        <input type="text" id="FC_FPA" name="FC_FPA"  class="form-control" value="<?php echo e(old('FC_FPA')); ?>" required="required">
                                    </div>
                                </div>
                                <!-- Hora -->
                                <div class="form-group">
                                    <label for="FC_HPA"><span class="asterisco">(*)</span> Hora:</label>
                                    <div class="tine">
                                        <input type="time" id="FC_HPA" name="FC_HPA"  class="form-control" value="<?php echo e(old('FC_HPA')); ?>" required="required">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="FC_PTP_DENO">Tipo Acción:</label>
                                    <input type="hidden" name="FC_PTP" id="FC_PTP" class="form-control" value="<?php echo e(old('FC_PTP')); ?>">
                                    <input type="text" aria-labelledby="FC_PTP" required="required" name="AX_DENO" id="AX_DENO" class="form-control" value="<?php echo e(old('AX_DENO')); ?>" readonly="readonly">
                                    <button type="button" aria-labelledby="FC_PTP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fcli_acs" data-entidad-e="fcli_acs" data-campos-mostrar="id,AX_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                    <button type="button" aria-labelledby="FC_PTP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fcli_acs" data-formulario="form-fclientes" data-clave-ajena="FC_PTP">
                                        <i class="glyphicon glyphicon-plus-sign"></i>
                                    </button>
                                    <button type="button" aria-labelledby="FC_PTP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="actividad">
                                        <i class="glyphicon glyphicon-minus-sign"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="entity-form-right col-sm-6">
                                <!-- Observaciones del consultor -->
                                <div class="form-group">
                                    <div class="hora">
                                        <label for="FC_PDS">Observaciones del consultor:</label>
                                        <textarea id="FC_PDS" name="FC_PDS" class="col-md-10" rows="2"><?php echo e(old('FC_PDS')); ?></textarea>
                                    </div>
                                    <div class="btn-group-vertical text-center" style="margin: 3em  auto auto 5em;">
                                        <!--<button type="button" class="btn btn-primary w-50">Mensajeria Programada</button>-->
                                        <br>
                                        <button type="button" onclick="archivarYAbrir(this)" id="archiva" class="archiva-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                                            <i class="glyphicon glyphicon-save"></i> <u>A</u>rchiva
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>


                <!-- Pestaña 2 ----------------------------------------------------- -->
                <div id="tab2" class="tab-pane fade" style="padding: 25px">

                    <div class="buttons-area clearfix">
                        <!-- borrar -->
                        <a class="borrar-fclientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                            <i class="glyphicon glyphicon-trash"></i> Borrar
                        </a>

                        <!-- buscar -->
                        <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fclientes" data-campos-mostrar="id,FC_DENO, FC_POB, FC_EMA, FC_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-filtrar="FC_SAC, FC_FPA" data-campos-filtrar-nombre="Sector, Fecha Próxima Acción">
                            <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                        </button>

                        <!-- nuevo -->
                        <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                            <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                        </button>

                        <!-- guardar -->
                        <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');"  class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="fclientes">
                            <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                        </button>
                        <!-- Ayuda del formulario -->
                        <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6">
                            <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                        </a>
                    </div>

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">
                        <!-- Nombre Comercial  -->
                        <div class="form-group">
                            <label for="FC_NOM">Nombre Comercial:</label>
                            <input type="text" id="FC_NOM" name="FC_NOM" class="form-control" value="<?php echo e(old('FC_NOM')); ?>">
                        </div>

                        <!-- Domicilio -->
                        <div class="form-group">
                            <label for="FC_DOM">Domicilio:</label>
                            <input type="text" id="FC_DOM" name="FC_DOM" class="form-control" value="<?php echo e(old('FC_DOM')); ?>">
                        </div>

                        <!-- Código Postal -->
                        <div class="form-group">
                            <label for="FC_CDP">Código Postal:</label>
                            <input type="text" name="FC_CDP" id="FC_CDP" class="form-control" value="<?php echo e(old('FC_CDP')); ?>" readonly="readonly">
                            <!--<input type="text" name="PO_POB" id="PO_POB" class="form-control" value="" readonly="readonly">-->
                            <button type="button" aria-labelledby="FC_CDP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_CDP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="postal">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- Población -->
                        <div class="form-group">
                            <label for="FC_POB">Población:</label>
                            <input type="text" id="FC_POB" name="FC_POB"  class="form-control" value="<?php echo e(old('FC_POB')); ?>">
                        </div>

                        <!-- Provincia -->
                        <div class="form-group">
                            <label for="FC_PROV">Provincia:</label>
                            <input type="text" id="FC_PROV" name="FC_PROV"  class="form-control" value="<?php echo e(old('FC_PROV')); ?>">
                        </div>

                        <div class="form-group">
                            <label for="PS_PAIS">País:</label>
                            <input type="hidden" name="FC_CDPA" id="FC_CDPA" class="form-control" value="<?php echo e(old('FC_CDPA')); ?>">
                            <input type="text" aria-labelledby="FC_CDPA" name="PS_PAIS" id="PS_PAIS" class="form-control" value="<?php echo e(old('PS_PAIS')); ?>" readonly="readonly">
                            <button type="button" aria-labelledby="FC_CDPA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="paises" data-campos-mostrar="id,PS_PAIS" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre País">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_CDPA" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)" data-entidad="paises" data-formulario="form-fclientes" data-clave-ajena="FC_CDPA">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_CDPA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"   data-entidad="paises">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                    </div>
                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">
                        <!-- CIF -->
                        <div class="form-group">
                            <label for="FC_CIF"><abbr title="Código de Identificación Fiscal">CIF</abbr>:</label>
                            <input type="text" id="FC_CIF" name="FC_CIF"  class="form-control" value="<?php echo e(old('FC_CIF')); ?>">
                        </div>
                        <!-- Tipo IVA  -->
                        <div class="form-group">
                            <label for="FC_TPIVA">Tipo <abbr title="Impuesto Valor Añadido">IVA</abbr>:</label>
                            <select id="FC_TPIVA" name="FC_TPIVA" class="form-control">
                                <option value="">Seleccione una opción</option>
                                <option value="0" <?php echo e((old("FC_TPIVA") == "0" ? "selected":"")); ?>>0 - Depende producto</option>
                                <option value="1" <?php echo e((old("FC_TPIVA") == "1" ? "selected":"")); ?>>1 - Equivalencia</option>
                                <option value="2" <?php echo e((old("FC_TPIVA") == "2" ? "selected":"")); ?>>2 - Exento</option>
                                <option value="3" <?php echo e((old("FC_TPIVA") == "3" ? "selected":"")); ?>>3 - Siempre Iva Normal</option>
                                <option value="4" <?php echo e((old("FC_TPIVA") == "4" ? "selected":"")); ?>>4 - Siempre Iva Reducido</option>
                            </select>
                        </div>
                        <!-- Tarifa -->
                        <div class="form-group">
                            <label for="TP_DENO">Tarifa:</label>
                            <input type="hidden" name="FC_TARI" id="FC_TARI" class="form-control" value="<?php echo e(old('FC_TARI')); ?>">
                            <input type="text" aria-labelledby="FC_TARI" required="required" name="TP_DENO" id="TP_DENO" class="form-control" value="<?php echo e(old('TP_DENO')); ?>" readonly="readonly">
                            <button type="button" aria-labelledby="FC_TARI" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO" data-campos-clave-ajena="" data-campos-cabecera="Tarifa, Nombre Tarifa">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_TARI" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="tarifas" data-formulario="form-fclientes" data-clave-ajena="FC_TARI">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_TARI" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="tarifas">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- Forma Pago -->
                        <div class="form-group">
                            <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Pago:</label>
                            <input type="hidden" name="FC_FPAG" id="FC_FPAG" class="form-control" value="<?php echo e(old('FC_FPAG')); ?>">
                            <input type="text" aria-labelledby="FC_FPAG" required="required" name="FP_DENO" id="FP_DENO" class="form-control" value="<?php echo e(old('FP_DENO')); ?>" readonly="readonly">
                            <button type="button" aria-labelledby="FC_FPAG" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_FPAG" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-fclientes" data-clave-ajena="FC_FPAG">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_FPAG" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>
                        <!-- % Dto General -->
                        <div class="form-group">
                            <label for="FC_DTO">% Dto General:</label>
                            <input type="number" step="0.01" id="FC_DTO" name="FC_DTO"  class="form-control" value="<?php echo e(old('FC_DTO')); ?>">
                        </div>

                        <!-- % Dto Pronto Pago -->
                        <div class="form-group">
                            <label for="FC_DTPP">% Dto Pronto Pago:</label>
                            <input type="number" step="0.01" id="FC_DTPP" name="FC_DTPP"  class="form-control" value="<?php echo e(old('FC_DTPP')); ?>">
                        </div>
                    </div>
                    <div class="contenido-pestanya col-sm-12">
                        <div class="section-banner">De dónde viene el cliente y sus contactos.</div>
                    </div>
                    <div class="entity-form-right col-sm-6">
                        <!-- Cliente Origen -->
                        <div class="form-group">
                            <label for="FC_ORI">Cliente Origen:</label>
                            <input type="hidden" name="FC_ORI" id="FC_ORI" class="form-control" value="<?php echo e(old('FC_ORI')); ?>">
                            <input type="text" name="FC_ORI" id="ORC_DENO" class="form-control" value="<?php echo e(old('ORC_DENO')); ?>" readonly="readonly">
                            <button type="button" aria-labelledby="FC_ORI" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="origen-cli" data-campos-mostrar="id,ORC_DENO" data-campos-cabecera="Código, Nombre" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_ORI" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="origen-cli">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>


                        <!-- Observaciones -->
                        <div class="form-group">
                            <label for="FC_OBS">Observaciones:</label>
                            <textarea id="FC_OBS" name="FC_OBS" class="col-sm-9" rows="2"><?php echo e(old('FC_OBS')); ?></textarea>
                        </div>
                    </div>
                    <div class="entity-form-left col-sm-6">
                        <!-- Tipo -->
                        <div class="form-group">
                            <label for="FC_TPOR">Tipo:</label>
                            <select id="FC_TPOR" name="FC_TPOR" class="form-control">
                                <option value="">Selecciona una opción</option>
                                <option value="N" <?php echo e((old("FC_TPOR") == "N" ? "selected":"")); ?>>Ninguno</option>
                                <option value="C" <?php echo e((old("FC_TPOR") == "C" ? "selected":"")); ?>>Clientes</option>
                                <option value="F" <?php echo e((old("FC_TPOR") == "F" ? "selected":"")); ?>>Futuro Cliente</option>
                                <option value="P" <?php echo e((old("FC_TPOR") == "P" ? "selected":"")); ?>>Proveedor</option>
                            </select>
                        </div>
                        <!-- Cliente Origen -->
                        <div class="form-group">
                            <label for="FC_NMOR">Origen:</label>
                            <input type="" name="FC_NMOR" id="FC_NMOR" class="form-control" value="<?php echo e(old('FC_NMOR')); ?>">
                            <input type="text" name="FC_NMOR" id="NMOR_DENO" class="form-control" value="<?php echo e(old('NMOR_DENO')); ?>" readonly="readonly">
                            <button type="button" aria-labelledby="FC_NMOR" class="in-form-btn buscar-clave-ajena selector-cambio" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO" data-campos-cabecera="Código, Nombre" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                        </div>

                    </div>

                    <div class="contenido-pestanya col-sm-12">
                        <div class="section-banner">Contactos y Cargos</div>
                        <!-- Contactos y Cargos -->
                        <div id="contactos_grid" class="form-group" style="    padding: 30px 16px 23px 19px;">
                            <label for="id_nomcargo">Contactos y Cargos:</label>
                            <input aria-labelledby="contactos_grid" type="hidden" id="FC_CAR_" name="FC_CAR_" class="form-control" value="<?php echo e(old('FC_CAR_')); ?>">
                            <input aria-labelledby="contactos_grid" type="hidden" id="FC_CAR" name="FC_CAR" class="form-control" value="<?php echo e(old('FC_CAR')); ?>" data-tabla="tabla_fc_car">
                            <table class="table" id="form_fc_car">
                                <tbody>
                                <tr data-tipo=form>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_nomcargo" name="id_nomcargo" value="" placeholder="Nombre" data-requerido="required"></td>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_cargo" name="id_cargo" value="" placeholder="Cargo"></td>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_telcargo" name="id_telcargo" value="" placeholder="Teléfono"></td>
                                    <td><input aria-labelledby="contactos_grid" type="email" id="id_mailcargo" name="id_mailcargo" value="" placeholder="Email"></td>
                                    <td><button aria-labelledby="contactos_grid" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fc_car" data-tabla="tabla_fc_car"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="contactos_grid" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fc_car" data-tabla="tabla_fc_car"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                                </tbody>
                            </table>

                            <table id="tabla_fc_car" class="datagrid" data-form="form_fc_car" data-campo-rel="FC_CAR" data-cols-nograbables="" data-cols-novisibles="">
                                <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Cargo</th>
                                    <th>Teléfono</th>
                                    <th>Email</th>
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
                </div>

                <!-- Pestaña 4 ----------------------------------------------------- -->
                <div id="tab4" class="tab-pane fade" style="padding: 25px">
                </div>

                <input type="hidden" data-entidad="fclientes" data-campos="id,FC_DENO,FC_NOM,FC_CIF,FC_DOM,FC_CDP,FC_POB,FC_PROV,FC_CDPA,PS_PAIS,FC_TEL,FC_FAX,FC_TIPO,FC_WEB,FC_EMA,FC_SAC,FC_SAC_DENO,FC_SSA,FC_SSA_DENO,FC_ZONA,ZN_DENO,FC_CCF,FC_CCE,FC_TARI,TP_DENO,FC_FPAG,FP_DENO,FC_DTO,FC_DTPP,FC_IBAN,FC_FCR,FC_FUV,FC_VEN,VD_DENO,FC_TRS,FC_TRS_DENO,FC_CRA,FC_LMC,FC_CPA,FC_FPA,FC_HPA,FC_PTP,FC_PTP_DENO,AX_DENO,FC_TPOR,ORC_DENO,NMOR_DENO" data-campos-boleanos="" data-campos-select="FC_BLQ,FC_TPIVA,FC_CTD,FC_CAL,FC_AEX,FC_AFR,FC_ORI,FC_NMOR" data-campos-grid="FC_CAR,GR_VISITAS" data-campos-textarea="FC_OBS,FC_PDS" data-campos-ajenas=""  data-preguntas="FC_POB|=|valencia">
                <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_NMOR,NMOR_DENO">
                <input type="hidden" data-entidad="origen-cli" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_ORI,ORC_DENO">
                <input type="hidden" data-entidad="paises" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_CDPA,PS_PAIS">
                <input type="hidden" data-entidad="paises" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_CDPA,PS_PAIS">
                <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_CDP,PO_POB|FC_POB,PO_PRV|FC_PROV,PO_PAIS|FC_CDPA,PA_PAIS">
                <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_FPAG,FP_DENO">
                <input type="hidden" data-entidad="tarifas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_TARI,TP_DENO">
                <input type="hidden" data-entidad="zonas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_ZONA,ZN_DENO">
                <input type="hidden" data-entidad="sectores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_SAC,SC_DENO|FC_SAC_DENO">
                <input type="hidden" data-entidad="actividad" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_SSA,SC_DENO|FC_SSA_DENO">
                <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_VEN,VD_DENO">
                <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_DTO|id_ardto,AR_PVP|id_arpvp">
                <input type="hidden" data-entidad="familias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_cdfam,FM_DENO|id_famdeno">
                <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_TRS,PR_DENO|FC_TRS_DENO">
                <input type="hidden" data-entidad="fcli_acs" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_PTP,AX_DENO">

                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a id="teclado-borrar" class="borrar-fclientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fclientes" data-campos-mostrar="id,FC_DENO, FC_POB, FC_EMA, FC_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-filtrar="FC_SAC, FC_FPA" data-campos-filtrar-nombre="Sector, Fecha Próxima Acción" data-preguntas="FC_POB|=|valencia">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="fclientes">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>
                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>


                <!-- Fin del formulario de fclientes -->
            </div>
            <div class="contenido-pestanya col-sm-12">
            <div class="section-banner">Acciones comerciales realizadas</div>
            <div id="accion_comercial class="form-group">
        </div>
        <input aria-labelledby="visitas_grid" type="hidden" id="GR_VISITAS" name="#GR_VISITAS" class="form-control" value="<?php echo e(old('GR_VISITAS')); ?>" data-tabla="tabla_fc_vis">
        <table id="tabla_fc_vis" class="datagrid" data-form="form_fc_vis" data-campo-rel="GR_VISITAS" data-cols-nograbables="" data-cols-novisibles="6,7,8" campos-ajenas="">
            <thead>
            <tr>
                <th>Acción</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Detalle Acción</th>
                <th>Grado Interes</th>
                <th>Resuelta</th>
                <th>Valor</th>
                <!--<th></th>-->
                <th></th>
            </tr>
            </thead>

            <tbody class="tbody-grids">
            </tbody>
        </table>
        </form>

    </div>
    </div>
    <script src="<?php echo e(asset('js/jquery.base64.min.js')); ?>"></script>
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
            sessionStorage.entidad = 'fclientes';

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
            if (sessionStorage.formulario_obj && sessionStorage.origen === 'fclientes') {
				console.log(sessionStorage.origen );
                datos = JSON.parse(sessionStorage.formulario_obj);
                //console.log((datos);
                entidad = sessionStorage.entidad;
                
                // --- BLOQUE DE TRANSFORMACIÓN DE GR_VISITAS ---
				// Comprobamos si existe la clave con el #
    			if (datos["#GR_VISITAS"]) {
        			let rawVisitas = datos["#GR_VISITAS"];
        
        			// Si viene como string (JSON), lo parseamos
        			if (typeof rawVisitas === 'string') {
            			try { rawVisitas = JSON.parse(rawVisitas); } catch(e) { rawVisitas = []; }
        			}

        			// Convertimos el array de objetos {c0:..., c1:...} a array de arrays [[...]]
        			let visitasLimpio = rawVisitas.map(obj => {
            			return Object.keys(obj)
                			.sort((a, b) => parseInt(a.substring(1)) - parseInt(b.substring(1)))
                			.map(key => obj[key]);
        			});

        			// Guardamos el resultado en la clave limpia 'GR_VISITAS'
        			datos["GR_VISITAS"] = JSON.stringify(visitasLimpio);
        
        			// Opcional: eliminar la clave vieja con # para evitar duplicidad o errores
        			delete datos["#GR_VISITAS"];
    			}
    			// --- FIN DEL BLOQUE DE TRANSFORMACIÓN ---
                
                
                sessionStorage.removeItem('origen');
                sessionStorage.accion = 'actualizar';
                console.log("datos",datos);
                escribirDatos(datos, entidad);
            }

            ////////////////////////////////////////////////////////////////////////
            // se establece el 'action' del formulario en función del valor de
            // 'accion' en sessionStorage
            $('#form-fclientes').attr('action', '/' + sessionStorage.accion + '_en_fclientes');

            if (sessionStorage.accion === 'actualizar') {
                // asignamos la ruta y la id del registro al botón de borrar
                id = "<?php echo e(old('id')); ?>";
                $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
            }
            <?php
//Almacenamos el nombre de usuario para cargarlo, en caso de ser necesario, en el campo 'Autor' de Gestión Documental
            echo 'sessionStorage.nombreUsuario = "' . Auth::user()->nombre . '";';
            ?>

        });
    </script>
    <script>
        document.getElementById('FC_TPOR').addEventListener('change', function() {
            var selectedOption = this.value;
            var button = document.querySelector('.selector-cambio');
            const padre = button.parentNode;
            padre.removeChild(button);

            // Crear un nuevo botón con las mismas características (puedes personalizarlo)
            const nuevoBoton = document.createElement('button');
            nuevoBoton.type = 'button';
            nuevoBoton.ariaLabelledby = 'FC_NMOR';
            nuevoBoton.classList.add('in-form-btn', 'buscar-clave-ajena', 'selector-cambio');
            nuevoBoton.title = 'Búsqueda en ventana emergente';
            nuevoBoton.dataset.toggle = 'modal';
            nuevoBoton.dataset.target = '#formulario-busqueda';
            nuevoBoton.dataset.backdrop = "static";
            nuevoBoton.dataset.keyboard = "false";
            switch (selectedOption) {
                case 'C':
                     nuevoBoton.dataset.entidad = "clientes";
                    break;
                case 'F':
                    nuevoBoton.dataset.entidad = "fclientes";
                    break;
                case 'P':
                    nuevoBoton.dataset.entidad = "proveedores";
                    break;
                }
            // ... agregar otros atributos según sea necesario
            nuevoBoton.innerHTML = '<i class="glyphicon glyphicon-search"></i>';

            // Agregar el nuevo botón al DOM
            padre.appendChild(nuevoBoton);

            var button = document.querySelector('.selector-cambio');
            switch (selectedOption) {
                case 'C':
                    button.setAttribute('data-entidad', 'clientes');
                    button.setAttribute('data-campos-mostrar', 'id,CL_DENO');
                    button.setAttribute("data-campos-cabecera","Código, Nombre");
                    break;
                case 'F':
                    button.setAttribute('data-entidad', 'fclientes');
                    button.setAttribute('data-campos-mostrar', 'id,FC_DENO');
                    button.setAttribute("data-campos-cabecera","Código, Nombre");
                    break;
                case 'P':
                    button.setAttribute('data-entidad', 'proveedores');
                    button.setAttribute('data-campos-mostrar', 'id,PR_DENO');
                    button.setAttribute("data-campos-cabecera","Código, Nombre");
                    break;
                default:
                    button.setAttribute('data-entidad', ''); 
                    button.setAttribute('data-campos-mostrar', '');
                    button.setAttribute("data-campos-cabecera","Código, Nombre");
            }
            var entidad = $(button).data('entidad');
            var campos_a_mostrar = $(button).data('campos-mostrar');
            var campos_cabecera = $(button).data('campos-cabecera');
            var campos_filtrar = $(button).data('campos-filtrar');
            var campos_filtrar_nombre = $(button).data('campos-filtrar-nombre');
            var valorFiltro = document.getElementById('valor_filtro');
            var preguntas = $(button).data('preguntas');
            var orden = $(button).data('orden');
            console.log("Datos:",entidad, campos_a_mostrar, campos_cabecera, preguntas, orden);
            obtenerTodosRegistros(entidad, campos_a_mostrar, crearListaFiltrada, campos_cabecera, preguntas, orden);
        });
    </script>
    <script>
		function archivarYAbrir(elemento) {
			console.log("@Archivando y abriendo formulario de visitas...");

			// 1. Obtener datos actuales de la pestaña "Próxima acción"
			var fecha = $('#FC_FPA').val();
			var hora = $('#FC_HPA').val();
			var tipoAccion = $('#FC_PTP').val();
			var denoAccion = $('#AX_DENO').val();
			var idCliente = $('#id').val();

			if (fecha === "" || tipoAccion === "") {
				alert("Faltan datos en la Próxima Acción Comercial");
				return;
			}

			// 2. CREAR EL CAMPO HIDDEN DINÁMICO (Clave Ajena Temporal)
			// Usamos un ID único basado en el cliente y un timestamp para que no colisione
			var tempId = "TEMP_" + new Date().getTime();
			var nombreClaveAjena = "FC_VISITA_NUEVA";
			
			// Si ya existe uno de un intento previo, lo borramos
			$('#' + nombreClaveAjena).remove();
			
			// Creamos el input que espera recibir el ID de la nueva visita al volver
			$('<input>').attr({
				type: 'hidden',
				id: nombreClaveAjena,
				name: nombreClaveAjena,
				value: '' // Estará vacío porque la visita aún no tiene ID real
			}).appendTo('form');

			// 3. PASAR LOS DATOS AL SESSION STORAGE
			// Para que el formulario de "visitas" pueda leer estos datos al cargarse,
			// los guardamos en un objeto temporal.
			var datosPrevia = {
				V_FEC: fecha,
				V_HOR: hora,
				V_TPV: tipoAccion,
				V_TPV_DENO: denoAccion,
				V_CCL: idCliente
			};
			sessionStorage.datos_nueva_visita = JSON.stringify(datosPrevia);

			// 4. CONFIGURAR EL BOTÓN PARA LA FUNCIÓN GENÉRICA
			// Usamos .data(clave, valor) para que jQuery actualice su caché interna
			$(elemento).data('formulario', 'form-fclientes');
			$(elemento).data('clave-ajena', nombreClaveAjena);
			$(elemento).data('entidad', 'visitas');

			// Por seguridad, también actualizamos el atributo físico del HTML
			$(elemento).attr('data-entidad', 'visitas');
			$(elemento).attr('data-formulario', 'form-fclientes');
			$(elemento).attr('data-clave-ajena', nombreClaveAjena);
			
			console.log('tengo que llamar a visitas',nombreClaveAjena,datosPrevia,this);
			// 5. EJECUTAR LA FUNCIÓN ORIGINAL
			// Pasamos 'elemento' (this) y el valor (0 o vacío porque es nueva)
			funcion_crea_clave_ajena(elemento, '');
		}
	/**
	 * Función genérica para abrir un formulario de una entidad ajena
	 * @param {object} elemento El botón que dispara la acción
	 * @param {string|number} id El ID del registro (0 para nuevo)
	 */
	function funcion_crea_clave_ajena(elemento, id) {
		console.log("@funcion_crea_clave_ajena", "ID:", id);

		var entidad = $(elemento).data('entidad');           // visitas
		var formulario_padre = $(elemento).data('formulario'); // form-fclientes
		var clave_ajena = $(elemento).data('clave-ajena');    // FC_VISITA_NUEVA

		// 1. Guardamos el estado del formulario actual antes de irnos
		// Usamos la función recolector que ya tienes en functions.js
		recolector(formulario_padre);
		
		// Guardamos metadatos para saber a dónde volver
		sessionStorage.origen = entidad; 
		sessionStorage.entidad = 'fclientes'; // Entidad actual
		sessionStorage.clave_ajena = clave_ajena;

		// 2. Construimos la URL
		// Si id es vacío o 0, el controlador de Laravel debería abrir un form vacío
		var url = '/' + entidad;
		if (id !== undefined && id !== '') {
			url += '/' + id; // Ejemplo: /visitas/0 o /visitas/50
		}

		// 3. Redireccionamos
		window.location.href = url;
	}	
    </script>
    <?php echo $__env->make('layouts.formulario_busqueda', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marco', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/layouts/fclientes.blade.php ENDPATH**/ ?>