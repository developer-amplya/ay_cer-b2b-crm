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
    #tabs.gs-tabs > li.active > a,
    #tabs.gs-tabs > li.active > a:hover,
    #tabs.gs-tabs > li.active > a:focus {
        color: #c2410c;
        background: #ffffff;
        border: 1px solid #fed7aa;
        border-bottom-color: transparent;
        font-weight: 700;
    }

    #form-tarifas .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
    }
    #form-tarifas .gs-row {
        margin-bottom: 12px;
    }
    #form-tarifas .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-tarifas .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-tarifas .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-tarifas .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-tarifas .gs-fk-group .gs-fk-code {
        width: 64px !important;
        flex: 0 0 64px;
        text-align: center;
        font-weight: 700;
    }
    #form-tarifas .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
    #form-tarifas .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-tarifas .gs-cuadro-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #9a3412;
        margin-top: -4px;
        margin-bottom: 12px;
        border-bottom: 1px solid #fdba74;
        padding-bottom: 5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página (DESCRI / P2: Tarifas Precios) -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Tarifas</span>
        <span class="header-info-pill" id="lbl-cabecera-tarifa">
            {{ old('id') ? ('Tarifa ' . old('id') . ' — ' . (old('TP_DENO') ?: 'Sin denominación')) : 'Nueva Tarifa / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Tarifas (VR_FIJAS: tarifas, CDTP, TBG) -->
    <form method="POST" class="form-horizontal" id="form-tarifas" data-entidad="tarifas" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-tarifas btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoTarifa();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- BTS: Buscar / Lista selectiva modal (tp_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Tarifas (tp_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO,TP_MAR,TP_COMI" data-campos-cabecera="CT, Nombre Tarifa, % Margen, % Comisión">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="tarifas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de esta tarifa?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="tarifas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_2" title="Ayuda de Tarifas">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Errores de validación del servidor y mensajes flash -->
        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_tarifas" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestaña General (TABBOX TBG -> PANEL PN11 en tarifas.json) -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active">
                <a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-tags"></i> 1. General</a>
            </li>
        </ul>

        <div class="tab-content clearfix">
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Identificación de la Tarifa -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-tag"></i> Identificación de Tarifa de Precios</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 1 carácter (automática si se deja en blanco en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDTP / Código (longitud 1, formato %, a_LEE:s,,s) -->
                        <div class="col-sm-3 gs-field">
                            <label for="id">Código (CT):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="1" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Seleccionar Tarifa (tp_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO,TP_MAR,TP_COMI" data-campos-cabecera="CT, Nombre Tarifa, % Margen, % Comisión">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- TP_DENO / Nombre Tarifa (longitud 30, formato l, rf) -->
                        <div class="col-sm-9 gs-field">
                            <label for="TP_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Tarifa:</label>
                            <input type="text" id="TP_DENO" name="TP_DENO" maxlength="30" class="form-control" value="{{ old('TP_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: TARIFA GENERAL">
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Condiciones Económicas (TP_MAR y TP_COMI) -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-euro"></i> Márgenes y Comisiones de la Tarifa</span>
                        <small style="color:#78716c; font-weight:normal;">Porcentajes aplicados por defecto en cálculos de precios y comisiones</small>
                    </div>

                    <div class="row gs-row">
                        <!-- TP_MAR (% Margen, longitud 7, formato 2) -->
                        <div class="col-sm-4 gs-field">
                            <label for="TP_MAR">% Margen:</label>
                            <input type="number" step="0.01" id="TP_MAR" name="TP_MAR" class="form-control text-right" value="{{ old('TP_MAR') }}" placeholder="0.00">
                        </div>

                        <!-- TP_COMI (% Comisión, longitud 7, formato 2) -->
                        <div class="col-sm-4 gs-field">
                            <label for="TP_COMI">% Comisión:</label>
                            <input type="number" step="0.01" min="0" max="100" id="TP_COMI" name="TP_COMI" class="form-control text-right" value="{{ old('TP_COMI') }}" placeholder="0.00">
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="tarifas" data-campos="id,TP_DENO,TP_MAR,TP_COMI" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
    </form>

</div>

<script>
    function mostrarAlertaTarifa(tipo, mensaje) {
        var $al = $('#alert_tarifas');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4000);
    }

    function escapeHtmlTarifa(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function actualizarEstadoCabeceraTarifa() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#TP_DENO').val() || '').trim();

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-tarifa').text('Tarifa ' + idVal + ' — ' + (denoVal || 'Sin denominación'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-tarifas').attr('href', '/borrar_en_tarifas/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-tarifa').text('Nueva Tarifa / Sin selección');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-tarifas').attr('href', '#');
        }

        $('#form-tarifas').attr('action', '/' + sessionStorage.accion + '_en_tarifas');
    }

    function confirmarBorradoTarifa() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaTarifa('warning', 'Seleccione primero una tarifa existente para poder eliminarla.');
            return false;
        }
        return confirm('¿Desea eliminar la tarifa "' + idVal + ' - ' + ($('#TP_DENO').val() || '') + '"?');
    }

    function seleccionarTarifaPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/tarifas/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'tarifas');
                    actualizarEstadoCabeceraTarifa();
                } else if (!silencioso) {
                    mostrarAlertaTarifa('warning', 'No se encontró la tarifa con código "' + escapeHtmlTarifa(id) + '".');
                }
            },
            error: function () {
                if (!silencioso) {
                    mostrarAlertaTarifa('danger', 'Error al leer los datos de la tarifa.');
                }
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

        // Entidad activa
        sessionStorage.entidad = 'tarifas';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>

        actualizarEstadoCabeceraTarifa();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            seleccionarTarifaPorId(idInicial, true);
        }

        // Al pulsar Nuevo: reset limpio del formulario
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #TP_DENO, #TP_MAR, #TP_COMI').val('');
            actualizarEstadoCabeceraTarifa();
            $('#TP_DENO').focus();
        });

        // Al teclear un código en CDTP (id) en modo alta y salir: intenta leer si ya existe (a_LEE:s,,s)
        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            seleccionarTarifaPorId(cod, true);
        });

        // Sincronizar cuando functions.js (escribirDatos) carga una tarifa desde #formulario-busqueda
        $(document).on('registro:cargado', function (e, reg, entidad) {
            if (entidad === 'tarifas') {
                actualizarEstadoCabeceraTarifa();
            }
        });

        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(function () {
                actualizarEstadoCabeceraTarifa();
            }, 250);
        });

        // Actualizar título en vivo al escribir denominación
        $('#TP_DENO').on('input', function () {
            if (sessionStorage.accion === 'actualizar' && ($('#id').val() || '').trim() !== '') {
                $('#lbl-cabecera-tarifa').text('Tarifa ' + $('#id').val().trim() + ' — ' + ($(this).val().trim() || 'Sin denominación'));
            }
        });
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
