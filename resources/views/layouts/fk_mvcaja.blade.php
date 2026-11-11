@extends('layouts.marco')

@section('content')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Tesorería <span class="glyphicon glyphicon-menu-right"></span> Movimientos Caja / Bancos</h2>
    <br>
    <!-- Formulario de mvcaja -->
    <form method="POST" class="form-horizontal" id="form-mvcaja" data-entidad="mvcaja" onsubmit="guardarForm()">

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

            <!-- Fecha -->
            <div class="form-group">
                <label for="MV_FEC">Fecha:</label>
                <input type="text" id="MV_FEC" name="MV_FEC"  class="form-control" value="{{ old('MV_FEC') }}">
            </div>

            <!-- Concepto  -->
            <div class="form-group">
                <label for="MV_CTO">Concepto:</label>
                <input type="text" id="MV_CTO" name="MV_CTO"  class="form-control" value="{{ old('MV_CTO') }}">
            </div>

            <!-- Importe  -->
            <div class="form-group">
                <label for="MV_IMP">Importe:</label>
                <input type="text" id="MV_IMP" name="MV_IMP"  class="form-control" value="{{ old('MV_IMP') }}">
            </div>
			

            <!-- Banco Origen  -->       
            <div id="ajena_bao" class="form-group">
                <label for="MV_BAO"><span class="asterisco">(*)</span> Banco Origen:</label>
                <input type="hidden" id="MV_BAO" name="MV_BAO"  class="form-control" value="{{ old('MV_BAO') }}">
                <input type="text" aria-labelledby="ajena_caja" name="MV_BAO_DENO" id="MV_BAO_DENO" class="form-control" value="{{ old('MV_BAO_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="MV_BAO" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-entidad-e="caja" data-campos-mostrar="id,BA_DENO, BA_TEL, BA_EMA, BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="MV_BAO" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="bancos" data-formulario="form-mvcaja" data-clave-ajena="MV_BAO">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="MV_BAO" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="caja">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Banco Destino -->
            <div id="ajena_bad" class="form-group">
                <label for="MV_BAD"><span class="asterisco">(*)</span> Banco Destino:</label>
                <input type="hidden" id="MV_BAD" name="MV_BAD"  class="form-control" value="{{ old('MV_BAD') }}">
                <input type="text" aria-labelledby="ajena_banco" name="MV_BAD_DENO" id="MV_BAD_DENO" class="form-control" value="{{ old('MV_BAD_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="MV_BAD" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO, BA_TEL, BA_EMA, BA_IBAN" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="MV_BAD" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="bancos" data-formulario="form-mvcaja" data-clave-ajena="MV_BAD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="MV_BAD" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="bancos">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>
			
        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-mvcaja btn btn-custom btn-custom-red" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="mvcaja" data-campos-mostrar="id,MV_FEC,MV_CTO,MV_IMP" data-campos-cabecera="Código, Fecha, Concepto, Importe">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="mvcaja">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="mvcaja">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>
            
            <!-- volver -->
            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>

        </div>
        <input type="hidden" data-entidad="mvcaja" data-campos="id,MV_FEC,MV_CTO,MV_IMP,MV_BAO,MV_BAO_DENO,MV_BAD,MV_BAD_DENO" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="">
        <input type="hidden" data-entidad="bad" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MV_BAD,BA_DENO|MV_BAD_DENO">
        <input type="hidden" data-entidad="bao" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MV_BAO,BA_DENO|MV_BAO_DENO">        

    </form>
    <!-- Fin del formulario de mvcaja -->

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
    sessionStorage.entidad = 'mvcaja';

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
    $('#form-mvcaja').attr('action', '/' + sessionStorage.accion + '_en_mvcaja');
    
    if (sessionStorage.accion === 'actualizar'){
        // asignamos la ruta y la id del registro al botón de borrar             
        id="{{ old('id') }}";             
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>


@include('layouts.formulario_busqueda')

@endsection
