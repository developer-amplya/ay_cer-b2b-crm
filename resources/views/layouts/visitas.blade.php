@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.crm_menu')

<style>
    /* Estilos del sistema CRM unificado - Tema Corporativo Ámbar/Naranja */
    .page-title {
        color: #1e293b;
        font-weight: 700;
        margin-top: 10px;
        margin-bottom: 15px;
    }
    .page-title .bi {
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
    .header-badge-status {
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 700;
        margin-left: 8px;
    }
    .badge-status-p { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .badge-status-r { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status-a { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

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
        padding: 8px 16px;
        margin-right: 3px;
        color: #44403c;
        background: transparent;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.15s ease-in-out;
    }
    #tabs.gs-tabs .nav-link:hover {
        background: #fff7ed;
        border-color: #fed7aa #fed7aa transparent;
    }
    #tabs.gs-tabs .nav-link.active,
    #tabs.gs-tabs .nav-link.active:hover,
    #tabs.gs-tabs .nav-link.active:focus {
        color: #c2410c;
        background: #ffffff;
        border: 1px solid #fed7aa;
        border-bottom-color: transparent;
        font-weight: 700;
    }
    #form-visitas .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 16px 20px;
    }
    #form-visitas .gs-row {
        margin-bottom: 10px;
    }
    #form-visitas .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-visitas .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 8px;
        font-size: 13px;
    }
    #form-visitas .gs-field .form-select {          /* BS5: los select usan .form-select */
        width: 100% !important;
        height: 34px;
        padding: 5px 2rem 5px 8px;
        font-size: 13px;
    }
    #form-visitas .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-visitas .gs-fk-group .gs-fk-code {
        width: 70px !important;
        flex: 0 0 70px;
        text-align: center;
        font-weight: 600;
    }
    #form-visitas .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
        min-width: 0;            /* sin esto el input no encoge y empuja los botones fuera de la columna */
    }
    #form-visitas .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 30px;
        padding: 4px 7px;
        margin-left: 0;
    }
    #form-visitas .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 12px 14px 8px 14px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-visitas .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -6px;
        margin-bottom: 10px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 4px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    #form-visitas textarea.form-control {
        font-family: inherit;
        font-size: 13px;
        line-height: 1.45;
        border: 1px solid #cbd5e1;
    }
    .gs-banner-section {
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fed7aa;
        font-weight: 700;
        text-align: center;
        padding: 5px 10px;
        border-radius: 5px;
        margin-bottom: 10px;
        letter-spacing: 0.04em;
    }
    .table-visitas-grid {
        margin-bottom: 6px;
        background: #ffffff;
    }
    .table-visitas-grid th {
        background: #f8fafc;
        font-size: 11.5px;
        font-weight: 700;
        color: #475569;
        border-bottom: 2px solid #cbd5e1 !important;
        vertical-align: middle !important;
    }
    .table-visitas-grid td {
        font-size: 12px;
        vertical-align: middle !important;
    }
    .table-visitas-grid tfoot th {
        background: #f1f5f9;
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        border-top: 2px solid #cbd5e1 !important;
    }
</style>

<div class="container" id="bodyContent">
    <!-- Encabezado de página -->
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; margin-bottom:10px;">
        <h2 class="page-title" style="margin:0;">
            CRM <span class="bi bi-chevron-right"></span> Registro Visitas / Acciones Comerciales
            <span class="header-info-pill" id="lbl-cabecera-activa">
                {{ old('id') ? ('Visita Nº ' . old('id') . ' — ' . old('VI_FEC', date('d/m/Y')) . ' · ' . (old('CL_DENO') ?: 'Sin asignar')) : 'Nueva Visita / Sin selección' }}
            </span>
            <span class="header-badge-status {{ old('VI_EST') == 'R' ? 'badge-status-r' : (old('VI_EST') == 'A' ? 'badge-status-a' : 'badge-status-p') }}" id="badge-estado-visita">
                {{ old('VI_EST') == 'R' ? 'Resuelta' : (old('VI_EST') == 'A' ? 'Archivada' : 'Pendiente') }}
            </span>
        </h2>
    </div>

    <!-- Formulario de visitas -->
    <form method="POST" action="/{{ $accionInicial ?? 'insertar' }}_en_visitas" id="form-visitas" data-entidad="visitas" onsubmit="guardarFormVisitas()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada (P3 en visitas.json) -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar -->
            <a id="teclado-borrar" class="borrar-visitas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Seguro que quieres borrar esta visita?');" href="#">
                <i class="bi bi-trash"></i> <u>B</u>orrar
            </a>

            <!-- B7: Listados (a_SEL_INFO) -->
            <button type="button" id="btn-vi-listados" class="btn btn-custom btn-custom-blue" data-bs-toggle="modal" data-bs-target="#modal-listados-visitas" title="Listados de Visitas Comerciales">
                <i class="bi bi-card-list"></i> <u>L</u>istados
            </button>

            <!-- B9: Mensajería (a_msjp) -->
            <button type="button" id="btn-vi-mensajeria" class="btn btn-custom btn-custom-blue" data-bs-toggle="modal" data-bs-target="#modal-mensajeria-vi" title="Enviar a Mensajería Programada">
                <i class="bi bi-envelope"></i> Mensajería
            </button>

            <!-- B10: Ir a Clientes o Futuros Clientes (a_ver_vent) -->
            <button type="button" id="btn-vi-ir-ficha" class="btn btn-custom btn-custom-blue" title="Abrir ficha del Cliente o Lead en nueva ventana">
                <i class="bi bi-person"></i> Ir a Ficha
            </button>

            <!-- B14: Crear Evento Outlook / Calendario iCal (a_iCal) -->
            <button type="button" id="btn-vi-ical" class="btn btn-custom btn-custom-blue" title="Descargar recordatorio iCalendar (.ics) para Outlook o Google Calendar">
                <i class="bi bi-calendar3"></i> Evento iCal
            </button>

            <!-- BTS: Buscar (a_CREA_INFO) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Buscar Visitas" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="visitas" data-campos-mostrar="id,VI_FEC,VI_HORA,VI_TIPC,VI_CCL,CL_DENO,VI_EST" data-campos-cabecera="Visita, Fecha, Hora, Tipo, Cód. Entidad, Nombre / Razón Social, Estado">
                <i class="bi bi-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="bi bi-box-arrow-up-right"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="bi bi-plus-circle"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" id="teclado-guardar" onClick="javascript: return confirm('¿Guardamos la visita?');" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="bi bi-floppy"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line7_2" title="Ayuda del formulario">
                <i class="bi bi-question-circle"></i> Ayuda
            </a>
            @if (!empty($volverAFicha))
            <!-- Volver a la ficha desde la que se abrió la visita (p. ej. un futuro cliente) -->
            <a href="#" class="btn btn-custom btn-custom-blue btn-volver-visitas" title="Volver a donde estabas">
                <i class="bi bi-arrow-left"></i> <u>V</u>olver
            </a>
            @endif
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_visitas" class="alert" style="display:none;"></div>

        <!-- =====================================================================
             3 PESTAÑAS SEGÚN 03_ventanas_gspgs/ventanas/visitas.json:
             1. General (PN11) | 2. Gastos (PN13) | 3. Documentos (PN12)
             ===================================================================== -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="nav-item"><a class="nav-link active" href="#tab1" data-bs-toggle="tab"><i class="bi bi-list-ul"></i> 1. General</a></li>
            <li class="nav-item"><a class="nav-link" href="#tab2" data-bs-toggle="tab"><i class="bi bi-cash-coin"></i> 2. Gastos</a></li>
            <li class="nav-item"><a class="nav-link" href="#tab3" data-bs-toggle="tab"><i class="bi bi-folder2-open"></i> 3. Documentos</a></li>
        </ul>

        <div class="tab-content clearfix">

            <!-- =================================================================
                 PESTAÑA 1: GENERAL (PN11 en visitas.json)
                 ================================================================= -->
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Planificación, Acción y Estado -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="bi bi-calendar3"></i> Identificación y Estado de la Acción Comercial</span>
                    </div>

                    <div class="row gs-row">
                        <!-- Código Visita (CDVI) -->
                        <div class="col-sm-2 gs-field">
                            <label for="id">Visita (Cód.):</label>
                            <input type="text" id="id" name="id" maxlength="5" class="form-control" value="{{ old('id') }}" readonly="readonly" style="font-weight:700; text-align:center; background:#f8fafc;">
                        </div>

                        <!-- Fecha Programada (VI_FEC) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_FEC"><span class="asterisco" style="color:#ef4444;">*</span> Fecha:</label>
                            <input type="text" id="VI_FEC" name="VI_FEC" class="form-control calendario" value="{{ old('VI_FEC', date('d/m/Y')) }}" required="required" placeholder="dd/mm/aaaa" style="text-align:center;">
                        </div>

                        <!-- Hora Programada (VI_HORA) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_HORA"><span class="asterisco" style="color:#ef4444;">*</span> Hora:</label>
                            <input type="text" id="VI_HORA" name="VI_HORA" maxlength="5" class="form-control" value="{{ old('VI_HORA', date('H:i')) }}" required="required" placeholder="hh:mm" style="text-align:center;">
                        </div>

                        <!-- Tipo Acción Comercial (VI_TPAC / AC_DENO) -->
                        <div class="col-sm-3 gs-field">
                            <label for="AX_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Acción Comercial:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="VI_TPAC" name="VI_TPAC" class="form-control gs-fk-code" value="{{ old('VI_TPAC') }}" readonly="readonly" required="required">
                                <input type="text" id="AX_DENO" name="AX_DENO" class="form-control gs-fk-deno" value="{{ old('AX_DENO') }}" readonly="readonly" placeholder="Elige acción...">
                                <button type="button" class="in-form-btn buscar-clave-ajena" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="fcli_acs" data-campos-mostrar="id,AX_DENO" data-campos-cabecera="Código, Denominación" title="Buscar acción comercial">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar acción" data-entidad="fcli_acs">
                                    <i class="bi bi-dash-circle"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Estado (VI_EST) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_EST"><span class="asterisco" style="color:#ef4444;">*</span> Estado:</label>
                            <select id="VI_EST" name="VI_EST" class="form-select" required="required" onchange="actualizarBadgeEstado(this.value)">
                                <option value="P" {{ (old('VI_EST', 'P') == 'P') ? 'selected' : '' }}>P - Pendiente</option>
                                <option value="R" {{ (old('VI_EST') == 'R') ? 'selected' : '' }}>R - Resuelta</option>
                                <option value="A" {{ (old('VI_EST') == 'A') ? 'selected' : '' }}>A - Archivada</option>
                            </select>
                        </div>

                        <!-- Visitado (VI_VISI) -->
                        <div class="col-sm-1 gs-field text-center">
                            <label for="VI_VISI">¿Visitado?:</label>
                            <div style="margin-top:6px;">
                                <input type="checkbox" id="VI_VISI" name="VI_VISI" value="1" {{ old('VI_VISI') == '1' ? 'checked' : '' }} style="transform: scale(1.3); cursor:pointer;">
                            </div>
                        </div>
                    </div>

                    <div class="row gs-row">
                        <!-- Fecha Resolución (VI_FRES) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_FRES">F. Resolución:</label>
                            <input type="text" id="VI_FRES" name="VI_FRES" class="form-control calendario" value="{{ old('VI_FRES') }}" placeholder="dd/mm/aaaa" style="text-align:center;">
                        </div>

                        <!-- Grado de Interés (VI_INT) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_INT">Grado de Interés:</label>
                            <select id="VI_INT" name="VI_INT" class="form-select">
                                <option value="1" {{ (old('VI_INT') == '1') ? 'selected' : '' }}>1 - Muy Bajo</option>
                                <option value="2" {{ (old('VI_INT') == '2') ? 'selected' : '' }}>2 - Bajo</option>
                                <option value="3" {{ (old('VI_INT', '3') == '3') ? 'selected' : '' }}>3 - Medio</option>
                                <option value="4" {{ (old('VI_INT') == '4') ? 'selected' : '' }}>4 - Alto</option>
                                <option value="5" {{ (old('VI_INT') == '5') ? 'selected' : '' }}>5 - Muy Alto</option>
                            </select>
                        </div>

                        <!-- Usuario creador (VI_USU) -->
                        <div class="col-sm-3 gs-field">
                            <label for="VI_USU">Usuario del Sistema:</label>
                            <input type="text" id="VI_USU" name="VI_USU" class="form-control" value="{{ old('VI_USU', Auth::user()->nombre ?? Auth::user()->name) }}" readonly="readonly" style="background:#f8fafc; font-weight:600;">
                        </div>

                        <!-- Fecha Valor (VI_FVAL) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_FVAL">Fecha Valor:</label>
                            <input type="text" id="VI_FVAL" name="VI_FVAL" class="form-control calendario" value="{{ old('VI_FVAL') }}" placeholder="dd/mm/aaaa" style="text-align:center;">
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Destinatario y Asignación Comercial -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="bi bi-person"></i> Destinatario (Cliente / Futuro Cliente) y Comercial</span>
                    </div>

                    <div class="row gs-row">
                        <!-- Tipo Entidad (VI_TIPC) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_TIPC">Tipo Destinatario:</label>
                            <select id="VI_TIPC" name="VI_TIPC" class="form-select" onchange="cambiarTipoEntidadVisita(this.value)">
                                <option value="C" {{ (old('VI_TIPC', 'C') == 'C') ? 'selected' : '' }}>C - Cliente</option>
                                <option value="F" {{ (old('VI_TIPC') == 'F') ? 'selected' : '' }}>F - Futuro Cliente</option>
                            </select>
                        </div>

                        <!-- Entidad (VI_CCL / CL_DENO) -->
                        <div class="col-sm-6 gs-field">
                            <label for="CL_DENO" id="lbl-nombre-entidad">Cliente / Lead:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="VI_CCL" name="VI_CCL" class="form-control gs-fk-code" value="{{ old('VI_CCL') }}" readonly="readonly">
                                <input type="text" id="CL_DENO" name="CL_DENO" class="form-control gs-fk-deno" value="{{ old('CL_DENO') }}" readonly="readonly" placeholder="Elige destinatario...">
                                <button type="button" id="btn-buscar-ccl" class="in-form-btn buscar-clave-ajena" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO,CL_POB,CL_TEL,CL_EMA" data-campos-cabecera="Código, Razón Social, Población, Teléfono, Email" title="Buscar destinatario">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar destinatario" id="btn-borrar-ccl" data-entidad="clientes">
                                    <i class="bi bi-dash-circle"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Persona de Contacto (VI_PCON) -->
                        <div class="col-sm-4 gs-field">
                            <label for="VI_PCON">Persona de Contacto:</label>
                            <input type="text" id="VI_PCON" name="VI_PCON" maxlength="100" class="form-control" value="{{ old('VI_PCON') }}" placeholder="Contacto habitual...">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <!-- Comercial / Captador (VI_VD / VD_DENO) -->
                        <div class="col-sm-6 gs-field">
                            <label for="VD_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Captador / Comercial Asignado:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="VI_VD" name="VI_VD" class="form-control gs-fk-code" value="{{ old('VI_VD', $captador['VI_VD'] ?? '') }}" readonly="readonly" required="required">
                                <input type="text" id="VD_DENO" name="VD_DENO" class="form-control gs-fk-deno" value="{{ old('VD_DENO', $captador['VD_DENO'] ?? '') }}" readonly="readonly" placeholder="Elige consultor...">
                                {{-- Un vendedor graba siempre con su código (visitasRequest): solo el administrador elige captador --}}
                                @unless (auth()->user()->es_vendedor ?? false)
                                <button type="button" class="in-form-btn buscar-clave-ajena" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_TEL" data-campos-cabecera="Código, Comercial, Teléfono" title="Buscar vendedor">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar vendedor" data-entidad="vendedores">
                                    <i class="bi bi-dash-circle"></i>
                                </button>
                                @endunless
                            </div>
                        </div>

                        <!-- Hora Real de Visita (VI_HORAR) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_HORAR">Hora Real:</label>
                            <input type="text" id="VI_HORAR" name="VI_HORAR" maxlength="5" class="form-control" value="{{ old('VI_HORAR') }}" placeholder="hh:mm" style="text-align:center;">
                        </div>

                        <!-- Horas Duración (VI_HORAS) -->
                        <div class="col-sm-2 gs-field">
                            <label for="VI_HORAS">Duración (Horas):</label>
                            <input type="number" step="0.01" min="0" id="VI_HORAS" name="VI_HORAS" class="form-control" value="{{ old('VI_HORAS', '0.00') }}" style="text-align:right;">
                        </div>

                        <!-- Kilómetros (VI_KMS) -->
                        <div class="col-sm-1 gs-field">
                            <label for="VI_KMS">Kms:</label>
                            <input type="number" step="1" min="0" id="VI_KMS" name="VI_KMS" class="form-control" value="{{ old('VI_KMS', '0') }}" style="text-align:right;">
                        </div>

                        <!-- Dietas (VI_DIETAS) -->
                        <div class="col-sm-1 gs-field">
                            <label for="VI_DIETAS">Dietas €:</label>
                            <input type="number" step="0.01" min="0" id="VI_DIETAS" name="VI_DIETAS" class="form-control" value="{{ old('VI_DIETAS', '0.00') }}" style="text-align:right;">
                        </div>
                    </div>
                </div>

                <!-- Bloque 3: Tarea y Observaciones -->
                <div class="row gs-row">
                    <div class="col-sm-6 gs-field">
                        <label for="VI_TAREA"><strong>Descripción Tarea Realizada:</strong></label>
                        <textarea id="VI_TAREA" name="VI_TAREA" class="form-control" rows="4" style="resize:vertical;" placeholder="Objetivo, orden del día o detalle de la gestión...">{{ is_array(old('VI_TAREA')) ? implode("\n", array_column(old('VI_TAREA'), 'c0')) : old('VI_TAREA') }}</textarea>
                    </div>

                    <div class="col-sm-6 gs-field">
                        <label for="VI_OBS"><strong>Resultado Observaciones:</strong></label>
                        <textarea id="VI_OBS" name="VI_OBS" class="form-control" rows="4" style="resize:vertical;" placeholder="Conclusiones, acuerdos alcanzados o feedback del cliente...">{{ is_array(old('VI_OBS')) ? implode("\n", array_column(old('VI_OBS'), 'c0')) : old('VI_OBS') }}</textarea>
                    </div>
                </div>

                <!-- Bloque 4: DOCUMENTOS RELACIONADOS (Grids VI_FRAS y VI_DCOB según visitas.json) -->
                <div class="gs-banner-section" style="margin-top:10px;">
                    <i class="bi bi-link-45deg"></i> DOCUMENTOS RELACIONADOS
                </div>

                <div class="row gs-row">
                    <!-- Grid 1: Facturas Emitidas (VI_FRAS) -->
                    <div class="col-sm-6">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                            <label style="font-size:12px; font-weight:700; color:#1e293b; margin:0;">
                                <i class="bi bi-file-earmark"></i> Facturas Emitidas (VI_FRAS)
                            </label>
                            <button type="button" class="btn btn-sm btn-primary" onclick="abrirModalAddFraVi()" style="background:#ea580c; border-color:#c2410c;">
                                <i class="bi bi-plus-lg"></i> Añadir Fra.
                            </button>
                        </div>
                        <div class="table-responsive" style="max-height:180px; overflow-y:auto; border:1px solid #cbd5e1; border-radius:4px;">
                            <table class="table table-bordered table-striped table-condensed table-visitas-grid" id="tabla_vi_fras">
                                <thead>
                                    <tr>
                                        <th style="width:90px;">Nº Fra</th>
                                        <th style="width:90px;">Vencimiento</th>
                                        <th style="text-align:right;">Pte. Cobro</th>
                                        <th style="text-align:right;">Total Fra.</th>
                                        <th style="width:35px; text-align:center;"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-vi-fras">
                                    <tr><td colspan="5" class="text-center text-muted" style="padding:10px;">Sin facturas relacionadas.</td></tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">Totales</th>
                                        <th id="th-tot-pte-fra" style="text-align:right;">0,00 €</th>
                                        <th id="th-tot-fra" style="text-align:right;">0,00 €</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Grid 2: Cartera de Cobros (VI_DCOB) -->
                    <div class="col-sm-6">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                            <label style="font-size:12px; font-weight:700; color:#1e293b; margin:0;">
                                <i class="bi bi-credit-card"></i> Cartera de Cobros (VI_DCOB)
                            </label>
                            <button type="button" class="btn btn-sm btn-primary" onclick="abrirModalAddCobroVi()" style="background:#ea580c; border-color:#c2410c;">
                                <i class="bi bi-plus-lg"></i> Añadir Cobro
                            </button>
                        </div>
                        <div class="table-responsive" style="max-height:180px; overflow-y:auto; border:1px solid #cbd5e1; border-radius:4px;">
                            <table class="table table-bordered table-striped table-condensed table-visitas-grid" id="tabla_vi_dcob">
                                <thead>
                                    <tr>
                                        <th style="width:90px;">Documento</th>
                                        <th style="width:90px;">Fecha Vto</th>
                                        <th style="text-align:right;">Importe</th>
                                        <th style="width:40px; text-align:center;">T</th>
                                        <th style="width:40px; text-align:center;">E</th>
                                        <th style="width:35px; text-align:center;"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-vi-dcob">
                                    <tr><td colspan="6" class="text-center text-muted" style="padding:10px;">Sin cobros relacionados.</td></tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">Total Cartera</th>
                                        <th id="th-tot-cobros" style="text-align:right;">0,00 €</th>
                                        <th colspan="3"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- =================================================================
                 PESTAÑA 2: GASTOS (PN13 en visitas.json)
                 ================================================================= -->
            <div id="tab2" class="tab-pane gs-panel-body">
                <div class="gs-banner-section">
                    <i class="bi bi-cash-coin"></i> GASTOS GENERADOS EN LA VISITA
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:6px;">
                    <div>
                        <button type="button" class="btn btn-sm btn-primary" onclick="abrirModalAddGastoVi()" style="background:#ea580c; border-color:#c2410c;">
                            <i class="bi bi-plus-circle"></i> Añadir Línea de Gasto
                        </button>
                    </div>
                    <div>
                        <!-- B11: Genera Registro de Gastos -->
                        <button type="button" class="btn btn-sm btn-secondary" onclick="generarRegistroGastosVisita()" title="Genera un registro nuevo con los gastos relacionados en esta tabla">
                            <i class="bi bi-plus-lg"></i> Generar Registro de Gastos
                        </button>
                        <!-- B12: Visualiza Registro de Gastos -->
                        <button type="button" class="btn btn-sm btn-secondary" onclick="visualizarRegistroGastosVisita()" title="Abre la ventana de Gastos con el registro seleccionado">
                            <i class="bi bi-eye"></i> Visualizar Registro
                        </button>
                    </div>
                </div>

                <div class="table-responsive" style="max-height:300px; overflow-y:auto; border:1px solid #cbd5e1; border-radius:6px;">
                    <table class="table table-bordered table-striped table-hover table-condensed table-visitas-grid" id="tabla_vi_gtos">
                        <thead>
                            <tr>
                                <th style="width:70px; text-align:center;">Tipo</th>
                                <th>Denominación Gasto</th>
                                <th>Acreedor</th>
                                <th>Observaciones</th>
                                <th style="width:110px; text-align:right;">Importe (€)</th>
                                <th style="width:90px; text-align:center;">Nº Registro</th>
                                <th style="width:45px; text-align:center;">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-vi-gtos">
                            <tr><td colspan="7" class="text-center text-muted" style="padding:15px;">No existen gastos relacionados para esta visita.</td></tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" style="text-align:right;">Total Gastos:</th>
                                <th id="th-tot-gastos" style="text-align:right; font-weight:700; color:#ea580c;">0,00 €</th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- =================================================================
                 PESTAÑA 3: DOCUMENTOS (PN12 en visitas.json)
                 ================================================================= -->
            <div id="tab3" class="tab-pane gs-panel-body">
                <div class="gs-banner-section">
                    <i class="bi bi-folder2-open"></i> DOCUMENTOS RELACIONADOS
                </div>

                <div class="row gs-row">
                    <!-- Grid Presupuestos (VI_PRE) -->
                    <div class="col-sm-7">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                            <label style="font-size:12.5px; font-weight:700; color:#1e293b; margin:0;">
                                <i class="bi bi-card-list"></i> Presupuestos Asociados (VI_PRE)
                            </label>
                            <button type="button" class="btn btn-sm btn-primary" onclick="abrirModalAddPresuVi()" style="background:#ea580c; border-color:#c2410c;">
                                <i class="bi bi-plus-lg"></i> Vincular Presupuesto
                            </button>
                        </div>
                        <div class="table-responsive" style="max-height:240px; overflow-y:auto; border:1px solid #cbd5e1; border-radius:4px;">
                            <table class="table table-bordered table-striped table-condensed table-visitas-grid" id="tabla_vi_pre">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">Cód.</th>
                                        <th style="width:90px;">F. Presup.</th>
                                        <th style="width:90px;">F. Vto.</th>
                                        <th style="text-align:right;">Importe</th>
                                        <th style="width:35px; text-align:center;"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-vi-pre">
                                    <tr><td colspan="5" class="text-center text-muted" style="padding:15px;">Sin presupuestos relacionados.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Grid Publicidad (VI_PUB) -->
                    <div class="col-sm-5">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                            <label style="font-size:12.5px; font-weight:700; color:#1e293b; margin:0;">
                                <i class="bi bi-megaphone"></i> Publicidad y Catálogos (VI_PUB)
                            </label>
                            <button type="button" class="btn btn-sm btn-primary" onclick="abrirModalAddPubliVi()" style="background:#ea580c; border-color:#c2410c;">
                                <i class="bi bi-plus-lg"></i> Añadir Catálogo
                            </button>
                        </div>
                        <div class="table-responsive" style="max-height:240px; overflow-y:auto; border:1px solid #cbd5e1; border-radius:4px;">
                            <table class="table table-bordered table-striped table-condensed table-visitas-grid" id="tabla_vi_pub">
                                <thead>
                                    <tr>
                                        <th style="width:90px;">Cód. Pub.</th>
                                        <th>Descripción Documento</th>
                                        <th style="width:35px; text-align:center;"></th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-vi-pub">
                                    <tr><td colspan="3" class="text-center text-muted" style="padding:15px;">Sin publicidad entregada.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Hidden inputs para serialización de grids hacia el controlador -->
        <input type="hidden" name="VI_FRAS" id="VI_FRAS" value="{{ old('VI_FRAS', '[]') }}">
        <input type="hidden" name="VI_DCOB" id="VI_DCOB" value="{{ old('VI_DCOB', '[]') }}">
        <input type="hidden" name="VI_GTOS" id="VI_GTOS" value="{{ old('VI_GTOS', '[]') }}">
        <input type="hidden" name="VI_PRE"  id="VI_PRE"  value="{{ old('VI_PRE', '[]') }}">
        <input type="hidden" name="VI_PUB"  id="VI_PUB"  value="{{ old('VI_PUB', '[]') }}">

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="visitas"
               data-campos="id,VI_FEC,VI_HORA,VI_TPAC,AX_DENO,VI_EST,VI_FRES,VI_VISI,VI_PCON,VI_USU,VI_TIPC,VI_CCL,CL_DENO,VI_VD,VD_DENO,VI_HORAR,VI_HORAS,VI_KMS,VI_DIETAS,VI_INT,VI_FVAL"
               data-campos-boleanos="VI_VISI"
               data-campos-select="VI_EST,VI_TIPC,VI_INT"
               data-campos-grid="VI_FRAS,VI_DCOB,VI_GTOS,VI_PRE,VI_PUB"
               data-campos-textarea="VI_TAREA,VI_OBS"
               data-campos-ajenas="">

        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_CCL,CL_DENO|CL_DENO">
        <input type="hidden" data-entidad="fclientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_CCL,FC_DENO|CL_DENO">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_VD,VD_DENO">
        <input type="hidden" data-entidad="fcli_acs" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_TPAC,AX_DENO">

        <!-- Barra inferior de herramientas -->
        <div class="buttons-area clearfix" style="margin-top:15px;">
            <a class="borrar-visitas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Seguro que quieres borrar esta visita?');" href="#">
                <i class="bi bi-trash"></i> <u>B</u>orrar
            </a>

            <button type="button" class="btn btn-custom btn-custom-blue" data-bs-toggle="modal" data-bs-target="#modal-listados-visitas">
                <i class="bi bi-card-list"></i> <u>L</u>istados
            </button>

            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Buscar Visitas" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="visitas" data-campos-mostrar="id,VI_FEC,VI_HORA,VI_TIPC,VI_CCL,CL_DENO,VI_EST" data-campos-cabecera="Visita, Fecha, Hora, Tipo, Cód. Entidad, Nombre / Razón Social, Estado">
                <i class="bi bi-search"></i> <u>B</u>uscar
            </button>

            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="bi bi-plus-circle"></i> <u>N</u>uevo
            </button>

            <button type="submit" onClick="javascript: return confirm('¿Guardamos la visita?');" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="bi bi-floppy"></i> <u>G</u>uardar
            </button>

            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line7_2" title="Ayuda del formulario">
                <i class="bi bi-question-circle"></i> Ayuda
            </a>
            @if (!empty($volverAFicha))
            <!-- Volver a la ficha desde la que se abrió la visita (p. ej. un futuro cliente) -->
            <a href="#" class="btn btn-custom btn-custom-blue btn-volver-visitas" title="Volver a donde estabas">
                <i class="bi bi-arrow-left"></i> <u>V</u>olver
            </a>
            @endif
        </div>

    </form>
</div>

<!-- =========================================================================
     MODALES AUXILIARES DE LA VENTANA VISITAS
     ========================================================================= -->

<!-- Modal 1: Listados de Visitas (a_SEL_INFO / a_inf8) -->
<div class="modal fade" id="modal-listados-visitas" tabindex="-1" role="dialog" aria-labelledby="modalListadosVisitasTitle">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal" aria-label="Close"></button>
                <h4 class="modal-title" id="modalListadosVisitasTitle" style="color:#9a3412; font-weight:700;">
                    <i class="bi bi-card-list"></i> Listado de Visitas y Acciones Comerciales
                </h4>
            </div>
            <div class="modal-body" style="padding:15px 20px;">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Fecha Desde:</label>
                        <input type="text" id="filtro-vi-desde" class="form-control calendario" value="{{ date('01/m/Y') }}" placeholder="dd/mm/aaaa">
                    </div>
                    <div class="col-sm-3">
                        <label>Fecha Hasta:</label>
                        <input type="text" id="filtro-vi-hasta" class="form-control calendario" value="{{ date('d/m/Y') }}" placeholder="dd/mm/aaaa">
                    </div>
                    <div class="col-sm-3">
                        <label>Estado:</label>
                        <select id="filtro-vi-estado" class="form-select">
                            <option value="todas">Todas</option>
                            <option value="P">Solo Pendientes</option>
                            <option value="R">Solo Resueltas</option>
                            <option value="A">Solo Archivadas</option>
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <label>Destinatario:</label>
                        <select id="filtro-vi-tipo-cli" class="form-select">
                            <option value="todos">Todos</option>
                            <option value="C">Solo Clientes</option>
                            <option value="F">Solo Futuros Clientes</option>
                        </select>
                    </div>
                </div>
                <div class="row" style="margin-top:10px;">
                    <div class="col-sm-6">
                        <label>Comercial / Vendedor (Opcional):</label>
                        @if (auth()->user()->es_vendedor ?? false)
                        <input type="text" id="filtro-vi-ven" class="form-control" value="{{ auth()->user()->cod_vendedor }}" readonly="readonly" title="Solo ves tus visitas">
                        @else
                        <input type="text" id="filtro-vi-ven" class="form-control" placeholder="Cód. Comercial">
                        @endif
                    </div>
                    <div class="col-sm-6" style="padding-top:24px;">
                        <button type="button" class="btn btn-primary" id="btn-ejecutar-listado-vi" onclick="ejecutarListadoVisitas()" style="background:#ea580c; border-color:#c2410c;">
                            <i class="bi bi-play-fill"></i> Consultar Listado
                        </button>
                        <button type="button" class="btn btn-secondary" id="btn-imprimir-listado-vi" onclick="window.print()" disabled="disabled">
                            <i class="bi bi-printer"></i> Imprimir
                        </button>
                    </div>
                </div>

                <div id="resultado-listado-vi" style="margin-top:15px; max-height:350px; overflow-y:auto;">
                    <div class="text-muted text-center" style="padding:30px;">
                        Elige los filtros y pulsa <strong>Consultar Listado</strong> para ver los registros.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2: Añadir Factura (VI_FRAS) -->
<div class="modal fade" id="modal-add-fra-vi" tabindex="-1" role="dialog" aria-labelledby="modalAddFraTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal"></button>
                <h4 class="modal-title" id="modalAddFraTitle" style="color:#9a3412; font-weight:700;"><i class="bi bi-file-earmark"></i> Relacionar Factura Emitida</h4>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Nº Factura:</label>
                    <input type="text" id="add-fra-num" class="form-control" placeholder="Ej: 2026/0012">
                </div>
                <div class="mb-3">
                    <label>Fecha Vencimiento:</label>
                    <input type="text" id="add-fra-vto" class="form-control calendario" value="{{ date('d/m/Y') }}">
                </div>
                <div class="mb-3">
                    <label>Pendiente Cobro (€):</label>
                    <input type="number" step="0.01" id="add-fra-pte" class="form-control" value="0.00">
                </div>
                <div class="mb-3">
                    <label>Total Factura (€):</label>
                    <input type="number" step="0.01" id="add-fra-tot" class="form-control" value="0.00">
                </div>
                <div id="contenedor-sugerencias-fras" style="margin-top:10px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarAddFraVi()" style="background:#ea580c; border-color:#c2410c;">Añadir Factura</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal 3: Añadir Cobro (VI_DCOB) -->
<div class="modal fade" id="modal-add-cobro-vi" tabindex="-1" role="dialog" aria-labelledby="modalAddCobroTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal"></button>
                <h4 class="modal-title" id="modalAddCobroTitle" style="color:#9a3412; font-weight:700;"><i class="bi bi-credit-card"></i> Relacionar Documento de Cobro</h4>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Documento / Referencia:</label>
                    <input type="text" id="add-cobro-doc" class="form-control" placeholder="Ej: 00142">
                </div>
                <div class="mb-3">
                    <label>Fecha Vencimiento:</label>
                    <input type="text" id="add-cobro-vto" class="form-control calendario" value="{{ date('d/m/Y') }}">
                </div>
                <div class="mb-3">
                    <label>Importe (€):</label>
                    <input type="number" step="0.01" id="add-cobro-imp" class="form-control" value="0.00">
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <label>Tipo (T):</label>
                        <input type="text" id="add-cobro-tipo" class="form-control" placeholder="R, T, P...">
                    </div>
                    <div class="col-sm-6">
                        <label>Estado (E):</label>
                        <input type="text" id="add-cobro-est" class="form-control" placeholder="P, C...">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarAddCobroVi()" style="background:#ea580c; border-color:#c2410c;">Añadir Cobro</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal 4: Añadir Línea de Gasto (VI_GTOS) -->
<div class="modal fade" id="modal-add-gasto-vi" tabindex="-1" role="dialog" aria-labelledby="modalAddGastoTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal"></button>
                <h4 class="modal-title" id="modalAddGastoTitle" style="color:#9a3412; font-weight:700;"><i class="bi bi-cash-coin"></i> Añadir Gasto Generado en la Visita</h4>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Tipo de Gasto (gastosv):</label>
                    <select id="add-gasto-tipo" class="form-select" onchange="seleccionarTipoGastoVi(this)">
                        <option value="">Elige tipo de gasto...</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Denominación del Gasto:</label>
                    <input type="text" id="add-gasto-deno" class="form-control" placeholder="Kilometraje, parking, comidas...">
                </div>
                <div class="mb-3">
                    <label>Acreedor / Proveedor:</label>
                    <input type="text" id="add-gasto-acreedor" class="form-control" placeholder="Restaurante, peaje, hotel...">
                </div>
                <div class="mb-3">
                    <label>Observaciones:</label>
                    <input type="text" id="add-gasto-obs" class="form-control" placeholder="Detalle adicional del gasto...">
                </div>
                <div class="mb-3">
                    <label>Importe (€):</label>
                    <input type="number" step="0.01" min="0" id="add-gasto-imp" class="form-control" value="0.00" style="text-align:right;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarAddGastoVi()" style="background:#ea580c; border-color:#c2410c;">Guardar Gasto</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal 5: Vincular Presupuesto (VI_PRE) -->
<div class="modal fade" id="modal-add-presu-vi" tabindex="-1" role="dialog" aria-labelledby="modalAddPresuTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal"></button>
                <h4 class="modal-title" id="modalAddPresuTitle" style="color:#9a3412; font-weight:700;"><i class="bi bi-card-list"></i> Vincular Presupuesto</h4>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Cód. Presupuesto:</label>
                    <input type="text" id="add-pre-cod" class="form-control" placeholder="Cód. de presupuesto">
                </div>
                <div class="mb-3">
                    <label>Fecha Presupuesto:</label>
                    <input type="text" id="add-pre-fec" class="form-control calendario" value="{{ date('d/m/Y') }}">
                </div>
                <div class="mb-3">
                    <label>Fecha Vencimiento:</label>
                    <input type="text" id="add-pre-fvt" class="form-control calendario" value="{{ date('d/m/Y') }}">
                </div>
                <div class="mb-3">
                    <label>Importe / Atención de:</label>
                    <input type="text" id="add-pre-tot" class="form-control" placeholder="Importe o persona">
                </div>
                <div id="contenedor-sugerencias-presu" style="margin-top:10px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarAddPresuVi()" style="background:#ea580c; border-color:#c2410c;">Vincular</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal 6: Añadir Publicidad (VI_PUB) -->
<div class="modal fade" id="modal-add-publi-vi" tabindex="-1" role="dialog" aria-labelledby="modalAddPubliTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal"></button>
                <h4 class="modal-title" id="modalAddPubliTitle" style="color:#9a3412; font-weight:700;"><i class="bi bi-megaphone"></i> Añadir Catálogo o Publicidad</h4>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Cód. Publicidad / Catálogo:</label>
                    <input type="text" id="add-pub-cod" class="form-control" placeholder="Ej: CAT-2026">
                </div>
                <div class="mb-3">
                    <label>Descripción del Documento:</label>
                    <input type="text" id="add-pub-deno" class="form-control" placeholder="Catálogo general de productos 2026...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarAddPubliVi()" style="background:#ea580c; border-color:#c2410c;">Añadir</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal 7: Mensajería Programada (a_msjp) -->
<div class="modal fade" id="modal-mensajeria-vi" tabindex="-1" role="dialog" aria-labelledby="modalMensajeriaTitle">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fff7ed; border-bottom:2px solid #ea580c;">
                <button type="button" class="btn-close order-last" data-bs-dismiss="modal"></button>
                <h4 class="modal-title" id="modalMensajeriaTitle" style="color:#9a3412; font-weight:700;"><i class="bi bi-envelope"></i> Enviar a Mensajería Programada</h4>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Destinatario (Email / Usuario):</label>
                    <input type="text" id="msg-vi-para" class="form-control" value="{{ Auth::user()->email ?? '' }}" placeholder="email@dominio.com">
                </div>
                <div class="mb-3">
                    <label>Asunto:</label>
                    <input type="text" id="msg-vi-asunto" class="form-control" readonly="readonly" style="background:#f8fafc; font-weight:600;">
                </div>
                <div class="mb-3">
                    <label>Cuerpo del Mensaje:</label>
                    <textarea id="msg-vi-cuerpo" class="form-control" rows="5"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="enviarMensajeriaVisita()" style="background:#ea580c; border-color:#c2410c;"><i class="bi bi-send"></i> Enviar Notificación</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Variables de estado en memoria para los grids de visitas
    var gridFrasData = [];
    var gridDcobData = [];
    var gridGtosData = [];
    var gridPreData  = [];
    var gridPubData  = [];
    var catalogoTiposGasto = [];

    /**
     * Actualiza el badge visual de estado según 'P', 'R' o 'A'.
     */
    function actualizarBadgeEstado(est) {
        var $b = $('#badge-estado-visita');
        $b.removeClass('badge-status-p badge-status-r badge-status-a');
        if (est === 'R') {
            $b.addClass('badge-status-r').text('Resuelta');
        } else if (est === 'A') {
            $b.addClass('badge-status-a').text('Archivada');
        } else {
            $b.addClass('badge-status-p').text('Pendiente');
        }
    }

    /**
     * Cambia la entidad de búsqueda (clientes vs fclientes) al alternar el selector VI_TIPC.
     */
    function cambiarTipoEntidadVisita(tipc) {
        var $btn = $('#btn-buscar-ccl');
        var $btnBorrar = $('#btn-borrar-ccl');
        var $lbl = $('#lbl-nombre-entidad');

        if (tipc === 'F') {
            $lbl.html('Futuro Cliente (Lead):');
            $btn.attr('data-entidad', 'fclientes');
            $btn.attr('data-campos-mostrar', 'id,FC_DENO,FC_POB,FC_TEL,FC_EMA');
            $btn.attr('data-campos-cabecera', 'Código, Lead, Población, Teléfono, Email');
            $btnBorrar.attr('data-entidad', 'fclientes');
            $('#CL_DENO').attr('placeholder', 'Elige lead...');
        } else {
            $lbl.html('Cliente Definitivo:');
            $btn.attr('data-entidad', 'clientes');
            $btn.attr('data-campos-mostrar', 'id,CL_DENO,CL_POB,CL_TEL,CL_EMA');
            $btn.attr('data-campos-cabecera', 'Código, Razón Social, Población, Teléfono, Email');
            $btnBorrar.attr('data-entidad', 'clientes');
            $('#CL_DENO').attr('placeholder', 'Elige cliente...');
        }
    }

    /**
     * Actualiza el texto de la cabecera activa.
     */
    function actualizarCabeceraActiva() {
        var id = $.trim($('#id').val());
        var fec = $.trim($('#VI_FEC').val()) || 'Sin fecha';
        var cl = $.trim($('#CL_DENO').val()) || 'Sin asignar';
        if (id && id !== '.') {
            $('#lbl-cabecera-activa').text('Visita Nº ' + id + ' — ' + fec + ' · ' + cl);
        } else {
            $('#lbl-cabecera-activa').text('Nueva Visita / Sin selección');
        }
        actualizarBadgeEstado($('#VI_EST').val());
    }

    // =========================================================================
    // RENDERIZADO Y GESTIÓN DE GRIDS
    // =========================================================================

    function parsearArrayGrid(raw) {
        if (!raw) return [];
        if (Array.isArray(raw)) return raw;
        if (typeof raw === 'string') {
            try {
                var p = JSON.parse(raw);
                return Array.isArray(p) ? p : Object.values(p);
            } catch(e) { return []; }
        }
        if (typeof raw === 'object') return Object.values(raw);
        return [];
    }

    function renderGridFras() {
        var $tbody = $('#tbody-vi-fras').empty();
        var totPte = 0, totFra = 0;
        if (gridFrasData.length === 0) {
            $tbody.html('<tr><td colspan="5" class="text-center text-muted" style="padding:10px;">Sin facturas relacionadas.</td></tr>');
        } else {
            gridFrasData.forEach(function (f, idx) {
                var c0 = f.c0 || f['0'] || f.id || '';
                var c1 = f.c1 || f['1'] || f.vto || '';
                var c2 = parseFloat(f.c2 || f['2'] || f.pte || 0) || 0;
                var c3 = parseFloat(f.c3 || f['3'] || f.tot || 0) || 0;
                totPte += c2;
                totFra += c3;
                var html = '<tr>' +
                    '<td><code>' + c0 + '</code></td>' +
                    '<td>' + c1 + '</td>' +
                    '<td class="text-end">' + c2.toLocaleString('es-ES', {minimumFractionDigits:2}) + ' €</td>' +
                    '<td class="text-end" style="font-weight:700;">' + c3.toLocaleString('es-ES', {minimumFractionDigits:2}) + ' €</td>' +
                    '<td class="text-center"><button type="button" class="btn btn-sm btn-danger" onclick="quitarFraVi(' + idx + ')"><i class="bi bi-x-lg"></i></button></td>' +
                    '</tr>';
                $tbody.append(html);
            });
        }
        $('#th-tot-pte-fra').text(totPte.toLocaleString('es-ES', {minimumFractionDigits:2}) + ' €');
        $('#th-tot-fra').text(totFra.toLocaleString('es-ES', {minimumFractionDigits:2}) + ' €');
        $('#VI_FRAS').val(JSON.stringify(gridFrasData));
    }

    function renderGridDcob() {
        var $tbody = $('#tbody-vi-dcob').empty();
        var totCob = 0;
        if (gridDcobData.length === 0) {
            $tbody.html('<tr><td colspan="6" class="text-center text-muted" style="padding:10px;">Sin cobros relacionados.</td></tr>');
        } else {
            gridDcobData.forEach(function (c, idx) {
                var c0 = c.c0 || c['0'] || c.id || '';
                var c1 = c.c1 || c['1'] || c.vto || '';
                var c2 = parseFloat(c.c2 || c['2'] || c.imp || 0) || 0;
                var c3 = c.c3 || c['3'] || c.tipo || '';
                var c4 = c.c4 || c['4'] || c.est || '';
                totCob += c2;
                var html = '<tr>' +
                    '<td><code>' + c0 + '</code></td>' +
                    '<td>' + c1 + '</td>' +
                    '<td class="text-end" style="font-weight:700;">' + c2.toLocaleString('es-ES', {minimumFractionDigits:2}) + ' €</td>' +
                    '<td class="text-center">' + c3 + '</td>' +
                    '<td class="text-center">' + c4 + '</td>' +
                    '<td class="text-center"><button type="button" class="btn btn-sm btn-danger" onclick="quitarCobroVi(' + idx + ')"><i class="bi bi-x-lg"></i></button></td>' +
                    '</tr>';
                $tbody.append(html);
            });
        }
        $('#th-tot-cobros').text(totCob.toLocaleString('es-ES', {minimumFractionDigits:2}) + ' €');
        $('#VI_DCOB').val(JSON.stringify(gridDcobData));
    }

    function renderGridGtos() {
        var $tbody = $('#tbody-vi-gtos').empty();
        var totGtos = 0;
        if (gridGtosData.length === 0) {
            $tbody.html('<tr><td colspan="7" class="text-center text-muted" style="padding:15px;">No existen gastos relacionados para esta visita.</td></tr>');
        } else {
            gridGtosData.forEach(function (g, idx) {
                var c0 = g.c0 || g['0'] || g.tipo || '';
                var c1 = g.c1 || g['1'] || g.deno || '';
                var c2 = g.c2 || g['2'] || g.acreedor || '';
                var c3 = g.c3 || g['3'] || g.obs || '';
                var c4 = parseFloat(g.c4 || g['4'] || g.imp || 0) || 0;
                var c5 = g.c5 || g['5'] || g.ngto || '';
                totGtos += c4;
                var html = '<tr>' +
                    '<td class="text-center"><code>' + c0 + '</code></td>' +
                    '<td>' + c1 + '</td>' +
                    '<td>' + c2 + '</td>' +
                    '<td>' + c3 + '</td>' +
                    '<td class="text-end" style="font-weight:700; color:#c2410c;">' + c4.toLocaleString('es-ES', {minimumFractionDigits:2}) + ' €</td>' +
                    '<td class="text-center">' + (c5 ? '<span class="badge" style="background:#15803d;">' + c5 + '</span>' : '<span class="text-muted">-</span>') + '</td>' +
                    '<td class="text-center"><button type="button" class="btn btn-sm btn-danger" onclick="quitarGastoVi(' + idx + ')"><i class="bi bi-trash"></i></button></td>' +
                    '</tr>';
                $tbody.append(html);
            });
        }
        $('#th-tot-gastos').text(totGtos.toLocaleString('es-ES', {minimumFractionDigits:2}) + ' €');
        $('#VI_GTOS').val(JSON.stringify(gridGtosData));
    }

    function renderGridPre() {
        var $tbody = $('#tbody-vi-pre').empty();
        if (gridPreData.length === 0) {
            $tbody.html('<tr><td colspan="5" class="text-center text-muted" style="padding:15px;">Sin presupuestos relacionados.</td></tr>');
        } else {
            gridPreData.forEach(function (p, idx) {
                var c0 = p.c0 || p['0'] || p.id || '';
                var c1 = p.c1 || p['1'] || p.fec || '';
                var c2 = p.c2 || p['2'] || p.fvt || '';
                var c3 = p.c3 || p['3'] || p.tot || '';
                var html = '<tr>' +
                    '<td><code>' + c0 + '</code></td>' +
                    '<td>' + c1 + '</td>' +
                    '<td>' + c2 + '</td>' +
                    '<td class="text-end" style="font-weight:700;">' + c3 + '</td>' +
                    '<td class="text-center"><button type="button" class="btn btn-sm btn-danger" onclick="quitarPresuVi(' + idx + ')"><i class="bi bi-x-lg"></i></button></td>' +
                    '</tr>';
                $tbody.append(html);
            });
        }
        $('#VI_PRE').val(JSON.stringify(gridPreData));
    }

    function renderGridPub() {
        var $tbody = $('#tbody-vi-pub').empty();
        if (gridPubData.length === 0) {
            $tbody.html('<tr><td colspan="3" class="text-center text-muted" style="padding:15px;">Sin publicidad entregada.</td></tr>');
        } else {
            gridPubData.forEach(function (pu, idx) {
                var c0 = pu.c0 || pu['0'] || pu.cod || '';
                var c1 = pu.c1 || pu['1'] || pu.deno || '';
                var html = '<tr>' +
                    '<td><code>' + c0 + '</code></td>' +
                    '<td>' + c1 + '</td>' +
                    '<td class="text-center"><button type="button" class="btn btn-sm btn-danger" onclick="quitarPubliVi(' + idx + ')"><i class="bi bi-x-lg"></i></button></td>' +
                    '</tr>';
                $tbody.append(html);
            });
        }
        $('#VI_PUB').val(JSON.stringify(gridPubData));
    }

    // Quitar filas
    function quitarFraVi(idx) { gridFrasData.splice(idx, 1); renderGridFras(); }
    function quitarCobroVi(idx) { gridDcobData.splice(idx, 1); renderGridDcob(); }
    function quitarGastoVi(idx) { gridGtosData.splice(idx, 1); renderGridGtos(); }
    function quitarPresuVi(idx) { gridPreData.splice(idx, 1); renderGridPre(); }
    function quitarPubliVi(idx) { gridPubData.splice(idx, 1); renderGridPub(); }

    // Modales de adición
    function abrirModalAddFraVi() {
        $('#add-fra-num').val('');
        $('#add-fra-vto').val($('#VI_FEC').val());
        $('#add-fra-pte').val('0.00');
        $('#add-fra-tot').val('0.00');

        var cdcl = $.trim($('#VI_CCL').val());
        var $sug = $('#contenedor-sugerencias-fras').empty();
        if (cdcl && $('#VI_TIPC').val() === 'C') {
            $.post('/visitas/facturas_cliente/' + cdcl, { _token: $('meta[name="csrf-token"]').attr('content') }, function(res) {
                if (res && res.ok && res.facturas && res.facturas.length > 0) {
                    var html = '<div style="font-size:12px; font-weight:700; color:#c2410c; margin-bottom:5px;">Facturas del cliente:</div><div style="max-height:120px; overflow-y:auto;">';
                    res.facturas.forEach(function(f) {
                        html += '<button type="button" class="btn btn-sm btn-secondary w-100 text-start" style="text-align:left; margin-bottom:3px;" onclick="cargarFraSugerida(\'' + f.id + '\',\'' + f.vto + '\',' + f.pendiente + ',' + f.total + ')"><strong>' + f.id + '</strong> · Vto: ' + f.vto + ' · Total: ' + f.total_fmt + '</button>';
                    });
                    html += '</div>';
                    $sug.html(html);
                }
            });
        }
        $('#modal-add-fra-vi').modal('show');
    }

    function cargarFraSugerida(id, vto, pte, tot) {
        $('#add-fra-num').val(id);
        $('#add-fra-vto').val(vto);
        $('#add-fra-pte').val(pte);
        $('#add-fra-tot').val(tot);
    }

    function confirmarAddFraVi() {
        var n = $.trim($('#add-fra-num').val());
        if (!n) { alert('Falta el número de factura.'); return; }
        gridFrasData.push({
            c0: n,
            c1: $('#add-fra-vto').val(),
            c2: parseFloat($('#add-fra-pte').val()) || 0,
            c3: parseFloat($('#add-fra-tot').val()) || 0
        });
        renderGridFras();
        $('#modal-add-fra-vi').modal('hide');
    }

    function abrirModalAddCobroVi() {
        $('#add-cobro-doc').val('');
        $('#add-cobro-vto').val($('#VI_FEC').val());
        $('#add-cobro-imp').val('0.00');
        $('#add-cobro-tipo').val('');
        $('#add-cobro-est').val('P');
        $('#modal-add-cobro-vi').modal('show');
    }

    function confirmarAddCobroVi() {
        var d = $.trim($('#add-cobro-doc').val());
        if (!d) { alert('Falta la referencia del documento.'); return; }
        gridDcobData.push({
            c0: d,
            c1: $('#add-cobro-vto').val(),
            c2: parseFloat($('#add-cobro-imp').val()) || 0,
            c3: $('#add-cobro-tipo').val(),
            c4: $('#add-cobro-est').val()
        });
        renderGridDcob();
        $('#modal-add-cobro-vi').modal('hide');
    }

    function abrirModalAddGastoVi() {
        $('#add-gasto-tipo').val('');
        $('#add-gasto-deno').val('');
        $('#add-gasto-acreedor').val('');
        $('#add-gasto-obs').val('');
        $('#add-gasto-imp').val('0.00');

        if (catalogoTiposGasto.length === 0) {
            $.post('/visitas/tipos_gasto', { _token: $('meta[name="csrf-token"]').attr('content') }, function(res) {
                if (res && res.ok && res.tipos) {
                    catalogoTiposGasto = res.tipos;
                    poblarSelectTiposGasto();
                }
            });
        } else {
            poblarSelectTiposGasto();
        }
        $('#modal-add-gasto-vi').modal('show');
    }

    function poblarSelectTiposGasto() {
        var $sel = $('#add-gasto-tipo').empty().append('<option value="">Elige tipo...</option>');
        catalogoTiposGasto.forEach(function(t) {
            $sel.append('<option value="' + t.id + '" data-deno="' + (t.deno || '') + '">' + t.id + ' - ' + (t.deno || '') + '</option>');
        });
    }

    function seleccionarTipoGastoVi(elem) {
        var deno = $(elem).find('option:selected').data('deno');
        if (deno) $('#add-gasto-deno').val(deno);
    }

    function confirmarAddGastoVi() {
        var t = $.trim($('#add-gasto-tipo').val());
        var d = $.trim($('#add-gasto-deno').val());
        var imp = parseFloat($('#add-gasto-imp').val()) || 0;
        if (!t && !d) { alert('Pon el tipo o la descripción del gasto.'); return; }
        gridGtosData.push({
            c0: t,
            c1: d,
            c2: $('#add-gasto-acreedor').val(),
            c3: $('#add-gasto-obs').val(),
            c4: imp,
            c5: ''
        });
        renderGridGtos();
        $('#modal-add-gasto-vi').modal('hide');
    }

    function abrirModalAddPresuVi() {
        $('#add-pre-cod').val('');
        $('#add-pre-fec').val($('#VI_FEC').val());
        $('#add-pre-fvt').val('');
        $('#add-pre-tot').val('');

        var cdcl = $.trim($('#VI_CCL').val());
        var tipc = $('#VI_TIPC').val();
        var $sug = $('#contenedor-sugerencias-presu').empty();
        if (cdcl) {
            $.post('/visitas/presupuestos_cliente/' + tipc + '/' + cdcl, { _token: $('meta[name="csrf-token"]').attr('content') }, function(res) {
                if (res && res.ok && res.presupuestos && res.presupuestos.length > 0) {
                    var html = '<div style="font-size:12px; font-weight:700; color:#c2410c; margin-bottom:5px;">Presupuestos existentes:</div><div style="max-height:120px; overflow-y:auto;">';
                    res.presupuestos.forEach(function(p) {
                        html += '<button type="button" class="btn btn-sm btn-secondary w-100 text-start" style="text-align:left; margin-bottom:3px;" onclick="cargarPresuSugerido(\'' + p.id + '\',\'' + p.fecha + '\',\'' + p.vto + '\',\'' + p.total_fmt + '\')"><strong>' + p.id + '</strong> · Fec: ' + p.fecha + ' · ' + p.total_fmt + '</button>';
                    });
                    html += '</div>';
                    $sug.html(html);
                }
            });
        }
        $('#modal-add-presu-vi').modal('show');
    }

    function cargarPresuSugerido(id, fec, fvt, tot) {
        $('#add-pre-cod').val(id);
        $('#add-pre-fec').val(fec);
        $('#add-pre-fvt').val(fvt);
        $('#add-pre-tot').val(tot);
    }

    function confirmarAddPresuVi() {
        var cod = $.trim($('#add-pre-cod').val());
        if (!cod) { alert('Falta el código del presupuesto.'); return; }
        gridPreData.push({
            c0: cod,
            c1: $('#add-pre-fec').val(),
            c2: $('#add-pre-fvt').val(),
            c3: $('#add-pre-tot').val()
        });
        renderGridPre();
        $('#modal-add-presu-vi').modal('hide');
    }

    function abrirModalAddPubliVi() {
        $('#add-pub-cod').val('');
        $('#add-pub-deno').val('');
        $('#modal-add-publi-vi').modal('show');
    }

    function confirmarAddPubliVi() {
        var cod = $.trim($('#add-pub-cod').val());
        var deno = $.trim($('#add-pub-deno').val());
        if (!cod && !deno) { alert('Pon la descripción o el código del catálogo.'); return; }
        gridPubData.push({ c0: cod, c1: deno });
        renderGridPub();
        $('#modal-add-publi-vi').modal('hide');
    }

    function generarRegistroGastosVisita() {
        if (gridGtosData.length === 0) {
            alert('No hay líneas de gastos con las que generar el registro.');
            return;
        }
        alert('Vamos a generar el registro de gastos juntando ' + gridGtosData.length + ' líneas.');
    }

    function visualizarRegistroGastosVisita() {
        alert('Elige una línea de gasto que tenga nº de registro para abrir su ficha.');
    }

    function guardarFormVisitas() {
        $('#VI_FRAS').val(JSON.stringify(gridFrasData));
        $('#VI_DCOB').val(JSON.stringify(gridDcobData));
        $('#VI_GTOS').val(JSON.stringify(gridGtosData));
        $('#VI_PRE').val(JSON.stringify(gridPreData));
        $('#VI_PUB').val(JSON.stringify(gridPubData));
        if (typeof guardarForm === 'function') guardarForm();
        return true;
    }

    // =========================================================================
    // LISTADOS DE VISITAS
    // =========================================================================
    function ejecutarListadoVisitas() {
        var $btn = $('#btn-ejecutar-listado-vi').prop('disabled', true).html('<i class="bi bi-arrow-clockwise"></i> Consultando...');
        var $res = $('#resultado-listado-vi').html('<div class="text-center text-muted" style="padding:20px;"><i class="bi bi-arrow-clockwise"></i> Cargando visitas...</div>');

        $.post('/visitas/listado', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            desde_fec: $('#filtro-vi-desde').val(),
            hasta_fec: $('#filtro-vi-hasta').val(),
            estado: $('#filtro-vi-estado').val(),
            tipo_cliente: $('#filtro-vi-tipo-cli').val(),
            vendedor: $('#filtro-vi-ven').val()
        }, function (res) {
            $btn.prop('disabled', false).html('<i class="bi bi-play-fill"></i> Consultar Listado');
            if (!res || !res.ok) {
                $res.html('<div class="alert alert-danger">Error al generar listado.</div>');
                return;
            }
            $('#btn-imprimir-listado-vi').prop('disabled', false);
            var regs = res.registros || [];
            var html = '<div style="margin-bottom:8px; font-weight:700; color:#ea580c;">' + res.titulo + '</div>';
            html += '<table class="table table-bordered table-striped table-condensed" style="font-size:11.5px;"><thead><tr>' +
                '<th>Visita</th><th>Fecha</th><th>Hora</th><th>Tipo</th><th>Cliente / Lead</th><th>Acción Comercial</th><th>Comercial</th><th>Estado</th><th>Duración</th><th>Kms</th></tr></thead><tbody>';

            if (regs.length === 0) {
                html += '<tr><td colspan="10" class="text-center text-muted" style="padding:15px;">No se encontraron visitas con los filtros especificados.</td></tr>';
            } else {
                regs.forEach(function (r) {
                    html += '<tr>' +
                        '<td><code>' + r.id + '</code></td>' +
                        '<td>' + r.fecha + '</td>' +
                        '<td>' + r.hora + '</td>' +
                        '<td>' + r.tipo + '</td>' +
                        '<td><strong>' + r.cliente + '</strong></td>' +
                        '<td>' + r.accion + '</td>' +
                        '<td>' + r.comercial + '</td>' +
                        '<td>' + r.estado + '</td>' +
                        '<td class="text-end">' + r.duracion + '</td>' +
                        '<td class="text-end">' + r.kms + '</td>' +
                        '</tr>';
                });
            }
            html += '</tbody></table>';
            $res.html(html);
        }).fail(function () {
            $btn.prop('disabled', false).html('<i class="bi bi-play-fill"></i> Consultar Listado');
            $res.html('<div class="alert alert-danger">Error en el servidor al consultar el listado.</div>');
        });
    }

    // =========================================================================
    // MENSAJERÍA PROGRAMADA
    // =========================================================================
    function abrirModalMensajeriaVi() {
        var id = $.trim($('#id').val());
        var cl = $.trim($('#CL_DENO').val());
        var ax = $.trim($('#AX_DENO').val());
        $('#msg-vi-asunto').val('Visita Nº ' + id + ': ' + ax + ' - ' + cl);
        $('#msg-vi-cuerpo').val('Programada para fecha: ' + $('#VI_FEC').val() + ' a las ' + $('#VI_HORA').val() + '\n\nTarea: ' + $('#VI_TAREA').val());
        $('#modal-mensajeria-vi').modal('show');
    }

    function enviarMensajeriaVisita() {
        alert('Mensaje enviado.');
        $('#modal-mensajeria-vi').modal('hide');
    }

    // =========================================================================
    // INICIALIZACIÓN
    // =========================================================================
    $(document).ready(function () {
        var rutas_origen = [];
        try {
            rutas_origen = JSON.parse(sessionStorage.rutas_origen || '[]');
        } catch (e) { rutas_origen = []; }

        var ruta_actual = window.location.href;
        var ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(ruta_actual);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        sessionStorage.entidad = 'visitas';

        // Alta o modificación lo decide el servidor (AbrirFichaPorId), no lo que quedó de otra pantalla
        sessionStorage.accion = @json($accionInicial ?? 'insertar');

        // Cargar grids iniciales desde old() si existen
        gridFrasData = parsearArrayGrid($('#VI_FRAS').val());
        gridDcobData = parsearArrayGrid($('#VI_DCOB').val());
        gridGtosData = parsearArrayGrid($('#VI_GTOS').val());
        gridPreData  = parsearArrayGrid($('#VI_PRE').val());
        gridPubData  = parsearArrayGrid($('#VI_PUB').val());

        renderGridFras();
        renderGridDcob();
        renderGridGtos();
        renderGridPre();
        renderGridPub();

        // Establecer action del formulario
        $('#form-visitas').attr('action', '/' + sessionStorage.accion + '_en_visitas');

        if (sessionStorage.accion === 'actualizar') {
            var idOld = "{{ old('id') }}";
            if (idOld) {
                $('.borrar-visitas').attr('href', '/borrar_en_visitas/' + idOld);
            }
        }

        // Si viene un ID inicial para cargar directamente
        var idInicial = @json($valor_inicial ?? '');
        if (idInicial) {
            obtenerUnRegistro(idInicial, 'visitas');
        }

        // Volver: a la ficha desde la que se abrió la visita (aunque se haya grabado
        // entretanto); si no consta, a la página anterior
        $('.btn-volver-visitas').on('click', function (e) {
            e.preventDefault();
            var volver = sessionStorage.volver_visitas || '';
            if (volver.charAt(0) === '/' && volver.charAt(1) !== '/') {
                sessionStorage.removeItem('volver_visitas');
                window.location.assign(volver);
            } else if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.assign('/visitas');
            }
        });

        cambiarTipoEntidadVisita($('#VI_TIPC').val());
        actualizarCabeceraActiva();

        // Botón B10: Ir a Ficha
        $('#btn-vi-ir-ficha').on('click', function () {
            var ccl = $.trim($('#VI_CCL').val());
            var tipc = $('#VI_TIPC').val();
            if (!ccl || ccl === '.') {
                alert('Esta visita no tiene cliente ni futuro cliente asignado.');
                return;
            }
            if (tipc === 'F') {
                window.location.href = '/fclientes?id=' + encodeURIComponent(ccl);
            } else {
                // ay_CRM: la ventana de Clientes no forma parte de este proyecto
                // (ver README: recuperar módulos desde la etiqueta base-ay-obras-nuvol).
                alert('La ficha de clientes aún no está disponible aquí.\nCliente: ' + ccl);
            }
        });

        // Botón B14: Descargar iCal
        $('#btn-vi-ical').on('click', function () {
            var idVi = $.trim($('#id').val());
            if (!idVi || idVi === '.') {
                alert('Primero elige o guarda una visita para pasarla al calendario.');
                return;
            }
            window.location.href = '/visitas/ical/' + encodeURIComponent(idVi);
        });

        // Botón B9: Mensajería
        $('#btn-vi-mensajeria').on('click', function () {
            abrirModalMensajeriaVi();
        });

        // Escuchar cambios en campos clave
        $('#id, #VI_FEC, #CL_DENO, #VI_EST').on('change input', actualizarCabeceraActiva);

        // Si se pasa nueva visita desde clientes o fclientes
        if (sessionStorage.datos_nueva_visita) {
            try {
                var heredados = JSON.parse(sessionStorage.datos_nueva_visita);
                if (heredados.VI_FEC) $('#VI_FEC').val(heredados.VI_FEC);
                if (heredados.VI_HORA) $('#VI_HORA').val(heredados.VI_HORA);
                if (heredados.VI_TPAC) $('#VI_TPAC').val(heredados.VI_TPAC);
                if (heredados.AX_DENO) $('#AX_DENO').val(heredados.AX_DENO);
                if (heredados.VI_TIPC) {
                    $('#VI_TIPC').val(heredados.VI_TIPC);
                    cambiarTipoEntidadVisita(heredados.VI_TIPC);
                }
                if (heredados.VI_CCL) $('#VI_CCL').val(heredados.VI_CCL);
                if (heredados.CL_DENO) $('#CL_DENO').val(heredados.CL_DENO);
                if (heredados.VI_VD) $('#VI_VD').val(heredados.VI_VD);
                if (heredados.VD_DENO) $('#VD_DENO').val(heredados.VD_DENO);
                actualizarCabeceraActiva();
            } catch(e) {}
            sessionStorage.removeItem('datos_nueva_visita');
        }
    });

    /**
     * El registro de la visita no trae CL_DENO. Para un cliente, el nombre viene en VI_NOMC;
     * para un lead (VI_TIPC = 'F') se lee de su ficha, porque gsBase pone en VI_NOMC el
     * nombre del cliente que tiene ese mismo código.
     */
    function escribirNombreDestinatario(registro) {
        var ccl = $.trim(registro.VI_CCL || '');
        if (registro.CL_DENO || !ccl) {
            return;
        }
        if ((registro.VI_TIPC || 'C') !== 'F') {
            $('#CL_DENO').val(registro.VI_NOMC || '');
            return;
        }
        $('#CL_DENO').val('');
        $.post('/obtener_registro/fclientes/' + encodeURIComponent(ccl), {
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function (data) {
            if (data && data.registro && $.trim($('#VI_CCL').val()) === ccl) {
                $('#CL_DENO').val(data.registro.FC_DENO || '');
                actualizarCabeceraActiva();
            }
        });
    }

    // Evento disparado tras cargar un registro desde functions.js
    $(document).on('registro:cargado', function (event, registro, entidad) {
        if (entidad !== 'visitas' || !registro) return;
        escribirNombreDestinatario(registro);
        actualizarCabeceraActiva();
        cambiarTipoEntidadVisita(registro.VI_TIPC || $('#VI_TIPC').val());

        // Parsear y rellenar grids del registro
        gridFrasData = parsearArrayGrid(registro.VI_FRAS);
        gridDcobData = parsearArrayGrid(registro.VI_DCOB);
        gridGtosData = parsearArrayGrid(registro.VI_GTOS);
        gridPreData  = parsearArrayGrid(registro.VI_PRE);
        gridPubData  = parsearArrayGrid(registro.VI_PUB);

        renderGridFras();
        renderGridDcob();
        renderGridGtos();
        renderGridPre();
        renderGridPub();
    });

    $(document).ajaxComplete(function(event, xhr, settings) {
        if (settings.url && settings.url.indexOf('/obtener_registro/visitas/') !== -1) {
            actualizarCabeceraActiva();
            cambiarTipoEntidadVisita($('#VI_TIPC').val());
        }
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
