@extends('layouts.marco')

@section('content')


<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Grupos / Familias</h2>
    <br>
    <!-- Formulario de familias -->
    <form method="POST" class="form-horizontal" id="form-familias" data-entidad="familias" onsubmit="guardarForm()">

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
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly" >
            </div>

            <!-- Nombre  -->
            <div class="form-group">
                <label for="FM_DENO">Denominación:</label>
                <input type="text" id="FM_DENO" name="FM_DENO"  class="form-control" value="{{ old('FM_DENO') }}">
            </div>
            
             <!-- Comercio electrónico  -->
            <div class="form-group">
                <label for="FM_CME">¿Comercio Electrónico?:</label>
                <div class="input-box">
                    <input type="radio" aria-labelledby="form-familias" name="FM_CME" value="1" {{ old('FM_CME')=="1" ? 'checked='.'"'.'checked'.'"' : '' }} > Sí
                    &nbsp;&nbsp;&nbsp;
                    <input type="radio" aria-labelledby="form-familias" name="FM_CME" value="0" {{ old('FM_CME')=="0" ? 'checked='.'"'.'checked'.'"' : '' }} > No
                </div>
            </div>
             
             
                <!-- Derecha -->
            <div class="entity-form-right col-sm-6">
                
            </div>

        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-familias btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-cabecera="Familia, Nombre Familia">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="familias">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="familias">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>
            
            <!-- volver -->
            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>

        </div>

        <input type="hidden" data-entidad="familias" data-campos="id,FM_DENO" data-campos-boleanos="FM_CME" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
    </form>
    <!-- Fin del formulario de familias -->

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
    sessionStorage.entidad = 'familias';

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
    $('#form-familias').attr('action', '/' + sessionStorage.accion + '_en_familias');
    
    if (sessionStorage.accion === 'actualizar'){
        // asignamos la ruta y la id del registro al botón de borrar             
        id="{{ old('id') }}";             
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>
@include('layouts.formulario_busqueda')

@endsection