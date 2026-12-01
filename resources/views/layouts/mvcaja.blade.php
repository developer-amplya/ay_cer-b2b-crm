@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.tesoreria_menu')

<style>
    /* Tema Corporativo Ámbar/Naranja - ay_obras_nuVol */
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
    .conta-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        margin-left: 6px;
        vertical-align: middle;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    #form-mvcaja .gs-card-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 18px 20px;
        margin-top: 10px;
    }
    #form-mvcaja .gs-row {
        margin-bottom: 12px;
    }
    #form-mvcaja .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 4px;
    }
    #form-mvcaja .gs-field label .asterisco {
        color: #dc2626;
        margin-right: 2px;
    }
    #form-mvcaja .gs-field .form-control {
        width: 100%;
        height: 32px;
        padding: 4px 10px;
        font-size: 13px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        box-shadow: none;
    }
    #form-mvcaja .gs-field .form-control:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 2px rgba(234, 88, 12, 0.14);
    }
    #form-mvcaja .gs-field .form-control[readonly] {
        background-color: #fafaf9;
        color: #57534e;
    }
    #form-mvcaja .gs-fk-group {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    #form-mvcaja .gs-fk-group .gs-fk-code {
        width: 72px;
        flex: 0 0 72px;
        text-align: center;
        font-weight: 600;
    }
    #form-mvcaja .gs-fk-group .gs-fk-deno {
        flex: 1 1 auto;
    }
    #form-mvcaja .gs-fk-group .in-form-btn {
        flex: 0 0 auto;
        height: 32px;
        min-width: 32px;
        padding: 0 8px;
        border-radius: 5px;
        border: 1px solid #d6d3d1;
        background: #fff7ed;
        color: #c2410c;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    #form-mvcaja .gs-fk-group .in-form-btn:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    #form-mvcaja .gs-fk-group .in-form-btn.btn-clear {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }
    #form-mvcaja .gs-fk-group .in-form-btn.btn-clear:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    #form-mvcaja .gs-cuadro-group {
        border: 1px solid #fed7aa;
        background: #fffbf5;
        border-radius: 6px;
        padding: 14px 16px 10px 16px;
        margin-bottom: 14px;
    }
    #form-mvcaja .gs-cuadro-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #c2410c;
        margin-bottom: 10px;
        border-bottom: 1px solid #fed7aa;
        padding-bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    .gs-btn-mini {
        padding: 3px 9px;
        font-size: 12px;
        border-radius: 4px;
        border: 1px solid #fed7aa;
        background: #fff7ed;
        color: #c2410c;
        font-weight: 600;
        cursor: pointer;
    }
    .gs-btn-mini:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }
    .gs-flow-visual {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        padding: 10px 16px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }
    .gs-flow-node {
        flex: 1 1 200px;
    }
    .gs-flow-node .lbl {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: #78716c;
    }
    .gs-flow-node .val {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 2px;
    }
    .gs-flow-arrow {
        flex: 0 0 auto;
        text-align: center;
        padding: 4px 14px;
        background: #ffffff;
        border: 1px solid #fdba74;
        border-radius: 999px;
        color: #c2410c;
        font-weight: 700;
        font-size: 14px;
    }
    .calendario-wrap .calendario {
        width: 100%;
        padding: 0;
        float: none;
    }
</style>

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">
        <span>Tesorería <span class="glyphicon glyphicon-menu-right"></span> Movimientos Caja/Bancos</span>
        <span class="header-info-pill" id="lbl-cabecera-mv">
            {{ old('id') ? ('Movimiento nº ' . old('id') . (old('MV_CTO') ? ' — ' . old('MV_CTO') : '')) : 'Nuevo Movimiento / Sin selección' }}
        </span>
    </h2>

    <!-- Formulario principal de Movimientos Caja/Bancos -->
    <form method="POST" class="form-horizontal" id="form-mvcaja" data-entidad="mvcaja" onsubmit="return validarEnvioMv();">
        {{ csrf_field() }}

        <!-- Barra de herramientas superior unificada -->
        <div class="buttons-area clearfix">
            <!-- Borrar -->
            <a id="teclado-borrar" class="borrar-mvcaja btn btn-custom btn-custom-red" onClick="return confirmarBorradoMv();" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- Buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Movimientos Caja/Bancos (mv_ls)" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="mvcaja" data-campos-mostrar="id,MV_FEC,MV_DCTO,MV_CTO,MV_BOD,MV_BDD,MV_IMPO,MV_CTB" data-campos-cabecera="Código, Fecha, Documento, Concepto, Banco/Caja Origen, Banco/Caja Destino, Importe, Ctb?">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- Nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="mvcaja">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Guardar -->
            <button type="submit" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="mvcaja">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Imprimir Justificante -->
            <button type="button" id="btn-imprimir-mv" class="btn btn-custom btn-custom-blue" title="Imprimir justificante de traspaso Caja/Banco">
                <i class="glyphicon glyphicon-print"></i> Imprimir
            </button>

            <!-- Ayuda -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_5">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')
        <div id="alert_mvcaja" class="alert" style="display:none; margin-top:8px;"></div>

        <div class="gs-card-panel">

            <!-- Resumen visual del movimiento -->
            <div class="gs-flow-visual">
                <div class="gs-flow-node">
                    <div class="lbl">Origen (Sale de)</div>
                    <div class="val" id="flow-origen">Sin seleccionar</div>
                </div>
                <div class="gs-flow-arrow">
                    <span id="flow-importe">0,00 €</span> &nbsp;<i class="glyphicon glyphicon-arrow-right"></i>
                </div>
                <div class="gs-flow-node" style="text-align:right;">
                    <div class="lbl">Destino (Entra en)</div>
                    <div class="val" id="flow-destino">Sin seleccionar</div>
                </div>
            </div>

            <!-- Bloque Datos Generales del Movimiento -->
            <div class="gs-cuadro-group">
                <div class="gs-cuadro-title">
                    <span><i class="glyphicon glyphicon-transfer"></i> Datos del Movimiento</span>
                </div>

                <div class="row gs-row">
                    <div class="col-sm-2 gs-field">
                        <label for="id">Código</label>
                        <input type="text" id="id" name="id" class="form-control" maxlength="5" value="{{ old('id') }}" readonly="readonly" placeholder="Automático">
                    </div>

                    <div class="col-sm-2 gs-field calendario-wrap">
                        <label for="MV_FEC"><span class="asterisco">(*)</span> Fecha</label>
                        <div class="calendario">
                            <input type="text" id="MV_FEC" name="MV_FEC" class="form-control" value="{{ old('MV_FEC') }}" required="required" placeholder="dd/mm/aaaa">
                        </div>
                    </div>

                    <div class="col-sm-8 gs-field">
                        <label for="MV_CTO">Concepto</label>
                        <input type="text" id="MV_CTO" name="MV_CTO" class="form-control" maxlength="40" value="{{ old('MV_CTO') }}" placeholder="Descripción o motivo del traspaso entre caja y bancos">
                    </div>
                </div>

                <div class="row gs-row">
                    <div class="col-sm-4 gs-field">
                        <label for="MV_DCTO">Documento</label>
                        <input type="text" id="MV_DCTO" name="MV_DCTO" class="form-control" maxlength="15" value="{{ old('MV_DCTO') }}" placeholder="Nº justificante / talón / referencia">
                    </div>

                    <div class="col-sm-4 gs-field">
                        <label for="MV_IMPO"><span class="asterisco">(*)</span> Importe (€)</label>
                        <input type="number" id="MV_IMPO" step="0.01" name="MV_IMPO" class="form-control" style="text-align:right; font-weight:700;" value="{{ old('MV_IMPO') }}" required="required" placeholder="0.00">
                    </div>

                    <div class="col-sm-4 gs-field">
                        <label for="MV_CTB">Contabilizado?</label>
                        <input type="text" id="MV_CTB" name="MV_CTB" class="form-control" style="text-align:center; font-weight:700;" maxlength="1" value="{{ old('MV_CTB') }}" readonly="readonly" placeholder="No">
                    </div>
                </div>
            </div>

            <!-- Bloque Cuentas / Bancos Origen y Destino -->
            <div class="gs-cuadro-group" style="margin-bottom:0;">
                <div class="gs-cuadro-title">
                    <span><i class="glyphicon glyphicon-euro"></i> Cuentas de Origen y Destino</span>
                    <button type="button" id="btn-swap-bancos" class="gs-btn-mini" title="Intercambiar Banco/Caja Origen y Destino">
                        <i class="glyphicon glyphicon-sort"></i> Intercambiar Origen ↔ Destino
                    </button>
                </div>

                <div class="row gs-row">
                    <div class="col-sm-6 gs-field" id="ajena_bao">
                        <label for="MV_BAO"><span class="asterisco">(*)</span> Banco / Caja Origen (BO)</label>
                        <div class="gs-fk-group">
                            <input type="text" id="MV_BAO" name="MV_BAO" class="form-control gs-fk-code" maxlength="2" value="{{ old('MV_BAO') }}" required="required" placeholder="BO">
                            <input type="text" id="MV_BAO_DENO" name="MV_BAO_DENO" class="form-control gs-fk-deno" value="{{ old('MV_BAO_DENO') }}" readonly="readonly" placeholder="Seleccione banco/caja origen...">
                            <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar banco/caja origen" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-entidad-e="bao" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" class="in-form-btn crear-clave-ajena" title="Nuevo banco/caja" data-entidad="bancos" data-formulario="form-mvcaja" data-clave-ajena="MV_BAO">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" class="in-form-btn btn-clear gs-clear-bco" data-side="bao" title="Limpiar origen">
                                <i class="glyphicon glyphicon-remove"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-sm-6 gs-field" id="ajena_bad">
                        <label for="MV_BAD"><span class="asterisco">(*)</span> Banco / Caja Destino (BD)</label>
                        <div class="gs-fk-group">
                            <input type="text" id="MV_BAD" name="MV_BAD" class="form-control gs-fk-code" maxlength="2" value="{{ old('MV_BAD') }}" required="required" placeholder="BD">
                            <input type="text" id="MV_BAD_DENO" name="MV_BAD_DENO" class="form-control gs-fk-deno" value="{{ old('MV_BAD_DENO') }}" readonly="readonly" placeholder="Seleccione banco/caja destino...">
                            <button type="button" class="in-form-btn buscar-clave-ajena" title="Buscar banco/caja destino" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-entidad-e="bad" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" class="in-form-btn crear-clave-ajena" title="Nuevo banco/caja" data-entidad="bancos" data-formulario="form-mvcaja" data-clave-ajena="MV_BAD">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" class="in-form-btn btn-clear gs-clear-bco" data-side="bad" title="Limpiar destino">
                                <i class="glyphicon glyphicon-remove"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Metadatos para compatibilidad con scripts.js -->
        <input type="hidden" data-entidad="mvcaja" data-campos="id,MV_FEC,MV_DCTO,MV_CTO,MV_IMPO,MV_CTB,MV_BAO,MV_BAO_DENO,MV_BAD,MV_BAD_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bao" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MV_BAO,BA_DENO|MV_BAO_DENO">
        <input type="hidden" data-entidad="bad" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MV_BAD,BA_DENO|MV_BAD_DENO">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MV_BAO,BA_DENO|MV_BAO_DENO">

    </form>
</div>

<script>
    function fmtEurMv(n) {
        var val = parseFloat(n);
        if (isNaN(val)) val = 0;
        return val.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    }

    function escMv(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function mostrarAlertaMv(tipo, mensaje) {
        var $al = $('#alert_mvcaja');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
           .addClass('alert-' + tipo)
           .html(mensaje + '<button type="button" class="close" onclick="$(\'#alert_mvcaja\').hide();">&times;</button>')
           .show();
    }

    function fechaHoyMvStr() {
        var d = new Date();
        var dd = ('0' + d.getDate()).slice(-2);
        var mm = ('0' + (d.getMonth() + 1)).slice(-2);
        return dd + '/' + mm + '/' + d.getFullYear();
    }

    function actualizarResumenMv() {
        var idVal = $.trim($('#id').val());
        var cto = $.trim($('#MV_CTO').val());
        var impo = parseFloat($('#MV_IMPO').val());
        if (isNaN(impo)) impo = 0;
        var ctb = $.trim($('#MV_CTB').val());

        var bao = $.trim($('#MV_BAO').val());
        var baoDeno = $.trim($('#MV_BAO_DENO').val());
        var bad = $.trim($('#MV_BAD').val());
        var badDeno = $.trim($('#MV_BAD_DENO').val());

        $('#flow-origen').text(bao ? (bao + (baoDeno ? ' — ' + baoDeno : '')) : 'Sin seleccionar');
        $('#flow-destino').text(bad ? (bad + (badDeno ? ' — ' + badDeno : '')) : 'Sin seleccionar');
        $('#flow-importe').text(fmtEurMv(impo));

        if (idVal !== '') {
            var html = 'Movimiento nº ' + escMv(idVal);
            if (cto !== '') html += ' — ' + escMv(cto);
            html += ' · ' + fmtEurMv(impo);
            if (ctb === 'S') {
                html += '<span class="conta-badge">Contabilizado</span>';
            }
            $('#lbl-cabecera-mv').html(html);
            $('.borrar-mvcaja').attr('href', '/borrar_en_mvcaja/' + encodeURIComponent(idVal));
        } else {
            $('#lbl-cabecera-mv').text('Nuevo Movimiento / Sin selección');
            $('.borrar-mvcaja').attr('href', '#');
        }

        $('#form-mvcaja').attr('action', '/' + (sessionStorage.accion || 'insertar') + '_en_mvcaja');
    }

    function poblarFormularioMv(reg) {
        if (!reg || typeof reg !== 'object') return;
        $('#id').val(reg.id || '');
        $('#MV_FEC').val(reg.MV_FEC || '');
        $('#MV_DCTO').val(reg.MV_DCTO || '');
        $('#MV_CTO').val(reg.MV_CTO || '');
        $('#MV_IMPO').val(reg.MV_IMPO !== undefined && reg.MV_IMPO !== '' ? reg.MV_IMPO : '');
        $('#MV_CTB').val(reg.MV_CTB || '');
        $('#MV_BAO').val(reg.MV_BAO || '');
        $('#MV_BAO_DENO').val(reg.MV_BAO_DENO || reg.MV_BOD || '');
        $('#MV_BAD').val(reg.MV_BAD || '');
        $('#MV_BAD_DENO').val(reg.MV_BAD_DENO || reg.MV_BDD || '');
        actualizarResumenMv();
    }

    function validarEnvioMv() {
        var bao = $.trim($('#MV_BAO').val());
        var bad = $.trim($('#MV_BAD').val());
        if (bao === '' || bad === '') {
            mostrarAlertaMv('danger', 'Debe seleccionar tanto el Banco/Caja Origen como el Banco/Caja Destino.');
            return false;
        }
        if (bao === bad) {
            mostrarAlertaMv('danger', 'El Banco/Caja Origen y el Banco/Caja Destino no pueden ser el mismo.');
            return false;
        }
        if (!confirm('¿Desea guardar los datos de este movimiento?')) {
            return false;
        }
        if (typeof guardarForm === 'function') {
            guardarForm();
        }
        return true;
    }

    function confirmarBorradoMv() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaMv('warning', 'Seleccione primero un movimiento existente para poder eliminarlo.');
            return false;
        }
        if ($.trim($('#MV_CTB').val()) === 'S') {
            mostrarAlertaMv('danger', 'No puede eliminar este movimiento porque ya está contabilizado.');
            return false;
        }
        return confirm('¿Desea eliminar el movimiento nº ' + idVal + '?');
    }

    function cargarMvPorId(id) {
        if (!id) return;
        $.ajax({
            type: 'POST',
            url: '/obtener_registro/mvcaja/' + encodeURIComponent(id),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (data) {
                if (data && data.registro && data.registro.id) {
                    sessionStorage.accion = 'actualizar';
                    poblarFormularioMv(data.registro);
                }
            }
        });
    }

    function abrirVistaImprimibleMv() {
        var idVal = $.trim($('#id').val());
        if (idVal === '') {
            mostrarAlertaMv('warning', 'Debe guardar o seleccionar un movimiento antes de imprimir.');
            return;
        }
        var impo = parseFloat($('#MV_IMPO').val()) || 0;
        var w = window.open('', '_blank', 'width=760,height=520');
        w.document.write('<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Movimiento ' + escMv(idVal) + '</title>'
            + '<style>body{font-family:Arial,sans-serif;color:#1e293b;margin:28px;} .head{display:flex;justify-content:space-between;border-bottom:3px solid #ea580c;padding-bottom:12px;margin-bottom:20px;}'
            + 'h1{margin:0;font-size:20px;color:#9a3412;} .box{border:1px solid #fed7aa;background:#fffbf5;border-radius:6px;padding:14px 18px;margin-bottom:16px;font-size:14px;line-height:1.8;}'
            + '.total{font-size:22px;font-weight:700;color:#9a3412;text-align:right;margin-top:12px;} .no-print{margin-top:20px;text-align:right;} @media print{.no-print{display:none;}}</style></head><body>'
            + '<div class="head"><div><h1>JUSTIFICANTE MOVIMIENTO CAJA / BANCO</h1><div style="font-size:13px;color:#57534e;margin-top:4px;">Tesorería · ayCloud</div></div>'
            + '<div style="text-align:right;font-size:13px;"><div><strong>Nº Movimiento:</strong> ' + escMv(idVal) + '</div><div><strong>Fecha:</strong> ' + escMv($('#MV_FEC').val()) + '</div></div></div>'
            + '<div class="box">'
            + '<div><strong>Banco / Caja Origen:</strong> ' + escMv($('#MV_BAO').val()) + ' — ' + escMv($('#MV_BAO_DENO').val()) + '</div>'
            + '<div><strong>Banco / Caja Destino:</strong> ' + escMv($('#MV_BAD').val()) + ' — ' + escMv($('#MV_BAD_DENO').val()) + '</div>'
            + '<div><strong>Documento:</strong> ' + escMv($('#MV_DCTO').val() || '—') + '</div>'
            + '<div><strong>Concepto:</strong> ' + escMv($('#MV_CTO').val() || '—') + '</div>'
            + '<div><strong>Contabilizado:</strong> ' + ($('#MV_CTB').val() === 'S' ? 'Sí' : 'No') + '</div>'
            + '</div>'
            + '<div class="total">IMPORTE: ' + fmtEurMv(impo) + '</div>'
            + '<div class="no-print"><button onclick="window.print()" style="padding:8px 18px;background:#ea580c;color:#fff;border:none;border-radius:5px;font-weight:700;cursor:pointer;">Imprimir</button></div>'
            + '</body></html>');
        w.document.close();
    }

    $(document).ready(function () {
        var rutas_origen = [];
        try { rutas_origen = JSON.parse(sessionStorage.rutas_origen || '[]'); } catch (e) { rutas_origen = []; }
        var ruta_actual = window.location.href;
        if (!rutas_origen.length || rutas_origen[rutas_origen.length - 1] !== ruta_actual) {
            rutas_origen.push(ruta_actual);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }

        sessionStorage.entidad = 'mvcaja';
        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
        @if (session()->get('accion'))
            sessionStorage.accion = "{{ session()->get('accion') }}";
            <?php session()->forget('accion'); ?>
        @endif

        // Envolver escribirDatos para mvcaja, bao y bad
        var originalEscribirDatos = window.escribirDatos;
        window.escribirDatos = function (datos, entidad, campos_clave_ajena, campos_a_mostrar) {
            if (entidad === 'mvcaja') {
                poblarFormularioMv(datos);
                return;
            }
            if (entidad === 'bao' || entidad === 'bancos') {
                $('#MV_BAO').val(datos.id || '');
                $('#MV_BAO_DENO').val(datos.BA_DENO || '');
                actualizarResumenMv();
                return;
            }
            if (entidad === 'bad') {
                $('#MV_BAD').val(datos.id || '');
                $('#MV_BAD_DENO').val(datos.BA_DENO || '');
                actualizarResumenMv();
                return;
            }
            if (typeof originalEscribirDatos === 'function') {
                originalEscribirDatos(datos, entidad, campos_clave_ajena, campos_a_mostrar);
            }
        };

        if (sessionStorage.formulario_obj && sessionStorage.origen === 'mvcaja') {
            var datosPrev = JSON.parse(sessionStorage.formulario_obj);
            sessionStorage.removeItem('origen');
            poblarFormularioMv(datosPrev);
        } else if ($.trim($('#id').val()) !== '') {
            sessionStorage.accion = 'actualizar';
        } else if ($.trim($('#MV_FEC').val()) === '') {
            $('#MV_FEC').val(fechaHoyMvStr());
        }

        @if (!empty($valor_inicial) && !old('id'))
            cargarMvPorId("{{ addslashes($valor_inicial) }}");
        @endif

        $('#MV_CTO, #MV_IMPO, #MV_BAO, #MV_BAD').on('input change', actualizarResumenMv);

        $('.gs-clear-bco').on('click', function () {
            if ($(this).data('side') === 'bao') {
                $('#MV_BAO, #MV_BAO_DENO').val('');
            } else {
                $('#MV_BAD, #MV_BAD_DENO').val('');
            }
            actualizarResumenMv();
        });

        $('#btn-swap-bancos').on('click', function () {
            var c1 = $('#MV_BAO').val(), d1 = $('#MV_BAO_DENO').val();
            $('#MV_BAO').val($('#MV_BAD').val());
            $('#MV_BAO_DENO').val($('#MV_BAD_DENO').val());
            $('#MV_BAD').val(c1);
            $('#MV_BAD_DENO').val(d1);
            actualizarResumenMv();
        });

        $('#btn-imprimir-mv').on('click', abrirVistaImprimibleMv);

        actualizarResumenMv();
    });
</script>

@include('layouts.formulario_busqueda')
@endsection
