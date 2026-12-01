@extends('layouts.marco')

@section('content')

<style>
    .page-title {
        color: #1e293b;
        font-weight: 700;
        margin-top: 10px;
        margin-bottom: 12px;
    }
    .page-title .glyphicon {
        font-size: 16px;
        color: #94a3b8;
    }
    #form-tarifas .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-tarifas .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -4px;
        margin-bottom: 12px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 5px;
    }
    #form-tarifas .gs-row {
        margin-bottom: 12px;
    }
    #form-tarifas .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-tarifas .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
    }
</style>

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Tarifas</h2>

    <!-- Formulario de tarifas (modo clave ajena) -->
    <form method="POST" class="form-horizontal" id="form-tarifas" data-entidad="tarifas" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-tarifas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar esta tarifa?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Tarifas" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO,TP_MAR,TP_COMI" data-campos-cabecera="CT, Nombre Tarifa, % Margen, % Comisión">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="tarifas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar esta tarifa?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="tarifas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- volver -->
            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div class="gs-cuadro-group">
            <div class="gs-cuadro-title">
                <i class="glyphicon glyphicon-tags"></i> Datos de la Tarifa de Precios
            </div>

            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="id">Código (CT):</label>
                    <input type="text" id="id" name="id" maxlength="1" class="form-control" value="{{ old('id') }}" readonly="readonly" style="text-align:center; font-weight:700; background:#f8fafc;">
                </div>
                <div class="col-sm-10 gs-field">
                    <label for="TP_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Tarifa:</label>
                    <input type="text" id="TP_DENO" name="TP_DENO" maxlength="30" class="form-control" value="{{ old('TP_DENO') }}" required="required" style="font-weight:700;">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-4 gs-field">
                    <label for="TP_MAR">% Margen:</label>
                    <input type="number" step="0.01" id="TP_MAR" name="TP_MAR" class="form-control text-right" value="{{ old('TP_MAR') }}" placeholder="0.00">
                </div>
                <div class="col-sm-4 gs-field">
                    <label for="TP_COMI">% Comisión:</label>
                    <input type="number" step="0.01" min="0" max="100" id="TP_COMI" name="TP_COMI" class="form-control text-right" value="{{ old('TP_COMI') }}" placeholder="0.00">
                </div>
            </div>
        </div>

        <input type="hidden" data-entidad="tarifas" data-campos="id,TP_DENO,TP_MAR,TP_COMI" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
    </form>
</div>

<script>
$(document).ready(function () {
    var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
    var ruta_actual = window.location.href;
    var ruta_anterior = rutas_origen[rutas_origen.length - 1];
    if (ruta_actual !== ruta_anterior) {
        rutas_origen.push(window.location.href);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
    }

    sessionStorage.entidad = 'tarifas';

    if (typeof sessionStorage.accion === 'undefined') {
        sessionStorage.accion = 'insertar';
    }
    <?php
        if (session()->get('accion')) {
            echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
            session()->forget('accion');
        }
    ?>

    if (sessionStorage.registro_clave_ajena) {
        var registro_clave_ajena = JSON.parse(sessionStorage.registro_clave_ajena);
        if (registro_clave_ajena !== null && registro_clave_ajena.valor !== '') {
            obtenerRegistros(registro_clave_ajena.entidad, registro_clave_ajena.id, registro_clave_ajena.valor, escribirDatos, registro_clave_ajena.entidad);
        }
    }

    $('#form-tarifas').attr('action', '/' + sessionStorage.accion + '_en_tarifas');

    if (sessionStorage.accion === 'actualizar') {
        var id = "{{ old('id') }}";
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>

@include('layouts.formulario_busqueda')

@endsection
