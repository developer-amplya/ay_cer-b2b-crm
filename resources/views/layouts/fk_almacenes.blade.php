@extends('layouts.marco')

@section('content')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Almacenes</h2>
    <br>
    <!-- Formulario de almacenes -->
    <form method="POST" class="form-horizontal" id="form-almacenes" data-entidad="almacenes" onsubmit="guardarForm()">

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

            <!-- Nombre  -->
            <div class="form-group">
                <label for="AM_DENO">Denominación:</label>
                <input type="text" id="AM_DENO" name="AM_DENO"  class="form-control" value="{{ old('AM_DENO') }}">
            </div>
            
            <!-- Caja  -->       
            <div class="form-group">
                <label for="AM_CAJA">Caja:</label>
                <input type="hidden" id="AM_CAJA" name="AM_CAJA"  class="form-control" value="{{ old('AM_CAJA') }}">
                <input aria-labelledby="AM_CAJA" type="text" name="AM_CAJA_DENO" id="AM_CAJA_DENO" class="form-control" value="{{ old('AM_CAJA_DENO') }}" readonly="readonly">
                <button aria-labelledby="AM_CAJA" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-entidad-e="caja" data-campos-mostrar="id,BA_DENO, BA_TEL, BA_EMA, BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button aria-labelledby="AM_CAJA" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="caja">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Banco  -->
            <div class="form-group">
                <label for="AM_BCO">Banco:</label>
                <input type="hidden" id="AM_BCO" name="AM_BCO"  class="form-control" value="{{ old('AM_BCO') }}">
                <input aria-labelledby="AM_BCO" type="text" name="AM_BCO_DENO" id="AM_BCO_DENO" class="form-control" value="{{ old('AM_BCO_DENO') }}" readonly="readonly">
                <button aria-labelledby="AM_BCO" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO, BA_TEL, BA_EMA, BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button aria-labelledby="AM_BCO" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="bancos">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>
			
        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-almacenes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="almacenes">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="almacenes">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>
            
            <!-- volver -->
            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>

        </div>
        <input type="hidden" data-entidad="almacenes" data-campos="id,AM_DENO,AM_CAJA,AM_CAJA_DENO,AM_BCO,AM_BCO_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bancos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AM_BCO,BA_DENO|AM_BCO_DENO">
        <input type="hidden" data-entidad="caja" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|AM_CAJA,BA_DENO|AM_CAJA_DENO">        

    </form>
    <!-- Fin del formulario de almacenes -->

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
    sessionStorage.entidad = 'almacenes';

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
          
    if(sessionStorage.registro_clave_ajena){
        registro_clave_ajena = JSON.parse(sessionStorage.registro_clave_ajena);

        if (registro_clave_ajena !== null && registro_clave_ajena.valor !== '') {
            //console.log((registro_clave_ajena.entidad);
            //console.log((registro_clave_ajena.id);
            //console.log((registro_clave_ajena.valor);
            obtenerRegistros(registro_clave_ajena.entidad, registro_clave_ajena.id, registro_clave_ajena.valor, escribirDatos, registro_clave_ajena.entidad);
        }
    }
    

    ////////////////////////////////////////////////////////////////////////
    // se establece el 'action' del formulario en función del valor de
    // 'accion' en sessionStorage
    $('#form-almacenes').attr('action', '/' + sessionStorage.accion + '_en_almacenes');
    
    if (sessionStorage.accion === 'actualizar'){
        // asignamos la ruta y la id del registro al botón de borrar             
        id="{{ old('id') }}";             
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>


@include('layouts.formulario_busqueda')

@endsection
