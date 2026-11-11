@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.almacen_menu')

<div class="container">

    <!-- Encabezado de página -->
    <h2 class="page-title">Almacén <span class="glyphicon glyphicon-menu-right"></span> Reposición automática</h2>
    <br>
    <!-- Formulario de forma de pago -->
    <form method="POST" class="form-horizontal" id="form-reposauto" data-entidad="reposauto" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">

            <!-- calcular reposición automática -->
            <button type="button" onClick="javascript: return confirm('¿Desea calcular reposición?');" class="calcular-rep-btn btn btn-custom btn-custom-blue" data-entidad="reposauto">
                <i class="glyphicon glyphicon-search"></i> Calcular Reposición
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="reposauto">
                <i class="glyphicon glyphicon-plus-sign"></i> Nuevo
            </button>

            <!-- generar pedidos -->
            <button type="submit" onClick="javascript: return confirm('¿Desea generar pedidos?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="reposauto">
                <i class="glyphicon glyphicon-save"></i> Generar Pedidos
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line5_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_reposauto" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}


         <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">FILTROS PARA CALCULAR REPOSICIÓN AUTOMÁTICA</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Cálculos a partir de  -->
            <div class="form-group">
                <label for="RP_CAL">Cálculos a partir de:</label>
                <div class="input-box">
                    <fieldset>
                        <legend>
                            <input type="radio" aria-labelledby="form-reposauto" id="RP_CAL" name="RP_CAL" value="0" {{ old('RP_CAL')=="0" ? 'checked' : '' }} {{ old('RP_CAL')=="" ? 'checked' : '' }} > Máximos/Mínimos
                                   &nbsp;&nbsp;&nbsp;
                                   <input type="radio" aria-labelledby="form-reposauto" name="RP_CAL" value="1" {{ old('RP_CAL')=="1" ? 'checked' : '' }} > Pedidos Cliente
                        </legend>
                    </fieldset>
                </div>
            </div>

            <!-- Desde Artículo -->
            <div class="form-group">
                <label for="RP_DAR_DENO">Desde Artículo:</label>
                <input type="hidden" id="RP_DAR" name="RP_DAR"  class="form-control" value="{{ old('RP_DAR') }}">
                <input type="text" aria-labelledby="RP_DAR" name="RP_DAR_DENO" id="RP_DAR_DENO" class="form-control" value="{{ old('RP_DAR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="RP_DAR" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RP_DAR" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="articulos" data-formulario="form-reposauto" data-clave-ajena="RP_DAR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RP_DAR" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="articulos">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Hasta Artículo -->
            <div class="form-group">
                <label for="RP_HAR_DENO">Hasta Artículo:</label>
                <input type="hidden" id="RP_HAR" name="RP_HAR"  class="form-control" value="{{ old('RP_HAR') }}">
                <input type="text" aria-labelledby="RP_HAR" name="RP_HAR_DENO" id="RP_HAR_DENO" class="form-control" value="{{ old('RP_HAR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="RP_HAR" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-entidad-e="articulosh" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RP_HAR" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="articulos" data-formulario="form-reposauto" data-clave-ajena="RP_HAR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RP_HAR" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="articulosh">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Desde Familia -->
            <div class="form-group">
                <label for="RP_DFAM_DENO">Desde Familia:</label>
                <input type="hidden" id="RP_DFAM" name="RP_DFAM"  class="form-control" value="{{ old('RP_DFAM') }}">
                <input type="text" aria-labelledby="RP_DFAM" name="RP_DFAM_DENO" id="RP_DFAM_DENO" class="form-control" value="{{ old('RP_DFAM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="RP_DFAM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="Familia, Nombre Familia" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RP_DFAM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="familias" data-formulario="form-reposauto" data-clave-ajena="RP_DFAM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RP_DFAM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="familias">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Hasta Familia -->
            <div class="form-group">
                <label for="RP_HFAM_DENO">Hasta Familia:</label>
                <input type="hidden" id="RP_HFAM" name="RP_HFAM"  class="form-control" value="{{ old('RP_HFAM') }}">
                <input type="text" aria-labelledby="RP_HFAM" name="RP_HFAM_DENO" id="RP_HFAM_DENO" class="form-control" value="{{ old('RP_HFAM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="RP_HFAM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-entidad-e="familiash" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="Familia, Nombre Familia" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RP_HFAM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="familias" data-formulario="form-reposauto" data-clave-ajena="RP_HFAM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RP_HFAM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="familiash">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Usar Precios  -->
            <div class="form-group">
                <label for="RP_PRE">Usar Precios:</label>
                <div class="input-box">
                    <fieldset>
                        <legend>
                            <input type="radio" aria-labelledby="form-reposauto" id="RP_PRE" name="RP_PRE" value="0" {{ old('RP_PRE')=="0" ? 'checked' : '' }} {{ old('RP_PRE')=="" ? 'checked' : '' }} > Más bajos
                                   &nbsp;&nbsp;&nbsp;
                                   <input type="radio" aria-labelledby="form-reposauto" name="RP_PRE" value="1" {{ old('RP_PRE')=="1" ? 'checked' : '' }}> Proveedor defecto
                        </legend>
                    </fieldset>
                </div>
            </div>

            <!-- Desde Proveedor -->
            <div class="form-group">
                <label for="RP_DPR_DENO">Desde Proveedor:</label>
                <input type="hidden" id="RP_DPR" name="RP_DPR"  class="form-control" value="{{ old('RP_DPR') }}">
                <input type="text" aria-labelledby="RP_DPR" name="RP_DPR_DENO"  id="RP_DPR_DENO"  class="form-control" value="{{ old('RP_DPR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="RP_DPR" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RP_DPR" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-reposauto" data-clave-ajena="RP_DPR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RP_DPR" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Hasta Proveedor -->
            <div class="form-group">
                <label for="RP_HPR_DENO">Hasta Proveedor:</label>
                <input type="hidden" id="RP_HPR" name="RP_HPR"  class="form-control" value="{{ old('RP_HPR') }}">
                <input type="text" aria-labelledby="RP_HPR" name="RP_HPR_DENO"  id="RP_HPR_DENO"  class="form-control" value="{{ old('RP_HPR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="RP_HPR" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-entidad-e="proveedoresh" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RP_HPR" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-reposauto" data-clave-ajena="RP_HPR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RP_HPR" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedoresh">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Almacen -->
            <div class="form-group">
                <label for="AM_DENO">Almacén:</label>
                <input type="hidden" id="RP_ALM" name="RP_ALM"  class="form-control" value="{{ old('RP_ALM') }}">
                <input type="text" aria-labelledby="RP_ALM" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="RP_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RP_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-reposauto" data-clave-ajena="RP_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RP_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

        </div>



            </div>
        </div>

        <div class="entity-form-left col-sm-12">

            <!-- Almacen Generación Pedidos -->
            <div class="form-group col-sm-6">
                <label for="AM_DENOG"><span class="asterisco">(*)</span> Almacén Generación Pedidos:</label>
                <input type="hidden" id="RP_ALMG" name="RP_ALMG"  class="form-control" value="{{ old('RP_ALMG') }}">
                <input type="text" aria-labelledby="RP_ALMG" name="AM_DENOG" id="AM_DENOG" class="form-control" value="{{ old('AM_DENOG') }}" readonly="readonly">
                <button type="button" aria-labelledby="RP_ALMG" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-entidad-e="almacenesg" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RP_ALMG" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-reposauto" data-clave-ajena="RP_ALMG">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RP_ALMG" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenesg">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <div class="form-group">
                <!-- <label for="">Líneas:</label> -->
                <input type="hidden" id="RP_LNAS_" name="RP_LNAS_"  class="form-control" value="{{ old('RP_LNAS_') }}">
                <input type="hidden" id="RP_LNAS" name="RP_LNAS"  class="form-control" value="{{ old('RP_LNAS') }}" data-tabla="tabla_rp_lnas">
                <table class="table" id="form_rp_lnas">
                    <tbody>
                        <tr data-tipo=form>
                            <td><input type="text" aria-labelledby="form_rp_lnas" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                            <!--<td><button type="button" aria-labelledby="form_rp_lnas" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-entidad-e="articuloslna" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </td>-->
                            <td><input type="text" aria-labelledby="form_rp_lnas" id="id_ardeno" value="" placeholder="Nombre Artículo" readonly="readonly">
                            <td><input type="text" aria-labelledby="form_rp_lnas" id="id_prvdeno" value="" placeholder="Nombre Proveedor" readonly="readonly">
                            <td><input type="number" aria-labelledby="form_rp_lnas" id="id_stkalm" value="" step="0.01" placeholder="Stk/Alm" readonly="readonly"></td>
                            <td><input type="number" aria-labelledby="form_rp_lnas" id="id_pteservir" value="" step="0.01" placeholder="P/Servir" readonly="readonly"></td>
                            <td><input type="number" aria-labelledby="form_rp_lnas" id="id_pterecibir" value="" step="0.01" placeholder="P/Recibir" readonly="readonly"></td>
                            <td><input type="number" aria-labelledby="form_rp_lnas" id="id_stkreal" value="" step="0.01" placeholder="Stk/Real" readonly="readonly"></td>
                            <td><input type="number" aria-labelledby="form_rp_lnas" id="id_repprop" value="" step="0.01" placeholder="Rep/Prop" data-requerido="required"></td>
                            <td><input type="number" aria-labelledby="form_rp_lnas" id="id_reppcoste" value="" step="0.01" placeholder="P/Coste" readonly="readonly"></td>
                            <td><input type="number" aria-labelledby="form_rp_lnas" id="id_costerepos" value="" step="0.01" placeholder="Coste/Repos" readonly="readonly"></td>
                            <td><input type="hidden" aria-labelledby="form_rp_lnas" id="id_ptarifa" value=""></td>
                            <td><input type="hidden" aria-labelledby="form_rp_lnas" id="id_porcdesc" value=""></td>
                            <td><input type="hidden" aria-labelledby="form_rp_lnas" id="id_codprv" value=""></td>
                            <td><button type="button" aria-labelledby="form_rp_lnas" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_rp_lnas" data-tabla="tabla_rp_lnas"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button type="button" aria-labelledby="form_rp_lnas" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_rp_lnas" data-tabla="tabla_rp_lnas"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_rp_lnas" class="datagrid"  data-form="form_rp_lnas" data-campo-rel="RP_LNAS" data-cols-nograbables="" data-cols-novisibles="10,11,12">
                    <thead>
                        <tr>
                            <th>Artículo</th>
                            <th>Nombre Artículo</th>
                            <th>Nombre Proveedor</th>
                            <th><abbr title="Stock/Almacén">Stk/Alm</abbr></th>
                            <th><abbr title="Pendiente de Servir">P/Servir</abbr></th>
                            <th><abbr title="Pendiente de Recibir">P/Recibir</abbr></th>
                            <th><abbr title="Stock/Real">Stock/Real</abbr></th>
                            <th>Rep/Prop</th>
                            <th><abbr title="Precio Coste">P/Coste</abbr></th>
                            <th><abbr title="Coste Reposición">Coste/Repos</abbr></th>
                            <th>P/Tarifa</th>
                            <th>%Dto</th>
                            <th>Cod/prv</th>

                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>
        </div>

        <div class="buttons-area clearfix">

            <!-- calcular reposición automática -->
            <button type="button" onClick="javascript: return confirm('¿Desea calcular reposición?');" class="calcular-rep-btn btn btn-custom btn-custom-blue" data-entidad="reposauto">
                <i class="glyphicon glyphicon-search"></i> Calcular Reposición
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="reposauto">
                <i class="glyphicon glyphicon-plus-sign"></i> Nuevo
            </button>

            <!-- generar pedidos -->
            <button type="submit" onClick="javascript: return confirm('¿Desea generar pedidos?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="reposauto">
                <i class="glyphicon glyphicon-save"></i> Generar Pedidos
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line5_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <input type="hidden" data-entidad="reposauto" data-campos="id,RP_DAR,RP_DAR_DENO,RP_HAR,RP_HAR_DENO,RP_DFAM,RP_DFAM_DENO,RP_HFAM,RP_HFAM_DENO,RP_DPR,RP_DPR_DENO,RP_HPR,RP_HPR_DENO,RP_ALM,AM_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="RP_LNAS" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RP_DAR,AR_DENO|RP_DAR_DENO">
        <input type="hidden" data-entidad="articulosh" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RP_HAR,AR_DENO|RP_HAR_DENO">
        <input type="hidden" data-entidad="familias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RP_DFAM,FM_DENO|RP_DFAM_DENO">
        <input type="hidden" data-entidad="familiash" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RP_HFAM,FM_DENO|RP_HFAM_DENO">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RP_DPR,PR_DENO|RP_DPR_DENO">
        <input type="hidden" data-entidad="proveedoresh" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RP_HPR,PR_DENO|RP_HPR_DENO">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RP_ALM,AM_DENO">
        <input type="hidden" data-entidad="almacenesg" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RP_ALMG,AM_DENO|AM_DENOG">

    </form>
    <!-- Fin del formulario de forma de pago -->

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
        sessionStorage.entidad = 'reposauto';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'reposauto') {

            datos = JSON.parse(sessionStorage.formulario_obj);
            //console.log((datos);
            entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'insertar';
            escribirDatos(datos, entidad);
        }

        ////////////////////////////////////////////////////////////////////////
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-reposauto').attr('action', '/' + sessionStorage.accion + '_en_reposauto');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')
@endsection
