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
    .estado-S { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .estado-R { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .estado-D { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .estado-A { background: #e0f2fe; color: #075985; border: 1px solid #7dd3fc; }
    .estado-E { background: #ede9fe; color: #5b21b6; border: 1px solid #c4b5fd; }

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

    #form-cobros .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
    }
    #form-cobros .gs-row {
        margin-bottom: 12px;
    }
    #form-cobros .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-cobros .gs-field label .asterisco {
        color: #dc2626;
        margin-right: 2px;
    }
    #form-cobros .gs-field .form-control {
        width: 100%;
        height: 32px;
        padding: 4px 10px;
        font-size: 13px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        box-shadow: none;
    }
    #form-cobros .gs-field textarea.form-control {
        height: auto;
        min-height: 70px;
        resize: vertical;
    }
    #form-cobros .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.14);
    }
    #form-cobros .gs-field .form-control[readonly] {
        background-color: #fafaf9;
        color: #57534e;
    }
    #form-cobros .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    #form-cobros .gs-fk-group .gs-fk-code {
        width: 78px;
        flex: 0 0 78px;
        text-align: center;
        font-weight: 600;
    }
    #form-cobros .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
    }
    #form-cobros .gs-fk-group .in-form-btn {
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
    #form-cobros .gs-fk-group .in-form-btn:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    #form-cobros .gs-fk-group .in-form-btn.btn-clear {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }
    #form-cobros .gs-fk-group .in-form-btn.btn-clear:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    #form-cobros .gs-cuadro-group {
        border: 1px solid #fed7aa;
        background: #fffbf5;
        border-radius: 6px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
    }
    #form-cobros .gs-cuadro-title {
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
        gap: 8px;
    }
    #form-cobros .gs-check-box {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 32px;
        padding: 0 10px;
        background: #ffffff;
        border: 1px solid #d6d3d1;
        border-radius: 5px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin: 0;
    }
    #form-cobros .gs-check-box input[type="checkbox"] {
        margin: 0;
        width: 15px;
        height: 15px;
        accent-color: #ea580c;
    }
    #form-cobros .gs-summary-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    #form-cobros .gs-kpi-chip {
        flex: 1 1 160px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        padding: 8px 12px;
    }
    #form-cobros .gs-kpi-chip .kpi-lbl {
        font-size: 11px;
        color: #78716c;
        font-weight: 600;
        text-transform: uppercase;
    }
    #form-cobros .gs-kpi-chip .kpi-val {
        font-size: 16px;
        font-weight: 700;
        color: #9a3412;
        margin-top: 2px;
    }
    #form-cobros .gs-kpi-chip.kpi-ok {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    #form-cobros .gs-kpi-chip.kpi-ok .kpi-val { color: #166534; }
    #form-cobros .gs-kpi-chip.kpi-warn {
        background: #fef2f2;
        border-color: #fecaca;
    }
    #form-cobros .gs-kpi-chip.kpi-warn .kpi-val { color: #991b1b; }

    #tabla-fras-canceladas th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        border-bottom: 2px solid #fed7aa;
    }
    #tabla-fras-canceladas td {
        font-size: 13px;
        vertical-align: middle !important;
    }
    #tabla-fras-canceladas tfoot td {
        background: #fafaf9;
        font-weight: 700;
        color: #1e293b;
        border-top: 2px solid #fed7aa;
    }
    .gs-btn-mini {
        padding: 3px 8px;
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
        padding: 3px 8px;
        font-size: 12px;
        border-radius: 4px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        cursor: pointer;
    }
    .gs-btn-mini-danger:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    .gs-inline-input {
        width: 115px;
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
    .calendario-wrap {
        position: relative;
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
        <span>Tesorería <span class="glyphicon glyphicon-menu-right"></span> Cartera Cobros</span>
        <span class="header-info-pill" id="lbl-cabecera-cobro">
            {{ old('id') ? ('Cobro nº ' . old('id') . (old('CL_DENO') ? ' — ' . old('CL_DENO') : '')) : 'Nuevo Cobro / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Cobros -->
    <form method="POST" class="form-horizontal" id="form-cobros" data-entidad="cobros" onsubmit="return validarEnvioCobro();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- Borrar -->
            <a id="teclado-borrar" class="borrar-cobros btn btn-custom btn-custom-red" onClick="return confirmarBorradoCobro();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- Buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Cobros (cb_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="cobros" data-campos-mostrar="id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO" data-campos-cabecera="Nº Cobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- Nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="cobros">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Guardar -->
            <button type="submit" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="cobros">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Morosidad -->
            <button type="button" id="teclado-morosidad" class="buscar-btn btn btn-custom btn-custom-blue" title="Cobros vencidos pendientes de remesar/cobrar" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="cobros" data-campos-mostrar="id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO" data-campos-cabecera="Nº Cobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro" data-preguntas="CB_EST|<>|R,CB_VTO|<|FECHA_HOY">
                <i class="glyphicon glyphicon-exclamation-sign"></i> <u>M</u>orosidad
            </button>

            <!-- Imprimir Recibo -->
            <button type="button" id="btn-imprimir-recibo" class="btn btn-custom btn-custom-blue" title="Vista imprimible del recibo de cobro / anticipo">
                <i class="glyphicon glyphicon-print"></i> Recibo
            </button>

            <!-- Ayuda -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')
        <div id="alert_cobros" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Campos ocultos sincronizados -->
        <input type="hidden" id="CL_TPIVA" name="CL_TPIVA" value="{{ old('CL_TPIVA') }}">
        <input type="hidden" id="CB_FRAS" name="CB_FRAS" value="{{ old('CB_FRAS', '[]') }}">
        <input type="hidden" id="CB_IMPG_HIDDEN" name="CB_IMPG" value="{{ old('CB_IMPG', '0') }}">

        <!-- Pestañas -->
        <ul class="nav nav-tabs gs-tabs" id="tabs">
            <li class="active"><a href="#tab-general" data-toggle="tab"><i class="glyphicon glyphicon-euro"></i> General y Situación</a></li>
            <li><a href="#tab-facturas" data-toggle="tab"><i class="glyphicon glyphicon-list-alt"></i> Facturas Canceladas <span class="badge" id="badge-num-fras" style="background:#ea580c; margin-left:4px;">0</span></a></li>
            <li><a href="#tab-otros" data-toggle="tab"><i class="glyphicon glyphicon-home"></i> Obra, Inmueble y Observaciones</a></li>
        </ul>

        <div class="tab-content gs-panel-body">

            <!-- TAB 1: GENERAL Y SITUACIÓN -->
            <div id="tab-general" class="tab-pane fade in active">

                <!-- Resumen de importes -->
                <div class="gs-summary-strip">
                    <div class="gs-kpi-chip">
                        <div class="kpi-lbl">Importe Cobro</div>
                        <div class="kpi-val" id="kpi-importe">0,00 €</div>
                    </div>
                    <div class="gs-kpi-chip">
                        <div class="kpi-lbl">Facturas Canceladas</div>
                        <div class="kpi-val" id="kpi-cancelado">0,00 €</div>
                    </div>
                    <div class="gs-kpi-chip kpi-ok" id="kpi-box-dif">
                        <div class="kpi-lbl">Anticipo / Diferencia</div>
                        <div class="kpi-val" id="kpi-diferencia">0,00 €</div>
                    </div>
                </div>

                <!-- Bloque Datos del Cobro y Cliente -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-user"></i> Identificación del Cobro y Cliente</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="id">Nº Cobro</label>
                            <input type="text" id="id" name="id" class="form-control" maxlength="6" value="{{ old('id') }}" readonly="readonly" placeholder="Automático">
                        </div>

                        <div class="col-sm-6 gs-field">
                            <label for="CB_CCL"><span class="asterisco">(*)</span> Cliente</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CB_CCL" name="CB_CCL" class="form-control gs-fk-code" maxlength="5" value="{{ old('CB_CCL') }}" required="required" placeholder="Cód.">
                                <input type="text" id="CL_DENO" name="CL_DENO" class="form-control gs-fk-deno" value="{{ old('CL_DENO') }}" readonly="readonly" placeholder="Seleccione cliente...">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar cliente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO,CL_POB,CL_EMA,CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn crear-clave-ajena" title="Nuevo cliente" data-entidad="clientes" data-formulario="form-cobros" data-clave-ajena="CB_CCL">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-clear gs-clear-fk" data-clear="clientes" title="Limpiar cliente">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="CL_POB">Población</label>
                            <input type="text" id="CL_POB" name="CL_POB" class="form-control" value="{{ old('CL_POB') }}" readonly="readonly">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="CL_TEL">Teléfono</label>
                            <input type="text" id="CL_TEL" name="CL_TEL" class="form-control" value="{{ old('CL_TEL') }}" readonly="readonly">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-5 gs-field">
                            <label for="CB_VD">Captador / Gestor (Consultor Comercial)</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CB_VD" name="CB_VD" class="form-control gs-fk-code" maxlength="2" value="{{ old('CB_VD') }}" placeholder="Cód.">
                                <input type="text" id="VD_DENO" name="VD_DENO" class="form-control gs-fk-deno" value="{{ old('VD_DENO') }}" readonly="readonly" placeholder="Consultor comercial...">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar captador/gestor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_POB,VD_EMA,VD_TEL" data-campos-cabecera="Cód., Nombre Captador/Gestor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn crear-clave-ajena" title="Nuevo captador/gestor" data-entidad="vendedores" data-formulario="form-cobros" data-clave-ajena="CB_VD">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-clear gs-clear-fk" data-clear="vendedores" title="Limpiar captador/gestor">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field calendario-wrap">
                            <label for="CB_FEC"><span class="asterisco">(*)</span> Fecha Cobro</label>
                            <div class="calendario">
                                <input type="text" id="CB_FEC" name="CB_FEC" class="form-control" value="{{ old('CB_FEC') }}" required="required" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field calendario-wrap">
                            <label for="CB_VTO"><span class="asterisco">(*)</span> Fecha Vto.</label>
                            <div class="calendario">
                                <input type="text" id="CB_VTO" name="CB_VTO" class="form-control" value="{{ old('CB_VTO') }}" required="required" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="CB_IMPO"><span class="asterisco">(*)</span> Importe Cobro (€)</label>
                            <input type="number" id="CB_IMPO" name="CB_IMPO" step="0.01" class="form-control" style="font-weight:700; text-align:right;" value="{{ old('CB_IMPO') }}" placeholder="0.00">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="CB_TIPO"><span class="asterisco">(*)</span> Tipo Documento</label>
                            <select id="CB_TIPO" name="CB_TIPO" class="form-control" required="required">
                                <option value="C" {{ old('CB_TIPO', 'T') == 'C' ? 'selected' : '' }}>C - Efectivo</option>
                                <option value="J" {{ old('CB_TIPO', 'T') == 'J' ? 'selected' : '' }}>J - Tarjeta Crédito</option>
                                <option value="T" {{ old('CB_TIPO', 'T') == 'T' ? 'selected' : '' }}>T - Talón</option>
                                <option value="E" {{ old('CB_TIPO', 'T') == 'E' ? 'selected' : '' }}>E - Efecto</option>
                                <option value="L" {{ old('CB_TIPO', 'T') == 'L' ? 'selected' : '' }}>L - Letra Cambio</option>
                                <option value="P" {{ old('CB_TIPO', 'T') == 'P' ? 'selected' : '' }}>P - Pagaré</option>
                                <option value="R" {{ old('CB_TIPO', 'T') == 'R' ? 'selected' : '' }}>R - Recibo</option>
                                <option value="X" {{ old('CB_TIPO', 'T') == 'X' ? 'selected' : '' }}>X - Transferencia</option>
                                <option value="O" {{ old('CB_TIPO', 'T') == 'O' ? 'selected' : '' }}>O - Otros</option>
                            </select>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="CB_DTO">Nº Documento</label>
                            <input type="text" id="CB_DTO" name="CB_DTO" class="form-control" maxlength="14" value="{{ old('CB_DTO') }}" placeholder="Nº talón, pagaré, transf...">
                        </div>

                        <div class="col-sm-6 gs-field">
                            <label for="CB_BAO">Banco Origen Documento Cliente</label>
                            <input type="text" id="CB_BAO" name="CB_BAO" class="form-control" maxlength="30" value="{{ old('CB_BAO') }}" placeholder="Entidad bancaria origen del cliente">
                        </div>
                    </div>
                </div>

                <!-- Bloque Datos Remesa, Devolución y Contabilidad (C0 Datos Remesa en cobros.json) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-briefcase"></i> Datos Remesa, Devolución y Contabilidad</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="CB_EST"><span class="asterisco">(*)</span> Estado Cobro</label>
                            <select id="CB_EST" name="CB_EST" class="form-control" required="required">
                                <option value="S" {{ old('CB_EST', 'S') == 'S' ? 'selected' : '' }}>S - En cartera</option>
                                <option value="R" {{ old('CB_EST', 'S') == 'R' ? 'selected' : '' }}>R - Remesado o cobrado</option>
                                <option value="D" {{ old('CB_EST', 'S') == 'D' ? 'selected' : '' }}>D - Devuelto</option>
                                <option value="A" {{ old('CB_EST', 'S') == 'A' ? 'selected' : '' }}>A - Enviar acepto</option>
                                <option value="E" {{ old('CB_EST', 'S') == 'E' ? 'selected' : '' }}>E - Recibido Pagaré</option>
                            </select>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="CB_NRM">Nº Remesa</label>
                            <input type="text" id="CB_NRM" name="CB_NRM" class="form-control" maxlength="5" value="{{ old('CB_NRM') }}" readonly="readonly">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="CB_FREM">Fecha Remesa</label>
                            <input type="text" id="CB_FREM" name="CB_FREM" class="form-control" value="{{ old('CB_FREM') }}" readonly="readonly" placeholder="dd/mm/aaaa">
                        </div>

                        <div class="col-sm-5 gs-field">
                            <label for="CB_BAN">Nuestro Banco</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CB_BAN" name="CB_BAN" class="form-control gs-fk-code" maxlength="2" value="{{ old('CB_BAN') }}" placeholder="CdB">
                                <input type="text" id="BA_DENO" name="BA_DENO" class="form-control gs-fk-deno" value="{{ old('BA_DENO') }}" readonly="readonly" placeholder="Seleccione nuestro banco...">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar banco" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_POB" data-campos-cabecera="CdB, Nombre Nuestro Banco, Población" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-clear gs-clear-fk" data-clear="bancos" title="Limpiar banco">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="CB_GAS">Gastos Devol. (€)</label>
                            <input type="number" id="CB_GAS" name="CB_GAS" step="0.01" class="form-control" style="text-align:right;" value="{{ old('CB_GAS') }}" placeholder="0.00">
                        </div>

                        <div class="col-sm-2 gs-field calendario-wrap">
                            <label for="CB_FDV">Fecha Devol.</label>
                            <div class="calendario">
                                <input type="text" id="CB_FDV" name="CB_FDV" class="form-control" value="{{ old('CB_FDV') }}" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="CB_CTG">Cta. Cont. Gastos</label>
                            <input type="text" id="CB_CTG" name="CB_CTG" class="form-control" maxlength="10" value="{{ old('CB_CTG') }}" placeholder="Ej. 626...">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="CB_CON" title="Estado de Contabilización: E efectos, R remesa, S vto/cobro">Contabilizado?</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CB_CON" name="CB_CON" class="form-control" style="text-align:center; font-weight:700;" maxlength="1" value="{{ old('CB_CON') }}" readonly="readonly" title="E: Efectos | R: Remesa | S: Vto/Cobro">
                                <button type="button" id="btn-reset-conta" class="in-form-btn" title="Desmarcar estado contable (a_cambia_estado_contable)">
                                    <i class="glyphicon glyphicon-refresh"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="CB_CDV" title="¿Contabilizada devolución?">Conta. Devol?</label>
                            <input type="text" id="CB_CDV" name="CB_CDV" class="form-control" style="text-align:center; font-weight:700;" maxlength="1" value="{{ old('CB_CDV') }}" readonly="readonly">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label>&nbsp;</label>
                            <label class="gs-check-box" for="chk-cb-impg">
                                <input type="checkbox" id="chk-cb-impg" {{ old('CB_IMPG') == '1' ? 'checked' : '' }}>
                                <span>Impagado</span>
                            </label>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 2: FACTURAS CANCELADAS (CB_FRAS) -->
            <div id="tab-facturas" class="tab-pane fade">

                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-file"></i> Cancelación de Facturas Emitidas</span>
                        <div>
                            <button type="button" id="btn-generar-pendientes" class="gs-btn-mini" title="Busca facturas pendientes del cliente y rellena automáticamente (a_genera)">
                                <i class="glyphicon glyphicon-flash"></i> Generar Facturas Pendientes
                            </button>
                            <button type="button" id="btn-limpiar-facturas" class="gs-btn-mini-danger" style="margin-left:4px;" title="Vaciar todas las facturas canceladas">
                                <i class="glyphicon glyphicon-trash"></i> Vaciar
                            </button>
                        </div>
                    </div>

                    <!-- Barra de alta de factura cancelada -->
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="fra_codigo">Código Factura</label>
                            <div class="gs-fk-group">
                                <input type="text" id="fra_codigo" class="form-control" maxlength="7" placeholder="Nº Factura" readonly="readonly">
                                <button type="button" id="btn-buscar-fra" class="in-form-btn buscar-clave-ajena" title="Buscar factura emitida (fe_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="facturas-e" data-campos-mostrar="id,FE_FEC,FE_CCL,FE_NMCL,FE_TTT,FE_PTE" data-campos-cabecera="Nº Factura, Fecha, Cliente, Nombre Cliente, Total, Pendiente Cobro" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="fra_fecha">Fecha Factura</label>
                            <input type="text" id="fra_fecha" class="form-control" readonly="readonly" placeholder="dd/mm/aaaa">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="fra_pendiente">Pendiente Cobro (€)</label>
                            <input type="text" id="fra_pendiente" class="form-control" style="text-align:right;" readonly="readonly" placeholder="0.00">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="fra_importe">Importe Cobro (€)</label>
                            <input type="number" id="fra_importe" step="0.01" class="form-control" style="text-align:right;" placeholder="0.00">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label>&nbsp;</label>
                            <button type="button" id="btn-add-factura" class="btn btn-custom btn-custom-blue" style="width:100%; height:32px; padding:4px 10px; float:none;">
                                <i class="glyphicon glyphicon-plus"></i> Añadir
                            </button>
                        </div>
                    </div>

                    <!-- Tabla de facturas canceladas -->
                    <div class="table-responsive" style="margin-top:8px;">
                        <table class="table table-bordered table-hover" id="tabla-fras-canceladas" style="margin-bottom:0; background:#fff;">
                            <thead>
                                <tr>
                                    <th style="width:130px;">Código Factura</th>
                                    <th style="width:130px;">Fecha Factura</th>
                                    <th style="width:160px; text-align:right;">Pendiente Cobro (€)</th>
                                    <th style="width:180px; text-align:right;">Importe Cobro (€)</th>
                                    <th style="width:80px; text-align:center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-fras-canceladas">
                                <tr>
                                    <td colspan="5" class="text-center text-muted" style="padding:18px;">
                                        Sin facturas canceladas (cobro como anticipo si tiene importe).
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-right">Totales:</td>
                                    <td class="text-right" id="ft-total-pendiente">0,00 €</td>
                                    <td class="text-right" id="ft-total-cancelado">0,00 €</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>

            <!-- TAB 3: OBRA, INMUEBLE Y OBSERVACIONES -->
            <div id="tab-otros" class="tab-pane fade">

                <!-- Obra y Jefe de Obra (CB_OB, OB_JFO, JF_DENO en cobros.json / a_desp_leer) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-wrench"></i> Obra Relacionada y Jefe de Obra</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="CB_OB">Obra Relacionada</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CB_OB" name="CB_OB" class="form-control gs-fk-code" maxlength="5" value="{{ old('CB_OB') }}" placeholder="Cód.">
                                <input type="text" id="CB_NOB" name="CB_NOB" class="form-control gs-fk-deno" value="{{ old('CB_NOB') }}" readonly="readonly" placeholder="Sin obra asignada">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar obra" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="obras" data-campos-mostrar="id,OB_DENO,OB_CCL,OB_EST" data-campos-cabecera="Cód. Obra, Denominación Obra, Cliente, Estado" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-clear gs-clear-fk" data-clear="obras" title="Limpiar obra">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-6 gs-field">
                            <label for="OB_JFO">Jefe de Obra</label>
                            <div class="gs-fk-group">
                                <input type="text" id="OB_JFO" name="OB_JFO" class="form-control gs-fk-code" value="{{ old('OB_JFO') }}" readonly="readonly" placeholder="Cód.">
                                <input type="text" id="JF_DENO" name="JF_DENO" class="form-control gs-fk-deno" value="{{ old('JF_DENO') }}" readonly="readonly" placeholder="Se carga automáticamente desde la obra">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inmueble en Venta (CB_IV en Dcts cobros.json / Panel P4) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-home"></i> Inmueble en Venta (Módulo Promoción)</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-8 gs-field">
                            <label for="CB_IV">Inmueble en Venta</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CB_IV" name="CB_IV" class="form-control gs-fk-code" maxlength="5" value="{{ old('CB_IV') }}" placeholder="Cód.">
                                <input type="text" id="II_DENO" name="II_DENO" class="form-control gs-fk-deno" value="{{ old('II_DENO') }}" readonly="readonly" placeholder="Sin inmueble asociado">
                                <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar inmueble en venta" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="promo-in-ven" data-campos-mostrar="id,II_DENO,II_PROM" data-campos-cabecera="Cód., Denominación Inmueble, Promoción" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-clear gs-clear-fk" data-clear="promo-in-ven" title="Limpiar inmueble">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Observaciones Internas y de Cliente (CB_OBS y CB_OBSC en cobros.json) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-comment"></i> Observaciones</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="CB_OBS">Observaciones Internas</label>
                            <textarea id="CB_OBS" name="CB_OBS" class="form-control" rows="4" placeholder="Notas internas de tesorería...">{{ old('CB_OBS') }}</textarea>
                        </div>

                        <div class="col-sm-6 gs-field">
                            <label for="CB_OBSC">Observaciones Cliente (visibles en recibo)</label>
                            <textarea id="CB_OBSC" name="CB_OBSC" class="form-control" rows="4" placeholder="Observaciones impresas en el recibo para el cliente...">{{ old('CB_OBSC') }}</textarea>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Metadatos para compatibilidad con scripts.js -->
        <input type="hidden" data-entidad="cobros" data-campos="id,CB_DTO,CB_CCL,CL_DENO,CL_POB,CL_TEL,CL_TPIVA,CB_FEC,CB_VTO,CB_TIPO,CB_BAO,CB_VD,VD_DENO,CB_NRM,CB_FREM,CB_BAN,BA_DENO,CB_GAS,CB_FDV,CB_CTG,CB_CON,CB_CDV,CB_IMPO,CB_OB,CB_NOB,CB_IV,II_DENO" data-campos-boleanos="" data-campos-select="CB_TIPO,CB_EST" data-campos-grid="" data-campos-textarea="CB_OBS,CB_OBSC" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CB_CCL,CL_DENO,CL_POB,CL_TEL,CL_VEN|CB_VD,VD_DENO,CL_TPIVA">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CB_VD,VD_DENO">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CB_BAN,BA_DENO">
        <input type="hidden" data-entidad="obras" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CB_OB,OB_DENO|CB_NOB,OB_JFO">
        <input type="hidden" data-entidad="promo-in-ven" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CB_IV,II_DENO">
        <input type="hidden" data-entidad="facturas-e" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|fra_codigo,FE_FEC|fra_fecha,FE_PTE|fra_pendiente">

    </form>
</div>

<script>
    var facturasCanceladas = [];
    var facturaPendienteSel = null;

    var ESTADOS_COBRO = {
        'S': 'En cartera',
        'R': 'Remesado o cobrado',
        'D': 'Devuelto',
        'A': 'Enviar acepto',
        'E': 'Recibido Pagaré'
    };

    var TIPOS_COBRO = {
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

    function fmtEur(n) {
        var val = parseFloat(n);
        if (isNaN(val)) val = 0;
        return val.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    }

    function escapeHtmlCobro(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function mostrarAlertaCobro(tipo, mensaje) {
        var $al = $('#alert_cobros');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje + '<button type="button" class="close" onclick="$(\'#alert_cobros\').hide();">&times;</button>')
           .show();
    }

    function fechaHoyStr() {
        var d = new Date();
        var dd = ('0' + d.getDate()).slice(-2);
        var mm = ('0' + (d.getMonth() + 1)).slice(-2);
        return dd + '/' + mm + '/' + d.getFullYear();
    }

    function sincronizarHiddenFacturas() {
        var payload = [];
        for (var i = 0; i < facturasCanceladas.length; i++) {
            var f = facturasCanceladas[i];
            if (f.codigo && Math.abs(parseFloat(f.importe) || 0) > 0.0001) {
                payload.push({ c0: f.codigo, c1: Math.round((parseFloat(f.importe) || 0) * 100) / 100 });
            }
        }
        $('#CB_FRAS').val(JSON.stringify(payload));
    }

    function actualizarResumenYCabecera() {
        var impo = parseFloat($('#CB_IMPO').val());
        if (isNaN(impo)) impo = 0;

        var totalPend = 0;
        var totalCanc = 0;
        for (var i = 0; i < facturasCanceladas.length; i++) {
            totalPend += parseFloat(facturasCanceladas[i].pendiente) || 0;
            totalCanc += parseFloat(facturasCanceladas[i].importe) || 0;
        }
        totalPend = Math.round(totalPend * 100) / 100;
        totalCanc = Math.round(totalCanc * 100) / 100;
        var dif = Math.round((impo - totalCanc) * 100) / 100;

        $('#kpi-importe').text(fmtEur(impo));
        $('#kpi-cancelado').text(fmtEur(totalCanc));
        $('#kpi-diferencia').text(fmtEur(dif));
        $('#ft-total-pendiente').text(fmtEur(totalPend));
        $('#ft-total-cancelado').text(fmtEur(totalCanc));
        $('#badge-num-fras').text(facturasCanceladas.length);

        var $boxDif = $('#kpi-box-dif');
        $boxDif.removeClass('kpi-ok kpi-warn');
        var descuadre = (impo > 0 && totalCanc > impo + 0.005)
            || (impo === 0 && Math.abs(totalCanc) > 0.005)
            || (impo < 0 && totalCanc < impo - 0.005);
        if (descuadre) {
            $boxDif.addClass('kpi-warn');
        } else {
            $boxDif.addClass('kpi-ok');
        }

        // Actualizar cabecera y botón borrar
        var idVal = $.trim($('#id').val());
        var cliDeno = $.trim($('#CL_DENO').val());
        var estVal = $('#CB_EST').val() || 'S';
        var estLbl = ESTADOS_COBRO[estVal] || estVal;

        if (idVal !== '') {
            var html = 'Cobro nº ' + escapeHtmlCobro(idVal);
            if (cliDeno !== '') html += ' — ' + escapeHtmlCobro(cliDeno);
            html += ' · ' + fmtEur(impo);
            html += '<span class="estado-badge estado-' + escapeHtmlCobro(estVal) + '">' + escapeHtmlCobro(estVal + ' - ' + estLbl) + '</span>';
            $('#lbl-cabecera-cobro').html(html);
            $('.borrar-cobros').attr('href', '/borrar_en_cobros/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-cobro').text('Nuevo Cobro / Sin selección');
            $('.borrar-cobros').attr('href', '#');
        }

        $('#form-cobros').attr('action', '/' + (sessionStorage.accion || 'insertar') + '_en_cobros');
        sincronizarHiddenFacturas();
    }

    function renderTablaFacturas() {
        var $tb = $('#tbody-fras-canceladas');
        $tb.empty();

        if (!facturasCanceladas.length) {
            $tb.html('<tr><td colspan="5" class="text-center text-muted" style="padding:18px;">Sin facturas canceladas (cobro como anticipo si tiene importe).</td></tr>');
            actualizarResumenYCabecera();
            return;
        }

        for (var i = 0; i < facturasCanceladas.length; i++) {
            var f = facturasCanceladas[i];
            var tr = '<tr>'
                + '<td><strong>' + escapeHtmlCobro(f.codigo) + '</strong></td>'
                + '<td>' + escapeHtmlCobro(f.fecha || '—') + '</td>'
                + '<td class="text-right">' + (f.pendiente !== null && f.pendiente !== undefined && f.pendiente !== '' ? fmtEur(f.pendiente) : '—') + '</td>'
                + '<td class="text-right"><input type="number" step="0.01" class="gs-inline-input inp-fra-impo" data-idx="' + i + '" value="' + (parseFloat(f.importe) || 0).toFixed(2) + '"></td>'
                + '<td class="text-center"><button type="button" class="gs-btn-mini-danger btn-del-fra" data-idx="' + i + '" title="Quitar factura"><i class="glyphicon glyphicon-trash"></i></button></td>'
                + '</tr>';
            $tb.append(tr);
        }

        actualizarResumenYCabecera();
    }

    function parsearFacturasRaw(raw) {
        var arr = raw;
        if (typeof raw === 'string') {
            try { arr = JSON.parse(raw); } catch (e) { arr = []; }
        }
        if (!Array.isArray(arr)) return [];

        var res = [];
        for (var i = 0; i < arr.length; i++) {
            var item = arr[i];
            if (!item) continue;
            var codigo = '', importe = 0, fecha = '', pendiente = null;
            if (Array.isArray(item)) {
                codigo = $.trim(String(item[0] || ''));
                // ws-web set_clave_ajena inserta FE_CCL en pos 1 -> [nfr, rel, impo]
                if (item.length >= 3) {
                    importe = parseFloat(item[2]) || 0;
                } else {
                    importe = parseFloat(item[1]) || 0;
                }
            } else if (typeof item === 'object') {
                codigo = $.trim(String(item.c0 || item.codigo || item.factura || ''));
                importe = parseFloat(item.c1 !== undefined ? item.c1 : (item.importe !== undefined ? item.importe : 0)) || 0;
                fecha = item.fecha || '';
                pendiente = item.pendiente !== undefined ? item.pendiente : null;
            }
            if (codigo !== '') {
                res.push({
                    codigo: codigo,
                    fecha: fecha,
                    pendiente: pendiente,
                    importe: Math.round(importe * 100) / 100
                });
            }
        }
        return res;
    }

    function cargarInfoExtraCobro() {
        var frasIds = facturasCanceladas.map(function (f) { return f.codigo; });
        var cbOb = $.trim($('#CB_OB').val());
        var cbIv = $.trim($('#CB_IV').val());
        var cbBan = $.trim($('#CB_BAN').val());

        if (!frasIds.length && cbOb === '' && cbIv === '' && cbBan === '') {
            return;
        }

        $.ajax({
            type: 'POST',
            url: '/cobros/info_extra',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                facturas: JSON.stringify(frasIds),
                CB_OB: cbOb,
                CB_IV: cbIv,
                CB_BAN: cbBan
            },
            success: function (resp) {
                if (!resp || !resp.ok) return;

                if (resp.facturas) {
                    var cambio = false;
                    for (var i = 0; i < facturasCanceladas.length; i++) {
                        var det = resp.facturas[facturasCanceladas[i].codigo];
                        if (det) {
                            facturasCanceladas[i].fecha = det.FE_FEC || '';
                            facturasCanceladas[i].pendiente = det.FE_PTE;
                            cambio = true;
                        }
                    }
                    if (cambio) renderTablaFacturas();
                }

                if (resp.obra) {
                    if ($.trim($('#CB_NOB').val()) === '' && resp.obra.CB_NOB) {
                        $('#CB_NOB').val(resp.obra.CB_NOB);
                    }
                    $('#OB_JFO').val(resp.obra.OB_JFO || '');
                    $('#JF_DENO').val(resp.obra.JF_DENO || '');
                }

                if (resp.inmueble && $.trim($('#II_DENO').val()) === '') {
                    $('#II_DENO').val(resp.inmueble.II_DENO || '');
                }

                if (resp.banco && $.trim($('#BA_DENO').val()) === '') {
                    $('#BA_DENO').val(resp.banco.BA_DENO || '');
                }
            }
        });
    }

    function listaATextoJs(val) {
        if (Array.isArray(val)) {
            return val.map(function (el) {
                if (el && typeof el === 'object' && el.c0 !== undefined) return String(el.c0);
                return String(el || '');
            }).join('\n');
        }
        return val ? String(val) : '';
    }

    function poblarFormularioCobro(reg) {
        if (!reg || typeof reg !== 'object') return;

        $('#id').val(reg.id || '');
        $('#CB_CCL').val(reg.CB_CCL || '');
        $('#CL_DENO').val(reg.CL_DENO || reg.CB_NMCL || '');
        $('#CL_POB').val(reg.CL_POB || '');
        $('#CL_TEL').val(reg.CL_TEL || '');
        $('#CL_TPIVA').val(reg.CL_TPIVA || '');

        $('#CB_VD').val(reg.CB_VD || '');
        $('#VD_DENO').val(reg.VD_DENO || '');

        $('#CB_FEC').val(reg.CB_FEC || '');
        $('#CB_VTO').val(reg.CB_VTO || '');
        $('#CB_DTO').val(reg.CB_DTO || '');
        $('#CB_TIPO').val(reg.CB_TIPO || 'T');
        $('#CB_BAO').val(reg.CB_BAO || '');
        $('#CB_IMPO').val(reg.CB_IMPO !== undefined && reg.CB_IMPO !== '' ? reg.CB_IMPO : '');

        $('#CB_EST').val(reg.CB_EST || 'S');
        $('#CB_NRM').val(reg.CB_NRM || '');
        $('#CB_FREM').val(reg.CB_FREM || '');
        $('#CB_BAN').val(reg.CB_BAN || '');
        $('#BA_DENO').val(reg.BA_DENO || reg.CB_NMBA || '');

        $('#CB_GAS').val(reg.CB_GAS !== undefined && reg.CB_GAS !== '' ? reg.CB_GAS : '');
        $('#CB_FDV').val(reg.CB_FDV || '');
        $('#CB_CTG').val(reg.CB_CTG || '');
        $('#CB_CON').val(reg.CB_CON || '');
        $('#CB_CDV').val(reg.CB_CDV || '');

        var impg = parseInt(reg.CB_IMPG || 0, 10) === 1;
        $('#chk-cb-impg').prop('checked', impg);
        $('#CB_IMPG_HIDDEN').val(impg ? '1' : '0');

        $('#CB_OB').val(reg.CB_OB || '');
        $('#CB_NOB').val(reg.CB_NOB || reg.OB_DENO || '');
        $('#OB_JFO').val(reg.OB_JFO || '');
        $('#JF_DENO').val(reg.JF_DENO || '');

        $('#CB_IV').val(reg.CB_IV || '');
        $('#II_DENO').val(reg.II_DENO || '');

        $('#CB_OBS').val(listaATextoJs(reg.CB_OBS));
        $('#CB_OBSC').val(listaATextoJs(reg.CB_OBSC));

        facturasCanceladas = parsearFacturasRaw(reg.CB_FRAS || []);
        renderTablaFacturas();
        cargarInfoExtraCobro();
    }

    function validarEnvioCobro() {
        sincronizarHiddenFacturas();
        $('#CB_IMPG_HIDDEN').val($('#chk-cb-impg').is(':checked') ? '1' : '0');

        var ccl = $.trim($('#CB_CCL').val());
        if (ccl === '') {
            mostrarAlertaCobro('danger', 'Debe seleccionar un cliente antes de guardar.');
            return false;
        }

        var impo = parseFloat($('#CB_IMPO').val());
        if (isNaN(impo)) impo = 0;
        var totalCanc = 0;
        for (var i = 0; i < facturasCanceladas.length; i++) {
            totalCanc += parseFloat(facturasCanceladas[i].importe) || 0;
        }
        totalCanc = Math.round(totalCanc * 100) / 100;
        impo = Math.round(impo * 100) / 100;

        if ((impo > 0 && totalCanc > impo + 0.005)
            || (impo === 0 && Math.abs(totalCanc) > 0.005)
            || (impo < 0 && totalCanc < impo - 0.005)) {
            mostrarAlertaCobro('danger', 'No coincide el importe del documento (' + fmtEur(impo) + ') con la suma de facturas canceladas (' + fmtEur(totalCanc) + '). Revise los importes.');
            return false;
        }

        if (!confirm('¿Desea guardar los datos de este cobro?')) {
            return false;
        }

        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    function confirmarBorradoCobro() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaCobro('warning', 'Seleccione primero un cobro existente para poder eliminarlo.');
            return false;
        }
        var est = $('#CB_EST').val();
        if (est !== 'S') {
            mostrarAlertaCobro('danger', 'No puede eliminar un cobro cuyo estado sea distinto de "S - En cartera".');
            return false;
        }
        var nrm = $.trim($('#CB_NRM').val());
        if (nrm !== '') {
            mostrarAlertaCobro('danger', 'No puede eliminar un cobro incluido en la remesa nº ' + escapeHtmlCobro(nrm) + '.');
            return false;
        }
        var con = $.trim($('#CB_CON').val());
        if (con === 'S' || con === 'E') {
            mostrarAlertaCobro('danger', 'No puede eliminar un cobro que ya está contabilizado (' + escapeHtmlCobro(con) + ').');
            return false;
        }
        var cdob = $.trim($('#CB_OB').val());
        if (cdob !== '') {
            return confirm('ATENCIÓN: Este cobro pertenece a la obra ' + cdob + ' y la Previsión de Tesorería quedará descuadrada. Deberá modificar los vencimientos en dicha obra.\n\n¿Está seguro de querer eliminarlo?');
        }
        return confirm('¿Desea eliminar el cobro nº ' + idVal + '?');
    }

    function cargarCobroPorId(id) {
        if (!id) return;
        $.ajax({
            type: 'POST',
            url: '/obtener_registro/cobros/' + encodeURIComponent(id),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (data) {
                if (data && data.registro && data.registro.id) {
                    sessionStorage.accion = 'actualizar';
                    poblarFormularioCobro(data.registro);
                }
            }
        });
    }

    function abrirVistaImprimibleRecibo() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaCobro('warning', 'Debe guardar o seleccionar un cobro antes de imprimir el recibo.');
            return;
        }
        var esAnticipo = facturasCanceladas.length === 0;
        var tituloDoc = esAnticipo ? 'RECIBO DE ANTICIPO DE CLIENTE' : 'RECIBO DE COBRO';
        var impo = parseFloat($('#CB_IMPO').val()) || 0;
        var tipoTxt = TIPOS_COBRO[$('#CB_TIPO').val()] || $('#CB_TIPO').val();
        var estTxt = ESTADOS_COBRO[$('#CB_EST').val()] || $('#CB_EST').val();
        var obsCliente = $.trim($('#CB_OBSC').val());

        var filasFras = '';
        if (!esAnticipo) {
            for (var i = 0; i < facturasCanceladas.length; i++) {
                var f = facturasCanceladas[i];
                filasFras += '<tr><td>' + escapeHtmlCobro(f.codigo) + '</td><td>' + escapeHtmlCobro(f.fecha || '—') + '</td><td style="text-align:right;">' + fmtEur(f.importe) + '</td></tr>';
            }
        }

        var w = window.open('', '_blank', 'width=820,height=640');
        w.document.write('<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Recibo Cobro ' + escapeHtmlCobro(idVal) + '</title>'
            + '<style>body{font-family:Arial,sans-serif;color:#1e293b;margin:28px;} .head{display:flex;justify-content:space-between;border-bottom:3px solid #ea580c;padding-bottom:12px;margin-bottom:20px;}'
            + 'h1{margin:0;font-size:20px;color:#9a3412;} .box{border:1px solid #fed7aa;background:#fffbf5;border-radius:6px;padding:12px 16px;margin-bottom:16px;}'
            + 'table{width:100%;border-collapse:collapse;margin-top:8px;} th,td{border:1px solid #e2e8f0;padding:8px;font-size:13px;} th{background:#fff7ed;color:#9a3412;text-align:left;}'
            + '.total{font-size:20px;font-weight:700;color:#9a3412;text-align:right;margin-top:10px;} .no-print{margin-top:20px;text-align:right;} @media print{.no-print{display:none;}}</style></head><body>'
            + '<div class="head"><div><h1>' + tituloDoc + '</h1><div style="font-size:13px;color:#57534e;margin-top:4px;">Cartera Cobros · ayCloud</div></div>'
            + '<div style="text-align:right;"><div><strong>Nº Cobro:</strong> ' + escapeHtmlCobro(idVal) + '</div><div><strong>Fecha:</strong> ' + escapeHtmlCobro($('#CB_FEC').val()) + '</div><div><strong>Vencimiento:</strong> ' + escapeHtmlCobro($('#CB_VTO').val()) + '</div></div></div>'
            + '<div class="box"><div><strong>Cliente:</strong> ' + escapeHtmlCobro($('#CB_CCL').val()) + ' — ' + escapeHtmlCobro($('#CL_DENO').val()) + '</div>'
            + '<div><strong>Población:</strong> ' + escapeHtmlCobro($('#CL_POB').val() || '—') + ' &nbsp;|&nbsp; <strong>Teléfono:</strong> ' + escapeHtmlCobro($('#CL_TEL').val() || '—') + '</div>'
            + '<div><strong>Forma / Tipo:</strong> ' + escapeHtmlCobro(tipoTxt) + ' &nbsp;|&nbsp; <strong>Documento:</strong> ' + escapeHtmlCobro($('#CB_DTO').val() || '—') + ' &nbsp;|&nbsp; <strong>Estado:</strong> ' + escapeHtmlCobro(estTxt) + '</div>'
            + ($('#CB_OB').val() ? '<div><strong>Obra:</strong> ' + escapeHtmlCobro($('#CB_OB').val()) + ' — ' + escapeHtmlCobro($('#CB_NOB').val()) + '</div>' : '')
            + '</div>'
            + (esAnticipo
                ? '<div class="box"><strong>Concepto:</strong> Entrega a cuenta / Anticipo de cliente.</div>'
                : '<table><thead><tr><th>Nº Factura</th><th>Fecha Factura</th><th style="text-align:right;">Importe Aplicado</th></tr></thead><tbody>' + filasFras + '</tbody></table>')
            + '<div class="total">IMPORTE TOTAL: ' + fmtEur(impo) + '</div>'
            + (obsCliente !== '' ? '<div class="box" style="margin-top:16px;"><strong>Observaciones:</strong><br>' + escapeHtmlCobro(obsCliente).replace(/\n/g, '<br>') + '</div>' : '')
            + '<div class="no-print"><button onclick="window.print()" style="padding:8px 18px;background:#ea580c;color:#fff;border:none;border-radius:5px;font-weight:700;cursor:pointer;">Imprimir</button></div>'
            + '</body></html>');
        w.document.close();
    }

    $(document).ready(function () {
        // Rutas origen para navegación interna
        var rutas_origen = [];
        try { rutas_origen = JSON.parse(sessionStorage.rutas_origen || '[]'); } catch (e) { rutas_origen = []; }
        var ruta_actual = window.location.href;
        if (!rutas_origen.length || rutas_origen[rutas_origen.length - 1] !== ruta_actual) {
            rutas_origen.push(ruta_actual);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        sessionStorage.entidad = 'cobros';
        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
        @if (session()->get('accion'))
            sessionStorage.accion = "{{ session()->get('accion') }}";
            <?php session()->forget('accion'); ?>
        @endif

        // Envolver escribirDatos para manejar cobros y todas las claves ajenas
        var originalEscribirDatos = window.escribirDatos;
        window.escribirDatos = function (datos, entidad, campos_clave_ajena, campos_a_mostrar) {
            if (entidad === 'cobros') {
                poblarFormularioCobro(datos);
                return;
            }
            if (entidad === 'clientes') {
                $('#CB_CCL').val(datos.id || '');
                $('#CL_DENO').val(datos.CL_DENO || '');
                $('#CL_POB').val(datos.CL_POB || '');
                $('#CL_TEL').val(datos.CL_TEL || '');
                $('#CL_TPIVA').val(datos.CL_TPIVA || '');
                if (datos.CL_VEN) {
                    $('#CB_VD').val(datos.CL_VEN);
                    $('#VD_DENO').val(datos.VD_DENO || '');
                }
                actualizarResumenYCabecera();
                return;
            }
            if (entidad === 'vendedores') {
                $('#CB_VD').val(datos.id || '');
                $('#VD_DENO').val(datos.VD_DENO || '');
                return;
            }
            if (entidad === 'bancos') {
                $('#CB_BAN').val(datos.id || '');
                $('#BA_DENO').val(datos.BA_DENO || '');
                return;
            }
            if (entidad === 'obras') {
                $('#CB_OB').val(datos.id || '');
                $('#CB_NOB').val(datos.OB_DENO || '');
                $('#OB_JFO').val(datos.OB_JFO || '');
                $('#JF_DENO').val('');
                cargarInfoExtraCobro();
                return;
            }
            if (entidad === 'promo-in-ven') {
                $('#CB_IV').val(datos.id || '');
                $('#II_DENO').val(datos.II_DENO || '');
                return;
            }
            if (entidad === 'facturas-e') {
                var nfr = $.trim(String(datos.id || ''));
                var cclCobro = $.trim($('#CB_CCL').val());
                var cclFra = $.trim(String(datos.FE_CCL || ''));

                if (cclCobro !== '' && cclFra !== '' && cclFra !== cclCobro) {
                    if (!confirm('Esta factura pertenece al cliente ' + cclFra + ', distinto del cliente del cobro (' + cclCobro + ').\n¿Aceptar de todas formas?')) {
                        return;
                    }
                }
                for (var i = 0; i < facturasCanceladas.length; i++) {
                    if (facturasCanceladas[i].codigo === nfr) {
                        mostrarAlertaCobro('warning', 'La factura ' + escapeHtmlCobro(nfr) + ' ya está incluida en la lista.');
                        return;
                    }
                }

                var pte = parseFloat(datos.FE_PTE);
                if (isNaN(pte)) pte = 0;
                if (Math.abs(pte) < 0.005) {
                    mostrarAlertaCobro('warning', 'La factura ' + escapeHtmlCobro(nfr) + ' ya está cobrada (pendiente 0,00 €).');
                    return;
                }

                // Calcular importe sugerido (a_pone_impo_cobro)
                var impoCobro = parseFloat($('#CB_IMPO').val());
                var cancelado = 0;
                for (var j = 0; j < facturasCanceladas.length; j++) {
                    cancelado += parseFloat(facturasCanceladas[j].importe) || 0;
                }
                var sugerido = pte;
                if (!isNaN(impoCobro) && Math.abs(impoCobro) > 0.005) {
                    var resto = Math.round((impoCobro - cancelado) * 100) / 100;
                    if (impoCobro > 0) {
                        sugerido = resto > pte ? pte : (resto > 0 ? resto : pte);
                    } else {
                        sugerido = resto < pte ? pte : (resto < 0 ? resto : pte);
                    }
                }

                facturaPendienteSel = {
                    codigo: nfr,
                    fecha: datos.FE_FEC || '',
                    pendiente: Math.round(pte * 100) / 100
                };
                $('#fra_codigo').val(nfr);
                $('#fra_fecha').val(datos.FE_FEC || '');
                $('#fra_pendiente').val(pte.toFixed(2));
                $('#fra_importe').val((Math.round(sugerido * 100) / 100).toFixed(2)).focus();
                return;
            }

            if (typeof originalEscribirDatos === 'function') {
                originalEscribirDatos(datos, entidad, campos_clave_ajena, campos_a_mostrar);
            }
        };

        // Restaurar si se vuelve de crear una clave ajena
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'cobros') {
            var datosPrev = JSON.parse(sessionStorage.formulario_obj);
            sessionStorage.removeItem('origen');
            poblarFormularioCobro(datosPrev);
        } else {
            // Cargar facturas iniciales si vienen en old('CB_FRAS')
            facturasCanceladas = parsearFacturasRaw($('#CB_FRAS').val());
            renderTablaFacturas();
            if ($.trim($('#id').val()) !== '') {
                sessionStorage.accion = 'actualizar';
                cargarInfoExtraCobro();
            } else {
                // Valores por defecto en alta nueva (cobros.json)
                if ($.trim($('#CB_FEC').val()) === '') {
                    $('#CB_FEC').val(fechaHoyStr());
                }
                if ($.trim($('#CB_VTO').val()) === '') {
                    $('#CB_VTO').val($('#CB_FEC').val());
                }
            }
        }

        // Autocarga por parámetro ?id=
        @if (!empty($valor_inicial) && !old('id'))
            cargarCobroPorId("{{ addslashes($valor_inicial) }}");
        @endif

        // Eventos reactivos de importes y estado
        $('#CB_IMPO, #CB_EST').on('input change', actualizarResumenYCabecera);
        $('#CB_FEC').on('change', function () {
            if ($.trim($('#CB_VTO').val()) === '') {
                $('#CB_VTO').val($(this).val());
            }
        });
        $('#chk-cb-impg').on('change', function () {
            $('#CB_IMPG_HIDDEN').val($(this).is(':checked') ? '1' : '0');
        });

        // Limpiar claves ajenas
        $('.gs-clear-fk').on('click', function () {
            var tipo = $(this).data('clear');
            if (tipo === 'clientes') {
                $('#CB_CCL, #CL_DENO, #CL_POB, #CL_TEL, #CL_TPIVA').val('');
                actualizarResumenYCabecera();
            } else if (tipo === 'vendedores') {
                $('#CB_VD, #VD_DENO').val('');
            } else if (tipo === 'bancos') {
                $('#CB_BAN, #BA_DENO').val('');
            } else if (tipo === 'obras') {
                $('#CB_OB, #CB_NOB, #OB_JFO, #JF_DENO').val('');
            } else if (tipo === 'promo-in-ven') {
                $('#CB_IV, #II_DENO').val('');
            }
        });

        // Desmarcar estado contable (a_cambia_estado_contable)
        $('#btn-reset-conta').on('click', function () {
            if ($.trim($('#CB_CON').val()) === '') return;
            if (confirm('¿Desea cambiar el estado contable del cobro a "No contabilizado"? (Recuerde pulsar Guardar para aplicar el cambio).')) {
                $('#CB_CON').val('');
            }
        });

        // Añadir factura a la tabla
        $('#btn-add-factura').on('click', function () {
            var cod = $.trim($('#fra_codigo').val());
            var impoFra = parseFloat($('#fra_importe').val());
            if (cod === '') {
                mostrarAlertaCobro('warning', 'Seleccione primero una factura emitida usando la lupa.');
                return;
            }
            if (isNaN(impoFra) || Math.abs(impoFra) < 0.005) {
                mostrarAlertaCobro('warning', 'Indique un importe de cobro distinto de cero.');
                return;
            }
            for (var i = 0; i < facturasCanceladas.length; i++) {
                if (facturasCanceladas[i].codigo === cod) {
                    mostrarAlertaCobro('warning', 'La factura ' + escapeHtmlCobro(cod) + ' ya figura en la lista.');
                    return;
                }
            }

            facturasCanceladas.push({
                codigo: cod,
                fecha: $('#fra_fecha').val() || (facturaPendienteSel ? facturaPendienteSel.fecha : ''),
                pendiente: facturaPendienteSel ? facturaPendienteSel.pendiente : (parseFloat($('#fra_pendiente').val()) || 0),
                importe: Math.round(impoFra * 100) / 100
            });

            // Si el importe del cobro estaba vacío o a 0, actualizarlo automáticamente
            var impoActual = parseFloat($('#CB_IMPO').val());
            if (isNaN(impoActual) || impoActual === 0) {
                var suma = 0;
                for (var k = 0; k < facturasCanceladas.length; k++) {
                    suma += parseFloat(facturasCanceladas[k].importe) || 0;
                }
                $('#CB_IMPO').val((Math.round(suma * 100) / 100).toFixed(2));
            }

            $('#fra_codigo, #fra_fecha, #fra_pendiente, #fra_importe').val('');
            facturaPendienteSel = null;
            renderTablaFacturas();
        });

        // Editar importe inline o eliminar fila de factura cancelada
        $('#tbody-fras-canceladas').on('input change', '.inp-fra-impo', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && facturasCanceladas[idx]) {
                facturasCanceladas[idx].importe = Math.round((parseFloat($(this).val()) || 0) * 100) / 100;
                actualizarResumenYCabecera();
            }
        });

        $('#tbody-fras-canceladas').on('click', '.btn-del-fra', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx)) {
                facturasCanceladas.splice(idx, 1);
                renderTablaFacturas();
            }
        });

        $('#btn-limpiar-facturas').on('click', function () {
            if (!facturasCanceladas.length) return;
            if (confirm('¿Desea vaciar todas las facturas canceladas de este cobro?')) {
                facturasCanceladas = [];
                renderTablaFacturas();
            }
        });

        // Botón Generar Facturas Pendientes (a_genera en cobros_client.py)
        $('#btn-generar-pendientes').on('click', function () {
            var cc = $.trim($('#CB_CCL').val());
            if (cc === '') {
                mostrarAlertaCobro('warning', 'Debe seleccionar un cliente antes de generar facturas pendientes.');
                return;
            }
            if (facturasCanceladas.length > 0) {
                mostrarAlertaCobro('warning', 'Ya existen facturas canceladas en el cobro. Vacíe la lista antes de generar automáticamente.');
                return;
            }

            var $btn = $(this);
            $btn.prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '/cobros/facturas_pendientes/' + encodeURIComponent(cc),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function (resp) {
                    if (!resp || !resp.ok) {
                        mostrarAlertaCobro('danger', (resp && resp.error) || 'No se pudieron consultar las facturas pendientes.');
                        return;
                    }
                    var lista = resp.facturas || [];
                    if (!lista.length) {
                        mostrarAlertaCobro('info', 'El cliente ' + escapeHtmlCobro(cc) + ' no tiene facturas emitidas pendientes de cobro.');
                        return;
                    }

                    var impo = parseFloat($('#CB_IMPO').val());
                    if (isNaN(impo)) impo = 0;
                    var cobrado = 0;
                    var generadas = [];

                    for (var i = 0; i < lista.length; i++) {
                        var f = lista[i];
                        var pte = parseFloat(f.FE_PTE) || 0;
                        var rx = pte;

                        if (impo > 0) {
                            if (cobrado >= impo - 0.005) break;
                            rx = (cobrado + pte <= impo) ? pte : (impo - cobrado);
                        } else if (impo < 0) {
                            if (cobrado <= impo + 0.005) break;
                            rx = (cobrado + pte >= impo) ? pte : (impo - cobrado);
                        }

                        rx = Math.round(rx * 100) / 100;
                        if (Math.abs(rx) > 0.005) {
                            cobrado = Math.round((cobrado + rx) * 100) / 100;
                            generadas.push({
                                codigo: f.id,
                                fecha: f.FE_FEC || '',
                                pendiente: pte,
                                importe: rx
                            });
                        }
                    }

                    facturasCanceladas = generadas;
                    if (impo === 0 && Math.abs(cobrado) > 0.005) {
                        $('#CB_IMPO').val(cobrado.toFixed(2));
                    }
                    renderTablaFacturas();
                    mostrarAlertaCobro('success', 'Se han cargado ' + generadas.length + ' factura(s) pendiente(s) por importe de ' + fmtEur(cobrado) + '.');
                },
                error: function () {
                    mostrarAlertaCobro('danger', 'Error al consultar las facturas pendientes del cliente.');
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });

        // Imprimir Recibo
        $('#btn-imprimir-recibo').on('click', abrirVistaImprimibleRecibo);

        actualizarResumenYCabecera();
    });
</script>

@include('layouts.formulario_busqueda')
@endsection
