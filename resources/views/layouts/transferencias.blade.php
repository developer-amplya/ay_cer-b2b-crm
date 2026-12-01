@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.tesoreria_menu')

<style>
    /* Tema Corporativo Ámbar/Naranja - ay_obras_nuVol */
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

    #form-transferencias .gs-card-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 18px 20px;
        margin-top: 10px;
    }
    #form-transferencias .gs-row {
        margin-bottom: 12px;
    }
    #form-transferencias .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-transferencias .gs-field label .asterisco {
        color: #dc2626;
        margin-right: 2px;
    }
    #form-transferencias .gs-field .form-control {
        width: 100%;
        height: 32px;
        padding: 4px 10px;
        font-size: 13px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        box-shadow: none;
    }
    #form-transferencias .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.14);
    }
    #form-transferencias .gs-field .form-control[readonly] {
        background-color: #fafaf9;
        color: #57534e;
    }
    #form-transferencias .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    #form-transferencias .gs-fk-group .gs-fk-code {
        width: 72px;
        flex: 0 0 72px;
        text-align: center;
        font-weight: 600;
    }
    #form-transferencias .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
    }
    #form-transferencias .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 32px;
        min-width: 32px;
        padding: 0 8px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        background: #fff7ed;
        color: #c2410c;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    #form-transferencias .gs-fk-group .in-form-btn:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    #form-transferencias .gs-fk-group .in-form-btn.btn-clear {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }
    #form-transferencias .gs-fk-group .in-form-btn.btn-clear:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    #form-transferencias .gs-cuadro-group {
        border: 1px solid #fed7aa;
        background: #fffbf5;
        border-radius: 6px;
        padding: 14px 16px 10px 16px;
        margin-bottom: 14px;
    }
    #form-transferencias .gs-cuadro-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #c2410c;
        margin-bottom: 10px;
        border-bottom: 1px solid #fed7aa;
        padding-bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    #form-transferencias .gs-summary-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    #form-transferencias .gs-kpi-chip {
        flex: 1 1 180px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        padding: 8px 12px;
    }
    #form-transferencias .gs-kpi-chip .kpi-lbl {
        font-size: 11px;
        color: #78716c;
        font-weight: 600;
        text-transform: uppercase;
    }
    #form-transferencias .gs-kpi-chip .kpi-val {
        font-size: 16px;
        font-weight: 700;
        color: #9a3412;
        margin-top: 2px;
    }
    #tabla-pagos-remesa th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        border-bottom: 2px solid #fed7aa;
        white-space: nowrap;
    }
    #tabla-pagos-remesa td {
        font-size: 13px;
        vertical-align: middle !important;
    }
    #tabla-pagos-remesa tfoot td {
        background: #fafaf9;
        font-weight: 700;
        color: #1e293b;
        border-top: 2px solid #fed7aa;
    }
    .gs-btn-mini {
        padding: 3px 9px;
        font-size: 12px;
        border-radius: 4px;
        border: 1px solid #fed7aa;
        background: #fff7ed;
        color: #c2410c;
        font-weight: 600;
        cursor: pointer;
    }
    .gs-btn-mini:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    .gs-btn-mini-danger {
        padding: 3px 9px;
        font-size: 12px;
        border-radius: 4px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        font-weight: 600;
        cursor: pointer;
    }
    .gs-btn-mini-danger:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    .gs-inline-input {
        width: 108px;
        height: 28px;
        padding: 2px 7px;
        font-size: 12px;
        border: 1px solid #d6d3d1;
        border-radius: 4px;
    }
    .gs-inline-input.num {
        text-align: right;
    }
    .gs-inline-input:focus {
        border-color: #ea580c;
        outline: none;
    }
    .calendario-wrap .calendario {
        width: 100%;
        padding: 0;
        float: none;
    }
    .link-pago {
        color: #c2410c;
        font-weight: 700;
        text-decoration: none;
    }
    .link-pago:hover {
        text-decoration: underline;
        color: #9a3412;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">
        <span>Tesorería <span class="glyphicon glyphicon-menu-right"></span> Remesas Pagos</span>
        <span class="header-info-pill" id="lbl-cabecera-xt">
            {{ old('id') ? ('Remesa nº ' . old('id') . (old('BA_DENO') ? ' — ' . old('BA_DENO') : '')) : 'Nueva Remesa de Pagos / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Remesas de Pagos -->
    <form method="POST" class="form-horizontal" id="form-transferencias" data-entidad="transferencias" onsubmit="return validarEnvioXt();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- Borrar -->
            <a id="teclado-borrar" class="borrar-transferencias btn btn-custom btn-custom-red" onClick="return confirmarBorradoXt();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- Buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Remesas de Pago (xt_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="transferencias" data-campos-mostrar="id,XT_FEC,XT_NMBC,XT_TIPO,XT_TTT" data-campos-cabecera="Nº Remesa, Fecha Remesa, Nombre Banco, Tipo Remesa, Total Remesa">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- Nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="transferencias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Guardar -->
            <button type="submit" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="transferencias">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Exportar SEPA XML -->
            <button type="button" id="teclado-sepa-xml" title="Exportar la remesa a un fichero XML (Norma 34 SEPA)" class="sepa-xml-btn btn btn-custom btn-custom-blue" data-entidad="transferencias">
                <i class="glyphicon glyphicon-export"></i> SEPA-<u>X</u>ML
            </button>

            <!-- Imprimir Remesa -->
            <button type="button" id="btn-imprimir-xt" class="btn btn-custom btn-custom-blue" title="Vista imprimible de la relación de pagos">
                <i class="glyphicon glyphicon-print"></i> Imprimir
            </button>

            <!-- Ayuda -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_4">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')
        <div id="alert_transferencias" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Campos ocultos sincronizados -->
        <input type="hidden" id="XT_PAG" name="XT_PAG" value="{{ old('XT_PAG', '[]') }}">
        <input type="hidden" id="BA_CUEN" name="BA_CUEN" value="{{ old('BA_CUEN') }}">
        <input type="hidden" id="XT_XML" name="XT_XML" value="{{ old('XT_XML') }}">

        <div class="gs-card-panel">

            <!-- Resumen KPI -->
            <div class="gs-summary-strip">
                <div class="gs-kpi-chip">
                    <div class="kpi-lbl">Pagos Incluidos</div>
                    <div class="kpi-val" id="kpi-num-pagos">0</div>
                </div>
                <div class="gs-kpi-chip">
                    <div class="kpi-lbl">Total Remesa</div>
                    <div class="kpi-val" id="kpi-total-xt">0,00 €</div>
                </div>
                <div class="gs-kpi-chip">
                    <div class="kpi-lbl">Tipo de Remesa</div>
                    <div class="kpi-val" id="kpi-tipo-xt" style="font-size:15px;">X - Transferencia</div>
                </div>
            </div>

            <!-- Bloque Datos de la Remesa -->
            <div class="gs-cuadro-group">
                <div class="gs-cuadro-title">
                    <span><i class="glyphicon glyphicon-briefcase"></i> Datos de la Remesa de Pagos</span>
                </div>

                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="id">Nº Remesa</label>
                        <input type="text" id="id" name="id" class="form-control" maxlength="6" value="{{ old('id') }}" readonly="readonly" placeholder="Automático">
                    </div>

                    <div class="col-sm-6 gs-field">
                        <label for="XT_BCO"><span class="asterisco">(*)</span> Banco</label>
                        <div class="gs-fk-group">
                            <input type="text" id="XT_BCO" name="XT_BCO" class="form-control gs-fk-code" maxlength="2" value="{{ old('XT_BCO') }}" required="required" placeholder="CdB">
                            <input type="text" id="BA_DENO" name="BA_DENO" class="form-control gs-fk-deno" value="{{ old('BA_DENO') }}" readonly="readonly" placeholder="Seleccione banco...">
                            <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar banco" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-cabecera="Código, Nombre Banco, Teléfono, Email, IBAN Bancario" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" class="in-form-btn crear-clave-ajena" title="Nuevo banco" data-entidad="bancos" data-formulario="form-transferencias" data-clave-ajena="XT_BCO">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" class="in-form-btn btn-clear" id="btn-clear-banco" title="Limpiar banco">
                                <i class="glyphicon glyphicon-remove"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-4 gs-field">
                        <label for="BA_IBAN">Cuenta / IBAN Banco</label>
                        <input type="text" id="BA_IBAN" name="BA_IBAN" class="form-control" value="{{ old('BA_IBAN') }}" readonly="readonly" placeholder="IBAN / Cuenta bancaria">
                    </div>
                </div>

                <div class="row gs-row">
                    <div class="col-sm-2 gs-field calendario-wrap">
                        <label for="XT_FEC"><span class="asterisco">(*)</span> Fecha Remesa</label>
                        <div class="calendario">
                            <input type="text" id="XT_FEC" name="XT_FEC" class="form-control" value="{{ old('XT_FEC') }}" required="required" placeholder="dd/mm/aaaa">
                        </div>
                    </div>

                    <div class="col-sm-3 gs-field">
                        <label for="XT_TIPO"><span class="asterisco">(*)</span> Tipo Documentos</label>
                        <select id="XT_TIPO" name="XT_TIPO" class="form-control" required="required">
                            <option value="C" {{ old('XT_TIPO', 'X') == 'C' ? 'selected' : '' }}>C - Efectivo</option>
                            <option value="J" {{ old('XT_TIPO', 'X') == 'J' ? 'selected' : '' }}>J - Tarjeta Crédito</option>
                            <option value="T" {{ old('XT_TIPO', 'X') == 'T' ? 'selected' : '' }}>T - Talón</option>
                            <option value="E" {{ old('XT_TIPO', 'X') == 'E' ? 'selected' : '' }}>E - Efecto</option>
                            <option value="L" {{ old('XT_TIPO', 'X') == 'L' ? 'selected' : '' }}>L - Letra Cambio</option>
                            <option value="P" {{ old('XT_TIPO', 'X') == 'P' ? 'selected' : '' }}>P - Pagaré</option>
                            <option value="R" {{ old('XT_TIPO', 'X') == 'R' ? 'selected' : '' }}>R - Recibo</option>
                            <option value="X" {{ old('XT_TIPO', 'X') == 'X' ? 'selected' : '' }}>X - Transferencia</option>
                            <option value="M" {{ old('XT_TIPO', 'X') == 'M' ? 'selected' : '' }}>M - Confirming</option>
                            <option value="O" {{ old('XT_TIPO', 'X') == 'O' ? 'selected' : '' }}>O - Otros</option>
                        </select>
                    </div>

                    <div class="col-sm-4 gs-field">
                        <label for="XT_REF">Referencia</label>
                        <input type="text" id="XT_REF" name="XT_REF" class="form-control" maxlength="14" value="{{ old('XT_REF') }}" placeholder="Referencia de la remesa">
                    </div>

                    <div class="col-sm-3 gs-field">
                        <label for="XT_TTT">Total Remesa (€)</label>
                        <input type="number" step="0.01" id="XT_TTT" name="XT_TTT" class="form-control" style="text-align:right; font-weight:700;" value="{{ old('XT_TTT', '0.00') }}" readonly="readonly">
                    </div>
                </div>
            </div>

            <!-- Bloque Relación de Pagos de Remesa (XT_PAG) -->
            <div class="gs-cuadro-group" style="margin-bottom:0;">
                <div class="gs-cuadro-title">
                    <span><i class="glyphicon glyphicon-list-alt"></i> Relación de Pagos de Remesa</span>
                    <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                        <button type="button" id="btn-generar-pagos" class="gs-btn-mini" title="Busca pagos pendientes (estado N) hasta la fecha de remesa (a_genera)">
                            <i class="glyphicon glyphicon-flash"></i> Generar Pagos Pendientes
                        </button>
                        <button type="button" id="btn-limpiar-pagos" class="gs-btn-mini-danger" title="Vaciar todos los pagos de la remesa">
                            <i class="glyphicon glyphicon-trash"></i> Vaciar
                        </button>
                    </div>
                </div>

                <!-- Barra de alta manual de pago -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="pg_codigo">Nº Pago</label>
                        <div class="gs-fk-group">
                            <input type="text" id="pg_codigo" class="form-control" maxlength="6" placeholder="Nº Pago" readonly="readonly">
                            <button type="button" id="btn-buscar-pago" class="in-form-btn buscar-clave-ajena" title="Buscar pago pendiente (pg_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pagos" data-campos-mostrar="id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO" data-campos-cabecera="Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe" data-preguntas="PG_EST|=|N" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-4 gs-field">
                        <label for="pg_proveedor">Proveedor</label>
                        <input type="text" id="pg_proveedor" class="form-control" readonly="readonly" placeholder="Seleccione un pago con la lupa...">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="pg_documento">Documento</label>
                        <input type="text" id="pg_documento" class="form-control" maxlength="14" placeholder="Nº doc.">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="pg_importe">Importe (€)</label>
                        <input type="number" id="pg_importe" step="0.01" class="form-control" style="text-align:right;" placeholder="0.00">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label>&nbsp;</label>
                        <button type="button" id="btn-add-pago" class="btn btn-custom btn-custom-blue" style="width:100%; height:32px; padding:4px 10px; float:none;">
                            <i class="glyphicon glyphicon-plus"></i> Añadir
                        </button>
                    </div>
                </div>

                <!-- Tabla completa de 8 columnas reales de transferencias.json -->
                <div class="table-responsive" style="margin-top:8px;">
                    <table class="table table-bordered table-hover" id="tabla-pagos-remesa" style="margin-bottom:0; background:#fff;">
                        <thead>
                            <tr>
                                <th style="width:90px;">Nº Pago</th>
                                <th style="width:72px;">CodPr</th>
                                <th>Nombre Proveedor</th>
                                <th style="width:125px;">Documento</th>
                                <th style="width:95px;">Emisión</th>
                                <th style="width:95px;">Vencimiento</th>
                                <th style="width:60px; text-align:right;">Días</th>
                                <th style="width:130px; text-align:right;">Importe (€)</th>
                                <th style="width:60px; text-align:center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-pagos-remesa">
                            <tr>
                                <td colspan="9" class="text-center text-muted" style="padding:18px;">
                                    Sin pagos asignados. Use «Generar Pagos Pendientes» o seleccione pagos manualmente.
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7" class="text-right">Total Remesa (<span id="ft-count-pagos">0</span> pagos):</td>
                                <td class="text-right" id="ft-total-xt">0,00 €</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>

        <!-- Metadatos para compatibilidad con scripts.js -->
        <input type="hidden" data-entidad="transferencias" data-campos="id,XT_BCO,BA_DENO,BA_IBAN,BA_CUEN,XT_FEC,XT_NMBC,XT_TIPO,XT_REF,XT_TTT" data-campos-boleanos="" data-campos-select="XT_TIPO" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|XT_BCO,BA_DENO,BA_IBAN,BA_CUEN">
        <input type="hidden" data-entidad="pagos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|pg_codigo,PG_DTO|pg_documento,PG_IMPO|pg_importe">

    </form>
</div>

<script>
    var pagosRemesa = [];
    var pagoSeleccionado = null;

    var TIPOS_XT = {
        'C': 'Efectivo',
        'J': 'Tarjeta Crédito',
        'T': 'Talón',
        'E': 'Efecto',
        'L': 'Letra Cambio',
        'P': 'Pagaré',
        'R': 'Recibo',
        'X': 'Transferencia',
        'M': 'Confirming',
        'O': 'Otros'
    };

    function fmtEurXt(n) {
        var val = parseFloat(n);
        if (isNaN(val)) val = 0;
        return val.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    }

    function escXt(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function mostrarAlertaXt(tipo, mensaje) {
        var $al = $('#alert_transferencias');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje + '<button type="button" class="close" onclick="$(\'#alert_transferencias\').hide();">&times;</button>')
           .show();
    }

    function fechaHoyXtStr() {
        var d = new Date();
        var dd = ('0' + d.getDate()).slice(-2);
        var mm = ('0' + (d.getMonth() + 1)).slice(-2);
        return dd + '/' + mm + '/' + d.getFullYear();
    }

    function parsearFechaEsXt(str) {
        var m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec($.trim(String(str || '')));
        if (!m) return null;
        return new Date(parseInt(m[3], 10), parseInt(m[2], 10) - 1, parseInt(m[1], 10));
    }

    function calcularDiasXt(fechaVtoStr, fechaRemStr) {
        var dVto = parsearFechaEsXt(fechaVtoStr);
        var dRem = parsearFechaEsXt(fechaRemStr);
        if (!dVto || !dRem) return 0;
        return Math.round((dVto.getTime() - dRem.getTime()) / 86400000);
    }

    function sincronizarHiddenPagos() {
        var payload = [];
        for (var i = 0; i < pagosRemesa.length; i++) {
            var p = pagosRemesa[i];
            if (p.id) {
                payload.push({
                    c0: p.id,
                    c1: String(p.doc || '').substring(0, 14),
                    c2: Math.round((parseFloat(p.importe) || 0) * 100) / 100
                });
            }
        }
        $('#XT_PAG').val(JSON.stringify(payload));
    }

    function actualizarResumenXt() {
        var total = 0;
        for (var i = 0; i < pagosRemesa.length; i++) {
            total += parseFloat(pagosRemesa[i].importe) || 0;
        }
        total = Math.round(total * 100) / 100;

        var tipoVal = $('#XT_TIPO').val() || 'X';
        var tipoTxt = tipoVal + ' - ' + (TIPOS_XT[tipoVal] || tipoVal);

        $('#XT_TTT').val(total.toFixed(2));
        $('#kpi-num-pagos').text(pagosRemesa.length);
        $('#kpi-total-xt').text(fmtEurXt(total));
        $('#kpi-tipo-xt').text(tipoTxt);
        $('#ft-count-pagos').text(pagosRemesa.length);
        $('#ft-total-xt').text(fmtEurXt(total));

        var idVal = $.trim($('#id').val());
        var bcoDeno = $.trim($('#BA_DENO').val());

        if (idVal !== '') {
            var html = 'Remesa nº ' + escXt(idVal);
            if (bcoDeno !== '') html += ' — ' + escXt(bcoDeno);
            html += ' · ' + fmtEurXt(total);
            $('#lbl-cabecera-xt').html(html);
            $('.borrar-transferencias').attr('href', '/borrar_en_transferencias/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-xt').text('Nueva Remesa de Pagos / Sin selección');
            $('.borrar-transferencias').attr('href', '#');
        }

        $('#form-transferencias').attr('action', '/' + (sessionStorage.accion || 'insertar') + '_en_transferencias');
        sincronizarHiddenPagos();
    }

    function renderTablaPagos() {
        var $tb = $('#tbody-pagos-remesa');
        $tb.empty();

        if (!pagosRemesa.length) {
            $tb.html('<tr><td colspan="9" class="text-center text-muted" style="padding:18px;">Sin pagos asignados. Use «Generar Pagos Pendientes» o seleccione pagos manualmente.</td></tr>');
            actualizarResumenXt();
            return;
        }

        var fechaRem = $('#XT_FEC').val();
        for (var i = 0; i < pagosRemesa.length; i++) {
            var p = pagosRemesa[i];
            var dias = calcularDiasXt(p.vto, fechaRem);
            var tr = '<tr>'
                + '<td><a class="link-pago" href="/pagos?id=' + encodeURIComponent(p.id) + '" target="_blank" title="Abrir pago en Cartera Pagos">' + escXt(p.id) + '</a></td>'
                + '<td>' + escXt(p.cpr || '—') + '</td>'
                + '<td>' + escXt(p.nmpr || '—') + '</td>'
                + '<td><input type="text" maxlength="14" class="gs-inline-input inp-pg-doc" data-idx="' + i + '" value="' + escXt(p.doc || '') + '"></td>'
                + '<td>' + escXt(p.fec || '—') + '</td>'
                + '<td>' + escXt(p.vto || '—') + '</td>'
                + '<td class="text-right">' + (p.vto ? dias : '—') + '</td>'
                + '<td class="text-right"><input type="number" step="0.01" class="gs-inline-input num inp-pg-impo" data-idx="' + i + '" value="' + (parseFloat(p.importe) || 0).toFixed(2) + '"></td>'
                + '<td class="text-center"><button type="button" class="gs-btn-mini-danger btn-del-pago" data-idx="' + i + '" title="Quitar pago"><i class="glyphicon glyphicon-trash"></i></button></td>'
                + '</tr>';
            $tb.append(tr);
        }

        actualizarResumenXt();
    }

    function parsearPagosRawXt(raw) {
        var arr = raw;
        if (typeof raw === 'string') {
            try { arr = JSON.parse(raw); } catch (e) { arr = []; }
        }
        if (!Array.isArray(arr)) return [];

        var res = [];
        for (var i = 0; i < arr.length; i++) {
            var item = arr[i];
            if (!item) continue;
            var id = '', cpr = '', nmpr = '', doc = '', fec = '', vto = '', importe = 0;
            if (Array.isArray(item)) {
                id = $.trim(String(item[0] || ''));
                // ws-web set_clave_ajena inserta PG_CPR en pos 1 -> [npg, PG_CPR, doc, impo]
                if (item.length >= 4) {
                    cpr = $.trim(String(item[1] || ''));
                    doc = $.trim(String(item[2] || ''));
                    importe = parseFloat(item[3]) || 0;
                } else if (item.length === 3) {
                    doc = $.trim(String(item[1] || ''));
                    importe = parseFloat(item[2]) || 0;
                } else {
                    importe = parseFloat(item[1]) || 0;
                }
            } else if (typeof item === 'object') {
                id = $.trim(String(item.c0 || item.id || item.pago || ''));
                doc = $.trim(String(item.c1 !== undefined ? item.c1 : (item.doc || item.documento || '')));
                importe = parseFloat(item.c2 !== undefined ? item.c2 : (item.importe !== undefined ? item.importe : 0)) || 0;
                cpr = item.cpr || item.PG_CPR || '';
                nmpr = item.nmpr || item.PG_NMPR || '';
                fec = item.fec || item.PG_FEC || '';
                vto = item.vto || item.PG_VTO || '';
            }
            if (id !== '') {
                res.push({
                    id: id,
                    cpr: cpr,
                    nmpr: nmpr,
                    doc: doc,
                    fec: fec,
                    vto: vto,
                    importe: Math.round(importe * 100) / 100
                });
            }
        }
        return res;
    }

    function cargarInfoExtraXt() {
        var ids = pagosRemesa.map(function (p) { return p.id; });
        var xtBco = $.trim($('#XT_BCO').val());
        if (!ids.length && xtBco === '') return;

        $.ajax({
            type: 'POST',
            url: '/transferencias/info_extra',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                pagos: JSON.stringify(ids),
                XT_BCO: xtBco
            },
            success: function (resp) {
                if (!resp || !resp.ok) return;

                if (resp.banco) {
                    if ($.trim($('#BA_DENO').val()) === '' && resp.banco.BA_DENO) {
                        $('#BA_DENO').val(resp.banco.BA_DENO);
                    }
                    var cuentaTxt = resp.banco.BA_IBAN || resp.banco.BA_CUEN || '';
                    if (cuentaTxt !== '') {
                        $('#BA_IBAN').val(cuentaTxt);
                    }
                    $('#BA_CUEN').val(resp.banco.BA_CUEN || '');
                }

                if (resp.pagos) {
                    var cambio = false;
                    for (var i = 0; i < pagosRemesa.length; i++) {
                        var det = resp.pagos[pagosRemesa[i].id];
                        if (det) {
                            pagosRemesa[i].cpr = det.PG_CPR || pagosRemesa[i].cpr;
                            pagosRemesa[i].nmpr = det.PG_NMPR || '';
                            if (!pagosRemesa[i].doc && det.PG_DTO) {
                                pagosRemesa[i].doc = det.PG_DTO;
                            }
                            pagosRemesa[i].fec = det.PG_FEC || '';
                            pagosRemesa[i].vto = det.PG_VTO || '';
                            cambio = true;
                        }
                    }
                    if (cambio) renderTablaPagos();
                }

                actualizarResumenXt();
            }
        });
    }

    function poblarFormularioXt(reg) {
        if (!reg || typeof reg !== 'object') return;

        $('#id').val(reg.id || '');
        $('#XT_BCO').val(reg.XT_BCO || '');
        $('#BA_DENO').val(reg.BA_DENO || reg.XT_NMBC || '');
        $('#BA_IBAN').val(reg.BA_IBAN || reg.BA_CUEN || '');
        $('#BA_CUEN').val(reg.BA_CUEN || '');
        $('#XT_FEC').val(reg.XT_FEC || '');
        $('#XT_TIPO').val(reg.XT_TIPO || 'X');
        $('#XT_REF').val(reg.XT_REF || '');
        $('#XT_TTT').val(reg.XT_TTT !== undefined && reg.XT_TTT !== '' ? parseFloat(reg.XT_TTT).toFixed(2) : '0.00');

        pagosRemesa = parsearPagosRawXt(reg.XT_PAG || []);
        renderTablaPagos();
        cargarInfoExtraXt();
    }

    function validarEnvioXt() {
        sincronizarHiddenPagos();
        if ($.trim($('#XT_BCO').val()) === '') {
            mostrarAlertaXt('danger', 'Debe seleccionar un banco antes de guardar la remesa de pagos.');
            return false;
        }
        if ($.trim($('#XT_FEC').val()) === '') {
            mostrarAlertaXt('danger', 'Debe indicar la fecha de la remesa.');
            return false;
        }
        if (!confirm('¿Desea guardar los datos de esta remesa de pagos?')) {
            return false;
        }
        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    function confirmarBorradoXt() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaXt('warning', 'Seleccione primero una remesa existente para poder eliminarla.');
            return false;
        }
        return confirm('¿Desea eliminar la remesa de pagos nº ' + idVal + '? Los pagos incluidos volverán a estado "No pagado".');
    }

    function cargarXtPorId(id) {
        if (!id) return;
        $.ajax({
            type: 'POST',
            url: '/obtener_registro/transferencias/' + encodeURIComponent(id),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (data) {
                if (data && data.registro && data.registro.id) {
                    sessionStorage.accion = 'actualizar';
                    poblarFormularioXt(data.registro);
                }
            }
        });
    }

    function abrirVistaImprimibleXt() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaXt('warning', 'Debe guardar o seleccionar una remesa antes de imprimirla.');
            return;
        }
        var tipoTxt = TIPOS_XT[$('#XT_TIPO').val()] || $('#XT_TIPO').val();
        var fechaRem = $('#XT_FEC').val();
        var total = parseFloat($('#XT_TTT').val()) || 0;

        var filas = '';
        for (var i = 0; i < pagosRemesa.length; i++) {
            var p = pagosRemesa[i];
            var dias = calcularDiasXt(p.vto, fechaRem);
            filas += '<tr>'
                + '<td>' + escXt(p.id) + '</td>'
                + '<td>' + escXt(p.cpr || '') + '</td>'
                + '<td>' + escXt(p.nmpr || '') + '</td>'
                + '<td>' + escXt(p.doc || '') + '</td>'
                + '<td>' + escXt(p.fec || '') + '</td>'
                + '<td>' + escXt(p.vto || '') + '</td>'
                + '<td style="text-align:right;">' + (p.vto ? dias : '') + '</td>'
                + '<td style="text-align:right;">' + fmtEurXt(p.importe) + '</td>'
                + '</tr>';
        }

        var w = window.open('', '_blank', 'width=940,height=680');
        w.document.write('<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Remesa Pagos ' + escXt(idVal) + '</title>'
            + '<style>body{font-family:Arial,sans-serif;color:#1e293b;margin:28px;} .head{display:flex;justify-content:space-between;border-bottom:3px solid #ea580c;padding-bottom:12px;margin-bottom:18px;}'
            + 'h1{margin:0;font-size:20px;color:#9a3412;} .box{border:1px solid #fed7aa;background:#fffbf5;border-radius:6px;padding:12px 16px;margin-bottom:16px;font-size:13px;line-height:1.6;}'
            + 'table{width:100%;border-collapse:collapse;margin-top:8px;} th,td{border:1px solid #e2e8f0;padding:7px;font-size:12px;} th{background:#fff7ed;color:#9a3412;text-align:left;}'
            + '.total{margin-top:16px;text-align:right;font-size:18px;font-weight:700;color:#9a3412;}'
            + '.no-print{margin-top:20px;text-align:right;} @media print{.no-print{display:none;}}</style></head><body>'
            + '<div class="head"><div><h1>REMESA DE PAGOS / TRANSFERENCIAS</h1><div style="font-size:13px;color:#57534e;margin-top:4px;">Tipo: ' + escXt(tipoTxt) + ' · ' + pagosRemesa.length + ' pago(s)</div></div>'
            + '<div style="text-align:right;font-size:13px;"><div><strong>Nº Remesa:</strong> ' + escXt(idVal) + '</div><div><strong>Fecha Remesa:</strong> ' + escXt(fechaRem) + '</div>' + ($('#XT_REF').val() ? '<div><strong>Referencia:</strong> ' + escXt($('#XT_REF').val()) + '</div>' : '') + '</div></div>'
            + '<div class="box"><div><strong>Banco:</strong> ' + escXt($('#XT_BCO').val()) + ' — ' + escXt($('#BA_DENO').val()) + '</div>'
            + '<div><strong>Cuenta / IBAN:</strong> ' + escXt($('#BA_IBAN').val() || '—') + '</div></div>'
            + '<table><thead><tr><th>Nº Pago</th><th>CodPr</th><th>Proveedor</th><th>Documento</th><th>Emisión</th><th>Vencimiento</th><th style="text-align:right;">Días</th><th style="text-align:right;">Importe</th></tr></thead><tbody>'
            + (filas || '<tr><td colspan="8" style="text-align:center;">Sin pagos incluidos</td></tr>')
            + '</tbody></table>'
            + '<div class="total">TOTAL REMESA: ' + fmtEurXt(total) + '</div>'
            + '<div class="no-print"><button onclick="window.print()" style="padding:8px 18px;background:#ea580c;color:#fff;border:none;border-radius:5px;font-weight:700;cursor:pointer;">Imprimir</button></div>'
            + '</body></html>');
        w.document.close();
    }

    $(document).ready(function () {
        var rutas_origen = [];
        try { rutas_origen = JSON.parse(sessionStorage.rutas_origen || '[]'); } catch (e) { rutas_origen = []; }
        var ruta_actual = window.location.href;
        if (!rutas_origen.length || rutas_origen[rutas_origen.length - 1] !== ruta_actual) {
            rutas_origen.push(ruta_actual);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        sessionStorage.entidad = 'transferencias';
        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
        @if (session()->get('accion'))
            sessionStorage.accion = "{{ session()->get('accion') }}";
            <?php session()->forget('accion'); ?>
        @endif

        // Envolver escribirDatos para transferencias, bancos y pagos
        var originalEscribirDatos = window.escribirDatos;
        window.escribirDatos = function (datos, entidad, campos_clave_ajena, campos_a_mostrar) {
            if (entidad === 'transferencias') {
                poblarFormularioXt(datos);
                return;
            }
            if (entidad === 'bancos') {
                $('#XT_BCO').val(datos.id || '');
                $('#BA_DENO').val(datos.BA_DENO || '');
                $('#BA_IBAN').val(datos.BA_IBAN || datos.BA_CUEN || '');
                $('#BA_CUEN').val(datos.BA_CUEN || '');
                actualizarResumenXt();
                return;
            }
            if (entidad === 'pagos') {
                var npg = $.trim(String(datos.id || ''));
                var tipoRem = $('#XT_TIPO').val();
                var tipoPg = $.trim(String(datos.PG_TIPO || ''));
                var estPg = $.trim(String(datos.PG_EST || ''));
                var nrmPg = $.trim(String(datos.PG_NRM || ''));

                // Validaciones a_compu_pago de transferencias_client.py
                if (tipoRem && tipoPg && tipoPg !== tipoRem) {
                    mostrarAlertaXt('danger', 'El pago ' + escXt(npg) + ' es de tipo "' + escXt(tipoPg) + '", debe ser de tipo "' + escXt(tipoRem) + '".');
                    return;
                }
                if (estPg === 'P' || nrmPg !== '') {
                    mostrarAlertaXt('danger', 'El pago ' + escXt(npg) + ' ya está pagado o incluido en otra remesa' + (nrmPg ? ' (nº ' + escXt(nrmPg) + ')' : '') + '.');
                    return;
                }
                if (estPg && estPg !== 'N') {
                    mostrarAlertaXt('danger', 'Imposible remesar el pago ' + escXt(npg) + ' con estado "' + escXt(estPg) + '" (debe estar en estado N - No pagado).');
                    return;
                }
                for (var i = 0; i < pagosRemesa.length; i++) {
                    if (pagosRemesa[i].id === npg) {
                        mostrarAlertaXt('warning', 'El pago ' + escXt(npg) + ' ya figura en esta remesa.');
                        return;
                    }
                }

                var impo = parseFloat(datos.PG_IMPO);
                if (isNaN(impo)) impo = 0;

                pagoSeleccionado = {
                    id: npg,
                    cpr: datos.PG_CPR || '',
                    nmpr: datos.PR_DENO || datos.PG_NMPR || '',
                    doc: datos.PG_DTO || '',
                    fec: datos.PG_FEC || '',
                    vto: datos.PG_VTO || '',
                    importe: Math.round(impo * 100) / 100
                };

                $('#pg_codigo').val(npg);
                $('#pg_proveedor').val((pagoSeleccionado.cpr ? pagoSeleccionado.cpr + ' — ' : '') + pagoSeleccionado.nmpr);
                $('#pg_documento').val(pagoSeleccionado.doc);
                $('#pg_importe').val(pagoSeleccionado.importe.toFixed(2)).focus();
                return;
            }

            if (typeof originalEscribirDatos === 'function') {
                originalEscribirDatos(datos, entidad, campos_clave_ajena, campos_a_mostrar);
            }
        };

        // Restaurar estado inicial
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'transferencias') {
            var datosPrev = JSON.parse(sessionStorage.formulario_obj);
            sessionStorage.removeItem('origen');
            poblarFormularioXt(datosPrev);
        } else {
            pagosRemesa = parsearPagosRawXt($('#XT_PAG').val());
            renderTablaPagos();
            if ($.trim($('#id').val()) !== '') {
                sessionStorage.accion = 'actualizar';
                cargarInfoExtraXt();
            } else {
                if ($.trim($('#XT_FEC').val()) === '') {
                    $('#XT_FEC').val(fechaHoyXtStr());
                }
            }
        }

        @if (!empty($valor_inicial) && !old('id'))
            cargarXtPorId("{{ addslashes($valor_inicial) }}");
        @endif

        // Filtro dinámico del buscador de pagos según el tipo seleccionado
        function actualizarFiltroBuscadorPago() {
            var tipo = $('#XT_TIPO').val();
            var preguntas = 'PG_EST|=|N' + (tipo ? ',PG_TIPO|=|' + tipo : '');
            $('#btn-buscar-pago').attr('data-preguntas', preguntas).data('preguntas', preguntas);
            actualizarResumenXt();
        }
        actualizarFiltroBuscadorPago();
        $('#XT_TIPO').on('change', actualizarFiltroBuscadorPago);

        $('#XT_FEC').on('change', function () {
            renderTablaPagos();
        });

        $('#btn-clear-banco').on('click', function () {
            $('#XT_BCO, #BA_DENO, #BA_IBAN, #BA_CUEN').val('');
            actualizarResumenXt();
        });

        // Añadir pago manual
        $('#btn-add-pago').on('click', function () {
            var cod = $.trim($('#pg_codigo').val());
            if (cod === '' || !pagoSeleccionado) {
                mostrarAlertaXt('warning', 'Seleccione primero un pago pendiente con la lupa.');
                return;
            }
            for (var i = 0; i < pagosRemesa.length; i++) {
                if (pagosRemesa[i].id === cod) {
                    mostrarAlertaXt('warning', 'El pago ' + escXt(cod) + ' ya figura en la remesa.');
                    return;
                }
            }
            var impo = parseFloat($('#pg_importe').val());
            if (isNaN(impo)) impo = pagoSeleccionado.importe || 0;
            pagoSeleccionado.doc = $.trim($('#pg_documento').val()).substring(0, 14);
            pagoSeleccionado.importe = Math.round(impo * 100) / 100;

            pagosRemesa.push(pagoSeleccionado);
            pagoSeleccionado = null;
            $('#pg_codigo, #pg_proveedor, #pg_documento, #pg_importe').val('');
            renderTablaPagos();
        });

        // Edición inline de documento/importe y borrado de fila
        $('#tbody-pagos-remesa').on('input change', '.inp-pg-doc', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && pagosRemesa[idx]) {
                pagosRemesa[idx].doc = $(this).val().substring(0, 14);
                sincronizarHiddenPagos();
            }
        }).on('input change', '.inp-pg-impo', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && pagosRemesa[idx]) {
                pagosRemesa[idx].importe = Math.round((parseFloat($(this).val()) || 0) * 100) / 100;
                actualizarResumenXt();
            }
        }).on('click', '.btn-del-pago', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx)) {
                pagosRemesa.splice(idx, 1);
                renderTablaPagos();
            }
        });

        $('#btn-limpiar-pagos').on('click', function () {
            if (!pagosRemesa.length) return;
            if (confirm('¿Desea vaciar todos los pagos de la remesa?')) {
                pagosRemesa = [];
                renderTablaPagos();
            }
        });

        // Generar Pagos Pendientes (a_genera en transferencias_client.py)
        $('#btn-generar-pagos').on('click', function () {
            var tipo = $('#XT_TIPO').val();
            var fecha = $.trim($('#XT_FEC').val());
            if (tipo === '' || fecha === '') {
                mostrarAlertaXt('warning', 'Debe indicar la fecha y el tipo de documentos de la remesa.');
                return;
            }
            if (pagosRemesa.length > 0) {
                mostrarAlertaXt('warning', 'Ya existen pagos en la remesa. Vacíe la lista antes de generar automáticamente.');
                return;
            }

            var $btn = $(this);
            $btn.prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '/transferencias/pagos_pendientes',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: {
                    XT_TIPO: tipo,
                    XT_FEC: fecha
                },
                success: function (resp) {
                    if (!resp || !resp.ok) {
                        mostrarAlertaXt('danger', (resp && resp.error) || 'No se pudieron consultar los pagos pendientes.');
                        return;
                    }
                    var lista = resp.pagos || [];
                    if (!lista.length) {
                        mostrarAlertaXt('info', 'No se han encontrado pagos pendientes (estado N) de tipo "' + escXt(tipo) + '" emitidos hasta ' + escXt(fecha) + '.');
                        return;
                    }

                    pagosRemesa = lista.map(function (p) {
                        return {
                            id: p.id,
                            cpr: p.PG_CPR || '',
                            nmpr: p.PG_NMPR || '',
                            doc: p.PG_DTO || '',
                            fec: p.PG_FEC || '',
                            vto: p.PG_VTO || '',
                            importe: parseFloat(p.PG_IMPO) || 0
                        };
                    });
                    renderTablaPagos();
                    mostrarAlertaXt('success', 'Se han cargado ' + pagosRemesa.length + ' pago(s) pendiente(s).');
                },
                error: function () {
                    mostrarAlertaXt('danger', 'Error al consultar los pagos pendientes.');
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });

        // Imprimir Remesa
        $('#btn-imprimir-xt').on('click', abrirVistaImprimibleXt);

        actualizarResumenXt();
    });
</script>

@include('layouts.formulario_busqueda')
@include('layouts.exportar-sepa-xml')
@endsection
