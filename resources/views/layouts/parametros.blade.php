@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.utilidades_menu')

@php
    $toScalar = function($val, $default = '') use (&$toScalar) {
        if (is_null($val)) return $default;
        if (is_array($val)) {
            if (empty($val)) return $default;
            return $toScalar(reset($val), $default);
        }
        if (is_object($val)) {
            $arr = (array)$val;
            if (empty($arr)) return $default;
            return $toScalar(reset($arr), $default);
        }
        return is_scalar($val) ? (string)$val : $default;
    };
@endphp

<style>
    /* Estilos del sistema CRM / ay_obras unificado - Tema Corporativo Ámbar/Naranja */
    .page-title {
        color: #1e293b;
        font-weight: 700;
        margin-top: 10px;
        margin-bottom: 12px;
    }
    .page-title .glyphicon {
        font-size: 16px;
        color: #94a3b8;
    }
    .header-info-pill {
        display: inline-block;
        background: #fff7ed;
        border: 1px solid #fdba74;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #9a3412;
        margin-left: 10px;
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
        padding: 8px 14px;
        margin-right: 3px;
        color: #44403c;
        background: transparent;
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.15s ease-in-out;
    }
    #tabs.gs-tabs > li > a:hover {
        background: #f5f3f0;
        border-color: #d6d3d1 #d6d3d1 transparent;
    }
    #tabs.gs-tabs > li.active > a,
    #tabs.gs-tabs > li.active > a:hover,
    #tabs.gs-tabs > li.active > a:focus {
        color: #ea580c;
        background: #ffffff;
        border-color: #ea580c #ea580c transparent;
        border-top: 3px solid #ea580c;
        font-weight: 700;
    }

    .gs-tab-content {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 16px 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    /* Barra de herramientas */
    .gs-toolbar-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        padding: 8px 14px;
        margin-bottom: 12px;
    }
    .gs-toolbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* Agrupaciones visuales tipo tarjeta */
    .gs-cuadro-group {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-radius: 6px;
        padding: 12px 14px;
        margin-bottom: 14px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }
    .gs-cuadro-title {
        font-size: 13px;
        font-weight: 700;
        color: #9a3412;
        margin-bottom: 10px;
        padding-bottom: 6px;
        border-bottom: 1px dashed #fed7aa;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Filas y campos */
    #form-parametros .gs-row {
        margin-bottom: 10px;
    }
    #form-parametros .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-parametros .gs-field .form-control {
        width: 100% !important;
        height: 32px;
        padding: 4px 8px;
        font-size: 12.5px;
        border-radius: 4px;
        border: 1px solid #d6d3d1;
    }
    #form-parametros .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-parametros .gs-field textarea.form-control {
        height: auto;
        resize: vertical;
    }
    #form-parametros .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-parametros .gs-fk-group .gs-fk-code {
        width: 80px !important;
        flex: 0 0 80px;
        text-align: center;
        font-weight: 600;
    }
    #form-parametros .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
    }
    #form-parametros .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 32px;
        min-width: 30px;
        padding: 4px 7px;
    }

    /* Tablas de Rejillas */
    .gs-table-grid {
        width: 100%;
        margin-bottom: 10px;
        font-size: 12px;
        border: 1px solid #e7e5e4;
        border-radius: 4px;
    }
    .gs-table-grid thead th {
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
        padding: 6px 8px;
        border-bottom: 2px solid #e2e8f0;
        border-right: 1px solid #f1f5f9;
        font-size: 11.5px;
    }
    .gs-table-grid tbody td {
        padding: 4px 6px;
        border-bottom: 1px solid #f1f5f9;
        border-right: 1px solid #f8fafc;
        vertical-align: middle;
    }
    .gs-table-grid tbody tr:hover {
        background: #fff7ed;
    }
    .gs-table-grid .form-control-grid {
        width: 100%;
        height: 28px;
        padding: 2px 6px;
        font-size: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 3px;
    }
    .gs-table-grid .form-control-grid:focus {
        border-color: #ea580c;
        outline: none;
    }

    .gs-badge-status {
        font-size: 11px;
        padding: 2px 6px;
        border-radius: 4px;
        font-weight: 600;
    }

    /* Estilos del Editor Enriquecido RTF */
    .gs-rtf-container {
        border: 1px solid #fed7aa;
        border-radius: 5px;
        background: #ffffff;
        margin-top: 5px;
        margin-bottom: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .gs-rtf-container:focus-within {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    .gs-rtf-toolbar {
        background: #fff7ed;
        border-bottom: 1px solid #fed7aa;
        padding: 5px 8px;
        border-top-left-radius: 4px;
        border-top-right-radius: 4px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px;
    }
    .gs-rtf-toolbar .btn-group {
        margin-right: 2px;
    }
    .gs-rtf-toolbar .btn-rtf-cmd {
        border-color: #fdba74;
        background: #ffffff;
        color: #7c2d12;
        font-size: 11px;
        padding: 2px 7px;
        height: 24px;
        line-height: 18px;
    }
    .gs-rtf-toolbar .btn-rtf-cmd:hover,
    .gs-rtf-toolbar .btn-rtf-cmd:focus,
    .gs-rtf-toolbar .btn-rtf-cmd.active {
        background: #ffedd5;
        border-color: #ea580c;
        color: #9a3412;
    }
    .gs-rtf-visual-area {
        min-height: 150px;
        height: auto;
        max-height: 380px;
        overflow-y: auto;
        background: #ffffff;
        padding: 12px 15px;
        border: none;
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 4px;
        font-family: Calibri, 'Segoe UI', Arial, sans-serif;
        font-size: 13.5px;
        line-height: 1.6;
        color: #1e293b;
        outline: none;
        box-shadow: none;
        white-space: normal;
        word-break: break-word;
    }
    .gs-rtf-visual-area:empty::before {
        content: attr(placeholder);
        color: #94a3b8;
        font-style: italic;
    }
    .gs-rtf-visual-area b, .gs-rtf-visual-area strong {
        font-weight: 700;
        color: #0f172a;
    }
    .gs-rtf-visual-area ul, .gs-rtf-visual-area ol {
        padding-left: 24px;
        margin-top: 4px;
        margin-bottom: 8px;
    }
    .gs-rtf-visual-area li {
        margin-bottom: 3px;
    }
    .gs-rtf-raw-textarea {
        border: none;
        border-top: 1px dashed #fed7aa;
        border-radius: 0 0 4px 4px;
        box-shadow: none;
        font-family: 'Consolas', 'Courier New', monospace;
        font-size: 11.5px;
        line-height: 1.45;
        background: #f8fafc;
        color: #334155;
        padding: 10px 12px;
        resize: vertical;
    }
</style>

<div class="container-fluid" id="bodyContent" style="padding: 0 25px 25px 25px;">
    <!-- Encabezado de página -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
        <h2 class="page-title" style="margin: 0;">
            Utilidades <span class="glyphicon glyphicon-menu-right"></span> <strong>Parámetros</strong>
            <span class="header-info-pill"><i class="glyphicon glyphicon-cog"></i> ay_obras® Parámetros de Aplicación</span>
        </h2>
    </div>

    <!-- Formulario de parámetros -->
    <form method="POST" action="/actualizar_en_parametros" id="form-parametros" data-entidad="parametros">
        {{ csrf_field() }}
        <input type="hidden" id="id" name="id" value="0">
        <input type="hidden" id="CDP" name="CDP" value="0">

        <!-- Barra de herramientas superior -->
        <div class="gs-toolbar-top">
            <div class="gs-toolbar-actions">
                <button type="submit" id="teclado-guardar" class="btn btn-sm btn-success" style="background:#ea580c; border-color:#c2410c; font-weight:700;">
                    <i class="glyphicon glyphicon-floppy-disk"></i> <u>G</u>uardar Parámetros
                </button>
                <button type="button" class="btn btn-sm btn-default" onclick="abrirWebEmpresa()" title="Conectar con Página Web">
                    <i class="glyphicon glyphicon-globe" style="color:#0284c7;"></i> Visitar Web
                </button>
            </div>
            <div>
                <a class="btn btn-sm btn-default" target="_blank" href="/ayuda#line9_3" title="Ayuda de la ventana">
                    <i class="glyphicon glyphicon-question-sign" style="color:#0284c7;"></i> Ayuda
                </a>
            </div>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <!-- Pestañas oficiales (10 paneles como en export_ay_obras/parametros.json) -->
        <ul class="nav nav-tabs gs-tabs" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">1. General</a></li>
            <li><a href="#tab2" data-toggle="tab">2. Contabilidad Venta</a></li>
            <li><a href="#tab3" data-toggle="tab">3. Contabilidad Compra</a></li>
            <li><a href="#tab4" data-toggle="tab">4. Textos Pie</a></li>
            <li><a href="#tab5" data-toggle="tab">5. Compras y Ventas</a></li>
            <li><a href="#tab6" data-toggle="tab">6. Plantillas</a></li>
            <li><a href="#tab7" data-toggle="tab">7. Personal</a></li>
            <li><a href="#tab8" data-toggle="tab">8. Módulos Opcionales</a></li>
            <li><a href="#tab9" data-toggle="tab">9. VeriFactu / TicketBAI</a></li>
            <li><a href="#tab10" data-toggle="tab">10. Correo Saliente</a></li>
        </ul>

        <div class="tab-content gs-tab-content">

            <!-- =============================================================================
                 PESTAÑA 1: GENERAL (PN11)
                 ============================================================================= -->
            <div id="tab1" class="tab-pane fade in active">
                <!-- Bloque 1: Datos de la Empresa -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-briefcase"></i> Datos de la Empresa
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-4 gs-field">
                            <label for="P_NME">Nombre Empresa:</label>
                            <input type="text" id="P_NME" name="P_NME" maxlength="100" class="form-control" value="{{ old('P_NME', $registro['P_NME'] ?? '') }}" required>
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_NMC">Nombre Comercial:</label>
                            <input type="text" id="P_NMC" name="P_NMC" maxlength="100" class="form-control" value="{{ old('P_NMC', $registro['P_NMC'] ?? '') }}">
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_CIF">CIF / DNI:</label>
                            <input type="text" id="P_CIF" name="P_CIF" maxlength="20" class="form-control" value="{{ old('P_CIF', $registro['P_CIF'] ?? '') }}">
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="P_DOM">Domicilio:</label>
                            <input type="text" id="P_DOM" name="P_DOM" maxlength="150" class="form-control" value="{{ old('P_DOM', $registro['P_DOM'] ?? '') }}">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_CDP">Código Postal:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="P_CDP" name="P_CDP" maxlength="10" class="form-control gs-fk-code" value="{{ old('P_CDP', $registro['P_CDP'] ?? '') }}">
                                <button type="button" aria-labelledby="P_CDP" class="in-form-btn buscar-clave-ajena btn btn-default" title="Buscar Código Postal" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_POB,PO_PRV,PO_PAIS" data-campos-cabecera="C.P., Población, Provincia, País">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_POB">Población:</label>
                            <input type="text" id="P_POB" name="P_POB" maxlength="60" class="form-control" value="{{ old('P_POB', $registro['P_POB'] ?? '') }}">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_PRV">Provincia:</label>
                            <input type="text" id="P_PRV" name="P_PRV" maxlength="60" class="form-control" value="{{ old('P_PRV', $registro['P_PRV'] ?? '') }}">
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="P_PAIS">País:</label>
                            <input type="text" id="P_PAIS" name="P_PAIS" maxlength="60" class="form-control" value="{{ old('P_PAIS', $registro['P_PAIS'] ?? 'ESPAÑA') }}">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="P_TEL">Teléfonos:</label>
                            <input type="text" id="P_TEL" name="P_TEL" maxlength="50" class="form-control" value="{{ old('P_TEL', $registro['P_TEL'] ?? '') }}">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_FAX">Fax:</label>
                            <input type="text" id="P_FAX" name="P_FAX" maxlength="50" class="form-control" value="{{ old('P_FAX', $registro['P_FAX'] ?? '') }}">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_MAIL">Dirección E-mail:</label>
                            <input type="email" id="P_MAIL" name="P_MAIL" maxlength="100" class="form-control" value="{{ old('P_MAIL', $registro['P_MAIL'] ?? '') }}">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="P_WEB">Página Web:</label>
                            <input type="text" id="P_WEB" name="P_WEB" maxlength="150" class="form-control" value="{{ old('P_WEB', $registro['P_WEB'] ?? '') }}" placeholder="https://...">
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="P_URLL">URL Logotipo Web:</label>
                            <input type="text" id="P_URLL" name="P_URLL" maxlength="250" class="form-control" value="{{ old('P_URLL', $registro['P_URLL'] ?? '') }}">
                        </div>
                        <div class="col-sm-6 gs-field">
                            <label for="P_REG">Registro Mercantil:</label>
                            <textarea id="P_REG" name="P_REG" rows="1" class="form-control" style="height:32px;">{{ old('P_REG', $registro['P_REG'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Contactos y Cargos (P_CAR) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title" style="display:flex; justify-content:space-between; align-items:center;">
                        <span><i class="glyphicon glyphicon-user"></i> Contactos y Cargos de la Empresa (P_CAR)</span>
                        <button type="button" class="btn btn-xs btn-default" onclick="agregarFilaContacto()" title="Añadir Contacto">
                            <i class="glyphicon glyphicon-plus text-success"></i> Añadir Contacto
                        </button>
                    </div>
                    <input type="hidden" id="P_CAR" name="P_CAR" value="{{ is_array(old('P_CAR', $registro['P_CAR'] ?? '')) ? json_encode(old('P_CAR', $registro['P_CAR'] ?? '')) : old('P_CAR', $registro['P_CAR'] ?? '') }}">
                    <div class="table-responsive">
                        <table class="table table-bordered gs-table-grid" id="tabla-contactos-pcar">
                            <thead>
                                <tr>
                                    <th style="width:25%;">Cargo</th>
                                    <th style="width:35%;">Nombre</th>
                                    <th style="width:18%;">Teléfono</th>
                                    <th style="width:18%;">Email</th>
                                    <th style="width:4%; text-align:center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-contactos-pcar">
                                <!-- Filas dinámicas generadas con JS -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bloque 3: Parámetros Generales de ay_obras (P37) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-wrench"></i> Parámetros Generales de ay_obras®
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="P_FHI">Inicio Ejercicio:</label>
                            <input type="text" id="P_FHI" name="P_FHI" maxlength="15" class="form-control" value="{{ old('P_FHI', $registro['P_FHI'] ?? '') }}" placeholder="01/01/2026">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_FHF">Fin Ejercicio:</label>
                            <input type="text" id="P_FHF" name="P_FHF" maxlength="15" class="form-control" value="{{ old('P_FHF', $registro['P_FHF'] ?? '') }}" placeholder="31/12/2026">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_EJA">Ejercicio Anterior:</label>
                            <input type="text" id="P_EJA" name="P_EJA" maxlength="20" class="form-control" value="{{ old('P_EJA', $registro['P_EJA'] ?? '') }}">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_EJA-">Ejercicio Anterior-1:</label>
                            <input type="text" id="P_EJA-" name="P_EJA-" maxlength="20" class="form-control" value="{{ old('P_EJA-', $registro['P_EJA-'] ?? '') }}">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_EGSM">Ejercicio gsMail:</label>
                            <input type="text" id="P_EGSM" name="P_EGSM" maxlength="40" class="form-control" value="{{ old('P_EGSM', $registro['P_EGSM'] ?? '') }}">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_FIVA">Fecha Nuevo IVA:</label>
                            <input type="text" id="P_FIVA" name="P_FIVA" maxlength="15" class="form-control" value="{{ old('P_FIVA', $registro['P_FIVA'] ?? '') }}">
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="P_ALM">Almacén por defecto:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="P_ALM" name="P_ALM" class="form-control gs-fk-code" value="{{ old('P_ALM', $registro['P_ALM'] ?? '') }}">
                                <input type="text" id="AM_DENO" name="AM_DENO" class="form-control gs-fk-deno" value="{{ old('AM_DENO', $registro['AM_DENO'] ?? '') }}" readonly placeholder="Almacén...">
                                <button type="button" aria-labelledby="P_ALM" class="in-form-btn buscar-clave-ajena btn btn-default" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Código, Nombre Almacén">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="P_ARCS">Artículo Comodín:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="P_ARCS" name="P_ARCS" class="form-control gs-fk-code" value="{{ old('P_ARCS', $registro['P_ARCS'] ?? '') }}">
                                <button type="button" aria-labelledby="P_ARCS" class="in-form-btn buscar-clave-ajena btn btn-default" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO,AR_PVP" data-campos-cabecera="Código, Descripción, PVP">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_PGE">% Gtos. Estructura:</label>
                            <input type="number" step="0.01" id="P_PGE" name="P_PGE" class="form-control" value="{{ old('P_PGE', $registro['P_PGE'] ?? '0.00') }}" style="text-align:right;">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_DMAX">Diferencia Máxima:</label>
                            <input type="number" step="0.0001" id="P_DMAX" name="P_DMAX" class="form-control" value="{{ old('P_DMAX', $registro['P_DMAX'] ?? '0.01') }}" style="text-align:right;">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_FPP">Fondos Propios:</label>
                            <input type="number" step="0.01" id="P_FPP" name="P_FPP" class="form-control" value="{{ old('P_FPP', $registro['P_FPP'] ?? '0.00') }}" style="text-align:right;">
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="P_PASS">Password Genérico:</label>
                            <input type="password" id="P_PASS" name="P_PASS" class="form-control" value="{{ old('P_PASS', $registro['P_PASS'] ?? '') }}">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="P_USRAA">Usuario Autorizado:</label>
                            <input type="text" id="P_USRAA" name="P_USRAA" class="form-control" value="{{ old('P_USRAA', $registro['P_USRAA'] ?? '') }}">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="P_LOGO">Imagen Logo Ventanas:</label>
                            <input type="text" id="P_LOGO" name="P_LOGO" class="form-control" value="{{ old('P_LOGO', $registro['P_LOGO'] ?? '') }}" placeholder="logo.png">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="P_CAPREDONDEOS">Capítulo Redondeos:</label>
                            <input type="text" id="P_CAPREDONDEOS" name="P_CAPREDONDEOS" class="form-control" value="{{ old('P_CAPREDONDEOS', $registro['P_CAPREDONDEOS'] ?? '') }}">
                        </div>
                    </div>

                    <!-- Opciones y Checkboxes Generales -->
                    <div class="row gs-row" style="margin-top: 8px; padding-top: 6px; border-top: 1px dotted #e2e8f0;">
                        <div class="col-sm-3">
                            <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                <input type="checkbox" id="P_RET" name="P_RET" value="1" {{ old('P_RET', $registro['P_RET'] ?? 0) ? 'checked' : '' }}>
                                Papel Blanco con Retención
                            </label>
                        </div>
                        <div class="col-sm-2">
                            <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                <input type="checkbox" id="P_IGIC" name="P_IGIC" value="1" {{ old('P_IGIC', $registro['P_IGIC'] ?? 0) ? 'checked' : '' }}>
                                Régimen I.G.I.C. (Canarias)
                            </label>
                        </div>
                        <div class="col-sm-2">
                            <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                <input type="checkbox" id="P_SERIE" name="P_SERIE" value="1" {{ old('P_SERIE', $registro['P_SERIE'] ?? 0) ? 'checked' : '' }}>
                                Series AYY.9999 Facturas
                            </label>
                        </div>
                        <div class="col-sm-2">
                            <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                <input type="checkbox" id="P_AUTSAL" name="P_AUTSAL" value="1" {{ old('P_AUTSAL', $registro['P_AUTSAL'] ?? 0) ? 'checked' : '' }}>
                                No Automatizar Salidas Obra
                            </label>
                        </div>
                        <div class="col-sm-3">
                            <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                <input type="checkbox" id="P_SINCO" name="P_SINCO" value="1" {{ old('P_SINCO', $registro['P_SINCO'] ?? 0) ? 'checked' : '' }}>
                                Permitir coste cero en estudio
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Bloque 4: Tipos de IVA y Proyectos Peculiares -->
                <div class="row">
                    <div class="col-sm-6">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-list-alt"></i> Tipos de IVA - En Vigor (P_IVA)
                            </div>
                            <input type="hidden" id="P_IVA" name="P_IVA" value="{{ is_array(old('P_IVA', $registro['P_IVA'] ?? '')) ? json_encode(old('P_IVA', $registro['P_IVA'] ?? '')) : old('P_IVA', $registro['P_IVA'] ?? '') }}">
                            <table class="table table-condensed gs-table-grid" id="tabla-iva-vigor">
                                <thead>
                                    <tr>
                                        <th style="width:40%;">Tipo</th>
                                        <th style="width:30%; text-align:right;">% IVA</th>
                                        <th style="width:30%; text-align:right;">% Recargo Eqv.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $nombresIva = ['Normal', 'Reducido', 'Super-Reducido', 'Exento', 'Especial', 'IGIC Normal', 'IGIC Reducido'];
                                        $datosIva = [];
                                        $rawIva = old('P_IVA', $registro['P_IVA'] ?? '');
                                        if (is_string($rawIva)) { $datosIva = json_decode($rawIva, true) ?: []; }
                                        elseif (is_array($rawIva)) { $datosIva = $rawIva; }
                                    @endphp
                                    @foreach($nombresIva as $idx => $nombre)
                                        @php
                                            $rowIva = $datosIva[$idx] ?? [];
                                            $valIva = '';
                                            $valEqv = '';
                                            if (is_array($rowIva)) {
                                                if (isset($rowIva['c0'])) {
                                                    $valIva = $toScalar($rowIva['c0']);
                                                    $valEqv = $toScalar($rowIva['c1'] ?? '');
                                                } else {
                                                    $valIva = $toScalar($rowIva[0] ?? '');
                                                    $valEqv = $toScalar($rowIva[1] ?? '');
                                                }
                                            }
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $nombre }}</strong></td>
                                            <td><input type="number" step="0.01" class="form-control-grid input-iva-pct" data-row="{{ $idx }}" style="text-align:right;" value="{{ $valIva }}"></td>
                                            <td><input type="number" step="0.01" class="form-control-grid input-iva-eqv" data-row="{{ $idx }}" style="text-align:right;" value="{{ $valEqv }}"></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-folder-open"></i> Proyectos Peculiares (P_TPOG)
                            </div>
                            <input type="hidden" id="P_TPOG" name="P_TPOG" value="{{ is_array(old('P_TPOG', $registro['P_TPOG'] ?? '')) ? json_encode(old('P_TPOG', $registro['P_TPOG'] ?? '')) : old('P_TPOG', $registro['P_TPOG'] ?? '') }}">
                            <table class="table table-condensed gs-table-grid" id="tabla-tpog">
                                <thead>
                                    <tr>
                                        <th style="width:25%;">Código Tp</th>
                                        <th style="width:75%;">Denominación Tipo Proyecto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $conceptosTpog = ['Gastos Generales', 'Gastos Comisiones', 'Amortizaciones', 'Impuestos', 'Administración'];
                                        $datosTpog = [];
                                        $rawTpog = old('P_TPOG', $registro['P_TPOG'] ?? '');
                                        if (is_string($rawTpog)) { $datosTpog = json_decode($rawTpog, true) ?: []; }
                                        elseif (is_array($rawTpog)) { $datosTpog = $rawTpog; }
                                    @endphp
                                    @foreach($conceptosTpog as $idx => $nomTpog)
                                        @php
                                            $rowTp = $datosTpog[$idx] ?? [];
                                            $codTp = '';
                                            $denTp = $nomTpog;
                                            if (is_array($rowTp)) {
                                                if (isset($rowTp['c0'])) {
                                                    $codTp = $toScalar($rowTp['c0']);
                                                    $denTp = !empty($rowTp['c1']) ? $toScalar($rowTp['c1']) : $nomTpog;
                                                } elseif (isset($rowTp[0])) {
                                                    if (is_array($rowTp[0])) {
                                                        $codTp = $toScalar($rowTp[0][0] ?? '');
                                                        if (!empty($rowTp[0][1])) {
                                                            $denTp = $toScalar($rowTp[0][1]);
                                                        }
                                                    } else {
                                                        $codTp = $toScalar($rowTp[0]);
                                                        if (!empty($rowTp[1])) {
                                                            $denTp = $toScalar($rowTp[1]);
                                                        }
                                                    }
                                                }
                                            } elseif (is_scalar($rowTp)) {
                                                $codTp = (string)$rowTp;
                                            }
                                        @endphp
                                        <tr>
                                            <td><input type="text" class="form-control-grid input-tpog-cod" data-row="{{ $idx }}" value="{{ $codTp }}" placeholder="0{{ $idx + 1 }}"></td>
                                            <td><input type="text" class="form-control-grid input-tpog-den" data-row="{{ $idx }}" value="{{ $denTp }}"></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bloque 5: Contabilidad General y Ficheros BC3 -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-link"></i> Enlaces de Contabilidad y Ficheros BC3 Enormes
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="P_APC">Aplicación Contabilidad:</label>
                            <input type="text" id="P_APC" name="P_APC" maxlength="40" class="form-control" value="{{ old('P_APC', $registro['P_APC'] ?? '') }}" placeholder="gsconta">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="P_EJC">Ejercicio Contabilidad (Actual):</label>
                            <input type="text" id="P_EJC" name="P_EJC" maxlength="40" class="form-control" value="{{ old('P_EJC', $registro['P_EJC'] ?? '') }}">
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="P_EJC-">Ejercicio Contabilidad (Anterior):</label>
                            <input type="text" id="P_EJC-" name="P_EJC-" maxlength="40" class="form-control" value="{{ old('P_EJC-', $registro['P_EJC-'] ?? '') }}">
                        </div>
                    </div>
                    <div class="row gs-row" style="margin-top:4px;">
                        <div class="col-sm-4 gs-field">
                            <label for="P_FTPTG">Servidor FTP BC3 enorme:</label>
                            <input type="text" id="P_FTPTG" name="P_FTPTG" class="form-control" value="{{ old('P_FTPTG', $registro['P_FTPTG'] ?? '') }}">
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_TGUSER">Usuario FTP BC3:</label>
                            <input type="text" id="P_TGUSER" name="P_TGUSER" class="form-control" value="{{ old('P_TGUSER', $registro['P_TGUSER'] ?? '') }}">
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_TGPWD">Password FTP BC3:</label>
                            <input type="password" id="P_TGPWD" name="P_TGPWD" class="form-control" value="{{ old('P_TGPWD', $registro['P_TGPWD'] ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 2: CONTABILIDAD VENTA (PN12)
                 ============================================================================= -->
            <div id="tab2" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-7">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-piggy-bank"></i> Cuentas Contables Venta y Cobro (P_CUV)
                            </div>
                            <input type="hidden" id="P_CUV" name="P_CUV" value="{{ is_array(old('P_CUV', $registro['P_CUV'] ?? '')) ? json_encode(old('P_CUV', $registro['P_CUV'] ?? '')) : old('P_CUV', $registro['P_CUV'] ?? '') }}">
                            @php
                                $cuentasVentaDef = [
                                    0 => 'Dto Pronto Pago', 1 => 'Retención', 2 => 'Base Normal', 3 => 'Base Reducida',
                                    4 => 'Base Sp. Reducida', 5 => 'Base Exenta', 6 => 'Ingr. Financieros', 7 => 'Transporte',
                                    8 => 'IVA Normal', 9 => 'IVA Reducido', 10 => 'IVA Sp. Reducido', 11 => 'Equiv. Normal',
                                    12 => 'Equiv. Reducido', 13 => 'Equiv. Sp. Reducido', 14 => 'IVA Especial', 15 => 'Gastos Devolución',
                                    16 => 'Ing. Suplidos', 17 => 'IVA CEE', 18 => 'Base Rectificativa', 19 => 'Líquido',
                                    20 => 'Seg. Social', 21 => 'I.R.P.F.', 22 => 'P. Extra', 23 => 'Indemnización',
                                    24 => 'Efectivo', 25 => 'IVA Repercutido ISP', 26 => 'IGIC Normal', 27 => 'IGIC Reducido'
                                ];
                                $datosCuv = [];
                                $rawCuv = old('P_CUV', $registro['P_CUV'] ?? '');
                                if (is_string($rawCuv)) { $datosCuv = json_decode($rawCuv, true) ?: []; }
                                elseif (is_array($rawCuv)) { $datosCuv = $rawCuv; }
                            @endphp
                            <div style="max-height: 480px; overflow-y: auto;">
                                <table class="table table-condensed gs-table-grid" id="tabla-cuv">
                                    <thead>
                                        <tr>
                                            <th style="width:45%;">Concepto Venta</th>
                                            <th style="width:55%;">Cuenta Contable</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cuentasVentaDef as $idx => $concepto)
                                            @php
                                                $valCta = '';
                                                if (isset($datosCuv[$idx])) {
                                                    $valCta = $toScalar($datosCuv[$idx]);
                                                } elseif (isset($registro["CUV_$idx"])) {
                                                    $valCta = $toScalar($registro["CUV_$idx"]);
                                                }
                                                $valCta = $toScalar(old("CUV_$idx", $valCta));
                                            @endphp
                                            <tr>
                                                <td><small class="text-muted">{{ str_pad($idx, 2, '0', STR_PAD_LEFT) }}.</small> <strong>{{ $concepto }}</strong></td>
                                                <td>
                                                    <input type="text" name="CUV_{{ $idx }}" id="CUV_{{ $idx }}" class="form-control-grid input-cuv-cta" data-idx="{{ $idx }}" value="{{ $valCta }}" placeholder="Ej: 70000000">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-book"></i> Asientos Tipo Venta (P_ASV)
                            </div>
                            <input type="hidden" id="P_ASV" name="P_ASV" value="{{ is_array(old('P_ASV', $registro['P_ASV'] ?? '')) ? json_encode(old('P_ASV', $registro['P_ASV'] ?? '')) : old('P_ASV', $registro['P_ASV'] ?? '') }}">
                            @php
                                $asientosVentaDef = [
                                    0 => 'Venta', 1 => 'Rectificativa Venta', 2 => 'Cobro', 3 => 'Devolución Cobro',
                                    4 => 'Traspaso Caja-Banco', 5 => 'Efectos a Cobrar', 6 => 'Descuento Efectos',
                                    7 => 'Préstamo C.P. Banco', 8 => 'Vencimiento Préstamo', 9 => 'Venta ISP',
                                    10 => 'Rectificativa Venta ISP', 11 => 'Venta CEE'
                                ];
                                $datosAsv = [];
                                $rawAsv = old('P_ASV', $registro['P_ASV'] ?? '');
                                if (is_string($rawAsv)) { $datosAsv = json_decode($rawAsv, true) ?: []; }
                                elseif (is_array($rawAsv)) { $datosAsv = $rawAsv; }
                            @endphp
                            <table class="table table-condensed gs-table-grid" id="tabla-asv">
                                <thead>
                                    <tr>
                                        <th style="width:60%;">Tipo Asiento</th>
                                        <th style="width:40%;">Código</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($asientosVentaDef as $idx => $nombreAsiento)
                                        @php
                                            $valAsv = '';
                                            if (isset($datosAsv[$idx])) {
                                                $valAsv = $toScalar($datosAsv[$idx]);
                                            } elseif (isset($registro["ASV_$idx"])) {
                                                $valAsv = $toScalar($registro["ASV_$idx"]);
                                            }
                                            $valAsv = $toScalar(old("ASV_$idx", $valAsv));
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $nombreAsiento }}</strong></td>
                                            <td>
                                                <input type="text" name="ASV_{{ $idx }}" id="ASV_{{ $idx }}" class="form-control-grid input-asv-cta" data-idx="{{ $idx }}" value="{{ $valAsv }}" placeholder="Ej: 01">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Opciones de Venta -->
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-check"></i> Modo de Contabilización (Ventas)
                            </div>
                            <div class="form-group" style="margin-bottom:8px;">
                                <label style="font-weight:600; font-size:12px;">Contabiliza Venta (grupo 7):</label>
                                @php $ctvVal = (int)old('P_CTV', $registro['P_CTV'] ?? 0); @endphp
                                <div><label class="radio-inline"><input type="radio" name="P_CTV" value="0" {{ $ctvVal === 0 ? 'checked' : '' }}> Por Grupos Productos</label></div>
                                <div><label class="radio-inline"><input type="radio" name="P_CTV" value="1" {{ $ctvVal === 1 ? 'checked' : '' }}> Según Tipos IVA</label></div>
                                <div><label class="radio-inline"><input type="radio" name="P_CTV" value="2" {{ $ctvVal === 2 ? 'checked' : '' }}> Siempre a cuenta 700..SC</label></div>
                                <div><label class="radio-inline"><input type="radio" name="P_CTV" value="3" {{ $ctvVal === 3 ? 'checked' : '' }}> Por Familias Productos</label></div>
                            </div>
                            <div style="margin-top:10px; border-top:1px dashed #e2e8f0; padding-top:6px;">
                                <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                    <input type="checkbox" id="P_EFV" name="P_EFV" value="1" {{ old('P_EFV', $registro['P_EFV'] ?? 0) ? 'checked' : '' }}>
                                    Usaré Asientos Efectos a Cobrar
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rejilla Cuentas de ventas según series de Facturas (P_CCSER) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title" style="display:flex; justify-content:space-between; align-items:center;">
                        <span><i class="glyphicon glyphicon-tags"></i> Cuentas de ventas según series de Facturas (P_CCSER)</span>
                        <button type="button" class="btn btn-xs btn-default" onclick="agregarFilaCcser()">
                            <i class="glyphicon glyphicon-plus text-success"></i> Añadir Serie
                        </button>
                    </div>
                    <input type="hidden" id="P_CCSER" name="P_CCSER" value="{{ is_array(old('P_CCSER', $registro['P_CCSER'] ?? '')) ? json_encode(old('P_CCSER', $registro['P_CCSER'] ?? '')) : old('P_CCSER', $registro['P_CCSER'] ?? '') }}">
                    <table class="table table-bordered gs-table-grid" id="tabla-ccser">
                        <thead>
                            <tr>
                                <th style="width:25%;">Cuenta Contable</th>
                                <th style="width:45%;">Denominación</th>
                                <th style="width:25%;">Serie Factura (ej. A25.)</th>
                                <th style="width:5%; text-align:center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-ccser">
                            <!-- Filas dinámicas generadas con JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 3: CONTABILIDAD COMPRA (PN13)
                 ============================================================================= -->
            <div id="tab3" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-7">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-shopping-cart"></i> Cuentas Contables Compra y Pago (P_CUC)
                            </div>
                            <input type="hidden" id="P_CUC" name="P_CUC" value="{{ is_array(old('P_CUC', $registro['P_CUC'] ?? '')) ? json_encode(old('P_CUC', $registro['P_CUC'] ?? '')) : old('P_CUC', $registro['P_CUC'] ?? '') }}">
                            @php
                                $cuentasCompraDef = [
                                    0 => 'Descuento Pronto Pago', 1 => 'Retención', 2 => 'Base Normal', 3 => 'Base Reducida',
                                    4 => 'Base Sp. Reducida', 5 => 'Base Exenta', 6 => 'Gastos Financieros', 7 => 'Transporte',
                                    8 => 'IVA Normal', 9 => 'IVA Reducido', 10 => 'IVA Sp. Reducido', 11 => 'Efectos A Pagar',
                                    12 => 'Compra CEE', 13 => 'IVA Especial', 14 => 'IVA Intracomunitario', 15 => 'IVA Soportado ISP',
                                    16 => 'Cuenta Suplidos', 17 => 'Base Rectificativa', 18 => 'IGIC Normal', 19 => 'IGIC Reducida'
                                ];
                                $datosCuc = [];
                                $rawCuc = old('P_CUC', $registro['P_CUC'] ?? '');
                                if (is_string($rawCuc)) { $datosCuc = json_decode($rawCuc, true) ?: []; }
                                elseif (is_array($rawCuc)) { $datosCuc = $rawCuc; }
                            @endphp
                            <div style="max-height: 480px; overflow-y: auto;">
                                <table class="table table-condensed gs-table-grid" id="tabla-cuc">
                                    <thead>
                                        <tr>
                                            <th style="width:45%;">Concepto Compra</th>
                                            <th style="width:55%;">Cuenta Contable</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cuentasCompraDef as $idx => $concepto)
                                            @php
                                                $valCta = '';
                                                if (isset($datosCuc[$idx])) {
                                                    $valCta = $toScalar($datosCuc[$idx]);
                                                } elseif (isset($registro["CUC_$idx"])) {
                                                    $valCta = $toScalar($registro["CUC_$idx"]);
                                                }
                                                $valCta = $toScalar(old("CUC_$idx", $valCta));
                                            @endphp
                                            <tr>
                                                <td><small class="text-muted">{{ str_pad($idx, 2, '0', STR_PAD_LEFT) }}.</small> <strong>{{ $concepto }}</strong></td>
                                                <td>
                                                    <input type="text" name="CUC_{{ $idx }}" id="CUC_{{ $idx }}" class="form-control-grid input-cuc-cta" data-idx="{{ $idx }}" value="{{ $valCta }}" placeholder="Ej: 60000000">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-book"></i> Asientos Tipo Compra (P_ASC)
                            </div>
                            <input type="hidden" id="P_ASC" name="P_ASC" value="{{ is_array(old('P_ASC', $registro['P_ASC'] ?? '')) ? json_encode(old('P_ASC', $registro['P_ASC'] ?? '')) : old('P_ASC', $registro['P_ASC'] ?? '') }}">
                            @php
                                $asientosCompraDef = [
                                    0 => 'Compra', 1 => 'Devolución Compra', 2 => 'Pago', 3 => 'Gastos',
                                    4 => 'Efectos a Pagar', 5 => 'Libre (5)', 6 => 'Compra CEE',
                                    7 => 'Compra ISP', 8 => 'Devolución Compra ISP', 9 => 'Rectificativa Compra'
                                ];
                                $datosAsc = [];
                                $rawAsc = old('P_ASC', $registro['P_ASC'] ?? '');
                                if (is_string($rawAsc)) { $datosAsc = json_decode($rawAsc, true) ?: []; }
                                elseif (is_array($rawAsc)) { $datosAsc = $rawAsc; }
                            @endphp
                            <table class="table table-condensed gs-table-grid" id="tabla-asc">
                                <thead>
                                    <tr>
                                        <th style="width:60%;">Tipo Asiento</th>
                                        <th style="width:40%;">Código</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($asientosCompraDef as $idx => $nombreAsiento)
                                        @php
                                            $valAsc = '';
                                            if (isset($datosAsc[$idx])) {
                                                $valAsc = $toScalar($datosAsc[$idx]);
                                            } elseif (isset($registro["ASC_$idx"])) {
                                                $valAsc = $toScalar($registro["ASC_$idx"]);
                                            }
                                            $valAsc = $toScalar(old("ASC_$idx", $valAsc));
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $nombreAsiento }}</strong></td>
                                            <td>
                                                <input type="text" name="ASC_{{ $idx }}" id="ASC_{{ $idx }}" class="form-control-grid input-asc-cta" data-idx="{{ $idx }}" value="{{ $valAsc }}" placeholder="Ej: 01">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Opciones de Compra -->
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-check"></i> Modo de Contabilización (Compras)
                            </div>
                            <div class="form-group" style="margin-bottom:8px;">
                                <label style="font-weight:600; font-size:12px;">Contabiliza Compra (grupo 6):</label>
                                @php $ctcVal = (int)old('P_CTC', $registro['P_CTC'] ?? 0); @endphp
                                <div><label class="radio-inline"><input type="radio" name="P_CTC" value="0" {{ $ctcVal === 0 ? 'checked' : '' }}> Por Grupos Productos</label></div>
                                <div><label class="radio-inline"><input type="radio" name="P_CTC" value="1" {{ $ctcVal === 1 ? 'checked' : '' }}> Según Tipos IVA</label></div>
                                <div><label class="radio-inline"><input type="radio" name="P_CTC" value="2" {{ $ctcVal === 2 ? 'checked' : '' }}> Siempre a cuenta 600....SC</label></div>
                                <div><label class="radio-inline"><input type="radio" name="P_CTC" value="3" {{ $ctcVal === 3 ? 'checked' : '' }}> Por Familias Productos</label></div>
                            </div>
                            <div style="margin-top:10px; border-top:1px dashed #e2e8f0; padding-top:6px;">
                                <div>
                                    <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                        <input type="checkbox" id="P_EFC" name="P_EFC" value="1" {{ old('P_EFC', $registro['P_EFC'] ?? 0) ? 'checked' : '' }}>
                                        Usaré Asientos Efectos a Pagar
                                    </label>
                                </div>
                                <div style="margin-top:4px;">
                                    <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                        <input type="checkbox" id="P_EFPM" name="P_EFPM" value="1" {{ old('P_EFPM', $registro['P_EFPM'] ?? 0) ? 'checked' : '' }}>
                                        Usaré una cuenta por mes / pago
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rejilla Cuentas Efectos a Pagar por Meses (P_CEFC) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title" style="display:flex; justify-content:space-between; align-items:center;">
                        <span><i class="glyphicon glyphicon-calendar"></i> Cuenta Efectos a Pagar por Meses (P_CEFC)</span>
                        <button type="button" class="btn btn-xs btn-default" onclick="agregarFilaCefc()">
                            <i class="glyphicon glyphicon-plus text-success"></i> Añadir Cuenta Mes
                        </button>
                    </div>
                    <input type="hidden" id="P_CEFC" name="P_CEFC" value="{{ is_array(old('P_CEFC', $registro['P_CEFC'] ?? '')) ? json_encode(old('P_CEFC', $registro['P_CEFC'] ?? '')) : old('P_CEFC', $registro['P_CEFC'] ?? '') }}">
                    <table class="table table-bordered gs-table-grid" id="tabla-cefc">
                        <thead>
                            <tr>
                                <th style="width:25%;">Cuenta</th>
                                <th style="width:35%;">Denominación</th>
                                <th style="width:20%;">Tipo Pago</th>
                                <th style="width:15%;">Mes</th>
                                <th style="width:5%; text-align:center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-cefc">
                            <!-- Filas dinámicas generadas con JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 4: TEXTOS PIE (P5)
                 ============================================================================= -->
            <div id="tab4" class="tab-pane fade">
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-align-left"></i> Textos Fijos y Bancos para Documentos
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="P_PIE">Texto Fijo ANTES del Pie Albaranes y Presupuestos:</label>
                            <textarea id="P_PIE" name="P_PIE" rows="3" class="form-control">{{ old('P_PIE', $registro['P_PIE'] ?? '') }}</textarea>
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="P_TXCCC">Texto CCC para Impresión de Facturas:</label>
                            <textarea id="P_TXCCC" name="P_TXCCC" rows="3" class="form-control">{{ old('P_TXCCC', $registro['P_TXCCC'] ?? '') }}</textarea>
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="P_PIEF">Texto Fijo Pie Facturas:</label>
                            <textarea id="P_PIEF" name="P_PIEF" rows="3" class="form-control">{{ old('P_PIEF', $registro['P_PIEF'] ?? '') }}</textarea>
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-5 gs-field">
                            <label for="P_BCO1">Banco 1 (Previsión Tesorería Albaranes):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="P_BCO1" name="P_BCO1" class="form-control gs-fk-code" value="{{ old('P_BCO1', $registro['P_BCO1'] ?? '') }}">
                                <input type="text" id="BA_DENO1" name="BA_DENO1" class="form-control gs-fk-deno" value="{{ old('BA_DENO1', $registro['BA_DENO1'] ?? '') }}" readonly placeholder="Banco 1...">
                                <button type="button" aria-labelledby="P_BCO1" class="in-form-btn buscar-clave-ajena btn btn-default" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO" data-campos-cabecera="Código, Denominación">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-5 gs-field">
                            <label for="P_BCO2">Banco 2:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="P_BCO2" name="P_BCO2" class="form-control gs-fk-code" value="{{ old('P_BCO2', $registro['P_BCO2'] ?? '') }}">
                                <input type="text" id="BA_DENO2" name="BA_DENO2" class="form-control gs-fk-deno" value="{{ old('BA_DENO2', $registro['BA_DENO2'] ?? '') }}" readonly placeholder="Banco 2...">
                                <button type="button" aria-labelledby="P_BCO2" class="in-form-btn buscar-clave-ajena btn btn-default" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO" data-campos-cabecera="Código, Denominación">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label>Tipo Certificación:</label>
                            @php $tpctVal = (int)old('P_TPCT', $registro['P_TPCT'] ?? 0); @endphp
                            <div><label class="radio-inline"><input type="radio" name="P_TPCT" value="0" {{ $tpctVal === 0 ? 'checked' : '' }}> Importes</label></div>
                            <div><label class="radio-inline"><input type="radio" name="P_TPCT" value="1" {{ $tpctVal === 1 ? 'checked' : '' }}> Unidades</label></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 5: COMPRAS Y VENTAS (P6 y P7)
                 ============================================================================= -->
            <div id="tab5" class="tab-pane fade">
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-import"></i> Compras: Anexo de Pedidos y Albaranes
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="P_ANXC">Anexo que se imprimirá en la última página de los pedidos y albaranes de compra:</label>
                            <div class="gs-rtf-container" data-field="P_ANXC">
                                <div class="gs-rtf-toolbar">
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="bold" title="Negrita (Ctrl+B)"><b>B</b></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="italic" title="Cursiva (Ctrl+I)"><i>I</i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="underline" title="Subrayado (Ctrl+U)"><u>U</u></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="justifyLeft" title="Alinear a la izquierda"><i class="glyphicon glyphicon-align-left"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="justifyCenter" title="Centrar"><i class="glyphicon glyphicon-align-center"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="justifyRight" title="Alinear a la derecha"><i class="glyphicon glyphicon-align-right"></i></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="insertUnorderedList" title="Lista con viñetas"><i class="glyphicon glyphicon-list"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="insertOrderedList" title="Lista numerada"><i class="glyphicon glyphicon-th-list"></i></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <select class="form-control input-xs gs-rtf-format-select" data-target="P_ANXC" style="display:inline-block; width:auto; height:24px; padding:2px 6px; font-size:11px; border-color:#fdba74; color:#7c2d12;">
                                            <option value="p">Párrafo normal</option>
                                            <option value="h3">Título (H3)</option>
                                            <option value="h2">Encabezado (H2)</option>
                                        </select>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXC" data-cmd="removeFormat" title="Limpiar formato"><i class="glyphicon glyphicon-erase"></i></button>
                                    </div>
                                    <div class="pull-right">
                                        <span class="badge" style="background:#ea580c; font-size:10px; margin-right:4px;">RTF</span>
                                        <button type="button" class="btn btn-xs btn-default btn-toggle-rtf" data-target="P_ANXC" title="Alternar entre editor visual y código RTF">
                                            <i class="glyphicon glyphicon-eye-open"></i> <span class="lbl-mode">Ver Código RTF</span>
                                        </button>
                                    </div>
                                </div>
                                <div id="P_ANXC_visual" class="gs-rtf-visual-area form-control" contenteditable="true" data-field="P_ANXC" placeholder="Escriba aquí las condiciones o anexo de compras...">{!! old('P_ANXC_HTML', $registro['P_ANXC_HTML'] ?? '') !!}</div>
                                <textarea id="P_ANXC" name="P_ANXC" rows="6" class="form-control gs-rtf-raw-textarea" style="display:none;">{{ old('P_ANXC', $registro['P_ANXC'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-export"></i> Ventas: Anexos y Cuenta Bancaria
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="P_ANXV">Anexo que se imprimirá en la última página de los PRESUPUESTOS de venta:</label>
                            <div class="gs-rtf-container" data-field="P_ANXV">
                                <div class="gs-rtf-toolbar">
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="bold" title="Negrita (Ctrl+B)"><b>B</b></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="italic" title="Cursiva (Ctrl+I)"><i>I</i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="underline" title="Subrayado (Ctrl+U)"><u>U</u></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="justifyLeft" title="Alinear a la izquierda"><i class="glyphicon glyphicon-align-left"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="justifyCenter" title="Centrar"><i class="glyphicon glyphicon-align-center"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="justifyRight" title="Alinear a la derecha"><i class="glyphicon glyphicon-align-right"></i></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="insertUnorderedList" title="Lista con viñetas"><i class="glyphicon glyphicon-list"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="insertOrderedList" title="Lista numerada"><i class="glyphicon glyphicon-th-list"></i></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <select class="form-control input-xs gs-rtf-format-select" data-target="P_ANXV" style="display:inline-block; width:auto; height:24px; padding:2px 6px; font-size:11px; border-color:#fdba74; color:#7c2d12;">
                                            <option value="p">Párrafo normal</option>
                                            <option value="h3">Título (H3)</option>
                                            <option value="h2">Encabezado (H2)</option>
                                        </select>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXV" data-cmd="removeFormat" title="Limpiar formato"><i class="glyphicon glyphicon-erase"></i></button>
                                    </div>
                                    <div class="pull-right">
                                        <span class="badge" style="background:#ea580c; font-size:10px; margin-right:4px;">RTF</span>
                                        <button type="button" class="btn btn-xs btn-default btn-toggle-rtf" data-target="P_ANXV" title="Alternar entre editor visual y código RTF">
                                            <i class="glyphicon glyphicon-eye-open"></i> <span class="lbl-mode">Ver Código RTF</span>
                                        </button>
                                    </div>
                                </div>
                                <div id="P_ANXV_visual" class="gs-rtf-visual-area form-control" contenteditable="true" data-field="P_ANXV" placeholder="Escriba aquí las condiciones generales que se imprimirán en los presupuestos de venta...">{!! old('P_ANXV_HTML', $registro['P_ANXV_HTML'] ?? '') !!}</div>
                                <textarea id="P_ANXV" name="P_ANXV" rows="6" class="form-control gs-rtf-raw-textarea" style="display:none;">{{ old('P_ANXV', $registro['P_ANXV'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="P_ANXP">Anexo que se imprimirá en la última página de las CERTIFICACIONES de venta:</label>
                            <div class="gs-rtf-container" data-field="P_ANXP">
                                <div class="gs-rtf-toolbar">
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="bold" title="Negrita (Ctrl+B)"><b>B</b></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="italic" title="Cursiva (Ctrl+I)"><i>I</i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="underline" title="Subrayado (Ctrl+U)"><u>U</u></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="justifyLeft" title="Alinear a la izquierda"><i class="glyphicon glyphicon-align-left"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="justifyCenter" title="Centrar"><i class="glyphicon glyphicon-align-center"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="justifyRight" title="Alinear a la derecha"><i class="glyphicon glyphicon-align-right"></i></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="insertUnorderedList" title="Lista con viñetas"><i class="glyphicon glyphicon-list"></i></button>
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="insertOrderedList" title="Lista numerada"><i class="glyphicon glyphicon-th-list"></i></button>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <select class="form-control input-xs gs-rtf-format-select" data-target="P_ANXP" style="display:inline-block; width:auto; height:24px; padding:2px 6px; font-size:11px; border-color:#fdba74; color:#7c2d12;">
                                            <option value="p">Párrafo normal</option>
                                            <option value="h3">Título (H3)</option>
                                            <option value="h2">Encabezado (H2)</option>
                                        </select>
                                    </div>
                                    <div class="btn-group btn-group-xs">
                                        <button type="button" class="btn btn-default btn-rtf-cmd" data-target="P_ANXP" data-cmd="removeFormat" title="Limpiar formato"><i class="glyphicon glyphicon-erase"></i></button>
                                    </div>
                                    <div class="pull-right">
                                        <span class="badge" style="background:#ea580c; font-size:10px; margin-right:4px;">RTF</span>
                                        <button type="button" class="btn btn-xs btn-default btn-toggle-rtf" data-target="P_ANXP" title="Alternar entre editor visual y código RTF">
                                            <i class="glyphicon glyphicon-eye-open"></i> <span class="lbl-mode">Ver Código RTF</span>
                                        </button>
                                    </div>
                                </div>
                                <div id="P_ANXP_visual" class="gs-rtf-visual-area form-control" contenteditable="true" data-field="P_ANXP" placeholder="Escriba aquí las condiciones o anexo para certificaciones de venta...">{!! old('P_ANXP_HTML', $registro['P_ANXP_HTML'] ?? '') !!}</div>
                                <textarea id="P_ANXP" name="P_ANXP" rows="6" class="form-control gs-rtf-raw-textarea" style="display:none;">{{ old('P_ANXP', $registro['P_ANXP'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="P_CCC">Cuenta Bancaria Ventas (CCC / IBAN):</label>
                            <input type="text" id="P_CCC" name="P_CCC" class="form-control" value="{{ old('P_CCC', $registro['P_CCC'] ?? '') }}">
                        </div>
                        <div class="col-sm-6 gs-field">
                            <label>Interfaz de Certificación en Proyectos:</label>
                            @php $icerVal = (int)old('P_ICER', $registro['P_ICER'] ?? 0); @endphp
                            <div>
                                <label class="radio-inline"><input type="radio" name="P_ICER" value="0" {{ $icerVal === 0 ? 'checked' : '' }}> Actual 2020</label>
                                <label class="radio-inline"><input type="radio" name="P_ICER" value="1" {{ $icerVal === 1 ? 'checked' : '' }}> Subcapítulos</label>
                                <label class="radio-inline"><input type="radio" name="P_ICER" value="2" {{ $icerVal === 2 ? 'checked' : '' }}> Ambas</label>
                            </div>
                        </div>
                    </div>
                    <div class="row gs-row" style="margin-top:6px;">
                        <div class="col-sm-12 gs-field">
                            <label>Texto que se imprimirá en todos los documentos en lugar de la dirección, teléfonos, etc. (P_PIEX):</label>
                            <input type="hidden" id="P_PIEX" name="P_PIEX" value="{{ is_array(old('P_PIEX', $registro['P_PIEX'] ?? '')) ? json_encode(old('P_PIEX', $registro['P_PIEX'] ?? '')) : old('P_PIEX', $registro['P_PIEX'] ?? '') }}">
                            @php
                                $piexArr = [];
                                $rawPiex = old('P_PIEX', $registro['P_PIEX'] ?? '');
                                if (is_string($rawPiex)) { $piexArr = json_decode($rawPiex, true) ?: []; }
                                elseif (is_array($rawPiex)) { $piexArr = $rawPiex; }
                                $l1 = is_array($piexArr[0] ?? null) ? ($piexArr[0][0] ?? '') : ($piexArr[0] ?? '');
                                $l2 = is_array($piexArr[1] ?? null) ? ($piexArr[1][0] ?? '') : ($piexArr[1] ?? '');
                            @endphp
                            <input type="text" id="PIEX_0" class="form-control input-piex" data-idx="0" value="{{ $l1 }}" placeholder="Línea 1 alternativa..." style="margin-bottom:4px;">
                            <input type="text" id="PIEX_1" class="form-control input-piex" data-idx="1" value="{{ $l2 }}" placeholder="Línea 2 alternativa...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 6: PLANTILLAS E IMPRESIÓN (P16)
                 ============================================================================= -->
            <div id="tab6" class="tab-pane fade">
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-file"></i> Documentos Portada y Colores Corporativos
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="P_DOCPOR">Documento Portada (Estudio):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="P_DOCPOR" name="P_DOCPOR" class="form-control gs-fk-code" value="{{ old('P_DOCPOR', $registro['P_DOCPOR'] ?? '') }}">
                                <input type="text" id="P_TITDOC" name="P_TITDOC" class="form-control gs-fk-deno" value="{{ old('P_TITDOC', $registro['P_TITDOC'] ?? '') }}" readonly placeholder="Título documento portada...">
                                <button type="button" aria-labelledby="P_DOCPOR" class="in-form-btn buscar-clave-ajena btn btn-default" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fcartas" data-campos-mostrar="id,FA_DENO" data-campos-cabecera="Código, Título Portada">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-6 gs-field">
                            <label for="P_DOCPOR2">Cabecera II (Estudio):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="P_DOCPOR2" name="P_DOCPOR2" class="form-control gs-fk-code" value="{{ old('P_DOCPOR2', $registro['P_DOCPOR2'] ?? '') }}">
                                <input type="text" id="P_TITDOC2" name="P_TITDOC2" class="form-control gs-fk-deno" value="{{ old('P_TITDOC2', $registro['P_TITDOC2'] ?? '') }}" readonly placeholder="Título Cabecera 2...">
                                <button type="button" aria-labelledby="P_DOCPOR2" class="in-form-btn buscar-clave-ajena btn btn-default" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fcartas" data-campos-mostrar="id,FA_DENO" data-campos-cabecera="Código, Título Cabecera">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-4 gs-field">
                            <label for="P_COLC">Color Corporativo Capítulos:</label>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <input type="color" id="picker_P_COLC" style="width:36px; height:32px; border:none; cursor:pointer;" value="#{{ str_pad(dechex((int)(old('P_COLC', $registro['P_COLC'] ?? 0))), 6, '0', STR_PAD_LEFT) }}" onchange="syncColorInput(this, '#P_COLC')">
                                <input type="text" id="P_COLC" name="P_COLC" class="form-control" value="{{ old('P_COLC', $registro['P_COLC'] ?? '0') }}" placeholder="Código de color...">
                            </div>
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_COLT">Color Texto Corporativo:</label>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <input type="color" id="picker_P_COLT" style="width:36px; height:32px; border:none; cursor:pointer;" value="#{{ str_pad(dechex((int)(old('P_COLT', $registro['P_COLT'] ?? 0))), 6, '0', STR_PAD_LEFT) }}" onchange="syncColorInput(this, '#P_COLT')">
                                <input type="text" id="P_COLT" name="P_COLT" class="form-control" value="{{ old('P_COLT', $registro['P_COLT'] ?? '0') }}" placeholder="Código de color...">
                            </div>
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_MAXLIN">Ajuste línea (Caract.):</label>
                            <input type="number" id="P_MAXLIN" name="P_MAXLIN" class="form-control" value="{{ old('P_MAXLIN', $registro['P_MAXLIN'] ?? 80) }}" style="text-align:right;">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="P_DECIPRINT">Decimales Impresión:</label>
                            <select id="P_DECIPRINT" name="P_DECIPRINT" class="form-control">
                                @php $decPrint = (int)old('P_DECIPRINT', $registro['P_DECIPRINT'] ?? 2); @endphp
                                <option value="2" {{ $decPrint === 2 ? 'selected' : '' }}>2 decimales</option>
                                <option value="3" {{ $decPrint === 3 ? 'selected' : '' }}>3 decimales</option>
                                <option value="4" {{ $decPrint === 4 ? 'selected' : '' }}>4 decimales</option>
                                <option value="5" {{ $decPrint === 5 ? 'selected' : '' }}>5 decimales</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Fuentes del Estudio -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title" style="display:flex; justify-content:space-between; align-items:center;">
                        <span><i class="glyphicon glyphicon-font"></i> Fuentes y Formatos del Estudio</span>
                        <button type="button" class="btn btn-xs btn-warning" onclick="restaurarFuentesEstudio()" title="Restaura las fuentes y tamaños por defecto de ay_obras">
                            <i class="glyphicon glyphicon-repeat"></i> Restaurar Valores por Defecto
                        </button>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-4 gs-field">
                            <label for="P_FMTCAP">Fuente Capítulos:</label>
                            <input type="text" id="P_FMTCAP" name="P_FMTCAP" class="form-control" value="{{ old('P_FMTCAP', $registro['P_FMTCAP'] ?? '11/rf/Calibri') }}">
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_FMTSUB">Fuente Subcapítulos:</label>
                            <input type="text" id="P_FMTSUB" name="P_FMTSUB" class="form-control" value="{{ old('P_FMTSUB', $registro['P_FMTSUB'] ?? '10/ita/rf/Arial/f-black/b-225:225:225') }}">
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_FMTDES">Fuente Descomposición:</label>
                            <input type="text" id="P_FMTDES" name="P_FMTDES" class="form-control" value="{{ old('P_FMTDES', $registro['P_FMTDES'] ?? '8/Courier New') }}">
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-4 gs-field">
                            <label for="P_FMTMED">Fuente Medición:</label>
                            <input type="text" id="P_FMTMED" name="P_FMTMED" class="form-control" value="{{ old('P_FMTMED', $registro['P_FMTMED'] ?? '8/Courier New') }}">
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_FMTPAR">Fuente Partida:</label>
                            <input type="text" id="P_FMTPAR" name="P_FMTPAR" class="form-control" value="{{ old('P_FMTPAR', $registro['P_FMTPAR'] ?? 'F-0:0:0/Calibri/10') }}">
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="P_FMTTPAR">Fuente Título Partida:</label>
                            <input type="text" id="P_FMTTPAR" name="P_FMTTPAR" class="form-control" value="{{ old('P_FMTTPAR', $registro['P_FMTTPAR'] ?? 'B-230:255:255') }}">
                        </div>
                    </div>
                </div>

                <!-- Plantillas de Impresión (P_PLAI) -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-print"></i> Plantillas Personalizadas de Impresión (P_PLAI)
                    </div>
                    <input type="hidden" id="P_PLAI" name="P_PLAI" value="{{ is_array(old('P_PLAI', $registro['P_PLAI'] ?? '')) ? json_encode(old('P_PLAI', $registro['P_PLAI'] ?? '')) : old('P_PLAI', $registro['P_PLAI'] ?? '') }}">
                    @php
                        $plantillasDef = ['Estudios', 'Certificaciones', 'Facturas Emitidas', 'Estudios con portada', 'Facturas Administración', 'Factura a Origen'];
                        $datosPlai = [];
                        $rawPlai = old('P_PLAI', $registro['P_PLAI'] ?? '');
                        if (is_string($rawPlai)) { $datosPlai = json_decode($rawPlai, true) ?: []; }
                        elseif (is_array($rawPlai)) { $datosPlai = $rawPlai; }
                    @endphp
                    <table class="table table-condensed gs-table-grid" id="tabla-plai">
                        <thead>
                            <tr>
                                <th style="width:35%;">Documento</th>
                                <th style="width:65%;">Nombre Fichero / Plantilla Personalizada</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($plantillasDef as $idx => $nombreDoc)
                                @php
                                    $rowPl = $datosPlai[$idx] ?? [];
                                    $valPl = $toScalar($rowPl);
                                @endphp
                                <tr>
                                    <td><strong>{{ $nombreDoc }}</strong></td>
                                    <td><input type="text" class="form-control-grid input-plai-val" data-idx="{{ $idx }}" value="{{ $valPl }}" placeholder="Por defecto"></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 7: PERSONAL (P11)
                 ============================================================================= -->
            <div id="tab7" class="tab-pane fade">
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-user"></i> Configuración de Personal y Partes
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label>Tipo Liquidación de Nóminas:</label>
                            @php $tplqVal = (int)old('P_TPLQ', $registro['P_TPLQ'] ?? 0); @endphp
                            <div><label class="radio-inline"><input type="radio" name="P_TPLQ" value="0" {{ $tplqVal === 0 ? 'checked' : '' }}> Depende de cada trabajador</label></div>
                            <div><label class="radio-inline"><input type="radio" name="P_TPLQ" value="1" {{ $tplqVal === 1 ? 'checked' : '' }}> Precio único por hora trabajada</label></div>
                            <div><label class="radio-inline"><input type="radio" name="P_TPLQ" value="2" {{ $tplqVal === 2 ? 'checked' : '' }}> Líquido Nómina + horas extras</label></div>
                        </div>
                        <div class="col-sm-6 gs-field">
                            <label>Partes Provisionales:</label>
                            <div>
                                <label class="checkbox-inline" style="font-weight:600; font-size:12px; margin-top:5px;">
                                    <input type="checkbox" id="P_UPP" name="P_UPP" value="1" {{ old('P_UPP', $registro['P_UPP'] ?? 0) ? 'checked' : '' }}>
                                    Utilización Partes Provisionales en la App móvil (imputa partes al proyecto)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row gs-row" style="margin-top:10px;">
                        <div class="col-sm-6 gs-field">
                            <label for="P_GREPI">Grupo de EPIS (Búsqueda en entregas):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="P_GREPI" name="P_GREPI" class="form-control gs-fk-code" value="{{ old('P_GREPI', $registro['P_GREPI'] ?? '') }}">
                                <input type="text" id="FM_DENO" name="FM_DENO" class="form-control gs-fk-deno" value="{{ old('FM_DENO', $registro['FM_DENO'] ?? '') }}" readonly placeholder="Nombre Grupo EPIS...">
                                <button type="button" aria-labelledby="P_GREPI" class="in-form-btn buscar-clave-ajena btn btn-default" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="Código, Familia">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 8: MÓDULOS OPCIONALES Y CLOUD (P22 / V4)
                 ============================================================================= -->
            <div id="tab8" class="tab-pane fade">
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title" style="display:flex; justify-content:space-between; align-items:center;">
                        <span><i class="glyphicon glyphicon-th-large"></i> Módulos Opcionales Contratados (P_MODOPC)</span>
                        <button type="button" class="btn btn-xs btn-default" onclick="cargarModulosEstandar()" title="Cargar los 10 módulos oficiales de ay_obras">
                            <i class="glyphicon glyphicon-list text-primary"></i> Cargar Definición de Módulos
                        </button>
                    </div>
                    <input type="hidden" id="P_MODOPC" name="P_MODOPC" value="{{ is_array(old('P_MODOPC', $registro['P_MODOPC'] ?? '')) ? json_encode(old('P_MODOPC', $registro['P_MODOPC'] ?? '')) : old('P_MODOPC', $registro['P_MODOPC'] ?? '') }}">
                    <table class="table table-bordered gs-table-grid" id="tabla-modopc">
                        <thead>
                            <tr>
                                <th style="width:40%;">Módulo</th>
                                <th style="width:20%;">Estado</th>
                                <th style="width:25%;">Usuario Activador</th>
                                <th style="width:15%;">Fecha</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-modopc">
                            <!-- Filas dinámicas generadas con JS -->
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-envelope"></i> Configuración Comparativa de Ofertas
                            </div>
                            <div class="gs-field" style="margin-bottom:6px;">
                                <label for="P_URLCO">URL Comparativa de Ofertas:</label>
                                <input type="text" id="P_URLCO" name="P_URLCO" class="form-control" value="{{ old('P_URLCO', $registro['P_URLCO'] ?? '') }}">
                            </div>
                            <div class="gs-field" style="margin-bottom:6px;">
                                <label for="P_NOMCO">Nombre E-mail:</label>
                                <input type="text" id="P_NOMCO" name="P_NOMCO" class="form-control" value="{{ old('P_NOMCO', $registro['P_NOMCO'] ?? '') }}">
                            </div>
                            <div class="gs-field" style="margin-bottom:6px;">
                                <label for="P_SVDCO">Servidor E-mail:</label>
                                <input type="text" id="P_SVDCO" name="P_SVDCO" class="form-control" value="{{ old('P_SVDCO', $registro['P_SVDCO'] ?? '') }}">
                            </div>
                            <div class="row">
                                <div class="col-sm-6 gs-field">
                                    <label for="P_USUCO">Usuario E-mail:</label>
                                    <input type="text" id="P_USUCO" name="P_USUCO" class="form-control" value="{{ old('P_USUCO', $registro['P_USUCO'] ?? '') }}">
                                </div>
                                <div class="col-sm-6 gs-field">
                                    <label for="P_PWDCO">Contraseña E-mail:</label>
                                    <input type="password" id="P_PWDCO" name="P_PWDCO" class="form-control" value="{{ old('P_PWDCO', $registro['P_PWDCO'] ?? '') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-hdd"></i> Espacio en Disco y Factura-e
                            </div>
                            <div class="gs-field" style="margin-bottom:6px;">
                                <label for="P_FEPATH">Destino Factura-e:</label>
                                <input type="text" id="P_FEPATH" name="P_FEPATH" class="form-control" value="{{ old('P_FEPATH', $registro['P_FEPATH'] ?? 'C:\\FacturasE\\') }}">
                            </div>
                            <div class="row">
                                <div class="col-sm-6 gs-field">
                                    <label for="P_TMAX">Tamaño Máximo Archivos (Mb):</label>
                                    <input type="number" id="P_TMAX" name="P_TMAX" class="form-control" value="{{ old('P_TMAX', $registro['P_TMAX'] ?? 1) }}" style="text-align:right;">
                                </div>
                                <div class="col-sm-6 gs-field">
                                    <label for="P_ESCC">Espacio Contratado (Gb):</label>
                                    <input type="number" step="0.1" id="P_ESCC" name="P_ESCC" class="form-control" value="{{ old('P_ESCC', $registro['P_ESCC'] ?? 5.0) }}" style="text-align:right;">
                                </div>
                            </div>
                            <div class="row" style="margin-top:6px;">
                                <div class="col-sm-6 gs-field">
                                    <label for="P_PEAV">% Espacio para Aviso:</label>
                                    <input type="number" id="P_PEAV" name="P_PEAV" class="form-control" value="{{ old('P_PEAV', $registro['P_PEAV'] ?? 80) }}" style="text-align:right;">
                                </div>
                                <div class="col-sm-6 gs-field">
                                    <label for="P_FUAV">Fecha Último Aviso:</label>
                                    <input type="text" id="P_FUAV" name="P_FUAV" class="form-control" value="{{ old('P_FUAV', $registro['P_FUAV'] ?? '') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 9: VERIFACTU / TICKETBAI (P29)
                 ============================================================================= -->
            <div id="tab9" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-certificate"></i> Configuración Veri*Factu (V1)
                            </div>
                            <div class="row gs-row">
                                <div class="col-sm-6 gs-field">
                                    <label for="P_VFEJV">Ejercicio gsVeriFactu:</label>
                                    <input type="text" id="P_VFEJV" name="P_VFEJV" class="form-control" value="{{ old('P_VFEJV', $registro['P_VFEJV'] ?? '') }}">
                                </div>
                                <div class="col-sm-6 gs-field">
                                    <label for="P_VFNCV">Nº Configuración:</label>
                                    <input type="text" id="P_VFNCV" name="P_VFNCV" class="form-control" value="{{ old('P_VFNCV', $registro['P_VFNCV'] ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-transfer"></i> Sistema SII / Haciendas Forales (V3 y V2)
                            </div>
                            <div class="row gs-row">
                                <div class="col-sm-6">
                                    <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                        <input type="checkbox" id="P_SII" name="P_SII" value="1" {{ old('P_SII', $registro['P_SII'] ?? 0) ? 'checked' : '' }}>
                                        Acogido al Sistema S.I.I.
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                        <input type="checkbox" id="P_OTRO" name="P_OTRO" value="1" {{ old('P_OTRO', $registro['P_OTRO'] ?? 0) ? 'checked' : '' }}>
                                        Sistema Otros
                                    </label>
                                </div>
                            </div>
                            <div class="row gs-row" style="margin-top:6px;">
                                <div class="col-sm-6 gs-field">
                                    <label for="P_FINIAE">Fecha Inicial SII:</label>
                                    <input type="text" id="P_FINIAE" name="P_FINIAE" class="form-control" value="{{ old('P_FINIAE', $registro['P_FINIAE'] ?? '') }}" placeholder="dd/mm/aaaa">
                                </div>
                                <div class="col-sm-6 gs-field">
                                    <label for="P_SHACIEND">Hacienda Destinataria:</label>
                                    @php $hacVal = old('P_SHACIEND', $registro['P_SHACIEND'] ?? 'X'); @endphp
                                    <select id="P_SHACIEND" name="P_SHACIEND" class="form-control">
                                        <option value="X" {{ $hacVal === 'X' || empty($hacVal) ? 'selected' : '' }}>Hacienda Estatal (AEAT)</option>
                                        <option value="A" {{ $hacVal === 'A' ? 'selected' : '' }}>Hacienda Foral Araba (TicketBAI)</option>
                                        <option value="B" {{ $hacVal === 'B' ? 'selected' : '' }}>Hacienda Foral Bizkaia (TicketBAI)</option>
                                        <option value="G" {{ $hacVal === 'G' ? 'selected' : '' }}>Hacienda Foral Gipuzkoa (TicketBAI)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row gs-row" style="margin-top:6px;">
                                <div class="col-sm-4">
                                    <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                        <input type="checkbox" id="P_PREAET" name="P_PREAET" value="1" {{ old('P_PREAET', $registro['P_PREAET'] ?? 0) ? 'checked' : '' }}>
                                        Entorno de Pruebas
                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                        <input type="checkbox" id="P_PBORRAD" name="P_PBORRAD" value="1" {{ old('P_PBORRAD', $registro['P_PBORRAD'] ?? 0) ? 'checked' : '' }}>
                                        Envío Borradores
                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <label class="checkbox-inline" style="font-weight:600; font-size:12px;">
                                        <input type="checkbox" id="CERT_SAVE" name="CERT_SAVE" value="1" {{ old('CERT_SAVE', $registro['CERT_SAVE'] ?? 0) ? 'checked' : '' }} disabled>
                                        Certificado Subido
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <i class="glyphicon glyphicon-lock"></i> Datos del Software Garante (Declaración Responsable)
                            </div>
                            <div class="row gs-row">
                                <div class="col-sm-6 gs-field">
                                    <label for="NIF_SOFT">NIF Desarrolladora:</label>
                                    <input type="text" id="NIF_SOFT" name="NIF_SOFT" class="form-control" value="{{ old('NIF_SOFT', $registro['NIF_SOFT'] ?? 'B97842298') }}" readonly>
                                </div>
                                <div class="col-sm-6 gs-field">
                                    <label for="EMP_SOFT">Entidad Desarrolladora:</label>
                                    <input type="text" id="EMP_SOFT" name="EMP_SOFT" class="form-control" value="{{ old('EMP_SOFT', $registro['EMP_SOFT'] ?? 'AMPLYA - Ingenieria del Software S.L.') }}" readonly>
                                </div>
                            </div>
                            <div class="row gs-row">
                                <div class="col-sm-8 gs-field">
                                    <label for="NOM_SOFT">Nombre Software Garante:</label>
                                    <input type="text" id="NOM_SOFT" name="NOM_SOFT" class="form-control" value="{{ old('NOM_SOFT', $registro['NOM_SOFT'] ?? 'ay_Obras - Software de Obras y Reformas') }}" readonly>
                                </div>
                                <div class="col-sm-4 gs-field">
                                    <label for="VER_SOFT">Versión:</label>
                                    <input type="text" id="VER_SOFT" name="VER_SOFT" class="form-control" value="{{ old('VER_SOFT', $registro['VER_SOFT'] ?? '6.10.13') }}" readonly>
                                </div>
                            </div>
                            <div class="row gs-row">
                                <div class="col-sm-12 gs-field">
                                    <label for="LIC_SOFT">Licencia TicketBAI:</label>
                                    <input type="text" id="LIC_SOFT" name="LIC_SOFT" class="form-control" value="{{ old('LIC_SOFT', $registro['LIC_SOFT'] ?? 'TBAIBItf9YUOJaxTyZ+5') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =============================================================================
                 PESTAÑA 10: CORREO SALIENTE (SMTP)
                 ============================================================================= -->
            <div id="tab10" class="tab-pane fade">
                <div class="gs-cuadro-group" style="max-width: 700px;">
                    <div class="gs-cuadro-title">
                        <i class="glyphicon glyphicon-send"></i> Servidor de Correo Saliente (SMTP)
                    </div>
                    <div class="gs-field" style="margin-bottom:8px;">
                        <label for="P_ESCS">Servidor Correo Saliente (SMTP):</label>
                        <input type="text" id="P_ESCS" name="P_ESCS" class="form-control" value="{{ old('P_ESCS', $registro['P_ESCS'] ?? '') }}" placeholder="smtp.dominio.com">
                    </div>
                    <div class="gs-field" style="margin-bottom:8px;">
                        <label for="P_ENMU">Nombre Remitente:</label>
                        <input type="text" id="P_ENMU" name="P_ENMU" class="form-control" value="{{ old('P_ENMU', $registro['P_ENMU'] ?? '') }}" placeholder="Mi Empresa S.L.">
                    </div>
                    <div class="gs-field" style="margin-bottom:8px;">
                        <label for="P_ECC">Cuenta de Correo:</label>
                        <input type="email" id="P_ECC" name="P_ECC" class="form-control" value="{{ old('P_ECC', $registro['P_ECC'] ?? '') }}" placeholder="facturacion@dominio.com">
                    </div>
                    <div class="gs-field" style="margin-bottom:8px;">
                        <label for="P_EUSU">Usuario SMTP:</label>
                        <input type="text" id="P_EUSU" name="P_EUSU" class="form-control" value="{{ old('P_EUSU', $registro['P_EUSU'] ?? '') }}">
                    </div>
                    <div class="gs-field" style="margin-bottom:8px;">
                        <label for="P_EPAS">Contraseña SMTP:</label>
                        <input type="password" id="P_EPAS" name="P_EPAS" class="form-control" value="{{ old('P_EPAS', $registro['P_EPAS'] ?? '') }}">
                    </div>
                </div>
            </div>

        </div><!-- /.tab-content -->

        <!-- Barra inferior para guardar -->
        <div class="gs-toolbar-top" style="margin-top: 14px; margin-bottom: 0;">
            <div class="gs-toolbar-actions">
                <button type="submit" class="btn btn-sm btn-success" style="background:#ea580c; border-color:#c2410c; font-weight:700;">
                    <i class="glyphicon glyphicon-floppy-disk"></i> <u>G</u>uardar Parámetros
                </button>
            </div>
            <div>
                <a class="btn btn-sm btn-default" target="_blank" href="/ayuda#line9_3">
                    <i class="glyphicon glyphicon-question-sign" style="color:#0284c7;"></i> Ayuda
                </a>
            </div>
        </div>

        <!-- Campos ocultos de soporte para recolección en functions.js -->
        <input type="hidden" data-entidad="parametros"
               data-campos="id,CDP,P_NME,P_NMC,P_CIF,P_DOM,P_CDP,P_POB,P_PRV,P_PAIS,P_TEL,P_FAX,P_MAIL,P_WEB,P_URLL,P_REG,P_FHI,P_FHF,P_EJA,P_EJA-,P_EGSM,P_ARCS,P_FIVA,P_PGE,P_DMAX,P_ALM,AM_DENO,P_PASS,P_FPP,P_USRAA,P_LOGO,P_CAPREDONDEOS,P_PAREDONDEOS,P_APC,P_EJC,P_EJC-,P_FTPTG,P_TGUSER,P_TGPWD,P_PIE,P_TXCCC,P_PIEF,P_BCO1,BA_DENO1,P_BCO2,BA_DENO2,P_ANXC,P_ANXV,P_ANXP,P_CCC,P_DOCPOR,P_TITDOC,P_DOCPOR2,P_TITDOC2,P_COLC,P_COLT,P_FMTCAP,P_FMTSUB,P_FMTDES,P_FMTMED,P_FMTPAR,P_FMTTPAR,P_MAXLIN,P_DECIPRINT,P_GREPI,FM_DENO,P_URLCO,P_NOMCO,P_SVDCO,P_USUCO,P_PWDCO,P_FEPATH,P_TMAX,P_ESCC,P_PEAV,P_FUAV,P_UNIC_EJECUCION,P_VFEJV,P_VFNCV,P_FINIAE,P_SHACIEND,NIF_SOFT,NOM_SOFT,VER_SOFT,EMP_SOFT,LIC_SOFT,P_ESCS,P_ENMU,P_ECC,P_EUSU,P_EPAS"
               data-campos-ajenas="id|P_CDP,PO_POB|P_POB,PO_PRV|P_PRV,PO_PAIS|P_PAIS"
               data-campos-boleanos="P_RET,P_IGIC,P_SERIE,P_AUTSAL,P_SINCO,P_EFV,P_EFC,P_EFPM,P_UPP,P_SII,P_OTRO,P_PREAET,P_PBORRAD,CERT_SAVE"
               data-campos-select="P_CTV,P_CTC,P_TPCT,P_ICER,P_TPLQ,P_SHACIEND"
               data-campos-grid="P_CAR,P_IVA,P_CUV,P_ASV,P_CCSER,P_CUC,P_ASC,P_CEFC,P_MODOPC,P_PLAI"
               data-campos-textarea="P_REG,P_PIE,P_TXCCC,P_PIEF,P_ANXC,P_ANXV,P_ANXP">

        <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|P_CDP,PO_POB|P_POB,PO_PRV|P_PRV,PO_PAIS|P_PAIS">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|P_ALM,AM_DENO|AM_DENO">
        <input type="hidden" data-entidad="fcartas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|P_DOCPOR,FA_DENO|P_TITDOC">
        <input type="hidden" data-entidad="familias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|P_GREPI,FM_DENO|FM_DENO">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|P_BCO1,BA_DENO|BA_DENO1">
    </form>
</div>

@include('layouts.formulario_busqueda')

<script>
    // Variables para rejillas editables
    var listaContactosPCar = [];
    var listaCcser = [];
    var listaCefc = [];
    var listaModOpc = [];

    $(document).ready(function () {
        sessionStorage.entidad = 'parametros';
        sessionStorage.accion = 'actualizar';

        // 1. Inicialización de Contactos (P_CAR)
        var carRaw = $('#P_CAR').val();
        if (carRaw) {
            try {
                var pcar = typeof carRaw === 'string' ? JSON.parse(carRaw) : carRaw;
                if (Array.isArray(pcar)) {
                    pcar.forEach(function (row) {
                        if (row && typeof row === 'object') {
                            listaContactosPCar.push({
                                cargo: Array.isArray(row) ? (row[0] || '') : (row.c0 || ''),
                                nombre: Array.isArray(row) ? (row[1] || '') : (row.c1 || ''),
                                telefono: Array.isArray(row) ? (row[2] || '') : (row.c2 || ''),
                                email: Array.isArray(row) ? (row[3] || '') : (row.c3 || '')
                            });
                        }
                    });
                }
            } catch(e) {}
        }
        renderizarContactosPCar();

        // 2. Inicialización de Cuentas por Series (P_CCSER)
        var ccserRaw = $('#P_CCSER').val();
        if (ccserRaw) {
            try {
                var pccser = typeof ccserRaw === 'string' ? JSON.parse(ccserRaw) : ccserRaw;
                if (Array.isArray(pccser)) {
                    pccser.forEach(function (row) {
                        if (row && typeof row === 'object') {
                            listaCcser.push({
                                cuenta: Array.isArray(row) ? (row[0] || '') : (row.c0 || ''),
                                deno: Array.isArray(row) ? (row[1] || '') : (row.c1 || ''),
                                serie: Array.isArray(row) ? (row[2] || '') : (row.c2 || '')
                            });
                        }
                    });
                }
            } catch(e) {}
        }
        renderizarCcser();

        // 3. Inicialización de Cuentas Meses (P_CEFC)
        var cefcRaw = $('#P_CEFC').val();
        if (cefcRaw) {
            try {
                var pcefc = typeof cefcRaw === 'string' ? JSON.parse(cefcRaw) : cefcRaw;
                if (Array.isArray(pcefc)) {
                    pcefc.forEach(function (row) {
                        if (row && typeof row === 'object') {
                            listaCefc.push({
                                cuenta: Array.isArray(row) ? (row[0] || '') : (row.c0 || ''),
                                deno: Array.isArray(row) ? (row[1] || '') : (row.c1 || ''),
                                tipo_pago: Array.isArray(row) ? (row[2] || 'C') : (row.c2 || 'C'),
                                mes: Array.isArray(row) ? (row[3] || '01') : (row.c3 || '01')
                            });
                        }
                    });
                }
            } catch(e) {}
        }
        renderizarCefc();

        // 4. Inicialización de Módulos Opcionales (P_MODOPC)
        var modRaw = $('#P_MODOPC').val();
        if (modRaw) {
            try {
                var pmod = typeof modRaw === 'string' ? JSON.parse(modRaw) : modRaw;
                if (Array.isArray(pmod)) {
                    pmod.forEach(function (row) {
                        if (row && typeof row === 'object') {
                            listaModOpc.push({
                                modulo: Array.isArray(row) ? (row[0] || '') : (row.c0 || ''),
                                estado: Array.isArray(row) ? (row[1] || 'Pendiente') : (row.c1 || 'Pendiente'),
                                usuario: Array.isArray(row) ? (row[2] || '') : (row.c2 || ''),
                                fecha: Array.isArray(row) ? (row[3] || '') : (row.c3 || '')
                            });
                        }
                    });
                }
            } catch(e) {}
        }
        renderizarModOpc();

        // Serializar rejillas antes de enviar
        $('#form-parametros').on('submit', function () {
            // P_CAR
            var carPayload = [];
            $('#tbody-contactos-pcar tr').each(function () {
                var cargo = $(this).find('.input-pcar-cargo').val() || '';
                var nom = $(this).find('.input-pcar-nombre').val() || '';
                var tel = $(this).find('.input-pcar-tel').val() || '';
                var mail = $(this).find('.input-pcar-mail').val() || '';
                if (cargo || nom || tel || mail) {
                    carPayload.push({ c0: cargo, c1: nom, c2: tel, c3: mail });
                }
            });
            $('#P_CAR').val(JSON.stringify(carPayload));

            // P_IVA
            var ivaPayload = [];
            $('#tabla-iva-vigor tbody tr').each(function () {
                var pct = $(this).find('.input-iva-pct').val() || '0';
                var eqv = $(this).find('.input-iva-eqv').val() || '0';
                ivaPayload.push({ c0: pct, c1: eqv });
            });
            $('#P_IVA').val(JSON.stringify(ivaPayload));

            // P_TPOG
            var tpogPayload = [];
            $('#tabla-tpog tbody tr').each(function () {
                var cod = $(this).find('.input-tpog-cod').val() || '';
                var den = $(this).find('.input-tpog-den').val() || '';
                if (cod || den) {
                    tpogPayload.push({ c0: cod, c1: den });
                }
            });
            $('#P_TPOG').val(JSON.stringify(tpogPayload));

            // P_CCSER
            var ccserPayload = [];
            $('#tbody-ccser tr').each(function () {
                var cta = $(this).find('.input-ccser-cta').val() || '';
                var den = $(this).find('.input-ccser-den').val() || '';
                var ser = $(this).find('.input-ccser-ser').val() || '';
                if (cta || ser) {
                    ccserPayload.push({ c0: cta, c1: den, c2: ser });
                }
            });
            $('#P_CCSER').val(JSON.stringify(ccserPayload));

            // P_CEFC
            var cefcPayload = [];
            $('#tbody-cefc tr').each(function () {
                var cta = $(this).find('.input-cefc-cta').val() || '';
                var den = $(this).find('.input-cefc-den').val() || '';
                var tp = $(this).find('.input-cefc-tp').val() || '';
                var mes = $(this).find('.input-cefc-mes').val() || '';
                if (cta) {
                    cefcPayload.push({ c0: cta, c1: den, c2: tp, c3: mes });
                }
            });
            $('#P_CEFC').val(JSON.stringify(cefcPayload));

            // P_PIEX
            var piexPayload = [
                { c0: $('#PIEX_0').val() || '' },
                { c0: $('#PIEX_1').val() || '' }
            ];
            $('#P_PIEX').val(JSON.stringify(piexPayload));

            // P_PLAI
            var plaiPayload = [];
            $('.input-plai-val').each(function () {
                var v = $(this).val();
                if (v) plaiPayload.push({ c0: v });
            });
            $('#P_PLAI').val(JSON.stringify(plaiPayload));

            // P_MODOPC
            var modPayload = [];
            $('#tbody-modopc tr').each(function () {
                var mod = $(this).find('.input-modopc-mod').val() || '';
                var est = $(this).find('.select-modopc-est').val() || 'Pendiente';
                var usr = $(this).find('.input-modopc-usr').val() || '';
                var fec = $(this).find('.input-modopc-fec').val() || '';
                if (mod) {
                    modPayload.push({ c0: mod, c1: est, c2: usr, c3: fec });
                }
            });
            $('#P_MODOPC').val(JSON.stringify(modPayload));

            return true;
        });
    });

    // --- REJILLA P_CAR: Contactos ---
    function renderizarContactosPCar() {
        var $tb = $('#tbody-contactos-pcar').empty();
        if (listaContactosPCar.length === 0) {
            $tb.append('<tr><td colspan="5" class="text-center text-muted" style="padding:10px;">Sin contactos definidos. Pulse "Añadir Contacto".</td></tr>');
            return;
        }
        listaContactosPCar.forEach(function (c, idx) {
            var tr = '<tr>' +
                '<td><input type="text" class="form-control-grid input-pcar-cargo" value="' + (c.cargo || '') + '" placeholder="Ej: Gerente"></td>' +
                '<td><input type="text" class="form-control-grid input-pcar-nombre" value="' + (c.nombre || '') + '" placeholder="Nombre y Apellidos"></td>' +
                '<td><input type="text" class="form-control-grid input-pcar-tel" value="' + (c.telefono || '') + '" placeholder="Teléfono"></td>' +
                '<td><input type="email" class="form-control-grid input-pcar-mail" value="' + (c.email || '') + '" placeholder="Email"></td>' +
                '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-danger" onclick="eliminarFilaContacto(' + idx + ')"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                '</tr>';
            $tb.append(tr);
        });
    }

    function agregarFilaContacto() {
        listaContactosPCar.push({ cargo: '', nombre: '', telefono: '', email: '' });
        renderizarContactosPCar();
    }

    function eliminarFilaContacto(idx) {
        listaContactosPCar.splice(idx, 1);
        renderizarContactosPCar();
    }

    // --- REJILLA P_CCSER: Cuentas por Series ---
    function renderizarCcser() {
        var $tb = $('#tbody-ccser').empty();
        if (listaCcser.length === 0) {
            $tb.append('<tr><td colspan="4" class="text-center text-muted" style="padding:10px;">Sin series específicas configuradas. Pulse "Añadir Serie".</td></tr>');
            return;
        }
        listaCcser.forEach(function (c, idx) {
            var tr = '<tr>' +
                '<td><input type="text" class="form-control-grid input-ccser-cta" value="' + (c.cuenta || '') + '" placeholder="Ej: 70000001"></td>' +
                '<td><input type="text" class="form-control-grid input-ccser-den" value="' + (c.deno || '') + '" placeholder="Denominación"></td>' +
                '<td><input type="text" class="form-control-grid input-ccser-ser" value="' + (c.serie || '') + '" placeholder="Ej: A25."></td>' +
                '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-danger" onclick="eliminarFilaCcser(' + idx + ')"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                '</tr>';
            $tb.append(tr);
        });
    }

    function agregarFilaCcser() {
        listaCcser.push({ cuenta: '', deno: '', serie: '' });
        renderizarCcser();
    }

    function eliminarFilaCcser(idx) {
        listaCcser.splice(idx, 1);
        renderizarCcser();
    }

    // --- REJILLA P_CEFC: Cuentas Efectos a Pagar por Meses ---
    function renderizarCefc() {
        var $tb = $('#tbody-cefc').empty();
        if (listaCefc.length === 0) {
            $tb.append('<tr><td colspan="5" class="text-center text-muted" style="padding:10px;">Sin cuentas por mes configuradas.</td></tr>');
            return;
        }
        var opcionesPago = '<option value="C">C - Efectivo</option><option value="J">J - Tarjeta</option><option value="T">T - Talón</option><option value="E">E - Efecto</option><option value="L">L - Letra Cambio</option><option value="P">P - Pagaré</option><option value="R">R - Recibo</option><option value="X">X - Transferencia</option><option value="M">M - Confirming</option><option value="O">O - Otros</option>';
        var opcionesMeses = '<option value="01">01 - Enero</option><option value="02">02 - Febrero</option><option value="03">03 - Marzo</option><option value="04">04 - Abril</option><option value="05">05 - Mayo</option><option value="06">06 - Junio</option><option value="07">07 - Julio</option><option value="08">08 - Agosto</option><option value="09">09 - Septiembre</option><option value="10">10 - Octubre</option><option value="11">11 - Noviembre</option><option value="12">12 - Diciembre</option>';

        listaCefc.forEach(function (c, idx) {
            var tr = '<tr>' +
                '<td><input type="text" class="form-control-grid input-cefc-cta" value="' + (c.cuenta || '') + '"></td>' +
                '<td><input type="text" class="form-control-grid input-cefc-den" value="' + (c.deno || '') + '"></td>' +
                '<td><select class="form-control-grid input-cefc-tp" data-val="' + (c.tipo_pago || 'C') + '">' + opcionesPago + '</select></td>' +
                '<td><select class="form-control-grid input-cefc-mes" data-val="' + (c.mes || '01') + '">' + opcionesMeses + '</select></td>' +
                '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-danger" onclick="eliminarFilaCefc(' + idx + ')"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                '</tr>';
            var $row = $(tr);
            $row.find('.input-cefc-tp').val(c.tipo_pago || 'C');
            $row.find('.input-cefc-mes').val(c.mes || '01');
            $tb.append($row);
        });
    }

    function agregarFilaCefc() {
        listaCefc.push({ cuenta: '', deno: '', tipo_pago: 'P', mes: '01' });
        renderizarCefc();
    }

    function eliminarFilaCefc(idx) {
        listaCefc.splice(idx, 1);
        renderizarCefc();
    }

    // --- REJILLA P_MODOPC: Módulos Opcionales ---
    function renderizarModOpc() {
        var $tb = $('#tbody-modopc').empty();
        if (listaModOpc.length === 0) {
            $tb.append('<tr><td colspan="4" class="text-center text-muted" style="padding:10px;">Sin módulos listados. Pulse "Cargar Definición de Módulos".</td></tr>');
            return;
        }
        listaModOpc.forEach(function (m, idx) {
            var tr = '<tr>' +
                '<td><input type="text" class="form-control-grid input-modopc-mod" value="' + (m.modulo || '') + '"></td>' +
                '<td>' +
                    '<select class="form-control-grid select-modopc-est">' +
                        '<option value="Pendiente"' + (m.estado === 'Pendiente' ? ' selected' : '') + '>Pendiente</option>' +
                        '<option value="Instalado"' + (m.estado === 'Instalado' ? ' selected' : '') + '>Instalado</option>' +
                    '</select>' +
                '</td>' +
                '<td><input type="text" class="form-control-grid input-modopc-usr" value="' + (m.usuario || '') + '" placeholder="Usuario"></td>' +
                '<td><input type="text" class="form-control-grid input-modopc-fec" value="' + (m.fecha || '') + '" placeholder="dd/mm/aaaa"></td>' +
                '</tr>';
            $tb.append(tr);
        });
    }

    function cargarModulosEstandar() {
        var modulosOficiales = [
            'Comparativa de Ofertas',
            'IVA por líneas',
            'Costes Detallados',
            'Agrupación de costes por familia',
            'Conexión Power BI',
            'Crédito de Industriales',
            'Básico de Promotoras',
            'Módulo de Factura-e',
            'TicketBAI',
            'VeriFactu'
        ];
        modulosOficiales.forEach(function (nom) {
            var existe = listaModOpc.some(function (x) { return x.modulo === nom; });
            if (!existe) {
                listaModOpc.push({ modulo: nom, estado: 'Pendiente', usuario: '', fecha: '' });
            }
        });
        renderizarModOpc();
    }

    // --- Funciones de Utilidad ---
    function abrirWebEmpresa() {
        var url = $('#P_WEB').val() || '';
        if (url) {
            if (!url.startsWith('http://') && !url.startsWith('https://')) {
                url = 'http://' + url;
            }
            window.open(url, '_blank');
        } else {
            alert('No se ha especificado la dirección web en el parámetro P_WEB.');
        }
    }

    function syncColorInput(picker, targetId) {
        var hex = $(picker).val();
        var num = parseInt(hex.replace('#', ''), 16);
        $(targetId).val(num);
    }

    function restaurarFuentesEstudio() {
        if (!confirm('¿Desea restaurar los valores por defecto de fuentes del Estudio?')) return;
        $('#P_FMTCAP').val('11/rf/Calibri');
        $('#P_FMTSUB').val('10/ita/rf/Arial/f-black/b-225:225:225');
        $('#P_FMTDES').val('8/Courier New');
        $('#P_FMTMED').val('8/Courier New');
        $('#P_FMTPAR').val('F-0:0:0/Calibri/10');
        $('#P_FMTTPAR').val('B-230:255:255');
    }

    // =========================================================================
    // MOTOR DE EDICIÓN Y CONVERSIÓN RTF (P_ANXC, P_ANXV, P_ANXP)
    // =========================================================================

    function rtfToHtmlJs(rtf) {
        if (!rtf || typeof rtf !== 'string') return '';
        var trimmed = rtf.trim();
        if (!trimmed.startsWith('{\\rtf') && !trimmed.startsWith('{\rtf')) {
            return trimmed.replace(/\r\n|\r|\n/g, '<br>');
        }

        var len = trimmed.length;
        var html = '';
        var stack = [];
        var groupLevel = 0;
        var skipGroupLevel = 0;
        var inBold = false;
        var inItalic = false;
        var inUnderline = false;
        var i = 0;

        while (i < len) {
            var c = trimmed.charAt(i);

            if (c === '{') {
                groupLevel++;
                if (skipGroupLevel === 0) {
                    var sub = trimmed.substr(i + 1, 25);
                    if (/^(\\\*|\\fonttbl|\\colortbl|\\stylesheet|\\info|\\pict|\\themedata)/.test(sub)) {
                        skipGroupLevel = groupLevel;
                    }
                }
                stack.push({ b: inBold, i: inItalic, u: inUnderline });
                i++;
                continue;
            }

            if (c === '}') {
                if (groupLevel === skipGroupLevel) {
                    skipGroupLevel = 0;
                }
                groupLevel--;
                if (stack.length > 0) {
                    var prev = stack.pop();
                    if (inBold && !prev.b) { html += '</b>'; inBold = false; }
                    if (inItalic && !prev.i) { html += '</i>'; inItalic = false; }
                    if (inUnderline && !prev.u) { html += '</u>'; inUnderline = false; }
                }
                i++;
                continue;
            }

            if (skipGroupLevel > 0) {
                i++;
                continue;
            }

            if (c === '\\') {
                i++;
                if (i >= len) break;
                var next = trimmed.charAt(i);

                if (next === '\\' || next === '{' || next === '}') {
                    html += (next === '<' ? '&lt;' : (next === '>' ? '&gt;' : (next === '&' ? '&amp;' : next)));
                    i++;
                    continue;
                }

                if (next === "'") {
                    var hex = trimmed.substr(i + 1, 2);
                    var byteVal = parseInt(hex, 16);
                    if (!isNaN(byteVal)) {
                        var ch = String.fromCharCode(byteVal);
                        if (byteVal >= 128 && byteVal <= 255) {
                            try {
                                var bytes = new Uint8Array([byteVal]);
                                ch = new TextDecoder('windows-1252').decode(bytes);
                            } catch(e) {
                                ch = String.fromCharCode(byteVal);
                            }
                        }
                        html += (ch === '<' ? '&lt;' : (ch === '>' ? '&gt;' : (ch === '&' ? '&amp;' : ch)));
                    }
                    i += 3;
                    continue;
                }

                if (/[a-zA-Z]/.test(next)) {
                    var word = '';
                    while (i < len && /[a-zA-Z]/.test(trimmed.charAt(i))) {
                        word += trimmed.charAt(i);
                        i++;
                    }
                    var param = '';
                    if (i < len && (trimmed.charAt(i) === '-' || /[0-9]/.test(trimmed.charAt(i)))) {
                        if (trimmed.charAt(i) === '-') { param += '-'; i++; }
                        while (i < len && /[0-9]/.test(trimmed.charAt(i))) {
                            param += trimmed.charAt(i);
                            i++;
                        }
                    }
                    if (i < len && trimmed.charAt(i) === ' ') {
                        i++;
                    }

                    switch (word) {
                        case 'par':
                        case 'line':
                            html += '<br>\n';
                            break;
                        case 'tab':
                            html += '&emsp;';
                            break;
                        case 'b':
                            if (param === '0') {
                                if (inBold) { html += '</b>'; inBold = false; }
                            } else {
                                if (!inBold) { html += '<b>'; inBold = true; }
                            }
                            break;
                        case 'i':
                            if (param === '0') {
                                if (inItalic) { html += '</i>'; inItalic = false; }
                            } else {
                                if (!inItalic) { html += '<i>'; inItalic = true; }
                            }
                            break;
                        case 'ul':
                            if (!inUnderline) { html += '<u>'; inUnderline = true; }
                            break;
                        case 'ulnone':
                            if (inUnderline) { html += '</u>'; inUnderline = false; }
                            break;
                        case 'bullet':
                            html += '&bull; ';
                            break;
                        case 'u':
                            if (param !== '') {
                                var code = parseInt(param, 10);
                                if (code < 0) code += 65536;
                                html += String.fromCharCode(code);
                                if (i < len && trimmed.charAt(i) === '?') i++;
                            }
                            break;
                    }
                    continue;
                }

                if (next === '~') { html += '&nbsp;'; i++; continue; }
                if (next === '_') { html += '&#8209;'; i++; continue; }
                i++;
                continue;
            }

            if (c === '\r' || c === '\n') {
                i++;
                continue;
            }

            if (c === '<') html += '&lt;';
            else if (c === '>') html += '&gt;';
            else if (c === '&') html += '&amp;';
            else html += c;
            i++;
        }

        if (inBold) html += '</b>';
        if (inItalic) html += '</i>';
        if (inUnderline) html += '</u>';

        return html.trim();
    }

    function htmlToRtfJs(html) {
        if (!html || typeof html !== 'string') return '';
        var trimmed = html.trim();
        if (trimmed.startsWith('{\\rtf') || trimmed.startsWith('{\rtf')) {
            return trimmed;
        }

        var clean = trimmed.replace(/\r\n|\r|\n/g, ' ');
        clean = clean.replace(/<br\s*\/?>/gi, '\n');
        clean = clean.replace(/<\/p>/gi, '\n');
        clean = clean.replace(/<p[^>]*>/gi, '');
        clean = clean.replace(/<\/div>/gi, '\n');
        clean = clean.replace(/<div[^>]*>/gi, '');
        clean = clean.replace(/<\/li>/gi, '\n');
        clean = clean.replace(/<li[^>]*>/gi, '- ');
        clean = clean.replace(/<\/?ul[^>]*>/gi, '');
        clean = clean.replace(/<\/?ol[^>]*>/gi, '');

        var tokens = clean.split(/(<[^>]+>)/);
        var rtfBody = '';

        for (var t = 0; t < tokens.length; t++) {
            var token = tokens[t];
            if (!token) continue;

            if (token.charAt(0) === '<') {
                var tag = token.toLowerCase().trim();
                if (tag === '<b>' || tag === '<strong>') {
                    rtfBody += '\\b ';
                } else if (tag === '</b>' || tag === '</strong>') {
                    rtfBody += '\\b0 ';
                } else if (tag === '<i>' || tag === '<em>') {
                    rtfBody += '\\i ';
                } else if (tag === '</i>' || tag === '<em>') {
                    rtfBody += '\\i0 ';
                } else if (tag === '<u>' || tag === '<ins>') {
                    rtfBody += '\\ul ';
                } else if (tag === '</u>' || tag === '</ins>') {
                    rtfBody += '\\ulnone ';
                } else if (/^<h[1-3][^>]*>/i.test(tag)) {
                    rtfBody += '\\b\\fs26 ';
                } else if (/^<\/h[1-3]>/i.test(tag)) {
                    rtfBody += '\\b0\\fs20\\par\r\n';
                }
            } else {
                var txt = token.replace(/&nbsp;/g, ' ')
                               .replace(/&amp;/g, '&')
                               .replace(/&lt;/g, '<')
                               .replace(/&gt;/g, '>')
                               .replace(/&quot;/g, '"')
                               .replace(/&#39;/g, "'")
                               .replace(/&emsp;/g, '\t');

                var lines = txt.split('\n');
                for (var k = 0; k < lines.length; k++) {
                    var line = lines[k];
                    var escaped = '';
                    for (var j = 0; j < line.length; j++) {
                        var ch = line.charAt(j);
                        if (ch === '\\') {
                            escaped += '\\\\';
                        } else if (ch === '{') {
                            escaped += '\\{';
                        } else if (ch === '}') {
                            escaped += '\\}';
                        } else {
                            var code = line.charCodeAt(j);
                            if (code < 128) {
                                escaped += ch;
                            } else if (code <= 255) {
                                escaped += "\\'" + code.toString(16);
                            } else {
                                escaped += "\\u" + code + "?";
                            }
                        }
                    }
                    rtfBody += escaped;
                    if (k < lines.length - 1) {
                        rtfBody += '\\par\r\n';
                    }
                }
            }
        }

        var rtf = "{\\rtf1\\ansi\\ansicpg1252\\deff0\\deflang1034\r\n";
        rtf += "{\\fonttbl{\\f0\\fswiss Calibri;}{\\f1\\fswiss\\fcharset0 Calibri;}}\r\n";
        rtf += "{\\colortbl ;\\red0\\green0\\blue0;\\red255\\green255\\blue255;}\r\n";
        rtf += "\\viewkind4\\uc1\\pard\\lang1034\\f1\\fs20 " + rtfBody + "\\par\r\n}\r\n";

        return rtf;
    }

    function syncVisualToRtf(campo) {
        var $visual = $('#' + campo + '_visual');
        var $raw = $('#' + campo);
        if ($visual.length && $raw.length) {
            var html = $visual.html() || '';
            var rtf = htmlToRtfJs(html);
            $raw.val(rtf);
        }
    }

    function syncRtfToVisual(campo) {
        var $visual = $('#' + campo + '_visual');
        var $raw = $('#' + campo);
        if ($visual.length && $raw.length) {
            var rtf = $raw.val() || '';
            var html = rtfToHtmlJs(rtf);
            $visual.html(html);
        }
    }

    // Inicialización y eventos de controles RTF
    $(document).ready(function () {
        var rtfCampos = ['P_ANXC', 'P_ANXV', 'P_ANXP'];

        // Sincronizar en carga inicial si el visual estuviera vacío pero el textarea tenga RTF
        rtfCampos.forEach(function (campo) {
            var $vis = $('#' + campo + '_visual');
            var $raw = $('#' + campo);
            if ($raw.val() && !$vis.text().trim()) {
                syncRtfToVisual(campo);
            }
        });

        // Botones de formato de la barra de herramientas
        $(document).on('click', '.btn-rtf-cmd', function (e) {
            e.preventDefault();
            var cmd = $(this).data('cmd');
            var target = $(this).data('target');
            $('#' + target + '_visual').focus();
            document.execCommand(cmd, false, null);
            syncVisualToRtf(target);
        });

        // Selector de encabezado/párrafo
        $(document).on('change', '.gs-rtf-format-select', function () {
            var tag = $(this).val();
            var target = $(this).data('target');
            $('#' + target + '_visual').focus();
            document.execCommand('formatBlock', false, tag);
            syncVisualToRtf(target);
        });

        // Alternar entre editor visual y código fuente RTF
        $(document).on('click', '.btn-toggle-rtf', function (e) {
            e.preventDefault();
            var target = $(this).data('target');
            var $vis = $('#' + target + '_visual');
            var $raw = $('#' + target);
            var $lbl = $(this).find('.lbl-mode');
            var $icon = $(this).find('i');

            if ($vis.is(':visible')) {
                // Pasar a modo código RTF
                syncVisualToRtf(target);
                $vis.hide();
                $raw.show().focus();
                $lbl.text('Ver Editor Visual');
                $icon.removeClass('glyphicon-eye-open').addClass('glyphicon-edit');
                $(this).addClass('btn-warning').removeClass('btn-default');
            } else {
                // Volver a modo visual
                syncRtfToVisual(target);
                $raw.hide();
                $vis.show().focus();
                $lbl.text('Ver Código RTF');
                $icon.removeClass('glyphicon-edit').addClass('glyphicon-eye-open');
                $(this).removeClass('btn-warning').addClass('btn-default');
            }
        });

        // Sincronización en tiempo real desde el editor visual
        $('.gs-rtf-visual-area').on('input blur paste keyup', function () {
            var campo = $(this).data('field');
            syncVisualToRtf(campo);
        });

        // Sincronización desde el textarea plano si se edita en modo código
        $('.gs-rtf-raw-textarea').on('input blur', function () {
            var campo = $(this).attr('id');
            syncRtfToVisual(campo);
        });

        // Sincronizar todos antes del envío del formulario
        $('form').on('submit', function () {
            rtfCampos.forEach(function (campo) {
                if ($('#' + campo + '_visual').is(':visible')) {
                    syncVisualToRtf(campo);
                }
            });
        });

        // Escuchar carga dinámica de registro (functions.js)
        $(document).on('registro:cargado', function (e, entidad, reg) {
            if (entidad === 'parametros') {
                rtfCampos.forEach(function (campo) {
                    if (reg && reg[campo]) {
                        $('#' + campo).val(reg[campo]);
                        syncRtfToVisual(campo);
                    }
                });
            }
        });
    });
</script>
@endsection
