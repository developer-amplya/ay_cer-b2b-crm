@extends('layouts.marco_bs5')

@section('content')

<style>
    /* Estilos del sistema CRM unificado para Popup */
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
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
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
        border-bottom: 2px solid #2563eb;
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
        font-size: 13px;
        font-weight: 600;
        transition: all 0.15s ease-in-out;
    }
    #tabs.gs-tabs .nav-link:hover {
        background: #f5f3f0;
        border-color: #d6d3d1 #d6d3d1 transparent;
    }
    #tabs.gs-tabs .nav-link.active,
    #tabs.gs-tabs .nav-link.active:hover,
    #tabs.gs-tabs .nav-link.active:focus {
        color: #1d4ed8;
        background: #ffffff;
        border: 1px solid #d6d3d1;
        border-bottom-color: transparent;
        font-weight: 700;
    }
    #form-visitas .gs-panel-body {
        background: #ffffff;
        border: 1px solid #d6d3d1;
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
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px 8px 14px;
        margin-bottom: 14px;
        background: #f8fafc;
    }
    #form-visitas .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
        margin-top: -6px;
        margin-bottom: 10px;
        border-bottom: 1px solid #cbd5e1;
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
</style>

<div class="container" id="bodyContent">
    <!-- Encabezado de página -->
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; margin-bottom:10px;">
        <h2 class="page-title" style="margin:0;">
            Gestión Comercial <span class="bi bi-chevron-right"></span> Visitas y Acciones
            <span class="header-info-pill" id="lbl-cabecera-activa">
                {{ old('id') ? ('Visita Nº ' . old('id') . ' — ' . old('VI_FEC', date('d/m/Y')) . ' · ' . (old('CL_DENO') ?: 'Sin asignar')) : 'Nueva Visita / Sin selección' }}
            </span>
            <span class="header-badge-status {{ old('VI_EST') == 'R' ? 'badge-status-r' : (old('VI_EST') == 'A' ? 'badge-status-a' : 'badge-status-p') }}" id="badge-estado-visita">
                {{ old('VI_EST') == 'R' ? 'Resuelta' : (old('VI_EST') == 'A' ? 'Archivada' : 'Pendiente') }}
            </span>
        </h2>
    </div>

    <!-- Formulario de visitas -->
    <form method="POST" action="/{{ $accionInicial ?? 'insertar' }}_en_visitas" id="form-visitas" data-entidad="visitas" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior -->
        <div class="buttons-area clearfix">
            <!-- Borrar -->
            <a id="teclado-borrar" class="borrar-visitas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Seguro que quieres borrar esta visita / acción comercial?');" href="#">
                <i class="bi bi-trash"></i> <u>B</u>orrar
            </a>

            <!-- Buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Buscar Visitas" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="visitas" data-campos-mostrar="id,VI_FEC,VI_HORA,VI_TIPC,VI_CCL,CL_DENO,VI_EST" data-campos-cabecera="Visita, Fecha, Hora, Tipo, Cód. Entidad, Nombre / Razón Social, Estado">
                <i class="bi bi-search"></i> <u>B</u>uscar
            </button>

            <!-- Nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="bi bi-plus-circle"></i> <u>N</u>uevo
            </button>

            <!-- Guardar -->
            <button type="submit" id="teclado-guardar" onClick="javascript: return confirm('¿Guardamos los datos de esta visita?');" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="bi bi-floppy"></i> <u>G</u>uardar
            </button>

            <!-- Volver -->
            <a href="#" class="btn btn-custom btn-custom-blue btn-volver-visitas" title="Volver a donde estabas">
                <i class="bi bi-arrow-left"></i> <u>V</u>olver
            </a>
        </div>

        @include('errors.bs5.errors')
        @include('errors.bs5.errors-and-messages')

        <div id="alert_visitas" class="alert" style="display:none;"></div>

        <!-- Pestañas de navegación -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="nav-item"><a class="nav-link active" href="#tab1" data-bs-toggle="tab"><i class="bi bi-calendar3"></i> Planificación y Destinatario</a></li>
            <li class="nav-item"><a class="nav-link" href="#tab2" data-bs-toggle="tab"><i class="bi bi-clock"></i> Ejecución y Desplazamiento</a></li>
            <li class="nav-item"><a class="nav-link" href="#tab3" data-bs-toggle="tab"><i class="bi bi-card-list"></i> Tarea y Observaciones</a></li>
        </ul>

        <div class="tab-content clearfix">

            <!-- PESTAÑA 1: PLANIFICACIÓN Y DESTINATARIO -->
            <div id="tab1" class="tab-pane active gs-panel-body">
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="bi bi-tag"></i> Datos de la Acción Comercial</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-2 gs-field">
                            <label for="id">Código Visita:</label>
                            <input type="text" id="id" name="id" maxlength="5" class="form-control" value="{{ old('id') }}" readonly="readonly" style="font-weight:700; text-align:center; background:#f8fafc;">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="VI_FEC"><span class="asterisco" style="color:#ef4444;">*</span> Fecha Programada:</label>
                            <input type="text" id="VI_FEC" name="VI_FEC" class="form-control calendario" value="{{ old('VI_FEC', date('d/m/Y')) }}" required="required" placeholder="dd/mm/aaaa" style="text-align:center;">
                        </div>

                        <div class="col-sm-2 gs-field">
                            <label for="VI_HORA"><span class="asterisco" style="color:#ef4444;">*</span> Hora Programada:</label>
                            <input type="text" id="VI_HORA" name="VI_HORA" maxlength="10" class="form-control" value="{{ old('VI_HORA', date('H:i')) }}" required="required" placeholder="hh:mm" style="text-align:center;">
                        </div>

                        <div class="col-sm-6 gs-field">
                            <label for="AX_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Acción Comercial:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="VI_TPAC" name="VI_TPAC" class="form-control gs-fk-code" value="{{ old('VI_TPAC') }}" readonly="readonly" required="required">
                                <input type="text" id="AX_DENO" name="AX_DENO" class="form-control gs-fk-deno" value="{{ old('AX_DENO') }}" readonly="readonly" placeholder="Elige la acción comercial...">
                                <button type="button" class="in-form-btn buscar-clave-ajena" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="fcli_acs" data-campos-mostrar="id,AX_DENO" data-campos-cabecera="Código, Denominación" title="Buscar acción comercial">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar acción" data-entidad="fcli_acs">
                                    <i class="bi bi-dash-circle"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="VI_EST"><span class="asterisco" style="color:#ef4444;">*</span> Estado:</label>
                            <select id="VI_EST" name="VI_EST" class="form-select" required="required" onchange="actualizarBadgeEstado(this.value)">
                                <option value="P" {{ (old('VI_EST', 'P') == 'P') ? 'selected' : '' }}>P - Pendiente</option>
                                <option value="R" {{ (old('VI_EST') == 'R') ? 'selected' : '' }}>R - Resuelta</option>
                                <option value="A" {{ (old('VI_EST') == 'A') ? 'selected' : '' }}>A - Archivada</option>
                            </select>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="VI_FRES">Fecha Resolución:</label>
                            <input type="text" id="VI_FRES" name="VI_FRES" class="form-control calendario" value="{{ old('VI_FRES') }}" placeholder="dd/mm/aaaa" style="text-align:center;">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="VI_VISI">¿Efectuada / Visitado?:</label>
                            <select id="VI_VISI" name="VI_VISI" class="form-select">
                                <option value="0" {{ (old('VI_VISI') == '0') ? 'selected' : '' }}>No Visitado</option>
                                <option value="1" {{ (old('VI_VISI', '1') == '1') ? 'selected' : '' }}>Sí Visitado / Efectuada</option>
                            </select>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="VI_INT">Grado de Interés:</label>
                            <select id="VI_INT" name="VI_INT" class="form-select">
                                <option value="1" {{ (old('VI_INT') == '1') ? 'selected' : '' }}>1 - Muy Bajo</option>
                                <option value="2" {{ (old('VI_INT') == '2') ? 'selected' : '' }}>2 - Bajo</option>
                                <option value="3" {{ (old('VI_INT', '3') == '3') ? 'selected' : '' }}>3 - Medio</option>
                                <option value="4" {{ (old('VI_INT') == '4') ? 'selected' : '' }}>4 - Alto</option>
                                <option value="5" {{ (old('VI_INT') == '5') ? 'selected' : '' }}>5 - Muy Alto</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="bi bi-person"></i> Destinatario y Asignación</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="VI_TIPC">Tipo de Destinatario:</label>
                            <select id="VI_TIPC" name="VI_TIPC" class="form-select" onchange="cambiarTipoEntidadVisita(this.value)">
                                <option value="C" {{ (old('VI_TIPC', 'C') == 'C') ? 'selected' : '' }}>C - Cliente Definitivo</option>
                                <option value="F" {{ (old('VI_TIPC') == 'F') ? 'selected' : '' }}>F - Futuro Cliente (Lead)</option>
                            </select>
                        </div>

                        <div class="col-sm-6 gs-field">
                            <label for="CL_DENO" id="lbl-nombre-entidad">Cliente / Lead:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="VI_CCL" name="VI_CCL" class="form-control gs-fk-code" value="{{ old('VI_CCL') }}" readonly="readonly">
                                <input type="text" id="CL_DENO" name="CL_DENO" class="form-control gs-fk-deno" value="{{ old('CL_DENO') }}" readonly="readonly" placeholder="Elige el destinatario...">
                                <button type="button" id="btn-buscar-ccl" class="in-form-btn buscar-clave-ajena" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO,CL_POB,CL_TEL,CL_EMA" data-campos-cabecera="Código, Razón Social, Población, Teléfono, Email" title="Buscar entidad">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar destinatario" id="btn-borrar-ccl" data-entidad="clientes">
                                    <i class="bi bi-dash-circle"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="VI_PCON">Persona de Contacto:</label>
                            <input type="text" id="VI_PCON" name="VI_PCON" maxlength="100" class="form-control" value="{{ old('VI_PCON') }}" placeholder="Contacto habitual...">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="VD_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Comercial / Consultor Asignado:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="VI_VD" name="VI_VD" class="form-control gs-fk-code" value="{{ old('VI_VD', $captador['VI_VD'] ?? '') }}" readonly="readonly" required="required">
                                <input type="text" id="VD_DENO" name="VD_DENO" class="form-control gs-fk-deno" value="{{ old('VD_DENO', $captador['VD_DENO'] ?? '') }}" readonly="readonly" placeholder="Elige el comercial...">
                                <button type="button" class="in-form-btn buscar-clave-ajena" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_TEL" data-campos-cabecera="Código, Comercial, Teléfono" title="Buscar vendedor">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar vendedor" data-entidad="vendedores">
                                    <i class="bi bi-dash-circle"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="VI_USU">Usuario del Sistema:</label>
                            <input type="text" id="VI_USU" name="VI_USU" class="form-control" value="{{ old('VI_USU', Auth::user()->nombre ?? Auth::user()->name) }}" readonly="readonly" style="background:#f8fafc; font-weight:600;">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="CL_TIPO">Clasificación / Tipo:</label>
                            <input type="text" id="CL_TIPO" name="CL_TIPO" class="form-control" value="{{ old('CL_TIPO') }}" readonly="readonly" style="background:#f8fafc;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- PESTAÑA 2: EJECUCIÓN Y DESPLAZAMIENTO -->
            <div id="tab2" class="tab-pane gs-panel-body">
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="bi bi-car-front"></i> Registro de Tiempos y Gastos</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="VI_HORAR">Hora Real de Inicio:</label>
                            <input type="text" id="VI_HORAR" name="VI_HORAR" maxlength="10" class="form-control" value="{{ old('VI_HORAR') }}" placeholder="hh:mm" style="text-align:center;">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="VI_HORAS">Duración (Horas):</label>
                            <input type="number" step="0.01" min="0" id="VI_HORAS" name="VI_HORAS" class="form-control" value="{{ old('VI_HORAS', '0.00') }}" style="text-align:right;">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="VI_KMS">Kilómetros Realizados:</label>
                            <input type="number" step="1" min="0" id="VI_KMS" name="VI_KMS" class="form-control" value="{{ old('VI_KMS', '0') }}" style="text-align:right;">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="VI_DIETAS">Dietas y Desplazamiento (€):</label>
                            <input type="number" step="0.01" min="0" id="VI_DIETAS" name="VI_DIETAS" class="form-control" value="{{ old('VI_DIETAS', '0.00') }}" style="text-align:right;">
                        </div>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="VI_FVAL">Fecha Valor:</label>
                            <input type="text" id="VI_FVAL" name="VI_FVAL" class="form-control calendario" value="{{ old('VI_FVAL') }}" placeholder="dd/mm/aaaa" style="text-align:center;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- PESTAÑA 3: TAREA Y OBSERVACIONES -->
            <div id="tab3" class="tab-pane gs-panel-body">
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="bi bi-file-earmark"></i> Detalle y Conclusiones de la Acción</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="VI_TAREA">Descripción de la Tarea Programada / Realizada:</label>
                            <textarea id="VI_TAREA" name="VI_TAREA" class="form-control" rows="5" style="resize:vertical;" placeholder="Objetivo, orden del día o detalle de la gestión...">{{ is_array(old('VI_TAREA')) ? implode("\n", array_column(old('VI_TAREA'), 'c0')) : old('VI_TAREA') }}</textarea>
                        </div>
                    </div>

                    <div class="row gs-row" style="margin-top:10px;">
                        <div class="col-sm-12 gs-field">
                            <label for="VI_OBS">Resultado y Observaciones Comerciales:</label>
                            <textarea id="VI_OBS" name="VI_OBS" class="form-control" rows="5" style="resize:vertical;" placeholder="Conclusiones, acuerdos alcanzados o feedback del cliente...">{{ is_array(old('VI_OBS')) ? implode("\n", array_column(old('VI_OBS'), 'c0')) : old('VI_OBS') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="visitas" data-campos="id,VI_FEC,VI_HORA,VI_TPAC,AX_DENO,VI_FRES,VI_PCON,VI_USU,VI_CCL,CL_DENO,CL_TIPO,VI_VD,VD_DENO,VI_HORAR,VI_HORAS,VI_KMS,VI_DIETAS,VI_FVAL" data-campos-boleanos="" data-campos-select="VI_EST,VI_VISI,VI_TIPC,VI_INT" data-campos-grid="" data-campos-textarea="VI_TAREA,VI_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_CCL,CL_DENO,CL_TIPO">
        <input type="hidden" data-entidad="fclientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_CCL,FC_DENO|CL_DENO">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_VD,VD_DENO">
        <input type="hidden" data-entidad="fcli_acs" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_TPAC,AX_DENO">

        <!-- Barra inferior de herramientas -->
        <div class="buttons-area clearfix" style="margin-top:15px;">
            <a class="borrar-visitas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Seguro que quieres borrar esta visita / acción comercial?');" href="#">
                <i class="bi bi-trash"></i> <u>B</u>orrar
            </a>

            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Buscar Visitas" data-bs-toggle="modal" data-bs-target="#formulario-busqueda" data-bs-backdrop="static" data-bs-keyboard="false" data-entidad="visitas" data-campos-mostrar="id,VI_FEC,VI_HORA,VI_TIPC,VI_CCL,CL_DENO,VI_EST" data-campos-cabecera="Visita, Fecha, Hora, Tipo, Cód. Entidad, Nombre / Razón Social, Estado">
                <i class="bi bi-search"></i> <u>B</u>uscar
            </button>

            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="bi bi-plus-circle"></i> <u>N</u>uevo
            </button>

            <button type="submit" onClick="javascript: return confirm('¿Guardamos los datos de esta visita?');" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="bi bi-floppy"></i> <u>G</u>uardar
            </button>

            <a href="#" class="btn btn-custom btn-custom-blue btn-volver-visitas" title="Volver a donde estabas">
                <i class="bi bi-arrow-left"></i> <u>V</u>olver
            </a>
        </div>

    </form>
</div>

<script>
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
            $('#CL_DENO').attr('placeholder', 'Elige el lead...');
        } else {
            $lbl.html('Cliente Definitivo:');
            $btn.attr('data-entidad', 'clientes');
            $btn.attr('data-campos-mostrar', 'id,CL_DENO,CL_POB,CL_TEL,CL_EMA');
            $btn.attr('data-campos-cabecera', 'Código, Razón Social, Población, Teléfono, Email');
            $btnBorrar.attr('data-entidad', 'clientes');
            $('#CL_DENO').attr('placeholder', 'Elige el cliente...');
        }
    }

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

    $(document).ready(function () {
        sessionStorage.entidad = 'visitas';

        // Alta o modificación lo decide el servidor (AbrirFichaPorId), no lo que quedó de otra pantalla
        sessionStorage.accion = @json($accionInicial ?? 'insertar');

        if (sessionStorage.registro_activo && sessionStorage.origen === 'visitas') {
            var datos = JSON.parse(sessionStorage.registro_activo);
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, 'visitas');
        }

        $('#form-visitas').attr('action', '/' + sessionStorage.accion + '_en_visitas');

        // Visita pedida por su código (p. ej. desde las acciones de un futuro cliente)
        var idInicial = @json($valor_inicial ?? '');
        if (idInicial) {
            obtenerUnRegistro(idInicial, 'visitas');
        }

        // Volver: al futuro cliente desde el que se abrió la visita (aunque se haya grabado
        // entretanto); si no se abrió desde uno, a la página anterior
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

        if (sessionStorage.accion === 'actualizar') {
            var idOld = "{{ old('id') }}";
            if (idOld) {
                $('.borrar-visitas').attr('href', '/borrar_en_visitas/' + idOld);
            }
        }

        cambiarTipoEntidadVisita($('#VI_TIPC').val());
        actualizarCabeceraActiva();

        $('#id, #VI_FEC, #CL_DENO').on('change input', actualizarCabeceraActiva);
    });

    $(document).ajaxComplete(function(event, xhr, settings) {
        if (settings.url && settings.url.indexOf('/obtener_registro/visitas/') !== -1) {
            actualizarCabeceraActiva();
            cambiarTipoEntidadVisita($('#VI_TIPC').val());
        }
    });
</script>

@include('layouts.bs5.formulario_busqueda')

@endsection
