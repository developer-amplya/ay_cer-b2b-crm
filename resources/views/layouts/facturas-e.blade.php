@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.ventas_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Ventas <span class="glyphicon glyphicon-menu-right"></span> Facturas</h2>

    <!-- Formulario de facturas-e -->
    <form method="POST" class="form-horizontal" id="form-facturas-e" data-entidad="facturas-e" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-facturas-e btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="facturas-e" data-campos-mostrar="id, FE_FEC, FE_CCL, FE_NMCL, FE_TTT, FE_PTE" data-campos-cabecera="Nº Factura, Fecha, Cliente, Nombre Cliente, Total, Pendiente Cobro">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="facturas-e">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- email -->
            <button type="button" class="email-docventas-btn btn btn-custom btn-custom-blue" data-entidad="facturas-e" data-ccl="FE_CCL">
                <i class="glyphicon glyphicon-envelope"></i> Enviar por E-<u>m</u>ail
            </button>

            <!-- imprimir -->
            <button type="button" id="teclado-imprimir" class="imprimir-albventa-btn btn btn-custom btn-custom-blue" data-entidad="facturas-e" data-ccl="FE_CCL">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="facturas-e">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_3">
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

            <!-- Cliente -->
            <div class="form-group">
                <label for="CL_DENO"><span class="asterisco">(*)</span> Cliente:</label>
                <input type="hidden" id="FE_CCL" name="FE_CCL"  class="form-control" value="{{ old('FE_CCL') }}">
                <input type="text" aria-labelledby="FE_CCL" required="required" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="FE_CCL" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="FE_CCL" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-facturas-e" data-clave-ajena="FE_CCL">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="FE_CCL" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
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

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Fecha -->
            <div class="form-group">
                <label for="FE_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="FE_FEC" name="FE_FEC"  class="form-control" value="{{ old('FE_FEC') }}" required="required">
                </div>
            </div>

            <!-- Vendedor -->
            <div class="form-group">
                <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                <input type="hidden" id="FE_VD" name="FE_VD"  class="form-control" value="{{ old('FE_VD') }}">
                <input type="text" aria-labelledby="FE_VD" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="FE_VD" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="FE_VD" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-facturas-e" data-clave-ajena="FE_VD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="FE_VD" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Almacen -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input type="hidden" id="FE_ALM" name="FE_ALM"  class="form-control" value="{{ old('FE_ALM') }}">
                <input type="text" aria-labelledby="FE_ALM" required="required" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="FE_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="FE_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-facturas-e" data-clave-ajena="FE_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="FE_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>
        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">DETALLE</a></li>
            <li><a href="#tab2" data-toggle="tab" id="calculaTotalesFE">TOTALES</a></li>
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
                        <input type="hidden" id="FE_DSC_" name="FE_DSC_"  class="form-control" value="{{ old('FE_DSC_') }}">
                        <input type="hidden" id="FE_DSC" name="FE_DSC"  class="form-control" value="{{ old('FE_DSC') }}" data-tabla="tabla_fe_dsc">
                        <table class="table" id="form_fe_dsc">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_fe_dsc" id="id_concepto" value="" placeholder="Concepto" data-requerido="required"></td>
                                    <td>
                                        <select id="id_tpiva" aria-labelledby="form_fe_dsc" data-requerido="required">
                                            <option value="">Tp.IVA</option>
                                            <option value="0">0 - {{ Auth::user()->p_iva[0][0] }}</option>
                                            <option value="1">1 - {{ Auth::user()->p_iva[1][0] }}</option>
                                            <option value="2">2 - {{ Auth::user()->p_iva[2][0] }}</option>
                                            <option value="3">3 - {{ Auth::user()->p_iva[3][0] }}</option>
                                        </select>
                                    </td>

                                    <td><input type="number" aria-labelledby="form_fe_dsc" id="id_importe_dsc" value="" step="0.01" placeholder="Importe Base" data-requerido="required"></td>
                                    <td><button type="button" aria-labelledby="form_fe_dsc" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fe_dsc" data-tabla="tabla_fe_dsc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_fe_dsc" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fe_dsc" data-tabla="tabla_fe_dsc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_fe_dsc" class="datagrid"  data-form="form_fe_dsc" data-campo-rel="FE_DSC" data-cols-nograbables="" data-cols-novisibles="">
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
                        <input type="hidden" id="FE_ALB_" name="FE_ALB_"  class="form-control" value="{{ old('FE_ALB_') }}">
                        <input type="hidden" id="FE_ALB" name="FE_ALB"  class="form-control" value="{{ old('FE_ALB') }}" data-tabla="tabla_fe_alb">
                        <table id="tabla_fe_alb" class="datagrid"  data-form="form_fe_alb" data-campo-rel="FE_ALB" data-cols-nograbables="1,2" data-cols-novisibles="">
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

                    <!-- Forma Cobro -->
                    <div class="form-group">
                        <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Cobro:</label>
                        <input type="hidden" id="FE_FP" name="FE_FP"  class="form-control" value="{{ old('FE_FP') }}">
                        <input type="text" aria-labelledby="FE_FP" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly" >
                        <button type="button" aria-labelledby="FE_FP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="FE_FP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-facturas-e" data-clave-ajena="FE_FP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="FE_FP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Gastos Financieros -->
                    <div class="form-group">
                        <label for="FE_GFIN">Gastos Financieros:</label>
                        <input type="number" id="FE_GFIN" step="0.01" min="0" name="FE_GFIN"  class="form-control" value="{{ old('FE_GFIN') }}" readonly="readonly">
                    </div>

                    <!-- Coste Transporte -->
                    <div class="form-group">
                        <label for="FE_CTR">Coste Transporte:</label>
                        <input type="number" id="FE_CTR" step="0.01" name="FE_CTR"  class="form-control" value="{{ old('FE_CTR') }}" readonly="readonly">
                    </div>

                    <!-- %Retención -->
                    <div class="form-group">
                        <label for="FE_PRT">%Retención:</label>
                        <input type="number" id="FE_PRT" step="0.01" min="0" max="100" name="FE_PRT"  class="form-control" value="{{ old('FE_PRT') }}" readonly="readonly">
                    </div>

                    <!-- Retención -->
                    <div class="form-group">
                        <label for="FE_RET">Retención:</label>
                        <input type="number" id="FE_RET" step="0.01" name="FE_RET"  class="form-control" value="{{ old('FE_RET') }}">
                    </div>

                    <!-- Cobrado o Cartera -->
                    <div class="form-group">
                        <label for="FE_COB">Cobrado o Cartera:</label>
                        <input type="text" id="FE_COB" name="FE_COB"  class="form-control" value="{{ old('FE_COB') }}" readonly="readonly">
                    </div>

                    <!-- Pendiente -->
                    <div class="form-group">
                        <label for="FE_PTE">Pendiente:</label>
                        <input type="text" id="FE_PTE" name="FE_PTE"  class="form-control" value="{{ old('FE_PTE') }}" readonly="readonly">
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">

                    <!-- Bruto -->
                    <div class="form-group">
                        <label for="FE_BRU">Bruto:</label>
                        <input type="number" id="FE_BRU" name="FE_BRU"  class="form-control" value="{{ old('FE_BRU') }}" readonly="readonly">
                    </div>

                    <!-- Dto.General -->
                    <div class="form-group">
                        <label for="FE_TDG"><abbr title="Descuento">%Dto</abbr>.General:</label>
                        <input type="number" id="FE_TDG" name="FE_TDG"  class="form-control" value="{{ old('FE_TDG') }}" readonly="readonly">
                    </div>

                    <!-- Dto.Pronto Pago -->
                    <div class="form-group">
                        <label for="FE_TPP"><abbr title="Descuento">%Dto</abbr>.Pronto Pago:</label>
                        <input type="number" id="FE_TPP" name="FE_TPP"  class="form-control" value="{{ old('FE_TPP') }}" readonly="readonly">
                    </div>

                    <!-- Neto -->
                    <div class="form-group">
                        <label for="FE_NETO">Neto:</label>
                        <input type="number" id="FE_NETO" name="FE_NETO"  class="form-control" value="{{ old('FE_NETO') }}" readonly="readonly">
                    </div>

                    <!-- Impuestos -->
                    <div class="form-group">
                        <label for="FE_IMPU">Impuestos:</label>
                        <input type="number" id="FE_IMPU" name="FE_IMPU"  class="form-control" value="{{ old('FE_IMPU') }}" readonly="readonly">
                    </div>

                    <!-- Total Venta -->
                    <div class="form-group">
                        <label for="FE_TTT">Total Venta:</label>
                        <input type="number" id="FE_TTT" name="FE_TTT"  class="form-control" value="{{ old('FE_TTT') }}" readonly="readonly">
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
                        <label for="">Vencimientos:</label>
                        <input type="hidden" id="FE_VTOS_" name="FE_VTOS_"  class="form-control" value="{{ old('FE_VTOS_') }}">
                        <input type="hidden" id="FE_VTOS" name="FE_VTOS"  class="form-control" value="{{ old('FE_VTOS') }}" data-tabla="tabla_fe_vtos">
                        <table class="table" id="form_fe_vtos">
                            <tbody>
                                <tr data-tipo=form>
                                    <td>
                                        <div class="span5 col-md-10 calendario">
                                            <input type="text" aria-labelledby="form_fe_vtos" id="id_fecha" value="" placeholder="Fecha" data-requerido="required">
                                        </div>
                                    </td>
                                    <td><input type="number" aria-labelledby="form_fe_vtos" id="id_importe_vtos" value="" step="0.01" placeholder="Importe" data-requerido="required"></td>
                                    <td><button type="button" aria-labelledby="form_fe_vtos" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fe_vtos" data-tabla="tabla_fe_vtos"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_fe_vtos" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fe_vtos" data-tabla="tabla_fe_vtos"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_fe_vtos" class="datagrid"  data-form="form_fe_vtos" data-campo-rel="FE_VTOS" data-cols-nograbables="" data-cols-novisibles="">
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
                        <label for="">Documentos de Cobro:</label>
                        <input type="hidden" id="FE_DCOB_" name="FE_DCOB_"  class="form-control" value="{{ old('FE_DCOB_') }}">
                        <input type="hidden" id="FE_DCOB" name="FE_DCOB"  class="form-control" value="{{ old('FE_DCOB') }}" data-tabla="tabla_fe_dcob">

                        <table id="tabla_fe_dcob" class="datagrid"  data-form="form_fe_dcob" data-campo-rel="FE_DCOB" data-cols-nograbables="1" data-cols-novisibles="1">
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
        <input type="hidden" data-entidad="facturas-e" data-campos="id,FE_CCL,CL_DENO,CL_POB,CL_TEL,CL_EMA,CL_TPIVA,FE_FEC,FE_VD,VD_DENO,FE_ALM,AM_DENO,FE_FP,FP_DENO,FE_GFIN,FE_CTR,FE_PRT,FE_RET,FE_COB,FE_PTE,FE_BRU,FE_TDG,FE_TPP,FE_NETO,FE_IMPU,FE_TTT" data-campos-boleanos="" data-campos-select="" data-campos-grid="FE_DSC,FE_ALB,FE_VTOS,FE_DCOB" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FE_CCL,CL_DENO,CL_POB,CL_TEL,CL_EMA,CL_FPAG|FE_FP,FP_DENO,CL_VEN|FE_VD,VD_DENO,CL_TPIVA">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FE_ALM,AM_DENO">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FE_VD,VD_DENO">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FE_FP,FP_DENO">
        <input type="hidden" data-entidad="alb-venta" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_albaran,AV_FEC|id_fechaalb,FE_NETO|id_importealb">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-facturas-e btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="facturas-e" data-campos-mostrar="id, FE_FEC, FE_CCL, FE_NMCL, FE_TTT, FE_PTE" data-campos-cabecera="Nº Factura, Fecha, Cliente, Nombre Cliente, Total, Pendiente Cobro">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="facturas-e">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- email -->
            <button type="button" id="teclado-email" class="email-docventas-btn btn btn-custom btn-custom-blue" data-entidad="facturas-e" data-ccl="FE_CCL">
                <i class="glyphicon glyphicon-envelope"></i> Enviar por E-<u>m</u>ail
            </button>

            <!-- imprimir -->
            <button type="button" class="imprimir-albventa-btn btn btn-custom btn-custom-blue" data-entidad="facturas-e" data-ccl="FE_CCL">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>


            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="facturas-e">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

    </form>
    <!-- Fin del formulario de facturas-e -->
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
        sessionStorage.entidad = 'facturas-e';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'facturas-e') {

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
        $('#form-facturas-e').attr('action', '/' + sessionStorage.accion + '_en_facturas-e');
        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
