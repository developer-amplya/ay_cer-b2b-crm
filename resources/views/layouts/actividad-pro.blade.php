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

    #form-actividad-pro .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
    }
    #form-actividad-pro .gs-row {
        margin-bottom: 12px;
    }
    #form-actividad-pro .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-actividad-pro .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-actividad-pro .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-actividad-pro .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-actividad-pro .gs-fk-group .gs-fk-code {
        width: 72px !important;
        flex: 0 0 72px;
        text-align: center;
        font-weight: 700;
    }
    #form-actividad-pro .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
    #form-actividad-pro .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 0;
        background: #fffbf5;
    }
    #form-actividad-pro .gs-cuadro-title {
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

    <!-- Encabezado de página -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Actividad del Proveedor</span>
        <span class="header-info-pill" id="lbl-cabecera-actividad-pro">
            {{ old('id') ? ('Actividad ' . old('id') . ' — ' . (old('ATP_DENO') ?: 'Sin denominación')) : 'Nueva Actividad del Proveedor' }}
        </span>
    </h2>

    <!-- Formulario principal de Actividad del Proveedor (VR_FIJAS: actividad-pro, IDX, TBG) -->
    <form method="POST" class="form-horizontal" id="form-actividad-pro" data-entidad="actividad-pro" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-actividad-pro btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoActividadPro();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- BTD: Duplicar (a_DUPLICA) -->
            <button type="button" id="btn-duplicar-actividad-pro" class="btn btn-custom btn-custom-blue" title="Duplicar Actividad actual">
                <i class="glyphicon glyphicon-duplicate"></i> Duplicar
            </button>

            <!-- BTS: Buscar / Lista selectiva modal (atp_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Actividades del Proveedor (atp_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="actividad-pro" data-campos-mostrar="id,ATP_DENO" data-campos-cabecera="Código, Denominación Actividad">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="actividad-pro">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de esta actividad del proveedor?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="actividad-pro">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda" title="Ayuda de Actividad del Proveedor">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Errores de validación del servidor y mensajes flash -->
        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_actividad_pro" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestaña General (TABBOX TBG -> PANEL PN11 en actividad-pro.json) -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active">
                <a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-tasks"></i> 1. General</a>
            </li>
        </ul>

        <div class="tab-content clearfix">
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque único: Identificación de Actividad del Proveedor -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-tag"></i> Identificación de la Actividad del Proveedor</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 3 caracteres (automática si se deja en blanco en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- IDX / Código (longitud 3, formato %, a_LEE:s,,s) -->
                        <div class="col-sm-3 gs-field">
                            <label for="id">Código:</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="3" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Seleccionar Actividad del Proveedor (atp_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="actividad-pro" data-campos-mostrar="id,ATP_DENO" data-campos-cabecera="Código, Denominación Actividad">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- ATP_DENO / Denominación Actividad (longitud 40, formato l) -->
                        <div class="col-sm-9 gs-field">
                            <label for="ATP_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Denominación Actividad:</label>
                            <input type="text" id="ATP_DENO" name="ATP_DENO" maxlength="40" class="form-control" value="{{ old('ATP_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: INSTALACIONES ELÉCTRICAS / FONTANERÍA">
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="actividad-pro" data-campos="id,ATP_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
    </form>

</div>

<script>
    function mostrarAlertaActividadPro(tipo, mensaje) {
        var $al = $('#alert_actividad_pro');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4000);
    }

    function escapeHtmlActividadPro(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function actualizarEstadoCabeceraActividadPro() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#ATP_DENO').val() || '').trim();

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-actividad-pro').text('Actividad ' + idVal + ' — ' + (denoVal || 'Sin denominación'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-actividad-pro').attr('href', '/borrar_en_actividad-pro/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-actividad-pro').text('Nueva Actividad del Proveedor');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-actividad-pro').attr('href', '#');
        }

        $('#form-actividad-pro').attr('action', '/' + sessionStorage.accion + '_en_actividad-pro');
    }

    function confirmarBorradoActividadPro() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaActividadPro('warning', 'Seleccione primero una actividad existente para poder eliminarla.');
            return false;
        }
        return confirm('¿Desea eliminar la actividad "' + idVal + ' - ' + ($('#ATP_DENO').val() || '') + '"?');
    }

    function seleccionarActividadProPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/actividad-pro/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'actividad-pro');
                    actualizarEstadoCabeceraActividadPro();
                } else if (!silencioso) {
                    mostrarAlertaActividadPro('warning', 'No se encontró ninguna actividad con código "' + escapeHtmlActividadPro(id) + '".');
                }
            },
            error: function () {
                if (!silencioso) {
                    mostrarAlertaActividadPro('danger', 'Error al leer los datos de la actividad del proveedor.');
                }
            }
        });
    }

    $(document).ready(function () {
        document.title = 'ayCloud | Actividad del Proveedor';

        var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
        var ruta_actual = window.location.href;
        var ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        // Entidad activa
        sessionStorage.entidad = 'actividad-pro';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>

        actualizarEstadoCabeceraActividadPro();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            seleccionarActividadProPorId(idInicial, true);
        }

        // Al pulsar Nuevo: reset limpio del formulario
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #ATP_DENO').val('');
            actualizarEstadoCabeceraActividadPro();
            $('#ATP_DENO').focus();
        });

        // Duplicar registro (BTD: a_DUPLICA)
        $('#btn-duplicar-actividad-pro').on('click', function () {
            var denoVal = ($('#ATP_DENO').val() || '').trim();
            if (!denoVal) {
                mostrarAlertaActividadPro('warning', 'Cargue primero una actividad para poder duplicarla.');
                return;
            }
            sessionStorage.accion = 'insertar';
            $('#id').val('');
            actualizarEstadoCabeceraActividadPro();
            mostrarAlertaActividadPro('info', 'Actividad lista para duplicar. Indique el nuevo código (o déjelo automático) y pulse <strong>Guardar</strong>.');
            $('#ATP_DENO').focus();
        });

        // Al teclear un código en IDX (id) en modo alta y salir: intenta leer si ya existe (a_LEE:s,,s)
        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            if (/^\d+$/.test(cod) && cod.length < 3) {
                cod = ('000' + cod).slice(-3);
                $(this).val(cod);
            }
            seleccionarActividadProPorId(cod, true);
        });

        // Sincronizar cuando functions.js (escribirDatos) carga una actividad desde #formulario-busqueda
        $(document).on('registro:cargado', function (e, reg, entidad) {
            if (entidad === 'actividad-pro') {
                actualizarEstadoCabeceraActividadPro();
            }
        });

        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(function () {
                actualizarEstadoCabeceraActividadPro();
            }, 250);
        });

        // Actualizar título en vivo al escribir denominación
        $('#ATP_DENO').on('input', function () {
            if (sessionStorage.accion === 'actualizar' && ($('#id').val() || '').trim() !== '') {
                $('#lbl-cabecera-actividad-pro').text('Actividad ' + $('#id').val().trim() + ' — ' + ($(this).val().trim() || 'Sin denominación'));
            }
        });
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
