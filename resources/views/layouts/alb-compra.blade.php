@extends('layouts.marco')

@section('content')

@include('layouts.menu')
@include('layouts.compras_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Compras <span class="glyphicon glyphicon-menu-right"></span> Albaranes</h2>

    <!-- Formulario de alb-compra -->
    <form method="POST" class="form-horizontal" id="form-alb-compra" data-entidad="alb-compra" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-alb-compra btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="alb-compra" data-campos-mostrar="id,AC_FEC,AC_SUA,AC_CPR,AC_NMPR,AC_TTT,AC_FRA,AC_FFR" data-campos-cabecera="Nº Albarán, Fecha, Su Albarán, Proveedor, Nombre Proveedor, Total, Nº Factura, Fecha Factura">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="alb-compra">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- facturar -->
            <button type="button" class="facturar-albcompra-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save-file"></i> <u>F</u>acturar
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="alb-compra">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line3_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_albcompra" class="alert"></div>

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

            <!--Num Pedido -->
            <div class="form-group">
                <label for="AC_NPD">Nº Pedido Prov</label>
                <input type="text" id="AC_NPD" name="AC_NPD"  class="form-control" value="{{ old('AC_NPD') }}" readonly="readonly">
            </div>

            <!-- Proveedor -->
            <div class="form-group">
                <label for="PR_DENO"><span class="asterisco">(*)</span> Proveedor:</label>
                <input type="hidden" id="AC_CPR" name="AC_CPR"  class="form-control" value="{{ old('AC_CPR') }}">
                <input type="text" aria-labelledby="AC_CPR" required="required" name="PR_DENO"  id="PR_DENO"  class="form-control" value="{{ old('PR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="AC_CPR" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="AC_CPR" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-alb-compra" data-clave-ajena="AC_CPR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="AC_CPR" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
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
                <label for="AC_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="AC_FEC" name="AC_FEC"  class="form-control" value="{{ old('AC_FEC') }}" required="required">
                </div>
            </div>

            <!-- Su Albarán -->
            <div class="form-group">
                <label for="AC_SUA">Su Nº Albarán:</label>
                <input type="text" id="AC_SUA" name="AC_SUA"  class="form-control" value="{{ old('AC_SUA') }}">
            </div>

            <!-- Referencia -->
            <div class="form-group">
                <label for="AC_REF">Referencia:</label>
                <input type="text" id="AC_REF" name="AC_REF"  class="form-control" value="{{ old('AC_REF') }}">
            </div>

            <!-- Almacen -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input type="hidden" id="AC_ALM" name="AC_ALM"  class="form-control" value="{{ old('AC_ALM') }}">
                <input type="text" aria-labelledby="AC_ALM" required="required" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="AC_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="AC_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-alb-compra" data-clave-ajena="AC_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="AC_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">DETALLE</a></li>
            <li><a href="#tab2" data-toggle="tab" id="calculaTotalesAC">TOTALES</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Líneas Albarán -->
                    <div class="form-group">
                        <!-- <label for="">Líneas:</label> -->
                        <input type="hidden" id="AC_LNA_" name="AC_LNA_"  class="form-control" value="{{ old('AC_LNA_') }}">
                        <input type="hidden" id="AC_LNA" name="AC_LNA"  class="form-control" value="{{ old('AC_LNA') }}" data-tabla="tabla_ac_lna">
                        <table class="table" id="form_ac_lna">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_ac_lna" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_ac_lna" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_ac_lna" id="id_ardeno" value="" placeholder="Nombre" readonly="readonly">
                                    <td><input type="number" aria-labelledby="form_ac_lna" id="id_uds" value="" step="0.1" placeholder="Unidades" data-requerido="required" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_ac_lna" id="id_pvp" value="" step="0.01" placeholder="PVP" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_ac_lna" id="id_dto" value="" step="0.01" min="0" max="100" placeholder="%Dto" onblur="calculaLinea()"></td>
                                    <td><input type="text" aria-labelledby="form_ac_lna" id="id_npedido" value="" placeholder="NºPedido">
                                    <td><input type="number" aria-labelledby="form_ac_lna" id="id_neto" value="" step="any" placeholder="Neto" readonly="readonly"></td>
                                    <td><input type="number" aria-labelledby="form_ac_lna" id="id_importe" value="" step="any" placeholder="Importe" readonly="readonly"></td>
                                    <td><input type="hidden" aria-labelledby="form_ac_lna" id="id_artiva" value=""></td>
                                    <td><button type="button" aria-labelledby="form_ac_lna" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ac_lna" data-tabla="tabla_ac_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_ac_lna" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ac_lna" data-tabla="tabla_ac_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_ac_lna" class="datagrid"  data-form="form_ac_lna" data-campo-rel="AC_LNA" data-cols-nograbables="1,6,7" data-cols-novisibles="8" data-cols-calculadas="6,7" data-cols-totaliza="2,7">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre Artículo</th>
                                    <th>Unidades</th>
                                    <th><abbr title="Precio Venta al Público">PVP</abbr></th>
                                    <th><abbr title="Descuento">%Dto</abbr></th>
                                    <th>NºPedido</th>
                                    <th data-formula="c[3]-c[3]*c[4]/100">Neto</th>
                                    <th data-formula="c[2]*c[6]">Importe</th>
                                    <th>Tipo IVA</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                           <!--
                            <tfoot>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            </tfoot>
                            -->
                        </table>
                    </div>

                </div>

            </div>

            <!-- Pestaña 2 ----------------------------------------------------- -->
            <div id="tab2" class="tab-pane fade" style="padding: 25px">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Observaciones -->
                    <div class="form-group">
                        <label for="AC_OBS">Observaciones:</label>
                        <textarea id="AC_OBS" name="AC_OBS" class="col-sm-12" rows="2">{{ old('AC_OBS') }}</textarea>
                    </div>

                    <!-- Forma Pago -->
                    <div class="form-group">
                        <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Pago:</label>
                        <input type="hidden" id="AC_FP" name="AC_FP"  class="form-control" value="{{ old('AC_FP') }}">
                        <input type="text" aria-labelledby="AC_FP" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly" >
                        <button type="button" aria-labelledby="AC_FP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="AC_FP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-alb-compra" data-clave-ajena="AC_FP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="AC_FP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Transportista -->
                    <div class="form-group">
                        <label for="AC_TRS">Transportista:</label>
                        <input type="text" id="AC_TRS" name="AC_TRS"  class="form-control" value="{{ old('AC_TRS') }}">
                    </div>

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">

                        <!-- Peso -->
                        <div class="form-group">
                            <label for="AC_PES">Peso:</label>
                            <input type="number" id="AC_PES" step="0.1" min="0" name="AC_PES"  class="form-control" value="{{ old('AC_PES') }}">
                        </div>

                        <!-- %Dto General -->
                        <div class="form-group">
                            <label for="AC_DTG"><abbr title="Descuento">%Dto</abbr> General:</label>
                            <input type="number" id="AC_DTG" step="0.01" min="0" max="100" name="AC_DTG"  class="form-control" value="{{ old('AC_DTG') }}">
                        </div>

                        <!-- %Dto P.Pago -->
                        <div class="form-group">
                            <label for="AC_DTP"><abbr title="Descuento">%Dto</abbr> P.Pago:</label>
                            <input type="number" id="AC_DTP" step="0.01" min="0" max="100" name="AC_DTP"  class="form-control" value="{{ old('AC_DTP') }}">
                        </div>

                        <!-- %Gastos Financieros -->
                        <input type="hidden" id="AC_PGF" name="AC_PGF"  class="form-control" value="{{ old('AC_PGF') }}">
                        <!--
                        <div class="form-group">
                            <label for="">%Gastos Financieros:</label>
                            <input type="number" id="AC_PGF" step="0.01" min="0" max="100" name="AC_PGF"  class="form-control" value="{{ old('AC_PGF') }}">
                        </div>
                        -->

                        <!-- Gastos Financieros -->
                        <div class="form-group">
                            <label for="AC_GFIN">Gastos Financieros:</label>
                            <input type="number" id="AC_GFIN" step="0.01" name="AC_GFIN"  class="form-control" value="{{ old('AC_GFIN') }}">
                        </div>

                        <!-- Coste Transporte -->
                        <div class="form-group">
                            <label for="AC_CTR">Coste Transporte:</label>
                            <input type="number" id="AC_CTR" step="0.01" name="AC_CTR"  class="form-control" value="{{ old('AC_CTR') }}">
                        </div>

                        <!-- Factura -->
                        <div class="form-group">
                            <label for="AC_FRA">Factura:</label>
                            <input type="text" id="AC_FRA" name="AC_FRA"  class="form-control" value="{{ old('AC_FRA') }}" readonly="readonly">
                        </div>

                        <!-- Fecha Factura -->
                        <div class="form-group">
                            <label for="AC_FFR">Fecha Factura:</label>
                            <input type="text" id="AC_FFR" name="AC_FFR"  class="form-control" value="{{ old('AC_FFR') }}" readonly="readonly">
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">

                        <!-- Bruto -->
                        <div class="form-group">
                            <label for="AC_BRU">Bruto:</label>
                            <input type="number" id="AC_BRU" name="AC_BRU"  class="form-control" value="{{ old('AC_BRU') }}" readonly="readonly">
                        </div>

                        <!-- Descuento -->
                        <div class="form-group">
                            <label for="DX_TDT">Descuento:</label>
                            <input type="number" id="DX_TDT" name="DX_TDT"  class="form-control" value="{{ old('DX_TDT') }}" readonly="readonly">
                        </div>

                        <!-- Neto -->
                        <div class="form-group">
                            <label for="AC_NETO">Neto:</label>
                            <input type="number" id="AC_NETO" name="AC_NETO"  class="form-control" value="{{ old('AC_NETO') }}" readonly="readonly">
                        </div>

                        <!-- Impuestos -->
                        <div class="form-group">
                            <label for="AC_IMPU">Impuestos:</label>
                            <input type="number" id="AC_IMPU" name="AC_IMPU"  class="form-control" value="{{ old('AC_IMPU') }}" readonly="readonly">
                        </div>

                        <!-- Total Venta -->
                        <div class="form-group">
                            <label for="AC_TTT">Total Venta:</label>
                            <input type="number" id="AC_TTT" name="AC_TTT"  class="form-control" value="{{ old('AC_TTT') }}" readonly="readonly">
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
        <input type="hidden" data-entidad="alb-compra" data-campos="id,AC_NPD,AC_CPR,PR_DENO,PR_POB,PR_TEL,PR_TIV,AC_FEC,AC_SUA,AC_REF,AC_ALM,AM_DENO,AC_FP,FP_DENO,AC_TRS,AC_PES,AC_DTG,AC_DTP,AC_PGF,AC_GFIN,AC_CTR,AC_FRA,AC_FFR,AC_BRU,AC_NETO,AC_IMPU,AC_TTT" data-campos-boleanos="" data-campos-select="" data-campos-grid="AC_LNA" data-campos-textarea="AC_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AC_CPR,PR_DENO,PR_POB,PR_TEL,PR_FPG|AC_FP,FP_DENO,PR_DTG|AC_DTG,PR_DPP|AC_DTP,PR_TIV">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AC_ALM,AM_DENO">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AC_FP,FP_DENO">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_PTA|id_pvp,AR_DTO|id_dto,AR_TIVA|id_artiva">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-alb-compra btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="alb-compra" data-campos-mostrar="id,AC_FEC,AC_SUA,AC_CPR,AC_NMPR,AC_TTT,AC_FRA,AC_FFR" data-campos-cabecera="Nº Albarán, Fecha, Su Albarán, Proveedor, Nombre Proveedor, Total, Nº Factura, Fecha Factura">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="alb-compra">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- facturar -->
            <button id="teclado-facturar" type="button" class="facturar-albcompra-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save-file"></i> <u>F</u>acturar
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="alb-compra">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>
        </div>

    </form>
    <!-- Fin del formulario de alb-compra -->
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
        sessionStorage.entidad = 'alb-compra';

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
        if (sessionStorage.registro_activo && sessionStorage.origen === 'alb-compra') {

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
        $('#form-alb-compra').attr('action', '/' + sessionStorage.accion + '_en_alb-compra');

        if (sessionStorage.accion === 'actualizar'){
             // asignamos la ruta y la id del registro al botón de borrar
             id="{{ old('id') }}";
             $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')
@include('layouts.facturasr-albcompra')
@endsection
