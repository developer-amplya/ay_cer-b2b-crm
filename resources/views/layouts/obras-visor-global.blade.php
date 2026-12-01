@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.proyectos_menu')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    /* Visor Global de Proyectos (ay_obras_nuVol - Tema Corporativo Ámbar/Naranja) */
    .ovg-container {
        width: 97%;
        max-width: 1560px;
        margin: 0 auto 30px auto;
    }
    .ovg-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin: 8px 0 12px 0;
    }
    .ovg-title {
        color: #1e293b;
        font-weight: 700;
        font-size: 20px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ovg-title .glyphicon-menu-right {
        font-size: 15px;
        color: #94a3b8;
    }
    .ovg-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .ovg-actions .btn {
        float: none !important;
        margin: 0 !important;
    }

    /* Barra superior de filtros R1 + TXTEST */
    .ovg-filter-bar {
        background: #fffbf5;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .ovg-radio-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .ovg-radio-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        background: #ffffff;
        color: #44403c;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        margin: 0;
        transition: all 0.15s ease;
    }
    .ovg-radio-pill:hover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .ovg-radio-pill.active {
        background: #ea580c;
        border-color: #c2410c;
        color: #ffffff;
    }
    .ovg-radio-pill input {
        display: none;
    }

    .ovg-entity-filter {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .ovg-chip-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #ffedd5;
        border: 1px solid #fdba74;
        color: #9a3412;
        border-radius: 14px;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 600;
    }
    .ovg-chip-tag .ovg-chip-rm {
        cursor: pointer;
        font-weight: 700;
        color: #c2410c;
    }

    .ovg-date-banner {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%);
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 8px 14px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(234, 88, 12, 0.25);
        transition: transform 0.12s ease, box-shadow 0.12s ease;
    }
    .ovg-date-banner:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(234, 88, 12, 0.32);
        color: #ffffff;
    }

    /* Tabs */
    #ovg-tabs.gs-tabs {
        display: flex;
        flex-wrap: wrap;
        border-bottom: 2px solid #ea580c;
        margin-bottom: 0;
        background: #faf8f5;
        border-radius: 6px 6px 0 0;
        padding: 4px 4px 0 4px;
    }
    #ovg-tabs.gs-tabs > li {
        margin-bottom: -2px;
    }
    #ovg-tabs.gs-tabs > li > a {
        border: 1px solid transparent;
        border-radius: 6px 6px 0 0;
        padding: 8px 16px;
        margin-right: 3px;
        color: #44403c;
        background: transparent;
        font-size: 13px;
        font-weight: 600;
    }
    #ovg-tabs.gs-tabs > li.active > a,
    #ovg-tabs.gs-tabs > li.active > a:hover,
    #ovg-tabs.gs-tabs > li.active > a:focus {
        color: #c2410c;
        background: #ffffff;
        border: 1px solid #fed7aa;
        border-bottom-color: transparent;
        font-weight: 700;
    }
    .ovg-tab-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 16px 18px;
        position: relative;
        min-height: 420px;
    }

    /* Overlay de carga */
    .ovg-loading-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.86);
        z-index: 30;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border-radius: 0 0 6px 6px;
    }
    .ovg-spinner {
        width: 44px;
        height: 44px;
        border: 4px solid #fed7aa;
        border-top-color: #ea580c;
        border-radius: 50%;
        animation: ovgSpin 0.8s linear infinite;
    }
    @keyframes ovgSpin {
        to { transform: rotate(360deg); }
    }

    /* Bloque KPIs + Distribución de Gastos */
    .ovg-kpi-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(145px, 1fr)) minmax(310px, 1.9fr);
        gap: 12px;
        margin-bottom: 14px;
    }
    @media (max-width: 1200px) {
        .ovg-kpi-strip {
            grid-template-columns: repeat(2, minmax(145px, 1fr));
        }
        .ovg-dist-card {
            grid-column: 1 / -1;
        }
    }
    .ovg-kpi-card,
    .ovg-dist-card {
        background: #fffbf5;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .ovg-dist-card {
        align-items: stretch;
        justify-content: space-between;
    }
    .ovg-kpi-caption {
        font-size: 11.5px;
        font-weight: 700;
        color: #78716c;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-top: 2px;
        text-align: center;
    }
    .ovg-kpi-sub {
        font-size: 11px;
        color: #78716c;
        margin-top: 2px;
        text-align: center;
    }
    .ovg-scope-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff7ed;
        border: 1px solid #fdba74;
        color: #9a3412;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Tabla L1 de Proyectos */
    .ovg-table-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }
    .ovg-table-wrap {
        width: 100%;
        overflow-x: auto;
        max-height: 460px;
        overflow-y: auto;
        border: 1px solid #fed7aa;
        border-radius: 6px;
    }
    .ovg-table {
        width: 100%;
        margin: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12px;
    }
    .ovg-table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #c2410c;
        color: #ffffff;
        font-weight: 700;
        padding: 8px 8px !important;
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
        border-bottom: 2px solid #9a3412;
    }
    .ovg-table thead th:hover {
        background: #ea580c;
    }
    .ovg-table thead th.num,
    .ovg-table tbody td.num,
    .ovg-table tfoot td.num {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    .ovg-table tbody td {
        padding: 6px 8px !important;
        border-bottom: 1px solid #ffedd5;
        white-space: nowrap;
        vertical-align: middle !important;
    }
    .ovg-table tbody tr:nth-child(even) td {
        background: #fafaf9;
    }
    .ovg-table tbody tr:hover td {
        background: #fff7ed !important;
        cursor: pointer;
    }
    .ovg-table tbody tr.ovg-row-active td {
        background: #ffedd5 !important;
        font-weight: 600;
    }
    .ovg-table tfoot td {
        position: sticky;
        bottom: 0;
        z-index: 9;
        background: #fff7ed !important;
        color: #9a3412;
        font-weight: 700;
        padding: 8px 8px !important;
        border-top: 2px solid #ea580c !important;
        white-space: nowrap;
        cursor: pointer;
    }
    .ovg-table tfoot tr.ovg-row-active td {
        background: #fed7aa !important;
    }
    .ovg-val-pos {
        color: #15803d;
        font-weight: 600;
    }
    .ovg-val-neg {
        color: #b91c1c;
        font-weight: 700;
    }
    .ovg-col-extra {
        display: none;
    }
    .ovg-show-extra .ovg-col-extra {
        display: table-cell;
    }

    /* Pestaña 2: Resultados por Meses */
    .ovg-years-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 10px 14px;
        background: #fffbf5;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        margin-bottom: 12px;
    }
    .ovg-year-checks {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .ovg-year-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border: 1px solid #fed7aa;
        border-radius: 5px;
        background: #ffffff;
        font-size: 12.5px;
        font-weight: 600;
        color: #44403c;
        cursor: pointer;
        margin: 0;
    }
    .ovg-year-pill input {
        margin: 0;
        accent-color: #ea580c;
    }
    .ovg-legend {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 12.5px;
        font-weight: 600;
    }
    .ovg-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .ovg-legend-swatch {
        width: 14px;
        height: 14px;
        border-radius: 3px;
        display: inline-block;
    }
    .ovg-chart-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 12px;
        overflow-x: auto;
        margin-bottom: 14px;
    }

    /* Pestaña 3: Mapa */
    .ovg-map-grid {
        display: grid;
        grid-template-columns: 1fr 310px;
        gap: 14px;
    }
    @media (max-width: 992px) {
        .ovg-map-grid {
            grid-template-columns: 1fr;
        }
    }
    #ovg-leaflet-map {
        height: 500px;
        width: 100%;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        background: #f8fafc;
        z-index: 1;
    }
    .ovg-map-sidebar {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        background: #fffbf5;
        padding: 10px;
        max-height: 500px;
        overflow-y: auto;
    }
    .ovg-map-item {
        background: #ffffff;
        border: 1px solid #ffedd5;
        border-radius: 6px;
        padding: 8px 10px;
        margin-bottom: 7px;
        cursor: pointer;
        transition: border-color 0.12s ease, background 0.12s ease;
    }
    .ovg-map-item:hover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .ovg-map-item-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
    }
    .ovg-map-item-addr {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    /* Tooltip flotante SVG */
    #ovg-svg-tooltip {
        position: fixed;
        pointer-events: none;
        z-index: 9999;
        background: rgba(28, 25, 23, 0.94);
        color: #ffffff;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 12px;
        line-height: 1.4;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        display: none;
        max-width: 280px;
    }
</style>

<div class="ovg-container" id="bodyContent">

    <!-- Cabecera principal -->
    <div class="ovg-header">
        <h2 class="ovg-title">
            <span>Proyectos <span class="glyphicon glyphicon-menu-right"></span> Visor Global de Proyectos</span>
        </h2>

        <div class="ovg-actions">
            <button type="button" id="btn-ovg-actualizar" class="btn btn-custom btn-custom-blue" title="Volver a ejecutar la selección marcada (BTREP)">
                <i class="glyphicon glyphicon-refresh"></i> Actualizar
            </button>
            <button type="button" id="btn-ovg-exportar-csv" class="btn btn-custom btn-custom-blue" title="Exportar tabla de proyectos a CSV/Excel">
                <i class="glyphicon glyphicon-download-alt"></i> Exportar CSV
            </button>
            <button type="button" id="btn-ovg-mapa-web" class="btn btn-custom btn-custom-blue" title="Abrir Mapa Web en una nueva ventana (BTMAP)">
                <i class="glyphicon glyphicon-globe"></i> Ver Mapa Web
            </button>
            <button type="button" class="btn btn-custom ayuda-formulario" data-toggle="modal" data-target="#modal-ovg-ayuda" title="Guía del Visor Global de Proyectos">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda
            </button>
        </div>
    </div>

    <!-- Barra de filtros superiores (R1 + Filtro Entidad + Banner Fechas TXTEST) -->
    <div class="ovg-filter-bar">
        <div style="display:flex; align-items:center; flex-wrap:wrap; gap:10px;">
            <div class="ovg-radio-group" id="ovg-radio-modo" title="Mostrar proyectos, proyectos por cliente o proyectos por industrial (Crédito Industriales)">
                <label class="ovg-radio-pill active" data-modo="proyectos">
                    <input type="radio" name="ovg_modo" value="proyectos" checked>
                    <i class="glyphicon glyphicon-folder-open"></i> Proyectos
                </label>
                <label class="ovg-radio-pill" data-modo="clientes">
                    <input type="radio" name="ovg_modo" value="clientes">
                    <i class="glyphicon glyphicon-user"></i> Proyectos / Cliente
                </label>
                <label class="ovg-radio-pill" data-modo="industriales">
                    <input type="radio" name="ovg_modo" value="industriales">
                    <i class="glyphicon glyphicon-briefcase"></i> Proyectos / Industrial
                </label>
            </div>

            <!-- Botones de selección contextual usando #formulario-busqueda -->
            <div class="ovg-entity-filter">
                <button type="button" id="btn-ovg-add-obra" class="btn btn-default btn-sm buscar-clave-ajena" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="obras" data-entidad-e="ovg_sel_obra" data-campos-mostrar="id,OB_DENO,OB_EST,OB_FINI,OB_NETO" data-campos-clave-ajena="" data-campos-cabecera="Código, Denominación Obra, Estado, F. Inicio, Previsto">
                    <i class="glyphicon glyphicon-filter"></i> Filtrar Obra
                </button>
                <button type="button" id="btn-ovg-add-cliente" class="btn btn-default btn-sm buscar-clave-ajena" style="display:none;" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-entidad-e="ovg_sel_cliente" data-campos-mostrar="id,CL_DENO,CL_POB,CL_NIF" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Cliente, Población, NIF/CIF">
                    <i class="glyphicon glyphicon-search"></i> Seleccionar Cliente
                </button>
                <button type="button" id="btn-ovg-add-industrial" class="btn btn-default btn-sm buscar-clave-ajena" style="display:none;" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-entidad-e="ovg_sel_industrial" data-campos-mostrar="id,PR_DENO,PR_POB,PR_NIF" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Industrial/Proveedor, Población, NIF/CIF">
                    <i class="glyphicon glyphicon-search"></i> Seleccionar Industrial
                </button>
                <div id="ovg-active-chips" style="display:flex; align-items:center; flex-wrap:wrap; gap:5px;"></div>
            </div>
        </div>

        <!-- Banner TXTEST (Click para abrir modal Cambio de Fechas D1) -->
        <button type="button" id="btn-ovg-fechas" class="ovg-date-banner" data-toggle="modal" data-target="#modal-ovg-fechas" title="Haz clic para cambiar las fechas y el estado de selección">
            <i class="glyphicon glyphicon-calendar"></i>
            <span id="lbl-ovg-leyenda">Proyectos - Ejecución · Fecha: {{ $fechaInicio }} - {{ $fechaFin }}</span>
            <i class="glyphicon glyphicon-edit" style="opacity:0.85;"></i>
        </button>
    </div>

    <!-- Alertas -->
    <div id="alert-ovg-error" class="alert alert-danger" style="display:none;"></div>
    <div id="alert-ovg-trabajadores" class="alert alert-warning" style="display:none;"></div>

    <!-- Pestañas TBG -->
    <ul id="ovg-tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
        <li class="active">
            <a href="#tab-ovg-proyectos" data-toggle="tab"><i class="glyphicon glyphicon-th-list"></i> 1. Proyectos <span id="badge-ovg-count" class="badge" style="background:#ea580c; margin-left:4px;">0</span></a>
        </li>
        <li>
            <a href="#tab-ovg-meses" data-toggle="tab"><i class="glyphicon glyphicon-stats"></i> 2. Resultados por Meses</a>
        </li>
        <li>
            <a href="#tab-ovg-mapa" data-toggle="tab"><i class="glyphicon glyphicon-map-marker"></i> 3. Mapa de Obras <span id="badge-ovg-mapa" class="badge" style="background:#78716c; margin-left:4px;">0</span></a>
        </li>
    </ul>

    <div class="tab-content clearfix">
        <!-- TAB 1: Proyectos (PN11) -->
        <div id="tab-ovg-proyectos" class="tab-pane active ovg-tab-panel">
            <div class="ovg-loading-overlay" id="ovg-loader">
                <div class="ovg-spinner"></div>
                <strong style="color:#9a3412;">Calculando indicadores y datos de proyectos desde gsBase...</strong>
            </div>

            <!-- Indicador de ámbito actual de los KPIs -->
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
                <span class="ovg-scope-badge" id="lbl-ovg-scope">
                    <i class="glyphicon glyphicon-eye-open"></i> Indicadores calculados sobre: <strong>Todos los proyectos (Totales)</strong>
                </span>
                <small style="color:#78716c;">Haz clic en cualquier fila de proyecto para inspeccionar sus KPIs y distribución de gastos; clic en <strong>Totales</strong> para volver a la vista global.</small>
            </div>

            <!-- 4 KPIs Circulares (SV1, SV2, SV3, SV5) + Distribución de Gastos (SV6) -->
            <div class="ovg-kpi-strip">
                <div class="ovg-kpi-card" title="Total Certificado / Total Previsto: % de Avance de Obra o Total de proyectos.">
                    <div id="kpi-completado"></div>
                    <div class="ovg-kpi-caption">Completado</div>
                    <div class="ovg-kpi-sub" id="kpi-completado-sub">Certificado / Previsto</div>
                </div>

                <div class="ovg-kpi-card" title="% Margen Bruto sobre Coste: ((Venta Prevista - Coste Proyecto) / Coste Proyecto) × 100.">
                    <div id="kpi-margen"></div>
                    <div class="ovg-kpi-caption">Margen</div>
                    <div class="ovg-kpi-sub" id="kpi-margen-sub">Sobre Coste Proyecto</div>
                </div>

                <div class="ovg-kpi-card" title="Índice de Rendimiento del Coste (CPI): ((Certificado - Costes Ejecutados) / Certificado) × 100.">
                    <div id="kpi-cpi"></div>
                    <div class="ovg-kpi-caption">CPI</div>
                    <div class="ovg-kpi-sub" id="kpi-cpi-sub">Rendimiento s/ Certificado</div>
                </div>

                <div class="ovg-kpi-card" title="Total de Estudios/Presupuestos Aceptados (AC) / Total Estudios Confeccionados en el periodo.">
                    <div id="kpi-tasa"></div>
                    <div class="ovg-kpi-caption">Tasa Éxito Estudios</div>
                    <div class="ovg-kpi-sub" id="kpi-tasa-sub">0 / 0 estudios</div>
                </div>

                <div class="ovg-dist-card">
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                        <span style="font-size:12px; font-weight:700; color:#9a3412;">
                            <i class="glyphicon glyphicon-stats"></i> Distribución de Gastos
                        </span>
                        <div class="btn-group btn-group-xs">
                            <button type="button" class="btn btn-default active btn-dist-mode" data-unit="pct">%</button>
                            <button type="button" class="btn btn-default btn-dist-mode" data-unit="eur">€</button>
                        </div>
                    </div>
                    <div id="chart-ovg-distribucion" style="width:100%; min-height:132px;"></div>
                </div>
            </div>

            <!-- Herramientas de tabla -->
            <div class="ovg-table-tools">
                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <div class="input-group input-group-sm" style="width:280px;">
                        <span class="input-group-addon" style="background:#fff7ed; border-color:#fdba74; color:#c2410c;"><i class="glyphicon glyphicon-search"></i></span>
                        <input type="text" id="ovg-table-search" class="form-control" placeholder="Filtrar tabla por código, obra, jefe..." autocomplete="off">
                    </div>
                    <label style="margin:0; font-size:12px; font-weight:600; color:#57534e; cursor:pointer;">
                        <input type="checkbox" id="chk-ovg-extra-cols" style="margin-right:4px; accent-color:#ea580c;">
                        Mostrar columnas ocultas (Fecha, Dto. Proyecto, Jefe Obra)
                    </label>
                </div>
                <div style="font-size:12px; color:#57534e;">
                    <span id="lbl-ovg-resumen-filas">0 proyectos</span>
                </div>
            </div>

            <!-- Tabla L1 de Proyectos -->
            <div class="ovg-table-wrap">
                <table class="table table-hover ovg-table" id="tabla-ovg-l1">
                    <thead>
                        <tr>
                            <th data-sort="codigo">Código</th>
                            <th data-sort="denominacion">Denominación</th>
                            <th data-sort="fecha_iso" class="ovg-col-extra">Fecha</th>
                            <th data-sort="fecha_inicio_iso">Fecha Inicio</th>
                            <th data-sort="fecha_fin_iso">Fecha Fin</th>
                            <th data-sort="previsto" class="num">Previsto</th>
                            <th data-sort="certificado" class="num">Certificado</th>
                            <th data-sort="dto_proyecto" class="num ovg-col-extra">Dto. Proyecto</th>
                            <th data-sort="pendiente_certificar" class="num" title="Resta: PREVISTO - CERTIFICADO">Pendiente Certificar</th>
                            <th data-sort="costes_ejecutados" class="num">Costes Ejecutados</th>
                            <th data-sort="resultado_consolidado" class="num" title="Resta: CERTIFICADO + DTO - COSTES IMPUTADOS (Albaranes, Fras y Liquidación de Nóminas)">Resultado Consolidado</th>
                            <th data-sort="costes_provisionales" class="num">Costes Provisionales</th>
                            <th data-sort="resultado_previsto" class="num" title="Resta: PREVISTO - (COSTES IMPUTADOS + PEDIDOS y PARTES PROVISIONALES)">Resultado Previsto</th>
                            <th data-sort="credito_concedido" class="num">Crédito Concedido</th>
                            <th data-sort="credito_consumido" class="num">Crédito Consumido</th>
                            <th data-sort="jefe_obra" class="ovg-col-extra">Jefe Obra</th>
                            <th data-sort="coste_proyecto" class="num">Coste Proyecto</th>
                            <th data-sort="credito_disponible" class="num">Crédito Disponible</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-ovg-l1">
                        <tr>
                            <td colspan="18" class="text-center" style="padding:26px !important; color:#78716c;">Cargando proyectos...</td>
                        </tr>
                    </tbody>
                    <tfoot id="tfoot-ovg-l1"></tfoot>
                </table>
            </div>
        </div>

        <!-- TAB 2: Resultados por Meses (P22) -->
        <div id="tab-ovg-meses" class="tab-pane ovg-tab-panel">
            <div class="ovg-years-bar">
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <strong style="font-size:12.5px; color:#9a3412;"><i class="glyphicon glyphicon-calendar"></i> Años:</strong>
                    <div class="ovg-year-checks" id="ovg-year-checks"></div>
                </div>
                <div class="ovg-legend">
                    <span class="ovg-legend-item"><span class="ovg-legend-swatch" style="background:#3b82f6;"></span> Certificado Actual</span>
                    <span class="ovg-legend-item"><span class="ovg-legend-swatch" style="background:#22c55e;"></span> Costes Ejecutados</span>
                </div>
            </div>

            <div class="ovg-chart-box">
                <div id="chart-ovg-meses" style="min-height:310px;"></div>
            </div>

            <div class="ovg-table-wrap" style="max-height:260px;">
                <table class="table table-condensed ovg-table" id="tabla-ovg-meses">
                    <thead>
                        <tr>
                            <th>Periodo</th>
                            <th class="num">Certificado Actual (€)</th>
                            <th class="num">Costes Ejecutados (€)</th>
                            <th class="num">Resultado Mensual (€)</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-ovg-meses"></tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: Mapa de Obras (P11) -->
        <div id="tab-ovg-mapa" class="tab-pane ovg-tab-panel">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
                <span style="font-size:12.5px; color:#57534e;" id="lbl-ovg-mapa-estado">
                    Ubicación geográfica de los proyectos seleccionados (coordenadas GPS de ficha de obra o dirección postal).
                </span>
                <button type="button" id="btn-ovg-geocodificar" class="btn btn-xs btn-default" style="border-color:#fdba74; color:#9a3412; font-weight:600;">
                    <i class="glyphicon glyphicon-screenshot"></i> Geocodificar direcciones sin GPS
                </button>
            </div>

            <div class="ovg-map-grid">
                <div id="ovg-leaflet-map"></div>
                <div class="ovg-map-sidebar" id="ovg-map-sidebar">
                    <div style="color:#78716c; font-size:12px; padding:10px;">Sin ubicaciones cargadas.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inputs puente ocultos para #formulario-busqueda -->
    <input type="hidden" id="OVG_TMP_OB_ID" value="">
    <input type="hidden" id="OVG_TMP_OB_DENO" value="">
    <input type="hidden" id="OVG_TMP_CL_ID" value="">
    <input type="hidden" id="OVG_TMP_CL_DENO" value="">
    <input type="hidden" id="OVG_TMP_PR_ID" value="">
    <input type="hidden" id="OVG_TMP_PR_DENO" value="">

    <input type="hidden" data-entidad="ovg_sel_obra" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|OVG_TMP_OB_ID,OB_DENO|OVG_TMP_OB_DENO">
    <input type="hidden" data-entidad="ovg_sel_cliente" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|OVG_TMP_CL_ID,CL_DENO|OVG_TMP_CL_DENO">
    <input type="hidden" data-entidad="ovg_sel_industrial" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|OVG_TMP_PR_ID,PR_DENO|OVG_TMP_PR_DENO">

</div>

<!-- Tooltip flotante para gráficos SVG -->
<div id="ovg-svg-tooltip"></div>

<!-- Modal Cambio de Fechas y Estado (D1 en obras-visor-global.json) -->
<div id="modal-ovg-fechas" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="width:400px; max-width:94vw;">
        <div class="modal-content" style="border-top:3px solid #ea580c; border-radius:8px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1c1917 0%,#292524 60%,#431407 100%); color:#fff; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.85;">&times;</button>
                <h4 class="modal-title" style="color:#fff; font-weight:700; font-size:15px;">
                    <i class="glyphicon glyphicon-calendar" style="color:#fb923c;"></i> Cambio de Fechas y Estado
                </h4>
            </div>
            <div class="modal-body" style="background:#fffbf5;">
                <div class="form-group">
                    <label for="ovg_f_ini" style="font-size:12px; font-weight:600; color:#44403c;">Fecha Inicio (dd/mm/aaaa):</label>
                    <input type="text" id="ovg_f_ini" class="form-control ovg-datepicker" value="{{ $fechaInicio }}" placeholder="01/01/2026" autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="ovg_f_fin" style="font-size:12px; font-weight:600; color:#44403c;">Fecha Fin (dd/mm/aaaa):</label>
                    <input type="text" id="ovg_f_fin" class="form-control ovg-datepicker" value="{{ $fechaFin }}" placeholder="31/12/2026" autocomplete="off">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label for="ovg_estado" style="font-size:12px; font-weight:600; color:#44403c;">Estado de Proyectos:</label>
                    <select id="ovg_estado" class="form-control">
                        <option value="EJ" selected>En Ejecución (EJ)</option>
                        <option value="TODAS">Todos los estados</option>
                        <option value="FI">Finalizados (FI)</option>
                        <option value="PR">En Preparación (PR)</option>
                        <option value="PA">Paralizados (PA)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer" style="background:#faf8f6; border-top:1px solid #fed7aa;">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" id="btn-ovg-aplicar-fechas" class="btn btn-custom btn-custom-blue" style="float:none;">
                    <i class="glyphicon glyphicon-ok"></i> Aplicar Filtro
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ayuda del Visor Global (guía integrada de obras-visor-global_client.py) -->
<div id="modal-ovg-ayuda" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-top:3px solid #ea580c; border-radius:8px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1c1917 0%,#292524 60%,#431407 100%); color:#fff; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.85;">&times;</button>
                <h4 class="modal-title" style="color:#fff; font-weight:700;">
                    <i class="glyphicon glyphicon-info-sign" style="color:#fb923c;"></i> Guía del Visor Global de Proyectos
                </h4>
            </div>
            <div class="modal-body" style="line-height:1.6; color:#334155;">
                <h4 style="color:#9a3412; font-weight:700; margin-top:0;">1. Introducción</h4>
                <p>El <strong>Visor Global de Proyectos</strong> ofrece una visión 360° del estado financiero y operativo de las obras: desde indicadores clave de rendimiento (KPIs) hasta resultados mensuales y geolocalización en mapa.</p>

                <h4 style="color:#9a3412; font-weight:700;">2. Filtros y Control de Periodo</h4>
                <ul>
                    <li><strong>Proyectos:</strong> Vista general de obras en ejecución (o filtradas por códigos de obra).</li>
                    <li><strong>Proyectos / Cliente:</strong> Agrupa y filtra las obras pertenecientes a uno o varios clientes seleccionados.</li>
                    <li><strong>Proyectos / Industrial:</strong> Muestra proyectos en los que intervienen proveedores con crédito industrial registrado.</li>
                    <li><strong>Selector de Fechas y Estado:</strong> Pulsa sobre el banner naranja superior para modificar el rango temporal y el estado de obra.</li>
                </ul>

                <h4 style="color:#9a3412; font-weight:700;">3. Indicadores Clave de Rendimiento (KPIs)</h4>
                <ul>
                    <li><strong>% Completado:</strong> <code>(Certificado / Previsto) × 100</code>. Progreso económico medio de las obras.</li>
                    <li><strong>% Margen:</strong> <code>((Previsto - Coste Proyecto) / Coste Proyecto) × 100</code>. Rentabilidad prevista sobre coste.</li>
                    <li><strong>CPI:</strong> <code>((Certificado - Costes Ejecutados) / Certificado) × 100</code>. Rendimiento real sobre lo certificado.</li>
                    <li><strong>Tasa Éxito Estudios:</strong> Porcentaje de presupuestos aceptados (<code>AC</code>) frente al total confeccionado en el periodo.</li>
                </ul>

                <h4 style="color:#9a3412; font-weight:700;">4. Fórmulas Financieras de la Tabla</h4>
                <ul>
                    <li><strong>Pendiente Certificar:</strong> <code>Previsto - Certificado</code></li>
                    <li><strong>Resultado Consolidado:</strong> <code>Certificado + Dto. Proyecto - Costes Ejecutados</code></li>
                    <li><strong>Resultado Previsto:</strong> <code>Previsto - (Costes Ejecutados + Costes Provisionales)</code></li>
                    <li><strong>Crédito Disponible:</strong> <code>Crédito Concedido - Crédito Consumido</code></li>
                </ul>
            </div>
            <div class="modal-footer" style="background:#faf8f6; border-top:1px solid #fed7aa;">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    var OVG_MESES = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    var OVG_DIST_COLORS = ['#ea580c', '#2563eb', '#16a34a', '#d97706', '#7c3aed', '#64748b'];

    var ovgState = {
        modo: 'proyectos',
        estado: 'EJ',
        fechaInicio: @json($fechaInicio),
        fechaFin: @json($fechaFin),
        filtros: {
            proyectos: [],    // [{id, label}]
            clientes: [],     // [{id, label}]
            industriales: []  // [{id, label}]
        },
        proyectos: [],
        totales: null,
        tasaExito: { porcentaje: 0, aceptados: 0, total: 0 },
        repartoGlobal: { labels: [], porcentajes: [], importes: [], total: 0 },
        repartoActual: { labels: [], porcentajes: [], importes: [], total: 0 },
        distUnit: 'pct',
        mensual: {},
        aniosActivos: [],
        ubicaciones: [],
        sortCol: 'codigo',
        sortAsc: true,
        selectedCodigo: null, // null = Totales
        busquedaTipoPendiente: null
    };

    var ovgLeafletMap = null;
    var ovgMarkersLayer = null;
    var ovgMarkersByCod = {};

    function ovgEsc(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function ovgFmtEur(num) {
        var n = parseFloat(num);
        if (isNaN(n)) n = 0;
        return n.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    }

    function ovgFmtNum(num) {
        var n = parseFloat(num);
        if (isNaN(n)) n = 0;
        return n.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function ovgShowTooltip(evt, html) {
        var $t = $('#ovg-svg-tooltip');
        $t.html(html).show();
        var x = evt.clientX + 14;
        var y = evt.clientY - 12;
        if (x + $t.outerWidth() > window.innerWidth - 10) x = evt.clientX - $t.outerWidth() - 14;
        if (y + $t.outerHeight() > window.innerHeight - 10) y = window.innerHeight - $t.outerHeight() - 10;
        $t.css({ left: x + 'px', top: Math.max(8, y) + 'px' });
    }

    function ovgHideTooltip() {
        $('#ovg-svg-tooltip').hide();
    }

    /* ---------------- Render KPI Circular SVG (fiel a CircularProgressPanel) ---------------- */
    function renderCircularKpi(containerId, percentage, defaultColor) {
        var val = parseFloat(percentage);
        if (isNaN(val)) val = 0;

        var strokeColor = defaultColor || '#0284c7';
        if (val > 100.1) strokeColor = '#16a34a';
        else if (val < 0) strokeColor = '#dc2626';

        var clamped = Math.max(0, Math.min(100, Math.abs(val)));
        var r = 44;
        var circ = 2 * Math.PI * r;
        var dashOffset = circ * (1 - clamped / 100);
        var labelTxt = Math.round(val) + '%';
        if (Math.abs(val) < 100 && Math.abs(val) !== Math.round(val)) {
            labelTxt = val.toFixed(1) + '%';
        }

        var svg = '<svg width="112" height="112" viewBox="0 0 112 112">' +
            '<circle cx="56" cy="56" r="' + r + '" fill="none" stroke="#ffedd5" stroke-width="10" />' +
            '<circle cx="56" cy="56" r="' + r + '" fill="none" stroke="' + strokeColor + '" stroke-width="10" ' +
            'stroke-linecap="round" stroke-dasharray="' + circ.toFixed(2) + '" stroke-dashoffset="' + dashOffset.toFixed(2) + '" ' +
            'transform="rotate(-90 56 56)" style="transition:stroke-dashoffset 0.35s ease;" />' +
            '<text x="56" y="61" text-anchor="middle" font-size="20" font-weight="800" fill="#1e293b">' + ovgEsc(labelTxt) + '</text>' +
            '</svg>';

        $('#' + containerId).html(svg);
    }

    /* ---------------- Render Gráfico de Barras Distribución de Gastos (SV6) ---------------- */
    function renderDistribucionGastos(rep) {
        ovgState.repartoActual = rep || { labels: ['M. Obra', 'Materiales', 'Subcontrata', 'Alquiler', 'Auxiliar', 'Otros'], porcentajes: [0,0,0,0,0,0], importes: [0,0,0,0,0,0], total: 0 };
        var labels = ovgState.repartoActual.labels || [];
        var pcts = ovgState.repartoActual.porcentajes || [];
        var imps = ovgState.repartoActual.importes || [];
        var useEur = ovgState.distUnit === 'eur';
        var vals = useEur ? imps : pcts;

        var maxVal = 0;
        for (var i = 0; i < vals.length; i++) {
            if (vals[i] > maxVal) maxVal = vals[i];
        }
        if (maxVal <= 0) maxVal = useEur ? 100 : 100;
        else maxVal = useEur ? maxVal * 1.18 : Math.min(100, Math.ceil((maxVal * 1.15) / 10) * 10);

        var w = 390, h = 138;
        var padL = 36, padR = 10, padT = 16, padB = 26;
        var cw = w - padL - padR, ch = h - padT - padB;
        var n = labels.length || 6;
        var slot = cw / n;
        var barW = slot * 0.58;

        var svg = '<svg viewBox="0 0 ' + w + ' ' + h + '" style="width:100%; height:138px; display:block;">';
        // Rejilla
        for (var g = 0; g <= 4; g++) {
            var gy = padT + ch - (ch * g / 4);
            var gv = maxVal * g / 4;
            svg += '<line x1="' + padL + '" y1="' + gy.toFixed(1) + '" x2="' + (w - padR) + '" y2="' + gy.toFixed(1) + '" stroke="#f1f5f9" stroke-width="1" />';
            var tickTxt = useEur ? (gv >= 1000 ? (gv / 1000).toFixed(0) + 'k' : gv.toFixed(0)) : (gv.toFixed(0) + '%');
            svg += '<text x="' + (padL - 4) + '" y="' + (gy + 3).toFixed(1) + '" text-anchor="end" font-size="9" fill="#94a3b8">' + tickTxt + '</text>';
        }

        for (var idx = 0; idx < n; idx++) {
            var v = parseFloat(vals[idx]) || 0;
            var bh = maxVal > 0 ? Math.max(0, (v / maxVal) * ch) : 0;
            var bx = padL + idx * slot + (slot - barW) / 2;
            var by = padT + ch - bh;
            var col = OVG_DIST_COLORS[idx % OVG_DIST_COLORS.length];
            var valTop = useEur ? (v >= 1000 ? (v / 1000).toFixed(1) + 'k' : v.toFixed(0)) : (v.toFixed(1) + '%');

            svg += '<rect class="ovg-dist-bar" data-idx="' + idx + '" x="' + bx.toFixed(1) + '" y="' + by.toFixed(1) + '" width="' + barW.toFixed(1) + '" height="' + bh.toFixed(1) + '" rx="3" fill="' + col + '" style="cursor:pointer;" />';
            if (v > 0) {
                svg += '<text x="' + (bx + barW / 2).toFixed(1) + '" y="' + Math.max(10, by - 3).toFixed(1) + '" text-anchor="middle" font-size="9" font-weight="700" fill="#334155">' + valTop + '</text>';
            }
            svg += '<text x="' + (bx + barW / 2).toFixed(1) + '" y="' + (h - 8) + '" text-anchor="middle" font-size="9.5" font-weight="600" fill="#44403c">' + ovgEsc(labels[idx]) + '</text>';
        }
        svg += '</svg>';

        $('#chart-ovg-distribucion').html(svg);
        $('#chart-ovg-distribucion .ovg-dist-bar').on('mousemove', function (e) {
            var idx = parseInt($(this).data('idx'), 10);
            ovgShowTooltip(e, '<strong>' + ovgEsc(labels[idx]) + '</strong><br>Porcentaje: ' + (pcts[idx] || 0).toFixed(2) + '%<br>Coste Previsto: ' + ovgFmtEur(imps[idx] || 0));
        }).on('mouseleave', ovgHideTooltip);
    }

    /* ---------------- Actualizar KPIs según obra o totales (fiel a a_click) ---------------- */
    function actualizarKpisDesdeRegistro(reg, etiquetaAmbito) {
        var previsto = parseFloat(reg.previsto) || 0;
        var certificado = parseFloat(reg.certificado) || 0;
        var ejecutado = parseFloat(reg.costes_ejecutados) || 0;
        var costeProy = parseFloat(reg.coste_proyecto) || 0;

        var pctCompletado = previsto !== 0 ? (certificado / previsto) * 100 : 0;
        var pctMargen = costeProy !== 0 ? ((previsto - costeProy) / costeProy) * 100 : 0;
        var pctCpi = certificado !== 0 ? ((certificado - ejecutado) / certificado) * 100 : 0;

        renderCircularKpi('kpi-completado', pctCompletado, '#0284c7');
        renderCircularKpi('kpi-margen', pctMargen, '#ea580c');
        renderCircularKpi('kpi-cpi', pctCpi, '#16a34a');
        renderCircularKpi('kpi-tasa', ovgState.tasaExito.porcentaje || 0, '#7c3aed');

        $('#kpi-completado-sub').text(ovgFmtEur(certificado) + ' / ' + ovgFmtEur(previsto));
        $('#kpi-margen-sub').text('Coste: ' + ovgFmtEur(costeProy));
        $('#kpi-cpi-sub').text('Ejec.: ' + ovgFmtEur(ejecutado));
        $('#kpi-tasa-sub').text((ovgState.tasaExito.aceptados || 0) + ' / ' + (ovgState.tasaExito.total || 0) + ' estudios');

        $('#lbl-ovg-scope').html('<i class="glyphicon glyphicon-eye-open"></i> Indicadores calculados sobre: <strong>' + ovgEsc(etiquetaAmbito) + '</strong>');
    }

    /* ---------------- Tabla L1 de Proyectos ---------------- */
    function renderTablaProyectos() {
        var q = ($('#ovg-table-search').val() || '').trim().toLowerCase();
        var lista = ovgState.proyectos.slice();

        if (q !== '') {
            lista = lista.filter(function (p) {
                return (p.codigo || '').toLowerCase().indexOf(q) !== -1 ||
                       (p.denominacion || '').toLowerCase().indexOf(q) !== -1 ||
                       (p.jefe_obra || '').toLowerCase().indexOf(q) !== -1 ||
                       (p.cliente || '').toLowerCase().indexOf(q) !== -1;
            });
        }

        // Ordenar manteniendo Totales aparte en tfoot (fiel a al_ordenar_lista)
        var col = ovgState.sortCol;
        var asc = ovgState.sortAsc ? 1 : -1;
        lista.sort(function (a, b) {
            var va = a[col], vb = b[col];
            if (typeof va === 'number' && typeof vb === 'number') {
                return (va - vb) * asc;
            }
            return String(va || '').localeCompare(String(vb || ''), 'es', { numeric: true }) * asc;
        });

        var $tb = $('#tbody-ovg-l1').empty();
        if (!lista.length) {
            $tb.html('<tr><td colspan="18" class="text-center" style="padding:26px !important; color:#78716c;">No se encontraron proyectos para los filtros seleccionados.</td></tr>');
        } else {
            var html = '';
            for (var i = 0; i < lista.length; i++) {
                var p = lista[i];
                var activeCls = (ovgState.selectedCodigo === p.codigo) ? ' ovg-row-active' : '';
                var clsCons = p.resultado_consolidado < 0 ? 'ovg-val-neg' : (p.resultado_consolidado > 0 ? 'ovg-val-pos' : '');
                var clsPrev = p.resultado_previsto < 0 ? 'ovg-val-neg' : (p.resultado_previsto > 0 ? 'ovg-val-pos' : '');
                var clsDisp = p.credito_disponible < 0 ? 'ovg-val-neg' : '';

                html += '<tr data-codigo="' + ovgEsc(p.codigo) + '" class="' + activeCls + '">' +
                    '<td><strong>' + ovgEsc(p.codigo) + '</strong></td>' +
                    '<td title="' + ovgEsc(p.denominacion) + '">' + ovgEsc(p.denominacion) + '</td>' +
                    '<td class="ovg-col-extra">' + ovgEsc(p.fecha) + '</td>' +
                    '<td>' + ovgEsc(p.fecha_inicio) + '</td>' +
                    '<td>' + ovgEsc(p.fecha_fin) + '</td>' +
                    '<td class="num">' + ovgFmtNum(p.previsto) + '</td>' +
                    '<td class="num">' + ovgFmtNum(p.certificado) + '</td>' +
                    '<td class="num ovg-col-extra">' + ovgFmtNum(p.dto_proyecto) + '</td>' +
                    '<td class="num">' + ovgFmtNum(p.pendiente_certificar) + '</td>' +
                    '<td class="num">' + ovgFmtNum(p.costes_ejecutados) + '</td>' +
                    '<td class="num ' + clsCons + '">' + ovgFmtNum(p.resultado_consolidado) + '</td>' +
                    '<td class="num">' + ovgFmtNum(p.costes_provisionales) + '</td>' +
                    '<td class="num ' + clsPrev + '">' + ovgFmtNum(p.resultado_previsto) + '</td>' +
                    '<td class="num">' + ovgFmtNum(p.credito_concedido) + '</td>' +
                    '<td class="num">' + ovgFmtNum(p.credito_consumido) + '</td>' +
                    '<td class="ovg-col-extra">' + ovgEsc(p.jefe_obra) + '</td>' +
                    '<td class="num">' + ovgFmtNum(p.coste_proyecto) + '</td>' +
                    '<td class="num ' + clsDisp + '">' + ovgFmtNum(p.credito_disponible) + '</td>' +
                    '</tr>';
            }
            $tb.html(html);
        }

        // Fila Totales fija al pie
        var t = ovgState.totales;
        if (t) {
            var totActiveCls = (ovgState.selectedCodigo === null) ? 'ovg-row-active' : '';
            var tConsCls = t.resultado_consolidado < 0 ? 'ovg-val-neg' : 'ovg-val-pos';
            var tPrevCls = t.resultado_previsto < 0 ? 'ovg-val-neg' : 'ovg-val-pos';
            $('#tfoot-ovg-l1').html(
                '<tr class="' + totActiveCls + '" id="row-ovg-totales" title="Haz clic para ver indicadores globales de todos los proyectos">' +
                '<td>TOTAL</td>' +
                '<td>Totales (' + ovgState.proyectos.length + ' obras)</td>' +
                '<td class="ovg-col-extra"></td>' +
                '<td></td>' +
                '<td></td>' +
                '<td class="num">' + ovgFmtNum(t.previsto) + '</td>' +
                '<td class="num">' + ovgFmtNum(t.certificado) + '</td>' +
                '<td class="num ovg-col-extra">' + ovgFmtNum(t.dto_proyecto) + '</td>' +
                '<td class="num">' + ovgFmtNum(t.pendiente_certificar) + '</td>' +
                '<td class="num">' + ovgFmtNum(t.costes_ejecutados) + '</td>' +
                '<td class="num ' + tConsCls + '">' + ovgFmtNum(t.resultado_consolidado) + '</td>' +
                '<td class="num">' + ovgFmtNum(t.costes_provisionales) + '</td>' +
                '<td class="num ' + tPrevCls + '">' + ovgFmtNum(t.resultado_previsto) + '</td>' +
                '<td class="num">' + ovgFmtNum(t.credito_concedido) + '</td>' +
                '<td class="num">' + ovgFmtNum(t.credito_consumido) + '</td>' +
                '<td class="ovg-col-extra"></td>' +
                '<td class="num">' + ovgFmtNum(t.coste_proyecto) + '</td>' +
                '<td class="num">' + ovgFmtNum(t.credito_disponible) + '</td>' +
                '</tr>'
            );
        } else {
            $('#tfoot-ovg-l1').empty();
        }

        $('#badge-ovg-count').text(ovgState.proyectos.length);
        $('#lbl-ovg-resumen-filas').text('Mostrando ' + lista.length + ' de ' + ovgState.proyectos.length + ' proyectos');
    }

    /* ---------------- Pestaña 2: Resultados por Meses (P22) ---------------- */
    function inicializarAniosMensuales() {
        var anios = Object.keys(ovgState.mensual || {}).sort();
        ovgState.aniosActivos = anios.slice();
        var $box = $('#ovg-year-checks').empty();

        if (!anios.length) {
            $box.html('<span style="font-size:12px; color:#78716c;">Sin datos mensuales en el periodo seleccionado.</span>');
            renderGraficoMensual();
            return;
        }

        anios.forEach(function (anio) {
            $box.append(
                '<label class="ovg-year-pill">' +
                '<input type="checkbox" class="chk-ovg-year" value="' + ovgEsc(anio) + '" checked> ' +
                ovgEsc(anio) +
                '</label>'
            );
        });
        renderGraficoMensual();
    }

    function renderGraficoMensual() {
        var anios = ovgState.aniosActivos.slice().sort();
        var puntos = [];

        anios.forEach(function (anio) {
            var s = ovgState.mensual[anio];
            if (!s) return;
            for (var m = 0; m < 12; m++) {
                puntos.push({
                    label: OVG_MESES[m] + ' ' + anio,
                    shortLabel: OVG_MESES[m] + '\'' + String(anio).slice(-2),
                    cert: parseFloat(s.certificado[m]) || 0,
                    cost: parseFloat(s.costes[m]) || 0,
                    res: parseFloat(s.resultado[m]) || 0
                });
            }
        });

        var $tb = $('#tbody-ovg-meses').empty();
        if (!puntos.length) {
            $('#chart-ovg-meses').html('<div class="text-center" style="padding:80px 10px; color:#78716c;">Active al menos un año con proyectos para visualizar la gráfica mensual.</div>');
            return;
        }

        var maxVal = 0;
        var tbodyHtml = '';
        puntos.forEach(function (pt) {
            if (pt.cert > maxVal) maxVal = pt.cert;
            if (pt.cost > maxVal) maxVal = pt.cost;
            if (pt.cert !== 0 || pt.cost !== 0 || pt.res !== 0) {
                var rCls = pt.res < 0 ? 'ovg-val-neg' : (pt.res > 0 ? 'ovg-val-pos' : '');
                tbodyHtml += '<tr>' +
                    '<td><strong>' + ovgEsc(pt.label) + '</strong></td>' +
                    '<td class="num">' + ovgFmtEur(pt.cert) + '</td>' +
                    '<td class="num">' + ovgFmtEur(pt.cost) + '</td>' +
                    '<td class="num ' + rCls + '">' + ovgFmtEur(pt.res) + '</td>' +
                    '</tr>';
            }
        });
        $tb.html(tbodyHtml || '<tr><td colspan="4" class="text-center" style="color:#78716c;">Todos los meses seleccionados tienen importe 0,00 €.</td></tr>');

        if (maxVal <= 0) maxVal = 1000;
        else maxVal = maxVal * 1.12;

        var slotW = Math.max(46, Math.floor(960 / Math.max(12, puntos.length)));
        var padL = 74, padR = 20, padT = 22, padB = 46;
        var cw = puntos.length * slotW;
        var w = padL + cw + padR;
        var h = 320;
        var ch = h - padT - padB;
        var barW = Math.max(8, Math.floor(slotW * 0.34));

        var svg = '<svg width="' + w + '" height="' + h + '" style="display:block;">';
        // Rejilla Y
        for (var g = 0; g <= 5; g++) {
            var gy = padT + ch - (ch * g / 5);
            var gv = maxVal * g / 5;
            svg += '<line x1="' + padL + '" y1="' + gy.toFixed(1) + '" x2="' + (w - padR) + '" y2="' + gy.toFixed(1) + '" stroke="#e2e8f0" stroke-width="1" />';
            var yLbl = gv >= 1000 ? (gv / 1000).toFixed(0) + 'k €' : gv.toFixed(0) + ' €';
            svg += '<text x="' + (padL - 8) + '" y="' + (gy + 4).toFixed(1) + '" text-anchor="end" font-size="10.5" fill="#64748b">' + yLbl + '</text>';
        }

        puntos.forEach(function (pt, idx) {
            var cx = padL + idx * slotW + slotW / 2;
            var hCert = Math.max(0, (pt.cert / maxVal) * ch);
            var hCost = Math.max(0, (pt.cost / maxVal) * ch);

            svg += '<rect class="ovg-mes-bar" data-idx="' + idx + '" x="' + (cx - barW - 1).toFixed(1) + '" y="' + (padT + ch - hCert).toFixed(1) + '" width="' + barW + '" height="' + hCert.toFixed(1) + '" rx="2" fill="#3b82f6" style="cursor:pointer;" />';
            svg += '<rect class="ovg-mes-bar" data-idx="' + idx + '" x="' + (cx + 1).toFixed(1) + '" y="' + (padT + ch - hCost).toFixed(1) + '" width="' + barW + '" height="' + hCost.toFixed(1) + '" rx="2" fill="#22c55e" style="cursor:pointer;" />';

            svg += '<text x="' + cx.toFixed(1) + '" y="' + (padT + ch + 16) + '" text-anchor="middle" font-size="10" font-weight="600" fill="#44403c">' + ovgEsc(pt.shortLabel) + '</text>';
        });
        svg += '</svg>';

        $('#chart-ovg-meses').html(svg);
        $('#chart-ovg-meses .ovg-mes-bar').on('mousemove', function (e) {
            var pt = puntos[parseInt($(this).data('idx'), 10)];
            if (!pt) return;
            ovgShowTooltip(e, '<strong>' + ovgEsc(pt.label) + '</strong><br>' +
                '<span style="color:#93c5fd;">● Certificado:</span> ' + ovgFmtEur(pt.cert) + '<br>' +
                '<span style="color:#86efac;">● Costes Ejec.:</span> ' + ovgFmtEur(pt.cost) + '<br>' +
                '<span style="color:#fdba74;">● Resultado:</span> ' + ovgFmtEur(pt.res));
        }).on('mouseleave', ovgHideTooltip);
    }

    /* ---------------- Pestaña 3: Mapa de Obras (P11 + BTMAP) ---------------- */
    function initLeafletMapSiHaceFalta() {
        if (typeof L === 'undefined') {
            $('#ovg-leaflet-map').html('<div style="padding:30px; text-align:center; color:#78716c;">Mapa interactivo no disponible sin conexión a Leaflet CDN. Consulte el listado lateral de direcciones.</div>');
            return false;
        }
        if (!ovgLeafletMap) {
            ovgLeafletMap = L.map('ovg-leaflet-map').setView([40.0, -3.7], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(ovgLeafletMap);
            ovgMarkersLayer = L.layerGroup().addTo(ovgLeafletMap);
        }
        return true;
    }

    function obtenerCacheGeo() {
        try { return JSON.parse(localStorage.getItem('ovg_geo_cache') || '{}'); } catch (e) { return {}; }
    }
    function guardarCacheGeo(cache) {
        try { localStorage.setItem('ovg_geo_cache', JSON.stringify(cache)); } catch (e) {}
    }

    function renderMapaObras() {
        var ubics = ovgState.ubicaciones || [];
        $('#badge-ovg-mapa').text(ubics.length);

        var cache = obtenerCacheGeo();
        var conCoords = 0;
        var sinCoords = 0;

        // Aplicar caché de geocodificación si alguna obra no tenía lat/lon en OB_UBIC
        ubics.forEach(function (u) {
            if (u.lat === null || u.lon === null) {
                var key = [u.calle, u.numero, u.poblacion, u.provincia].join('|').toLowerCase();
                if (cache[key]) {
                    u.lat = cache[key].lat;
                    u.lon = cache[key].lon;
                }
            }
            if (u.lat !== null && u.lon !== null) conCoords++;
            else sinCoords++;
        });

        // Sidebar de ubicaciones
        var $sb = $('#ovg-map-sidebar').empty();
        if (!ubics.length) {
            $sb.html('<div style="color:#78716c; font-size:12px; padding:10px;">Ninguno de los proyectos seleccionados tiene dirección o coordenadas GPS registradas.</div>');
        } else {
            ubics.forEach(function (u) {
                var dir = [u.calle, u.numero, u.poblacion, u.provincia].filter(Boolean).join(', ');
                var badgeGps = (u.lat !== null && u.lon !== null)
                    ? '<span class="label label-success" style="font-size:10px;">GPS</span>'
                    : '<span class="label label-default" style="font-size:10px;">Sin GPS</span>';
                $sb.append(
                    '<div class="ovg-map-item" data-codigo="' + ovgEsc(u.codigo) + '">' +
                    '<div class="ovg-map-item-title">' + ovgEsc(u.codigo) + ' — ' + ovgEsc(u.nombre) + ' ' + badgeGps + '</div>' +
                    '<div class="ovg-map-item-addr">' + ovgEsc(dir || 'Sin dirección') + '</div>' +
                    '<div style="font-size:11px; color:#9a3412; margin-top:3px;">Previsto: <strong>' + ovgFmtEur(u.previsto) + '</strong></div>' +
                    '</div>'
                );
            });
        }

        $('#lbl-ovg-mapa-estado').html('Mostrando <strong>' + conCoords + '</strong> obras situadas en mapa' + (sinCoords > 0 ? ' (' + sinCoords + ' pendientes de geocodificación por dirección).' : '.'));

        if (!initLeafletMapSiHaceFalta()) return;

        ovgMarkersLayer.clearLayers();
        ovgMarkersByCod = {};
        var bounds = [];

        ubics.forEach(function (u) {
            if (u.lat !== null && u.lon !== null) {
                var dir = [u.calle, u.numero, u.poblacion, u.provincia].filter(Boolean).join(', ');
                var popup = '<strong>' + ovgEsc(u.codigo) + ' — ' + ovgEsc(u.nombre) + '</strong><br>' +
                    ovgEsc(dir) + '<br>' +
                    'Previsto: <strong>' + ovgFmtEur(u.previsto) + '</strong><br>' +
                    'Certificado: <strong>' + ovgFmtEur(u.certificado) + '</strong>';
                var mk = L.marker([u.lat, u.lon]).addTo(ovgMarkersLayer).bindPopup(popup);
                ovgMarkersByCod[u.codigo] = mk;
                bounds.push([u.lat, u.lon]);
            }
        });

        if (bounds.length > 0) {
            ovgLeafletMap.fitBounds(bounds, { padding: [36, 36], maxZoom: 13 });
        } else {
            ovgLeafletMap.setView([40.0, -3.7], 6);
        }
    }

    function geocodificarPendientes() {
        var pendientes = (ovgState.ubicaciones || []).filter(function (u) {
            return (u.lat === null || u.lon === null) && (u.calle || u.poblacion);
        });
        if (!pendientes.length) {
            $('#lbl-ovg-mapa-estado').text('Todas las obras con dirección ya están geolocalizadas.');
            return;
        }
        var cache = obtenerCacheGeo();
        var i = 0;
        var $btn = $('#btn-ovg-geocodificar').prop('disabled', true);

        function siguiente() {
            if (i >= pendientes.length) {
                $btn.prop('disabled', false);
                renderMapaObras();
                return;
            }
            var u = pendientes[i++];
            var query = [u.calle, u.numero, u.poblacion, u.provincia, 'Spain'].filter(Boolean).join(', ');
            $('#lbl-ovg-mapa-estado').text('Geocodificando (' + i + '/' + pendientes.length + '): ' + u.nombre + '...');
            $.ajax({
                url: 'https://nominatim.openstreetmap.org/search',
                data: { q: query, format: 'json', limit: 1 },
                dataType: 'json',
                timeout: 6000,
                success: function (data) {
                    if (Array.isArray(data) && data.length > 0) {
                        u.lat = parseFloat(data[0].lat);
                        u.lon = parseFloat(data[0].lon);
                        var key = [u.calle, u.numero, u.poblacion, u.provincia].join('|').toLowerCase();
                        cache[key] = { lat: u.lat, lon: u.lon };
                        guardarCacheGeo(cache);
                    }
                },
                complete: function () {
                    setTimeout(siguiente, 900);
                }
            });
        }
        siguiente();
    }

    function abrirMapaEnNuevaVentana() {
        var puntos = (ovgState.ubicaciones || []).filter(function (u) { return u.lat !== null && u.lon !== null; });
        var w = window.open('', '_blank');
        if (!w) return;
        var jsonPuntos = JSON.stringify(puntos);
        w.document.write(
            '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Mapa de Obras - Visor Global</title>' +
            '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />' +
            '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"><\/script>' +
            '<style>html,body,#map{height:100%;width:100%;margin:0;font-family:Arial,sans-serif;}</style></head><body>' +
            '<div id="map"></div><script>' +
            'var map=L.map("map").setView([40.0,-3.7],6);' +
            'L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(map);' +
            'var pts=' + jsonPuntos + ';var b=[];' +
            'pts.forEach(function(p){var m=L.marker([p.lat,p.lon]).addTo(map).bindPopup("<b>"+p.codigo+" — "+p.nombre+"</b><br>"+(p.calle||"")+" "+(p.poblacion||""));b.push([p.lat,p.lon]);});' +
            'if(b.length)map.fitBounds(b,{padding:[40,40],maxZoom:13});' +
            '<\/script></body></html>'
        );
        w.document.close();
    }

    /* ---------------- Filtros activos (chips) ---------------- */
    function renderChipsFiltro() {
        var $c = $('#ovg-active-chips').empty();
        var lista = ovgState.filtros[ovgState.modo] || [];
        lista.forEach(function (item, idx) {
            $c.append(
                '<span class="ovg-chip-tag">' +
                ovgEsc(item.id) + (item.label ? ' - ' + ovgEsc(item.label) : '') +
                ' <span class="ovg-chip-rm" data-idx="' + idx + '" title="Quitar filtro">&times;</span>' +
                '</span>'
            );
        });
    }

    function actualizarControlesModo() {
        $('#btn-ovg-add-obra').toggle(ovgState.modo === 'proyectos');
        $('#btn-ovg-add-cliente').toggle(ovgState.modo === 'clientes');
        $('#btn-ovg-add-industrial').toggle(ovgState.modo === 'industriales');
        renderChipsFiltro();
    }

    /* ---------------- Carga principal desde el servidor ---------------- */
    function cargarResumenVisorGlobal() {
        $('#alert-ovg-error').hide();
        $('#alert-ovg-trabajadores').hide();
        $('#ovg-loader').css('display', 'flex');

        $.ajax({
            url: '/obras-visor-global/resumen',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            data: {
                modo: ovgState.modo,
                estado: ovgState.estado,
                fecha_inicio: ovgState.fechaInicio,
                fecha_fin: ovgState.fechaFin,
                cod_obras: ovgState.filtros.proyectos.map(function (x) { return x.id; }),
                cod_clientes: ovgState.filtros.clientes.map(function (x) { return x.id; }),
                cod_industriales: ovgState.filtros.industriales.map(function (x) { return x.id; })
            },
            success: function (resp) {
                if (!resp || !resp.ok) {
                    $('#alert-ovg-error').text((resp && resp.error) || 'No se pudieron obtener los datos de proyectos.').show();
                    return;
                }

                ovgState.proyectos = resp.proyectos || [];
                ovgState.totales = resp.totales || null;
                ovgState.tasaExito = resp.tasa_exito || { porcentaje: 0, aceptados: 0, total: 0 };
                ovgState.repartoGlobal = resp.reparto_gastos || { labels: [], porcentajes: [], importes: [], total: 0 };
                ovgState.mensual = resp.mensual || {};
                ovgState.ubicaciones = resp.ubicaciones || [];
                ovgState.selectedCodigo = null;

                $('#lbl-ovg-leyenda').text(resp.leyenda || ('Proyectos · Fecha: ' + ovgState.fechaInicio + ' - ' + ovgState.fechaFin));

                if (resp.trabajadores_acero && resp.trabajadores_acero.length > 0) {
                    $('#alert-ovg-trabajadores').html(
                        '<i class="glyphicon glyphicon-warning-sign"></i> <strong>Aviso:</strong> Se han encontrado trabajadores a coste CERO en partes provisionales: <code>' +
                        ovgEsc(resp.trabajadores_acero.join(', ')) + '</code>.'
                    ).show();
                }

                renderTablaProyectos();
                if (ovgState.totales) {
                    actualizarKpisDesdeRegistro(ovgState.totales, 'Todos los proyectos (' + ovgState.proyectos.length + ' obras)');
                }
                renderDistribucionGastos(ovgState.repartoGlobal);
                inicializarAniosMensuales();
                renderMapaObras();
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Error de comunicación al cargar el Visor Global de Proyectos.';
                $('#alert-ovg-error').text(msg).show();
            },
            complete: function () {
                $('#ovg-loader').hide();
            }
        });
    }

    function exportarTablaCsv() {
        if (!ovgState.proyectos.length) return;
        var cab = ['Codigo', 'Denominacion', 'Fecha', 'Fecha Inicio', 'Fecha Fin', 'Previsto', 'Certificado', 'Dto Proyecto', 'Pendiente Certificar', 'Costes Ejecutados', 'Resultado Consolidado', 'Costes Provisionales', 'Resultado Previsto', 'Credito Concedido', 'Credito Consumido', 'Jefe Obra', 'Coste Proyecto', 'Credito Disponible'];
        var filas = [cab.join(';')];
        ovgState.proyectos.forEach(function (p) {
            filas.push([
                p.codigo,
                '"' + String(p.denominacion || '').replace(/"/g, '""') + '"',
                p.fecha, p.fecha_inicio, p.fecha_fin,
                p.previsto, p.certificado, p.dto_proyecto, p.pendiente_certificar,
                p.costes_ejecutados, p.resultado_consolidado, p.costes_provisionales, p.resultado_previsto,
                p.credito_concedido, p.credito_consumido,
                '"' + String(p.jefe_obra || '').replace(/"/g, '""') + '"',
                p.coste_proyecto, p.credito_disponible
            ].join(';'));
        });
        var blob = new Blob(['\uFEFF' + filas.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'visor_global_proyectos.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    $(document).ready(function () {
        document.title = 'ayCloud | Visor Global de Proyectos';
        sessionStorage.entidad = 'obras-visor-global';

        // Datepicker en modal de fechas
        if ($.fn.datepicker) {
            $('.ovg-datepicker').datepicker({
                format: 'dd/mm/yyyy',
                weekStart: 1,
                autoclose: true,
                todayHighlight: true,
                container: '#modal-ovg-fechas'
            });
        }

        // Cambio de modo R1 (Proyectos / Cliente / Industrial)
        $('#ovg-radio-modo .ovg-radio-pill').on('click', function () {
            var nuevoModo = $(this).data('modo');
            $('#ovg-radio-modo .ovg-radio-pill').removeClass('active');
            $(this).addClass('active');
            ovgState.modo = nuevoModo;
            actualizarControlesModo();
            cargarResumenVisorGlobal();
        });

        // Guardar tipo de búsqueda antes de abrir #formulario-busqueda
        $('#btn-ovg-add-obra').on('click', function () {
            ovgState.busquedaTipoPendiente = 'proyectos';
            $('#OVG_TMP_OB_ID, #OVG_TMP_OB_DENO').val('');
        });
        $('#btn-ovg-add-cliente').on('click', function () {
            ovgState.busquedaTipoPendiente = 'clientes';
            $('#OVG_TMP_CL_ID, #OVG_TMP_CL_DENO').val('');
        });
        $('#btn-ovg-add-industrial').on('click', function () {
            ovgState.busquedaTipoPendiente = 'industriales';
            $('#OVG_TMP_PR_ID, #OVG_TMP_PR_DENO').val('');
        });

        function procesarSeleccionModal() {
            var tipo = ovgState.busquedaTipoPendiente;
            if (!tipo) return;
            var id = '', label = '';
            if (tipo === 'proyectos') {
                id = ($('#OVG_TMP_OB_ID').val() || '').trim();
                label = ($('#OVG_TMP_OB_DENO').val() || '').trim();
            } else if (tipo === 'clientes') {
                id = ($('#OVG_TMP_CL_ID').val() || '').trim();
                label = ($('#OVG_TMP_CL_DENO').val() || '').trim();
            } else if (tipo === 'industriales') {
                id = ($('#OVG_TMP_PR_ID').val() || '').trim();
                label = ($('#OVG_TMP_PR_DENO').val() || '').trim();
            }
            ovgState.busquedaTipoPendiente = null;
            if (!id) return;

            var existe = ovgState.filtros[tipo].some(function (x) { return x.id === id; });
            if (!existe) {
                ovgState.filtros[tipo].push({ id: id, label: label });
                renderChipsFiltro();
                cargarResumenVisorGlobal();
            }
        }

        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(procesarSeleccionModal, 220);
        });

        // Quitar chip de filtro
        $('#ovg-active-chips').on('click', '.ovg-chip-rm', function () {
            var idx = parseInt($(this).data('idx'), 10);
            ovgState.filtros[ovgState.modo].splice(idx, 1);
            renderChipsFiltro();
            cargarResumenVisorGlobal();
        });

        // Aplicar cambio de fechas / estado (D1)
        $('#btn-ovg-aplicar-fechas').on('click', function () {
            ovgState.fechaInicio = ($('#ovg_f_ini').val() || '').trim();
            ovgState.fechaFin = ($('#ovg_f_fin').val() || '').trim();
            ovgState.estado = $('#ovg_estado').val();
            $('#modal-ovg-fechas').modal('hide');
            cargarResumenVisorGlobal();
        });

        // Botones de acción
        $('#btn-ovg-actualizar').on('click', cargarResumenVisorGlobal);
        $('#btn-ovg-exportar-csv').on('click', exportarTablaCsv);
        $('#btn-ovg-mapa-web').on('click', abrirMapaEnNuevaVentana);
        $('#btn-ovg-geocodificar').on('click', geocodificarPendientes);

        // Toggle unidad Distribución de Gastos (% / €)
        $('.btn-dist-mode').on('click', function () {
            $('.btn-dist-mode').removeClass('active');
            $(this).addClass('active');
            ovgState.distUnit = $(this).data('unit');
            renderDistribucionGastos(ovgState.repartoActual);
        });

        // Filtro rápido y columnas extra de tabla L1
        $('#ovg-table-search').on('input', renderTablaProyectos);
        $('#chk-ovg-extra-cols').on('change', function () {
            $('#tabla-ovg-l1').toggleClass('ovg-show-extra', $(this).is(':checked'));
        });

        // Ordenar por columna en tabla L1
        $('#tabla-ovg-l1 thead').on('click', 'th[data-sort]', function () {
            var col = $(this).data('sort');
            if (ovgState.sortCol === col) {
                ovgState.sortAsc = !ovgState.sortAsc;
            } else {
                ovgState.sortCol = col;
                ovgState.sortAsc = true;
            }
            renderTablaProyectos();
        });

        // Click en fila de proyecto -> actualizar KPIs y distribución de gastos para esa obra (a_click)
        $('#tbody-ovg-l1').on('click', 'tr[data-codigo]', function () {
            var cod = String($(this).data('codigo'));
            var proy = ovgState.proyectos.find(function (p) { return p.codigo === cod; });
            if (!proy) return;

            ovgState.selectedCodigo = cod;
            $('#tbody-ovg-l1 tr, #tfoot-ovg-l1 tr').removeClass('ovg-row-active');
            $(this).addClass('ovg-row-active');
            actualizarKpisDesdeRegistro(proy, 'Obra ' + proy.codigo + ' — ' + proy.denominacion);

            $.ajax({
                url: '/obras-visor-global/reparto-gastos',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                dataType: 'json',
                data: { cod_obras: [cod] },
                success: function (resp) {
                    if (resp && resp.ok && resp.reparto_gastos) {
                        renderDistribucionGastos(resp.reparto_gastos);
                    }
                }
            });
        });

        // Click en fila Totales -> restaurar KPIs globales y distribución global
        $('#tfoot-ovg-l1').on('click', '#row-ovg-totales', function () {
            if (!ovgState.totales) return;
            ovgState.selectedCodigo = null;
            $('#tbody-ovg-l1 tr').removeClass('ovg-row-active');
            $(this).addClass('ovg-row-active');
            actualizarKpisDesdeRegistro(ovgState.totales, 'Todos los proyectos (' + ovgState.proyectos.length + ' obras)');
            renderDistribucionGastos(ovgState.repartoGlobal);
        });

        // Cambio en checkboxes de años (Pestaña 2)
        $('#ovg-year-checks').on('change', '.chk-ovg-year', function () {
            var sel = [];
            $('#ovg-year-checks .chk-ovg-year:checked').each(function () {
                sel.push($(this).val());
            });
            ovgState.aniosActivos = sel;
            renderGraficoMensual();
        });

        // Ajustar tamaño del mapa Leaflet al mostrar Pestaña 3
        $('a[href="#tab-ovg-mapa"]').on('shown.bs.tab', function () {
            renderMapaObras();
            if (ovgLeafletMap) {
                setTimeout(function () { ovgLeafletMap.invalidateSize(); }, 150);
            }
        });

        // Click en obra de la barra lateral del mapa -> centrar marcador y abrir popup
        $('#ovg-map-sidebar').on('click', '.ovg-map-item', function () {
            var cod = String($(this).data('codigo'));
            var mk = ovgMarkersByCod[cod];
            if (mk && ovgLeafletMap) {
                ovgLeafletMap.setView(mk.getLatLng(), 14);
                mk.openPopup();
            }
        });

        // Carga inicial
        actualizarControlesModo();
        cargarResumenVisorGlobal();
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
