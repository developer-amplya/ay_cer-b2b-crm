@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@if (($menu_origen ?? 'ventas') === 'proyectos')
    @include('layouts.proyectos_menu')
@else
    @include('layouts.ventas_menu')
@endif

<style>
    /* Estilos corporativos Estudio Obra + Vista en Árbol dl-arbol-ppto */
    #form-presupuestos .gs-panel-body { padding: 14px 18px; }
    #form-presupuestos .gs-row { margin-bottom: 8px; }
    #form-presupuestos .gs-field label {
        display: block; font-size: 11.5px; font-weight: 600; color: #44403c;
        margin-bottom: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    #form-presupuestos .gs-field .form-control { width: 100% !important; height: 32px; padding: 4px 8px; font-size: 12.5px; }
    #form-presupuestos .gs-field textarea.form-control { height: auto !important; }
    #form-presupuestos .gs-fk-group { display: flex; align-items: center; gap: 4px; }
    #form-presupuestos .gs-fk-group .gs-fk-code { width: 78px !important; flex: 0 0 78px; text-align: center; font-weight: 600; }
    #form-presupuestos .gs-fk-group .gs-fk-deno { flex: 1 1 auto; width: auto !important; }
    #form-presupuestos .gs-fk-group .in-form-btn { flex: 0 0 auto; height: 32px; min-width: 30px; padding: 3px 7px; margin-left: 0; }
    #form-presupuestos .gs-grid-card {
        border: 1px solid #e7e5e4; border-radius: 8px; background: #ffffff;
        padding: 10px 12px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(28,25,23,.04);
    }
    #form-presupuestos .gs-grid-title {
        font-size: 12.5px; font-weight: 700; color: #9a3412; background: #fff7ed;
        border-left: 3px solid #ea580c; padding: 5px 10px; margin-bottom: 8px; border-radius: 4px;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
    }
    .eo-status-pill {
        display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px;
        border-radius: 999px; font-weight: 700; font-size: 12px; letter-spacing: .3px;
    }
    .eo-est-CF { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .eo-est-PS { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    .eo-est-AC { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .eo-est-NA { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .eo-kpi-strip { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
    .eo-kpi-box {
        flex: 1 1 115px; background: #fafaf9; border: 1px solid #e7e5e4; border-radius: 6px; padding: 6px 10px;
    }
    .eo-kpi-box span { display: block; font-size: 10.5px; color: #78716c; font-weight: 600; text-transform: uppercase; }
    .eo-kpi-box strong { display: block; font-size: 14px; color: #1c1917; font-weight: 700; }
    .eo-kpi-highlight { background: #eff6ff; border-color: #bfdbfe; }
    .eo-kpi-highlight strong { color: #1d4ed8; }
    .eo-kpi-green { background: #f0fdf4; border-color: #bbf7d0; }
    .eo-kpi-green strong { color: #15803d; }

    /* Modal dl-arbol-ppto */
    .modal-arbol-dialog { width: 97vw !important; max-width: 1480px !important; margin: 14px auto !important; }
    .arbol-header { background: linear-gradient(135deg, #1c1917 0%, #292524 65%, #431407 100%); color: #fff; border-bottom: 2px solid #ea580c; padding: 10px 16px; }
    .arbol-header .close { color: #fff; opacity: .85; font-size: 24px; }
    .arbol-title-wrap { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .arbol-body { background: #f5f5f4; padding: 12px; }
    .arbol-split { display: flex; flex-wrap: wrap; }
    .arbol-left-col { display: flex; flex-direction: column; }
    .arbol-toolbar-btns { display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 6px; align-items: center; }
    .arbol-tree-box {
        background: #ffffff; border: 1px solid #d6d3d1; border-radius: 6px;
        height: 455px; overflow-y: auto; padding: 6px; font-size: 12.5px;
    }
    .arbol-node {
        padding: 4px 7px; border-radius: 4px; cursor: pointer; display: flex; align-items: center; gap: 6px;
        border: 1px solid transparent; margin-bottom: 2px; user-select: none;
    }
    .arbol-node:hover { background: #f1f5f9; }
    .arbol-node.selected { background: #ffedd5; border-color: #fb923c; font-weight: 700; }
    .arbol-node.no-imprimir { background: #dcf1f2 !important; }
    .arbol-node.no-imprimir.selected { border-color: #0891b2; }
    .arbol-node-cap { font-weight: 700; color: #0369a1; }
    .arbol-node-sub { font-weight: 600; color: #475569; }
    .arbol-node-pt  { color: #1c1917; }
    .arbol-node-uni { color: #64748b; font-size: 11.5px; font-style: italic; }
    .arbol-totales-panel {
        margin-top: 8px; background: #fff; border: 1px solid #d6d3d1; border-radius: 6px; padding: 6px;
    }
    .arbol-tot-row { display: flex; gap: 6px; margin-bottom: 4px; }
    .arbol-tot-row:last-child { margin-bottom: 0; }
    .arbol-tot-cell {
        flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 4px 6px; text-align: right;
    }
    .arbol-tot-cell span { display: block; font-size: 10px; color: #64748b; font-weight: 600; }
    .arbol-tot-cell strong { font-size: 12px; color: #0f172a; }
    .arbol-tot-venta { background: #ecfeff; border-color: #67e8f9; }
    .arbol-tot-danger { background: #fef2f2; border-color: #fecaca; }
    .arbol-tot-blue { background: #eff6ff; border-color: #bfdbfe; }
    .arbol-tot-mo { background: #f0fdf4; border-color: #bbf7d0; }

    .arbol-tab-content { background: #ffffff; border: 1px solid #ddd; border-top: none; padding: 10px 12px; min-height: 515px; border-radius: 0 0 6px 6px; }
    .arbol-context-box { border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px 10px; margin-bottom: 8px; }
    .arbol-ctx-cap { background: #f8fafc; }
    .arbol-ctx-pt  { background: #f0f9ff; border-color: #bae6fd; }
    .gs-row-tight { margin-left: -4px; margin-right: -4px; }
    .gs-row-tight > [class*="col-"] { padding-left: 4px; padding-right: 4px; }
    .arbol-context-box label, .arbol-mid-controls label { font-size: 10.5px; margin-bottom: 2px; display: block; color: #475569; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .arbol-grid-card { border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px; background: #fff; margin-top: 8px; }
    .arbol-grid-hdr { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; font-weight: 700; font-size: 12px; color: #9a3412; }
    #arbol-g0-table th, #arbol-g1-table th, #arbol-g2-table th { font-size: 11px; background: #f8fafc; white-space: nowrap; }
    #arbol-g0-table td, #arbol-g1-table td, #arbol-g2-table td { padding: 3px 4px; vertical-align: middle; font-size: 12px; }
    .row-no-imprimir { background-color: #e0f2fe !important; }
    @media (max-width: 991px) { .arbol-tree-box { height: 260px; } }
</style>

<div class="container" id="bodyContent">

    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
        <h2 class="page-title" style="margin-bottom:8px;">
            {{ ($menu_origen ?? 'ventas') === 'proyectos' ? 'Proyectos' : 'Ventas' }} <span class="glyphicon glyphicon-menu-right"></span> Estudio Obra
        </h2>
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <span id="eo-bloqueo-badge" class="label label-danger" style="display:none; font-size:12px; padding:6px 10px;"></span>
            <span id="eo-conectados-badge" class="label label-default" style="display:none; font-size:11.5px; padding:5px 9px;"></span>
            <span id="eo-opcion-aceptada-badge" class="label label-success" style="display:none; font-size:12px; padding:6px 10px;"></span>
            <span id="eo-estado-badge" class="eo-status-pill eo-est-CF">CF · ESTUDIO</span>
        </div>
    </div>

    <form method="POST" class="form-horizontal" id="form-presupuestos" data-entidad="presupuestos" onsubmit="return false;">
        {{ csrf_field() }}

        {{-- BARRA DE BOTONES --}}
        <div class="buttons-area clearfix">
            <a class="borrar-presupuestos btn btn-custom btn-custom-red" id="btn-borrar-estudio" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue"
                title="Buscar Estudio Obra"
                data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false"
                data-entidad="presupuestos"
                data-campos-mostrar="id,PC_FEC,PC_REV,PC_CCL,PC_NMCL,PC_EST,PC_NETO,PC_TTT,PC_OBR"
                data-campos-cabecera="Nº Estudio,Fecha,Rev.,Cód. Cli.,Cliente / F.Cliente,Estado,Neto A,Total A,Obra">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="presupuestos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <button type="button" class="btn btn-custom btn-custom-blue" id="btn-abrir-arbol" title="Abrir editor jerárquico dl-arbol-ppto para la opción activa">
                <i class="glyphicon glyphicon-tree-conifer"></i> Árbol (dl-arbol-ppto)
            </button>

            <button type="button" class="btn btn-custom btn-custom-blue" id="btn-abrir-gantt" title="Abrir planificación y Diagrama de Gantt (dl-gantt)">
                <i class="glyphicon glyphicon-tasks"></i> Diagrama Gantt
            </button>

            <button type="button" class="btn btn-custom btn-custom-blue" id="btn-duplicar-estudio" title="Duplicar estudio (a_duplica_presu)">
                <i class="glyphicon glyphicon-duplicate"></i> Duplicar
            </button>

            <button type="button" class="btn btn-custom btn-custom-blue" id="btn-revisar-estudio" title="Generar nueva revisión desde Opción C (a_revisar)">
                <i class="glyphicon glyphicon-repeat"></i> Revisar
            </button>

            <button type="button" class="btn btn-custom btn-custom-blue" id="btn-cambiar-estado" title="Cambiar estado del Estudio Obra">
                <i class="glyphicon glyphicon-flag"></i> Estado
            </button>

            <button type="button" class="btn btn-custom btn-custom-blue" id="btn-abrir-imprimir" title="Imprimir Estudio Obra PDF">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>

            <button type="button" id="teclado-aceptar-ppto" class="aceptar-ppto-btn btn btn-custom btn-custom-blue" title="Generar Pedido Cliente desde estudio">
                <i class="glyphicon glyphicon-ok-circle"></i> <u>A</u>ceptar Ppto.
            </button>

            <button type="button" id="btn-guardar-estudio" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="presupuestos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_0">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')
        <div id="alert_presupuestos" class="alert" style="display:none;"></div>

        {{-- Campos Hidden de serialización para Laravel / gsBase --}}
        <input type="hidden" id="PC_EST" name="PC_EST" value="CF">
        <input type="hidden" id="PC_EST1" name="PC_EST1" value="CF">
        <input type="hidden" id="PC_EST2" name="PC_EST2" value="CF">
        <input type="hidden" id="PC_MOT" name="PC_MOT" value="">
        <input type="hidden" id="PC_FCE" name="PC_FCE" value="">
        <input type="hidden" id="PC_OAC" name="PC_OAC" value="">
        <input type="hidden" id="PC_GOBR" name="PC_GOBR" value="">
        <input type="hidden" id="PC_LNA" name="PC_LNA" value="[]">
        <input type="hidden" id="PC_LNA1" name="PC_LNA1" value="[]">
        <input type="hidden" id="PC_LNA2" name="PC_LNA2" value="[]">
        <input type="hidden" id="PC_CIND1" name="PC_CIND1" value="[]">
        <input type="hidden" id="PC_CIND2" name="PC_CIND2" value="[]">
        <input type="hidden" id="PC_CIND3" name="PC_CIND3" value="[]">
        <input type="hidden" id="PC_CDET" name="PC_CDET" value="[[1,1,1,1,1,1]]">
        <input type="hidden" id="PC_CDETR" name="PC_CDETR" value="[]">
        <input type="hidden" id="PC_FDC" name="PC_FDC" value="[]">
        <input type="hidden" id="PC_FDC1" name="PC_FDC1" value="[]">
        <input type="hidden" id="PC_FDC2" name="PC_FDC2" value="[]">
        <input type="hidden" id="PC_HEST" name="PC_HEST" value="[]">
        <input type="hidden" id="PC_HCE" name="PC_HCE" value="[]">
        <input type="hidden" id="CL_TPIVA" name="CL_TPIVA" value="0">
        <input type="hidden" id="CL_EMA" name="CL_EMA" value="">
        <input type="hidden" id="P_IVA" name="P_IVA" value="{{ json_encode(Auth::user()->p_iva ?? [[21,5.2],[10,1.4],[4,0.5],[0,0]]) }}">

        {{-- CABECERA PRINCIPAL --}}
        <div class="gs-grid-card">
            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="id">Código Estudio:</label>
                    <input type="text" id="id" name="id" class="form-control" value="{{ $valor_inicial ?? old('id') }}" readonly>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="PC_PCI">Ppto. Inicial / Rev / Últ:</label>
                    <div class="input-group input-group-sm" style="display:flex; gap:3px;">
                        <input type="text" id="PC_PCI" name="PC_PCI" class="form-control" readonly title="Presupuesto Inicial">
                        <input type="text" id="PC_REV" name="PC_REV" class="form-control text-center" style="max-width:44px;" readonly title="Nº Revisión">
                        <input type="text" id="PC_UREV" name="PC_UREV" class="form-control text-center" style="max-width:44px;" readonly title="Última Revisión">
                        <button type="button" id="btn-ir-urev" class="btn btn-xs btn-default" title="Ir a última revisión" style="display:none; height:32px;">
                            <i class="glyphicon glyphicon-share-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="PC_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                    <div class="calendario"><input type="text" id="PC_FEC" name="PC_FEC" class="form-control" required value="{{ old('PC_FEC', date('d/m/Y')) }}"></div>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="PC_FVT">Fecha Vto.:</label>
                    <div class="calendario"><input type="text" id="PC_FVT" name="PC_FVT" class="form-control"></div>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="PC_OBR">Obra Vinculada:</label>
                    <input type="text" id="PC_OBR" name="PC_OBR" class="form-control" readonly>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="PC_PROB"><span class="asterisco">(*)</span> Probabilidad:</label>
                    <select id="PC_PROB" name="PC_PROB" class="form-control"></select>
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="PC_TIPC"><span class="asterisco">(*)</span> Tipo Cliente:</label>
                    <select id="PC_TIPC" name="PC_TIPC" class="form-control">
                        <option value="C">C - Cliente</option>
                        <option value="F">F - Futuro Cliente</option>
                    </select>
                </div>
                <div class="col-sm-4 gs-field">
                    <label for="CL_DENO"><span class="asterisco">(*)</span> Cliente / Futuro Cliente:</label>
                    <div class="gs-fk-group">
                        <input type="text" id="PC_CCL" name="PC_CCL" class="form-control gs-fk-code" readonly>
                        <input type="text" id="CL_DENO" name="CL_DENO" class="form-control gs-fk-deno" readonly>
                        <button type="button" id="btn-buscar-cliente" class="in-form-btn buscar-clave-ajena"
                            data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false"
                            data-entidad="clientes"
                            data-campos-mostrar="id,CL_DENO,CL_POB,CL_EMA,CL_TEL"
                            data-campos-cabecera="Cliente,Nombre Cliente,Población,E-mail,Teléfonos">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="PC_ATEN">Atención de:</label>
                    <input type="text" id="PC_ATEN" name="PC_ATEN" list="datalist-contactos-cli" class="form-control">
                    <datalist id="datalist-contactos-cli"></datalist>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="CL_POB">Población:</label>
                    <input type="text" id="CL_POB" name="CL_POB" class="form-control" readonly>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="CL_TEL">Teléfono:</label>
                    <input type="text" id="CL_TEL" name="CL_TEL" class="form-control" readonly>
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-3 gs-field">
                    <label for="VD_DENO"><span class="asterisco">(*)</span> Consultor Comercial:</label>
                    <div class="gs-fk-group">
                        <input type="text" id="PC_VD" name="PC_VD" class="form-control gs-fk-code" readonly>
                        <input type="text" id="VD_DENO" name="VD_DENO" class="form-control gs-fk-deno" readonly>
                        <button type="button" class="in-form-btn buscar-clave-ajena"
                            data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false"
                            data-entidad="vendedores"
                            data-campos-mostrar="id,VD_DENO,VD_POB,VD_EMA,VD_TEL"
                            data-campos-cabecera="Cód.,Nombre,Población,E-mail,Teléfonos">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="PC_NGES"><span class="asterisco">(*)</span> Jefe de Obra:</label>
                    <div class="gs-fk-group">
                        <input type="text" id="PC_GES" name="PC_GES" class="form-control gs-fk-code" readonly>
                        <input type="text" id="PC_NGES" name="PC_NGES" class="form-control gs-fk-deno" readonly>
                        <button type="button" class="in-form-btn buscar-clave-ajena"
                            data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false"
                            data-entidad="vendedores" data-entidad-e="vendedores_ges"
                            data-campos-mostrar="id,VD_DENO,VD_POB,VD_EMA,VD_TEL"
                            data-campos-cabecera="Cód.,Nombre Jefe Obra,Población,E-mail,Teléfonos">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="PC_TPO"><span class="asterisco">(*)</span> Tipo de Obra:</label>
                    <select id="PC_TPO" name="PC_TPO" class="form-control"></select>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="AM_DENO">Almacén:</label>
                    <div class="gs-fk-group">
                        <input type="text" id="PC_ALM" name="PC_ALM" class="form-control gs-fk-code" readonly>
                        <input type="text" id="AM_DENO" name="AM_DENO" class="form-control gs-fk-deno" readonly>
                        <button type="button" class="in-form-btn buscar-clave-ajena"
                            data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false"
                            data-entidad="almacenes"
                            data-campos-mostrar="id,AM_DENO"
                            data-campos-cabecera="Cód.,Almacén">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="PC_UBIC">Ubicación Obra:</label>
                    <input type="text" id="PC_UBIC" name="PC_UBIC" class="form-control">
                </div>
            </div>
        </div>

        {{-- PESTAÑAS PRINCIPALES --}}
        <ul class="nav nav-tabs" id="eo-main-tabs">
            <li class="active"><a href="#eo-tab-general" data-toggle="tab">General (Opciones A/B/C)</a></li>
            <li><a href="#eo-tab-detalle" data-toggle="tab">Detalle Líneas</a></li>
            <li><a href="#eo-tab-fechas" data-toggle="tab">Fechas y CRM</a></li>
            <li><a href="#eo-tab-costes" data-toggle="tab" id="nav-tab-costes">Costes Detallados</a></li>
            <li><a href="#eo-tab-familias" data-toggle="tab" id="nav-tab-familias">Familias Coste</a></li>
            <li><a href="#eo-tab-docs" data-toggle="tab" id="nav-tab-docs">Documentación</a></li>
            <li><a href="#eo-tab-notas" data-toggle="tab">Notas y Portada</a></li>
        </ul>

        <div class="tab-content" style="background:#fff; border:1px solid #ddd; border-top:none;">

            {{-- TAB 1: GENERAL (SUBTABS OPCION A, B, C) --}}
            <div id="eo-tab-general" class="tab-pane fade in active gs-panel-body">
                <ul class="nav nav-pills" id="eo-opt-tabs" style="margin-bottom:12px;">
                    <li class="active"><a href="#eo-gen-A" data-toggle="tab" data-opc="A">Opción A <span class="badge" id="badge-cnt-A">0</span></a></li>
                    <li><a href="#eo-gen-B" data-toggle="tab" data-opc="B">Opción B <span class="badge" id="badge-cnt-B">0</span></a></li>
                    <li><a href="#eo-gen-C" data-toggle="tab" data-opc="C">Opción C <span class="badge" id="badge-cnt-C">0</span></a></li>
                </ul>

                <div class="tab-content">
                    @foreach (['A' => '', 'B' => '1', 'C' => '2'] as $opc => $suf)
                    <div id="eo-gen-{{ $opc }}" class="tab-pane fade {{ $opc === 'A' ? 'in active' : '' }}">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">
                                <span>Condiciones y Totales — Opción {{ $opc }}</span>
                                <div style="display:flex; gap:6px;">
                                    @if($opc !== 'A')
                                    <button type="button" class="btn btn-xs btn-default eo-btn-copiar-opc" data-destino="{{ $opc }}">
                                        <i class="glyphicon glyphicon-copy"></i> Copiar desde Opción {{ $opc === 'B' ? 'A' : 'B' }}
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-xs btn-warning eo-btn-coeficientes" data-opc="{{ $opc }}">
                                        <i class="glyphicon glyphicon-stats"></i> Coeficientes Indirectos (G.G. / B.I.)
                                    </button>
                                    <button type="button" class="btn btn-xs btn-primary eo-btn-open-tree" data-opc="{{ $opc }}">
                                        <i class="glyphicon glyphicon-tree-conifer"></i> Abrir Árbol Opción {{ $opc }}
                                    </button>
                                </div>
                            </div>

                            <div class="row gs-row">
                                <div class="col-sm-6 gs-field">
                                    <label for="PC_DSC{{ $suf }}">@if($opc==='A')<span class="asterisco">(*)</span> @endif Descripción Estudio (Opción {{ $opc }}):</label>
                                    <textarea id="PC_DSC{{ $suf }}" name="PC_DSC{{ $suf }}" class="form-control" rows="2"></textarea>
                                </div>
                                <div class="col-sm-6 gs-field">
                                    <label for="PC_OBS{{ $suf }}">Observaciones Cliente (Opción {{ $opc }}):</label>
                                    <textarea id="PC_OBS{{ $suf }}" name="PC_OBS{{ $suf }}" class="form-control" rows="2"></textarea>
                                </div>
                            </div>

                            <div class="row gs-row">
                                <div class="col-sm-4 gs-field">
                                    <label for="FP_DENO{{ $suf }}">Forma de Pago:</label>
                                    <div class="gs-fk-group">
                                        <input type="text" id="PC_FP{{ $suf }}" name="PC_FP{{ $suf }}" class="form-control gs-fk-code" readonly>
                                        <input type="text" id="FP_DENO{{ $suf }}" name="FP_DENO{{ $suf }}" class="form-control gs-fk-deno" readonly>
                                        <button type="button" class="in-form-btn buscar-clave-ajena"
                                            data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false"
                                            data-entidad="fpago" @if($suf !== '') data-entidad-e="fpago{{ $suf }}" @endif
                                            data-campos-mostrar="id,FP_DENO,FP_NVT,FP_CART,FP_TIPO"
                                            data-campos-cabecera="Cód.,Forma Pago,Vtos.,Cartera,Tipo">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-sm-2 gs-field">
                                    <label>% Dto. Gral:</label>
                                    <input type="number" step="0.01" min="0" max="99.99" id="PC_DTG{{ $suf }}" name="PC_DTG{{ $suf }}" class="form-control text-right eo-recalc-trigger" data-opc="{{ $opc }}" value="0">
                                </div>
                                <div class="col-sm-2 gs-field">
                                    <label>% Dto. P.P.:</label>
                                    <input type="number" step="0.01" min="0" max="99.99" id="PC_DTP{{ $suf }}" name="PC_DTP{{ $suf }}" class="form-control text-right eo-recalc-trigger" data-opc="{{ $opc }}" value="0">
                                </div>
                                <div class="col-sm-2 gs-field">
                                    <label>% / Gtos. Fin.:</label>
                                    <div style="display:flex; gap:3px;">
                                        <input type="number" step="0.01" id="PC_PGF{{ $suf }}" name="PC_PGF{{ $suf }}" class="form-control text-right eo-pgf-trigger" data-opc="{{ $opc }}" value="0" style="width:45% !important;">
                                        <input type="number" step="0.01" id="PC_GFIN{{ $suf }}" name="PC_GFIN{{ $suf }}" class="form-control text-right eo-recalc-trigger" data-opc="{{ $opc }}" value="0">
                                    </div>
                                </div>
                                <div class="col-sm-2 gs-field">
                                    <label>Transporte:</label>
                                    <input type="number" step="0.01" id="PC_CTR{{ $suf }}" name="PC_CTR{{ $suf }}" class="form-control text-right eo-recalc-trigger" data-opc="{{ $opc }}" value="0">
                                </div>
                            </div>

                            {{-- Totales calculados Opción --}}
                            <div class="eo-kpi-strip">
                                <div class="eo-kpi-box"><span>Bruto</span><strong id="VIEW_BRU_{{ $opc }}">0,00 €</strong><input type="hidden" id="PC_BRU{{ $suf }}" name="PC_BRU{{ $suf }}" value="0"></div>
                                <div class="eo-kpi-box"><span>Dtos. Gral/PP</span><strong id="VIEW_TDT_{{ $opc }}">0,00 €</strong><input type="hidden" id="PC_TDG{{ $suf }}" name="PC_TDG{{ $suf }}" value="0"><input type="hidden" id="PC_TPP{{ $suf }}" name="PC_TPP{{ $suf }}" value="0"></div>
                                <div class="eo-kpi-box"><span>Neto</span><strong id="VIEW_NETO_{{ $opc }}">0,00 €</strong><input type="hidden" id="PC_NETO{{ $suf }}" name="PC_NETO{{ $suf }}" value="0"></div>
                                <div class="eo-kpi-box"><span>Impuestos</span><strong id="VIEW_IMPU_{{ $opc }}">0,00 €</strong><input type="hidden" id="PC_IMPU{{ $suf }}" name="PC_IMPU{{ $suf }}" value="0"></div>
                                <div class="eo-kpi-box eo-kpi-highlight"><span>Total Estudio</span><strong id="VIEW_TTT_{{ $opc }}">0,00 €</strong><input type="hidden" id="PC_TTT{{ $suf }}" name="PC_TTT{{ $suf }}" value="0"></div>
                                <div class="eo-kpi-box"><span>Coste Venta</span><strong id="VIEW_COV_{{ $opc }}">0,00 €</strong><input type="hidden" id="PC_COV{{ $suf }}" name="PC_COV{{ $suf }}" value="0"></div>
                                <div class="eo-kpi-box eo-kpi-green"><span>Beneficio</span><strong id="VIEW_BENE_{{ $opc }}">0,00 € (0 %)</strong><input type="hidden" id="PC_BENE{{ $suf }}" name="PC_BENE{{ $suf }}" value="0"><input type="hidden" id="PC_PBN{{ $suf }}" name="PC_PBN{{ $suf }}" value="0"></div>
                                <div class="eo-kpi-box"><span>% Mano Obra</span><strong id="VIEW_PMO_{{ $opc }}">0,00 %</strong><input type="hidden" id="PC_PMO{{ $suf }}" name="PC_PMO{{ $suf }}" value="0"></div>
                            </div>

                            {{-- Desglose Bases IVA e Indirectos --}}
                            <div class="row" style="margin-top:10px;">
                                <div class="col-sm-6">
                                    <table class="table table-bordered table-condensed" style="margin-bottom:0; font-size:12px;">
                                        <thead><tr style="background:#f8fafc;"><th>Base Imponible</th><th class="text-right">Tipo</th><th class="text-right">Cuota IVA</th><th class="text-right">Req.</th></tr></thead>
                                        <tbody id="tbody-bases-{{ $opc }}"><tr><td colspan="4" class="text-center text-muted">Sin bases</td></tr></tbody>
                                    </table>
                                </div>
                                <div class="col-sm-6">
                                    <table class="table table-bordered table-condensed" style="margin-bottom:0; font-size:12px;">
                                        <thead><tr style="background:#f8fafc;"><th>Concepto Coeficiente</th><th class="text-right">%</th><th class="text-right">Importe (€)</th></tr></thead>
                                        <tbody id="tbody-cind-{{ $opc }}"><tr><td colspan="3" class="text-center text-muted">Sin coeficientes indirectos</td></tr></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- TAB 2: DETALLE LÍNEAS --}}
            <div id="eo-tab-detalle" class="tab-pane fade gs-panel-body">
                <ul class="nav nav-pills" id="eo-det-tabs" style="margin-bottom:10px;">
                    <li class="active"><a href="#eo-det-A" data-toggle="tab" data-opc="A">Líneas Opción A</a></li>
                    <li><a href="#eo-det-B" data-toggle="tab" data-opc="B">Líneas Opción B</a></li>
                    <li><a href="#eo-det-C" data-toggle="tab" data-opc="C">Líneas Opción C</a></li>
                </ul>
                <div class="tab-content">
                    @foreach (['A', 'B', 'C'] as $opc)
                    <div id="eo-det-{{ $opc }}" class="tab-pane fade {{ $opc === 'A' ? 'in active' : '' }}">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">
                                <span>Partidas del Estudio — Opción {{ $opc }}</span>
                                <div style="display:flex; gap:6px;">
                                    <button type="button" class="btn btn-xs btn-primary eo-btn-open-tree" data-opc="{{ $opc }}">
                                        <i class="glyphicon glyphicon-tree-conifer"></i> Editar en Árbol (dl-arbol-ppto)
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive" style="max-height:380px; overflow-y:auto;">
                                <table class="table table-bordered table-condensed table-hover" style="font-size:12px;">
                                    <thead>
                                        <tr style="background:#f8fafc;">
                                            <th style="width:75px;">Orden</th>
                                            <th style="width:90px;">Capítulo</th>
                                            <th style="width:95px;">Cód. Partida</th>
                                            <th>Denominación</th>
                                            <th class="text-right" style="width:90px;">Uds. Venta</th>
                                            <th class="text-right" style="width:90px;">PVP</th>
                                            <th class="text-right" style="width:65px;">%Dto</th>
                                            <th class="text-right" style="width:100px;">Importe</th>
                                            <th class="text-right" style="width:90px;">P. Coste</th>
                                            <th class="text-center" style="width:70px;">No Imp.</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-lna-{{ $opc }}">
                                        <tr><td colspan="10" class="text-center text-muted">Sin partidas. Abre el editor en Árbol para añadir capítulos y partidas.</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- TAB 3: FECHAS Y CRM --}}
            <div id="eo-tab-fechas" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <div class="col-sm-3 gs-field"><label>Fecha Terminación:</label><div class="calendario"><input type="text" id="PC_FTER" name="PC_FTER" class="form-control"></div></div>
                    <div class="col-sm-3 gs-field"><label>Fecha Entrega Ppto.:</label><div class="calendario"><input type="text" id="PC_FEP" name="PC_FEP" class="form-control"></div></div>
                    <div class="col-sm-3 gs-field"><label>Fecha Prev. Contratación:</label><div class="calendario"><input type="text" id="PC_FPC" name="PC_FPC" class="form-control"></div></div>
                    <div class="col-sm-3 gs-field"><label>Fecha Prev. Ejecución:</label><div class="calendario"><input type="text" id="PC_FPE" name="PC_FPE" class="form-control"></div></div>
                </div>
                <div class="row gs-row">
                    <div class="col-sm-4 gs-field"><label>Asunto:</label><input type="text" id="PC_ASU" name="PC_ASU" class="form-control"></div>
                    <div class="col-sm-4 gs-field"><label>Motivo Rechazo:</label><input type="text" id="PC_MOT_VIEW" class="form-control" readonly></div>
                    <div class="col-sm-4 gs-field"><label>Nombre Prescriptor:</label><input type="text" id="PC_NMPR" name="PC_NMPR" class="form-control"></div>
                </div>
                <div class="gs-grid-card" style="margin-top:10px;">
                    <div class="gs-grid-title"><span>Histórico de Cambios de Estado (PC_HCE)</span></div>
                    <table class="table table-bordered table-condensed" style="font-size:12px;">
                        <thead><tr style="background:#f8fafc;"><th>Fecha Cambio</th><th>Estado Ant.</th><th>Estado Nuevo</th><th>Usuario</th></tr></thead>
                        <tbody id="tbody-hce"><tr><td colspan="4" class="text-center text-muted">Sin movimientos de estado</td></tr></tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 4: COSTES DETALLADOS --}}
            <div id="eo-tab-costes" class="tab-pane fade gs-panel-body">
                <div id="cdet-disabled-msg" class="alert alert-warning" style="display:none;">
                    Módulo de Costes Detallados no instalado en parámetros (`P_MODOPC`).
                </div>
                <div class="gs-grid-card">
                    <div class="gs-grid-title">
                        <span>Coeficientes de Aplicación y Corrección</span>
                        <div style="display:flex; gap:6px; align-items:center;">
                            <select id="CDET_OPC_APLICAR" class="form-control input-sm" style="width:120px;">
                                <option value="A">Opción A</option>
                                <option value="B">Opción B</option>
                                <option value="C">Opción C</option>
                            </select>
                            <button type="button" class="btn btn-xs btn-warning" id="btn-aplicar-cdet">
                                <i class="glyphicon glyphicon-flash"></i> Aplicar Coeficientes a Opción
                            </button>
                        </div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field"><label>M.O. Albañilería</label><input type="number" step="0.001" id="CDET_0" class="form-control text-right cdet-input" value="1"></div>
                        <div class="col-sm-2 gs-field"><label>Mat. Estructura</label><input type="number" step="0.001" id="CDET_1" class="form-control text-right cdet-input" value="1"></div>
                        <div class="col-sm-2 gs-field"><label>M.O. Estructura</label><input type="number" step="0.001" id="CDET_2" class="form-control text-right cdet-input" value="1"></div>
                        <div class="col-sm-2 gs-field"><label>Industriales</label><input type="number" step="0.001" id="CDET_3" class="form-control text-right cdet-input" value="1"></div>
                        <div class="col-sm-2 gs-field"><label>Industriales 2</label><input type="number" step="0.001" id="CDET_4" class="form-control text-right cdet-input" value="1"></div>
                        <div class="col-sm-2 gs-field"><label>Mat. Albañilería</label><input type="number" step="0.001" id="CDET_5" class="form-control text-right cdet-input" value="1"></div>
                    </div>
                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label>Coeficiente de Corrección (PC_CCOR):</label>
                            <input type="number" step="0.001" id="PC_CCOR" name="PC_CCOR" class="form-control text-right" value="1">
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 5: FAMILIAS COSTE --}}
            <div id="eo-tab-familias" class="tab-pane fade gs-panel-body">
                <div class="gs-grid-card">
                    <div class="gs-grid-title">
                        <span>Familias de Coste por Partida</span>
                        <button type="button" class="btn btn-xs btn-primary" id="btn-generar-fdc">
                            <i class="glyphicon glyphicon-refresh"></i> Cargar Capítulos y Partidas
                        </button>
                    </div>
                    <table class="table table-bordered table-condensed" style="font-size:12px;">
                        <thead><tr style="background:#f8fafc;"><th>Opción</th><th>Capítulo</th><th>Partida</th><th>Familia Costes</th><th>Nº Línea</th></tr></thead>
                        <tbody id="tbody-fdc"><tr><td colspan="5" class="text-center text-muted">Sin familias de coste asignadas</td></tr></tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 6: DOCUMENTACIÓN (dpresupuestos) --}}
            <div id="eo-tab-docs" class="tab-pane fade gs-panel-body">
                <div class="gs-grid-card">
                    <div class="gs-grid-title">
                        <span>Documentación Adjunta (dpresupuestos)</span>
                        <div style="display:flex; gap:6px; align-items:center;">
                            <input type="file" id="eo-doc-file" style="display:inline-block; font-size:12px;">
                            <button type="button" class="btn btn-xs btn-primary" id="btn-subir-doc">
                                <i class="glyphicon glyphicon-upload"></i> Subir Documento
                            </button>
                        </div>
                    </div>
                    <table class="table table-bordered table-condensed table-hover" style="font-size:12.5px;">
                        <thead><tr style="background:#f8fafc;"><th>Nombre Archivo</th><th>Descripción</th><th>Fecha</th><th>Autor</th><th style="width:120px;">Acciones</th></tr></thead>
                        <tbody id="tbody-eo-docs"><tr><td colspan="5" class="text-center text-muted">Guarde o seleccione un Estudio Obra para gestionar su documentación.</td></tr></tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 7: NOTAS Y PORTADA --}}
            <div id="eo-tab-notas" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <div class="col-sm-4 gs-field">
                        <label for="PC_CART">Código Carta / Portada:</label>
                        <select id="PC_CART" name="PC_CART" class="form-control"></select>
                    </div>
                </div>
                <div class="row gs-row">
                    <div class="col-sm-6 gs-field">
                        <label for="PC_NOTI">Notas Internas:</label>
                        <textarea id="PC_NOTI" name="PC_NOTI" class="form-control" rows="6"></textarea>
                    </div>
                    <div class="col-sm-6 gs-field">
                        <label for="PC_CAR">Texto Portada / Carta:</label>
                        <textarea id="PC_CAR" name="PC_CAR" class="form-control" rows="6"></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Metadatos para functions.js / scripts.js --}}
        <input type="hidden" data-entidad="presupuestos"
            data-campos="id,PC_PCI,PC_REV,PC_UREV,PC_TIPC,PC_CCL,CL_DENO,CL_POB,CL_TEL,CL_TPIVA,CL_EMA,PC_FEC,PC_FVT,PC_VD,VD_DENO,PC_GES,PC_NGES,PC_ALM,AM_DENO,PC_ATEN,PC_TPO,PC_PROB,PC_UBIC,PC_OBR,PC_FP,FP_DENO,PC_DTG,PC_DTP,PC_PGF,PC_GFIN,PC_CTR,PC_EST,PC_FP1,FP_DENO1,PC_DTG1,PC_DTP1,PC_PGF1,PC_GFIN1,PC_CTR1,PC_FP2,FP_DENO2,PC_DTG2,PC_DTP2,PC_PGF2,PC_GFIN2,PC_CTR2"
            data-campos-boleanos="" data-campos-select="PC_TIPC,PC_TPO,PC_PROB,PC_CART"
            data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_CCL,CL_DENO,CL_POB,CL_TEL,CL_FPAG|PC_FP,FP_DENO,CL_DTO|PC_DTG,CL_DTPP|PC_DTP,CL_VEN|PC_VD,VD_DENO,CL_TPIVA,CL_EMA">
        <input type="hidden" data-entidad="fclientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_CCL,FC_DENO|CL_DENO,FC_POB|CL_POB,FC_TEL|CL_TEL,FC_FPAG|PC_FP,FP_DENO,FC_DTO|PC_DTG,FC_DTPP|PC_DTP,FC_VEN|PC_VD,VD_DENO,FC_TPIVA|CL_TPIVA,FC_EMA|CL_EMA">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_ALM,AM_DENO">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_VD,VD_DENO">
        <input type="hidden" data-entidad="vendedores_ges" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_GES,VD_DENO|PC_NGES">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_FP,FP_DENO">
        <input type="hidden" data-entidad="fpago1" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_FP1,FP_DENO|FP_DENO1">
        <input type="hidden" data-entidad="fpago2" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_FP2,FP_DENO|FP_DENO2">
    </form>
</div>

@include('layouts.partials.dl_arbol_ppto')
@include('layouts.formulario_busqueda')

<script src="{{ asset('js/estudio_obra.js') }}?v=1.0"></script>
@endsection
