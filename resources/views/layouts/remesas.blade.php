@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.tesoreria_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Tesorería <span class="glyphicon glyphicon-menu-right"></span> Remesas Cobros</h2>

    <!-- Formulario de remesas -->
    <form method="POST" class="form-horizontal" id="form-remesas" data-entidad="remesas" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-remesas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="remesas" data-campos-mostrar="id,RM_FEC,RM_NMBC,RM_TIPO,RM_TTT,RM_GFIN" data-campos-cabecera="Nº Remesa, Fecha Remesa, Nombre Banco, Tipo Remesa, Total Remesa, Gastos Financieros">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="remesas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="remesas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_remesas" class="alert"></div>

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
                <input type="hidden" id="RM_BCO" name="RM_BCO"  class="form-control" value="{{ old('RM_BCO') }}">
                <input type="text" aria-labelledby="RM_BCO" required="required" name="BA_DENO"  id="BA_DENO"  class="form-control" value="{{ old('BA_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="RM_BCO" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-cabecera="Código, Nombre Banco, Teléfono, Email, IBAN Bancario" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="RM_BCO" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="bancos" data-formulario="form-remesas" data-clave-ajena="RM_BCO">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="RM_BCO" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="bancos">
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
                <label for="RM_FEC"><span class="asterisco">(*)</span> Fecha Remesa:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="RM_FEC" name="RM_FEC"  class="form-control" value="{{ old('RM_FEC') }}" required="required">
                </div>
            </div>

            <!-- Tipo -->
            <div class="form-group">
                <label for="RM_TIPO"><span class="asterisco">(*)</span> Tipo:</label>
                <select id="RM_TIPO" name="RM_TIPO" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="C" {{ (old("RM_TIPO") == "C" ? "selected":"") }}>C - Efectivo</option>
                    <option value="J" {{ (old("RM_TIPO") == "J" ? "selected":"") }}>J - Tarjeta de Crédito</option>
                    <option value="T" {{ (old("RM_TIPO") == "T" ? "selected":"") }}>T - Talón</option>
                    <option value="E" {{ (old("RM_TIPO") == "E" ? "selected":"") }}>E - Efecto</option>
                    <option value="L" {{ (old("RM_TIPO") == "L" ? "selected":"") }}>L - Letra Cambio</option>
                    <option value="P" {{ (old("RM_TIPO") == "P" ? "selected":"") }}>P - Pagaré</option>
                    <option value="R" {{ (old("RM_TIPO") == "R" ? "selected":"") }}>R - Recibo</option>
                    <option value="X" {{ (old("RM_TIPO") == "X" ? "selected":"") }}>X - Transferencia</option>
                    <option value="O" {{ (old("RM_TIPO") == "O" ? "selected":"") }}>O - Otros</option>
                </select>
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">COBROS CANCELADOS CON REMESA</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ------------------------------------------------------->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-6">
                    <!-- Cobros Cancelados con Remesa -->
                    <div class="form-group">
                        <input type="hidden" id="RM_COB_" name="RM_COB_"  class="form-control" value="{{ old('RM_COB_') }}">
                        <input type="hidden" id="RM_COB" name="RM_COB"  class="form-control" value="{{ old('RM_COB') }}" data-tabla="tabla_rm_cob">
                        <table class="table" id="form_rm_cob">
                            <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="form_rm_cob" type="text" id="id_ncobro" name="id_ncobro" value="" placeholder="Nº Cobro" readonly="readonly" data-requerido="required"></td>
                                    <td><button aria-labelledby="form_rm_cob" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="cobros" data-campos-mostrar="id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO" data-campos-cabecera="NºCobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro" data-preguntas="CB_EST|=|S" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input aria-labelledby="form_rm_cob" type="hidden" id="id_codcli" name="id_codcli" value=""></td>
                                    <td><input aria-labelledby="form_rm_cob" type="number" id="id_imp_remesado" name="id_imp_remesado" value="" step="0.01" placeholder="Importe Remesado" readonly="readonly"></td>
                                    <td><button aria-labelledby="form_rm_cob" type="button" class="in-form-btn datagrid-add tttremesa" data-form="form_rm_cob" data-tabla="tabla_rm_cob"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="form_rm_cob" type="button" class="in-form-btn datagrid-rem tttremesa" data-form="form_rm_cob" data-tabla="tabla_rm_cob"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_rm_cob" class="datagrid"  data-form="form_rm_cob" data-campo-rel="RM_COB" data-cols-nograbables="1" data-cols-novisibles="1">
                            <thead>
                                <tr>
                                    <th>Nº Cobro</th>
                                    <th>Cod Cliente</th>
                                    <th>Importe Remesado</th>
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
            <!-- Gastos Financieros -->
            <div class="form-group">
                <label for="RM_GFIN">Gastos Financieros:</label>
                <input type="number" step="0.01" id="RM_GFIN" name="RM_GFIN"  class="form-control" value="{{ old('RM_GFIN') }}">
            </div>

            <!-- Total Remesa -->
            <div class="form-group">
                <label for="RM_TTT">Total Remesa:</label>
                <input type="number" step="0.01" id="RM_TTT" name="RM_TTT"  class="form-control" value="{{ old('RM_TTT') }}" readonly="readonly">
            </div>
        </div>

        <input type="hidden" data-entidad="remesas" data-campos="id,RM_BCO,BA_DENO,BA_IBAN,RM_FEC,RM_GFIN,RM_TTT" data-campos-boleanos="" data-campos-select="RM_TIPO" data-campos-grid="RM_COB" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|RM_BCO,BA_DENO,BA_IBAN">
        <input type="hidden" data-entidad="cobros" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ncobro,CB_IMPO|id_imp_remesado">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-remesas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="remesas" data-campos-mostrar="id,RM_FEC,RM_NMBC,RM_TIPO,RM_TTT,RM_GFIN" data-campos-cabecera="Nº Remesa, Fecha Remesa, Nombre Banco, Tipo Remesa, Total Remesa, Gastos Financieros">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="remesas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="remesas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de remesas -->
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
        sessionStorage.entidad = 'remesas';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'remesas') {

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
        $('#form-remesas').attr('action', '/' + sessionStorage.accion + '_en_remesas');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
