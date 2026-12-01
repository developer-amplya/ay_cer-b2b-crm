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
    #form-categorias .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-categorias .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -4px;
        margin-bottom: 12px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 5px;
    }
    #form-categorias .gs-row {
        margin-bottom: 12px;
    }
    #form-categorias .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-categorias .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
    }
</style>

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Categorías Profesionales</h2>

    <!-- Formulario de categorías profesionales (modo clave ajena) -->
    <form method="POST" class="form-horizontal" id="form-categorias" data-entidad="categorias" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-categorias btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar esta categoría profesional?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Categorías Profesionales" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="categorias" data-campos-mostrar="id,CAT_DENO" data-campos-cabecera="Cd/Ct, Denominación Categoría">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="categorias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar esta categoría profesional?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="categorias">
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
                <i class="glyphicon glyphicon-briefcase"></i> Datos de la Categoría Profesional
            </div>

            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="id">Código (Cd/Ct):</label>
                    <input type="text" id="id" name="id" maxlength="2" class="form-control" value="{{ old('id') }}" readonly="readonly" style="text-align:center; font-weight:700; background:#f8fafc;">
                </div>
                <div class="col-sm-8 gs-field">
                    <label for="CAT_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Denominación Categoría:</label>
                    <input type="text" id="CAT_DENO" name="CAT_DENO" maxlength="40" class="form-control" value="{{ old('CAT_DENO') }}" required="required" style="font-weight:700;">
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="CAT_SPRI">Salario Privado:</label>
                    <select id="CAT_SPRI" name="CAT_SPRI" class="form-control">
                        <option value="N" {{ strtoupper((string) old('CAT_SPRI', 'N')) !== 'S' ? 'selected' : '' }}>No (N)</option>
                        <option value="S" {{ strtoupper((string) old('CAT_SPRI', 'N')) === 'S' ? 'selected' : '' }}>Sí (S)</option>
                    </select>
                </div>
            </div>
        </div>

        <input type="hidden" id="CAT_LNA_JSON" name="CAT_LNA_JSON" value="{{ old('CAT_LNA_JSON', '[]') }}">
        <input type="hidden" id="CAT_DES_JSON" name="CAT_DES_JSON" value="{{ old('CAT_DES_JSON', '[]') }}">
        <input type="hidden" data-entidad="categorias" data-campos="id,CAT_DENO" data-campos-boleanos="" data-campos-select="CAT_SPRI" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
    </form>
</div>

<script>
$(document).ready(function () {
    document.title = 'ayCloud | Categorías Profesionales';

    var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
    var ruta_actual = window.location.href;
    var ruta_anterior = rutas_origen[rutas_origen.length - 1];
    if (ruta_actual !== ruta_anterior) {
        rutas_origen.push(window.location.href);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
    }

    sessionStorage.entidad = 'categorias';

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

    $(document).on('registro:cargado', function (e, reg, entidad) {
        if (entidad !== 'categorias' || !reg) return;
        $('#CAT_LNA_JSON').val(JSON.stringify(reg.CAT_LNA || []));
        $('#CAT_DES_JSON').val(JSON.stringify(reg.CAT_DES || []));
    });

    $('#form-categorias').attr('action', '/' + sessionStorage.accion + '_en_categorias');

    if (sessionStorage.accion === 'actualizar') {
        var id = "{{ old('id') }}";
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>

@include('layouts.formulario_busqueda')

@endsection
