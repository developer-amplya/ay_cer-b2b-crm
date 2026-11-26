@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.crm_menu')

<style>
    /* Estilos del sistema CRM unificado */
    .page-title {
        color: #1e293b;
        font-weight: 700;
        margin-top: 10px;
        margin-bottom: 15px;
    }
    .page-title .glyphicon {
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
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: 700;
        margin-left: 8px;
        display: inline-block;
    }
    .badge-status-pendiente {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .badge-status-resuelto {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .gs-card-panel {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .gs-cuadro-group {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 14px 16px 10px 16px;
        margin-bottom: 16px;
        background: #f8fafc;
    }
    .gs-cuadro-title {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-top: -6px;
        margin-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .gs-cuadro-title i {
        color: #2563eb;
        margin-right: 6px;
    }
    .gs-row {
        margin-bottom: 12px;
    }
    .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 8px;
        font-size: 13px;
    }
    .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .gs-fk-group .gs-fk-code {
        width: 75px !important;
        flex: 0 0 75px;
        text-align: center;
        font-weight: 600;
    }
    .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
    }
    .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
    }
    textarea.form-control {
        font-family: inherit;
        font-size: 13px;
        line-height: 1.5;
        border: 1px solid #cbd5e1;
        resize: vertical;
    }
    .asterisco {
        color: #dc2626;
        font-weight: 700;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página unificado -->
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; margin-bottom:10px;">
        <h2 class="page-title" style="margin:0;">
            CRM <span class="glyphicon glyphicon-menu-right"></span> Gestión de Llamadas
            <span class="header-info-pill" id="lbl-cabecera-activa">
                {{ old('id') ? ('Llamada Nº ' . old('id') . ' — ' . old('LL_FEC', date('d/m/Y')) . ' · ' . (old('CL_DENO') ?: 'Sin asignar')) : 'Nueva Llamada / Sin selección' }}
            </span>
            <span class="header-badge-status {{ old('LL_RES') == 'S' ? 'badge-status-resuelto' : 'badge-status-pendiente' }}" id="badge-estado-llamada">
                {{ old('LL_RES') == 'S' ? 'Resuelta' : 'Pendiente' }}
            </span>
        </h2>
    </div>

    <!-- Formulario de llamadas -->
    <form method="POST" class="form-horizontal" id="form-llamadas" data-entidad="llamadas" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior -->
        <div class="buttons-area clearfix">
            <!-- Borrar -->
            <a id="teclado-borrar" class="borrar-llamadas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro de llamada?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> <u>B</u>orrar
            </a>

            <!-- Buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Buscar Llamadas registradas" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="llamadas" data-campos-mostrar="id,LL_NMCL,LL_FEC,LL_HOR,LL_RES" data-campos-cabecera="Llamada Nº, Cliente, Fecha, Hora, ¿Resuelta?">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar
            </button>

            <!-- Nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="llamadas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Guardar -->
            <button type="submit" id="teclado-guardar" onClick="javascript: return confirm('¿Desea guardar los datos de esta llamada?');" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="llamadas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ir a Ficha de Cliente -->
            <button type="button" id="btn-ir-ficha" class="btn btn-custom btn-custom-blue" title="Abrir ficha del cliente en una ventana">
                <i class="glyphicon glyphicon-user"></i> Ir a Ficha
            </button>

            <!-- Ayuda -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line7_1" title="Ayuda del formulario">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_llamadas" class="alert" style="display:none;"></div>

        <!-- Contenedor principal de 2 columnas -->
        <div class="row">

            <!-- Columna Izquierda: Datos de la llamada y cliente -->
            <div class="col-md-6">

                <!-- Panel: Datos de la Llamada -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-phone-alt"></i> Datos de la Llamada y Comercial</span>
                    </div>

                    <div class="row gs-row">
                        <div class="col-sm-3 gs-field">
                            <label for="id">Nº Llamada:</label>
                            <input type="text" id="id" name="id" class="form-control" value="{{ old('id') }}" readonly="readonly" style="background:#f1f5f9; font-weight:700; text-align:center;">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="LL_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                            <div class="calendario">
                                <input type="text" id="LL_FEC" name="LL_FEC" class="form-control" value="{{ old('LL_FEC', date('d/m/Y')) }}" required="required" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="LL_HOR">Hora:</label>
                            <input type="text" id="LL_HOR" name="LL_HOR" class="form-control" value="{{ old('LL_HOR', date('H:i')) }}" placeholder="HH:mm" maxlength="10">
                        </div>

                        <div class="col-sm-3 gs-field">
                            <label for="LL_RES"><span class="asterisco">(*)</span> ¿Resuelta?:</label>
                            <select id="LL_RES" name="LL_RES" class="form-control" required="required">
                                <option value="N" {{ old('LL_RES', 'N') === 'N' ? 'selected' : '' }}>No (Pendiente)</option>
                                <option value="S" {{ old('LL_RES') === 'S' ? 'selected' : '' }}>Sí (Resuelta)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Comercial / Gestor asignado -->
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="VD_DENO"><span class="asterisco">(*)</span> Comercial / Vendedor asignado:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="LL_VD" name="LL_VD" class="form-control gs-fk-code" value="{{ old('LL_VD') }}" readonly="readonly" placeholder="Cód.">
                                <input type="text" aria-labelledby="LL_VD" required="required" name="VD_DENO" id="VD_DENO" class="form-control gs-fk-deno" value="{{ old('VD_DENO') }}" readonly="readonly" placeholder="Seleccione comercial...">
                                <button type="button" aria-labelledby="LL_VD" class="btn btn-default in-form-btn buscar-clave-ajena" title="Buscar Comercial en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO,VD_POB,VD_EMA,VD_TEL" data-campos-cabecera="Código, Nombre Comercial, Población, Email, Teléfono">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="LL_VD" class="btn btn-default in-form-btn crear-clave-ajena" title="Crear nuevo comercial" data-entidad="vendedores" data-formulario="form-llamadas" data-clave-ajena="LL_VD">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="LL_VD" class="btn btn-default in-form-btn btn-borrar-campo" title="Quitar comercial asignado" data-entidad="vendedores">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel: Cliente / Contacto -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-user"></i> Cliente y Datos de Contacto</span>
                    </div>

                    <!-- Cliente -->
                    <div class="row gs-row">
                        <div class="col-sm-12 gs-field">
                            <label for="CL_DENO"><span class="asterisco">(*)</span> Cliente / Razón Social:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="LL_CCL" name="LL_CCL" class="form-control gs-fk-code" value="{{ old('LL_CCL') }}" readonly="readonly" placeholder="Cód.">
                                <input type="text" aria-labelledby="LL_CCL" required="required" name="CL_DENO" id="CL_DENO" class="form-control gs-fk-deno" value="{{ old('CL_DENO') }}" readonly="readonly" placeholder="Seleccione cliente...">
                                <button type="button" aria-labelledby="LL_CCL" class="btn btn-default in-form-btn buscar-clave-ajena" title="Buscar Cliente en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO,CL_POB,CL_EMA,CL_TEL" data-campos-cabecera="Código, Razón Social, Población, Email, Teléfono">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="LL_CCL" class="btn btn-default in-form-btn crear-clave-ajena" title="Crear nuevo cliente" data-entidad="clientes" data-formulario="form-llamadas" data-clave-ajena="LL_CCL">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="LL_CCL" class="btn btn-default in-form-btn btn-borrar-campo" title="Quitar cliente seleccionado" data-entidad="clientes">
                                    <i class="glyphicon glyphicon-remove"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Población y Teléfono -->
                    <div class="row gs-row">
                        <div class="col-sm-6 gs-field">
                            <label for="CL_POB">Población:</label>
                            <input type="text" id="CL_POB" name="CL_POB" class="form-control" value="{{ old('CL_POB') }}" readonly="readonly" placeholder="Población del cliente">
                        </div>
                        <div class="col-sm-6 gs-field">
                            <label for="CL_TEL">Teléfono:</label>
                            <div class="input-group">
                                <input type="text" id="CL_TEL" name="CL_TEL" class="form-control" value="{{ old('CL_TEL') }}" readonly="readonly" placeholder="Teléfono de contacto">
                                <span class="input-group-btn">
                                    <a id="btn-llamar-tel" class="btn btn-default" href="javascript:void(0);" title="Llamar directamente si hay marcador configurado">
                                        <i class="glyphicon glyphicon-earphone"></i>
                                    </a>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Columna Derecha: Observaciones / Detalle de la conversación -->
            <div class="col-md-6">
                <div class="gs-cuadro-group" style="height: 100%; min-height: 275px;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-list-alt"></i> Asunto / Detalle de la Conversación e Incidencia</span>
                    </div>

                    <div class="gs-field">
                        <label for="LL_INC" style="font-weight: 600;">Motivo, notas de la llamada y acuerdos alcanzados:</label>
                        <textarea id="LL_INC" name="LL_INC" class="form-control" rows="11" placeholder="Detalle los temas conversados, peticiones del cliente, acciones pendientes o acuerdos...">{{ is_array(old('LL_INC')) ? implode("\n", array_column(old('LL_INC'), 'c0')) : old('LL_INC') }}</textarea>
                    </div>
                </div>
            </div>

        </div>

        <!-- Campos de control gsBase para functions.js -->
        <input type="hidden" data-entidad="llamadas" data-campos="id,LL_CCL,CL_DENO,CL_POB,CL_TEL,LL_FEC,LL_HOR,LL_VD,VD_DENO" data-campos-boleanos="" data-campos-select="LL_RES" data-campos-grid="" data-campos-textarea="LL_INC" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|LL_CCL,CL_DENO,CL_POB,CL_TEL">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|LL_VD,VD_DENO">

        <!-- Barra de herramientas inferior -->
        <div class="buttons-area clearfix" style="margin-top: 15px;">
            <!-- Borrar -->
            <a class="borrar-llamadas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro de llamada?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> <u>B</u>orrar
            </a>

            <!-- Buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Buscar Llamadas registradas" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="llamadas" data-campos-mostrar="id,LL_NMCL,LL_FEC,LL_HOR,LL_RES" data-campos-cabecera="Llamada Nº, Cliente, Fecha, Hora, ¿Resuelta?">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar
            </button>

            <!-- Nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="llamadas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de esta llamada?');" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="llamadas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line7_1" title="Ayuda del formulario">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda
            </a>
        </div>

    </form>
    <!-- Fin del formulario de llamadas -->
</div>

<script>
    /**
     * Actualiza el badge visual del estado de resolución de la llamada.
     */
    function actualizarBadgeEstadoLlamada(res) {
        var $badge = $('#badge-estado-llamada');
        $badge.removeClass('badge-status-resuelto badge-status-pendiente');
        if (res === 'S') {
            $badge.addClass('badge-status-resuelto').text('Resuelta');
        } else {
            $badge.addClass('badge-status-pendiente').text('Pendiente');
        }
    }

    /**
     * Actualiza el texto de la cabecera activa en tiempo real.
     */
    function actualizarCabeceraActivaLlamada() {
        var id = $.trim($('#id').val());
        var fec = $.trim($('#LL_FEC').val()) || 'Sin fecha';
        var cl = $.trim($('#CL_DENO').val()) || 'Sin asignar';
        if (id && id !== '.') {
            $('#lbl-cabecera-activa').text('Llamada Nº ' + id + ' — ' + fec + ' · ' + cl);
        } else {
            $('#lbl-cabecera-activa').text('Nueva Llamada / Sin selección');
        }
        actualizarBadgeEstadoLlamada($('#LL_RES').val());
    }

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

        // Entidad activa
        sessionStorage.entidad = 'llamadas';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }

        <?php
        if (session()->get('accion')) {
            echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
            session()->forget('accion');
        }
        ?>

        // Carga tras volver de una vista foránea
        if (sessionStorage.registro_activo && sessionStorage.origen === 'llamadas') {
            var datos = JSON.parse(sessionStorage.registro_activo);
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, 'llamadas');
        }

        // Action dinámico según acción
        $('#form-llamadas').attr('action', '/' + sessionStorage.accion + '_en_llamadas');

        if (sessionStorage.accion === 'actualizar') {
            var idOld = "{{ old('id') }}";
            if (idOld) {
                $('.borrar-llamadas').attr('href', '/borrar_en_llamadas/' + idOld);
            }
        }

        // Carga inicial si se proporciona parámetro ID
        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial) {
            obtenerUnRegistro(idInicial, 'llamadas');
        }

        actualizarCabeceraActivaLlamada();

        // Botón "Ir a Ficha" del cliente
        $('#btn-ir-ficha').on('click', function () {
            var ccl = $.trim($('#LL_CCL').val());
            if (!ccl || ccl === '.') {
                alert('No hay un Cliente asignado a esta llamada.');
                return;
            }
            window.location.href = '/clientes?id=' + encodeURIComponent(ccl);
        });

        // Llamada telefónica directa
        $('#btn-llamar-tel').on('click', function () {
            var tel = $.trim($('#CL_TEL').val());
            if (tel) {
                window.location.href = 'tel:' + tel.replace(/\s+/g, '');
            } else {
                alert('No hay un número de teléfono disponible para el cliente.');
            }
        });

        // Actualizar cabecera en cambios de campos clave
        $('#id, #LL_FEC, #CL_DENO').on('change input', actualizarCabeceraActivaLlamada);
        $('#LL_RES').on('change', function () {
            actualizarBadgeEstadoLlamada($(this).val());
        });

        // Atajos de teclado rápidos
        $(document).on('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'g') {
                e.preventDefault();
                $('#teclado-guardar').click();
            } else if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
                e.preventDefault();
                $('.buscar-btn:first').click();
            } else if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                $('#teclado-nuevo').click();
            }
        });
    });

    // Enganche para cuando functions.js termina de escribir los datos desde Ajax
    $(document).ajaxComplete(function(event, xhr, settings) {
        if (settings.url && settings.url.indexOf('/obtener_registro/llamadas/') !== -1) {
            actualizarCabeceraActivaLlamada();
        }
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
