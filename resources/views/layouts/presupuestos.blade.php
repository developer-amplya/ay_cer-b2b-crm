@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.ventas_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Ventas <span class="glyphicon glyphicon-menu-right"></span> Presupuestos</h2>

    <!-- Formulario de presupuestos -->
    <form method="POST" class="form-horizontal" id="form-presupuestos" data-entidad="presupuestos" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-presupuestos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="presupuestos" data-campos-mostrar="id,PC_FEC,PC_CCL,CL_DENO,PC_NETO,PC_IMPU,PC_TTT,PC_EST" data-campos-cabecera="Nº Presupuesto, Fecha, Cliente, Nombre Cliente, Neto, Impuestos, Total, Estado">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="presupuestos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- email -->
            <button type="button" class="email-docventas-btn btn btn-custom btn-custom-blue" data-entidad="presupuestos" data-ccl="PC_CCL">
                <i class="glyphicon glyphicon-envelope"></i> Enviar por E-<u>m</u>ail
            </button>

            <!-- imprimir -->
            <button type="button" class="imprimir-albventa-btn btn btn-custom btn-custom-blue" data-entidad="presupuestos" data-ccl="PC_CCL">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>

            <!-- aceptar ppto -->
            <button type="button" class="aceptar-ppto-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save"></i> <u>A</u>ceptar Ppto.
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="presupuestos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_0">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_presupuestos" class="alert"></div>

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
                <input type="hidden" id="PC_CCL" name="PC_CCL"  class="form-control" value="{{ old('PC_CCL') }}">
                <input aria-labelledby="PC_CCL" type="text" required="required" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                <button aria-labelledby="PC_CCL" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button aria-labelledby="PC_CCL" type="button" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-presupuestos" data-clave-ajena="PC_CCL">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button aria-labelledby="PC_CCL" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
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
                <label for="PC_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PC_FEC" name="PC_FEC"  class="form-control" value="{{ old('PC_FEC') }}" required="required">
                </div>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Fecha Vencimiento -->
            <div class="form-group">
                <label for="PC_FVT">Fecha Vencimiento:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PC_FVT" name="PC_FVT"  class="form-control" value="{{ old('PC_FVT') }}">
                </div>
            </div>

            <!-- Atencion -->
            <div class="form-group">
                <label for="PC_ATEN">Atencion:</label>
                <input type="text" id="PC_ATEN" name="PC_ATEN"  class="form-control" value="{{ old('PC_ATEN') }}">
            </div>

            <!-- Vendedor -->
            <div class="form-group">
                <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                <input aria-labelledby="PC_VD" type="hidden" id="PC_VD" name="PC_VD"  class="form-control" value="{{ old('PC_VD') }}">
                <input aria-labelledby="PC_VD" type="text" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly">
                <button aria-labelledby="PC_VD" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button aria-labelledby="PC_VD" type="button" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-presupuestos" data-clave-ajena="PC_VD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button aria-labelledby="PC_VD" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Almacen -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén:</label>
                <input aria-labelledby="PC_ALM" type="hidden" id="PC_ALM" name="PC_ALM"  class="form-control" value="{{ old('PC_ALM') }}">
                <input aria-labelledby="PC_ALM" type="text" required="required" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button aria-labelledby="PC_ALM" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button aria-labelledby="PC_ALM" type="button" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-presupuestos" data-clave-ajena="PC_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button aria-labelledby="PC_ALM" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>


        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">DETALLE</a></li>
            <li><a href="#tab2" data-toggle="tab" id="calculaTotalesPC">TOTALES</a></li>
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
                        <input type="hidden" id="PC_LNA_" name="PC_LNA_"  class="form-control" value="{{ old('PC_LNA_') }}">
                        <input type="hidden" id="PC_LNA" name="PC_LNA"  class="form-control" value="{{ old('PC_LNA') }}" data-tabla="tabla_pc_lna">
                        <table class="table" id="form_pc_lna">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input aria-labelledby="form_pc_lna" type="text" id="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td><button aria-labelledby="form_pc_lna" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input aria-labelledby="form_pc_lna" type="text" id="id_ardeno" value="" placeholder="Nombre" readonly="readonly">
                                    <td><input aria-labelledby="form_pc_lna" type="number" id="id_uds" value="" step="0.1" placeholder="Unidades" data-requerido="required" onblur="calculaLinea()"></td>
                                    <td><input aria-labelledby="form_pc_lna" type="number" id="id_pvp" value="" step="0.01" placeholder="PVP" onblur="calculaLinea()"></td>
                                    <td><input aria-labelledby="form_pc_lna" type="number" id="id_dto" value="" step="0.01" min="0" max="100" placeholder="%Dto" onblur="calculaLinea()"></td>
                                    <td><input aria-labelledby="form_pc_lna" type="number" id="id_neto" value="" step="any" placeholder="Neto" readonly="readonly"></td>
                                    <td><input aria-labelledby="form_pc_lna" type="number" id="id_importe" value="" step="any" placeholder="Importe" readonly="readonly"></td>
                                    <td><input aria-labelledby="form_pc_lna" type="hidden" id="id_pcoste" value=""></td>
                                    <td><input aria-labelledby="form_pc_lna" type="hidden" id="id_compkit" value=""></td>
                                    <td><input aria-labelledby="form_pc_lna" type="hidden" id="id_artiva" value=""></td>
                                    <td><button aria-labelledby="form_pc_lna" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_pc_lna" data-tabla="tabla_pc_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="form_pc_lna" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pc_lna" data-tabla="tabla_pc_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_pc_lna" class="datagrid"  data-form="form_pc_lna" data-campo-rel="PC_LNA" data-cols-nograbables="1,5,6" data-cols-novisibles="7,8,9" data-cols-calculadas="5,6">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre Artículo</th>
                                    <th>Unidades</th>
                                    <th><abbr title="Precio de Venta al Público">PVP</abbr></th>
                                    <th><abbr title="Descuento">%Dto</abbr></th>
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
                        <label for="FP_DENO">Forma Pago:</label>
                        <input aria-labelledby="PC_FP" type="hidden" id="PC_FP" name="PC_FP"  class="form-control" value="{{ old('PC_FP') }}">
                        <input aria-labelledby="PC_FP" type="text" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly" >
                        <button aria-labelledby="PC_FP" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button aria-labelledby="PC_FP" type="button" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-presupuestos" data-clave-ajena="PC_FP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button aria-labelledby="PC_FP" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">

                        <!-- %Dto General -->
                        <div class="form-group">
                            <label for="PC_DTG"><abbr title="Descuento">%Dto</abbr> General:</label>
                            <input type="number" id="PC_DTG" step="0.01" min="0" max="100" name="PC_DTG"  class="form-control" value="{{ old('PC_DTG') }}">
                        </div>

                        <!-- %Dto P.Pago -->
                        <div class="form-group">
                            <label for="PC_DTP"><abbr title="Descuento">%Dto</abbr> P.Pago:</label>
                            <input type="number" id="PC_DTP" step="0.01" min="0" max="100" name="PC_DTP"  class="form-control" value="{{ old('PC_DTP') }}">
                        </div>

                        <!-- %Gastos Financieros -->
                        <input type="hidden" id="PC_PGF" name="PC_PGF"  class="form-control" value="{{ old('PC_PGF') }}">
                        <!--
                        <div class="form-group">
                            <label for="">%Gastos Financieros:</label>
                            <input type="number" id="PC_PGF" step="0.01" min="0" max="100" name="PC_PGF"  class="form-control" value="{{ old('PC_PGF') }}">
                        </div>
                        -->

                        <!-- Gastos Financieros -->
                        <div class="form-group">
                            <label for="PC_GFIN">Gastos Financieros:</label>
                            <input type="number" id="PC_GFIN" step="0.01" name="PC_GFIN"  class="form-control" value="{{ old('PC_GFIN') }}">
                        </div>

                        <!-- Estado -->
                        <div class="form-group">
                            <label for="PC_EST"><span class="asterisco">(*)</span> Estado:</label>
                            <select id="PC_EST" name="PC_EST" class="form-control" required="required">
                                <option value="">Seleccione una opción</option>
                                <option value="S" {{ (old("PC_EST") == "S" ? "selected":"") }}>S - Sí Aceptado</option>
                                <option value="N" {{ (old("PC_EST") == "N" ? "selected":"") }}>N - No Aceptado</option>
                            </select>
                        </div>


                        <!-- Coste Transporte -->
                        <div class="form-group">
                            <label for="PC_CTR">Coste Transporte:</label>
                            <input type="number" id="PC_CTR" step="0.01" name="PC_CTR"  class="form-control" value="{{ old('PC_CTR') }}">
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">

                        <!-- Bruto -->
                        <div class="form-group">
                            <label for="PC_BRU">Bruto:</label>
                            <input type="number" id="PC_BRU" name="PC_BRU"  class="form-control" value="{{ old('PC_BRU') }}" readonly="readonly">
                        </div>

                        <!-- Descuento -->
                        <div class="form-group">
                            <label for="DX_TDT">Descuento:</label>
                            <input type="number" id="DX_TDT" name="DX_TDT"  class="form-control" value="{{ old('DX_TDT') }}" readonly="readonly">
                        </div>

                        <!-- Neto -->
                        <div class="form-group">
                            <label for="PC_NETO">Neto:</label>
                            <input type="number" id="PC_NETO" name="PC_NETO"  class="form-control" value="{{ old('PC_NETO') }}" readonly="readonly">
                        </div>

                        <!-- Impuestos -->
                        <div class="form-group">
                            <label for="PC_IMPU">Impuestos:</label>
                            <input type="number" id="PC_IMPU" name="PC_IMPU"  class="form-control" value="{{ old('PC_IMPU') }}" readonly="readonly">
                        </div>

                        <!-- Total Venta -->
                        <div class="form-group">
                            <label for="PC_TTT">Total Venta:</label>
                            <input type="number" id="PC_TTT" name="PC_TTT"  class="form-control" value="{{ old('PC_TTT') }}" readonly="readonly">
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

                    <!-- Descripción Presupuesto -->
                    <div class="form-group">
                        <label for="PC_DSC">Descripción:</label>
                        <textarea id="PC_DSC" name="PC_DSC" class="col-sm-12" rows="2">{{ old('PC_DSC') }}</textarea>
                    </div>

                    <!-- Observaciones -->
                    <div class="form-group">
                        <label for="PC_OBS">Observaciones:</label>
                        <textarea id="PC_OBS" name="PC_OBS" class="col-sm-12" rows="2">{{ old('PC_OBS') }}</textarea>
                    </div>

                </div>
            </div>
        </div>
        <input type="hidden" data-entidad="presupuestos" data-campos="id,PC_PRE,PC_CCL,CL_DENO,CL_POB,CL_TEL,CL_TPIVA,CL_EMA,PC_FEC,PC_FVT,PC_VD,VD_DENO,PC_ALM,AM_DENO,PC_ATEN,PC_FP,FP_DENO,PC_DTG,PC_DTP,PC_PGF,PC_GFIN,PC_EST,PC_CTR,PC_BRU,PC_NETO,PC_IMPU,PC_TTT" data-campos-boleanos="" data-campos-select="" data-campos-grid="PC_LNA" data-campos-textarea="PC_DSC,PC_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_CCL,CL_DENO,CL_POB,CL_TEL,CL_FPAG|PC_FP,FP_DENO,CL_DTO|PC_DTG,CL_DTPP|PC_DTP,CL_VEN|PC_VD,VD_DENO,CL_TRS|PC_TRS,PR_DENO,CL_TPIVA,CL_EMA">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_ALM,AM_DENO">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_VD,VD_DENO">
        <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PC_FP,FP_DENO">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_PVP|id_pvp,AR_PCO|id_pcoste,AR_TIVA|id_artiva">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-presupuestos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="presupuestos" data-campos-mostrar="id,PC_FEC,PC_CCL,CL_DENO,PC_NETO,PC_IMPU,PC_TTT,PC_EST" data-campos-cabecera="Nº Presupuesto, Fecha, Cliente, Nombre Cliente, Neto, Impuestos, Total, Estado">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="presupuestos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- email -->
            <button type="button" id="teclado-email" class="email-docventas-btn btn btn-custom btn-custom-blue" data-entidad="presupuestos" data-ccl="PC_CCL">
                <i class="glyphicon glyphicon-envelope"></i> Enviar por E-<u>m</u>ail
            </button>

            <!-- imprimir -->
            <button type="button" id="teclado-imprimir" class="imprimir-albventa-btn btn btn-custom btn-custom-blue" data-entidad="presupuestos" data-ccl="PC_CCL">
                <i class="glyphicon glyphicon-print"></i> <u>I</u>mprimir
            </button>


            <!-- aceptar ppto -->
            <button type="button" id="teclado-aceptar-ppto" class="aceptar-ppto-btn btn btn-custom btn-custom-blue">
                <i class="glyphicon glyphicon-save"></i> <u>A</u>ceptar Ppto.
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="presupuestos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line4_0">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

    </form>
    <!-- Fin del formulario de presupuestos -->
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
        sessionStorage.entidad = 'presupuestos';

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
        if (sessionStorage.registro_activo && sessionStorage.origen === 'presupuestos') {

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
        $('#form-presupuestos').attr('action', '/' + sessionStorage.accion + '_en_presupuestos');
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
