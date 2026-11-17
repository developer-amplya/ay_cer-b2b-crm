@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.archivos_menu')

<style>
    /* =========================================================================
       ESTILOS VISUALES BASADOS EN 03_ventanas_gspgs/ventanas/proveedores.json
       ========================================================================= */
    .gs-window-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid #ea580c;
    }
    .gs-window-header .page-title {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #1c1917;
    }
    .gs-header-deno-badge {
        background: #fff7ed;
        border: 1px solid #fdba74;
        color: #dc2626;
        font-weight: 700;
        font-size: 13px;
        padding: 4px 12px;
        border-radius: 6px;
        min-width: 220px;
        text-align: right;
    }
    .gs-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        background: #f5f3f0;
        border: 1px solid #d6d3d1;
        border-radius: 6px;
        padding: 8px 12px;
        margin-bottom: 12px;
    }
    .gs-toolbar-left, .gs-toolbar-right {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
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
        float: none;
        display: inline-block;
        margin-bottom: -2px;
    }
    #tabs.gs-tabs > li > a {
        padding: 7px 13px;
        margin-right: 2px;
        border-radius: 5px 5px 0 0;
        border: 1px solid transparent;
        color: #44403c;
        font-weight: 600;
        font-size: 12.5px;
        transition: all 0.15s ease;
    }
    #tabs.gs-tabs > li > a .titulo-pestanya {
        margin: 0;
        font-size: 12.5px;
        font-weight: 600;
        display: inline;
    }
    #tabs.gs-tabs > li.active > a,
    #tabs.gs-tabs > li.active > a:hover,
    #tabs.gs-tabs > li.active > a:focus {
        background: #ffffff;
        color: #ea580c;
        border: 1px solid #ea580c;
        border-bottom-color: #ffffff;
        font-weight: 700;
    }
    .gs-panel-body {
        background: #ffffff;
        border: 1px solid #d6d3d1;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 16px;
    }
    .gs-row {
        margin-bottom: 8px;
    }
    .gs-field {
        margin-bottom: 8px;
    }
    .gs-field label {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .gs-field .form-control {
        height: 30px;
        padding: 4px 8px;
        font-size: 12.5px;
        width: 100% !important;
        float: none !important;
    }
    .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .gs-fk-group .form-control {
        flex: 1;
    }
    .gs-fk-group .gs-fk-code {
        max-width: 72px;
        flex: 0 0 72px;
        text-align: center;
        font-weight: 600;
        background: #f5f3f0;
    }
    .gs-fk-group .in-form-btn {
        float: none !important;
        margin: 0 !important;
        height: 30px;
        padding: 3px 7px;
    }
    .gs-divider {
        border: 0;
        border-top: 2px solid #e7e5e4;
        margin: 12px 0;
    }
    .gs-cuadro-group {
        border: 1px solid #d6d3d1;
        border-radius: 6px;
        background: #fafaf9;
        padding: 12px 12px 8px 12px;
        margin-bottom: 12px;
        position: relative;
    }
    .gs-cuadro-title {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #9a3412;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 4px;
        padding: 2px 8px;
        display: inline-block;
        margin-bottom: 8px;
    }
    .gs-grid-card {
        border: 1px solid #d6d3d1;
        border-radius: 6px;
        background: #faf8f5;
        padding: 10px 12px;
        margin-bottom: 12px;
    }
    .gs-grid-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 8px;
        padding-bottom: 4px;
        border-bottom: 1px solid #e7e5e4;
    }
    /* Estilos de cabecera de actividad/subactividad según proveedores.json */
    .gs-grid-title-actp {
        background: rgb(0, 64, 128);
        color: #ffffff;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .gs-grid-title-acts {
        background: rgb(151, 203, 255);
        color: rgb(0, 64, 128);
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .gs-banner-section {
        background: #ffffff;
        border: 1px solid #d6d3d1;
        color: #1c1917;
        font-weight: 700;
        font-size: 13px;
        text-align: center;
        padding: 5px 10px;
        border-radius: 4px;
        margin-bottom: 8px;
    }
    .gs-banner-diag {
        background: rgb(255, 255, 225);
        border: 1px solid #cbd5e1;
        color: rgb(0, 0, 196);
        font-style: italic;
        font-weight: 700;
        font-size: 14px;
        text-align: center;
        padding: 6px 12px;
        border-radius: 4px;
        margin-bottom: 8px;
    }
    .table-histo-meses th, .table-histo-meses td {
        padding: 3px 6px !important;
        font-size: 11.5px;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Cabecera de ventana (TITULO: ay_obras: Gestión Comercial Almacén y Tesorería) -->
    <div class="gs-window-header">
        <h2 class="page-title">
            Archivos <span class="glyphicon glyphicon-menu-right"></span> Proveedores y Acreedores
        </h2>
        <div class="gs-header-deno-badge" id="header_pr_deno1">
            {{ old('id') ? (old('id') . ' — ' . old('PR_DENO')) : 'Nuevo Proveedor / Sin selección' }}
        </div>
    </div>

    <form method="POST" class="form-horizontal" id="form-proveedores" data-entidad="proveedores" onsubmit="guardarForm()">
        {{ csrf_field() }}

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <!-- Barra de herramientas global (P3 en proveedores.json) -->
        <div class="gs-toolbar">
            <div class="gs-toolbar-left">
                <!-- Borrar (B6) -->
                <a id="teclado-borrar" class="borrar-proveedores btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este proveedor?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> Borrar
                </a>

                <!-- Buscar (BTS) -->
                <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Proveedores" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO,PR_NOM,PR_CIF,PR_DOM,PR_CDP,PR_POB,PR_PROV,PR_TEL,PR_EMA,PR_TIPO" data-campos-cabecera="Código, Denominación, Nombre Comercial, CIF/DNI, Domicilio, C.P., Población, Provincia, Teléfonos, E-mail, Tipo">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar
                </button>

                <!-- Nuevo (B4) -->
                <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="proveedores">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- Guardar (B5) -->
                <button type="submit" id="teclado-guardar" onClick="javascript: return validarAntesDeGuardarProveedor();" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="proveedores">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>

                <!-- Duplicar (BTD: a_DUPLICA) -->
                <button type="button" id="btn-pr-duplicar" class="btn btn-custom btn-custom-blue" title="Duplica el Proveedor actual (BTD)">
                    <i class="glyphicon glyphicon-duplicate"></i> <u>D</u>uplicar
                </button>

                <!-- Conectar con Web (BTIE: a_INTERNET:PR_WEB) -->
                <button type="button" id="btn-pr-web" class="btn btn-custom btn-custom-blue" title="Conecta con Página Web de Proveedor si Existe (BTIE)">
                    <i class="glyphicon glyphicon-globe"></i> Web
                </button>
            </div>

            <div class="gs-toolbar-right">
                <!-- Listados (BTL: a_SEL_INFO -> pr_lis1..pr_lis6) -->
                <button type="button" id="btn-pr-listados" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-listados-proveedores" title="Listados de Proveedores (pr_lis1..pr_lis6)">
                    <i class="glyphicon glyphicon-list-alt"></i> <u>L</u>istados
                </button>

                <!-- Importar XLSX (ws-import-xlsx) -->
                <button type="button" id="btn-pr-importar-xlsx" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-importar-xlsx-proveedores" title="Importar Proveedores desde Plantilla XLSX (ws-import-xlsx)">
                    <i class="glyphicon glyphicon-file"></i> Importar Xlsx
                </button>

                <!-- Ayuda -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_7" title="Ayuda">
                    <i class="glyphicon glyphicon-question-sign"></i>
                </a>
            </div>
        </div>

        <!-- =====================================================================
             6 PESTAÑAS DE PROVEEDORES SEGÚN 03_ventanas_gspgs/ventanas/proveedores.json
             ===================================================================== -->
        <ul class="nav nav-tabs gs-tabs" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">1. General</h3></a></li>
            <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">2. Condiciones</h3></a></li>
            <li><a href="#tab3" data-toggle="tab"><h3 class="titulo-pestanya">3. Documentación</h3></a></li>
            <li><a href="#tab4" data-toggle="tab"><h3 class="titulo-pestanya">4. Histórico Compras</h3></a></li>
            <li><a href="#tab5" data-toggle="tab"><h3 class="titulo-pestanya">5. Facturas</h3></a></li>
            <li><a href="#tab6" data-toggle="tab"><h3 class="titulo-pestanya">6. Histórico Artículos</h3></a></li>
        </ul>

        <div class="tab-content clearfix">

            <!-- =================================================================
                 PESTAÑA 1: GENERAL (PN11 en proveedores.json)
                 ================================================================= -->
            <div id="tab1" class="tab-pane fade in active gs-panel-body">

                <!-- Fila 1 (y=1.17..1.22): CDPR (Código), PR_DENO (Denominación), PR_NOM (Nombre Comercial) -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="id">Código (<code>CDPR</code>):</label>
                        <input type="text" id="id" name="id" maxlength="5" class="form-control" value="{{ old('id') }}" readonly="readonly" style="font-weight:700; text-align:center; background:#f5f3f0;">
                    </div>
                    <div class="col-sm-5 gs-field">
                        <label for="PR_DENO"><span class="asterisco">*</span> Denominación (<code>PR_DENO</code>):</label>
                        <input type="text" id="PR_DENO" name="PR_DENO" maxlength="50" required="required" class="form-control" value="{{ old('PR_DENO') }}" style="font-weight:700;">
                    </div>
                    <div class="col-sm-5 gs-field">
                        <label for="PR_NOM">Nombre Comercial (<code>PR_NOM</code>):</label>
                        <input type="text" id="PR_NOM" name="PR_NOM" maxlength="40" class="form-control" value="{{ old('PR_NOM') }}">
                    </div>
                </div>

                <!-- Fila 2 (y=3.39): PR_DOM (Domicilio), PR_CDP (Código Postal), PR_POB (Población), PR_PROV (Provincia) -->
                <div class="row gs-row">
                    <div class="col-sm-4 gs-field">
                        <label for="PR_DOM">Domicilio (<code>PR_DOM</code>):</label>
                        <input type="text" id="PR_DOM" name="PR_DOM" maxlength="170" class="form-control" value="{{ old('PR_DOM') }}">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="PR_CDP">Código Postal (<code>PR_CDP</code>):</label>
                        <div class="gs-fk-group">
                            <input type="text" name="PR_CDP" id="PR_CDP" maxlength="5" class="form-control" value="{{ old('PR_CDP') }}">
                            <button type="button" aria-labelledby="PR_CDP" class="in-form-btn buscar-clave-ajena" title="Buscar Código Postal" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="PR_CDP" class="in-form-btn btn-borrar-campo" title="Limpiar C.P." data-entidad="postal">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="PR_POB">Población (<code>PR_POB</code>):</label>
                        <input type="text" id="PR_POB" name="PR_POB" maxlength="25" class="form-control" value="{{ old('PR_POB') }}">
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="PR_PROV">Provincia (<code>PR_PROV</code>):</label>
                        <input type="text" id="PR_PROV" name="PR_PROV" maxlength="18" class="form-control" value="{{ old('PR_PROV') }}">
                    </div>
                </div>

                <!-- Fila 3 (y=5.61..5.67): PR_CDPA + PR_PAIS (País), PR_TEL (Teléfonos), PR_FAX (Fax), PR_CIF (CIF/DNI), PR_FUC (Fecha Ult Compra) -->
                <div class="row gs-row">
                    <div class="col-sm-3 gs-field">
                        <label for="PR_PAIS">País (<code>PR_CDPA</code>):</label>
                        <div class="gs-fk-group">
                            <input type="text" name="PR_CDPA" id="PR_CDPA" maxlength="2" class="form-control gs-fk-code" value="{{ old('PR_CDPA') }}" placeholder="ES">
                            <input type="text" aria-labelledby="PR_CDPA" name="PR_PAIS" id="PR_PAIS" class="form-control gs-fk-deno" value="{{ old('PR_PAIS', old('PA_PAIS')) }}" readonly="readonly" placeholder="Nombre País">
                            <input type="hidden" name="PA_PAIS" id="PA_PAIS" value="{{ old('PA_PAIS', old('PR_PAIS')) }}">
                            <button type="button" aria-labelledby="PR_CDPA" class="in-form-btn buscar-clave-ajena" title="Buscar País" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="paises" data-campos-mostrar="id,PA_PAIS" data-campos-cabecera="Código, Nombre País" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="PR_CDPA" class="in-form-btn btn-borrar-campo" title="Quitar País" data-entidad="paises">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="PR_TEL">Teléfonos (<code>PR_TEL</code>):</label>
                        <input type="text" id="PR_TEL" name="PR_TEL" maxlength="25" class="form-control" value="{{ old('PR_TEL') }}">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="PR_FAX">Fax (<code>PR_FAX</code>):</label>
                        <input type="text" id="PR_FAX" name="PR_FAX" maxlength="14" class="form-control" value="{{ old('PR_FAX') }}">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="PR_CIF">CIF/DNI (<code>PR_CIF</code>):</label>
                        <input type="text" id="PR_CIF" name="PR_CIF" maxlength="10" class="form-control" value="{{ old('PR_CIF') }}">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="PR_FUC">Fecha Últ. Compra (<code>PR_FUC</code>):</label>
                        <input type="text" id="PR_FUC" name="PR_FUC" class="form-control" value="{{ old('PR_FUC') }}" readonly="readonly" style="background:#f5f3f0;">
                    </div>
                </div>

                <!-- Fila 4 (y=7.89): PR_EMA (Email), PR_WEB (Sitio Web), PR_USER (User Portal Web), PR_UPASS (User Password), PR_TIPO (Tipo A/P) -->
                <div class="row gs-row">
                    <div class="col-sm-3 gs-field">
                        <label for="PR_EMA">Email (<code>PR_EMA</code>):</label>
                        <input type="text" id="PR_EMA" name="PR_EMA" maxlength="40" class="form-control" value="{{ old('PR_EMA') }}">
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="PR_WEB">Sitio Web (<code>PR_WEB</code>):</label>
                        <input type="text" id="PR_WEB" name="PR_WEB" maxlength="40" class="form-control" value="{{ old('PR_WEB') }}">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="PR_USER">User Portal Web (<code>PR_USER</code>):</label>
                        <input type="text" id="PR_USER" name="PR_USER" maxlength="40" class="form-control" value="{{ old('PR_USER') }}">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="PR_UPASS">User Password (<code>PR_UPASS</code>):</label>
                        <input type="password" id="PR_UPASS" name="PR_UPASS" maxlength="40" class="form-control" value="{{ old('PR_UPASS') }}">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="PR_TIPO"><span class="asterisco">*</span> Tipo (<code>PR_TIPO</code>):</label>
                        <select id="PR_TIPO" name="PR_TIPO" class="form-control" required="required">
                            <option value="P" {{ old('PR_TIPO', 'P') == 'P' ? 'selected' : '' }}>P - Proveedor</option>
                            <option value="A" {{ old('PR_TIPO') == 'A' ? 'selected' : '' }}>A - Acreedor</option>
                        </select>
                    </div>
                </div>

                <!-- Separador LN0 (y=9.5) -->
                <hr class="gs-divider">

                <!-- Zona central PN11 (y=10.56..21): Izquierda PR_ACTP + PR_ACTS | Derecha PR_OBS -->
                <div class="row gs-row">
                    <div class="col-sm-5">
                        <!-- GRID PR_ACTP: ACTIVIDAD (pos 35: 1 subcolumna % -> actividad-pro) -->
                        <div class="gs-grid-card">
                            <div class="gs-grid-title-actp">ACTIVIDAD (<code>PR_ACTP</code>)</div>
                            <input type="hidden" id="PR_ACTP_" name="PR_ACTP_" class="form-control" value="{{ old('PR_ACTP_') }}">
                            <input type="hidden" id="PR_ACTP" name="PR_ACTP" class="form-control" value="{{ old('PR_ACTP') }}" data-tabla="tabla_pr_actp">
                            <table class="table" id="form_pr_actp" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input type="text" id="id_cdactp" name="id_cdactp" maxlength="3" value="" placeholder="Cd." data-requerido="required"></td>
                                        <td>
                                            <button type="button" aria-labelledby="form_pr_actp" class="in-form-btn buscar-clave-ajena" title="Buscar Actividad Proveedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="actividad-pro" data-campos-mostrar="id,ATP_DENO" data-campos-cabecera="Código, Denominación Actividad" data-campos-clave-ajena="">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input type="text" id="id_atpdeno" name="id_atpdeno" value="" placeholder="Denominación Actividad" readonly="readonly"></td>
                                        <td><button type="button" class="in-form-btn datagrid-add" title="Añadir Actividad" data-form="form_pr_actp" data-tabla="tabla_pr_actp"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button type="button" class="in-form-btn datagrid-rem" title="Eliminar Actividad" data-form="form_pr_actp" data-tabla="tabla_pr_actp"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table id="tabla_pr_actp" class="datagrid" data-form="form_pr_actp" data-campo-rel="PR_ACTP" data-cols-nograbables="1" data-cols-novisibles="">
                                <thead>
                                    <tr>
                                        <th>Cd.</th>
                                        <th>Denominación Actividad</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                            </table>
                        </div>

                        <!-- GRID PR_ACTS: SUBACTIVIDAD (pos 36: 1 subcolumna % -> sactividad-pro) -->
                        <div class="gs-grid-card">
                            <div class="gs-grid-title-acts">SUBACTIVIDAD (<code>PR_ACTS</code>)</div>
                            <input type="hidden" id="PR_ACTS_" name="PR_ACTS_" class="form-control" value="{{ old('PR_ACTS_') }}">
                            <input type="hidden" id="PR_ACTS" name="PR_ACTS" class="form-control" value="{{ old('PR_ACTS') }}" data-tabla="tabla_pr_acts">
                            <table class="table" id="form_pr_acts" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input type="text" id="id_cdacts" name="id_cdacts" maxlength="3" value="" placeholder="Cd." data-requerido="required"></td>
                                        <td>
                                            <button type="button" aria-labelledby="form_pr_acts" class="in-form-btn buscar-clave-ajena" title="Buscar Subactividad Proveedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="sactividad-pro" data-campos-mostrar="id,SAC_DENO,SAC_ACT" data-campos-cabecera="Código, Denominación Subactividad, Actividad" data-campos-clave-ajena="">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input type="text" id="id_sacdeno" name="id_sacdeno" value="" placeholder="Denominación Subactividad" readonly="readonly"></td>
                                        <td><button type="button" class="in-form-btn datagrid-add" title="Añadir Subactividad" data-form="form_pr_acts" data-tabla="tabla_pr_acts"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button type="button" class="in-form-btn datagrid-rem" title="Eliminar Subactividad" data-form="form_pr_acts" data-tabla="tabla_pr_acts"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table id="tabla_pr_acts" class="datagrid" data-form="form_pr_acts" data-campo-rel="PR_ACTS" data-cols-nograbables="1" data-cols-novisibles="">
                                <thead>
                                    <tr>
                                        <th>Cd.</th>
                                        <th>Denominación Subactividad</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Derecha: PR_OBS (Observaciones, x=25.83, y=10.56, w=41.42, h=8.45) -->
                    <div class="col-sm-7 gs-field">
                        <label for="PR_OBS">Observaciones (<code>PR_OBS</code>):</label>
                        <textarea class="form-control textarea-clase" id="PR_OBS" name="PR_OBS" rows="10" style="height:auto !important; width:100% !important;">{{ old('PR_OBS') }}</textarea>
                        <input type="hidden" id="PR_ACTI" name="PR_ACTI" value="{{ old('PR_ACTI') }}">
                    </div>
                </div>

                <!-- GRID PR_CAR (y=22): Contactos y Cargos — 6 subcolumnas reales en BD: [Nombre, Departamento, Cargo, Teléfono, Fax, E-mail] -->
                <div class="gs-grid-card" id="contactos_grid">
                    <div class="gs-grid-title">Contactos y Cargos (<code>PR_CAR</code>)</div>
                    <input aria-labelledby="contactos_grid" type="hidden" id="PR_CAR_" name="PR_CAR_" class="form-control" value="{{ old('PR_CAR_') }}">
                    <input aria-labelledby="contactos_grid" type="hidden" id="PR_CAR" name="PR_CAR" class="form-control" value="{{ old('PR_CAR') }}" data-tabla="tabla_pr_car">
                    <table class="table" id="form_pr_car" style="margin-bottom:6px;">
                        <tbody>
                            <tr data-tipo="form">
                                <td><input aria-labelledby="contactos_grid" type="text" id="id_nombrecargo" maxlength="50" placeholder="Nombre" data-requerido="required"></td>
                                <td><input aria-labelledby="contactos_grid" type="text" id="id_dpto" maxlength="30" placeholder="Departamento"></td>
                                <td><input aria-labelledby="contactos_grid" type="text" id="id_cargo" maxlength="20" placeholder="Cargo"></td>
                                <td><input aria-labelledby="contactos_grid" type="text" id="id_tlf" maxlength="18" placeholder="Teléfono"></td>
                                <td><input aria-labelledby="contactos_grid" type="text" id="id_fax" maxlength="18" placeholder="Fax"></td>
                                <td><input aria-labelledby="contactos_grid" type="email" id="id_email" maxlength="50" placeholder="E-mail"></td>
                                <td><button aria-labelledby="contactos_grid" type="button" class="in-form-btn datagrid-add" title="Añadir/actualizar contacto" data-form="form_pr_car" data-tabla="tabla_pr_car"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="contactos_grid" type="button" class="in-form-btn datagrid-rem" title="Eliminar contacto seleccionado" data-form="form_pr_car" data-tabla="tabla_pr_car"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>

                    <table id="tabla_pr_car" class="datagrid" data-form="form_pr_car" data-campo-rel="PR_CAR" data-cols-nograbables="" data-cols-novisibles="">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Departamento</th>
                                <th>Cargo</th>
                                <th>Teléfono</th>
                                <th>Fax</th>
                                <th>E-mail</th>
                            </tr>
                        </thead>
                        <tbody class="tbody-grids"></tbody>
                    </table>
                </div>

                <!-- GRID PR_DEL (pos 29: 10 subcolumnas) conservado oculto para no perder datos al guardar -->
                <div style="display:none;">
                    <input type="hidden" id="PR_DEL_" name="PR_DEL_" class="form-control" value="{{ old('PR_DEL_') }}">
                    <input type="hidden" id="PR_DEL" name="PR_DEL" class="form-control" value="{{ old('PR_DEL') }}" data-tabla="tabla_pr_del">
                    <table id="form_pr_del"><tr data-tipo="form"><td><input type="text"></td><td><input type="text"></td><td><input type="text"></td><td><input type="text"></td><td><input type="text"></td><td><input type="text"></td><td><input type="text"></td><td><input type="text"></td><td><input type="text"></td><td><input type="text"></td></tr></table>
                    <table id="tabla_pr_del" class="datagrid" data-form="form_pr_del" data-campo-rel="PR_DEL" data-cols-nograbables="" data-cols-novisibles="">
                        <thead><tr><th>Nombre</th><th>Teléfono</th><th>Fax</th><th>E-mail</th><th>Contacto</th><th>Domicilio</th><th>Población</th><th>Cod/p</th><th>Provincia</th><th>País</th></tr></thead>
                        <tbody class="tbody-grids"></tbody>
                    </table>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 2: CONDICIONES (P11 en proveedores.json)
                 ================================================================= -->
            <div id="tab2" class="tab-pane fade gs-panel-body">

                <!-- CU1 Bloque 1: Condiciones Financieras -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">Condiciones Financieras</div>

                    <!-- Fila 1 (y=2): PR_DTG, PR_DPP, PR_TIV, TIVA, PR_TIPOC, PR_TRS, PR_BLQ -->
                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="PR_DTG">%Dto. General (<code>PR_DTG</code>):</label>
                            <input type="number" step="0.001" id="PR_DTG" name="PR_DTG" class="form-control" value="{{ old('PR_DTG', 0) }}">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="PR_DPP">%Dto. Pronto Pago (<code>PR_DPP</code>):</label>
                            <input type="number" step="0.001" id="PR_DPP" name="PR_DPP" class="form-control" value="{{ old('PR_DPP', 0) }}">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="PR_TIV">Tipo IVA (<code>PR_TIV</code>):</label>
                            <select id="PR_TIV" name="PR_TIV" class="form-control" onchange="recalcularTipoIvaCompraProveedor()">
                                <option value="0" {{ old('PR_TIV', '0') == '0' ? 'selected' : '' }}>0 - Depende Producto</option>
                                <option value="1" {{ old('PR_TIV') == '1' ? 'selected' : '' }}>1 - Exento</option>
                                <option value="2" {{ old('PR_TIV') == '2' ? 'selected' : '' }}>2 - Siempre Normal (21%)</option>
                                <option value="3" {{ old('PR_TIV') == '3' ? 'selected' : '' }}>3 - Siempre Reducido (10%)</option>
                                <option value="4" {{ old('PR_TIV') == '4' ? 'selected' : '' }}>4 - Siempre Super-Reducido (4%)</option>
                                <option value="5" {{ old('PR_TIV') == '5' ? 'selected' : '' }}>5 - Equivalencia</option>
                                <option value="6" {{ old('PR_TIV') == '6' ? 'selected' : '' }}>6 - Intracomunitario</option>
                                <option value="7" {{ old('PR_TIV') == '7' ? 'selected' : '' }}>7 - Extracomunitario</option>
                                <option value="8" {{ old('PR_TIV') == '8' ? 'selected' : '' }}>8 - IGIC Normal (7%)</option>
                                <option value="9" {{ old('PR_TIV') == '9' ? 'selected' : '' }}>9 - IGIC Reducido (3%)</option>
                                <option value="10" {{ old('PR_TIV') == '10' ? 'selected' : '' }}>10 - Especial</option>
                            </select>
                        </div>
                        <div class="col-sm-1 gs-field">
                            <label for="PR_TIVA_PCT">%IVA:</label>
                            <input type="text" id="PR_TIVA_PCT" class="form-control" value="" readonly="readonly" style="background:#f5f3f0; text-align:center; font-weight:700;">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="PR_TIPOC">Tipo Compra (<code>PR_TIPOC</code>):</label>
                            <select id="PR_TIPOC" name="PR_TIPOC" class="form-control">
                                <option value="N" {{ old('PR_TIPOC', 'N') == 'N' ? 'selected' : '' }}>N - Nacional</option>
                                <option value="I" {{ old('PR_TIPOC') == 'I' ? 'selected' : '' }}>I - Intracomunitario</option>
                                <option value="E" {{ old('PR_TIPOC') == 'E' ? 'selected' : '' }}>E - Extracomunitario</option>
                                <option value="A" {{ old('PR_TIPOC') == 'A' ? 'selected' : '' }}>A - Aduana</option>
                            </select>
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="PR_BLQ">¿Bloqueado? (<code>PR_BLQ</code>):</label>
                            <select id="PR_BLQ" name="PR_BLQ" class="form-control">
                                <option value="" {{ old('PR_BLQ') == '' ? 'selected' : '' }}>No</option>
                                <option value="S" {{ old('PR_BLQ') == 'S' ? 'selected' : '' }}>S - Bloqueado</option>
                            </select>
                        </div>
                    </div>

                    <!-- Fila 2 (y=4.36): PR_FPG + FP_DENO, PR_TRS, y Cuenta Bancaria 5 bloques (PR_IBAN, PR_BAN, PR_BAG, PR_BDC, PR_BCU) -->
                    <div class="row gs-row">
                        <div class="col-sm-4 gs-field">
                            <label for="FP_DENO">Forma de Pago (<code>PR_FPG</code>):</label>
                            <div class="gs-fk-group">
                                <input type="text" name="PR_FPG" id="PR_FPG" maxlength="2" class="form-control gs-fk-code" value="{{ old('PR_FPG') }}">
                                <input type="text" aria-labelledby="PR_FPG" name="FP_DENO" id="FP_DENO" class="form-control gs-fk-deno" value="{{ old('FP_DENO') }}" readonly="readonly" placeholder="Descripción Forma de Pago">
                                <button type="button" aria-labelledby="PR_FPG" class="in-form-btn buscar-clave-ajena" title="Buscar Forma de Pago" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO,FP_NVT,FP_CART,FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="PR_FPG" class="in-form-btn btn-borrar-campo" title="Quitar Forma de Pago" data-entidad="fpago">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="PR_TRS">Transportista Usual (<code>PR_TRS</code>):</label>
                            <input type="text" id="PR_TRS" name="PR_TRS" maxlength="30" class="form-control" value="{{ old('PR_TRS') }}">
                        </div>

                        <div class="col-sm-5 gs-field">
                            <label>
                                Cuenta Bancaria (<code>PR_IBAN</code> / <code>BAN</code> / <code>BAG</code> / <code>BDC</code> / <code>BCU</code>)
                                <button type="button" class="btn btn-xs btn-default" onclick="copiarIbanProveedor()" title="Copiar IBAN (a_copia_iban)" style="margin-left:6px;"><i class="glyphicon glyphicon-copy"></i> Copiar</button>
                                <button type="button" class="btn btn-xs btn-default" onclick="pegarIbanProveedor()" title="Pegar IBAN de 24 dígitos (a_pegar_iban)"><i class="glyphicon glyphicon-paste"></i> Pegar 24 díg.</button>
                            </label>
                            <div style="display:flex; gap:4px;">
                                <input type="text" id="PR_IBAN" name="PR_IBAN" maxlength="4" class="form-control" value="{{ old('PR_IBAN') }}" placeholder="IBAN" style="max-width:65px; text-align:center;">
                                <input type="text" id="PR_BAN" name="PR_BAN" maxlength="4" class="form-control" value="{{ old('PR_BAN') }}" placeholder="Banco" style="max-width:65px; text-align:center;">
                                <input type="text" id="PR_BAG" name="PR_BAG" maxlength="4" class="form-control" value="{{ old('PR_BAG') }}" placeholder="Agenc." style="max-width:65px; text-align:center;">
                                <input type="text" id="PR_BDC" name="PR_BDC" maxlength="2" class="form-control" value="{{ old('PR_BDC') }}" placeholder="DC" style="max-width:48px; text-align:center;">
                                <input type="text" id="PR_BCU" name="PR_BCU" maxlength="10" class="form-control" value="{{ old('PR_BCU') }}" placeholder="Nº Cuenta (10 dígitos)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CU1 Bloque 2 (y=12.38): Conexiones Contables -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">Conexiones Contables</div>

                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="PR_CCF">Cuenta de Facturas (<code>PR_CCF</code>):</label>
                            <input type="text" id="PR_CCF" name="PR_CCF" maxlength="40" class="form-control" value="{{ old('PR_CCF') }}" placeholder="400... / 410...">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="PR_CCG">Cuenta de Gastos (<code>PR_CCG</code>):</label>
                            <input type="text" id="PR_CCG" name="PR_CCG" maxlength="23" class="form-control" value="{{ old('PR_CCG') }}" placeholder="600... / 629...">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="PR_CCE">Cuenta Con Efectos (<code>PR_CCE</code>):</label>
                            <input type="text" id="PR_CCE" name="PR_CCE" maxlength="40" class="form-control" value="{{ old('PR_CCE') }}" placeholder="401... / 411...">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="PR_CCR">Cuenta de Retención (<code>PR_CCR</code>):</label>
                            <input type="text" id="PR_CCR" name="PR_CCR" maxlength="40" class="form-control" value="{{ old('PR_CCR') }}" placeholder="4751...">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="PR_RETEP">% Retención (<code>PR_RETEP</code>):</label>
                            <input type="number" step="0.01" id="PR_RETEP" name="PR_RETEP" class="form-control" value="{{ old('PR_RETEP', 0) }}">
                        </div>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 3: DOCUMENTACIÓN (PN12 en proveedores.json -> tabla dprv)
                 ================================================================= -->
            <div id="tab3" class="tab-pane fade gs-panel-body">
                <!-- Cabecera de solo lectura CD_PR1 + DENO_PR1 (y=1) -->
                <div class="row gs-row" style="margin-bottom:12px;">
                    <div class="col-sm-2 gs-field">
                        <label>Cod/Prov (<code>CD_PR1</code>):</label>
                        <input type="text" id="CD_PR1" class="form-control" value="{{ old('id') }}" readonly="readonly" style="background:#f5f3f0; font-weight:700; text-align:center;">
                    </div>
                    <div class="col-sm-10 gs-field">
                        <label>Nombre Proveedor (<code>DENO_PR1</code>):</label>
                        <input type="text" id="DENO_PR1" class="form-control" value="{{ old('PR_DENO') }}" readonly="readonly" style="background:#f5f3f0; font-weight:700;">
                    </div>
                </div>

                <div class="row gs-row">
                    <!-- LISTA LD (x=9p, y=3, w=53.42, h=23.17) -->
                    <div class="col-sm-9">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Documentación Asociada al Proveedor (Tabla <code>dprv</code>)</div>
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Id_Doc</th>
                                        <th>Descripción Documento</th>
                                        <th>Autor</th>
                                        <th>Fecha</th>
                                        <th style="width:90px; text-align:center;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_pr_ld_dprv">
                                    <tr><td colspan="5" class="text-center text-muted">Seleccione un proveedor para ver su documentación</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Botones BD0..BD5 (x=55.67, w=12.5) -->
                    <div class="col-sm-3">
                        <div class="gs-grid-card" style="padding:14px;">
                            <div class="gs-grid-title">Cargar Documento de PC (BD2)</div>
                            <div class="form-group" style="margin:0 0 8px 0;">
                                <label for="pr_doc_dp_deno" style="font-size:12px;">Descripción del Documento:</label>
                                <input type="text" id="pr_doc_dp_deno" class="form-control" maxlength="70" placeholder="Descripción...">
                            </div>
                            <div class="form-group" style="margin:0 0 10px 0;">
                                <label for="pr_doc_archivo_pc" style="font-size:12px;">Archivo:</label>
                                <input type="file" id="pr_doc_archivo_pc" class="form-control" style="height:auto; padding:4px;">
                            </div>
                            <button type="button" id="btn-pr-bd2-cargar-doc" class="btn btn-primary btn-block">
                                <i class="glyphicon glyphicon-cloud-upload"></i> BD2: Cargar Documento
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 4: HISTÓRICO COMPRAS (PN13 en proveedores.json)
                 ================================================================= -->
            <div id="tab4" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- T1 + LISTA LS2 (x=4p, w=32.25): ALBARANES DE COMPRA -->
                    <div class="col-sm-6">
                        <div class="gs-grid-card">
                            <div class="gs-banner-section">ALBARANES DE COMPRA (<code>LS2</code> — Pulse fila para ver detalle)</div>
                            <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                                <table class="table table-bordered table-condensed table-hover">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Nº Alb</th>
                                            <th>Fecha</th>
                                            <th class="text-right">Importe</th>
                                            <th class="text-right">IVA</th>
                                            <th class="text-right">Total Importe</th>
                                            <th>Nº Fra</th>
                                            <th>Fecha Fra</th>
                                            <th>Nº Proyecto</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_pr_ls2_albaranes">
                                        <tr><td colspan="8" class="text-center text-muted">Sin albaranes de compra</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- T2 + LISTA LS4 (x=33.5, w=34.5): PEDIDOS -->
                    <div class="col-sm-6">
                        <div class="gs-grid-card">
                            <div class="gs-banner-section">PEDIDOS A PROVEEDOR (<code>LS4</code> — Pulse fila para ver detalle)</div>
                            <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                                <table class="table table-bordered table-condensed table-hover">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Nº Ped</th>
                                            <th>Fecha</th>
                                            <th>Fecha Servido</th>
                                            <th class="text-right">Importe</th>
                                            <th class="text-right">IVA</th>
                                            <th class="text-right">Total Importe</th>
                                            <th>Estado</th>
                                            <th>Nº Proyecto</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_pr_ls4_pedidos">
                                        <tr><td colspan="8" class="text-center text-muted">Sin pedidos a proveedor</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LISTA LA1 (y=21.56): Detalle de líneas del albarán o pedido seleccionado -->
                <div class="gs-grid-card">
                    <div class="gs-grid-title" id="titulo_pr_la1_detalle">Detalle de Líneas del Albarán / Pedido Seleccionado (<code>LA1</code>)</div>
                    <div class="table-responsive" style="max-height:180px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Cdar</th>
                                    <th>Nombre Artículo</th>
                                    <th class="text-right">Udes</th>
                                    <th class="text-right">Precio Neto</th>
                                    <th class="text-right">Importes</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_pr_la1_lineas">
                                <tr><td colspan="5" class="text-center text-muted">Pulse sobre un albarán o pedido arriba para ver sus líneas</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 5: FACTURAS (P7 en proveedores.json)
                 ================================================================= -->
            <div id="tab5" class="tab-pane fade gs-panel-body">
                <!-- T4 + LISTA LS3 (x=4p, y=2.11, w=67.67, h=24.5): FACTURAS RECIBIDAS -->
                <div class="gs-grid-card">
                    <div class="gs-banner-section">FACTURAS RECIBIDAS (<code>LS3</code> — Pulse fila para ver desglose)</div>
                    <div class="table-responsive" style="max-height:280px; overflow-y:auto;">
                        <table class="table table-bordered table-condensed table-hover">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Nº Fra</th>
                                    <th>Tipo</th>
                                    <th>Fecha</th>
                                    <th>Su Nº Fra</th>
                                    <th class="text-right">Neto</th>
                                    <th class="text-right">IVA</th>
                                    <th class="text-right">Importe</th>
                                    <th class="text-right">Pte Pago</th>
                                    <th>Nº Proyecto</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_pr_ls3_facturas">
                                <tr><td colspan="9" class="text-center text-muted">Sin facturas recibidas</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Desglose de líneas de la factura seleccionada (a_pon_lnas_fra) -->
                <div class="gs-grid-card">
                    <div class="gs-grid-title" id="titulo_pr_fra_lineas">Detalle de Albaranes / Líneas de la Factura Seleccionada</div>
                    <div class="table-responsive" style="max-height:180px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Cdar</th>
                                    <th>Nombre Artículo / Albarán</th>
                                    <th class="text-right">Udes</th>
                                    <th class="text-right">Precio Neto</th>
                                    <th class="text-right">Importes</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_pr_fra_lineas">
                                <tr><td colspan="5" class="text-center text-muted">Pulse sobre una factura recibida arriba para ver sus líneas</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 6: HISTÓRICO ARTÍCULOS (PN14 en proveedores.json)
                 ================================================================= -->
            <div id="tab6" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- Izquierda (x=1, w=41..49.17): TT + PNI0/IMG + LS6 -->
                    <div class="col-sm-6">
                        <div class="gs-banner-diag" id="tt_pr_diag_compras">Diagrama de Compras de Artículos</div>
                        <div style="border:1px solid #d6d3d1; background:#ffffff; padding:8px; border-radius:6px; margin-bottom:10px;">
                            <canvas id="canvas_pr_hist_art" width="480" height="220" style="width:100%; height:220px;"></canvas>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Desglose de Artículos Comprados al Proveedor (<code>LS6</code> — Pulse fila para filtrar diagrama)</div>
                            <div class="table-responsive" style="max-height:175px; overflow-y:auto;">
                                <table class="table table-bordered table-striped table-condensed table-hover">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Código</th>
                                            <th>Denominación</th>
                                            <th class="text-right">Uds</th>
                                            <th class="text-right">%</th>
                                            <th class="text-right">Total Compra</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_pr_ls6_articulos">
                                        <tr><td colspan="5" class="text-center text-muted">Seleccione un proveedor para cargar su histórico de artículos</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Centro (x=43, w=7.08): R1 (Estilo) + RB3 (Item) -->
                    <div class="col-sm-2">
                        <div class="gs-grid-card" style="margin-bottom:10px;">
                            <div class="gs-grid-title">Estilo (<code>R1</code>)</div>
                            <label style="font-weight:500;"><input type="radio" name="r1_pr_estilo" value="barras" checked onchange="dibujarDiagramaHistProveedor()"> Barras</label><br>
                            <label style="font-weight:500;"><input type="radio" name="r1_pr_estilo" value="lineas" onchange="dibujarDiagramaHistProveedor()"> Líneas</label><br>
                            <label style="font-weight:500;"><input type="radio" name="r1_pr_estilo" value="area" onchange="dibujarDiagramaHistProveedor()"> Área</label>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Item (<code>RB3</code>)</div>
                            <label style="font-weight:500;"><input type="radio" name="rb3_pr_hist" value="imp" checked onchange="dibujarDiagramaHistProveedor()"> Compras (€)</label><br>
                            <label style="font-weight:500;"><input type="radio" name="rb3_pr_hist" value="uds" onchange="dibujarDiagramaHistProveedor()"> Unidades</label>
                        </div>
                    </div>

                    <!-- Derecha (x=50.92, w=17.42): GR1 (Año Actual) y GR2 (Año Anterior) -->
                    <div class="col-sm-4">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title" id="tt_pr_gr1">Histórico Año Actual</div>
                            <table class="table table-bordered table-condensed table-histo-meses">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Mes</th>
                                        <th class="text-right">Uds</th>
                                        <th class="text-right">Euros</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_pr_gr1"></tbody>
                            </table>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title" id="tt_pr_gr2">Histórico Año Anterior</div>
                            <table class="table table-bordered table-condensed table-histo-meses">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Mes</th>
                                        <th class="text-right">Uds</th>
                                        <th class="text-right">Euros</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_pr_gr2"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 METADATOS DE ENTIDAD Y CLAVES AJENAS PARA functions.js (escribirDatos)
                 ================================================================= -->
            <input type="hidden" data-entidad="proveedores"
                   data-campos="id,PR_DENO,PR_NOM,PR_DOM,PR_CDP,PR_POB,PR_PROV,PR_CDPA,PR_PAIS,PA_PAIS,PR_TEL,PR_FAX,PR_CIF,PR_FUC,PR_EMA,PR_WEB,PR_USER,PR_UPASS,PR_ACTI,PR_DTG,PR_DPP,PR_TRS,PR_FPG,FP_DENO,PR_IBAN,PR_BAN,PR_BAG,PR_BDC,PR_BCU,PR_CCF,PR_CCG,PR_CCE,PR_CCR,PR_RETEP"
                   data-campos-boleanos=""
                   data-campos-select="PR_TIPO,PR_TIV,PR_TIPOC,PR_BLQ"
                   data-campos-grid="PR_ACTP,PR_ACTS,PR_CAR,PR_DEL"
                   data-campos-textarea="PR_OBS"
                   data-campos-ajenas="">

            <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PR_FPG,FP_DENO|FP_DENO">
            <input type="hidden" data-entidad="paises" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PR_CDPA,PA_PAIS|PR_PAIS">
            <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PR_CDP,PO_POB|PR_POB,PO_PRV|PR_PROV,PO_PAIS|PR_CDPA">
            <input type="hidden" data-entidad="actividad-pro" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_cdactp,ATP_DENO|id_atpdeno">
            <input type="hidden" data-entidad="sactividad-pro" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_cdacts,SAC_DENO|id_sacdeno">

        </div>
    </form>
</div>

<script>
    var MESES_PR = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    var cacheDiagramaHistProveedor = null;
    var ultimosDatosListadoProveedores = {titulo: '', cabeceras: [], filas: []};
    var filasXlsxProveedoresPreview = [];

    // a_check_registro (proveedores_client.py L522-526)
    function validarAntesDeGuardarProveedor() {
        var tipo = $.trim($('#PR_TIPO').val());
        if (!tipo) {
            alert('Opps!!! No puedes dejar el tipo de proveedor/acreedor en blanco.');
            $('#PR_TIPO').focus();
            return false;
        }
        return confirm('¿Desea guardar este registro?');
    }

    // a_tipo_iva y a_tipo_compra (proveedores_client.py L567-586 y L676-680)
    function recalcularTipoIvaCompraProveedor() {
        var tiv = parseInt($('#PR_TIV').val() || '0', 10);
        var mapaPct = {1: '0%', 2: '21%', 3: '10%', 4: '4%', 8: '7%', 9: '3%'};
        $('#PR_TIVA_PCT').val(mapaPct[tiv] || '');
        if (tiv === 7) {
            $('#PR_TIPOC').val('E');
        } else if (tiv === 6) {
            $('#PR_TIPOC').val('I');
        }
    }

    // a_copia_iban y a_pegar_iban (proveedores_client.py L528-549)
    function copiarIbanProveedor() {
        var iban = ($('#PR_IBAN').val() || '') + ($('#PR_BAN').val() || '') + ($('#PR_BAG').val() || '') + ($('#PR_BDC').val() || '') + ($('#PR_BCU').val() || '');
        if (!iban) {
            alert('No hay datos bancarios para copiar.');
            return;
        }
        var grupos = iban.match(/.{1,4}/g) || [iban];
        var formateado = grupos.join(' ');
        if (navigator.clipboard) {
            navigator.clipboard.writeText(formateado);
        }
        alert('IBAN copiado al portapapeles: ' + formateado);
    }

    function pegarIbanProveedor() {
        var txt = prompt('Pegue aquí el IBAN completo (24 caracteres):', '');
        if (!txt) return;
        var limpio = txt.replace(/\s+/g, '').toUpperCase();
        if (limpio.length === 24) {
            $('#PR_IBAN').val(limpio.substring(0, 4));
            $('#PR_BAN').val(limpio.substring(4, 8));
            $('#PR_BAG').val(limpio.substring(8, 12));
            $('#PR_BDC').val(limpio.substring(12, 14));
            $('#PR_BCU').val(limpio.substring(14, 24));
        } else {
            alert('OPS! Formato de cuenta Bancaria Incorrecto. Debe contener 24 dígitos.');
        }
    }

    // Carga asíncrona de las pestañas 3, 4, 5 y 6 al seleccionar un proveedor
    function cargarDatosAdicionalesProveedor(idPrv) {
        if (!idPrv || idPrv === '') return;

        $('#CD_PR1').val(idPrv);
        $('#DENO_PR1').val($('#PR_DENO').val() || '');
        recalcularTipoIvaCompraProveedor();

        // 1. Documentación (PN12 -> tabla dprv)
        cargarDocumentacionProveedor(idPrv);

        // 2. Histórico Compras (PN13: LS2 Albaranes + LS4 Pedidos) y Facturas Recibidas (P7: LS3)
        $.post('/proveedores/historico_compras_facturas/' + encodeURIComponent(idPrv), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (!res) return;

            // LS2: Albaranes de Compra
            var htmlAlb = '';
            var tNetoA = 0, tIvaA = 0, tTotA = 0;
            if (Array.isArray(res.albaranes) && res.albaranes.length > 0) {
                res.albaranes.forEach(function (r) {
                    tNetoA += parseFloat(r.neto || 0);
                    tIvaA += parseFloat(r.iva || 0);
                    tTotA += parseFloat(r.total || 0);
                    htmlAlb += '<tr style="cursor:pointer;" onclick="cargarLineasDocProveedor(\'albaran\', \'' + r.id + '\', \'#tbody_pr_la1_lineas\', \'#titulo_pr_la1_detalle\')">' +
                        '<td><strong>' + r.id + '</strong></td>' +
                        '<td>' + (r.fecha || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(r.neto || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.iva || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.total || 0).toFixed(2) + '</td>' +
                        '<td>' + (r.factura || '') + '</td>' +
                        '<td>' + (r.fecha_fra || '') + '</td>' +
                        '<td>' + (r.proyecto || '') + '</td></tr>';
                });
                htmlAlb += '<tr style="background:#fff7ed; font-weight:700;"><td colspan="2">Total</td><td class="text-right">' + tNetoA.toFixed(2) + '</td><td class="text-right">' + tIvaA.toFixed(2) + '</td><td class="text-right">' + tTotA.toFixed(2) + '</td><td colspan="3"></td></tr>';
            } else {
                htmlAlb = '<tr><td colspan="8" class="text-center text-muted">Sin albaranes de compra</td></tr>';
            }
            $('#tbody_pr_ls2_albaranes').html(htmlAlb);

            // LS4: Pedidos a Proveedor
            var htmlPed = '';
            var tNetoP = 0, tIvaP = 0, tTotP = 0;
            if (Array.isArray(res.pedidos) && res.pedidos.length > 0) {
                res.pedidos.forEach(function (r) {
                    tNetoP += parseFloat(r.neto || 0);
                    tIvaP += parseFloat(r.iva || 0);
                    tTotP += parseFloat(r.total || 0);
                    htmlPed += '<tr style="cursor:pointer;" onclick="cargarLineasDocProveedor(\'pedido\', \'' + r.id + '\', \'#tbody_pr_la1_lineas\', \'#titulo_pr_la1_detalle\')">' +
                        '<td><strong>' + r.id + '</strong></td>' +
                        '<td>' + (r.fecha || '') + '</td>' +
                        '<td>' + (r.f_servido || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(r.neto || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.iva || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.total || 0).toFixed(2) + '</td>' +
                        '<td>' + (r.estado || '') + '</td>' +
                        '<td>' + (r.proyecto || '') + '</td></tr>';
                });
                htmlPed += '<tr style="background:#fff7ed; font-weight:700;"><td colspan="3">Total</td><td class="text-right">' + tNetoP.toFixed(2) + '</td><td class="text-right">' + tIvaP.toFixed(2) + '</td><td class="text-right">' + tTotP.toFixed(2) + '</td><td colspan="2"></td></tr>';
            } else {
                htmlPed = '<tr><td colspan="8" class="text-center text-muted">Sin pedidos a proveedor</td></tr>';
            }
            $('#tbody_pr_ls4_pedidos').html(htmlPed);

            // LS3: Facturas Recibidas
            var htmlFra = '';
            var tNetoF = 0, tIvaF = 0, tTotF = 0, tPteF = 0;
            if (Array.isArray(res.facturas) && res.facturas.length > 0) {
                res.facturas.forEach(function (r) {
                    tNetoF += parseFloat(r.neto || 0);
                    tIvaF += parseFloat(r.iva || 0);
                    tTotF += parseFloat(r.total || 0);
                    tPteF += parseFloat(r.pte || 0);
                    htmlFra += '<tr style="cursor:pointer;" onclick="cargarLineasDocProveedor(\'factura\', \'' + r.id + '\', \'#tbody_pr_fra_lineas\', \'#titulo_pr_fra_lineas\')">' +
                        '<td><strong>' + r.id + '</strong></td>' +
                        '<td>' + (r.tipo || 'COMPRA') + '</td>' +
                        '<td>' + (r.fecha || '') + '</td>' +
                        '<td>' + (r.su_fra || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(r.neto || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.iva || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.total || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.pte || 0).toFixed(2) + '</td>' +
                        '<td>' + (r.proyecto || '') + '</td></tr>';
                });
                htmlFra += '<tr style="background:#fff7ed; font-weight:700;"><td colspan="4">Total</td><td class="text-right">' + tNetoF.toFixed(2) + '</td><td class="text-right">' + tIvaF.toFixed(2) + '</td><td class="text-right">' + tTotF.toFixed(2) + '</td><td class="text-right">' + tPteF.toFixed(2) + '</td><td></td></tr>';
            } else {
                htmlFra = '<tr><td colspan="9" class="text-center text-muted">Sin facturas recibidas</td></tr>';
            }
            $('#tbody_pr_ls3_facturas').html(htmlFra);
        });

        // 3. Histórico Artículos y Diagrama de Compras (PN14)
        $('#tbody_pr_ls6_articulos').html('<tr><td colspan="5" class="text-center text-muted"><i class="glyphicon glyphicon-refresh"></i> Consultando histórico de artículos...</td></tr>');
        $.post('/proveedores/historico_articulos/' + encodeURIComponent(idPrv), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (!res) return;
            var htmlLs6 = '';
            if (Array.isArray(res.articulos_resumen) && res.articulos_resumen.length > 0) {
                res.articulos_resumen.forEach(function (a, idx) {
                    var esTotal = (a.codigo === '' && a.deno === 'Total');
                    var bgRow = idx === 0 ? 'background:#fff7ed; font-weight:700;' : '';
                    var codEsc = String(a.codigo || '').replace(/'/g, "\\'");
                    var denoEsc = String(a.deno || '').replace(/'/g, "\\'");
                    htmlLs6 += '<tr class="fila-pr-ls6-art" style="cursor:pointer; ' + bgRow + '" onclick="seleccionarArticuloHistProveedor(\'' + codEsc + '\', \'' + denoEsc + '\', this)">' +
                        '<td>' + (esTotal ? '' : '<strong>' + a.codigo + '</strong>') + '</td>' +
                        '<td>' + (a.deno || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(a.uds || 0).toFixed(1) + '</td>' +
                        '<td class="text-right">' + parseFloat(a.pct || 0).toFixed(2) + '%</td>' +
                        '<td class="text-right">' + parseFloat(a.total || 0).toFixed(2) + '</td></tr>';
                });
            } else {
                htmlLs6 = '<tr><td colspan="5" class="text-center text-muted">Sin datos de artículos comprados a este proveedor</td></tr>';
            }
            $('#tbody_pr_ls6_articulos').html(htmlLs6);

            if (res.diagrama) {
                cacheDiagramaHistProveedor = res.diagrama;
                cacheDiagramaHistProveedor.actActivo = res.diagrama.actual || [];
                cacheDiagramaHistProveedor.antActivo = res.diagrama.anterior || [];
                cacheDiagramaHistProveedor.tituloItem = 'Total Proveedor';
                $('#tt_pr_gr1').text('Histórico ' + res.diagrama.anio_actual + ' (Total)');
                $('#tt_pr_gr2').text('Histórico ' + res.diagrama.anio_anterior + ' (Total)');
                rellenarTablaMesesProveedor('#tbody_pr_gr1', cacheDiagramaHistProveedor.actActivo);
                rellenarTablaMesesProveedor('#tbody_pr_gr2', cacheDiagramaHistProveedor.antActivo);
                dibujarDiagramaHistProveedor();
            }
        }).fail(function () {
            $('#tbody_pr_ls6_articulos').html('<tr><td colspan="5" class="text-center text-danger">Error al cargar el histórico de artículos</td></tr>');
        });
    }

    function cargarLineasDocProveedor(tipo, cod, selectorTbody, selectorTitulo) {
        if (!cod || cod === 'Total') return;
        $(selectorTitulo).text('Detalle de Líneas — ' + tipo.toUpperCase() + ' Nº ' + cod);
        $.post('/proveedores/lineas_documento/' + encodeURIComponent(tipo) + '/' + encodeURIComponent(cod), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            var html = '';
            if (res && Array.isArray(res.lineas) && res.lineas.length > 0) {
                res.lineas.forEach(function (l) {
                    html += '<tr><td>' + (l.cdar || '') + '</td><td>' + (l.deno || '') + '</td><td class="text-right">' + parseFloat(l.uds || 0).toFixed(2) + '</td><td class="text-right">' + parseFloat(l.neto || 0).toFixed(3) + '</td><td class="text-right">' + parseFloat(l.importe || 0).toFixed(2) + '</td></tr>';
                });
            } else {
                html = '<tr><td colspan="5" class="text-center text-muted">Sin líneas de detalle</td></tr>';
            }
            $(selectorTbody).html(html);
        });
    }

    function cargarDocumentacionProveedor(idPrv) {
        $.post('/proveedores/documentacion/' + encodeURIComponent(idPrv), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            var html = '';
            if (res && Array.isArray(res.documentos) && res.documentos.length > 0) {
                res.documentos.forEach(function (d) {
                    html += '<tr>' +
                        '<td>' + d.id + '</td>' +
                        '<td>' + (d.DP_DENO || '') + '</td>' +
                        '<td>' + (d.DP_AU || '') + '</td>' +
                        '<td>' + (d.DP_FEC || '') + '</td>' +
                        '<td class="text-center">' +
                        '<button type="button" class="btn btn-xs btn-danger" onclick="borrarDocumentoProveedor(\'' + d.id + '\')" title="BD4: Borrar Documento de BD"><i class="glyphicon glyphicon-trash"></i></button>' +
                        '</td></tr>';
                });
            } else {
                html = '<tr><td colspan="5" class="text-center text-muted">Sin documentos asociados en dprv</td></tr>';
            }
            $('#tbody_pr_ld_dprv').html(html);
        });
    }

    function borrarDocumentoProveedor(docId) {
        if (!confirm('¿Desea borrar el documento ' + docId + ' del servidor?')) return;
        $.post('/proveedores/borrar_documento/' + encodeURIComponent(docId), {_token: $('meta[name="csrf-token"]').attr('content')}, function () {
            cargarDocumentacionProveedor($('#id').val());
        });
    }

    function rellenarTablaMesesProveedor(selector, meses) {
        var html = '', tUds = 0, tImp = 0;
        for (var i = 0; i < 12; i++) {
            var m = (meses && meses[i]) ? meses[i] : {uds: 0, imp: 0};
            tUds += parseFloat(m.uds || 0);
            tImp += parseFloat(m.imp || 0);
            html += '<tr><td>' + MESES_PR[i].substring(0, 3) + '</td><td class="text-right">' + parseFloat(m.uds || 0).toFixed(1) + '</td><td class="text-right">' + parseFloat(m.imp || 0).toFixed(2) + '</td></tr>';
        }
        html += '<tr style="background:#fff7ed; font-weight:700;"><td>TOTAL</td><td class="text-right">' + tUds.toFixed(1) + '</td><td class="text-right">' + tImp.toFixed(2) + '</td></tr>';
        $(selector).html(html);
    }

    function seleccionarArticuloHistProveedor(codigo, deno, trElem) {
        if (!cacheDiagramaHistProveedor) return;
        $('.fila-pr-ls6-art').css('background', '');
        if (trElem) {
            $(trElem).css('background', '#fef3c7');
        }
        var etiqueta = (codigo && codigo !== '') ? (codigo + ' — ' + (deno || '')) : 'Total Proveedor';
        if (codigo && codigo !== '' && cacheDiagramaHistProveedor.por_articulo && cacheDiagramaHistProveedor.por_articulo[codigo]) {
            cacheDiagramaHistProveedor.actActivo = cacheDiagramaHistProveedor.por_articulo[codigo].actual || [];
            cacheDiagramaHistProveedor.antActivo = cacheDiagramaHistProveedor.por_articulo[codigo].anterior || [];
        } else {
            cacheDiagramaHistProveedor.actActivo = cacheDiagramaHistProveedor.actual || [];
            cacheDiagramaHistProveedor.antActivo = cacheDiagramaHistProveedor.anterior || [];
        }
        cacheDiagramaHistProveedor.tituloItem = etiqueta;
        $('#tt_pr_diag_compras').text('Diagrama de Compras — ' + etiqueta);
        $('#tt_pr_gr1').text('Histórico ' + cacheDiagramaHistProveedor.anio_actual + ' (' + (codigo || 'Total') + ')');
        $('#tt_pr_gr2').text('Histórico ' + cacheDiagramaHistProveedor.anio_anterior + ' (' + (codigo || 'Total') + ')');
        rellenarTablaMesesProveedor('#tbody_pr_gr1', cacheDiagramaHistProveedor.actActivo);
        rellenarTablaMesesProveedor('#tbody_pr_gr2', cacheDiagramaHistProveedor.antActivo);
        dibujarDiagramaHistProveedor();
    }

    function dibujarDiagramaHistProveedor() {
        if (!cacheDiagramaHistProveedor) return;
        var clave = $('input[name="rb3_pr_hist"]:checked').val() || 'imp';
        var estilo = $('input[name="r1_pr_estilo"]:checked').val() || 'barras';
        var canvas = document.getElementById('canvas_pr_hist_art');
        if (!canvas || !canvas.getContext) return;
        var ctx = canvas.getContext('2d');
        var w = canvas.width, h = canvas.height;
        ctx.clearRect(0, 0, w, h);

        var datosAct = cacheDiagramaHistProveedor.actActivo || cacheDiagramaHistProveedor.actual || [];
        var datosAnt = cacheDiagramaHistProveedor.antActivo || cacheDiagramaHistProveedor.anterior || [];
        var maxVal = 1;
        for (var i = 0; i < 12; i++) {
            var va = datosAct[i] ? Math.abs(parseFloat(datosAct[i][clave]) || 0) : 0;
            var vb = datosAnt[i] ? Math.abs(parseFloat(datosAnt[i][clave]) || 0) : 0;
            if (va > maxVal) maxVal = va;
            if (vb > maxVal) maxVal = vb;
        }

        var padL = 48, padR = 14, padT = 24, padB = 28;
        var chartW = w - padL - padR;
        var chartH = h - padT - padB;

        ctx.strokeStyle = '#d6d3d1';
        ctx.beginPath();
        ctx.moveTo(padL, padT);
        ctx.lineTo(padL, padT + chartH);
        ctx.lineTo(padL + chartW, padT + chartH);
        ctx.stroke();

        var groupW = chartW / 12;
        var barW = Math.max(4, (groupW - 8) / 2);
        ctx.font = '10px Inter, sans-serif';

        if (estilo === 'barras') {
            for (var m = 0; m < 12; m++) {
                var vAct = datosAct[m] ? (parseFloat(datosAct[m][clave]) || 0) : 0;
                var vAnt = datosAnt[m] ? (parseFloat(datosAnt[m][clave]) || 0) : 0;
                var hAct = Math.max(0, (vAct / maxVal) * (chartH - 10));
                var hAnt = Math.max(0, (vAnt / maxVal) * (chartH - 10));
                var x0 = padL + m * groupW + 4;

                ctx.fillStyle = '#ea580c';
                ctx.fillRect(x0, padT + chartH - hAct, barW, hAct);
                ctx.fillStyle = '#94a3b8';
                ctx.fillRect(x0 + barW + 2, padT + chartH - hAnt, barW, hAnt);
                ctx.fillStyle = '#44403c';
                ctx.fillText(MESES_PR[m].substring(0, 3), x0, padT + chartH + 14);
            }
        } else {
            var dibujarSerie = function (serie, colorStroke, colorFill) {
                var pts = [];
                for (var k = 0; k < 12; k++) {
                    var val = serie[k] ? (parseFloat(serie[k][clave]) || 0) : 0;
                    var py = padT + chartH - Math.max(0, (val / maxVal) * (chartH - 10));
                    var px = padL + k * groupW + groupW / 2;
                    pts.push({x: px, y: py});
                }
                if (estilo === 'area' && pts.length > 0) {
                    ctx.fillStyle = colorFill;
                    ctx.beginPath();
                    ctx.moveTo(pts[0].x, padT + chartH);
                    pts.forEach(function (p) { ctx.lineTo(p.x, p.y); });
                    ctx.lineTo(pts[pts.length - 1].x, padT + chartH);
                    ctx.closePath();
                    ctx.fill();
                }
                ctx.strokeStyle = colorStroke;
                ctx.lineWidth = 2;
                ctx.beginPath();
                pts.forEach(function (p, idx) {
                    if (idx === 0) ctx.moveTo(p.x, p.y);
                    else ctx.lineTo(p.x, p.y);
                });
                ctx.stroke();
                ctx.lineWidth = 1;
            };
            dibujarSerie(datosAnt, '#94a3b8', 'rgba(148, 163, 184, 0.22)');
            dibujarSerie(datosAct, '#ea580c', 'rgba(234, 88, 12, 0.22)');
            for (var m2 = 0; m2 < 12; m2++) {
                ctx.fillStyle = '#44403c';
                ctx.fillText(MESES_PR[m2].substring(0, 3), padL + m2 * groupW + 4, padT + chartH + 14);
            }
        }

        ctx.fillStyle = '#ea580c';
        ctx.fillRect(padL + 10, 6, 10, 10);
        ctx.fillStyle = '#1c1917';
        ctx.fillText(String(cacheDiagramaHistProveedor.anio_actual || 'Actual'), padL + 24, 15);
        ctx.fillStyle = '#94a3b8';
        ctx.fillRect(padL + 110, 6, 10, 10);
        ctx.fillStyle = '#1c1917';
        ctx.fillText(String(cacheDiagramaHistProveedor.anio_anterior || 'Anterior'), padL + 124, 15);
    }

    // --- Funciones de Listados de Proveedores (BTL -> pr_lis1..pr_lis6) ---
    function ejecutarConsultaListadoProveedores() {
        $('#btn-ejecutar-listado-prv').prop('disabled', true).html('<i class="glyphicon glyphicon-refresh"></i> Consultando...');
        $.post('/proveedores/listado', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            tipo_listado: $('#pr_lis_tipo').val(),
            desde_cod: $('#pr_lis_desde').val(),
            hasta_cod: $('#pr_lis_hasta').val(),
            deno: $('#pr_lis_deno').val(),
            nom: $('#pr_lis_nom').val(),
            pob: $('#pr_lis_pob').val(),
            prov: $('#pr_lis_prov').val(),
            tipo: $('#pr_lis_tp').val()
        }, function (res) {
            $('#btn-ejecutar-listado-prv').prop('disabled', false).html('<i class="glyphicon glyphicon-play"></i> Generar Listado');
            if (!res || !res.ok) return;
            ultimosDatosListadoProveedores = res;
            $('#pr_lis_titulo_res').text(res.titulo + ' (' + res.filas.length + ' registros)');

            var th = '<tr>';
            res.cabeceras.forEach(function (c) { th += '<th>' + c + '</th>'; });
            th += '</tr>';
            $('#thead_listado_proveedores').html(th);

            var tb = '';
            if (res.filas.length === 0) {
                tb = '<tr><td colspan="' + res.cabeceras.length + '" class="text-center text-muted">No se encontraron proveedores</td></tr>';
            } else {
                res.filas.forEach(function (f) {
                    tb += '<tr>';
                    f.forEach(function (v) { tb += '<td>' + (v !== null && v !== undefined ? v : '') + '</td>'; });
                    tb += '</tr>';
                });
            }
            $('#tbody_listado_proveedores').html(tb);
        });
    }

    function exportarListadoProveedoresCsv() {
        if (!ultimosDatosListadoProveedores.cabeceras || ultimosDatosListadoProveedores.cabeceras.length === 0) {
            alert('Primero debe generar un listado.');
            return;
        }
        var lineas = [];
        lineas.push(ultimosDatosListadoProveedores.cabeceras.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(';'));
        ultimosDatosListadoProveedores.filas.forEach(function (f) {
            lineas.push(f.map(function (v) { return '"' + String(v !== null && v !== undefined ? v : '').replace(/"/g, '""') + '"'; }).join(';'));
        });
        var blob = new Blob(['\uFEFF' + lineas.join('\r\n')], {type: 'text/csv;charset=utf-8;'});
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = ($('#pr_lis_tipo').val() || 'listado_proveedores') + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }

    function imprimirListadoProveedores() {
        if (!ultimosDatosListadoProveedores.cabeceras || ultimosDatosListadoProveedores.cabeceras.length === 0) {
            alert('Primero debe generar un listado.');
            return;
        }
        var win = window.open('', '_blank');
        var html = '<html><head><title>' + ultimosDatosListadoProveedores.titulo + '</title>';
        html += '<style>body{font-family:Arial,sans-serif;font-size:12px;padding:16px;} table{width:100%;border-collapse:collapse;margin-top:12px;} th,td{border:1px solid #ccc;padding:5px 8px;text-align:left;} th{background:#f5f3f0;}</style>';
        html += '</head><body><h3>' + ultimosDatosListadoProveedores.titulo + '</h3>';
        html += '<table><thead>' + $('#thead_listado_proveedores').html() + '</thead><tbody>' + $('#tbody_listado_proveedores').html() + '</tbody></table></body></html>';
        win.document.write(html);
        win.document.close();
        win.print();
    }

    // --- Funciones de Importación XLSX Proveedores (ws-import-xlsx) ---
    function previsualizarXlsxProveedores() {
        var fileInput = document.getElementById('input_xlsx_proveedores');
        if (!fileInput || !fileInput.files || !fileInput.files[0]) {
            alert('Seleccione un archivo Excel (.xlsx).');
            return;
        }
        var fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('modo', 'preview');
        fd.append('archivo_xlsx', fileInput.files[0]);

        $.ajax({
            url: '/proveedores/importar_xlsx',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                if (!res || !res.ok) return;
                filasXlsxProveedoresPreview = res.filas || [];
                $('#xlsx_pr_resumen_filas').text(filasXlsxProveedoresPreview.length + ' filas detectadas');
                var html = '';
                if (filasXlsxProveedoresPreview.length === 0) {
                    html = '<tr><td colspan="18" class="text-center text-muted">No se encontraron filas de datos</td></tr>';
                } else {
                    filasXlsxProveedoresPreview.forEach(function (f) {
                        html += '<tr>';
                        for (var c = 0; c < 18; c++) {
                            html += '<td>' + (f[c] !== undefined && f[c] !== null ? f[c] : '') + '</td>';
                        }
                        html += '</tr>';
                    });
                }
                $('#tbody_preview_xlsx_proveedores').html(html);
            }
        });
    }

    function ejecutarImportacionXlsxProveedores() {
        var fileInput = document.getElementById('input_xlsx_proveedores');
        if (filasXlsxProveedoresPreview.length === 0 && (!fileInput || !fileInput.files || !fileInput.files[0])) {
            alert('Seleccione primero un archivo Excel (.xlsx).');
            return;
        }
        if (!confirm('¿Desea importar/actualizar los proveedores del archivo XLSX en gsBase?')) return;

        var fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('modo', 'importar');
        if (filasXlsxProveedoresPreview.length > 0) {
            fd.append('filas_json', JSON.stringify(filasXlsxProveedoresPreview));
        } else if (fileInput && fileInput.files[0]) {
            fd.append('archivo_xlsx', fileInput.files[0]);
        }

        $('#btn-b1-importar-xlsx-prv').prop('disabled', true).html('<i class="glyphicon glyphicon-refresh"></i> Importando proveedores...');
        $.ajax({
            url: '/proveedores/importar_xlsx',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#btn-b1-importar-xlsx-prv').prop('disabled', false).html('<i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx');
                if (res && res.ok) {
                    var msg = 'Importación completada: ' + res.importados + ' proveedores procesados.';
                    if (res.errores && res.errores.length > 0) {
                        msg += '\nFilas con avisos: ' + res.errores.join(', ');
                    }
                    alert(msg);
                    $('#modal-importar-xlsx-proveedores').modal('hide');
                }
            },
            error: function () {
                $('#btn-b1-importar-xlsx-prv').prop('disabled', false).html('<i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx');
                alert('Error durante la importación XLSX de proveedores.');
            }
        });
    }

    $(document).ready(function () {
        // Garantizar que escribirDatos siempre dispare registro:cargado aunque en producción
        // exista una versión en caché de functions.js anterior
        if (typeof window.escribirDatos === 'function' && !window.escribirDatos._hookedRegistroCargado) {
            var origEscribirDatos = window.escribirDatos;
            window.escribirDatos = function (registro, entidad) {
                window._disparadoRegistroCargadoInterno = false;
                var res = origEscribirDatos.apply(this, arguments);
                if (!window._disparadoRegistroCargadoInterno) {
                    $(document).trigger('registro:cargado', [registro, entidad]);
                }
                return res;
            };
            window.escribirDatos._hookedRegistroCargado = true;
        }

        var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
        var ruta_actual = window.location.href;
        var ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        sessionStorage.entidad = 'proveedores';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'proveedores') {
            var datos = JSON.parse(sessionStorage.formulario_obj);
            var entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, entidad);
        }

        $('#form-proveedores').attr('action', '/' + sessionStorage.accion + '_en_proveedores');

        if (sessionStorage.accion === 'actualizar') {
            var id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
            if (id !== '') {
                $('#header_pr_deno1').text("{{ old('id') }} — {{ old('PR_DENO') }}");
                cargarDatosAdicionalesProveedor(id);
            }
        }

        recalcularTipoIvaCompraProveedor();

        // Botón BTIE: Abrir Web del proveedor
        $('#btn-pr-web').on('click', function () {
            var url = $.trim($('#PR_WEB').val());
            if (!url) {
                alert('Este proveedor no tiene indicado un sitio web.');
                return;
            }
            if (!/^https?:\/\//i.test(url)) url = 'https://' + url;
            window.open(url, '_blank');
        });

        // Botón BTD: Duplicar proveedor
        $('#btn-pr-duplicar').on('click', function () {
            var idPrv = $.trim($('#id').val());
            if (!idPrv) {
                alert('Primero debe seleccionar un proveedor para duplicarlo.');
                return;
            }
            if (!confirm('¿Desea duplicar el proveedor ' + idPrv + ' con un nuevo código libre?')) return;
            $.post('/proveedores/duplicar/' + encodeURIComponent(idPrv), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
                if (res && res.ok && res.registro) {
                    escribirDatos(res.registro, 'proveedores');
                    alert('Proveedor duplicado con el nuevo código: ' + res.registro.id);
                } else {
                    alert((res && res.msg) ? res.msg : 'No se pudo duplicar el proveedor.');
                }
            });
        });

        // Botón BD2: Subir documento a dprv (PN12)
        $('#btn-pr-bd2-cargar-doc').on('click', function () {
            var idPrv = $.trim($('#id').val());
            if (!idPrv) {
                alert('Primero debe seleccionar o guardar el proveedor.');
                return;
            }
            var fd = new FormData();
            fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
            fd.append('DP_PRV', idPrv);
            fd.append('DP_DENO', $('#pr_doc_dp_deno').val());
            var fileInput = document.getElementById('pr_doc_archivo_pc');
            if (fileInput && fileInput.files && fileInput.files[0]) {
                fd.append('archivo_dprv', fileInput.files[0]);
            }
            $.ajax({
                url: '/proveedores/guardar_documento',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res && res.ok) {
                        $('#pr_doc_dp_deno').val('');
                        $('#pr_doc_archivo_pc').val('');
                        cargarDocumentacionProveedor(idPrv);
                        alert('Documento actualizado en servidor.');
                    }
                }
            });
        });

        // Reajustar DataTables y redibujar diagrama al cambiar de pestaña
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
            if ($(e.target).attr('href') === '#tab6') {
                dibujarDiagramaHistProveedor();
            }
        });

        // Evento global al cargar un proveedor desde el buscador
        $(document).on('registro:cargado', function (e, registro, entidad) {
            window._disparadoRegistroCargadoInterno = true;
            if (entidad === 'proveedores' && registro) {
                $('#form-proveedores input[type="text"], #form-proveedores input[type="hidden"]').each(function () {
                    if ($(this).val() === 'undefined' || $(this).val() === 'null') {
                        $(this).val('');
                    }
                });
                if (!registro.PR_PAIS && (registro.PA_PAIS || registro.PS_PAIS || registro.PR_CDPA_DENO)) {
                    $('#PR_PAIS').val(registro.PA_PAIS || registro.PS_PAIS || registro.PR_CDPA_DENO || '');
                }
                $('#header_pr_deno1').text((registro.id || '') + ' — ' + (registro.PR_DENO || ''));
                cargarDatosAdicionalesProveedor(registro.id);
            }
        });
    });
</script>

<!-- =========================================================================
     MODAL 1: LISTADOS DE PROVEEDORES (Botón BTL -> pr_lis1..pr_lis6)
     ========================================================================= -->
<div id="modal-listados-proveedores" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 92%; max-width: 1180px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #fed7aa;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title" style="color:#9a3412; font-size:17px; font-weight:700;">
                    <i class="glyphicon glyphicon-list-alt"></i> Listados de Proveedores (<code>gsImp</code>)
                </h3>
            </div>
            <div class="modal-body">
                <div class="row" style="margin-bottom:10px;">
                    <div class="col-sm-4">
                        <label style="font-size:12px; font-weight:600;">Seleccionar Informe (<code>a_SEL_INFO</code>):</label>
                        <select id="pr_lis_tipo" class="form-control">
                            <option value="pr_lis4">pr_lis4 — Listado Proveedores por Código</option>
                            <option value="pr_lis3">pr_lis3 — Listado Proveedores Alfabético</option>
                            <option value="pr_lis1">pr_lis1 — Listado Proveedores por Población</option>
                            <option value="pr_lis2">pr_lis2 — Listado Proveedores por Tipo</option>
                            <option value="pr_lis5">pr_lis5 — Listado Proveedores por Actividad/Subactividad</option>
                            <option value="pr_lis6">pr_lis6 — Listado Proveedores CSV Completo</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Desde Código:</label>
                        <input type="text" id="pr_lis_desde" class="form-control" maxlength="5" placeholder="00000">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Hasta Código:</label>
                        <input type="text" id="pr_lis_hasta" class="form-control" maxlength="5" placeholder="99999">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Tipo (<code>PR_TIPO</code>):</label>
                        <select id="pr_lis_tp" class="form-control">
                            <option value="">Todos</option>
                            <option value="P">P - Proveedor</option>
                            <option value="A">A - Acreedor</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Nombre Comercial:</label>
                        <input type="text" id="pr_lis_nom" class="form-control" placeholder="Contiene...">
                    </div>
                </div>

                <div class="row" style="margin-bottom:12px;">
                    <div class="col-sm-3">
                        <label style="font-size:12px; font-weight:600;">Nombre Proveedor:</label>
                        <input type="text" id="pr_lis_deno" class="form-control" placeholder="Contiene...">
                    </div>
                    <div class="col-sm-3">
                        <label style="font-size:12px; font-weight:600;">Población:</label>
                        <input type="text" id="pr_lis_pob" class="form-control" placeholder="Contiene...">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Provincia:</label>
                        <input type="text" id="pr_lis_prov" class="form-control" placeholder="Contiene...">
                    </div>
                    <div class="col-sm-4" style="padding-top:21px; text-align:right;">
                        <button type="button" id="btn-ejecutar-listado-prv" class="btn btn-primary" onclick="ejecutarConsultaListadoProveedores()">
                            <i class="glyphicon glyphicon-play"></i> Generar Listado
                        </button>
                        <button type="button" class="btn btn-default" onclick="exportarListadoProveedoresCsv()">
                            <i class="glyphicon glyphicon-download-alt"></i> CSV/Excel
                        </button>
                        <button type="button" class="btn btn-default" onclick="imprimirListadoProveedores()">
                            <i class="glyphicon glyphicon-print"></i>
                        </button>
                    </div>
                </div>

                <div class="gs-grid-card" style="margin-bottom:0;">
                    <div class="gs-grid-title" id="pr_lis_titulo_res">Resultados del Listado</div>
                    <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead id="thead_listado_proveedores" style="background:#f5f3f0;">
                                <tr><th>Código</th><th>Nombre Proveedor</th><th>Nombre Comercial</th><th>Domicilio</th><th>C. Postal</th><th>Población</th><th>Provincia</th><th>Teléfono</th><th>CIF/DNI</th><th>E-mail</th><th>F. Últ. Compra</th></tr>
                            </thead>
                            <tbody id="tbody_listado_proveedores">
                                <tr><td colspan="11" class="text-center text-muted">Pulse "Generar Listado" para consultar</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL 2: IMPORTACIÓN DE PROVEEDORES DESDE PLANTILLA XLSX (ws-import-xlsx)
     ========================================================================= -->
<div id="modal-importar-xlsx-proveedores" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 92%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#f0fdf4; border-bottom:2px solid #86efac;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title" style="color:#166534; font-size:17px; font-weight:700;">
                    <i class="glyphicon glyphicon-file"></i> Importar Proveedores según plantilla (<code>ws-import-xlsx</code>)
                </h3>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning" style="margin-bottom:12px; font-size:12.5px;">
                    <strong>AVISO IMPORTANTE:</strong> Esta herramienta permite la carga masiva y actualización de proveedores directamente desde archivos Excel (<code>.xlsx</code>) con las 18 columnas de la plantilla oficial.
                </div>

                <div class="row" style="margin-bottom:14px;">
                    <div class="col-sm-5">
                        <label style="font-size:12px; font-weight:600;">Seleccionar Archivo Excel (<code>.xlsx</code>):</label>
                        <input type="file" id="input_xlsx_proveedores" accept=".xlsx" class="form-control" style="height:auto; padding:4px;" onchange="previsualizarXlsxProveedores()">
                    </div>
                    <div class="col-sm-3" style="padding-top:20px;">
                        <button type="button" class="btn btn-default btn-block" onclick="previsualizarXlsxProveedores()">
                            <i class="glyphicon glyphicon-eye-open"></i> Previsualizar Archivo
                        </button>
                    </div>
                    <div class="col-sm-4" style="padding-top:20px; text-align:right;">
                        <a href="/proveedores/plantilla_xlsx" class="btn btn-success" title="Descargar Plantilla Oficial de Proveedores">
                            <i class="glyphicon glyphicon-download-alt"></i> B2: Descargar Plantilla (.xlsx)
                        </a>
                    </div>
                </div>

                <div class="gs-grid-card" style="margin-bottom:0;">
                    <div class="gs-grid-title">
                        Previsualización de Filas a Importar — <span id="xlsx_pr_resumen_filas">0 filas cargadas</span>
                    </div>
                    <div class="table-responsive" style="max-height:320px; overflow:auto;">
                        <table class="table table-bordered table-striped table-condensed" style="font-size:11.5px;">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>0 (Código)</th>
                                    <th>PR_DENO</th>
                                    <th>PR_NOM</th>
                                    <th>PR_DOM</th>
                                    <th>PR_POB</th>
                                    <th>PR_PROV</th>
                                    <th>PR_CDP</th>
                                    <th>PR_PAIS</th>
                                    <th>PR_TEL</th>
                                    <th>PR_CIF</th>
                                    <th>PR_EMA</th>
                                    <th>PR_WEB</th>
                                    <th>PR_TIPO</th>
                                    <th>PR_OBS</th>
                                    <th>PR_BCU</th>
                                    <th>PR_DTG</th>
                                    <th>PR_DPP</th>
                                    <th>PR_TIV</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_preview_xlsx_proveedores">
                                <tr><td colspan="18" class="text-center text-muted">Seleccione un archivo .xlsx para previsualizar sus filas antes de importar</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">BTX: Salir</button>
                <button type="button" id="btn-b1-importar-xlsx-prv" class="btn btn-primary" onclick="ejecutarImportacionXlsxProveedores()">
                    <i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx
                </button>
            </div>
        </div>
    </div>
</div>

@include('layouts.formulario_busqueda')

@endsection
