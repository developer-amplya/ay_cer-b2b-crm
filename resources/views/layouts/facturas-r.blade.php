@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.compras_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Compras <span class="glyphicon glyphicon-menu-right"></span> Facturas</h2>

    <!-- Formulario de facturas-r -->
    <form method="POST" class="form-horizontal" id="form-facturas-r" data-entidad="facturas-r" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a class="borrar-facturas-r btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="facturas-r" data-campos-mostrar="id, FR_ALM, FR_FEC, FR_CPR, FR_NMPR, FR_TTT, FR_PTE" data-campos-cabecera="Nº Factura, Alm, Fecha Fra, Proveedor, Nombre Proveedor, Total, Pendiente Pago">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="facturas-r">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="facturas-r">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line3_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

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
                <input type="hidden" id="FR_CPR" name="FR_CPR"  class="form-control" value="{{ old('FR_CPR') }}">
                <input type="text" aria-labelledby="FR_CPR" required="required" name="PR_DENO"  id="PR_DENO"  class="form-control" value="{{ old('PR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="FR_CPR" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="FR_CPR" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-facturas-r" data-clave-ajena="FR_CPR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="FR_CPR" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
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
                <label for="FR_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="FR_FEC" name="FR_FEC"  class="form-control" value="{{ old('FR_FEC') }}" required="required">
                </div>
            </div>

            <!-- Almacen -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input type="hidden" id="FR_ALM" name="FR_ALM"  class="form-control" value="{{ old('FR_ALM') }}">
                <input type="text" aria-labelledby="FR_ALM" required="required" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="FR_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="FR_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-facturas-r" data-clave-ajena="FR_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="FR_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>
        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">DETALLE</a></li>
            <li><a href="#tab2" data-toggle="tab" id="calculaTotalesFR">TOTALES</a></li>
            <li><a href="#tab3" data-toggle="tab">VENCIMIENTOS</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-10">

                    <!-- Líneas por Conceptos -->
                    <div class="form-group">
                        <!-- <label for="">Líneas:</label> -->
                        <input type="hidden" id="FR_DSC_" name="FR_DSC_"  class="form-control" value="{{ old('FR_DSC_') }}">
                        <input type="hidden" id="FR_DSC" name="FR_DSC"  class="form-control" value="{{ old('FR_DSC') }}" data-tabla="tabla_fr_dsc">
                        <table class="table" id="form_fr_dsc">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input aria-labelledby="form_fr_dsc" type="text" id="id_concepto" value="" placeholder="Concepto" data-requerido="required"></td>
                                    <td>
                                        <select aria-labelledby="form_fr_dsc" id="id_tpiva" data-requerido="required">
                                            <option value="">Tp.IVA</option>
                                            <option value="0">0 - {{ Auth::user()->p_iva[0][0] }}</option>
                                            <option value="1">1 - {{ Auth::user()->p_iva[1][0] }}</option>
                                            <option value="2">2 - {{ Auth::user()->p_iva[2][0] }}</option>
                                            <option value="3">3 - {{ Auth::user()->p_iva[3][0] }}</option>
                                        </select>
                                    </td>

                                    <td><input aria-labelledby="form_fr_dsc" type="number" id="id_importe_dsc" value="" step="0.01" placeholder="Importe Base" data-requerido="required"></td>
                                    <td><button aria-labelledby="form_fr_dsc" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fr_dsc" data-tabla="tabla_fr_dsc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="form_fr_dsc" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fr_dsc" data-tabla="tabla_fr_dsc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_fr_dsc" class="datagrid"  data-form="form_fr_dsc" data-campo-rel="FR_DSC" data-cols-nograbables="" data-cols-novisibles="">
                            <thead>
                                <tr>
                                    <th>Concepto</th>
                                    <th>Tp.<abbr title="Impuesto Valor Añadido">IVA</abbr></th>
                                    <th>Importe Base</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>


                </div>

                <div class="contenido-pestanya col-sm-6">

                    <!-- Líneas por Albaranes -->
                    <div class="form-group">
                        <!-- <label for="">Líneas:</label> -->
                        <input type="hidden" id="FR_ALB_" name="FR_ALB_"  class="form-control" value="{{ old('FR_ALB_') }}">
                        <input type="hidden" id="FR_ALB" name="FR_ALB"  class="form-control" value="{{ old('FR_ALB') }}" data-tabla="tabla_fr_alb">
                        <table id="tabla_fr_alb" class="datagrid"  data-form="form_fr_alb" data-campo-rel="FR_ALB" data-cols-nograbables="1,2" data-cols-novisibles="">
                            <thead>
                                <tr>
                                    <th>Albarán</th>
                                    <th>Fecha</th>
                                    <th>Importe</th>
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

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">

                    <!-- Forma Pago -->
                    <div class="form-group">
                        <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Pago:</label>
                        <input type="hidden" id="FR_FP" name="FR_FP"  class="form-control" value="{{ old('FR_FP') }}">
                        <input type="text" aria-labelledby="FR_FP" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly" >
                        <button type="button" aria-labelledby="FR_FP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="FR_FP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-facturas-r" data-clave-ajena="FR_FP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="FR_FP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Gastos Financieros -->
                    <div class="form-group">
                        <label for="FR_GFIN">Gastos Financieros:</label>
                        <input type="number" id="FR_GFIN" step="0.01" min="0" name="FR_GFIN"  class="form-control" value="{{ old('FR_GFIN') }}" readonly="readonly">
                    </div>

                    <!-- Coste Transporte -->
                    <div class="form-group">
                        <label for="FR_CTR">Coste Transporte:</label>
                        <input type="number" id="FR_CTR" step="0.01" name="FR_CTR"  class="form-control" value="{{ old('FR_CTR') }}" readonly="readonly">
                    </div>

                    <!-- %Retención -->
                    <div class="form-group">
                        <label for="FR_PRT">%Retención:</label>
                        <input type="number" id="FR_PRT" step="0.01" min="0" max="100" name="FR_PRT"  class="form-control" value="{{ old('FR_PRT') }}" readonly="readonly">
                    </div>

                    <!-- Retención -->
                    <div class="form-group">
                        <label for="FR_RET">Retención:</label>
                        <input type="number" id="FR_RET" step="0.01" name="FR_RET"  class="form-control" value="{{ old('FR_RET') }}">
                    </div>

                    <!-- Cobrado o Cartera -->
                    <div class="form-group">
                        <label for="FR_PAG">Cobrado o Cartera:</label>
                        <input type="text" id="FR_PAG" name="FR_PAG"  class="form-control" value="{{ old('FR_PAG') }}" readonly="readonly">
                    </div>

                    <!-- Pendiente -->
                    <div class="form-group">
                        <label for="FR_PTE">Pendiente:</label>
                        <input type="text" id="FR_PTE" name="FR_PTE"  class="form-control" value="{{ old('FR_PTE') }}" readonly="readonly">
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">

                    <!-- Bruto -->
                    <div class="form-group">
                        <label for="FR_BRU">Bruto:</label>
                        <input type="number" id="FR_BRU" name="FR_BRU"  class="form-control" value="{{ old('FR_BRU') }}" readonly="readonly">
                    </div>

                    <!-- Dto.General -->
                    <div class="form-group">
                        <label for="FR_TDG"><abbr title="Descuento">Dto</abbr>.General:</label>
                        <input type="number" id="FR_TDG" name="FR_TDG"  class="form-control" value="{{ old('FR_TDG') }}" readonly="readonly">
                    </div>

                    <!-- Dto.Pronto Pago -->
                    <div class="form-group">
                        <label for="FR_TPP"><abbr title="Descuento">Dto</abbr>.Pronto Pago:</label>
                        <input type="number" id="FR_TPP" name="FR_TPP"  class="form-control" value="{{ old('FR_TPP') }}" readonly="readonly">
                    </div>

                    <!-- Neto -->
                    <div class="form-group">
                        <label for="FR_NETO">Neto:</label>
                        <input type="number" id="FR_NETO" name="FR_NETO"  class="form-control" value="{{ old('FR_NETO') }}" readonly="readonly">
                    </div>

                    <!-- Impuestos -->
                    <div class="form-group">
                        <label for="FR_IMPU">Impuestos:</label>
                        <input type="number" id="FR_IMPU" name="FR_IMPU"  class="form-control" value="{{ old('FR_IMPU') }}" readonly="readonly">
                    </div>

                    <!-- Total Venta -->
                    <div class="form-group">
                        <label for="FR_TTT">Total Venta:</label>
                        <input type="number" id="FR_TTT" name="FR_TTT"  class="form-control" value="{{ old('FR_TTT') }}" readonly="readonly">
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

            <!-- Pestaña 3 ----------------------------------------------------- -->
            <div id="tab3" class="tab-pane fade" style="padding: 25px">

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">
                    <div class="form-group">
                        <label for="id_importe_vtos">Vencimientos:</label>
                        <input type="hidden" id="FR_VTOS_" name="FR_VTOS_"  class="form-control" value="{{ old('FR_VTOS_') }}">
                        <input type="hidden" id="FR_VTOS" name="FR_VTOS"  class="form-control" value="{{ old('FR_VTOS') }}" data-tabla="tabla_fr_vtos">
                        <table class="table" id="form_fr_vtos">
                            <tbody>
                                <tr data-tipo=form>
                                    <td>
                                        <div class="span5 col-md-10 calendario">
                                            <input type="text" aria-labelledby="form_fr_vtos" id="id_fecha" value="" placeholder="Fecha" data-requerido="required">
                                        </div>
                                    </td>
                                    <td><input type="number" aria-labelledby="form_fr_vtos" id="id_importe_vtos" value="" step="0.01" placeholder="Importe" data-requerido="required"></td>
                                    <td><button type="button" aria-labelledby="form_fr_vtos" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fr_vtos" data-tabla="tabla_fr_vtos"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_fr_vtos" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fr_vtos" data-tabla="tabla_fr_vtos"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_fr_vtos" class="datagrid"  data-form="form_fr_vtos" data-campo-rel="FR_VTOS" data-cols-nograbables="" data-cols-novisibles="">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Importe</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">
                    <div class="form-group">
                        <label for="form-facturas-r">Documentos de Pago:</label>
                        <input type="hidden" id="FR_DPAG_" name="FR_DPAG_"  class="form-control" value="{{ old('FR_DPAG_') }}">
                        <input type="hidden" id="FR_DPAG" name="FR_DPAG"  class="form-control" value="{{ old('FR_DPAG') }}" data-tabla="tabla_fr_dpag">

                        <table id="tabla_fr_dpag" class="datagrid"  data-form="form_fr_dpag" data-campo-rel="FR_DPAG" data-cols-nograbables="1" data-cols-novisibles="1">
                            <thead>
                                <tr>
                                    <th>Documento</th>
                                    <th>Vencimiento</th>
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
        <input type="hidden" data-entidad="facturas-r" data-campos="id,FR_CPR,PR_DENO,PR_POB,PR_TEL,PR_TIV,FR_FEC,FR_ALM,AM_DENO,FR_FP,FP_DENO,FR_GFIN,FR_CTR,FR_PRT,FR_RET,FR_PAG,FR_PTE,FR_BRU,FR_TDG,FR_TPP,FR_NETO,FR_IMPU,FR_TTT" data-campos-boleanos="" data-campos-select="" data-campos-grid="FR_DSC,FR_ALB,FR_VTOS,FR_DPAG" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FR_CPR,PR_DENO,PR_POB,PR_TEL,PR_FPG|FR_FP,FP_DENO,PR_TIV">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FR_ALM,AM_DENO">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FR_FP,FP_DENO">
        <input type="hidden" data-entidad="alb-venta" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_albaran,AV_FEC|id_fechaalb,FR_NETO|id_importealb">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-facturas-r btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="facturas-r" data-campos-mostrar="id, FR_ALM, FR_FEC, FR_CPR, FR_NMPR, FR_TTT, FR_PTE" data-campos-cabecera="Nº Factura, Alm, Fecha Fra, Proveedor, Nombre Proveedor, Total, Pendiente Pago">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="facturas-r">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="facturas-r">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line3_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

    </form>
    <!-- Fin del formulario de facturas-r -->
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
        sessionStorage.entidad = 'facturas-r';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'facturas-r') {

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
        $('#form-facturas-r').attr('action', '/' + sessionStorage.accion + '_en_facturas-r');

        if (sessionStorage.accion === 'actualizar'){
            // asignamos la ruta y la id del registro al botón de borrar
            id="{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
