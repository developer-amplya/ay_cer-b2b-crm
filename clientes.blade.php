@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.archivos_menu')

<style>
    /* Adaptación visual fiel a gsPgs (export_ay_obras/03_ventanas_gspgs/ventanas/clientes.json) */
    #form-clientes .gs-panel-body {
        padding: 16px 20px;
    }
    #form-clientes .gs-row {
        margin-bottom: 10px;
    }
    #form-clientes .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-clientes .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 8px;
        font-size: 13px;
    }
    #form-clientes .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-clientes .gs-fk-group .gs-fk-code {
        width: 70px !important;
        flex: 0 0 70px;
        text-align: center;
        font-weight: 600;
    }
    #form-clientes .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
    }
    #form-clientes .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 30px;
        padding: 4px 7px;
        margin-left: 0;
    }
    #form-clientes .gs-cuadro-group {
        border: 1px solid #d6d3d1;
        border-radius: 8px;
        background: #fafaf9;
        padding: 10px 12px 6px;
        margin-bottom: 10px;
    }
    #form-clientes .gs-cuadro-title {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: #9a3412;
        margin-bottom: 6px;
        letter-spacing: 0.03em;
    }
    #form-clientes .gs-grid-card {
        border: 1px solid #e7e5e4;
        border-radius: 8px;
        background: #ffffff;
        padding: 10px 12px;
        margin-bottom: 14px;
        box-shadow: 0 1px 2px rgba(28, 25, 23, 0.04);
    }
    #form-clientes .gs-grid-title {
        font-size: 13px;
        font-weight: 700;
        color: #9a3412;
        background: #fff7ed;
        border-left: 3px solid #ea580c;
        padding: 5px 10px;
        margin-bottom: 8px;
        border-radius: 4px;
    }
    #form-clientes .gs-banner-section {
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
    #form-clientes .gs-banner-crm {
        background: #fefce8;
        color: #1c1917;
        border: 1px solid #fde047;
        font-weight: 700;
        font-size: 14px;
        text-align: center;
        padding: 6px 10px;
        border-radius: 5px;
        margin-bottom: 8px;
    }
    #form-clientes .gs-inline-field {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 6px;
        gap: 6px;
    }
    #form-clientes .gs-inline-field label {
        margin-bottom: 0;
        font-size: 12px;
        font-weight: 600;
        flex: 1 1 auto;
    }
    #form-clientes .gs-inline-field .form-control {
        width: 115px !important;
        flex: 0 0 115px;
        height: 30px;
        padding: 3px 6px;
        font-size: 12px;
    }
    #form-clientes #tabs.nav-tabs > li > a {
        padding: 9px 7px;
    }
    #form-clientes .titulo-pestanya {
        font-size: 11.5px;
    }
    #form-clientes .table-histo-meses th,
    #form-clientes .table-histo-meses td {
        padding: 3px 6px !important;
        font-size: 12px;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página (TITULO en clientes.json + CL_DENO1 a la derecha) -->
    <h2 class="page-title">
        Archivos <span class="glyphicon glyphicon-menu-right"></span> Gestión Comercial Clientes
        <span id="header_cl_deno1" style="margin-left:auto; font-size:14px; font-weight:600; color:#ea580c;"></span>
    </h2>

    <!-- Formulario principal de clientes (VR_FIJAS: ARP=clientes, IDCOD=CDCL, NBXP=TBG) -->
    <form method="POST" class="form-horizontal" id="form-clientes" data-entidad="clientes" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Pestañas (TABBOX TBG en clientes.json) -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">1. General</h3></a></li>
            <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">2. Condiciones</h3></a></li>
            <li><a href="#tab3" data-toggle="tab"><h3 class="titulo-pestanya">3. Nº Serie</h3></a></li>
            <li><a href="#tab4" data-toggle="tab"><h3 class="titulo-pestanya">4. Documentación</h3></a></li>
            <li><a href="#tab5" data-toggle="tab"><h3 class="titulo-pestanya">5. Presup/Pedidos</h3></a></li>
            <li><a href="#tab6" data-toggle="tab"><h3 class="titulo-pestanya">6. Hist. Ventas</h3></a></li>
            <li><a href="#tab7" data-toggle="tab"><h3 class="titulo-pestanya">7. Hist. Artículos</h3></a></li>
            <li><a href="#tab8" data-toggle="tab"><h3 class="titulo-pestanya">8. Obras</h3></a></li>
            <li><a href="#tab9" data-toggle="tab"><h3 class="titulo-pestanya">9. CRM</h3></a></li>
        </ul>

        <div class="tab-content clearfix">

            <!-- Barra de botones superior (P3 en clientes.json: B1..B6, BTIE, BTL, BTD, BTR, BTEXCEL, BTS) -->
            <div class="buttons-area clearfix">
                <!-- B6: Borrar -->
                <a id="teclado-borrar" class="borrar-clientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este cliente?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> <u>B</u>orrar
                </a>

                <!-- BTEXCEL: Importar Xlsx -->
                <button type="button" id="btn-cl-btexcel" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-importar-xlsx-clientes" title="Importar Clientes desde Plantilla Xlsx">
                    <i class="glyphicon glyphicon-file"></i> Importar XLSX
                </button>

                <!-- BTL: Listados -->
                <button type="button" id="btn-cl-listados" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-listados-clientes" title="Listados de Clientes">
                    <i class="glyphicon glyphicon-list-alt"></i> <u>L</u>istados
                </button>

                <!-- BTR: Calcula Riesgo -->
                <button type="button" id="btn-cl-riesgo" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-riesgo-cliente" title="Calcula Riesgo / Crédito Actual del Cliente">
                    <i class="glyphicon glyphicon-scale"></i> <u>R</u>iesgo
                </button>

                <!-- BTD: Duplicar -->
                <button type="button" id="btn-cl-duplicar" class="btn btn-custom btn-custom-blue" title="Duplica Registro de Cliente">
                    <i class="glyphicon glyphicon-duplicate"></i> <u>D</u>uplicar
                </button>

                <!-- BTIE: Web -->
                <button type="button" id="btn-cl-web" class="btn btn-custom btn-custom-blue" title="Conecta con Página Web de Cliente si Existe">
                    <i class="glyphicon glyphicon-globe"></i> Web
                </button>

                <!-- BTS: Buscar -->
                <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Clientes" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO,CL_CIF,CL_POB,CL_EMA,CL_TEL" data-campos-cabecera="Código, Denominación, CIF/DNI, Población, E-mail, Teléfonos">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </button>

                <!-- B4: Nuevo -->
                <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="clientes">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- B5: Guardar -->
                <button type="submit" id="teclado-guardar" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="clientes">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>

                <!-- Ayuda -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6">
                    <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </a>
            </div>

            @include('errors.errors')
            @include('errors.errors-and-messages')

            <!-- =================================================================
                 PESTAÑA 1: GENERAL (PN11 en clientes.json)
                 ================================================================= -->
            <div id="tab1" class="tab-pane fade in active gs-panel-body">

                <!-- Campos ocultos o fuera de pantalla en PN11 -->
                <input type="hidden" id="CL_SAC" name="CL_SAC" value="{{ old('CL_SAC') }}">
                <input type="hidden" id="CL_SSA" name="CL_SSA" value="{{ old('CL_SSA') }}">
                <input type="hidden" id="CL_ZONA" name="CL_ZONA" value="{{ old('CL_ZONA') }}">
                <input type="hidden" id="CL_TIPO" name="CL_TIPO" value="{{ old('CL_TIPO') }}">
                <input type="hidden" id="CL_VFCDPA" name="CL_VFCDPA" value="{{ old('CL_VFCDPA') }}">
                <input type="hidden" id="CL_SJP" name="CL_SJP" value="{{ old('CL_SJP', 0) }}">
                <input type="hidden" id="CL_CRCJ" name="CL_CRCJ" value="{{ old('CL_CRCJ', 0) }}">

                <!-- FILA 1 (y=1.22): CDCL (id), CL_DENO, CL_NOM -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="id">Código:</label>
                        <input type="text" id="id" name="id" maxlength="5" class="form-control" value="{{ old('id') }}" readonly="readonly">
                    </div>

                    <div class="col-sm-6 gs-field">
                        <label for="CL_DENO" style="color:#be123c;"><span class="asterisco">(*)</span> Denominación Cliente:</label>
                        <input type="text" id="CL_DENO" name="CL_DENO" maxlength="50" required="required" class="form-control" value="{{ old('CL_DENO') }}" style="font-weight:600;">
                    </div>

                    <div class="col-sm-4 gs-field">
                        <label for="CL_NOM">Nombre Comercial:</label>
                        <input type="text" id="CL_NOM" name="CL_NOM" maxlength="35" class="form-control" value="{{ old('CL_NOM') }}">
                    </div>
                </div>

                <!-- FILA 2 (y=3.5): CL_DOM, CL_CDP, CL_POB, CL_PROV, CL_CDPA + CL_PAIS, CL_WEB -->
                <div class="row gs-row">
                    <div class="col-sm-3 gs-field">
                        <label for="CL_DOM">Domicilio:</label>
                        <input type="text" id="CL_DOM" name="CL_DOM" maxlength="50" class="form-control" value="{{ old('CL_DOM') }}">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_CDP">Cod Postal:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="CL_CDP" name="CL_CDP" maxlength="5" class="form-control" value="{{ old('CL_CDP') }}">
                            <button type="button" aria-labelledby="CL_CDP" class="in-form-btn buscar-clave-ajena" title="Buscar Código Postal" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_POB"><span class="asterisco">(*)</span> Población:</label>
                        <input type="text" id="CL_POB" name="CL_POB" maxlength="20" class="form-control" value="{{ old('CL_POB') }}">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_PROV"><span class="asterisco">(*)</span> Provincia:</label>
                        <input type="text" id="CL_PROV" name="CL_PROV" maxlength="20" class="form-control" value="{{ old('CL_PROV') }}">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_PAIS"><span class="asterisco">(*)</span> País:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="CL_CDPA" name="CL_CDPA" maxlength="2" class="form-control" style="width:44px !important; flex:0 0 44px; text-align:center;" value="{{ old('CL_CDPA') }}" placeholder="ES">
                            <input type="text" aria-labelledby="CL_CDPA" id="CL_PAIS" name="CL_PAIS" class="form-control gs-fk-deno" value="{{ old('CL_PAIS', old('PA_PAIS')) }}" placeholder="Nombre País">
                            <button type="button" aria-labelledby="CL_CDPA" class="in-form-btn buscar-clave-ajena" title="Buscar País" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="paises" data-campos-mostrar="id,PA_PAIS" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre País">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-1 gs-field">
                        <label for="CL_WEB">Web Gral:</label>
                        <input type="text" id="CL_WEB" name="CL_WEB" maxlength="40" class="form-control" value="{{ old('CL_WEB') }}">
                    </div>
                </div>

                <!-- FILA 3 (y=5.78): CL_TEL, CL_FAX, CL_VFTPF, CL_VFIDT, CL_CIF, CL_EMA -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="CL_TEL"><span class="asterisco">(*)</span> Teléfono Móvil:</label>
                        <input type="text" id="CL_TEL" name="CL_TEL" maxlength="100" class="form-control" value="{{ old('CL_TEL') }}">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_FAX">Fax:</label>
                        <input type="text" id="CL_FAX" name="CL_FAX" maxlength="15" class="form-control" value="{{ old('CL_FAX') }}">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_VFTPF">Tipo Fra. Veri*Factu:</label>
                        <select id="CL_VFTPF" name="CL_VFTPF" class="form-control">
                            <option value="">--</option>
                            <option value="F1" {{ old('CL_VFTPF') == 'F1' ? 'selected' : '' }}>F1 - Factura</option>
                            <option value="F2" {{ old('CL_VFTPF') == 'F2' ? 'selected' : '' }}>F2 - Simplificada</option>
                            <option value="R1" {{ old('CL_VFTPF') == 'R1' ? 'selected' : '' }}>R1 - Rectificativa</option>
                        </select>
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_VFIDT">ID Type:</label>
                        <select id="CL_VFIDT" name="CL_VFIDT" class="form-control">
                            <option value="">NIF Español</option>
                            <option value="02" {{ old('CL_VFIDT') == '02' ? 'selected' : '' }}>02 - NIF-IVA intracomunitario</option>
                            <option value="03" {{ old('CL_VFIDT') == '03' ? 'selected' : '' }}>03 - Pasaporte</option>
                            <option value="04" {{ old('CL_VFIDT') == '04' ? 'selected' : '' }}>04 - Doc. oficial país residencia</option>
                            <option value="05" {{ old('CL_VFIDT') == '05' ? 'selected' : '' }}>05 - Certificado Residencia</option>
                            <option value="06" {{ old('CL_VFIDT') == '06' ? 'selected' : '' }}>06 - Otro documento</option>
                            <option value="07" {{ old('CL_VFIDT') == '07' ? 'selected' : '' }}>07 - NIF no censado AEAT</option>
                        </select>
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_CIF">CIF/DNI/ID:</label>
                        <input type="text" id="CL_CIF" name="CL_CIF" maxlength="10" class="form-control" value="{{ old('CL_CIF') }}">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_EMA">Email Gral:</label>
                        <input type="text" id="CL_EMA" name="CL_EMA" maxlength="100" class="form-control" value="{{ old('CL_EMA') }}">
                    </div>
                </div>

                <!-- FILA 4 (y=8..12): Cuadros CU1 (Actividad Cliente/Futuro Cliente y Origen del Contacto) -->
                <div class="row gs-row">
                    <!-- Cuadro 1: Actividad Cliente/Futuro Cliente (x=0, y=8, w=21) -->
                    <div class="col-sm-4">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">Actividad Cliente / Futuro Cliente</div>
                            <div class="gs-field">
                                <label for="CL_ACT_DENO">Cd.Act. / Denominación Actividad:</label>
                                <div class="gs-fk-group">
                                    <input type="text" id="CL_ACT" name="CL_ACT" maxlength="3" class="form-control gs-fk-code" value="{{ old('CL_ACT') }}">
                                    <input type="text" aria-labelledby="CL_ACT" id="CL_ACT_DENO" name="CL_ACT_DENO" class="form-control gs-fk-deno" value="{{ old('CL_ACT_DENO') }}" readonly="readonly" placeholder="Denominación Actividad">
                                    <button type="button" aria-labelledby="CL_ACT" class="in-form-btn buscar-clave-ajena" title="Buscar Actividad" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="actividad-cli" data-campos-mostrar="id,ATC_DENO" data-campos-cabecera="Código, Actividad" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                    <button type="button" aria-labelledby="CL_ACT" class="in-form-btn btn-borrar-campo" title="Quitar actividad" data-entidad="actividad-cli">
                                        <i class="glyphicon glyphicon-minus-sign"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cuadro 2: Origen del Contacto (x=21.5, y=8, w=46) -->
                    <div class="col-sm-8">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">Origen del Contacto</div>
                            <div class="row">
                                <div class="col-sm-5 gs-field">
                                    <label for="CL_ORI_DENO">Cd.Or. / Origen Contacto Cliente:</label>
                                    <div class="gs-fk-group">
                                        <input type="text" id="CL_ORI" name="CL_ORI" maxlength="3" class="form-control gs-fk-code" value="{{ old('CL_ORI') }}">
                                        <input type="text" aria-labelledby="CL_ORI" id="CL_ORI_DENO" name="CL_ORI_DENO" class="form-control gs-fk-deno" value="{{ old('CL_ORI_DENO') }}" readonly="readonly" placeholder="Origen Contacto">
                                        <button type="button" aria-labelledby="CL_ORI" class="in-form-btn buscar-clave-ajena" title="Buscar Origen Contacto" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="origen-cli" data-campos-mostrar="id,ORC_DENO" data-campos-cabecera="Código, Origen Contacto" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                        <button type="button" aria-labelledby="CL_ORI" class="in-form-btn btn-borrar-campo" title="Quitar origen" data-entidad="origen-cli">
                                            <i class="glyphicon glyphicon-minus-sign"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-sm-2 gs-field">
                                    <label for="CL_TPOR">Tp.Or.:</label>
                                    <select id="CL_TPOR" name="CL_TPOR" class="form-control" title="N-Ninguno | C-Cliente | F-Futuro Cliente | P-Proveedor">
                                        <option value="N" {{ old('CL_TPOR', 'N') == 'N' ? 'selected' : '' }}>N - Ninguno</option>
                                        <option value="C" {{ old('CL_TPOR') == 'C' ? 'selected' : '' }}>C - Cliente</option>
                                        <option value="F" {{ old('CL_TPOR') == 'F' ? 'selected' : '' }}>F - Futuro Cli.</option>
                                        <option value="P" {{ old('CL_TPOR') == 'P' ? 'selected' : '' }}>P - Proveedor</option>
                                    </select>
                                </div>

                                <div class="col-sm-5 gs-field">
                                    <label for="NM_DENO">Cd. F/C / Denominación Origen:</label>
                                    <div class="gs-fk-group">
                                        <input type="text" id="CL_NMOR" name="CL_NMOR" maxlength="5" class="form-control gs-fk-code" value="{{ old('CL_NMOR') }}">
                                        <input type="text" id="NM_DENO" name="NM_DENO" class="form-control gs-fk-deno" value="{{ old('NM_DENO') }}" readonly="readonly" placeholder="Denominación">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Línea divisoria LN0 (y=12.5) -->
                <hr style="border-top: 2px solid #e7e5e4; margin: 6px 0 10px;">

                <!-- FILA 5 (y=14.33..17): CL_OBS (izquierda), CL_VEN y CL_FPAG (centro), CL_VFCID (derecha) -->
                <div class="row gs-row">
                    <div class="col-sm-5 gs-field">
                        <label for="CL_OBS">Observaciones:</label>
                        <textarea id="CL_OBS" name="CL_OBS" rows="4" class="form-control" style="height:auto;">{{ old('CL_OBS') }}</textarea>
                    </div>

                    <div class="col-sm-5">
                        <!-- CL_VEN + VD_DENO (y=14.33) -->
                        <div class="gs-field" style="margin-bottom:8px;">
                            <label for="VD_DENO">Cod. Cap / Nombre Captador - Vendedor:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CL_VEN" name="CL_VEN" maxlength="2" class="form-control gs-fk-code" value="{{ old('CL_VEN') }}" readonly="readonly">
                                <input type="text" aria-labelledby="CL_VEN" id="VD_DENO" name="VD_DENO" class="form-control gs-fk-deno" value="{{ old('VD_DENO') }}" readonly="readonly" placeholder="Nombre Captador / Vendedor">
                                <button type="button" aria-labelledby="CL_VEN" class="in-form-btn buscar-clave-ajena" title="Buscar Captador / Vendedor" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_POB,VD_EMA,VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="CL_VEN" class="in-form-btn crear-clave-ajena" title="Abrir ficha de Vendedores" data-entidad="vendedores" data-formulario="form-clientes" data-clave-ajena="CL_VEN">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="CL_VEN" class="in-form-btn btn-borrar-campo" title="Quitar vendedor" data-entidad="vendedores">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>

                        <!-- CL_FPAG + FP_DENO (y=17) -->
                        <div class="gs-field">
                            <label for="FP_DENO">F. Pago / Descripción Forma Pago:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="CL_FPAG" name="CL_FPAG" maxlength="2" class="form-control gs-fk-code" value="{{ old('CL_FPAG') }}" readonly="readonly">
                                <input type="text" aria-labelledby="CL_FPAG" id="FP_DENO" name="FP_DENO" class="form-control gs-fk-deno" value="{{ old('FP_DENO') }}" readonly="readonly" placeholder="Descripción Forma de Cobro">
                                <button type="button" aria-labelledby="CL_FPAG" class="in-form-btn buscar-clave-ajena" title="Buscar Forma de Pago" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO,FP_NVT,FP_CART,FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="CL_FPAG" class="in-form-btn crear-clave-ajena" title="Abrir ficha de Formas de Pago" data-entidad="fpago" data-formulario="form-clientes" data-clave-ajena="CL_FPAG">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="CL_FPAG" class="in-form-btn btn-borrar-campo" title="Quitar forma de pago" data-entidad="fpago">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_VFCID">Clave ID:</label>
                        <input type="text" id="CL_VFCID" name="CL_VFCID" class="form-control" value="{{ old('CL_VFCID') }}" readonly="readonly">
                    </div>
                </div>

                <!-- FILA 6 (y=20.5): GRID CL_CAR (Contactos y Cargos — 6 subcolumnas en Dcts: Nombre, Departamento, Cargo, Teléfono, Fax, E-mail) -->
                <div class="row gs-row" style="margin-top:8px;">
                    <div class="col-sm-12">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Contactos y Cargos (<code>CL_CAR</code>)</div>
                            <input type="hidden" id="CL_CAR_" name="CL_CAR_" class="form-control" value="{{ old('CL_CAR_') }}">
                            <input type="hidden" id="CL_CAR" name="CL_CAR" class="form-control" value="{{ old('CL_CAR') }}" data-tabla="tabla_cl_car">
                            <table class="table" id="form_cl_car" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input aria-labelledby="form_cl_car" type="text" id="id_nomcargo" name="id_nomcargo" value="" maxlength="50" placeholder="Nombre" data-requerido="required"></td>
                                        <td><input aria-labelledby="form_cl_car" type="text" id="id_depcargo" name="id_depcargo" value="" maxlength="30" placeholder="Departamento"></td>
                                        <td><input aria-labelledby="form_cl_car" type="text" id="id_cargo" name="id_cargo" value="" maxlength="20" placeholder="Cargo"></td>
                                        <td><input aria-labelledby="form_cl_car" type="text" id="id_telcargo" name="id_telcargo" value="" maxlength="18" placeholder="Teléfono"></td>
                                        <td><input aria-labelledby="form_cl_car" type="text" id="id_faxcargo" name="id_faxcargo" value="" maxlength="18" placeholder="Fax"></td>
                                        <td><input aria-labelledby="form_cl_car" type="text" id="id_mailcargo" name="id_mailcargo" value="" maxlength="50" placeholder="E-mail"></td>
                                        <td><button aria-labelledby="form_cl_car" type="button" class="in-form-btn datagrid-add" title="Añadir/actualizar contacto" data-form="form_cl_car" data-tabla="tabla_cl_car"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button aria-labelledby="form_cl_car" type="button" class="in-form-btn datagrid-rem" title="Eliminar contacto seleccionado" data-form="form_cl_car" data-tabla="tabla_cl_car"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_cl_car" class="datagrid" data-form="form_cl_car" data-campo-rel="CL_CAR" data-cols-nograbables="" data-cols-novisibles="">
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
                    </div>
                </div>

                <!-- Grid oculto de preservación de Delegaciones (CL_DEL en x=100, y=100 en clientes.json) -->
                <div style="display:none;">
                    <input type="hidden" id="CL_DEL_" name="CL_DEL_" class="form-control" value="{{ old('CL_DEL_') }}">
                    <input type="hidden" id="CL_DEL" name="CL_DEL" class="form-control" value="{{ old('CL_DEL') }}" data-tabla="tabla_cl_del">
                    <table class="table" id="form_cl_del">
                        <tbody>
                            <tr data-tipo="form">
                                <td><input type="text" id="id_nomdel" value=""></td>
                                <td><input type="text" id="id_teldel" value=""></td>
                                <td><input type="text" id="id_faxdel" value=""></td>
                                <td><input type="text" id="id_maildel" value=""></td>
                                <td><input type="text" id="id_condel" value=""></td>
                                <td><input type="text" id="id_domdel" value=""></td>
                                <td><input type="text" id="id_pobdel" value=""></td>
                                <td><input type="text" id="id_cpdel" value=""></td>
                                <td><input type="text" id="id_provdel" value=""></td>
                                <td><input type="text" id="id_paisdel" value=""></td>
                            </tr>
                        </tbody>
                    </table>
                    <table id="tabla_cl_del" class="datagrid" data-form="form_cl_del" data-campo-rel="CL_DEL" data-cols-nograbables="" data-cols-novisibles="">
                        <thead>
                            <tr><th>Nombre</th><th>Teléfono</th><th>Fax</th><th>E-mail</th><th>Contacto</th><th>Domicilio</th><th>Población</th><th>Cod/p</th><th>Provincia</th><th>País</th></tr>
                        </thead>
                        <tbody class="tbody-grids"></tbody>
                    </table>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 2: CONDICIONES (PN12 en clientes.json)
                 ================================================================= -->
            <div id="tab2" class="tab-pane fade gs-panel-body">

                <!-- FILA 1 (y=3): CL_CCF, CL_CCE, CL_TARI + TP_DENO, CL_TPIVA + TIVA, CL_LMC, CL_CRA -->
                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="CL_CCF">Cta.Contable Facturas:</label>
                        <input type="text" id="CL_CCF" name="CL_CCF" maxlength="10" class="form-control" value="{{ old('CL_CCF') }}">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_CCE">Cta.Contable Efectos:</label>
                        <input type="text" id="CL_CCE" name="CL_CCE" maxlength="10" class="form-control" value="{{ old('CL_CCE') }}">
                    </div>

                    <div class="col-sm-3 gs-field">
                        <label for="TP_DENO">Tarifa / Nombre Tarifa Especial:</label>
                        <div class="gs-fk-group">
                            <input type="text" id="CL_TARI" name="CL_TARI" maxlength="1" class="form-control" style="width:45px !important; flex:0 0 45px; text-align:center;" value="{{ old('CL_TARI') }}" readonly="readonly">
                            <input type="text" aria-labelledby="CL_TARI" id="TP_DENO" name="TP_DENO" class="form-control gs-fk-deno" value="{{ old('TP_DENO') }}" readonly="readonly" placeholder="Nombre Tarifa">
                            <button type="button" aria-labelledby="CL_TARI" class="in-form-btn buscar-clave-ajena" title="Buscar Tarifa" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO" data-campos-clave-ajena="" data-campos-cabecera="Tarifa, Nombre Tarifa">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="CL_TARI" class="in-form-btn btn-borrar-campo" title="Quitar tarifa" data-entidad="tarifas">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_TPIVA">Tipo IVA:</label>
                        <select id="CL_TPIVA" name="CL_TPIVA" class="form-control">
                            <option value="0" {{ old('CL_TPIVA', '0') == '0' ? 'selected' : '' }}>0 - Depende Producto</option>
                            <option value="1" {{ old('CL_TPIVA') == '1' ? 'selected' : '' }}>1 - Equivalencia</option>
                            <option value="2" {{ old('CL_TPIVA') == '2' ? 'selected' : '' }}>2 - Exento (0%)</option>
                            <option value="3" {{ old('CL_TPIVA') == '3' ? 'selected' : '' }}>3 - Siempre Normal (21%)</option>
                            <option value="4" {{ old('CL_TPIVA') == '4' ? 'selected' : '' }}>4 - Siempre Reducido (10%)</option>
                            <option value="5" {{ old('CL_TPIVA') == '5' ? 'selected' : '' }}>5 - Intracomunitario</option>
                            <option value="6" {{ old('CL_TPIVA') == '6' ? 'selected' : '' }}>6 - Extracomunitario</option>
                            <option value="7" {{ old('CL_TPIVA') == '7' ? 'selected' : '' }}>7 - Siempre Super-Red. (4%)</option>
                            <option value="8" {{ old('CL_TPIVA') == '8' ? 'selected' : '' }}>8 - IGIC Normal (7%)</option>
                            <option value="9" {{ old('CL_TPIVA') == '9' ? 'selected' : '' }}>9 - IGIC Reducido (3%)</option>
                            <option value="10" {{ old('CL_TPIVA') == '10' ? 'selected' : '' }}>10 - Especial</option>
                        </select>
                    </div>

                    <div class="col-sm-1 gs-field">
                        <label for="CL_LMC">Límite Crédito:</label>
                        <input type="number" step="0.01" id="CL_LMC" name="CL_LMC" class="form-control" value="{{ old('CL_LMC', 0) }}">
                    </div>

                    <div class="col-sm-2 gs-field">
                        <label for="CL_CRA">Crédito Actual:</label>
                        <input type="number" step="0.01" id="CL_CRA" name="CL_CRA" class="form-control" value="{{ old('CL_CRA', 0) }}" readonly="readonly">
                    </div>
                </div>

                <!-- BLOQUE MEDIO (y=6..13): Opciones de facturación a la izquierda (x=10 y x=22) + Descuentos, Cuenta Bancaria y Fechas a la derecha (x=25.75..57) -->
                <div class="row gs-row">
                    <!-- Izquierda (x=10 y x=22): Campos con etiqueta inline ':' -->
                    <div class="col-sm-5">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">Parámetros de Facturación y Vencimientos</div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="gs-inline-field">
                                        <label for="CL_BLQ">Bloqueado?:</label>
                                        <select id="CL_BLQ" name="CL_BLQ" class="form-control">
                                            <option value="">No</option>
                                            <option value="S" {{ old('CL_BLQ') == 'S' ? 'selected' : '' }}>S - Bloqueado</option>
                                        </select>
                                    </div>
                                    <div class="gs-inline-field">
                                        <label for="CL_IVAI">IVA Incluido?:</label>
                                        <select id="CL_IVAI" name="CL_IVAI" class="form-control">
                                            <option value="">No</option>
                                            <option value="S" {{ old('CL_IVAI') == 'S' ? 'selected' : '' }}>S - IVA Incluido</option>
                                        </select>
                                    </div>
                                    <div class="gs-inline-field">
                                        <label for="CL_VLAL">Valorar Albarán?:</label>
                                        <select id="CL_VLAL" name="CL_VLAL" class="form-control">
                                            <option value="">Sí</option>
                                            <option value="N" {{ old('CL_VLAL') == 'N' ? 'selected' : '' }}>N - No valorar</option>
                                        </select>
                                    </div>
                                    <div class="gs-inline-field">
                                        <label for="CL_PRFR">Periodo Fact.:</label>
                                        <input type="text" id="CL_PRFR" name="CL_PRFR" maxlength="1" class="form-control" value="{{ old('CL_PRFR') }}" placeholder="M, Q, S...">
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="gs-inline-field">
                                        <label for="CL_TPFR">Tipo Impreso Fra:</label>
                                        <select id="CL_TPFR" name="CL_TPFR" class="form-control">
                                            <option value="0" {{ old('CL_TPFR', '0') == '0' ? 'selected' : '' }}>0 - Por albaranes</option>
                                            <option value="1" {{ old('CL_TPFR') == '1' ? 'selected' : '' }}>1 - Por artículos</option>
                                            <option value="2" {{ old('CL_TPFR') == '2' ? 'selected' : '' }}>2 - Resumida</option>
                                        </select>
                                    </div>
                                    <div class="gs-inline-field">
                                        <label for="CL_CPFR">Nº Copias Fra:</label>
                                        <input type="number" id="CL_CPFR" name="CL_CPFR" min="0" max="9" class="form-control" value="{{ old('CL_CPFR', 1) }}">
                                    </div>
                                    <div class="gs-inline-field">
                                        <label for="CL_VT1">Día Vto. 1º:</label>
                                        <input type="number" id="CL_VT1" name="CL_VT1" min="0" max="31" class="form-control" value="{{ old('CL_VT1', 0) }}">
                                    </div>
                                    <div class="gs-inline-field">
                                        <label for="CL_VT2">Día Vto. 2º:</label>
                                        <input type="number" id="CL_VT2" name="CL_VT2" min="0" max="31" class="form-control" value="{{ old('CL_VT2', 0) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Derecha (x=25.75..57): Descuentos, IBAN/CCC y Fechas -->
                    <div class="col-sm-7">
                        <!-- Subfila y=6: CL_DTO, CL_DTPP, CL_SWI -->
                        <div class="row gs-row">
                            <div class="col-sm-4 gs-field">
                                <label for="CL_DTO">% Dto. General:</label>
                                <input type="number" step="0.01" id="CL_DTO" name="CL_DTO" class="form-control" value="{{ old('CL_DTO', 0) }}">
                            </div>
                            <div class="col-sm-4 gs-field">
                                <label for="CL_DTPP">% Dto. Pronto Pago:</label>
                                <input type="number" step="0.01" id="CL_DTPP" name="CL_DTPP" class="form-control" value="{{ old('CL_DTPP', 0) }}">
                            </div>
                            <div class="col-sm-4 gs-field">
                                <label for="CL_SWI">Swift Banco:</label>
                                <input type="text" id="CL_SWI" name="CL_SWI" maxlength="16" class="form-control" value="{{ old('CL_SWI') }}">
                            </div>
                        </div>

                        <!-- Subfila y=8.83: CL_IBAN, CL_BAN, CL_BAG, CL_BDC, CL_BCU + Copiar/Pegar IBAN -->
                        <div class="row gs-row">
                            <div class="col-sm-2 gs-field">
                                <label for="CL_IBAN">IBAN:</label>
                                <input type="text" id="CL_IBAN" name="CL_IBAN" maxlength="4" class="form-control" value="{{ old('CL_IBAN') }}" placeholder="ES00">
                            </div>
                            <div class="col-sm-2 gs-field">
                                <label for="CL_BAN">Banco:</label>
                                <input type="text" id="CL_BAN" name="CL_BAN" maxlength="4" class="form-control" value="{{ old('CL_BAN') }}" placeholder="0000">
                            </div>
                            <div class="col-sm-2 gs-field">
                                <label for="CL_BAG">Agencia:</label>
                                <input type="text" id="CL_BAG" name="CL_BAG" maxlength="4" class="form-control" value="{{ old('CL_BAG') }}" placeholder="0000">
                            </div>
                            <div class="col-sm-1 gs-field">
                                <label for="CL_BDC">DC:</label>
                                <input type="text" id="CL_BDC" name="CL_BDC" maxlength="2" class="form-control" value="{{ old('CL_BDC') }}" placeholder="00">
                            </div>
                            <div class="col-sm-3 gs-field">
                                <label for="CL_BCU">Cuenta Banco:</label>
                                <input type="text" id="CL_BCU" name="CL_BCU" maxlength="10" class="form-control" value="{{ old('CL_BCU') }}" placeholder="0000000000">
                            </div>
                            <div class="col-sm-2 gs-field" style="padding-top:19px;">
                                <div class="btn-group btn-group-xs">
                                    <button type="button" class="btn btn-default" onclick="copiarIbanCompleto()" title="Copiar IBAN completo (24 dígitos)"><i class="glyphicon glyphicon-copy"></i></button>
                                    <button type="button" class="btn btn-default" onclick="pegarIbanCompleto()" title="Pegar IBAN de 24 dígitos"><i class="glyphicon glyphicon-paste"></i></button>
                                </div>
                            </div>
                        </div>

                        <!-- Subfila y=11.39: CL_ORC, CL_FCR, CL_FUV -->
                        <div class="row gs-row">
                            <div class="col-sm-4 gs-field">
                                <label for="CL_ORC">Orden Carga:</label>
                                <input type="number" id="CL_ORC" name="CL_ORC" class="form-control" value="{{ old('CL_ORC', 0) }}">
                            </div>
                            <div class="col-sm-4 gs-field">
                                <label for="CL_FCR">Fecha Creación:</label>
                                <input type="text" id="CL_FCR" name="CL_FCR" class="form-control" value="{{ old('CL_FCR') }}" readonly="readonly">
                            </div>
                            <div class="col-sm-4 gs-field">
                                <label for="CL_FUV">Fecha Ult. Venta:</label>
                                <input type="text" id="CL_FUV" name="CL_FUV" class="form-control" value="{{ old('CL_FUV') }}" readonly="readonly">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE INFERIOR (y=14..25): Claves ajenas a la izquierda (CL_TRS, CL_CCEN, CL_CFAC, CL_CCL) + Grids CL_DTF y CL_PVES a la derecha -->
                <div class="row gs-row" style="margin-top:8px;">
                    <!-- Izquierda (x=4p..26): Transportista, Cliente Central, Cliente Facturación, Cliente Matriz -->
                    <div class="col-sm-5">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">Transportista y Vinculación de Clientes</div>

                            <!-- Transportista (CL_TRS -> proveedores) -->
                            <div class="gs-field" style="margin-bottom:8px;">
                                <label for="CL_TRS_DENO">Transp. / Nombre Transportista:</label>
                                <div class="gs-fk-group">
                                    <input type="text" id="CL_TRS" name="CL_TRS" maxlength="5" class="form-control gs-fk-code" value="{{ old('CL_TRS') }}" readonly="readonly">
                                    <input type="text" aria-labelledby="CL_TRS" id="CL_TRS_DENO" name="CL_TRS_DENO" class="form-control gs-fk-deno" value="{{ old('CL_TRS_DENO') }}" readonly="readonly" placeholder="Nombre Transportista">
                                    <button type="button" aria-labelledby="CL_TRS" class="in-form-btn buscar-clave-ajena" title="Buscar Transportista" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO,PR_DOM,PR_POB,PR_EMA,PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                    <button type="button" aria-labelledby="CL_TRS" class="in-form-btn btn-borrar-campo" title="Quitar transportista" data-entidad="proveedores">
                                        <i class="glyphicon glyphicon-minus-sign"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Cliente Central (CL_CCEN -> clientes) -->
                            <div class="gs-field" style="margin-bottom:8px;">
                                <label for="CL_CCEN_DENO">Cl.Central / Nombre Cliente Central:</label>
                                <div class="gs-fk-group">
                                    <input type="text" id="CL_CCEN" name="CL_CCEN" maxlength="5" class="form-control gs-fk-code" value="{{ old('CL_CCEN') }}">
                                    <input type="text" aria-labelledby="CL_CCEN" id="CL_CCEN_DENO" name="CL_CCEN_DENO" class="form-control gs-fk-deno" value="{{ old('CL_CCEN_DENO') }}" readonly="readonly" placeholder="Nombre Cliente Central">
                                    <button type="button" aria-labelledby="CL_CCEN" class="in-form-btn buscar-clave-ajena" title="Buscar Cliente Central" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-entidad-e="cl_ccen" data-campos-mostrar="id,CL_DENO,CL_POB,CL_TEL" data-campos-cabecera="Código, Denominación, Población, Teléfono" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Cliente Facturación (CL_CFAC -> clientes) -->
                            <div class="gs-field" style="margin-bottom:8px;">
                                <label for="CL_CFAC_DENO">Cl. Factur / Nombre Cliente Facturación:</label>
                                <div class="gs-fk-group">
                                    <input type="text" id="CL_CFAC" name="CL_CFAC" maxlength="5" class="form-control gs-fk-code" value="{{ old('CL_CFAC') }}">
                                    <input type="text" aria-labelledby="CL_CFAC" id="CL_CFAC_DENO" name="CL_CFAC_DENO" class="form-control gs-fk-deno" value="{{ old('CL_CFAC_DENO') }}" readonly="readonly" placeholder="Nombre Cliente Facturación">
                                    <button type="button" aria-labelledby="CL_CFAC" class="in-form-btn buscar-clave-ajena" title="Buscar Cliente Facturación" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-entidad-e="cl_cfac" data-campos-mostrar="id,CL_DENO,CL_POB,CL_TEL" data-campos-cabecera="Código, Denominación, Población, Teléfono" data-campos-clave-ajena="">
                                        <i class="glyphicon glyphicon-search"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Cliente Matriz (CL_CCL -> clientes, readonly) -->
                            <div class="gs-field">
                                <label for="CL_CCL_DENO">Cli Matriz / Denominación Cliente:</label>
                                <div class="gs-fk-group">
                                    <input type="text" id="CL_CCL" name="CL_CCL" maxlength="5" class="form-control gs-fk-code" value="{{ old('CL_CCL') }}" readonly="readonly">
                                    <input type="text" id="CL_CCL_DENO" name="CL_CCL_DENO" class="form-control gs-fk-deno" value="{{ old('CL_CCL_DENO') }}" readonly="readonly" placeholder="Denominación Cliente Matriz">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Derecha (x=29, w=38): Grids CL_DTF (y=14) y CL_PVES (y=21) -->
                    <div class="col-sm-7">
                        <!-- GRID CL_DTF: Descuentos especiales por Familias -->
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Descuentos especiales por Familias (<code>CL_DTF</code>)</div>
                            <input type="hidden" id="CL_DTF_" name="CL_DTF_" class="form-control" value="{{ old('CL_DTF_') }}">
                            <input type="hidden" id="CL_DTF" name="CL_DTF" class="form-control" value="{{ old('CL_DTF') }}" data-tabla="tabla_cl_dtf">
                            <table class="table" id="form_cl_dtf" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input type="text" aria-labelledby="form_cl_dtf" id="id_cdfam" name="id_cdfam" value="" placeholder="Familia" data-requerido="required" readonly="readonly"></td>
                                        <td>
                                            <button type="button" aria-labelledby="form_cl_dtf" class="in-form-btn buscar-clave-ajena" title="Buscar Familia" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Familia, Nombre Familia">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input type="text" aria-labelledby="form_cl_dtf" id="id_famdeno" name="id_famdeno" value="" placeholder="Nombre de Familia" readonly="readonly"></td>
                                        <td><input type="number" aria-labelledby="form_cl_dtf" id="id_famdto" name="id_famdto" value="" step="0.01" placeholder="%Dto"></td>
                                        <td><button type="button" aria-labelledby="form_cl_dtf" class="in-form-btn datagrid-add" title="Añadir/actualizar fila" data-form="form_cl_dtf" data-tabla="tabla_cl_dtf"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button type="button" aria-labelledby="form_cl_dtf" class="in-form-btn datagrid-rem" title="Eliminar fila seleccionada" data-form="form_cl_dtf" data-tabla="tabla_cl_dtf"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_cl_dtf" class="datagrid" data-form="form_cl_dtf" data-campo-rel="CL_DTF" data-cols-nograbables="1" data-cols-novisibles="">
                                <thead>
                                    <tr>
                                        <th>Familia</th>
                                        <th>Nombre de Familia</th>
                                        <th>%Dto</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                            </table>
                        </div>

                        <!-- GRID CL_PVES: Precios Especiales de Determinados Productos -->
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Precios Especiales de Determinados Productos (<code>CL_PVES</code>)</div>
                            <input type="hidden" id="CL_PVES_" name="CL_PVES_" class="form-control" value="{{ old('CL_PVES_') }}">
                            <input type="hidden" id="CL_PVES" name="CL_PVES" class="form-control" value="{{ old('CL_PVES') }}" data-tabla="tabla_cl_pves">
                            <table class="table" id="form_cl_pves" style="margin-bottom:6px;">
                                <tbody>
                                    <tr data-tipo="form">
                                        <td><input type="text" aria-labelledby="form_cl_pves" id="id_ar" name="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                        <td>
                                            <button type="button" aria-labelledby="form_cl_pves" class="in-form-btn buscar-clave-ajena" title="Buscar Artículo" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO,AR_REF,AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Referencia, PVP" data-campos-clave-ajena="">
                                                <i class="glyphicon glyphicon-search"></i>
                                            </button>
                                        </td>
                                        <td><input type="text" aria-labelledby="form_cl_pves" id="id_ardeno" name="id_ardeno" value="" placeholder="Nombre de Artículo" readonly="readonly"></td>
                                        <td><input type="number" aria-labelledby="form_cl_pves" id="id_ardto" name="id_ardto" value="" step="0.01" placeholder="%Dto"></td>
                                        <td><input type="number" aria-labelledby="form_cl_pves" id="id_arpvp" name="id_arpvp" value="" step="0.01" placeholder="PVP"></td>
                                        <td><button type="button" aria-labelledby="form_cl_pves" class="in-form-btn datagrid-add" title="Añadir/actualizar fila" data-form="form_cl_pves" data-tabla="tabla_cl_pves"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                        <td><button type="button" aria-labelledby="form_cl_pves" class="in-form-btn datagrid-rem" title="Eliminar fila seleccionada" data-form="form_cl_pves" data-tabla="tabla_cl_pves"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>

                            <table id="tabla_cl_pves" class="datagrid" data-form="form_cl_pves" data-campo-rel="CL_PVES" data-cols-nograbables="1" data-cols-novisibles="">
                                <thead>
                                    <tr>
                                        <th>Artículo</th>
                                        <th>Nombre de Artículo</th>
                                        <th>%Dto</th>
                                        <th>PVP</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody-grids"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 3: Nº SERIE (PN13 en clientes.json)
                 ================================================================= -->
            <div id="tab3" class="tab-pane fade gs-panel-body">
                <!-- T12 + GRID CL_NSER (Máquinas Internas) -->
                <div class="gs-grid-card">
                    <div class="gs-grid-title">Máquinas Internas (<code>CL_NSER</code>)</div>
                    <input type="hidden" id="CL_NSER_" name="CL_NSER_" class="form-control" value="{{ old('CL_NSER_') }}">
                    <input type="hidden" id="CL_NSER" name="CL_NSER" class="form-control" value="{{ old('CL_NSER') }}" data-tabla="tabla_cl_nser">
                    <table class="table" id="form_cl_nser" style="margin-bottom:6px;">
                        <tbody>
                            <tr data-tipo="form">
                                <td><input type="text" id="nser_num" value="" maxlength="15" placeholder="NSerie" data-requerido="required"></td>
                                <td><input type="text" id="nser_cdart" value="" maxlength="6" placeholder="CdArt"></td>
                                <td><input type="text" id="nser_deno" value="" placeholder="Denominación Artículo" readonly="readonly"></td>
                                <td><input type="text" id="nser_venta" value="" maxlength="6" placeholder="Venta"></td>
                                <td><input type="text" id="nser_tipo" value="" maxlength="1" placeholder="Tipo (V/P/O)"></td>
                                <td><input type="text" id="nser_fecha" value="" placeholder="Fecha Venta"></td>
                                <td><button type="button" class="in-form-btn datagrid-add" data-form="form_cl_nser" data-tabla="tabla_cl_nser"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button type="button" class="in-form-btn datagrid-rem" data-form="form_cl_nser" data-tabla="tabla_cl_nser"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                    <table id="tabla_cl_nser" class="datagrid" data-form="form_cl_nser" data-campo-rel="CL_NSER" data-cols-nograbables="2" data-cols-novisibles="">
                        <thead>
                            <tr>
                                <th>NSerie</th>
                                <th>CdArt</th>
                                <th>Denominación Artículo</th>
                                <th>Venta</th>
                                <th>Tipo</th>
                                <th>Fecha Venta</th>
                            </tr>
                        </thead>
                        <tbody class="tbody-grids"></tbody>
                    </table>
                </div>

                <!-- T13 + LISTA L11 (Máquinas Externas) -->
                <div class="gs-grid-card">
                    <div class="gs-grid-title">Máquinas Externas (<code>L11</code>)</div>
                    <table class="table table-bordered table-striped table-condensed">
                        <thead>
                            <tr style="background:#f5f3f0;">
                                <th>Nº Serie</th>
                                <th>Modelo</th>
                                <th>Marca</th>
                                <th>Mantenimiento?</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody id="tbody_cl_l11_maquinas">
                            <tr><td colspan="5" class="text-center text-muted">Sin máquinas externas registradas</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 4: DOCUMENTACIÓN (PN14 en clientes.json -> tabla dclientes)
                 ================================================================= -->
            <div id="tab4" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- LISTA LD (x=4p, y=0.83, w=54.25, h=25.33) -->
                    <div class="col-sm-9">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Documentación Asociada al Cliente (Tabla <code>dclientes</code>)</div>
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
                                <tbody id="tbody_cl_ld_dclientes">
                                    <tr><td colspan="5" class="text-center text-muted">Seleccione un cliente para ver su documentación</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Botones BD0..BD5 (x=55.58, w=12.5) -->
                    <div class="col-sm-3">
                        <div class="gs-grid-card" style="padding:14px;">
                            <div class="gs-grid-title">Cargar Documento de PC (BD2)</div>
                            <div class="form-group" style="margin:0 0 8px 0;">
                                <label for="cl_doc_dc_deno" style="font-size:12px;">Descripción del Documento:</label>
                                <input type="text" id="cl_doc_dc_deno" class="form-control" maxlength="70" placeholder="Descripción...">
                            </div>
                            <div class="form-group" style="margin:0 0 10px 0;">
                                <label for="cl_doc_archivo_pc" style="font-size:12px;">Archivo:</label>
                                <input type="file" id="cl_doc_archivo_pc" class="form-control" style="height:auto; padding:4px;">
                            </div>
                            <button type="button" id="btn-cl-bd2-cargar-doc" class="btn btn-primary btn-block">
                                <i class="glyphicon glyphicon-cloud-upload"></i> BD2: Cargar Documento
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 5: HIST. PRESUP/PEDIDOS (PN14B en clientes.json)
                 ================================================================= -->
            <div id="tab5" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- T3 + LISTA LS4: PRESUPUESTOS -->
                    <div class="col-sm-6">
                        <div class="gs-grid-card">
                            <div class="gs-banner-section">PRESUPUESTOS (<code>LS4</code> — Pulse fila para ver detalle)</div>
                            <div class="table-responsive" style="max-height:230px; overflow-y:auto;">
                                <table class="table table-bordered table-condensed table-hover">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Nº Pres</th>
                                            <th>Fecha</th>
                                            <th>Fecha Vto</th>
                                            <th class="text-right">Importe</th>
                                            <th class="text-right">IVA</th>
                                            <th class="text-right">Total Importe</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_cl_ls4_presupuestos">
                                        <tr><td colspan="7" class="text-center text-muted">Sin presupuestos</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- T4 + LISTA LS5: PEDIDOS -->
                    <div class="col-sm-6">
                        <div class="gs-grid-card">
                            <div class="gs-banner-section">PEDIDOS (<code>LS5</code> — Pulse fila para ver detalle)</div>
                            <div class="table-responsive" style="max-height:230px; overflow-y:auto;">
                                <table class="table table-bordered table-condensed table-hover">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Nº Ped</th>
                                            <th>Nº Presu</th>
                                            <th>Fecha</th>
                                            <th>Fecha Servir</th>
                                            <th class="text-right">Importe</th>
                                            <th class="text-right">IVA</th>
                                            <th class="text-right">Total Importe</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_cl_ls5_pedidos">
                                        <tr><td colspan="8" class="text-center text-muted">Sin pedidos</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LISTA LA2 (y=18.72): Detalle de líneas del presupuesto o pedido seleccionado -->
                <div class="gs-grid-card">
                    <div class="gs-grid-title" id="titulo_la2_detalle">Detalle de Líneas del Documento Seleccionado (<code>LA2</code>)</div>
                    <div class="table-responsive" style="max-height:180px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Cdar</th>
                                    <th>Nombre Artículo</th>
                                    <th class="text-right">Uds</th>
                                    <th class="text-right">Uds Servidas</th>
                                    <th class="text-right">Precio Neto</th>
                                    <th class="text-right">Importes</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_cl_la2_lineas">
                                <tr><td colspan="6" class="text-center text-muted">Pulse sobre un presupuesto o pedido arriba para ver sus líneas</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 6: HIST. VENTAS (PN15 en clientes.json)
                 ================================================================= -->
            <div id="tab6" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- T1 + LISTA LS2 (x=2p, w=37): ALBARANES DE VENTA -->
                    <div class="col-sm-7">
                        <div class="gs-grid-card">
                            <div class="gs-banner-section">ALBARANES DE VENTA (<code>LS2</code> — Pulse fila para ver detalle)</div>
                            <div class="table-responsive" style="max-height:230px; overflow-y:auto;">
                                <table class="table table-bordered table-condensed table-hover">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Nº Alb</th>
                                            <th>Tipo</th>
                                            <th>Fecha</th>
                                            <th class="text-right">Importe</th>
                                            <th class="text-right">IVA</th>
                                            <th class="text-right">Total Importe</th>
                                            <th>Nº Fra</th>
                                            <th>Fecha Fra</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_cl_ls2_albaranes">
                                        <tr><td colspan="8" class="text-center text-muted">Sin albaranes de venta</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- T2 + LISTA LS3 (x=38.25, w=30): FACTURAS EMITIDAS -->
                    <div class="col-sm-5">
                        <div class="gs-grid-card">
                            <div class="gs-banner-section">FACTURAS EMITIDAS (<code>LS3</code> — Pulse fila para ver detalle)</div>
                            <div class="table-responsive" style="max-height:230px; overflow-y:auto;">
                                <table class="table table-bordered table-condensed table-hover">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Nº Fra</th>
                                            <th>Fecha</th>
                                            <th class="text-right">Importe</th>
                                            <th class="text-right">IVA</th>
                                            <th class="text-right">Total Importe</th>
                                            <th class="text-right">Pte Cobro</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_cl_ls3_facturas">
                                        <tr><td colspan="6" class="text-center text-muted">Sin facturas emitidas</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LISTA LA3 (y=18.67): Detalle de líneas del albarán o factura seleccionada -->
                <div class="gs-grid-card">
                    <div class="gs-grid-title" id="titulo_la3_detalle">Detalle de Líneas del Albarán / Factura Seleccionada (<code>LA3</code>)</div>
                    <div class="table-responsive" style="max-height:180px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Cdar</th>
                                    <th>Nombre Artículo</th>
                                    <th class="text-right">Uds</th>
                                    <th class="text-right">Precio Neto</th>
                                    <th class="text-right">Importes</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_cl_la3_lineas">
                                <tr><td colspan="5" class="text-center text-muted">Pulse sobre un albarán o factura arriba para ver sus líneas</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 7: HIST. ARTÍCULOS (PN16 en clientes.json)
                 ================================================================= -->
            <div id="tab7" class="tab-pane fade gs-panel-body">
                <div class="row gs-row">
                    <!-- Izquierda (x=7p, w=36.25..45): TT + PNI0/IMG + LS6 -->
                    <div class="col-sm-6">
                        <div class="gs-banner-crm" id="tt_cl_diag_ventas">Diagrama de Ventas por Artículos</div>
                        <div style="border:1px solid #d6d3d1; background:#ffffff; padding:8px; border-radius:6px; margin-bottom:10px;">
                            <canvas id="canvas_cl_hist_art" width="480" height="220" style="width:100%; height:220px;"></canvas>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Desglose de Artículos Comprados por el Cliente (<code>LS6</code> — Pulse fila para filtrar diagrama)</div>
                            <div class="table-responsive" style="max-height:175px; overflow-y:auto;">
                                <table class="table table-bordered table-striped table-condensed table-hover">
                                    <thead>
                                        <tr style="background:#f5f3f0;">
                                            <th>Código</th>
                                            <th>Denominación</th>
                                            <th class="text-right">Uds</th>
                                            <th class="text-right">%</th>
                                            <th class="text-right">Total Venta</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_cl_ls6_articulos">
                                        <tr><td colspan="5" class="text-center text-muted">Seleccione un cliente para cargar su histórico de artículos</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Centro (x=38.08, w=7.5): R1 (Estilo) + RB3 (Item) -->
                    <div class="col-sm-2">
                        <div class="gs-grid-card" style="margin-bottom:10px;">
                            <div class="gs-grid-title">Estilo (<code>R1</code>)</div>
                            <label style="font-weight:500;"><input type="radio" name="r1_cl_estilo" value="barras" checked onchange="dibujarDiagramaHistCliente()"> Barras</label><br>
                            <label style="font-weight:500;"><input type="radio" name="r1_cl_estilo" value="lineas" onchange="dibujarDiagramaHistCliente()"> Líneas</label><br>
                            <label style="font-weight:500;"><input type="radio" name="r1_cl_estilo" value="area" onchange="dibujarDiagramaHistCliente()"> Área</label>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title">Item (<code>RB3</code>)</div>
                            <label style="font-weight:500;"><input type="radio" name="rb3_cl_hist" value="imp" checked onchange="dibujarDiagramaHistCliente()"> Ventas (€)</label><br>
                            <label style="font-weight:500;"><input type="radio" name="rb3_cl_hist" value="ben" onchange="dibujarDiagramaHistCliente()"> Beneficios (€)</label><br>
                            <label style="font-weight:500;"><input type="radio" name="rb3_cl_hist" value="uds" onchange="dibujarDiagramaHistCliente()"> Unidades</label>
                        </div>
                    </div>

                    <!-- Derecha (x=46.5, w=21.92): GR1 (Año Actual) y GR2 (Año Anterior) -->
                    <div class="col-sm-4">
                        <div class="gs-grid-card">
                            <div class="gs-grid-title" id="tt_cl_gr1">Histórico Año Actual</div>
                            <table class="table table-bordered table-condensed table-histo-meses">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Mes</th>
                                        <th class="text-right">Uds</th>
                                        <th class="text-right">Euros</th>
                                        <th class="text-right">Ben</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_cl_gr1"></tbody>
                            </table>
                        </div>

                        <div class="gs-grid-card">
                            <div class="gs-grid-title" id="tt_cl_gr2">Histórico Año Anterior</div>
                            <table class="table table-bordered table-condensed table-histo-meses">
                                <thead>
                                    <tr style="background:#f5f3f0;">
                                        <th>Mes</th>
                                        <th class="text-right">Uds</th>
                                        <th class="text-right">Euros</th>
                                        <th class="text-right">Ben</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_cl_gr2"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 8: OBRAS (P5 en clientes.json)
                 ================================================================= -->
            <div id="tab8" class="tab-pane fade gs-panel-body">
                <!-- T11 + LISTA LS8 (x=3p, y=1.56, w=68, h=25.17) -->
                <div class="gs-grid-card">
                    <div class="gs-banner-section">OBRAS DEL CLIENTE (<code>LS8</code>)</div>
                    <div class="table-responsive" style="max-height:380px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Nº Obra</th>
                                    <th>Denominación Obra</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Fin</th>
                                    <th>Fin Garantía</th>
                                    <th>Estado</th>
                                    <th class="text-right">Importe</th>
                                    <th class="text-right">IVA</th>
                                    <th class="text-right">Total Obra</th>
                                    <th class="text-right">Total Certificado</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_cl_ls8_obras">
                                <tr><td colspan="10" class="text-center text-muted">Sin obras asociadas a este cliente</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 9: CRM (PN18 / P19 en clientes.json)
                 ================================================================= -->
            <div id="tab9" class="tab-pane fade gs-panel-body">
                <!-- T5: LISTADO CRM + GRID GR_VISITAS (x=5p, y=2.67, w=66, nf=11) -->
                <div class="gs-grid-card">
                    <div class="gs-banner-crm">LISTADO CRM (<code>GR_VISITAS</code>)</div>
                    <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>Visita</th>
                                    <th>Fecha AC</th>
                                    <th>Hora</th>
                                    <th>Tp</th>
                                    <th>Descripción Acción</th>
                                    <th>Detalle Acción</th>
                                    <th class="text-center">G.Interés</th>
                                    <th class="text-center">Estado (R)</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_cl_gr_visitas">
                                <tr><td colspan="8" class="text-center text-muted">Sin acciones comerciales registradas</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Parte inferior P19 (y=18.5..22.28): Próxima Acción Comercial + Filtros RB_VISITAS y RB_TIPO -->
                <div class="row gs-row">
                    <!-- Campos de Próxima Acción (CL_FPA, CL_HPA, CL_PTP, AX_DENO, CL_PDS, CL_HRS, CL_KMS, CL_DIE) -->
                    <div class="col-sm-7">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">Próxima Acción Comercial / Trabajo</div>
                            <div class="row gs-row">
                                <div class="col-sm-3 gs-field">
                                    <label for="CL_FPA">Fecha:</label>
                                    <div class="calendario">
                                        <input type="text" id="CL_FPA" name="CL_FPA" class="form-control" value="{{ old('CL_FPA') }}" placeholder="dd/mm/aaaa">
                                    </div>
                                </div>
                                <div class="col-sm-2 gs-field">
                                    <label for="CL_HPA">Hora:</label>
                                    <input type="text" id="CL_HPA" name="CL_HPA" maxlength="5" class="form-control" value="{{ old('CL_HPA') }}" placeholder="00:00">
                                </div>
                                <div class="col-sm-7 gs-field">
                                    <label for="CL_PTP_DENO">Tipo / Descripción Acción:</label>
                                    <div class="gs-fk-group">
                                        <input type="text" id="CL_PTP" name="CL_PTP" maxlength="2" class="form-control gs-fk-code" value="{{ old('CL_PTP') }}">
                                        <input type="text" aria-labelledby="CL_PTP" id="CL_PTP_DENO" name="CL_PTP_DENO" class="form-control gs-fk-deno" value="{{ old('CL_PTP_DENO') }}" readonly="readonly" style="background:#fefce8; color:#be123c; font-weight:600;">
                                        <button type="button" aria-labelledby="CL_PTP" class="in-form-btn buscar-clave-ajena" title="Buscar Tipo Acción Comercial" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fcli_acs" data-campos-mostrar="id,AX_DENO,AX_TIPO" data-campos-cabecera="Código, Descripción Acción, Tipo" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="row gs-row">
                                <div class="col-sm-6 gs-field">
                                    <label for="CL_PDS">Descripción Detalle Acción/Trabajo:</label>
                                    <input type="text" id="CL_PDS" name="CL_PDS" maxlength="30" class="form-control" value="{{ old('CL_PDS') }}">
                                </div>
                                <div class="col-sm-2 gs-field">
                                    <label for="CL_HRS">Horas:</label>
                                    <input type="number" step="0.01" id="CL_HRS" name="CL_HRS" class="form-control" value="{{ old('CL_HRS', 0) }}">
                                </div>
                                <div class="col-sm-2 gs-field">
                                    <label for="CL_KMS">Km:</label>
                                    <input type="number" step="1" id="CL_KMS" name="CL_KMS" class="form-control" value="{{ old('CL_KMS', 0) }}">
                                </div>
                                <div class="col-sm-2 gs-field">
                                    <label for="CL_DIE">Dietas:</label>
                                    <input type="number" step="0.01" id="CL_DIE" name="CL_DIE" class="form-control" value="{{ old('CL_DIE', 0) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros RB_VISITAS y RB_TIPO (x=37.83 y x=53) -->
                    <div class="col-sm-5">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="gs-cuadro-group">
                                    <div class="gs-cuadro-title">Filtro Estado (<code>RB_VISITAS</code>)</div>
                                    <label style="font-weight:500; font-size:12px;"><input type="radio" name="rb_cl_visitas_est" value="" checked onchange="cargarVisitasCrmCliente()"> Todas</label><br>
                                    <label style="font-weight:500; font-size:12px;"><input type="radio" name="rb_cl_visitas_est" value="P" onchange="cargarVisitasCrmCliente()"> Pendientes (P)</label><br>
                                    <label style="font-weight:500; font-size:12px;"><input type="radio" name="rb_cl_visitas_est" value="R" onchange="cargarVisitasCrmCliente()"> Resueltas (R)</label><br>
                                    <label style="font-weight:500; font-size:12px;"><input type="radio" name="rb_cl_visitas_est" value="A" onchange="cargarVisitasCrmCliente()"> Archivadas (A)</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="gs-cuadro-group">
                                    <div class="gs-cuadro-title">Tipo Acción (<code>RB_TIPO</code>)</div>
                                    <label style="font-weight:500; font-size:12px;"><input type="radio" name="rb_cl_visitas_tipo" value="" checked onchange="cargarVisitasCrmCliente()"> Todas</label><br>
                                    <label style="font-weight:500; font-size:12px;"><input type="radio" name="rb_cl_visitas_tipo" value="A" onchange="cargarVisitasCrmCliente()"> Administrativas</label><br>
                                    <label style="font-weight:500; font-size:12px;"><input type="radio" name="rb_cl_visitas_tipo" value="C" onchange="cargarVisitasCrmCliente()"> Comerciales</label><br>
                                    <label style="font-weight:500; font-size:12px;"><input type="radio" name="rb_cl_visitas_tipo" value="H" onchange="cargarVisitasCrmCliente()"> Híbridas</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 METADATOS DE ENTIDAD Y CLAVES AJENAS PARA functions.js (escribirDatos)
                 ================================================================= -->
            <input type="hidden" data-entidad="clientes"
                   data-campos="id,CL_DENO,CL_NOM,CL_DOM,CL_CDP,CL_POB,CL_PROV,CL_CDPA,CL_PAIS,CL_WEB,CL_TEL,CL_FAX,CL_CIF,CL_VFCID,CL_EMA,CL_TIPO,CL_ACT,CL_ACT_DENO,CL_ORI,CL_ORI_DENO,CL_NMOR,CL_SAC,CL_SSA,CL_ZONA,CL_VEN,VD_DENO,CL_FPAG,FP_DENO,CL_CCF,CL_CCE,CL_TARI,TP_DENO,CL_LMC,CL_CRA,CL_PRFR,CL_CPFR,CL_VT1,CL_VT2,CL_DTO,CL_DTPP,CL_SWI,CL_IBAN,CL_BAN,CL_BAG,CL_BDC,CL_BCU,CL_ORC,CL_FCR,CL_FUV,CL_TRS,CL_TRS_DENO,CL_CCEN,CL_CCEN_DENO,CL_CFAC,CL_CFAC_DENO,CL_CCL,CL_CCL_DENO,CL_FPA,CL_HPA,CL_PTP,CL_PTP_DENO,CL_PDS,CL_HRS,CL_KMS,CL_DIE"
                   data-campos-boleanos=""
                   data-campos-select="CL_VFTPF,CL_VFIDT,CL_TPOR,CL_TPIVA,CL_BLQ,CL_IVAI,CL_VLAL,CL_TPFR"
                   data-campos-grid="CL_CAR,CL_DEL,CL_DTF,CL_PVES,CL_NSER"
                   data-campos-textarea="CL_OBS"
                   data-campos-ajenas="">

            <input type="hidden" data-entidad="paises" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_CDPA,PA_PAIS|CL_PAIS">
            <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_CDP,PO_POB|CL_POB,PO_PRV|CL_PROV,PO_PAIS|CL_CDPA">
            <input type="hidden" data-entidad="actividad-cli" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_ACT,ATC_DENO|CL_ACT_DENO">
            <input type="hidden" data-entidad="origen-cli" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_ORI,ORC_DENO|CL_ORI_DENO">
            <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_FPAG,FP_DENO|FP_DENO">
            <input type="hidden" data-entidad="tarifas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_TARI,TP_DENO|TP_DENO">
            <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_VEN,VD_DENO|VD_DENO">
            <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_DTO|id_ardto,AR_PVP|id_arpvp">
            <input type="hidden" data-entidad="familias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_cdfam,FM_DENO|id_famdeno">
            <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_TRS,PR_DENO|CL_TRS_DENO">
            <input type="hidden" data-entidad="cl_ccen" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_CCEN,CL_DENO|CL_CCEN_DENO">
            <input type="hidden" data-entidad="cl_cfac" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_CFAC,CL_DENO|CL_CFAC_DENO">
            <input type="hidden" data-entidad="fcli_acs" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_PTP,AX_DENO|CL_PTP_DENO">

        </div>
    </form>
</div>

<script>
    var MESES_CL = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    var cacheDiagramaHistCliente = null;
    var ultimosDatosListadoClientes = {titulo: '', cabeceras: [], filas: []};
    var filasXlsxClientesPreview = [];

    // a_copia_iban y a_pegar_iban (clientes_client.py L984-1005)
    function copiarIbanCompleto() {
        var iban = ($('#CL_IBAN').val() || '') + ($('#CL_BAN').val() || '') + ($('#CL_BAG').val() || '') + ($('#CL_BDC').val() || '') + ($('#CL_BCU').val() || '');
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

    function pegarIbanCompleto() {
        var txt = prompt('Pegue aquí el IBAN completo (24 caracteres):', '');
        if (!txt) return;
        var limpio = txt.replace(/\s+/g, '').toUpperCase();
        if (limpio.length === 24) {
            $('#CL_IBAN').val(limpio.substring(0, 4));
            $('#CL_BAN').val(limpio.substring(4, 8));
            $('#CL_BAG').val(limpio.substring(8, 12));
            $('#CL_BDC').val(limpio.substring(12, 14));
            $('#CL_BCU').val(limpio.substring(14, 24));
        } else {
            alert('OPS! Formato de cuenta Bancaria Incorrecto. Debe contener 24 dígitos.');
        }
    }

    // Carga asíncrona de todas las pestañas secundarias al seleccionar un cliente
    function cargarDatosAdicionalesCliente(idCli) {
        if (!idCli || idCli === '') return;

        // 1. Documentación (PN14 -> tabla dclientes)
        cargarDocumentacionCliente(idCli);

        // 2. Histórico Presupuestos y Pedidos (PN14B)
        $.post('/clientes/historico_presup_pedidos/' + encodeURIComponent(idCli), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (!res) return;
            var htmlPre = '';
            var tNetoP = 0, tIvaP = 0, tTotP = 0;
            if (Array.isArray(res.presupuestos) && res.presupuestos.length > 0) {
                res.presupuestos.forEach(function (r) {
                    tNetoP += parseFloat(r.neto || 0);
                    tIvaP += parseFloat(r.iva || 0);
                    tTotP += parseFloat(r.total || 0);
                    htmlPre += '<tr style="cursor:pointer;" onclick="cargarLineasDocCliente(\'presupuesto\', \'' + r.id + '\', \'#tbody_cl_la2_lineas\', \'#titulo_la2_detalle\')">' +
                        '<td><strong>' + r.id + '</strong></td>' +
                        '<td>' + (r.fecha || '') + '</td>' +
                        '<td>' + (r.vto || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(r.neto || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.iva || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.total || 0).toFixed(2) + '</td>' +
                        '<td>' + (r.estado || '') + '</td></tr>';
                });
                htmlPre += '<tr style="background:#fff7ed; font-weight:700;"><td colspan="3">Total</td><td class="text-right">' + tNetoP.toFixed(2) + '</td><td class="text-right">' + tIvaP.toFixed(2) + '</td><td class="text-right">' + tTotP.toFixed(2) + '</td><td></td></tr>';
            } else {
                htmlPre = '<tr><td colspan="7" class="text-center text-muted">Sin presupuestos</td></tr>';
            }
            $('#tbody_cl_ls4_presupuestos').html(htmlPre);

            var htmlPed = '';
            var tNetoD = 0, tIvaD = 0, tTotD = 0;
            if (Array.isArray(res.pedidos) && res.pedidos.length > 0) {
                res.pedidos.forEach(function (r) {
                    tNetoD += parseFloat(r.neto || 0);
                    tIvaD += parseFloat(r.iva || 0);
                    tTotD += parseFloat(r.total || 0);
                    htmlPed += '<tr style="cursor:pointer;" onclick="cargarLineasDocCliente(\'pedido\', \'' + r.id + '\', \'#tbody_cl_la2_lineas\', \'#titulo_la2_detalle\')">' +
                        '<td><strong>' + r.id + '</strong></td>' +
                        '<td>' + (r.presu || '') + '</td>' +
                        '<td>' + (r.fecha || '') + '</td>' +
                        '<td>' + (r.f_servir || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(r.neto || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.iva || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.total || 0).toFixed(2) + '</td>' +
                        '<td>' + (r.estado || '') + '</td></tr>';
                });
                htmlPed += '<tr style="background:#fff7ed; font-weight:700;"><td colspan="4">Total</td><td class="text-right">' + tNetoD.toFixed(2) + '</td><td class="text-right">' + tIvaD.toFixed(2) + '</td><td class="text-right">' + tTotD.toFixed(2) + '</td><td></td></tr>';
            } else {
                htmlPed = '<tr><td colspan="8" class="text-center text-muted">Sin pedidos</td></tr>';
            }
            $('#tbody_cl_ls5_pedidos').html(htmlPed);
        });

        // 3. Histórico Ventas: Albaranes y Facturas (PN15)
        $.post('/clientes/historico_ventas/' + encodeURIComponent(idCli), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (!res) return;
            var htmlAlb = '';
            var tNetoA = 0, tIvaA = 0, tTotA = 0;
            if (Array.isArray(res.albaranes) && res.albaranes.length > 0) {
                res.albaranes.forEach(function (r) {
                    tNetoA += parseFloat(r.neto || 0);
                    tIvaA += parseFloat(r.iva || 0);
                    tTotA += parseFloat(r.total || 0);
                    htmlAlb += '<tr style="cursor:pointer;" onclick="cargarLineasDocCliente(\'albaran\', \'' + r.id + '\', \'#tbody_cl_la3_lineas\', \'#titulo_la3_detalle\')">' +
                        '<td><strong>' + r.id + '</strong></td>' +
                        '<td>' + (r.tipo || 'VENTA') + '</td>' +
                        '<td>' + (r.fecha || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(r.neto || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.iva || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.total || 0).toFixed(2) + '</td>' +
                        '<td>' + (r.factura || '') + '</td>' +
                        '<td>' + (r.fecha_fra || '') + '</td></tr>';
                });
                htmlAlb += '<tr style="background:#fff7ed; font-weight:700;"><td colspan="3">Total</td><td class="text-right">' + tNetoA.toFixed(2) + '</td><td class="text-right">' + tIvaA.toFixed(2) + '</td><td class="text-right">' + tTotA.toFixed(2) + '</td><td colspan="2"></td></tr>';
            } else {
                htmlAlb = '<tr><td colspan="8" class="text-center text-muted">Sin albaranes de venta</td></tr>';
            }
            $('#tbody_cl_ls2_albaranes').html(htmlAlb);

            var htmlFra = '';
            var tNetoF = 0, tIvaF = 0, tTotF = 0, tPteF = 0;
            if (Array.isArray(res.facturas) && res.facturas.length > 0) {
                res.facturas.forEach(function (r) {
                    tNetoF += parseFloat(r.neto || 0);
                    tIvaF += parseFloat(r.iva || 0);
                    tTotF += parseFloat(r.total || 0);
                    tPteF += parseFloat(r.pte || 0);
                    htmlFra += '<tr style="cursor:pointer;" onclick="cargarLineasDocCliente(\'factura\', \'' + r.id + '\', \'#tbody_cl_la3_lineas\', \'#titulo_la3_detalle\')">' +
                        '<td><strong>' + r.id + '</strong></td>' +
                        '<td>' + (r.fecha || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(r.neto || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.iva || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.total || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(r.pte || 0).toFixed(2) + '</td></tr>';
                });
                htmlFra += '<tr style="background:#fff7ed; font-weight:700;"><td colspan="2">Total</td><td class="text-right">' + tNetoF.toFixed(2) + '</td><td class="text-right">' + tIvaF.toFixed(2) + '</td><td class="text-right">' + tTotF.toFixed(2) + '</td><td class="text-right">' + tPteF.toFixed(2) + '</td></tr>';
            } else {
                htmlFra = '<tr><td colspan="6" class="text-center text-muted">Sin facturas emitidas</td></tr>';
            }
            $('#tbody_cl_ls3_facturas').html(htmlFra);
        });

        // 4. Histórico Artículos y Diagrama (PN16)
        $('#tbody_cl_ls6_articulos').html('<tr><td colspan="5" class="text-center text-muted"><i class="glyphicon glyphicon-refresh"></i> Consultando histórico de artículos...</td></tr>');
        $.post('/clientes/historico_articulos/' + encodeURIComponent(idCli), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (!res) return;
            var htmlLs6 = '';
            if (Array.isArray(res.articulos_resumen) && res.articulos_resumen.length > 0) {
                res.articulos_resumen.forEach(function (a, idx) {
                    var esTotal = (a.codigo === '' && a.deno === 'Total');
                    var bgRow = idx === 0 ? 'background:#fff7ed; font-weight:700;' : '';
                    var codEsc = String(a.codigo || '').replace(/'/g, "\\'");
                    var denoEsc = String(a.deno || '').replace(/'/g, "\\'");
                    htmlLs6 += '<tr class="fila-ls6-art" style="cursor:pointer; ' + bgRow + '" onclick="seleccionarArticuloHistCliente(\'' + codEsc + '\', \'' + denoEsc + '\', this)">' +
                        '<td>' + (esTotal ? '' : '<strong>' + a.codigo + '</strong>') + '</td>' +
                        '<td>' + (a.deno || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(a.uds || 0).toFixed(1) + '</td>' +
                        '<td class="text-right">' + parseFloat(a.pct || 0).toFixed(2) + '%</td>' +
                        '<td class="text-right">' + parseFloat(a.total || 0).toFixed(2) + '</td></tr>';
                });
            } else {
                htmlLs6 = '<tr><td colspan="5" class="text-center text-muted">Sin datos de artículos vendidos a este cliente</td></tr>';
            }
            $('#tbody_cl_ls6_articulos').html(htmlLs6);

            if (res.diagrama) {
                cacheDiagramaHistCliente = res.diagrama;
                cacheDiagramaHistCliente.actActivo = res.diagrama.actual || [];
                cacheDiagramaHistCliente.antActivo = res.diagrama.anterior || [];
                cacheDiagramaHistCliente.tituloItem = 'Total Cliente';
                $('#tt_cl_gr1').text('Histórico ' + res.diagrama.anio_actual + ' (Total)');
                $('#tt_cl_gr2').text('Histórico ' + res.diagrama.anio_anterior + ' (Total)');
                rellenarTablaMesesCliente('#tbody_cl_gr1', cacheDiagramaHistCliente.actActivo);
                rellenarTablaMesesCliente('#tbody_cl_gr2', cacheDiagramaHistCliente.antActivo);
                dibujarDiagramaHistCliente();
            }
        }).fail(function () {
            $('#tbody_cl_ls6_articulos').html('<tr><td colspan="5" class="text-center text-danger">Error al cargar el histórico de artículos</td></tr>');
        });

        // 5. Obras (P5 LS8) y Máquinas Externas (PN13 L11)
        $.post('/clientes/obras_asistencias/' + encodeURIComponent(idCli), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            if (!res) return;
            var htmlObr = '';
            if (Array.isArray(res.obras) && res.obras.length > 0) {
                res.obras.forEach(function (o) {
                    htmlObr += '<tr>' +
                        '<td><strong>' + o.id + '</strong></td>' +
                        '<td>' + (o.deno || '') + '</td>' +
                        '<td>' + (o.f_ini || '') + '</td>' +
                        '<td>' + (o.f_fin || '') + '</td>' +
                        '<td>' + (o.f_garantia || '') + '</td>' +
                        '<td>' + (o.estado || '') + '</td>' +
                        '<td class="text-right">' + parseFloat(o.neto || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(o.iva || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(o.total || 0).toFixed(2) + '</td>' +
                        '<td class="text-right">' + parseFloat(o.certificado || 0).toFixed(2) + '</td></tr>';
                });
            } else {
                htmlObr = '<tr><td colspan="10" class="text-center text-muted">Sin obras asociadas a este cliente</td></tr>';
            }
            $('#tbody_cl_ls8_obras').html(htmlObr);

            var htmlMaq = '';
            if (Array.isArray(res.maquinas) && res.maquinas.length > 0) {
                res.maquinas.forEach(function (m) {
                    htmlMaq += '<tr><td>' + m.id + '</td><td>' + (m.modelo || '') + '</td><td>' + (m.marca || '') + '</td><td>' + (m.mant || 'NO') + '</td><td>' + (m.estado || '') + '</td></tr>';
                });
            } else {
                htmlMaq = '<tr><td colspan="5" class="text-center text-muted">Sin máquinas externas registradas</td></tr>';
            }
            $('#tbody_cl_l11_maquinas').html(htmlMaq);
        });

        // 6. Visitas CRM (PN18 / P19 GR_VISITAS)
        cargarVisitasCrmCliente();
    }

    function cargarLineasDocCliente(tipo, cod, selectorTbody, selectorTitulo) {
        if (!cod || cod === 'Total') return;
        $(selectorTitulo).text('Detalle de Líneas — ' + tipo.toUpperCase() + ' Nº ' + cod);
        $.post('/clientes/lineas_documento/' + encodeURIComponent(tipo) + '/' + encodeURIComponent(cod), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            var html = '';
            var esPresuPed = (tipo === 'presupuesto' || tipo === 'pedido');
            var cols = esPresuPed ? 6 : 5;
            if (res && Array.isArray(res.lineas) && res.lineas.length > 0) {
                res.lineas.forEach(function (l) {
                    if (esPresuPed) {
                        html += '<tr><td>' + (l.cdar || '') + '</td><td>' + (l.deno || '') + '</td><td class="text-right">' + parseFloat(l.uds || 0).toFixed(2) + '</td><td class="text-right">' + parseFloat(l.servidas || 0).toFixed(2) + '</td><td class="text-right">' + parseFloat(l.neto || 0).toFixed(3) + '</td><td class="text-right">' + parseFloat(l.importe || 0).toFixed(2) + '</td></tr>';
                    } else {
                        html += '<tr><td>' + (l.cdar || '') + '</td><td>' + (l.deno || '') + '</td><td class="text-right">' + parseFloat(l.uds || 0).toFixed(2) + '</td><td class="text-right">' + parseFloat(l.neto || 0).toFixed(3) + '</td><td class="text-right">' + parseFloat(l.importe || 0).toFixed(2) + '</td></tr>';
                    }
                });
            } else {
                html = '<tr><td colspan="' + cols + '" class="text-center text-muted">Sin líneas de detalle</td></tr>';
            }
            $(selectorTbody).html(html);
        });
    }

    function cargarDocumentacionCliente(idCli) {
        $.post('/clientes/documentacion/' + encodeURIComponent(idCli), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
            var html = '';
            if (res && Array.isArray(res.documentos) && res.documentos.length > 0) {
                res.documentos.forEach(function (d) {
                    html += '<tr>' +
                        '<td>' + d.id + '</td>' +
                        '<td>' + (d.DC_DENO || '') + '</td>' +
                        '<td>' + (d.DC_AU || '') + '</td>' +
                        '<td>' + (d.DC_FEC || '') + '</td>' +
                        '<td class="text-center">' +
                        '<button type="button" class="btn btn-xs btn-danger" onclick="borrarDocumentoCliente(\'' + d.id + '\')" title="BD4: Borrar Documento de BD"><i class="glyphicon glyphicon-trash"></i></button>' +
                        '</td></tr>';
                });
            } else {
                html = '<tr><td colspan="5" class="text-center text-muted">Sin documentos asociados en dclientes</td></tr>';
            }
            $('#tbody_cl_ld_dclientes').html(html);
        });
    }

    function borrarDocumentoCliente(docId) {
        if (!confirm('¿Desea borrar el documento ' + docId + ' del servidor?')) return;
        $.post('/clientes/borrar_documento/' + encodeURIComponent(docId), {_token: $('meta[name="csrf-token"]').attr('content')}, function () {
            cargarDocumentacionCliente($('#id').val());
        });
    }

    function cargarVisitasCrmCliente() {
        var idCli = $.trim($('#id').val());
        if (!idCli) return;
        var est = $('input[name="rb_cl_visitas_est"]:checked').val() || '';
        var tipoAcc = $('input[name="rb_cl_visitas_tipo"]:checked').val() || '';
        $.post('/clientes/crm_visitas/' + encodeURIComponent(idCli), {
            _token: $('meta[name="csrf-token"]').attr('content'),
            estado: est,
            tipo_acc: tipoAcc
        }, function (res) {
            var html = '';
            if (res && Array.isArray(res.visitas) && res.visitas.length > 0) {
                res.visitas.forEach(function (v) {
                    var badgeEst = v.estado === 'R' ? '<span class="label label-success">R - Resuelta</span>' :
                                   (v.estado === 'A' ? '<span class="label label-info">A - Archivada</span>' : '<span class="label label-warning">P - Pendiente</span>');
                    html += '<tr>' +
                        '<td><strong>' + v.id + '</strong></td>' +
                        '<td>' + (v.fecha || '') + '</td>' +
                        '<td>' + (v.hora || '') + '</td>' +
                        '<td>' + (v.tp || '') + '</td>' +
                        '<td>' + (v.deno_acc || '') + '</td>' +
                        '<td>' + (v.detalle || '') + '</td>' +
                        '<td class="text-center">' + (v.interes || 0) + '</td>' +
                        '<td class="text-center">' + badgeEst + '</td></tr>';
                });
            } else {
                html = '<tr><td colspan="8" class="text-center text-muted">Sin acciones comerciales registradas con este filtro</td></tr>';
            }
            $('#tbody_cl_gr_visitas').html(html);
        });
    }

    function rellenarTablaMesesCliente(selector, meses) {
        var html = '', tUds = 0, tImp = 0, tBen = 0;
        for (var i = 0; i < 12; i++) {
            var m = (meses && meses[i]) ? meses[i] : {uds: 0, imp: 0, ben: 0};
            tUds += parseFloat(m.uds || 0);
            tImp += parseFloat(m.imp || 0);
            tBen += parseFloat(m.ben || 0);
            html += '<tr><td>' + MESES_CL[i].substring(0, 3) + '</td><td class="text-right">' + parseFloat(m.uds || 0).toFixed(1) + '</td><td class="text-right">' + parseFloat(m.imp || 0).toFixed(2) + '</td><td class="text-right">' + parseFloat(m.ben || 0).toFixed(2) + '</td></tr>';
        }
        html += '<tr style="background:#fff7ed; font-weight:700;"><td>TOTAL</td><td class="text-right">' + tUds.toFixed(1) + '</td><td class="text-right">' + tImp.toFixed(2) + '</td><td class="text-right">' + tBen.toFixed(2) + '</td></tr>';
        $(selector).html(html);
    }

    function seleccionarArticuloHistCliente(codigo, deno, trElem) {
        if (!cacheDiagramaHistCliente) return;
        $('.fila-ls6-art').css('background', '');
        if (trElem) {
            $(trElem).css('background', '#fef3c7');
        }
        var etiqueta = (codigo && codigo !== '') ? (codigo + ' — ' + (deno || '')) : 'Total Cliente';
        if (codigo && codigo !== '' && cacheDiagramaHistCliente.por_articulo && cacheDiagramaHistCliente.por_articulo[codigo]) {
            cacheDiagramaHistCliente.actActivo = cacheDiagramaHistCliente.por_articulo[codigo].actual || [];
            cacheDiagramaHistCliente.antActivo = cacheDiagramaHistCliente.por_articulo[codigo].anterior || [];
        } else {
            cacheDiagramaHistCliente.actActivo = cacheDiagramaHistCliente.actual || [];
            cacheDiagramaHistCliente.antActivo = cacheDiagramaHistCliente.anterior || [];
        }
        cacheDiagramaHistCliente.tituloItem = etiqueta;
        $('#tt_cl_diag_ventas').text('Diagrama de Ventas — ' + etiqueta);
        $('#tt_cl_gr1').text('Histórico ' + cacheDiagramaHistCliente.anio_actual + ' (' + (codigo || 'Total') + ')');
        $('#tt_cl_gr2').text('Histórico ' + cacheDiagramaHistCliente.anio_anterior + ' (' + (codigo || 'Total') + ')');
        rellenarTablaMesesCliente('#tbody_cl_gr1', cacheDiagramaHistCliente.actActivo);
        rellenarTablaMesesCliente('#tbody_cl_gr2', cacheDiagramaHistCliente.antActivo);
        dibujarDiagramaHistCliente();
    }

    function dibujarDiagramaHistCliente() {
        if (!cacheDiagramaHistCliente) return;
        var clave = $('input[name="rb3_cl_hist"]:checked').val() || 'imp';
        var estilo = $('input[name="r1_cl_estilo"]:checked').val() || 'barras';
        var canvas = document.getElementById('canvas_cl_hist_art');
        if (!canvas || !canvas.getContext) return;
        var ctx = canvas.getContext('2d');
        var w = canvas.width, h = canvas.height;
        ctx.clearRect(0, 0, w, h);

        var datosAct = cacheDiagramaHistCliente.actActivo || cacheDiagramaHistCliente.actual || [];
        var datosAnt = cacheDiagramaHistCliente.antActivo || cacheDiagramaHistCliente.anterior || [];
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
                ctx.fillText(MESES_CL[m].substring(0, 3), x0, padT + chartH + 14);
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
                ctx.fillText(MESES_CL[m2].substring(0, 3), padL + m2 * groupW + 4, padT + chartH + 14);
            }
        }

        ctx.fillStyle = '#ea580c';
        ctx.fillRect(padL + 10, 6, 10, 10);
        ctx.fillStyle = '#1c1917';
        ctx.fillText(String(cacheDiagramaHistCliente.anio_actual || 'Actual'), padL + 24, 15);
        ctx.fillStyle = '#94a3b8';
        ctx.fillRect(padL + 110, 6, 10, 10);
        ctx.fillStyle = '#1c1917';
        ctx.fillText(String(cacheDiagramaHistCliente.anio_anterior || 'Anterior'), padL + 124, 15);
    }

    // --- Funciones de Cálculo de Riesgo (BTR -> DL0) ---
    function ejecutarCalculoRiesgoCliente() {
        var idCli = $.trim($('#id').val());
        if (!idCli) {
            alert('Primero debe seleccionar un cliente.');
            return;
        }
        $.post('/clientes/calcular_riesgo', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id: idCli,
            inc_albaranes: $('#dl0_alb').is(':checked') ? 1 : 0,
            inc_facturas: $('#dl0_fras').is(':checked') ? 1 : 0,
            inc_cartera: $('#dl0_cart').is(':checked') ? 1 : 0,
            inc_anticipos: $('#dl0_anti').is(':checked') ? 1 : 0
        }, function (res) {
            if (res && res.ok) {
                $('#CL_CRA').val(res.CL_CRA);
                $('#modal-riesgo-cliente').modal('hide');
                alert('Proceso Finalizado. Crédito Actual (CL_CRA) = ' + res.CL_CRA + ' €');
            } else {
                alert((res && res.msg) ? res.msg : 'No se pudo calcular el riesgo.');
            }
        });
    }

    // --- Funciones de Listados de Clientes (BTL -> cl_lis1..cl_lis5) ---
    function ejecutarConsultaListadoClientes() {
        $('#btn-ejecutar-listado-cli').prop('disabled', true).html('<i class="glyphicon glyphicon-refresh"></i> Consultando...');
        $.post('/clientes/listado', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            tipo_listado: $('#cl_lis_tipo').val(),
            desde_cod: $('#cl_lis_desde').val(),
            hasta_cod: $('#cl_lis_hasta').val(),
            deno: $('#cl_lis_deno').val(),
            pob: $('#cl_lis_pob').val(),
            prov: $('#cl_lis_prov').val(),
            ven: $('#cl_lis_ven').val(),
            tipo: $('#cl_lis_tpcl').val()
        }, function (res) {
            $('#btn-ejecutar-listado-cli').prop('disabled', false).html('<i class="glyphicon glyphicon-play"></i> Generar Listado');
            if (!res || !res.ok) return;
            ultimosDatosListadoClientes = res;
            $('#cl_lis_titulo_res').text(res.titulo + ' (' + res.filas.length + ' registros)');

            var th = '<tr>';
            res.cabeceras.forEach(function (c) { th += '<th>' + c + '</th>'; });
            th += '</tr>';
            $('#thead_listado_clientes').html(th);

            var tb = '';
            if (res.filas.length === 0) {
                tb = '<tr><td colspan="' + res.cabeceras.length + '" class="text-center text-muted">No se encontraron clientes</td></tr>';
            } else {
                res.filas.forEach(function (f) {
                    tb += '<tr>';
                    f.forEach(function (v) { tb += '<td>' + (v !== null && v !== undefined ? v : '') + '</td>'; });
                    tb += '</tr>';
                });
            }
            $('#tbody_listado_clientes').html(tb);
        });
    }

    function exportarListadoClientesCsv() {
        if (!ultimosDatosListadoClientes.cabeceras || ultimosDatosListadoClientes.cabeceras.length === 0) {
            alert('Primero debe generar un listado.');
            return;
        }
        var lineas = [];
        lineas.push(ultimosDatosListadoClientes.cabeceras.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(';'));
        ultimosDatosListadoClientes.filas.forEach(function (f) {
            lineas.push(f.map(function (v) { return '"' + String(v !== null && v !== undefined ? v : '').replace(/"/g, '""') + '"'; }).join(';'));
        });
        var blob = new Blob(['\uFEFF' + lineas.join('\r\n')], {type: 'text/csv;charset=utf-8;'});
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = ($('#cl_lis_tipo').val() || 'listado_clientes') + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }

    function imprimirListadoClientes() {
        if (!ultimosDatosListadoClientes.cabeceras || ultimosDatosListadoClientes.cabeceras.length === 0) {
            alert('Primero debe generar un listado.');
            return;
        }
        var win = window.open('', '_blank');
        var html = '<html><head><title>' + ultimosDatosListadoClientes.titulo + '</title>';
        html += '<style>body{font-family:Arial,sans-serif;font-size:12px;padding:16px;} table{width:100%;border-collapse:collapse;margin-top:12px;} th,td{border:1px solid #ccc;padding:5px 8px;text-align:left;} th{background:#f5f3f0;}</style>';
        html += '</head><body><h3>' + ultimosDatosListadoClientes.titulo + '</h3>';
        html += '<table><thead>' + $('#thead_listado_clientes').html() + '</thead><tbody>' + $('#tbody_listado_clientes').html() + '</tbody></table></body></html>';
        win.document.write(html);
        win.document.close();
        win.print();
    }

    // --- Funciones de Importación XLSX Clientes (BTEXCEL -> ws-import-xlsx) ---
    function previsualizarXlsxClientes() {
        var fileInput = document.getElementById('input_xlsx_clientes');
        if (!fileInput || !fileInput.files || !fileInput.files[0]) {
            alert('Seleccione un archivo Excel (.xlsx).');
            return;
        }
        var fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('modo', 'preview');
        fd.append('archivo_xlsx', fileInput.files[0]);

        $.ajax({
            url: '/clientes/importar_xlsx',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                if (!res || !res.ok) return;
                filasXlsxClientesPreview = res.filas || [];
                $('#xlsx_cl_resumen_filas').text(filasXlsxClientesPreview.length + ' filas detectadas');
                var html = '';
                if (filasXlsxClientesPreview.length === 0) {
                    html = '<tr><td colspan="20" class="text-center text-muted">No se encontraron filas de datos</td></tr>';
                } else {
                    filasXlsxClientesPreview.forEach(function (f) {
                        html += '<tr>';
                        for (var c = 0; c < 20; c++) {
                            html += '<td>' + (f[c] !== undefined && f[c] !== null ? f[c] : '') + '</td>';
                        }
                        html += '</tr>';
                    });
                }
                $('#tbody_preview_xlsx_clientes').html(html);
            }
        });
    }

    function ejecutarImportacionXlsxClientes() {
        var fileInput = document.getElementById('input_xlsx_clientes');
        if (filasXlsxClientesPreview.length === 0 && (!fileInput || !fileInput.files || !fileInput.files[0])) {
            alert('Seleccione primero un archivo Excel (.xlsx).');
            return;
        }
        if (!confirm('¿Desea importar/actualizar los clientes del archivo XLSX en gsBase?')) return;

        var fd = new FormData();
        fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
        fd.append('modo', 'importar');
        if (filasXlsxClientesPreview.length > 0) {
            fd.append('filas_json', JSON.stringify(filasXlsxClientesPreview));
        } else if (fileInput && fileInput.files[0]) {
            fd.append('archivo_xlsx', fileInput.files[0]);
        }

        $('#btn-b1-importar-xlsx-cli').prop('disabled', true).html('<i class="glyphicon glyphicon-refresh"></i> Importando clientes...');
        $.ajax({
            url: '/clientes/importar_xlsx',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#btn-b1-importar-xlsx-cli').prop('disabled', false).html('<i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx');
                if (res && res.ok) {
                    var msg = 'Importación completada: ' + res.importados + ' clientes procesados.';
                    if (res.errores && res.errores.length > 0) {
                        msg += '\nFilas con avisos: ' + res.errores.join(', ');
                    }
                    alert(msg);
                    $('#modal-importar-xlsx-clientes').modal('hide');
                }
            },
            error: function () {
                $('#btn-b1-importar-xlsx-cli').prop('disabled', false).html('<i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx');
                alert('Error durante la importación XLSX de clientes.');
            }
        });
    }

    $(document).ready(function () {
        var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
        var ruta_actual = window.location.href;
        var ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        sessionStorage.entidad = 'clientes';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'clientes') {
            var datos = JSON.parse(sessionStorage.formulario_obj);
            var entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, entidad);
        }

        $('#form-clientes').attr('action', '/' + sessionStorage.accion + '_en_clientes');

        if (sessionStorage.accion === 'actualizar') {
            var id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
            if (id !== '') {
                $('#header_cl_deno1').text("{{ old('id') }} — {{ old('CL_DENO') }}");
                cargarDatosAdicionalesCliente(id);
            }
        }

        // Sincronizar CL_VFCID = CL_CIF automáticamente
        $('#CL_CIF').on('change blur input', function () {
            $('#CL_VFCID').val($(this).val());
        });

        // Botón BTIE: Abrir Web del cliente
        $('#btn-cl-web').on('click', function () {
            var url = $.trim($('#CL_WEB').val());
            if (!url) {
                alert('Este cliente no tiene indicada una página web.');
                return;
            }
            if (!/^https?:\/\//i.test(url)) url = 'https://' + url;
            window.open(url, '_blank');
        });

        // Botón BTD: Duplicar cliente
        $('#btn-cl-duplicar').on('click', function () {
            var idCli = $.trim($('#id').val());
            if (!idCli) {
                alert('Primero debe seleccionar un cliente para duplicarlo.');
                return;
            }
            if (!confirm('¿Desea duplicar el cliente ' + idCli + ' con un nuevo código libre?')) return;
            $.post('/clientes/duplicar/' + encodeURIComponent(idCli), {_token: $('meta[name="csrf-token"]').attr('content')}, function (res) {
                if (res && res.ok && res.registro) {
                    escribirDatos(res.registro, 'clientes');
                    alert('Cliente duplicado con el nuevo código: ' + res.registro.id);
                } else {
                    alert((res && res.msg) ? res.msg : 'No se pudo duplicar el cliente.');
                }
            });
        });

        // Botón BD2: Subir documento a dclientes (PN14)
        $('#btn-cl-bd2-cargar-doc').on('click', function () {
            var idCli = $.trim($('#id').val());
            if (!idCli) {
                alert('Primero debe seleccionar o guardar el cliente.');
                return;
            }
            var fd = new FormData();
            fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
            fd.append('DC_CLI', idCli);
            fd.append('DC_DENO', $('#cl_doc_dc_deno').val());
            var fileInput = document.getElementById('cl_doc_archivo_pc');
            if (fileInput && fileInput.files && fileInput.files[0]) {
                fd.append('archivo_dcliente', fileInput.files[0]);
            }
            $.ajax({
                url: '/clientes/guardar_documento',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res && res.ok) {
                        $('#cl_doc_dc_deno').val('');
                        $('#cl_doc_archivo_pc').val('');
                        cargarDocumentacionCliente(idCli);
                        alert('Documento actualizado en servidor.');
                    }
                }
            });
        });

        // Reajustar DataTables y redibujar diagrama al cambiar de pestaña
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
            if ($(e.target).attr('href') === '#tab7') {
                dibujarDiagramaHistCliente();
            }
        });

        // Evento global al cargar un cliente desde el buscador
        $(document).on('registro:cargado', function (e, registro, entidad) {
            if (entidad === 'clientes' && registro) {
                $('#form-clientes input[type="text"], #form-clientes input[type="hidden"]').each(function () {
                    if ($(this).val() === 'undefined' || $(this).val() === 'null') {
                        $(this).val('');
                    }
                });
                if (!registro.CL_PAIS && (registro.PA_PAIS || registro.PS_PAIS || registro.CL_CDPA_DENO)) {
                    $('#CL_PAIS').val(registro.PA_PAIS || registro.PS_PAIS || registro.CL_CDPA_DENO || '');
                }
                $('#header_cl_deno1').text((registro.id || '') + ' — ' + (registro.CL_DENO || ''));
                cargarDatosAdicionalesCliente(registro.id);
            }
        });
    });
</script>

<!-- =========================================================================
     MODAL 1: LISTADOS DE CLIENTES (Botón BTL -> cl_lis1..cl_lis5)
     ========================================================================= -->
<div id="modal-listados-clientes" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 92%; max-width: 1180px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #fed7aa;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title" style="color:#9a3412; font-size:17px; font-weight:700;">
                    <i class="glyphicon glyphicon-list-alt"></i> Listados de Clientes (<code>gsImp</code>)
                </h3>
            </div>
            <div class="modal-body">
                <div class="row" style="margin-bottom:10px;">
                    <div class="col-sm-4">
                        <label style="font-size:12px; font-weight:600;">Seleccionar Informe (<code>a_SEL_INFO</code>):</label>
                        <select id="cl_lis_tipo" class="form-control">
                            <option value="cl_lis3">cl_lis3 — Listado Clientes por Código</option>
                            <option value="cl_lis2">cl_lis2 — Listado Clientes Alfabético</option>
                            <option value="cl_lis1">cl_lis1 — Listado Clientes por Población</option>
                            <option value="cl_lis4">cl_lis4 — Listado Clientes por Tipo</option>
                            <option value="cl_lis5">cl_lis5 — Listado de Riesgos de Clientes</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Desde Código:</label>
                        <input type="text" id="cl_lis_desde" class="form-control" maxlength="5" placeholder="00000">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Hasta Código:</label>
                        <input type="text" id="cl_lis_hasta" class="form-control" maxlength="5" placeholder="99999">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Captador (<code>CL_VEN</code>):</label>
                        <input type="text" id="cl_lis_ven" class="form-control" maxlength="2" placeholder="00">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Tipo Cliente:</label>
                        <input type="text" id="cl_lis_tpcl" class="form-control" maxlength="2">
                    </div>
                </div>

                <div class="row" style="margin-bottom:12px;">
                    <div class="col-sm-3">
                        <label style="font-size:12px; font-weight:600;">Nombre / Denominación:</label>
                        <input type="text" id="cl_lis_deno" class="form-control" placeholder="Contiene...">
                    </div>
                    <div class="col-sm-3">
                        <label style="font-size:12px; font-weight:600;">Población:</label>
                        <input type="text" id="cl_lis_pob" class="form-control" placeholder="Contiene...">
                    </div>
                    <div class="col-sm-2">
                        <label style="font-size:12px; font-weight:600;">Provincia:</label>
                        <input type="text" id="cl_lis_prov" class="form-control" placeholder="Contiene...">
                    </div>
                    <div class="col-sm-4" style="padding-top:21px; text-align:right;">
                        <button type="button" id="btn-ejecutar-listado-cli" class="btn btn-primary" onclick="ejecutarConsultaListadoClientes()">
                            <i class="glyphicon glyphicon-play"></i> Generar Listado
                        </button>
                        <button type="button" class="btn btn-default" onclick="exportarListadoClientesCsv()">
                            <i class="glyphicon glyphicon-download-alt"></i> CSV/Excel
                        </button>
                        <button type="button" class="btn btn-default" onclick="imprimirListadoClientes()">
                            <i class="glyphicon glyphicon-print"></i>
                        </button>
                    </div>
                </div>

                <div class="gs-grid-card" style="margin-bottom:0;">
                    <div class="gs-grid-title" id="cl_lis_titulo_res">Resultados del Listado</div>
                    <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead id="thead_listado_clientes" style="background:#f5f3f0;">
                                <tr><th>Código</th><th>Denominación</th><th>CIF/DNI</th><th>Domicilio</th><th>C.P.</th><th>Población</th><th>Provincia</th><th>Teléfono</th><th>E-mail</th><th>Tipo</th></tr>
                            </thead>
                            <tbody id="tbody_listado_clientes">
                                <tr><td colspan="10" class="text-center text-muted">Pulse "Generar Listado" para consultar</td></tr>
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
     MODAL 2: CÁLCULO CRÉDITO / RIESGO (Botón BTR -> Diálogo DL0 en clientes.json)
     ========================================================================= -->
<div id="modal-riesgo-cliente" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width: 420px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #fed7aa;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title" style="color:#9a3412; font-size:16px; font-weight:700;">
                    <i class="glyphicon glyphicon-scale"></i> Cálculo Crédito / Riesgo (<code>DL0</code>)
                </h3>
            </div>
            <div class="modal-body">
                <p class="text-muted" style="font-size:12.5px;">Seleccione los conceptos a incluir en el cálculo del Crédito Actual (<code>CL_CRA</code>) del cliente activo:</p>
                <div style="padding-left:10px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px;">
                        <input type="checkbox" id="dl0_alb" checked> + Albaranes Pendientes de Facturar
                    </label>
                    <label style="display:block; font-weight:600; margin-bottom:8px;">
                        <input type="checkbox" id="dl0_fras" checked> + Facturas Pendientes de Cobro
                    </label>
                    <label style="display:block; font-weight:600; margin-bottom:8px;">
                        <input type="checkbox" id="dl0_cart" checked> + Cartera No Vencido
                    </label>
                    <label style="display:block; font-weight:600; margin-bottom:8px;">
                        <input type="checkbox" id="dl0_anti" checked> - Anticipos de Cliente
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ejecutarCalculoRiesgoCliente()">
                    <i class="glyphicon glyphicon-ok"></i> Calcular Riesgo
                </button>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL 3: IMPORTACIÓN DE CLIENTES DESDE PLANTILLA XLSX (Botón BTEXCEL -> ws-import-xlsx)
     ========================================================================= -->
<div id="modal-importar-xlsx-clientes" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 92%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-header" style="background:#f0fdf4; border-bottom:2px solid #86efac;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title" style="color:#166534; font-size:17px; font-weight:700;">
                    <i class="glyphicon glyphicon-file"></i> Importar Clientes según plantilla (<code>ws-import-xlsx</code>)
                </h3>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning" style="margin-bottom:12px; font-size:12.5px;">
                    <strong>AVISO IMPORTANTE:</strong> Esta herramienta permite la carga masiva y actualización de clientes directamente desde archivos Excel (<code>.xlsx</code>) con las 20 columnas de la plantilla oficial.
                </div>

                <div class="row" style="margin-bottom:14px;">
                    <div class="col-sm-5">
                        <label style="font-size:12px; font-weight:600;">Seleccionar Archivo Excel (<code>.xlsx</code>):</label>
                        <input type="file" id="input_xlsx_clientes" accept=".xlsx" class="form-control" style="height:auto; padding:4px;" onchange="previsualizarXlsxClientes()">
                    </div>
                    <div class="col-sm-3" style="padding-top:20px;">
                        <button type="button" class="btn btn-default btn-block" onclick="previsualizarXlsxClientes()">
                            <i class="glyphicon glyphicon-eye-open"></i> Previsualizar Archivo
                        </button>
                    </div>
                    <div class="col-sm-4" style="padding-top:20px; text-align:right;">
                        <a href="/clientes/plantilla_xlsx" class="btn btn-success" title="Descargar Plantilla Oficial de Clientes">
                            <i class="glyphicon glyphicon-download-alt"></i> B2: Descargar Plantilla (.xlsx)
                        </a>
                    </div>
                </div>

                <div class="gs-grid-card" style="margin-bottom:0;">
                    <div class="gs-grid-title">
                        Previsualización de Filas a Importar — <span id="xlsx_cl_resumen_filas">0 filas cargadas</span>
                    </div>
                    <div class="table-responsive" style="max-height:320px; overflow:auto;">
                        <table class="table table-bordered table-striped table-condensed" style="font-size:11.5px;">
                            <thead>
                                <tr style="background:#f5f3f0;">
                                    <th>0 (Código)</th>
                                    <th>CL_DENO</th>
                                    <th>CL_NOM</th>
                                    <th>CL_DOM</th>
                                    <th>CL_CDP</th>
                                    <th>CL_POB</th>
                                    <th>CL_PROV</th>
                                    <th>CL_PAIS</th>
                                    <th>CL_TEL</th>
                                    <th>CL_CIF</th>
                                    <th>CL_EMA</th>
                                    <th>CL_OBS</th>
                                    <th>CL_TPIVA</th>
                                    <th>CL_FPAG</th>
                                    <th>CL_DTO</th>
                                    <th>CL_ACT</th>
                                    <th>CL_ORI</th>
                                    <th>CL_TIPO</th>
                                    <th>CL_CCL</th>
                                    <th>CL_VEN</th>
                                </tr>
                            </thead>
                            <tbody id="tbody_preview_xlsx_clientes">
                                <tr><td colspan="20" class="text-center text-muted">Seleccione un archivo .xlsx para previsualizar sus filas antes de importar</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">BTX: Salir</button>
                <button type="button" id="btn-b1-importar-xlsx-cli" class="btn btn-primary" onclick="ejecutarImportacionXlsxClientes()">
                    <i class="glyphicon glyphicon-cloud-upload"></i> B1: Import Xlsx
                </button>
            </div>
        </div>
    </div>
</div>

@include('layouts.formulario_busqueda')

@endsection
