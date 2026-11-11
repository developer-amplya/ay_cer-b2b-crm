@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.produccion_menu')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">S.A.T & Producción <span class="glyphicon glyphicon-menu-right"></span> Necesidades de Producción</h2>
    <br>
    <!-- Formulario de forma de pago -->
    <form method="POST" class="form-horizontal" id="form-necesidades-produccion" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">

            <!-- Calcular necesidades de producción-->
            <button type="button" class="calcular-necesidades-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                <i class="glyphicon glyphicon-share"></i> Calcular
            </button>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO" data-campos-cabecera="Artículo, Nombre Artículo">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line8_5">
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

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">

                    <!-- Código -->
                    <div class="form-group">
                        <label for="id">Código:</label>
                        <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
                    </div>

                    <!-- Nombre  -->
                    <div class="form-group">
                        <label for="AR_DENO">Denominación:</label>
                        <input type="text" id="AR_DENO" name="AR_DENO"  class="form-control" value="{{ old('AR_DENO') }}">
                    </div>
                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">

                    <!-- Almacén -->
                    <div class="form-group">
                        <label for="AM_DENO">Almacén:</label>
                        <input type="hidden" name="AR_ALM" id="AR_ALM" class="form-control" value="{{ old('AR_ALM') }}">
                        <input type="text" aria-labelledby="AR_ALM" name="AM_DENO" id="AM_DENO" class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                        <button type="button" aria-labelledby="AR_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Almacén, Nombre Almacén">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="AR_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-necesidades-produccion" data-clave-ajena="AR_ALM">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="AR_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Nº Uds -->
                    <div class="form-group">
                            <label for="AR_UES">Número de Unidades:</label>
                            <input type="text" id="AR_UES" name="AR_UES"  class="form-control" value="{{ old('AR_UES') }}">
                    </div>
                </div>


                <div class="contenido-pestanya col-sm-12">
                        <div class="form-group">
                            <input type="hidden" id="LS_LNAS_" name="LS_LNAS_"  class="form-control" value="{{ old('LS_LNAS_') }}">
                            <input type="hidden" id="LS_LNAS" name="LS_LNAS"  class="form-control" value="{{ old('LS_LNAS') }}" data-tabla="tabla_pt_lnas">
                            <table id="tabla_pt_lnas" class="datagrid"  data-form="form_pt_lnas" data-campo-rel="LS_LNAS" data-cols-nograbables="" data-cols-novisibles="">
                                <thead>
                                    <tr>
                                        <th>Cod/Mp</th>
                                        <th>Nombre Artículo</th>
                                        <th>Necesarias</th>
                                        <th>Stock</th>
                                        <th><abbr title="Unidades que faltan">Ud/Faltan</abbr></th>
                                        <th><abbr title="Precio de Coste">P.Coste</abbr></th>
                                        <th>Total/Coste</th>
                                    </tr>
                                </thead>

                                <tbody class="tbody-grids">
                                </tbody>
                            </table>
                        </div>

                    </div>
        </div>

        <div class="buttons-area clearfix">

            <!-- Calcular necesidades de producción-->
            <button type="button" class="calcular-necesidades-btn btn btn-custom btn-custom-blue" data-entidad="articulos">
                <i class="glyphicon glyphicon-share"></i> Calcular
            </button>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO" data-campos-cabecera="Artículo, Nombre Artículo">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line8_5">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>


        <input type="hidden" data-entidad="articulos" data-campos="id,AR_DENO,AR_ALM,AM_DENO,AR_UES" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AR_ALM,AM_DENO|AM_DENO">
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
        sessionStorage.entidad = 'necesidades';
        $('#form-necesidades-produccion').attr('action', '/' + 'calcular_ncesidades_produccion');

    });
</script>
@include('layouts.formulario_busqueda')
@endsection
