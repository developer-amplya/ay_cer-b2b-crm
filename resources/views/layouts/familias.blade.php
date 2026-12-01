@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.archivos_menu')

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

    #form-familias .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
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
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-familias .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-familias .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-familias .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-familias .gs-fk-group .gs-fk-code {
        width: 96px !important;
        flex: 0 0 96px;
        text-align: center;
        font-weight: 700;
    }
    #form-familias .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
    #form-familias .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 10px 16px;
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
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }
    .gs-class-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 10px;
    }
    @media (max-width: 767px) {
        .gs-class-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .gs-class-option {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 8px 10px;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        background: #ffffff;
        cursor: pointer;
        font-size: 12.5px;
        font-weight: 600;
        color: #44403c;
        margin: 0;
        transition: all 0.15s ease;
    }
    .gs-class-option:hover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .gs-class-option.is-selected {
        border-color: #ea580c;
        background: #ffedd5;
        color: #9a3412;
        box-shadow: 0 0 0 1px rgba(234, 88, 12, 0.2);
    }
    .gs-class-option input[type="radio"] {
        margin: 0;
        accent-color: #ea580c;
    }
    .gs-sync-flags {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        padding-top: 8px;
        border-top: 1px dashed #fed7aa;
    }
    .gs-sync-flag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #57534e;
        margin: 0;
    }
    .gs-ctas-table {
        width: 100%;
        background: #ffffff;
        border: 1px solid #fed7aa;
        margin-bottom: 0;
    }
    .gs-ctas-table thead th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        font-weight: 700;
        border-bottom: 2px solid #fdba74 !important;
        padding: 7px 10px !important;
    }
    .gs-ctas-table tbody td {
        padding: 6px 10px !important;
        vertical-align: middle !important;
        font-size: 12.5px;
    }
    .gs-ctas-table input.form-control {
        height: 30px !important;
        padding: 3px 8px !important;
        font-size: 12.5px !important;
        font-family: Consolas, monospace;
        font-weight: 600;
    }
    .gs-import-dropzone {
        border: 2px dashed #fdba74;
        border-radius: 8px;
        background: #ffffff;
        padding: 18px;
        text-align: center;
        margin-bottom: 14px;
    }
    .gs-import-preview-table th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        border-bottom: 2px solid #fdba74 !important;
    }
    .gs-import-preview-table td {
        font-size: 12.5px;
        vertical-align: middle !important;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página (DESCRI / P2: Familias y Grupos en familias.json) -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Familias y Grupos</span>
        <span class="header-info-pill" id="lbl-cabecera-familia">
            {{ old('id') ? ('Familia/Grupo ' . old('id') . ' — ' . (old('FM_DENO') ?: 'Sin denominación')) : 'Nueva Familia / Grupo' }}
        </span>
    </h2>

    <!-- Formulario principal de Familias y Grupos (VR_FIJAS: familias, CDFM, TBG) -->
    <form method="POST" class="form-horizontal" id="form-familias" data-entidad="familias" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-familias btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoFamilia();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- B7: Duplicar Registro (a_DUPLICA) -->
            <button type="button" id="btn-duplicar-familia" class="btn btn-custom btn-custom-blue" title="Duplicar Familia / Grupo actual">
                <i class="glyphicon glyphicon-duplicate"></i> Duplicar
            </button>

            <!-- BTS: Buscar / Lista selectiva modal (fm_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Familias y Grupos (fm_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="CdFam, Nombre Grupo/Familia">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="familias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de esta familia / grupo?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="familias">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_3" title="Ayuda de Familias y Grupos">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Errores de validación del servidor y mensajes flash -->
        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_familias" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestañas (TABBOX TBG: PN11 General + P7 Importar grupos y familias) -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active">
                <a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-th-list"></i> 1. General</a>
            </li>
            <li>
                <a href="#tab2" data-toggle="tab"><i class="glyphicon glyphicon-upload"></i> 2. Importar Grupos y Familias</a>
            </li>
        </ul>

        <div class="tab-content clearfix">
            <!-- TAB 1: General (PN11) -->
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Identificación de Grupo / Familia -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-tag"></i> Identificación del Grupo / Familia</span>
                        <small style="color:#78716c; font-weight:normal;">Código jerárquico libre de hasta 6 caracteres (ej. 01, 0101, 010101)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDFM / Código (longitud 6, formato l, a_LEE:s,,s) -->
                        <div class="col-sm-3 gs-field">
                            <label for="id">Código (CdFam):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="6" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Seleccionar Familia / Grupo (fm_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="CdFam, Nombre Grupo/Familia">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- FM_DENO / Nombre Grupo/Familia (longitud 40, formato l, rf) -->
                        <div class="col-sm-9 gs-field">
                            <label for="FM_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Grupo / Familia:</label>
                            <input type="text" id="FM_DENO" name="FM_DENO" maxlength="40" class="form-control" value="{{ old('FM_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: MATERIALES ELÉCTRICOS / MANO DE OBRA">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Bloque 2: Clasificación de Familias (FM_CLASS + FM_MO / FM_MAP sincronizados) -->
                    <div class="col-sm-6">
                        <div class="gs-cuadro-group" style="margin-bottom:0; height:100%;">
                            <div class="gs-cuadro-title">
                                <span><i class="glyphicon glyphicon-folder-open"></i> Clasificación</span>
                                <small style="color:#78716c; font-weight:normal;">Determina el tipo de coste en presupuestos y obras</small>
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

                            <div class="gs-class-grid" id="grupo-fm-class">
                                @foreach ($clasificaciones as $val => $etiqueta)
                                    <label class="gs-class-option {{ $fmClassOld === (string)$val ? 'is-selected' : '' }}">
                                        <input type="radio" name="FM_CLASS" value="{{ $val }}" {{ $fmClassOld === (string)$val ? 'checked' : '' }}>
                                        <span>{{ $etiqueta }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <!-- Indicadores sincronizados automáticamente con FM_CLASS (igual que a_cambio_clasificacion) -->
                            <div class="gs-sync-flags">
                                <label class="gs-sync-flag" title="Si la familia o grupo actual representa unitarios de mano de obra, se marca automáticamente al seleccionar Mano de Obra. Así en los presupuestos se calcula qué % es de materiales y qué % de mano de obra.">
                                    <input type="checkbox" id="chk_FM_MO" disabled {{ $fmClassOld === '1' ? 'checked' : '' }}>
                                    <span>¿Es Mano de Obra?</span>
                                </label>
                                <label class="gs-sync-flag" title="Si la familia o grupo actual representa materiales aportados por la empresa a la obra, se marca automáticamente al seleccionar Material. Permite obtener el listado de material a pedir a proveedores.">
                                    <input type="checkbox" id="chk_FM_MAP" disabled {{ $fmClassOld === '2' ? 'checked' : '' }}>
                                    <span>¿Es Material Aportado?</span>
                                </label>
                            </div>
                            <input type="hidden" id="FM_MO" name="FM_MO" value="{{ $fmClassOld === '1' ? '1' : '0' }}">
                            <input type="hidden" id="FM_MAP" name="FM_MAP" value="{{ $fmClassOld === '2' ? '1' : '0' }}">
                        </div>
                    </div>

                    <!-- Bloque 3: Cuentas Contables (FM_CTAS: 4 filas fijas) -->
                    <div class="col-sm-6">
                        <div class="gs-cuadro-group" style="margin-bottom:0; height:100%;">
                            <div class="gs-cuadro-title">
                                <span><i class="glyphicon glyphicon-book"></i> Cuentas Contables por Operación</span>
                                <small style="color:#78716c; font-weight:normal;">Hasta 10 dígitos por cuenta (enlace contable)</small>
                            </div>

                            <table class="table table-condensed table-bordered gs-ctas-table">
                                <thead>
                                    <tr>
                                        <th style="width:48%;">Concepto</th>
                                        <th>Cta / Contable</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Ventas</strong></td>
                                        <td><input type="text" id="FM_CTAS_0" name="FM_CTAS_0" maxlength="10" class="form-control" value="{{ old('FM_CTAS_0') }}" placeholder="Ej: 70000000"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Devol / Ventas</strong></td>
                                        <td><input type="text" id="FM_CTAS_1" name="FM_CTAS_1" maxlength="10" class="form-control" value="{{ old('FM_CTAS_1') }}" placeholder="Ej: 70800000"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Compras</strong></td>
                                        <td><input type="text" id="FM_CTAS_2" name="FM_CTAS_2" maxlength="10" class="form-control" value="{{ old('FM_CTAS_2') }}" placeholder="Ej: 60000000"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Devol / Compras</strong></td>
                                        <td><input type="text" id="FM_CTAS_3" name="FM_CTAS_3" maxlength="10" class="form-control" value="{{ old('FM_CTAS_3') }}" placeholder="Ej: 60800000"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 2: Importar Grupos y Familias (P7 -> BIMP a_importar_familia_grupo) -->
            <div id="tab2" class="tab-pane gs-panel-body">
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-upload"></i> Importación Masiva de Grupos y Familias</span>
                        <small style="color:#78716c; font-weight:normal;">Fichero de texto delimitado por tabulador (<code>\t</code>) o punto y coma (<code>;</code>)</small>
                    </div>

                    <div class="gs-import-dropzone">
                        <p style="margin-bottom:10px; color:#44403c; font-size:13px;">
                            Formato por línea: <strong>Código (máx. 6)</strong> &nbsp;|&nbsp; <strong>Denominación (máx. 40)</strong> &nbsp;|&nbsp; <em>Clasificación 0–5 (opc.)</em>
                        </p>
                        <input type="file" id="input-fichero-familias" accept=".txt,.tsv,.csv" class="form-control" style="max-width:460px; margin:0 auto 12px auto; height:auto; padding:6px;">
                        <button type="button" id="btn-importar-familias" class="btn btn-custom btn-custom-blue" style="float:none;" disabled>
                            <i class="glyphicon glyphicon-import"></i> Importar Grupos y Familias
                        </button>
                    </div>

                    <div id="resultado-import-familias" class="alert" style="display:none; margin-bottom:12px;"></div>

                    <div id="wrap-preview-familias" style="display:none; max-height:260px; overflow-y:auto; border:1px solid #fed7aa; border-radius:6px; background:#fff;">
                        <table class="table table-condensed table-hover gs-import-preview-table" style="margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th style="width:100px;">Código</th>
                                    <th>Nombre Grupo / Familia</th>
                                    <th style="width:130px;">Clasificación</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-preview-familias"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="familias" data-campos="id,FM_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
    </form>

</div>

<script>
    var FM_CLAS_LABELS = {
        '0': 'Otros',
        '1': 'Mano de Obra',
        '2': 'Material',
        '3': 'Subcontrata',
        '4': 'Alquileres',
        '5': 'Auxiliar'
    };
    var filasImportFamilias = [];

    function mostrarAlertaFamilia(tipo, mensaje) {
        var $al = $('#alert_familias');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4500);
    }

    function escapeHtmlFamilia(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Equivalente a a_cambio_clasificacion en familias_client.py
    function aplicarClasificacionFamilia(val) {
        var clas = String(val !== undefined && val !== null && val !== '' ? val : '0');
        if (!FM_CLAS_LABELS.hasOwnProperty(clas)) clas = '0';

        $('input[name="FM_CLASS"][value="' + clas + '"]').prop('checked', true);
        $('#grupo-fm-class .gs-class-option').removeClass('is-selected');
        $('input[name="FM_CLASS"]:checked').closest('.gs-class-option').addClass('is-selected');

        var esMo = (clas === '1');
        var esMap = (clas === '2');
        $('#chk_FM_MO').prop('checked', esMo);
        $('#chk_FM_MAP').prop('checked', esMap);
        $('#FM_MO').val(esMo ? '1' : '0');
        $('#FM_MAP').val(esMap ? '1' : '0');
    }

    function poblarCamposEspecialesFamilia(reg) {
        if (!reg || typeof reg !== 'object') return;

        // Clasificación con respaldo de FM_MO / FM_MAP si es un registro antiguo (a_cambiar_clasificacion)
        var clas = parseInt(reg.FM_CLASS, 10);
        if (isNaN(clas)) clas = 0;
        var mo = parseInt(reg.FM_MO, 10) || 0;
        var map = parseInt(reg.FM_MAP, 10) || 0;
        if (clas === 0) {
            if (mo === 1) clas = 1;
            else if (map === 1) clas = 2;
        }
        aplicarClasificacionFamilia(String(clas));

        // Cuentas contables FM_CTAS (4 filas: Ventas, Devol/Ventas, Compras, Devol/Compras)
        var ctas = reg.FM_CTAS || [];
        if (typeof ctas === 'string' && ctas.trim() !== '') {
            try { ctas = JSON.parse(ctas); } catch (e) { ctas = []; }
        }
        if (!Array.isArray(ctas)) ctas = [];
        for (var i = 0; i < 4; i++) {
            var item = ctas[i];
            var val = '';
            if (Array.isArray(item)) {
                val = item[0] || '';
            } else if (item && typeof item === 'object') {
                val = item.c0 || '';
            } else if (item !== undefined && item !== null) {
                val = String(item);
            }
            $('#FM_CTAS_' + i).val(val);
        }
    }

    function actualizarEstadoCabeceraFamilia() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#FM_DENO').val() || '').trim();

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-familia').text('Familia/Grupo ' + idVal + ' — ' + (denoVal || 'Sin denominación'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-familias').attr('href', '/borrar_en_familias/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-familia').text('Nueva Familia / Grupo');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-familias').attr('href', '#');
        }

        $('#form-familias').attr('action', '/' + sessionStorage.accion + '_en_familias');
    }

    function confirmarBorradoFamilia() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaFamilia('warning', 'Seleccione primero una familia o grupo existente para poder eliminarlo.');
            return false;
        }
        return confirm('¿Desea eliminar la familia / grupo "' + idVal + ' - ' + ($('#FM_DENO').val() || '') + '"?');
    }

    function seleccionarFamiliaPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/familias/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'familias');
                    poblarCamposEspecialesFamilia(reg);
                    actualizarEstadoCabeceraFamilia();
                } else if (!silencioso) {
                    mostrarAlertaFamilia('warning', 'No se encontró ninguna familia/grupo con el código "' + escapeHtmlFamilia(id) + '".');
                }
            },
            error: function () {
                if (!silencioso) {
                    mostrarAlertaFamilia('danger', 'Error al leer los datos de la familia / grupo.');
                }
            }
        });
    }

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

        if (sessionStorage.formulario_obj && sessionStorage.origen === 'familias') {
            var datos = JSON.parse(sessionStorage.formulario_obj);
            var entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            if (datos && datos.id) {
                sessionStorage.accion = 'actualizar';
            }
            escribirDatos(datos, entidad);
            poblarCamposEspecialesFamilia(datos);
        }

        aplicarClasificacionFamilia($('input[name="FM_CLASS"]:checked').val() || '0');
        actualizarEstadoCabeceraFamilia();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            seleccionarFamiliaPorId(idInicial, true);
        }

        // Cambio de clasificación
        $('input[name="FM_CLASS"]').on('change', function () {
            aplicarClasificacionFamilia($(this).val());
        });

        // Nuevo registro
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #FM_DENO, #FM_CTAS_0, #FM_CTAS_1, #FM_CTAS_2, #FM_CTAS_3').val('');
            aplicarClasificacionFamilia('0');
            actualizarEstadoCabeceraFamilia();
            $('#id').focus();
        });

        // Duplicar registro (B7: a_DUPLICA)
        $('#btn-duplicar-familia').on('click', function () {
            var denoVal = ($('#FM_DENO').val() || '').trim();
            if (!denoVal) {
                mostrarAlertaFamilia('warning', 'Cargue primero una familia o grupo para poder duplicarlo.');
                return;
            }
            sessionStorage.accion = 'insertar';
            $('#id').val('');
            actualizarEstadoCabeceraFamilia();
            mostrarAlertaFamilia('info', 'Registro listo para duplicar. Indique el nuevo código (o déjelo en blanco) y pulse <strong>Guardar</strong>.');
            $('#id').focus();
        });

        // Lectura directa al teclear código en modo alta (a_LEE:s,,s)
        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            seleccionarFamiliaPorId(cod, true);
        });

        // Sincronizar cuando functions.js (escribirDatos) carga una familia desde #formulario-busqueda
        $(document).on('registro:cargado', function (e, reg, entidad) {
            if (entidad === 'familias') {
                poblarCamposEspecialesFamilia(reg);
                actualizarEstadoCabeceraFamilia();
            }
        });

        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(function () {
                actualizarEstadoCabeceraFamilia();
            }, 250);
        });

        // Actualizar título en vivo al escribir denominación
        $('#FM_DENO').on('input', function () {
            if (sessionStorage.accion === 'actualizar' && ($('#id').val() || '').trim() !== '') {
                $('#lbl-cabecera-familia').text('Familia/Grupo ' + $('#id').val().trim() + ' — ' + ($(this).val().trim() || 'Sin denominación'));
            }
        });

        // Previsualización de fichero de importación (Tab 2)
        $('#input-fichero-familias').on('change', function () {
            filasImportFamilias = [];
            $('#tbody-preview-familias').empty();
            $('#wrap-preview-familias').hide();
            $('#resultado-import-familias').hide();
            $('#btn-importar-familias').prop('disabled', true);

            var file = this.files && this.files[0];
            if (!file) return;

            var reader = new FileReader();
            reader.onload = function (ev) {
                var texto = String(ev.target.result || '').replace(/^\uFEFF/, '');
                var lineas = texto.split(/\r?\n/);
                var html = '';

                for (var i = 0; i < lineas.length; i++) {
                    var linea = lineas[i].trim();
                    if (!linea) continue;
                    var sep = linea.indexOf('\t') !== -1 ? '\t' : ';';
                    var cols = linea.split(sep);
                    var cod = (cols[0] || '').trim();
                    var deno = (cols[1] || '').trim();
                    var clas = (cols[2] || '0').trim();
                    if (!FM_CLAS_LABELS.hasOwnProperty(clas)) clas = '0';

                    var codLower = cod.toLowerCase();
                    if (!cod || codLower === 'cod' || codLower === 'codigo' || codLower === 'código' || codLower === 'id') {
                        continue;
                    }
                    if (!deno) continue;

                    filasImportFamilias.push({ cod: cod, deno: deno, clas: clas });
                    html += '<tr>' +
                        '<td><strong>' + escapeHtmlFamilia(cod) + '</strong></td>' +
                        '<td>' + escapeHtmlFamilia(deno) + '</td>' +
                        '<td>' + escapeHtmlFamilia(FM_CLAS_LABELS[clas]) + '</td>' +
                        '</tr>';
                }

                if (filasImportFamilias.length > 0) {
                    $('#tbody-preview-familias').html(html);
                    $('#wrap-preview-familias').show();
                    $('#btn-importar-familias').prop('disabled', false);
                } else {
                    $('#resultado-import-familias')
                        .removeClass('alert-success alert-danger')
                        .addClass('alert-warning')
                        .text('No se encontraron líneas válidas de grupos/familias en el fichero.')
                        .show();
                }
            };
            reader.readAsText(file);
        });

        // Ejecutar importación (a_importar_familia_grupo)
        $('#btn-importar-familias').on('click', function () {
            if (!filasImportFamilias.length) return;
            if (!confirm('¿Desea realizar la importación de ' + filasImportFamilias.length + ' grupos y familias?')) return;

            var $btn = $(this);
            var $resBox = $('#resultado-import-familias');
            $btn.prop('disabled', true);

            $.ajax({
                url: '/familias/importar',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                dataType: 'json',
                data: {
                    filas_json: JSON.stringify(filasImportFamilias)
                },
                success: function (resp) {
                    if (resp && resp.ok) {
                        var msg = 'Importación realizada: <strong>' + resp.total + '</strong> grupos y familias procesados (' +
                            resp.insertados + ' nuevos, ' + resp.actualizados + ' actualizados).';
                        if (resp.errores && resp.errores.length) {
                            msg += '<br><small>Incidencias: ' + escapeHtmlFamilia(resp.errores.join(' | ')) + '</small>';
                        }
                        $resBox.removeClass('alert-danger alert-warning').addClass('alert-success').html(msg).show();
                    } else {
                        $resBox.removeClass('alert-success alert-warning').addClass('alert-danger').text((resp && resp.error) || 'No se pudo completar la importación.').show();
                    }
                },
                error: function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Error durante la importación de grupos y familias.';
                    $resBox.removeClass('alert-success alert-warning').addClass('alert-danger').text(msg).show();
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
