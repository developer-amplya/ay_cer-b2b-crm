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
    .header-badge-cartera {
        font-size: 11.5px;
        padding: 3px 8px;
        border-radius: 4px;
        font-weight: 700;
    }
    .badge-cart-s { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-cart-n { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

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

    #form-fpago .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
    }
    #form-fpago .gs-row {
        margin-bottom: 12px;
    }
    #form-fpago .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-fpago .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-fpago .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-fpago .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-fpago .gs-fk-group .gs-fk-code {
        width: 66px !important;
        flex: 0 0 66px;
        text-align: center;
        font-weight: 700;
    }
    #form-fpago .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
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
        flex-wrap: wrap;
        gap: 6px;
    }

    .gs-table-grid {
        margin-bottom: 4px;
        background: #ffffff;
    }
    .gs-table-grid thead th {
        background: #f8fafc;
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        border-bottom: 2px solid #cbd5e1 !important;
        vertical-align: middle !important;
    }
    .gs-table-grid td {
        padding: 4px 6px !important;
        vertical-align: middle !important;
    }
    .form-control-grid {
        width: 100%;
        height: 28px;
        padding: 2px 8px;
        font-size: 12.5px;
        border: 1px solid #cbd5e1;
        border-radius: 3px;
        background: #ffffff;
    }
    .form-control-grid:focus {
        border-color: #ea580c;
        outline: none;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.14);
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página (DESCRI en fpago.json) -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Formas de Pago y Cobro</span>
        <span class="header-info-pill" id="lbl-cabecera-fpago">
            {{ old('id') ? ('F. Pago ' . old('id') . ' — ' . (old('FP_DENO') ?: 'Sin descripción')) : 'Nueva Forma de Pago' }}
        </span>
        <span class="header-badge-cartera {{ old('FP_CART', 'S') === 'N' ? 'badge-cart-n' : 'badge-cart-s' }}" id="badge-cartera-fpago">
            {{ old('FP_CART', 'S') === 'N' ? 'No pasa a Cartera' : 'Pasa a Cartera' }}
        </span>
    </h2>

    <!-- Formulario principal de Formas de Pago (VR_FIJAS: fpago, CDFP, TBG) -->
    <form method="POST" class="form-horizontal" id="form-fpago" data-entidad="fpago" onsubmit="return prepararEnvioFpago();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-fpago btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoFpago();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- BTS: Buscar (fp_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Formas de Pago (fp_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO,FP_NVT,FP_CART,FP_TIPO,FP_CDPG" data-campos-cabecera="CD, Nombre Forma Pago, Vtos, Car?, Tipo, Cadencia">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fpago">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="fpago">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_1" title="Ayuda de Formas de Pago">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_fpago" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestaña 1: General (TABBOX TBG -> PANEL PN11 en fpago.json) -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-credit-card"></i> 1. General</a></li>
        </ul>

        <div class="tab-content clearfix">
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Definición de la Forma de Pago y Cobro -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-tag"></i> Definición de la Forma de Pago / Cobro</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 2 caracteres (automática si se deja vacía en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDFP / id (longitud 2, formato %, a_LEE:s,,s) -->
                        <div class="col-sm-2 gs-field">
                            <label for="id">Código (CD):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="2" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Buscar Forma de Pago (fp_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO,FP_NVT,FP_CART,FP_TIPO,FP_CDPG" data-campos-cabecera="CD, Nombre Forma Pago, Vtos, Car?, Tipo, Cadencia">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- FP_DENO (longitud 35-40, formato l, rf) -->
                        <div class="col-sm-6 gs-field">
                            <label for="FP_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Descripción F. Pago / Cobro:</label>
                            <input type="text" id="FP_DENO" name="FP_DENO" maxlength="40" class="form-control" value="{{ old('FP_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: GIRO 30-60 DÍAS / TRANSFERENCIA 30 DÍAS">
                        </div>

                        <!-- FP_TIPO (a_SELE: C+J+T+E+L+P+R+X+O) -->
                        <div class="col-sm-4 gs-field">
                            <label for="FP_TIPO"><span class="asterisco" style="color:#ef4444;">*</span> Tipo de Documento / Pago:</label>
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
                        <!-- FP_CART (S -> pasa a cartera al facturar, N -> no pasa) -->
                        <div class="col-sm-4 gs-field">
                            <label for="FP_CART"><span class="asterisco" style="color:#ef4444;">*</span> ¿A Cartera al Facturar?:</label>
                            <select id="FP_CART" name="FP_CART" class="form-control" required="required" onchange="actualizarCabeceraFpago()" title="S -> pasa a cartera al facturar | N -> no pasa">
                                <option value="S" {{ old('FP_CART', 'S') === 'S' ? 'selected' : '' }}>S - Sí (pasa a cartera al facturar)</option>
                                <option value="N" {{ old('FP_CART') === 'N' ? 'selected' : '' }}>N - No (no pasa a cartera)</option>
                            </select>
                        </div>

                        <!-- FP_NVT (Nº Vtos, entero 3 dígitos) -->
                        <div class="col-sm-2 gs-field">
                            <label for="FP_NVT">Nº Vtos:</label>
                            <input type="number" step="1" min="0" max="999" id="FP_NVT" name="FP_NVT" class="form-control" value="{{ old('FP_NVT', '1') }}" style="text-align:right; font-weight:600;">
                        </div>

                        <!-- FP_CDPG (Cadencia de Pago en días, entero 3 dígitos) -->
                        <div class="col-sm-3 gs-field">
                            <label for="FP_CDPG">Cadencia Pago (días):</label>
                            <input type="number" step="1" min="0" max="999" id="FP_CDPG" name="FP_CDPG" class="form-control" value="{{ old('FP_CDPG', '0') }}" style="text-align:right; font-weight:600;" title="Cadencia entre vencimientos (en días)">
                        </div>

                        <!-- FP_PRQ (% Recargo Financiero, formato 2 decimales) -->
                        <div class="col-sm-3 gs-field">
                            <label for="FP_PRQ">% Recargo Financiero:</label>
                            <input type="number" step="0.01" min="0" max="100" id="FP_PRQ" name="FP_PRQ" class="form-control" value="{{ old('FP_PRQ', '0.00') }}" style="text-align:right; font-weight:600;" title="Porcentaje de Recargo Financiero">
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Rejilla de Días de Vencimiento (FP_DIAS — GRID en fpago.json) -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-calendar"></i> Plazos de Vencimiento en Días (FP_DIAS)</span>
                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                            <button type="button" class="btn btn-xs btn-default" onclick="generarPlazosPorCadencia()" title="Genera automáticamente los días multiplicando Cadencia x Nº Vtos">
                                <i class="glyphicon glyphicon-flash" style="color:#ea580c;"></i> Generar según Vtos/Cadencia
                            </button>
                            <button type="button" class="btn btn-xs btn-default" onclick="agregarFilaDias()">
                                <i class="glyphicon glyphicon-plus text-success"></i> Añadir Vencimiento
                            </button>
                        </div>
                    </div>

                    <input type="hidden" id="FP_DIAS" name="FP_DIAS" value="{{ is_array(old('FP_DIAS')) ? json_encode(old('FP_DIAS')) : old('FP_DIAS', '[]') }}">
                    <input type="hidden" id="FP_DIAS_MODIFICADO" name="FP_DIAS_MODIFICADO" value="0">

                    <div id="aviso-wsweb-fpdias" class="alert alert-warning" style="display:none; font-size:12.5px; padding:8px 12px; margin-bottom:10px;">
                        <i class="glyphicon glyphicon-exclamation-sign"></i>
                        <strong>Aviso del conector <code>ws-web</code>:</strong> el servidor gsBase devolvió <code>0</code> en lugar de la lista de días (<code>FP_DIAS</code>). Para visualizar los plazos ya guardados en BBDD es necesario actualizar <code>ws-web_server.py</code> en el servidor. Mientras tanto, si no modifica esta tabla, al guardar se respetarán los plazos existentes; si añade plazos aquí, se guardarán los nuevos.
                    </div>

                    <div class="row">
                        <div class="col-sm-6">
                            <!-- Barra rápida siempre editable para añadir un plazo de días -->
                            <div style="display:flex; gap:6px; margin-bottom:8px; align-items:center;">
                                <input type="number" step="1" min="0" max="9999" id="input-nuevo-dia" class="form-control" style="max-width:160px; height:32px; text-align:right; font-weight:600;" placeholder="Ej: 30, 60, 90...">
                                <button type="button" class="btn btn-sm btn-primary" style="background:#ea580c; border-color:#c2410c; height:32px;" onclick="agregarDiaDesdeBarra()">
                                    <i class="glyphicon glyphicon-plus"></i> Añadir Día
                                </button>
                            </div>
                            <table class="table table-bordered table-condensed gs-table-grid" id="tabla-fp-dias">
                                <thead>
                                    <tr>
                                        <th style="width:28%; text-align:center;">Vencimiento</th>
                                        <th style="width:52%; text-align:right;">Días desde Fecha Factura</th>
                                        <th style="width:20%; text-align:center;">Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-fp-dias"></tbody>
                            </table>
                        </div>
                        <div class="col-sm-6">
                            <div class="alert alert-warning" style="background:#fff7ed; border-color:#fed7aa; color:#7c2d12; font-size:12.5px; margin-bottom:0;">
                                <strong><i class="glyphicon glyphicon-info-sign"></i> Cómo funcionan los plazos:</strong>
                                <ul style="margin:6px 0 0 16px; padding:0;">
                                    <li>Cada fila indica los <strong>días de plazo</strong> desde la emisión de la factura (ej. <code>0</code> contado, <code>30</code>, <code>60</code>, <code>90</code> días).</li>
                                    <li>Si indica <strong>Nº Vtos</strong> y <strong>Cadencia Pago</strong> (ej. 3 vencimientos cada 30 días), puede usar el botón <em>Generar según Vtos/Cadencia</em> para rellenarlos al instante.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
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
    var gridFpDias = [];

    function escapeHtmlFpago(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function mostrarAlertaFpago(tipo, mensaje) {
        var $al = $('#alert_fpago');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4000);
    }

    function actualizarCabeceraFpago() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#FP_DENO').val() || '').trim();
        var cartVal = $('#FP_CART').val() || 'S';

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-fpago').text('F. Pago ' + idVal + ' — ' + (denoVal || 'Sin descripción'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-fpago').attr('href', '/borrar_en_fpago/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-fpago').text('Nueva Forma de Pago');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-fpago').attr('href', '#');
        }

        if (cartVal === 'N') {
            $('#badge-cartera-fpago').removeClass('badge-cart-s').addClass('badge-cart-n').text('No pasa a Cartera');
        } else {
            $('#badge-cartera-fpago').removeClass('badge-cart-n').addClass('badge-cart-s').text('Pasa a Cartera');
        }

        $('#form-fpago').attr('action', '/' + sessionStorage.accion + '_en_fpago');
    }

    function confirmarBorradoFpago() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaFpago('warning', 'Seleccione primero una forma de pago existente para poder eliminarla.');
            return false;
        }
        return confirm('¿Desea eliminar la forma de pago "' + idVal + ' - ' + ($('#FP_DENO').val() || '') + '"?');
    }

    function parsearDiasDesdeRaw(raw) {
        var arr = [];
        if (Array.isArray(raw)) {
            arr = raw;
        } else if (typeof raw === 'string' && raw.trim() !== '') {
            try {
                var dec = JSON.parse(raw);
                if (Array.isArray(dec)) arr = dec;
            } catch (e) {}
        }

        gridFpDias = [];
        arr.forEach(function (item) {
            var val = '';
            if (Array.isArray(item)) {
                val = item[0] !== undefined && item[0] !== null ? String(item[0]) : '';
            } else if (item && typeof item === 'object') {
                val = item.c0 !== undefined && item.c0 !== null ? String(item.c0) : '';
            } else if (item !== null && item !== undefined) {
                val = String(item);
            }
            if (val.trim() !== '') {
                gridFpDias.push({ c0: val.trim() });
            }
        });
        renderTablaDias();
    }

    function sincronizarDiasDesdeDOM() {
        var list = [];
        $('#tbody-fp-dias tr').each(function () {
            var $inp = $(this).find('.in-fpdias-0');
            if (!$inp.length) return;
            list.push({ c0: ($inp.val() || '').trim() });
        });
        gridFpDias = list;
    }

    function renderTablaDias() {
        var $tb = $('#tbody-fp-dias').empty();
        if (!gridFpDias.length) {
            $tb.append('<tr><td colspan="3" class="text-center text-muted" style="padding:10px;">Sin vencimientos en días cargados. Escriba los días arriba y pulse "Añadir Día".</td></tr>');
            return;
        }
        gridFpDias.forEach(function (r, idx) {
            $tb.append(
                '<tr>' +
                '<td style="text-align:center;"><strong>Vto. ' + (idx + 1) + '</strong></td>' +
                '<td><input type="number" step="1" min="0" max="9999" class="form-control-grid in-fpdias-0" style="text-align:right; font-weight:600;" value="' + escapeHtmlFpago(r.c0) + '" placeholder="Ej: 30" oninput="marcarDiasModificados()"></td>' +
                '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-danger" onclick="eliminarFilaDias(' + idx + ')"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                '</tr>'
            );
        });
    }

    function marcarDiasModificados() {
        $('#FP_DIAS_MODIFICADO').val('1');
        $('#aviso-wsweb-fpdias').hide();
    }

    function agregarDiaDesdeBarra() {
        var val = ($('#input-nuevo-dia').val() || '').trim();
        if (val === '') {
            agregarFilaDias();
            return;
        }
        sincronizarDiasDesdeDOM();
        gridFpDias.push({ c0: String(parseInt(val, 10) || 0) });
        marcarDiasModificados();
        renderTablaDias();
        $('#input-nuevo-dia').val('').focus();
        if (!$('#FP_NVT').val() || parseInt($('#FP_NVT').val(), 10) < gridFpDias.length) {
            $('#FP_NVT').val(gridFpDias.length);
        }
    }

    function agregarFilaDias() {
        sincronizarDiasDesdeDOM();
        var cad = parseInt($('#FP_CDPG').val(), 10) || 30;
        var ultimo = gridFpDias.length ? (parseInt(gridFpDias[gridFpDias.length - 1].c0, 10) || 0) : 0;
        var sugerido = gridFpDias.length ? (ultimo + cad) : cad;
        gridFpDias.push({ c0: String(sugerido) });
        marcarDiasModificados();
        renderTablaDias();
        $('#tbody-fp-dias .in-fpdias-0').last().focus().select();
        if (!$('#FP_NVT').val() || parseInt($('#FP_NVT').val(), 10) < gridFpDias.length) {
            $('#FP_NVT').val(gridFpDias.length);
        }
    }

    function eliminarFilaDias(idx) {
        sincronizarDiasDesdeDOM();
        gridFpDias.splice(idx, 1);
        marcarDiasModificados();
        renderTablaDias();
    }

    function generarPlazosPorCadencia() {
        var nvt = parseInt($('#FP_NVT').val(), 10) || 0;
        var cad = parseInt($('#FP_CDPG').val(), 10) || 0;
        if (nvt <= 0) {
            mostrarAlertaFpago('warning', 'Indique un Nº de Vencimientos mayor que 0 para generar los plazos.');
            return;
        }
        gridFpDias = [];
        for (var i = 1; i <= nvt; i++) {
            gridFpDias.push({ c0: String(cad * i) });
        }
        marcarDiasModificados();
        renderTablaDias();
        mostrarAlertaFpago('info', 'Generados ' + nvt + ' vencimiento(s) con cadencia de ' + cad + ' días.');
    }

    function prepararEnvioFpago() {
        sincronizarDiasDesdeDOM();
        var payload = [];
        gridFpDias.forEach(function (r) {
            if (r.c0 !== '') {
                payload.push({ c0: parseInt(r.c0, 10) || 0 });
            }
        });
        $('#FP_DIAS').val(JSON.stringify(payload));

        if (!confirm('¿Desea guardar los datos de esta forma de pago?')) {
            return false;
        }
        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    function cargarFpagoPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/fpago/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'fpago');
                } else if (!silencioso) {
                    mostrarAlertaFpago('warning', 'No se encontró la forma de pago con código "' + escapeHtmlFpago(id) + '".');
                }
            }
        });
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

        if (sessionStorage.formulario_obj && sessionStorage.origen === 'fpago') {
            var datos = JSON.parse(sessionStorage.formulario_obj);
            var entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            if (datos && datos.id) {
                sessionStorage.accion = 'actualizar';
            }
            escribirDatos(datos, entidad);
        }

        parsearDiasDesdeRaw($('#FP_DIAS').val());
        actualizarCabeceraFpago();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            cargarFpagoPorId(idInicial, true);
        }

        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #FP_DENO').val('');
            $('#FP_NVT').val('1');
            $('#FP_CDPG').val('0');
            $('#FP_PRQ').val('0.00');
            $('#FP_CART').val('S');
            $('#FP_TIPO').val('R');
            $('#FP_DIAS').val('[]');
            $('#FP_DIAS_MODIFICADO').val('1');
            $('#aviso-wsweb-fpdias').hide();
            parsearDiasDesdeRaw([]);
            actualizarCabeceraFpago();
            $('#FP_DENO').focus();
        });

        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            if (/^\d+$/.test(cod) && cod.length < 2) {
                cod = ('00' + cod).slice(-2);
                $(this).val(cod);
            }
            cargarFpagoPorId(cod, true);
        });

        $('#FP_DENO').on('input', actualizarCabeceraFpago);

        // Permitir añadir plazo pulsando Enter en la barra rápida sin enviar el formulario
        $('#input-nuevo-dia').on('keydown', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                agregarDiaDesdeBarra();
            }
        });
    });

    // Evento disparado desde functions.js (escribirDatos) al seleccionar un registro del buscador
    $(document).on('registro:cargado', function (event, registro, entidad) {
        if (entidad !== 'fpago' || !registro) return;
        if (!registro.FP_CART) $('#FP_CART').val('S');
        if (!registro.FP_TIPO) $('#FP_TIPO').val('R');
        $('#FP_DIAS_MODIFICADO').val('0');

        // Detectar si ws-web remoto devolvió escalar 0 en lugar de array para FP_DIAS
        var nvt = parseInt(registro.FP_NVT, 10) || 0;
        if (!Array.isArray(registro.FP_DIAS) && registro.FP_DIAS === 0 && nvt > 0) {
            $('#aviso-wsweb-fpdias').show();
        } else {
            $('#aviso-wsweb-fpdias').hide();
        }

        parsearDiasDesdeRaw(registro.FP_DIAS);
        actualizarCabeceraFpago();
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
