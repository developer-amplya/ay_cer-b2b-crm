@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.utilidades_menu')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Utilidades <span class="glyphicon glyphicon-menu-right"></span> Conexión Contable</h2>

    <br>
    <!-- Formulario de forma de pago -->
    <form method="POST" class="form-horizontal" id="form-conexcontable" data-entidad="conexcontable" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">

            <!-- contabilizar registros -->
            <button type="button" class="contabilizar-conexcontable-btn btn btn-custom btn-custom-blue" data-entidad="conexcontable">
                <i class="glyphicon glyphicon-briefcase"></i> <u>C</u>ontabilizar Registros
            </button>

            <!-- prueba contabilización -->
            <button type="button" class="test-contabilizar-conexcontable-btn btn btn-custom btn-custom-blue" data-entidad="conexcontable">
                <i class="glyphicon glyphicon-search"></i> <u>P</u>rueba Contabilización Registros
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="conexcontable">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- exportar -->
            <button type="button" class="exportar-conexcontable-btn btn btn-custom btn-custom-blue" data-entidad="conexcontable">
                <i class="glyphicon glyphicon-save"></i> E<u>x</u>portar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_conexcontable" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}


        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">FILTROS PARA CONTABILIZAR REGISTROS</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">
                <div class="entity-form-left col-sm-6">

                    <div class="row"><h3 class="h3-conexcontable col-md-6">VENTAS Y COBROS</h3></div>

                    <div class="row">
                        <!-- Facturas Emitidas -->
                        <div class="form-group col-md-6">
                            <input type="checkbox" id="V_0" name="V_0" value="1" {{ old('V_0')=="1" ? 'checked' : '' }} {{ old('V_0')=="" ? 'checked' : '' }}>
                                   <label for="V_0" class="label-checkbox">Facturas Emitidas</label>
                        </div>
                        <!-- E_0 -->
                        <div class="form-group col-md-6">
                            <!--<label for="E_0"></label>-->
                            <input aria-labelledby="E_0" type="text" id="E_0" name="E_0"  class="form-control" value="{{ old('E_0') }}" readonly="readonly">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Cobros -->
                        <div class="form-group col-md-6">
                            <input type="checkbox" id="V_1" name="V_1" value="1" {{ old('V_1')=="1" ? 'checked' : '' }} {{ old('V_1')=="" ? 'checked' : '' }} >
                                   <label for="V_1" class="label-checkbox">Cobros</label>
                        </div>
                        <!-- E_1 -->
                        <div class="form-group col-md-6">
                            <!--<label for="E_1"></label>-->
                            <input aria-labelledby="E_1" type="text" id="E_1" name="E_1"  class="form-control" value="{{ old('E_1') }}" readonly="readonly">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Devolución Cobros -->
                        <div class="form-group col-md-6">
                            <input type="checkbox" id="V_2" name="V_2" value="1" {{ old('V_2')=="1" ? 'checked' : '' }} {{ old('V_2')=="" ? 'checked' : '' }} >
                                   <label for="V_2" class="label-checkbox">Devolución Cobros</label>
                        </div>
                        <!-- E_2 -->
                        <div class="form-group col-md-6">
                            <!--<label for="E_2"></label>-->
                            <input aria-labelledby="E_2" type="text" id="E_2" name="E_2"  class="form-control" value="{{ old('E_2') }}" readonly="readonly">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Movim. Caja Banco -->
                        <div class="form-group col-md-6">
                            <input type="checkbox" id="V_3" name="V_3" value="1" {{ old('V_3')=="1" ? 'checked' : '' }} {{ old('V_3')=="" ? 'checked' : '' }} >
                                   <label for="V_3" class="label-checkbox">Movim. Caja Banco</label>
                        </div>
                        <!-- E_3 -->
                        <div class="form-group col-md-6">
                            <!--<label for="E_3"></label>-->
                            <input aria-labelledby="E_3" type="text" id="E_3" name="E_3"  class="form-control" value="{{ old('E_3') }}" readonly="readonly">
                        </div>
                    </div>
                </div>
                <div class="entity-form-right col-sm-6">

                    <div class="row"><h3 class="h3-conexcontable col-md-6">COMPRAS Y PAGOS</h3></div>

                    <div class="row">
                        <!-- Facturas Recibidas -->
                        <div class="form-group col-md-6">
                            <input type="checkbox" id="C_0" name="C_0" value="1" {{ old('C_0')=="1" ? 'checked' : '' }} {{ old('C_0')=="" ? 'checked' : '' }} >
                                   <label for="C_0" class="label-checkbox">Facturas Recibidas</label>
                        </div>
                        <!-- EC_0 -->
                        <div class="form-group col-md-6">
                            <!--<label for="EC_0"></label>-->
                            <input aria-labelledby="EC_0" type="text" id="EC_0" name="EC_0"  class="form-control" value="{{ old('EC_0') }}" readonly="readonly">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Pagos -->
                        <div class="form-group col-md-6">
                            <input type="checkbox" id="C_1" name="C_1" value="1" {{ old('C_1')=="1" ? 'checked' : '' }} {{ old('C_1')=="" ? 'checked' : '' }} >
                                   <label for="C_1" class="label-checkbox">Pagos</label>
                        </div>
                        <!-- EC_1 -->
                        <div class="form-group col-md-6">
                            <!--<label for="EC_1"></label>-->
                            <input aria-labelledby="EC_1" type="text" id="EC_1" name="EC_1"  class="form-control" value="{{ old('EC_1') }}" readonly="readonly">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Gastos -->
                        <div class="form-group col-md-6">
                            <input type="checkbox" id="C_2" name="C_2" value="1" {{ old('C_2')=="1" ? 'checked' : '' }} {{ old('C_2')=="" ? 'checked' : '' }} >
                                   <label for="C_2" class="label-checkbox">Gastos</label>
                        </div>
                        <!-- EC_2 -->
                        <div class="form-group col-md-6">
                            <!--<label for="EC_2"></label>-->
                            <input aria-labelledby="EC_2" type="text" id="EC_2" name="EC_2"  class="form-control" value="{{ old('EC_2') }}" readonly="readonly">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-4">
            <!-- Desde Fecha -->
            <div class="form-group">
                <label for="F_0"><span class="asterisco">(*)</span> Desde Fecha:</label>
                <div class="span5 col-md-6 calendario">
                    <input type="text" id="F_0" name="F_0"  class="form-control" value="{{ old('F_0') }}" required="required">
                </div>
            </div>
        </div>

        <!-- Centro -->
        <div class="entity-form-left col-sm-4">
            <!-- Hasta Fecha -->
            <div class="form-group">
                <label for="F_1"><span class="asterisco">(*)</span> Hasta Fecha:</label>
                <div class="span5 col-md-6 calendario">
                    <input type="text" id="F_1" name="F_1"  class="form-control" value="{{ old('F_1') }}" required="required">
                </div>
            </div>
        </div>

        <!-- Derecha -->
        <div class="entity-form-left col-sm-4">
            <!-- Fecha Asiento -->
            <div class="form-group">
                <label for="F_4"><span class="asterisco">(*)</span> Fecha Asiento:</label>
                <div class="span5 col-md-6 calendario">
                    <input type="text" id="F_4" name="F_4"  class="form-control" value="{{ old('F_4') }}" required="required">
                </div>
            </div>
        </div>

        <div class="entity-form-left col-sm-12">

            <div class="form-group">
                <label for="">RESUMEN ASIENTOS</label>
                <input type="hidden" id="LNAS_" name="LNAS_"  class="form-control" value="{{ old('LNAS_') }}">
                <input type="hidden" id="LNAS" name="LNAS"  class="form-control" value="{{ old('LNAS') }}" data-tabla="tabla_lnas">

                <table id="tabla_lnas" class="datagrid"  data-form="form_pt_lnas" data-campo-rel="LNAS" data-cols-nograbables="" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Tipo</th>
                            <th>Documento</th>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Comentario</th>
                            <th>C.Coste</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>
        </div>

        <input type="hidden" id="EX_TXT" name="EX_TXT" value="{{ old('EX_TXT') }}">

        <div class="buttons-area clearfix">

            <!-- contabilizar registros -->
            <button type="button" id="teclado-contabilizar-reg" class="contabilizar-conexcontable-btn btn btn-custom btn-custom-blue" data-entidad="conexcontable">
                <i class="glyphicon glyphicon-briefcase"></i> <u>C</u>ontabilizar Registros
            </button>

            <!-- prueba contabilización -->
            <button type="button" id="teclado-prueba-contabilizar-reg" class="test-contabilizar-conexcontable-btn btn btn-custom btn-custom-blue" data-entidad="conexcontable">
                <i class="glyphicon glyphicon-search"></i> <u>P</u>rueba Contabilización Registros
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="conexcontable">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- exportar -->
            <button type="button" id="teclado-exportar" class="exportar-conexcontable-btn btn btn-custom btn-custom-blue" data-entidad="conexcontable">
                <i class="glyphicon glyphicon-save"></i> E<u>x</u>portar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de forma de pago -->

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
        sessionStorage.entidad = 'conexcontable';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'conexcontable') {

            datos = JSON.parse(sessionStorage.formulario_obj);
            //console.log((datos);
            entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'insertar';
            escribirDatos(datos, entidad);
        }

        ////////////////////////////////////////////////////////////////////////
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-conexcontable').attr('action', '/' + sessionStorage.accion + '_en_conexcontable');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')
@endsection
