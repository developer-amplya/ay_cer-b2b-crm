@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.ventas_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Ventas <span class="glyphicon glyphicon-menu-right"></span> Pedidos</h2>

    <!-- Encabezado de página -->
    <!--h2 class="page-title">Compras <span class="glyphicon glyphicon-menu-right"></span> Pedidos</h2-->

    <!-- Formulario de pedidos_cl -->
    <form method="POST" class="form-horizontal" id="form-pedidos_cl" data-entidad="pedidos_cl" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-pedidos_cl btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pedidos_cl" data-campos-mostrar="id,PD_FEC,PD_CCL,CL_DENO,PD_NETO,PD_IMPU,PD_TTT,PD_EST" data-campos-cabecera="Nº Pedido, Fecha, Cliente, Nombre Cliente, Neto, Impuestos, Total, Estado">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="pedidos_cl">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- email -->
            <button type="button" class="email-docventas-btn btn btn-custom btn-custom-blue" data-entidad="pedidos_cl" data-ccl="PD_CCL">
                <i class="glyphicon glyphicon-envelope"></i> Enviar por E-<u>m</u>ail
            </button>

            <!-- imprimir -->
            <button type="button" id="teclado-imprimir" class="imprimir-albventa-btn btn btn-custom btn-custom-blue" data-entidad="pedidos_cl" data-ccl="PD_CCL">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>


            <!-- albaranar -->
            <button type="button" class="servir-pedidocl-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save-file"></i> <u>S</u>ervir Pedido
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="pedidos_cl">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_pedidoscl" class="alert"></div>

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
                <label for="PD_PRE">Nº Presupuesto:</label>
                <input type="text" id="PD_PRE" name="PD_PRE"  class="form-control" value="{{ old('PD_PRE') }}" readonly="readonly">
            </div>

            <!-- Cliente -->
            <div class="form-group">
                <label for="CL_DENO"><span class="asterisco">(*)</span> Cliente:</label>
                <input type="hidden" id="PD_CCL" name="PD_CCL"  class="form-control" value="{{ old('PD_CCL') }}">
                <input type="text" aria-labelledby="PD_CCL" required="required" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PD_CCL" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PD_CCL" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-pedidos_cl" data-clave-ajena="PD_CCL">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PD_CCL" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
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

            <!-- Email -->
            <input type="hidden" id="CL_EMA" name="CL_EMA"  class="form-control" value="{{ old('CL_EMA') }}">

            <!-- Fecha -->
            <div class="form-group">
                <label for="PD_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PD_FEC" name="PD_FEC"  class="form-control" value="{{ old('PD_FEC') }}" required="required">
                </div>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Fecha Servir -->
            <div class="form-group">
                <label for="PD_FSV">Fecha Servir:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PD_FSV" name="PD_FSV"  class="form-control" value="{{ old('PD_FSV') }}">
                </div>
            </div>

            <!-- Referencia -->
            <div class="form-group">
                <label for="PD_NRF">Referencia:</label>
                <input type="text" id="PD_NRF" name="PD_NRF"  class="form-control" value="{{ old('PD_NRF') }}">
            </div>

            <!-- Vendedor -->
            <div class="form-group">
                <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                <input type="hidden" id="PD_VD" name="PD_VD"  class="form-control" value="{{ old('PD_VD') }}">
                <input type="text" aria-labelledby="PD_VD" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PD_VD" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PD_VD" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-pedidos_cl" data-clave-ajena="PD_VD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PD_VD" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Almacen -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input type="hidden" id="PD_ALM" name="PD_ALM"  class="form-control" value="{{ old('PD_ALM') }}">
                <input type="text" aria-labelledby="PD_ALM" required="required" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PD_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PD_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-pedidos_cl" data-clave-ajena="PD_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PD_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Delegación -->
            <div class="form-group">
                <label for="PD_DEL">Delegación:</label>
                <input type="text" id="PD_DEL" name="PD_DEL"  class="form-control" value="{{ old('PD_DEL') }}">
            </div>

            <!-- Población -->
            <div class="form-group">
                <label for="DL_DENO">Denominación Delegación:</label>
                <input type="text" id="DL_DENO" name="DL_DENO"  class="form-control" value="{{ old('DL_DENO') }}" readonly="readonly">
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">DETALLE</a></li>
            <li><a href="#tab2" data-toggle="tab" id="calculaTotalesPD">TOTALES</a></li>
            <li><a href="#tab3" data-toggle="tab">OBSERVACIONES</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Líneas Albarán -->
                    <div class="form-group">
                        <!-- <label for="">Líneas:</label> -->
                        <input type="hidden" id="PD_LNA_" name="PD_LNA_"  class="form-control" value="{{ old('PD_LNA_') }}">
                        <input type="hidden" id="PD_LNA" name="PD_LNA"  class="form-control" value="{{ old('PD_LNA') }}" data-tabla="tabla_pd_lna">
                        <table class="table" id="form_pd_lna">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_pd_lna" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_pd_lna" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_pd_lna" id="id_ardeno" value="" placeholder="Nombre" readonly="readonly">
                                    <td><input type="number" aria-labelledby="form_pd_lna" id="id_uds" value="" step="0.1" placeholder="Unidades" data-requerido="required" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_pd_lna" id="id_pvp" value="" step="0.01" placeholder="PVP" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_pd_lna" id="id_dto" value="" step="0.01" min="0" max="100" placeholder="%Dto" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_pd_lna" id="id_servido" value="" step="0.1" placeholder="Servido" readonly="readonly"></td>
                                    <td><input type="number" aria-labelledby="form_pd_lna" id="id_neto" value="" step="any" placeholder="Neto" readonly="readonly"></td>
                                    <td><input type="number" aria-labelledby="form_pd_lna" id="id_importe" value="" step="any" placeholder="Importe" readonly="readonly"></td>
                                    <td><input type="hidden" aria-labelledby="form_pd_lna" id="id_pcoste" value=""></td>
                                    <td><input type="hidden" aria-labelledby="form_pd_lna" id="id_compkit" value=""></td>
                                    <td><input type="hidden" aria-labelledby="form_pd_lna" id="id_artiva" value=""></td>
                                    <td><button type="button" aria-labelledby="form_pd_lna" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_pd_lna" data-tabla="tabla_pd_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_pd_lna" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pd_lna" data-tabla="tabla_pd_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_pd_lna" class="datagrid"  data-form="form_pd_lna" data-campo-rel="PD_LNA" data-cols-nograbables="1,6,7" data-cols-novisibles="8,9,10" data-cols-calculadas="6,7">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre Artículo</th>
                                    <th>Unidades</th>
                                    <th><abbr title="Precio de Venta al Público">PVP</abbr></th>
                                    <th><abbr title="Descuento">%Dto</abbr></th>
                                    <th>Servido</th>
                                    <th data-formula="c[3]-c[3]*c[4]/100">Neto</th>
                                    <th data-formula="c[2]*c[6]">Importe</th>
                                    <th>P.Coste</th>
                                    <th>Comp. Kit</th>
                                    <th>ART IVA</th>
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

                    <!-- Forma Pago -->
                    <div class="form-group">
                        <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Pago:</label>
                        <input type="hidden" id="PD_FP" name="PD_FP"  class="form-control" value="{{ old('PD_FP') }}">
                        <input type="text" aria-labelledby="PD_FP" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly" >
                        <button type="button" aria-labelledby="PD_FP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="PD_FP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-pedidos_cl" data-clave-ajena="PD_FP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="PD_FP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Transportista -->
                    <div class="form-group">
                        <label for="PR_DENO">Transportista:</label>
                        <input type="hidden" id="PD_TRS" name="PD_TRS"  class="form-control" value="{{ old('PD_TRS') }}">
                        <input type="text" aria-labelledby="PD_TRS" name="PR_DENO" id="PR_DENO" class="form-control" value="{{ old('PR_DENO') }}" readonly="readonly">
                        <button type="button" aria-labelledby="PD_TRS" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="PD_TRS" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-pedidos_cl" data-clave-ajena="PD_TRS">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="PD_TRS" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">

                        <!-- %Dto General -->
                        <div class="form-group">
                            <label for="PD_DTG"><abbr title="Descuento">%Dto</abbr> General:</label>
                            <input type="number" id="PD_DTG" step="0.01" min="0" max="100" name="PD_DTG"  class="form-control" value="{{ old('PD_DTG') }}">
                        </div>

                        <!-- %Dto P.Pago -->
                        <div class="form-group">
                            <label for="PD_DTP"><abbr title="Descuento">%Dto</abbr> P.Pago:</label>
                            <input type="number" id="PD_DTP" step="0.01" min="0" max="100" name="PD_DTP"  class="form-control" value="{{ old('PD_DTP') }}">
                        </div>

                        <!-- %Gastos Financieros -->
                        <input type="hidden" id="PD_PGF" name="PD_PGF"  class="form-control" value="{{ old('PD_PGF') }}">
                        <!--
                        <div class="form-group">
                            <label for="">%Gastos Financieros:</label>
                            <input type="number" id="PD_PGF" step="0.01" min="0" max="100" name="PD_PGF"  class="form-control" value="{{ old('PD_PGF') }}">
                        </div>
                        -->

                        <!-- Gastos Financieros -->
                        <div class="form-group">
                            <label for="PD_GFIN">Gastos Financieros:</label>
                            <input type="number" id="PD_GFIN" step="0.01" name="PD_GFIN"  class="form-control" value="{{ old('PD_GFIN') }}">
                        </div>

                        <!-- Estado -->
                        <div class="form-group">
                            <label for="PD_EST"><span class="asterisco">(*)</span> Estado:</label>
                            <select id="PD_EST" name="PD_EST" class="form-control" required="required">
                                <option value="">Seleccione una opción</option>
                                <option value="S" {{ (old("PD_EST") == "S" ? "selected":"") }}>S - Servido</option>
                                <option value="N" {{ (old("PD_EST") == "N" ? "selected":"") }}>N - No Servido</option>
                            </select>
                        </div>


                        <!-- Coste Transporte -->
                        <div class="form-group">
                            <label for="PD_CTR">Coste Transporte:</label>
                            <input type="number" id="PD_CTR" step="0.01" name="PD_CTR"  class="form-control" value="{{ old('PD_CTR') }}">
                        </div>

                        <!-- Aceptado -->
                        <div class="form-group">
                            <label for="PD_ACEP">Aceptado:</label>
                            <input type="text" id="PD_ACEP" name="PD_ACEP"  class="form-control" value="{{ old('PD_ACEP') }}" readonly="readonly">
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">

                        <!-- Bruto -->
                        <div class="form-group">
                            <label for="PD_BRU">Bruto:</label>
                            <input type="number" id="PD_BRU" name="PD_BRU"  class="form-control" value="{{ old('PD_BRU') }}" readonly="readonly">
                        </div>

                        <!-- Descuento -->
                        <div class="form-group">
                            <label for="DX_TDT">Descuento:</label>
                            <input type="number" id="DX_TDT" name="DX_TDT"  class="form-control" value="{{ old('DX_TDT') }}" readonly="readonly">
                        </div>

                        <!-- Neto -->
                        <div class="form-group">
                            <label for="PD_NETO">Neto:</label>
                            <input type="number" id="PD_NETO" name="PD_NETO"  class="form-control" value="{{ old('PD_NETO') }}" readonly="readonly">
                        </div>

                        <!-- Impuestos -->
                        <div class="form-group">
                            <label for="PD_IMPU">Impuestos:</label>
                            <input type="number" id="PD_IMPU" name="PD_IMPU"  class="form-control" value="{{ old('PD_IMPU') }}" readonly="readonly">
                        </div>

                        <!-- Total Venta -->
                        <div class="form-group">
                            <label for="PD_TTT">Total Venta:</label>
                            <input type="number" id="PD_TTT" name="PD_TTT"  class="form-control" value="{{ old('PD_TTT') }}" readonly="readonly">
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

            <!-- Pestaña 3 ----------------------------------------------------- -->
            <div id="tab3" class="tab-pane fade" style="padding: 25px">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Descripción Pedido -->
                    <div class="form-group">
                        <label for="PD_DSC">Descripción:</label>
                        <textarea id="PD_DSC" name="PD_DSC" class="col-sm-12" rows="2">{{ old('PD_DSC') }}</textarea>
                    </div>

                    <!-- Observaciones -->
                    <div class="form-group">
                        <label for="PD_OBS">Observaciones:</label>
                        <textarea id="PD_OBS" name="PD_OBS" class="col-sm-12" rows="2">{{ old('PD_OBS') }}</textarea>
                    </div>

                </div>
            </div>
        </div>
        <input type="hidden" data-entidad="pedidos_cl" data-campos="id,PD_PRE,PD_CCL,CL_DENO,CL_POB,CL_TEL,CL_TPIVA,CL_EMA,PD_FEC,PD_FSV,PD_VD,VD_DENO,PD_ALM,AM_DENO,PD_DEL,PD_NRF,PD_FP,FP_DENO,PD_TRS,PR_DENO,PD_DTG,PD_DTP,PD_PGF,PD_GFIN,PD_EST,PD_CTR,PD_ACEP,PD_BRU,PD_NETO,PD_IMPU,PD_TTT" data-campos-boleanos="" data-campos-select="" data-campos-grid="PD_LNA" data-campos-textarea="PD_DSC,PD_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PD_CCL,CL_DENO,CL_POB,CL_TEL,CL_EMA,CL_FPAG|PD_FP,FP_DENO,CL_DTO|PD_DTG,CL_DTPP|PD_DTP,CL_VEN|PD_VD,VD_DENO,CL_TRS|PD_TRS,PR_DENO,CL_TPIVA">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PD_ALM,AM_DENO">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PD_VD,VD_DENO">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PD_FP,FP_DENO">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PD_TRS,PR_DENO">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_PVP|id_pvp,AR_PCO|id_pcoste,AR_TIVA|id_artiva">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-pedidos_cl btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pedidos_cl" data-campos-mostrar="id,PD_FEC,PD_CCL,CL_DENO,PD_NETO,PD_IMPU,PD_TTT,PD_EST" data-campos-cabecera="Nº Pedido, Fecha, Cliente, Nombre Cliente, Neto, Impuestos, Total, Estado">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="pedidos_cl">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- email -->
            <button type="button" id="teclado-email" class="email-docventas-btn btn btn-custom btn-custom-blue" data-entidad="pedidos_cl" data-ccl="PD_CCL">
                <i class="glyphicon glyphicon-envelope"></i> Enviar por E-<u>m</u>ail
            </button>

            <!-- imprimir -->
            <button type="button" class="imprimir-albventa-btn btn btn-custom btn-custom-blue" data-entidad="pedidos_cl" data-ccl="PD_CCL">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>

            <!-- albaranar -->
            <button type="button" id="teclado-servir-pedidocl" class="servir-pedidocl-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save-file"></i> <u>S</u>ervir Pedido
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="pedidos_cl">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de pedidos_cl -->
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
        sessionStorage.entidad = 'pedidos_cl';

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
        if (sessionStorage.registro_activo && sessionStorage.origen === 'pedidos_cl') {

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
        $('#form-pedidos_cl').attr('action', '/' + sessionStorage.accion + '_en_pedidos_cl');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')
@include('layouts.facturase-albventa')

@endsection
