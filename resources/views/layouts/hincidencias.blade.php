@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.utilidades_menu')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Utilidades <span class="glyphicon glyphicon-menu-right"></span> Histórico Incidencias</h2>

    <br>
    <!-- Formulario de hincidencias -->
    <form method="POST" class="form-horizontal" id="form-hincidencias" data-entidad="hincidencias" onsubmit="guardarForm()">

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="id">Código:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Entidad -->
            <div class="form-group">
                <label for="HN_ENT"><span class="asterisco">(*)</span> Entidad:</label>
                <select id="HN_ENT" name="HN_ENT" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="presupuestos" {{ (old("HN_ENT") == "presupuestos" ? "selected":"") }}>Presupuestos</option>
                    <option value="pedidos_cl" {{ (old("HN_ENT") == "pedidos_cl" ? "selected":"") }}>Pedidos Clientes</option>
                    <option value="alb-venta" {{ (old("HN_ENT") == "alb-venta" ? "selected":"") }}>Albarán de Venta</option>
                    <option value="facturas-e" {{ (old("HN_ENT") == "facturas-e" ? "selected":"") }}>Facturas Emitidas</option>
                    <option value="cobros" {{ (old("HN_ENT") == "cobros" ? "selected":"") }}>Cobros</option>
                    <option value="remesas" {{ (old("HN_ENT") == "remesas" ? "selected":"") }}>Remesas de Cobro</option>
                    <option value="pedidos_pr" {{ (old("HN_ENT") == "pedidos_pr" ? "selected":"") }}>Pedidos Proveedor</option>
                    <option value="alb-compra" {{ (old("HN_ENT") == "alb-compra" ? "selected":"") }}>Albarán de Compra</option>
                    <option value="facturas-r" {{ (old("HN_ENT") == "facturas-r" ? "selected":"") }}>Facturas Recibidas</option>
                    <option value="pagos" {{ (old("HN_ENT") == "pagos" ? "selected":"") }}>Pagos</option>
                    <option value="transferencias" {{ (old("HN_ENT") == "transferencias" ? "selected":"") }}>Transferencias</option>
                </select>
            </div>

            <!-- Código Documento -->
            <div class="form-group">
                <label for="HN_IDX"><span class="asterisco">(*)</span> Código Documento:</label>
                <input type="text" id="HN_IDX" name="HN_IDX"  class="form-control" value="{{ old('HN_IDX') }}" readonly="readonly">
                <button type="button" id="idx_busqueda_cajena" aria-labelledby="HN_IDX" class="in-form-btn" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="" data-campos-mostrar="" data-campos-cabecera="" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" id="idx_borrado_cajena" aria-labelledby="HN_IDX" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Fecha -->
            <div class="form-group">
                <label for="HN_FEC">Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="HN_FEC" name="HN_FEC"  class="form-control" value="{{ old('HN_FEC') }}">
                </div>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Usuario -->
            <div class="form-group">
                <label for="HN_USU">Usuario:</label>
                <input type="text" id="HN_USU" name="HN_USU"  class="form-control" value="{{ old('HN_USU') ? old('HN_USU') : Auth::user()->nombre }}" readonly="readonly">
            </div>

            <!-- Estado -->
            <div class="form-group">
                <label for="HN_EST"><span class="asterisco">(*)</span> Estado:</label>
                <select id="HN_EST" name="HN_EST" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="S" {{ (old("HN_EST") == "S" ? "selected":"") }}>S - Sí Resuelto</option>
                    <option value="N" {{ (old("HN_EST") == "N" ? "selected":"") }}>N - No Resuelto</option>
                </select>
            </div>

            <!-- Observaciones -->
            <div class="form-group">
                <label for="HN_OBS">Observaciones:</label>
                <textarea id="HN_OBS" name="HN_OBS" class="col-sm-9" rows="4">{{ old('HN_OBS') }}</textarea>
            </div>

        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-hincidencias btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="hincidencias" data-campos-mostrar="id,HN_ENT,HN_IDX,HN_FEC,HN_USU,HN_EST,HN_OBS" data-campos-cabecera="Código, Entidad, Código Documento, Fecha, Usuario, Estado, Observaciones">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="hincidencias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="hincidencias">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_5">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <input type="hidden" data-entidad="hincidencias" data-campos="id,HN_ENT,HN_IDX,HN_FEC,HN_USU" data-campos-boleanos="" data-campos-select="HN_EST" data-campos-grid="" data-campos-textarea="HN_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="presupuestos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="pedidos_cl" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="alb-venta" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="facturas-e" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="cobros" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="remesas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="pedidos_pr" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="alb-compra" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="facturas-r" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="pagos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
        <input type="hidden" data-entidad="transferencias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|HN_IDX">
    </form>
    <!-- Fin del formulario de hincidencias -->

</div>
<script>
    $(document).ready(function () {
    // establecemos la entidad activa
    sessionStorage.entidad = 'hincidencias';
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
    $('#form-hincidencias').attr('action', '/' + sessionStorage.accion + '_en_hincidencias');
    if (sessionStorage.accion === 'actualizar') {
    // asignamos la ruta y la id del registro al botón de borrar
    id = "{{ old('id') }}";
    $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
