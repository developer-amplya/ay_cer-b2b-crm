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

    .pt-filter-card {
        background: #fffbf5;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        padding: 14px 16px 10px 16px;
        margin-bottom: 14px;
    }
    .pt-filter-card label {
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
        display: block;
    }
    .pt-filter-card .form-control {
        height: 32px;
        padding: 4px 10px;
        font-size: 13px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        box-shadow: none;
    }
    .pt-filter-card .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.14);
    }
    .pt-checks-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #fed7aa;
    }
    .pt-check-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        cursor: pointer;
        margin: 0;
        transition: all 0.15s;
    }
    .pt-check-pill:hover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .pt-check-pill input[type="checkbox"] {
        margin: 0;
        accent-color: #ea580c;
        width: 14px;
        height: 14px;
    }

    .pt-kpi-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    .pt-kpi-card {
        flex: 1 1 170px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #ea580c;
        border-radius: 6px;
        padding: 10px 14px;
    }
    .pt-kpi-card.kpi-in { border-top-color: #16a34a; }
    .pt-kpi-card.kpi-out { border-top-color: #dc2626; }
    .pt-kpi-card.kpi-net { border-top-color: #2563eb; }
    .pt-kpi-card.kpi-end { border-top-color: #9a3412; background: #fffbf5; }
    .pt-kpi-lbl {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #78716c;
    }
    .pt-kpi-val {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 3px;
    }
    .val-pos { color: #15803d !important; }
    .val-neg { color: #dc2626 !important; }

    #tabs.gs-tabs {
        display: flex;
        flex-wrap: wrap;
        border-bottom: 2px solid #ea580c;
        margin-bottom: 0;
        background: #faf8f5;
        border-radius: 6px 6px 0 0;
        padding: 4px 4px 0 4px;
    }
    #tabs.gs-tabs > li { margin-bottom: -2px; }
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
    .pt-tab-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 16px 18px;
    }

    .pt-table th {
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        border-bottom: 2px solid #fed7aa;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 2;
    }
    .pt-table td {
        font-size: 12.5px;
        vertical-align: middle !important;
        white-space: nowrap;
    }
    .pt-table tr.row-dia { cursor: pointer; }
    .pt-table tr.row-dia:hover { background: #fff7ed !important; }
    .pt-table tr.row-subtotal td {
        background: #fef3c7 !important;
        font-weight: 700;
        color: #78350f;
        border-top: 1px solid #fcd34d;
        border-bottom: 1px solid #fcd34d;
    }
    .pt-table tr.row-saldo td {
        background: #ffedd5 !important;
        font-weight: 700;
        color: #9a3412;
    }
    .pt-cell-click {
        cursor: pointer;
    }
    .pt-cell-click:hover {
        text-decoration: underline;
    }
    .pt-badge-tipo {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }
    .tipo-Cierto { background: #dcfce7; color: #166534; }
    .tipo-Flexible { background: #e0f2fe; color: #075985; }
    .tipo-Prevision { background: #fef3c7; color: #92400e; }

    .pt-preset-btn {
        padding: 4px 10px;
        font-size: 12px;
        border-radius: 4px;
        border: 1px solid #fed7aa;
        background: #fff7ed;
        color: #c2410c;
        font-weight: 600;
        cursor: pointer;
    }
    .pt-preset-btn:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    .pt-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .pt-fk-group .in-form-btn {
        height: 32px;
        min-width: 32px;
        padding: 0 8px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        background: #fff7ed;
        color: #c2410c;
        cursor: pointer;
    }
    .pt-fk-group .in-form-btn:hover {
        background: #ea580c;
        color: #fff;
        border-color: #ea580c;
    }
    .pt-chart-controls {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        margin-bottom: 14px;
        padding: 10px 14px;
        background: #fffbf5;
        border: 1px solid #fed7aa;
        border-radius: 6px;
    }
    .pt-chart-box {
        width: 100%;
        min-height: 340px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 12px;
        background: #ffffff;
        overflow-x: auto;
    }
    .pt-loading {
        display: none;
        padding: 18px;
        text-align: center;
        color: #c2410c;
        font-weight: 600;
    }
    .calendario-wrap .calendario {
        width: 100%;
        padding: 0;
        float: none;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado -->
    <h2 class="page-title">
        <span>Tesorería <span class="glyphicon glyphicon-menu-right"></span> Previsión Tesorería</span>
        <span class="header-info-pill" id="lbl-rango-activo">
            {{ $desde_defecto }} — {{ $hasta_defecto }}
        </span>
    </h2>

    <!-- Barra de acciones -->
    <div class="buttons-area clearfix" style="margin-bottom:10px;">
        <button type="button" id="btn-recalcular-pt" class="btn btn-custom btn-custom-blue">
            <i class="glyphicon glyphicon-refresh"></i> Reca<u>l</u>cular
        </button>
        <button type="button" id="btn-export-csv" class="btn btn-custom btn-custom-blue">
            <i class="glyphicon glyphicon-download-alt"></i> Exportar CSV
        </button>
        <button type="button" id="btn-imprimir-pt" class="btn btn-custom btn-custom-blue">
            <i class="glyphicon glyphicon-print"></i> Imprimir
        </button>
        <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_6">
            <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
        </a>
    </div>

    <div id="alert_prtesoreria" class="alert" style="display:none;"></div>

    <!-- Panel de Filtros (rs-tesoreria.json) -->
    <div class="pt-filter-card">
        <div class="row">
            <div class="col-sm-2 calendario-wrap">
                <label for="PT_DFEC">Desde Fecha</label>
                <div class="calendario">
                    <input type="text" id="PT_DFEC" class="form-control" value="{{ $desde_defecto }}" placeholder="dd/mm/aaaa">
                </div>
            </div>

            <div class="col-sm-2 calendario-wrap">
                <label for="PT_HFEC">Hasta Fecha</label>
                <div class="calendario">
                    <input type="text" id="PT_HFEC" class="form-control" value="{{ $hasta_defecto }}" placeholder="dd/mm/aaaa">
                </div>
            </div>

            <div class="col-sm-4">
                <label for="PT_OBRAS">¿Sólo Obra(s)? <small style="color:#78716c; font-weight:400;">(opcional, separadas por coma)</small></label>
                <div class="pt-fk-group">
                    <input type="text" id="PT_OBRAS" class="form-control" placeholder="Todas las obras...">
                    <button type="button" class="in-form-btn buscar-clave-ajena" title="Añadir obra" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="obras" data-campos-mostrar="id,OB_DENO,OB_CCL,OB_EST" data-campos-cabecera="Cód. Obra, Denominación, Cliente, Estado" data-campos-clave-ajena="">
                        <i class="glyphicon glyphicon-search"></i>
                    </button>
                    <button type="button" id="btn-clear-obras" class="in-form-btn" title="Limpiar filtro de obras" style="background:#fef2f2; color:#b91c1c; border-color:#fecaca;">
                        <i class="glyphicon glyphicon-remove"></i>
                    </button>
                </div>
            </div>

            <div class="col-sm-4">
                <label>Rango rápido</label>
                <div style="display:flex; gap:5px; flex-wrap:wrap; margin-top:2px;">
                    <button type="button" class="pt-preset-btn" data-days="30">+30 días</button>
                    <button type="button" class="pt-preset-btn" data-days="60">+60 días</button>
                    <button type="button" class="pt-preset-btn" data-days="90">+90 días</button>
                    <button type="button" class="pt-preset-btn" data-days="year">Año actual</button>
                </div>
            </div>
        </div>

        <div class="pt-checks-row">
            <label class="pt-check-pill" title="Previsiones de obra (OB_PVOB) y albaranes de compra sin factura imputados a obra">
                <input type="checkbox" id="chk_pvob"> Incluye Previsión Obra
            </label>
            <label class="pt-check-pill" title="Cartera de cobros y pagos ciertos, facturas de gastos, nóminas y movimientos caja/banco">
                <input type="checkbox" id="chk_cierto" checked> Incluye lo Cierto
            </label>
            <label class="pt-check-pill" title="Facturas emitidas/recibidas pendientes sin documento, pagos negociables (transferencias/pagarés no enviados) y cobros tipo Otros">
                <input type="checkbox" id="chk_flexible" checked> Incluye lo Flexible
            </label>
            <label class="pt-check-pill" title="Muestra el saldo acumulado de cada banco día a día partiendo de su saldo inicial">
                <input type="checkbox" id="chk_acumular"> Acumular Saldos Bancos
            </label>
            <label class="pt-check-pill" title="Excluye del cálculo las remesas de nóminas (pagos-trab)">
                <input type="checkbox" id="chk_sin_nom"> Evitar Remesas Nóminas
            </label>
        </div>
    </div>

    <!-- KPIs Resumen -->
    <div class="pt-kpi-grid">
        <div class="pt-kpi-card">
            <div class="pt-kpi-lbl">Saldo Inicial</div>
            <div class="pt-kpi-val" id="kpi-saldo-ini">0,00 €</div>
        </div>
        <div class="pt-kpi-card kpi-in">
            <div class="pt-kpi-lbl">Entradas (Cobros)</div>
            <div class="pt-kpi-val val-pos" id="kpi-entradas">0,00 €</div>
        </div>
        <div class="pt-kpi-card kpi-out">
            <div class="pt-kpi-lbl">Salidas (Pagos)</div>
            <div class="pt-kpi-val val-neg" id="kpi-salidas">0,00 €</div>
        </div>
        <div class="pt-kpi-card kpi-net">
            <div class="pt-kpi-lbl">Flujo Neto Periodo</div>
            <div class="pt-kpi-val" id="kpi-neto">0,00 €</div>
        </div>
        <div class="pt-kpi-card kpi-end">
            <div class="pt-kpi-lbl">Saldo Final Previsto</div>
            <div class="pt-kpi-val" id="kpi-saldo-fin">0,00 €</div>
        </div>
    </div>

    <div class="pt-loading" id="pt-loading">
        <i class="glyphicon glyphicon-refresh"></i> Calculando previsión de tesorería desde gsBase...
    </div>

    <!-- 4 Pestañas reales de rs-tesoreria.json -->
    <ul class="nav nav-tabs gs-tabs" id="tabs">
        <li class="active"><a href="#tab-general" data-toggle="tab"><i class="glyphicon glyphicon-th"></i> General</a></li>
        <li><a href="#tab-grafica" data-toggle="tab"><i class="glyphicon glyphicon-stats"></i> Gráfica</a></li>
        <li><a href="#tab-detalle" data-toggle="tab"><i class="glyphicon glyphicon-list"></i> Detalle Movimientos <span class="badge" id="badge-det" style="background:#ea580c; margin-left:4px;">0</span></a></li>
        <li><a href="#tab-bancos" data-toggle="tab"><i class="glyphicon glyphicon-euro"></i> Bancos <span class="badge" id="badge-bcos" style="background:#78716c; margin-left:4px;">{{ count($bancos) }}</span></a></li>
    </ul>

    <div class="tab-content pt-tab-body">

        <!-- TAB 1: GENERAL (Matriz Vencimiento x Bancos) -->
        <div id="tab-general" class="tab-pane fade in active">
            <p style="font-size:12px; color:#78716c; margin-bottom:8px;">
                <i class="glyphicon glyphicon-info-sign"></i> Haga clic en cualquier fecha o celda de banco para ver el <strong>Detalle de Movimientos</strong> de ese día.
            </p>
            <div class="table-responsive" style="max-height:480px; overflow:auto;">
                <table class="table table-bordered table-hover pt-table" id="tabla-pt-general" style="margin-bottom:0;">
                    <thead id="thead-pt-general">
                        <tr>
                            <th>Vencimiento</th>
                            <th>Mes / Descripción</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-pt-general">
                        <tr><td colspan="3" class="text-center text-muted" style="padding:20px;">Pulse «Recalcular» para cargar la previsión.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: GRÁFICA -->
        <div id="tab-grafica" class="tab-pane fade">
            <div class="pt-chart-controls">
                <div>
                    <label style="font-size:11px; color:#78716c; margin:0 4px 0 0;">Estilo:</label>
                    <select id="ch-estilo" class="form-control" style="display:inline-block; width:auto; height:30px; padding:2px 8px;">
                        <option value="barras">Barras</option>
                        <option value="lineas">Líneas</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:11px; color:#78716c; margin:0 4px 0 0;">Periodo:</label>
                    <select id="ch-periodo" class="form-control" style="display:inline-block; width:auto; height:30px; padding:2px 8px;">
                        <option value="mensual">Mensual</option>
                        <option value="diario">Diario</option>
                        <option value="trimestral">Trimestral</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:11px; color:#78716c; margin:0 4px 0 0;">Banco:</label>
                    <select id="ch-banco" class="form-control" style="display:inline-block; width:auto; height:30px; padding:2px 8px;">
                        <option value="__ALL__">Todos los bancos visibles</option>
                    </select>
                </div>
                <label class="pt-check-pill"><input type="checkbox" id="ch-ent" checked> <span style="color:#16a34a;">●</span> Entradas</label>
                <label class="pt-check-pill"><input type="checkbox" id="ch-sal" checked> <span style="color:#dc2626;">●</span> Salidas</label>
                <label class="pt-check-pill"><input type="checkbox" id="ch-sld" checked> <span style="color:#ea580c;">●</span> Saldo Acum.</label>
            </div>
            <div class="pt-chart-box" id="pt-chart-container">
                <div class="text-center text-muted" style="padding:80px 0;">Sin datos para graficar.</div>
            </div>
        </div>

        <!-- TAB 3: DETALLE MOVIMIENTOS -->
        <div id="tab-detalle" class="tab-pane fade">
            <div class="row" style="margin-bottom:10px;">
                <div class="col-sm-3">
                    <input type="text" id="det-buscar" class="form-control" style="height:30px; font-size:12px;" placeholder="Filtrar concepto o documento...">
                </div>
                <div class="col-sm-2">
                    <select id="det-tipo" class="form-control" style="height:30px; font-size:12px;">
                        <option value="">Todos los tipos</option>
                        <option value="Cierto">Cierto</option>
                        <option value="Flexible">Flexible</option>
                        <option value="Previsión Obra">Previsión Obra</option>
                    </select>
                </div>
                <div class="col-sm-3">
                    <select id="det-banco" class="form-control" style="height:30px; font-size:12px;">
                        <option value="__ALL__">Todos los bancos</option>
                    </select>
                </div>
                <div class="col-sm-4" style="display:flex; align-items:center; gap:8px;">
                    <span id="det-chip-fecha" style="display:none; background:#fff7ed; border:1px solid #fdba74; color:#9a3412; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600;">
                        Fecha: <span id="det-chip-fecha-val"></span>
                        <a href="#" id="btn-clear-det-fecha" style="color:#b91c1c; margin-left:6px; font-weight:700;">&times;</a>
                    </span>
                </div>
            </div>

            <div class="table-responsive" style="max-height:460px; overflow:auto;">
                <table class="table table-bordered table-hover pt-table" style="margin-bottom:0;">
                    <thead>
                        <tr>
                            <th>Origen</th>
                            <th>Documento</th>
                            <th>Vencimiento</th>
                            <th>Banco</th>
                            <th>Concepto</th>
                            <th class="text-right">Debe (Cobro)</th>
                            <th class="text-right">Haber (Pago)</th>
                            <th class="text-right">Saldo</th>
                            <th>Tipo</th>
                            <th class="text-center">Est.</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-pt-detalle">
                        <tr><td colspan="10" class="text-center text-muted" style="padding:18px;">Sin movimientos.</td></tr>
                    </tbody>
                    <tfoot>
                        <tr style="background:#fafaf9; font-weight:700;">
                            <td colspan="5" class="text-right">Totales filtrados:</td>
                            <td class="text-right val-pos" id="ft-det-debe">0,00 €</td>
                            <td class="text-right val-neg" id="ft-det-haber">0,00 €</td>
                            <td class="text-right" id="ft-det-saldo">0,00 €</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- TAB 4: BANCOS -->
        <div id="tab-bancos" class="tab-pane fade">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:8px;">
                <span style="font-size:12px; color:#57534e;">Puede marcar/desmarcar qué bancos incluir en la previsión o ajustar temporalmente su saldo inicial para simular escenarios.</span>
                <button type="button" id="btn-aplicar-bancos" class="pt-preset-btn">
                    <i class="glyphicon glyphicon-refresh"></i> Aplicar y Recalcular
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover pt-table" style="margin-bottom:0;">
                    <thead>
                        <tr>
                            <th style="width:70px; text-align:center;">Ver</th>
                            <th style="width:70px;">Cód.</th>
                            <th>Denominación Banco</th>
                            <th class="text-right" style="width:130px;">Límite Riesgo</th>
                            <th class="text-right" style="width:150px;">Saldo Inicial (€)</th>
                            <th class="text-right" style="width:140px;">Mov. Periodo</th>
                            <th class="text-right" style="width:140px;">Saldo Final</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-pt-bancos"></tbody>
                    <tfoot>
                        <tr style="background:#fafaf9; font-weight:700;">
                            <td colspan="4" class="text-right">Totales bancos visibles:</td>
                            <td class="text-right" id="ft-bco-ini">0,00 €</td>
                            <td class="text-right" id="ft-bco-mov">0,00 €</td>
                            <td class="text-right" id="ft-bco-fin">0,00 €</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

</div>

<script>
    var ptBancosConfig = @json($bancos);
    var ptUltimaRespuesta = null;
    var detFiltroFechaIso = '';

    function fmtEurPt(n) {
        var val = parseFloat(n);
        if (isNaN(val)) val = 0;
        return val.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    }

    function escPt(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function clsSigno(n) {
        var v = parseFloat(n) || 0;
        if (v > 0.004) return 'val-pos';
        if (v < -0.004) return 'val-neg';
        return '';
    }

    function mostrarAlertaPt(tipo, msg) {
        $('#alert_prtesoreria')
            .removeClass('alert-success alert-danger alert-warning alert-info')
            .addClass('alert-' + tipo)
            .html(msg + '<button type="button" class="close" onclick="$(\'#alert_prtesoreria\').hide();">&times;</button>')
            .show();
    }

    function renderTablaBancos() {
        var $tb = $('#tbody-pt-bancos');
        $tb.empty();
        var sIni = 0, sMov = 0, sFin = 0;

        for (var i = 0; i < ptBancosConfig.length; i++) {
            var b = ptBancosConfig[i];
            var ini = parseFloat(b.saldo_inicial) || 0;
            var mov = parseFloat(b.mov_periodo) || 0;
            var fin = b.saldo_final !== undefined ? (parseFloat(b.saldo_final) || 0) : (ini + mov);
            if (b.visible) {
                sIni += ini;
                sMov += mov;
                sFin += fin;
            }
            $tb.append('<tr>'
                + '<td class="text-center"><input type="checkbox" class="chk-bco-vis" data-idx="' + i + '" ' + (b.visible ? 'checked' : '') + '></td>'
                + '<td><strong>' + escPt(b.id === '' ? '—' : b.id) + '</strong></td>'
                + '<td>' + escPt(b.deno) + '</td>'
                + '<td class="text-right">' + (b.riesgo ? fmtEurPt(b.riesgo) : '—') + '</td>'
                + '<td class="text-right"><input type="number" step="0.01" class="form-control inp-bco-ini" data-idx="' + i + '" style="height:26px; text-align:right; width:130px; display:inline-block;" value="' + ini.toFixed(2) + '"></td>'
                + '<td class="text-right ' + clsSigno(mov) + '">' + fmtEurPt(mov) + '</td>'
                + '<td class="text-right ' + clsSigno(fin) + '"><strong>' + fmtEurPt(fin) + '</strong></td>'
                + '</tr>');
        }
        $('#ft-bco-ini').text(fmtEurPt(sIni));
        $('#ft-bco-mov').text(fmtEurPt(sMov)).attr('class', 'text-right ' + clsSigno(sMov));
        $('#ft-bco-fin').text(fmtEurPt(sFin)).attr('class', 'text-right ' + clsSigno(sFin));
        $('#badge-bcos').text(ptBancosConfig.filter(function (x) { return x.visible; }).length);
    }

    function renderMatrizGeneral(resp) {
        var bcos = resp.bancos_visibles || [];
        var filas = resp.filas || [];

        var $th = $('#thead-pt-general');
        var headHtml = '<tr><th style="width:95px;">Vencimiento</th><th style="min-width:130px;">Descripción</th>';
        for (var i = 0; i < bcos.length; i++) {
            var b = bcos[i];
            headHtml += '<th class="text-right" title="' + escPt(b.deno) + '">' + escPt(b.deno) + (b.riesgo ? '<br><small style="font-weight:400; color:#78716c;">Riesgo: ' + fmtEurPt(b.riesgo) + '</small>' : '') + '</th>';
        }
        headHtml += '<th class="text-right" style="background:#ffedd5;">Total</th></tr>';
        $th.html(headHtml);

        var $tb = $('#tbody-pt-general');
        $tb.empty();

        if (!filas.length) {
            $tb.html('<tr><td colspan="' + (bcos.length + 3) + '" class="text-center text-muted" style="padding:24px;">No hay movimientos de tesorería en el rango de fechas seleccionado.</td></tr>');
            return;
        }

        for (var r = 0; r < filas.length; r++) {
            var f = filas[r];
            var trCls = f.tipo === 'dia' ? 'row-dia' : (f.tipo === 'subtotal_mes' ? 'row-subtotal' : 'row-saldo');
            var html = '<tr class="' + trCls + '" data-fecha-iso="' + escPt(f.fecha_iso || '') + '" data-fecha-es="' + escPt(f.fecha || '') + '">';
            html += '<td>' + (f.fecha ? '<strong>' + escPt(f.fecha) + '</strong>' : '') + '</td>';
            html += '<td>' + escPt(f.descripcion || '') + '</td>';

            for (var c = 0; c < bcos.length; c++) {
                var bid = String(bcos[c].id);
                var val = (f.valores && f.valores[bid] !== undefined) ? parseFloat(f.valores[bid]) : 0;
                var tdExtra = f.tipo === 'dia' ? (' pt-cell-click" data-bco="' + escPt(bid) + '"') : '"';
                html += '<td class="text-right ' + clsSigno(val) + tdExtra + '>' + (Math.abs(val) >= 0.005 || f.tipo !== 'dia' ? fmtEurPt(val) : '<span style="color:#d6d3d1;">0,00 €</span>') + '</td>';
            }

            var tot = parseFloat(f.total) || 0;
            html += '<td class="text-right ' + clsSigno(tot) + '"><strong>' + fmtEurPt(tot) + '</strong></td></tr>';
            $tb.append(html);
        }
    }

    function renderDetalleMovimientos() {
        var dets = (ptUltimaRespuesta && ptUltimaRespuesta.detalles) ? ptUltimaRespuesta.detalles : [];
        var q = $.trim($('#det-buscar').val()).toLowerCase();
        var tipo = $('#det-tipo').val();
        var bco = $('#det-banco').val();

        var filtrados = dets.filter(function (d) {
            if (detFiltroFechaIso && d.vencimiento_iso !== detFiltroFechaIso) return false;
            if (tipo && d.tipo !== tipo) return false;
            if (bco !== '__ALL__' && String(d.banco) !== String(bco)) return false;
            if (q && (d.concepto + ' ' + d.documento + ' ' + d.origen + ' ' + d.banco_deno).toLowerCase().indexOf(q) === -1) return false;
            return true;
        });

        var $tb = $('#tbody-pt-detalle');
        $tb.empty();

        if (!filtrados.length) {
            $tb.html('<tr><td colspan="10" class="text-center text-muted" style="padding:18px;">Sin movimientos que coincidan con el filtro.</td></tr>');
            $('#ft-det-debe').text('0,00 €');
            $('#ft-det-haber').text('0,00 €');
            $('#ft-det-saldo').text('0,00 €');
            return;
        }

        var totD = 0, totH = 0, saldo = 0;
        for (var i = 0; i < filtrados.length; i++) {
            var d = filtrados[i];
            totD += d.debe;
            totH += d.haber;
            saldo = Math.round((saldo + d.debe - d.haber) * 100) / 100;

            var docHtml = d.url
                ? '<a href="' + escPt(d.url) + '" target="_blank" style="color:#c2410c; font-weight:700;">' + escPt(d.documento) + '</a>'
                : '<strong>' + escPt(d.documento) + '</strong>';
            var tipoCls = d.tipo === 'Cierto' ? 'tipo-Cierto' : (d.tipo === 'Flexible' ? 'tipo-Flexible' : 'tipo-Prevision');

            $tb.append('<tr>'
                + '<td>' + escPt(d.origen) + '</td>'
                + '<td>' + docHtml + '</td>'
                + '<td>' + escPt(d.vencimiento) + '</td>'
                + '<td>' + escPt(d.banco_deno) + '</td>'
                + '<td style="white-space:normal; min-width:200px;">' + escPt(d.concepto) + '</td>'
                + '<td class="text-right val-pos">' + (d.debe > 0 ? fmtEurPt(d.debe) : '') + '</td>'
                + '<td class="text-right val-neg">' + (d.haber > 0 ? fmtEurPt(d.haber) : '') + '</td>'
                + '<td class="text-right ' + clsSigno(saldo) + '"><strong>' + fmtEurPt(saldo) + '</strong></td>'
                + '<td><span class="pt-badge-tipo ' + tipoCls + '">' + escPt(d.tipo) + '</span></td>'
                + '<td class="text-center">' + escPt(d.estado) + '</td>'
                + '</tr>');
        }

        $('#ft-det-debe').text(fmtEurPt(totD));
        $('#ft-det-haber').text(fmtEurPt(totH));
        $('#ft-det-saldo').text(fmtEurPt(saldo)).attr('class', 'text-right ' + clsSigno(saldo));
    }

    function renderGraficaSvg() {
        var $box = $('#pt-chart-container');
        if (!ptUltimaRespuesta || !ptUltimaRespuesta.detalles || !ptUltimaRespuesta.detalles.length) {
            $box.html('<div class="text-center text-muted" style="padding:80px 0;">Sin movimientos para graficar en el periodo seleccionado.</div>');
            return;
        }

        var estilo = $('#ch-estilo').val();
        var periodo = $('#ch-periodo').val();
        var bcoSel = $('#ch-banco').val();
        var verEnt = $('#ch-ent').is(':checked');
        var verSal = $('#ch-sal').is(':checked');
        var verSld = $('#ch-sld').is(':checked');

        var mesesCortos = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        var buckets = {};
        var saldoBase = 0;
        var bcos = ptUltimaRespuesta.bancos_visibles || [];
        for (var b = 0; b < bcos.length; b++) {
            if (bcoSel === '__ALL__' || String(bcos[b].id) === String(bcoSel)) {
                saldoBase += parseFloat(bcos[b].saldo_inicial) || 0;
            }
        }

        var dets = ptUltimaRespuesta.detalles;
        for (var i = 0; i < dets.length; i++) {
            var d = dets[i];
            if (bcoSel !== '__ALL__' && String(d.banco) !== String(bcoSel)) continue;
            var iso = d.vencimiento_iso;
            var anio = iso.substring(0, 4);
            var mes = parseInt(iso.substring(5, 7), 10);
            var key = iso, label = d.vencimiento;
            if (periodo === 'mensual') {
                key = anio + '-' + ('0' + mes).slice(-2);
                label = mesesCortos[mes - 1] + ' ' + anio;
            } else if (periodo === 'trimestral') {
                var q = Math.ceil(mes / 3);
                key = anio + '-T' + q;
                label = 'T' + q + ' ' + anio;
            }
            if (!buckets[key]) buckets[key] = { key: key, label: label, ent: 0, sal: 0 };
            buckets[key].ent += d.debe;
            buckets[key].sal += d.haber;
        }

        var keys = Object.keys(buckets).sort();
        if (!keys.length) {
            $box.html('<div class="text-center text-muted" style="padding:80px 0;">Sin movimientos para el banco seleccionado.</div>');
            return;
        }

        var series = [];
        var sld = saldoBase;
        var maxV = 0, minV = 0;
        for (var k = 0; k < keys.length; k++) {
            var bk = buckets[keys[k]];
            sld = Math.round((sld + bk.ent - bk.sal) * 100) / 100;
            bk.sld = sld;
            series.push(bk);
            if (verEnt) { maxV = Math.max(maxV, bk.ent); minV = Math.min(minV, bk.ent); }
            if (verSal) { maxV = Math.max(maxV, bk.sal); minV = Math.min(minV, bk.sal); }
            if (verSld) { maxV = Math.max(maxV, bk.sld); minV = Math.min(minV, bk.sld); }
        }
        if (maxV === minV) { maxV += 100; minV = Math.min(0, minV); }
        var pad = (maxV - minV) * 0.12;
        maxV += pad;
        if (minV < 0) minV -= pad;

        var W = Math.max(760, series.length * 64 + 120);
        var H = 330;
        var mL = 82, mR = 24, mT = 22, mB = 56;
        var pW = W - mL - mR;
        var pH = H - mT - mB;
        var yOf = function (v) { return mT + pH * (1 - (v - minV) / (maxV - minV)); };
        var yZero = yOf(0);
        var stepX = pW / series.length;

        var svg = '<svg width="' + W + '" height="' + H + '" viewBox="0 0 ' + W + ' ' + H + '" xmlns="http://www.w3.org/2000/svg">';
        // Líneas horizontales de rejilla
        for (var g = 0; g <= 4; g++) {
            var vg = minV + (maxV - minV) * (g / 4);
            var yg = yOf(vg);
            svg += '<line x1="' + mL + '" y1="' + yg + '" x2="' + (W - mR) + '" y2="' + yg + '" stroke="#e7e5e4" stroke-dasharray="3,3"/>';
            svg += '<text x="' + (mL - 8) + '" y="' + (yg + 4) + '" text-anchor="end" font-size="11" fill="#78716c">' + Math.round(vg).toLocaleString('es-ES') + ' €</text>';
        }
        svg += '<line x1="' + mL + '" y1="' + yZero + '" x2="' + (W - mR) + '" y2="' + yZero + '" stroke="#a8a29e" stroke-width="1.5"/>';

        var ptsEnt = [], ptsSal = [], ptsSld = [];
        for (var idx = 0; idx < series.length; idx++) {
            var s = series[idx];
            var cx = mL + stepX * idx + stepX / 2;

            if (estilo === 'barras') {
                var bw = Math.min(18, stepX * 0.28);
                if (verEnt) {
                    var ye = yOf(s.ent);
                    svg += '<rect x="' + (cx - bw - 1) + '" y="' + Math.min(ye, yZero) + '" width="' + bw + '" height="' + Math.max(1, Math.abs(yZero - ye)) + '" fill="#16a34a" rx="2"><title>' + escPt(s.label) + ' · Entradas: ' + fmtEurPt(s.ent) + '</title></rect>';
                }
                if (verSal) {
                    var ys = yOf(s.sal);
                    svg += '<rect x="' + (cx + 1) + '" y="' + Math.min(ys, yZero) + '" width="' + bw + '" height="' + Math.max(1, Math.abs(yZero - ys)) + '" fill="#dc2626" rx="2"><title>' + escPt(s.label) + ' · Salidas: ' + fmtEurPt(s.sal) + '</title></rect>';
                }
            } else {
                ptsEnt.push(cx + ',' + yOf(s.ent));
                ptsSal.push(cx + ',' + yOf(s.sal));
            }
            ptsSld.push(cx + ',' + yOf(s.sld));

            if (series.length <= 18 || idx % Math.ceil(series.length / 15) === 0) {
                svg += '<text x="' + cx + '" y="' + (H - mB + 18) + '" text-anchor="middle" font-size="11" fill="#44403c">' + escPt(s.label) + '</text>';
            }
        }

        if (estilo === 'lineas') {
            if (verEnt && ptsEnt.length) svg += '<polyline fill="none" stroke="#16a34a" stroke-width="2.5" points="' + ptsEnt.join(' ') + '"/>';
            if (verSal && ptsSal.length) svg += '<polyline fill="none" stroke="#dc2626" stroke-width="2.5" points="' + ptsSal.join(' ') + '"/>';
        }
        if (verSld && ptsSld.length) {
            svg += '<polyline fill="none" stroke="#ea580c" stroke-width="2.5" points="' + ptsSld.join(' ') + '"/>';
            for (var p = 0; p < series.length; p++) {
                var pcx = mL + stepX * p + stepX / 2;
                var pcy = yOf(series[p].sld);
                svg += '<circle cx="' + pcx + '" cy="' + pcy + '" r="4" fill="#ea580c" stroke="#fff" stroke-width="1.5"><title>' + escPt(series[p].label) + ' · Saldo Acum.: ' + fmtEurPt(series[p].sld) + '</title></circle>';
            }
        }
        svg += '</svg>';
        $box.html(svg);
    }

    function poblarSelectoresBancos(bcos) {
        var opts = '<option value="__ALL__">Todos los bancos visibles</option>';
        for (var i = 0; i < bcos.length; i++) {
            opts += '<option value="' + escPt(bcos[i].id) + '">' + escPt(bcos[i].deno) + '</option>';
        }
        $('#ch-banco').html(opts);
        $('#det-banco').html(opts);
    }

    function recalcularTesoreria() {
        $('#alert_prtesoreria').hide();
        $('#pt-loading').show();
        $('#btn-recalcular-pt, #btn-aplicar-bancos').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: '/recalcular_en_prtesoreria',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                desde_fecha: $('#PT_DFEC').val(),
                hasta_fecha: $('#PT_HFEC').val(),
                obras: $('#PT_OBRAS').val(),
                chk_pvob: $('#chk_pvob').is(':checked') ? 1 : 0,
                chk_cierto: $('#chk_cierto').is(':checked') ? 1 : 0,
                chk_flexible: $('#chk_flexible').is(':checked') ? 1 : 0,
                chk_acumular: $('#chk_acumular').is(':checked') ? 1 : 0,
                chk_sin_nom: $('#chk_sin_nom').is(':checked') ? 1 : 0,
                bancos_config: JSON.stringify(ptBancosConfig)
            },
            success: function (resp) {
                if (!resp || !resp.ok) {
                    mostrarAlertaPt('danger', (resp && resp.error) || 'No se pudo calcular la previsión de tesorería.');
                    return;
                }
                ptUltimaRespuesta = resp;
                ptBancosConfig = resp.bancos || ptBancosConfig;
                detFiltroFechaIso = '';
                $('#det-chip-fecha').hide();

                var k = resp.kpis || {};
                $('#kpi-saldo-ini').text(fmtEurPt(k.saldo_inicial)).attr('class', 'pt-kpi-val ' + clsSigno(k.saldo_inicial));
                $('#kpi-entradas').text(fmtEurPt(k.entradas));
                $('#kpi-salidas').text(fmtEurPt(k.salidas));
                $('#kpi-neto').text(fmtEurPt(k.flujo_neto)).attr('class', 'pt-kpi-val ' + clsSigno(k.flujo_neto));
                $('#kpi-saldo-fin').text(fmtEurPt(k.saldo_final)).attr('class', 'pt-kpi-val ' + clsSigno(k.saldo_final));
                $('#badge-det').text(k.movimientos || 0);
                $('#lbl-rango-activo').text((resp.desde_fecha || '') + ' — ' + (resp.hasta_fecha || '') + ' · ' + (k.movimientos || 0) + ' mov.');

                poblarSelectoresBancos(resp.bancos_visibles || []);
                renderMatrizGeneral(resp);
                renderDetalleMovimientos();
                renderTablaBancos();
                renderGraficaSvg();
            },
            error: function (xhr) {
                var msg = 'Error al calcular la previsión de tesorería.';
                if (xhr.responseJSON && xhr.responseJSON.error) msg = xhr.responseJSON.error;
                else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                mostrarAlertaPt('danger', msg);
            },
            complete: function () {
                $('#pt-loading').hide();
                $('#btn-recalcular-pt, #btn-aplicar-bancos').prop('disabled', false);
            }
        });
    }

    function exportarCsvTesoreria() {
        if (!ptUltimaRespuesta || !ptUltimaRespuesta.detalles || !ptUltimaRespuesta.detalles.length) {
            mostrarAlertaPt('warning', 'No hay datos calculados para exportar.');
            return;
        }
        var lineas = ['Origen;Documento;Vencimiento;Banco;Concepto;Debe;Haber;Tipo;Estado'];
        var dets = ptUltimaRespuesta.detalles;
        for (var i = 0; i < dets.length; i++) {
            var d = dets[i];
            lineas.push([
                d.origen, d.documento, d.vencimiento,
                '"' + String(d.banco_deno || '').replace(/"/g, '""') + '"',
                '"' + String(d.concepto || '').replace(/"/g, '""') + '"',
                d.debe.toFixed(2).replace('.', ','),
                d.haber.toFixed(2).replace('.', ','),
                d.tipo, d.estado
            ].join(';'));
        }
        var blob = new Blob(['\uFEFF' + lineas.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'prevision_tesoreria.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    function imprimirPrevision() {
        if (!ptUltimaRespuesta) {
            mostrarAlertaPt('warning', 'Calcule primero la previsión antes de imprimir.');
            return;
        }
        var w = window.open('', '_blank', 'width=1020,height=720');
        w.document.write('<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Previsión Tesorería</title>'
            + '<style>body{font-family:Arial,sans-serif;color:#1e293b;margin:22px;} h1{color:#9a3412;margin:0 0 6px 0;font-size:20px;}'
            + '.meta{font-size:13px;color:#57534e;margin-bottom:14px;} table{width:100%;border-collapse:collapse;font-size:11.5px;}'
            + 'th,td{border:1px solid #d6d3d1;padding:5px 7px;text-align:right;} th:nth-child(1),th:nth-child(2),td:nth-child(1),td:nth-child(2){text-align:left;}'
            + 'th{background:#fff7ed;color:#9a3412;} .row-subtotal td{background:#fef3c7;font-weight:700;} .row-saldo td{background:#ffedd5;font-weight:700;}'
            + '.val-neg{color:#dc2626;} .val-pos{color:#15803d;} @media print{.no-print{display:none;}}</style></head><body>'
            + '<h1>PREVISIÓN DE TESORERÍA</h1>'
            + '<div class="meta">Periodo: ' + escPt(ptUltimaRespuesta.desde_fecha) + ' a ' + escPt(ptUltimaRespuesta.hasta_fecha)
            + ' · Entradas: ' + fmtEurPt(ptUltimaRespuesta.kpis.entradas)
            + ' · Salidas: ' + fmtEurPt(ptUltimaRespuesta.kpis.salidas)
            + ' · Saldo Final Previsto: <strong>' + fmtEurPt(ptUltimaRespuesta.kpis.saldo_final) + '</strong></div>'
            + '<table>' + $('#tabla-pt-general').html() + '</table>'
            + '<div class="no-print" style="margin-top:16px;text-align:right;"><button onclick="window.print()" style="padding:8px 18px;background:#ea580c;color:#fff;border:none;border-radius:5px;font-weight:700;cursor:pointer;">Imprimir</button></div>'
            + '</body></html>');
        w.document.close();
    }

    $(document).ready(function () {
        sessionStorage.entidad = 'prtesoreria';

        // Envolver escribirDatos para añadir obras desde el modal FK
        var originalEscribirDatos = window.escribirDatos;
        window.escribirDatos = function (datos, entidad, campos_clave_ajena, campos_a_mostrar) {
            if (entidad === 'obras') {
                var actual = $.trim($('#PT_OBRAS').val());
                var nueva = $.trim(String(datos.id || ''));
                if (nueva) {
                    var partes = actual ? actual.split(',').map(function (s) { return $.trim(s); }).filter(Boolean) : [];
                    if (partes.indexOf(nueva) === -1) partes.push(nueva);
                    $('#PT_OBRAS').val(partes.join(', '));
                }
                return;
            }
            if (typeof originalEscribirDatos === 'function') {
                originalEscribirDatos(datos, entidad, campos_clave_ajena, campos_a_mostrar);
            }
        };

        renderTablaBancos();

        // Presets de rango de fechas
        $('.pt-preset-btn[data-days]').on('click', function () {
            var d = $(this).data('days');
            var hoy = new Date();
            var fmt = function (dt) {
                return ('0' + dt.getDate()).slice(-2) + '/' + ('0' + (dt.getMonth() + 1)).slice(-2) + '/' + dt.getFullYear();
            };
            if (d === 'year') {
                $('#PT_DFEC').val('01/01/' + hoy.getFullYear());
                $('#PT_HFEC').val('31/12/' + hoy.getFullYear());
            } else {
                var fin = new Date(hoy.getTime() + parseInt(d, 10) * 86400000);
                $('#PT_DFEC').val(fmt(hoy));
                $('#PT_HFEC').val(fmt(fin));
            }
            recalcularTesoreria();
        });

        $('#btn-clear-obras').on('click', function () {
            $('#PT_OBRAS').val('');
        });

        $('#btn-recalcular-pt, #btn-aplicar-bancos').on('click', recalcularTesoreria);
        $('#btn-export-csv').on('click', exportarCsvTesoreria);
        $('#btn-imprimir-pt').on('click', imprimirPrevision);

        // Cambios en pestaña Bancos
        $('#tbody-pt-bancos').on('change', '.chk-bco-vis', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && ptBancosConfig[idx]) {
                ptBancosConfig[idx].visible = $(this).is(':checked');
                renderTablaBancos();
            }
        }).on('input change', '.inp-bco-ini', function () {
            var idx = parseInt($(this).data('idx'), 10);
            if (!isNaN(idx) && ptBancosConfig[idx]) {
                ptBancosConfig[idx].saldo_inicial = parseFloat($(this).val()) || 0;
            }
        });

        // Drill-down desde Matriz General hacia Detalle Movimientos (a_pone_detalle)
        $('#tbody-pt-general').on('click', 'tr.row-dia td', function () {
            var $tr = $(this).closest('tr');
            var iso = $tr.data('fecha-iso');
            var es = $tr.data('fecha-es');
            if (!iso) return;
            detFiltroFechaIso = iso;
            $('#det-chip-fecha-val').text(es);
            $('#det-chip-fecha').show();

            var bco = $(this).data('bco');
            if (bco !== undefined) {
                $('#det-banco').val(String(bco));
            } else {
                $('#det-banco').val('__ALL__');
            }
            renderDetalleMovimientos();
            $('#tabs a[href="#tab-detalle"]').tab('show');
        });

        $('#btn-clear-det-fecha').on('click', function (e) {
            e.preventDefault();
            detFiltroFechaIso = '';
            $('#det-chip-fecha').hide();
            renderDetalleMovimientos();
        });

        $('#det-buscar, #det-tipo, #det-banco').on('input change', renderDetalleMovimientos);
        $('#ch-estilo, #ch-periodo, #ch-banco, #ch-ent, #ch-sal, #ch-sld').on('change', renderGraficaSvg);

        // Carga inicial automática
        recalcularTesoreria();
    });
</script>

@include('layouts.formulario_busqueda')
@endsection
