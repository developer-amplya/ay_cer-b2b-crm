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
    #form-almacenes .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-almacenes .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -4px;
        margin-bottom: 12px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 5px;
    }
    #form-almacenes .gs-row {
        margin-bottom: 12px;
    }
    #form-almacenes .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-almacenes .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
    }
    #form-almacenes .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-almacenes .gs-fk-group .gs-fk-code {
        width: 66px !important;
        flex: 0 0 66px;
        text-align: center;
        font-weight: 700;
    }
    #form-almacenes .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
        background: #f8fafc;
    }
    #form-almacenes .gs-fk-group .in-form-btn {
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
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Almacenes</h2>

    <!-- Formulario de almacenes (modo clave ajena) -->
    <form method="POST" class="form-horizontal" id="form-almacenes" data-entidad="almacenes" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-almacenes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este almacén?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Almacenes" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO,AM_CAJA,AM_BCO" data-campos-cabecera="CA, Nombre Almacén, CdCj, CdBc">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="almacenes">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este almacén?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="almacenes">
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
                <i class="glyphicon glyphicon-home"></i> Datos del Almacén o Sucursal
            </div>

            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="id">Código (CA):</label>
                    <input type="text" id="id" name="id" maxlength="2" class="form-control" value="{{ old('id') }}" readonly="readonly" style="text-align:center; font-weight:700; background:#f8fafc;">
                </div>
                <div class="col-sm-10 gs-field">
                    <label for="AM_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Almacén:</label>
                    <input type="text" id="AM_DENO" name="AM_DENO" maxlength="40" class="form-control" value="{{ old('AM_DENO') }}" required="required" style="font-weight:700;">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-6 gs-field">
                    <label for="AM_CAJA_DENO">Caja Almacén/Sucursal Efectivo (CdCj):</label>
                    <div class="gs-fk-group">
                        <input type="text" id="AM_CAJA" name="AM_CAJA" maxlength="2" class="form-control gs-fk-code" value="{{ old('AM_CAJA') }}">
                        <input aria-labelledby="AM_CAJA" type="text" name="AM_CAJA_DENO" id="AM_CAJA_DENO" class="form-control gs-fk-deno" value="{{ old('AM_CAJA_DENO') }}" readonly="readonly">
                        <button aria-labelledby="AM_CAJA" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-entidad-e="caja" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button aria-labelledby="AM_CAJA" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="caja">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>
                </div>

                <div class="col-sm-6 gs-field">
                    <label for="AM_BCO_DENO">Banco Pagos/Cobros Defecto (CdBc):</label>
                    <div class="gs-fk-group">
                        <input type="text" id="AM_BCO" name="AM_BCO" maxlength="2" class="form-control gs-fk-code" value="{{ old('AM_BCO') }}">
                        <input aria-labelledby="AM_BCO" type="text" name="AM_BCO_DENO" id="AM_BCO_DENO" class="form-control gs-fk-deno" value="{{ old('AM_BCO_DENO') }}" readonly="readonly">
                        <button aria-labelledby="AM_BCO" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button aria-labelledby="AM_BCO" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="bancos">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" data-entidad="almacenes" data-campos="id,AM_DENO,AM_CAJA,AM_CAJA_DENO,AM_BCO,AM_BCO_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AM_BCO,BA_DENO|AM_BCO_DENO">
        <input type="hidden" data-entidad="caja" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AM_CAJA,BA_DENO|AM_CAJA_DENO">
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

    sessionStorage.entidad = 'almacenes';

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

    $('#form-almacenes').attr('action', '/' + sessionStorage.accion + '_en_almacenes');

    if (sessionStorage.accion === 'actualizar') {
        var id = "{{ old('id') }}";
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>

@include('layouts.formulario_busqueda')

@endsection
