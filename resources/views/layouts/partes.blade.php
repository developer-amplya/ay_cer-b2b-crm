@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.produccion_menu')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">S.A.T & Producción <span class="glyphicon glyphicon-menu-right"></span> Partes</h2>
    <br>
    <!-- Formulario de partes -->
    <form method="POST" class="form-horizontal" id="form-partes" data-entidad="partes" onsubmit="guardarForm()">

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a class="borrar-partes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="partes" data-campos-mostrar="id,PT_CCL, CL_DENO, PT_EST" data-campos-cabecera="Código, Cliente, Denominación Cliente, Estado">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="partes">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="partes">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line8_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="id">Código:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Cliente -->
            <div class="form-group">
                <label for="CL_DENO"><span class="asterisco">(*)</span> Cliente:</label>
                <input type="hidden" id="PT_CCL" name="PT_CCL"  class="form-control" value="{{ old('PT_CCL') }}">
                <input type="text" aria-labelledby="PT_CCL" required="required" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PT_CCL" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PT_CCL" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-partes" data-clave-ajena="PT_CCL">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PT_CCL" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Población -->
            <div class="form-group">
                <label for="CL_POB">Población:</label>
                <input type="text" id="CL_POB" name="CL_POB"  class="form-control" value="{{ old('CL_POB') }}" readonly="readonly">
            </div>

            <!-- Teléfono -->
            <div class="form-group">
                <label for="CL_TEL">Teléfono:</label>
                <input type="text" id="CL_TEL" name="CL_TEL"  class="form-control" value="{{ old('CL_TEL') }}" readonly="readonly">
            </div>

            <!-- Técnico que recibe -->
            <div class="form-group">
                <label for="PT_TNR_DENO"><span class="asterisco">(*)</span> Técnico que recibe:</label>
                <input type="hidden" id="PT_TNR" name="PT_TNR"  class="form-control" value="{{ old('PT_TNR') }}">
                <input type="text" aria-labelledby="PT_TNR" required="required" name="PT_TNR_DENO" id="PT_TNR_DENO" class="form-control" value="{{ old('PT_TNR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PT_TNR" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PT_TNR" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-partes" data-clave-ajena="PT_TNR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PT_TNR" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Técnico Asignado -->
            <div class="form-group">
                <label for="PT_TNA_DENO"><span class="asterisco">(*)</span> Técnico Asignado:</label>
                <input type="hidden" id="PT_TNA" name="PT_TNA"  class="form-control" value="{{ old('PT_TNA') }}">
                <input type="text" aria-labelledby="PT_TNA" required="required" name="PT_TNA_DENO" id="PT_TNA_DENO" class="form-control" value="{{ old('PT_TNA_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PT_TNA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-entidad-e="vendedoresa" data-campos-mostrar="id, VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PT_TNA" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-partes" data-clave-ajena="PT_TNA">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PT_TNA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedoresa">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Ha llamado  -->
            <div class="form-group">
                <label for="PT_PER">Ha llamado:</label>
                <input type="text" id="PT_PER" name="PT_PER"  class="form-control" value="{{ old('PT_PER') }}">
            </div>

            <!-- Almacén Origen -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input type="hidden" id="PT_ALM" name="PT_ALM"  class="form-control" value="{{ old('PT_ALM') }}">
                <input type="text" aria-labelledby="PT_ALM" required="required" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PT_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PT_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-partes" data-clave-ajena="PT_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PT_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Estado -->
            <div class="form-group">
                <label for="PT_EST"><span class="asterisco">(*)</span> Estado:</label>
                <select id="PT_EST" name="PT_EST" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="P" {{ (old("PT_EST") == "P" ? "selected":"") }}>P - Pendiente de Resolver</option>
                    <option value="R" {{ (old("PT_EST") == "R" ? "selected":"") }}>R - Resuelto</option>
                </select>
            </div>

            <!-- Fecha -->
            <div class="form-group">
                <label for="PT_FEC">Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PT_FEC" name="PT_FEC"  class="form-control" value="{{ old('PT_FEC') }}">
                </div>
            </div>

            <!-- Hora -->
            <div class="form-group">
                <label for="PT_HAV">Hora:</label>
                <input type="text" id="PT_HAV" name="PT_HAV"  class="form-control" value="{{ old('PT_HAV') }}">
            </div>

            <!-- Observaciones -->
            <div class="form-group">
                <label for="PT_DSI">Descripción Incidencia:</label>
                <textarea id="PT_DSI" name="PT_DSI" class="col-sm-9" rows="2">{{ old('PT_DSI') }}</textarea>
            </div>

        </div>


        <div class="entity-form-left col-sm-12">
            <!-- Máquinas con Incidencias  -->
            <div class="form-group">
                <label for="id_maq_des">Máquina con Incidencias:</label>
                <input type="hidden" id="PT_MAQ_" name="PT_MAQ_"  class="form-control" value="{{ old('PT_MAQ_') }}">
                <input type="hidden" id="PT_MAQ" name="PT_MAQ"  class="form-control" value="{{ old('PT_MAQ') }}" data-tabla="tabla_pt_maq">
                <table class="table" id="form_pt_maq">
                    <tbody>
                        <tr data-tipo=form>
                            <td><input type="text" aria-labelledby="form_pt_maq" id="id_codmaq" value="" placeholder="NºSerie" data-requerido="required" readonly="readonly"></td>
                            <td><button type="button" aria-labelledby="form_pt_maq" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="maquinas" data-campos-mostrar="id,MQ_CDA,MQ_NAR,MQ_DES,MQ_CLIEN,MQ_FV" data-campos-cabecera="NºSerie, Artículo, Nombre Artículo, Descripción, Nombre Cliente, Fecha Venta" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </td>
                            <td><input type="text" aria-labelledby="form_pt_maq" id="id_maq_des" value="" placeholder="Descripción" readonly="readonly"></td>
                            <td><input type="hidden" aria-labelledby="form_pt_maq" id="id_maq_ar" value=""></td>
                            <td><input type="text" aria-labelledby="form_pt_maq" id="id_estado" value="" placeholder="Estado" readonly="readonly"></td>
                            <td><input type="hidden" aria-labelledby="form_pt_maq" id="id_ini" value=""></td>
                            <td><input type="hidden" aria-labelledby="form_pt_maq" id="id_fin" value=""></td>
                            <td><input type="text" aria-labelledby="form_pt_maq" id="id_incidencia" value="" placeholder="Incidencia"></td>
                            <td><button type="button" aria-labelledby="form_pt_maq" class="in-form-btn datagrid-add-partes" data-form="form_pt_maq" data-tabla="tabla_pt_maq"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button type="button" aria-labelledby="form_pt_maq" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pt_maq" data-tabla="tabla_pt_maq"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_pt_maq" class="datagrid"  data-form="form_pt_maq" data-campo-rel="PT_MAQ" data-cols-nograbables="1" data-cols-novisibles="2,4,5">
                    <thead>
                        <tr>
                            <th>NºSerie</th>
                            <th>Descripción</th>
                            <th>Cod Artículo</th>
                            <th>Estado</th>
                            <th>Ini</th>
                            <th>Fin</th>
                            <th>Incidencia</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">RESOLUCIÓN INCIDENCIA</a></li>
            <li><a href="#tab2" data-toggle="tab">FICHAJES</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ------------------------------------------------------->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">
                    <!-- Líneas  -->
                    <div class="form-group">
                        <label for="id_ar">Servicios y Artículos:</label>
                        <input type="hidden" id="PT_LNA_" name="PT_LNA_"  class="form-control" value="{{ old('PT_LNA_') }}">
                        <input type="hidden" id="PT_LNA" name="PT_LNA"  class="form-control" value="{{ old('PT_LNA') }}" data-tabla="tabla_pt_lna">
                        <table class="table" id="form_pt_lna">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_pt_lna" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_pt_lna" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_pt_lna" id="id_ardeno" value="" placeholder="Nombre" readonly="readonly">
                                    <td><input type="number" aria-labelledby="form_pt_lna" id="id_uds" value="" step="0.1" placeholder="Unidades" data-requerido="required" onblur="calculaLineaPT()"></td>
                                    <td><input type="number" aria-labelledby="form_pt_lna" id="id_pvp" value="" step="0.01" placeholder="PVP" onblur="calculaLineaPT()"></td>
                                    <td><input type="number" aria-labelledby="form_pt_lna" id="id_pcoste" value="" step="0.01" placeholder="P.Coste" readonly="readonly"></td>
                                    <td><input type="number" aria-labelledby="form_pt_lna" id="id_importe" value="" step="0.01" placeholder="Importe" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_pt_lna" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_pt_lna" data-tabla="tabla_pt_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_pt_lna" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pt_lna" data-tabla="tabla_pt_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_pt_lna" class="datagrid"  data-form="form_pt_lna" data-campo-rel="PT_LNA" data-cols-nograbables="1,5" data-cols-novisibles="" data-cols-calculadas="5">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre Artículo</th>
                                    <th>Unidades</th>
                                    <th><abbr title="Precio de Venta al Público">PVP</abbr></th>
                                    <th><abbr title="Precio de Coste">P.Coste</abbr></th>
                                    <th data-formula="c[2]*c[3]">Importe</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

            <!-- Pestaña 2 ------------------------------------------------------->
            <div id="tab2" class="tab-pane fade" style="padding: 25px">

                <div class="contenido-pestanya col-sm-12">
                    <!-- Fichajes  -->
                    <div class="form-group">
                        <!--<label for="PT_LSFI">Fichajes:</label>-->
                        <input type="hidden" id="PT_LSFI_" name="PT_LSFI_"  class="form-control" value="{{ old('PT_LSFI_') }}">
                        <input type="hidden" id="PT_LSFI" name="PT_LSFI"  class="form-control" value="{{ old('PT_LSFI') }}" data-tabla="tabla_pt_lsfi">
                        <table class="table" id="form_pt_lsfi">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_pt_lsfi" id="id_cdvd" value="" placeholder="Cd.Tc." data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_pt_lsfi" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-entidad-e="vendedoresf" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_pt_lsfi" id="id_vddeno" value="" placeholder="Nombre Vendedor" readonly="readonly">
                                    <td><div class="span10 col-md-11 calendario"><input type="text" aria-labelledby="form_pt_lsfi" id="id_fecha" value="" placeholder="Fecha"></div></td>
                                    <td><input type="text" aria-labelledby="form_pt_lsfi" id="id_desc" value="" placeholder="Descripción"></td>
                                    <td><input type="number" aria-labelledby="form_pt_lsfi" id="id_importe_horas" value="" step="0.01" placeholder="Horas empleadas"></td>
                                    <td><button type="button" aria-labelledby="form_pt_lsfi" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_pt_lsfi" data-tabla="tabla_pt_lsfi"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_pt_lsfi" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pt_lsfi" data-tabla="tabla_pt_lsfi"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_pt_lsfi" class="datagrid"  data-form="form_pt_lsfi" data-campo-rel="PT_LSFI" data-cols-nograbables="1" data-cols-novisibles="">
                            <thead>
                                <tr>
                                    <th>Cd.Tc.</th>
                                    <th>Nombre Vendedor</th>
                                    <th>Fecha</th>
                                    <th>Descripción</th>
                                    <th>Horas empleadas</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-partes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="partes" data-campos-mostrar="id,PT_CCL, CL_DENO, PT_EST" data-campos-cabecera="Código, Cliente, Denominación Cliente, Estado">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="partes">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="partes">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line8_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <input type="hidden" data-entidad="partes" data-campos="id,PT_CCL,CL_DENO,CL_POB,CL_TEL,PT_TNR,PT_TNR_DENO,PT_TNA,PT_TNA_DENO,PT_PER,PT_ALM,AM_DENO,PT_FEC,PT_HAV" data-campos-boleanos="" data-campos-select="PT_EST" data-campos-grid="PT_MAQ,PT_LNA,PT_LSFI" data-campos-textarea="PT_DSI" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PT_CCL,CL_DENO,CL_POB,CL_TEL">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PT_TNR,VD_DENO|PT_TNR_DENO">
        <input type="hidden" data-entidad="vendedoresa" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PT_TNA,VD_DENO|PT_TNA_DENO">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PT_ALM,AM_DENO">
        <input type="hidden" data-entidad="maquinas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_codmaq,MQ_CDA|id_maq_ar,MQ_DES|id_maq_des">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_PVP|id_pvp,AR_PCO|id_pcoste">
        <input type="hidden" data-entidad="vendedoresf" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_cdvd,VD_DENO|id_vddeno">
    </form>
    <!-- Fin del formulario de partes -->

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
        sessionStorage.entidad = 'partes';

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
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-partes').attr('action', '/' + sessionStorage.accion + '_en_partes');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
