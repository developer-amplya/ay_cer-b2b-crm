@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.ventas_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Ventas <span class="glyphicon glyphicon-menu-right"></span> Albaranes</h2>

    <!-- Formulario de alb-venta -->
    <form method="POST" class="form-horizontal" id="form-alb-venta" data-entidad="alb-venta" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-alb-venta btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="alb-venta" data-campos-mostrar="id,AV_FEC,AV_CCL,AV_CCL_DENO,AV_VD,AV_DEL,AV_TTT,AV_FRA,AV_FFR" data-campos-cabecera="Nº Albarán, Fecha, Cliente, Nombre Cliente, Vend, Deleg, Total Albarán, Nº Factura, Fecha Fra">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="alb-venta">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- email -->
            <button type="button" class="email-docventas-btn btn btn-custom btn-custom-blue" data-entidad="alb-venta" data-ccl="AV_CCL">
                <i class="glyphicon glyphicon-envelope"></i> Enviar por E-<u>m</u>ail
            </button>

            <!-- imprimir -->
            <button type="button" class="imprimir-albventa-btn btn btn-custom btn-custom-blue" data-entidad="alb-venta" data-ccl="AV_CCL">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>

            <!-- facturar -->
            <button type="button" class="facturar-albventa-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save-file"></i> <u>F</u>acturar
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="alb-venta">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_albventa" class="alert"></div>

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
                <label for="AV_NPD">Nº Pedido:</label>
                <input type="text" id="AV_NPD" name="AV_NPD"  class="form-control" value="{{ old('AV_NPD') }}" readonly="readonly">
            </div>

            <!-- Cliente -->
            <div class="form-group">
                <label for="CL_DENO"><span class="asterisco">(*)</span> Cliente:</label>
                <input type="hidden" id="AV_CCL" name="AV_CCL"  class="form-control" value="{{ old('AV_CCL') }}">
                <input type="text" aria-labelledby="AV_CCL" required="required" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="AV_CCL" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="AV_CCL" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-alb-venta" data-clave-ajena="AV_CCL">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="AV_CCL" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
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
                <label for="AV_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="AV_FEC" name="AV_FEC"  class="form-control" value="{{ old('AV_FEC') }}" required="required">
                </div>
            </div>

            <!-- Tipo -->
            <div class="form-group">
                <label for="AV_TIP"><span class="asterisco">(*)</span> Tipo:</label>
                <select id="AV_TIP" name="AV_TIP" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="X" {{ (old("AV_TIP") == "X" ? "selected":"") }}>X - Venta Normal</option>
                    <option value="R" {{ (old("AV_TIP") == "R" ? "selected":"") }}>R - Reserva Mercancía</option>
                </select>
            </div>


        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Referencia -->
            <div class="form-group">
                <label for="AV_REF">Referencia:</label>
                <input type="text" id="AV_REF" name="AV_REF"  class="form-control" value="{{ old('AV_REF') }}">
            </div>

            <!-- Vendedor -->
            <div class="form-group">
                <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                <input type="hidden" id="AV_VD" name="AV_VD"  class="form-control" value="{{ old('AV_VD') }}">
                <input type="text" aria-labelledby="AV_VD" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="AV_VD" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="AV_VD" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-alb-venta" data-clave-ajena="AV_VD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="AV_VD" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Almacen -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input type="hidden" id="AV_ALM" name="AV_ALM"  class="form-control" value="{{ old('AV_ALM') }}">
                <input type="text" aria-labelledby="AV_ALM" required="required" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="AV_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="AV_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-alb-venta" data-clave-ajena="AV_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="AV_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Retirado por -->
            <div class="form-group">
                <label for="AV_RET">Retirado por:</label>
                <input type="text" id="AV_RET" name="AV_RET"  class="form-control" value="{{ old('AV_RET') }}">
            </div>

            <!-- Delegación -->
            <div class="form-group">
                <label for="AV_DEL">Delegación:</label>
                <input type="text" id="AV_DEL" name="AV_DEL"  class="form-control" value="{{ old('AV_DEL') }}">
            </div>

            <!-- Población -->
            <div class="form-group">
                <label for="DL_POB">Población Delegación:</label>
                <input type="text" id="DL_POB" name="DL_POB"  class="form-control" value="{{ old('DL_POB') }}" readonly="readonly">
            </div>

            <!-- Teléfono -->
            <div class="form-group">
                <label for="DL_TEL">Teléfono Delegación:</label>
                <input type="text" id="DL_TEL" name="DL_TEL"  class="form-control" value="{{ old('DL_TEL') }}" readonly="readonly">
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">DETALLE</a></li>
            <li><a href="#tab2" data-toggle="tab" id="calculaTotalesAV">TOTALES</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Líneas Albarán -->
                    <div class="form-group">
                        <!-- <label for="">Líneas:</label> -->
                        <input type="hidden" id="AV_LNA_" name="AV_LNA_"  class="form-control" value="{{ old('AV_LNA_') }}">
                        <input type="hidden" id="AV_LNA" name="AV_LNA"  class="form-control" value="{{ old('AV_LNA') }}" data-tabla="tabla_av_lna">
                        <table class="table" id="form_av_lna">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_av_lna" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_av_lna" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_av_lna" id="id_ardeno" value="" placeholder="Nombre" readonly="readonly">
                                    <td><input type="number" aria-labelledby="form_av_lna" id="id_uds" value="" step="0.1" placeholder="Unidades" data-requerido="required" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_av_lna" id="id_pvp" value="" step="0.01" placeholder="PVP" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_av_lna" id="id_dto" value="" step="0.01" min="0" max="100" placeholder="%Dto" onblur="calculaLinea()"></td>
                                    <td><input type="number" aria-labelledby="form_av_lna" id="id_neto" value="" step="any" placeholder="Neto" readonly="readonly"></td>
                                    <td><input type="number" aria-labelledby="form_av_lna" id="id_importe" value="" step="any" placeholder="Importe" readonly="readonly"></td>
                                    <td><input type="hidden" aria-labelledby="form_av_lna" id="id_pcoste" value=""></td>
                                    <td><input type="hidden" aria-labelledby="form_av_lna" id="id_compkit" value=""></td>
                                    <td><input type="hidden" aria-labelledby="form_av_lna" id="id_artiva" value=""></td>
                                    <td><button type="button" aria-labelledby="form_av_lna" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_av_lna" data-tabla="tabla_av_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_av_lna" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_av_lna" data-tabla="tabla_av_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_av_lna" class="datagrid"  data-form="form_av_lna" data-campo-rel="AV_LNA" data-cols-nograbables="1,5,6" data-cols-novisibles="7,8,9" data-cols-calculadas="5,6">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre Artículo</th>
                                    <th>Unidades</th>
                                    <th><abbr title="Precio de Venta al Público">PVP</abbr></th>
                                    <th><abbr title="Descuento">%Dto</abbr></th>
                                    <th data-formula="c[3]-c[3]*c[4]/100">Neto</th>
                                    <th data-formula="c[2]*c[5]">Importe</th>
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

                    <!-- Observaciones -->
                    <div class="form-group">
                        <label for="AV_OBS">Observaciones:</label>
                        <textarea id="AV_OBS" name="AV_OBS" class="col-sm-12" rows="2">{{ old('AV_OBS') }}</textarea>
                    </div>

                    <!-- Forma Pago -->
                    <div class="form-group">
                        <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Pago:</label>
                        <input type="hidden" id="AV_FP" name="AV_FP"  class="form-control" value="{{ old('AV_FP') }}">
                        <input type="text" aria-labelledby="AV_FP" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly" >
                        <button type="button" aria-labelledby="AV_FP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="AV_FP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-alb-venta" data-clave-ajena="AV_FP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="AV_FP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Transportista -->
                    <div class="form-group">
                        <label for="PR_DENO">Transportista:</label>
                        <input type="hidden" id="AV_TRS" name="AV_TRS"  class="form-control" value="{{ old('AV_TRS') }}">
                        <input type="text" aria-labelledby="AV_TRS" name="PR_DENO" id="PR_DENO" class="form-control" value="{{ old('PR_DENO') }}" readonly="readonly">
                        <button type="button" aria-labelledby="AV_TRS" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="AV_TRS" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-alb-venta" data-clave-ajena="AV_TRS">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="AV_TRS" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">

                        <!-- Paquetes -->
                        <div class="form-group">
                            <label for="AV_PAQ">Paquetes:</label>
                            <input type="number" id="AV_PAQ" step="1" min="0" name="AV_PAQ"  class="form-control" value="{{ old('AV_PAQ') }}">
                        </div>

                        <!-- Peso -->
                        <div class="form-group">
                            <label for="AV_PES">Peso:</label>
                            <input type="number" id="AV_PES" step="0.1" min="0" name="AV_PES"  class="form-control" value="{{ old('AV_PES') }}">
                        </div>

                        <!-- %Dto General -->
                        <div class="form-group">
                            <label for="AV_DTG"><abbr title="Descuento">%Dto</abbr> General:</label>
                            <input type="number" id="AV_DTG" step="0.01" min="0" max="100" name="AV_DTG"  class="form-control" value="{{ old('AV_DTG') }}">
                        </div>

                        <!-- %Dto P.Pago -->
                        <div class="form-group">
                            <label for="AV_DTP"><abbr title="Descuento">%Dto</abbr> P.Pago:</label>
                            <input type="number" id="AV_DTP" step="0.01" min="0" max="100" name="AV_DTP"  class="form-control" value="{{ old('AV_DTP') }}">
                        </div>

                        <!-- %Gastos Financieros -->
                        <input type="hidden" id="AV_PGF" name="AV_PGF"  class="form-control" value="{{ old('AV_PGF') }}">
                        <!--
                        <div class="form-group">
                            <label for="">%Gastos Financieros:</label>
                            <input type="number" id="AV_PGF" step="0.01" min="0" max="100" name="AV_PGF"  class="form-control" value="{{ old('AV_PGF') }}">
                        </div>
                        -->

                        <!-- Gastos Financieros -->
                        <div class="form-group">
                            <label for="AV_GFIN">Gastos Financieros:</label>
                            <input type="number" id="AV_GFIN" step="0.01" name="AV_GFIN"  class="form-control" value="{{ old('AV_GFIN') }}">
                        </div>

                        <!-- Coste Transporte -->
                        <div class="form-group">
                            <label for="AV_CTR">Coste Transporte:</label>
                            <input type="number" id="AV_CTR" step="0.01" name="AV_CTR"  class="form-control" value="{{ old('AV_CTR') }}">
                        </div>


                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">
                        <!-- Factura -->
                        <div class="form-group">
                            <label for="AV_FRA">Factura:</label>
                            <input type="text" id="AV_FRA" name="AV_FRA"  class="form-control" value="{{ old('AV_FRA') }}" readonly="readonly">
                        </div>

                        <!-- Fecha Factura -->
                        <div class="form-group">
                            <label for="AV_FFR">Fecha Factura:</label>
                            <input type="text" id="AV_FFR" name="AV_FFR"  class="form-control" value="{{ old('AV_FFR') }}" readonly="readonly">
                        </div>


                        <!-- Bruto -->
                        <div class="form-group">
                            <label for="AV_BRU">Bruto:</label>
                            <input type="number" id="AV_BRU" name="AV_BRU"  class="form-control" value="{{ old('AV_BRU') }}" readonly="readonly">
                        </div>

                        <!-- Descuento -->
                        <div class="form-group">
                            <label for="DX_TDT">Descuento:</label>
                            <input type="number" id="DX_TDT" name="DX_TDT"  class="form-control" value="{{ old('DX_TDT') }}" readonly="readonly">
                        </div>

                        <!-- Neto -->
                        <div class="form-group">
                            <label for="AV_NETO">Neto:</label>
                            <input type="number" id="AV_NETO" name="AV_NETO"  class="form-control" value="{{ old('AV_NETO') }}" readonly="readonly">
                        </div>

                        <!-- Impuestos -->
                        <div class="form-group">
                            <label for="AV_IMPU">Impuestos:</label>
                            <input type="number" id="AV_IMPU" name="AV_IMPU"  class="form-control" value="{{ old('AV_IMPU') }}" readonly="readonly">
                        </div>

                        <!-- Total Venta -->
                        <div class="form-group">
                            <label for="AV_TTT">Total Venta:</label>
                            <input type="number" id="AV_TTT" name="AV_TTT"  class="form-control" value="{{ old('AV_TTT') }}" readonly="readonly">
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
        <input type="hidden" data-entidad="alb-venta" data-campos="id,AV_NPD,AV_CCL,CL_DENO,CL_POB,CL_TEL,CL_EMA,CL_TPIVA,AV_FEC,AV_TIP,AV_REF,AV_VD,VD_DENO,AV_ALM,AM_DENO,AV_RET,AV_DEL,AV_FP,FP_DENO,AV_TRS,PR_DENO,AV_PAQ,AV_PES,AV_DTG,AV_DTP,AV_PGF,AV_GFIN,AV_CTR,AV_FRA,AV_FFR,AV_BRU,AV_NETO,AV_IMPU,AV_TTT" data-campos-boleanos="" data-campos-select="AV_TIP" data-campos-grid="AV_LNA" data-campos-textarea="AV_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AV_CCL,CL_DENO,CL_POB,CL_TEL,CL_EMA,CL_FPAG|AV_FP,FP_DENO,CL_DTO|AV_DTG,CL_DTPP|AV_DTP,CL_VEN|AV_VD,VD_DENO,CL_TRS|AV_TRS,PR_DENO,CL_TPIVA">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AV_ALM,AM_DENO">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AV_VD,VD_DENO">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AV_FP,FP_DENO">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AV_TRS,PR_DENO">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_PVP|id_pvp,AR_PCO|id_pcoste,AR_TIVA|id_artiva">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-alb-venta btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="alb-venta" data-campos-mostrar="id,AV_FEC,AV_CCL,AV_CCL_DENO,AV_VD,AV_DEL,AV_TTT,AV_FRA,AV_FFR" data-campos-cabecera="Nº Albarán, Fecha, Cliente, Nombre Cliente, Vend, Deleg, Total Albarán, Nº Factura, Fecha Fra">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="alb-venta">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- email -->
            <button type="button" id="teclado-email" class="email-docventas-btn btn btn-custom btn-custom-blue" data-entidad="alb-venta" data-ccl="AV_CCL">
                <i class="glyphicon glyphicon-envelope"></i> Enviar por E-<u>m</u>ail
            </button>

            <!-- imprimir -->
            <button type="button" id="teclado-imprimir" class="imprimir-albventa-btn btn btn-custom btn-custom-blue" data-entidad="alb-venta" data-ccl="AV_CCL">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>

            <!-- facturar -->
            <button type="button" id="teclado-facturar" class="facturar-albventa-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save-file"></i> <u>F</u>acturar
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="alb-venta">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de alb-venta -->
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
        sessionStorage.entidad = 'alb-venta';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'alb-venta') {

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
        $('#form-alb-venta').attr('action', '/' + sessionStorage.accion + '_en_alb-venta');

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
