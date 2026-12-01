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

    #form-zonas .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
    }
    #form-zonas .gs-row {
        margin-bottom: 12px;
    }
    #form-zonas .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-zonas .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-zonas .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-zonas .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-zonas .gs-fk-group .gs-fk-code {
        width: 72px !important;
        flex: 0 0 72px;
        text-align: center;
        font-weight: 700;
    }
    #form-zonas .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
    #form-zonas .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 0;
        background: #fffbf5;
    }
    #form-zonas .gs-cuadro-title {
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

    <!-- Encabezado de página (DESCRI: Ficha Zonas / P2: Zonas Clientes) -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Zonas</span>
        <span class="header-info-pill" id="lbl-cabecera-zona">
            {{ old('id') ? ('Zona ' . old('id') . ' — ' . (old('ZN_DENO') ?: 'Sin denominación')) : 'Nueva Zona / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Zonas (VR_FIJAS: zonas, CDZN, TBG) -->
    <form method="POST" class="form-horizontal" id="form-zonas" data-entidad="zonas" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-zonas btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoZona();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- BTS: Buscar / Lista selectiva modal (zn_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Zonas (zn_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="zonas" data-campos-mostrar="id,ZN_DENO" data-campos-cabecera="CZ, Nombre Zona">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="zonas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de esta zona?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="zonas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_5" title="Ayuda de Zonas">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Errores de validación del servidor y mensajes flash -->
        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_zonas" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestaña General (TABBOX TBG -> PANEL PN11 en zonas.json) -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active">
                <a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-map-marker"></i> 1. General</a>
            </li>
        </ul>

        <div class="tab-content clearfix">
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque único: Identificación de Zona de Clientes -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-globe"></i> Identificación de Zona de Clientes</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 3 caracteres (automática si se deja en blanco en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDZN / Código (longitud 3, formato %, a_LEE:s,,s) -->
                        <div class="col-sm-3 gs-field">
                            <label for="id">Código (CZ):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="3" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Seleccionar Zona (zn_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="zonas" data-campos-mostrar="id,ZN_DENO" data-campos-cabecera="CZ, Nombre Zona">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- ZN_DENO / Nombre Zona (longitud 40, formato l, rf) -->
                        <div class="col-sm-9 gs-field">
                            <label for="ZN_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Zona:</label>
                            <input type="text" id="ZN_DENO" name="ZN_DENO" maxlength="40" class="form-control" value="{{ old('ZN_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: ZONA CENTRO / LEVANTE">
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="zonas" data-campos="id,ZN_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
    </form>

</div>

<script>
    function mostrarAlertaZona(tipo, mensaje) {
        var $al = $('#alert_zonas');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4000);
    }

    function escapeHtmlZona(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function actualizarEstadoCabeceraZona() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#ZN_DENO').val() || '').trim();

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-zona').text('Zona ' + idVal + ' — ' + (denoVal || 'Sin denominación'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-zonas').attr('href', '/borrar_en_zonas/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-zona').text('Nueva Zona / Sin selección');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-zonas').attr('href', '#');
        }

        $('#form-zonas').attr('action', '/' + sessionStorage.accion + '_en_zonas');
    }

    function confirmarBorradoZona() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaZona('warning', 'Seleccione primero una zona existente para poder eliminarla.');
            return false;
        }
        return confirm('¿Desea eliminar la zona "' + idVal + ' - ' + ($('#ZN_DENO').val() || '') + '"?');
    }

    function seleccionarZonaPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/zonas/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'zonas');
                    actualizarEstadoCabeceraZona();
                } else if (!silencioso) {
                    mostrarAlertaZona('warning', 'No se encontró la zona con código "' + escapeHtmlZona(id) + '".');
                }
            },
            error: function () {
                if (!silencioso) {
                    mostrarAlertaZona('danger', 'Error al leer los datos de la zona.');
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
        sessionStorage.entidad = 'zonas';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>

        actualizarEstadoCabeceraZona();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            seleccionarZonaPorId(idInicial, true);
        }

        // Al pulsar Nuevo: reset limpio del formulario
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #ZN_DENO').val('');
            actualizarEstadoCabeceraZona();
            $('#ZN_DENO').focus();
        });

        // Al teclear un código en CDZN (id) en modo alta y salir: intenta leer si ya existe (a_LEE:s,,s)
        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            if (/^\d+$/.test(cod) && cod.length < 3) {
                cod = ('000' + cod).slice(-3);
                $(this).val(cod);
            }
            seleccionarZonaPorId(cod, true);
        });

        // Sincronizar cuando functions.js (escribirDatos) carga una zona desde #formulario-busqueda
        $(document).on('registro:cargado', function (e, reg, entidad) {
            if (entidad === 'zonas') {
                actualizarEstadoCabeceraZona();
            }
        });

        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(function () {
                actualizarEstadoCabeceraZona();
            }, 250);
        });

        // Actualizar título en vivo al escribir denominación
        $('#ZN_DENO').on('input', function () {
            if (sessionStorage.accion === 'actualizar' && ($('#id').val() || '').trim() !== '') {
                $('#lbl-cabecera-zona').text('Zona ' + $('#id').val().trim() + ' — ' + ($(this).val().trim() || 'Sin denominación'));
            }
        });
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
