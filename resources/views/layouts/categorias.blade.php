@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.archivos_menu')

@php
    $catLnaFilas = [
        'Hora Normal',
        'H. Extra',
        'H. Festiva',
        'H. Nocturna',
        'H. Baja',
        'H. Vacaciones',
        'Dietas',
        '1/2 Dietas',
        'Kilómetros',
        'Bonificación',
        'Gratificación',
        'Otros',
    ];
    $catDesFilas = [
        'Desayuno',
        'Comida',
    ];
@endphp

<style>
    /* Estilos del sistema ay_obras_nuVol - Tema Corporativo Ámbar/Naranja */
    .page-title {
        color: #1e293b;
        font-weight: 700;
        margin-top: 10px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .page-title .glyphicon {
        font-size: 16px;
        color: #94a3b8;
    }
    .header-info-pill {
        display: inline-block;
        background: #fff7ed;
        border: 1px solid #fdba74;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #9a3412;
        margin-left: 6px;
    }

    #tabs.gs-tabs {
        display: flex;
        flex-wrap: wrap;
        border-bottom: 2px solid #ea580c;
        margin-bottom: 0;
        background: #faf8f5;
        border-radius: 6px 6px 0 0;
        padding: 4px 4px 0 4px;
    }
    #tabs.gs-tabs > li {
        margin-bottom: -2px;
    }
    #tabs.gs-tabs > li > a {
        border: 1px solid transparent;
        border-radius: 6px 6px 0 0;
        padding: 8px 16px;
        margin-right: 3px;
        color: #44403c;
        background: transparent;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.15s ease-in-out;
    }
    #tabs.gs-tabs > li.active > a,
    #tabs.gs-tabs > li.active > a:hover,
    #tabs.gs-tabs > li.active > a:focus {
        color: #c2410c;
        background: #ffffff;
        border: 1px solid #fed7aa;
        border-bottom-color: transparent;
        font-weight: 700;
    }

    #form-categorias .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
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
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-categorias .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-categorias .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-categorias .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-categorias .gs-fk-group .gs-fk-code {
        width: 68px !important;
        flex: 0 0 68px;
        text-align: center;
        font-weight: 700;
    }
    #form-categorias .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
    #form-categorias .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 10px 16px;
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
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }
    .gs-grid-table {
        width: 100%;
        background: #ffffff;
        border: 1px solid #fed7aa;
        margin-bottom: 0;
    }
    .gs-grid-table thead th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
        border-bottom: 2px solid #fdba74 !important;
        padding: 7px 6px !important;
        white-space: nowrap;
    }
    .gs-grid-table tbody td,
    .gs-grid-table tfoot td {
        padding: 5px 6px !important;
        vertical-align: middle !important;
        font-size: 12.5px;
    }
    .gs-grid-table input.form-control {
        height: 30px !important;
        padding: 3px 7px !important;
        font-size: 12.5px !important;
    }
    .gs-grid-table .gs-ar-cell {
        display: flex;
        align-items: center;
        gap: 3px;
    }
    .gs-grid-table .gs-ar-cell input.inp-cat-ar {
        width: 76px !important;
        flex: 0 0 76px;
        text-align: center;
        font-weight: 700;
        font-family: Consolas, monospace;
    }
    .gs-grid-table .gs-ar-cell .in-form-btn {
        height: 30px !important;
        min-width: 28px !important;
        padding: 2px 6px !important;
        margin: 0 !important;
        float: none !important;
        flex: 0 0 auto;
    }
    .gs-grid-table tfoot td {
        background: #fff7ed;
        font-weight: 700;
        color: #9a3412;
        text-align: right;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Categorías Profesionales</span>
        <span class="header-info-pill" id="lbl-cabecera-categoria">
            {{ old('id') ? ('Categoría ' . old('id') . ' — ' . (old('CAT_DENO') ?: 'Sin denominación')) : 'Nueva Categoría Profesional' }}
        </span>
    </h2>

    <!-- Formulario principal de Categorías Profesionales (VR_FIJAS: categorias, CDCAT, TBG) -->
    <form method="POST" class="form-horizontal" id="form-categorias" data-entidad="categorias" onsubmit="return prepararEnvioCategoria();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-categorias btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoCategoria();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- B7: Duplicar (a_DUPLICA) -->
            <button type="button" id="btn-duplicar-categoria" class="btn btn-custom btn-custom-blue" title="Duplicar Categoría Profesional actual">
                <i class="glyphicon glyphicon-duplicate"></i> Duplicar
            </button>

            <!-- BTS: Buscar / Lista selectiva modal (cat_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Categorías Profesionales (cat_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="categorias" data-campos-mostrar="id,CAT_DENO" data-campos-cabecera="Cd/Ct, Denominación Categoría">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="categorias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de esta categoría profesional?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="categorias">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda" title="Ayuda de Categorías Profesionales">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Errores de validación del servidor y mensajes flash -->
        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_categorias" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestaña General (TABBOX TBG -> PANEL PN11 en categorias.json) -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active">
                <a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-briefcase"></i> 1. General</a>
            </li>
        </ul>

        <div class="tab-content clearfix">
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Identificación de Categoría Profesional -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-tag"></i> Identificación de la Categoría Profesional</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 2 caracteres (automática si se deja en blanco en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDCAT / Código (2 %, a_LEE:s,,s) -->
                        <div class="col-sm-3 gs-field">
                            <label for="id">Código (Cd/Ct):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="2" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Seleccionar Categoría Profesional (cat_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="categorias" data-campos-mostrar="id,CAT_DENO" data-campos-cabecera="Cd/Ct, Denominación Categoría">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- CAT_DENO / Denominación Categoría (40 l, rf) -->
                        <div class="col-sm-7 gs-field">
                            <label for="CAT_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Denominación Categoría:</label>
                            <input type="text" id="CAT_DENO" name="CAT_DENO" maxlength="40" class="form-control" value="{{ old('CAT_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: OFICIAL 1ª INSTALADOR">
                        </div>

                        <!-- CAT_SPRI / Salario Privado (S/N) -->
                        <div class="col-sm-2 gs-field">
                            <label for="CAT_SPRI">Salario Privado:</label>
                            <select id="CAT_SPRI" name="CAT_SPRI" class="form-control">
                                <option value="N" {{ strtoupper((string) old('CAT_SPRI', 'N')) !== 'S' ? 'selected' : '' }}>No (N)</option>
                                <option value="S" {{ strtoupper((string) old('CAT_SPRI', 'N')) === 'S' ? 'selected' : '' }}>Sí (S)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Tarifas y Costes por Concepto (CAT_LNA: 12 filas x 3 subcols + AR_DENO) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-euro"></i> Tarifas, Costes y Artículos por Concepto</span>
                        <small style="color:#78716c; font-weight:normal;">Vinculación de artículos de mano de obra/gastos con Precio/Hora y Coste/Hora</small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-condensed table-bordered gs-grid-table" id="tabla-cat-lna">
                            <thead>
                                <tr>
                                    <th style="width:145px; text-align:left;">Concepto</th>
                                    <th style="width:155px;">Cod/Ar</th>
                                    <th>Denominación Artículo</th>
                                    <th style="width:125px;">Precio / Hora (€)</th>
                                    <th style="width:125px;">Coste / Hora (€)</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-cat-lna">
                                @foreach ($catLnaFilas as $idx => $concepto)
                                    <tr data-row="{{ $idx }}">
                                        <td><strong>{{ $concepto }}</strong></td>
                                        <td>
                                            <div class="gs-ar-cell">
                                                <input type="text" maxlength="6" class="form-control inp-cat-ar" data-row="{{ $idx }}" placeholder="000000">
                                                <button type="button" class="in-form-btn buscar-clave-ajena btn-buscar-ar-fila" data-row="{{ $idx }}" title="Buscar Artículo (ar_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-entidad-e="cat_articulo_sel" data-campos-mostrar="id,AR_DENO,AR_PVC,AR_PCO" data-campos-clave-ajena="" data-campos-cabecera="Código, Denominación Artículo, P.V.P., Coste">
                                                    <i class="glyphicon glyphicon-search"></i>
                                                </button>
                                                <button type="button" class="in-form-btn btn-limpiar-ar-fila" data-row="{{ $idx }}" title="Quitar artículo de esta fila">
                                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control inp-cat-ar-deno" data-row="{{ $idx }}" readonly="readonly" style="background:#f8fafc;" placeholder="Sin artículo asignado">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control text-right inp-cat-precio" data-row="{{ $idx }}" placeholder="0.00">
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" class="form-control text-right inp-cat-coste" data-row="{{ $idx }}" placeholder="0.00">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bloque 3: Descansos (CAT_DES: Desayuno, Comida x L-V, Sábados, Domingos + Total) -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-time"></i> Descansos (Horas)</span>
                        <small style="color:#78716c; font-weight:normal;">Tiempo descontable por jornada laboral (con total automático por columna)</small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-condensed table-bordered gs-grid-table" id="tabla-cat-des" style="max-width:680px;">
                            <thead>
                                <tr>
                                    <th style="width:150px; text-align:left;">Descanso</th>
                                    <th>Lunes a Viernes</th>
                                    <th>Sábados</th>
                                    <th>Domingos</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-cat-des">
                                @foreach ($catDesFilas as $dIdx => $descanso)
                                    <tr data-row="{{ $dIdx }}">
                                        <td><strong>{{ $descanso }}</strong></td>
                                        <td><input type="number" step="0.01" min="0" class="form-control text-right inp-cat-des" data-row="{{ $dIdx }}" data-col="0" placeholder="0.00"></td>
                                        <td><input type="number" step="0.01" min="0" class="form-control text-right inp-cat-des" data-row="{{ $dIdx }}" data-col="1" placeholder="0.00"></td>
                                        <td><input type="number" step="0.01" min="0" class="form-control text-right inp-cat-des" data-row="{{ $dIdx }}" data-col="2" placeholder="0.00"></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td style="text-align:left;">TOTAL</td>
                                    <td id="tot-cat-des-0">0.00</td>
                                    <td id="tot-cat-des-1">0.00</td>
                                    <td id="tot-cat-des-2">0.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- Campos ocultos para grids JSON y puente de selección de artículo por fila -->
        <input type="hidden" id="CAT_LNA_JSON" name="CAT_LNA_JSON" value="{{ old('CAT_LNA_JSON', '[]') }}">
        <input type="hidden" id="CAT_DES_JSON" name="CAT_DES_JSON" value="{{ old('CAT_DES_JSON', '[]') }}">
        <input type="hidden" id="CAT_AR_TMP_ID" value="">
        <input type="hidden" id="CAT_AR_TMP_DENO" value="">

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="categorias" data-campos="id,CAT_DENO" data-campos-boleanos="" data-campos-select="CAT_SPRI" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="cat_articulo_sel" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CAT_AR_TMP_ID,AR_DENO|CAT_AR_TMP_DENO">
    </form>

</div>

<script>
    var filaArticuloActiva = null;
    var cacheArticulosCat = {};

    function mostrarAlertaCategoria(tipo, mensaje) {
        var $al = $('#alert_categorias');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4500);
    }

    function escapeHtmlCategoria(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function actualizarEstadoCabeceraCategoria() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#CAT_DENO').val() || '').trim();

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-categoria').text('Categoría ' + idVal + ' — ' + (denoVal || 'Sin denominación'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-categorias').attr('href', '/borrar_en_categorias/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-categoria').text('Nueva Categoría Profesional');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-categorias').attr('href', '#');
        }

        $('#form-categorias').attr('action', '/' + sessionStorage.accion + '_en_categorias');
    }

    function confirmarBorradoCategoria() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaCategoria('warning', 'Seleccione primero una categoría profesional existente para poder eliminarla.');
            return false;
        }
        return confirm('¿Desea eliminar la categoría profesional "' + idVal + ' - ' + ($('#CAT_DENO').val() || '') + '"?');
    }

    function resolverArticuloFila(rowIdx, silencioso) {
        var $tr = $('#tbody-cat-lna tr[data-row="' + rowIdx + '"]');
        var raw = ($tr.find('.inp-cat-ar').val() || '').trim();
        if (raw === '') {
            $tr.find('.inp-cat-ar-deno').val('');
            return;
        }
        var cod = raw;
        if (/^\d+$/.test(raw) && raw.length < 6) {
            cod = ('000000' + raw).slice(-6);
            $tr.find('.inp-cat-ar').val(cod);
        }

        if (cacheArticulosCat.hasOwnProperty(cod)) {
            $tr.find('.inp-cat-ar-deno').val(cacheArticulosCat[cod]);
            return;
        }

        $.ajax({
            url: '/obtener_registro/articulos/' + encodeURIComponent(cod),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    var deno = reg.AR_DENO || '';
                    cacheArticulosCat[cod] = deno;
                    $tr.find('.inp-cat-ar-deno').val(deno);
                } else {
                    $tr.find('.inp-cat-ar-deno').val('');
                    if (!silencioso) {
                        mostrarAlertaCategoria('warning', 'No existe ningún artículo con el código "' + escapeHtmlCategoria(cod) + '".');
                    }
                }
            }
        });
    }

    function poblarGridLna(raw) {
        var filas = [];
        if (Array.isArray(raw)) {
            filas = raw;
        } else if (typeof raw === 'string' && raw.trim() !== '') {
            try { filas = JSON.parse(raw); } catch (e) { filas = []; }
        }
        if (!Array.isArray(filas)) filas = [];

        $('#tbody-cat-lna tr').each(function () {
            var idx = parseInt($(this).data('row'), 10);
            var f = filas[idx];
            var cod = '', precio = '', coste = '';

            if (Array.isArray(f)) {
                cod = f[0] || '';
                precio = (f[1] !== undefined && f[1] !== null && f[1] !== '' && parseFloat(f[1]) !== 0) ? f[1] : '';
                coste  = (f[2] !== undefined && f[2] !== null && f[2] !== '' && parseFloat(f[2]) !== 0) ? f[2] : '';
            } else if (f && typeof f === 'object') {
                cod = f.c0 || '';
                precio = (f.c1 !== undefined && f.c1 !== null && f.c1 !== '' && parseFloat(f.c1) !== 0) ? f.c1 : '';
                coste  = (f.c2 !== undefined && f.c2 !== null && f.c2 !== '' && parseFloat(f.c2) !== 0) ? f.c2 : '';
            }

            $(this).find('.inp-cat-ar').val(cod);
            $(this).find('.inp-cat-ar-deno').val('');
            $(this).find('.inp-cat-precio').val(precio);
            $(this).find('.inp-cat-coste').val(coste);

            if (String(cod).trim() !== '') {
                resolverArticuloFila(idx, true);
            }
        });
    }

    function serializarGridLna() {
        var data = [];
        $('#tbody-cat-lna tr').each(function () {
            var cod = ($(this).find('.inp-cat-ar').val() || '').trim();
            var precio = ($(this).find('.inp-cat-precio').val() || '').trim();
            var coste = ($(this).find('.inp-cat-coste').val() || '').trim();
            data.push([cod, precio || '0', coste || '0']);
        });
        $('#CAT_LNA_JSON').val(JSON.stringify(data));
    }

    function recalcularTotalesDescansos() {
        var totals = [0, 0, 0];
        $('#tbody-cat-des tr').each(function () {
            for (var c = 0; c < 3; c++) {
                var val = parseFloat($(this).find('.inp-cat-des[data-col="' + c + '"]').val());
                if (!isNaN(val)) totals[c] += val;
            }
        });
        for (var c = 0; c < 3; c++) {
            $('#tot-cat-des-' + c).text(totals[c].toFixed(2));
        }
    }

    function poblarGridDes(raw) {
        var filas = [];
        if (Array.isArray(raw)) {
            filas = raw;
        } else if (typeof raw === 'string' && raw.trim() !== '') {
            try { filas = JSON.parse(raw); } catch (e) { filas = []; }
        }
        if (!Array.isArray(filas)) filas = [];

        $('#tbody-cat-des tr').each(function () {
            var idx = parseInt($(this).data('row'), 10);
            var f = filas[idx];
            for (var c = 0; c < 3; c++) {
                var cell = '';
                if (Array.isArray(f) && f[c] !== undefined && f[c] !== null && f[c] !== '' && parseFloat(f[c]) !== 0) {
                    cell = f[c];
                } else if (f && typeof f === 'object' && f['c' + c] !== undefined && f['c' + c] !== null && f['c' + c] !== '' && parseFloat(f['c' + c]) !== 0) {
                    cell = f['c' + c];
                }
                $(this).find('.inp-cat-des[data-col="' + c + '"]').val(cell);
            }
        });
        recalcularTotalesDescansos();
    }

    function serializarGridDes() {
        var data = [];
        $('#tbody-cat-des tr').each(function () {
            var row = [];
            for (var c = 0; c < 3; c++) {
                var v = ($(this).find('.inp-cat-des[data-col="' + c + '"]').val() || '').trim();
                row.push(v || '0');
            }
            data.push(row);
        });
        $('#CAT_DES_JSON').val(JSON.stringify(data));
    }

    function prepararEnvioCategoria() {
        serializarGridLna();
        serializarGridDes();
        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    function poblarCamposEspecialesCategoria(reg) {
        if (!reg || typeof reg !== 'object') return;
        var spri = String(reg.CAT_SPRI || 'N').trim().toUpperCase();
        $('#CAT_SPRI').val(spri === 'S' ? 'S' : 'N');
        poblarGridLna(reg.CAT_LNA || []);
        poblarGridDes(reg.CAT_DES || []);
    }

    function seleccionarCategoriaPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/categorias/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'categorias');
                    poblarCamposEspecialesCategoria(reg);
                    actualizarEstadoCabeceraCategoria();
                } else if (!silencioso) {
                    mostrarAlertaCategoria('warning', 'No se encontró ninguna categoría profesional con el código "' + escapeHtmlCategoria(id) + '".');
                }
            },
            error: function () {
                if (!silencioso) {
                    mostrarAlertaCategoria('danger', 'Error al leer los datos de la categoría profesional.');
                }
            }
        });
    }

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

        // Inicializar grids desde old() si hubo redirect tras guardar o error de validación
        poblarGridLna($('#CAT_LNA_JSON').val() || '[]');
        poblarGridDes($('#CAT_DES_JSON').val() || '[]');
        actualizarEstadoCabeceraCategoria();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            seleccionarCategoriaPorId(idInicial, true);
        }

        // Nuevo registro
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #CAT_DENO').val('');
            $('#CAT_SPRI').val('N');
            $('#CAT_LNA_JSON, #CAT_DES_JSON').val('[]');
            poblarGridLna([]);
            poblarGridDes([]);
            actualizarEstadoCabeceraCategoria();
            $('#CAT_DENO').focus();
        });

        // Duplicar registro (B7: a_DUPLICA)
        $('#btn-duplicar-categoria').on('click', function () {
            var denoVal = ($('#CAT_DENO').val() || '').trim();
            if (!denoVal) {
                mostrarAlertaCategoria('warning', 'Cargue primero una categoría profesional para poder duplicarla.');
                return;
            }
            sessionStorage.accion = 'insertar';
            $('#id').val('');
            actualizarEstadoCabeceraCategoria();
            mostrarAlertaCategoria('info', 'Categoría lista para duplicar. Indique el nuevo código (o déjelo automático) y pulse <strong>Guardar</strong>.');
            $('#CAT_DENO').focus();
        });

        // Lectura directa al teclear código en modo alta (a_LEE:s,,s)
        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            if (/^\d+$/.test(cod) && cod.length < 2) {
                cod = ('00' + cod).slice(-2);
                $(this).val(cod);
            }
            seleccionarCategoriaPorId(cod, true);
        });

        // Búsqueda y resolución de artículo en cada fila de CAT_LNA
        $('.btn-buscar-ar-fila').on('click', function () {
            filaArticuloActiva = parseInt($(this).data('row'), 10);
            $('#CAT_AR_TMP_ID, #CAT_AR_TMP_DENO').val('');
        });

        $('.btn-limpiar-ar-fila').on('click', function () {
            var idx = parseInt($(this).data('row'), 10);
            var $tr = $('#tbody-cat-lna tr[data-row="' + idx + '"]');
            $tr.find('.inp-cat-ar, .inp-cat-ar-deno').val('');
        });

        $('.inp-cat-ar').on('blur', function () {
            var idx = parseInt($(this).data('row'), 10);
            resolverArticuloFila(idx, false);
        });

        // Recalcular totales de descansos al editar
        $('.inp-cat-des').on('input change', recalcularTotalesDescansos);

        // Sincronizar cuando functions.js (escribirDatos) carga una categoría o un artículo desde #formulario-busqueda
        $(document).on('registro:cargado', function (e, reg, entidad) {
            if (entidad === 'categorias') {
                poblarCamposEspecialesCategoria(reg);
                actualizarEstadoCabeceraCategoria();
            } else if (entidad === 'cat_articulo_sel' && filaArticuloActiva !== null) {
                var arId = ($('#CAT_AR_TMP_ID').val() || (reg && reg.id) || '').trim();
                var arDeno = ($('#CAT_AR_TMP_DENO').val() || (reg && reg.AR_DENO) || '').trim();
                if (arId) {
                    var $tr = $('#tbody-cat-lna tr[data-row="' + filaArticuloActiva + '"]');
                    $tr.find('.inp-cat-ar').val(arId);
                    $tr.find('.inp-cat-ar-deno').val(arDeno);
                    cacheArticulosCat[arId] = arDeno;
                }
                filaArticuloActiva = null;
            }
        });

        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(function () {
                if (filaArticuloActiva !== null) {
                    var arId = ($('#CAT_AR_TMP_ID').val() || '').trim();
                    var arDeno = ($('#CAT_AR_TMP_DENO').val() || '').trim();
                    if (arId) {
                        var $tr = $('#tbody-cat-lna tr[data-row="' + filaArticuloActiva + '"]');
                        $tr.find('.inp-cat-ar').val(arId);
                        $tr.find('.inp-cat-ar-deno').val(arDeno);
                        cacheArticulosCat[arId] = arDeno;
                    }
                    filaArticuloActiva = null;
                }
                actualizarEstadoCabeceraCategoria();
            }, 250);
        });

        // Actualizar título en vivo al escribir denominación
        $('#CAT_DENO').on('input', function () {
            if (sessionStorage.accion === 'actualizar' && ($('#id').val() || '').trim() !== '') {
                $('#lbl-cabecera-categoria').text('Categoría ' + $('#id').val().trim() + ' — ' + ($(this).val().trim() || 'Sin denominación'));
            }
        });
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
