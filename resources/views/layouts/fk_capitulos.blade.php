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
    #form-capitulos .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-capitulos .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -4px;
        margin-bottom: 12px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 5px;
    }
    #form-capitulos .gs-row {
        margin-bottom: 12px;
    }
    #form-capitulos .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-capitulos .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
    }
    #form-capitulos .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-capitulos .gs-fk-group .gs-fk-code {
        width: 72px !important;
        flex: 0 0 72px;
        text-align: center;
        font-weight: 700;
    }
    #form-capitulos .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
        background: #f8fafc;
    }
    #form-capitulos .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
</style>

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Capítulos</h2>

    <!-- Formulario de capítulos (modo clave ajena) -->
    <form method="POST" class="form-horizontal" id="form-capitulos" data-entidad="capitulos" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-capitulos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este capítulo?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Capítulos" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="capitulos" data-campos-mostrar="id,CA_DENO,CA_GTS,CA_NMGT,CA_GMG,CA_NMGM" data-campos-cabecera="Código, Denominación Capítulo, G.T., Nombre Grupo Tesorería, G.M., Nombre Grupo Margen">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="capitulos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este capítulo?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="capitulos">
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
                <i class="glyphicon glyphicon-list-alt"></i> Datos del Capítulo
            </div>

            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="id">Código:</label>
                    <input type="text" id="id" name="id" maxlength="2" class="form-control" value="{{ old('id') }}" readonly="readonly" style="text-align:center; font-weight:700; background:#f8fafc;">
                </div>
                <div class="col-sm-10 gs-field">
                    <label for="CA_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Denominación Capítulo:</label>
                    <input type="text" id="CA_DENO" name="CA_DENO" maxlength="40" class="form-control" value="{{ old('CA_DENO') }}" required="required" style="font-weight:700;">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-6 gs-field">
                    <label for="CA_NMGT">Grupo Tesorería (G.T.):</label>
                    <div class="gs-fk-group">
                        <input type="text" id="CA_GTS" name="CA_GTS" maxlength="3" class="form-control gs-fk-code" value="{{ old('CA_GTS') }}">
                        <input aria-labelledby="CA_GTS" type="text" name="CA_NMGT" id="CA_NMGT" class="form-control gs-fk-deno" value="{{ old('CA_NMGT') }}" readonly="readonly">
                        <button aria-labelledby="CA_GTS" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="grupos-cap" data-entidad-e="grupos_cap_gts" data-campos-mostrar="id,GC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Denominación Grupo">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button aria-labelledby="CA_GTS" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="grupos_cap_gts">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>
                </div>

                <div class="col-sm-6 gs-field">
                    <label for="CA_NMGM">Grupo Margen (G.M.):</label>
                    <div class="gs-fk-group">
                        <input type="text" id="CA_GMG" name="CA_GMG" maxlength="3" class="form-control gs-fk-code" value="{{ old('CA_GMG') }}">
                        <input aria-labelledby="CA_GMG" type="text" name="CA_NMGM" id="CA_NMGM" class="form-control gs-fk-deno" value="{{ old('CA_NMGM') }}" readonly="readonly">
                        <button aria-labelledby="CA_GMG" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="grupos-cap" data-entidad-e="grupos_cap_gmg" data-campos-mostrar="id,GC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Denominación Grupo">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button aria-labelledby="CA_GMG" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="grupos_cap_gmg">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" data-entidad="capitulos" data-campos="id,CA_DENO,CA_GTS,CA_NMGT,CA_GMG,CA_NMGM" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="grupos_cap_gts" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CA_GTS,GC_DENO|CA_NMGT">
        <input type="hidden" data-entidad="grupos_cap_gmg" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CA_GMG,GC_DENO|CA_NMGM">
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

    sessionStorage.entidad = 'capitulos';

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

    $('#form-capitulos').attr('action', '/' + sessionStorage.accion + '_en_capitulos');

    if (sessionStorage.accion === 'actualizar') {
        var id = "{{ old('id') }}";
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>

@include('layouts.formulario_busqueda')

@endsection
