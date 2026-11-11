@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.utilidades_menu')

<div class="container" id="bodyContent">
    <!-- Encabezado de página -->
    <h2 class="page-title">Utilidades <span class="glyphicon glyphicon-menu-right"></span> Parámetros</h2>

    <br>
     <!-- Formulario de parametros -->
    <form method="POST" class="form-horizontal" id="form-parametros" data-entidad="parametros" onsubmit="guardarForm()">
        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">GENERAL</h3></a></li>
            <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">CONTABILIDAD VENTA</h3></a></li>
            <li><a href="#tab3" data-toggle="tab"><h3 class="titulo-pestanya">CONTABILIDAD COMPRA</h3></a></li>
            <li><a href="#tab4" data-toggle="tab"><h3 class="titulo-pestanya">CONEXIÓN</h3></a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">
                <!-- Este include muestra los errores de validación a nivel de servidor -->
                @include('errors.errors')

				<!-- Aquí se mostrarán los mensajes flash -->
				@include('errors.errors-and-messages')

                    <div class="buttons-area clearfix">
                       <!-- guardar -->
                       <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="parametros">
                           <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                       </button>


                        <!-- Ayuda del formulario -->
                        <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_3">
                            <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                        </a>
                    </div>

                    <!-- Token para prevenir el cross-site request forgery o falsificación
                    de petición en sitios cruzados -->
                    {{ csrf_field() }}

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">

                        <!-- Código -->
                        <div class="form-group">
                            <!--Siempre será el 0-->
                            <input type="hidden" id="id" name="id"  class="form-control" value="{{ old('id') }}">
                        </div>

                        <!-- Nombre  -->
                        <div class="form-group">
                            <label for="P_NME">Nombre Empresa:</label>
                            <input type="text" id="P_NME" name="P_NME"  class="form-control" value="{{ old('P_NME') }}">
                        </div>

                        <!-- Nombre Comercial -->
                        <div class="form-group">
                            <label for="P_NMC">Nombre Comercial:</label>
                            <input type="text" id="P_NMC" name="P_NMC"  class="form-control" value="{{ old('P_NMC') }}">
                        </div>

                        <!-- CIF -->
                        <div class="form-group">
                            <label for="P_CIF"><abbr title="Código de Identificación Fiscal">CIF</abbr>:</label>
                            <input type="text" id="P_CIF" name="P_CIF"  class="form-control" value="{{ old('P_CIF') }}">
                        </div>

                        <!-- Domicilio -->
                        <div class="form-group">
                            <label for="P_DOM">Domicilio:</label>
                            <input type="text" id="P_DOM" name="P_DOM"  class="form-control" value="{{ old('P_DOM') }}">
                        </div>

                        <!-- Código Postal -->
                        <div class="form-group">
                            <label for="P_CDP">Código Postal:</label>
                            <input type="text" name="P_CDP" id="P_CDP" class="form-control" value="{{ old('P_CDP') }}" readonly="readonly">
                            <!--<input type="text" name="PO_POB" id="PO_POB" class="form-control" value="" readonly="readonly">-->
                            <button type="button" aria-labelledby="P_CDP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="P_CDP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="postal">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- Población -->
                        <div class="form-group">
                            <label for="P_POB">Población:</label>
                            <input type="text" id="P_POB" name="P_POB"  class="form-control" value="{{ old('P_POB') }}">
                        </div>

                        <!-- Provincia -->
                        <div class="form-group">
                            <label for="P_PRV">Provincia:</label>
                            <input type="text" id="P_PRV" name="P_PRV"  class="form-control" value="{{ old('P_PRV') }}">
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">
                        <!-- País -->
                        <div class="form-group">
                            <label for="P_PAIS">Pais:</label>
                            <input type="text" id="P_PAIS" name="P_PAIS"  class="form-control" value="{{ old('P_PAIS') }}">
                        </div>

                        <!-- Teléfonos -->
                        <div class="form-group">
                            <label for="P_TEL">Teléfonos:</label>
                            <input type="text" id="P_TEL" name="P_TEL"  class="form-control" value="{{ old('P_TEL') }}">
                        </div>

                        <!-- Fax -->
                        <div class="form-group">
                            <label for="P_FAX">Fax:</label>
                            <input type="text" id="P_FAX" name="P_FAX"  class="form-control" value="{{ old('P_FAX') }}">
                        </div>


                        <!-- Email -->
                        <div class="form-group">
                            <label for="P_MAIL">Email:</label>
                            <input type="email" id="P_MAIL" name="P_MAIL"  class="form-control" value="{{ old('P_MAIL') }}">
                        </div>

                        <!-- Registro Mercantil -->
                        <div class="form-group">
                            <label for="P_REG">Registro Mercantil:</label>
                            <input type="text" id="P_REG" name="P_REG"  class="form-control" value="{{ old('P_REG') }}">
                        </div>

                        <!-- URL Logotipo Web -->
                        <div class="form-group">
                            <label for="P_URLL">URL Logotipo Web:</label>
                            <input type="text" id="P_URLL" name="P_URLL"  class="form-control" value="{{ old('P_URLL') }}">
                        </div>

                    </div>
            </div>

            <!-- Pestaña 2 ----------------------------------------------------- -->
            <div id="tab2" class="tab-pane fade" style="padding: 25px">

                <div class="buttons-area clearfix">
                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');"  class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="parametros">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>

                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_3">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6 parametros-campos">
                    <div class="form-group">
                            <label for="CUV_0">Dto. Pronto Pago:</label>
                            <input type="text" id="CUV_0" name="CUV_0"  class="form-control" value="{{ old('CUV_0') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_1">Retención:</label>
                            <input type="text" id="CUV_1" name="CUV_1"  class="form-control" value="{{ old('CUV_1') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_2">Base Normal:</label>
                            <input type="text" id="CUV_2" name="CUV_2"  class="form-control" value="{{ old('CUV_2') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_3">Base Reducida:</label>
                            <input type="text" id="CUV_3" name="CUV_3"  class="form-control" value="{{ old('CUV_3') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_4">Base Sp. Reducida:</label>
                            <input type="text" id="CUV_4" name="CUV_4"  class="form-control" value="{{ old('CUV_4') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_5">Base Exenta:</label>
                            <input type="text" id="CUV_5" name="CUV_5"  class="form-control" value="{{ old('CUV_5') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_6">Ingr. Financieros:</label>
                            <input type="text" id="CUV_6" name="CUV_6"  class="form-control" value="{{ old('CUV_6') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_7">Transporte:</label>
                            <input type="text" id="CUV_7" name="CUV_7"  class="form-control" value="{{ old('CUV_7') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_8">Iva Normal:</label>
                            <input type="text" id="CUV_8" name="CUV_8"  class="form-control" value="{{ old('CUV_8') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_9">Iva Reducido:</label>
                            <input type="text" id="CUV_9" name="CUV_9"  class="form-control" value="{{ old('CUV_9') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_10">Iva Sp. Reducido:</label>
                            <input type="text" id="CUV_10" name="CUV_10"  class="form-control" value="{{ old('CUV_10') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_11">Equiv. Normal:</label>
                            <input type="text" id="CUV_11" name="CUV_11"  class="form-control" value="{{ old('CUV_11') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_12">Equiv. Reducido:</label>
                            <input type="text" id="CUV_12" name="CUV_12"  class="form-control" value="{{ old('CUV_12') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_13">Equiv Sp. Reducido:</label>
                            <input type="text" id="CUV_13" name="CUV_13"  class="form-control" value="{{ old('CUV_13') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="CUV_14"></label>-->
                            <input aria-labelledby="CUV_14" type="text" id="CUV_14" name="CUV_14"  class="form-control" value="{{ old('CUV_14') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_15">Gastos Devolución:</label>
                            <input type="text" id="CUV_15" name="CUV_15"  class="form-control" value="{{ old('CUV_15') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="CUV_16"></label>-->
                            <input aria-labelledby="CUV_16" type="text" id="CUV_16" name="CUV_16"  class="form-control" value="{{ old('CUV_16') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUV_17">Iva Intracomunitario:</label>
                            <input type="text" id="CUV_17" name="CUV_17"  class="form-control" value="{{ old('CUV_17') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="CUV_18"></label>-->
                            <input aria-labelledby="CUV_18" type="text" id="CUV_18" name="CUV_18"  class="form-control" value="{{ old('CUV_18') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="CUV_19"></label>-->
                            <input aria-labelledby="CUV_19" type="text" id="CUV_19" name="CUV_19"  class="form-control" value="{{ old('CUV_19') }}">
                    </div>

                </div>
                <!-- Derecha -->
                <div class="entity-form-right col-sm-6 parametros-campos">
                    <div class="form-group">
                            <label for="ASV_0">Venta:</label>
                            <input type="text" id="ASV_0" name="ASV_0"  class="form-control" value="{{ old('ASV_0') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_1">Devolución Venta:</label>
                            <input type="text" id="ASV_1" name="ASV_1"  class="form-control" value="{{ old('ASV_1') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_2">Cobro:</label>
                            <input type="text" id="ASV_2" name="ASV_2"  class="form-control" value="{{ old('ASV_2') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_3">Devolución Cobro:</label>
                            <input type="text" id="ASV_3" name="ASV_3"  class="form-control" value="{{ old('ASV_3') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_4">Traspaso Caja-Banco:</label>
                            <input type="text" id="ASV_4" name="ASV_4"  class="form-control" value="{{ old('ASV_4') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_5">Efecto a Cobrar:</label>
                            <input type="text" id="ASV_5" name="ASV_5"  class="form-control" value="{{ old('ASV_5') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_6">Descuento Efectos:</label>
                            <input type="text" id="ASV_6" name="ASV_6"  class="form-control" value="{{ old('ASV_6') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_7">Préstamo C.P Banco:</label>
                            <input type="text" id="ASV_7" name="ASV_7"  class="form-control" value="{{ old('ASV_7') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_8">Vencimiento Préstamo:</label>
                            <input type="text" id="ASV_8" name="ASV_8"  class="form-control" value="{{ old('ASV_8') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_9">Transferencias:</label>
                            <input type="text" id="ASV_9" name="ASV_9"  class="form-control" value="{{ old('ASV_9') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_10">Efectivo:</label>
                            <input type="text" id="ASV_10" name="ASV_10"  class="form-control" value="{{ old('ASV_10') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASV_11">Tarjeta:</label>
                            <input type="text" id="ASV_11" name="ASV_11"  class="form-control" value="{{ old('ASV_11') }}">
                    </div>
                </div>


            </div>

            <!-- Pestaña 3 ----------------------------------------------------- -->
            <div id="tab3" class="tab-pane fade" style="padding: 25px">

                <div class="buttons-area clearfix">
                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="parametros">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>

                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_3">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>


                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6 parametros-campos">
                    <div class="form-group">
                            <label for="CUC_0">Dto. Pronto Pago:</label>
                            <input type="text" id="CUC_0" name="CUC_0"  class="form-control" value="{{ old('CUC_0') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_1">Retención:</label>
                            <input type="text" id="CUC_1" name="CUC_1"  class="form-control" value="{{ old('CUC_1') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_2">Base Normal:</label>
                            <input type="text" id="CUC_2" name="CUC_2"  class="form-control" value="{{ old('CUC_2') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_3">Base Reducida:</label>
                            <input type="text" id="CUC_3" name="CUC_3"  class="form-control" value="{{ old('CUC_3') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_4">Base Sp. Reducida:</label>
                            <input type="text" id="CUC_4" name="CUC_4"  class="form-control" value="{{ old('CUC_4') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_5">Base Exenta:</label>
                            <input type="text" id="CUC_5" name="CUC_5"  class="form-control" value="{{ old('CUC_5') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_6">Gastos Financieros:</label>
                            <input type="text" id="CUC_6" name="CUC_6"  class="form-control" value="{{ old('CUC_6') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_7">Transporte:</label>
                            <input type="text" id="CUC_7" name="CUC_7"  class="form-control" value="{{ old('CUC_7') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_8">Iva Normal:</label>
                            <input type="text" id="CUC_8" name="CUC_8"  class="form-control" value="{{ old('CUC_8') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_9">Iva Reducido:</label>
                            <input type="text" id="CUC_9" name="CUC_9"  class="form-control" value="{{ old('CUC_9') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_10">Iva Sp. Reducido:</label>
                            <input type="text" id="CUC_10" name="CUC_10"  class="form-control" value="{{ old('CUC_10') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_11">Efectos A Pagar:</label>
                            <input type="text" id="CUC_11" name="CUC_11"  class="form-control" value="{{ old('CUC_11') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_12">Comprar CEE:</label>
                            <input type="text" id="CUC_12" name="CUC_12"  class="form-control" value="{{ old('CUC_12') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="CUC_13"></label>-->
                            <input aria-labelledby="CUC_13" type="text" id="CUC_13" name="CUC_13"  class="form-control" value="{{ old('CUC_13') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_14">Iva Intracomunitario</label>
                            <input type="text" id="CUC_14" name="CUC_14"  class="form-control" value="{{ old('CUC_14') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="CUC_15"></label>-->
                            <input aria-labelledby="CUC_15" type="text" id="CUC_15" name="CUC_15"  class="form-control" value="{{ old('CUC_15') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_16">Equivalencia</label>
                            <input type="text" id="CUC_16" name="CUC_16"  class="form-control" value="{{ old('CUC_16') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_17">Equivalencia Reducidad:</label>
                            <input type="text" id="CUC_17" name="CUC_17"  class="form-control" value="{{ old('CUC_17') }}">
                    </div>

                    <div class="form-group">
                            <label for="CUC_18">Equivalencia Sp. Reducida</label>
                            <input type="text" id="CUC_18" name="CUC_18"  class="form-control" value="{{ old('CUC_18') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="CUC_19"></label>-->
                            <input aria-labelledby="CUC_19" type="text" id="CUC_19" name="CUC_19"  class="form-control" value="{{ old('CUC_19') }}">
                    </div>

                </div>
                <!-- Derecha -->
                <div class="entity-form-right col-sm-6 parametros-campos">
                    <div class="form-group">
                            <label for="ASC_0">Compra:</label>
                            <input type="text" id="ASC_0" name="ASC_0"  class="form-control" value="{{ old('ASC_0') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASC_1">Devolución Compra:</label>
                            <input type="text" id="ASC_1" name="ASC_1"  class="form-control" value="{{ old('ASC_1') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASC_2">Pago:</label>
                            <input type="text" id="ASC_2" name="ASC_2"  class="form-control" value="{{ old('ASC_2') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASC_3">Gastos:</label>
                            <input type="text" id="ASC_3" name="ASC_3"  class="form-control" value="{{ old('ASC_3') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASC_4">Efectos a Pagar:</label>
                            <input type="text" id="ASC_4" name="ASC_4"  class="form-control" value="{{ old('ASC_4') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="ASC_5"></label>-->
                            <input aria-labelledby="ASC_5" type="text" id="ASC_5" name="ASC_5"  class="form-control" value="{{ old('ASC_5') }}">
                    </div>

                    <div class="form-group">
                            <label for="ASC_6">Compra CEE:</label>
                            <input type="text" id="ASC_6" name="ASC_6"  class="form-control" value="{{ old('ASC_6') }}">
                    </div>

                    <div class="form-group">
                            <!--<label for="ASC_7"></label>-->
                            <input aria-labelledby="ASC_7" type="text" id="ASC_7" name="ASC_7"  class="form-control" value="{{ old('ASC_7') }}">
                    </div>

                </div>

            </div>

             <!-- Pestaña 4 ----------------------------------------------------- -->
            <div id="tab4" class="tab-pane fade" style="padding: 25px">

                <div class="buttons-area clearfix">
                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="parametros">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>

                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_3">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>


                <!-- Izquierda -->
                <div class="contenido-pestanya col-sm-12">
                    <div class="form-group">
                            <label for="P_ESCS">Servidor Correo Saliente:</label>
                            <input type="text" id="P_ESCS" name="P_ESCS"  class="form-control" value="{{ old('P_ESCS') }}">
                    </div>

                    <div class="form-group">
                            <label for="P_ENMU">Nombre Usuario:</label>
                            <input type="text" id="P_ENMU" name="P_ENMU"  class="form-control" value="{{ old('P_ENMU') }}">
                    </div>

                    <div class="form-group">
                            <label for="P_ECC">Cuenta Correo:</label>
                            <input type="text" id="P_ECC" name="P_ECC"  class="form-control" value="{{ old('P_ECC') }}">
                    </div>

                    <div class="form-group">
                            <label for="P_EUSU">Usuario:</label>
                            <input type="text" id="P_EUSU" name="P_EUSU"  class="form-control" value="{{ old('P_EUSU') }}">
                    </div>

                    <div class="form-group">
                            <label for="P_EPAS">Contraseña:</label>
                            <input type="password" id="P_EPAS" name="P_EPAS"  class="form-control" value="{{ old('P_EPAS') }}">
                    </div>


                </div>

            </div>

            <input type="hidden" data-entidad="parametros" data-campos="id,P_NME,P_NMC,P_CIF,P_DOM,P_CDP,P_POB,P_PRV,P_PAIS,P_TEL,P_FAX,P_MAIL,P_REG,P_URLL,CUV_0,CUV_1,CUV_2,CUV_3,CUV_4,CUV_5,CUV_6,CUV_7,CUV_8,CUV_9,CUV_10,CUV_11,CUV_12,CUV_13,CUV_14,CUV_15,CUV_16,CUV_17,CUV_18,CUV_19,ASV_0,ASV_1,ASV_2,ASV_3,ASV_4,ASV_5,ASV_6,ASV_7,ASV_8,ASV_9,ASV_10,ASV_11,CUC_0,CUC_1,CUC_2,CUC_3,CUC_4,CUC_5,CUC_6,CUC_7,CUC_8,CUC_9,CUC_10,CUC_11,CUC_12,CUC_13,CUC_14,CUC_15,CUC_16,CUC_17,CUC_18,CUC_19,ASC_0,ASC_1,ASC_2,ASC_3,ASC_4,ASC_5,ASC_6,ASC_7,P_ESCS,P_ENMU,P_ECC,P_EUSU,P_EPAS" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
            <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|P_CDP,PO_POB|P_POB,PO_PRV|P_PRV,PO_PAIS|P_PAIS,PA_PAIS">

            <div class="buttons-area clearfix">
                <!-- guardar -->
                <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="parametros">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>

                <!-- Ayuda del formulario -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_3">
                    <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </a>
            </div>


            <!-- Fin del formulario de parametros -->
        </div>
    </form>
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
    sessionStorage.entidad = 'parametros';

    <?php
        // tras un submit se setea 'accion' según corresponda
        if (session()->get('accion')) {
            echo 'sessionStorage.accion = "' . session()->get('accion') . '";';
            session()->forget('accion');
        }
    ?>


    ////////////////////////////////////////////////////////////////////////
    // se establece el 'action' del formulario en función del valor de
    // 'accion' en sessionStorage
    $('#form-parametros').attr('action', '/' + sessionStorage.accion + '_en_parametros');


    //Al entrar al formulario, siempre será en modo actualizar y el registro tendrá ID=0
    obtenerUnRegistro(0,sessionStorage.entidad)

});
</script>
@include('layouts.formulario_busqueda')

@endsection
