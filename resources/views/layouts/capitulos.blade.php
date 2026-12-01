@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@if (($menu_origen ?? 'archivos') === 'proyectos')
    @include('layouts.proyectos_menu')
@else
    @include('layouts.archivos_menu')
@endif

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

    #form-capitulos .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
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
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-capitulos .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-capitulos .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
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
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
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

    <!-- Encabezado de página (DESCRI: Ficha Capítulos en capitulos.json) -->
    <h2 class="page-title">
        <span>{{ ($menu_origen ?? 'archivos') === 'proyectos' ? 'Proyectos' : 'Archivos' }} <span class="glyphicon glyphicon-menu-right"></span> Capítulos</span>
        <span class="header-info-pill" id="lbl-cabecera-capitulo">
            {{ old('id') ? ('Capítulo ' . old('id') . ' — ' . (old('CA_DENO') ?: 'Sin denominación')) : 'Nuevo Capítulo / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Capítulos (VR_FIJAS: capitulos, CDCA, TBG) -->
    <form method="POST" class="form-horizontal" id="form-capitulos" data-entidad="capitulos" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-capitulos btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoCapitulo();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- BTS: Buscar / Lista selectiva modal (ca_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Capítulos (ca_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="capitulos" data-campos-mostrar="id,CA_DENO,CA_GTS,CA_NMGT,CA_GMG,CA_NMGM" data-campos-cabecera="Código, Denominación Capítulo, G.T., Nombre Grupo Tesorería, G.M., Nombre Grupo Margen">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="capitulos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de este capítulo?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="capitulos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda" title="Ayuda de Capítulos">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Errores de validación del servidor y mensajes flash -->
        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_capitulos" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestañas (TABBOX TBG: PN11 General + P7 Importar Capítulos en capitulos.json) -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active">
                <a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-list-alt"></i> 1. General</a>
            </li>
            <li>
                <a href="#tab2" data-toggle="tab"><i class="glyphicon glyphicon-upload"></i> 2. Importar Capítulos</a>
            </li>
        </ul>

        <div class="tab-content clearfix">
            <!-- TAB 1: General (PN11) -->
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Identificación del Capítulo -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-tag"></i> Identificación del Capítulo</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 2 caracteres (automática si se deja en blanco en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDCA / Código (longitud 2, formato %, a_LEE:s,,s) -->
                        <div class="col-sm-3 gs-field">
                            <label for="id">Código:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="2" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Seleccionar Capítulo (ca_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="capitulos" data-campos-mostrar="id,CA_DENO,CA_GTS,CA_NMGT,CA_GMG,CA_NMGM" data-campos-cabecera="Código, Denominación Capítulo, G.T., Nombre Grupo Tesorería, G.M., Nombre Grupo Margen">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- CA_DENO / Denominación Capítulo (longitud 40, formato l, rf) -->
                        <div class="col-sm-9 gs-field">
                            <label for="CA_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Denominación Capítulo:</label>
                            <input type="text" id="CA_DENO" name="CA_DENO" maxlength="40" class="form-control" value="{{ old('CA_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: ALBAÑILERÍA Y ESTRUCTURAS">
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Informe Tesorería (CU1 -> CA_GTS + CA_NMGT -> grupos-cap) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-euro"></i> Informe Tesorería</span>
                        <small style="color:#78716c; font-weight:normal;">Agrupación en informes de tesorería (tabla grupos-cap)</small>
                    </div>

                    <div class="row gs-row">
                        <div id="ajena_gts" class="col-sm-12 gs-field">
                            <label for="CA_NMGT">Grupo Tesorería (G.T.):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CA_GTS" name="CA_GTS" maxlength="3" class="form-control gs-fk-code" value="{{ old('CA_GTS') }}" placeholder="000" title="Código Grupo Tesorería (3 caracteres)">
                                <input type="text" aria-labelledby="ajena_gts" name="CA_NMGT" id="CA_NMGT" class="form-control gs-fk-deno" value="{{ old('CA_NMGT') }}" readonly="readonly" placeholder="Sin grupo de tesorería asignado...">
                                <button type="button" aria-labelledby="CA_GTS" class="in-form-btn buscar-clave-ajena" title="Buscar Grupo de Capítulos (gc_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="grupos-cap" data-entidad-e="grupos_cap_gts" data-campos-mostrar="id,GC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Denominación Grupo">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-nuevo-grupo-cap" title="Crear nuevo Grupo de Capítulos" data-destino="gts">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="CA_GTS" class="in-form-btn btn-borrar-campo" title="Quitar Grupo Tesorería asignado" data-entidad="grupos_cap_gts">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloque 3: Informe Margen (CU1 -> CA_GMG + CA_NMGM -> grupos-cap) -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-stats"></i> Informe Margen</span>
                        <small style="color:#78716c; font-weight:normal;">Agrupación en informes de márgenes (tabla grupos-cap)</small>
                    </div>

                    <div class="row gs-row">
                        <div id="ajena_gmg" class="col-sm-12 gs-field">
                            <label for="CA_NMGM">Grupo Margen (G.M.):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CA_GMG" name="CA_GMG" maxlength="3" class="form-control gs-fk-code" value="{{ old('CA_GMG') }}" placeholder="000" title="Código Grupo Margen (3 caracteres)">
                                <input type="text" aria-labelledby="ajena_gmg" name="CA_NMGM" id="CA_NMGM" class="form-control gs-fk-deno" value="{{ old('CA_NMGM') }}" readonly="readonly" placeholder="Sin grupo de margen asignado...">
                                <button type="button" aria-labelledby="CA_GMG" class="in-form-btn buscar-clave-ajena" title="Buscar Grupo de Capítulos (gc_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="grupos-cap" data-entidad-e="grupos_cap_gmg" data-campos-mostrar="id,GC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Denominación Grupo">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-nuevo-grupo-cap" title="Crear nuevo Grupo de Capítulos" data-destino="gmg">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="CA_GMG" class="in-form-btn btn-borrar-campo" title="Quitar Grupo Margen asignado" data-entidad="grupos_cap_gmg">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 2: Importar Capítulos (P7 -> BIMP a_importar_capitulos) -->
            <div id="tab2" class="tab-pane gs-panel-body">
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-upload"></i> Importación Masiva de Capítulos</span>
                        <small style="color:#78716c; font-weight:normal;">Fichero de texto delimitado por tabulador (<code>\t</code>) o punto y coma (<code>;</code>)</small>
                    </div>

                    <div class="gs-import-dropzone">
                        <p style="margin-bottom:10px; color:#44403c; font-size:13px;">
                            Formato por línea: <strong>Código (2 car.)</strong> &nbsp;|&nbsp; <strong>Denominación (máx. 40)</strong> &nbsp;|&nbsp; <em>Grupo Tesorería (opc.)</em> &nbsp;|&nbsp; <em>Grupo Margen (opc.)</em>
                        </p>
                        <input type="file" id="input-fichero-capitulos" accept=".txt,.tsv,.csv" class="form-control" style="max-width:460px; margin:0 auto 12px auto; height:auto; padding:6px;">
                        <button type="button" id="btn-importar-capitulos" class="btn btn-custom btn-custom-blue" style="float:none;" disabled>
                            <i class="glyphicon glyphicon-import"></i> Importar Capítulos
                        </button>
                    </div>

                    <div id="resultado-import-capitulos" class="alert" style="display:none; margin-bottom:12px;"></div>

                    <div id="wrap-preview-capitulos" style="display:none; max-height:260px; overflow-y:auto; border:1px solid #fed7aa; border-radius:6px; background:#fff;">
                        <table class="table table-condensed table-hover gs-import-preview-table" style="margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th style="width:80px;">Código</th>
                                    <th>Denominación Capítulo</th>
                                    <th style="width:90px;">G.T.</th>
                                    <th style="width:90px;">G.M.</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-preview-capitulos"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) y scripts.js (btn-borrar-campo) -->
        <input type="hidden" data-entidad="capitulos" data-campos="id,CA_DENO,CA_GTS,CA_NMGT,CA_GMG,CA_NMGM" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="grupos_cap_gts" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CA_GTS,GC_DENO|CA_NMGT">
        <input type="hidden" data-entidad="grupos_cap_gmg" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CA_GMG,GC_DENO|CA_NMGM">
    </form>

</div>

<!-- Modal Alta Rápida de Grupo de Capítulos (tabla grupos-cap) -->
<div id="modal-grupo-cap" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document" style="max-width:480px;">
        <div class="modal-content" style="border-top:3px solid #ea580c; border-radius:8px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1c1917 0%,#292524 60%,#431407 100%); color:#fff; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.85;">&times;</button>
                <h4 class="modal-title" style="color:#fff; font-weight:700; font-size:15px;">
                    <i class="glyphicon glyphicon-folder-open" style="color:#fb923c;"></i> Nuevo Grupo de Capítulos
                </h4>
            </div>
            <div class="modal-body" style="background:#fffbf5;">
                <div id="alert-modal-grupo-cap" class="alert" style="display:none; margin-bottom:10px;"></div>
                <input type="hidden" id="modal_gc_destino" value="gts">
                <div class="form-group" style="margin-bottom:12px;">
                    <label for="modal_gc_id" style="font-size:12px; font-weight:600; color:#44403c;">Código (3 caracteres, opcional / auto):</label>
                    <input type="text" id="modal_gc_id" maxlength="3" class="form-control" placeholder="Auto" style="width:110px; text-align:center; font-weight:700;">
                </div>
                <div class="form-group" style="margin-bottom:4px;">
                    <label for="modal_gc_deno" style="font-size:12px; font-weight:600; color:#44403c;"><span style="color:#ef4444;">*</span> Denominación Grupo:</label>
                    <input type="text" id="modal_gc_deno" maxlength="40" class="form-control" placeholder="Ej: COSTES DIRECTOS OBRA">
                </div>
            </div>
            <div class="modal-footer" style="background:#faf8f6; border-top:1px solid #fed7aa;">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn-guardar-grupo-cap" class="btn btn-custom btn-custom-blue" style="float:none;">
                    <i class="glyphicon glyphicon-save"></i> Guardar Grupo
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    var filasImportCapitulos = [];

    function mostrarAlertaCapitulo(tipo, mensaje) {
        var $al = $('#alert_capitulos');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4500);
    }

    function escapeHtmlCapitulo(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function actualizarEstadoCabeceraCapitulo() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#CA_DENO').val() || '').trim();

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-capitulo').text('Capítulo ' + idVal + ' — ' + (denoVal || 'Sin denominación'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-capitulos').attr('href', '/borrar_en_capitulos/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-capitulo').text('Nuevo Capítulo / Sin selección');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-capitulos').attr('href', '#');
        }

        $('#form-capitulos').attr('action', '/' + sessionStorage.accion + '_en_capitulos');
    }

    function confirmarBorradoCapitulo() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaCapitulo('warning', 'Seleccione primero un capítulo existente para poder eliminarlo.');
            return false;
        }
        return confirm('¿Desea eliminar el capítulo "' + idVal + ' - ' + ($('#CA_DENO').val() || '') + '"?');
    }

    function consultarGrupoCapAjax(cod, onSuccess, onNotFound) {
        $.ajax({
            url: '/obtener_registro/grupos-cap/' + encodeURIComponent(cod),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    onSuccess(reg);
                } else {
                    onNotFound();
                }
            },
            error: function () {
                onNotFound();
            }
        });
    }

    // Resolución directa de clave ajena grupos-cap (a_LEE_R:grupos-cap,|c_CAMPOS:GTS_DENO / GMG_DENO)
    function resolverGrupoCapPorCodigo(inputCodeSelector, inputDenoSelector, silencioso) {
        var raw = ($(inputCodeSelector).val() || '').trim();
        if (raw === '') {
            $(inputDenoSelector).val('');
            return;
        }
        var padded = raw;
        if (/^\d+$/.test(raw) && raw.length < 3) {
            padded = ('000' + raw).slice(-3);
        }

        consultarGrupoCapAjax(padded, function (reg) {
            $(inputCodeSelector).val(reg.id);
            $(inputDenoSelector).val(reg.GC_DENO || '');
        }, function () {
            if (padded !== raw) {
                consultarGrupoCapAjax(raw, function (reg) {
                    $(inputCodeSelector).val(reg.id);
                    $(inputDenoSelector).val(reg.GC_DENO || '');
                }, function () {
                    $(inputDenoSelector).val('');
                    if (!silencioso) {
                        mostrarAlertaCapitulo('warning', 'No existe ningún grupo de capítulos con el código "' + escapeHtmlCapitulo(raw) + '".');
                    }
                });
            } else {
                $(inputDenoSelector).val('');
                if (!silencioso) {
                    mostrarAlertaCapitulo('warning', 'No existe ningún grupo de capítulos con el código "' + escapeHtmlCapitulo(raw) + '".');
                }
            }
        });
    }

    function seleccionarCapituloPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/capitulos/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'capitulos');
                    sincronizarGruposCapitulo(reg);
                    actualizarEstadoCabeceraCapitulo();
                } else if (!silencioso) {
                    mostrarAlertaCapitulo('warning', 'No se encontró el capítulo con código "' + escapeHtmlCapitulo(id) + '".');
                }
            },
            error: function () {
                if (!silencioso) {
                    mostrarAlertaCapitulo('danger', 'Error al leer los datos del capítulo.');
                }
            }
        });
    }

    function sincronizarGruposCapitulo(reg) {
        var gts = ($('#CA_GTS').val() || '').trim();
        var gmg = ($('#CA_GMG').val() || '').trim();

        if (!gts) {
            $('#CA_NMGT').val('');
        } else if (!($('#CA_NMGT').val() || '').trim()) {
            resolverGrupoCapPorCodigo('#CA_GTS', '#CA_NMGT', true);
        }

        if (!gmg) {
            $('#CA_NMGM').val('');
        } else if (!($('#CA_NMGM').val() || '').trim()) {
            resolverGrupoCapPorCodigo('#CA_GMG', '#CA_NMGM', true);
        }
    }

    $(document).ready(function () {
        var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
        var ruta_actual = window.location.href;
        var ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        // Entidad activa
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

        if (sessionStorage.formulario_obj && sessionStorage.origen === 'capitulos') {
            var datos = JSON.parse(sessionStorage.formulario_obj);
            var entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            if (datos && datos.id) {
                sessionStorage.accion = 'actualizar';
            }
            escribirDatos(datos, entidad);
        }

        actualizarEstadoCabeceraCapitulo();
        sincronizarGruposCapitulo();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            seleccionarCapituloPorId(idInicial, true);
        }

        // Al pulsar Nuevo: reset limpio del formulario
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #CA_DENO, #CA_GTS, #CA_NMGT, #CA_GMG, #CA_NMGM').val('');
            actualizarEstadoCabeceraCapitulo();
            $('#CA_DENO').focus();
        });

        // Al teclear un código en CDCA (id) en modo alta y salir: intenta leer si ya existe (a_LEE:s,,s)
        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            if (/^\d+$/.test(cod) && cod.length < 2) {
                cod = ('00' + cod).slice(-2);
                $(this).val(cod);
            }
            seleccionarCapituloPorId(cod, true);
        });

        // Validación y carga automática al escribir código en CA_GTS / CA_GMG
        $('#CA_GTS').on('blur', function () {
            resolverGrupoCapPorCodigo('#CA_GTS', '#CA_NMGT', false);
        });
        $('#CA_GMG').on('blur', function () {
            resolverGrupoCapPorCodigo('#CA_GMG', '#CA_NMGM', false);
        });

        // Sincronizar cuando functions.js (escribirDatos) carga un capítulo desde #formulario-busqueda
        $(document).on('registro:cargado', function (e, reg, entidad) {
            if (entidad === 'capitulos') {
                sincronizarGruposCapitulo(reg);
                actualizarEstadoCabeceraCapitulo();
            }
        });

        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(function () {
                actualizarEstadoCabeceraCapitulo();
                sincronizarGruposCapitulo();
            }, 250);
        });

        // Actualizar título en vivo al escribir denominación
        $('#CA_DENO').on('input', function () {
            if (sessionStorage.accion === 'actualizar' && ($('#id').val() || '').trim() !== '') {
                $('#lbl-cabecera-capitulo').text('Capítulo ' + $('#id').val().trim() + ' — ' + ($(this).val().trim() || 'Sin denominación'));
            }
        });

        // Abrir modal de alta rápida de Grupo de Capítulos
        $('.btn-nuevo-grupo-cap').on('click', function () {
            var destino = $(this).data('destino') || 'gts';
            $('#modal_gc_destino').val(destino);
            $('#modal_gc_id').val('');
            $('#modal_gc_deno').val('');
            $('#alert-modal-grupo-cap').hide();
            $('#modal-grupo-cap').modal('show');
            setTimeout(function () { $('#modal_gc_deno').focus(); }, 250);
        });

        $('#btn-guardar-grupo-cap').on('click', function () {
            var $btn = $(this);
            var gcId = ($('#modal_gc_id').val() || '').trim();
            var gcDeno = ($('#modal_gc_deno').val() || '').trim();
            var destino = $('#modal_gc_destino').val() || 'gts';
            var $alModal = $('#alert-modal-grupo-cap');

            if (!gcDeno) {
                $alModal.removeClass('alert-success').addClass('alert-danger').text('Introduzca la denominación del grupo.').show();
                return;
            }

            $btn.prop('disabled', true);
            $.ajax({
                url: '/capitulos/guardar_grupo_cap',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                dataType: 'json',
                data: {
                    GC_ID: gcId,
                    GC_DENO: gcDeno
                },
                success: function (resp) {
                    if (resp && resp.ok && resp.registro) {
                        if (destino === 'gmg') {
                            $('#CA_GMG').val(resp.registro.id);
                            $('#CA_NMGM').val(resp.registro.GC_DENO);
                        } else {
                            $('#CA_GTS').val(resp.registro.id);
                            $('#CA_NMGT').val(resp.registro.GC_DENO);
                        }
                        $('#modal-grupo-cap').modal('hide');
                        mostrarAlertaCapitulo('success', 'Grupo de capítulos "' + escapeHtmlCapitulo(resp.registro.id) + ' - ' + escapeHtmlCapitulo(resp.registro.GC_DENO) + '" guardado y asignado.');
                    } else {
                        $alModal.removeClass('alert-success').addClass('alert-danger').text((resp && resp.error) || 'No se pudo guardar el grupo.').show();
                    }
                },
                error: function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Error al guardar el grupo de capítulos.';
                    $alModal.removeClass('alert-success').addClass('alert-danger').text(msg).show();
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });

        // Previsualización de fichero de importación de capítulos (Tab 2)
        $('#input-fichero-capitulos').on('change', function () {
            filasImportCapitulos = [];
            $('#tbody-preview-capitulos').empty();
            $('#wrap-preview-capitulos').hide();
            $('#resultado-import-capitulos').hide();
            $('#btn-importar-capitulos').prop('disabled', true);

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
                    var gts = (cols[2] || '').trim();
                    var gmg = (cols[3] || '').trim();

                    var codLower = cod.toLowerCase();
                    if (!cod || codLower === 'cod' || codLower === 'codigo' || codLower === 'código' || codLower === 'id') {
                        continue;
                    }
                    if (!deno) continue;

                    filasImportCapitulos.push({ cod: cod, deno: deno, gts: gts, gmg: gmg });
                    html += '<tr>' +
                        '<td><strong>' + escapeHtmlCapitulo(cod) + '</strong></td>' +
                        '<td>' + escapeHtmlCapitulo(deno) + '</td>' +
                        '<td>' + escapeHtmlCapitulo(gts) + '</td>' +
                        '<td>' + escapeHtmlCapitulo(gmg) + '</td>' +
                        '</tr>';
                }

                if (filasImportCapitulos.length > 0) {
                    $('#tbody-preview-capitulos').html(html);
                    $('#wrap-preview-capitulos').show();
                    $('#btn-importar-capitulos').prop('disabled', false);
                } else {
                    $('#resultado-import-capitulos')
                        .removeClass('alert-success alert-danger')
                        .addClass('alert-warning')
                        .text('No se encontraron líneas válidas de capítulos en el fichero.')
                        .show();
                }
            };
            reader.readAsText(file);
        });

        // Ejecutar importación de capítulos (equivalente a a_importar_capitulos)
        $('#btn-importar-capitulos').on('click', function () {
            if (!filasImportCapitulos.length) return;
            if (!confirm('¿Desea realizar la importación de ' + filasImportCapitulos.length + ' capítulos?')) return;

            var $btn = $(this);
            var $resBox = $('#resultado-import-capitulos');
            $btn.prop('disabled', true);

            $.ajax({
                url: '/capitulos/importar',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                dataType: 'json',
                data: {
                    filas_json: JSON.stringify(filasImportCapitulos)
                },
                success: function (resp) {
                    if (resp && resp.ok) {
                        var msg = 'Importación realizada: <strong>' + resp.total + '</strong> capítulos procesados (' +
                            resp.insertados + ' nuevos, ' + resp.actualizados + ' actualizados).';
                        if (resp.errores && resp.errores.length) {
                            msg += '<br><small>Incidencias: ' + escapeHtmlCapitulo(resp.errores.join(' | ')) + '</small>';
                        }
                        $resBox.removeClass('alert-danger alert-warning').addClass('alert-success').html(msg).show();
                    } else {
                        $resBox.removeClass('alert-success alert-warning').addClass('alert-danger').text((resp && resp.error) || 'No se pudo completar la importación.').show();
                    }
                },
                error: function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Error durante la importación de capítulos.';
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
