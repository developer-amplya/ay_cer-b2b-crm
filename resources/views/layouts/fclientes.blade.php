@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.crm_menu')

<style>
    /* Adaptación visual fiel a fclientes.json (ay_obras_dev_11 / gsPgs) */
    .gs-window-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 4px 0 10px 0;
        margin-bottom: 8px;
        border-bottom: 1px solid #e7e5e4;
    }
    .gs-window-header .page-title {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #1c1917;
    }
    .gs-header-deno-badge {
        background: #fef2f2;
        border: 1px solid #fca5a5;
        color: #dc2626;
        font-weight: 700;
        font-size: 13px;
        padding: 4px 12px;
        border-radius: 6px;
        min-width: 220px;
        text-align: right;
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
    #tabs.gs-tabs > .nav-item {
        margin-bottom: -2px;
    }
    #tabs.gs-tabs .nav-link {
        border: 1px solid transparent;
        border-radius: 6px 6px 0 0;
        padding: 8px 14px;
        margin-right: 3px;
        color: #44403c;
        background: transparent;
        transition: all 0.15s ease-in-out;
    }
    #tabs.gs-tabs .nav-link:hover {
        background: #f5f3f0;
        border-color: #d6d3d1 #d6d3d1 transparent;
    }
    #tabs.gs-tabs .nav-link.active,
    #tabs.gs-tabs .nav-link.active:hover,
    #tabs.gs-tabs .nav-link.active:focus {
        color: #9a3412;
        background: #ffffff;
        border: 1px solid #d6d3d1;
        border-bottom-color: transparent;
        font-weight: 700;
    }
    #tabs.gs-tabs .titulo-pestanya {
        margin: 0;
        font-size: 12.5px;
        font-weight: inherit;
        letter-spacing: 0.02em;
    }
    #form-fclientes .gs-panel-body {
        padding: 16px 20px;
    }
    #form-fclientes .gs-row {
        margin-bottom: 10px;
    }
    #form-fclientes .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-fclientes .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 8px;
        font-size: 13px;
    }
    #form-fclientes .gs-field .form-select {          /* BS5: los select usan .form-select */
        width: 100% !important;
        height: 34px;
        padding: 5px 2rem 5px 8px;
        font-size: 13px;
    }
    #form-fclientes .gs-field textarea.form-control {
        height: auto;
    }
    #form-fclientes textarea#VISOR {
        min-height: 140px !important;
        height: 320px !important;
        resize: vertical !important;
        pointer-events: auto !important;
        cursor: text !important;
        overflow-y: auto !important;
    }
    #form-fclientes textarea[readonly],
    #form-fclientes [readonly='readonly']#VISOR {
        pointer-events: auto !important;
        cursor: text !important;
    }
    #form-fclientes .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-fclientes .gs-fk-group .gs-fk-code {
        width: 70px !important;
        flex: 0 0 70px;
        text-align: center;
        font-weight: 600;
    }
    #form-fclientes .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
        min-width: 0;            /* sin esto el input no encoge y empuja los botones fuera de la columna */
    }
    #form-fclientes .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 30px;
        padding: 4px 7px;
        margin-left: 0;
    }
    #form-fclientes .gs-cuadro-group {
        border: 1px solid #d6d3d1;
        border-radius: 8px;
        background: #fafaf9;
        padding: 12px 14px 8px;
        margin-bottom: 14px;
    }
    #form-fclientes .gs-cuadro-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #9a3412;
        margin-bottom: 8px;
        letter-spacing: 0.03em;
        border-bottom: 1px solid #e7e5e4;
        padding-bottom: 4px;
    }
    #form-fclientes .gs-grid-card {
        border: 1px solid #e7e5e4;
        border-radius: 8px;
        background: #ffffff;
        padding: 10px 12px;
        margin-bottom: 14px;
        box-shadow: 0 1px 2px rgba(28, 25, 23, 0.04);
    }
    #form-fclientes .gs-grid-title {
        font-size: 13px;
        font-weight: 700;
        color: #9a3412;
        background: #fff7ed;
        border-left: 3px solid #ea580c;
        padding: 6px 10px;
        margin-bottom: 8px;
        border-radius: 4px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .table-fclientes-grid th {
        background: #f5f3f0;
        font-size: 11.5px;
        font-weight: 700;
        color: #44403c;
        border-bottom: 2px solid #d6d3d1 !important;
    }
    .table-fclientes-grid td {
        font-size: 12px;
        vertical-align: middle !important;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de Ventana (CRM: Futuros Clientes) -->
    <div class="gs-window-header">
        <h2 class="page-title">
            CRM <span class="bi bi-chevron-right"></span> Futuros Clientes
        </h2>
        <div class="gs-header-deno-badge" id="header_fc_deno">
            {{ old('id') ? (old('id') . ' — ' . old('FC_DENO')) : 'Nuevo Futuro Cliente / Sin selección' }}
        </div>
    </div>

    <!-- Formulario de fclientes -->
    <form method="POST" action="/{{ $accionInicial ?? 'insertar' }}_en_fclientes" id="form-fclientes" data-entidad="fclientes" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- =====================================================================
             4 PESTAÑAS SEGÚN 03_ventanas_gspgs/ventanas/fclientes.json:
             1. Lead | 2. +Datos | 3. Presupuestos | 4. Documentación
             ===================================================================== -->
        <ul class="nav nav-tabs gs-tabs" id="tabs">
            <li class="nav-item"><a class="nav-link active" href="#tab1" data-bs-toggle="tab"><h3 class="titulo-pestanya">1. Lead</h3></a></li>
            <li class="nav-item"><a class="nav-link" href="#tab2" data-bs-toggle="tab"><h3 class="titulo-pestanya">2. +Datos</h3></a></li>
            <li class="nav-item"><a class="nav-link" href="#tab3" data-bs-toggle="tab"><h3 class="titulo-pestanya">3. Presupuestos</h3></a></li>
            <li class="nav-item"><a class="nav-link" href="#tab4" data-bs-toggle="tab"><h3 class="titulo-pestanya">4. Documentación</h3></a></li>
        </ul>

        <div class="tab-content clearfix">

            <!-- Barra de herramientas superior unificada (P3 en fclientes.json) -->
            <div class="buttons-area clearfix">
                <!-- B6: Borrar -->
                <a id="teclado-borrar" class="borrar-fclientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Seguro que quieres borrar este futuro cliente?');" href="#">
                    <i class="bi bi-trash"></i> <u>B</u>orrar
                </a>

                <!-- BTL: Listados -->
                <button type="button" id="btn-fc-listados" class="btn btn-custom btn-custom-blue" data-bs-toggle="modal" data-bs-target="#modal-listados-fclientes" title="Listados de Futuros Clientes">
                    <i class="bi bi-card-list"></i> <u>L</u>istados
                </button>

                <!-- BTIE: Conectar con Web -->
                <button type="button" id="btn-fc-web" class="btn btn-custom btn-custom-blue" title="Abrir página web del futuro cliente">
                    <i class="bi bi-globe"></i> Web
                </button>

                <!-- B7: Traspasar a Cliente -->
                <button type="button" id="btn-fc-traspasar" class="btn btn-custom btn-custom-blue" title="Traspasar este futuro cliente a la tabla de Clientes">
                    <i class="bi bi-arrow-left-right"></i> Traspasar a Cliente
                </button>

                <!-- BTS: Buscar -->
                <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Futuros Clientes" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="fclientes" data-campos-mostrar="id,FC_DENO,FC_NOM,FC_CIF,FC_DOM,FC_CDP,FC_POB,FC_PROV,FC_TEL,FC_EMA,FC_VEN" data-campos-cabecera="Código, Denominación, Nombre Comercial, CIF/DNI, Domicilio, C.P., Población, Provincia, Teléfono, E-mail, Consultor">
                    <i class="bi bi-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="bi bi-box-arrow-up-right"></i>
                </button>

                <!-- B4: Nuevo -->
                <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                    <i class="bi bi-plus-circle"></i> <u>N</u>uevo
                </button>

                <!-- B5: Guardar -->
                <button type="submit" id="teclado-guardar" onClick="javascript: return confirm('¿Guardamos los cambios?');" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                    <i class="bi bi-floppy"></i> <u>G</u>uardar
                </button>

                <!-- Ayuda -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6" title="Ayuda">
                    <i class="bi bi-question-circle"></i> Ayuda&nbsp;<i class="bi bi-box-arrow-up-right"></i>
                </a>
            </div>

            @include('errors.errors')
            @include('errors.errors-and-messages')

            <!-- =================================================================
                 PESTAÑA 1: LEAD (PN11 en fclientes.json)
                 ================================================================= -->
            <div id="tab1" class="tab-pane fade show active gs-panel-body">

                <!-- Fila 1: Código, Denominación Lead, Contacto Principal, Consultor Comercial -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="id">Código:</label>
                        <input type="text" id="id" name="id" maxlength="5" class="form-control" value="{{ old('id') }}" readonly="readonly" style="font-weight:700; text-align:center; background:#f5f3f0;">
                    </div>
                    <div class="col-sm-4 gs-field">
                        <label for="FC_DENO"><span class="text-danger">*</span> Denominación Lead:</label>
                        <input type="text" id="FC_DENO" name="FC_DENO" maxlength="100" class="form-control" value="{{ old('FC_DENO') }}" required="required">
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_CPA"><span class="text-danger">*</span> Contacto Principal:</label>
                        <input type="text" id="FC_CPA" name="FC_CPA" maxlength="100" class="form-control" value="{{ old('FC_CPA') }}" required="required">
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_VEN">Consultor Comercial:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="FC_VEN" name="FC_VEN" class="form-control gs-fk-code" value="{{ old('FC_VEN', $consultor['codigo'] ?? '') }}" readonly="readonly">
                            <input type="text" id="VD_DENO" name="VD_DENO" class="form-control gs-fk-deno" value="{{ old('VD_DENO', $consultor['nombre'] ?? '') }}" readonly="readonly" placeholder="Elige consultor...">
                            {{-- Un vendedor graba siempre con su código (fclientesRequest): solo el administrador elige consultor --}}
                            @unless (auth()->user()->es_vendedor ?? false)
                            <button type="button" aria-labelledby="FC_VEN" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar Consultor" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_TEL,VD_EMA" data-campos-cabecera="Código, Nombre, Teléfono, E-mail">
                                <i class="bi bi-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_VEN" class="in-form-btn btn-borrar-campo btn btn-secondary" title="Quitar consultor" data-entidad="vendedores">
                                <i class="bi bi-dash-circle"></i>
                            </button>
                            @endunless
                        </div>
                    </div>
                </div>

                <!-- Fila 2: Teléfono Móvil, Otro Teléfono, Email, Sitio Web -->
                <div class="row gs-row">
                    <div class="col-sm-3 gs-field">
                        <label for="FC_TEL">Teléfono Móvil:</label>
                        <input type="text" id="FC_TEL" name="FC_TEL" maxlength="25" class="form-control" value="{{ old('FC_TEL') }}">
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_FAX">Otro Teléfono / Fax:</label>
                        <input type="text" id="FC_FAX" name="FC_FAX" maxlength="25" class="form-control" value="{{ old('FC_FAX') }}">
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_EMA">Email:</label>
                        <input type="email" id="FC_EMA" name="FC_EMA" maxlength="100" class="form-control" value="{{ old('FC_EMA') }}">
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_WEB">Sitio Web:</label>
                        <input type="text" id="FC_WEB" name="FC_WEB" maxlength="150" class="form-control" value="{{ old('FC_WEB') }}" placeholder="https://...">
                    </div>
                </div>

                <!-- Fila 3: Sector, Subsector, Cliente Definitivo, Fecha Creación -->
                <div class="row gs-row">
                    <div class="col-sm-4 gs-field">
                        <label for="FC_SAC">Sector Actividad:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="FC_SAC" name="FC_SAC" class="form-control gs-fk-code" value="{{ old('FC_SAC') }}" readonly="readonly">
                            <input type="text" id="SC_DENO" name="SC_DENO" class="form-control gs-fk-deno" value="{{ old('SC_DENO') }}" readonly="readonly" placeholder="Sector...">
                            <button type="button" aria-labelledby="FC_SAC" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar Sector" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="sectores" data-entidad-e="actividad-cli" data-campos-mostrar="id,SC_DENO" data-campos-cabecera="Código, Nombre Sector">
                                <i class="bi bi-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_SAC" class="in-form-btn btn-borrar-campo btn btn-secondary" title="Quitar sector" data-entidad="actividad-cli">
                                <i class="bi bi-dash-circle"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-4 gs-field">
                        <label for="FC_SSA">Subsector:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="FC_SSA" name="FC_SSA" class="form-control gs-fk-code" value="{{ old('FC_SSA') }}" readonly="readonly">
                            <input type="text" id="SSA_DENO" name="SSA_DENO" class="form-control gs-fk-deno" value="{{ old('SSA_DENO') }}" readonly="readonly" placeholder="Subsector...">
                            <button type="button" aria-labelledby="FC_SSA" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar Subsector" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="sectores" data-entidad-e="sactividad-cli" data-campos-mostrar="id,SC_DENO" data-campos-cabecera="Código, Nombre Subsector">
                                <i class="bi bi-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_SSA" class="in-form-btn btn-borrar-campo btn btn-secondary" title="Quitar subsector" data-entidad="sactividad-cli">
                                <i class="bi bi-dash-circle"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="FC_CCL">Cliente Definitivo:</label>
                        <input type="text" id="FC_CCL" name="FC_CCL" class="form-control" value="{{ old('FC_CCL') }}" readonly="readonly" style="text-align:center; font-weight:700; background:#f5f3f0;" placeholder="Sin vincular">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="FC_FCR">Fecha Creación:</label>
                        <input type="text" id="FC_FCR" name="FC_FCR" class="form-control" value="{{ old('FC_FCR', date('d/m/Y')) }}" readonly="readonly" style="text-align:center; background:#f5f3f0;">
                    </div>
                </div>

                <!-- Fila 4: Checkboxes Cerrada Éxito y Éxito pospuesto -->
                <div class="row gs-row">
                    <div class="col-sm-6">
                        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:6px; padding:8px 14px; display:flex; align-items:center; gap:20px;">
                            <label style="margin:0; font-weight:600; color:#166534; cursor:pointer;">
                                <input type="checkbox" id="FC_AEX" name="FC_AEX" value="1" {{ (old('FC_AEX') == '1' || old('FC_AEX') === 1) ? 'checked' : '' }}>
                                <i class="bi bi-check-circle-fill"></i> Cerrada con Éxito
                            </label>
                            <label style="margin:0; font-weight:600; color:#854d0e; cursor:pointer;">
                                <input type="checkbox" id="FC_AFR" name="FC_AFR" value="1" {{ (old('FC_AFR') == '1' || old('FC_AFR') === 1) ? 'checked' : '' }}>
                                <i class="bi bi-clock"></i> Éxito Pospuesto
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div id="badge-estado-traspaso" style="padding:8px 12px; border-radius:6px; font-weight:700; font-size:12px; text-align:right;">
                            @if(old('FC_CCL'))
                                <span class="badge bg-success" style="font-size:12px;"><i class="bi bi-check-square"></i> Traspasado a Cliente Nº {{ old('FC_CCL') }}</span>
                            @else
                                <span class="badge bg-warning" style="font-size:12px;"><i class="bi bi-record-circle"></i> Lead Activo / Sin Traspasar</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Cuadro: Próxima acción comercial -->
                <div class="gs-cuadro-group" style="margin-top:14px; border-left:4px solid #2563eb;">
                    <div class="gs-cuadro-title" style="color:#1d4ed8; display:flex; justify-content:space-between; align-items:center;">
                        <span><i class="bi bi-calendar3"></i> Próxima Acción Comercial</span>
                        <button type="button" id="btn-archivar-accion-top" class="btn btn-sm btn-primary" onclick="archivarAccionComercialLead()">
                            <i class="bi bi-floppy"></i> Archivar Acción Para Generar Otra
                        </button>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="FC_FPA"><span class="text-danger marca-proxima">*</span> Fecha:</label>
                            <input type="text" id="FC_FPA" name="FC_FPA" class="form-control calendario" value="{{ old('FC_FPA') }}" placeholder="dd/mm/aaaa">
                        </div>
                        <div class="col-sm-2 gs-field">
                            <label for="FC_HPA">Hora:</label>
                            <input type="time" id="FC_HPA" name="FC_HPA" class="form-control" value="{{ old('FC_HPA') }}">
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="FC_PTP"><span class="text-danger marca-proxima">*</span> Tipo de Acción:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="FC_PTP" name="FC_PTP" class="form-control gs-fk-code" value="{{ old('FC_PTP') }}" readonly="readonly">
                                <input type="text" id="AX_DENO" name="AX_DENO" class="form-control gs-fk-deno" value="{{ old('AX_DENO') }}" readonly="readonly" placeholder="Tipo acción...">
                                <button type="button" aria-labelledby="FC_PTP" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar Tipo de Acción" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="fcli_acs" data-campos-mostrar="id,AX_DENO" data-campos-cabecera="Código, Denominación">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button type="button" aria-labelledby="FC_PTP" class="in-form-btn btn-borrar-campo btn btn-secondary" title="Quitar tipo de acción" data-entidad="fcli_acs">
                                    <i class="bi bi-dash-circle"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-4 gs-field">
                            <label for="FC_PDS">Observaciones del Consultor:</label>
                            <textarea id="FC_PDS" name="FC_PDS" class="form-control" rows="1" style="height:34px; resize:vertical;">{{ old('FC_PDS') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Cuadro: Rejilla de Acciones Comerciales Realizadas -->
                <div class="gs-grid-card">
                    <div class="gs-grid-title">
                        <span><i class="bi bi-list-ul"></i> Acciones Comerciales Realizadas</span>
                        <div style="font-size:11px; font-weight:normal; display:flex; gap:10px; align-items:center;">
                            <span>Filtro:</span>
                            <label style="margin:0; font-weight:normal;"><input type="radio" name="filtro_vis_estado" value="todas" checked onchange="filtrarTablaAcciones()"> Todas</label>
                            <label style="margin:0; font-weight:normal;"><input type="radio" name="filtro_vis_estado" value="pendientes" onchange="filtrarTablaAcciones()"> Pendientes</label>
                            <label style="margin:0; font-weight:normal;"><input type="radio" name="filtro_vis_estado" value="resueltas" onchange="filtrarTablaAcciones()"> Resueltas</label>
                        </div>
                    </div>

                    <input type="hidden" id="FC_TRES" name="FC_TRES" value="{{ is_array(old('FC_TRES')) ? json_encode(old('FC_TRES')) : old('FC_TRES') }}" data-tabla="tabla_fc_tres">
                    <input type="hidden" id="GR_VISITAS" name="GR_VISITAS" value="{{ is_array(old('GR_VISITAS')) ? json_encode(old('GR_VISITAS')) : old('GR_VISITAS') }}">

                    <div class="table-responsive" style="max-height:220px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-hover table-condensed table-fclientes-grid" id="tabla_fc_tres">
                            <thead>
                                <tr>
                                    <th style="width:100px;">Fecha</th>
                                    <th style="width:70px;">Hora</th>
                                    <th style="width:60px;">Tipo</th>
                                    <th style="width:200px;">Detalle Acción</th>
                                    <th style="width:70px; text-align:right;">Horas</th>
                                    <th style="width:60px; text-align:right;">Km</th>
                                    <th style="width:70px; text-align:right;">Dietas</th>
                                    <th>Contacto / Observaciones</th>
                                    <th style="width:80px; text-align:center;">Estado</th>
                                    <th style="width:44px;"></th>
                                </tr>
                            </thead>
                            <tbody id="tbody-fc-acciones">
                                <tr>
                                    <td colspan="10" class="text-center text-muted" style="padding:15px;">
                                        Sin acciones comerciales registradas para este lead.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 2: +DATOS
                 ================================================================= -->
            <div id="tab2" class="tab-pane fade gs-panel-body">

                <!-- Fila 1: Nombre Comercial y Domicilio -->
                <div class="row gs-row">
                    <div class="col-sm-5 gs-field">
                        <label for="FC_NOM">Nombre Comercial:</label>
                        <input type="text" id="FC_NOM" name="FC_NOM" maxlength="100" class="form-control" value="{{ old('FC_NOM') }}">
                    </div>
                    <div class="col-sm-7 gs-field">
                        <label for="FC_DOM">Domicilio:</label>
                        <input type="text" id="FC_DOM" name="FC_DOM" maxlength="200" class="form-control" value="{{ old('FC_DOM') }}">
                    </div>
                </div>

                <!-- Fila 2: Código Postal, Población, Provincia, País, CIF/DNI -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="FC_CDP">Cod Postal:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="FC_CDP" name="FC_CDP" class="form-control gs-fk-code" value="{{ old('FC_CDP') }}" readonly="readonly">
                            <button type="button" aria-labelledby="FC_CDP" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar Código Postal" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_POB,PO_PRV,PO_PAIS" data-campos-cabecera="C.P., Población, Provincia, País">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_POB">Población:</label>
                        <input type="text" id="FC_POB" name="FC_POB" maxlength="50" class="form-control" value="{{ old('FC_POB') }}">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="FC_PROV">Provincia:</label>
                        <input type="text" id="FC_PROV" name="FC_PROV" maxlength="50" class="form-control" value="{{ old('FC_PROV') }}">
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_CDPA">País:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="FC_CDPA" name="FC_CDPA" class="form-control gs-fk-code" value="{{ old('FC_CDPA') }}" readonly="readonly">
                            <input type="text" id="PS_PAIS" name="PS_PAIS" class="form-control gs-fk-deno" value="{{ old('PS_PAIS') }}" readonly="readonly" placeholder="País...">
                            <button type="button" aria-labelledby="FC_CDPA" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar País" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="paises" data-campos-mostrar="id,PS_PAIS" data-campos-cabecera="Código, País">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="FC_CIF">CIF / DNI:</label>
                        <input type="text" id="FC_CIF" name="FC_CIF" maxlength="15" class="form-control" value="{{ old('FC_CIF') }}" style="font-weight:600;">
                    </div>
                </div>

                <!-- Fila 3: Tarifa, Tipo IVA, Forma Pago, % Dto, % Dto Pronto Pago -->
                <div class="row gs-row">
                    <div class="col-sm-3 gs-field">
                        <label for="FC_TARI">Tarifa de Precios:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="FC_TARI" name="FC_TARI" class="form-control gs-fk-code" value="{{ old('FC_TARI') }}" readonly="readonly">
                            <input type="text" id="TP_DENO" name="TP_DENO" class="form-control gs-fk-deno" value="{{ old('TP_DENO') }}" readonly="readonly" placeholder="Tarifa...">
                            <button type="button" aria-labelledby="FC_TARI" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar Tarifa" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO" data-campos-cabecera="Código, Denominación">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_TPIVA">Tipo de IVA:</label>
                        <select id="FC_TPIVA" name="FC_TPIVA" class="form-select">
                            <option value="0" {{ (old('FC_TPIVA', '0') == '0') ? 'selected' : '' }}>0 - Depende del Producto</option>
                            <option value="1" {{ (old('FC_TPIVA') == '1') ? 'selected' : '' }}>1 - Recargo Equivalencia</option>
                            <option value="2" {{ (old('FC_TPIVA') == '2') ? 'selected' : '' }}>2 - Exento</option>
                            <option value="3" {{ (old('FC_TPIVA') == '3') ? 'selected' : '' }}>3 - Siempre Normal</option>
                            <option value="4" {{ (old('FC_TPIVA') == '4') ? 'selected' : '' }}>4 - Siempre Reducido</option>
                            <option value="5" {{ (old('FC_TPIVA') == '5') ? 'selected' : '' }}>5 - Intracomunitario</option>
                            <option value="6" {{ (old('FC_TPIVA') == '6') ? 'selected' : '' }}>6 - Extracomunitario</option>
                            <option value="7" {{ (old('FC_TPIVA') == '7') ? 'selected' : '' }}>7 - Super-Reducido</option>
                            <option value="8" {{ (old('FC_TPIVA') == '8') ? 'selected' : '' }}>8 - IGIC Normal</option>
                            <option value="9" {{ (old('FC_TPIVA') == '9') ? 'selected' : '' }}>9 - IGIC Reducido</option>
                            <option value="10" {{ (old('FC_TPIVA') == '10') ? 'selected' : '' }}>10 - Especial</option>
                        </select>
                    </div>
                    <div class="col-sm-3 gs-field">
                        <label for="FC_FPAG">Forma de Pago:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="FC_FPAG" name="FC_FPAG" class="form-control gs-fk-code" value="{{ old('FC_FPAG') }}" readonly="readonly">
                            <input type="text" id="FP_DENO" name="FP_DENO" class="form-control gs-fk-deno" value="{{ old('FP_DENO') }}" readonly="readonly" placeholder="Forma pago...">
                            <button type="button" aria-labelledby="FC_FPAG" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar Forma de Pago" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO,FP_NVT" data-campos-cabecera="Código, Nombre, Nº Vtos">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-1 gs-field">
                        <label for="FC_DTO">% Dto:</label>
                        <input type="number" step="0.01" id="FC_DTO" name="FC_DTO" class="form-control" value="{{ old('FC_DTO', '0.00') }}" style="text-align:right;">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="FC_DTPP">% Dto P.Pago:</label>
                        <input type="number" step="0.01" id="FC_DTPP" name="FC_DTPP" class="form-control" value="{{ old('FC_DTPP', '0.00') }}" style="text-align:right;">
                    </div>
                </div>

                <!-- Fila 4: Datos Bancarios (IBAN, Entidad, Sucursal, DC, Cuenta) -->
                <div class="row gs-row">
                    <div class="col-sm-3 gs-field">
                        <label for="FC_IBAN">IBAN:</label>
                        <input type="text" id="FC_IBAN" name="FC_IBAN" maxlength="34" class="form-control" value="{{ old('FC_IBAN') }}" placeholder="ES0000000000000000000000">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="FC_BAN">Banco:</label>
                        <input type="text" id="FC_BAN" name="FC_BAN" maxlength="4" class="form-control" value="{{ old('FC_BAN') }}" style="text-align:center;">
                    </div>
                    <div class="col-sm-2 gs-field">
                        <label for="FC_BAG">Agencia:</label>
                        <input type="text" id="FC_BAG" name="FC_BAG" maxlength="4" class="form-control" value="{{ old('FC_BAG') }}" style="text-align:center;">
                    </div>
                    <div class="col-sm-1 gs-field">
                        <label for="FC_BDC">DC:</label>
                        <input type="text" id="FC_BDC" name="FC_BDC" maxlength="2" class="form-control" value="{{ old('FC_BDC') }}" style="text-align:center;">
                    </div>
                    <div class="col-sm-4 gs-field">
                        <label for="FC_BCU">Cuenta Banco:</label>
                        <input type="text" id="FC_BCU" name="FC_BCU" maxlength="10" class="form-control" value="{{ old('FC_BCU') }}">
                    </div>
                </div>

                <!-- Resumen de acciones realizadas (VISOR en fclientes.json PN12) -->
                <div class="gs-cuadro-group" style="margin-top:12px;">
                    <div class="gs-cuadro-title" style="display:flex; justify-content:space-between; align-items:center;">
                        <span><i class="bi bi-eye" style="color:#ea580c;"></i> <strong>Resumen acciones realizadas (VISOR)</strong></span>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="cargarVisitasCrmFCliente(); actualizarVisorFC();" title="Refrescar visor de acciones">
                            <i class="bi bi-arrow-clockwise"></i> Refrescar
                        </button>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <textarea id="VISOR" name="VISOR" class="form-control" rows="12" readonly="readonly"
                                      style="background:#fff7ed; border:1px solid #fed7aa; color:#7c2d12; font-family:Consolas, 'Courier New', monospace; font-size:12.5px; resize:vertical !important; min-height:140px; height:320px; line-height:1.5; pointer-events:auto !important; cursor:text; overflow-y:auto !important;"
                                      placeholder="Aquí se mostrará el historial acumulado de todas las acciones comerciales y visitas realizadas con este lead...">{{ old('VISOR') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Cuadro: De dónde viene el cliente y sus contactos -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <i class="bi bi-link-45deg"></i> Origen del Lead y Datos de Entrada
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="FC_ORI">Origen:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="FC_ORI" name="FC_ORI" class="form-control gs-fk-code" value="{{ old('FC_ORI') }}" readonly="readonly">
                                <input type="text" id="ORC_DENO" name="ORC_DENO" class="form-control gs-fk-deno" value="{{ old('ORC_DENO') }}" readonly="readonly" placeholder="Origen...">
                                <button type="button" aria-labelledby="FC_ORI" class="in-form-btn buscar-clave-ajena btn btn-secondary" title="Buscar Origen" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="origen-cli" data-campos-mostrar="id,ORC_DENO" data-campos-cabecera="Código, Origen">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="FC_TPOR">Tipo Origen:</label>
                            <select id="FC_TPOR" name="FC_TPOR" class="form-select" onchange="cambiarEntidadOrigen(this.value)">
                                <option value="N" {{ (old('FC_TPOR', 'N') == 'N') ? 'selected' : '' }}>N - Ninguno</option>
                                <option value="C" {{ (old('FC_TPOR') == 'C') ? 'selected' : '' }}>C - Cliente</option>
                                <option value="F" {{ (old('FC_TPOR') == 'F') ? 'selected' : '' }}>F - Futuro Cliente</option>
                                <option value="P" {{ (old('FC_TPOR') == 'P') ? 'selected' : '' }}>P - Proveedor</option>
                            </select>
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="FC_NMOR">Código Origen:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="FC_NMOR" name="FC_NMOR" class="form-control gs-fk-code" value="{{ old('FC_NMOR') }}">
                                <input type="text" id="NM_DENO" name="NM_DENO" class="form-control gs-fk-deno" value="{{ old('NM_DENO') }}" readonly="readonly" placeholder="Entidad origen...">
                                <button type="button" id="btn-buscar-origen-dinamico" class="in-form-btn btn btn-secondary" title="Buscar entidad de origen" onclick="abrirBusquedaOrigenDinamica()">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-3 gs-field">
                            <label for="FC_OBS">Observaciones Generales:</label>
                            <textarea id="FC_OBS" name="FC_OBS" class="form-control" rows="1" style="height:34px; resize:vertical;">{{ is_array(old('FC_OBS')) ? implode("\n", array_column(old('FC_OBS'), 'c0')) : old('FC_OBS') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Rejilla: Contactos y Cargos -->
                <div class="gs-grid-card">
                    <div class="gs-grid-title">
                        <span><i class="bi bi-person"></i> Personas de Contacto y Cargos</span>
                        <button type="button" class="btn btn-sm btn-success" onclick="abrirModalNuevoContactoFC()">
                            <i class="bi bi-plus-lg"></i> Añadir Contacto
                        </button>
                    </div>

                    <input type="hidden" id="FC_CAR" name="FC_CAR" value="{{ is_array(old('FC_CAR')) ? json_encode(old('FC_CAR')) : old('FC_CAR') }}" data-tabla="tabla_fc_car">

                    <div class="table-responsive" style="max-height:220px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-hover table-condensed table-fclientes-grid" id="tabla_fc_car">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Departamento</th>
                                    <th>Cargo</th>
                                    <th>Teléfono</th>
                                    <th>Fax / Otro</th>
                                    <th>Email</th>
                                    <th style="width:45px; text-align:center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-fc-contactos">
                                <tr>
                                    <td colspan="7" class="text-center text-muted" style="padding:15px;">
                                        Sin contactos registrados.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 3: PRESUPUESTOS
                 ================================================================= -->
            <div id="tab3" class="tab-pane fade gs-panel-body">

                <div class="gs-grid-card">
                    <div class="gs-grid-title">
                        <span><i class="bi bi-card-list"></i> Presupuestos Emitidos al Lead</span>
                        <div style="font-size:12px; font-weight:normal;">
                            Total Presupuestado: <strong id="lbl-total-presupuestos" style="color:#15803d; font-size:13px;">0,00 €</strong>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height:220px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-hover table-condensed table-fclientes-grid" id="tabla_presupuestos_fcli">
                            <thead>
                                <tr>
                                    <th style="width:110px;">Nº Presupuesto</th>
                                    <th style="width:100px;">Fecha</th>
                                    <th style="width:100px;">Fecha Vto</th>
                                    <th style="text-align:right; width:120px;">Importe Total</th>
                                    <th>Estado</th>
                                    <th style="width:80px; text-align:center;">Ver Líneas</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-presupuestos-fcli">
                                <tr>
                                    <td colspan="6" class="text-center text-muted" style="padding:20px;">
                                        Elige o guarda un futuro cliente para ver sus presupuestos.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Desglose de Líneas del Presupuesto Seleccionado -->
                <div class="gs-grid-card" id="card-lineas-presupuesto" style="display:none;">
                    <div class="gs-grid-title" style="background:#f0fdf4; border-left:3px solid #16a34a; color:#166534;">
                        <span><i class="bi bi-justify"></i> Desglose de Líneas del Presupuesto <strong id="lbl-presu-seleccionado"></strong></span>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="$('#card-lineas-presupuesto').slideUp()">Ocultar</button>
                    </div>

                    <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-hover table-condensed table-fclientes-grid">
                            <thead>
                                <tr>
                                    <th style="width:110px;">Cód. Artículo</th>
                                    <th>Descripción de Partida / Artículo</th>
                                    <th style="text-align:right; width:90px;">Uds</th>
                                    <th style="text-align:right; width:110px;">Precio Neto</th>
                                    <th style="text-align:right; width:120px;">Importe Total</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-lineas-presupuesto">
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 4: DOCUMENTACIÓN
                 ================================================================= -->
            <div id="tab4" class="tab-pane fade gs-panel-body">

                <div class="gs-grid-card">
                    <div class="gs-grid-title">
                        <span><i class="bi bi-folder2-open"></i> Gestión Documental del Lead</span>
                        <button type="button" class="btn btn-sm btn-primary" onclick="abrirModalSubirDocumentoFC()">
                            <i class="bi bi-cloud-upload"></i> Subir Documento
                        </button>
                    </div>

                    <div class="table-responsive" style="max-height:260px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-hover table-condensed table-fclientes-grid" id="tabla_dfclientes">
                            <thead>
                                <tr>
                                    <th style="width:120px;">ID Documento</th>
                                    <th>Descripción / Nombre del Documento</th>
                                    <th style="width:120px;">Autor</th>
                                    <th style="width:100px;">Fecha</th>
                                    <th style="width:105px; text-align:center;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-dfclientes">
                                <tr>
                                    <td colspan="5" class="text-center text-muted" style="padding:20px;">
                                        Elige o guarda un futuro cliente para ver sus documentos.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

        <!-- Campos ocultos de soporte para recolección en functions.js -->
        <input type="hidden" data-entidad="fclientes"
               data-campos="id,FC_DENO,FC_NOM,FC_CPA,FC_DOM,FC_CDP,FC_POB,FC_PROV,FC_CDPA,PS_PAIS,FC_TEL,FC_FAX,FC_CIF,FC_EMA,FC_WEB,FC_VEN,VD_DENO,FC_SAC,SC_DENO,FC_SSA,SSA_DENO,FC_ZONA,FC_CCL,FC_AEX,FC_AFR,FC_FCR,FC_FPA,FC_HPA,FC_PTP,AX_DENO,FC_PDS,FC_TARI,TP_DENO,FC_TPIVA,FC_FPAG,FP_DENO,FC_DTO,FC_DTPP,FC_IBAN,FC_BAN,FC_BAG,FC_BDC,FC_BCU,FC_CCF,FC_CCE,FC_BLQ,FC_TRS,FC_LMC,FC_CRA,FC_CTD,FC_CAL,FC_ORI,ORC_DENO,FC_TPOR,FC_NMOR,NM_DENO,FC_OBS,VISOR"
               data-campos-ajenas=""
               data-campos-boleanos="FC_AEX,FC_AFR"
               data-campos-select="FC_TPIVA,FC_TPOR"
               data-campos-grid=""
               data-campos-textarea="FC_OBS,FC_PDS,VISOR">

        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_VEN,VD_DENO|VD_DENO">
        <input type="hidden" data-entidad="paises" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_CDPA,PA_PAIS|PS_PAIS">
        <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_CDP,PO_POB|FC_POB,PO_PRV|FC_PROV,PO_PAIS|FC_CDPA">
        <input type="hidden" data-entidad="actividad-cli" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_SAC,SC_DENO|SC_DENO">
        <input type="hidden" data-entidad="sactividad-cli" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_SSA,SC_DENO|SSA_DENO">
        <input type="hidden" data-entidad="act-visitas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_PTP,AX_DENO|AX_DENO">
        <input type="hidden" data-entidad="tarifas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_TARI,TP_DENO|TP_DENO">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_FPAG,FP_DENO|FP_DENO">
        <input type="hidden" data-entidad="origen-cli" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_ORI,ORC_DENO|ORC_DENO">
    </form>

</div>

<!-- =============================================================================
     MODAL: LISTADOS DE FUTUROS CLIENTES (fc_lis1 a fc_lis3, fc_visitas, fc_etiq)
     ============================================================================= -->
<div class="modal fade" id="modal-listados-fclientes" tabindex="-1" role="dialog" aria-labelledby="modalListadosFcliTitle">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#f5f3f0; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4 class="modal-title" id="modalListadosFcliTitle" style="color:#9a3412; font-weight:700;">
                    <i class="bi bi-card-list"></i> Listados e Informes de Futuros Clientes (CRM)
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="sel-tipo-listado-fc" style="font-size:12px; font-weight:700;">Tipo de Listado:</label>
                            <select id="sel-tipo-listado-fc" class="form-select">
                                <option value="fc_lis1">Listado General de Futuros Clientes</option>
                                <option value="fc_lis2">Lista de Acciones Comerciales Programadas</option>
                                <option value="fc_lis3">Lista de Acciones Comerciales por Cliente</option>
                                <option value="fc_visitas">Partes de Visita y Seguimiento</option>
                                <option value="fc_etiq">Etiquetas de Envío</option>
                                <option value="fc_carta">Documento Carta</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label for="filtro-fc-desde" style="font-size:12px; font-weight:700;">Desde Código:</label>
                            <input type="text" id="filtro-fc-desde" class="form-control" placeholder="00000">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label for="filtro-fc-hasta" style="font-size:12px; font-weight:700;">Hasta Código:</label>
                            <input type="text" id="filtro-fc-hasta" class="form-control" placeholder="ZZZZZ">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="filtro-fc-deno" style="font-size:12px; font-weight:700;">Filtro por Nombre / Razón Social:</label>
                            <input type="text" id="filtro-fc-deno" class="form-control" placeholder="Contiene texto...">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label for="filtro-fc-pob" style="font-size:12px; font-weight:700;">Población:</label>
                            <input type="text" id="filtro-fc-pob" class="form-control" placeholder="Población...">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label for="filtro-fc-ven" style="font-size:12px; font-weight:700;">Consultor:</label>
                            @if (auth()->user()->es_vendedor ?? false)
                            <input type="text" id="filtro-fc-ven" class="form-control" value="{{ auth()->user()->cod_vendedor }}" readonly="readonly" title="Solo ves tus futuros clientes">
                            @else
                            <input type="text" id="filtro-fc-ven" class="form-control" placeholder="Cód. consultor...">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="text-end" style="margin-bottom:12px;">
                    <button type="button" class="btn btn-primary" id="btn-ejecutar-listado-fc" onclick="ejecutarConsultaListadoFC()">
                        <i class="bi bi-play-fill"></i> Generar Listado
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="imprimirResultadoListadoFC()" id="btn-imprimir-listado-fc" disabled>
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                </div>

                <div id="resultado-listado-fc-wrapper" style="border:1px solid #d6d3d1; border-radius:6px; max-height:280px; overflow-y:auto; padding:6px; background:#fafaf9;">
                    <div class="text-center text-muted" style="padding:25px;">
                        Configure los filtros y pulse <strong>Generar Listado</strong> para ver los registros.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- =============================================================================
     MODAL: TRASPASAR A CLIENTE (a_pasa_a_cliente)
     ============================================================================= -->
<div class="modal fade" id="modal-traspasar-cliente" tabindex="-1" role="dialog" aria-labelledby="modalTraspasarCliTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#f5f3f0; border-bottom:2px solid #2563eb;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4 class="modal-title" id="modalTraspasarCliTitle" style="color:#1d4ed8; font-weight:700;">
                    <i class="bi bi-arrow-left-right"></i> Traspasar Futuro Cliente a Cliente Definitivo
                </h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning" style="font-size:12.5px;">
                    <i class="bi bi-exclamation-triangle"></i> Esta acción creará una nueva ficha en la tabla <strong>Clientes</strong> con todos los datos y contactos de este lead, vinculará ambos registros y marcará el lead como <strong>Cerrada con Éxito</strong>.
                </div>
                <p style="font-size:13px;">
                    ¿Confirma que desea traspasar el futuro cliente <strong id="lbl-traspaso-nombre"></strong> (Cód. <span id="lbl-traspaso-codigo"></span>) a cliente?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-confirmar-traspaso" onclick="confirmarTraspasoACliente()">
                    <i class="bi bi-check-lg"></i> Confirmar Traspaso
                </button>
            </div>
        </div>
    </div>
</div>

<!-- =============================================================================
     MODAL: SUBIR DOCUMENTO (dfclientes)
     ============================================================================= -->
<div class="modal fade" id="modal-subir-documento-fc" tabindex="-1" role="dialog" aria-labelledby="modalSubirDocFcliTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#f5f3f0; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4 class="modal-title" id="modalSubirDocFcliTitle" style="color:#9a3412; font-weight:700;">
                    <i class="bi bi-cloud-upload"></i> Subir Documento a la Ficha del Lead
                </h4>
            </div>
            <div class="modal-body">
                <form id="form-subir-doc-fc" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="fc-doc-archivo">Seleccionar Archivo:</label>
                        <input type="file" id="fc-doc-archivo" name="fichero" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="fc-doc-deno">Descripción del Documento:</label>
                        <input type="text" id="fc-doc-deno" name="du_deno" class="form-control" placeholder="Nombre descriptivo...">
                    </div>
                    <div class="mb-3">
                        <label for="fc-doc-autor">Autor:</label>
                        <input type="text" id="fc-doc-autor" name="du_au" class="form-control" value="{{ Auth::user()->nombre ?? Auth::user()->name }}" readonly="readonly" style="background:#f8fafc;">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-guardar-doc-fc" onclick="guardarDocumentoFCliente()">
                    <i class="bi bi-floppy"></i> Guardar en Servidor
                </button>
            </div>
        </div>
    </div>
</div>

<!-- =============================================================================
     MODAL: AÑADIR CONTACTO (FC_CAR)
     ============================================================================= -->
<div class="modal fade" id="modal-contacto-fc" tabindex="-1" role="dialog" aria-labelledby="modalContactoFcliTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#f5f3f0; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4 class="modal-title" id="modalContactoFcliTitle" style="color:#9a3412; font-weight:700;">
                    <i class="bi bi-person"></i> Añadir Persona de Contacto
                </h4>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="modal-fc-car-nom">Nombre:</label>
                    <input type="text" id="modal-fc-car-nom" class="form-control" placeholder="Nombre completo...">
                </div>
                <div class="mb-3">
                    <label for="modal-fc-car-dep">Departamento:</label>
                    <input type="text" id="modal-fc-car-dep" class="form-control" placeholder="Departamento...">
                </div>
                <div class="mb-3">
                    <label for="modal-fc-car-cargo">Cargo:</label>
                    <input type="text" id="modal-fc-car-cargo" class="form-control" placeholder="Cargo...">
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="modal-fc-car-tel">Teléfono:</label>
                            <input type="text" id="modal-fc-car-tel" class="form-control" placeholder="Teléfono...">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="modal-fc-car-fax">Fax / Otro:</label>
                            <input type="text" id="modal-fc-car-fax" class="form-control" placeholder="Fax o teléfono secundario...">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="modal-fc-car-email">Email:</label>
                    <input type="email" id="modal-fc-car-email" class="form-control" placeholder="correo@ejemplo.com">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="guardarContactoFClienteModal()">
                    <i class="bi bi-plus-lg"></i> Añadir a la Lista
                </button>
            </div>
        </div>
    </div>
</div>

@include('layouts.formulario_busqueda')

<!-- SCRIPT DE INTERACCIÓN Y SINCRONIZACIÓN -->
<script>
    // Variables globales
    var ultimosDatosListadoFC = null;
    var contactosFC = [];
    var accionesFC = [];

    $(document).ready(function () {
        sessionStorage.entidad = 'fclientes';

        // Alta o modificación lo decide el servidor (AbrirFichaPorId), no lo que quedó de otra pantalla
        sessionStorage.accion = @json($accionInicial ?? 'insertar');

        // Futuro cliente pedido por su código (p. ej. al volver de una de sus visitas)
        var idInicial = @json($valor_inicial ?? '');
        if (idInicial) {
            obtenerUnRegistro(idInicial, 'fclientes');
        }

        // Abrir una visita del lead en la ventana de Visitas; su "Volver" regresa a este lead
        $(document).on('click', '.btn-abrir-visita', function () {
            var idFcli = $.trim($('#id').val());
            if (idFcli && idFcli !== '.') {
                sessionStorage.volver_visitas = '/fclientes?id=' + encodeURIComponent(idFcli);
            }
            window.location.assign('/clave_ajena/visitas?id=' + encodeURIComponent($(this).data('id')));
        });

        // 1. Monkey-patch protector de escribirDatos para asegurar trigger 'registro:cargado'
        if (typeof window.escribirDatos === 'function' && !window._escribirDatosPatchFC) {
            var originalEscribirDatos = window.escribirDatos;
            window.escribirDatos = function(registro, entidad) {
                var res;
                try {
                    res = originalEscribirDatos.apply(this, arguments);
                } catch (err) {
                    console.error('Aviso en escribirDatos:', err);
                }
                if (entidad === 'fclientes') {
                    $(document).trigger('registro:cargado', [registro, entidad]);
                }
                return res;
            };
            window._escribirDatosPatchFC = true;
        }

        // Cerrada con éxito y Éxito pospuesto son excluyentes; sin cerrar con éxito,
        // la próxima acción (fecha y tipo) es obligatoria (también lo valida el servidor)
        function actualizarCierreLead() {
            $('.marca-proxima').toggle(!$('#FC_AEX').prop('checked'));
        }
        $('#FC_AEX, #FC_AFR').on('change', function () {
            if (this.checked) {
                $(this.id === 'FC_AEX' ? '#FC_AFR' : '#FC_AEX').prop('checked', false);
            }
            actualizarCierreLead();
        });
        $(document).on('registro:cargado', actualizarCierreLead);
        actualizarCierreLead();

        // 2. Evento disparado al cargar o seleccionar un registro
        $(document).on('registro:cargado', function (e, registro, entidad) {
            if (entidad !== 'fclientes' || !registro) return;

            var idFcli = registro.id || registro['0'] || '';
            var deno = registro.FC_DENO || '';
            $('#id').val(idFcli);
            $('#header_fc_deno').text(idFcli ? (idFcli + ' — ' + deno) : 'Nuevo Futuro Cliente');

            // Asegurar población explícita de campos clave
            if (typeof registro.FC_DENO !== 'undefined') $('#FC_DENO').val(registro.FC_DENO);
            if (typeof registro.FC_NOM !== 'undefined') $('#FC_NOM').val(registro.FC_NOM);
            if (typeof registro.FC_CPA !== 'undefined') $('#FC_CPA').val(registro.FC_CPA);
            if (typeof registro.FC_DOM !== 'undefined') $('#FC_DOM').val(registro.FC_DOM);
            if (typeof registro.FC_CDP !== 'undefined') $('#FC_CDP').val(registro.FC_CDP);
            if (typeof registro.FC_POB !== 'undefined') $('#FC_POB').val(registro.FC_POB);
            if (typeof registro.FC_PROV !== 'undefined') $('#FC_PROV').val(registro.FC_PROV);
            if (typeof registro.FC_CDPA !== 'undefined') $('#FC_CDPA').val(registro.FC_CDPA);
            if (typeof registro.PS_PAIS !== 'undefined') $('#PS_PAIS').val(registro.PS_PAIS);
            if (typeof registro.FC_TEL !== 'undefined') $('#FC_TEL').val(registro.FC_TEL);
            if (typeof registro.FC_FAX !== 'undefined') $('#FC_FAX').val(registro.FC_FAX);
            if (typeof registro.FC_CIF !== 'undefined') $('#FC_CIF').val(registro.FC_CIF);
            if (typeof registro.FC_EMA !== 'undefined') $('#FC_EMA').val(registro.FC_EMA);
            if (typeof registro.FC_WEB !== 'undefined') $('#FC_WEB').val(registro.FC_WEB);
            if (typeof registro.FC_VEN !== 'undefined') $('#FC_VEN').val(registro.FC_VEN);
            if (typeof registro.VD_DENO !== 'undefined') $('#VD_DENO').val(registro.VD_DENO);
            if (typeof registro.FC_SAC !== 'undefined') $('#FC_SAC').val(registro.FC_SAC);
            // gsBase devuelve la descripción de cada clave ajena como <CAMPO>_DENO; SC_DENO viene
            // pisado por la del subsector (misma tabla sectores), así que no se usa
            if (typeof registro.FC_SAC_DENO !== 'undefined') $('#SC_DENO').val(registro.FC_SAC_DENO);
            if (typeof registro.FC_SSA !== 'undefined') $('#FC_SSA').val(registro.FC_SSA);
            if (typeof registro.FC_SSA_DENO !== 'undefined') $('#SSA_DENO').val(registro.FC_SSA_DENO);
            if (typeof registro.FC_ZONA !== 'undefined') $('#FC_ZONA').val(registro.FC_ZONA);
            if (typeof registro.FC_CCL !== 'undefined') $('#FC_CCL').val(registro.FC_CCL);
            if (typeof registro.FC_FCR !== 'undefined') $('#FC_FCR').val(registro.FC_FCR);
            if (typeof registro.FC_FPA !== 'undefined') $('#FC_FPA').val(registro.FC_FPA);
            if (typeof registro.FC_HPA !== 'undefined') $('#FC_HPA').val(registro.FC_HPA);
            if (typeof registro.FC_PTP !== 'undefined') $('#FC_PTP').val(registro.FC_PTP);
            if (typeof registro.AX_DENO !== 'undefined') $('#AX_DENO').val(registro.AX_DENO);
            if (typeof registro.FC_PDS !== 'undefined') $('#FC_PDS').val(registro.FC_PDS);
            if (typeof registro.FC_TARI !== 'undefined') $('#FC_TARI').val(registro.FC_TARI);
            if (typeof registro.TP_DENO !== 'undefined') $('#TP_DENO').val(registro.TP_DENO);
            if (typeof registro.FC_TPIVA !== 'undefined') $('#FC_TPIVA').val(registro.FC_TPIVA);
            if (typeof registro.FC_FPAG !== 'undefined') $('#FC_FPAG').val(registro.FC_FPAG);
            if (typeof registro.FP_DENO !== 'undefined') $('#FP_DENO').val(registro.FP_DENO);
            if (typeof registro.FC_DTO !== 'undefined') $('#FC_DTO').val(registro.FC_DTO);
            if (typeof registro.FC_DTPP !== 'undefined') $('#FC_DTPP').val(registro.FC_DTPP);
            if (typeof registro.FC_IBAN !== 'undefined') $('#FC_IBAN').val(registro.FC_IBAN);
            if (typeof registro.FC_BAN !== 'undefined') $('#FC_BAN').val(registro.FC_BAN);
            if (typeof registro.FC_BAG !== 'undefined') $('#FC_BAG').val(registro.FC_BAG);
            if (typeof registro.FC_BDC !== 'undefined') $('#FC_BDC').val(registro.FC_BDC);
            if (typeof registro.FC_BCU !== 'undefined') $('#FC_BCU').val(registro.FC_BCU);
            if (typeof registro.FC_CCF !== 'undefined') $('#FC_CCF').val(registro.FC_CCF);
            if (typeof registro.FC_CCE !== 'undefined') $('#FC_CCE').val(registro.FC_CCE);
            if (typeof registro.FC_BLQ !== 'undefined') $('#FC_BLQ').val(registro.FC_BLQ);
            if (typeof registro.FC_TRS !== 'undefined') $('#FC_TRS').val(registro.FC_TRS);
            if (typeof registro.FC_LMC !== 'undefined') $('#FC_LMC').val(registro.FC_LMC);
            if (typeof registro.FC_CRA !== 'undefined') $('#FC_CRA').val(registro.FC_CRA);
            if (typeof registro.FC_CTD !== 'undefined') $('#FC_CTD').val(registro.FC_CTD);
            if (typeof registro.FC_CAL !== 'undefined') $('#FC_CAL').val(registro.FC_CAL);
            if (typeof registro.FC_ORI !== 'undefined') $('#FC_ORI').val(registro.FC_ORI);
            if (typeof registro.ORC_DENO !== 'undefined') $('#ORC_DENO').val(registro.ORC_DENO);
            if (typeof registro.FC_TPOR !== 'undefined') $('#FC_TPOR').val(registro.FC_TPOR);
            if (typeof registro.FC_NMOR !== 'undefined') $('#FC_NMOR').val(registro.FC_NMOR);
            if (typeof registro.NM_DENO !== 'undefined') $('#NM_DENO').val(registro.NM_DENO);

            // Checkboxes booleanos
            $('#FC_AEX').prop('checked', registro.FC_AEX == 1 || registro.FC_AEX === true || registro.FC_AEX === '1');
            $('#FC_AFR').prop('checked', registro.FC_AFR == 1 || registro.FC_AFR === true || registro.FC_AFR === '1');

            // Textarea FC_OBS
            if (typeof registro.FC_OBS !== 'undefined') {
                var obsVal = registro.FC_OBS;
                if (Array.isArray(obsVal)) {
                    var lineasObs = [];
                    obsVal.forEach(function (l) {
                        if (typeof l === 'object' && l !== null && 'c0' in l) lineasObs.push(l.c0);
                        else if (typeof l === 'string') lineasObs.push(l);
                    });
                    $('#FC_OBS').val(lineasObs.join('\n'));
                } else if (typeof obsVal === 'string') {
                    $('#FC_OBS').val(obsVal);
                }
            }

            // Actualizar badge de cliente traspasado
            var ccl = registro.FC_CCL || '';
            if (ccl && ccl !== '0') {
                $('#badge-estado-traspaso').html('<span class="badge bg-success" style="font-size:12px;"><i class="bi bi-check-square"></i> Traspasado a Cliente Nº ' + ccl + '</span>');
                $('#btn-fc-traspasar').prop('disabled', true).attr('title', 'Ya fue traspasado al Cliente ' + ccl);
            } else {
                $('#badge-estado-traspaso').html('<span class="badge bg-warning" style="font-size:12px;"><i class="bi bi-record-circle"></i> Lead Activo / Sin Traspasar</span>');
                $('#btn-fc-traspasar').prop('disabled', false).attr('title', 'Traspasar este Lead a la tabla de Clientes');
            }

            // Rejillas / Grids:
            // 1) Contactos (FC_CAR)
            if (registro.FC_CAR) {
                $('#FC_CAR').val(typeof registro.FC_CAR === 'string' ? registro.FC_CAR : JSON.stringify(registro.FC_CAR));
            }
            cargarContactosDesdeRegistro(registro.FC_CAR);

            // 2) Acciones Comerciales (FC_TRES o GR_VISITAS)
            var accionesRaw = registro.FC_TRES || registro.GR_VISITAS;
            if (accionesRaw) {
                var accionesStr = typeof accionesRaw === 'string' ? accionesRaw : JSON.stringify(accionesRaw);
                $('#FC_TRES').val(accionesStr);
                $('#GR_VISITAS').val(accionesStr);
                cargarAccionesDesdeRegistro(accionesRaw);
            }
            if (idFcli && idFcli !== '.') {
                cargarVisitasCrmFCliente(idFcli);
            }

            // 3) Presupuestos y Documentación
            if (idFcli && idFcli !== '.') {
                cargarPresupuestosFCliente(idFcli, ccl);
                cargarDocumentacionFCliente(idFcli);
            }
        });

        // 3. Inicializar si ya viene con ID en old('id')
        var idInit = $.trim($('#id').val());
        if (idInit && idInit !== '.') {
            if ($('#FC_CAR').val()) {
                cargarContactosDesdeRegistro($('#FC_CAR').val());
            }
            cargarVisitasCrmFCliente(idInit);
            cargarPresupuestosFCliente(idInit, $.trim($('#FC_CCL').val()));
            cargarDocumentacionFCliente(idInit);
        }

        // Recargar/sincronizar visor de acciones al abrir la pestaña 2 (+Datos)
        $('a[href="#tab2"]').on('shown.bs.tab', function () {
            actualizarVisorFC();
        });

        // Limpiar visor y rejillas al pulsar Nuevo
        $('#teclado-nuevo').on('click', function () {
            accionesFC = [];
            contactosFC = [];
            renderizarContactosFC();
            renderizarAccionesFC();
            actualizarVisorFC();
            $('#tbody-fc-presupuestos').empty();
            $('#tbody-documentos-fcli').empty();
        });

        // Recargar documentación al abrir la pestaña 4 si hay un lead cargado
        $('a[href="#tab4"]').on('shown.bs.tab', function () {
            var idFcli = $.trim($('#id').val());
            if (idFcli && idFcli !== '.') {
                cargarDocumentacionFCliente(idFcli);
            }
        });

        // 5. Botón BTIE: Abrir web del lead
        $('#btn-fc-web').on('click', function () {
            var url = $.trim($('#FC_WEB').val());
            if (!url) {
                alert('Este lead no tiene web.');
                return;
            }
            if (!/^https?:\/\//i.test(url)) {
                url = 'http://' + url;
            }
            window.open(url, '_blank');
        });

        // 6. Botón Traspasar a Cliente
        $('#btn-fc-traspasar').on('click', function () {
            var idFcli = $.trim($('#id').val());
            if (!idFcli || idFcli === '.') {
                alert('Primero elige o guarda un futuro cliente para poder traspasarlo.');
                return;
            }
            var ccl = $.trim($('#FC_CCL').val());
            if (ccl && ccl !== '0') {
                alert('Este lead ya está traspasado: es el cliente nº ' + ccl + '.');
                return;
            }
            $('#lbl-traspaso-codigo').text(idFcli);
            $('#lbl-traspaso-nombre').text($('#FC_DENO').val());
            $('#modal-traspasar-cliente').modal('show');
        });
    });

    /**
     * Confirma y ejecuta el traspaso a Cliente Definitivo.
     */
    function confirmarTraspasoACliente() {
        var idFcli = $.trim($('#id').val());
        $('#btn-confirmar-traspaso').prop('disabled', true).html('<i class="bi bi-arrow-clockwise"></i> Traspasando...');

        $.post('/fclientes/traspasar/' + idFcli, {
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function (res) {
            $('#btn-confirmar-traspaso').prop('disabled', false).html('<i class="bi bi-check-lg"></i> Confirmar Traspaso');
            $('#modal-traspasar-cliente').modal('hide');
            if (res && res.ok) {
                alert(res.msg);
                $('#FC_CCL').val(res.cliente_id);
                $('#FC_AEX').prop('checked', true);
                $('#badge-estado-traspaso').html('<span class="badge bg-success" style="font-size:12px;"><i class="bi bi-check-square"></i> Traspasado a Cliente Nº ' + res.cliente_id + '</span>');
                $('#btn-fc-traspasar').prop('disabled', true);
            } else {
                alert('No se ha podido traspasar: ' + (res.msg || 'error desconocido'));
            }
        }).fail(function (xhr) {
            $('#btn-confirmar-traspaso').prop('disabled', false).html('<i class="bi bi-check-lg"></i> Confirmar Traspaso');
            alert('Algo ha fallado en el servidor: ' + (xhr.responseJSON ? xhr.responseJSON.msg : xhr.statusText));
        });
    }

    /**
     * Carga y renderiza los Contactos (FC_CAR).
     */
    function cargarContactosDesdeRegistro(carRaw) {
        contactosFC = [];
        if (!carRaw) {
            renderizarContactosFC();
            return;
        }
        if (typeof carRaw === 'string') {
            try { carRaw = JSON.parse(carRaw); } catch(e) { carRaw = []; }
        }
        if (Array.isArray(carRaw)) {
            carRaw.forEach(function (fila) {
                if (Array.isArray(fila)) {
                    contactosFC.push({
                        nombre: fila[0] || '',
                        departamento: fila[1] || '',
                        cargo: fila[2] || '',
                        telefono: fila[3] || '',
                        fax: fila[4] || '',
                        email: fila[5] || ''
                    });
                } else if (typeof fila === 'object' && fila !== null) {
                    contactosFC.push({
                        nombre: fila.c0 || fila.nombre || '',
                        departamento: fila.c1 || fila.departamento || '',
                        cargo: fila.c2 || fila.cargo || '',
                        telefono: fila.c3 || fila.telefono || '',
                        fax: fila.c4 || fila.fax || '',
                        email: fila.c5 || fila.email || ''
                    });
                }
            });
        }
        renderizarContactosFC();
    }

    function renderizarContactosFC() {
        var $tbody = $('#tbody-fc-contactos');
        $tbody.empty();
        if (contactosFC.length === 0) {
            $tbody.html('<tr><td colspan="7" class="text-center text-muted" style="padding:15px;">Sin contactos registrados.</td></tr>');
            $('#FC_CAR').val('');
            return;
        }

        var arrayParaGuardar = [];
        contactosFC.forEach(function (c, idx) {
            arrayParaGuardar.push([c.nombre, c.departamento, c.cargo, c.telefono, c.fax, c.email]);
            var html = '<tr>' +
                '<td>' + (c.nombre || '-') + '</td>' +
                '<td>' + (c.departamento || '-') + '</td>' +
                '<td>' + (c.cargo || '-') + '</td>' +
                '<td>' + (c.telefono || '-') + '</td>' +
                '<td>' + (c.fax || '-') + '</td>' +
                '<td>' + (c.email ? '<a href="mailto:' + c.email + '">' + c.email + '</a>' : '-') + '</td>' +
                '<td class="text-center"><button type="button" class="btn btn-sm btn-danger" onclick="eliminarContactoFC(' + idx + ')"><i class="bi bi-trash"></i></button></td>' +
                '</tr>';
            $tbody.append(html);
        });
        $('#FC_CAR').val(JSON.stringify(arrayParaGuardar));
    }

    function abrirModalNuevoContactoFC() {
        $('#modal-fc-car-nom').val('');
        $('#modal-fc-car-dep').val('');
        $('#modal-fc-car-cargo').val('');
        $('#modal-fc-car-tel').val('');
        $('#modal-fc-car-fax').val('');
        $('#modal-fc-car-email').val('');
        $('#modal-contacto-fc').modal('show');
    }

    function guardarContactoFClienteModal() {
        var nom = $.trim($('#modal-fc-car-nom').val());
        if (!nom) {
            alert('Ponle nombre al contacto.');
            return;
        }
        contactosFC.push({
            nombre: nom,
            departamento: $.trim($('#modal-fc-car-dep').val()),
            cargo: $.trim($('#modal-fc-car-cargo').val()),
            telefono: $.trim($('#modal-fc-car-tel').val()),
            fax: $.trim($('#modal-fc-car-fax').val()),
            email: $.trim($('#modal-fc-car-email').val())
        });
        renderizarContactosFC();
        $('#modal-contacto-fc').modal('hide');
    }

    function eliminarContactoFC(idx) {
        if (!confirm('¿Seguro que quieres borrar este contacto?')) return;
        contactosFC.splice(idx, 1);
        renderizarContactosFC();
    }

    /**
     * Carga y renderiza las Acciones Comerciales (CRM / GR_VISITAS / FC_TRES) mediante llamada AJAX al servidor.
     */
    function cargarVisitasCrmFCliente(idFcli) {
        if (!idFcli) idFcli = $.trim($('#id').val());
        if (!idFcli || idFcli === '.') {
            accionesFC = [];
            renderizarAccionesFC();
            actualizarVisorFC();
            return;
        }
        var filtro = $('input[name="filtro_vis_estado"]:checked').val() || 'todas';
        var $tbody = $('#tbody-fc-acciones');
        if (accionesFC.length === 0) {
            $tbody.html('<tr><td colspan="9" class="text-center text-muted" style="padding:15px;"><i class="bi bi-arrow-clockwise"></i> Cargando acciones comerciales...</td></tr>');
        }

        $.post('/fclientes/crm_visitas/' + encodeURIComponent(idFcli), {
            _token: $('meta[name="csrf-token"]').attr('content'),
            estado: filtro
        }, function (res) {
            if (res && Array.isArray(res.visitas)) {
                accionesFC = res.visitas;
                renderizarAccionesFC();
                if (res.visor !== undefined && res.visor !== '') {
                    $('#VISOR').val(res.visor);
                } else {
                    actualizarVisorFC();
                }
            } else {
                renderizarAccionesFC();
                actualizarVisorFC();
            }
        }).fail(function () {
            renderizarAccionesFC();
            actualizarVisorFC();
        });
    }

    /**
     * Carga inicial síncrona si el registro ya contiene el bloque de acciones comerciales.
     */
    function cargarAccionesDesdeRegistro(tresRaw) {
        if (!tresRaw) {
            accionesFC = [];
            renderizarAccionesFC();
            actualizarVisorFC();
            return;
        }
        if (typeof tresRaw === 'string') {
            try { tresRaw = JSON.parse(tresRaw); } catch(e) { tresRaw = []; }
        }
        accionesFC = [];
        if (Array.isArray(tresRaw)) {
            tresRaw.forEach(function (f) {
                if (Array.isArray(f)) {
                    // Detectar si viene con formato GR_VISITAS de gsBase (primer campo código cdvi, segundo fecha, etc.)
                    if (f.length >= 8 && String(f[1]).match(/^\d{2}[\/\-]\d{2}[\/\-]\d{4}$/)) {
                        accionesFC.push({
                            id: f[0] || '',
                            fecha: f[1] || '',
                            hora: f[2] || '',
                            tp: f[3] || '',
                            deno_acc: f[4] || '',
                            detalle: f[5] || '',
                            contacto: f[6] || '',
                            interes: f[7] || 0,
                            estado: f[8] || 'R',
                            horas: '0.00',
                            km: '0',
                            dietas: '0.00',
                            obs: ''
                        });
                    } else {
                        // Formato tradicional FC_TRES [fecha, hora, tipo, detalle, horas, km, dietas, obs, estado]
                        accionesFC.push({
                            fecha: f[0] || '',
                            hora: f[1] || '',
                            tp: f[2] || '',
                            deno_acc: '',
                            detalle: f[3] || '',
                            horas: f[4] || '0',
                            km: f[5] || '0',
                            dietas: f[6] || '0',
                            contacto: f[7] || '',
                            obs: f[7] || '',
                            estado: f[8] || 'R'
                        });
                    }
                } else if (typeof f === 'object' && f !== null) {
                    accionesFC.push({
                        id: f.id || '',
                        fecha: f.fecha || f.c0 || '',
                        hora: f.hora || f.c1 || '',
                        tp: f.tp || f.tipo || f.c2 || '',
                        deno_acc: f.deno_acc || '',
                        detalle: f.detalle || f.c3 || '',
                        horas: f.horas || f.c4 || '0',
                        km: f.km || f.c5 || '0',
                        dietas: f.dietas || f.c6 || '0',
                        contacto: f.contacto || f.c7 || '',
                        obs: f.obs || '',
                        estado: f.estado || f.c8 || 'R'
                    });
                }
            });
        }
        renderizarAccionesFC();
        actualizarVisorFC();
    }

    function renderizarAccionesFC() {
        filtrarTablaAcciones();
    }

    /**
     * Reconstruye el texto consolidado del campo VISOR con la cronología de acciones comerciales
     * correspondiente a fclientes_client.py (líneas 174-188) y fclientes.json (PN12).
     */
    function actualizarVisorFC() {
        var lineas = [];
        if (accionesFC && accionesFC.length > 0) {
            accionesFC.forEach(function (acc) {
                var fec = acc.fecha || '';
                var hor = acc.hora || '';
                var tp = acc.tp || acc.tipo || '';
                var desc = acc.deno_acc || acc.tipo || '';
                var det = acc.detalle || acc.tarea || '';
                var contac = acc.contacto || '';
                var resul = acc.obs || acc.resultado || '';

                lineas.push('Fecha: ' + fec + '   Hora: ' + hor + '   Tipo: ' + tp);
                if (desc) lineas.push('Descripcion: ' + desc);
                if (det) lineas.push('Detalle: ' + det);
                if (contac) lineas.push('Contacto: ' + contac);
                if (resul) lineas.push('Resultado: ' + resul);
                lineas.push('--------------------------------------------------------------------------------');
            });
        }
        $('#VISOR').val(lineas.join('\n'));
    }

    function filtrarTablaAcciones() {
        var filtro = $('input[name="filtro_vis_estado"]:checked').val() || 'todas';
        var $tbody = $('#tbody-fc-acciones');
        $tbody.empty();

        var filtradas = accionesFC.filter(function (a) {
            var est = String(a.estado || 'R').toUpperCase();
            if (filtro === 'pendientes') return est === 'P';
            if (filtro === 'resueltas') return est === 'R' || est === 'A';
            return true;
        });

        if (filtradas.length === 0) {
            $tbody.html('<tr><td colspan="10" class="text-center text-muted" style="padding:15px;">Sin acciones registradas con el filtro seleccionado.</td></tr>');
            return;
        }

        filtradas.forEach(function (a) {
            var est = String(a.estado || 'R').toUpperCase();
            var badge = '<span class="badge bg-success">Resuelta</span>';
            if (est === 'P') badge = '<span class="badge bg-warning">Pendiente</span>';
            if (est === 'A') badge = '<span class="badge bg-secondary">Archivada</span>';

            var tipoDisplay = a.tp || a.tipo || '-';
            if (a.deno_acc) {
                tipoDisplay += ' <small class="text-muted">(' + a.deno_acc + ')</small>';
            }
            var obsDisplay = a.contacto || a.obs || '-';

            var html = '<tr>' +
                '<td>' + (a.fecha || '-') + '</td>' +
                '<td>' + (a.hora || '-') + '</td>' +
                '<td>' + tipoDisplay + '</td>' +
                '<td>' + (a.detalle || '-') + '</td>' +
                '<td class="text-end">' + (a.horas || '0') + '</td>' +
                '<td class="text-end">' + (a.km || '0') + '</td>' +
                '<td class="text-end">' + (a.dietas || '0') + '</td>' +
                '<td>' + obsDisplay + '</td>' +
                '<td class="text-center">' + badge + '</td>' +
                '<td class="text-center">' + (a.id
                    ? '<button type="button" class="btn btn-sm btn-outline-secondary btn-abrir-visita" data-id="' + $('<div>').text(a.id).html() + '" title="Abrir esta visita">' +
                      '<i class="bi bi-box-arrow-up-right"></i></button>'
                    : '') + '</td>' +
                '</tr>';
            $tbody.append(html);
        });
    }

    function archivarAccionComercialLead() {
        var idFcli = $.trim($('#id').val());
        if (!idFcli || idFcli === '.') {
            alert('Primero elige o guarda un futuro cliente para poder archivar su acción.');
            return;
        }
        var fecha = $.trim($('#FC_FPA').val());
        var hora = $.trim($('#FC_HPA').val());
        var tipo = $.trim($('#FC_PTP').val());
        var obs = $.trim($('#FC_PDS').val());

        if (!fecha || !tipo) {
            alert('Para archivar, pon al menos la fecha y el tipo de acción.');
            return;
        }

        if (!confirm('¿Archivamos esta acción en el histórico?')) return;

        $.post('/fclientes/archivar_visita', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id: idFcli,
            fecha: fecha,
            hora: hora,
            tipo: tipo,
            detalle: obs,
            contacto: $('#FC_CPA').val(),
            resuelta: 'R'
        }, function (res) {
            if (res && res.ok) {
                alert('Hecho, acción archivada. Ahora pon la próxima acción y guarda: el lead no puede quedarse sin ella.');
                $('#FC_FPA').val('');
                $('#FC_HPA').val('');
                $('#FC_PTP').val('');
                $('#AX_DENO').val('');
                $('#FC_PDS').val('');
                cargarVisitasCrmFCliente(idFcli);
            } else {
                alert('No se ha podido archivar: ' + (res.msg || 'error desconocido'));
            }
        }).fail(function (xhr) {
            alert('No hemos podido hablar con el servidor para archivar la acción. Prueba otra vez.');
        });
    }

    /**
     * Pestaña 3: Carga Presupuestos emitidos.
     */
    function cargarPresupuestosFCliente(idFcli, fc_ccl) {
        var $tbody = $('#tbody-presupuestos-fcli');
        $tbody.html('<tr><td colspan="6" class="text-center text-muted" style="padding:15px;"><i class="bi bi-arrow-clockwise"></i> Cargando presupuestos...</td></tr>');

        $.post('/fclientes/presupuestos/' + idFcli, {
            _token: $('meta[name="csrf-token"]').attr('content'),
            fc_ccl: fc_ccl || ''
        }, function (res) {
            $tbody.empty();
            if (!res || !res.ok || !res.presupuestos || res.presupuestos.length === 0) {
                $tbody.html('<tr><td colspan="6" class="text-center text-muted" style="padding:15px;">No constan presupuestos emitidos para este lead.</td></tr>');
                $('#lbl-total-presupuestos').text('0,00 €');
                return;
            }

            $('#lbl-total-presupuestos').text(res.total_importe || '0,00 €');
            res.presupuestos.forEach(function (p) {
                var idPres = p.id || p['0'] || '';
                var html = '<tr>' +
                    '<td><strong>' + idPres + '</strong></td>' +
                    '<td>' + (p.PC_FEC || '-') + '</td>' +
                    '<td>' + (p.PD_FVT || '-') + '</td>' +
                    '<td class="text-end" style="font-weight:700;">' + (p.importe_fmt || p.PC_TTT || '0,00 €') + '</td>' +
                    '<td><span class="badge bg-info">' + (p.PC_EST || 'Activo') + '</span></td>' +
                    '<td class="text-center">' +
                    '<button type="button" class="btn btn-sm btn-primary" onclick="verLineasPresupuestoFC(\'' + idPres + '\')"><i class="bi bi-eye"></i> Ver</button>' +
                    '</td></tr>';
                $tbody.append(html);
            });
        });
    }

    function verLineasPresupuestoFC(idPres) {
        $('#lbl-presu-seleccionado').text(idPres);
        var $tbody = $('#tbody-lineas-presupuesto');
        $tbody.html('<tr><td colspan="5" class="text-center text-muted" style="padding:15px;"><i class="bi bi-arrow-clockwise"></i> Cargando líneas...</td></tr>');
        $('#card-lineas-presupuesto').slideDown();

        $.post('/fclientes/lineas_presupuesto/' + idPres, {
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function (res) {
            $tbody.empty();
            if (!res || !res.ok || !res.lineas || res.lineas.length === 0) {
                $tbody.html('<tr><td colspan="5" class="text-center text-muted" style="padding:15px;">Presupuesto sin líneas registradas.</td></tr>');
                return;
            }
            res.lineas.forEach(function (l) {
                var html = '<tr>' +
                    '<td><code>' + (l.cdar || '-') + '</code></td>' +
                    '<td>' + (l.denominacion || l.deno || '') + '</td>' +
                    '<td class="text-end">' + (l.uds !== undefined ? l.uds : 0) + '</td>' +
                    '<td class="text-end">' + (l.precio_neto_fmt || l.neto_fmt || '0,00 €') + '</td>' +
                    '<td class="text-end" style="font-weight:700;">' + (l.importe_fmt || '0,00 €') + '</td>' +
                    '</tr>';
                $tbody.append(html);
            });
        }).fail(function () {
            $tbody.html('<tr><td colspan="5" class="text-center text-danger" style="padding:15px;">Error al comunicar con el servidor para consultar las líneas.</td></tr>');
        });
    }

    /**
     * Pestaña 4: Carga Documentación (dfclientes).
     */
    function cargarDocumentacionFCliente(idFcli) {
        var $tbody = $('#tbody-dfclientes');
        if (!idFcli || idFcli === '.') {
            $tbody.html('<tr><td colspan="5" class="text-center text-muted" style="padding:15px;">Elige o guarda un futuro cliente para ver sus documentos.</td></tr>');
            return;
        }

        $tbody.html('<tr><td colspan="5" class="text-center text-muted" style="padding:15px;"><i class="bi bi-arrow-clockwise"></i> Cargando documentación...</td></tr>');

        $.post('/fclientes/documentacion/' + idFcli, {
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function (res) {
            $tbody.empty();
            var docs = [];
            if (res && res.documentos) {
                if (Array.isArray(res.documentos)) {
                    docs = res.documentos;
                } else if (typeof res.documentos === 'object') {
                    if (res.documentos.id !== undefined || res.documentos.DU_DENO !== undefined || res.documentos['0'] !== undefined) {
                        docs = [res.documentos];
                    } else {
                        docs = Object.values(res.documentos);
                    }
                }
            }

            if (!res || !res.ok || docs.length === 0) {
                $tbody.html('<tr><td colspan="5" class="text-center text-muted" style="padding:15px;">Sin documentos adjuntos para este lead.</td></tr>');
                return;
            }

            docs.forEach(function (d) {
                var idDoc = d.id || d['0'] || '';
                var nombreDoc = d.DU_DENO || d.DU_NM || ('Documento ' + idDoc);
                var urlDescarga = '/fclientes/documento/' + encodeURIComponent(idFcli) + '/' + encodeURIComponent(idDoc);

                var html = '<tr>' +
                    '<td><code>' + idDoc + '</code></td>' +
                    '<td>' +
                        '<a href="' + urlDescarga + '" target="_blank" title="Ver / Descargar documento" style="color:#c2410c; font-weight:600; text-decoration:none;">' +
                            '<i class="bi bi-file-earmark" style="margin-right:5px; color:#ea580c;"></i>' + nombreDoc +
                        '</a>' +
                    '</td>' +
                    '<td>' + (d.DU_AU || '-') + '</td>' +
                    '<td>' + (d.DU_FEC || '-') + '</td>' +
                    '<td class="text-center" style="white-space:nowrap;">' +
                        '<a href="' + urlDescarga + '" target="_blank" class="btn btn-sm btn-primary" title="Ver / Descargar documento" style="margin-right:4px;">' +
                            '<i class="bi bi-eye"></i>' +
                        '</a>' +
                        '<button type="button" class="btn btn-sm btn-danger" title="Eliminar documento" onclick="borrarDocumentoFC(\'' + idDoc + '\')">' +
                            '<i class="bi bi-trash"></i>' +
                        '</button>' +
                    '</td></tr>';
                $tbody.append(html);
            });
        }).fail(function (xhr) {
            console.error('Error al consultar documentación:', xhr);
            var msg = (xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : 'Error al comunicar con el servidor para consultar los documentos.';
            $tbody.html('<tr><td colspan="5" class="text-center text-danger" style="padding:15px;">' + msg + '</td></tr>');
        });
    }

    function abrirModalSubirDocumentoFC() {
        var idFcli = $.trim($('#id').val());
        if (!idFcli || idFcli === '.') {
            alert('Primero elige o guarda un futuro cliente para poder adjuntarle documentos.');
            return;
        }
        $('#form-subir-doc-fc')[0].reset();
        $('#modal-subir-documento-fc').modal('show');
    }

    function guardarDocumentoFCliente() {
        var idFcli = $.trim($('#id').val());
        var archivo = $('#fc-doc-archivo')[0].files[0];
        if (!archivo) {
            alert('Elige el archivo que quieres subir.');
            return;
        }

        var formData = new FormData();
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        formData.append('id_fcli', idFcli);
        formData.append('fichero', archivo);
        formData.append('du_deno', $('#fc-doc-deno').val());
        formData.append('du_au', $('#fc-doc-autor').val());

        $('#btn-guardar-doc-fc').prop('disabled', true).html('<i class="bi bi-arrow-clockwise"></i> Subiendo...');

        $.ajax({
            url: '/fclientes/guardar_documento',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                $('#btn-guardar-doc-fc').prop('disabled', false).html('<i class="bi bi-floppy"></i> Guardar en Servidor');
                $('#modal-subir-documento-fc').modal('hide');
                if (res && res.ok) {
                    alert(res.msg || '¡Listo! Documento guardado.');
                    cargarDocumentacionFCliente(idFcli);
                } else {
                    alert(res.msg || 'No hemos podido guardar el documento.');
                }
            },
            error: function (xhr) {
                $('#btn-guardar-doc-fc').prop('disabled', false).html('<i class="bi bi-floppy"></i> Guardar en Servidor');
                alert((xhr.responseJSON && xhr.responseJSON.msg) || ('No hemos podido subir el documento: ' + xhr.statusText));
            }
        });
    }

    function borrarDocumentoFC(idDoc) {
        if (!confirm('¿Seguro que quieres borrar este documento?')) return;
        var idFcli = $.trim($('#id').val());
        $.post('/fclientes/borrar_documento', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id_doc: idDoc
        }, function (res) {
            if (res && res.ok) {
                alert('Documento borrado.');
                cargarDocumentacionFCliente(idFcli);
            } else {
                alert('No se ha podido borrar: ' + (res.msg || 'error desconocido'));
            }
        });
    }

    /**
     * Modal de Listados de Futuros Clientes.
     */
    function ejecutarConsultaListadoFC() {
        $('#btn-ejecutar-listado-fc').prop('disabled', true).html('<i class="bi bi-arrow-clockwise"></i> Consultando...');
        $.post('/fclientes/listado', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            tipo_listado: $('#sel-tipo-listado-fc').val(),
            desde_cod: $('#filtro-fc-desde').val(),
            hasta_cod: $('#filtro-fc-hasta').val(),
            deno: $('#filtro-fc-deno').val(),
            pob: $('#filtro-fc-pob').val(),
            vendedor: $('#filtro-fc-ven').val()
        }, function (res) {
            $('#btn-ejecutar-listado-fc').prop('disabled', false).html('<i class="bi bi-play-fill"></i> Generar Listado');
            if (!res || !res.ok) return;
            ultimosDatosListadoFC = res;
            $('#btn-imprimir-listado-fc').prop('disabled', false);

            var regs = res.registros || [];
            var html = '<div style="margin-bottom:8px; font-weight:700; color:#15803d;">' + res.titulo + ' (' + regs.length + ' registros)</div>';
            html += '<table class="table table-bordered table-striped table-condensed" style="font-size:11.5px;"><thead><tr>' +
                '<th>Cód</th><th>Denominación</th><th>Contacto</th><th>Población</th><th>Teléfono</th><th>Email</th><th>Comercial</th></tr></thead><tbody>';

            if (regs.length === 0) {
                html += '<tr><td colspan="7" class="text-center text-muted">No se encontraron registros con los filtros indicados.</td></tr>';
            } else {
                regs.forEach(function (r) {
                    html += '<tr>' +
                        '<td><code>' + (r.id || r['0'] || '') + '</code></td>' +
                        '<td><strong>' + (r.FC_DENO || '') + '</strong></td>' +
                        '<td>' + (r.FC_CPA || '') + '</td>' +
                        '<td>' + (r.FC_POB || '') + '</td>' +
                        '<td>' + (r.FC_TEL || '') + '</td>' +
                        '<td>' + (r.FC_EMA || '') + '</td>' +
                        '<td>' + (r.FC_VEN || '') + '</td>' +
                        '</tr>';
                });
            }
            html += '</tbody></table>';
            $('#resultado-listado-fc-wrapper').html(html);
        }).fail(function () {
            $('#btn-ejecutar-listado-fc').prop('disabled', false).html('<i class="bi bi-play-fill"></i> Generar Listado');
            alert('No hemos podido generar el listado. Prueba otra vez.');
        });
    }

    function imprimirResultadoListadoFC() {
        if (!ultimosDatosListadoFC) return;
        var w = window.open('', '_blank');
        var html = '<html><head><title>' + ultimosDatosListadoFC.titulo + '</title>' +
            '<style>body{font-family:sans-serif;font-size:12px;margin:20px;} table{width:100%;border-collapse:collapse;} th,td{border:1px solid #ccc;padding:4px 6px;text-align:left;} th{background:#f0f0f0;}</style>' +
            '</head><body>' +
            '<h2>' + ultimosDatosListadoFC.titulo + '</h2>' +
            '<p>Total registros: ' + ultimosDatosListadoFC.total + ' | Fecha emisión: ' + new Date().toLocaleDateString() + '</p>' +
            $('#resultado-listado-fc-wrapper').html() +
            '</body></html>';
        w.document.write(html);
        w.document.close();
        w.print();
    }

    /**
     * Búsqueda de entidad de origen dinámica según el selector FC_TPOR.
     */
    function cambiarEntidadOrigen(tipo) {
        $('#FC_NMOR').val('');
        $('#NM_DENO').val('');
    }

    function abrirBusquedaOrigenDinamica() {
        var tipo = $('#FC_TPOR').val();
        var entidad = 'clientes';
        var camposMostrar = 'id,CL_DENO';
        var cabeceras = 'Código, Denominación';

        if (tipo === 'F') {
            entidad = 'fclientes';
            camposMostrar = 'id,FC_DENO';
            cabeceras = 'Código, Denominación Lead';
        } else if (tipo === 'P') {
            entidad = 'proveedores';
            camposMostrar = 'id,PR_DENO';
            cabeceras = 'Código, Denominación Proveedor';
        } else if (tipo === 'N' || !tipo) {
            alert('Primero elige el tipo de origen: cliente, futuro cliente o proveedor.');
            return;
        }

        var $btn = $('#btn-buscar-origen-dinamico');
        $btn.attr('data-entidad', entidad);
        $btn.attr('data-campos-mostrar', camposMostrar);
        $btn.attr('data-campos-cabecera', cabeceras);
        $btn.attr('data-bs-toggle', 'modal');
        $btn.attr('data-bs-target', '#formulario-busqueda');
        $btn.attr('data-bs-backdrop', 'static');
        $btn.attr('data-bs-keyboard', 'false');

        // Disparar búsqueda genérica
        buscarClaveAjenaGenerica(entidad, camposMostrar, cabeceras, 'FC_NMOR', 'NM_DENO');
    }

    function buscarClaveAjenaGenerica(entidad, camposMostrar, cabeceras, inputCodigo, inputDeno) {
        $('#formulario-busqueda').modal('show');
        obtenerTodosRegistros(entidad, camposMostrar, function(data) {
            crearListaFiltrada(data);
            $('#lista-registros tbody tr').off('click').on('click', function() {
                var cod = $(this).find('td:first').text();
                var deno = $(this).find('td:nth-child(2)').text();
                $('#' + inputCodigo).val(cod);
                $('#' + inputDeno).val(deno);
                $('#formulario-busqueda').modal('hide');
            });
        }, cabeceras);
    }
</script>

@endsection
