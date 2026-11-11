@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.tesoreria_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Tesorería <span class="glyphicon glyphicon-menu-right"></span> Cartera Cobros</h2>

    <!-- Formulario de cobros -->
    <form method="POST" class="form-horizontal" id="form-cobros" data-entidad="cobros" onsubmit="if (!comp_importe_cobro()) {
                return false;
            }
            guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-cobros btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="cobros" data-campos-mostrar="id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO" data-campos-cabecera="NºCobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="cobros">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="cobros">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Morosidad -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="cobros" data-campos-mostrar="id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO" data-campos-cabecera="NºCobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro" data-preguntas="CB_EST|<>|R,CB_VTO|<|FECHA_HOY">
                <i class="glyphicon glyphicon-oil"></i> <u>M</u>orosidad
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_cobros" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="id">Nº Cobro:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Cliente -->
            <div class="form-group">
                <label for="CL_DENO"><span class="asterisco">(*)</span> Cliente:</label>
                <input type="hidden" id="CB_CCL" name="CB_CCL"  class="form-control" value="{{ old('CB_CCL') }}">
                <input type="text" aria-labelledby="CL_DENO" required="required" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="CL_DENO" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="CL_DENO" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-cobros" data-clave-ajena="CB_CCL">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="CL_DENO" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- IVA Cliente -->
            <input type="hidden" id="CL_TPIVA" name="CL_TPIVA"  class="form-control" value="{{ old('CL_TPIVA') }}">
            <!-- IVA Cliente -->

            <!-- Población -->
            <div class="form-group">
                <label for="CL_POB">Población:</label>
                <input type="text" id="CL_POB" name="CL_POB"  class="form-control" value="{{ old('CL_POB') }}" readonly="readonly">
            </div>

            <!-- Teléfono -->
            <div class="form-group">
                <label for="CL_TEL">Teléfono:</label>
                <input type="text" id="CL_TEL" name="CL_TEL"  class="form-control" value="{{ old('CL_TEL') }}" readonly="readonly">
            </div>

            <!-- Vendedor -->
            <div class="form-group">
                <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                <input type="hidden" id="CB_VD" name="CB_VD"  class="form-control" value="{{ old('CB_VD') }}">
                <input type="text" aria-labelledby="CB_VD" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="CB_VD" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="CB_VD" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-cobros" data-clave-ajena="CB_VD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="CB_VD" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Fecha Cobro -->
            <div class="form-group">
                <label for="CB_FEC"><span class="asterisco">(*)</span> Fecha Cobro:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="CB_FEC" name="CB_FEC"  class="form-control" value="{{ old('CB_FEC') }}" required="required">
                </div>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Fecha Vencimiento -->
            <div class="form-group">
                <label for="CB_VTO"><span class="asterisco">(*)</span> Fecha Vencimiento:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="CB_VTO" name="CB_VTO"  class="form-control" value="{{ old('CB_VTO') }}" required="required">
                </div>
            </div>

            <!-- Nº Documento -->
            <div class="form-group">
                <label for="CB_DTO">Nº Documento:</label>
                <input type="text" id="CB_DTO" name="CB_DTO"  class="form-control" value="{{ old('CB_DTO') }}" readonly="readonly">
            </div>

            <!-- Tipo -->
            <div class="form-group">
                <label for="CB_TIPO"><span class="asterisco">(*)</span> Tipo:</label>
                <select id="CB_TIPO" name="CB_TIPO" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="C" {{ (old("CB_TIPO") == "C" ? "selected":"") }}>C - Efectivo</option>
                    <option value="J" {{ (old("CB_TIPO") == "J" ? "selected":"") }}>J - Tarjeta de Crédito</option>
                    <option value="T" {{ (old("CB_TIPO") == "T" ? "selected":"") }}>T - Talón</option>
                    <option value="E" {{ (old("CB_TIPO") == "E" ? "selected":"") }}>E - Efecto</option>
                    <option value="L" {{ (old("CB_TIPO") == "L" ? "selected":"") }}>L - Letra Cambio</option>
                    <option value="P" {{ (old("CB_TIPO") == "P" ? "selected":"") }}>P - Pagaré</option>
                    <option value="R" {{ (old("CB_TIPO") == "R" ? "selected":"") }}>R - Recibo</option>
                    <option value="X" {{ (old("CB_TIPO") == "X" ? "selected":"") }}>X - Transferencia</option>
                    <option value="O" {{ (old("CB_TIPO") == "O" ? "selected":"") }}>O - Otros</option>
                </select>
            </div>

            <!-- Banco Origen Documento Cliente -->
            <div class="form-group">
                <label for="CB_BAO">Banco Origen Documento Cliente:</label>
                <input type="text" id="CB_BAO" name="CB_BAO"  class="form-control" value="{{ old('CB_BAO') }}">
            </div>

            <!-- Importe Cobro -->
            <div class="form-group">
                <label for="CB_IMPO">Importe Cobro:</label>
                <input type="number" id="CB_IMPO" step="0.01" name="CB_IMPO"  class="form-control" value="{{ old('CB_IMPO') }}">
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">SITUACIÓN COBRO</a></li>
            <li><a href="#tab2" data-toggle="tab">FACTURAS CANCELADAS</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">
                        <!-- Estado Cobro -->
                        <div class="form-group">
                            <label for="CB_EST"><span class="asterisco">(*)</span> Estado Cobro:</label>
                            <select id="CB_EST" name="CB_EST" class="form-control" required="required">
                                <option value="">Seleccione una opción</option>
                                <option value="S" {{ (old("CB_EST") == "S" ? "selected":"") }}>S - En cartera</option>
                                <option value="R" {{ (old("CB_EST") == "R" ? "selected":"") }}>R - Remesado cobrado</option>
                                <option value="D" {{ (old("CB_EST") == "D" ? "selected":"") }}>D - Devuelto</option>
                                <option value="E" {{ (old("CB_EST") == "E" ? "selected":"") }}>E - Efecto</option>
                                <option value="A" {{ (old("CB_EST") == "A" ? "selected":"") }}>A - Enviar acepto</option>
                                <option value="E" {{ (old("CB_EST") == "E" ? "selected":"") }}>E - Enviado acepto</option>
                            </select>
                        </div>

                        <!-- Nº Remesa -->
                        <div class="form-group">
                            <label for="CB_NRM">Nº Remesa:</label>
                            <input type="text" id="CB_NRM" name="CB_NRM"  class="form-control" value="{{ old('CB_NRM') }}" readonly="readonly">
                        </div>

                        <!-- Fecha Remesa -->
                        <div class="form-group">
                            <label for="CB_FREM">Fecha Remesa:</label>
                            <input type="text" id="CB_FREM" name="CB_FREM"  class="form-control" value="{{ old('CB_FREM') }}" readonly="readonly">
                        </div>

                        <!-- Banco Remesa -->
                        <div class="form-group">
                            <label for="BA_DENO">Banco Remesa:</label>
                            <input type="hidden" id="CB_BAN" name="CB_BAN"  class="form-control" value="{{ old('CB_BAN') }}">
                            <input type="text" aria-labelledby="CB_BAN" name="BA_DENO" id="BA_DENO" class="form-control" value="{{ old('BA_DENO') }}" readonly="readonly">
                            <!--
                            <button type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO" data-campos-cabecera="Cd, Denominación" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="bancos" data-formulario="form-cobros" data-clave-ajena="CB_BAN">
                                <i class="glyphicon glyphicon-plus-sign"></i>
                            </button>
                            <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="bancos">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                            -->
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">

                        <!-- Gastos Devolución -->
                        <div class="form-group">
                            <label for="CB_GAS">Gastos Devolución:</label>
                            <input type="number" id="CB_GAS" step="0.01" min="0" max="100" name="CB_GAS"  class="form-control" value="{{ old('CB_GAS') }}">
                        </div>

                        <!-- Fecha Devolución -->
                        <div class="form-group">
                            <label for="CB_FDV">Fecha Devolución:</label>
                            <div class="span5 col-md-5 calendario">
                                <input type="text" id="CB_FDV" name="CB_FDV"  class="form-control" value="{{ old('CB_FDV') }}">
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div class="form-group">
                            <label for="CB_OBS">Observaciones:</label>
                            <textarea id="CB_OBS" name="CB_OBS" class="col-sm-12" rows="2">{{ old('CB_OBS') }}</textarea>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Pestaña 2 ----------------------------------------------------- -->
            <div id="tab2" class="tab-pane fade" style="padding: 25px">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Facturas Canceladas -->
                    <div class="form-group">
                        <!-- <label>Líneas:</label> -->
                        <input type="hidden" id="CB_FRAS_" name="CB_FRAS_"  class="form-control" value="{{ old('CB_FRAS_') }}">
                        <input type="hidden" id="CB_FRAS" name="CB_FRAS"  class="form-control" value="{{ old('CB_FRAS') }}" data-tabla="tabla_cb_fras">
                        <table class="table" id="form_cb_fras">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_cb_fras" id="id_factura" value="" placeholder="NºFactura" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_cb_fras" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="facturas-e" data-campos-mostrar="id, FE_FEC, FE_CCL, FE_NMCL, FE_TTT, FE_PTE" data-campos-cabecera="Nº Factura, Fecha, Cliente, Nombre Cliente, Total, Pendiente Cobro" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="hidden" aria-labelledby="form_cb_fras" id="id_fecha" value="">
                                    <td><input type="number" aria-labelledby="form_cb_fras" id="id_impcobrado" value="" step="0.01" placeholder="Importe Cobrado" data-requerido="required"></td>
                                    <td><button type="button" aria-labelledby="form_cb_fras" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_cb_fras" data-tabla="tabla_cb_fras"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_cb_fras" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_cb_fras" data-tabla="tabla_cb_fras"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_cb_fras" class="datagrid"  data-form="form_cb_fras" data-campo-rel="CB_FRAS" data-cols-nograbables="1" data-cols-novisibles="1">
                            <thead>
                                <tr>
                                    <th>NºFactura</th>
                                    <th>Fecha</th>
                                    <th>Importe Cobrado</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>

                    <!-- IVA DE PARAMETROS -->
                    <div class="form-group">
                        <!--
                        <label>IVA DE PARAMETROS:</label>
                        [0]: IVA {{ Auth::user()->p_iva[0][0] }} - REC {{ Auth::user()->p_iva[0][1] }} <br>
                        [1]: IVA {{ Auth::user()->p_iva[1][0] }} - REC {{ Auth::user()->p_iva[1][1] }} <br>
                        [2]: IVA {{ Auth::user()->p_iva[2][0] }} - REC {{ Auth::user()->p_iva[2][1] }} <br>
                        [3]: IVA {{ Auth::user()->p_iva[3][0] }} - REC {{ Auth::user()->p_iva[3][1] }}
                        -->
                        <input type="hidden" id="P_IVA" name="P_IVA"  class="form-control" value="{{ json_encode(Auth::user()->p_iva) }}">
                    </div>

                </div>

            </div>

        </div>
        <input type="hidden" data-entidad="cobros" data-campos="id,CB_DTO,CB_CCL,CL_DENO,CL_POB,CL_TEL,CL_TPIVA,CB_FEC,CB_VTO,CB_TIPO,CB_BAO,CB_VD,VD_DENO,CB_NRM,CB_FREM,CB_GAS,CB_FDV,CB_IMPO" data-campos-boleanos="" data-campos-select="CB_TIPO,CB_EST" data-campos-grid="CB_FRAS" data-campos-textarea="CB_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CB_CCL,CL_DENO,CL_POB,CL_TEL,CL_VEN|CB_VD,VD_DENO,CL_TPIVA">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CB_VD,VD_DENO">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CB_BAN,BA_DENO">
        <input type="hidden" data-entidad="facturas-e" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_factura,FE_PTE|id_impcobrado">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-cobros btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="cobros" data-campos-mostrar="id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO" data-campos-cabecera="NºCobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="cobros">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="cobros">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Morosidad -->
            <button type="button" id="teclado-morosidad" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="cobros" data-campos-mostrar="id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO" data-campos-cabecera="NºCobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro" data-preguntas="CB_EST|<>|R,CB_VTO|<|FECHA_HOY">
                <i class="glyphicon glyphicon-oil"></i> <u>M</u>orosidad
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de cobros -->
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
        sessionStorage.entidad = 'cobros';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'cobros') {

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
        $('#form-cobros').attr('action', '/' + sessionStorage.accion + '_en_cobros');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
