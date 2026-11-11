@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.almacen_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Almacén <span class="glyphicon glyphicon-menu-right"></span> Inventario</h2>

    <!-- Formulario de inventario -->
    <form method="POST" class="form-horizontal" id="form-inventario" data-entidad="inventario" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="inventario" data-campos-mostrar="id,IN_FEC,IN_ALM,IN_ALDN,IN_DES,IN_VAL" data-campos-cabecera="Código, Fecha, Almacén, Denominación Almacén, Descripción, Valoración">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="inventario">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="inventario">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line5_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_inventario" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Nº Inventario -->
            <div class="form-group">
                <label for="id">Nº Inventario:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>


            <!-- Fecha -->
            <div class="form-group">
                <label for="IN_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="IN_FEC" name="IN_FEC"  class="form-control" value="{{ old('IN_FEC') }}" required="required">
                </div>
            </div>

            <!-- Usuario que realiza el inventario -->
            <input type="hidden" id="IN_USU" name="IN_USU" value="{{ old('IN_USU') ? old('IN_USU') : Auth::user()->nombre }}">

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Almacén -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input type="hidden" id="IN_ALM" name="IN_ALM"  class="form-control" value="{{ old('IN_ALM') }}">
                <input type="text" aria-labelledby="IN_ALM" required="required" name="AM_DENO"  id="AM_DENO"  class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="IN_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="IN_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-inventario" data-clave-ajena="IN_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="IN_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Descripción -->
            <div class="form-group">
                <label for="IN_DES">Descripción:</label>
                <input type="text" id="IN_DES" name="IN_DES"  class="form-control" value="{{ old('IN_DES') }}">
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">ARTÍCULOS</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ------------------------------------------------------->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">
                    <!-- Cobros Cancelados con Remesa -->
                    <div class="form-group">
                        <input type="hidden" id="IN_LNA_" name="IN_LNA_"  class="form-control" value="{{ old('IN_LNA_') }}">
                        <input type="hidden" id="IN_LNA" name="IN_LNA"  class="form-control" value="{{ old('IN_LNA') }}" data-tabla="tabla_in_lna">
                        <table class="table" id="form_in_lna">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_in_lna" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_in_lna" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_in_lna" id="id_ardeno" value="" placeholder="Nombre" readonly="readonly">
                                    <td><input type="number" aria-labelledby="form_in_lna" id="id_udsinv" value="" step="0.1" placeholder="Unidades Recuento" data-requerido="required" onblur="calculaImpRecuento()"></td>
                                    <td><input type="number" aria-labelledby="form_in_lna" id="id_pcoste" value="" step="0.01" placeholder="P.Coste" readonly="readonly" onblur="calculaImpRecuento()"></td>
                                    <td><input type="number" aria-labelledby="form_in_lna" id="id_imprecuento" value="" step="0.01" placeholder="Importe Recuento" readonly="readonly"></td>
                                    <td><input type="hidden" aria-labelledby="form_in_lna" id="id_udsantes" value=""></td>
                                    <td><button type="button" aria-labelledby="form_in_lna" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_in_lna" data-tabla="tabla_in_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_in_lna" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_in_lna" data-tabla="tabla_in_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_in_lna" class="datagrid"  data-form="form_in_lna" data-campo-rel="IN_LNA" data-cols-nograbables="1" data-cols-novisibles="5" data-cols-calculadas="4">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre</th>
                                    <th>Unidades Recuento</th>
                                    <th><abbr title="Precio de Coste">P.Coste</abbr></th>
                                    <th data-formula="c[2]*c[3]">Importe Recuento</th>
                                    <th>Uds.Antes</th>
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
                <label for="IN_OBS">Observaciones:</label>
                <textarea id="IN_OBS" name="IN_OBS" class="col-sm-11" rows="5">{{ old('IN_OBS') }}</textarea>
            </div>

        </div>

        <div class="entity-form-right col-sm-6">

            <!-- Unidades Diferencia -->
            <div class="form-group">
                <label for="IN_UDS">Unidades Diferencia:</label>
                <input type="number" step="0.01" id="IN_UDS" name="IN_UDS"  class="form-control" value="{{ old('IN_UDS') }}" readonly="readonly">
            </div>

            <!-- Valoración Diferencia -->
            <div class="form-group">
                <label for="IN_TTT">Valoración Diferencia:</label>
                <input type="number" step="0.01" id="IN_TTT" name="IN_TTT"  class="form-control" value="{{ old('IN_TTT') }}" readonly="readonly">
            </div>

            <!-- Unidades Recuento -->
            <div class="form-group">
                <label for="IN_TUD">Unidades Recuento:</label>
                <input type="number" step="0.01" id="IN_TUD" name="IN_TUD"  class="form-control" value="{{ old('IN_TUD') }}" readonly="readonly">
            </div>

            <!-- Valoración Recuento -->
            <div class="form-group">
                <label for="IN_VAL">Valoración Recuento:</label>
                <input type="number" step="0.01" id="IN_VAL" name="IN_VAL"  class="form-control" value="{{ old('IN_VAL') }}" readonly="readonly">
            </div>

        </div>

        <input type="hidden" data-entidad="inventario" data-campos="id,IN_FEC,IN_ALM,AM_DENO,IN_DES,IN_USU,IN_UDS,IN_TTT,IN_TUD,IN_VAL" data-campos-boleanos="" data-campos-select="" data-campos-grid="IN_LNA" data-campos-textarea="IN_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|IN_ALM,AM_DENO">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_PCO|id_pcoste">

        <div class="buttons-area clearfix">

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="inventario" data-campos-mostrar="id,IN_FEC,IN_ALM,IN_ALDN,IN_DES,IN_VAL" data-campos-cabecera="Código, Fecha, Almacén, Denominación Almacén, Descripción, Valoración">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="inventario">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="inventario">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line5_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de inventario -->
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
        sessionStorage.entidad = 'inventario';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'inventario') {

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
        $('#form-inventario').attr('action', '/' + sessionStorage.accion + '_en_inventario');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
