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
    .header-badge-tipo {
        font-size: 11.5px;
        padding: 3px 8px;
        border-radius: 4px;
        font-weight: 700;
    }
    .badge-tipo-b { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
    .badge-tipo-c { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }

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
    #tabs.gs-tabs > li > a:hover {
        background: #fff7ed;
        border-color: #fed7aa #fed7aa transparent;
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

    #form-bancos .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 16px 20px;
    }
    #form-bancos .gs-row {
        margin-bottom: 10px;
    }
    #form-bancos .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-bancos .gs-field .form-control {
        width: 100% !important;
        height: 33px;
        padding: 4px 9px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-bancos .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-bancos .gs-field textarea.form-control {
        height: auto;
        resize: vertical;
        line-height: 1.45;
    }
    #form-bancos .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 12px 15px 8px 15px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-bancos .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -3px;
        margin-bottom: 10px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 4px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }
    #form-bancos .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-bancos .gs-fk-group .gs-fk-code {
        width: 66px !important;
        flex: 0 0 66px;
        text-align: center;
        font-weight: 700;
    }
    #form-bancos .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 33px;
        min-width: 30px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }

    /* Bloque CCC / IBAN */
    .iban-grid-inputs {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 6px;
    }
    .iban-part {
        display: flex;
        flex-direction: column;
    }
    .iban-part label {
        font-size: 11px !important;
        color: #78716c !important;
        text-align: center;
        margin-bottom: 2px !important;
    }
    .iban-part input {
        text-align: center;
        font-family: monospace;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .iban-actions {
        display: flex;
        align-items: center;
        gap: 4px;
        margin-left: 4px;
    }
    .iban-actions .btn {
        height: 33px;
        padding: 4px 9px;
        font-size: 12px;
    }

    /* Rejillas / Grids de Bancos */
    .gs-table-grid {
        margin-bottom: 4px;
        background: #ffffff;
    }
    .gs-table-grid thead th {
        background: #f8fafc;
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        border-bottom: 2px solid #cbd5e1 !important;
        vertical-align: middle !important;
    }
    .gs-table-grid td {
        padding: 4px 6px !important;
        vertical-align: middle !important;
    }
    .form-control-grid {
        width: 100%;
        height: 28px;
        padding: 2px 6px;
        font-size: 12.5px;
        border: 1px solid #cbd5e1;
        border-radius: 3px;
        background: #ffffff;
    }
    .form-control-grid:focus {
        border-color: #ea580c;
        outline: none;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.14);
    }

    /* Plantillas Pagarés / Talones */
    .formato-documento-textarea {
        font-family: Consolas, 'Courier New', monospace !important;
        font-size: 13px !important;
        line-height: 1.5 !important;
        background: #fcfcfd !important;
        min-height: 310px;
    }
    .var-chip-row {
        cursor: pointer;
        transition: background-color 0.12s ease;
    }
    .var-chip-row:hover {
        background: #fff7ed !important;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página (TITULO en bancos.json) -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Nuestros Bancos (Cuentas)</span>
        <span class="header-info-pill" id="lbl-cabecera-banco">
            {{ old('id') ? ('Banco ' . old('id') . ' — ' . (old('BA_DENO') ?: 'Sin denominación')) : 'Nuevo Banco / Caja' }}
        </span>
        <span class="header-badge-tipo {{ old('BA_TIPO', 'B') === 'C' ? 'badge-tipo-c' : 'badge-tipo-b' }}" id="badge-tipo-banco">
            {{ old('BA_TIPO', 'B') === 'C' ? 'Caja' : 'Banco' }}
        </span>
    </h2>

    <!-- Formulario principal de Bancos (VR_FIJAS: bancos, CDBA, TBG) -->
    <form method="POST" class="form-horizontal" id="form-bancos" data-entidad="bancos" onsubmit="return prepararEnvioBanco();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-bancos btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoBanco();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- B8: Variables Texto (a_variables en bancos_client.py) -->
            <button type="button" id="btn-ba-variables" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#modal-variables-bancos" title="Variables de Formato Pagarés / Talones (Alt+V)">
                <i class="glyphicon glyphicon-cog"></i> <u>V</u>ariables Texto
            </button>

            <!-- BTS: Buscar (ba_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Bancos (ba_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN,BA_COD,BA_OFI,BA_DC,BA_CUEN" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN, Entidad, Oficina, DC, Cuenta">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="bancos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="bancos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_10" title="Ayuda de Bancos">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_bancos" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- =========================================================================
             4 PESTAÑAS OFICIALES SEGÚN export_ay_obras/03_ventanas_gspgs/ventanas/bancos.json:
             1. General (PN11) | 2. Otros Datos (PN12) | 3. Formato Pagarés (PN13) | 4. Formato Talones (PN14)
             ========================================================================= -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-piggy-bank"></i> 1. General</a></li>
            <li><a href="#tab2" data-toggle="tab"><i class="glyphicon glyphicon-th-list"></i> 2. Otros Datos</a></li>
            <li><a href="#tab3" data-toggle="tab"><i class="glyphicon glyphicon-file"></i> 3. Formato Pagarés</a></li>
            <li><a href="#tab4" data-toggle="tab"><i class="glyphicon glyphicon-list-alt"></i> 4. Formato Talones</a></li>
        </ul>

        <div class="tab-content clearfix">

            <!-- =================================================================
                 PESTAÑA 1: GENERAL (PN11 en bancos.json)
                 ================================================================= -->
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Datos Generales y Dirección -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-briefcase"></i> Datos Generales y Dirección de la Entidad</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 2 caracteres (automática si se deja vacía en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDBA / id -->
                        <div class="col-sm-2 gs-field">
                            <label for="id">Código:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="2" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Buscar Banco (ba_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN,BA_COD,BA_OFI,BA_DC,BA_CUEN" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN, Entidad, Oficina, DC, Cuenta">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- BA_DENO -->
                        <div class="col-sm-4 gs-field">
                            <label for="BA_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Banco / Caja:</label>
                            <input type="text" id="BA_DENO" name="BA_DENO" maxlength="40" class="form-control" value="{{ old('BA_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: CAIXABANK / CAJA CENTRAL">
                        </div>

                        <!-- BA_DOM -->
                        <div class="col-sm-4 gs-field">
                            <label for="BA_DOM">Domicilio:</label>
                            <input type="text" id="BA_DOM" name="BA_DOM" maxlength="40" class="form-control" value="{{ old('BA_DOM') }}">
                        </div>

                        <!-- BA_POB -->
                        <div class="col-sm-2 gs-field">
                            <label for="BA_POB">Población:</label>
                            <input type="text" id="BA_POB" name="BA_POB" maxlength="30" class="form-control" value="{{ old('BA_POB') }}">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <!-- BA_PROV -->
                        <div class="col-sm-3 gs-field">
                            <label for="BA_PROV">Provincia:</label>
                            <input type="text" id="BA_PROV" name="BA_PROV" maxlength="30" class="form-control" value="{{ old('BA_PROV') }}">
                        </div>

                        <!-- BA_CDP -->
                        <div class="col-sm-2 gs-field">
                            <label for="BA_CDP">Cód. Postal:</label>
                            <input type="text" id="BA_CDP" name="BA_CDP" maxlength="10" class="form-control" value="{{ old('BA_CDP') }}" style="text-align:center;">
                        </div>

                        <!-- BA_TEL -->
                        <div class="col-sm-2 gs-field">
                            <label for="BA_TEL">Teléfono:</label>
                            <input type="text" id="BA_TEL" name="BA_TEL" maxlength="25" class="form-control" value="{{ old('BA_TEL') }}">
                        </div>

                        <!-- BA_FAX -->
                        <div class="col-sm-2 gs-field">
                            <label for="BA_FAX">Fax:</label>
                            <input type="text" id="BA_FAX" name="BA_FAX" maxlength="20" class="form-control" value="{{ old('BA_FAX') }}">
                        </div>

                        <!-- BA_EMA -->
                        <div class="col-sm-3 gs-field">
                            <label for="BA_EMA">E-mail:</label>
                            <div class="gs-fk-group">
                                <input type="email" id="BA_EMA" name="BA_EMA" maxlength="60" class="form-control" value="{{ old('BA_EMA') }}" placeholder="oficina@banco.es">
                                <button type="button" class="in-form-btn btn btn-default" title="Enviar correo electrónico" onclick="abrirEmailBanco()">
                                    <i class="glyphicon glyphicon-envelope"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Datos Bancarios (IBAN / CCC / SWIFT) y Configuración Tesorería -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-credit-card"></i> Cuenta Bancaria (IBAN / CCC), SWIFT y Tesorería</span>
                        <span id="estado-ccc-badge" style="font-size:11.5px; font-weight:600;"></span>
                    </div>

                    <div class="row gs-row">
                        <!-- Desglose IBAN + CCC (BA_IBAN, BA_COD, BA_OFI, BA_DC, BA_CUEN) -->
                        <div class="col-sm-9 gs-field">
                            <label>Cuenta Bancaria (IBAN + Entidad + Oficina + DC + Nº Cuenta):</label>
                            <div class="iban-grid-inputs">
                                <div class="iban-part" style="width:74px;">
                                    <label for="BA_IBAN">IBAN</label>
                                    <input type="text" id="BA_IBAN" name="BA_IBAN" maxlength="4" class="form-control" value="{{ old('BA_IBAN') }}" placeholder="ES00" title="Prefijo IBAN (4 caracteres, ej. ES60)">
                                </div>
                                <div class="iban-part" style="width:74px;">
                                    <label for="BA_COD">Entidad</label>
                                    <input type="text" id="BA_COD" name="BA_COD" maxlength="4" class="form-control" value="{{ old('BA_COD') }}" placeholder="0000" title="Código Entidad (4 dígitos)">
                                </div>
                                <div class="iban-part" style="width:74px;">
                                    <label for="BA_OFI">Oficina</label>
                                    <input type="text" id="BA_OFI" name="BA_OFI" maxlength="4" class="form-control" value="{{ old('BA_OFI') }}" placeholder="0000" title="Oficina / Sucursal (4 dígitos)">
                                </div>
                                <div class="iban-part" style="width:52px;">
                                    <label for="BA_DC">DC</label>
                                    <input type="text" id="BA_DC" name="BA_DC" maxlength="2" class="form-control" value="{{ old('BA_DC') }}" placeholder="00" title="Dígito de Control (2 dígitos)">
                                </div>
                                <div class="iban-part" style="width:136px;">
                                    <label for="BA_CUEN">Cuenta Banco</label>
                                    <input type="text" id="BA_CUEN" name="BA_CUEN" maxlength="10" class="form-control" value="{{ old('BA_CUEN') }}" placeholder="0000000000" title="Número de Cuenta (10 dígitos)">
                                </div>

                                <!-- Acciones de bancos_client.py: a_chk_ctacte / a_chk_iban / a_copia_iban / a_pegar_iban -->
                                <div class="iban-actions">
                                    <button type="button" class="btn btn-default" onclick="validarYCalcularIban(true)" title="Validar CCC y calcular prefijo IBAN español">
                                        <i class="glyphicon glyphicon-ok-circle" style="color:#16a34a;"></i> Validar IBAN
                                    </button>
                                    <button type="button" class="btn btn-default" onclick="copiarIbanPortapapeles()" title="Copiar IBAN completo en bloques de 4 dígitos">
                                        <i class="glyphicon glyphicon-copy"></i> Copiar
                                    </button>
                                    <button type="button" class="btn btn-default" onclick="pegarIbanPortapapeles()" title="Pegar IBAN de 24 caracteres desde el portapapeles">
                                        <i class="glyphicon glyphicon-paste"></i> Pegar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- BA_SWI -->
                        <div class="col-sm-3 gs-field" style="padding-top:16px;">
                            <label for="BA_SWI">Swift / BIC Bancario:</label>
                            <input type="text" id="BA_SWI" name="BA_SWI" maxlength="15" class="form-control" value="{{ old('BA_SWI') }}" style="text-transform:uppercase; font-family:monospace; font-weight:600;" placeholder="Ej: CAIXESBBXXX">
                        </div>
                    </div>

                    <div class="row gs-row" style="margin-top:10px;">
                        <!-- BA_TIPO -->
                        <div class="col-sm-3 gs-field">
                            <label for="BA_TIPO"><span class="asterisco" style="color:#ef4444;">*</span> Tipo (Banco / Caja):</label>
                            <select id="BA_TIPO" name="BA_TIPO" class="form-control" required="required" onchange="actualizarCabeceraBanco()">
                                <option value="B" {{ old('BA_TIPO', 'B') === 'B' ? 'selected' : '' }}>B - Banco</option>
                                <option value="C" {{ old('BA_TIPO') === 'C' ? 'selected' : '' }}>C - Caja</option>
                            </select>
                        </div>

                        <!-- BA_MTD -->
                        <div class="col-sm-3 gs-field">
                            <label for="BA_MTD">¿Mostrar en Tesorería Diaria?:</label>
                            <select id="BA_MTD" name="BA_MTD" class="form-control" title="Indica si queremos mostrar en la columna de Tesorería Diaria el Banco actual">
                                <option value="S" {{ old('BA_MTD', 'S') === 'S' ? 'selected' : '' }}>S - Sí Mostrar</option>
                                <option value="N" {{ old('BA_MTD') === 'N' ? 'selected' : '' }}>N - No Mostrar</option>
                            </select>
                        </div>

                        <!-- BA_RIES -->
                        <div class="col-sm-3 gs-field">
                            <label for="BA_RIES">Riesgo Total (€):</label>
                            <input type="number" step="0.01" id="BA_RIES" name="BA_RIES" class="form-control" value="{{ old('BA_RIES', '0.00') }}" style="text-align:right; font-weight:600;">
                        </div>

                        <!-- BA_SIE -->
                        <div class="col-sm-3 gs-field">
                            <label for="BA_SIE">Saldo Inicio Ejercicio (€):</label>
                            <input type="number" step="0.01" id="BA_SIE" name="BA_SIE" class="form-control" value="{{ old('BA_SIE', '0.00') }}" style="text-align:right; font-weight:600;" title="Saldo en el banco que había al uno de enero">
                        </div>
                    </div>
                </div>

                <!-- Bloque 3: Observaciones (BA_OBS) -->
                <div class="row gs-row">
                    <div class="col-sm-12 gs-field">
                        <label for="BA_OBS"><strong>Observaciones:</strong></label>
                        <textarea id="BA_OBS" name="BA_OBS" rows="3" class="form-control" placeholder="Notas, condiciones particulares de la sucursal o incidencias...">{{ old('BA_OBS') }}</textarea>
                    </div>
                </div>

                <!-- Bloque 4: Contactos del Banco (BA_CON) -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-user"></i> Contactos de la Entidad Bancaria (BA_CON)</span>
                        <button type="button" class="btn btn-xs btn-default" onclick="agregarFilaBaCon()">
                            <i class="glyphicon glyphicon-plus text-success"></i> Añadir Contacto
                        </button>
                    </div>
                    <input type="hidden" id="BA_CON" name="BA_CON" value="{{ is_array(old('BA_CON')) ? json_encode(old('BA_CON')) : old('BA_CON', '[]') }}">
                    <div class="table-responsive">
                        <table class="table table-bordered table-condensed gs-table-grid" id="tabla-ba-con">
                            <thead>
                                <tr>
                                    <th style="width:28%;">Contacto</th>
                                    <th style="width:22%;">Cargo</th>
                                    <th style="width:20%;">Teléfono</th>
                                    <th style="width:25%;">Email</th>
                                    <th style="width:5%; text-align:center;">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-ba-con"></tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 2: OTROS DATOS (PN12 en bancos.json)
                 Grids: BA_LDTO | BA_COND | BA_PREF | BA_CTAS
                 ================================================================= -->
            <div id="tab2" class="tab-pane gs-panel-body">

                <div class="row">
                    <!-- Grid 1: Lista de Descuentos (BA_LDTO) -->
                    <div class="col-sm-4">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <span><i class="glyphicon glyphicon-stats"></i> Lista de Descuentos (BA_LDTO)</span>
                                <button type="button" class="btn btn-xs btn-default" onclick="agregarFilaBaLdto()">
                                    <i class="glyphicon glyphicon-plus text-success"></i> Añadir
                                </button>
                            </div>
                            <input type="hidden" id="BA_LDTO" name="BA_LDTO" value="{{ is_array(old('BA_LDTO')) ? json_encode(old('BA_LDTO')) : old('BA_LDTO', '[]') }}">
                            <table class="table table-bordered table-condensed gs-table-grid" id="tabla-ba-ldto">
                                <thead>
                                    <tr>
                                        <th style="width:45%; text-align:right;">Hasta Días</th>
                                        <th style="width:45%; text-align:right;">% Interés</th>
                                        <th style="width:10%; text-align:center;"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-ba-ldto"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Grid 2: Condiciones Bancarias (BA_COND) -->
                    <div class="col-sm-5">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <span><i class="glyphicon glyphicon-euro"></i> Condiciones / Comisiones (BA_COND)</span>
                                <button type="button" class="btn btn-xs btn-default" onclick="agregarFilaBaCond()">
                                    <i class="glyphicon glyphicon-plus text-success"></i> Añadir
                                </button>
                            </div>
                            <input type="hidden" id="BA_COND" name="BA_COND" value="{{ is_array(old('BA_COND')) ? json_encode(old('BA_COND')) : old('BA_COND', '[]') }}">
                            <table class="table table-bordered table-condensed gs-table-grid" id="tabla-ba-cond">
                                <thead>
                                    <tr>
                                        <th style="width:18%; text-align:center;">Tp/Doc</th>
                                        <th style="width:24%; text-align:right;">% Comisión</th>
                                        <th style="width:24%; text-align:right;">Comis.</th>
                                        <th style="width:24%; text-align:right;">Mínimo</th>
                                        <th style="width:10%; text-align:center;"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-ba-cond"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Grid 3: Prefijos CSB (BA_PREF — 4 filas fijas: CSB19, CSB32, CSB34, CSB58) -->
                    <div class="col-sm-3">
                        <div class="gs-cuadro-group">
                            <div class="gs-cuadro-title">
                                <span><i class="glyphicon glyphicon-transfer"></i> Prefijos CSB (BA_PREF)</span>
                            </div>
                            <input type="hidden" id="BA_PREF" name="BA_PREF" value="{{ is_array(old('BA_PREF')) ? json_encode(old('BA_PREF')) : old('BA_PREF', '[]') }}">
                            <table class="table table-bordered table-condensed gs-table-grid" id="tabla-ba-pref">
                                <thead>
                                    <tr>
                                        <th style="width:32%;">Norma</th>
                                        <th style="width:36%;">Prefijo</th>
                                        <th style="width:32%;" title="N = no añadir CRLF en registros CSB">CRLF</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-ba-pref"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Grid 4: Cuentas Contables (BA_CTAS — 4 filas fijas según bancos.json) -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-book"></i> Cuentas Contables Asociadas (BA_CTAS)</span>
                        <small style="color:#78716c; font-weight:normal;">Enlace contable (gsConta) por tipo de operativa</small>
                    </div>
                    <input type="hidden" id="BA_CTAS" name="BA_CTAS" value="{{ is_array(old('BA_CTAS')) ? json_encode(old('BA_CTAS')) : old('BA_CTAS', '[]') }}">
                    <table class="table table-bordered table-condensed gs-table-grid" id="tabla-ba-ctas">
                        <thead>
                            <tr>
                                <th style="width:35%;">Concepto Contable</th>
                                <th style="width:25%;">Cuenta Contable (máx. 10)</th>
                                <th style="width:40%;">Observación / Enlace</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-ba-ctas"></tbody>
                    </table>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 3: FORMATO PAGARÉS (PN13 en bancos.json -> BA_FPAG)
                 ================================================================= -->
            <div id="tab3" class="tab-pane gs-panel-body">
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-file"></i> Formato de Impresión de Pagarés (BA_FPAG)</span>
                        <button type="button" class="btn btn-xs btn-default" onclick="abrirModalVariablesPara('BA_FPAG')">
                            <i class="glyphicon glyphicon-plus-sign" style="color:#ea580c;"></i> Insertar Variable de Texto
                        </button>
                    </div>
                    <div class="gs-field">
                        <textarea id="BA_FPAG" name="BA_FPAG" rows="15" class="form-control formato-documento-textarea" placeholder="Escriba la plantilla de impresión de pagarés usando variables como <DIA_V>, <MES_V>, <AÑO_V>, <IMPO_E>, <PARA>...">{{ old('BA_FPAG') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 4: FORMATO TALONES (PN14 en bancos.json -> BA_FTAL)
                 ================================================================= -->
            <div id="tab4" class="tab-pane gs-panel-body">
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-list-alt"></i> Formato de Impresión de Talones (BA_FTAL)</span>
                        <button type="button" class="btn btn-xs btn-default" onclick="abrirModalVariablesPara('BA_FTAL')">
                            <i class="glyphicon glyphicon-plus-sign" style="color:#ea580c;"></i> Insertar Variable de Texto
                        </button>
                    </div>
                    <div class="gs-field">
                        <textarea id="BA_FTAL" name="BA_FTAL" rows="15" class="form-control formato-documento-textarea" placeholder="Escriba la plantilla de impresión de talones usando variables como <IMPO_E>, <PARA>, <IMPO_L1>, <POB>, <DIA_E>...">{{ old('BA_FTAL') }}</textarea>
                    </div>
                </div>
            </div>

        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="bancos"
               data-campos="id,BA_DENO,BA_DOM,BA_POB,BA_PROV,BA_CDP,BA_TEL,BA_FAX,BA_EMA,BA_IBAN,BA_COD,BA_OFI,BA_DC,BA_CUEN,BA_SWI,BA_RIES,BA_SIE"
               data-campos-boleanos=""
               data-campos-select="BA_TIPO,BA_MTD"
               data-campos-grid="BA_CON,BA_LDTO,BA_COND,BA_CTAS,BA_PREF"
               data-campos-textarea="BA_OBS,BA_FPAG,BA_FTAL"
               data-campos-ajenas="">
    </form>

</div>

<!-- Modal: Variables de Texto para Formato Pagarés y Talones (a_variables en bancos_client.py) -->
<div class="modal fade" id="modal-variables-bancos" tabindex="-1" role="dialog" aria-labelledby="modalVariablesLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="modalVariablesLabel" style="color:#9a3412; font-weight:700;">
                    <i class="glyphicon glyphicon-cog"></i> Variables de Formato Pagarés / Talones
                </h4>
            </div>
            <div class="modal-body" style="padding:12px 16px;">
                <p class="text-muted" style="font-size:12.5px; margin-bottom:10px;">
                    Haga clic en cualquier variable para insertarla en <strong id="lbl-destino-variable">Formato Pagarés (BA_FPAG)</strong> en la posición actual del cursor.
                </p>
                <table class="table table-bordered table-condensed table-hover" style="margin-bottom:0;">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th style="width:32%;">Variable</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-variables-bancos"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Definiciones fijas de bancos.json y bancos_client.py
    var BA_PREF_NORMAS = ['CSB19', 'CSB32', 'CSB34', 'CSB58'];
    var BA_CTAS_CONCEPTOS = [
        { nombre: 'Tesorería', desc: 'Cuenta contable principal del banco o caja (572 / 570)' },
        { nombre: 'Préstamo Corto Plazo', desc: 'Cuenta contable de préstamos / pólizas a corto plazo (520)' },
        { nombre: 'Descuento Efectos', desc: 'Cuenta contable para efectos descontados (5208 / 4311)' },
        { nombre: 'Devolución Efectos', desc: 'Cuenta contable para gestión de efectos devueltos' }
    ];
    var BA_VARIABLES_TEXTO = [
        { tag: '<DIA_V>',   desc: 'Día Vencimiento' },
        { tag: '<MES_V>',   desc: 'Mes Vencimiento' },
        { tag: '<AÑO_V>',   desc: 'Año Vencimiento' },
        { tag: '<IMPO_E>',  desc: 'Importe Euros Numérico' },
        { tag: '<PARA>',    desc: 'Cobrador' },
        { tag: '<IMPO_L1>', desc: 'Importe Alfanumérico Línea 1' },
        { tag: '<IMPO_L2>', desc: 'Importe Alfanumérico Línea 2' },
        { tag: '<POB>',     desc: 'Población Empresa' },
        { tag: '<EMP>',     desc: 'Empresa' },
        { tag: '<DIA_E>',   desc: 'Día Emisión' },
        { tag: '<MES_E>',   desc: 'Mes Emisión' },
        { tag: '<AÑO_E>',   desc: 'Año Emisión' },
        { tag: 'RC',        desc: 'Saltos de Línea (ej. RC2 --> 2 Saltos)' }
    ];

    var gridBaCon  = [];
    var gridBaLdto = [];
    var gridBaCond = [];
    var gridBaPref = [];
    var gridBaCtas = [];
    var campoDestinoVariable = 'BA_FPAG';

    function escapeHtmlBanco(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function mostrarAlertaBanco(tipo, mensaje) {
        var $al = $('#alert_bancos');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4500);
    }

    function actualizarCabeceraBanco() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#BA_DENO').val() || '').trim();
        var tipoVal = $('#BA_TIPO').val() || 'B';

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-banco').text('Banco ' + idVal + ' — ' + (denoVal || 'Sin denominación'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-bancos').attr('href', '/borrar_en_bancos/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-banco').text('Nuevo Banco / Caja');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-bancos').attr('href', '#');
        }

        if (tipoVal === 'C') {
            $('#badge-tipo-banco').removeClass('badge-tipo-b').addClass('badge-tipo-c').text('Caja');
        } else {
            $('#badge-tipo-banco').removeClass('badge-tipo-c').addClass('badge-tipo-b').text('Banco');
        }

        $('#form-bancos').attr('action', '/' + sessionStorage.accion + '_en_bancos');
    }

    function confirmarBorradoBanco() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaBanco('warning', 'Seleccione primero un banco o caja existente para poder eliminarlo.');
            return false;
        }
        return confirm('¿Desea eliminar el registro "' + idVal + ' - ' + ($('#BA_DENO').val() || '') + '"?');
    }

    function abrirEmailBanco() {
        var mail = ($('#BA_EMA').val() || '').trim();
        if (!mail) {
            mostrarAlertaBanco('info', 'No hay ninguna dirección de correo electrónico informada.');
            return;
        }
        window.location.href = 'mailto:' + encodeURIComponent(mail);
    }

    // --- VALIDACIÓN CCC ESPAÑOL Y CÁLCULO IBAN (port exacto de aa-funciones_client.py + bancos_client.py) ---
    function calcularDigitoCCC(bloque8o10) {
        var pesos = [1, 2, 4, 8, 5, 10, 9, 7, 3, 6];
        var str = bloque8o10;
        if (str.length === 8) str = '00' + str;
        var suma = 0;
        for (var i = 0; i < 10; i++) {
            suma += parseInt(str.charAt(i), 10) * pesos[i];
        }
        var dc = 11 - (suma % 11);
        if (dc === 10) return '1';
        if (dc === 11) return '0';
        return String(dc);
    }

    function chkCccJs(bco, ofi, dc, cta) {
        var ccc = (bco || '') + (ofi || '') + (dc || '') + (cta || '');
        if (ccc === '') return { err: -1, msg: '' };
        if (/^0+$/.test(ccc)) return { err: -2, msg: 'La cuenta es todo ceros.' };
        if (!/^\d{20}$/.test(ccc)) {
            return { err: 1, msg: 'La cuenta CCC debe contener exactamente 20 dígitos (4 Entidad + 4 Oficina + 2 DC + 10 Cuenta).' };
        }
        var d1 = calcularDigitoCCC(bco + ofi);
        var d2 = calcularDigitoCCC(cta);
        if (dc !== (d1 + d2)) {
            return { err: 3, msg: 'Dígito de control CCC incorrecto. Esperado: ' + d1 + d2 + '.' };
        }
        return { err: 0, msg: 'CCC válida' };
    }

    function mod97Cadena(numStr) {
        var resto = 0;
        for (var i = 0; i < numStr.length; i++) {
            resto = (resto * 10 + parseInt(numStr.charAt(i), 10)) % 97;
        }
        return resto;
    }

    function calcularIbanEsJs(bco, ofi, dc, cta) {
        var ccc = (bco || '') + (ofi || '') + (dc || '') + (cta || '');
        if (!/^\d{20}$/.test(ccc)) return null;
        var resto = mod97Cadena(ccc + '142800');
        var valor = 98 - resto;
        return 'ES' + (valor < 10 ? '0' + valor : String(valor));
    }

    function validarYCalcularIban(mostrarOk) {
        var iban = ($('#BA_IBAN').val() || '').trim().toUpperCase();
        var bco  = ($('#BA_COD').val()  || '').trim();
        var ofi  = ($('#BA_OFI').val()  || '').trim();
        var dc   = ($('#BA_DC').val()   || '').trim();
        var cta  = ($('#BA_CUEN').val() || '').trim();

        // Si se pegaron los 24 caracteres en BA_IBAN por compatibilidad con registros antiguos
        var ibanLimpio = iban.replace(/\s+/g, '');
        if (ibanLimpio.length === 24 && !bco && !ofi && !dc && !cta) {
            repartirIban24(ibanLimpio);
            iban = $('#BA_IBAN').val();
            bco  = $('#BA_COD').val();
            ofi  = $('#BA_OFI').val();
            dc   = $('#BA_DC').val();
            cta  = $('#BA_CUEN').val();
        }

        if (!bco && !ofi && !dc && !cta) {
            $('#estado-ccc-badge').html('');
            return true;
        }

        var resCcc = chkCccJs(bco, ofi, dc, cta);
        if (resCcc.err > 0) {
            $('#estado-ccc-badge').html('<span class="text-danger"><i class="glyphicon glyphicon-remove-sign"></i> ' + escapeHtmlBanco(resCcc.msg) + '</span>');
            if (mostrarOk) mostrarAlertaBanco('danger', resCcc.msg + ' Deberá corregirla o dejarla en blanco.');
            return false;
        }

        var ibanCalc = calcularIbanEsJs(bco, ofi, dc, cta);
        if (ibanCalc) {
            if (iban === '') {
                $('#BA_IBAN').val(ibanCalc);
                iban = ibanCalc;
            } else if (iban !== ibanCalc) {
                if (confirm('¿Desea sustituir el IBAN actual "' + iban + '" por el valor calculado "' + ibanCalc + '"?')) {
                    $('#BA_IBAN').val(ibanCalc);
                    iban = ibanCalc;
                }
            }
            $('#estado-ccc-badge').html('<span class="text-success"><i class="glyphicon glyphicon-ok-sign"></i> IBAN/CCC correcto (' + iban + ' ' + bco + ' ' + ofi + ' ' + dc + ' ' + cta + ')</span>');
            if (mostrarOk) mostrarAlertaBanco('success', 'Cuenta bancaria e IBAN (' + ibanCalc + ') validados correctamente.');
        }
        return true;
    }

    function repartirIban24(raw) {
        var limpio = String(raw || '').replace(/[\s\-]/g, '').toUpperCase();
        if (limpio.length === 24) {
            $('#BA_IBAN').val(limpio.substring(0, 4));
            $('#BA_COD').val(limpio.substring(4, 8));
            $('#BA_OFI').val(limpio.substring(8, 12));
            $('#BA_DC').val(limpio.substring(12, 14));
            $('#BA_CUEN').val(limpio.substring(14, 24));
            return true;
        }
        return false;
    }

    function copiarIbanPortapapeles() {
        var completo = ($('#BA_IBAN').val() || '').trim().toUpperCase() +
                       ($('#BA_COD').val()  || '').trim() +
                       ($('#BA_OFI').val()  || '').trim() +
                       ($('#BA_DC').val()   || '').trim() +
                       ($('#BA_CUEN').val() || '').trim();
        if (!completo) {
            mostrarAlertaBanco('info', 'No hay cuenta bancaria para copiar.');
            return;
        }
        var bloques = completo.match(/.{1,4}/g);
        var formateado = bloques ? bloques.join(' ') : completo;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(formateado).then(function () {
                mostrarAlertaBanco('success', 'IBAN copiado al portapapeles: <strong>' + escapeHtmlBanco(formateado) + '</strong>');
            });
        } else {
            window.prompt('Copie el IBAN completo:', formateado);
        }
    }

    function pegarIbanPortapapeles() {
        var aplicar = function (texto) {
            if (!texto) return;
            if (repartirIban24(texto)) {
                validarYCalcularIban(false);
                mostrarAlertaBanco('success', 'IBAN pegado y desglosado correctamente.');
            } else {
                mostrarAlertaBanco('danger', 'Formato de cuenta bancaria incorrecto. Debe contener 24 caracteres (ej. ES60 0182 3356 9402 0154 0719).');
            }
        };
        if (navigator.clipboard && navigator.clipboard.readText) {
            navigator.clipboard.readText().then(aplicar).catch(function () {
                aplicar(window.prompt('Pegue el IBAN completo (24 caracteres):', ''));
            });
        } else {
            aplicar(window.prompt('Pegue el IBAN completo (24 caracteres):', ''));
        }
    }

    // --- NORMALIZACIÓN Y RENDERIZADO DE LAS 5 REJILLAS DE BANCOS ---
    function parsearGridSeguro(raw) {
        if (!raw) return [];
        if (Array.isArray(raw)) return raw;
        if (typeof raw === 'string') {
            try {
                var dec = JSON.parse(raw);
                return Array.isArray(dec) ? dec : [];
            } catch (e) {
                return [];
            }
        }
        return [];
    }

    function extraerCelda(row, idx) {
        if (row === null || row === undefined) return '';
        if (Array.isArray(row)) return row[idx] !== undefined && row[idx] !== null ? String(row[idx]) : '';
        if (typeof row === 'object') {
            if (row['c' + idx] !== undefined && row['c' + idx] !== null) return String(row['c' + idx]);
            if (row[idx] !== undefined && row[idx] !== null) return String(row[idx]);
            return '';
        }
        return idx === 0 ? String(row) : '';
    }

    // 1. BA_CON (Contactos: Contacto, Cargo, Teléfono, Email)
    function cargarBaConDesdeRaw(raw) {
        var arr = parsearGridSeguro(raw);
        gridBaCon = arr.map(function (r) {
            return { c0: extraerCelda(r, 0), c1: extraerCelda(r, 1), c2: extraerCelda(r, 2), c3: extraerCelda(r, 3) };
        });
        renderBaCon();
    }
    function renderBaCon() {
        var $tb = $('#tbody-ba-con').empty();
        if (!gridBaCon.length) {
            $tb.append('<tr><td colspan="5" class="text-center text-muted" style="padding:10px;">Sin contactos definidos. Pulse "Añadir Contacto".</td></tr>');
            return;
        }
        gridBaCon.forEach(function (c, i) {
            $tb.append(
                '<tr>' +
                '<td><input type="text" class="form-control-grid in-bacon-0" value="' + escapeHtmlBanco(c.c0) + '" placeholder="Nombre contacto"></td>' +
                '<td><input type="text" class="form-control-grid in-bacon-1" value="' + escapeHtmlBanco(c.c1) + '" placeholder="Director / Gestor"></td>' +
                '<td><input type="text" class="form-control-grid in-bacon-2" value="' + escapeHtmlBanco(c.c2) + '" placeholder="Teléfono"></td>' +
                '<td><input type="email" class="form-control-grid in-bacon-3" value="' + escapeHtmlBanco(c.c3) + '" placeholder="correo@banco.es"></td>' +
                '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-danger" onclick="eliminarFilaBaCon(' + i + ')"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                '</tr>'
            );
        });
    }
    function sincronizarBaConDesdeDOM() {
        var list = [];
        $('#tbody-ba-con tr').each(function () {
            var $r = $(this);
            if (!$r.find('.in-bacon-0').length) return;
            list.push({
                c0: ($r.find('.in-bacon-0').val() || '').trim(),
                c1: ($r.find('.in-bacon-1').val() || '').trim(),
                c2: ($r.find('.in-bacon-2').val() || '').trim(),
                c3: ($r.find('.in-bacon-3').val() || '').trim()
            });
        });
        gridBaCon = list;
    }
    function agregarFilaBaCon() {
        sincronizarBaConDesdeDOM();
        gridBaCon.push({ c0: '', c1: '', c2: '', c3: '' });
        renderBaCon();
    }
    function eliminarFilaBaCon(idx) {
        sincronizarBaConDesdeDOM();
        gridBaCon.splice(idx, 1);
        renderBaCon();
    }

    // 2. BA_LDTO (Lista de Descuentos: Hasta Días, % Interés)
    function cargarBaLdtoDesdeRaw(raw) {
        var arr = parsearGridSeguro(raw);
        gridBaLdto = arr.map(function (r) {
            return { c0: extraerCelda(r, 0), c1: extraerCelda(r, 1) };
        });
        renderBaLdto();
    }
    function renderBaLdto() {
        var $tb = $('#tbody-ba-ldto').empty();
        if (!gridBaLdto.length) {
            $tb.append('<tr><td colspan="3" class="text-center text-muted" style="padding:10px;">Sin tramos de descuento.</td></tr>');
            return;
        }
        gridBaLdto.forEach(function (r, i) {
            $tb.append(
                '<tr>' +
                '<td><input type="number" step="1" class="form-control-grid in-baldto-0" style="text-align:right;" value="' + escapeHtmlBanco(r.c0) + '" placeholder="30"></td>' +
                '<td><input type="number" step="0.01" class="form-control-grid in-baldto-1" style="text-align:right;" value="' + escapeHtmlBanco(r.c1) + '" placeholder="0.00"></td>' +
                '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-danger" onclick="eliminarFilaBaLdto(' + i + ')"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                '</tr>'
            );
        });
    }
    function sincronizarBaLdtoDesdeDOM() {
        var list = [];
        $('#tbody-ba-ldto tr').each(function () {
            var $r = $(this);
            if (!$r.find('.in-baldto-0').length) return;
            list.push({
                c0: ($r.find('.in-baldto-0').val() || '').trim(),
                c1: ($r.find('.in-baldto-1').val() || '').trim()
            });
        });
        gridBaLdto = list;
    }
    function agregarFilaBaLdto() {
        sincronizarBaLdtoDesdeDOM();
        gridBaLdto.push({ c0: '', c1: '' });
        renderBaLdto();
    }
    function eliminarFilaBaLdto(idx) {
        sincronizarBaLdtoDesdeDOM();
        gridBaLdto.splice(idx, 1);
        renderBaLdto();
    }

    // 3. BA_COND (Condiciones: Tp/Doc, % Comisión, Comis, Mínimo)
    function cargarBaCondDesdeRaw(raw) {
        var arr = parsearGridSeguro(raw);
        gridBaCond = arr.map(function (r) {
            return { c0: extraerCelda(r, 0), c1: extraerCelda(r, 1), c2: extraerCelda(r, 2), c3: extraerCelda(r, 3) };
        });
        renderBaCond();
    }
    function renderBaCond() {
        var $tb = $('#tbody-ba-cond').empty();
        if (!gridBaCond.length) {
            $tb.append('<tr><td colspan="5" class="text-center text-muted" style="padding:10px;">Sin condiciones configuradas.</td></tr>');
            return;
        }
        gridBaCond.forEach(function (r, i) {
            $tb.append(
                '<tr>' +
                '<td><input type="text" maxlength="1" class="form-control-grid in-bacond-0" style="text-align:center; text-transform:uppercase;" value="' + escapeHtmlBanco(r.c0) + '"></td>' +
                '<td><input type="number" step="0.01" class="form-control-grid in-bacond-1" style="text-align:right;" value="' + escapeHtmlBanco(r.c1) + '"></td>' +
                '<td><input type="number" step="0.01" class="form-control-grid in-bacond-2" style="text-align:right;" value="' + escapeHtmlBanco(r.c2) + '"></td>' +
                '<td><input type="number" step="0.01" class="form-control-grid in-bacond-3" style="text-align:right;" value="' + escapeHtmlBanco(r.c3) + '"></td>' +
                '<td style="text-align:center;"><button type="button" class="btn btn-xs btn-danger" onclick="eliminarFilaBaCond(' + i + ')"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                '</tr>'
            );
        });
    }
    function sincronizarBaCondDesdeDOM() {
        var list = [];
        $('#tbody-ba-cond tr').each(function () {
            var $r = $(this);
            if (!$r.find('.in-bacond-0').length) return;
            list.push({
                c0: ($r.find('.in-bacond-0').val() || '').trim().toUpperCase(),
                c1: ($r.find('.in-bacond-1').val() || '').trim(),
                c2: ($r.find('.in-bacond-2').val() || '').trim(),
                c3: ($r.find('.in-bacond-3').val() || '').trim()
            });
        });
        gridBaCond = list;
    }
    function agregarFilaBaCond() {
        sincronizarBaCondDesdeDOM();
        gridBaCond.push({ c0: '', c1: '', c2: '', c3: '' });
        renderBaCond();
    }
    function eliminarFilaBaCond(idx) {
        sincronizarBaCondDesdeDOM();
        gridBaCond.splice(idx, 1);
        renderBaCond();
    }

    // 4. BA_PREF (Prefijos CSB: 4 filas fijas CSB19, CSB32, CSB34, CSB58)
    function cargarBaPrefDesdeRaw(raw) {
        var arr = parsearGridSeguro(raw);
        gridBaPref = BA_PREF_NORMAS.map(function (norma, idx) {
            var r = arr[idx] || {};
            return { c0: extraerCelda(r, 0), c1: extraerCelda(r, 1) };
        });
        renderBaPref();
    }
    function renderBaPref() {
        var $tb = $('#tbody-ba-pref').empty();
        BA_PREF_NORMAS.forEach(function (norma, idx) {
            var r = gridBaPref[idx] || { c0: '', c1: '' };
            $tb.append(
                '<tr>' +
                '<td><strong>' + norma + '</strong></td>' +
                '<td><input type="text" maxlength="3" class="form-control-grid in-bapref-0" style="text-align:center;" value="' + escapeHtmlBanco(r.c0) + '"></td>' +
                '<td><select class="form-control-grid in-bapref-1">' +
                    '<option value=""' + (r.c1 !== 'N' ? ' selected' : '') + '>Sí</option>' +
                    '<option value="N"' + (r.c1 === 'N' ? ' selected' : '') + '>N</option>' +
                '</select></td>' +
                '</tr>'
            );
        });
    }

    // 5. BA_CTAS (Cuentas Contables: 4 filas fijas, 1 subcolumna c0 en schema)
    function cargarBaCtasDesdeRaw(raw) {
        var arr = parsearGridSeguro(raw);
        gridBaCtas = BA_CTAS_CONCEPTOS.map(function (item, idx) {
            var r = arr[idx];
            return { c0: extraerCelda(r, 0) };
        });
        renderBaCtas();
    }
    function renderBaCtas() {
        var $tb = $('#tbody-ba-ctas').empty();
        BA_CTAS_CONCEPTOS.forEach(function (item, idx) {
            var r = gridBaCtas[idx] || { c0: '' };
            $tb.append(
                '<tr>' +
                '<td><strong>' + item.nombre + '</strong></td>' +
                '<td><input type="text" maxlength="10" class="form-control-grid in-bactas-0" style="font-family:monospace; font-weight:600;" value="' + escapeHtmlBanco(r.c0) + '" placeholder="Ej: 5720000001"></td>' +
                '<td class="text-muted" style="font-size:11.5px;">' + item.desc + '</td>' +
                '</tr>'
            );
        });
    }

    // --- VARIABLES DE TEXTO (a_variables en bancos_client.py) ---
    function abrirModalVariablesPara(campoId) {
        campoDestinoVariable = campoId;
        var titulo = (campoId === 'BA_FTAL') ? 'Formato Talones (BA_FTAL)' : 'Formato Pagarés (BA_FPAG)';
        $('#lbl-destino-variable').text(titulo);
        $('#modal-variables-bancos').modal('show');
    }

    function insertarVariableEnTextarea(tag) {
        var el = document.getElementById(campoDestinoVariable);
        if (!el) return;
        var start = el.selectionStart || el.value.length;
        var end = el.selectionEnd || el.value.length;
        el.value = el.value.substring(0, start) + tag + el.value.substring(end);
        el.focus();
        el.selectionStart = el.selectionEnd = start + tag.length;
        $('#modal-variables-bancos').modal('hide');
    }

    // --- SERIALIZACIÓN ANTES DE ENVIAR EL FORMULARIO ---
    function serializarGridsBanco() {
        // BA_CON
        sincronizarBaConDesdeDOM();
        var conPayload = gridBaCon.filter(function (c) { return c.c0 || c.c1 || c.c2 || c.c3; });
        $('#BA_CON').val(JSON.stringify(conPayload));

        // BA_LDTO
        sincronizarBaLdtoDesdeDOM();
        var ldtoPayload = gridBaLdto.filter(function (r) { return r.c0 !== '' || r.c1 !== ''; });
        $('#BA_LDTO').val(JSON.stringify(ldtoPayload));

        // BA_COND
        sincronizarBaCondDesdeDOM();
        var condPayload = gridBaCond.filter(function (r) { return r.c0 || r.c1 !== '' || r.c2 !== '' || r.c3 !== ''; });
        $('#BA_COND').val(JSON.stringify(condPayload));

        // BA_PREF (mantener las 4 posiciones si hay algún dato)
        var prefPayload = [];
        var tienePref = false;
        $('#tbody-ba-pref tr').each(function () {
            var p0 = ($(this).find('.in-bapref-0').val() || '').trim();
            var p1 = ($(this).find('.in-bapref-1').val() || '').trim();
            if (p0 || p1) tienePref = true;
            prefPayload.push({ c0: p0, c1: p1 });
        });
        $('#BA_PREF').val(JSON.stringify(tienePref ? prefPayload : []));

        // BA_CTAS (mantener las 4 posiciones si hay alguna cuenta)
        var ctasPayload = [];
        var tieneCtas = false;
        $('#tbody-ba-ctas tr').each(function () {
            var cta = ($(this).find('.in-bactas-0').val() || '').trim();
            if (cta) tieneCtas = true;
            ctasPayload.push({ c0: cta });
        });
        $('#BA_CTAS').val(JSON.stringify(tieneCtas ? ctasPayload : []));
    }

    function prepararEnvioBanco() {
        if (!validarYCalcularIban(false)) {
            mostrarAlertaBanco('danger', 'Revise el dígito de control de la cuenta corriente (CCC) o déjela en blanco antes de guardar.');
            return false;
        }
        serializarGridsBanco();
        if (!confirm('¿Desea guardar los datos de este banco/caja?')) {
            return false;
        }
        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    function cargarBancoPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/bancos/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'bancos');
                } else if (!silencioso) {
                    mostrarAlertaBanco('warning', 'No se encontró ningún banco con código "' + escapeHtmlBanco(id) + '".');
                }
            }
        });
    }

    function refrescarTodosLosGridsBancoDesdeInputs() {
        cargarBaConDesdeRaw($('#BA_CON').val());
        cargarBaLdtoDesdeRaw($('#BA_LDTO').val());
        cargarBaCondDesdeRaw($('#BA_COND').val());
        cargarBaPrefDesdeRaw($('#BA_PREF').val());
        cargarBaCtasDesdeRaw($('#BA_CTAS').val());
    }

    $(document).ready(function () {
        var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
        var ruta_actual = window.location.href;
        var ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        // Entidad activa
        sessionStorage.entidad = 'bancos';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>

        // Poblar tabla del modal de Variables Texto
        var $tbVars = $('#tbody-variables-bancos').empty();
        BA_VARIABLES_TEXTO.forEach(function (v) {
            $tbVars.append(
                '<tr class="var-chip-row" onclick="insertarVariableEnTextarea(\'' + v.tag + '\')">' +
                '<td><code style="font-weight:700; color:#c2410c;">' + escapeHtmlBanco(v.tag) + '</code></td>' +
                '<td>' + escapeHtmlBanco(v.desc) + '</td>' +
                '</tr>'
            );
        });

        // Actualizar destino de variable según la pestaña activa
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr('href');
            if (target === '#tab4') {
                campoDestinoVariable = 'BA_FTAL';
                $('#lbl-destino-variable').text('Formato Talones (BA_FTAL)');
            } else if (target === '#tab3') {
                campoDestinoVariable = 'BA_FPAG';
                $('#lbl-destino-variable').text('Formato Pagarés (BA_FPAG)');
            }
        });

        // Inicialización de grids desde old()
        refrescarTodosLosGridsBancoDesdeInputs();

        // Compatibilidad si BA_IBAN antiguo viene con los 24 caracteres juntos
        var ibanInit = ($('#BA_IBAN').val() || '').replace(/\s+/g, '');
        if (ibanInit.length === 24 && !($('#BA_COD').val() || '').trim()) {
            repartirIban24(ibanInit);
        }

        actualizarCabeceraBanco();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            cargarBancoPorId(idInicial, true);
        }

        // Botón Nuevo
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#form-bancos input[type="text"], #form-bancos input[type="email"], #form-bancos input[type="number"], #form-bancos textarea').val('');
            $('#BA_TIPO').val('B');
            $('#BA_MTD').val('S');
            $('#BA_RIES, #BA_SIE').val('0.00');
            $('#BA_CON, #BA_LDTO, #BA_COND, #BA_PREF, #BA_CTAS').val('[]');
            $('#estado-ccc-badge').html('');
            refrescarTodosLosGridsBancoDesdeInputs();
            actualizarCabeceraBanco();
            $('#BA_DENO').focus();
        });

        // Búsqueda directa al teclear código de banco en modo alta (a_LEE:s,,s)
        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            if (/^\d+$/.test(cod) && cod.length < 2) {
                cod = ('00' + cod).slice(-2);
                $(this).val(cod);
            }
            cargarBancoPorId(cod, true);
        });

        // Validación automática de CCC e IBAN al salir de BA_CUEN o BA_IBAN (a_chk_ctacte|a_chk_iban)
        $('#BA_CUEN, #BA_IBAN').on('blur', function () {
            validarYCalcularIban(false);
        });

        // Pegar directo de IBAN de 24 dígitos en BA_IBAN
        $('#BA_IBAN').on('paste', function (e) {
            var pasted = (e.originalEvent && e.originalEvent.clipboardData) ? e.originalEvent.clipboardData.getData('text') : '';
            if (pasted && pasted.replace(/[\s\-]/g, '').length === 24) {
                e.preventDefault();
                repartirIban24(pasted);
                validarYCalcularIban(false);
            }
        });

        $('#BA_DENO').on('input', actualizarCabeceraBanco);
    });

    // Evento disparado desde functions.js (escribirDatos) al seleccionar un banco en el buscador
    $(document).on('registro:cargado', function (event, registro, entidad) {
        if (entidad !== 'bancos' || !registro) return;

        // Compatibilidad si BA_IBAN guardado en BBDD tuviera 24 caracteres enteros
        var rawIban = String(registro.BA_IBAN || '').replace(/\s+/g, '');
        if (rawIban.length === 24 && !registro.BA_COD) {
            repartirIban24(rawIban);
        }

        if (!registro.BA_TIPO) $('#BA_TIPO').val('B');
        if (!registro.BA_MTD) $('#BA_MTD').val('S');

        cargarBaConDesdeRaw(registro.BA_CON);
        cargarBaLdtoDesdeRaw(registro.BA_LDTO);
        cargarBaCondDesdeRaw(registro.BA_COND);
        cargarBaPrefDesdeRaw(registro.BA_PREF);
        cargarBaCtasDesdeRaw(registro.BA_CTAS);

        $('#estado-ccc-badge').html('');
        actualizarCabeceraBanco();
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
