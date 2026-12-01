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

    #form-vendedores .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
    }
    #form-vendedores .gs-row {
        margin-bottom: 12px;
    }
    #form-vendedores .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-vendedores .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-vendedores .gs-field textarea.form-control {
        height: auto;
        min-height: 112px;
        resize: vertical;
    }
    #form-vendedores .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-vendedores .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-vendedores .gs-fk-group .gs-fk-code {
        width: 66px !important;
        flex: 0 0 66px;
        text-align: center;
        font-weight: 700;
    }
    #form-vendedores .gs-fk-group .gs-fk-cp {
        width: 100% !important;
        flex: 1 1 auto;
    }
    #form-vendedores .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
        background: #f8fafc;
    }
    #form-vendedores .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
    #form-vendedores .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-vendedores .gs-cuadro-title {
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
    .gs-cif-badge {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        padding: 1px 6px;
        border-radius: 4px;
        margin-left: 6px;
    }
    .gs-cif-ok {
        background: #dcfce7;
        color: #166534;
    }
    .gs-cif-warn {
        background: #fef3c7;
        color: #92400e;
    }
    .gs-grid-table {
        width: 100%;
        margin-bottom: 6px;
        background: #ffffff;
        border: 1px solid #fed7aa;
    }
    .gs-grid-table thead th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 11.5px;
        font-weight: 700;
        text-align: center;
        border-bottom: 2px solid #fdba74 !important;
        padding: 6px 5px !important;
        white-space: nowrap;
    }
    .gs-grid-table tbody td,
    .gs-grid-table tfoot td {
        padding: 4px 5px !important;
        vertical-align: middle !important;
        font-size: 12px;
    }
    .gs-grid-table input.form-control {
        height: 28px !important;
        padding: 2px 6px !important;
        font-size: 12px !important;
    }
    .gs-grid-table tfoot td {
        background: #fff7ed;
        font-weight: 700;
        color: #9a3412;
        text-align: right;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página (TITULO y P2: Captadores / Gestores en vendedores.json) -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Captadores / Gestores</span>
        <span class="header-info-pill" id="lbl-cabecera-vendedor">
            {{ old('id') ? ('Captador/Gestor ' . old('id') . ' — ' . (old('VD_DENO') ?: 'Sin nombre')) : 'Nuevo Captador / Gestor' }}
        </span>
    </h2>

    <!-- Formulario principal de Captadores / Gestores (VR_FIJAS: vendedores, CDVD, TBG) -->
    <form method="POST" class="form-horizontal" id="form-vendedores" data-entidad="vendedores" onsubmit="return prepararEnvioVendedor();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-vendedores btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoVendedor();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- BTS: Buscar / Lista selectiva modal (vd_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Captadores / Gestores (vd_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_POB,VD_EMA,VD_TEL" data-campos-cabecera="CDV, Nombre Captador / Gestor, Población, E-mail, Teléfonos">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="vendedores">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de este captador / gestor?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="vendedores">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_11" title="Ayuda de Captadores / Gestores">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Errores de validación del servidor y mensajes flash -->
        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_vendedores" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestañas -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active">
                <a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-user"></i> 1. General</a>
            </li>
            <li>
                <a href="#tab2" data-toggle="tab"><i class="glyphicon glyphicon-signal"></i> 2. Objetivos</a>
            </li>
        </ul>

        <div class="tab-content clearfix">
            <!-- TAB 1: General (PN11) -->
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Identificación y Domicilio -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-id-card glyphicon-user"></i> Identificación y Domicilio</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 2 caracteres (automática si se deja en blanco en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDVD / Código (2 %) -->
                        <div class="col-sm-2 gs-field">
                            <label for="id">Código (CDV):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="2" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Seleccionar Captador / Gestor (vd_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_POB,VD_EMA,VD_TEL" data-campos-cabecera="CDV, Nombre Captador / Gestor, Población, E-mail, Teléfonos">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- VD_DENO (35 l) -->
                        <div class="col-sm-6 gs-field">
                            <label for="VD_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Captador / Gestor:</label>
                            <input type="text" id="VD_DENO" name="VD_DENO" maxlength="35" class="form-control" value="{{ old('VD_DENO') }}" required="required" style="font-weight:700;" placeholder="Nombre y apellidos">
                        </div>

                        <!-- VD_CIF (10 l, a_DNI) -->
                        <div class="col-sm-4 gs-field">
                            <label for="VD_CIF">
                                CIF / DNI:
                                <span id="badge-cif-vendedor" class="gs-cif-badge" style="display:none;"></span>
                            </label>
                            <input type="text" id="VD_CIF" name="VD_CIF" maxlength="10" class="form-control" value="{{ old('VD_CIF') }}" style="text-transform:uppercase;" placeholder="Ej: 12345678Z">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <!-- VD_DOM (35 l) -->
                        <div class="col-sm-12 gs-field">
                            <label for="VD_DOM">Domicilio:</label>
                            <input type="text" id="VD_DOM" name="VD_DOM" maxlength="35" class="form-control" value="{{ old('VD_DOM') }}" placeholder="Calle, número, piso...">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <!-- VD_CDP (8 l, postal, a_rellena_cp) -->
                        <div class="col-sm-3 gs-field">
                            <label for="VD_CDP">Código Postal:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="VD_CDP" name="VD_CDP" maxlength="8" class="form-control gs-fk-cp" value="{{ old('VD_CDP') }}" placeholder="00000">
                                <button type="button" aria-labelledby="VD_CDP" class="in-form-btn buscar-clave-ajena" title="Buscar Código Postal (po_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="VD_CDP" class="in-form-btn btn-borrar-campo" title="Limpiar código postal" data-entidad="postal">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>

                        <!-- VD_POB (31 l) -->
                        <div class="col-sm-5 gs-field">
                            <label for="VD_POB">Población:</label>
                            <input type="text" id="VD_POB" name="VD_POB" maxlength="31" class="form-control" value="{{ old('VD_POB') }}">
                        </div>

                        <!-- VD_PROV (29 l) -->
                        <div class="col-sm-4 gs-field">
                            <label for="VD_PROV">Provincia:</label>
                            <input type="text" id="VD_PROV" name="VD_PROV" maxlength="29" class="form-control" value="{{ old('VD_PROV') }}">
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Contacto -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-earphone"></i> Datos de Contacto</span>
                    </div>

                    <div class="row gs-row">
                        <!-- VD_TEL (28 l) -->
                        <div class="col-sm-4 gs-field">
                            <label for="VD_TEL">Teléfono:</label>
                            <input type="text" id="VD_TEL" name="VD_TEL" maxlength="28" class="form-control" value="{{ old('VD_TEL') }}">
                        </div>

                        <!-- VD_FAX (28 l) -->
                        <div class="col-sm-3 gs-field">
                            <label for="VD_FAX">Fax:</label>
                            <input type="text" id="VD_FAX" name="VD_FAX" maxlength="28" class="form-control" value="{{ old('VD_FAX') }}">
                        </div>

                        <!-- VD_EMA (40 l) -->
                        <div class="col-sm-5 gs-field">
                            <label for="VD_EMA">E-mail:</label>
                            <div class="gs-fk-group">
                                <input type="email" id="VD_EMA" name="VD_EMA" maxlength="40" class="form-control" value="{{ old('VD_EMA') }}" placeholder="nombre@empresa.es">
                                <a id="btn-mailto-vendedor" href="#" class="btn btn-default in-form-btn" title="Enviar correo electrónico" style="display:inline-flex; align-items:center; justify-content:center;">
                                    <i class="glyphicon glyphicon-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloque 3: Almacén, Comisiones y Acceso Web -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-briefcase"></i> Almacén, Comisiones y Acceso Web</span>
                    </div>

                    <div class="row gs-row">
                        <!-- VD_ALM + AM_DENO (almacenes) -->
                        <div id="ajena_almacen" class="col-sm-6 gs-field">
                            <label for="AM_DENO">Almacén Asignado (CDA):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="VD_ALM" name="VD_ALM" maxlength="2" class="form-control gs-fk-code" value="{{ old('VD_ALM') }}" placeholder="01" title="Código de Almacén (2 caracteres)">
                                <input type="text" aria-labelledby="ajena_almacen" name="AM_DENO" id="AM_DENO" class="form-control gs-fk-deno" value="{{ old('AM_DENO') }}" readonly="readonly" placeholder="Sin almacén asignado...">
                                <button type="button" aria-labelledby="VD_ALM" class="in-form-btn buscar-clave-ajena" title="Buscar Almacén (am_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="CA, Nombre Almacén">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="VD_ALM" class="in-form-btn crear-clave-ajena" title="Abrir ficha de Almacenes" data-entidad="almacenes" data-formulario="form-vendedores" data-clave-ajena="VD_ALM">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="VD_ALM" class="in-form-btn btn-borrar-campo" title="Quitar Almacén asignado" data-entidad="almacenes">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>

                        <!-- VD_PCOM (% Comisión, formato 2) -->
                        <div class="col-sm-3 gs-field">
                            <label for="VD_PCOM" title="% Comisión para el captador">% Comisión:</label>
                            <input type="number" step="0.01" min="0" max="100" id="VD_PCOM" name="VD_PCOM" class="form-control text-right" value="{{ old('VD_PCOM') }}" placeholder="0.00">
                        </div>

                        <!-- VD_CMAX (€ Max. Mensual, formato 2) -->
                        <div class="col-sm-3 gs-field">
                            <label for="VD_CMAX" title="Comisión máxima por mes para el captador">€ Máx. Mensual:</label>
                            <input type="number" step="0.01" min="0" id="VD_CMAX" name="VD_CMAX" class="form-control text-right" value="{{ old('VD_CMAX') }}" placeholder="0.00">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <!-- VD_USUW (12 l) -->
                        <div class="col-sm-4 gs-field">
                            <label for="VD_USUW">Usuario Web:</label>
                            <input type="text" id="VD_USUW" name="VD_USUW" maxlength="12" class="form-control" value="{{ old('VD_USUW') }}" autocomplete="off">
                        </div>

                        <!-- VD_PSWW (12 l) -->
                        <div class="col-sm-4 gs-field">
                            <label for="VD_PSWW">Password Web:</label>
                            <div class="gs-fk-group">
                                <input type="password" id="VD_PSWW" name="VD_PSWW" maxlength="12" class="form-control" value="{{ old('VD_PSWW') }}" autocomplete="new-password">
                                <button type="button" id="btn-toggle-psww" class="in-form-btn" title="Mostrar / Ocultar contraseña">
                                    <i class="glyphicon glyphicon-eye-open"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloque 4: Observaciones y Horario (VD_OBS + VD_HORA) -->
                <div class="row">
                    <div class="col-sm-7">
                        <div class="gs-cuadro-group" style="margin-bottom:0;">
                            <div class="gs-cuadro-title">
                                <span><i class="glyphicon glyphicon-comment"></i> Observaciones</span>
                            </div>
                            <div class="gs-field">
                                <textarea id="VD_OBS" name="VD_OBS" rows="5" class="form-control" placeholder="Notas y observaciones internas sobre el captador / gestor...">{{ old('VD_OBS') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-5">
                        <div class="gs-cuadro-group" style="margin-bottom:0;">
                            <div class="gs-cuadro-title">
                                <span><i class="glyphicon glyphicon-time"></i> Horario (HH:MM)</span>
                                <button type="button" id="btn-add-horario" class="btn btn-xs btn-default" style="border-color:#fdba74; color:#9a3412; font-weight:600;">
                                    <i class="glyphicon glyphicon-plus"></i> Añadir tramo
                                </button>
                            </div>

                            <table class="table table-condensed gs-grid-table" id="tabla-vd-hora">
                                <thead>
                                    <tr>
                                        <th>Desde Hora</th>
                                        <th>Hasta Hora</th>
                                        <th style="width:36px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-vd-hora"></tbody>
                            </table>
                            <small style="color:#78716c; font-size:11px;">Formato 24h (ej. 09:00 a 14:00). Hasta Hora debe ser posterior a Desde Hora.</small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 2: Objetivos (VD_OBJ y VD_OBJM) -->
            <div id="tab2" class="tab-pane gs-panel-body">

                <!-- VD_OBJ: 9 filas fijas -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-flag"></i> Objetivos por Tipo de Documento</span>
                        <small style="color:#78716c; font-weight:normal;">Importes objetivo anuales por área (PC, PD, AV, FE, OV, PP, AC, FR, FB)</small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-condensed table-bordered gs-grid-table" id="tabla-vd-obj">
                            <thead>
                                <tr>
                                    <th style="width:70px;">Tipo</th>
                                    <th style="width:220px;">Concepto</th>
                                    <th style="width:160px;">Objetivo (€)</th>
                                    <th>Notas / Comentario</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-vd-obj"></tbody>
                        </table>
                    </div>
                </div>

                <!-- VD_OBJM: 12 meses x 8 columnas -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-calendar"></i> Objetivos Mensuales</span>
                        <small style="color:#78716c; font-weight:normal;">Desglose mensual de objetivos por tipo de operación</small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-condensed table-bordered gs-grid-table" id="tabla-vd-objm">
                            <thead>
                                <tr>
                                    <th style="min-width:92px;">Mes</th>
                                    <th>Presupuestos</th>
                                    <th>Pedidos Cli.</th>
                                    <th>Alb. Venta</th>
                                    <th>Fact. Emitidas</th>
                                    <th>Ped. Prov.</th>
                                    <th>Alb. Compra</th>
                                    <th>Fact. Recib.</th>
                                    <th>Obras</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-vd-objm"></tbody>
                            <tfoot id="tfoot-vd-objm">
                                <tr>
                                    <td style="text-align:left;">TOTAL</td>
                                    <td class="tot-objm" data-col="0">0.00</td>
                                    <td class="tot-objm" data-col="1">0.00</td>
                                    <td class="tot-objm" data-col="2">0.00</td>
                                    <td class="tot-objm" data-col="3">0.00</td>
                                    <td class="tot-objm" data-col="4">0.00</td>
                                    <td class="tot-objm" data-col="5">0.00</td>
                                    <td class="tot-objm" data-col="6">0.00</td>
                                    <td class="tot-objm" data-col="7">0.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- Campos ocultos de preservación y grids JSON -->
        <input type="hidden" id="VD_AUX" name="VD_AUX" value="{{ old('VD_AUX') }}">
        <input type="hidden" id="VD_HORA_JSON" name="VD_HORA_JSON" value="{{ old('VD_HORA_JSON', '[]') }}">
        <input type="hidden" id="VD_OBJ_JSON" name="VD_OBJ_JSON" value="{{ old('VD_OBJ_JSON', '[]') }}">
        <input type="hidden" id="VD_OBJM_JSON" name="VD_OBJM_JSON" value="{{ old('VD_OBJM_JSON', '[]') }}">
        <input type="hidden" id="VD_OBJ_MODIFICADO" name="VD_OBJ_MODIFICADO" value="{{ old('VD_OBJ_MODIFICADO', '0') }}">
        <input type="hidden" id="VD_OBJM_MODIFICADO" name="VD_OBJM_MODIFICADO" value="{{ old('VD_OBJM_MODIFICADO', '0') }}">

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) y scripts.js (btn-borrar-campo) -->
        <input type="hidden" data-entidad="vendedores" data-campos="id,VD_DENO,VD_DOM,VD_CDP,VD_POB,VD_PROV,VD_TEL,VD_FAX,VD_CIF,VD_EMA,VD_ALM,AM_DENO,VD_PCOM,VD_CMAX,VD_USUW,VD_PSWW,VD_AUX" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="VD_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VD_ALM,AM_DENO">
        <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VD_CDP,PO_POB|VD_POB,PO_PRV|VD_PROV">
    </form>

</div>

<!-- Modal selector de población cuando un código postal tiene múltiples localidades (PO_OTRO) -->
<div id="modal-postal-localidades" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content" style="border-top:3px solid #ea580c; border-radius:8px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1c1917 0%,#292524 60%,#431407 100%); color:#fff;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.85;">&times;</button>
                <h4 class="modal-title" style="color:#fff; font-size:14px; font-weight:700;">Seleccione Población</h4>
            </div>
            <div class="modal-body" id="lista-postal-localidades" style="padding:10px; max-height:280px; overflow-y:auto;"></div>
        </div>
    </div>
</div>

<script>
    var VD_OBJ_FILAS = [
        { cod: 'PC', label: 'Presupuestos Cliente' },
        { cod: 'PD', label: 'Pedidos Cliente' },
        { cod: 'AV', label: 'Albaranes Venta' },
        { cod: 'FE', label: 'Facturas Emitidas' },
        { cod: 'OV', label: 'Obras / Proyectos' },
        { cod: 'PP', label: 'Pedidos Proveedor' },
        { cod: 'AC', label: 'Albaranes Compra' },
        { cod: 'FR', label: 'Facturas Recibidas' },
        { cod: 'FB', label: 'Otros / Varios' }
    ];

    var VD_OBJM_MESES = [
        'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];

    function mostrarAlertaVendedor(tipo, mensaje) {
        var $al = $('#alert_vendedores');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4500);
    }

    function escapeHtmlVendedor(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function validarNifCifEspana(val) {
        var s = (val || '').toUpperCase().replace(/[\s\-]/g, '');
        if (!s) return null;
        var letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
        if (/^[0-9]{8}[A-Z]$/.test(s)) {
            return letras.charAt(parseInt(s.substr(0, 8), 10) % 23) === s.charAt(8);
        }
        if (/^[XYZ][0-9]{7}[A-Z]$/.test(s)) {
            var num = s.replace('X', '0').replace('Y', '1').replace('Z', '2').substr(0, 8);
            return letras.charAt(parseInt(num, 10) % 23) === s.charAt(8);
        }
        if (/^[ABCDEFGHJKLMNPQRSUVW][0-9]{7}[0-9A-J]$/.test(s)) {
            return true;
        }
        return false;
    }

    function actualizarBadgeCif() {
        var val = ($('#VD_CIF').val() || '').trim();
        var $b = $('#badge-cif-vendedor');
        if (!val) {
            $b.hide();
            return;
        }
        var ok = validarNifCifEspana(val);
        if (ok) {
            $b.removeClass('gs-cif-warn').addClass('gs-cif-ok').text('Válido').show();
        } else {
            $b.removeClass('gs-cif-ok').addClass('gs-cif-warn').text('Revisar formato').show();
        }
    }

    function actualizarMailtoVendedor() {
        var ema = ($('#VD_EMA').val() || '').trim();
        var $a = $('#btn-mailto-vendedor');
        if (ema) {
            $a.attr('href', 'mailto:' + encodeURIComponent(ema)).removeClass('disabled');
        } else {
            $a.attr('href', '#').addClass('disabled');
        }
    }

    function actualizarEstadoCabeceraVendedor() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#VD_DENO').val() || '').trim();

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-vendedor').text('Captador/Gestor ' + idVal + ' — ' + (denoVal || 'Sin nombre'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-vendedores').attr('href', '/borrar_en_vendedores/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-vendedor').text('Nuevo Captador / Gestor');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-vendedores').attr('href', '#');
        }

        $('#form-vendedores').attr('action', '/' + sessionStorage.accion + '_en_vendedores');
        actualizarBadgeCif();
        actualizarMailtoVendedor();
    }

    function confirmarBorradoVendedor() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaVendedor('warning', 'Seleccione primero un captador / gestor existente para poder eliminarlo.');
            return false;
        }
        return confirm('¿Desea eliminar el captador / gestor "' + idVal + ' - ' + ($('#VD_DENO').val() || '') + '"?');
    }

    /* ---------------- Grid VD_HORA ---------------- */
    function crearFilaHorarioHtml(dhora, hhora) {
        return '<tr>' +
            '<td><input type="text" maxlength="5" class="form-control text-center inp-dhora" value="' + escapeHtmlVendedor(dhora || '') + '" placeholder="09:00"></td>' +
            '<td><input type="text" maxlength="5" class="form-control text-center inp-hhora" value="' + escapeHtmlVendedor(hhora || '') + '" placeholder="14:00"></td>' +
            '<td class="text-center"><button type="button" class="btn btn-xs btn-danger btn-del-horario" title="Eliminar tramo">&times;</button></td>' +
            '</tr>';
    }

    function renderGridHora(raw) {
        var filas = [];
        if (Array.isArray(raw)) {
            filas = raw;
        } else if (typeof raw === 'string' && raw.trim() !== '') {
            try { filas = JSON.parse(raw); } catch (e) { filas = []; }
        }
        if (!Array.isArray(filas)) filas = [];

        var $tb = $('#tbody-vd-hora').empty();
        var count = Math.max(filas.length, 3);
        for (var i = 0; i < count; i++) {
            var f = filas[i];
            var d = '', h = '';
            if (Array.isArray(f)) {
                d = f[0] || '';
                h = f[1] || '';
            } else if (f && typeof f === 'object') {
                d = f.c0 || '';
                h = f.c1 || '';
            }
            $tb.append(crearFilaHorarioHtml(d, h));
        }
    }

    function serializarYValidarHorario() {
        var data = [];
        var error = null;
        var reHora = /^([01]\d|2[0-3]):[0-5]\d$/;

        $('#tbody-vd-hora tr').each(function (idx) {
            var d = ($(this).find('.inp-dhora').val() || '').trim();
            var h = ($(this).find('.inp-hhora').val() || '').trim();
            if (!d && !h) return;

            if (d && !h) {
                error = 'Horario (fila ' + (idx + 1) + '): debe indicar Hasta Hora.';
                return false;
            }
            if ((d && !reHora.test(d)) || (h && !reHora.test(h))) {
                error = 'Horario (fila ' + (idx + 1) + '): formato de hora incorrecto (HH:MM).';
                return false;
            }
            if (d && h && h < d) {
                error = 'Horario (fila ' + (idx + 1) + '): debe indicar una hora posterior a las ' + d + '.';
                return false;
            }
            data.push([d, h]);
        });

        if (error) {
            mostrarAlertaVendedor('danger', error);
            return false;
        }
        $('#VD_HORA_JSON').val(JSON.stringify(data));
        return true;
    }

    /* ---------------- Grid VD_OBJ ---------------- */
    function renderGridObj(raw) {
        var filas = [];
        if (Array.isArray(raw)) {
            filas = raw;
        } else if (typeof raw === 'string' && raw.trim() !== '') {
            try { filas = JSON.parse(raw); } catch (e) { filas = []; }
        }
        if (!Array.isArray(filas)) filas = [];

        var $tb = $('#tbody-vd-obj').empty();
        for (var i = 0; i < VD_OBJ_FILAS.length; i++) {
            var meta = VD_OBJ_FILAS[i];
            var f = filas[i];
            var valObj = '';
            var valNota = '';
            if (Array.isArray(f)) {
                valObj = (f[0] !== undefined && f[0] !== null && f[0] !== '' && parseFloat(f[0]) !== 0) ? f[0] : '';
                valNota = f[1] || '';
            } else if (f && typeof f === 'object') {
                valObj = (f.c0 !== undefined && f.c0 !== null && f.c0 !== '' && parseFloat(f.c0) !== 0) ? f.c0 : '';
                valNota = f.c1 || '';
            }
            $tb.append(
                '<tr>' +
                '<td class="text-center"><strong>' + meta.cod + '</strong></td>' +
                '<td>' + meta.label + '</td>' +
                '<td><input type="number" step="0.01" class="form-control text-right inp-vd-obj-val" data-row="' + i + '" value="' + escapeHtmlVendedor(valObj) + '" placeholder="0.00"></td>' +
                '<td><input type="text" maxlength="40" class="form-control inp-vd-obj-nota" data-row="' + i + '" value="' + escapeHtmlVendedor(valNota) + '"></td>' +
                '</tr>'
            );
        }
    }

    function serializarGridObj() {
        var data = [];
        $('#tbody-vd-obj tr').each(function () {
            var v = ($(this).find('.inp-vd-obj-val').val() || '').trim();
            var n = ($(this).find('.inp-vd-obj-nota').val() || '').trim();
            data.push([v || '0', n]);
        });
        $('#VD_OBJ_JSON').val(JSON.stringify(data));
    }

    /* ---------------- Grid VD_OBJM ---------------- */
    function recalcularTotalesObjm() {
        var totals = [0, 0, 0, 0, 0, 0, 0, 0];
        $('#tbody-vd-objm tr').each(function () {
            for (var c = 0; c < 8; c++) {
                var val = parseFloat($(this).find('.inp-vd-objm[data-col="' + c + '"]').val());
                if (!isNaN(val)) totals[c] += val;
            }
        });
        for (var c = 0; c < 8; c++) {
            $('#tfoot-vd-objm .tot-objm[data-col="' + c + '"]').text(totals[c].toFixed(2));
        }
    }

    function renderGridObjm(raw) {
        var filas = [];
        if (Array.isArray(raw)) {
            filas = raw;
        } else if (typeof raw === 'string' && raw.trim() !== '') {
            try { filas = JSON.parse(raw); } catch (e) { filas = []; }
        }
        if (!Array.isArray(filas)) filas = [];

        var $tb = $('#tbody-vd-objm').empty();
        for (var m = 0; m < VD_OBJM_MESES.length; m++) {
            var f = filas[m];
            var html = '<tr><td><strong>' + VD_OBJM_MESES[m] + '</strong></td>';
            for (var c = 0; c < 8; c++) {
                var cell = '';
                if (Array.isArray(f) && f[c] !== undefined && f[c] !== null && f[c] !== '' && parseFloat(f[c]) !== 0) {
                    cell = f[c];
                } else if (f && typeof f === 'object' && f['c' + c] !== undefined && f['c' + c] !== null && f['c' + c] !== '' && parseFloat(f['c' + c]) !== 0) {
                    cell = f['c' + c];
                }
                html += '<td><input type="number" step="0.01" class="form-control text-right inp-vd-objm" data-row="' + m + '" data-col="' + c + '" value="' + escapeHtmlVendedor(cell) + '" placeholder="0.00"></td>';
            }
            html += '</tr>';
            $tb.append(html);
        }
        recalcularTotalesObjm();
    }

    function serializarGridObjm() {
        var data = [];
        $('#tbody-vd-objm tr').each(function () {
            var row = [];
            for (var c = 0; c < 8; c++) {
                var v = ($(this).find('.inp-vd-objm[data-col="' + c + '"]').val() || '').trim();
                row.push(v || '0');
            }
            data.push(row);
        });
        $('#VD_OBJM_JSON').val(JSON.stringify(data));
    }

    function prepararEnvioVendedor() {
        if (!serializarYValidarHorario()) {
            return false;
        }
        serializarGridObj();
        serializarGridObjm();
        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    /* ---------------- Resoluciones AJAX (vendedores, almacenes, postal) ---------------- */
    function resolverAlmacenPorCodigo(silencioso) {
        var cod = ($('#VD_ALM').val() || '').trim();
        if (cod === '') {
            $('#AM_DENO').val('');
            return;
        }
        if (/^\d+$/.test(cod) && cod.length < 2) {
            cod = ('00' + cod).slice(-2);
            $('#VD_ALM').val(cod);
        }
        $.ajax({
            url: '/obtener_registro/almacenes/' + encodeURIComponent(cod),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    $('#AM_DENO').val(reg.AM_DENO || '');
                } else {
                    $('#AM_DENO').val('');
                    if (!silencioso) {
                        mostrarAlertaVendedor('warning', 'No existe ningún almacén con el código "' + escapeHtmlVendedor(cod) + '".');
                    }
                }
            }
        });
    }

    // Equivalente a a_rellena_cp en vendedores_client.py
    function rellenarDesdeCodigoPostal() {
        var cp = ($('#VD_CDP').val() || '').trim();
        var pob = ($('#VD_POB').val() || '').trim();
        var prov = ($('#VD_PROV').val() || '').trim();
        if (!cp || (pob !== '' || prov !== '')) return;

        $.ajax({
            url: '/obtener_registro/postal/' + encodeURIComponent(cp),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (!reg || reg.id === undefined) return;

                var lista = [];
                if (reg.PO_POB) lista.push(String(reg.PO_POB).trim());
                if (Array.isArray(reg.PO_OTRO)) {
                    for (var i = 0; i < reg.PO_OTRO.length; i++) {
                        var item = reg.PO_OTRO[i];
                        var txt = (typeof item === 'object' && item !== null) ? (item.c0 || item[0] || '') : String(item || '');
                        txt = txt.trim();
                        if (txt && lista.indexOf(txt) === -1) lista.push(txt);
                    }
                }

                if (reg.PO_PRV) $('#VD_PROV').val(reg.PO_PRV);

                if (lista.length > 1) {
                    var $list = $('#lista-postal-localidades').empty();
                    lista.forEach(function (loc) {
                        var $btn = $('<button type="button" class="btn btn-default btn-block" style="text-align:left; margin-bottom:5px;"></button>').text(loc);
                        $btn.on('click', function () {
                            $('#VD_POB').val(loc);
                            $('#modal-postal-localidades').modal('hide');
                        });
                        $list.append($btn);
                    });
                    $('#modal-postal-localidades').modal('show');
                } else if (lista.length === 1) {
                    $('#VD_POB').val(lista[0]);
                }
            }
        });
    }

    function poblarCamposEspecialesVendedor(reg) {
        if (!reg || typeof reg !== 'object') return;

        // Observaciones (array o string)
        if (Array.isArray(reg.VD_OBS)) {
            var lineas = reg.VD_OBS.map(function (el) {
                return (typeof el === 'object' && el !== null) ? (el.c0 || el[0] || '') : String(el || '');
            });
            $('#VD_OBS').val(lineas.join('\n'));
        }

        // Grids
        renderGridHora(reg.VD_HORA || []);
        renderGridObj(reg.VD_OBJ || []);
        renderGridObjm(reg.VD_OBJM || []);
        $('#VD_OBJ_MODIFICADO').val('0');
        $('#VD_OBJM_MODIFICADO').val('0');

        // Almacén denominación
        if (reg.VD_ALM_DENO) {
            $('#AM_DENO').val(reg.VD_ALM_DENO);
        } else if (reg.AM_DENO) {
            $('#AM_DENO').val(reg.AM_DENO);
        } else if (($('#VD_ALM').val() || '').trim() !== '') {
            resolverAlmacenPorCodigo(true);
        } else {
            $('#AM_DENO').val('');
        }
    }

    function seleccionarVendedorPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/vendedores/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'vendedores');
                    poblarCamposEspecialesVendedor(reg);
                    actualizarEstadoCabeceraVendedor();
                } else if (!silencioso) {
                    mostrarAlertaVendedor('warning', 'No se encontró ningún captador / gestor con el código "' + escapeHtmlVendedor(id) + '".');
                }
            },
            error: function () {
                if (!silencioso) {
                    mostrarAlertaVendedor('danger', 'Error al leer los datos del captador / gestor.');
                }
            }
        });
    }

    $(document).ready(function () {
        // Título de pestaña del navegador
        document.title = 'ayCloud | Captadores / Gestores';

        var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
        var ruta_actual = window.location.href;
        var ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        // Entidad activa
        sessionStorage.entidad = 'vendedores';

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
        renderGridHora($('#VD_HORA_JSON').val() || '[]');
        renderGridObj($('#VD_OBJ_JSON').val() || '[]');
        renderGridObjm($('#VD_OBJM_JSON').val() || '[]');

        // Retorno tras crear/editar una clave ajena (ej. Almacenes)
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'vendedores') {
            var datos = JSON.parse(sessionStorage.formulario_obj);
            var entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            if (datos && datos.id) {
                sessionStorage.accion = 'actualizar';
            }
            escribirDatos(datos, entidad);
        }

        actualizarEstadoCabeceraVendedor();
        if (($('#VD_ALM').val() || '').trim() !== '' && ($('#AM_DENO').val() || '').trim() === '') {
            resolverAlmacenPorCodigo(true);
        }

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            seleccionarVendedorPorId(idInicial, true);
        }

        // Nuevo registro
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #VD_DENO, #VD_DOM, #VD_CDP, #VD_POB, #VD_PROV, #VD_TEL, #VD_FAX, #VD_CIF, #VD_EMA, #VD_ALM, #AM_DENO, #VD_PCOM, #VD_CMAX, #VD_USUW, #VD_PSWW, #VD_OBS, #VD_AUX').val('');
            $('#VD_HORA_JSON, #VD_OBJ_JSON, #VD_OBJM_JSON').val('[]');
            $('#VD_OBJ_MODIFICADO, #VD_OBJM_MODIFICADO').val('0');
            renderGridHora([]);
            renderGridObj([]);
            renderGridObjm([]);
            actualizarEstadoCabeceraVendedor();
            $('#VD_DENO').focus();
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
            seleccionarVendedorPorId(cod, true);
        });

        // Eventos en campos con lógica asociada
        $('#VD_ALM').on('blur', function () { resolverAlmacenPorCodigo(false); });
        $('#VD_CDP').on('blur', rellenarDesdeCodigoPostal);
        $('#VD_CIF').on('input blur', actualizarBadgeCif);
        $('#VD_EMA').on('input blur', actualizarMailtoVendedor);
        $('#VD_DENO').on('input', function () {
            if (sessionStorage.accion === 'actualizar' && ($('#id').val() || '').trim() !== '') {
                $('#lbl-cabecera-vendedor').text('Captador/Gestor ' + $('#id').val().trim() + ' — ' + ($(this).val().trim() || 'Sin nombre'));
            }
        });

        // Mostrar/ocultar Password Web
        $('#btn-toggle-psww').on('click', function () {
            var $inp = $('#VD_PSWW');
            var $ico = $(this).find('i');
            if ($inp.attr('type') === 'password') {
                $inp.attr('type', 'text');
                $ico.removeClass('glyphicon-eye-open').addClass('glyphicon-eye-close');
            } else {
                $inp.attr('type', 'password');
                $ico.removeClass('glyphicon-eye-close').addClass('glyphicon-eye-open');
            }
        });

        // Horario: añadir / eliminar filas
        $('#btn-add-horario').on('click', function () {
            $('#tbody-vd-hora').append(crearFilaHorarioHtml('', ''));
        });
        $('#tbody-vd-hora').on('click', '.btn-del-horario', function () {
            if ($('#tbody-vd-hora tr').length > 1) {
                $(this).closest('tr').remove();
            } else {
                $(this).closest('tr').find('input').val('');
            }
        });

        // Marcar objetivos modificados al editarlos
        $('#tbody-vd-obj').on('input change', 'input', function () {
            $('#VD_OBJ_MODIFICADO').val('1');
        });
        $('#tbody-vd-objm').on('input change', 'input', function () {
            $('#VD_OBJM_MODIFICADO').val('1');
            recalcularTotalesObjm();
        });

        // Sincronizar cuando functions.js (escribirDatos) carga un registro desde #formulario-busqueda
        $(document).on('registro:cargado', function (e, reg, entidad) {
            if (entidad === 'vendedores') {
                poblarCamposEspecialesVendedor(reg);
                actualizarEstadoCabeceraVendedor();
            }
        });

        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(function () {
                actualizarEstadoCabeceraVendedor();
                if (($('#VD_ALM').val() || '').trim() !== '' && ($('#AM_DENO').val() || '').trim() === '') {
                    resolverAlmacenPorCodigo(true);
                }
            }, 250);
        });
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
