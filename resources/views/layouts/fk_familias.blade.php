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
    #form-familias .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-familias .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -4px;
        margin-bottom: 12px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 5px;
    }
    #form-familias .gs-row {
        margin-bottom: 12px;
    }
    #form-familias .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-familias .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
    }
    .gs-class-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }
    .gs-class-option {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        background: #ffffff;
        cursor: pointer;
        font-size: 12.5px;
        font-weight: 600;
        color: #44403c;
        margin: 0;
    }
</style>

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Familias y Grupos</h2>

    <!-- Formulario de familias y grupos (modo clave ajena) -->
    <form method="POST" class="form-horizontal" id="form-familias" data-entidad="familias" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-familias btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar esta familia / grupo?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Familias y Grupos" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="CdFam, Nombre Grupo/Familia">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="familias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar esta familia / grupo?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="familias">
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
                <i class="glyphicon glyphicon-th-list"></i> Datos del Grupo / Familia
            </div>

            <div class="row gs-row">
                <div class="col-sm-3 gs-field">
                    <label for="id">Código (CdFam):</label>
                    <input type="text" id="id" name="id" maxlength="6" class="form-control" value="{{ old('id') }}" style="text-align:center; font-weight:700;" placeholder="Auto">
                </div>
                <div class="col-sm-9 gs-field">
                    <label for="FM_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Grupo / Familia:</label>
                    <input type="text" id="FM_DENO" name="FM_DENO" maxlength="40" class="form-control" value="{{ old('FM_DENO') }}" required="required" style="font-weight:700;">
                </div>
            </div>

            @php
                $fmClassOld = (string) old('FM_CLASS', '0');
                $clasificaciones = [
                    '0' => 'Otros',
                    '1' => 'Mano de Obra',
                    '2' => 'Material',
                    '3' => 'Subcontrata',
                    '4' => 'Alquileres',
                    '5' => 'Auxiliar',
                ];
            @endphp

            <div class="row gs-row">
                <div class="col-sm-12 gs-field">
                    <label>Clasificación:</label>
                    <div class="gs-class-grid">
                        @foreach ($clasificaciones as $val => $etiqueta)
                            <label class="gs-class-option">
                                <input type="radio" name="FM_CLASS" value="{{ $val }}" {{ $fmClassOld === (string)$val ? 'checked' : '' }}>
                                <span>{{ $etiqueta }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-3 gs-field">
                    <label for="FM_CTAS_0">Cta. Ventas:</label>
                    <input type="text" id="FM_CTAS_0" name="FM_CTAS_0" maxlength="10" class="form-control" value="{{ old('FM_CTAS_0') }}">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="FM_CTAS_1">Cta. Devol/Ventas:</label>
                    <input type="text" id="FM_CTAS_1" name="FM_CTAS_1" maxlength="10" class="form-control" value="{{ old('FM_CTAS_1') }}">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="FM_CTAS_2">Cta. Compras:</label>
                    <input type="text" id="FM_CTAS_2" name="FM_CTAS_2" maxlength="10" class="form-control" value="{{ old('FM_CTAS_2') }}">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="FM_CTAS_3">Cta. Devol/Compras:</label>
                    <input type="text" id="FM_CTAS_3" name="FM_CTAS_3" maxlength="10" class="form-control" value="{{ old('FM_CTAS_3') }}">
                </div>
            </div>
        </div>

        <input type="hidden" data-entidad="familias" data-campos="id,FM_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
    </form>
</div>

<script>
$(document).ready(function () {
    document.title = 'ayCloud | Familias y Grupos';

    var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
    var ruta_actual = window.location.href;
    var ruta_anterior = rutas_origen[rutas_origen.length - 1];
    if (ruta_actual !== ruta_anterior) {
        rutas_origen.push(window.location.href);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
    }

    sessionStorage.entidad = 'familias';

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
        if (entidad !== 'familias' || !reg) return;
        var clas = String(reg.FM_CLASS !== undefined && reg.FM_CLASS !== null ? reg.FM_CLASS : '0');
        $('input[name="FM_CLASS"][value="' + clas + '"]').prop('checked', true);
        var ctas = Array.isArray(reg.FM_CTAS) ? reg.FM_CTAS : [];
        for (var i = 0; i < 4; i++) {
            var item = ctas[i];
            var v = (item && typeof item === 'object') ? (item.c0 || item[0] || '') : (item || '');
            $('#FM_CTAS_' + i).val(v);
        }
    });

    $('#form-familias').attr('action', '/' + sessionStorage.accion + '_en_familias');

    if (sessionStorage.accion === 'actualizar') {
        var id = "{{ old('id') }}";
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>

@include('layouts.formulario_busqueda')

@endsection
