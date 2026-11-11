@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.compras_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Compras <span class="glyphicon glyphicon-menu-right"></span> Pedidos</h2>

    <!-- Formulario de pedidos_pr -->
    <form method="POST" class="form-horizontal" id="form-pedidos_pr" data-entidad="pedidos_pr" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-pedidos_pr btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pedidos_pr" data-campos-mostrar="id,PP_FEC,PP_EST,PP_CPR,PP_CPR_DENO,PP_NETO,PP_IMPU,PP_TTT" data-campos-cabecera="Nº Pedido, Fecha, Estado, Proveedor, Nombre Proveedor, Neto, Impuestos, Total">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="pedidos_pr">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- facturar -->
            <button type="button" class="recepcionar-pedido-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save-file"></i> <u>R</u>ecepcionar Pedido
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="pedidos_pr">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line3_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_pedidospr" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="id">Código:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Proveedor -->
            <div class="form-group">
                <label for="PR_DENO"><span class="asterisco">(*)</span> Proveedor:</label>
                <input type="hidden" id="PP_CPR" name="PP_CPR"  class="form-control" value="{{ old('PP_CPR') }}">
                <input type="text" aria-labelledby="PP_CPR" required="required" name="PR_DENO"  id="PR_DENO"  class="form-control" value="{{ old('PR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PP_CPR" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PP_CPR" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-pedidos_pr" data-clave-ajena="PP_CPR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PP_CPR" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- IVA Proveedor -->
            <input type="hidden" id="PR_TIV" name="PR_TIV"  class="form-control" value="{{ old('PR_TIV') }}">
            <!-- IVA Proveedor -->

            <!-- Población -->
            <div class="form-group">
                <label for="PR_POB">Población:</label>
                <input type="text" id="PR_POB" name="PR_POB"  class="form-control" value="{{ old('PR_POB') }}" readonly="readonly">
            </div>

            <!-- Teléfono -->
            <div class="form-group">
                <label for="PR_TEL">Teléfono:</label>
                <input type="text" id="PR_TEL" name="PR_TEL"  class="form-control" value="{{ old('PR_TEL') }}" readonly="readonly">
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Fecha -->
            <div class="form-group">
                <label for="PP_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PP_FEC" name="PP_FEC"  class="form-control" value="{{ old('PP_FEC') }}" required="required">
                </div>
            </div>

            <!-- Fecha Servir -->
            <div class="form-group">
                <label for="PP_FSV">Fecha Servir:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PP_FSV" name="PP_FSV"  class="form-control" value="{{ old('PP_FSV') }}">
                </div>
            </div>

            <!-- Pedido Por -->
            <div class="form-group">
                <label for="PP_PDP">Pedido Por:</label>
                <input type="text" id="PP_PDP" name="PP_PDP"  class="form-control" value="{{ old('PP_PDP') }}">
            </div>

            <!-- Referencia -->
            <div class="form-group">
                <label for="PP_NRF">Referencia:</label>
                <input type="text" id="PP_NRF" name="PP_NRF"  class="form-control" value="{{ old('PP_NRF') }}">
            </div>

            <!-- Almacen -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input type="hidden" id="PP_ALM" name="PP_ALM"  class="form-control" value="{{ old('PP_ALM') }}">
                <input type="text" aria-labelledby="PP_ALM" required="required" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PP_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PP_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-pedidos_pr" data-clave-ajena="PP_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PP_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">DETALLE</a></li>
            <li><a href="#tab2" data-toggle="tab" id="calculaTotalesPP">TOTALES</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Líneas Albarán -->
                    <div class="form-group">
                        <!-- <label for="">Líneas:</label> -->
                        <input type="hidden" id="PP_LNA_" name="PP_LNA_"  class="form-control" value="{{ old('PP_LNA_') }}">
                        <input type="hidden" id="PP_LNA" name="PP_LNA"  class="form-control" value="{{ old('PP_LNA') }}" data-tabla="tabla_pp_lna">
                        <table class="table" id="form_pp_lna">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_pp_lna" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_pp_lna" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_pp_lna" id="id_ardeno" value="" placeholder="Nombre" readonly="readonly">
                                    <td><input type="number" aria-labelledby="form_pp_lna" id="id_uds" value="" step="0.1" placeholder="Unidades" data-requerido="required" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_pp_lna" id="id_pvp" value="" step="0.01" placeholder="PVP Compra" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_pp_lna" id="id_dto" value="" step="0.01" min="0" max="100" placeholder="%Dto" onblur="calculaLinea()"></td>
                                    <td><input type="text" aria-labelledby="form_pp_lna" id="id_recibido" value="" placeholder="Recibido" readonly="readonly">
                                    <td><input type="number" aria-labelledby="form_pp_lna" id="id_neto" value="" step="any" placeholder="Neto" readonly="readonly"></td>
                                    <td><input type="number" aria-labelledby="form_pp_lna" id="id_importe" value="" step="any" placeholder="Importe" readonly="readonly"></td>
                                    <td><input type="hidden" aria-labelledby="form_pp_lna" id="id_artiva" value=""></td>
                                    <td><button type="button" aria-labelledby="form_pp_lna" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_pp_lna" data-tabla="tabla_pp_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_pp_lna" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pp_lna" data-tabla="tabla_pp_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_pp_lna" class="datagrid"  data-form="form_pp_lna" data-campo-rel="PP_LNA" data-cols-nograbables="1,6,7" data-cols-novisibles="8" data-cols-calculadas="6,7">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre Artículo</th>
                                    <th>Unidades</th>
                                    <th><abbr title="Precio Venta al Público">PVP</abbr> Compra</th>
                                    <th><abbr title="Descuento">%Dto</abbr></th>
                                    <th>Recibido</th>
                                    <th data-formula="c[3]-c[3]*c[4]/100">Neto</th>
                                    <th data-formula="c[2]*c[6]">Importe</th>
                                    <th>Tipo IVA</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

            <!-- Pestaña 2 ----------------------------------------------------- -->
            <div id="tab2" class="tab-pane fade" style="padding: 25px">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Observaciones -->
                    <div class="form-group">
                        <label for="PP_OBS">Observaciones:</label>
                        <textarea id="PP_OBS" name="PP_OBS" class="col-sm-12" rows="2">{{ old('PP_OBS') }}</textarea>
                    </div>

                    <!-- Forma Pago -->
                    <div class="form-group">
                        <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Pago:</label>
                        <input type="hidden" id="PP_FP" name="PP_FP"  class="form-control" value="{{ old('PP_FP') }}">
                        <input type="text" aria-labelledby="PP_FP" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly" >
                        <button type="button" aria-labelledby="PP_FP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="PP_FP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-pedidos_pr" data-clave-ajena="PP_FP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="PP_FP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Transportista -->
                    <div class="form-group">
                        <label for="PP_TRS">Transportista:</label>
                        <input type="text" id="PP_TRS" name="PP_TRS"  class="form-control" value="{{ old('PP_TRS') }}">
                    </div>

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">

                        <!-- %Dto General -->
                        <div class="form-group">
                            <label for="PP_DTG"><abbr title="Descuento">%Dto</abbr> General:</label>
                            <input type="number" id="PP_DTG" step="0.01" min="0" max="100" name="PP_DTG"  class="form-control" value="{{ old('PP_DTG') }}">
                        </div>

                        <!-- %Dto P.Pago -->
                        <div class="form-group">
                            <label for="PP_DTP"><abbr title="Descuento">%Dto</abbr> P.Pago:</label>
                            <input type="number" id="PP_DTP" step="0.01" min="0" max="100" name="PP_DTP"  class="form-control" value="{{ old('PP_DTP') }}">
                        </div>

                        <!-- %Gastos Financieros -->
                        <input type="hidden" id="PP_PGF" name="PP_PGF"  class="form-control" value="{{ old('PP_PGF') }}">
                        <!--
                        <div class="form-group">
                            <label for="">%Gastos Financieros:</label>
                            <input type="number" id="PP_PGF" step="0.01" min="0" max="100" name="PP_PGF"  class="form-control" value="{{ old('PP_PGF') }}">
                        </div>
                        -->

                        <!-- Gastos Financieros -->
                        <div class="form-group">
                            <label for="PP_GFIN">Gastos Financieros:</label>
                            <input type="number" id="PP_GFIN" step="0.01" name="PP_GFIN"  class="form-control" value="{{ old('PP_GFIN') }}">
                        </div>

                        <!-- Coste Transporte -->
                        <div class="form-group">
                            <label for="PP_CTR">Coste Transporte:</label>
                            <input type="number" id="PP_CTR" step="0.01" name="PP_CTR"  class="form-control" value="{{ old('PP_CTR') }}">
                        </div>

                        <!-- Estado -->
                        <div class="form-group">
                            <label for="PP_EST"><span class="asterisco">(*)</span> Estado:</label>
                            <select id="PP_EST" name="PP_EST" class="form-control">
                                <option value="">Seleccione una opción</option>
                                <option value="S" {{ (old("PP_EST") == "S" ? "selected":"") }}>S - Recibido</option>
                                <option value="N" {{ (old("PP_EST") == "N" ? "selected":"") }}>N - No Recibido</option>
                            </select>
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">

                        <!-- Bruto -->
                        <div class="form-group">
                            <label for="PP_BRU">Bruto:</label>
                            <input type="number" id="PP_BRU" name="PP_BRU"  class="form-control" value="{{ old('PP_BRU') }}" readonly="readonly">
                        </div>

                        <!-- Descuento -->
                        <div class="form-group">
                            <label for="DX_TDT">Descuento:</label>
                            <input type="number" id="DX_TDT" name="DX_TDT"  class="form-control" value="{{ old('DX_TDT') }}" readonly="readonly">
                        </div>

                        <!-- Neto -->
                        <div class="form-group">
                            <label for="PP_NETO">Neto:</label>
                            <input type="number" id="PP_NETO" name="PP_NETO"  class="form-control" value="{{ old('PP_NETO') }}" readonly="readonly">
                        </div>

                        <!-- Impuestos -->
                        <div class="form-group">
                            <label for="PP_IMPU">Impuestos:</label>
                            <input type="number" id="PP_IMPU" name="PP_IMPU"  class="form-control" value="{{ old('PP_IMPU') }}" readonly="readonly">
                        </div>

                        <!-- Total Venta -->
                        <div class="form-group">
                            <label for="PP_TTT">Total Venta:</label>
                            <input type="number" id="PP_TTT" name="PP_TTT"  class="form-control" value="{{ old('PP_TTT') }}" readonly="readonly">
                        </div>

                        <!-- IVA DE PARAMETROS -->
                        <div class="form-group">
                            <!--
                            <label for="">IVA DE PARAMETROS:</label>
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

        </div>
        <input type="hidden" data-entidad="pedidos_pr" data-campos="id,PP_CPR,PR_DENO,PR_POB,PR_TEL,PR_TIV,PP_FEC,PP_FSV,PP_PDP,PP_NRF,PP_ALM,AM_DENO,PP_FP,FP_DENO,PP_TRS,PP_TRS,PP_DTG,PP_DTP,PP_PGF,PP_GFIN,PP_CTR,PP_BRU,PP_NETO,PP_IMPU,PP_TTT" data-campos-boleanos="" data-campos-select="PP_EST" data-campos-grid="PP_LNA" data-campos-textarea="PP_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PP_CPR,PR_DENO,PR_POB,PR_TEL,PR_FPG|PP_FP,FP_DENO,PR_DTG|PP_DTG,PR_DPP|PP_DTP,PR_TIV">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PP_ALM,AM_DENO">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PP_FP,FP_DENO">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_PTA|id_pvp,AR_DTO|id_dto,AR_TIVA|id_artiva">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-pedidos_pr btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pedidos_pr" data-campos-mostrar="id,PP_FEC,PP_EST,PP_CPR,PP_CPR_DENO,PP_NETO,PP_IMPU,PP_TTT" data-campos-cabecera="Nº Pedido, Fecha, Estado, Proveedor, Nombre Proveedor, Neto, Impuestos, Total">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="pedidos_pr">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- facturar -->
            <button type="button" id="teclado-recepcionar-pedido" class="recepcionar-pedido-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save-file"></i> <u>R</u>ecepcionar Pedido
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="pedidos_pr">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line3_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

    </form>
    <!-- Fin del formulario de pedidos_pr -->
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
        sessionStorage.entidad = 'pedidos_pr';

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
        if (sessionStorage.registro_activo && sessionStorage.origen === 'pedidos_pr') {

            datos = JSON.parse(sessionStorage.registro_activo);
            //console.log((datos);
            entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, entidad);
        }

        ////////////////////////////////////////////////////////////////////////
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-pedidos_pr').attr('action', '/' + sessionStorage.accion + '_en_pedidos_pr');

        if (sessionStorage.accion === 'actualizar'){
             // asignamos la ruta y la id del registro al botón de borrar
             id="{{ old('id') }}";
             $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')
@include('layouts.albcompra-pedidospr')
@endsection
