@extends('layouts.marco')

@section('content')

<style>
    .page-title {
        color: #1e293b;
        font-weight: 700;
        margin-top: 10px;
        margin-bottom: 12px;
    }
    .page-title .glyphicon { font-size: 16px; color: #94a3b8; }
    #form-fpago .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-fpago .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -4px;
        margin-bottom: 12px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    #form-fpago .gs-row { margin-bottom: 10px; }
    #form-fpago .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-fpago .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
    }
    .gs-table-grid { margin-bottom: 4px; background: #ffffff; }
    .gs-table-grid thead th { background: #f8fafc; font-size: 11.5px; font-weight: 700; color: #475569; }
    .gs-table-grid td { padding: 4px 6px !important; vertical-align: middle !important; }
    .form-control-grid { width: 100%; height: 28px; padding: 2px 8px; font-size: 12.5px; border: 1px solid #cbd5e1; border-radius: 3px; }
</style>

<div class="container">
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Formas de Pago y Cobro</h2>

    <form method="POST" class="form-horizontal" id="form-fpago" data-entidad="fpago" onsubmit="return prepararEnvioFkFpago();">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <a id="teclado-borrar" class="borrar-fpago btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Formas de Pago" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO,FP_NVT,FP_CART,FP_TIPO,FP_CDPG" data-campos-cabecera="CD, Nombre Forma Pago, Vtos, Car?, Tipo, Cadencia">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fpago">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <button type="submit" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="fpago">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div class="gs-cuadro-group">
            <div class="gs-cuadro-title"><i class="glyphicon glyphicon-credit-card"></i> Datos de la Forma de Pago</div>

            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="id">Código:</label>
                    <input type="text" id="id" name="id" maxlength="2" class="form-control" value="{{ old('id') }}" readonly="readonly" style="text-align:center; font-weight:700; background:#f8fafc;">
                </div>
                <div class="col-sm-6 gs-field">
                    <label for="FP_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Descripción:</label>
                    <input type="text" id="FP_DENO" name="FP_DENO" maxlength="40" class="form-control" value="{{ old('FP_DENO') }}" required="required" style="font-weight:700;">
                </div>
                <div class="col-sm-4 gs-field">
                    <label for="FP_TIPO"><span class="asterisco" style="color:#ef4444;">*</span> Tipo:</label>
                    <select id="FP_TIPO" name="FP_TIPO" class="form-control" required="required">
                        <option value="C" {{ old('FP_TIPO') === 'C' ? 'selected' : '' }}>C - Efectivo</option>
                        <option value="J" {{ old('FP_TIPO') === 'J' ? 'selected' : '' }}>J - Tarjeta Crédito</option>
                        <option value="T" {{ old('FP_TIPO') === 'T' ? 'selected' : '' }}>T - Talón</option>
                        <option value="E" {{ old('FP_TIPO') === 'E' ? 'selected' : '' }}>E - Efecto</option>
                        <option value="L" {{ old('FP_TIPO') === 'L' ? 'selected' : '' }}>L - Letra Cambio</option>
                        <option value="P" {{ old('FP_TIPO') === 'P' ? 'selected' : '' }}>P - Pagaré</option>
                        <option value="R" {{ old('FP_TIPO', 'R') === 'R' ? 'selected' : '' }}>R - Recibo</option>
                        <option value="X" {{ old('FP_TIPO') === 'X' ? 'selected' : '' }}>X - Transferencia</option>
                        <option value="O" {{ old('FP_TIPO') === 'O' ? 'selected' : '' }}>O - Otros</option>
                    </select>
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-4 gs-field">
                    <label for="FP_CART"><span class="asterisco" style="color:#ef4444;">*</span> ¿A Cartera?:</label>
                    <select id="FP_CART" name="FP_CART" class="form-control" required="required">
                        <option value="S" {{ old('FP_CART', 'S') === 'S' ? 'selected' : '' }}>S - Sí</option>
                        <option value="N" {{ old('FP_CART') === 'N' ? 'selected' : '' }}>N - No</option>
                    </select>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="FP_NVT">Nº Vtos:</label>
                    <input type="number" step="1" min="0" max="999" id="FP_NVT" name="FP_NVT" class="form-control" value="{{ old('FP_NVT', '1') }}" style="text-align:right;">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="FP_CDPG">Cadencia Pago (días):</label>
                    <input type="number" step="1" min="0" max="999" id="FP_CDPG" name="FP_CDPG" class="form-control" value="{{ old('FP_CDPG', '0') }}" style="text-align:right;">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="FP_PRQ">% Recargo Finan.:</label>
                    <input type="number" step="0.01" min="0" max="100" id="FP_PRQ" name="FP_PRQ" class="form-control" value="{{ old('FP_PRQ', '0.00') }}" style="text-align:right;">
                </div>
            </div>
        </div>

        <div class="gs-cuadro-group">
            <div class="gs-cuadro-title">
                <span><i class="glyphicon glyphicon-calendar"></i> Días de Vencimiento (FP_DIAS)</span>
                <button type="button" class="btn btn-xs btn-default" onclick="agregarFilaFkDias()">
                    <i class="glyphicon glyphicon-plus text-success"></i> Añadir Vencimiento
                </button>
            </div>
            <input type="hidden" id="FP_DIAS" name="FP_DIAS" value="{{ is_array(old('FP_DIAS')) ? json_encode(old('FP_DIAS')) : old('FP_DIAS', '[]') }}">
            <table class="table table-bordered table-condensed gs-table-grid" style="max-width:460px;">
                <thead>
                    <tr>
                        <th style="width:30%; text-align:center;">Vto.</th>
                        <th style="width:50%; text-align:right;">Días</th>
                        <th style="width:20%; text-align:center;">Acción</th>
                    </tr>
                </thead>
                <tbody id="tbody-fk-fp-dias"></tbody>
            </table>
        </div>

        <input type="hidden" data-entidad="fpago"
               data-campos="id,FP_DENO,FP_NVT,FP_CDPG,FP_PRQ"
               data-campos-boleanos=""
               data-campos-select="FP_CART,FP_TIPO"
               data-campos-grid="FP_DIAS"
               data-campos-textarea=""
               data-campos-ajenas="">
    </form>
</div>

<script>
var fkFpDias = [];

function parsearFkDias(raw) {
    var arr = [];
    if (Array.isArray(raw)) arr = raw;
    else if (typeof raw === 'string' && raw.trim() !== '') {
        try { var d = JSON.parse(raw); if (Array.isArray(d)) arr = d; } catch (e) {}
    }
    fkFpDias = [];
    arr.forEach(function (item) {
        var v = Array.isArray(item) ? item[0] : (item && typeof item === 'object' ? item.c0 : item);
        if (v !== null && v !== undefined && String(v).trim() !== '') {
            fkFpDias.push({ c0: String(v).trim() });
        }
    });
    renderFkDias();
}

function renderFkDias() {
    var $tb = $('#tbody-fk-fp-dias').empty();
    if (!fkFpDias.length) {
        $tb.append('<tr><td colspan="3" class="text-center text-muted">Sin días definidos.</td></tr>');
        return;
    }
    fkFpDias.forEach(function (r, idx) {
        $tb.append(
            '<tr>' +
            '<td style="text-align:center;"><strong>Vto. ' + (idx + 1) + '</strong></td>' +
            '<td><input type="number" step="1" min="0" max="9999" class="form-control-grid in-fk-fpdias" style="text-align:right;" value="' + r.c0 + '"></td>' +
            '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-danger" onclick="eliminarFilaFkDias(' + idx + ')"><i class="glyphicon glyphicon-trash"></i></button></td>' +
            '</tr>'
        );
    });
}

function syncFkDias() {
    var list = [];
    $('#tbody-fk-fp-dias .in-fk-fpdias').each(function () {
        list.push({ c0: ($(this).val() || '').trim() });
    });
    fkFpDias = list;
}

function agregarFilaFkDias() {
    syncFkDias();
    fkFpDias.push({ c0: '30' });
    renderFkDias();
}

function eliminarFilaFkDias(idx) {
    syncFkDias();
    fkFpDias.splice(idx, 1);
    renderFkDias();
}

function prepararEnvioFkFpago() {
    syncFkDias();
    var payload = [];
    fkFpDias.forEach(function (r) {
        if (r.c0 !== '') payload.push({ c0: parseInt(r.c0, 10) || 0 });
    });
    $('#FP_DIAS').val(JSON.stringify(payload));
    if (!confirm('¿Desea guardar este registro?')) return false;
    if (typeof guardarForm === 'function') guardarForm();
    return true;
}

$(document).ready(function () {
    var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
    var ruta_actual = window.location.href;
    var ruta_anterior = rutas_origen[rutas_origen.length - 1];
    if (ruta_actual !== ruta_anterior) {
        rutas_origen.push(window.location.href);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
    }

    sessionStorage.entidad = 'fpago';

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

    parsearFkDias($('#FP_DIAS').val());
    $('#form-fpago').attr('action', '/' + sessionStorage.accion + '_en_fpago');

    if (sessionStorage.accion === 'actualizar') {
        var id = "{{ old('id') }}";
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});

$(document).on('registro:cargado', function (event, registro, entidad) {
    if (entidad !== 'fpago' || !registro) return;
    parsearFkDias(registro.FP_DIAS);
});
</script>

@include('layouts.formulario_busqueda')

@endsection
