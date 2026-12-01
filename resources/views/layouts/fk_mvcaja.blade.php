@extends('layouts.marco')

@section('content')

<div class="container" id="bodyContent">
    <h2 class="page-title" style="color:#1e293b; font-weight:700; margin-top:10px; margin-bottom:12px;">
        Tesorería <span class="glyphicon glyphicon-menu-right" style="font-size:16px; color:#94a3b8;"></span> Movimientos Caja/Bancos
    </h2>

    <form method="POST" class="form-horizontal" id="form-mvcaja" data-entidad="mvcaja" onsubmit="if(typeof guardarForm==='function'){guardarForm();}">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <a id="teclado-borrar" class="borrar-mvcaja btn btn-custom btn-custom-red" onClick="return confirm('¿Desea eliminar este movimiento?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="mvcaja" data-campos-mostrar="id,MV_FEC,MV_DCTO,MV_CTO,MV_BOD,MV_BDD,MV_IMPO,MV_CTB" data-campos-cabecera="Código, Fecha, Documento, Concepto, Banco/Caja Origen, Banco/Caja Destino, Importe, Ctb?">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="mvcaja">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <button type="submit" onClick="return confirm('¿Desea guardar este movimiento?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="mvcaja">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:6px; padding:18px 20px; margin-top:10px;">
            <div class="row" style="margin-bottom:12px;">
                <div class="col-sm-2">
                    <label for="id" style="font-size:12px; font-weight:600;">Código</label>
                    <input type="text" id="id" name="id" class="form-control" maxlength="5" value="{{ old('id') }}" readonly="readonly">
                </div>
                <div class="col-sm-3">
                    <label for="MV_FEC" style="font-size:12px; font-weight:600;"><span class="asterisco">(*)</span> Fecha</label>
                    <div class="calendario" style="padding:0; width:100%;">
                        <input type="text" id="MV_FEC" name="MV_FEC" class="form-control" value="{{ old('MV_FEC') }}" required="required" placeholder="dd/mm/aaaa">
                    </div>
                </div>
                <div class="col-sm-7">
                    <label for="MV_CTO" style="font-size:12px; font-weight:600;">Concepto</label>
                    <input type="text" id="MV_CTO" name="MV_CTO" class="form-control" maxlength="40" value="{{ old('MV_CTO') }}">
                </div>
            </div>

            <div class="row" style="margin-bottom:12px;">
                <div class="col-sm-4">
                    <label for="MV_DCTO" style="font-size:12px; font-weight:600;">Documento</label>
                    <input type="text" id="MV_DCTO" name="MV_DCTO" class="form-control" maxlength="15" value="{{ old('MV_DCTO') }}">
                </div>
                <div class="col-sm-4">
                    <label for="MV_IMPO" style="font-size:12px; font-weight:600;"><span class="asterisco">(*)</span> Importe (€)</label>
                    <input type="number" id="MV_IMPO" step="0.01" name="MV_IMPO" class="form-control" style="text-align:right;" value="{{ old('MV_IMPO') }}" required="required">
                </div>
                <div class="col-sm-4">
                    <label for="MV_CTB" style="font-size:12px; font-weight:600;">Contabilizado?</label>
                    <input type="text" id="MV_CTB" name="MV_CTB" class="form-control" maxlength="1" value="{{ old('MV_CTB') }}" readonly="readonly">
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <label for="MV_BAO" style="font-size:12px; font-weight:600;"><span class="asterisco">(*)</span> Banco / Caja Origen</label>
                    <div style="display:flex; gap:5px;">
                        <input type="text" id="MV_BAO" name="MV_BAO" class="form-control" style="width:72px; text-align:center;" maxlength="2" value="{{ old('MV_BAO') }}" required="required">
                        <input type="text" id="MV_BAO_DENO" name="MV_BAO_DENO" class="form-control" value="{{ old('MV_BAO_DENO') }}" readonly="readonly">
                        <button type="button" class="in-form-btn buscar-clave-ajena" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-entidad-e="bao" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-sm-6">
                    <label for="MV_BAD" style="font-size:12px; font-weight:600;"><span class="asterisco">(*)</span> Banco / Caja Destino</label>
                    <div style="display:flex; gap:5px;">
                        <input type="text" id="MV_BAD" name="MV_BAD" class="form-control" style="width:72px; text-align:center;" maxlength="2" value="{{ old('MV_BAD') }}" required="required">
                        <input type="text" id="MV_BAD_DENO" name="MV_BAD_DENO" class="form-control" value="{{ old('MV_BAD_DENO') }}" readonly="readonly">
                        <button type="button" class="in-form-btn buscar-clave-ajena" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-entidad-e="bad" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" data-entidad="mvcaja" data-campos="id,MV_FEC,MV_DCTO,MV_CTO,MV_IMPO,MV_CTB,MV_BAO,MV_BAO_DENO,MV_BAD,MV_BAD_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bao" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MV_BAO,BA_DENO|MV_BAO_DENO">
        <input type="hidden" data-entidad="bad" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MV_BAD,BA_DENO|MV_BAD_DENO">
    </form>
</div>

<script>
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

        var originalEscribirDatos = window.escribirDatos;
        window.escribirDatos = function (datos, entidad, campos_clave_ajena, campos_a_mostrar) {
            if (entidad === 'mvcaja') {
                $('#id').val(datos.id || '');
                $('#MV_FEC').val(datos.MV_FEC || '');
                $('#MV_DCTO').val(datos.MV_DCTO || '');
                $('#MV_CTO').val(datos.MV_CTO || '');
                $('#MV_IMPO').val(datos.MV_IMPO !== undefined ? datos.MV_IMPO : '');
                $('#MV_CTB').val(datos.MV_CTB || '');
                $('#MV_BAO').val(datos.MV_BAO || '');
                $('#MV_BAO_DENO').val(datos.MV_BAO_DENO || datos.MV_BOD || '');
                $('#MV_BAD').val(datos.MV_BAD || '');
                $('#MV_BAD_DENO').val(datos.MV_BAD_DENO || datos.MV_BDD || '');
                $('.borrar-mvcaja').attr('href', '/borrar_en_mvcaja/' + encodeURIComponent(datos.id || ''));
                return;
            }
            if (entidad === 'bao' || entidad === 'bancos') {
                $('#MV_BAO').val(datos.id || '');
                $('#MV_BAO_DENO').val(datos.BA_DENO || '');
                return;
            }
            if (entidad === 'bad') {
                $('#MV_BAD').val(datos.id || '');
                $('#MV_BAD_DENO').val(datos.BA_DENO || '');
                return;
            }
            if (typeof originalEscribirDatos === 'function') {
                originalEscribirDatos(datos, entidad, campos_clave_ajena, campos_a_mostrar);
            }
        };

        if (sessionStorage.registro_clave_ajena) {
            var rka = JSON.parse(sessionStorage.registro_clave_ajena);
            if (rka !== null && rka.valor !== '') {
                obtenerRegistros(rka.entidad, rka.id, rka.valor, escribirDatos, rka.entidad);
            }
        }

        $('#form-mvcaja').attr('action', '/' + sessionStorage.accion + '_en_mvcaja');
        if (sessionStorage.accion === 'actualizar') {
            var idVal = "{{ old('id') }}";
            $('.borrar-mvcaja').attr('href', '/borrar_en_mvcaja/' + encodeURIComponent(idVal));
        }
    });
</script>

@include('layouts.formulario_busqueda')
@endsection
