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

    #form-almacenes .gs-panel-body {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 6px 6px;
        padding: 18px 20px;
    }
    #form-almacenes .gs-row {
        margin-bottom: 12px;
    }
    #form-almacenes .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #form-almacenes .gs-field .form-control {
        width: 100% !important;
        height: 34px;
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 4px;
    }
    #form-almacenes .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.15);
    }
    #form-almacenes .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    #form-almacenes .gs-fk-group .gs-fk-code {
        width: 66px !important;
        flex: 0 0 66px;
        text-align: center;
        font-weight: 700;
    }
    #form-almacenes .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
        width: auto !important;
        background: #f8fafc;
    }
    #form-almacenes .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 34px;
        min-width: 32px;
        padding: 4px 8px;
        margin-left: 0;
        float: none !important;
    }
    #form-almacenes .gs-cuadro-group {
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px 16px 8px 16px;
        margin-bottom: 14px;
        background: #fffbf5;
    }
    #form-almacenes .gs-cuadro-title {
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
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página (TITULO y P2 en almacenes.json) -->
    <h2 class="page-title">
        <span>Archivos <span class="glyphicon glyphicon-menu-right"></span> Almacenes</span>
        <span class="header-info-pill" id="lbl-cabecera-almacen">
            {{ old('id') ? ('Almacén ' . old('id') . ' — ' . (old('AM_DENO') ?: 'Sin denominación')) : 'Nuevo Almacén / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Almacenes (VR_FIJAS: almacenes, CDAM, TBG) -->
    <form method="POST" class="form-horizontal" id="form-almacenes" data-entidad="almacenes" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- B6: Borrar (a_BORRA) -->
            <a id="teclado-borrar" class="borrar-almacenes btn btn-custom btn-custom-red" onClick="javascript: return confirmarBorradoAlmacen();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- BTS: Buscar / Lista selectiva modal (am_ls) -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Almacenes (am_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO,AM_CAJA,AM_BCO" data-campos-cabecera="CA, Nombre Almacén, CdCj, CdBc">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- B4: Nuevo (a_NUEVO) -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="almacenes">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- B5: Guardar (a_GRABA) -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar los datos de este almacén?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="almacenes">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_9" title="Ayuda de Almacenes">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Errores de validación del servidor y mensajes flash -->
        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div id="alert_almacenes" class="alert" style="display:none; margin-top:8px;"></div>

        <!-- Pestaña General (TABBOX TBG -> PANEL PN11 en almacenes.json) -->
        <ul id="tabs" class="nav nav-tabs gs-tabs" data-tabs="tabs">
            <li class="active">
                <a href="#tab1" data-toggle="tab"><i class="glyphicon glyphicon-home"></i> 1. General</a>
            </li>
        </ul>

        <div class="tab-content clearfix">
            <div id="tab1" class="tab-pane active gs-panel-body">

                <!-- Bloque 1: Datos Generales del Almacén / Sucursal -->
                <div class="gs-cuadro-group">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-tag"></i> Identificación del Almacén o Sucursal</span>
                        <small style="color:#78716c; font-weight:normal;">Clave de 2 caracteres (automática si se deja en blanco en alta)</small>
                    </div>

                    <div class="row gs-row">
                        <!-- CDAM / Código (longitud 2, formato %, a_LEE:s,,s) -->
                        <div class="col-sm-3 gs-field">
                            <label for="id">Código (CA):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="id" name="id" maxlength="2" class="form-control gs-fk-code" value="{{ old('id') }}" placeholder="Auto" style="background:#f8fafc;">
                                <button type="button" class="in-form-btn buscar-btn" title="Seleccionar Almacén (am_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO,AM_CAJA,AM_BCO" data-campos-cabecera="CA, Nombre Almacén, CdCj, CdBc">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- AM_DENO / Nombre Almacén (longitud 40, formato l, rf) -->
                        <div class="col-sm-9 gs-field">
                            <label for="AM_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Almacén:</label>
                            <input type="text" id="AM_DENO" name="AM_DENO" maxlength="40" class="form-control" value="{{ old('AM_DENO') }}" required="required" style="font-weight:700;" placeholder="Ej: ALMACÉN CENTRAL">
                        </div>
                    </div>
                </div>

                <!-- Bloque 2: Tesorería por Defecto (AM_CAJA y AM_BCO -> relación bancos) -->
                <div class="gs-cuadro-group" style="margin-bottom:0;">
                    <div class="gs-cuadro-title">
                        <span><i class="glyphicon glyphicon-piggy-bank"></i> Tesorería por Defecto del Almacén / Sucursal</span>
                        <small style="color:#78716c; font-weight:normal;">Vinculación con la tabla maestra de Bancos y Cajas</small>
                    </div>

                    <div class="row gs-row">
                        <!-- AM_CAJA + CJ_DENO (AM_CAJA_DENO) -->
                        <div id="ajena_caja" class="col-sm-6 gs-field">
                            <label for="AM_CAJA_DENO">Caja Almacén/Sucursal Efectivo (CdCj):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="AM_CAJA" name="AM_CAJA" maxlength="2" class="form-control gs-fk-code" value="{{ old('AM_CAJA') }}" placeholder="00" title="Código de Caja (2 caracteres)">
                                <input type="text" aria-labelledby="ajena_caja" name="AM_CAJA_DENO" id="AM_CAJA_DENO" class="form-control gs-fk-deno" value="{{ old('AM_CAJA_DENO') }}" readonly="readonly" placeholder="Sin caja asignada...">
                                <button type="button" aria-labelledby="AM_CAJA" class="in-form-btn buscar-clave-ajena" title="Buscar Caja en Bancos (ba_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-entidad-e="caja" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="AM_CAJA" class="in-form-btn crear-clave-ajena" title="Abrir ficha de Bancos" data-entidad="bancos" data-formulario="form-almacenes" data-clave-ajena="AM_CAJA">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="AM_CAJA" class="in-form-btn btn-borrar-campo" title="Quitar Caja asignada" data-entidad="caja">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>

                        <!-- AM_BCO + BC_DENO (AM_BCO_DENO) -->
                        <div id="ajena_banco" class="col-sm-6 gs-field">
                            <label for="AM_BCO_DENO">Banco Pagos/Cobros Defecto (CdBc):</label>
                            <div class="gs-fk-group">
                                <input type="text" id="AM_BCO" name="AM_BCO" maxlength="2" class="form-control gs-fk-code" value="{{ old('AM_BCO') }}" placeholder="01" title="Código de Banco (2 caracteres)">
                                <input type="text" aria-labelledby="ajena_banco" name="AM_BCO_DENO" id="AM_BCO_DENO" class="form-control gs-fk-deno" value="{{ old('AM_BCO_DENO') }}" readonly="readonly" placeholder="Sin banco asignado...">
                                <button type="button" aria-labelledby="AM_BCO" class="in-form-btn buscar-clave-ajena" title="Buscar Banco (ba_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" aria-labelledby="AM_BCO" class="in-form-btn crear-clave-ajena" title="Abrir ficha de Bancos" data-entidad="bancos" data-formulario="form-almacenes" data-clave-ajena="AM_BCO">
                                    <i class="glyphicon glyphicon-plus-sign"></i>
                                </button>
                                <button type="button" aria-labelledby="AM_BCO" class="in-form-btn btn-borrar-campo" title="Quitar Banco asignado" data-entidad="bancos">
                                    <i class="glyphicon glyphicon-minus-sign"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Mapeos ocultos de metadatos para functions.js (escribirDatos) -->
        <input type="hidden" data-entidad="almacenes" data-campos="id,AM_DENO,AM_CAJA,AM_CAJA_DENO,AM_BCO,AM_BCO_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AM_BCO,BA_DENO|AM_BCO_DENO">
        <input type="hidden" data-entidad="caja" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AM_CAJA,BA_DENO|AM_CAJA_DENO">
    </form>

</div>

<script>
    function mostrarAlertaAlmacen(tipo, mensaje) {
        var $al = $('#alert_almacenes');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje)
           .stop(true, true)
           .fadeIn(180);
        setTimeout(function () { $al.fadeOut(350); }, 4000);
    }

    function actualizarEstadoCabeceraAlmacen() {
        var idVal = ($('#id').val() || '').trim();
        var denoVal = ($('#AM_DENO').val() || '').trim();

        if (idVal !== '' && sessionStorage.accion === 'actualizar') {
            $('#lbl-cabecera-almacen').text('Almacén ' + idVal + ' — ' + (denoVal || 'Sin denominación'));
            $('#id').prop('readonly', true).css('background', '#f8fafc');
            $('.borrar-almacenes').attr('href', '/borrar_en_almacenes/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-almacen').text('Nuevo Almacén / Sin selección');
            $('#id').prop('readonly', false).css('background', '#ffffff');
            $('.borrar-almacenes').attr('href', '#');
        }

        $('#form-almacenes').attr('action', '/' + sessionStorage.accion + '_en_almacenes');
    }

    function confirmarBorradoAlmacen() {
        var idVal = ($('#id').val() || '').trim();
        if (!idVal || sessionStorage.accion !== 'actualizar') {
            mostrarAlertaAlmacen('warning', 'Seleccione primero un almacén existente para poder eliminarlo.');
            return false;
        }
        return confirm('¿Desea eliminar el almacén "' + idVal + ' - ' + ($('#AM_DENO').val() || '') + '"?');
    }

    function escapeHtmlAlmacen(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function seleccionarAlmacenPorId(id, silencioso) {
        if (!id) return;
        $.ajax({
            url: '/obtener_registro/almacenes/' + encodeURIComponent(id),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    sessionStorage.accion = 'actualizar';
                    escribirDatos(reg, 'almacenes');
                    if (!reg.AM_CAJA) $('#AM_CAJA_DENO').val('');
                    if (!reg.AM_BCO) $('#AM_BCO_DENO').val('');
                    actualizarEstadoCabeceraAlmacen();
                } else if (!silencioso) {
                    mostrarAlertaAlmacen('warning', 'No se encontró el almacén con código "' + escapeHtmlAlmacen(id) + '".');
                }
            },
            error: function () {
                if (!silencioso) {
                    mostrarAlertaAlmacen('danger', 'Error al leer los datos del almacén.');
                }
            }
        });
    }

    // Resolución directa de clave ajena bancos (a_LEE_R:bancos,s|c_CAMPOS:CJ_DENO / BC_DENO)
    function resolverBancoPorCodigo(inputCodeSelector, inputDenoSelector) {
        var cod = ($(inputCodeSelector).val() || '').trim();
        if (cod === '') {
            $(inputDenoSelector).val('');
            return;
        }
        if (/^\d+$/.test(cod) && cod.length < 2) {
            cod = ('00' + cod).slice(-2);
            $(inputCodeSelector).val(cod);
        }
        $.ajax({
            url: '/obtener_registro/bancos/' + encodeURIComponent(cod),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function (resp) {
                var reg = resp && resp.registro ? resp.registro : null;
                if (Array.isArray(reg)) reg = reg[0] || null;
                if (reg && reg.id !== undefined) {
                    $(inputDenoSelector).val(reg.BA_DENO || '');
                } else {
                    $(inputDenoSelector).val('');
                    mostrarAlertaAlmacen('warning', 'No existe ningún banco/caja con el código "' + escapeHtmlAlmacen(cod) + '".');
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
        sessionStorage.entidad = 'almacenes';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>

        // Retorno tras crear/editar una clave ajena (ej. Bancos)
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'almacenes') {
            var datos = JSON.parse(sessionStorage.formulario_obj);
            var entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            if (datos && datos.id) {
                sessionStorage.accion = 'actualizar';
            }
            escribirDatos(datos, entidad);
        }

        actualizarEstadoCabeceraAlmacen();

        var idInicial = "{{ $valor_inicial ?? '' }}";
        if (idInicial && !($('#id').val() || '').trim()) {
            seleccionarAlmacenPorId(idInicial, true);
        }

        // Al pulsar Nuevo: reset limpio del formulario y preparación de modo inserción
        $('#teclado-nuevo').on('click', function () {
            sessionStorage.accion = 'insertar';
            $('#id, #AM_DENO, #AM_CAJA, #AM_CAJA_DENO, #AM_BCO, #AM_BCO_DENO').val('');
            actualizarEstadoCabeceraAlmacen();
            $('#AM_DENO').focus();
        });

        // Al teclear un código en CDAM (id) en modo alta y salir: intenta leer si ya existe (a_LEE:s,,s)
        $('#id').on('blur', function () {
            if (sessionStorage.accion !== 'insertar') return;
            var cod = ($(this).val() || '').trim();
            if (!cod) return;
            if (/^\d+$/.test(cod) && cod.length < 2) {
                cod = ('00' + cod).slice(-2);
                $(this).val(cod);
            }
            seleccionarAlmacenPorId(cod, true);
        });

        // Validación y carga automática al escribir código en AM_CAJA / AM_BCO
        $('#AM_CAJA').on('blur', function () {
            resolverBancoPorCodigo('#AM_CAJA', '#AM_CAJA_DENO');
        });
        $('#AM_BCO').on('blur', function () {
            resolverBancoPorCodigo('#AM_BCO', '#AM_BCO_DENO');
        });

        // Sincronizar cabecera tras seleccionar un almacén desde el modal genérico (#formulario-busqueda)
        $('#formulario-busqueda').on('hidden.bs.modal', function () {
            setTimeout(function () {
                actualizarEstadoCabeceraAlmacen();
            }, 250);
        });

        // Actualizar título en vivo al escribir denominación
        $('#AM_DENO').on('input', function () {
            if (sessionStorage.accion === 'actualizar' && ($('#id').val() || '').trim() !== '') {
                $('#lbl-cabecera-almacen').text('Almacén ' + $('#id').val().trim() + ' — ' + ($(this).val().trim() || 'Sin denominación'));
            }
        });
    });
</script>

@include('layouts.formulario_busqueda')

@endsection
