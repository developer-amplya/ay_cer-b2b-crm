@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.almacen_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Almacén <span class="glyphicon glyphicon-menu-right"></span> Trasvases</h2>

    <!-- Formulario de trasvases -->
    <form method="POST" class="form-horizontal" id="form-trasvases" data-entidad="trasvases" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">

		    <!-- borrar -->
            <a class="borrar-trasvases btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="trasvases" data-campos-mostrar="id,TV_FEC,TV_AMO,TV_NAO,TV_AMD,TV_NAD,TV_PDP,TV_APL,TV_TTT" data-campos-cabecera="Trasvase, Fecha, AO, Origen, AD, Destino, Pedido Por, Aplicado?,Total Coste">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="trasvases">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="trasvases">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line5_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_trasvases" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Nº Trasvase -->
            <div class="form-group">
                <label for="id">Nº Trasvase:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Fecha -->
            <div class="form-group">
                <label for="TV_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="TV_FEC" name="TV_FEC"  class="form-control" value="{{ old('TV_FEC') }}" required="required">
                </div>
            </div>

            <!-- Pedido Por -->
            <div class="form-group">
                <label for="TV_PDP">Pedido Por:</label>
                <input type="text" id="TV_PDP" name="TV_PDP"  class="form-control" value="{{ old('TV_PDP') }}">
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Almacén Origen -->
            <div class="form-group">
                <label for="TV_AMO_DENO"><span class="asterisco">(*)</span> Almacén Origen:</label>
                <input type="hidden" id="TV_AMO" name="TV_AMO"  class="form-control" value="{{ old('TV_AMO') }}">
                <input type="text" aria-labelledby="TV_AMO" required="required" name="TV_AMO_DENO"  id="TV_AMO_DENO"  class="form-control" value="{{ old('TV_AMO_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="TV_AMO" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="TV_AMO" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-trasvases" data-clave-ajena="TV_AMO">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="TV_AMO" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Almacén Destino -->
            <div class="form-group">
                <label for="TV_AMD_DENO"><span class="asterisco">(*)</span> Almacén Destino:</label>
                <input type="hidden" id="TV_AMD" name="TV_AMD"  class="form-control" value="{{ old('TV_AMD') }}">
                <input type="text" aria-labelledby="TV_AMD" required="required" name="TV_AMD_DENO"  id="TV_AMD_DENO"  class="form-control" value="{{ old('TV_AMD_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="TV_AMD" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-entidad-e="almacenesd" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="TV_AMD" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-trasvases" data-clave-ajena="TV_AMD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="TV_AMD" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenesd">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Aplicado? -->
            <div class="form-group">
                <label for="TV_APL"><span class="asterisco">(*)</span> ¿Aplicado?:</label>
                <select required="required" id="TV_APL" name="TV_APL" class="form-control">
                    <option value="">Seleccione una opción</option>
                    <option value="N" {{ (old("TV_APL") == "N" ? "selected":"") }}>N - No</option>
                    <option value="S" {{ (old("TV_APL") == "S" ? "selected":"") }}>S - Sí</option>
                </select>
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">ARTÍCULOS A TRASVASAR</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ------------------------------------------------------->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">
                    <!-- Cobros Cancelados con Remesa -->
                    <div class="form-group">
                        <input type="hidden" id="TV_LNA_" name="TV_LNA_"  class="form-control" value="{{ old('TV_LNA_') }}">
                        <input type="hidden" id="TV_LNA" name="TV_LNA"  class="form-control" value="{{ old('TV_LNA') }}" data-tabla="tabla_tv_lna">
                        <table class="table" id="form_tv_lna">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_tv_lna" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_tv_lna" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_tv_lna" id="id_ardeno" value="" placeholder="Nombre" readonly="readonly">
                                    <td><input type="number" aria-labelledby="form_tv_lna" id="id_udsinv" value="" step="0.1" placeholder="Unidades" data-requerido="required" onblur="calculaImpRecuento()"></td>
                                    <td><input type="number" aria-labelledby="form_tv_lna" id="id_pcoste" value="" step="0.01" placeholder="P.Coste" readonly="readonly" onblur="calculaImpRecuento()"></td>
                                    <td><input type="number" aria-labelledby="form_tv_lna" id="id_imprecuento" value="" step="0.01" placeholder="Valor" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_tv_lna" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_tv_lna" data-tabla="tabla_tv_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_tv_lna" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_tv_lna" data-tabla="tabla_tv_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_tv_lna" class="datagrid"  data-form="form_tv_lna" data-campo-rel="TV_LNA" data-cols-nograbables="1,4" data-cols-novisibles="" data-cols-calculadas="4">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre</th>
                                    <th>Unidades</th>
                                    <th><abbr title="Precio de Coste">P.Coste</abbr></th>
                                    <th data-formula="c[2]*c[3]">Valor</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Observaciones -->
            <div class="form-group">
                <label for="TV_OBS">Observaciones:</label>
                <textarea id="TV_OBS" name="TV_OBS" class="col-sm-11" rows="2">{{ old('TV_OBS') }}</textarea>
            </div>

        </div>

        <div class="entity-form-right col-sm-6">

            <!-- Total -->
            <div class="form-group">
                <label for="TV_TTT">Total:</label>
                <input type="number" step="0.01" id="TV_TTT" name="TV_TTT"  class="form-control" value="{{ old('TV_TTT') }}" readonly="readonly">
            </div>

        </div>

        <input type="hidden" data-entidad="trasvases" data-campos="id,TV_FEC,TV_AMO,TV_AMO_DENO,TV_AMD,TV_AMD_DENO,TV_PDP,TV_TTT" data-campos-boleanos="" data-campos-select="TV_APL" data-campos-grid="TV_LNA" data-campos-textarea="TV_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|TV_AMO,AM_DENO|TV_AMO_DENO">
        <input type="hidden" data-entidad="almacenesd" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|TV_AMD,AM_DENO|TV_AMD_DENO">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_PCO|id_pcoste">

        <div class="buttons-area clearfix">

		    <!-- borrar -->
            <a id="teclado-borrar" class="borrar-trasvases btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="trasvases" data-campos-mostrar="id,TV_FEC,TV_AMO,TV_NAO,TV_AMD,TV_NAD,TV_PDP,TV_APL,TV_TTT" data-campos-cabecera="Trasvase, Fecha, AO, Origen, AD, Destino, Pedido Por, Aplicado?,Total Coste">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="trasvases">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="trasvases">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line5_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de trasvases -->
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
        sessionStorage.entidad = 'trasvases';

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
        //console.log((sessionStorage);
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'trasvases') {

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
        $('#form-trasvases').attr('action', '/' + sessionStorage.accion + '_en_trasvases');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
