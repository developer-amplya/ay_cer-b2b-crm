@extends('layouts.marco')

@section('content')

<style>
    .page-title {
        color: #1e293b;
        font-weight: 700;
        margin-top: 10px;
        margin-bottom: 12px;
    }
    .page-title .glyphicon {
        font-size: 16px;
        color: #94a3b8;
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
    }
    #form-bancos .gs-row { margin-bottom: 10px; }
    #form-bancos .gs-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #44403c;
        margin-bottom: 3px;
    }
    #form-bancos .gs-field .form-control {
        width: 100% !important;
        height: 33px;
        padding: 4px 9px;
        font-size: 13px;
    }
    #form-bancos .gs-field textarea.form-control {
        height: auto;
        resize: vertical;
    }
    .iban-grid-inputs {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 6px;
    }
    .iban-part { display: flex; flex-direction: column; }
    .iban-part label { font-size: 11px !important; color: #78716c !important; text-align: center; margin-bottom: 2px !important; }
    .iban-part input { text-align: center; font-family: monospace; font-weight: 700; }
</style>

<div class="container" id="bodyContent">
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Nuestros Bancos (Cuentas)</h2>

    <form method="POST" class="form-horizontal" id="form-bancos" data-entidad="bancos" onsubmit="guardarForm()">
        {{ csrf_field() }}

        <div class="buttons-area clearfix">
            <a id="teclado-borrar" class="borrar-bancos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Selección de Bancos" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN,BA_COD,BA_OFI,BA_DC,BA_CUEN" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN, Entidad, Oficina, DC, Cuenta">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="bancos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue" data-entidad="bancos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>
        </div>

        @include('errors.errors')
        @include('errors.errors-and-messages')

        <div class="gs-cuadro-group">
            <div class="gs-cuadro-title"><i class="glyphicon glyphicon-briefcase"></i> Datos del Banco / Caja</div>
            <div class="row gs-row">
                <div class="col-sm-2 gs-field">
                    <label for="id">Código:</label>
                    <input type="text" id="id" name="id" maxlength="2" class="form-control" value="{{ old('id') }}" readonly="readonly" style="text-align:center; font-weight:700; background:#f8fafc;">
                </div>
                <div class="col-sm-5 gs-field">
                    <label for="BA_DENO"><span class="asterisco" style="color:#ef4444;">*</span> Nombre Banco / Caja:</label>
                    <input type="text" id="BA_DENO" name="BA_DENO" maxlength="40" class="form-control" value="{{ old('BA_DENO') }}" required="required" style="font-weight:700;">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="BA_TIPO"><span class="asterisco" style="color:#ef4444;">*</span> Tipo:</label>
                    <select required="required" id="BA_TIPO" name="BA_TIPO" class="form-control">
                        <option value="B" {{ old('BA_TIPO', 'B') === 'B' ? 'selected' : '' }}>B - Banco</option>
                        <option value="C" {{ old('BA_TIPO') === 'C' ? 'selected' : '' }}>C - Caja</option>
                    </select>
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="BA_MTD">Tesorería Diaria:</label>
                    <select id="BA_MTD" name="BA_MTD" class="form-control">
                        <option value="S" {{ old('BA_MTD', 'S') === 'S' ? 'selected' : '' }}>S - Sí</option>
                        <option value="N" {{ old('BA_MTD') === 'N' ? 'selected' : '' }}>N - No</option>
                    </select>
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-4 gs-field">
                    <label for="BA_DOM">Domicilio:</label>
                    <input type="text" id="BA_DOM" name="BA_DOM" maxlength="40" class="form-control" value="{{ old('BA_DOM') }}">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="BA_POB">Población:</label>
                    <input type="text" id="BA_POB" name="BA_POB" maxlength="30" class="form-control" value="{{ old('BA_POB') }}">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="BA_PROV">Provincia:</label>
                    <input type="text" id="BA_PROV" name="BA_PROV" maxlength="30" class="form-control" value="{{ old('BA_PROV') }}">
                </div>
                <div class="col-sm-2 gs-field">
                    <label for="BA_CDP">Cód. Postal:</label>
                    <input type="text" id="BA_CDP" name="BA_CDP" maxlength="10" class="form-control" value="{{ old('BA_CDP') }}">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-3 gs-field">
                    <label for="BA_TEL">Teléfono:</label>
                    <input type="text" id="BA_TEL" name="BA_TEL" maxlength="25" class="form-control" value="{{ old('BA_TEL') }}">
                </div>
                <div class="col-sm-3 gs-field">
                    <label for="BA_FAX">Fax:</label>
                    <input type="text" id="BA_FAX" name="BA_FAX" maxlength="20" class="form-control" value="{{ old('BA_FAX') }}">
                </div>
                <div class="col-sm-6 gs-field">
                    <label for="BA_EMA">E-mail:</label>
                    <input type="email" id="BA_EMA" name="BA_EMA" maxlength="60" class="form-control" value="{{ old('BA_EMA') }}">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-8 gs-field">
                    <label>Cuenta Bancaria (IBAN + CCC):</label>
                    <div class="iban-grid-inputs">
                        <div class="iban-part" style="width:74px;">
                            <label for="BA_IBAN">IBAN</label>
                            <input type="text" id="BA_IBAN" name="BA_IBAN" maxlength="4" class="form-control" value="{{ old('BA_IBAN') }}" placeholder="ES00">
                        </div>
                        <div class="iban-part" style="width:74px;">
                            <label for="BA_COD">Entidad</label>
                            <input type="text" id="BA_COD" name="BA_COD" maxlength="4" class="form-control" value="{{ old('BA_COD') }}" placeholder="0000">
                        </div>
                        <div class="iban-part" style="width:74px;">
                            <label for="BA_OFI">Oficina</label>
                            <input type="text" id="BA_OFI" name="BA_OFI" maxlength="4" class="form-control" value="{{ old('BA_OFI') }}" placeholder="0000">
                        </div>
                        <div class="iban-part" style="width:52px;">
                            <label for="BA_DC">DC</label>
                            <input type="text" id="BA_DC" name="BA_DC" maxlength="2" class="form-control" value="{{ old('BA_DC') }}" placeholder="00">
                        </div>
                        <div class="iban-part" style="width:136px;">
                            <label for="BA_CUEN">Cuenta</label>
                            <input type="text" id="BA_CUEN" name="BA_CUEN" maxlength="10" class="form-control" value="{{ old('BA_CUEN') }}" placeholder="0000000000">
                        </div>
                    </div>
                </div>
                <div class="col-sm-2 gs-field" style="padding-top:16px;">
                    <label for="BA_SWI">Swift:</label>
                    <input type="text" id="BA_SWI" name="BA_SWI" maxlength="15" class="form-control" value="{{ old('BA_SWI') }}">
                </div>
                <div class="col-sm-2 gs-field" style="padding-top:16px;">
                    <label for="BA_RIES">Riesgo (€):</label>
                    <input type="number" step="0.01" id="BA_RIES" name="BA_RIES" class="form-control" value="{{ old('BA_RIES', '0.00') }}" style="text-align:right;">
                </div>
            </div>

            <div class="row gs-row">
                <div class="col-sm-12 gs-field">
                    <label for="BA_OBS">Observaciones:</label>
                    <textarea id="BA_OBS" name="BA_OBS" rows="3" class="form-control">{{ old('BA_OBS') }}</textarea>
                </div>
            </div>
        </div>

        <input type="hidden" name="BA_CON" id="BA_CON" value="{{ old('BA_CON', '[]') }}">
        <input type="hidden" name="BA_LDTO" id="BA_LDTO" value="{{ old('BA_LDTO', '[]') }}">
        <input type="hidden" name="BA_COND" id="BA_COND" value="{{ old('BA_COND', '[]') }}">
        <input type="hidden" name="BA_CTAS" id="BA_CTAS" value="{{ old('BA_CTAS', '[]') }}">
        <input type="hidden" name="BA_PREF" id="BA_PREF" value="{{ old('BA_PREF', '[]') }}">
        <input type="hidden" name="BA_SIE" id="BA_SIE" value="{{ old('BA_SIE', '0') }}">
        <input type="hidden" name="BA_FPAG" id="BA_FPAG" value="{{ old('BA_FPAG', '') }}">
        <input type="hidden" name="BA_FTAL" id="BA_FTAL" value="{{ old('BA_FTAL', '') }}">

        <input type="hidden" data-entidad="bancos"
               data-campos="id,BA_DENO,BA_DOM,BA_POB,BA_PROV,BA_CDP,BA_TEL,BA_FAX,BA_EMA,BA_IBAN,BA_COD,BA_OFI,BA_DC,BA_CUEN,BA_SWI,BA_RIES,BA_SIE"
               data-campos-boleanos=""
               data-campos-select="BA_TIPO,BA_MTD"
               data-campos-grid="BA_CON,BA_LDTO,BA_COND,BA_CTAS,BA_PREF"
               data-campos-textarea="BA_OBS,BA_FPAG,BA_FTAL"
               data-campos-ajenas="">
    </form>
</div>

<script>
$(document).ready(function () {
    var rutas_origen = sessionStorage.rutas_origen ? JSON.parse(sessionStorage.rutas_origen) : [];
    var ruta_actual = window.location.href;
    var ruta_anterior = rutas_origen[rutas_origen.length - 1];
    if (ruta_actual !== ruta_anterior) {
        rutas_origen.push(window.location.href);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
    }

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

    if (sessionStorage.registro_clave_ajena) {
        var registro_clave_ajena = JSON.parse(sessionStorage.registro_clave_ajena);
        if (registro_clave_ajena !== null && registro_clave_ajena.valor !== '') {
            obtenerRegistros(registro_clave_ajena.entidad, registro_clave_ajena.id, registro_clave_ajena.valor, escribirDatos, registro_clave_ajena.entidad);
        }
    }

    $('#form-bancos').attr('action', '/' + sessionStorage.accion + '_en_bancos');

    if (sessionStorage.accion === 'actualizar') {
        var id = "{{ old('id') }}";
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>

@include('layouts.formulario_busqueda')

@endsection
