@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.utilidades_menu')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Utilidades <span class="glyphicon glyphicon-menu-right"></span> Importación Tarifas</h2>

    <br>
    <!-- Formulario de importatarifas -->
    <form method="POST" class="form-horizontal" id="form-importatarifas" data-entidad="importatarifas" onsubmit="guardarForm()">

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}



        <div id="info">
            <b>RECUPERACIÓN DE PRECIOS DE ARTÍCULOS A PARTIR DE FICHEROS DE PROVEEDORES</b><br>
            Estructura del fichero: <br>
            Y  Ref + (TAB) + Código Proveedor + (TAB) + Precio + (TAB) + % Dto.
        </div>


        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="NOM_FICH"><span class="asterisco">(*)</span> Fichero:</label>
                <input type="text" id="NOM_FICH" name="NOM_FICH"  class="form-control" value="{{ old('NOM_FICH') }}">
                <label class="in-form-btn documentacion2" title="Abre el diálogo para selección de ficheros"><u>C</u>argar archivo&nbsp;<input type="file" id="fich" name="fich" class="form-control" onchange="procesarFile(this.files)" required="required"><i class="glyphicon glyphicon-folder-open"></i></label>
            </div>

            <!-- Contenido del fichero cargado -->
            <input type="hidden" id="TX_LNAS" name="TX_LNAS" value="{{ old('TX_LNAS') }}">

            <!-- Separador Decimal  -->
            <div class="form-group">
                <label for="R1"><span class="asterisco">(*)</span> Separador Decimal:</label>
                <div class="input-box">
                    <fieldset>
                        <legend>
                            <input type="radio" aria-labelledby="form-importatarifas" id="R1" name="R1" value="0" {{ old('R1')=="0" ? 'checked='.'"'.'checked'.'"' : '' }} > Punto (.)
                                   &nbsp;&nbsp;&nbsp;
                                   <input type="radio" aria-labelledby="form-importatarifas" name="R1" value="1" {{ old('R1')=="1" ? 'checked='.'"'.'checked'.'"' : '' }} > Coma (,)
                        </legend>
                    </fieldset>
                </div>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6"><br><br>
            <b>Leyenda de Estados:</b><br>
            1. Artículo cargado con éxito<br>
            2. Referencia no existe<br>
            3. Precio no válido
        </div>

        <div class="entity-form-left col-sm-12">
            <div class="form-group">

                <input type="hidden" id="LS_LS_LNAS_" name="LS_LS_LNAS_"  class="form-control" value="{{ old('LS_LS_LNAS_') }}">
                <input type="hidden" id="LS_LNAS" name="LS_LNAS"  class="form-control" value="{{ old('LS_LNAS') }}" data-tabla="contenido-fich">
                <table id="contenido-fich" class="datagrid"  data-form="form_contenido-fich" data-campo-rel="LS_LNAS" data-cols-nograbables="" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>E</th>
                            <th>Item</th>
                            <th>Denominación de Artículo</th>
                            <th>Precio</th>
                            <th><abbr title="Descuento">%Dto</abbr></th>
                            <th>Ref. Proveedor</th>
                            <th>Cod. Proveedor</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>

        </div>

        <div class="buttons-area clearfix">

            <!-- buscar -->
            <button type="button" id="teclado-cargar-fichero" class="carga-fichero-tarifas-btn btn btn-custom btn-custom-blue" data-entidad="importatarifas">
                <i class="glyphicon glyphicon-search"></i> Cargar <u>F</u>ichero
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="importatarifas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="button"  class="guardar-fichero-tarifas-btn btn btn-custom btn-custom-blue" data-entidad="importatarifas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>


<!--
<input type="hidden" data-entidad="importatarifas" data-campos="id,SC_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
-->

</form>
<!-- Fin del formulario de importatarifas -->

</div>
<script>
    $(document).ready(function () {
        // establecemos la entidad activa
        sessionStorage.entidad = 'importatarifas';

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
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-importatarifas').attr('action', '/' + sessionStorage.accion + '_en_importatarifas');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }

    });
</script>

@include('layouts.formulario_busqueda')

@endsection
