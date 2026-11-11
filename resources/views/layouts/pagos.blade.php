@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.tesoreria_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Tesorería <span class="glyphicon glyphicon-menu-right"></span> Pagos</h2>

    <!-- Formulario de pagos -->
    <form method="POST" class="form-horizontal" id="form-pagos" data-entidad="pagos" onsubmit="if (!comp_importe_pago()) {
                return false
            }
            ;
            guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-pagos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pagos" data-campos-mostrar="id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO" data-campos-cabecera="Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="pagos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="pagos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Previsión de Pagos -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pagos" data-campos-mostrar="id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO,PG_NMBA" data-campos-cabecera="Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe, Banco" data-preguntas="PG_EST|=|N" data-orden="[PG_BAN PG_VTO]">
                <i class="glyphicon glyphicon-oil"></i> <u>P</u>revisión de Pagos
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_pagos" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="id">Nº Pago:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Proveedor -->
            <div class="form-group">
                <label for="PR_DENO"><span class="asterisco">(*)</span> Proveedor:</label>
                <input type="hidden" id="PG_CPR" name="PG_CPR"  class="form-control" value="{{ old('PG_CPR') }}">
                <input type="text" aria-labelledby="PR_DENO" required="required" name="PR_DENO"  id="PR_DENO"  class="form-control" value="{{ old('PR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PR_DENO" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PR_DENO" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-pagos" data-clave-ajena="PG_CPR">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PR_DENO" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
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

            <!-- Banco -->
            <div class="form-group">
                <label for="BA_DENO">Banco:</label>
                <input type="hidden" id="PG_BAN" name="PG_BAN"  class="form-control" value="{{ old('PG_BAN') }}">
                <input type="text" aria-labelledby="PG_BAN" name="BA_DENO" id="BA_DENO" class="form-control" value="{{ old('BA_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PG_BAN" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO,BA_TEL,BA_EMA,BA_IBAN" data-campos-cabecera="Código, Nombre Banco, Teléfono, Email, IBAN Bancario" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PG_BAN" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="bancos" data-formulario="form-pagos" data-clave-ajena="PG_BAN">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PG_BAN" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="bancos">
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

            <!-- Fecha Emisión -->
            <div class="form-group">
                <label for="PG_FEC"><span class="asterisco">(*)</span> Fecha Emisión:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PG_FEC" name="PG_FEC"  class="form-control" value="{{ old('PG_FEC') }}" required="required">
                </div>
            </div>

            <!-- Fecha Vencimiento -->
            <div class="form-group">
                <label for="PG_VTO">Fecha Vencimiento:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PG_VTO" name="PG_VTO"  class="form-control" value="{{ old('PG_VTO') }}">
                </div>
            </div>

            <!-- Nº Documento -->
            <div class="form-group">
                <label for="PG_DTO">Nº Documento:</label>
                <input type="text" id="PG_DTO" name="PG_DTO"  class="form-control" value="{{ old('PG_DTO') }}" readonly="readonly">
            </div>

            <!-- Tipo -->
            <div class="form-group">
                <label for="PG_TIPO"><span class="asterisco">(*)</span> Tipo:</label>
                <select id="PG_TIPO" name="PG_TIPO" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="C" {{ (old("PG_TIPO") == "C" ? "selected":"") }}>C - Efectivo</option>
                    <option value="J" {{ (old("PG_TIPO") == "J" ? "selected":"") }}>J - Tarjeta de Crédito</option>
                    <option value="T" {{ (old("PG_TIPO") == "T" ? "selected":"") }}>T - Talón</option>
                    <option value="E" {{ (old("PG_TIPO") == "E" ? "selected":"") }}>E - Efecto</option>
                    <option value="L" {{ (old("PG_TIPO") == "L" ? "selected":"") }}>L - Letra Cambio</option>
                    <option value="P" {{ (old("PG_TIPO") == "P" ? "selected":"") }}>P - Pagaré</option>
                    <option value="R" {{ (old("PG_TIPO") == "R" ? "selected":"") }}>R - Recibo</option>
                    <option value="X" {{ (old("PG_TIPO") == "X" ? "selected":"") }}>X - Transferencia</option>
                    <option value="O" {{ (old("PG_TIPO") == "O" ? "selected":"") }}>O - Otros</option>
                </select>
            </div>

            <!-- Importe Pago -->
            <div class="form-group">
                <label for="PG_IMPO">Importe Pago:</label>
                <input type="number" id="PG_IMPO" step="0.01" name="PG_IMPO"  class="form-control" value="{{ old('PG_IMPO') }}">
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">SITUACIÓN PAGO</a></li>
            <li><a href="#tab2" data-toggle="tab">FACTURAS CANCELADAS</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <div class="contenido-pestanya col-sm-12">

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">
                        <!-- Estado Pago -->
                        <div class="form-group">
                            <label for="PG_EST"><span class="asterisco">(*)</span> Estado Pago:</label>
                            <select id="PG_EST" name="PG_EST" class="form-control" required="required">
                                <option value="">Seleccione una opción</option>
                                <option value="N" {{ (old("PG_EST") == "N" ? "selected":"") }}>N - No Pagado</option>
                                <option value="P" {{ (old("PG_EST") == "P" ? "selected":"") }}>P - Pagado</option>
                                <option value="E" {{ (old("PG_EST") == "E" ? "selected":"") }}>E - Enviado</option>
                                <option value="F" {{ (old("PG_EST") == "F" ? "selected":"") }}>F - Fijo Previsto</option>
                                <option value="A" {{ (old("PG_EST") == "A" ? "selected":"") }}>A - Aproximado</option>
                            </select>
                        </div>

                        <!-- Nº Remesa -->
                        <div class="form-group">
                            <label for="PG_NRM">Nº Remesa:</label>
                            <input type="text" id="PG_NRM" name="PG_NRM"  class="form-control" value="{{ old('PG_NRM') }}" readonly="readonly">
                        </div>

                        <!-- Fecha Envío -->
                        <div class="form-group">
                            <label for="PG_FENV">Fecha Envío:</label>
                            <input type="text" id="PG_FENV" name="PG_FENV"  class="form-control" value="{{ old('PG_FENV') }}" readonly="readonly">
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">

                        <!-- Fecha Pagado -->
                        <div class="form-group">
                            <label for="PG_FPG">Fecha Pagado:</label>
                            <div class="span5 col-md-5 calendario">
                                <input type="text" id="PG_FPG" name="PG_FPG"  class="form-control" value="{{ old('PG_FPG') }}">
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div class="form-group">
                            <label for="PG_OBS">Observaciones:</label>
                            <textarea id="PG_OBS" name="PG_OBS" class="col-sm-12" rows="2">{{ old('PG_OBS') }}</textarea>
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
                        <input type="hidden" id="PG_FRAS_" name="PG_FRAS_"  class="form-control" value="{{ old('PG_FRAS_') }}">
                        <input type="hidden" id="PG_FRAS" name="PG_FRAS"  class="form-control" value="{{ old('PG_FRAS') }}" data-tabla="tabla_pg_fras">
                        <table class="table" id="form_pg_fras">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_pg_fras" id="id_factura" value="" placeholder="NºFactura" data-requerido="required" readonly="readonly"></td>
                                    <td><button type="button" aria-labelledby="form_pg_fras" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="facturas-r" data-campos-mostrar="id, FR_ALM, FR_FEC, FR_CPR, FR_NMPR, FR_TTT, FR_PTE" data-campos-cabecera="Nº Factura, Alm, Fecha Fra, Proveedor, Nombre Proveedor, Total, Pendiente Pago" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="hidden" aria-labelledby="form_pg_fras" id="id_fecha" value="">
                                    <td><input type="number" aria-labelledby="form_pg_fras" id="id_imppagado" value="" step="0.01" placeholder="Importe Pago" data-requerido="required"></td>
                                    <td><button type="button" aria-labelledby="form_pg_fras" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_pg_fras" data-tabla="tabla_pg_fras"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_pg_fras" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pg_fras" data-tabla="tabla_pg_fras"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_pg_fras" class="datagrid"  data-form="form_pg_fras" data-campo-rel="PG_FRAS" data-cols-nograbables="1" data-cols-novisibles="1">
                            <thead>
                                <tr>
                                    <th>NºFactura</th>
                                    <th>Fecha</th>
                                    <th>Importe Pago</th>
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
        <input type="hidden" data-entidad="pagos" data-campos="id,PG_DTO,PG_CPR,PR_DENO,PR_POB,PR_TEL,PR_TIV,PG_FEC,PG_VTO,PG_TIPO,PG_BAN,BA_DENO,BA_IBAN,PG_NRM,PG_IMPO,PG_FENV,PG_FPG" data-campos-boleanos="" data-campos-select="PG_TIPO,PG_EST" data-campos-grid="PG_FRAS" data-campos-textarea="PG_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PG_CPR,PR_DENO,PR_POB,PR_TEL,PR_TIV">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PG_BAN,BA_DENO,BA_IBAN">
        <input type="hidden" data-entidad="facturas-r" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_factura,FR_PTE|id_imppagado">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-pagos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pagos" data-campos-mostrar="id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO" data-campos-cabecera="Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="pagos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="pagos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>
            <!-- Previsión de Pagos -->
            <button type="button" id="teclado-prevision-pagos" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="pagos" data-campos-mostrar="id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO,PG_NMBA" data-campos-cabecera="Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe, Banco" data-preguntas="PG_EST|=|N" data-orden="[PG_BAN PG_VTO]">
                <i class="glyphicon glyphicon-oil"></i> <u>P</u>revisión de Pagos
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de pagos -->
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
        sessionStorage.entidad = 'pagos';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'pagos') {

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
        $('#form-pagos').attr('action', '/' + sessionStorage.accion + '_en_pagos');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
