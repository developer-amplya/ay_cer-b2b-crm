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
    .conta-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        margin-left: 6px;
        vertical-align: middle;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    #form-remesas .gs-card-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 18px 20px;
        margin-top: 10px;
    }
    #form-remesas .gs-row {
        margin-bottom: 12px;
    }
    #form-remesas .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-remesas .gs-field label .asterisco {
        color: #dc2626;
        margin-right: 2px;
    }
    #form-remesas .gs-field .form-control {
        width: 100%;
        height: 32px;
        padding: 4px 10px;
        font-size: 13px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        box-shadow: none;
    }
    #form-remesas .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.14);
    }
    #form-remesas .gs-field .form-control[readonly] {
        background-color: #fafaf9;
        color: #57534e;
    }
    #form-remesas .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    #form-remesas .gs-fk-group .gs-fk-code {
        width: 72px;
        flex: 0 0 72px;
        text-align: center;
        font-weight: 600;
    }
    #form-remesas .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
    }
    #form-remesas .gs-fk-group .in-form-btn {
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
    #form-remesas .gs-fk-group .in-form-btn:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    #form-remesas .gs-fk-group .in-form-btn.btn-clear {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }
    #form-remesas .gs-fk-group .in-form-btn.btn-clear:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    #form-remesas .gs-cuadro-group {
        border: 1px solid #fed7aa;
        background: #fffbf5;
        border-radius: 6px;
        padding: 14px 16px 10px 16px;
        margin-bottom: 14px;
    }
    #form-remesas .gs-cuadro-title {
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
    #form-remesas .gs-summary-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    #form-remesas .gs-kpi-chip {
        flex: 1 1 150px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        padding: 8px 12px;
    }
    #form-remesas .gs-kpi-chip .kpi-lbl {
        font-size: 11px;
        color: #78716c;
        font-weight: 600;
        text-transform: uppercase;
    }
    #form-remesas .gs-kpi-chip .kpi-val {
        font-size: 16px;
        font-weight: 700;
        color: #9a3412;
        margin-top: 2px;
    }
    #form-remesas .gs-kpi-chip.kpi-neto {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    #form-remesas .gs-kpi-chip.kpi-neto .kpi-val {
        color: #166534;
    }
    #tabla-cobros-remesa th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        border-bottom: 2px solid #fed7aa;
        white-space: nowrap;
    }
    #tabla-cobros-remesa td {
        font-size: 13px;
        vertical-align: middle !important;
    }
    #tabla-cobros-remesa tfoot td {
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
        width: 112px;
        height: 28px;
        padding: 2px 8px;
        font-size: 13px;
        text-align: right;
        border: 1px solid #d6d3d1;
        border-radius: 4px;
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
    .link-cobro {
        color: #c2410c;
        font-weight: 700;
        text-decoration: none;
    }
    .link-cobro:hover {
        text-decoration: underline;
        color: #9a3412;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">
        <span>Tesorería <span class="glyphicon glyphicon-menu-right"></span> Remesas Cobros</span>
        <span class="header-info-pill" id="lbl-cabecera-remesa">
            {{ old('id') ? ('Remesa nº ' . old('id') . (old('BA_DENO') ? ' — ' . old('BA_DENO') : '')) : 'Nueva Remesa / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Remesas -->
    <form method="POST" class="form-horizontal" id="form-remesas" data-entidad="remesas" onsubmit="return validarEnvioRemesa();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- Borrar -->
            <a id="teclado-borrar" class="borrar-remesas btn btn-custom btn-custom-red" onClick="return confirmarBorradoRemesa();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- Buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Remesas (rm_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="remesas" data-campos-mostrar="id,RM_FEC,RM_NMBC,RM_TIPO,RM_TTT,RM_GFIN" data-campos-cabecera="Nº Remesa, Fecha Remesa, Nombre Banco, Tipo Remesa, Total Remesa, Gastos Financieros">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- Nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="remesas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Guardar -->
            <button type="submit" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="remesas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Imprimir Remesa -->
            <button type="button" id="btn-imprimir-remesa" class="btn btn-custom btn-custom-blue" title="Vista imprimible de la relación de remesa">
                <i class="glyphicon glyphicon-print"></i> Imprimir Remesa
            </button>

            <!-- Ayuda -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')
        <div id="alert_remesas" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Campo oculto sincronizado con la tabla RM_COB -->
        <input type="hidden" id="RM_COB" name="RM_COB" value="{{ old('RM_COB', '[]') }}">
        <input type="hidden" id="BA_CUEN" name="BA_CUEN" value="{{ old('BA_CUEN') }}">

        <div class="gs-card-panel">

            <!-- Resumen KPI -->
            <div class="gs-summary-strip">
                <div class="gs-kpi-chip">
                    <div class="kpi-lbl">Cobros Incluidos</div>
                    <div class="kpi-val" id="kpi-num-cobros">0</div>
                </div>
                <div class="gs-kpi-chip">
                    <div class="kpi-lbl">Total Remesa</div>
                    <div class="kpi-val" id="kpi-total-remesa">0,00 €</div>
                </div>
                <div class="gs-kpi-chip">
                    <div class="kpi-lbl">Gastos Financieros</div>
                    <div class="kpi-val" id="kpi-gastos">0,00 €</div>
                </div>
                <div class="gs-kpi-chip kpi-neto">
                    <div class="kpi-lbl">Importe Neto</div>
                    <div class="kpi-val" id="kpi-neto">0,00 €</div>
                </div>
            </div>

            <!-- Bloque Datos Generales de la Remesa -->
            <div class="gs-cuadro-group">
                <div class="gs-cuadro-title">
                    <span><i class="glyphicon glyphicon-briefcase"></i> Datos de la Remesa</span>
                </div>

                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="id">Nº Remesa</label>
                        <input type="text" id="id" name="id" class="form-control" maxlength="6" value="{{ old('id') }}" readonly="readonly" placeholder="Automático">
                    </div>

                    <div class="col-sm-6 gs-field">
                        <label for="RM_BCO"><span class="asterisco">(*)</span> Banco</label>
                        <div class="gs-fk-group">
                            <input type="text" id="RM_BCO" name="RM_BCO" class="form-control gs-fk-code" maxlength="2" value="{{ old('RM_BCO') }}" required="required" placeholder="CdB">
                            <input type="text" id="BA_DENO" name="BA_DENO" class="form-control gs-fk-deno" value="{{ old('BA_DENO') }}" readonly="readonly" placeholder="Seleccione banco...">
                            <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar banco" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-cabecera="Código, Nombre Banco, Teléfono, Email, IBAN Bancario" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" class="in-form-btn crear-clave-ajena" title="Nuevo banco" data-entidad="bancos" data-formulario="form-remesas" data-clave-ajena="RM_BCO">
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
                        <label for="RM_FEC"><span class="asterisco">(*)</span> Fecha Remesa</label>
                        <div class="calendario">
                            <input type="text" id="RM_FEC" name="RM_FEC" class="form-control" value="{{ old('RM_FEC') }}" required="required" placeholder="dd/mm/aaaa">
                        </div>
                    </div>

                    <div class="col-sm-3 gs-field">
                        <label for="RM_TIPO"><span class="asterisco">(*)</span> Tipo Documentos</label>
                        <select id="RM_TIPO" name="RM_TIPO" class="form-control" required="required">
                            <option value="C" {{ old('RM_TIPO', 'T') == 'C' ? 'selected' : '' }}>C - Efectivo</option>
                            <option value="J" {{ old('RM_TIPO', 'T') == 'J' ? 'selected' : '' }}>J - Tarjeta Crédito</option>
                            <option value="T" {{ old('RM_TIPO', 'T') == 'T' ? 'selected' : '' }}>T - Talón</option>
                            <option value="E" {{ old('RM_TIPO', 'T') == 'E' ? 'selected' : '' }}>E - Efecto</option>
                            <option value="L" {{ old('RM_TIPO', 'T') == 'L' ? 'selected' : '' }}>L - Letra Cambio</option>
                            <option value="P" {{ old('RM_TIPO', 'T') == 'P' ? 'selected' : '' }}>P - Pagaré</option>
                            <option value="R" {{ old('RM_TIPO', 'T') == 'R' ? 'selected' : '' }}>R - Recibo</option>
                            <option value="X" {{ old('RM_TIPO', 'T') == 'X' ? 'selected' : '' }}>X - Transferencia</option>
                            <option value="O" {{ old('RM_TIPO', 'T') == 'O' ? 'selected' : '' }}>O - Otros</option>
                        </select>
                    </div>

                    <div class="col-sm-3 gs-field">
                        <label for="RM_GFIN">Gastos Financieros (€)</label>
                        <div class="gs-fk-group">
                            <input type="number" step="0.01" id="RM_GFIN" name="RM_GFIN" class="form-control" style="text-align:right;" value="{{ old('RM_GFIN', '0.00') }}">
                            <button type="button" id="btn-calcular-gfin" class="in-form-btn" title="Recalcular gastos financieros según condiciones del banco (a_CALCULA)">
                                <i class="glyphicon glyphicon-refresh"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="RM_TTT">Total Remesa (€)</label>
                        <input type="number" step="0.01" id="RM_TTT" name="RM_TTT" class="form-control" style="text-align:right; font-weight:700;" value="{{ old('RM_TTT', '0.00') }}" readonly="readonly">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="RM_CON">Contabilizada?</label>
                        <input type="text" id="RM_CON" name="RM_CON" class="form-control" style="text-align:center; font-weight:700;" maxlength="1" value="{{ old('RM_CON') }}" readonly="readonly" placeholder="No">
                    </div>
                </div>
            </div>

            <!-- Bloque Cobros Cancelados con Remesa (RM_COB) -->
            <div class="gs-cuadro-group" style="margin-bottom:0;">
                <div class="gs-cuadro-title">
                    <span><i class="glyphicon glyphicon-list-alt"></i> Cobros Cancelados con Remesa</span>
                    <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                        <button type="button" id="btn-generar-cobros" class="gs-btn-mini" title="Busca cobros en cartera elegibles según tipo y fecha (a_genera)">
                            <i class="glyphicon glyphicon-flash"></i> Generar Cobros Pendientes
                        </button>
                        <button type="button" id="btn-limpiar-cobros" class="gs-btn-mini-danger" title="Vaciar todos los cobros de la remesa">
                            <i class="glyphicon glyphicon-trash"></i> Vaciar
                        </button>
                    </div>
                </div>

                <!-- Barra de alta manual de un cobro -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="cb_codigo">Nº Cobro</label>
                        <div class="gs-fk-group">
                            <input type="text" id="cb_codigo" class="form-control" maxlength="6" placeholder="Nº Cobro" readonly="readonly">
                            <button type="button" id="btn-buscar-cobro" class="in-form-btn buscar-clave-ajena" title="Buscar cobro en cartera (cb_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="cobros" data-campos-mostrar="id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO" data-campos-cabecera="Nº Cobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro" data-preguntas="CB_EST|=|S" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-4 gs-field">
                        <label for="cb_cliente">Cliente</label>
                        <input type="text" id="cb_cliente" class="form-control" readonly="readonly" placeholder="Seleccione un cobro con la lupa...">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="cb_vto">Vencimiento</label>
                        <input type="text" id="cb_vto" class="form-control" readonly="readonly" placeholder="dd/mm/aaaa">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="cb_importe">Importe (€)</label>
                        <input type="number" id="cb_importe" step="0.01" class="form-control" style="text-align:right;" placeholder="0.00">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label>&nbsp;</label>
                        <button type="button" id="btn-add-cobro" class="btn btn-custom btn-custom-blue" style="width:100%; height:32px; padding:4px 10px; float:none;">
                            <i class="glyphicon glyphicon-plus"></i> Añadir
                        </button>
                    </div>
                </div>

                <!-- Tabla de 7 columnas reales de remesas.json -->
                <div class="table-responsive" style="margin-top:8px;">
                    <table class="table table-bordered table-hover" id="tabla-cobros-remesa" style="margin-bottom:0; background:#fff;">
                        <thead>
                            <tr>
                                <th style="width:95px;">Nº Cobro</th>
                                <th style="width:75px;">CodCli</th>
                                <th>Nombre Cliente</th>
                                <th style="width:100px;">Emisión</th>
                                <th style="width:100px;">Vencimiento</th>
                                <th style="width:65px; text-align:right;">Días</th>
                                <th style="width:140px; text-align:right;">Importe Remesado</th>
                                <th style="width:65px; text-align:center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-cobros-remesa">
                            <tr>
                                <td colspan="8" class="text-center text-muted" style="padding:18px;">
                                    Sin cobros asignados. Use «Generar Cobros Pendientes» o busque cobros manualmente.
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-right">Total Remesa (<span id="ft-count-cobros">0</span> cobros):</td>
                                <td class="text-right" id="ft-total-remesa">0,00 €</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>

        <!-- Metadatos para compatibilidad con scripts.js -->
        <input type="hidden" data-entidad="remesas" data-campos="id,RM_BCO,BA_DENO,BA_IBAN,BA_CUEN,RM_FEC,RM_GFIN,RM_TTT,RM_CON" data-campos-boleanos="" data-campos-select="RM_TIPO" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RM_BCO,BA_DENO,BA_IBAN,BA_CUEN">
        <input type="hidden" data-entidad="cobros" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|cb_codigo,CB_IMPO|cb_importe">

    </form>
</div>

<script>
    var cobrosRemesa = [];
    var cobroSeleccionado = null;
    var bancoCondiciones = { BA_LDTO: [], BA_COND: [] };

    var TIPOS_REMESA = {
        'C': 'Efectivo',
        'J': 'Tarjeta Crédito',
        'T': 'Talón',
        'E': 'Efecto',
        'L': 'Letra Cambio',
        'P': 'Pagaré',
        'R': 'Recibo',
        'X': 'Transferencia',
        'O': 'Otros'
    };

    function fmtEurRem(n) {
        var val = parseFloat(n);
        if (isNaN(val)) val = 0;
        return val.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    }

    function escapeHtmlRem(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function mostrarAlertaRemesa(tipo, mensaje) {
        var $al = $('#alert_remesas');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje + '<button type="button" class="close" onclick="$(\'#alert_remesas\').hide();">&times;</button>')
           .show();
    }

    function fechaHoyRemStr() {
        var d = new Date();
        var dd = ('0' + d.getDate()).slice(-2);
        var mm = ('0' + (d.getMonth() + 1)).slice(-2);
        return dd + '/' + mm + '/' + d.getFullYear();
    }

    function parsearFechaEs(str) {
        var m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec($.trim(String(str || '')));
        if (!m) return null;
        return new Date(parseInt(m[3], 10), parseInt(m[2], 10) - 1, parseInt(m[1], 10));
    }

    function calcularDias(fechaVtoStr, fechaRemStr) {
        var dVto = parsearFechaEs(fechaVtoStr);
        var dRem = parsearFechaEs(fechaRemStr);
        if (!dVto || !dRem) return 0;
        return Math.round((dVto.getTime() - dRem.getTime()) / 86400000);
    }

    function sincronizarHiddenCobros() {
        var payload = [];
        for (var i = 0; i < cobrosRemesa.length; i++) {
            var c = cobrosRemesa[i];
            if (c.id) {
                payload.push({ c0: c.id, c1: Math.round((parseFloat(c.importe) || 0) * 100) / 100 });
            }
        }
        $('#RM_COB').val(JSON.stringify(payload));
    }

    /**
     * Calcula gastos financieros según a_CALCULA de remesas_client.py (BA_LDTO y BA_COND).
     */
    function calcularGastosFinancieros() {
        var fechaRem = $('#RM_FEC').val();
        var tipoDoc = $('#RM_TIPO').val();
        var lnaDto = Array.isArray(bancoCondiciones.BA_LDTO) ? bancoCondiciones.BA_LDTO : [];
        var comis = Array.isArray(bancoCondiciones.BA_COND) ? bancoCondiciones.BA_COND : [];

        var cfin = 0;
        for (var i = 0; i < cobrosRemesa.length; i++) {
            var c = cobrosRemesa[i];
            var impo = parseFloat(c.importe) || 0;
            var dias = calcularDias(c.vto, fechaRem);

            var pInteres = 0;
            for (var j = 0; j < lnaDto.length; j++) {
                var tramo = lnaDto[j];
                if (Array.isArray(tramo) && tramo.length >= 2) {
                    var di = parseFloat(tramo[0]) || 0;
                    var porcen = parseFloat(tramo[1]) || 0;
                    if (dias > di) {
                        pInteres = porcen;
                        break;
                    }
                }
            }
            if (dias > 0 && pInteres > 0) {
                cfin += (dias * pInteres * impo / 36000.0);
            }

            for (var k = 0; k < comis.length; k++) {
                var cm = comis[k];
                if (Array.isArray(cm) && cm.length >= 4 && String(cm[0]) === String(tipoDoc)) {
                    var pcomis = parseFloat(cm[1]) || 0;
                    var comi = parseFloat(cm[2]) || 0;
                    var mini = parseFloat(cm[3]) || 0;
                    cfin += (impo * pcomis / 100.0) + comi + mini;
                    break;
                }
            }
        }
        cfin = Math.round(cfin * 100) / 100;
        $('#RM_GFIN').val(cfin.toFixed(2));
        actualizarResumenRemesa();
    }

    function actualizarResumenRemesa() {
        var total = 0;
        for (var i = 0; i < cobrosRemesa.length; i++) {
            total += parseFloat(cobrosRemesa[i].importe) || 0;
        }
        total = Math.round(total * 100) / 100;

        var gfin = parseFloat($('#RM_GFIN').val());
        if (isNaN(gfin)) gfin = 0;
        gfin = Math.round(gfin * 100) / 100;

        var neto = Math.round((total - gfin) * 100) / 100;

        $('#RM_TTT').val(total.toFixed(2));
        $('#kpi-num-cobros').text(cobrosRemesa.length);
        $('#kpi-total-remesa').text(fmtEurRem(total));
        $('#kpi-gastos').text(fmtEurRem(gfin));
        $('#kpi-neto').text(fmtEurRem(neto));
        $('#ft-count-cobros').text(cobrosRemesa.length);
        $('#ft-total-remesa').text(fmtEurRem(total));

        var idVal = $.trim($('#id').val());
        var bcoDeno = $.trim($('#BA_DENO').val());
        var conVal = $.trim($('#RM_CON').val());

        if (idVal !== '') {
            var html = 'Remesa nº ' + escapeHtmlRem(idVal);
            if (bcoDeno !== '') html += ' — ' + escapeHtmlRem(bcoDeno);
            html += ' · ' + fmtEurRem(total);
            if (conVal === 'S') {
                html += '<span class="conta-badge">Contabilizada</span>';
            }
            $('#lbl-cabecera-remesa').html(html);
            $('.borrar-remesas').attr('href', '/borrar_en_remesas/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-remesa').text('Nueva Remesa / Sin selección');
            $('.borrar-remesas').attr('href', '#');
        }

        $('#form-remesas').attr('action', '/' + (sessionStorage.accion || 'insertar') + '_en_remesas');
        sincronizarHiddenCobros();
    }

    function renderTablaCobros() {
        var $tb = $('#tbody-cobros-remesa');
        $tb.empty();

        if (!cobrosRemesa.length) {
            $tb.html('<tr><td colspan="8" class="text-center text-muted" style="padding:18px;">Sin cobros asignados. Use «Generar Cobros Pendientes» o busque cobros manualmente.</td></tr>');
            actualizarResumenRemesa();
            return;
        }

        var fechaRem = $('#RM_FEC').val();
        for (var i = 0; i < cobrosRemesa.length; i++) {
            var c = cobrosRemesa[i];
            var dias = calcularDias(c.vto, fechaRem);
            var tr = '<tr>'
                + '<td><a class="link-cobro" href="/cobros?id=' + encodeURIComponent(c.id) + '" target="_blank" title="Abrir cobro en Cartera Cobros">' + escapeHtmlRem(c.id) + '</a></td>'
                + '<td>' + escapeHtmlRem(c.ccl || '—') + '</td>'
                + '<td>' + escapeHtmlRem(c.nmcl || '—') + '</td>'
                + '<td>' + escapeHtmlRem(c.fec || '—') + '</td>'
                + '<td>' + escapeHtmlRem(c.vto || '—') + '</td>'
                + '<td class="text-right">' + (c.vto ? dias : '—') + '</td>'
                + '<td class="text-right"><input type="number" step="0.01" class="gs-inline-input inp-cb-impo" data-idx="' + i + '" value="' + (parseFloat(c.importe) || 0).toFixed(2) + '"></td>'
                + '<td class="text-center"><button type="button" class="gs-btn-mini-danger btn-del-cobro" data-idx="' + i + '" title="Quitar cobro"><i class="glyphicon glyphicon-trash"></i></button></td>'
                + '</tr>';
            $tb.append(tr);
        }

        actualizarResumenRemesa();
    }

    function parsearCobrosRaw(raw) {
        var arr = raw;
        if (typeof raw === 'string') {
            try { arr = JSON.parse(raw); } catch (e) { arr = []; }
        }
        if (!Array.isArray(arr)) return [];

        var res = [];
        for (var i = 0; i < arr.length; i++) {
            var item = arr[i];
            if (!item) continue;
            var id = '', ccl = '', nmcl = '', fec = '', vto = '', importe = 0;
            if (Array.isArray(item)) {
                id = $.trim(String(item[0] || ''));
                // ws-web set_clave_ajena inserta CB_CCL en pos 1 -> [ncb, CB_CCL, impo]
                if (item.length >= 3) {
                    ccl = $.trim(String(item[1] || ''));
                    importe = parseFloat(item[2]) || 0;
                } else {
                    importe = parseFloat(item[1]) || 0;
                }
            } else if (typeof item === 'object') {
                id = $.trim(String(item.c0 || item.id || item.cobro || ''));
                ccl = item.ccl || item.CB_CCL || '';
                nmcl = item.nmcl || item.CB_NMCL || '';
                fec = item.fec || item.CB_FEC || '';
                vto = item.vto || item.CB_VTO || '';
                importe = parseFloat(item.c1 !== undefined ? item.c1 : (item.importe !== undefined ? item.importe : 0)) || 0;
            }
            if (id !== '') {
                res.push({
                    id: id,
                    ccl: ccl,
                    nmcl: nmcl,
                    fec: fec,
                    vto: vto,
                    importe: Math.round(importe * 100) / 100
                });
            }
        }
        return res;
    }

    function cargarInfoExtraRemesa(recalcularGastos) {
        var ids = cobrosRemesa.map(function (c) { return c.id; });
        var rmBco = $.trim($('#RM_BCO').val());
        if (!ids.length && rmBco === '') return;

        $.ajax({
            type: 'POST',
            url: '/remesas/info_extra',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                cobros: JSON.stringify(ids),
                RM_BCO: rmBco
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
                    bancoCondiciones.BA_LDTO = resp.banco.BA_LDTO || [];
                    bancoCondiciones.BA_COND = resp.banco.BA_COND || [];
                }

                if (resp.cobros) {
                    var cambio = false;
                    for (var i = 0; i < cobrosRemesa.length; i++) {
                        var det = resp.cobros[cobrosRemesa[i].id];
                        if (det) {
                            cobrosRemesa[i].ccl = det.CB_CCL || cobrosRemesa[i].ccl;
                            cobrosRemesa[i].nmcl = det.CB_NMCL || '';
                            cobrosRemesa[i].fec = det.CB_FEC || '';
                            cobrosRemesa[i].vto = det.CB_VTO || '';
                            cambio = true;
                        }
                    }
                    if (cambio) renderTablaCobros();
                }

                if (recalcularGastos) {
                    calcularGastosFinancieros();
                } else {
                    actualizarResumenRemesa();
                }
            }
        });
    }

    function poblarFormularioRemesa(reg) {
        if (!reg || typeof reg !== 'object') return;

        $('#id').val(reg.id || '');
        $('#RM_BCO').val(reg.RM_BCO || '');
        $('#BA_DENO').val(reg.BA_DENO || reg.RM_NMBC || '');
        $('#BA_IBAN').val(reg.BA_IBAN || reg.BA_CUEN || '');
        $('#BA_CUEN').val(reg.BA_CUEN || '');
        $('#RM_FEC').val(reg.RM_FEC || '');
        $('#RM_TIPO').val(reg.RM_TIPO || 'T');
        $('#RM_GFIN').val(reg.RM_GFIN !== undefined && reg.RM_GFIN !== '' ? parseFloat(reg.RM_GFIN).toFixed(2) : '0.00');
        $('#RM_TTT').val(reg.RM_TTT !== undefined && reg.RM_TTT !== '' ? parseFloat(reg.RM_TTT).toFixed(2) : '0.00');
        $('#RM_CON').val(reg.RM_CON || '');

        cobrosRemesa = parsearCobrosRaw(reg.RM_COB || []);
        renderTablaCobros();
        cargarInfoExtraRemesa(false);
    }

    function validarEnvioRemesa() {
        sincronizarHiddenCobros();
        if ($.trim($('#RM_BCO').val()) === '') {
            mostrarAlertaRemesa('danger', 'Debe seleccionar un banco antes de guardar la remesa.');
            return false;
        }
        if ($.trim($('#RM_FEC').val()) === '') {
            mostrarAlertaRemesa('danger', 'Debe indicar la fecha de la remesa.');
            return false;
        }
        if (!confirm('¿Desea guardar los datos de esta remesa?')) {
            return false;
        }
        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    function confirmarBorradoRemesa() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaRemesa('warning', 'Seleccione primero una remesa existente para poder eliminarla.');
            return false;
        }
        if ($.trim($('#RM_CON').val()) === 'S') {
            mostrarAlertaRemesa('danger', 'No puede eliminar esta remesa porque ya está contabilizada.');
            return false;
        }
        return confirm('¿Desea eliminar la remesa nº ' + idVal + '? Los cobros incluidos volverán a estado "En cartera".');
    }

    function cargarRemesaPorId(id) {
        if (!id) return;
        $.ajax({
            type: 'POST',
            url: '/obtener_registro/remesas/' + encodeURIComponent(id),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (data) {
                if (data && data.registro && data.registro.id) {
                    sessionStorage.accion = 'actualizar';
                    poblarFormularioRemesa(data.registro);
                }
            }
        });
    }

    function abrirVistaImprimibleRemesa() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaRemesa('warning', 'Debe guardar o seleccionar una remesa antes de imprimirla.');
            return;
        }
        var tipoTxt = TIPOS_REMESA[$('#RM_TIPO').val()] || $('#RM_TIPO').val();
        var fechaRem = $('#RM_FEC').val();
        var total = parseFloat($('#RM_TTT').val()) || 0;
        var gfin = parseFloat($('#RM_GFIN').val()) || 0;
        var neto = total - gfin;

        var filas = '';
        for (var i = 0; i < cobrosRemesa.length; i++) {
            var c = cobrosRemesa[i];
            var dias = calcularDias(c.vto, fechaRem);
            filas += '<tr>'
                + '<td>' + escapeHtmlRem(c.id) + '</td>'
                + '<td>' + escapeHtmlRem(c.ccl || '') + '</td>'
                + '<td>' + escapeHtmlRem(c.nmcl || '') + '</td>'
                + '<td>' + escapeHtmlRem(c.fec || '') + '</td>'
                + '<td>' + escapeHtmlRem(c.vto || '') + '</td>'
                + '<td style="text-align:right;">' + (c.vto ? dias : '') + '</td>'
                + '<td style="text-align:right;">' + fmtEurRem(c.importe) + '</td>'
                + '</tr>';
        }

        var w = window.open('', '_blank', 'width=920,height=680');
        w.document.write('<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Remesa ' + escapeHtmlRem(idVal) + '</title>'
            + '<style>body{font-family:Arial,sans-serif;color:#1e293b;margin:28px;} .head{display:flex;justify-content:space-between;border-bottom:3px solid #ea580c;padding-bottom:12px;margin-bottom:18px;}'
            + 'h1{margin:0;font-size:20px;color:#9a3412;} .box{border:1px solid #fed7aa;background:#fffbf5;border-radius:6px;padding:12px 16px;margin-bottom:16px;font-size:13px;line-height:1.6;}'
            + 'table{width:100%;border-collapse:collapse;margin-top:8px;} th,td{border:1px solid #e2e8f0;padding:7px;font-size:12px;} th{background:#fff7ed;color:#9a3412;text-align:left;}'
            + '.totales{margin-top:16px;text-align:right;font-size:14px;line-height:1.7;} .neto{font-size:18px;font-weight:700;color:#9a3412;}'
            + '.no-print{margin-top:20px;text-align:right;} @media print{.no-print{display:none;}}</style></head><body>'
            + '<div class="head"><div><h1>REMESA DE COBROS</h1><div style="font-size:13px;color:#57534e;margin-top:4px;">Tipo: ' + escapeHtmlRem(tipoTxt) + ' · ' + cobrosRemesa.length + ' documento(s)</div></div>'
            + '<div style="text-align:right;font-size:13px;"><div><strong>Nº Remesa:</strong> ' + escapeHtmlRem(idVal) + '</div><div><strong>Fecha Remesa:</strong> ' + escapeHtmlRem(fechaRem) + '</div></div></div>'
            + '<div class="box"><div><strong>Banco:</strong> ' + escapeHtmlRem($('#RM_BCO').val()) + ' — ' + escapeHtmlRem($('#BA_DENO').val()) + '</div>'
            + '<div><strong>Cuenta / IBAN:</strong> ' + escapeHtmlRem($('#BA_IBAN').val() || '—') + '</div></div>'
            + '<table><thead><tr><th>Nº Cobro</th><th>CodCli</th><th>Cliente</th><th>Emisión</th><th>Vencimiento</th><th style="text-align:right;">Días</th><th style="text-align:right;">Importe</th></tr></thead><tbody>'
            + (filas || '<tr><td colspan="7" style="text-align:center;">Sin cobros incluidos</td></tr>')
            + '</tbody></table>'
            + '<div class="totales"><div><strong>Total Remesa:</strong> ' + fmtEurRem(total) + '</div>'
            + '<div><strong>Gastos Financieros:</strong> ' + fmtEurRem(gfin) + '</div>'
            + '<div class="neto">Importe Neto: ' + fmtEurRem(neto) + '</div></div>'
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

        sessionStorage.entidad = 'remesas';
        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
        @if (session()->get('accion'))
            sessionStorage.accion = "{{ session()->get('accion') }}";
            <?php session()->forget('accion'); ?>
        @endif

        // Envolver escribirDatos para remesas, bancos y cobros
        var originalEscribirDatos = window.escribirDatos;
        window.escribirDatos = function (datos, entidad, campos_clave_ajena, campos_a_mostrar) {
            if (entidad === 'remesas') {
                poblarFormularioRemesa(datos);
                return;
            }
            if (entidad === 'bancos') {
                $('#RM_BCO').val(datos.id || '');
                $('#BA_DENO').val(datos.BA_DENO || '');
                $('#BA_IBAN').val(datos.BA_IBAN || datos.BA_CUEN || '');
                $('#BA_CUEN').val(datos.BA_CUEN || '');
                cargarInfoExtraRemesa(cobrosRemesa.length > 0);
                return;
            }
            if (entidad === 'cobros') {
                var ncb = $.trim(String(datos.id || ''));
                var tipoRem = $('#RM_TIPO').val();
                var tipoCb = $.trim(String(datos.CB_TIPO || ''));
                var estCb = $.trim(String(datos.CB_EST || ''));
                var nrmCb = $.trim(String(datos.CB_NRM || ''));

                // Validaciones a_compu_cobro de remesas_client.py
                if (tipoRem && tipoCb && tipoCb !== tipoRem) {
                    mostrarAlertaRemesa('danger', 'El cobro ' + escapeHtmlRem(ncb) + ' es de tipo "' + escapeHtmlRem(tipoCb) + '", debe ser de tipo "' + escapeHtmlRem(tipoRem) + '".');
                    return;
                }
                if (estCb === 'R' || nrmCb !== '') {
                    mostrarAlertaRemesa('danger', 'El cobro ' + escapeHtmlRem(ncb) + ' ya está incluido en otra remesa' + (nrmCb ? ' (nº ' + escapeHtmlRem(nrmCb) + ')' : '') + '.');
                    return;
                }
                if (estCb && estCb !== 'S') {
                    mostrarAlertaRemesa('danger', 'Imposible remesar el cobro ' + escapeHtmlRem(ncb) + ' con estado "' + escapeHtmlRem(estCb) + '" (debe estar en estado S - En cartera).');
                    return;
                }
                for (var i = 0; i < cobrosRemesa.length; i++) {
                    if (cobrosRemesa[i].id === ncb) {
                        mostrarAlertaRemesa('warning', 'El cobro ' + escapeHtmlRem(ncb) + ' ya está incluido en esta remesa.');
                        return;
                    }
                }

                var impo = parseFloat(datos.CB_IMPO);
                if (isNaN(impo)) impo = 0;

                cobroSeleccionado = {
                    id: ncb,
                    ccl: datos.CB_CCL || '',
                    nmcl: datos.CL_DENO || datos.CB_NMCL || '',
                    fec: datos.CB_FEC || '',
                    vto: datos.CB_VTO || '',
                    importe: Math.round(impo * 100) / 100
                };

                $('#cb_codigo').val(ncb);
                $('#cb_cliente').val((cobroSeleccionado.ccl ? cobroSeleccionado.ccl + ' — ' : '') + cobroSeleccionado.nmcl);
                $('#cb_vto').val(cobroSeleccionado.vto);
                $('#cb_importe').val(cobroSeleccionado.importe.toFixed(2)).focus();
                return;
            }

            if (typeof originalEscribirDatos === 'function') {
                originalEscribirDatos(datos, entidad, campos_clave_ajena, campos_a_mostrar);
            }
        };

        // Restaurar si se vuelve de crear banco FK
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'remesas') {
            var datosPrev = JSON.parse(sessionStorage.formulario_obj);
            sessionStorage.removeItem('origen');
            poblarFormularioRemesa(datosPrev);
        } else {
            cobrosRemesa = parsearCobrosRaw($('#RM_COB').val());
            renderTablaCobros();
            if ($.trim($('#id').val()) !== '') {
                sessionStorage.accion = 'actualizar';
                cargarInfoExtraRemesa(false);
            } else {
                if ($.trim($('#RM_FEC').val()) === '') {
                    $('#RM_FEC').val(fechaHoyRemStr());
                }
            }
        }

        // Autocarga por parámetro ?id=
        @if (!empty($valor_inicial) && !old('id'))
            cargarRemesaPorId("{{ addslashes($valor_inicial) }}");
        @endif

        // Actualizar preguntas del buscador de cobros según el tipo seleccionado
        function actualizarFiltroBuscadorCobro() {
            var tipo = $('#RM_TIPO').val();
            var preguntas = 'CB_EST|=|S' + (tipo ? ',CB_TIPO|=|' + tipo : '');
            $('#btn-buscar-cobro').attr('data-preguntas', preguntas).data('preguntas', preguntas);
        }
        actualizarFiltroBuscadorCobro();
        $('#RM_TIPO').on('change', actualizarFiltroBuscadorCobro);

        // Recalcular días al cambiar fecha remesa, y resumen al editar gastos
        $('#RM_FEC').on('change', function () {
            renderTablaCobros();
        });
        $('#RM_GFIN').on('input change', actualizarResumenRemesa);

        // Limpiar banco
        $('#btn-clear-banco').on('click', function () {
            $('#RM_BCO, #BA_DENO, #BA_IBAN, #BA_CUEN').val('');
            bancoCondiciones = { BA_LDTO: [], BA_COND: [] };
            actualizarResumenRemesa();
        });

        // Recalcular gastos financieros (a_CALCULA)
        $('#btn-calcular-gfin').on('click', function () {
            if ($.trim($('#RM_BCO').val()) === '') {
                mostrarAlertaRemesa('warning', 'Seleccione primero un banco para aplicar sus condiciones financieras.');
                return;
            }
            cargarInfoExtraRemesa(true);
        });

        // Añadir cobro manual
        $('#btn-add-cobro').on('click', function () {
            var cod = $.trim($('#cb_codigo').val());
            if (cod === '' || !cobroSeleccionado) {
                mostrarAlertaRemesa('warning', 'Seleccione primero un cobro en cartera con la lupa.');
                return;
            }
            for (var i = 0; i < cobrosRemesa.length; i++) {
                if (cobrosRemesa[i].id === cod) {
                    mostrarAlertaRemesa('warning', 'El cobro ' + escapeHtmlRem(cod) + ' ya figura en la remesa.');
                    return;
                }
            }
            var impo = parseFloat($('#cb_importe').val());
            if (isNaN(impo)) impo = cobroSeleccionado.importe || 0;
            cobroSeleccionado.importe = Math.round(impo * 100) / 100;

            cobrosRemesa.push(cobroSeleccionado);
            cobroSeleccionado = null;
            $('#cb_codigo, #cb_cliente, #cb_vto, #cb_importe').val('');
            renderTablaCobros();
            if ($.trim($('#RM_BCO').val()) !== '') {
                calcularGastosFinancieros();
            }
        });

        // Editar importe inline o quitar cobro
        $('#tbody-cobros-remesa').on('input change', '.inp-cb-impo', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && cobrosRemesa[idx]) {
                cobrosRemesa[idx].importe = Math.round((parseFloat($(this).val()) || 0) * 100) / 100;
                actualizarResumenRemesa();
            }
        });

        $('#tbody-cobros-remesa').on('click', '.btn-del-cobro', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx)) {
                cobrosRemesa.splice(idx, 1);
                renderTablaCobros();
                if ($.trim($('#RM_BCO').val()) !== '') {
                    calcularGastosFinancieros();
                }
            }
        });

        $('#btn-limpiar-cobros').on('click', function () {
            if (!cobrosRemesa.length) return;
            if (confirm('¿Desea vaciar todos los cobros de la remesa?')) {
                cobrosRemesa = [];
                renderTablaCobros();
                $('#RM_GFIN').val('0.00');
                actualizarResumenRemesa();
            }
        });

        // Generar cobros pendientes automáticamente (a_genera en remesas_client.py)
        $('#btn-generar-cobros').on('click', function () {
            var tipo = $('#RM_TIPO').val();
            var fecha = $.trim($('#RM_FEC').val());
            if (tipo === '' || fecha === '') {
                mostrarAlertaRemesa('warning', 'Debe indicar la fecha y el tipo de documentos de la remesa.');
                return;
            }
            if (cobrosRemesa.length > 0) {
                mostrarAlertaRemesa('warning', 'Ya existen cobros en la remesa. Vacíe la lista antes de generar automáticamente.');
                return;
            }

            var dias = 0;
            if (tipo === 'P' || tipo === 'R' || tipo === 'L') {
                var respDias = prompt('Indique el número de días sobre la fecha de remesa para incluir vencimientos (0 = hasta fecha de remesa):', '0');
                if (respDias === null) return;
                dias = parseInt(respDias, 10);
                if (isNaN(dias)) dias = 0;
            }

            var $btn = $(this);
            $btn.prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '/remesas/cobros_pendientes',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: {
                    RM_TIPO: tipo,
                    RM_FEC: fecha,
                    dias: dias
                },
                success: function (resp) {
                    if (!resp || !resp.ok) {
                        mostrarAlertaRemesa('danger', (resp && resp.error) || 'No se pudieron consultar los cobros pendientes.');
                        return;
                    }
                    var lista = resp.cobros || [];
                    if (!lista.length) {
                        mostrarAlertaRemesa('info', 'No se han encontrado cobros en cartera de tipo "' + escapeHtmlRem(tipo) + '" con vencimiento hasta ' + escapeHtmlRem(resp.fecha_limite || fecha) + '.');
                        return;
                    }

                    cobrosRemesa = lista.map(function (c) {
                        return {
                            id: c.id,
                            ccl: c.CB_CCL || '',
                            nmcl: c.CB_NMCL || '',
                            fec: c.CB_FEC || '',
                            vto: c.CB_VTO || '',
                            importe: parseFloat(c.CB_IMPO) || 0
                        };
                    });
                    renderTablaCobros();
                    if ($.trim($('#RM_BCO').val()) !== '') {
                        cargarInfoExtraRemesa(true);
                    }
                    mostrarAlertaRemesa('success', 'Se han cargado ' + cobrosRemesa.length + ' cobro(s) en cartera con vencimiento hasta ' + escapeHtmlRem(resp.fecha_limite || fecha) + '.');
                },
                error: function () {
                    mostrarAlertaRemesa('danger', 'Error al consultar los cobros pendientes.');
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });

        // Imprimir Remesa
        $('#btn-imprimir-remesa').on('click', abrirVistaImprimibleRemesa);

        actualizarResumenRemesa();
    });
</script>

@include('layouts.formulario_busqueda')
@endsection
