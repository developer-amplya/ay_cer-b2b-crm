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
    .estado-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        margin-left: 6px;
        vertical-align: middle;
    }
    .estado-N { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .estado-P { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .estado-E { background: #e0f2fe; color: #075985; border: 1px solid #7dd3fc; }
    .estado-F { background: #ede9fe; color: #5b21b6; border: 1px solid #c4b5fd; }
    .estado-A { background: #ffedd5; color: #9a3412; border: 1px solid #fdba74; }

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
        padding: 8px 15px;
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

    #form-pagos .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
    }
    #form-pagos .gs-row {
        margin-bottom: 12px;
    }
    #form-pagos .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-pagos .gs-field label .asterisco {
        color: #dc2626;
        margin-right: 2px;
    }
    #form-pagos .gs-field .form-control {
        width: 100%;
        height: 32px;
        padding: 4px 10px;
        font-size: 13px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        box-shadow: none;
    }
    #form-pagos .gs-field textarea.form-control {
        height: auto;
        min-height: 68px;
        resize: vertical;
    }
    #form-pagos .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.14);
    }
    #form-pagos .gs-field .form-control[readonly] {
        background-color: #fafaf9;
        color: #57534e;
    }
    #form-pagos .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    #form-pagos .gs-fk-group .gs-fk-code {
        width: 76px;
        flex: 0 0 76px;
        text-align: center;
        font-weight: 600;
    }
    #form-pagos .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
    }
    #form-pagos .gs-fk-group .in-form-btn {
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
    #form-pagos .gs-fk-group .in-form-btn:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    #form-pagos .gs-fk-group .in-form-btn.btn-clear {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }
    #form-pagos .gs-fk-group .in-form-btn.btn-clear:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    #form-pagos .gs-cuadro-group {
        border: 1px solid #fed7aa;
        background: #fffbf5;
        border-radius: 6px;
        padding: 14px 16px 10px 16px;
        margin-bottom: 14px;
    }
    #form-pagos .gs-cuadro-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #c2410c;
        margin-bottom: 10px;
        border-bottom: 1px solid #fed7aa;
        padding-bottom: 5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    #form-pagos .gs-summary-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    #form-pagos .gs-kpi-chip {
        flex: 1 1 150px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        padding: 8px 12px;
    }
    #form-pagos .gs-kpi-chip .kpi-lbl {
        font-size: 11px;
        color: #78716c;
        font-weight: 600;
        text-transform: uppercase;
    }
    #form-pagos .gs-kpi-chip .kpi-val {
        font-size: 16px;
        font-weight: 700;
        color: #9a3412;
        margin-top: 2px;
    }
    #form-pagos .gs-kpi-chip.kpi-ok {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    #form-pagos .gs-kpi-chip.kpi-ok .kpi-val { color: #166534; }
    #form-pagos .gs-kpi-chip.kpi-warn {
        background: #fef2f2;
        border-color: #fecaca;
    }
    #form-pagos .gs-kpi-chip.kpi-warn .kpi-val { color: #991b1b; }

    .gs-table-amber th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        border-bottom: 2px solid #fed7aa;
        white-space: nowrap;
    }
    .gs-table-amber td {
        font-size: 13px;
        vertical-align: middle !important;
    }
    .gs-table-amber tfoot td {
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
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">
        <span>Tesorería <span class="glyphicon glyphicon-menu-right"></span> Cartera Pagos</span>
        <span class="header-info-pill" id="lbl-cabecera-pago">
            {{ old('id') ? ('Pago nº ' . old('id') . (old('PR_DENO') ? ' — ' . old('PR_DENO') : '')) : 'Nuevo Pago / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Pagos -->
    <form method="POST" class="form-horizontal" id="form-pagos" data-entidad="pagos" onsubmit="return validarEnvioPago();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- Borrar -->
            <a id="teclado-borrar" class="borrar-pagos btn btn-custom btn-custom-red" onClick="return confirmarBorradoPago();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- Buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Pagos (pg_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pagos" data-campos-mostrar="id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO" data-campos-cabecera="Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- Nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="pagos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Guardar -->
            <button type="submit" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="pagos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Previsión de Pagos (pendientes N) -->
            <button type="button" id="teclado-prevision-pagos" class="buscar-btn btn btn-custom btn-custom-blue" title="Pagos pendientes (estado N) ordenados por banco y vencimiento" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pagos" data-campos-mostrar="id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO,PG_BAN" data-campos-cabecera="Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe, Banco" data-preguntas="PG_EST|=|N" data-orden="[PG_BAN PG_VTO]">
                <i class="glyphicon glyphicon-calendar"></i> <u>P</u>revisión Pagos
            </button>

            <!-- Imprimir -->
            <button type="button" id="btn-imprimir-pago" class="btn btn-custom btn-custom-blue" title="Vista imprimible del documento de pago">
                <i class="glyphicon glyphicon-print"></i> Imprimir
            </button>

            <!-- Ayuda -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')
        <div id="alert_pagos" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Campos ocultos sincronizados -->
        <input type="hidden" id="PR_TIV" name="PR_TIV" value="{{ old('PR_TIV') }}">
        <input type="hidden" id="PG_ALM" name="PG_ALM" value="{{ old('PG_ALM') }}">
        <input type="hidden" id="BA_CUEN" name="BA_CUEN" value="{{ old('BA_CUEN') }}">
        <input type="hidden" id="PG_FRAS" name="PG_FRAS" value="{{ old('PG_FRAS', '[]') }}">
        <input type="hidden" id="PG_LSPD" name="PG_LSPD" value="{{ old('PG_LSPD', '[]') }}">
        <input type="hidden" id="PG_LSAC" name="PG_LSAC" value="{{ old('PG_LSAC', '[]') }}">
        <input type="hidden" id="PG_LSLQ" name="PG_LSLQ" value="{{ old('PG_LSLQ', '[]') }}">

        <!-- Pestañas -->
        <ul class="nav nav-tabs gs-tabs" id="tabs">
            <li class="active"><a href="#tab-general" data-toggle="tab"><i class="glyphicon glyphicon-euro"></i> General y Situación</a></li>
            <li><a href="#tab-facturas" data-toggle="tab"><i class="glyphicon glyphicon-list-alt"></i> Facturas Canceladas <span class="badge" id="badge-num-fras" style="background:#ea580c; margin-left:4px;">0</span></a></li>
            <li><a href="#tab-entregas" data-toggle="tab"><i class="glyphicon glyphicon-transfer"></i> Entregas y Liquidaciones <span class="badge" id="badge-num-entregas" style="background:#78716c; margin-left:4px;">0</span></a></li>
            <li><a href="#tab-masivos" data-toggle="tab"><i class="glyphicon glyphicon-check"></i> Cambios Masivos</a></li>
        </ul>

        <div class="tab-content gs-panel-body">

            <!-- TAB 1: GENERAL Y SITUACIÓN -->
            <div id="tab-general" class="tab-pane fade in active">

                <!-- Resumen de importes -->
                <div class="gs-summary-strip">
                    <div class="gs-kpi-chip">
                        <div class="kpi-lbl">Importe Pago</div>
                        <div class="kpi-val" id="kpi-importe">0,00 €</div>
                    </div>
                    <div class="gs-kpi-chip">
                        <div class="kpi-lbl">Facturas Canceladas</div>
                        <div class="kpi-val" id="kpi-fras">0,00 €</div>
                    </div>
                    <div class="gs-kpi-chip">
                        <div class="kpi-lbl">Entregas / Liq.</div>
                        <div class="kpi-val" id="kpi-entregas">0,00 €</div>
                    </div>
                    <div class="gs-kpi-chip kpi-ok" id="kpi-box-dif">
                        <div class="kpi-lbl">Diferencia / Anticipo</div>
                        <div class="kpi-val" id="kpi-diferencia">0,00 €</div>
                    </div>
                </div>

                <!-- Bloque Datos del Pago y Proveedor -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-user"></i> Identificación del Pago y Proveedor</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="id">Nº Pago</label>
                            <input type="text" id="id" name="id" class="form-control" maxlength="6" value="{{ old('id') }}" readonly="readonly" placeholder="Automático">
                        </div>

                        <div class="col-sm-6 gs-field">
                            <label for="PG_CPR"><span class="asterisco">(*)</span> Proveedor</label>
                            <div class="gs-fk-group">
                                <input type="text" id="PG_CPR" name="PG_CPR" class="form-control gs-fk-code" maxlength="5" value="{{ old('PG_CPR') }}" required="required" placeholder="Cód.">
                                <input type="text" id="PR_DENO" name="PR_DENO" class="form-control gs-fk-deno" value="{{ old('PR_DENO') }}" readonly="readonly" placeholder="Seleccione proveedor...">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar proveedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO,PR_DOM,PR_POB,PR_EMA,PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn crear-clave-ajena" title="Nuevo proveedor" data-entidad="proveedores" data-formulario="form-pagos" data-clave-ajena="PG_CPR">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-clear gs-clear-fk" data-clear="proveedores" title="Limpiar proveedor">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="PR_POB">Población</label>
                            <input type="text" id="PR_POB" name="PR_POB" class="form-control" value="{{ old('PR_POB') }}" readonly="readonly">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="PR_TEL">Teléfono</label>
                            <input type="text" id="PR_TEL" name="PR_TEL" class="form-control" value="{{ old('PR_TEL') }}" readonly="readonly">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field calendario-wrap">
                            <label for="PG_FEC"><span class="asterisco">(*)</span> F. Emisión</label>
                            <div class="calendario">
                                <input type="text" id="PG_FEC" name="PG_FEC" class="form-control" value="{{ old('PG_FEC') }}" required="required" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field calendario-wrap">
                            <label for="PG_VTO">Fecha Vto.</label>
                            <div class="calendario">
                                <input type="text" id="PG_VTO" name="PG_VTO" class="form-control" value="{{ old('PG_VTO') }}" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="PG_TIPO"><span class="asterisco">(*)</span> Tipo Documento</label>
                            <select id="PG_TIPO" name="PG_TIPO" class="form-control" required="required">
                                <option value="C" {{ old('PG_TIPO', 'X') == 'C' ? 'selected' : '' }}>C - Efectivo</option>
                                <option value="J" {{ old('PG_TIPO', 'X') == 'J' ? 'selected' : '' }}>J - Tarjeta Crédito</option>
                                <option value="T" {{ old('PG_TIPO', 'X') == 'T' ? 'selected' : '' }}>T - Talón</option>
                                <option value="E" {{ old('PG_TIPO', 'X') == 'E' ? 'selected' : '' }}>E - Efecto</option>
                                <option value="L" {{ old('PG_TIPO', 'X') == 'L' ? 'selected' : '' }}>L - Letra Cambio</option>
                                <option value="P" {{ old('PG_TIPO', 'X') == 'P' ? 'selected' : '' }}>P - Pagaré</option>
                                <option value="R" {{ old('PG_TIPO', 'X') == 'R' ? 'selected' : '' }}>R - Recibo</option>
                                <option value="X" {{ old('PG_TIPO', 'X') == 'X' ? 'selected' : '' }}>X - Transferencia</option>
                                <option value="M" {{ old('PG_TIPO', 'X') == 'M' ? 'selected' : '' }}>M - Confirming</option>
                                <option value="O" {{ old('PG_TIPO', 'X') == 'O' ? 'selected' : '' }}>O - Otros</option>
                            </select>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="PG_DTO">Nº Documento</label>
                            <input type="text" id="PG_DTO" name="PG_DTO" class="form-control" maxlength="14" value="{{ old('PG_DTO') }}" placeholder="Nº pagaré, talón...">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="PG_IMPO"><span class="asterisco">(*)</span> Importe Pago (€)</label>
                            <input type="number" id="PG_IMPO" name="PG_IMPO" step="0.01" class="form-control" style="font-weight:700; text-align:right;" value="{{ old('PG_IMPO') }}" placeholder="0.00">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="PG_BAN">Nuestro Banco</label>
                            <div class="gs-fk-group">
                                <input type="text" id="PG_BAN" name="PG_BAN" class="form-control gs-fk-code" maxlength="2" value="{{ old('PG_BAN') }}" placeholder="CdB">
                                <input type="text" id="BA_DENO" name="BA_DENO" class="form-control gs-fk-deno" value="{{ old('BA_DENO') }}" readonly="readonly" placeholder="Seleccione nuestro banco...">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar banco" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-cabecera="CdB, Nombre Banco, Teléfono, Email, IBAN" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn crear-clave-ajena" title="Nuevo banco" data-entidad="bancos" data-formulario="form-pagos" data-clave-ajena="PG_BAN">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-clear gs-clear-fk" data-clear="bancos" title="Limpiar banco">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="BA_IBAN">Cuenta / IBAN</label>
                            <input type="text" id="BA_IBAN" name="BA_IBAN" class="form-control" value="{{ old('BA_IBAN') }}" readonly="readonly">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="PG_OBR">Proyecto / Obra</label>
                            <div class="gs-fk-group">
                                <input type="text" id="PG_OBR" name="PG_OBR" class="form-control gs-fk-code" maxlength="5" value="{{ old('PG_OBR') }}" placeholder="Obra">
                                <input type="text" id="OB_DENO" name="OB_DENO" class="form-control gs-fk-deno" value="{{ old('OB_DENO') }}" readonly="readonly" placeholder="Sin obra">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar obra" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="obras" data-campos-mostrar="id,OB_DENO,OB_CCL,OB_EST" data-campos-cabecera="Cód. Obra, Denominación, Cliente, Estado" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-clear gs-clear-fk" data-clear="obras" title="Limpiar obra">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloque Situación del Pago y Contabilidad -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-briefcase"></i> Situación, Remesa y Contabilidad</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="PG_EST"><span class="asterisco">(*)</span> Estado</label>
                            <select id="PG_EST" name="PG_EST" class="form-control" required="required">
                                <option value="N" {{ old('PG_EST', 'N') == 'N' ? 'selected' : '' }}>N - No pagado</option>
                                <option value="P" {{ old('PG_EST', 'N') == 'P' ? 'selected' : '' }}>P - Pagado</option>
                                <option value="E" {{ old('PG_EST', 'N') == 'E' ? 'selected' : '' }}>E - Enviado</option>
                                <option value="F" {{ old('PG_EST', 'N') == 'F' ? 'selected' : '' }}>F - Tarjeta</option>
                                <option value="A" {{ old('PG_EST', 'N') == 'A' ? 'selected' : '' }}>A - Giro</option>
                            </select>
                        </div>

                        <div class="col-sm-2 gs-field calendario-wrap">
                            <label for="PG_FENV">Fecha Envío</label>
                            <div class="calendario">
                                <input type="text" id="PG_FENV" name="PG_FENV" class="form-control" value="{{ old('PG_FENV') }}" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field calendario-wrap">
                            <label for="PG_FPG">Fecha Pagado</label>
                            <div class="calendario">
                                <input type="text" id="PG_FPG" name="PG_FPG" class="form-control" value="{{ old('PG_FPG') }}" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="PG_NRM">Nº Remesa</label>
                            <input type="text" id="PG_NRM" name="PG_NRM" class="form-control" maxlength="5" value="{{ old('PG_NRM') }}" readonly="readonly">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="PG_GFIN">Gastos Finan. (€)</label>
                            <input type="number" id="PG_GFIN" name="PG_GFIN" step="0.01" class="form-control" style="text-align:right;" value="{{ old('PG_GFIN') }}" placeholder="0.00">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="PG_CON" title="Contabilizado pago?">Contabilizado?</label>
                            <div class="gs-fk-group">
                                <input type="text" id="PG_CON" name="PG_CON" class="form-control" style="text-align:center; font-weight:700;" maxlength="1" value="{{ old('PG_CON') }}" readonly="readonly">
                                <button type="button" id="btn-reset-conta" class="in-form-btn" title="Desmarcar estado contable (a_cambia_estado_contable)">
                                    <i class="glyphicon glyphicon-refresh"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-9 gs-field">
                            <label for="PG_OBS">Observaciones</label>
                            <textarea id="PG_OBS" name="PG_OBS" class="form-control" rows="2" placeholder="Observaciones del pago...">{{ old('PG_OBS') }}</textarea>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="PG_USU">Usuario Creación</label>
                            <input type="text" id="PG_USU" name="PG_USU" class="form-control" value="{{ old('PG_USU') }}" readonly="readonly">
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 2: FACTURAS CANCELADAS (PG_FRAS) -->
            <div id="tab-facturas" class="tab-pane fade">

                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-file"></i> Facturas Recibidas Canceladas</span>
                        <div>
                            <button type="button" id="btn-generar-pendientes" class="gs-btn-mini" title="Busca facturas pendientes del proveedor (a_genera)">
                                <i class="glyphicon glyphicon-flash"></i> Generar Facturas Pendientes
                            </button>
                            <button type="button" id="btn-limpiar-facturas" class="gs-btn-mini-danger" style="margin-left:4px;" title="Vaciar todas las facturas canceladas">
                                <i class="glyphicon glyphicon-trash"></i> Vaciar
                            </button>
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="fra_codigo">Nº Fra.</label>
                            <div class="gs-fk-group">
                                <input type="text" id="fra_codigo" class="form-control" maxlength="7" placeholder="Nº Fra" readonly="readonly">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar factura recibida (fr_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="facturas-r" data-campos-mostrar="id,FR_ALM,FR_FEC,FR_SUFA,FR_CPR,FR_NMPR,FR_TTT,FR_PTE" data-campos-cabecera="Nº Fra, Alm, Fecha Fra, Su Factura, Proveedor, Nombre Proveedor, Total, Pendiente Pago" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="fra_fecha">Fecha Fra.</label>
                            <input type="text" id="fra_fecha" class="form-control" readonly="readonly" placeholder="dd/mm/aaaa">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="fra_sufa">Su Factura</label>
                            <input type="text" id="fra_sufa" class="form-control" readonly="readonly">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="fra_pendiente">Pte. Pago (€)</label>
                            <input type="text" id="fra_pendiente" class="form-control" style="text-align:right;" readonly="readonly" placeholder="0.00">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="fra_importe">Importe Pago (€)</label>
                            <input type="number" id="fra_importe" step="0.01" class="form-control" style="text-align:right;" placeholder="0.00">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label>&nbsp;</label>
                            <button type="button" id="btn-add-factura" class="btn btn-custom btn-custom-blue" style="width:100%; height:32px; padding:4px 10px; float:none;">
                                <i class="glyphicon glyphicon-plus"></i> Añadir
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive" style="margin-top:8px;">
                        <table class="table table-bordered table-hover gs-table-amber" id="tabla-fras-canceladas" style="margin-bottom:0; background:#fff;">
                            <thead>
                                <tr>
                                    <th style="width:110px;">Nº Fra.</th>
                                    <th style="width:110px;">Fecha Fra.</th>
                                    <th>Su Factura</th>
                                    <th style="width:140px; text-align:right;">Pte. Pago (€)</th>
                                    <th style="width:160px; text-align:right;">Importe Pago (€)</th>
                                    <th style="width:70px; text-align:center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-fras-canceladas">
                                <tr><td colspan="6" class="text-center text-muted" style="padding:16px;">Sin facturas canceladas.</td></tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right">Totales:</td>
                                    <td class="text-right" id="ft-fras-pte">0,00 €</td>
                                    <td class="text-right" id="ft-fras-impo">0,00 €</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>

            <!-- TAB 3: ENTREGAS A CUENTA Y LIQUIDACIONES (PG_LSPD, PG_LSAC, PG_LSLQ) -->
            <div id="tab-entregas" class="tab-pane fade">

                <!-- 1. Entregas a Cuenta sobre Pedidos (PG_LSPD) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-shopping-cart"></i> Entregas a Cuenta — Pedidos a Proveedor (PG_LSPD)</span>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="ped_codigo">Nº Pedido</label>
                            <div class="gs-fk-group">
                                <input type="text" id="ped_codigo" class="form-control" placeholder="Nº Pedido" readonly="readonly">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar pedido proveedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pedidos_pr" data-campos-mostrar="id,PP_FEC,PP_CPR,PP_NMPR,PP_TTT" data-campos-cabecera="Nº Pedido, Fecha, Proveedor, Nombre Proveedor, Total" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="ped_fecha">Fecha</label>
                            <input type="text" id="ped_fecha" class="form-control" readonly="readonly">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="ped_total">Total Pedido (€)</label>
                            <input type="text" id="ped_total" class="form-control" style="text-align:right;" readonly="readonly">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="ped_importe">Entrega (€)</label>
                            <input type="number" id="ped_importe" step="0.01" class="form-control" style="text-align:right;" placeholder="0.00">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label>&nbsp;</label>
                            <button type="button" id="btn-add-pedido" class="btn btn-custom btn-custom-blue" style="width:100%; height:32px; padding:4px 10px; float:none;">
                                <i class="glyphicon glyphicon-plus"></i> Añadir
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover gs-table-amber" style="margin-bottom:0; background:#fff;">
                            <thead>
                                <tr>
                                    <th style="width:130px;">Nº Pedido</th>
                                    <th style="width:120px;">Fecha</th>
                                    <th style="text-align:right;">Total Pedido (€)</th>
                                    <th style="width:160px; text-align:right;">Importe Entrega (€)</th>
                                    <th style="width:70px; text-align:center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-pedidos">
                                <tr><td colspan="5" class="text-center text-muted">Sin entregas sobre pedidos.</td></tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right">Total Entregas Pedidos:</td>
                                    <td class="text-right" id="ft-ped-impo">0,00 €</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- 2. Entregas a Cuenta sobre Albaranes (PG_LSAC) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-inbox"></i> Entregas a Cuenta — Albaranes de Compra (PG_LSAC)</span>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="alb_codigo">Nº Albarán</label>
                            <div class="gs-fk-group">
                                <input type="text" id="alb_codigo" class="form-control" placeholder="Nº Albarán" readonly="readonly">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar albarán compra" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="alb-compra" data-campos-mostrar="id,AC_FEC,AC_CPR,AC_NMPR,AC_TTT" data-campos-cabecera="Nº Albarán, Fecha, Proveedor, Nombre Proveedor, Total" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="alb_fecha">Fecha</label>
                            <input type="text" id="alb_fecha" class="form-control" readonly="readonly">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="alb_total">Total Albarán (€)</label>
                            <input type="text" id="alb_total" class="form-control" style="text-align:right;" readonly="readonly">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="alb_importe">Entrega (€)</label>
                            <input type="number" id="alb_importe" step="0.01" class="form-control" style="text-align:right;" placeholder="0.00">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label>&nbsp;</label>
                            <button type="button" id="btn-add-albaran" class="btn btn-custom btn-custom-blue" style="width:100%; height:32px; padding:4px 10px; float:none;">
                                <i class="glyphicon glyphicon-plus"></i> Añadir
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover gs-table-amber" style="margin-bottom:0; background:#fff;">
                            <thead>
                                <tr>
                                    <th style="width:130px;">Nº Albarán</th>
                                    <th style="width:120px;">Fecha</th>
                                    <th style="text-align:right;">Total Albarán (€)</th>
                                    <th style="width:160px; text-align:right;">Importe Entrega (€)</th>
                                    <th style="width:70px; text-align:center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-albaranes">
                                <tr><td colspan="5" class="text-center text-muted">Sin entregas sobre albaranes.</td></tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right">Total Entregas Albaranes:</td>
                                    <td class="text-right" id="ft-alb-impo">0,00 €</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- 3. Liquidaciones Canceladas (PG_LSLQ) -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-list"></i> Liquidaciones Canceladas (PG_LSLQ)</span>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="liq_codigo">Nº Liquidación</label>
                            <div class="gs-fk-group">
                                <input type="text" id="liq_codigo" class="form-control" placeholder="Nº Liq." readonly="readonly">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar liquidación" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="liquidaciones" data-campos-mostrar="id,LQ_FEC,LQ_TTT,LQ_PTE" data-campos-cabecera="Nº Liq., Fecha, Total, Pendiente" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="liq_fecha">Fecha Liq.</label>
                            <input type="text" id="liq_fecha" class="form-control" readonly="readonly">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="liq_pte">Pte. Pago (€)</label>
                            <input type="text" id="liq_pte" class="form-control" style="text-align:right;" readonly="readonly">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="liq_importe">Importe Pago (€)</label>
                            <input type="number" id="liq_importe" step="0.01" class="form-control" style="text-align:right;" placeholder="0.00">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label>&nbsp;</label>
                            <button type="button" id="btn-add-liquidacion" class="btn btn-custom btn-custom-blue" style="width:100%; height:32px; padding:4px 10px; float:none;">
                                <i class="glyphicon glyphicon-plus"></i> Añadir
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover gs-table-amber" style="margin-bottom:0; background:#fff;">
                            <thead>
                                <tr>
                                    <th style="width:130px;">Nº Liq.</th>
                                    <th style="width:120px;">Fecha Liq.</th>
                                    <th style="text-align:right;">Pte. Pago (€)</th>
                                    <th style="width:160px; text-align:right;">Importe Pago (€)</th>
                                    <th style="width:70px; text-align:center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-liquidaciones">
                                <tr><td colspan="5" class="text-center text-muted">Sin liquidaciones canceladas.</td></tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-right">Totales:</td>
                                    <td class="text-right" id="ft-liq-pte">0,00 €</td>
                                    <td class="text-right" id="ft-liq-impo">0,00 €</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>

            <!-- TAB 4: CAMBIOS MASIVOS (Panel P4 / a_set_fecha_pago) -->
            <div id="tab-masivos" class="tab-pane fade">

                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-check"></i> Cambio Masivo de Fecha y Estado a Pagado (P)</span>
                        <button type="button" id="btn-cargar-masivos" class="gs-btn-mini">
                            <i class="glyphicon glyphicon-refresh"></i> Cargar Pagos Pendientes (N / E)
                        </button>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-4 gs-field">
                            <label for="masivo_filtro">Filtrar por nº pago o proveedor</label>
                            <input type="text" id="masivo_filtro" class="form-control" placeholder="Buscar en la tabla...">
                        </div>

                        <div class="col-sm-3 gs-field calendario-wrap">
                            <label for="masivo_fecha">Fecha de Pago a aplicar</label>
                            <div class="calendario">
                                <input type="text" id="masivo_fecha" class="form-control" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-5 gs-field">
                            <label>&nbsp;</label>
                            <button type="button" id="btn-aplicar-masivo" class="btn btn-custom btn-custom-blue" style="height:32px; padding:4px 14px; float:none;">
                                <i class="glyphicon glyphicon-ok"></i> Marcar seleccionados como Pagados (P)
                            </button>
                            <span id="lbl-masivo-sel" style="margin-left:10px; font-size:12px; font-weight:600; color:#9a3412;">0 seleccionados</span>
                        </div>
                    </div>

                    <div id="res-masivo" class="alert" style="display:none; margin-bottom:10px;"></div>

                    <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                        <table class="table table-bordered table-hover gs-table-amber" style="margin-bottom:0; background:#fff;">
                            <thead>
                                <tr>
                                    <th style="width:36px; text-align:center;"><input type="checkbox" id="chk-masivo-all"></th>
                                    <th style="width:85px;">Nº Pago</th>
                                    <th style="width:75px;">CodPrv</th>
                                    <th>Nombre Proveedor</th>
                                    <th style="width:95px;">Emisión</th>
                                    <th style="width:95px;">Vencimiento</th>
                                    <th style="width:55px; text-align:center;">Tipo</th>
                                    <th style="width:55px; text-align:center;">Est.</th>
                                    <th style="width:120px; text-align:right;">Importe</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-masivos">
                                <tr>
                                    <td colspan="9" class="text-center text-muted" style="padding:18px;">
                                        Pulse «Cargar Pagos Pendientes (N / E)» para listar los pagos modificables.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

        <!-- Metadatos para compatibilidad con scripts.js -->
        <input type="hidden" data-entidad="pagos" data-campos="id,PG_DTO,PG_CPR,PR_DENO,PR_POB,PR_TEL,PR_TIV,PG_FEC,PG_VTO,PG_TIPO,PG_BAN,BA_DENO,BA_IBAN,BA_CUEN,PG_NRM,PG_IMPO,PG_FENV,PG_FPG,PG_OBR,OB_DENO,PG_GFIN,PG_CON,PG_USU,PG_ALM" data-campos-boleanos="" data-campos-select="PG_TIPO,PG_EST" data-campos-grid="" data-campos-textarea="PG_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PG_CPR,PR_DENO,PR_POB,PR_TEL,PR_TIV">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PG_BAN,BA_DENO,BA_IBAN,BA_CUEN">
        <input type="hidden" data-entidad="obras" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PG_OBR,OB_DENO">
        <input type="hidden" data-entidad="facturas-r" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|fra_codigo,FR_FEC|fra_fecha,FR_SUFA|fra_sufa,FR_PTE|fra_pendiente">
        <input type="hidden" data-entidad="pedidos_pr" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|ped_codigo,PP_FEC|ped_fecha,PP_TTT|ped_total">
        <input type="hidden" data-entidad="alb-compra" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|alb_codigo,AC_FEC|alb_fecha,AC_TTT|alb_total">
        <input type="hidden" data-entidad="liquidaciones" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|liq_codigo,LQ_FEC|liq_fecha,LQ_PTE|liq_pte">

    </form>
</div>

<script>
    var frasPagos = [];
    var pedsPagos = [];
    var albsPagos = [];
    var liqsPagos = [];
    var pagosMasivoLista = [];

    var fraSel = null;
    var pedSel = null;
    var albSel = null;
    var liqSel = null;

    var ESTADOS_PAGO = {
        'N': 'No pagado',
        'P': 'Pagado',
        'E': 'Enviado',
        'F': 'Tarjeta',
        'A': 'Giro'
    };

    var TIPOS_PAGO = {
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

    function fmtEurPg(n) {
        var val = parseFloat(n);
        if (isNaN(val)) val = 0;
        return val.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    }

    function escPg(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function mostrarAlertaPago(tipo, mensaje) {
        var $al = $('#alert_pagos');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje + '<button type="button" class="close" onclick="$(\'#alert_pagos\').hide();">&times;</button>')
           .show();
    }

    function fechaHoyPgStr() {
        var d = new Date();
        var dd = ('0' + d.getDate()).slice(-2);
        var mm = ('0' + (d.getMonth() + 1)).slice(-2);
        return dd + '/' + mm + '/' + d.getFullYear();
    }

    function listaATextoPg(val) {
        if (Array.isArray(val)) {
            return val.map(function (el) {
                if (el && typeof el === 'object' && el.c0 !== undefined) return String(el.c0);
                return String(el || '');
            }).join('\n');
        }
        return val ? String(val) : '';
    }

    function serializarGridPg(arr) {
        var out = [];
        for (var i = 0; i < arr.length; i++) {
            var it = arr[i];
            if (it.codigo && Math.abs(parseFloat(it.importe) || 0) > 0.0001) {
                out.push({ c0: it.codigo, c1: Math.round((parseFloat(it.importe) || 0) * 100) / 100 });
            }
        }
        return JSON.stringify(out);
    }

    function parsearGridRawPg(raw) {
        var arr = raw;
        if (typeof raw === 'string') {
            try { arr = JSON.parse(raw); } catch (e) { arr = []; }
        }
        if (!Array.isArray(arr)) return [];

        var res = [];
        for (var i = 0; i < arr.length; i++) {
            var it = arr[i];
            if (!it) continue;
            var codigo = '', importe = 0;
            if (Array.isArray(it)) {
                codigo = $.trim(String(it[0] || ''));
                importe = it.length >= 3 ? (parseFloat(it[2]) || 0) : (parseFloat(it[1]) || 0);
            } else if (typeof it === 'object') {
                codigo = $.trim(String(it.c0 || it.codigo || ''));
                importe = parseFloat(it.c1 !== undefined ? it.c1 : (it.importe !== undefined ? it.importe : 0)) || 0;
            }
            if (codigo !== '') {
                res.push({
                    codigo: codigo,
                    fecha: it.fecha || '',
                    sufa: it.sufa || '',
                    total: it.total !== undefined ? it.total : null,
                    pendiente: it.pendiente !== undefined ? it.pendiente : null,
                    importe: Math.round(importe * 100) / 100
                });
            }
        }
        return res;
    }

    function actualizarResumenPago() {
        var impo = parseFloat($('#PG_IMPO').val());
        if (isNaN(impo)) impo = 0;

        var totFras = 0, totFrasPte = 0;
        for (var i = 0; i < frasPagos.length; i++) {
            totFras += parseFloat(frasPagos[i].importe) || 0;
            totFrasPte += parseFloat(frasPagos[i].pendiente) || 0;
        }
        var totPed = 0;
        for (var j = 0; j < pedsPagos.length; j++) totPed += parseFloat(pedsPagos[j].importe) || 0;
        var totAlb = 0;
        for (var k = 0; k < albsPagos.length; k++) totAlb += parseFloat(albsPagos[k].importe) || 0;
        var totLiq = 0, totLiqPte = 0;
        for (var m = 0; m < liqsPagos.length; m++) {
            totLiq += parseFloat(liqsPagos[m].importe) || 0;
            totLiqPte += parseFloat(liqsPagos[m].pendiente) || 0;
        }

        totFras = Math.round(totFras * 100) / 100;
        totPed = Math.round(totPed * 100) / 100;
        totAlb = Math.round(totAlb * 100) / 100;
        totLiq = Math.round(totLiq * 100) / 100;
        var totEntregas = Math.round((totPed + totAlb + totLiq) * 100) / 100;
        var dif = Math.round((impo - totFras - totLiq) * 100) / 100;

        $('#kpi-importe').text(fmtEurPg(impo));
        $('#kpi-fras').text(fmtEurPg(totFras));
        $('#kpi-entregas').text(fmtEurPg(totEntregas));
        $('#kpi-diferencia').text(fmtEurPg(dif));

        $('#ft-fras-pte').text(fmtEurPg(totFrasPte));
        $('#ft-fras-impo').text(fmtEurPg(totFras));
        $('#ft-ped-impo').text(fmtEurPg(totPed));
        $('#ft-alb-impo').text(fmtEurPg(totAlb));
        $('#ft-liq-pte').text(fmtEurPg(totLiqPte));
        $('#ft-liq-impo').text(fmtEurPg(totLiq));

        $('#badge-num-fras').text(frasPagos.length);
        $('#badge-num-entregas').text(pedsPagos.length + albsPagos.length + liqsPagos.length);

        var $boxDif = $('#kpi-box-dif');
        $boxDif.removeClass('kpi-ok kpi-warn');
        var descuadre = (impo > 0 && (totFras > impo + 0.005 || totLiq > impo + 0.005))
            || (impo === 0 && (Math.abs(totFras) > 0.005 || Math.abs(totLiq) > 0.005))
            || (impo < 0 && (totFras < impo - 0.005 || totLiq < impo - 0.005));
        $boxDif.addClass(descuadre ? 'kpi-warn' : 'kpi-ok');

        // Cabecera y enlaces
        var idVal = $.trim($('#id').val());
        var prDeno = $.trim($('#PR_DENO').val());
        var estVal = $('#PG_EST').val() || 'N';
        var estLbl = ESTADOS_PAGO[estVal] || estVal;

        if (idVal !== '') {
            var html = 'Pago nº ' + escPg(idVal);
            if (prDeno !== '') html += ' — ' + escPg(prDeno);
            html += ' · ' + fmtEurPg(impo);
            html += '<span class="estado-badge estado-' + escPg(estVal) + '">' + escPg(estVal + ' - ' + estLbl) + '</span>';
            $('#lbl-cabecera-pago').html(html);
            $('.borrar-pagos').attr('href', '/borrar_en_pagos/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-pago').text('Nuevo Pago / Sin selección');
            $('.borrar-pagos').attr('href', '#');
        }

        $('#form-pagos').attr('action', '/' + (sessionStorage.accion || 'insertar') + '_en_pagos');
        $('#PG_FRAS').val(serializarGridPg(frasPagos));
        $('#PG_LSPD').val(serializarGridPg(pedsPagos));
        $('#PG_LSAC').val(serializarGridPg(albsPagos));
        $('#PG_LSLQ').val(serializarGridPg(liqsPagos));
    }

    function renderFacturasPago() {
        var $tb = $('#tbody-fras-canceladas');
        $tb.empty();
        if (!frasPagos.length) {
            $tb.html('<tr><td colspan="6" class="text-center text-muted" style="padding:16px;">Sin facturas canceladas.</td></tr>');
            actualizarResumenPago();
            return;
        }
        for (var i = 0; i < frasPagos.length; i++) {
            var f = frasPagos[i];
            $tb.append('<tr>'
                + '<td><strong>' + escPg(f.codigo) + '</strong></td>'
                + '<td>' + escPg(f.fecha || '—') + '</td>'
                + '<td>' + escPg(f.sufa || '—') + '</td>'
                + '<td class="text-right">' + (f.pendiente !== null && f.pendiente !== undefined && f.pendiente !== '' ? fmtEurPg(f.pendiente) : '—') + '</td>'
                + '<td class="text-right"><input type="number" step="0.01" class="gs-inline-input inp-fra-impo" data-idx="' + i + '" value="' + (parseFloat(f.importe) || 0).toFixed(2) + '"></td>'
                + '<td class="text-center"><button type="button" class="gs-btn-mini-danger btn-del-fra" data-idx="' + i + '"><i class="glyphicon glyphicon-trash"></i></button></td>'
                + '</tr>');
        }
        actualizarResumenPago();
    }

    function renderPedidosPago() {
        var $tb = $('#tbody-pedidos');
        $tb.empty();
        if (!pedsPagos.length) {
            $tb.html('<tr><td colspan="5" class="text-center text-muted">Sin entregas sobre pedidos.</td></tr>');
            actualizarResumenPago();
            return;
        }
        for (var i = 0; i < pedsPagos.length; i++) {
            var p = pedsPagos[i];
            $tb.append('<tr>'
                + '<td><strong>' + escPg(p.codigo) + '</strong></td>'
                + '<td>' + escPg(p.fecha || '—') + '</td>'
                + '<td class="text-right">' + (p.total !== null && p.total !== undefined && p.total !== '' ? fmtEurPg(p.total) : '—') + '</td>'
                + '<td class="text-right"><input type="number" step="0.01" class="gs-inline-input inp-ped-impo" data-idx="' + i + '" value="' + (parseFloat(p.importe) || 0).toFixed(2) + '"></td>'
                + '<td class="text-center"><button type="button" class="gs-btn-mini-danger btn-del-ped" data-idx="' + i + '"><i class="glyphicon glyphicon-trash"></i></button></td>'
                + '</tr>');
        }
        actualizarResumenPago();
    }

    function renderAlbaranesPago() {
        var $tb = $('#tbody-albaranes');
        $tb.empty();
        if (!albsPagos.length) {
            $tb.html('<tr><td colspan="5" class="text-center text-muted">Sin entregas sobre albaranes.</td></tr>');
            actualizarResumenPago();
            return;
        }
        for (var i = 0; i < albsPagos.length; i++) {
            var a = albsPagos[i];
            $tb.append('<tr>'
                + '<td><strong>' + escPg(a.codigo) + '</strong></td>'
                + '<td>' + escPg(a.fecha || '—') + '</td>'
                + '<td class="text-right">' + (a.total !== null && a.total !== undefined && a.total !== '' ? fmtEurPg(a.total) : '—') + '</td>'
                + '<td class="text-right"><input type="number" step="0.01" class="gs-inline-input inp-alb-impo" data-idx="' + i + '" value="' + (parseFloat(a.importe) || 0).toFixed(2) + '"></td>'
                + '<td class="text-center"><button type="button" class="gs-btn-mini-danger btn-del-alb" data-idx="' + i + '"><i class="glyphicon glyphicon-trash"></i></button></td>'
                + '</tr>');
        }
        actualizarResumenPago();
    }

    function renderLiquidacionesPago() {
        var $tb = $('#tbody-liquidaciones');
        $tb.empty();
        if (!liqsPagos.length) {
            $tb.html('<tr><td colspan="5" class="text-center text-muted">Sin liquidaciones canceladas.</td></tr>');
            actualizarResumenPago();
            return;
        }
        for (var i = 0; i < liqsPagos.length; i++) {
            var l = liqsPagos[i];
            $tb.append('<tr>'
                + '<td><strong>' + escPg(l.codigo) + '</strong></td>'
                + '<td>' + escPg(l.fecha || '—') + '</td>'
                + '<td class="text-right">' + (l.pendiente !== null && l.pendiente !== undefined && l.pendiente !== '' ? fmtEurPg(l.pendiente) : '—') + '</td>'
                + '<td class="text-right"><input type="number" step="0.01" class="gs-inline-input inp-liq-impo" data-idx="' + i + '" value="' + (parseFloat(l.importe) || 0).toFixed(2) + '"></td>'
                + '<td class="text-center"><button type="button" class="gs-btn-mini-danger btn-del-liq" data-idx="' + i + '"><i class="glyphicon glyphicon-trash"></i></button></td>'
                + '</tr>');
        }
        actualizarResumenPago();
    }

    function renderTodasLasTablas() {
        renderFacturasPago();
        renderPedidosPago();
        renderAlbaranesPago();
        renderLiquidacionesPago();
    }

    function cargarInfoExtraPago() {
        var fIds = frasPagos.map(function (x) { return x.codigo; });
        var pIds = pedsPagos.map(function (x) { return x.codigo; });
        var aIds = albsPagos.map(function (x) { return x.codigo; });
        var lIds = liqsPagos.map(function (x) { return x.codigo; });
        var pgObr = $.trim($('#PG_OBR').val());
        var pgBan = $.trim($('#PG_BAN').val());

        if (!fIds.length && !pIds.length && !aIds.length && !lIds.length && pgObr === '' && pgBan === '') {
            return;
        }

        $.ajax({
            type: 'POST',
            url: '/pagos/info_extra',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                facturas: JSON.stringify(fIds),
                pedidos: JSON.stringify(pIds),
                albaranes: JSON.stringify(aIds),
                liquidaciones: JSON.stringify(lIds),
                PG_OBR: pgObr,
                PG_BAN: pgBan
            },
            success: function (resp) {
                if (!resp || !resp.ok) return;

                if (resp.facturas) {
                    var c1 = false;
                    for (var i = 0; i < frasPagos.length; i++) {
                        var det = resp.facturas[frasPagos[i].codigo];
                        if (det) {
                            frasPagos[i].fecha = det.FR_FEC || '';
                            frasPagos[i].sufa = det.FR_SUFA || '';
                            frasPagos[i].pendiente = det.FR_PTE;
                            c1 = true;
                        }
                    }
                    if (c1) renderFacturasPago();
                }

                if (resp.pedidos) {
                    var c2 = false;
                    for (var j = 0; j < pedsPagos.length; j++) {
                        var dp = resp.pedidos[pedsPagos[j].codigo];
                        if (dp) {
                            pedsPagos[j].fecha = dp.PP_FEC || '';
                            pedsPagos[j].total = dp.PP_TTT;
                            c2 = true;
                        }
                    }
                    if (c2) renderPedidosPago();
                }

                if (resp.albaranes) {
                    var c3 = false;
                    for (var k = 0; k < albsPagos.length; k++) {
                        var da = resp.albaranes[albsPagos[k].codigo];
                        if (da) {
                            albsPagos[k].fecha = da.AC_FEC || '';
                            albsPagos[k].total = da.AC_TTT;
                            c3 = true;
                        }
                    }
                    if (c3) renderAlbaranesPago();
                }

                if (resp.liquidaciones) {
                    var c4 = false;
                    for (var m = 0; m < liqsPagos.length; m++) {
                        var dl = resp.liquidaciones[liqsPagos[m].codigo];
                        if (dl) {
                            liqsPagos[m].fecha = dl.LQ_FEC || '';
                            liqsPagos[m].pendiente = dl.LQ_PTE;
                            c4 = true;
                        }
                    }
                    if (c4) renderLiquidacionesPago();
                }

                if (resp.obra && $.trim($('#OB_DENO').val()) === '') {
                    $('#OB_DENO').val(resp.obra.OB_DENO || '');
                }

                if (resp.banco) {
                    if ($.trim($('#BA_DENO').val()) === '' && resp.banco.BA_DENO) {
                        $('#BA_DENO').val(resp.banco.BA_DENO);
                    }
                    var cta = resp.banco.BA_IBAN || resp.banco.BA_CUEN || '';
                    if ($.trim($('#BA_IBAN').val()) === '' && cta !== '') {
                        $('#BA_IBAN').val(cta);
                    }
                    $('#BA_CUEN').val(resp.banco.BA_CUEN || '');
                }
            }
        });
    }

    function poblarFormularioPago(reg) {
        if (!reg || typeof reg !== 'object') return;

        $('#id').val(reg.id || '');
        $('#PG_CPR').val(reg.PG_CPR || '');
        $('#PR_DENO').val(reg.PR_DENO || reg.PG_NMPR || '');
        $('#PR_POB').val(reg.PR_POB || '');
        $('#PR_TEL').val(reg.PR_TEL || '');
        $('#PR_TIV').val(reg.PR_TIV || '');

        $('#PG_FEC').val(reg.PG_FEC || '');
        $('#PG_VTO').val(reg.PG_VTO || '');
        $('#PG_DTO').val(reg.PG_DTO || '');
        $('#PG_TIPO').val(reg.PG_TIPO || 'X');
        $('#PG_IMPO').val(reg.PG_IMPO !== undefined && reg.PG_IMPO !== '' ? reg.PG_IMPO : '');

        $('#PG_BAN').val(reg.PG_BAN || '');
        $('#BA_DENO').val(reg.BA_DENO || '');
        $('#BA_IBAN').val(reg.BA_IBAN || reg.BA_CUEN || '');
        $('#BA_CUEN').val(reg.BA_CUEN || '');

        $('#PG_OBR').val(reg.PG_OBR || '');
        $('#OB_DENO').val(reg.OB_DENO || '');
        $('#PG_ALM').val(reg.PG_ALM || '');

        $('#PG_EST').val(reg.PG_EST || 'N');
        $('#PG_FENV').val(reg.PG_FENV || '');
        $('#PG_FPG').val(reg.PG_FPG || '');
        $('#PG_NRM').val(reg.PG_NRM || '');
        $('#PG_GFIN').val(reg.PG_GFIN !== undefined && reg.PG_GFIN !== '' ? reg.PG_GFIN : '');
        $('#PG_CON').val(reg.PG_CON || '');
        $('#PG_USU').val(reg.PG_USU || '');
        $('#PG_OBS').val(listaATextoPg(reg.PG_OBS));

        frasPagos = parsearGridRawPg(reg.PG_FRAS || []);
        pedsPagos = parsearGridRawPg(reg.PG_LSPD || []);
        albsPagos = parsearGridRawPg(reg.PG_LSAC || []);
        liqsPagos = parsearGridRawPg(reg.PG_LSLQ || []);

        renderTodasLasTablas();
        cargarInfoExtraPago();
    }

    function validarEnvioPago() {
        actualizarResumenPago();

        if ($.trim($('#PG_CPR').val()) === '') {
            mostrarAlertaPago('danger', 'Debe seleccionar un proveedor antes de guardar.');
            return false;
        }

        var impo = Math.round((parseFloat($('#PG_IMPO').val()) || 0) * 100) / 100;
        var sumaFras = 0, sumaLiq = 0;
        for (var i = 0; i < frasPagos.length; i++) sumaFras += parseFloat(frasPagos[i].importe) || 0;
        for (var j = 0; j < liqsPagos.length; j++) sumaLiq += parseFloat(liqsPagos[j].importe) || 0;
        sumaFras = Math.round(sumaFras * 100) / 100;
        sumaLiq = Math.round(sumaLiq * 100) / 100;

        if ((impo > 0 && sumaFras > impo + 0.005) || (impo === 0 && Math.abs(sumaFras) > 0.005) || (impo < 0 && sumaFras < impo - 0.005)) {
            mostrarAlertaPago('danger', 'No coincide el importe del pago (' + fmtEurPg(impo) + ') con la suma de facturas canceladas (' + fmtEurPg(sumaFras) + '). Revise los importes.');
            return false;
        }
        if ((impo > 0 && sumaLiq > impo + 0.005) || (impo === 0 && Math.abs(sumaLiq) > 0.005) || (impo < 0 && sumaLiq < impo - 0.005)) {
            mostrarAlertaPago('danger', 'No coincide el importe del pago (' + fmtEurPg(impo) + ') con la suma de liquidaciones canceladas (' + fmtEurPg(sumaLiq) + '). Revise los importes.');
            return false;
        }

        if (!confirm('¿Desea guardar los datos de este pago?')) {
            return false;
        }

        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    function confirmarBorradoPago() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaPago('warning', 'Seleccione primero un pago existente para poder eliminarlo.');
            return false;
        }
        var nrm = $.trim($('#PG_NRM').val());
        if (nrm !== '') {
            mostrarAlertaPago('danger', 'No puede eliminar este pago porque pertenece a la remesa nº ' + escPg(nrm) + '.');
            return false;
        }
        if ($.trim($('#PG_CON').val()) === 'S') {
            mostrarAlertaPago('danger', 'No puede eliminar este pago porque ya está contabilizado.');
            return false;
        }
        return confirm('¿Desea eliminar el pago nº ' + idVal + '?');
    }

    function cargarPagoPorId(id) {
        if (!id) return;
        $.ajax({
            type: 'POST',
            url: '/obtener_registro/pagos/' + encodeURIComponent(id),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (data) {
                if (data && data.registro && data.registro.id) {
                    sessionStorage.accion = 'actualizar';
                    poblarFormularioPago(data.registro);
                }
            }
        });
    }

    function abrirVistaImprimiblePago() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaPago('warning', 'Debe guardar o seleccionar un pago antes de imprimir.');
            return;
        }
        var tipoTxt = TIPOS_PAGO[$('#PG_TIPO').val()] || $('#PG_TIPO').val();
        var estTxt = ESTADOS_PAGO[$('#PG_EST').val()] || $('#PG_EST').val();
        var impo = parseFloat($('#PG_IMPO').val()) || 0;
        var obs = $.trim($('#PG_OBS').val());

        var filasFras = '';
        for (var i = 0; i < frasPagos.length; i++) {
            var f = frasPagos[i];
            filasFras += '<tr><td>' + escPg(f.codigo) + '</td><td>' + escPg(f.fecha || '—') + '</td><td>' + escPg(f.sufa || '—') + '</td><td style="text-align:right;">' + fmtEurPg(f.importe) + '</td></tr>';
        }

        var w = window.open('', '_blank', 'width=840,height=640');
        w.document.write('<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Pago ' + escPg(idVal) + '</title>'
            + '<style>body{font-family:Arial,sans-serif;color:#1e293b;margin:28px;} .head{display:flex;justify-content:space-between;border-bottom:3px solid #ea580c;padding-bottom:12px;margin-bottom:20px;}'
            + 'h1{margin:0;font-size:20px;color:#9a3412;} .box{border:1px solid #fed7aa;background:#fffbf5;border-radius:6px;padding:12px 16px;margin-bottom:16px;font-size:13px;line-height:1.6;}'
            + 'table{width:100%;border-collapse:collapse;margin-top:8px;} th,td{border:1px solid #e2e8f0;padding:8px;font-size:13px;} th{background:#fff7ed;color:#9a3412;text-align:left;}'
            + '.total{font-size:20px;font-weight:700;color:#9a3412;text-align:right;margin-top:12px;} .no-print{margin-top:20px;text-align:right;} @media print{.no-print{display:none;}}</style></head><body>'
            + '<div class="head"><div><h1>DOCUMENTO DE PAGO A PROVEEDOR</h1><div style="font-size:13px;color:#57534e;margin-top:4px;">Cartera Pagos · ' + escPg(tipoTxt) + '</div></div>'
            + '<div style="text-align:right;font-size:13px;"><div><strong>Nº Pago:</strong> ' + escPg(idVal) + '</div><div><strong>Emisión:</strong> ' + escPg($('#PG_FEC').val()) + '</div><div><strong>Vencimiento:</strong> ' + escPg($('#PG_VTO').val() || '—') + '</div></div></div>'
            + '<div class="box"><div><strong>Proveedor:</strong> ' + escPg($('#PG_CPR').val()) + ' — ' + escPg($('#PR_DENO').val()) + '</div>'
            + '<div><strong>Banco:</strong> ' + escPg($('#PG_BAN').val() ? ($('#PG_BAN').val() + ' — ' + $('#BA_DENO').val()) : '—') + ' &nbsp;|&nbsp; <strong>Documento:</strong> ' + escPg($('#PG_DTO').val() || '—') + ' &nbsp;|&nbsp; <strong>Estado:</strong> ' + escPg(estTxt) + '</div>'
            + ($('#PG_OBR').val() ? '<div><strong>Proyecto / Obra:</strong> ' + escPg($('#PG_OBR').val()) + ' — ' + escPg($('#OB_DENO').val()) + '</div>' : '')
            + '</div>'
            + (filasFras !== ''
                ? '<table><thead><tr><th>Nº Fra.</th><th>Fecha</th><th>Su Factura</th><th style="text-align:right;">Importe Pago</th></tr></thead><tbody>' + filasFras + '</tbody></table>'
                : '<div class="box"><strong>Concepto:</strong> Pago / Entrega a cuenta a proveedor.</div>')
            + '<div class="total">IMPORTE TOTAL: ' + fmtEurPg(impo) + '</div>'
            + (obs !== '' ? '<div class="box" style="margin-top:16px;"><strong>Observaciones:</strong><br>' + escPg(obs).replace(/\n/g, '<br>') + '</div>' : '')
            + '<div class="no-print"><button onclick="window.print()" style="padding:8px 18px;background:#ea580c;color:#fff;border:none;border-radius:5px;font-weight:700;cursor:pointer;">Imprimir</button></div>'
            + '</body></html>');
        w.document.close();
    }

    function renderTablaMasivos() {
        var q = $.trim($('#masivo_filtro').val()).toLowerCase();
        var $tb = $('#tbody-masivos');
        $tb.empty();

        var filtrados = pagosMasivoLista.filter(function (p) {
            if (!q) return true;
            return (p.id + ' ' + p.PG_CPR + ' ' + p.PG_NMPR).toLowerCase().indexOf(q) !== -1;
        });

        if (!filtrados.length) {
            $tb.html('<tr><td colspan="9" class="text-center text-muted" style="padding:18px;">No hay pagos pendientes que coincidan con el filtro.</td></tr>');
            actualizarContadorMasivo();
            return;
        }

        for (var i = 0; i < filtrados.length; i++) {
            var p = filtrados[i];
            $tb.append('<tr>'
                + '<td class="text-center"><input type="checkbox" class="chk-masivo-item" value="' + escPg(p.id) + '"></td>'
                + '<td><strong>' + escPg(p.id) + '</strong></td>'
                + '<td>' + escPg(p.PG_CPR) + '</td>'
                + '<td>' + escPg(p.PG_NMPR) + '</td>'
                + '<td>' + escPg(p.PG_FEC) + '</td>'
                + '<td>' + escPg(p.PG_VTO) + '</td>'
                + '<td class="text-center">' + escPg(p.PG_TIPO) + '</td>'
                + '<td class="text-center"><span class="estado-badge estado-' + escPg(p.PG_EST) + '" style="margin-left:0;">' + escPg(p.PG_EST) + '</span></td>'
                + '<td class="text-right">' + fmtEurPg(p.PG_IMPO) + '</td>'
                + '</tr>');
        }
        $('#chk-masivo-all').prop('checked', false);
        actualizarContadorMasivo();
    }

    function actualizarContadorMasivo() {
        var n = $('.chk-masivo-item:checked').length;
        $('#lbl-masivo-sel').text(n + ' seleccionado' + (n === 1 ? '' : 's'));
    }

    $(document).ready(function () {
        var rutas_origen = [];
        try { rutas_origen = JSON.parse(sessionStorage.rutas_origen || '[]'); } catch (e) { rutas_origen = []; }
        var ruta_actual = window.location.href;
        if (!rutas_origen.length || rutas_origen[rutas_origen.length - 1] !== ruta_actual) {
            rutas_origen.push(ruta_actual);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        sessionStorage.entidad = 'pagos';
        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
        @if (session()->get('accion'))
            sessionStorage.accion = "{{ session()->get('accion') }}";
            <?php session()->forget('accion'); ?>
        @endif

        // Envolver escribirDatos para pagos y claves ajenas
        var originalEscribirDatos = window.escribirDatos;
        window.escribirDatos = function (datos, entidad, campos_clave_ajena, campos_a_mostrar) {
            if (entidad === 'pagos') {
                poblarFormularioPago(datos);
                return;
            }
            if (entidad === 'proveedores') {
                $('#PG_CPR').val(datos.id || '');
                $('#PR_DENO').val(datos.PR_DENO || '');
                $('#PR_POB').val(datos.PR_POB || '');
                $('#PR_TEL').val(datos.PR_TEL || '');
                $('#PR_TIV').val(datos.PR_TIV || '');
                actualizarResumenPago();
                return;
            }
            if (entidad === 'bancos') {
                $('#PG_BAN').val(datos.id || '');
                $('#BA_DENO').val(datos.BA_DENO || '');
                $('#BA_IBAN').val(datos.BA_IBAN || datos.BA_CUEN || '');
                $('#BA_CUEN').val(datos.BA_CUEN || '');
                return;
            }
            if (entidad === 'obras') {
                $('#PG_OBR').val(datos.id || '');
                $('#OB_DENO').val(datos.OB_DENO || '');
                return;
            }
            if (entidad === 'facturas-r') {
                var nfr = $.trim(String(datos.id || ''));
                var cprPago = $.trim($('#PG_CPR').val());
                var cprFra = $.trim(String(datos.FR_CPR || ''));
                if (cprPago !== '' && cprFra !== '' && cprFra !== cprPago) {
                    if (!confirm('Esta factura pertenece al proveedor ' + cprFra + ', distinto del proveedor del pago (' + cprPago + ').\n¿Aceptar de todas formas?')) {
                        return;
                    }
                }
                for (var i = 0; i < frasPagos.length; i++) {
                    if (frasPagos[i].codigo === nfr) {
                        mostrarAlertaPago('warning', 'La factura ' + escPg(nfr) + ' ya figura en la lista.');
                        return;
                    }
                }
                var pte = parseFloat(datos.FR_PTE);
                if (isNaN(pte)) pte = 0;
                if (Math.abs(pte) < 0.005) {
                    mostrarAlertaPago('warning', 'La factura ' + escPg(nfr) + ' ya está pagada (pendiente 0,00 €).');
                    return;
                }

                var impoPago = parseFloat($('#PG_IMPO').val());
                var cancelado = 0;
                for (var j = 0; j < frasPagos.length; j++) cancelado += parseFloat(frasPagos[j].importe) || 0;
                var sug = pte;
                if (!isNaN(impoPago) && Math.abs(impoPago) > 0.005) {
                    var resto = Math.round((impoPago - cancelado) * 100) / 100;
                    if (impoPago > 0) sug = resto > pte ? pte : (resto > 0 ? resto : pte);
                    else sug = resto < pte ? pte : (resto < 0 ? resto : pte);
                }

                fraSel = {
                    codigo: nfr,
                    fecha: datos.FR_FEC || '',
                    sufa: datos.FR_SUFA || '',
                    pendiente: Math.round(pte * 100) / 100
                };
                $('#fra_codigo').val(nfr);
                $('#fra_fecha').val(fraSel.fecha);
                $('#fra_sufa').val(fraSel.sufa);
                $('#fra_pendiente').val(pte.toFixed(2));
                $('#fra_importe').val((Math.round(sug * 100) / 100).toFixed(2)).focus();
                return;
            }
            if (entidad === 'pedidos_pr') {
                pedSel = {
                    codigo: $.trim(String(datos.id || '')),
                    fecha: datos.PP_FEC || '',
                    total: parseFloat(datos.PP_TTT) || 0
                };
                $('#ped_codigo').val(pedSel.codigo);
                $('#ped_fecha').val(pedSel.fecha);
                $('#ped_total').val(pedSel.total.toFixed(2));
                $('#ped_importe').val(pedSel.total.toFixed(2)).focus();
                return;
            }
            if (entidad === 'alb-compra') {
                albSel = {
                    codigo: $.trim(String(datos.id || '')),
                    fecha: datos.AC_FEC || '',
                    total: parseFloat(datos.AC_TTT) || 0
                };
                $('#alb_codigo').val(albSel.codigo);
                $('#alb_fecha').val(albSel.fecha);
                $('#alb_total').val(albSel.total.toFixed(2));
                $('#alb_importe').val(albSel.total.toFixed(2)).focus();
                return;
            }
            if (entidad === 'liquidaciones') {
                var pteLq = parseFloat(datos.LQ_PTE) || 0;
                if (Math.abs(pteLq) < 0.005) {
                    mostrarAlertaPago('warning', 'La liquidación ' + escPg(datos.id || '') + ' ya está pagada.');
                    return;
                }
                liqSel = {
                    codigo: $.trim(String(datos.id || '')),
                    fecha: datos.LQ_FEC || '',
                    pendiente: Math.round(pteLq * 100) / 100
                };
                $('#liq_codigo').val(liqSel.codigo);
                $('#liq_fecha').val(liqSel.fecha);
                $('#liq_pte').val(pteLq.toFixed(2));
                $('#liq_importe').val(pteLq.toFixed(2)).focus();
                return;
            }

            if (typeof originalEscribirDatos === 'function') {
                originalEscribirDatos(datos, entidad, campos_clave_ajena, campos_a_mostrar);
            }
        };

        // Restaurar estado inicial
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'pagos') {
            var datosPrev = JSON.parse(sessionStorage.formulario_obj);
            sessionStorage.removeItem('origen');
            poblarFormularioPago(datosPrev);
        } else {
            frasPagos = parsearGridRawPg($('#PG_FRAS').val());
            pedsPagos = parsearGridRawPg($('#PG_LSPD').val());
            albsPagos = parsearGridRawPg($('#PG_LSAC').val());
            liqsPagos = parsearGridRawPg($('#PG_LSLQ').val());
            renderTodasLasTablas();

            if ($.trim($('#id').val()) !== '') {
                sessionStorage.accion = 'actualizar';
                cargarInfoExtraPago();
            } else {
                if ($.trim($('#PG_FEC').val()) === '') $('#PG_FEC').val(fechaHoyPgStr());
                if ($.trim($('#PG_VTO').val()) === '') $('#PG_VTO').val($('#PG_FEC').val());
            }
        }
        $('#masivo_fecha').val(fechaHoyPgStr());

        @if (!empty($valor_inicial) && !old('id'))
            cargarPagoPorId("{{ addslashes($valor_inicial) }}");
        @endif

        // Eventos reactivos
        $('#PG_IMPO').on('input change', actualizarResumenPago);
        $('#PG_FEC').on('change', function () {
            if ($.trim($('#PG_VTO').val()) === '') $('#PG_VTO').val($(this).val());
        });

        // Regla a_pagar al cambiar PG_EST
        $('#PG_EST').on('change', function () {
            if ($(this).val() === 'P') {
                if ($.trim($('#PG_FPG').val()) === '') $('#PG_FPG').val(fechaHoyPgStr());
            } else {
                $('#PG_FPG').val('');
            }
            actualizarResumenPago();
        });

        // Limpiar FK
        $('.gs-clear-fk').on('click', function () {
            var tipo = $(this).data('clear');
            if (tipo === 'proveedores') {
                $('#PG_CPR, #PR_DENO, #PR_POB, #PR_TEL, #PR_TIV').val('');
                actualizarResumenPago();
            } else if (tipo === 'bancos') {
                $('#PG_BAN, #BA_DENO, #BA_IBAN, #BA_CUEN').val('');
            } else if (tipo === 'obras') {
                $('#PG_OBR, #OB_DENO').val('');
            }
        });

        // Desmarcar estado contable
        $('#btn-reset-conta').on('click', function () {
            if ($.trim($('#PG_CON').val()) === '') return;
            if (confirm('¿Desea cambiar el estado contable del pago a "No contabilizado"? (Recuerde pulsar Guardar).')) {
                $('#PG_CON').val('');
            }
        });

        // Añadir factura recibida
        $('#btn-add-factura').on('click', function () {
            var cod = $.trim($('#fra_codigo').val());
            var impoFra = parseFloat($('#fra_importe').val());
            if (cod === '') { mostrarAlertaPago('warning', 'Seleccione primero una factura recibida con la lupa.'); return; }
            if (isNaN(impoFra) || Math.abs(impoFra) < 0.005) { mostrarAlertaPago('warning', 'Indique un importe distinto de cero.'); return; }
            for (var i = 0; i < frasPagos.length; i++) {
                if (frasPagos[i].codigo === cod) { mostrarAlertaPago('warning', 'La factura ' + escPg(cod) + ' ya está en la lista.'); return; }
            }
            frasPagos.push({
                codigo: cod,
                fecha: $('#fra_fecha').val() || (fraSel ? fraSel.fecha : ''),
                sufa: $('#fra_sufa').val() || (fraSel ? fraSel.sufa : ''),
                pendiente: fraSel ? fraSel.pendiente : (parseFloat($('#fra_pendiente').val()) || 0),
                importe: Math.round(impoFra * 100) / 100
            });
            var impoAct = parseFloat($('#PG_IMPO').val());
            if (isNaN(impoAct) || impoAct === 0) {
                var suma = 0;
                for (var k = 0; k < frasPagos.length; k++) suma += parseFloat(frasPagos[k].importe) || 0;
                $('#PG_IMPO').val((Math.round(suma * 100) / 100).toFixed(2));
            }
            $('#fra_codigo, #fra_fecha, #fra_sufa, #fra_pendiente, #fra_importe').val('');
            fraSel = null;
            renderFacturasPago();
        });

        $('#tbody-fras-canceladas').on('input change', '.inp-fra-impo', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && frasPagos[idx]) {
                frasPagos[idx].importe = Math.round((parseFloat($(this).val()) || 0) * 100) / 100;
                actualizarResumenPago();
            }
        }).on('click', '.btn-del-fra', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx)) { frasPagos.splice(idx, 1); renderFacturasPago(); }
        });

        $('#btn-limpiar-facturas').on('click', function () {
            if (frasPagos.length && confirm('¿Desea vaciar todas las facturas canceladas?')) {
                frasPagos = [];
                renderFacturasPago();
            }
        });

        // Generar Facturas Pendientes (a_genera)
        $('#btn-generar-pendientes').on('click', function () {
            var cp = $.trim($('#PG_CPR').val());
            if (cp === '') { mostrarAlertaPago('warning', 'Debe seleccionar un proveedor antes de generar facturas pendientes.'); return; }
            if (frasPagos.length > 0) { mostrarAlertaPago('warning', 'Ya existen facturas canceladas. Vacíe la lista antes de generar.'); return; }

            var $btn = $(this);
            $btn.prop('disabled', true);
            $.ajax({
                type: 'POST',
                url: '/pagos/facturas_pendientes/' + encodeURIComponent(cp),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (resp) {
                    if (!resp || !resp.ok) { mostrarAlertaPago('danger', (resp && resp.error) || 'No se pudieron consultar las facturas pendientes.'); return; }
                    var lista = resp.facturas || [];
                    if (!lista.length) { mostrarAlertaPago('info', 'El proveedor ' + escPg(cp) + ' no tiene facturas recibidas pendientes de pago.'); return; }

                    var impo = parseFloat($('#PG_IMPO').val());
                    if (isNaN(impo)) impo = 0;
                    var pagado = 0;
                    var gen = [];

                    for (var i = 0; i < lista.length; i++) {
                        var f = lista[i];
                        var pte = parseFloat(f.FR_PTE) || 0;
                        var rx = pte;
                        if (impo > 0) {
                            if (pagado >= impo - 0.005) break;
                            rx = (pagado + pte <= impo) ? pte : (impo - pagado);
                        } else if (impo < 0) {
                            if (pagado <= impo + 0.005) break;
                            rx = (pagado + pte >= impo) ? pte : (impo - pagado);
                        }
                        rx = Math.round(rx * 100) / 100;
                        if (Math.abs(rx) > 0.005) {
                            pagado = Math.round((pagado + rx) * 100) / 100;
                            gen.push({ codigo: f.id, fecha: f.FR_FEC || '', sufa: f.FR_SUFA || '', pendiente: pte, importe: rx });
                        }
                    }

                    frasPagos = gen;
                    if (impo === 0 && Math.abs(pagado) > 0.005) $('#PG_IMPO').val(pagado.toFixed(2));
                    renderFacturasPago();
                    mostrarAlertaPago('success', 'Se han cargado ' + gen.length + ' factura(s) pendiente(s) por importe de ' + fmtEurPg(pagado) + '.');
                },
                error: function () { mostrarAlertaPago('danger', 'Error al consultar las facturas pendientes del proveedor.'); },
                complete: function () { $btn.prop('disabled', false); }
            });
        });

        // Pedidos, Albaranes y Liquidaciones
        $('#btn-add-pedido').on('click', function () {
            var cod = $.trim($('#ped_codigo').val());
            var impo = parseFloat($('#ped_importe').val());
            if (!cod || isNaN(impo) || Math.abs(impo) < 0.005) { mostrarAlertaPago('warning', 'Seleccione un pedido e indique un importe.'); return; }
            for (var i = 0; i < pedsPagos.length; i++) if (pedsPagos[i].codigo === cod) { mostrarAlertaPago('warning', 'Pedido ya añadido.'); return; }
            pedsPagos.push({ codigo: cod, fecha: $('#ped_fecha').val(), total: pedSel ? pedSel.total : null, importe: Math.round(impo * 100) / 100 });
            $('#ped_codigo, #ped_fecha, #ped_total, #ped_importe').val('');
            pedSel = null;
            renderPedidosPago();
        });
        $('#tbody-pedidos').on('input change', '.inp-ped-impo', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && pedsPagos[idx]) { pedsPagos[idx].importe = Math.round((parseFloat($(this).val()) || 0) * 100) / 100; actualizarResumenPago(); }
        }).on('click', '.btn-del-ped', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx)) { pedsPagos.splice(idx, 1); renderPedidosPago(); }
        });

        $('#btn-add-albaran').on('click', function () {
            var cod = $.trim($('#alb_codigo').val());
            var impo = parseFloat($('#alb_importe').val());
            if (!cod || isNaN(impo) || Math.abs(impo) < 0.005) { mostrarAlertaPago('warning', 'Seleccione un albarán e indique un importe.'); return; }
            for (var i = 0; i < albsPagos.length; i++) if (albsPagos[i].codigo === cod) { mostrarAlertaPago('warning', 'Albarán ya añadido.'); return; }
            albsPagos.push({ codigo: cod, fecha: $('#alb_fecha').val(), total: albSel ? albSel.total : null, importe: Math.round(impo * 100) / 100 });
            $('#alb_codigo, #alb_fecha, #alb_total, #alb_importe').val('');
            albSel = null;
            renderAlbaranesPago();
        });
        $('#tbody-albaranes').on('input change', '.inp-alb-impo', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && albsPagos[idx]) { albsPagos[idx].importe = Math.round((parseFloat($(this).val()) || 0) * 100) / 100; actualizarResumenPago(); }
        }).on('click', '.btn-del-alb', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx)) { albsPagos.splice(idx, 1); renderAlbaranesPago(); }
        });

        $('#btn-add-liquidacion').on('click', function () {
            var cod = $.trim($('#liq_codigo').val());
            var impo = parseFloat($('#liq_importe').val());
            if (!cod || isNaN(impo) || Math.abs(impo) < 0.005) { mostrarAlertaPago('warning', 'Seleccione una liquidación e indique un importe.'); return; }
            for (var i = 0; i < liqsPagos.length; i++) if (liqsPagos[i].codigo === cod) { mostrarAlertaPago('warning', 'Liquidación ya añadida.'); return; }
            liqsPagos.push({ codigo: cod, fecha: $('#liq_fecha').val(), pendiente: liqSel ? liqSel.pendiente : null, importe: Math.round(impo * 100) / 100 });
            $('#liq_codigo, #liq_fecha, #liq_pte, #liq_importe').val('');
            liqSel = null;
            renderLiquidacionesPago();
        });
        $('#tbody-liquidaciones').on('input change', '.inp-liq-impo', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && liqsPagos[idx]) { liqsPagos[idx].importe = Math.round((parseFloat($(this).val()) || 0) * 100) / 100; actualizarResumenPago(); }
        }).on('click', '.btn-del-liq', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx)) { liqsPagos.splice(idx, 1); renderLiquidacionesPago(); }
        });

        // Cambios Masivos
        $('#btn-cargar-masivos').on('click', function () {
            var $btn = $(this);
            $btn.prop('disabled', true);
            $('#tbody-masivos').html('<tr><td colspan="9" class="text-center text-muted" style="padding:18px;">Cargando pagos pendientes...</td></tr>');
            $.ajax({
                type: 'POST',
                url: '/pagos/pendientes_masivo',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (resp) {
                    pagosMasivoLista = (resp && resp.pagos) ? resp.pagos : [];
                    renderTablaMasivos();
                },
                error: function () {
                    $('#tbody-masivos').html('<tr><td colspan="9" class="text-center text-danger">Error al cargar pagos pendientes.</td></tr>');
                },
                complete: function () { $btn.prop('disabled', false); }
            });
        });

        $('#masivo_filtro').on('input', renderTablaMasivos);
        $('#chk-masivo-all').on('change', function () {
            $('.chk-masivo-item').prop('checked', $(this).is(':checked'));
            actualizarContadorMasivo();
        });
        $('#tbody-masivos').on('change', '.chk-masivo-item', actualizarContadorMasivo);

        $('#btn-aplicar-masivo').on('click', function () {
            var ids = [];
            $('.chk-masivo-item:checked').each(function () { ids.push($(this).val()); });
            var fec = $.trim($('#masivo_fecha').val());
            if (!ids.length) { mostrarAlertaPago('warning', 'Seleccione al menos un pago en la tabla de Cambios Masivos.'); return; }
            if (!/^\d{2}\/\d{2}\/\d{4}$/.test(fec)) { mostrarAlertaPago('warning', 'Indique una fecha de pago válida (dd/mm/aaaa).'); return; }
            if (!confirm('Se cambiará a estado PAGADO (P) con fecha ' + fec + ' un total de ' + ids.length + ' pago(s).\n¿Desea continuar?')) return;

            var $btn = $(this);
            $btn.prop('disabled', true);
            $.ajax({
                type: 'POST',
                url: '/pagos/cambio_masivo',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: { fecha_pago: fec, ids: JSON.stringify(ids) },
                success: function (resp) {
                    var $box = $('#res-masivo');
                    if (resp && resp.ok) {
                        var msg = 'Se han marcado como pagados <strong>' + resp.actualizados + '</strong> pago(s).';
                        if (resp.errores && resp.errores.length) {
                            msg += '<br><small>' + resp.errores.map(escPg).join('<br>') + '</small>';
                        }
                        $box.removeClass('alert-danger').addClass('alert-success').html(msg).show();
                        // Quitar los actualizados de la lista en pantalla
                        var setIds = {};
                        ids.forEach(function (x) { setIds[x] = true; });
                        pagosMasivoLista = pagosMasivoLista.filter(function (p) { return !setIds[p.id]; });
                        renderTablaMasivos();
                    } else {
                        $box.removeClass('alert-success').addClass('alert-danger').text((resp && resp.error) || 'No se pudieron actualizar los pagos.').show();
                    }
                },
                error: function () {
                    $('#res-masivo').removeClass('alert-success').addClass('alert-danger').text('Error de comunicación al aplicar el cambio masivo.').show();
                },
                complete: function () { $btn.prop('disabled', false); }
            });
        });

        // Imprimir
        $('#btn-imprimir-pago').on('click', abrirVistaImprimiblePago);

        actualizarResumenPago();
    });
</script>

@include('layouts.formulario_busqueda')
@endsection
