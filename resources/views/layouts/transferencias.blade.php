@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.tesoreria_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Tesorería <span class="glyphicon glyphicon-menu-right"></span> Transferencias</h2>

    <!-- Formulario de transferencias -->
    <form method="POST" class="form-horizontal" id="form-transferencias" data-entidad="transferencias" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-transferencias btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="transferencias" data-campos-mostrar="id,XT_FEC,XT_NMBC,XT_TIPO,XT_TTT" data-campos-cabecera="Nº Remesa, Fecha Remesa, Nombre Banco, Tipo Remesa, Total Remesa">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="transferencias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="transferencias">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Exportar SEPA XML -->
            <button type="button" title="Exportar la remesa a un fichero XML (abre un diálogo)" class="sepa-xml-btn btn btn-custom btn-custom-blue" data-entidad="transferencias">
                <i class="glyphicon glyphicon-export"></i> SEPA-<u>X</u>ML
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_4">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_transferencias" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Nº Remesa -->
            <div class="form-group">
                <label for="id">Nº Remesa:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Cliente -->
            <div class="form-group">
                <label for="BA_DENO"><span class="asterisco">(*)</span> Banco:</label>
                <input type="hidden" id="XT_BCO" name="XT_BCO"  class="form-control" value="{{ old('XT_BCO') }}">
                <input type="text" aria-labelledby="XT_BCO" required="required" name="BA_DENO"  id="BA_DENO"  class="form-control" value="{{ old('BA_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="XT_BCO" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-cabecera="Código, Nombre Banco, Teléfono, Email, IBAN Bancario" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="XT_BCO" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="bancos" data-formulario="form-transferencias" data-clave-ajena="XT_BCO">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="XT_BCO" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="bancos">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Cuenta Banco -->
            <div class="form-group">
                <label for="BA_IBAN">Cuenta Banco:</label>
                <input type="text" id="BA_IBAN" name="BA_IBAN"  class="form-control" value="{{ old('BA_IBAN') }}" readonly="readonly">
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Fecha Remesa -->
            <div class="form-group">
                <label for="XT_FEC"><span class="asterisco">(*)</span> Fecha Remesa:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="XT_FEC" name="XT_FEC"  class="form-control" value="{{ old('XT_FEC') }}" required="required">
                </div>
            </div>

            <!-- Referencia -->
            <div class="form-group">
                <label for="XT_REF">Referencia:</label>
                <input type="text" id="XT_REF" name="XT_REF"  class="form-control" value="{{ old('XT_REF') }}">
            </div>

            <!-- Tipo -->
            <div class="form-group">
                <label for="XT_TIPO"><span class="asterisco">(*)</span> Tipo:</label>
                <select id="XT_TIPO" name="XT_TIPO" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="C" {{ (old("XT_TIPO") == "C" ? "selected":"") }}>C - Efectivo</option>
                    <option value="J" {{ (old("XT_TIPO") == "J" ? "selected":"") }}>J - Tarjeta de Crédito</option>
                    <option value="T" {{ (old("XT_TIPO") == "T" ? "selected":"") }}>T - Talón</option>
                    <option value="E" {{ (old("XT_TIPO") == "E" ? "selected":"") }}>E - Efecto</option>
                    <option value="L" {{ (old("XT_TIPO") == "L" ? "selected":"") }}>L - Letra Cambio</option>
                    <option value="P" {{ (old("XT_TIPO") == "P" ? "selected":"") }}>P - Pagaré</option>
                    <option value="R" {{ (old("XT_TIPO") == "R" ? "selected":"") }}>R - Recibo</option>
                    <option value="X" {{ (old("XT_TIPO") == "X" ? "selected":"") }}>X - Transferencia</option>
                    <option value="O" {{ (old("XT_TIPO") == "O" ? "selected":"") }}>O - Otros</option>
                </select>
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">RELACIÓN DE PAGOS DE TRANSFERENCIA</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ------------------------------------------------------->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-6">
                    <!-- Relación de Pagos de Transferencia-->
                    <div class="form-group">
                        <input type="hidden" id="XT_PAG_" name="XT_PAG_"  class="form-control" value="{{ old('XT_PAG_') }}">
                        <input type="hidden" id="XT_PAG" name="XT_PAG"  class="form-control" value="{{ old('XT_PAG') }}" data-tabla="tabla_rm_pag">
                        <table class="table" id="form_rm_pag">
                            <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="form_rm_pag" type="text" id="id_npago" name="id_npago" value="" placeholder="Nº Pago" readonly="readonly" data-requerido="required"></td>
                                    <td><button aria-labelledby="form_rm_pag" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pagos" data-campos-mostrar="id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO" data-campos-cabecera="Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input aria-labelledby="form_rm_pag" type="hidden" id="id_codprv" name="id_codprv" value=""></td>
                                    <td><input aria-labelledby="form_rm_pag" type="text" id="id_doc" name="id_doc" value="" placeholder="Documento" readonly="readonly"></td>
                                    <td><input aria-labelledby="form_rm_pag" type="number" id="id_importe" name="id_importe" value="" step="0.01" placeholder="Importe" readonly="readonly"></td>
                                    <td><button aria-labelledby="form_rm_pag" type="button" class="in-form-btn datagrid-add tttremesap" data-form="form_rm_pag" data-tabla="tabla_rm_pag"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="form_rm_pag" type="button" class="in-form-btn datagrid-rem tttremesap" data-form="form_rm_pag" data-tabla="tabla_rm_pag"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_rm_pag" class="datagrid"  data-form="form_rm_pag" data-campo-rel="XT_PAG" data-cols-nograbables="1" data-cols-novisibles="1">
                            <thead>
                                <tr>
                                    <th>Nº Pago</th>
                                    <th>Cod Prov</th>
                                    <th>Documento</th>
                                    <th>Importe</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Total Remesa -->
            <div class="form-group">
                <label for="XT_TTT">Total Remesa:</label>
                <input type="number" step="0.01" id="XT_TTT" name="XT_TTT"  class="form-control" value="{{ old('XT_TTT') }}" readonly="readonly">
            </div>
        </div>


        <!--data-campos="id,XT_BCO,BA_DENO,BA_IBAN,XT_FEC,RM_GFIN,XT_TTT"-->
        <input type="hidden" data-entidad="transferencias" data-campos="id,XT_BCO,BA_DENO,BA_IBAN,XT_FEC,XT_NMBC,XT_TIPO,XT_REF,XT_TTT" data-campos-boleanos="" data-campos-select="XT_TIPO" data-campos-grid="XT_PAG" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|XT_BCO,BA_DENO,BA_IBAN">
        <input type="hidden" data-entidad="pagos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_npago,PG_DTO|id_doc,PG_IMPO|id_importe">

        <input type="hidden" id="XT_XML" name="XT_XML" value="{{ old('XT_XML') }}">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-transferencias btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="transferencias" data-campos-mostrar="id,XT_FEC,XT_NMBC,XT_TIPO,XT_TTT" data-campos-cabecera="Nº Remesa, Fecha Remesa, Nombre Banco, Tipo Remesa, Total Remesa">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="transferencias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" id="teclado-guardar" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="transferencias">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Exportar SEPA XML -->
            <button type="button" id="teclado-sepa-xml" title="Exportar la remesa a un fichero XML (abre un diálogo)" class="sepa-xml-btn btn btn-custom btn-custom-blue" data-entidad="transferencias">
                <i class="glyphicon glyphicon-export"></i> SEPA-<u>X</u>ML
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_4">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de transferencias -->
</div>

<script>
    $(document).ready(function () {

        var rutas_origen = JSON.parse(sessionStorage.rutas_origen);
        //console.log(('Rutas origen >>', rutas_origen);
        ruta_actual = window.location.href;
        ruta_anterior = rutas_origen[rutas_origen.length - 1];
        if (ruta_actual !== ruta_anterior) {
            rutas_origen.push(window.location.href);
            sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        }
        // establecemos la entidad activa
        sessionStorage.entidad = 'transferencias';

        if (typeof sessionStorage.accion === 'undefined') {
            sessionStorage.accion = 'insertar';
        }
<?php
// tras un submit se setea 'accion' según corresponda
if (session()->get('accion')) {
    echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
    session()->forget('accion');
}
?>

        ////////////////////////////////////////////////////////////////////////
        // se carga la página tras haber hecho clic en el botón "volver" de una
        //  vista de edición--> Main()
        //NOTA: registro_activo_empleados ha sido sustituido por registro_activo. REVISAR
        //console.log((sessionStorage);
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'transferencias') {

            datos = JSON.parse(sessionStorage.formulario_obj);
            //console.log((datos);
            entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, entidad);
        }

        ////////////////////////////////////////////////////////////////////////
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-transferencias').attr('action', '/' + sessionStorage.accion + '_en_transferencias');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')
@include('layouts.exportar-sepa-xml')
@endsection
