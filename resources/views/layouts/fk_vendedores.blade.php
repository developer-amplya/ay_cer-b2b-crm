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
    #form-vendedores .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-vendedores .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -4px;
        margin-bottom: 12px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 5px;
    }
    #form-vendedores .gs-row {
        margin-bottom: 12px;
    }
    #form-vendedores .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-vendedores .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
    }
    #form-vendedores .gs-field textarea.form-control {
        height: auto;
        min-height: 90px;
    }
    #form-vendedores .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-vendedores .gs-fk-group .gs-fk-code {
        width: 66px !important;
        flex: 0 0 66px;
        text-align: center;
        font-weight: 700;
    }
    #form-vendedores .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
        background: #f8fafc;
    }
    #form-vendedores .gs-fk-group .in-form-btn {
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
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Captadores / Gestores</h2>

    <!-- Formulario de captadores / gestores (modo clave ajena) -->
    <form method="POST" class="form-horizontal" id="form-vendedores" data-entidad="vendedores" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-vendedores btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este captador / gestor?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Captadores / Gestores" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_POB,VD_EMA,VD_TEL" data-campos-cabecera="CDV, Nombre Captador / Gestor, Población, E-mail, Teléfonos">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="vendedores">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este captador / gestor?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="vendedores">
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
                <i class="glyphicon glyphicon-user"></i> Datos del Captador / Gestor
            </div>

            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="id">Código (CDV):</label>
                    <input type="text" id="id" name="id" maxlength="2" class="form-control" value="{{ old('id') }}" readonly="readonly" style="text-align:center; font-weight:700; background:#f8fafc;">
                </div>
                <div class="col-sm-6 gs-field">
                    <label for="VD_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Captador / Gestor:</label>
                    <input type="text" id="VD_DENO" name="VD_DENO" maxlength="35" class="form-control" value="{{ old('VD_DENO') }}" required="required" style="font-weight:700;">
                </div>
                <div class="col-sm-4 gs-field">
                    <label for="VD_CIF">CIF / DNI:</label>
                    <input type="text" id="VD_CIF" name="VD_CIF" maxlength="10" class="form-control" value="{{ old('VD_CIF') }}">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-12 gs-field">
                    <label for="VD_DOM">Domicilio:</label>
                    <input type="text" id="VD_DOM" name="VD_DOM" maxlength="35" class="form-control" value="{{ old('VD_DOM') }}">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-3 gs-field">
                    <label for="VD_CDP">Código Postal:</label>
                    <div class="gs-fk-group">
                        <input type="text" name="VD_CDP" id="VD_CDP" maxlength="8" class="form-control" value="{{ old('VD_CDP') }}">
                        <button type="button" aria-labelledby="VD_CDP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="VD_CDP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="postal">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>
                </div>
                <div class="col-sm-5 gs-field">
                    <label for="VD_POB">Población:</label>
                    <input type="text" id="VD_POB" name="VD_POB" maxlength="31" class="form-control" value="{{ old('VD_POB') }}">
                </div>
                <div class="col-sm-4 gs-field">
                    <label for="VD_PROV">Provincia:</label>
                    <input type="text" id="VD_PROV" name="VD_PROV" maxlength="29" class="form-control" value="{{ old('VD_PROV') }}">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-4 gs-field">
                    <label for="VD_TEL">Teléfono:</label>
                    <input type="text" id="VD_TEL" name="VD_TEL" maxlength="28" class="form-control" value="{{ old('VD_TEL') }}">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="VD_FAX">Fax:</label>
                    <input type="text" id="VD_FAX" name="VD_FAX" maxlength="28" class="form-control" value="{{ old('VD_FAX') }}">
                </div>
                <div class="col-sm-5 gs-field">
                    <label for="VD_EMA">E-mail:</label>
                    <input type="email" id="VD_EMA" name="VD_EMA" maxlength="40" class="form-control" value="{{ old('VD_EMA') }}">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-6 gs-field">
                    <label for="AM_DENO">Almacén (CDA):</label>
                    <div class="gs-fk-group">
                        <input type="text" name="VD_ALM" id="VD_ALM" maxlength="2" class="form-control gs-fk-code" value="{{ old('VD_ALM') }}">
                        <input type="text" name="AM_DENO" id="AM_DENO" class="form-control gs-fk-deno" value="{{ old('AM_DENO') }}" readonly="readonly">
                        <button type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="almacenes">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="VD_PCOM">% Comisión:</label>
                    <input type="number" step="0.01" min="0" max="100" id="VD_PCOM" name="VD_PCOM" class="form-control text-right" value="{{ old('VD_PCOM') }}">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="VD_CMAX">€ Máx. Mensual:</label>
                    <input type="number" step="0.01" min="0" id="VD_CMAX" name="VD_CMAX" class="form-control text-right" value="{{ old('VD_CMAX') }}">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-4 gs-field">
                    <label for="VD_USUW">Usuario Web:</label>
                    <input type="text" id="VD_USUW" name="VD_USUW" maxlength="12" class="form-control" value="{{ old('VD_USUW') }}">
                </div>
                <div class="col-sm-4 gs-field">
                    <label for="VD_PSWW">Password Web:</label>
                    <input type="password" id="VD_PSWW" name="VD_PSWW" maxlength="12" class="form-control" value="{{ old('VD_PSWW') }}">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-12 gs-field">
                    <label for="VD_OBS">Observaciones:</label>
                    <textarea id="VD_OBS" name="VD_OBS" rows="4" class="form-control">{{ old('VD_OBS') }}</textarea>
                </div>
            </div>
        </div>

        <input type="hidden" id="VD_AUX" name="VD_AUX" value="{{ old('VD_AUX') }}">
        <input type="hidden" id="VD_HORA_JSON" name="VD_HORA_JSON" value="{{ old('VD_HORA_JSON', '[]') }}">
        <input type="hidden" id="VD_OBJ_JSON" name="VD_OBJ_JSON" value="{{ old('VD_OBJ_JSON', '[]') }}">
        <input type="hidden" id="VD_OBJM_JSON" name="VD_OBJM_JSON" value="{{ old('VD_OBJM_JSON', '[]') }}">
        <input type="hidden" id="VD_OBJ_MODIFICADO" name="VD_OBJ_MODIFICADO" value="0">
        <input type="hidden" id="VD_OBJM_MODIFICADO" name="VD_OBJM_MODIFICADO" value="0">

        <input type="hidden" data-entidad="vendedores" data-campos="id,VD_DENO,VD_DOM,VD_CDP,VD_POB,VD_PROV,VD_TEL,VD_FAX,VD_CIF,VD_EMA,VD_ALM,AM_DENO,VD_PCOM,VD_CMAX,VD_USUW,VD_PSWW,VD_AUX" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="VD_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VD_ALM,AM_DENO">
        <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VD_CDP,PO_POB|VD_POB,PO_PRV|VD_PROV">
    </form>
</div>

<script>
$(document).ready(function () {
    document.title = 'ayCloud | Captadores / Gestores';

    var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
    var ruta_actual = window.location.href;
    var ruta_anterior = rutas_origen[rutas_origen.length - 1];
    if (ruta_actual !== ruta_anterior) {
        rutas_origen.push(window.location.href);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
    }

    sessionStorage.entidad = 'vendedores';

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

    $('#form-vendedores').attr('action', '/' + sessionStorage.accion + '_en_vendedores');

    if (sessionStorage.accion === 'actualizar') {
        var id = "{{ old('id') }}";
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>

@include('layouts.formulario_busqueda')

@endsection
