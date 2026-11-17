@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.archivos_menu')

<style>
    /* Adaptación visual fiel a gsPgs (export_ay_obras/03_ventanas_gspgs/ventanas/articulos.json) */
    #form-articulos .gs-panel-body {
        padding: 16px 20px;
    }
    #form-articulos .gs-row {
        margin-bottom: 10px;
    }
    #form-articulos .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-articulos .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 8px;
        font-size: 13px;
    }
    #form-articulos .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-articulos .gs-fk-group .gs-fk-code {
        width: 78px !important;
        flex: 0 0 78px;
        text-align: center;
        font-weight: 600;
    }
    #form-articulos .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
    }
    #form-articulos .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
    }
    #form-articulos .gs-thumb-box {
        border: 2px solid #d6d3d1;
        border-radius: 8px;
        background: #fafaf9;
        height: 155px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        overflow: hidden;
        padding: 6px;
        text-align: center;
        transition: border-color 0.15s ease;
    }
    #form-articulos .gs-thumb-box:hover {
        border-color: #ea580c;
    }
    #form-articulos .gs-thumb-box img {
        max-width: 100%;
        max-height: 120px;
        object-fit: contain;
    }
    #form-articulos .gs-grid-card {
        border: 1px solid #e7e5e4;
        border-radius: 8px;
        background: #ffffff;
        padding: 10px 12px;
        margin-bottom: 14px;
        box-shadow: 0 1px 2px rgba(28, 25, 23, 0.04);
    }
    #form-articulos .gs-grid-title {
        font-size: 13px;
        font-weight: 700;
        color: #9a3412;
        background: #fff7ed;
        border-left: 3px solid #ea580c;
        padding: 5px 10px;
        margin-bottom: 8px;
        border-radius: 4px;
    }
    #form-articulos .gs-banner-red {
        background: #fff1f2;
        color: #be123c;
        border: 1px solid #fecdd3;
        font-weight: 700;
        text-align: center;
        padding: 5px 10px;
        border-radius: 5px;
        margin-bottom: 8px;
        letter-spacing: 0.04em;
    }
    #form-articulos .gs-chart-title {
        background: #fefce8;
        color: #1e3a8a;
        border: 1px solid #fde047;
        font-weight: 700;
        font-style: italic;
        text-align: center;
        padding: 6px 10px;
        border-radius: 5px;
        margin-bottom: 8px;
    }
    #form-articulos #tabs.nav-tabs > li > a {
        padding: 9px 8px;
    }
    #form-articulos .titulo-pestanya {
        font-size: 11.5px;
    }
    /* Ocultar columna auxiliar interna de relación en AR_DES manteniendo su nodo en el DOM para datagrids.js */
    #tabla_ar_des th:nth-child(3),
    #tabla_ar_des td:nth-child(3),
    #form_ar_des td.col-aux-des {
        display: none !important;
    }
    #form-articulos .table-fechas-fijas td,
    #form-articulos .table-fechas-fijas th {
        padding: 5px 8px !important;
        vertical-align: middle !important;
        font-size: 12.5px;
    }
    #form-articulos .table-histo-meses th,
    #form-articulos .table-histo-meses td {
        padding: 3px 6px !important;
        font-size: 12px;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página (TITULO en articulos.json) -->
    <h2 class="page-title">
        Archivos <span class="glyphicon glyphicon-menu-right"></span> Partidas y Unitarios (Artículos)
        <span id="badge-estado-articulo" class="label label-danger" style="display:none; margin-left:auto; font-size:12px;">ARTÍCULO ELIMINADO / INACTIVO</span>
    </h2>

    <!-- Formulario principal de artículos (VR_FIJAS: ARP=articulos, IDCOD=CDAR, NBXP=TBG) -->
    <form method="POST" class="form-horizontal" id="form-articulos" data-entidad="articulos" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Pestañas (TABBOX TBG en articulos.json) -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">1. General</h3></a></li>
            <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">2. Ofertas</h3></a></li>
            <li><a href="#tab3" data-toggle="tab"><h3 class="titulo-pestanya">3. Imagen</h3></a></li>
            <li><a href="#tab4" data-toggle="tab"><h3 class="titulo-pestanya">4. Descompuestos</h3></a></li>
            <li><a href="#tab5" data-toggle="tab"><h3 class="titulo-pestanya">5. Documentación</h3></a></li>
            <li><a href="#tab6" data-toggle="tab"><h3 class="titulo-pestanya">6. Hist. Ventas</h3></a></li>
            <li><a href="#tab7" data-toggle="tab"><h3 class="titulo-pestanya">7. Hist. Compras</h3></a></li>
            <li><a href="#tab8" data-toggle="tab"><h3 class="titulo-pestanya">8. Diag. Ventas</h3></a></li>
            <li><a href="#tab9" data-toggle="tab"><h3 class="titulo-pestanya">9. Diag. Compras</h3></a></li>
            <li><a href="#tab10" data-toggle="tab"><h3 class="titulo-pestanya">10. Informática</h3></a></li>
        </ul>

        <div class="tab-content clearfix">

            <!-- Barra de botones superior (P3 en articulos.json: B1..B6, BTIE, BTW, BTD, BIM, BTEXCEL, BTS) -->
            <div class="buttons-area clearfix">
                <!-- B6: Borrar / Inactivar (AR_SIT = 'E') -->
                <a id="teclado-borrar" class="borrar-articulos btn btn-custom btn-custom-red" onClick="javascript: return confirm('En ay_obras no se permite el borrado físico. ¿Desea marcar este artículo como Eliminado/Inactivo (AR_SIT = E)?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> <u>B</u>orrar
                </a>

                <!-- BTEXCEL: Importar XLSX (ws-import-xlsx) -->
                <button type="button" id="btn-btexcel-xlsx" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-importar-xlsx" title="Importar Partidas desde Plantilla Xlsx">
                    <i class="glyphicon glyphicon-file"></i> Importar XLSX
                </button>

                <!-- BIM: Importa BC3 (dl-importa_bc3_articulos) -->
                <button type="button" id="btn-bim-bc3" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-importar-bc3" title="Importa las partidas de un fichero BC3">
                    <i class="glyphicon glyphicon-upload"></i> Importa BC3
                </button>

                <!-- BTW: Listados (a_SEL_INFO) -->
                <button type="button" id="btn-btw-listados" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-listados-articulos" title="Listados e Informes de Partidas y Artículos">
                    <i class="glyphicon glyphicon-list-alt"></i> <u>L</u>istados
                </button>

                <!-- BTD: Duplicar -->
                <button type="button" id="btn-duplicar-articulo" class="btn btn-custom btn-custom-blue" title="Duplica el artículo actual con un nuevo código">
                    <i class="glyphicon glyphicon-duplicate"></i> <u>D</u>uplicar
                </button>

                <!-- BTIE: Sitio Web -->
                <button type="button" id="btn-abrir-web" class="btn btn-custom btn-custom-blue" title="Muestra Página Internet de Descripción Producto, si Existe">
                    <i class="glyphicon glyphicon-globe"></i> Web
                </button>

                <!-- BTS: Buscar -->
                <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Partidas y Artículos" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO,AR_TIPO,AR_FMV,AR_REF,AR_PCO,AR_PVP" data-campos-cabecera="Código, Denominación, Tipo, Ud., Referencia, P.Coste, PVP">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </button>

                <!-- B4: Nuevo -->
                <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- B5: Guardar -->
                <button type="submit" id="teclado-guardar" onClick="javascript: return validarAntesDeGuardar();" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>

                <!-- Ayuda -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_8">
                    <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </a>
            </div>

            @include('errors.errors')
            @include('errors.errors-and-messages')

            <!-- =================================================================
                 PESTAÑA 1: GENERAL (PN11 en articulos.json)
                 ================================================================= -->
            <div id="tab1" class="tab-pane fade in active gs-panel-body">

                <!-- Campos ocultos de PN11 (edi="i" en articulos.json) -->
                <input type="hidden" id="AR_BAR" name="AR_BAR" value="{{ old('AR_BAR') }}">
                <input type="hidden" id="AR_UDC" name="AR_UDC" value="{{ old('AR_UDC') }}">
                <input type="hidden" id="AR_UDP" name="AR_UDP" value="{{ old('AR_UDP') }}">
                <input type="hidden" id="AR_PUD" name="AR_PUD" value="{{ old('AR_PUD') }}">
                <input type="hidden" id="AR_GAR" name="AR_GAR" value="{{ old('AR_GAR', '730') }}">
                <input type="hidden" id="AR_RFS" name="AR_RFS" value="{{ old('AR_RFS') }}">

                <!-- FILA 1 (y=1.28..1.33): CDAR, AR_DENO, AR_TIPO, AR_PST, AR_TIVA, AR_FMV, AR_SIT -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="id">Código:</label>
                        <input type="text" id="id" name="id" maxlength="6" class="form-control" value="{{ old('id') }}" readonly="readonly">
                    </div>

                    <div class="col-sm-4 gs-field">
                        <label for="AR_DENO"><span class="asterisco">(*)</span> Denominación Partida:</label>
                        <input type="text" id="AR_DENO" name="AR_DENO" maxlength="70" required="required" class="form-control" value="{{ old('AR_DENO') }}" title="Denominación Artículo">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="AR_TIPO"><span class="asterisco">(*)</span> Tipo Art.:</label>
                        <select id="AR_TIPO" name="AR_TIPO" required="required" class="form-control" title="U-Unitario | D-Descompuesto">
                            <option value="U" {{ old('AR_TIPO', 'U') == 'U' ? 'selected' : '' }}>U - Unitario</option>
                            <option value="D" {{ old('AR_TIPO') == 'D' ? 'selected' : '' }}>D - Descompuesto</option>
                        </select>
                    </div>

                    <div class="col-sm-1 gs-field">
                        <label for="AR_PST">Stock?:</label>
                        <select id="AR_PST" name="AR_PST" class="form-control" title="N = El artículo no es de Stock">
                            <option value="" {{ old('AR_PST') == '' ? 'selected' : '' }}>Sí</option>
                            <option value="N" {{ old('AR_PST') == 'N' ? 'selected' : '' }}>N - No</option>
                        </select>
                    </div>

                    <div class="col-sm-1 gs-field">
                        <label for="AR_TIVA">Tipo IVA:</label>
                        <select id="AR_TIVA" name="AR_TIVA" class="form-control" title="Tipo de IVA">
                            <option value="0" {{ old('AR_TIVA', '0') == '0' ? 'selected' : '' }}>0 - General (21%)</option>
                            <option value="1" {{ old('AR_TIVA') == '1' ? 'selected' : '' }}>1 - Reducido (10%)</option>
                            <option value="2" {{ old('AR_TIVA') == '2' ? 'selected' : '' }}>2 - Superred. (4%)</option>
                            <option value="3" {{ old('AR_TIVA') == '3' ? 'selected' : '' }}>3 - Exento (0%)</option>
                        </select>
                    </div>

                    <div class="col-sm-1 gs-field">
                        <label for="AR_FMV">Frm. Vta.:</label>
                        <select id="AR_FMV" name="AR_FMV" class="form-control" title="Formato de Venta">
                            <option value="">--</option>
                            <option value="UD" {{ old('AR_FMV') == 'UD' ? 'selected' : '' }}>UD - Unidades</option>
                            <option value="M2" {{ old('AR_FMV') == 'M2' ? 'selected' : '' }}>M2 - Metros cuadrados</option>
                            <option value="M3" {{ old('AR_FMV') == 'M3' ? 'selected' : '' }}>M3 - Metros cúbicos</option>
                            <option value="ML" {{ old('AR_FMV') == 'ML' ? 'selected' : '' }}>ML - Metros lineales</option>
                            <option value="KG" {{ old('AR_FMV') == 'KG' ? 'selected' : '' }}>KG - Kilos</option>
                            <option value="LT" {{ old('AR_FMV') == 'LT' ? 'selected' : '' }}>LT - Litros</option>
                        </select>
                    </div>

                    <div class="col-sm-1 gs-field">
                        <label for="AR_SIT">Estado:</label>
                        <select id="AR_SIT" name="AR_SIT" class="form-control" title="Situación / Estado del Artículo">
                            <option value="" {{ old('AR_SIT') == '' ? 'selected' : '' }}>Activo</option>
                            <option value="E" {{ old('AR_SIT') == 'E' ? 'selected' : '' }}>E - Eliminado</option>
                        </select>
                    </div>
                </div>

                <!-- BLOQUE CENTRAL (y=3.06..10.33): Miniatura PNI0/IMG0 a la izquierda (x=6p, w=10) + Filas 2, 3, 4 y 5 a la derecha (x=11..67) -->
                <div class="row gs-row">
                    <!-- Miniatura PNI0 / IMG0 -->
                    <div class="col-sm-2">
                        <div class="gs-thumb-box" onclick="$('#tabs a[href=\'#tab3\']').tab('show');" title="Pulse para ir a la pestaña 3. Imagen">
                            <img id="IMG0" src="" alt="Sin imagen" style="display:none;">
                            <div id="IMG0_placeholder" class="text-muted" style="font-size:11px;">
                                <i class="glyphicon glyphicon-picture" style="font-size:28px; display:block; margin-bottom:4px; color:#a8a29e;"></i>
                                Sin imagen
                            </div>
                        </div>
                    </div>

                    <!-- Campos a la derecha de PNI0 (x=11..67) -->
                    <div class="col-sm-10">
                        <!-- Subfila 2 (y=3.33..3.39): AR_REF, AR_MOD, AR_INMO, AR_ORI -->
                        <div class="row gs-row">
                            <div class="col-sm-3 gs-field">
                                <label for="AR_REF">Referencia:</label>
                                <input type="text" id="AR_REF" name="AR_REF" maxlength="20" class="form-control" value="{{ old('AR_REF') }}" title="Referencia Artículo">
                            </div>

                            <div class="col-sm-5 gs-field">
                                <label for="AR_MOD">Modelo:</label>
                                <input type="text" id="AR_MOD" name="AR_MOD" maxlength="40" class="form-control" value="{{ old('AR_MOD') }}">
                            </div>

                            <div class="col-sm-2 gs-field" style="padding-top: 20px;">
                                <label class="label-checkbox" style="cursor:pointer; font-weight:600;">
                                    <input type="checkbox" id="AR_INMO_CHK" value="X" {{ old('AR_INMO') == 'X' || old('AR_INMO') == '1' ? 'checked' : '' }}>
                                    ¿Es inmovilizado?
                                </label>
                                <input type="hidden" id="AR_INMO" name="AR_INMO" value="{{ old('AR_INMO') }}">
                            </div>

                            <div class="col-sm-2 gs-field">
                                <label for="AR_ORI">Origen:</label>
                                <input type="text" id="AR_ORI" name="AR_ORI" maxlength="6" class="form-control" value="{{ old('AR_ORI') }}" readonly="readonly">
                            </div>
                        </div>

                        <!-- Subfila 3 (y=5.67): Proveedor (x=11..41) y Grupo (x=43..67) -->
                        <div class="row gs-row">
                            <div class="col-sm-6 gs-field">
                                <label for="AR_PRV_DENO">Proveedor:</label>
                                <div class="gs-fk-group">
                                    <input type="text" id="AR_PRV" name="AR_PRV" class="form-control gs-fk-code" value="{{ old('AR_PRV', '00000') }}" readonly="readonly">
                                    <input type="text" aria-labelledby="AR_PRV" id="AR_PRV_DENO" name="AR_PRV_DENO" class="form-control gs-fk-deno" value="{{ old('AR_PRV_DENO') }}" readonly="readonly" placeholder="Denominación Proveedor">
                                    <button type="button" aria-labelledby="AR_PRV" class="in-form-btn buscar-clave-ajena" title="Búsqueda de Proveedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO,PR_DOM,PR_POB,PR_EMA,PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                    <button type="button" aria-labelledby="AR_PRV" class="in-form-btn crear-clave-ajena" title="Abrir ficha de Proveedores" data-entidad="proveedores" data-formulario="form-articulos" data-clave-ajena="AR_PRV">
                                        <i class="glyphicon glyphicon-plus-sign"></i>
                                    </button>
                                    <button type="button" aria-labelledby="AR_PRV" class="in-form-btn btn-borrar-campo" title="Quitar proveedor" data-entidad="proveedores">
                                        <i class="glyphicon glyphicon-minus-sign"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-sm-6 gs-field">
                                <label for="AR_GRP_DENO">Grupo:</label>
                                <div class="gs-fk-group">
                                    <input type="text" id="AR_GRP" name="AR_GRP" class="form-control gs-fk-code" value="{{ old('AR_GRP') }}" readonly="readonly">
                                    <input type="text" aria-labelledby="AR_GRP" id="AR_GRP_DENO" name="AR_GRP_DENO" class="form-control gs-fk-deno" value="{{ old('AR_GRP_DENO') }}" readonly="readonly" placeholder="Nombre Grupo">
                                    <button type="button" aria-labelledby="AR_GRP" class="in-form-btn buscar-clave-ajena" title="Búsqueda de Grupo" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-entidad-e="grupos" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="Código, Nombre Grupo" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                    <button type="button" aria-labelledby="AR_GRP" class="in-form-btn crear-clave-ajena" title="Abrir ficha de Familias" data-entidad="familias" data-formulario="form-articulos" data-clave-ajena="AR_GRP">
                                        <i class="glyphicon glyphicon-plus-sign"></i>
                                    </button>
                                    <button type="button" aria-labelledby="AR_GRP" class="in-form-btn btn-borrar-campo" title="Quitar grupo" data-entidad="grupos">
                                        <i class="glyphicon glyphicon-minus-sign"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Subfila 4 (y=7.94..8.00): AR_PTA, AR_DTO, AR_PCO, AR_PMC (x=11..40) + Familia (x=43..67) -->
                        <div class="row gs-row">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-3 gs-field">
                                        <label for="AR_PTA">Precio Tarifa:</label>
                                        <input type="number" step="0.00001" id="AR_PTA" name="AR_PTA" class="form-control" value="{{ old('AR_PTA', 0) }}">
                                    </div>
                                    <div class="col-sm-3 gs-field">
                                        <label for="AR_DTO">% Descuento:</label>
                                        <input type="number" step="0.01" id="AR_DTO" name="AR_DTO" class="form-control" value="{{ old('AR_DTO', 0) }}">
                                    </div>
                                    <div class="col-sm-3 gs-field">
                                        <label for="AR_PCO"><span class="asterisco">(*)</span> Precio Coste:</label>
                                        <input type="number" step="0.00001" id="AR_PCO" name="AR_PCO" required="required" class="form-control" value="{{ old('AR_PCO', 0) }}">
                                    </div>
                                    <div class="col-sm-3 gs-field">
                                        <label for="AR_PMC">P. Medio Coste:</label>
                                        <input type="number" step="0.00001" id="AR_PMC" name="AR_PMC" class="form-control" value="{{ old('AR_PMC', 0) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6 gs-field">
                                <label for="AR_FAM_DENO">Familia:</label>
                                <div class="gs-fk-group">
                                    <input type="text" id="AR_FAM" name="AR_FAM" class="form-control gs-fk-code" value="{{ old('AR_FAM') }}" readonly="readonly">
                                    <input type="text" aria-labelledby="AR_FAM" id="AR_FAM_DENO" name="AR_FAM_DENO" class="form-control gs-fk-deno" value="{{ old('AR_FAM_DENO') }}" readonly="readonly" placeholder="Nombre Familia">
                                    <button type="button" aria-labelledby="AR_FAM" class="in-form-btn buscar-clave-ajena" title="Búsqueda de Familia" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="Familia, Nombre Familia" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                    <button type="button" aria-labelledby="AR_FAM" class="in-form-btn crear-clave-ajena" title="Abrir ficha de Familias" data-entidad="familias" data-formulario="form-articulos" data-clave-ajena="AR_FAM">
                                        <i class="glyphicon glyphicon-plus-sign"></i>
                                    </button>
                                    <button type="button" aria-labelledby="AR_FAM" class="in-form-btn btn-borrar-campo" title="Quitar familia" data-entidad="familias">
                                        <i class="glyphicon glyphicon-minus-sign"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Subfila 5 (y=10.33): AR_MAR, AR_PVP, AR_PCOM -->
                        <div class="row gs-row">
                            <div class="col-sm-2 gs-field">
                                <label for="AR_MAR">%Margen:</label>
                                <input type="number" step="0.01" id="AR_MAR" name="AR_MAR" class="form-control" value="{{ old('AR_MAR', 0) }}" title="% Margen sobre Precio Coste">
                            </div>
                            <div class="col-sm-3 gs-field">
                                <label for="AR_PVP"><span class="asterisco">(*)</span> PVP:</label>
                                <input type="number" step="0.00001" id="AR_PVP" name="AR_PVP" required="required" class="form-control" value="{{ old('AR_PVP', 0) }}" title="Precio Venta = PCoste + %Margen">
                            </div>
                            <div class="col-sm-2 gs-field">
                                <label for="AR_PCOM">%Comisión:</label>
                                <input type="number" step="0.01" id="AR_PCOM" name="AR_PCOM" class="form-control" value="{{ old('AR_PCOM', 0) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILA 6 (y=12.67): Grids AR_POP (izquierda, w=40.5) y AR_TARI (derecha, w=24.5) -->
                <div class="row gs-row" style="margin-top: 8px;">
                    <!-- GRID AR_POP: Precios Otros Proveedores (6 columnas visuales, 5 grabables: % 5 2 l d) -->
                    <div class="col-sm-7">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Precios Otros Proveedores</div>
                            <input type="hidden" id="AR_POP_" name="AR_POP_" class="form-control" value="{{ old('AR_POP_') }}">
                            <input type="hidden" id="AR_POP" name="AR_POP" class="form-control" value="{{ old('AR_POP') }}" data-tabla="tabla_ar_pop">
                            <table class="table" id="form_ar_pop" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input aria-labelledby="form_ar_pop" type="text" id="ar_pop_id" name="ar_pop_id" value="" placeholder="CdProv" readonly="readonly" data-requerido="required"></td>
                                        <td>
                                            <button aria-labelledby="form_ar_pop" type="button" class="in-form-btn buscar-clave-ajena" title="Buscar Proveedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-entidad-e="ar_pop" data-campos-mostrar="id,PR_DENO,PR_DOM,PR_POB,PR_EMA,PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input aria-labelledby="form_ar_pop" type="text" id="ar_pop_deno" name="ar_pop_deno" value="" placeholder="Denominación" readonly="readonly"></td>
                                        <td><input aria-labelledby="form_ar_pop" type="number" id="ar_pop_tar" name="ar_pop_tar" value="" step="0.00001" placeholder="Tarifa"></td>
                                        <td><input aria-labelledby="form_ar_pop" type="number" id="ar_pop_dto" name="ar_pop_dto" value="" step="0.01" placeholder="% Dto"></td>
                                        <td><input aria-labelledby="form_ar_pop" type="text" id="ar_pop_ref" name="ar_pop_ref" value="" maxlength="16" placeholder="Referencia"></td>
                                        <td>
                                            <div class="calendario">
                                                <input aria-labelledby="form_ar_pop" type="text" id="ar_pop_fec" name="ar_pop_fec" value="" placeholder="Fec.Ult.Compra" class="form-control">
                                            </div>
                                        </td>
                                        <td><button aria-labelledby="form_ar_pop" type="button" class="in-form-btn datagrid-add" title="Añadir/actualizar fila" data-form="form_ar_pop" data-tabla="tabla_ar_pop"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button aria-labelledby="form_ar_pop" type="button" class="in-form-btn datagrid-rem" title="Eliminar fila seleccionada" data-form="form_ar_pop" data-tabla="tabla_ar_pop"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_ar_pop" class="datagrid" data-form="form_ar_pop" data-campo-rel="AR_POP" data-cols-nograbables="1" data-cols-novisibles="">
                                <thead>
                                    <tr>
                                        <th>CdProv</th>
                                        <th>Denominación</th>
                                        <th>Tarifa</th>
                                        <th>% Dto</th>
                                        <th>Referencia</th>
                                        <th>Fec.Ult.Compra</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- GRID AR_TARI: Tarifas de Precios Especiales (5 columnas visuales, 4 grabables: l 2 5 2) -->
                    <div class="col-sm-5">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Tarifas de Precios Especiales</div>
                            <input type="hidden" id="AR_TARI_" name="AR_TARI_" class="form-control" value="{{ old('AR_TARI_') }}">
                            <input type="hidden" id="AR_TARI" name="AR_TARI" class="form-control" value="{{ old('AR_TARI') }}" data-tabla="tabla_ar_tari">
                            <table class="table" id="form_ar_tari" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input aria-labelledby="form_ar_tari" type="text" id="id_tar" value="" placeholder="CT" readonly="readonly" data-requerido="required"></td>
                                        <td>
                                            <button aria-labelledby="form_ar_tari" type="button" class="in-form-btn buscar-clave-ajena" title="Buscar Tarifa" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO,TP_MAR,TP_COMI" data-campos-cabecera="Tarifa, Nombre Tarifa, %Margen, %Comis" data-campos-clave-ajena="">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input aria-labelledby="form_ar_tari" type="text" id="tp_deno" value="" placeholder="Nombre Tarifa" readonly="readonly"></td>
                                        <td><input aria-labelledby="form_ar_tari" type="number" id="tp_mar" value="" step="0.01" placeholder="%Marg"></td>
                                        <td><input aria-labelledby="form_ar_tari" type="number" id="tp_pvp" value="" step="0.00001" placeholder="PVP"></td>
                                        <td><input aria-labelledby="form_ar_tari" type="number" id="tp_comis" value="" step="0.01" placeholder="%Comis"></td>
                                        <td><button aria-labelledby="form_ar_tari" type="button" class="in-form-btn datagrid-add" title="Añadir/actualizar fila" data-form="form_ar_tari" data-tabla="tabla_ar_tari"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button aria-labelledby="form_ar_tari" type="button" class="in-form-btn datagrid-rem" title="Eliminar fila seleccionada" data-form="form_ar_tari" data-tabla="tabla_ar_tari"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_ar_tari" class="datagrid" data-form="form_ar_tari" data-campo-rel="AR_TARI" data-cols-nograbables="1" data-cols-novisibles="">
                                <thead>
                                    <tr>
                                        <th>CT</th>
                                        <th>Nombre Tarifa</th>
                                        <th>%Marg</th>
                                        <th>PVP</th>
                                        <th>%Comis</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- FILA 7 (y=20.28, w=96%): GRID AR_STOK: Stock por Almacenes (8 columnas visuales, 6 grabables: % l 5 5 5 5) -->
                <div class="row gs-row">
                    <div class="col-sm-12">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Stock por Almacenes</div>
                            <input type="hidden" id="AR_STOK_" name="AR_STOK_" class="form-control" value="{{ old('AR_STOK_') }}">
                            <input type="hidden" id="AR_STOK" name="AR_STOK" class="form-control" value="{{ old('AR_STOK') }}" data-tabla="tabla_ar_stok">
                            <table class="table" id="form_ar_stok" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input aria-labelledby="form_ar_stok" type="text" id="id_alm" value="" placeholder="NA" data-requerido="required" readonly="readonly"></td>
                                        <td>
                                            <button aria-labelledby="form_ar_stok" type="button" class="in-form-btn buscar-clave-ajena" title="Buscar Almacén" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input aria-labelledby="form_ar_stok" type="text" id="almdeno" value="" placeholder="Nombre Almacén" readonly="readonly"></td>
                                        <td><input aria-labelledby="form_ar_stok" type="text" id="id_ubi" value="" maxlength="14" placeholder="Ubicación"></td>
                                        <td><input aria-labelledby="form_ar_stok" type="number" id="id_stk" value="" step="0.00001" placeholder="Stock"></td>
                                        <td><input aria-labelledby="form_ar_stok" type="number" id="id_val_pmedio" value="" step="0.01" placeholder="Valor a PMedio" readonly="readonly"></td>
                                        <td><input aria-labelledby="form_ar_stok" type="number" id="id_min" value="" step="0.00001" placeholder="Mínimo"></td>
                                        <td><input aria-labelledby="form_ar_stok" type="number" id="id_pedir" value="" step="0.00001" placeholder="Pedir de"></td>
                                        <td><input aria-labelledby="form_ar_stok" type="number" id="id_max" value="" step="0.00001" placeholder="Máximo"></td>
                                        <td><button aria-labelledby="form_ar_stok" type="button" class="in-form-btn datagrid-add" title="Añadir/actualizar fila" data-form="form_ar_stok" data-tabla="tabla_ar_stok"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button aria-labelledby="form_ar_stok" type="button" class="in-form-btn datagrid-rem" title="Eliminar fila seleccionada" data-form="form_ar_stok" data-tabla="tabla_ar_stok"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_ar_stok" class="datagrid" data-form="form_ar_stok" data-campo-rel="AR_STOK" data-cols-nograbables="1,4" data-cols-novisibles="" data-cols-calculadas="4">
                                <thead>
                                    <tr>
                                        <th>NA</th>
                                        <th>Nombre Almacén</th>
                                        <th>Ubicación</th>
                                        <th>Stock</th>
                                        <th data-formula="Math.round((parseFloat(c[3]||0)*parseFloat($('#AR_PMC').val()||0))*100)/100">Valor a PMedio</th>
                                        <th>Mínimo</th>
                                        <th>Pedir de</th>
                                        <th>Máximo</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                                <tfoot>
                                    <tr style="background:#fff7ed; font-weight:700;">
                                        <td colspan="3" class="text-right">TOTALES:</td>
                                        <td id="tot_stok_uds">0.00</td>
                                        <td id="tot_stok_valor">0.00</td>
                                        <td colspan="3"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 2: OFERTAS (PN12 en articulos.json)
                 ================================================================= -->
            <div id="tab2" class="tab-pane fade gs-panel-body">

                <!-- Campos ocultos de PN12 (edi="i" en articulos.json) -->
                <input type="hidden" id="AR_SERI" name="AR_SERI" value="{{ old('AR_SERI') }}">
                <input type="hidden" id="AR_REFX" name="AR_REFX" value="{{ old('AR_REFX') }}">
                <input type="hidden" id="AR_GRM" name="AR_GRM" value="{{ old('AR_GRM') }}">
                <input type="hidden" id="AR_ALT" name="AR_ALT" value="{{ old('AR_ALT') }}">
                <input type="hidden" id="AR_LAR" name="AR_LAR" value="{{ old('AR_LAR') }}">
                <input type="hidden" id="AR_ANC" name="AR_ANC" value="{{ old('AR_ANC') }}">
                <input type="hidden" id="AR_SUST" name="AR_SUST" value="{{ old('AR_SUST') }}">

                <div class="row gs-row">
                    <!-- Columna izquierda (x=1, w=35.5): AR_OFV (y=2) + G2 Instalaciones (y=8.67) -->
                    <div class="col-sm-8">
                        <!-- GRID AR_OFV: Ofertas de Venta -->
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Ofertas de Venta</div>
                            <input type="hidden" id="AR_OFV_" name="AR_OFV_" class="form-control" value="{{ old('AR_OFV_') }}">
                            <input type="hidden" id="AR_OFV" name="AR_OFV" class="form-control" value="{{ old('AR_OFV') }}" data-tabla="tabla_ar_ofv">
                            <table class="table" id="form_ar_ofv" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td>
                                            <div class="calendario">
                                                <input aria-labelledby="form_ar_ofv" type="text" id="desde_fecha" name="desde_fecha" value="" placeholder="Desde Fecha" class="form-control">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="calendario">
                                                <input aria-labelledby="form_ar_ofv" type="text" id="hasta_fecha" name="hasta_fecha" value="" placeholder="Hasta Fecha" class="form-control">
                                            </div>
                                        </td>
                                        <td><input aria-labelledby="form_ar_ofv" type="number" id="ofv_pvp" value="" step="0.00001" placeholder="PVP"></td>
                                        <td><input aria-labelledby="form_ar_ofv" type="number" id="ofv_dto" value="" step="0.01" placeholder="%Dto"></td>
                                        <td><input aria-labelledby="form_ar_ofv" type="text" id="ofv_tari" value="" maxlength="1" placeholder="Tarifa"></td>
                                        <td><input aria-labelledby="form_ar_ofv" type="number" id="ofv_min" value="" step="0.00001" placeholder="Uds/MIn"></td>
                                        <td><input aria-labelledby="form_ar_ofv" type="text" id="ofv_cli" value="" maxlength="2" placeholder="Tpcl" title="Aplicable a clientes de tipo, nada todos"></td>
                                        <td><button aria-labelledby="form_ar_ofv" type="button" class="in-form-btn datagrid-add" title="Añadir/actualizar fila" data-form="form_ar_ofv" data-tabla="tabla_ar_ofv"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button aria-labelledby="form_ar_ofv" type="button" class="in-form-btn datagrid-rem" title="Eliminar fila seleccionada" data-form="form_ar_ofv" data-tabla="tabla_ar_ofv"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_ar_ofv" class="datagrid" data-form="form_ar_ofv" data-campo-rel="AR_OFV" data-cols-nograbables="" data-cols-novisibles="">
                                <thead>
                                    <tr>
                                        <th>Desde Fecha</th>
                                        <th>Hasta Fecha</th>
                                        <th>PVP</th>
                                        <th>%Dto</th>
                                        <th>Tarifa</th>
                                        <th>Uds/MIn</th>
                                        <th>Tpcl</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                            </table>
                        </div>

                        <!-- GRID G2: Instalaciones (Obras con este inmovilizado, x=1, y=8.67, w=35.5) -->
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Instalaciones (Obras con este Inmovilizado)</div>
                            <table id="tabla_g2_instalaciones" class="table table-bordered table-striped table-condensed" style="margin-bottom:0;">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th style="width:20%;">Cd Inst</th>
                                        <th style="width:60%;">Deno</th>
                                        <th style="width:20%; text-align:right;">Uds</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_g2_instalaciones">
                                    <tr><td colspan="3" class="text-center text-muted">Sin instalaciones asignadas</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Columna derecha (x=40.5, y=2, w=14.75): GRID AR_FECHAS (Filas fijas) -->
                    <div class="col-sm-4">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Fechas</div>
                            <table class="table table-bordered table-condensed table-fechas-fijas" style="margin-bottom:0;">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th style="width:50%;">Concepto</th>
                                        <th style="width:50%;">Fechas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Última Compra</strong></td>
                                        <td>
                                            <div class="calendario">
                                                <input type="text" id="AR_FECHAS_0" name="AR_FECHAS_0" class="form-control" value="{{ old('AR_FECHAS_0') }}" placeholder="dd/mm/aaaa">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Última Venta</strong></td>
                                        <td>
                                            <div class="calendario">
                                                <input type="text" id="AR_FECHAS_1" name="AR_FECHAS_1" class="form-control" value="{{ old('AR_FECHAS_1') }}" placeholder="dd/mm/aaaa">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Cambio Precio</strong></td>
                                        <td>
                                            <div class="calendario">
                                                <input type="text" id="AR_FECHAS_2" name="AR_FECHAS_2" class="form-control" value="{{ old('AR_FECHAS_2') }}" placeholder="dd/mm/aaaa">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Rotura Stock</strong></td>
                                        <td>
                                            <div class="calendario">
                                                <input type="text" id="AR_FECHAS_3" name="AR_FECHAS_3" class="form-control" value="{{ old('AR_FECHAS_3') }}" placeholder="dd/mm/aaaa">
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- GRID AR_OFC: Ofertas Compras (x=1, y=16.39, w=54.25) -->
                <div class="row gs-row">
                    <div class="col-sm-12">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Ofertas Compras</div>
                            <input type="hidden" id="AR_OFC_" name="AR_OFC_" class="form-control" value="{{ old('AR_OFC_') }}">
                            <input type="hidden" id="AR_OFC" name="AR_OFC" class="form-control" value="{{ old('AR_OFC') }}" data-tabla="tabla_ar_ofc">
                            <table class="table" id="form_ar_ofc" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input aria-labelledby="form_ar_ofc" type="text" id="ar_ofc_id" name="ar_ofc_id" value="" placeholder="Cd/Pr" data-requerido="required" readonly="readonly"></td>
                                        <td>
                                            <button aria-labelledby="form_ar_ofc" type="button" class="in-form-btn buscar-clave-ajena" title="Buscar Proveedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-entidad-e="ar_ofc" data-campos-mostrar="id,PR_DENO,PR_DOM,PR_POB,PR_EMA,PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input aria-labelledby="form_ar_ofc" type="text" id="ar_ofc_deno" name="ar_ofc_deno" value="" placeholder="Nombre de Proveedor" readonly="readonly"></td>
                                        <td>
                                            <div class="calendario">
                                                <input aria-labelledby="form_ar_ofc" type="text" id="ar_ofc_desde" name="ar_ofc_desde" value="" placeholder="Desde Fecha" class="form-control">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="calendario">
                                                <input aria-labelledby="form_ar_ofc" type="text" id="ar_ofc_hasta" name="ar_ofc_hasta" value="" placeholder="Hasta Fecha" class="form-control">
                                            </div>
                                        </td>
                                        <td><input aria-labelledby="form_ar_ofc" type="number" id="ar_ofc_pvp" name="ar_ofc_pvp" value="" step="0.00001" placeholder="Precio Tarifa"></td>
                                        <td><input aria-labelledby="form_ar_ofc" type="number" id="ar_ofc_dto" name="ar_ofc_dto" value="" step="0.01" placeholder="%Dto"></td>
                                        <td style="display:none;"><input aria-labelledby="form_ar_ofc" type="hidden" id="ar_ofc_div" name="ar_ofc_div" value=""></td>
                                        <td><button aria-labelledby="form_ar_ofc" type="button" class="in-form-btn datagrid-add" title="Añadir/actualizar fila" data-form="form_ar_ofc" data-tabla="tabla_ar_ofc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button aria-labelledby="form_ar_ofc" type="button" class="in-form-btn datagrid-rem" title="Eliminar fila seleccionada" data-form="form_ar_ofc" data-tabla="tabla_ar_ofc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_ar_ofc" class="datagrid" data-form="form_ar_ofc" data-campo-rel="AR_OFC" data-cols-nograbables="1" data-cols-novisibles="6">
                                <thead>
                                    <tr>
                                        <th>Cd/Pr</th>
                                        <th>Nombre de Proveedor</th>
                                        <th>Desde Fecha</th>
                                        <th>Hasta Fecha</th>
                                        <th>Precio Tarifa</th>
                                        <th>%Dto</th>
                                        <th>Divisa</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- AR_WEB: Sitio Web para Descripción Detalle (x=1, y=24, w=53.5) -->
                <div class="row gs-row">
                    <div class="col-sm-10 gs-field">
                        <label for="AR_WEB">Sitio Web para Descripción Detalle:</label>
                        <input type="text" id="AR_WEB" name="AR_WEB" maxlength="56" class="form-control" value="{{ old('AR_WEB') }}" placeholder="https://...">
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 3: IMAGEN (PN13 en articulos.json)
                 ================================================================= -->
            <div id="tab3" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- Panel PNI / IMG (x=10%, y=15%, w=70%, h=70%) -->
                    <div class="col-sm-9">
                        <div style="border: 2px solid #d6d3d1; border-radius: 10px; background: #fafaf9; min-height: 380px; display:flex; align-items:center; justify-content:center; padding: 16px;">
                            <img id="IMG_FULL" src="" alt="Imagen del Artículo" style="max-width: 100%; max-height: 350px; display:none; object-fit:contain;">
                            <div id="IMG_FULL_placeholder" class="text-muted text-center">
                                <i class="glyphicon glyphicon-picture" style="font-size: 56px; color: #a8a29e; display:block; margin-bottom:10px;"></i>
                                <span>No hay imagen cargada para este artículo</span>
                            </div>
                        </div>
                    </div>

                    <!-- Botones BI1, BI2, BI3 (x=55.92, y=4.94 / 11.44 / 17.61) -->
                    <div class="col-sm-3">
                        <div class="gs-grid-card" style="padding: 16px;">
                            <div class="gs-grid-title">Gestión de Imagen</div>

                            <button type="button" id="btn-bi1-ver-imagen" class="btn btn-default btn-block" style="margin-bottom: 12px; text-align:left;" title="Carga Imagen Asociada a este Artículo">
                                <i class="glyphicon glyphicon-eye-open"></i> Ver Imagen
                            </button>

                            <div class="form-group" style="margin: 0 0 10px 0;">
                                <label for="input_imagen_articulo" style="font-size:12px;">Seleccionar archivo (PNG/JPG/GIF/WEBP):</label>
                                <input type="file" id="input_imagen_articulo" accept="image/*" class="form-control" style="height:auto; padding:4px;">
                            </div>

                            <button type="button" id="btn-bi2-grabar-imagen" class="btn btn-primary btn-block" style="margin-bottom: 12px; text-align:left;" title="Graba Imagen Actual en Servidor para este Artículo">
                                <i class="glyphicon glyphicon-floppy-saved"></i> Graba en BD
                            </button>

                            <button type="button" id="btn-bi3-borrar-imagen" class="btn btn-danger btn-block" style="text-align:left;" title="Borra Imagen Asociada a este Artículo en Servidor">
                                <i class="glyphicon glyphicon-trash"></i> Borra de BD
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 4: DESCOMPUESTOS (PN14 en articulos.json)
                 ================================================================= -->
            <div id="tab4" class="tab-pane fade gs-panel-body">

                <!-- Bloque Superior (y=1.17): TX_DSL / AR_DSL (w=50.08, 6.82e) + Botón B11 Editar Descripción (x=52.92) -->
                <div class="row gs-row">
                    <div class="col-sm-10 gs-field">
                        <label for="AR_DSL">Descripción Extendida (máx. 85 caracteres por línea para impresión):</label>
                        <textarea id="AR_DSL" name="AR_DSL" rows="5" class="form-control" style="height:auto; font-family:monospace;" placeholder="Descripción larga de la partida de obra o artículo...">{{ old('AR_DSL') }}</textarea>
                    </div>
                    <div class="col-sm-2" style="padding-top: 26px;">
                        <button type="button" id="btn-b11-editar-dsl" class="btn btn-primary btn-block" title="Ajustar líneas a 85 caracteres y limpiar caracteres especiales (|)">
                            <i class="glyphicon glyphicon-edit"></i> Ajustar Texto (85 cols)
                        </button>
                    </div>
                </div>

                <!-- Bloque Central (x=5p, y=11, w=65.67): GRID AR_DES (Fórmula de Composición del Producto) -->
                <div class="row gs-row" style="margin-top: 8px;">
                    <div class="col-sm-12">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Fórmula de Composición del Producto (Descompuesto de Partida)</div>
                            <input type="hidden" id="AR_DES_" name="AR_DES_" class="form-control" value="{{ old('AR_DES_') }}">
                            <input type="hidden" id="AR_DES" name="AR_DES" class="form-control" value="{{ old('AR_DES') }}" data-tabla="tabla_ar_des">

                            <table class="table" id="form_ar_des" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td style="width:90px;"><input aria-labelledby="form_ar_des" type="text" id="des_cdart" value="" placeholder="CdPartida" data-requerido="required"></td>
                                        <td style="width:38px;">
                                            <button aria-labelledby="form_ar_des" type="button" class="in-form-btn buscar-clave-ajena" title="Buscar Artículo Unitario (o 000000 para comodín)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-entidad-e="ar_des_art" data-campos-mostrar="id,AR_DENO,AR_TIPO,AR_FMV,AR_PCO,AR_PVP" data-campos-cabecera="Código, Denominación, Tipo, Ud., P.Coste, PVP" data-campos-clave-ajena="">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input aria-labelledby="form_ar_des" type="text" id="des_denoart" value="" placeholder="Denominación" readonly="readonly"></td>
                                        <td class="col-aux-des"><input aria-labelledby="form_ar_des" type="hidden" id="des_aux_rel" value=""></td>
                                        <td style="width:80px;"><input aria-labelledby="form_ar_des" type="text" id="des_cdprv" value="00000" placeholder="CdPrv"></td>
                                        <td style="width:38px;">
                                            <button aria-labelledby="form_ar_des" type="button" class="in-form-btn buscar-clave-ajena" title="Buscar Proveedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-entidad-e="ar_des_prv" data-campos-mostrar="id,PR_DENO" data-campos-cabecera="Código, Proveedor" data-campos-clave-ajena="">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td style="width:95px;"><input aria-labelledby="form_ar_des" type="number" id="des_uds" value="1" step="0.00001" placeholder="Unidades" data-requerido="required" oninput="calcularFilaDescompuesto()"></td>
                                        <td style="width:105px;"><input aria-labelledby="form_ar_des" type="number" id="des_pcos" value="" step="0.00001" placeholder="P/Coste" oninput="calcularFilaDescompuesto()"></td>
                                        <td><input aria-labelledby="form_ar_des" type="text" id="des_comodin" value="" maxlength="100" placeholder="Deno Comodín (si 000000)"></td>
                                        <td style="width:80px;"><input aria-labelledby="form_ar_des" type="number" id="des_dto" value="0" step="0.01" placeholder="%Dto" oninput="calcularFilaDescompuesto()"></td>
                                        <td style="width:95px;"><input aria-labelledby="form_ar_des" type="number" id="des_neto" value="" step="0.00001" placeholder="Neto" readonly="readonly"></td>
                                        <td style="width:110px;"><input aria-labelledby="form_ar_des" type="number" id="des_totcoste" value="" step="0.00001" placeholder="Total Coste" readonly="readonly"></td>
                                        <td style="width:36px;"><button aria-labelledby="form_ar_des" type="button" class="in-form-btn datagrid-add" title="Añadir/actualizar componente" data-form="form_ar_des" data-tabla="tabla_ar_des"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td style="width:36px;"><button aria-labelledby="form_ar_des" type="button" class="in-form-btn datagrid-rem" title="Eliminar componente seleccionado" data-form="form_ar_des" data-tabla="tabla_ar_des"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_ar_des" class="datagrid" data-form="form_ar_des" data-campo-rel="AR_DES" data-cols-nograbables="1,2,8,9" data-cols-novisibles="" data-cols-calculadas="8,9">
                                <thead>
                                    <tr>
                                        <th>CdPartida</th>
                                        <th>Denominación</th>
                                        <th>Aux</th>
                                        <th>CdPrv</th>
                                        <th>Unidades</th>
                                        <th>P/Coste</th>
                                        <th>Deno Comodín</th>
                                        <th>%Dto</th>
                                        <th data-formula="Math.round((parseFloat(c[5]||0)*(1-parseFloat(c[7]||0)/100))*100000)/100000">Neto</th>
                                        <th data-formula="Math.round((parseFloat(c[4]||0)*parseFloat(c[8]||0))*100000)/100000">Total Coste</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                                <tfoot>
                                    <tr style="background:#fff7ed; font-weight:700;">
                                        <td colspan="8" class="text-right">TOTAL COSTE DESCOMPUESTO:</td>
                                        <td id="tot_des_coste">0.00</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Botones Inferiores BI6 y BI7 (y=23.67 en articulos.json) -->
                <div class="row gs-row">
                    <div class="col-sm-6 text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary" onclick="ejecutarRecalculoDescompuesto('coste_partida')" title="Actualiza Precio Coste según costes indicados en cada línea del descompuesto">
                                <i class="glyphicon glyphicon-refresh"></i> BI6: Actualiza Coste (según líneas)
                            </button>
                            <button type="button" class="btn btn-default" onclick="ejecutarRecalculoDescompuesto('coste_unitarios')" title="Lee el AR_PCO actual de cada artículo unitario en BD y recalcula el coste de la partida">
                                <i class="glyphicon glyphicon-cloud-download"></i> Recalcular desde Unitarios en BD
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-6 text-center">
                        <button type="button" class="btn btn-primary" onclick="ejecutarRecalculoDescompuesto('pvp')" title="Actualiza PVP del Artículo Descompuesto">
                            <i class="glyphicon glyphicon-euro"></i> BI7: Actualiza Pvp
                        </button>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 5: DOCUMENTACIÓN (PN19 en articulos.json -> tabla darticulos)
                 ================================================================= -->
            <div id="tab5" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- LISTA LD (x=3p, y=1.56, w=55, h=22.78) -->
                    <div class="col-sm-9">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Documentación Asociada al Artículo (Tabla <code>darticulos</code>)</div>
                            <table id="tabla_ld_darticulos" class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Id_Doc</th>
                                        <th>Descripción Documento</th>
                                        <th>Autor</th>
                                        <th>Fecha</th>
                                        <th style="width:90px; text-align:center;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_ld_darticulos">
                                    <tr><td colspan="5" class="text-center text-muted">Seleccione un artículo para ver su documentación</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Botones BD0, BD1, BD2, BD4, BD5 (x=55.75, w=12.5) -->
                    <div class="col-sm-3">
                        <div class="gs-grid-card" style="padding:14px;">
                            <div class="gs-grid-title">Cargar Documento de PC (BD2)</div>
                            <div class="form-group" style="margin:0 0 8px 0;">
                                <label for="doc_da_deno" style="font-size:12px;">Descripción del Documento:</label>
                                <input type="text" id="doc_da_deno" class="form-control" maxlength="70" placeholder="Descripción...">
                            </div>
                            <div class="form-group" style="margin:0 0 10px 0;">
                                <label for="doc_archivo_pc" style="font-size:12px;">Archivo:</label>
                                <input type="file" id="doc_archivo_pc" class="form-control" style="height:auto; padding:4px;">
                            </div>
                            <button type="button" id="btn-bd2-cargar-doc" class="btn btn-primary btn-block">
                                <i class="glyphicon glyphicon-cloud-upload"></i> BD2: Cargar Documento
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 6: HISTÓRICO VENTAS (PN15 en articulos.json)
                 ================================================================= -->
            <div id="tab6" class="tab-pane fade gs-panel-body">
                <!-- TXT1 + LISTA LSSO (Salidas Obras, y=1.17..12.5) -->
                <div class="gs-grid-card">
                    <div class="gs-banner-red">SALIDAS OBRAS</div>
                    <div class="table-responsive" style="max-height:220px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed" id="tabla_lsso">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Nº Salida</th>
                                    <th>Fecha</th>
                                    <th>Obra</th>
                                    <th>Denominación Obra</th>
                                    <th class="text-right">Uds</th>
                                    <th class="text-right">Precio</th>
                                    <th class="text-right">Importe</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_lsso">
                                <tr><td colspan="7" class="text-center text-muted">Sin registros de salidas a obra</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TXT2 + LISTA LSAV (Ventas, y=14.17..25.5) -->
                <div class="gs-grid-card">
                    <div class="gs-banner-red">VENTAS</div>
                    <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed" id="tabla_lsav">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>NºVenta</th>
                                    <th>Tipo/Vta</th>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Denominación Cliente</th>
                                    <th class="text-right">Uds</th>
                                    <th class="text-right">Precio</th>
                                    <th class="text-right">%Dto</th>
                                    <th class="text-right">Importe</th>
                                    <th>NºFactura</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_lsav">
                                <tr><td colspan="10" class="text-center text-muted">Sin registros de albaranes de venta</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 7: HISTÓRICO COMPRAS (PN16 en articulos.json)
                 ================================================================= -->
            <div id="tab7" class="tab-pane fade gs-panel-body">
                <!-- TXT1 + LISTA LSPP (Pedidos Proveedor, y=1.17..12.5) -->
                <div class="gs-grid-card">
                    <div class="gs-banner-red">PEDIDOS PROVEEDOR</div>
                    <div class="table-responsive" style="max-height:220px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed" id="tabla_lspp">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>NºPedido</th>
                                    <th>Fecha</th>
                                    <th>Proveedor</th>
                                    <th>Denominación Proveedor</th>
                                    <th class="text-right">Uds/Ped</th>
                                    <th class="text-right">Precio</th>
                                    <th class="text-right">%Dto</th>
                                    <th class="text-right">Importe</th>
                                    <th>Obra</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_lspp">
                                <tr><td colspan="9" class="text-center text-muted">Sin registros de pedidos a proveedor</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TXT2 + LISTA LSAC (Compras, y=14.17..25.5) -->
                <div class="gs-grid-card">
                    <div class="gs-banner-red">COMPRAS</div>
                    <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed" id="tabla_lsac">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>NºAlbarán</th>
                                    <th>Fecha</th>
                                    <th>Su Albarán</th>
                                    <th>Proveedor</th>
                                    <th>Denominación Proveedor</th>
                                    <th class="text-right">Uds</th>
                                    <th class="text-right">Precio</th>
                                    <th class="text-right">%Dto</th>
                                    <th class="text-right">Importe</th>
                                    <th>NºFactura</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_lsac">
                                <tr><td colspan="10" class="text-center text-muted">Sin registros de albaranes de compra</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 8: DIAGRAMA VENTAS (PN17 en articulos.json)
                 ================================================================= -->
            <div id="tab8" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- Izquierda (x=1, w=36.25..44): TT + PNIOV/IMGV + LS6 -->
                    <div class="col-sm-6">
                        <div class="gs-chart-title" id="tt_diag_ventas">Diagrama de Ventas de Artículos</div>
                        <div style="border:1px solid #d6d3d1; background:#ffffff; padding:8px; border-radius:6px; margin-bottom:10px;">
                            <canvas id="canvas_diagrama_ventas" width="480" height="220" style="width:100%; height:220px;"></canvas>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Histórico por Cliente (LS6)</div>
                            <div class="table-responsive" style="max-height:160px; overflow-y:auto;">
                                <table class="table table-bordered table-striped table-condensed">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Código</th>
                                            <th>Denominación</th>
                                            <th class="text-right">Uds</th>
                                            <th class="text-right">Total Venta</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_ls6_ventas">
                                        <tr><td colspan="4" class="text-center text-muted">Sin datos</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Centro (x=38, w=7): R1 (Estilo), RB3 (Item) -->
                    <div class="col-sm-2">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Item (RB3)</div>
                            <label style="font-weight:500;"><input type="radio" name="rb3_ventas" value="imp" checked onchange="dibujarDiagramaVentas()"> Ventas (€)</label><br>
                            <label style="font-weight:500;"><input type="radio" name="rb3_ventas" value="ben" onchange="dibujarDiagramaVentas()"> Beneficios (€)</label><br>
                            <label style="font-weight:500;"><input type="radio" name="rb3_ventas" value="uds" onchange="dibujarDiagramaVentas()"> Unidades</label>
                        </div>
                    </div>

                    <!-- Derecha (x=46, w=21.92): GR1 (Año Actual) y GR2 (Año Anterior) -->
                    <div class="col-sm-4">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title" id="tt_gr1_ventas">Histórico Año Actual</div>
                            <table class="table table-bordered table-condensed table-histo-meses">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Mes</th>
                                        <th class="text-right">Uds</th>
                                        <th class="text-right">Euros</th>
                                        <th class="text-right">Beneficio</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_gr1_ventas"></tbody>
                            </table>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title" id="tt_gr2_ventas">Histórico Año Anterior</div>
                            <table class="table table-bordered table-condensed table-histo-meses">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Mes</th>
                                        <th class="text-right">Uds</th>
                                        <th class="text-right">Euros</th>
                                        <th class="text-right">Beneficio</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_gr2_ventas"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 9: DIAGRAMA COMPRAS (PN18 en articulos.json)
                 ================================================================= -->
            <div id="tab9" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- Izquierda (x=1, w=36.25..45.5): TTC + PNIOC/IMGC -->
                    <div class="col-sm-6">
                        <div class="gs-chart-title" id="tt_diag_compras">Diagrama de Compras de Artículos</div>
                        <div style="border:1px solid #d6d3d1; background:#ffffff; padding:8px; border-radius:6px; margin-bottom:10px;">
                            <canvas id="canvas_diagrama_compras" width="480" height="240" style="width:100%; height:240px;"></canvas>
                        </div>
                    </div>

                    <!-- Centro (x=38.25, w=8.25): RB3C (Item) -->
                    <div class="col-sm-2">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Item (RB3C)</div>
                            <label style="font-weight:500;"><input type="radio" name="rb3_compras" value="imp" checked onchange="dibujarDiagramaCompras()"> Compras (€)</label><br>
                            <label style="font-weight:500;"><input type="radio" name="rb3_compras" value="uds" onchange="dibujarDiagramaCompras()"> Unidades</label>
                        </div>
                    </div>

                    <!-- Derecha (x=48, w=18.83): GR1C (Año Actual) y GR2C (Año Anterior) -->
                    <div class="col-sm-4">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title" id="tt_gr1_compras">Histórico Año Actual</div>
                            <table class="table table-bordered table-condensed table-histo-meses">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Mes</th>
                                        <th class="text-right">Uds</th>
                                        <th class="text-right">Euros</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_gr1_compras"></tbody>
                            </table>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title" id="tt_gr2_compras">Histórico Año Anterior</div>
                            <table class="table table-bordered table-condensed table-histo-meses">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Mes</th>
                                        <th class="text-right">Uds</th>
                                        <th class="text-right">Euros</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_gr2_compras"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 10: INFORMÁTICA (P4 en articulos.json)
                 ================================================================= -->
            <div id="tab10" class="tab-pane fade gs-panel-body">
                <div class="gs-grid-card">
                    <div class="gs-grid-title">Utilidades de Administración e Informática (P4)</div>
                    <p class="text-muted">Herramientas de mantenimiento global sobre la base de datos de Partidas y Unitarios (<code>ay_obras</code>):</p>
                    <div class="row" style="margin-top:12px;">
                        <div class="col-sm-4">
                            <button type="button" class="btn btn-default btn-block" onclick="ejecutarRecalculoDescompuesto('coste_unitarios')">
                                <i class="glyphicon glyphicon-refresh"></i> Actualizar Costes de esta Partida
                            </button>
                        </div>
                        <div class="col-sm-4">
                            <button type="button" class="btn btn-default btn-block" onclick="$('#AR_PTA').val($('#AR_PCO').val());">
                                <i class="glyphicon glyphicon-transfer"></i> Precio Tarifa = Precio Coste
                            </button>
                        </div>
                        <div class="col-sm-4">
                            <button type="button" class="btn btn-default btn-block" onclick="corregirTipoYStockLocal()">
                                <i class="glyphicon glyphicon-check"></i> Corregir Tipo (U/D) y Stockable
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 METADATOS DE ENTIDAD Y CLAVES AJENAS PARA functions.js (escribirDatos)
                 ================================================================= -->
            <input type="hidden" data-entidad="articulos"
                   data-campos="id,AR_DENO,AR_REF,AR_BAR,AR_MOD,AR_ORI,AR_INMO,AR_GRP,AR_GRP_DENO,AR_FAM,AR_FAM_DENO,AR_PRV,AR_PRV_DENO,AR_PTA,AR_DTO,AR_PCO,AR_PMC,AR_MAR,AR_PVP,AR_PCOM,AR_WEB,AR_UDC,AR_UDP,AR_PUD,AR_GAR,AR_SERI,AR_REFX,AR_GRM,AR_ALT,AR_LAR,AR_ANC,AR_SUST"
                   data-campos-boleanos=""
                   data-campos-select="AR_TIPO,AR_PST,AR_TIVA,AR_FMV,AR_SIT"
                   data-campos-grid="AR_STOK,AR_POP,AR_TARI,AR_OFV,AR_OFC,AR_DES"
                   data-campos-textarea="AR_DSL"
                   data-campos-ajenas="">

            <input type="hidden" data-entidad="familias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AR_FAM,FM_DENO|AR_FAM_DENO">
            <input type="hidden" data-entidad="grupos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AR_GRP,FM_DENO|AR_GRP_DENO">
            <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AR_PRV,PR_DENO|AR_PRV_DENO">
            <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_alm,AM_DENO|almdeno">
            <input type="hidden" data-entidad="tarifas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_tar,TP_DENO|tp_deno,TP_MAR|tp_mar,TP_COMI|tp_comis">
            <input type="hidden" data-entidad="ar_pop" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|ar_pop_id,PR_DENO|ar_pop_deno">
            <input type="hidden" data-entidad="ar_ofc" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|ar_ofc_id,PR_DENO|ar_ofc_deno">
            <input type="hidden" data-entidad="ar_des_art" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|des_cdart,AR_DENO|des_denoart,AR_PRV|des_cdprv,AR_PCO|des_pcos,AR_DTO|des_dto">
            <input type="hidden" data-entidad="ar_des_prv" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|des_cdprv">

        </div>
    </form>
</div>

<script>
    var MESES_NOMBRES = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    var cacheDiagramaVentas = null;
    var cacheDiagramaCompras = null;

    // -------------------------------------------------------------------------
    // Reglas de negocio cliente de articulos_client.py (ay_obras_dev_11)
    // -------------------------------------------------------------------------

    // a_pon_pco + a_compu_margen: Calcula Precio Coste desde Tarifa/Dto y PVP desde Coste/Margen
    function recalcularPreciosFicha(origen) {
        var pta = parseFloat($('#AR_PTA').val()) || 0;
        var dto = parseFloat($('#AR_DTO').val()) || 0;
        var pco = parseFloat($('#AR_PCO').val()) || 0;
        var mar = parseFloat($('#AR_MAR').val()) || 0;
        var pvp = parseFloat($('#AR_PVP').val()) || 0;

        if (origen === 'pta_dto' && pta > 0) {
            pco = Math.round((pta - (pta * dto / 100.0)) * 100000) / 100000;
            $('#AR_PCO').val(pco);
            if ((parseFloat($('#AR_PMC').val()) || 0) === 0) {
                $('#AR_PMC').val(pco);
            }
        }

        if (origen === 'pco' || origen === 'mar' || origen === 'pta_dto') {
            if (mar !== 0) {
                pvp = Math.round((pco + (pco * (mar / 100.0))) * 100) / 100;
                $('#AR_PVP').val(pvp);
            } else if (pvp === 0 && pta > 0) {
                $('#AR_PVP').val(pta);
            }
        }
    }

    // Cálculo en línea de fila de descompuesto (AR_DES)
    function calcularFilaDescompuesto() {
        var uds  = parseFloat($('#des_uds').val()) || 0;
        var pcos = parseFloat($('#des_pcos').val()) || 0;
        var dto  = parseFloat($('#des_dto').val()) || 0;
        var neto = Math.round((pcos - (pcos * dto / 100.0)) * 100000) / 100000;
        var tot  = Math.round((uds * neto) * 100000) / 100000;
        $('#des_neto').val(neto);
        $('#des_totcoste').val(tot);
    }

    // Actualiza sumatorios al pie de AR_STOK y AR_DES
    function actualizarTotalesGridsArticulo() {
        // Totales de AR_STOK
        if ($.fn.DataTable.isDataTable('#tabla_ar_stok')) {
            var dtStok = $('#tabla_ar_stok').DataTable();
            var sumUds = 0, sumVal = 0;
            dtStok.rows().every(function () {
                var d = this.data();
                if (d) {
                    var u = parseFloat(d[3]) || 0;
                    var v = parseFloat(d[4]) || 0;
                    sumUds += u;
                    sumVal += v;
                }
            });
            $('#tot_stok_uds').text(sumUds.toFixed(2));
            $('#tot_stok_valor').text(sumVal.toFixed(2));
        }

        // Totales de AR_DES y soporte de comodín 000000 (set_desc_libres en articulos_client.py)
        if ($.fn.DataTable.isDataTable('#tabla_ar_des')) {
            var dtDes = $('#tabla_ar_des').DataTable();
            var sumCosteDes = 0;
            dtDes.rows().every(function () {
                var d = this.data();
                if (d) {
                    // Si tiene Deno Comodín en col 6 y Denominación en col 1 está vacía, mostrar Deno Comodín
                    if (d[6] && String(d[6]).trim() !== '' && (!d[1] || String(d[1]).trim() === '' || String(d[0]).indexOf('000000') !== -1)) {
                        d[1] = d[6];
                    }
                    sumCosteDes += (parseFloat(d[9]) || 0);
                }
            });
            $('#tot_des_coste').text(sumCosteDes.toFixed(2));
        }
    }

    // Validación a_graba_reg de articulos_client.py antes de enviar el formulario
    function validarAntesDeGuardar() {
        escribirHiddenGrids();

        var tipo = $('#AR_TIPO').val();
        if (!tipo || tipo === '') {
            alert('Opps!!! Debes indicar un tipo para el artículo (U-Unitario o D-Descompuesto).');
            $('#AR_TIPO').focus();
            return false;
        }

        var arDesVal = $('#AR_DES').val();
        var numDes = 0;
        try {
            var parsedDes = JSON.parse(arDesVal || '[]');
            numDes = Array.isArray(parsedDes) ? parsedDes.length : 0;
        } catch (e) {
            numDes = 0;
        }

        if (tipo === 'D' && numDes === 0) {
            if (!confirm('Es un Artículo Descompuesto y no has rellenado la composición de la partida.\n¿Deseas Continuar?')) {
                return false;
            }
        } else if (tipo === 'U' && numDes > 0) {
            alert('Vamos a cambiar el tipo a Descompuesto, ya que has rellenado la descomposición de la partida.');
            $('#AR_TIPO').val('D');
            tipo = 'D';
        }

        if (tipo === 'D') {
            $('#AR_PST').val('N');
        }
        if ($('#AR_INMO_CHK').is(':checked')) {
            $('#AR_INMO').val('X');
            $('#AR_TIPO').val('U');
            $('#AR_PST').val('');
        } else {
            $('#AR_INMO').val('');
        }

        return confirm('¿Desea guardar este registro?');
    }

    function corregirTipoYStockLocal() {
        var arDesVal = $('#AR_DES').val();
        var tieneDes = false;
        if ($.fn.DataTable.isDataTable('#tabla_ar_des')) {
            tieneDes = $('#tabla_ar_des').DataTable().rows().count() > 0;
        }
        if (tieneDes) {
            $('#AR_TIPO').val('D');
            $('#AR_PST').val('N');
        } else {
            $('#AR_TIPO').val('U');
            $('#AR_PST').val('');
        }
        alert('Tipo de artículo y control de stock ajustados según su descomposición.');
    }

    // BI6 y BI7: Recalcular Costes / PVP del Descompuesto vía controlador
    function ejecutarRecalculoDescompuesto(modo) {
        escribirHiddenGrids();
        $.ajax({
            type: 'POST',
            url: '/articulos/recalcular_descompuesto',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                modo: modo,
                AR_DES: $('#AR_DES').val(),
                AR_MAR: $('#AR_MAR').val(),
                AR_PCO: $('#AR_PCO').val(),
                AR_PVP: $('#AR_PVP').val()
            },
            success: function (res) {
                if (res) {
                    $('#AR_PCO').val(res.AR_PCO);
                    $('#AR_PVP').val(res.AR_PVP);
                    $('#AR_MAR').val(res.AR_MAR);
                    $('#tot_des_coste').text(parseFloat(res.total_coste || 0).toFixed(2));
                    alert('Cálculo completado: P.Coste = ' + res.AR_PCO + ' € | PVP = ' + res.AR_PVP + ' €');
                }
            },
            error: function () {
                alert('No se pudo recalcular el descompuesto.');
            }
        });
    }

    // Carga asíncrona de datos de pestañas secundarias al cargar un artículo
    function cargarDatosAdicionalesArticulo(idArt) {
        if (!idArt || idArt === '') return;

        // 1. Miniatura e Imagen (PN11 IMG0 y PN13 IMG)
        $.post('/articulos/imagen/' + idArt, {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (res && res.ok && res.src) {
                $('#IMG0, #IMG_FULL').attr('src', res.src).show();
                $('#IMG0_placeholder, #IMG_FULL_placeholder').hide();
            } else {
                $('#IMG0, #IMG_FULL').attr('src', '').hide();
                $('#IMG0_placeholder, #IMG_FULL_placeholder').show();
            }
        });

        // 2. Instalaciones en Obra (G2 en PN12)
        $.post('/articulos/instalaciones_obra/' + idArt, {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            var html = '';
            if (res && Array.isArray(res.instalaciones) && res.instalaciones.length > 0) {
                res.instalaciones.forEach(function (it) {
                    html += '<tr><td>' + (it.cd_obra || '') + '</td><td>' + (it.deno_obra || '') + '</td><td class="text-right">' + (it.uds || 0) + '</td></tr>';
                });
            } else {
                html = '<tr><td colspan="3" class="text-center text-muted">Sin instalaciones asignadas</td></tr>';
            }
            $('#tbody_g2_instalaciones').html(html);
        });

        // 3. Documentación (LD en PN19 -> tabla darticulos)
        cargarDocumentacionArticulo(idArt);

        // 4. Histórico y Diagrama de Ventas (PN15 y PN17)
        $.post('/articulos/historico_ventas/' + idArt, {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (!res) return;
            var htmlSo = '';
            if (Array.isArray(res.salidas_obras) && res.salidas_obras.length > 0) {
                res.salidas_obras.forEach(function (r) {
                    htmlSo += '<tr><td>' + r.id + '</td><td>' + r.fecha + '</td><td>' + r.cd_obra + '</td><td>' + r.deno_obra + '</td><td class="text-right">' + r.uds + '</td><td class="text-right">' + r.precio + '</td><td class="text-right">' + r.importe + '</td></tr>';
                });
            } else {
                htmlSo = '<tr><td colspan="7" class="text-center text-muted">Sin registros de salidas a obra</td></tr>';
            }
            $('#tbody_lsso').html(htmlSo);

            var htmlAv = '';
            if (Array.isArray(res.albaranes_venta) && res.albaranes_venta.length > 0) {
                res.albaranes_venta.forEach(function (r) {
                    htmlAv += '<tr><td>' + r.id + '</td><td>' + (r.origen === 'O' ? 'OBRA' : 'VENTA') + '</td><td>' + r.fecha + '</td><td>' + r.cd_cli + '</td><td>' + r.deno_cli + '</td><td class="text-right">' + r.uds + '</td><td class="text-right">' + r.precio + '</td><td class="text-right">' + r.dto + '</td><td class="text-right">' + r.importe + '</td><td>' + (r.factura || '') + '</td></tr>';
                });
            } else {
                htmlAv = '<tr><td colspan="10" class="text-center text-muted">Sin registros de albaranes de venta</td></tr>';
            }
            $('#tbody_lsav').html(htmlAv);

            var htmlLs6 = '';
            if (Array.isArray(res.clientes_resumen) && res.clientes_resumen.length > 0) {
                res.clientes_resumen.forEach(function (c) {
                    htmlLs6 += '<tr><td>' + c.cd_cli + '</td><td>' + c.deno_cli + '</td><td class="text-right">' + c.uds + '</td><td class="text-right">' + c.importe + '</td></tr>';
                });
            } else {
                htmlLs6 = '<tr><td colspan="4" class="text-center text-muted">Sin datos</td></tr>';
            }
            $('#tbody_ls6_ventas').html(htmlLs6);

            if (res.diagrama) {
                cacheDiagramaVentas = res.diagrama;
                $('#tt_diag_ventas').text('Diagrama de Ventas de ' + ($('#AR_DENO').val() || idArt));
                $('#tt_gr1_ventas').text('Histórico ' + res.diagrama.anio_actual);
                $('#tt_gr2_ventas').text('Histórico ' + res.diagrama.anio_anterior);
                rellenarTablaMesesVentas('#tbody_gr1_ventas', res.diagrama.actual);
                rellenarTablaMesesVentas('#tbody_gr2_ventas', res.diagrama.anterior);
                dibujarDiagramaVentas();
            }
        });

        // 5. Histórico y Diagrama de Compras (PN16 y PN18)
        $.post('/articulos/historico_compras/' + idArt, {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (!res) return;
            var htmlPp = '';
            if (Array.isArray(res.pedidos_proveedor) && res.pedidos_proveedor.length > 0) {
                res.pedidos_proveedor.forEach(function (r) {
                    htmlPp += '<tr><td>' + r.id + '</td><td>' + r.fecha + '</td><td>' + r.cd_prv + '</td><td>' + r.deno_prv + '</td><td class="text-right">' + r.uds + '</td><td class="text-right">' + r.precio + '</td><td class="text-right">' + r.dto + '</td><td class="text-right">' + r.importe + '</td><td>' + (r.cd_obra || '') + '</td></tr>';
                });
            } else {
                htmlPp = '<tr><td colspan="9" class="text-center text-muted">Sin registros de pedidos a proveedor</td></tr>';
            }
            $('#tbody_lspp').html(htmlPp);

            var htmlAc = '';
            if (Array.isArray(res.albaranes_compra) && res.albaranes_compra.length > 0) {
                res.albaranes_compra.forEach(function (r) {
                    htmlAc += '<tr><td>' + r.id + '</td><td>' + r.fecha + '</td><td>' + (r.su_albaran || '') + '</td><td>' + r.cd_prv + '</td><td>' + r.deno_prv + '</td><td class="text-right">' + r.uds + '</td><td class="text-right">' + r.precio + '</td><td class="text-right">' + r.dto + '</td><td class="text-right">' + r.importe + '</td><td>' + (r.factura || '') + '</td></tr>';
                });
            } else {
                htmlAc = '<tr><td colspan="10" class="text-center text-muted">Sin registros de albaranes de compra</td></tr>';
            }
            $('#tbody_lsac').html(htmlAc);

            if (res.diagrama) {
                cacheDiagramaCompras = res.diagrama;
                $('#tt_diag_compras').text('Diagrama de Compras de ' + ($('#AR_DENO').val() || idArt));
                $('#tt_gr1_compras').text('Histórico ' + res.diagrama.anio_actual);
                $('#tt_gr2_compras').text('Histórico ' + res.diagrama.anio_anterior);
                rellenarTablaMesesCompras('#tbody_gr1_compras', res.diagrama.actual);
                rellenarTablaMesesCompras('#tbody_gr2_compras', res.diagrama.anterior);
                dibujarDiagramaCompras();
            }
        });
    }

    function cargarDocumentacionArticulo(idArt) {
        $.post('/articulos/documentacion/' + idArt, {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            var html = '';
            if (res && Array.isArray(res.documentos) && res.documentos.length > 0) {
                res.documentos.forEach(function (d) {
                    html += '<tr>' +
                        '<td>' + d.id + '</td>' +
                        '<td>' + (d.DA_DENO || '') + '</td>' +
                        '<td>' + (d.DA_AU || '') + '</td>' +
                        '<td>' + (d.DA_FEC || '') + '</td>' +
                        '<td class="text-center">' +
                        '<button type="button" class="btn btn-xs btn-danger" onclick="borrarDocumentoArticulo(\'' + d.id + '\')" title="BD4: Borrar Documento de BD"><i class="glyphicon glyphicon-trash"></i></button>' +
                        '</td></tr>';
                });
            } else {
                html = '<tr><td colspan="5" class="text-center text-muted">Sin documentos asociados en darticulos</td></tr>';
            }
            $('#tbody_ld_darticulos').html(html);
        });
    }

    function borrarDocumentoArticulo(docId) {
        if (!confirm('¿Desea borrar el documento ' + docId + ' del servidor?')) return;
        $.post('/articulos/borrar_documento/' + encodeURIComponent(docId), {_token: $('meta[name="csrf-token"]').attr('content')}, function () {
            cargarDocumentacionArticulo($('#id').val());
        });
    }

    function rellenarTablaMesesVentas(selector, meses) {
        var html = '', tUds = 0, tImp = 0, tBen = 0;
        for (var i = 0; i < 12; i++) {
            var m = (meses && meses[i]) ? meses[i] : {uds: 0, imp: 0, ben: 0};
            tUds += parseFloat(m.uds || 0);
            tImp += parseFloat(m.imp || 0);
            tBen += parseFloat(m.ben || 0);
            html += '<tr><td>' + MESES_NOMBRES[i].substring(0, 3) + '</td><td class="text-right">' + parseFloat(m.uds || 0).toFixed(1) + '</td><td class="text-right">' + parseFloat(m.imp || 0).toFixed(2) + '</td><td class="text-right">' + parseFloat(m.ben || 0).toFixed(2) + '</td></tr>';
        }
        html += '<tr style="background:#fff7ed; font-weight:700;"><td>TOTAL</td><td class="text-right">' + tUds.toFixed(1) + '</td><td class="text-right">' + tImp.toFixed(2) + '</td><td class="text-right">' + tBen.toFixed(2) + '</td></tr>';
        $(selector).html(html);
    }

    function rellenarTablaMesesCompras(selector, meses) {
        var html = '', tUds = 0, tImp = 0;
        for (var i = 0; i < 12; i++) {
            var m = (meses && meses[i]) ? meses[i] : {uds: 0, imp: 0};
            tUds += parseFloat(m.uds || 0);
            tImp += parseFloat(m.imp || 0);
            html += '<tr><td>' + MESES_NOMBRES[i].substring(0, 3) + '</td><td class="text-right">' + parseFloat(m.uds || 0).toFixed(1) + '</td><td class="text-right">' + parseFloat(m.imp || 0).toFixed(2) + '</td></tr>';
        }
        html += '<tr style="background:#fff7ed; font-weight:700;"><td>TOTAL</td><td class="text-right">' + tUds.toFixed(1) + '</td><td class="text-right">' + tImp.toFixed(2) + '</td></tr>';
        $(selector).html(html);
    }

    function dibujarBarrasComparativas(canvasId, datosAct, datosAnt, clave, labelAct, labelAnt) {
        var canvas = document.getElementById(canvasId);
        if (!canvas || !canvas.getContext) return;
        var ctx = canvas.getContext('2d');
        var w = canvas.width, h = canvas.height;
        ctx.clearRect(0, 0, w, h);

        var maxVal = 1;
        for (var i = 0; i < 12; i++) {
            var va = datosAct && datosAct[i] ? Math.abs(parseFloat(datosAct[i][clave]) || 0) : 0;
            var vb = datosAnt && datosAnt[i] ? Math.abs(parseFloat(datosAnt[i][clave]) || 0) : 0;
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
        for (var m = 0; m < 12; m++) {
            var vAct = datosAct && datosAct[m] ? (parseFloat(datosAct[m][clave]) || 0) : 0;
            var vAnt = datosAnt && datosAnt[m] ? (parseFloat(datosAnt[m][clave]) || 0) : 0;
            var hAct = Math.max(0, (vAct / maxVal) * (chartH - 10));
            var hAnt = Math.max(0, (vAnt / maxVal) * (chartH - 10));
            var x0 = padL + m * groupW + 4;

            ctx.fillStyle = '#ea580c';
            ctx.fillRect(x0, padT + chartH - hAct, barW, hAct);

            ctx.fillStyle = '#94a3b8';
            ctx.fillRect(x0 + barW + 2, padT + chartH - hAnt, barW, hAnt);

            ctx.fillStyle = '#44403c';
            ctx.fillText(MESES_NOMBRES[m].substring(0, 3), x0, padT + chartH + 14);
        }

        // Leyenda
        ctx.fillStyle = '#ea580c';
        ctx.fillRect(padL + 10, 6, 10, 10);
        ctx.fillStyle = '#1c1917';
        ctx.fillText(labelAct || 'Año Actual', padL + 24, 15);

        ctx.fillStyle = '#94a3b8';
        ctx.fillRect(padL + 110, 6, 10, 10);
        ctx.fillStyle = '#1c1917';
        ctx.fillText(labelAnt || 'Año Anterior', padL + 124, 15);
    }

    function dibujarDiagramaVentas() {
        if (!cacheDiagramaVentas) return;
        var item = $('input[name="rb3_ventas"]:checked').val() || 'imp';
        dibujarBarrasComparativas('canvas_diagrama_ventas', cacheDiagramaVentas.actual, cacheDiagramaVentas.anterior, item, String(cacheDiagramaVentas.anio_actual), String(cacheDiagramaVentas.anio_anterior));
    }

    function dibujarDiagramaCompras() {
        if (!cacheDiagramaCompras) return;
        var item = $('input[name="rb3_compras"]:checked').val() || 'imp';
        dibujarBarrasComparativas('canvas_diagrama_compras', cacheDiagramaCompras.actual, cacheDiagramaCompras.anterior, item, String(cacheDiagramaCompras.anio_actual), String(cacheDiagramaCompras.anio_anterior));
    }

    $(document).ready(function () {
        var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
        var ruta_actual = window.location.href;
        var ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        sessionStorage.entidad = 'articulos';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>

        if (sessionStorage.formulario_obj && sessionStorage.origen === 'articulos') {
            var datos = JSON.parse(sessionStorage.formulario_obj);
            var entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, entidad);
        }

        $('#form-articulos').attr('action', '/' + sessionStorage.accion + '_en_articulos');

        if (sessionStorage.accion === 'actualizar') {
            var id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
            if (id !== '') {
                cargarDatosAdicionalesArticulo(id);
            }
        }

        // Eventos de negocio de la pestaña General (articulos_client.py)
        $('#AR_PTA, #AR_DTO').on('change blur', function () {
            recalcularPreciosFicha('pta_dto');
        });
        $('#AR_PCO').on('change blur', function () {
            recalcularPreciosFicha('pco');
        });
        $('#AR_MAR').on('change blur', function () {
            recalcularPreciosFicha('mar');
        });

        // AR_TIPO -> a_tipoart_stock
        $('#AR_TIPO').on('change', function () {
            if ($(this).val() === 'D') {
                $('#AR_PST').val('N');
            } else {
                $('#AR_PST').val('');
            }
        });

        // AR_INMO -> fuerza Unitario y Stockable
        $('#AR_INMO_CHK').on('change', function () {
            if ($(this).is(':checked')) {
                $('#AR_INMO').val('X');
                $('#AR_TIPO').val('U');
                $('#AR_PST').val('');
            } else {
                $('#AR_INMO').val('');
            }
        });

        // Cálculo automático en fila de AR_TARI (PVP = AR_PCO * (1 + %Marg/100))
        $('#tp_mar').on('change blur', function () {
            var pco = parseFloat($('#AR_PCO').val()) || 0;
            var mar = parseFloat($(this).val()) || 0;
            if (pco > 0) {
                $('#tp_pvp').val((Math.round((pco + (pco * mar / 100.0)) * 100000) / 100000));
            }
        });

        // Cálculo automático de Valor a PMedio en fila de AR_STOK
        $('#id_stk').on('change blur input', function () {
            var stk = parseFloat($(this).val()) || 0;
            var pmc = parseFloat($('#AR_PMC').val()) || 0;
            $('#id_val_pmedio').val((Math.round(stk * pmc * 100) / 100).toFixed(2));
        });

        // Botón B11: Ajustar Descripción Extendida a 85 caracteres por línea y limpiar '|'
        $('#btn-b11-editar-dsl').on('click', function () {
            var txt = ($('#AR_DSL').val() || '').replace(/\|/g, 'l').replace(/\/\//g, '\\\\');
            var lineas = txt.split(/\r?\n/);
            var resultado = [];
            lineas.forEach(function (ln) {
                while (ln.length > 85) {
                    var corte = ln.lastIndexOf(' ', 85);
                    if (corte <= 0) corte = 85;
                    resultado.push(ln.substring(0, corte));
                    ln = ln.substring(corte).replace(/^\s+/, '');
                }
                resultado.push(ln);
            });
            $('#AR_DSL').val(resultado.join('\r\n'));
        });

        // Botón BTIE: Abrir sitio web del artículo
        $('#btn-abrir-web').on('click', function () {
            var url = $.trim($('#AR_WEB').val());
            if (!url) {
                alert('Este artículo no tiene indicado un Sitio Web en la pestaña 2. Ofertas.');
                return;
            }
            if (!/^https?:\/\//i.test(url)) {
                url = 'https://' + url;
            }
            window.open(url, '_blank');
        });

        // Botón BTD: Duplicar artículo
        $('#btn-duplicar-articulo').on('click', function () {
            var idArt = $.trim($('#id').val());
            if (!idArt) {
                alert('Primero debe seleccionar un artículo para duplicarlo.');
                return;
            }
            if (!confirm('¿Desea duplicar el artículo ' + idArt + ' con un nuevo código libre?')) return;
            $.post('/articulos/duplicar/' + encodeURIComponent(idArt), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
                if (res && res.ok && res.registro) {
                    escribirDatos(res.registro, 'articulos');
                    alert('Artículo duplicado con el nuevo código: ' + res.registro.id);
                } else {
                    alert((res && res.msg) ? res.msg : 'No se pudo duplicar el artículo.');
                }
            });
        });

        // Botones de Imagen (PN13: BI1, BI2, BI3)
        $('#btn-bi1-ver-imagen').on('click', function () {
            var idArt = $.trim($('#id').val());
            if (!idArt) return;
            cargarDatosAdicionalesArticulo(idArt);
        });

        $('#btn-bi2-grabar-imagen').on('click', function () {
            var idArt = $.trim($('#id').val());
            var fileInput = document.getElementById('input_imagen_articulo');
            if (!idArt) {
                alert('Primero debe seleccionar o guardar el artículo.');
                return;
            }
            if (!fileInput || !fileInput.files || !fileInput.files[0]) {
                alert('Seleccione un archivo de imagen primero.');
                return;
            }
            var fd = new FormData();
            fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
            fd.append('id', idArt);
            fd.append('imagen_articulo', fileInput.files[0]);
            $.ajax({
                url: '/articulos/subir_imagen',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res && res.ok && res.src) {
                        $('#IMG0, #IMG_FULL').attr('src', res.src).show();
                        $('#IMG0_placeholder, #IMG_FULL_placeholder').hide();
                        alert('Grabada imagen actual para artículo > ' + idArt);
                    }
                }
            });
        });

        $('#btn-bi3-borrar-imagen').on('click', function () {
            var idArt = $.trim($('#id').val());
            if (!idArt || !confirm('¿Desea borrar la imagen asociada a este artículo en el servidor?')) return;
            $.post('/articulos/borrar_imagen/' + encodeURIComponent(idArt), {_token: $('meta[name="csrf-token"]').attr('content')}, function () {
                $('#IMG0, #IMG_FULL').attr('src', '').hide();
                $('#IMG0_placeholder, #IMG_FULL_placeholder').show();
            });
        });

        // Botón BD2: Subir documento a darticulos (PN19)
        $('#btn-bd2-cargar-doc').on('click', function () {
            var idArt = $.trim($('#id').val());
            if (!idArt) {
                alert('Primero debe seleccionar o guardar el artículo.');
                return;
            }
            var fd = new FormData();
            fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
            fd.append('DA_CDAR', idArt);
            fd.append('DA_DENO', $('#doc_da_deno').val());
            var fileInput = document.getElementById('doc_archivo_pc');
            if (fileInput && fileInput.files && fileInput.files[0]) {
                fd.append('archivo_darticulo', fileInput.files[0]);
            }
            $.ajax({
                url: '/articulos/guardar_documento',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res && res.ok) {
                        $('#doc_da_deno').val('');
                        $('#doc_archivo_pc').val('');
                        cargarDocumentacionArticulo(idArt);
                        alert('Documento actualizado en servidor.');
                    }
                }
            });
        });

        // Reajustar DataTables y totales al cambiar de pestaña o añadir/quitar filas
        $('a[data-toggle="tab"]').on('shown.bs.tab', function () {
            $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
            actualizarTotalesGridsArticulo();
        });

        $('.datagrid-add, .datagrid-rem').on('click', function () {
            setTimeout(actualizarTotalesGridsArticulo, 60);
        });

        // Evento global disparado por escribirDatos (functions.js L674) al seleccionar un registro
        $(document).on('registro:cargado', function (e, registro, entidad) {
            if (entidad === 'articulos' && registro) {
                // Limpiar posibles "undefined" en campos opcionales o denominaciones vacías
                $('#form-articulos input[type="text"], #form-articulos input[type="hidden"]').each(function () {
                    if ($(this).val() === 'undefined' || $(this).val() === 'null') {
                        $(this).val('');
                    }
                });

                // Sincronizar AR_INMO checkbox
                var esInmo = (registro.AR_INMO === 'X' || registro.AR_INMO === 1 || registro.AR_INMO === '1');
                $('#AR_INMO_CHK').prop('checked', esInmo);
                $('#AR_INMO').val(esInmo ? 'X' : '');

                // Sincronizar badge de estado eliminado (AR_SIT == 'E')
                if (registro.AR_SIT === 'E') {
                    $('#badge-estado-articulo').show();
                } else {
                    $('#badge-estado-articulo').hide();
                }

                // Sincronizar Fechas fijas (AR_FECHAS: [Ult.Compra, Ult.Venta, Cambio Precio, Rotura Stock])
                if (Array.isArray(registro.AR_FECHAS)) {
                    for (var f = 0; f < 4; f++) {
                        $('#AR_FECHAS_' + f).val(registro.AR_FECHAS[f] || '');
                    }
                } else {
                    $('#AR_FECHAS_0, #AR_FECHAS_1, #AR_FECHAS_2, #AR_FECHAS_3').val('');
                }

                setTimeout(actualizarTotalesGridsArticulo, 100);
                cargarDatosAdicionalesArticulo(registro.id);
            } else if (entidad === 'ar_des_art' && registro) {
                calcularFilaDescompuesto();
            } else if (entidad === 'tarifas' && registro) {
                $('#tp_mar').trigger('change');
            }
        });

        setTimeout(actualizarTotalesGridsArticulo, 200);
    });

    // =========================================================================
    // LÓGICA JS PARA BOTONES BTW (Listados), BIM (Importa BC3) Y BTEXCEL (Importar XLSX)
    // =========================================================================

    var ultimosDatosListado = {titulo: '', cabeceras: [], filas: []};
    var datosBc3Actual = {capitulos: [], partidas: {}, descompuestos: {}, capActivo: ''};
    var filasXlsxPrevisualizadas = [];

    function ejecutarConsultaListado() {
        $('#btn-ejecutar-listado').prop('disabled', true).html('<i class="glyphicon glyphicon-refresh"></i> Consultando...');
        $.ajax({
            type: 'POST',
            url: '/articulos/listado',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                tipo_listado: $('#lis_tipo_informe').val(),
                grupo: $('#lis_grupo').val(),
                familia: $('#lis_familia').val(),
                deno: $('#lis_deno').val(),
                prv: $('#lis_prv').val(),
                tipo: $('#lis_tipo_art').val(),
                estado: $('#lis_estado').val(),
                desde_cod: $('#lis_desde_cod').val(),
                hasta_cod: $('#lis_hasta_cod').val()
            },
            success: function (res) {
                $('#btn-ejecutar-listado').prop('disabled', false).html('<i class="glyphicon glyphicon-play"></i> Generar Listado');
                if (!res || !res.ok) return;
                ultimosDatosListado = res;
                $('#lis_titulo_resultado').text(res.titulo + ' (' + res.filas.length + ' registros)');

                var thHtml = '<tr>';
                res.cabeceras.forEach(function (c) {
                    thHtml += '<th>' + c + '</th>';
                });
                thHtml += '</tr>';
                $('#thead_listado_articulos').html(thHtml);

                var tbHtml = '';
                if (res.filas.length === 0) {
                    tbHtml = '<tr><td colspan="' + res.cabeceras.length + '" class="text-center text-muted">No se encontraron registros con los filtros seleccionados</td></tr>';
                } else {
                    res.filas.forEach(function (f) {
                        tbHtml += '<tr>';
                        f.forEach(function (celda) {
                            tbHtml += '<td>' + (celda !== null && celda !== undefined ? celda : '') + '</td>';
                        });
                        tbHtml += '</tr>';
                    });
                }
                $('#tbody_listado_articulos').html(tbHtml);
            },
            error: function () {
                $('#btn-ejecutar-listado').prop('disabled', false).html('<i class="glyphicon glyphicon-play"></i> Generar Listado');
                alert('Error al generar el listado.');
            }
        });
    }

    function exportarListadoCsv() {
        if (!ultimosDatosListado.cabeceras || ultimosDatosListado.cabeceras.length === 0) {
            alert('Primero debe generar un listado.');
            return;
        }
        var lineas = [];
        lineas.push(ultimosDatosListado.cabeceras.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(';'));
        ultimosDatosListado.filas.forEach(function (f) {
            lineas.push(f.map(function (v) { return '"' + String(v !== null && v !== undefined ? v : '').replace(/"/g, '""') + '"'; }).join(';'));
        });
        var csvContent = '\uFEFF' + lineas.join('\r\n');
        var blob = new Blob([csvContent], {type: 'text/csv;charset=utf-8;'});
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = ($('#lis_tipo_informe').val() || 'listado_articulos') + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }

    function imprimirListadoActual() {
        if (!ultimosDatosListado.cabeceras || ultimosDatosListado.cabeceras.length === 0) {
            alert('Primero debe generar un listado.');
            return;
        }
        var win = window.open('', '_blank');
        var html = '<html><head><title>' + ultimosDatosListado.titulo + '</title>';
        html += '<style>body{font-family:Arial,sans-serif;font-size:12px;padding:16px;} table{width:100%;border-collapse:collapse;margin-top:12px;} th,td{border:1px solid #ccc;padding:5px 8px;text-align:left;} th{background:#f5f3f0;}</style>';
        html += '</head><body><h3>' + ultimosDatosListado.titulo + '</h3>';
        html += '<table><thead>' + $('#thead_listado_articulos').html() + '</thead><tbody>' + $('#tbody_listado_articulos').html() + '</tbody></table>';
        html += '</body></html>';
        win.document.write(html);
        win.document.close();
        win.print();
    }

    // --- Funciones de Importación BC3 (dl-importa_bc3_articulos) ---
    function cargarYPrevisualizarBc3() {
        var fileInput = document.getElementById('input_archivo_bc3');
        if (!fileInput || !fileInput.files || !fileInput.files[0]) {
            alert('Anda, intenta seleccionar un fichero con formato BC3.');
            return;
        }
        var fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('archivo_bc3', fileInput.files[0]);
        fd.append('no_correspondencia', $('#bc3_c2_no_corresp').is(':checked') ? 1 : 0);

        $('#btn-b3-analizar-bc3').prop('disabled', true).html('<i class="glyphicon glyphicon-refresh"></i> Analizando BC3...');
        $.ajax({
            url: '/articulos/previsualizar_bc3',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#btn-b3-analizar-bc3').prop('disabled', false).html('<i class="glyphicon glyphicon-folder-open"></i> B3: Abrir y Analizar BC3');
                if (!res || !res.ok) {
                    alert((res && res.msg) ? res.msg : 'No se pudo analizar el fichero BC3.');
                    return;
                }
                datosBc3Actual.capitulos = res.capitulos || [];
                datosBc3Actual.partidas = res.partidas_por_capitulo || {};
                datosBc3Actual.descompuestos = res.descompuestos || {};
                $('#bc3_txt0_resumen').text(res.resumen_proyecto || 'Proyecto BC3 cargado');

                var htmlG1 = '';
                if (datosBc3Actual.capitulos.length === 0) {
                    htmlG1 = '<tr><td colspan="4" class="text-center text-muted">No se encontraron capítulos en el archivo BC3</td></tr>';
                    $('#tbody_bc3_g2_partidas').html('<tr><td colspan="6" class="text-center text-muted">Seleccione un capítulo</td></tr>');
                    $('#tbody_bc3_g3_descompuesto').html('<tr><td colspan="7" class="text-center text-muted">Seleccione una partida</td></tr>');
                } else {
                    datosBc3Actual.capitulos.forEach(function (c, idx) {
                        htmlG1 += '<tr style="cursor:pointer;" onclick="seleccionarCapituloBc3(\'' + c.codigo_bc3.replace(/'/g, "\\'") + '\', this)">' +
                            '<td><strong>' + c.codigo_bc3 + '</strong></td>' +
                            '<td>' + (c.resumen || '') + '</td>' +
                            '<td class="text-center">' + (c.num_partidas || 0) + '</td>' +
                            '<td>' + (c.deno_gsbase || 'Nuevo capítulo') + '</td>' +
                            '</tr>';
                    });
                }
                $('#tbody_bc3_g1_capitulos').html(htmlG1);
                if (datosBc3Actual.capitulos.length > 0) {
                    seleccionarCapituloBc3(datosBc3Actual.capitulos[0].codigo_bc3, $('#tbody_bc3_g1_capitulos tr:first')[0]);
                }
            },
            error: function () {
                $('#btn-b3-analizar-bc3').prop('disabled', false).html('<i class="glyphicon glyphicon-folder-open"></i> B3: Abrir y Analizar BC3');
                alert('Error procesando el archivo BC3.');
            }
        });
    }

    function seleccionarCapituloBc3(codCap, trElem) {
        $('#tbody_bc3_g1_capitulos tr').removeClass('info');
        if (trElem) $(trElem).addClass('info');
        datosBc3Actual.capActivo = codCap;

        var listaPt = datosBc3Actual.partidas[codCap] || [];
        var htmlG2 = '';
        if (listaPt.length === 0) {
            htmlG2 = '<tr><td colspan="6" class="text-center text-muted">Sin partidas en este capítulo</td></tr>';
            $('#tbody_bc3_g3_descompuesto').html('<tr><td colspan="7" class="text-center text-muted">Seleccione una partida</td></tr>');
        } else {
            listaPt.forEach(function (pt) {
                var keyDes = (pt.key_des || (codCap + '__' + pt.codigo_bc3)).replace(/'/g, "\\'");
                htmlG2 += '<tr style="cursor:pointer;" onclick="seleccionarPartidaBc3(\'' + keyDes + '\', this)">' +
                    '<td><strong>' + pt.codigo_bc3 + '</strong></td>' +
                    '<td>' + (pt.resumen || '') + '</td>' +
                    '<td class="text-center">' + (pt.unidad || 'UD') + '</td>' +
                    '<td class="text-right">' + parseFloat(pt.uds || 1).toFixed(2) + '</td>' +
                    '<td class="text-right">' + parseFloat(pt.precio || 0).toFixed(4) + '</td>' +
                    '<td class="text-center">' + (pt.clase || 'P') + '</td>' +
                    '</tr>';
            });
        }
        $('#tbody_bc3_g2_partidas').html(htmlG2);
        if (listaPt.length > 0) {
            var firstKey = listaPt[0].key_des || (codCap + '__' + listaPt[0].codigo_bc3);
            seleccionarPartidaBc3(firstKey, $('#tbody_bc3_g2_partidas tr:first')[0]);
        }
    }

    function seleccionarPartidaBc3(keyDes, trElem) {
        $('#tbody_bc3_g2_partidas tr').removeClass('warning');
        if (trElem) $(trElem).addClass('warning');

        var lineas = datosBc3Actual.descompuestos[keyDes] || [];
        var htmlG3 = '';
        var sumaCoste = 0;
        if (lineas.length === 0) {
            htmlG3 = '<tr><td colspan="7" class="text-center text-muted">Partida unitaria (sin descomposición)</td></tr>';
        } else {
            lineas.forEach(function (u) {
                var tot = parseFloat(u.total_coste || 0);
                sumaCoste += tot;
                htmlG3 += '<tr>' +
                    '<td>' + (u.codigo || '000000') + '</td>' +
                    '<td>' + (u.deno || '') + '</td>' +
                    '<td class="text-center">' + (u.unidad || '') + '</td>' +
                    '<td class="text-right">' + parseFloat(u.uds || 0).toFixed(4) + '</td>' +
                    '<td class="text-right">' + parseFloat(u.pcoste || 0).toFixed(4) + '</td>' +
                    '<td class="text-right">' + parseFloat(u.neto || 0).toFixed(4) + '</td>' +
                    '<td class="text-right"><strong>' + tot.toFixed(4) + '</strong></td>' +
                    '</tr>';
            });
            htmlG3 += '<tr style="background:#fff7ed; font-weight:700;"><td colspan="6" class="text-right">TOTAL COSTE DESCOMPUESTO:</td><td class="text-right">' + sumaCoste.toFixed(4) + '</td></tr>';
        }
        $('#tbody_bc3_g3_descompuesto').html(htmlG3);
    }

    function ejecutarImportacionBc3() {
        if (!datosBc3Actual.capitulos || datosBc3Actual.capitulos.length === 0) {
            alert('Primero debe abrir y analizar un archivo BC3 (Botón B3).');
            return;
        }
        if (!confirm('¿Desea importar las partidas del archivo BC3 en la base de datos de gsBase?')) return;

        $('#btn-bta-importar-bc3').prop('disabled', true).html('<i class="glyphicon glyphicon-refresh"></i> Importando en gsBase...');
        $.ajax({
            type: 'POST',
            url: '/articulos/importar_bc3',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                cdprv: $('#bc3_cdprv').val() || '00000',
                cdgrp: $('#bc3_cdgrp').val() || '00',
                cdfam: $('#bc3_cdfam').val() || '0000',
                crea_unitarios: $('input[name="bc3_r1_unitarios"]:checked').val() || '0',
                crea_capitulos: $('#bc3_c1_capitulos').is(':checked') ? 1 : 0,
                capitulos_json: JSON.stringify(datosBc3Actual.capitulos),
                partidas_json: JSON.stringify(datosBc3Actual.partidas),
                descompuestos_json: JSON.stringify(datosBc3Actual.descompuestos)
            },
            success: function (res) {
                $('#btn-bta-importar-bc3').prop('disabled', false).html('<i class="glyphicon glyphicon-ok"></i> BTA: Importar Partidas del BC3');
                if (res && res.ok) {
                    var msg = '¡Bien hecho! Se han procesado ' + res.num_partidas + ' Partidas.';
                    if (res.num_unitarios > 0) msg += '\nTambién se han procesado ' + res.num_unitarios + ' Unitarios.';
                    if (res.num_capitulos > 0) msg += '\nCapítulos nuevos creados: ' + res.num_capitulos + '.';
                    alert(msg);
                    $('#modal-importar-bc3').modal('hide');
                } else {
                    alert('Hubo un problema al importar el fichero BC3.');
                }
            },
            error: function () {
                $('#btn-bta-importar-bc3').prop('disabled', false).html('<i class="glyphicon glyphicon-ok"></i> BTA: Importar Partidas del BC3');
                alert('Error de comunicación durante la importación BC3.');
            }
        });
    }

    // --- Funciones de Importación XLSX (ws-import-xlsx) ---
    function previsualizarArchivoXlsx() {
        var fileInput = document.getElementById('input_archivo_xlsx');
        if (!fileInput || !fileInput.files || !fileInput.files[0]) {
            alert('Seleccione primero un archivo Excel (.xlsx) con el formato de la plantilla.');
            return;
        }
        var fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('modo', 'preview');
        fd.append('archivo_xlsx', fileInput.files[0]);

        $.ajax({
            url: '/articulos/importar_xlsx',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                if (!res || !res.ok) {
                    alert('No se pudo leer el archivo XLSX.');
                    return;
                }
                filasXlsxPrevisualizadas = res.filas || [];
                $('#xlsx_resumen_filas').text(filasXlsxPrevisualizadas.length + ' filas detectadas listas para importar');
                var html = '';
                if (filasXlsxPrevisualizadas.length === 0) {
                    html = '<tr><td colspan="17" class="text-center text-muted">No se encontraron filas de datos (recuerde que las 2 primeras filas son de cabecera)</td></tr>';
                } else {
                    filasXlsxPrevisualizadas.forEach(function (f) {
                        html += '<tr>';
                        for (var c = 0; c < 17; c++) {
                            html += '<td>' + (f[c] !== undefined && f[c] !== null ? f[c] : '') + '</td>';
                        }
                        html += '</tr>';
                    });
                }
                $('#tbody_preview_xlsx').html(html);
            },
            error: function () {
                alert('Error al leer el archivo XLSX.');
            }
        });
    }

    function ejecutarImportacionXlsx() {
        var fileInput = document.getElementById('input_archivo_xlsx');
        if (filasXlsxPrevisualizadas.length === 0 && (!fileInput || !fileInput.files || !fileInput.files[0])) {
            alert('Seleccione un archivo Excel (.xlsx) primero.');
            return;
        }
        if (!confirm('¿Desea importar/actualizar las partidas del archivo XLSX en gsBase?')) return;

        var fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('modo', 'importar');
        if (filasXlsxPrevisualizadas.length > 0) {
            fd.append('filas_json', JSON.stringify(filasXlsxPrevisualizadas));
        } else if (fileInput && fileInput.files[0]) {
            fd.append('archivo_xlsx', fileInput.files[0]);
        }

        $('#btn-b1-importar-xlsx').prop('disabled', true).html('<i class="glyphicon glyphicon-refresh"></i> Importando artículos...');
        $.ajax({
            url: '/articulos/importar_xlsx',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#btn-b1-importar-xlsx').prop('disabled', false).html('<i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx');
                if (res && res.ok) {
                    var msg = 'Importación completada: ' + res.importados + ' artículos procesados correctamente.';
                    if (res.errores && res.errores.length > 0) {
                        msg += '\nFilas con avisos: ' + res.errores.join(', ');
                    }
                    alert(msg);
                    $('#modal-importar-xlsx').modal('hide');
                } else {
                    alert((res && res.msg) ? res.msg : 'Error al importar el archivo XLSX.');
                }
            },
            error: function () {
                $('#btn-b1-importar-xlsx').prop('disabled', false).html('<i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx');
                alert('Error al procesar la importación XLSX.');
            }
        });
    }
</script>

<!-- =========================================================================
     MODAL 1: LISTADOS DE PARTIDAS Y ARTÍCULOS (Botón BTW -> a_SEL_INFO)
     ========================================================================= -->
<div id="modal-listados-articulos" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 92%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #fed7aa;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title" style="color:#9a3412; font-size:17px; font-weight:700;">
                    <i class="glyphicon glyphicon-list-alt"></i> Listados e Informes de Partidas y Artículos (<code>gsImp</code>)
                </h3>
            </div>
            <div class="modal-body">
                <div class="row" style="margin-bottom:10px;">
                    <div class="col-sm-4">
                        <label style="font-size:12px; font-weight:600;">Seleccionar Informe (<code>a_SEL_INFO</code>):</label>
                        <select id="lis_tipo_informe" class="form-control">
                            <option value="ar_lis1">ar_lis1 — Listado de Partidas (Código, Grupo, Familia, Descripción, PVP)</option>
                            <option value="ar_lis3">ar_lis3 — Listado de Partidas CSV / Completo (12 columnas)</option>
                            <option value="ar_lis2">ar_lis2 — Listado de Inmovilizado en Obra</option>
                            <option value="ar_inf1">ar_inf1 — Listado de Inventario y Valoración de Stock</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Tipo Artículo:</label>
                        <select id="lis_tipo_art" class="form-control">
                            <option value="">Todos (U y D)</option>
                            <option value="D">D - Descompuesto</option>
                            <option value="U">U - Unitario</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Estado:</label>
                        <select id="lis_estado" class="form-control">
                            <option value="activos">Activos (sin Eliminados)</option>
                            <option value="todos">Todos</option>
                            <option value="eliminados">E - Solo Eliminados</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Desde Código:</label>
                        <input type="text" id="lis_desde_cod" class="form-control" maxlength="6" placeholder="000000">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Hasta Código:</label>
                        <input type="text" id="lis_hasta_cod" class="form-control" maxlength="6" placeholder="999999">
                    </div>
                </div>

                <div class="row" style="margin-bottom:12px;">
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Grupo (<code>AR_GRP</code>):</label>
                        <input type="text" id="lis_grupo" class="form-control" placeholder="Ej: 01">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Familia (<code>AR_FAM</code>):</label>
                        <input type="text" id="lis_familia" class="form-control" placeholder="Ej: 0101">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Proveedor (<code>AR_PRV</code>):</label>
                        <input type="text" id="lis_prv" class="form-control" placeholder="Ej: 00001">
                    </div>
                    <div class="col-sm-3">
                        <label style="font-size:12px; font-weight:600;">Contiene en Denominación:</label>
                        <input type="text" id="lis_deno" class="form-control" placeholder="Texto a buscar...">
                    </div>
                    <div class="col-sm-3" style="padding-top:21px; text-align:right;">
                        <button type="button" id="btn-ejecutar-listado" class="btn btn-primary" onclick="ejecutarConsultaListado()">
                            <i class="glyphicon glyphicon-play"></i> Generar Listado
                        </button>
                        <button type="button" class="btn btn-default" onclick="exportarListadoCsv()" title="Exportar a CSV / Excel">
                            <i class="glyphicon glyphicon-download-alt"></i> CSV/Excel
                        </button>
                        <button type="button" class="btn btn-default" onclick="imprimirListadoActual()" title="Imprimir Listado">
                            <i class="glyphicon glyphicon-print"></i>
                        </button>
                    </div>
                </div>

                <div class="gs-grid-card" style="margin-bottom:0;">
                    <div class="gs-grid-title" id="lis_titulo_resultado">Resultados del Listado</div>
                    <div class="table-responsive" style="max-height:380px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead id="thead_listado_articulos" style="background:#f5f3f0;">
                                <tr><th>Código</th><th>Grupo</th><th>Familia</th><th>Descripción</th><th>Precio Venta</th></tr>
                            </thead>
                            <tbody id="tbody_listado_articulos">
                                <tr><td colspan="5" class="text-center text-muted">Pulse "Generar Listado" para consultar los datos</td></tr>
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
     MODAL 2: IMPORTACIÓN DE FICHEROS BC3 (Botón BIM -> dl-importa_bc3_articulos)
     ========================================================================= -->
<div id="modal-importar-bc3" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 94%; max-width: 1260px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#eff6ff; border-bottom:2px solid #93c5fd;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title" style="color:#1e3a8a; font-size:17px; font-weight:700;" id="bc3_txt0_resumen">
                    <i class="glyphicon glyphicon-upload"></i> Importación de partidas desde ficheros formato BC3 (FIEBDC-3)
                </h3>
            </div>
            <div class="modal-body">
                <!-- Barra superior de selección de fichero BC3 y opción C2 No correspondencia -->
                <div class="row" style="margin-bottom:12px; background:#f8fafc; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                    <div class="col-sm-6">
                        <label style="font-size:12px; font-weight:600;">Fichero a Importar (<code>.bc3</code>):</label>
                        <input type="file" id="input_archivo_bc3" accept=".bc3" class="form-control" style="height:auto; padding:4px;">
                    </div>
                    <div class="col-sm-3" style="padding-top:22px;">
                        <label style="cursor:pointer; font-weight:600; font-size:12.5px;" title="Marca este check para que el motor de creación no busque partidas similares al crear las importadas">
                            <input type="checkbox" id="bc3_c2_no_corresp" checked> No correspondencia (<code>C2</code>)
                        </label>
                    </div>
                    <div class="col-sm-3" style="padding-top:18px; text-align:right;">
                        <button type="button" id="btn-b3-analizar-bc3" class="btn btn-primary btn-block" onclick="cargarYPrevisualizarBc3()">
                            <i class="glyphicon glyphicon-folder-open"></i> B3: Abrir y Analizar BC3
                        </button>
                    </div>
                </div>

                <!-- G1: C A P Í T U L O S -->
                <div class="gs-grid-card" style="margin-bottom:10px;">
                    <div class="gs-grid-title">G1 — C A P Í T U L O S (Pulse sobre un capítulo para ver sus partidas)</div>
                    <div class="table-responsive" style="max-height:130px; overflow-y:auto;">
                        <table class="table table-bordered table-condensed table-hover" style="margin-bottom:0;">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th style="width:15%;">Cd. Capítulo (BC3)</th>
                                    <th style="width:50%;">Capítulo a Importar</th>
                                    <th style="width:15%; text-align:center;">Nº Partidas</th>
                                    <th style="width:20%;">Estado / Correspondencia</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_bc3_g1_capitulos">
                                <tr><td colspan="4" class="text-center text-muted">Seleccione un fichero .bc3 y pulse "B3: Abrir y Analizar BC3"</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- G2: P A R T I D A S -->
                <div class="gs-grid-card" style="margin-bottom:10px;">
                    <div class="gs-grid-title">G2 — P A R T I D A S (Pulse sobre una partida para ver su descompuesto)</div>
                    <div class="table-responsive" style="max-height:175px; overflow-y:auto;">
                        <table class="table table-bordered table-condensed table-hover" style="margin-bottom:0;">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th style="width:14%;">Cd. Partida</th>
                                    <th style="width:52%;">Partida a Importar</th>
                                    <th style="width:8%; text-align:center;">Unidad</th>
                                    <th style="width:10%; text-align:right;">Udes.</th>
                                    <th style="width:10%; text-align:right;">Precio</th>
                                    <th style="width:6%; text-align:center;">Clase</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_bc3_g2_partidas">
                                <tr><td colspan="6" class="text-center text-muted">Sin capítulo seleccionado</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- G3: D E S C O M P U E S T O -->
                <div class="gs-grid-card" style="margin-bottom:12px;">
                    <div class="gs-grid-title">G3 — D E S C O M P U E S T O</div>
                    <div class="table-responsive" style="max-height:150px; overflow-y:auto;">
                        <table class="table table-bordered table-condensed" style="margin-bottom:0;">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th style="width:14%;">Artículo</th>
                                    <th style="width:42%;">Denominación</th>
                                    <th style="width:8%; text-align:center;">Ud.</th>
                                    <th style="width:9%; text-align:right;">Udes</th>
                                    <th style="width:9%; text-align:right;">Coste</th>
                                    <th style="width:9%; text-align:right;">Neto</th>
                                    <th style="width:9%; text-align:right;">Total Coste</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_bc3_g3_descompuesto">
                                <tr><td colspan="7" class="text-center text-muted">Sin partida seleccionada</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Opciones de dl-info_importa_bc3.json (Proveedor, Grupo, Familia, R1 Creación descompuestos, C1 Crear capítulos) -->
                <div style="background:#fff7ed; border:1px solid #fed7aa; border-radius:6px; padding:10px 14px;">
                    <strong style="color:#9a3412; display:block; margin-bottom:8px;">Parámetros de Alta en Base de Datos (<code>dl-info_importa_bc3</code>):</strong>
                    <div class="row">
                        <div class="col-sm-2">
                            <label style="font-size:12px;">Cod. Proveedor (<code>CDPRV</code>):</label>
                            <input type="text" id="bc3_cdprv" class="form-control" value="00000" maxlength="5">
                        </div>
                        <div class="col-sm-2">
                            <label style="font-size:12px;">Cod. Grupo (<code>CDGRP</code>):</label>
                            <input type="text" id="bc3_cdgrp" class="form-control" value="00" maxlength="2">
                        </div>
                        <div class="col-sm-2">
                            <label style="font-size:12px;">Cod. Familia (<code>CDFAM</code>):</label>
                            <input type="text" id="bc3_cdfam" class="form-control" value="0000" maxlength="4">
                        </div>
                        <div class="col-sm-4">
                            <label style="font-size:12px; display:block;">Creación descompuestos (<code>R1</code>):</label>
                            <label style="font-weight:500; font-size:12px; margin-right:10px;">
                                <input type="radio" name="bc3_r1_unitarios" value="0" checked> Usar comodín (000000)
                            </label>
                            <label style="font-weight:500; font-size:12px;">
                                <input type="radio" name="bc3_r1_unitarios" value="1"> Crear nuevos unitarios
                            </label>
                        </div>
                        <div class="col-sm-2" style="padding-top:18px;">
                            <label style="font-weight:600; font-size:12px; cursor:pointer;">
                                <input type="checkbox" id="bc3_c1_capitulos" checked> Crear capítulos (<code>C1</code>)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">BTC: Cancelar</button>
                <button type="button" id="btn-bta-importar-bc3" class="btn btn-primary" onclick="ejecutarImportacionBc3()">
                    <i class="glyphicon glyphicon-ok"></i> BTA: Importar Partidas del BC3
                </button>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL 3: IMPORTACIÓN DE PARTIDAS DESDE PLANTILLA XLSX (Botón BTEXCEL -> ws-import-xlsx)
     ========================================================================= -->
<div id="modal-importar-xlsx" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 92%; max-width: 1180px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#f0fdf4; border-bottom:2px solid #86efac;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title" style="color:#166534; font-size:17px; font-weight:700;">
                    <i class="glyphicon glyphicon-file"></i> Importar Partidas según plantilla (<code>ws-import-xlsx</code>)
                </h3>
            </div>
            <div class="modal-body">
                <!-- Aviso T2 de ws-import-xlsx.json -->
                <div class="alert alert-warning" style="margin-bottom:12px; font-size:12.5px;">
                    <strong>AVISO IMPORTANTE:</strong> Esta herramienta permite la carga masiva y actualización de partidas directamente desde archivos Excel (<code>.xlsx</code>) siguiendo las 17 columnas de la plantilla oficial. Verifique la integridad de los datos tras la carga.
                </div>

                <div class="row" style="margin-bottom:14px; align-items:center;">
                    <div class="col-sm-5">
                        <label style="font-size:12px; font-weight:600;">Seleccionar Archivo Excel (<code>.xlsx</code>):</label>
                        <input type="file" id="input_archivo_xlsx" accept=".xlsx" class="form-control" style="height:auto; padding:4px;" onchange="previsualizarArchivoXlsx()">
                    </div>
                    <div class="col-sm-3" style="padding-top:20px;">
                        <button type="button" class="btn btn-default btn-block" onclick="previsualizarArchivoXlsx()">
                            <i class="glyphicon glyphicon-eye-open"></i> Previsualizar Archivo
                        </button>
                    </div>
                    <div class="col-sm-4" style="padding-top:20px; text-align:right;">
                        <!-- Botón B2: Descargar Plantilla -->
                        <a href="/articulos/plantilla_xlsx" class="btn btn-success" title="Descargar Plantilla para la Importación">
                            <i class="glyphicon glyphicon-download-alt"></i> B2: Descargar Plantilla (.xlsx)
                        </a>
                    </div>
                </div>

                <div class="gs-grid-card" style="margin-bottom:0;">
                    <div class="gs-grid-title">
                        Previsualización de Filas a Importar — <span id="xlsx_resumen_filas">0 filas cargadas</span>
                    </div>
                    <div class="table-responsive" style="max-height:320px; overflow:auto;">
                        <table class="table table-bordered table-striped table-condensed" style="font-size:11.5px;">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Código (0)</th>
                                    <th>AR_DENO</th>
                                    <th>AR_TIPO</th>
                                    <th>AR_PST</th>
                                    <th>AR_TIVA</th>
                                    <th>AR_FMV</th>
                                    <th>AR_REF</th>
                                    <th>AR_MOD</th>
                                    <th>AR_PRV</th>
                                    <th>AR_GRP</th>
                                    <th>AR_FAM</th>
                                    <th>AR_PTA</th>
                                    <th>AR_DTO</th>
                                    <th>AR_PCO</th>
                                    <th>AR_MAR</th>
                                    <th>AR_PVP</th>
                                    <th>AR_DSL</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_preview_xlsx">
                                <tr><td colspan="17" class="text-center text-muted">Seleccione un archivo .xlsx para previsualizar sus filas antes de importar</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">BTX: Salir</button>
                <button type="button" id="btn-b1-importar-xlsx" class="btn btn-primary" onclick="ejecutarImportacionXlsx()">
                    <i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx
                </button>
            </div>
        </div>
    </div>
</div>

@include('layouts.formulario_busqueda')

@endsection
