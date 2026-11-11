@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.tesoreria_menu')

<div class="container">

    <!-- Encabezado de página -->
    <h2 class="page-title">Tesorería <span class="glyphicon glyphicon-menu-right"></span> Previsión Tesorería</h2>
    <br>
    <!-- Formulario de forma de pago -->
    <form method="POST" class="form-horizontal" id="form-prtesoreria" data-entidad="prtesoreria" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">

            <!-- recalcular resumen de iva -->
            <button type="button" class="recalcular-prtesoreria-btn btn btn-custom btn-custom-blue" data-entidad="prtesoreria">
                <i class="glyphicon glyphicon-search"></i> Reca<u>l</u>cular
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="prtesoreria">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_6">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_prtesoreria" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}


        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><h2 style="font-size: 16px">FILTROS PARA RECALCULAR RESUMEN DE IVA</h2></a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-4">

                    <p style="font-weight: bold">COBROS</p>
                    <!-- Pedidos Clientes Confirmados -->
                    <div class="form-group">
                        <input type="checkbox" id="CC_0" name="CC_0" value="1" {{ old('CC_0')=="1" ? 'checked' : '' }} {{ old('CC_0')=="" ? 'checked' : '' }} >
                               <label for="CC_0" class="label-checkbox">Pedidos Clientes Confirmados</label>
                    </div>

                    <!-- Albaranes Pendientes Facturar -->
                    <div class="form-group">
                        <input type="checkbox" id="CC_1" name="CC_1" value="1" {{ old('CC_1')=="1" ? 'checked' : '' }} {{ old('CC_1')=="" ? 'checked' : '' }} >
                               <label for="CC_1" class="label-checkbox">Albaranes Pendientes Facturar</label>
                    </div>

                    <!-- Facturas Pendientes Cobro -->
                    <div class="form-group">
                        <input type="checkbox" id="CC_2" name="CC_2" value="1" {{ old('CC_2')=="1" ? 'checked' : '' }} {{ old('CC_2')=="" ? 'checked' : '' }} >
                               <label for="CC_2" class="label-checkbox">Facturas Pendientes Cobro</label>
                    </div>

                    <!-- Cobros Previstos Cartera -->
                    <div class="form-group">
                        <input type="checkbox" id="CC_3" name="CC_3" value="1" {{ old('CC_3')=="1" ? 'checked' : '' }} {{ old('CC_3')=="" ? 'checked' : '' }} >
                               <label for="CC_3" class="label-checkbox">Facturas Pendientes Cobro</label>
                    </div>

                </div>

                <!-- Centro -->
                <div class="entity-form-right col-sm-4">

                    <p style="font-weight: bold">PAGOS</p>
                    <!-- Pedidos Proveedores -->
                    <div class="form-group">
                        <input type="checkbox" id="CP_0" name="CP_0" value="1" {{ old('CP_0')=="1" ? 'checked' : '' }} {{ old('CP_0')=="" ? 'checked' : '' }} >
                               <label for="CP_0" class="label-checkbox">Pedidos Proveedores</label>
                    </div>

                    <!-- Albaranes Pendientes Recibir Fra -->
                    <div class="form-group">
                        <input type="checkbox" id="CP_1" name="CP_1" value="1" {{ old('CP_1')=="1" ? 'checked' : '' }} {{ old('CP_1')=="" ? 'checked' : '' }} >
                               <label for="CP_1" class="label-checkbox">Albaranes Pendientes Recibir Fra</label>
                    </div>

                    <!-- Facturas Pendientes Pago -->
                    <div class="form-group">
                        <input type="checkbox" id="CP_2" name="CP_2" value="1" {{ old('CP_2')=="1" ? 'checked' : '' }} {{ old('CP_2')=="" ? 'checked' : '' }} >
                               <label for="CP_2" class="label-checkbox">Facturas Pendientes Pago</label>
                    </div>

                    <!-- Pagos Previstos Cartera -->
                    <div class="form-group">
                        <input type="checkbox" id="CP_3" name="CP_3" value="1" {{ old('CP_3')=="1" ? 'checked' : '' }} {{ old('CP_3')=="" ? 'checked' : '' }} >
                               <label for="CP_3" class="label-checkbox">Pagos Previstos Cartera</label>
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-4">

                    <p style="font-weight: bold">ANTICIPOS</p>
                    <!-- Anticipos de Proveedores -->
                    <div class="form-group">
                        <input type="checkbox" id="CP_4" name="CP_4" value="1" {{ old('CP_4')=="1" ? 'checked' : '' }} {{ old('CP_4')=="" ? 'checked' : '' }} >
                               <label for="CP_4" class="label-checkbox">Anticipos de Proveedores</label>
                    </div>

                    <!-- Anticipos de Clientes -->
                    <div class="form-group">
                        <input type="checkbox" id="CP_5" name="CP_5" value="1" {{ old('CP_5')=="1" ? 'checked' : '' }} {{ old('CP_5')=="" ? 'checked' : '' }} >
                               <label for="CP_5" class="label-checkbox">Anticipos de Clientes</label>
                    </div>

                </div>



            </div>
        </div>

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-4">
            <!-- Fecha Desde -->
            <div class="form-group">
                <label for="PT_DFEC">Fecha Desde:</label>
                <div class="span5 col-md-6 calendario">
                    <input type="text" id="PT_DFEC" name="PT_DFEC"  class="form-control" value="{{ old('PT_DFEC') }}">
                </div>
            </div>
        </div>

        <!-- Centro -->
        <div class="entity-form-left col-sm-4">
            <!-- Fecha Hasta -->
            <div class="form-group">
                <label for="PT_HFEC">Fecha Hasta:</label>
                <div class="span5 col-md-6 calendario">
                    <input type="text" id="PT_HFEC" name="PT_HFEC"  class="form-control" value="{{ old('PT_HFEC') }}">
                </div>
            </div>
        </div>

        <!-- Derecha -->
        <div class="entity-form-left col-sm-4">
            <!-- Saldo Inicial -->
            <div class="form-group">
                <label for="PT_SINI">Saldo Inicial:</label>
                <input type="number" id="PT_SINI" step="0.01" name="PT_SINI"  class="form-control" value="{{ old('PT_SINI') }}">
            </div>
        </div>

        <div class="entity-form-left col-sm-12">

            <div class="form-group">
                <!-- <label for="">Líneas:</label> -->
                <input type="hidden" id="PT_LNAS_" name="PT_LNAS_"  class="form-control" value="{{ old('PT_LNAS_') }}">
                <input type="hidden" id="PT_LNAS" name="PT_LNAS"  class="form-control" value="{{ old('PT_LNAS') }}" data-tabla="tabla_pt_lnas">
                <table id="tabla_pt_lnas" class="datagrid"  data-form="form_pt_lnas" data-campo-rel="PT_LNAS" data-cols-nograbables="" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Cobros</th>
                            <th>Pagos</th>
                            <th>%</th>
                            <th>Saldo</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>
        </div>

        <div class="buttons-area clearfix">

            <!-- recalcular resumen de iva -->
            <button type="button" id="teclado-recalcular-prtesoreria" class="recalcular-prtesoreria-btn btn btn-custom btn-custom-blue" data-entidad="prtesoreria">
                <i class="glyphicon glyphicon-search"></i> Reca<u>l</u>cular
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="prtesoreria">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line6_6">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <!--
        <input type="hidden" data-entidad="prtesoreria" data-campos="id,RP_DAR,RP_DAR_DENO,RP_HAR,RP_HAR_DENO,RP_DFAM,RP_DFAM_DENO,RP_HFAM,RP_HFAM_DENO,RP_DPR,RP_DPR_DENO,RP_HPR,RP_HPR_DENO,RP_ALM,AM_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="PT_LNAS" data-campos-textarea="" data-campos-ajenas="">
-->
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
        sessionStorage.entidad = 'prtesoreria';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'prtesoreria') {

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
        $('#form-prtesoreria').attr('action', '/' + sessionStorage.accion + '_en_prtesoreria');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')
@endsection
