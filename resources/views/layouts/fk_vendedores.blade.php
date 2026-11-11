@extends('layouts.marco')

@section('content')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Vendedores</h2>
    <br>
    <!-- Formulario de vendedores -->
    <form method="POST" class="form-horizontal" id="form-vendedores" data-entidad="vendedores" onsubmit="guardarForm()">
        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-vendedores btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="vendedores">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="vendedores">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>
            
            <!-- volver -->
            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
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
                <label>Código:</label>
                <input type="text" id="id" name="id" class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Nombre  -->
            <div class="form-group">
                <label>Nombre vendedor:</label>
                <input type="text" id="VD_DENO" name="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}">
            </div>
            
            <!-- Código Postal-->
            <div class="form-group">
                    <label for="VD_CDP">Código Postal:</label>
                    <input type="text" name="VD_CDP" id="VD_CDP" class="form-control" value="{{ old('VD_CDP') }}" readonly="readonly">
                    <!--<input type="text" name="PO_POB" id="PO_POB" class="form-control" value="" readonly="readonly">-->
                    <button type="button" aria-labelledby="VD_CDP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                        <i class="glyphicon glyphicon-search"></i>
                    </button>
                    <button type="button" aria-labelledby="VD_CDP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="postal">
                        <i class="glyphicon glyphicon-minus-sign"></i>
                    </button>
            </div> 
            
            <!-- Población -->
            <div class="form-group">
                <label>Población:</label>
                <input type="text" id="VD_POB" name="VD_POB"  class="form-control" value="{{ old('VD_POB') }}" >
            </div>
            
            <!-- Teléfono -->
            <div class="form-group">
                <label>Teléfono:</label>
                <input type="text" id="VD_TEL" name="VD_TEL"  class="form-control" value="{{ old('VD_TEL') }}" >
            </div>
            
             <!-- email -->
            <div class="form-group">
                <label>E-mail:</label>
                <input type="email" id="VD_EMA" name="VD_EMA"  class="form-control" value="{{ old('VD_EMA') }}" >
            </div>
            
            <!-- Observaciones -->
            <div class="form-group">
                <label>Observaciones:</label>
                <textarea id="VD_OBS" name="VD_OBS" rows="6" cols="56"> {{ old('VD_OBS') }}</textarea>
            </div>


        </div>
        
        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">
            <!-- Domicilio -->
            <div class="form-group">
                    <label>Domicilio:</label>
                    <input type="text" id="VD_DOM" name="VD_DOM"  class="form-control" value="{{ old('VD_DOM') }}" >
            </div>
        
             <!-- Provincia -->
            <div class="form-group">
                    <label>Provincia:</label>
                    <input type="text" id="VD_PROV" name="VD_PROV"  class="form-control" value="{{ old('VD_PROV') }}" >
            </div>

            <!-- Fax -->
            <div class="form-group">
                    <label>Fax:</label>
                    <input type="text" id="VD_FAX" name="VD_FAX"  class="form-control" value="{{ old('VD_FAX') }}" >
            </div>
            
            <!-- CIF/DNI -->
           <div class="form-group">
                    <label>CIF/DNI:</label>
                    <input type="text" id="VD_CIF" name="VD_CIF"  class="form-control" value="{{ old('VD_CIF') }}" >
            </div>
            <!-- Almacén -->
            <div class="form-group">
                <label>Almacén:</label>
                <input type="hidden" name="VD_ALM" id="VD_ALM" class="form-control" value="{{ old('VD_ALM') }}">
                <input type="text" name="AM_DENO" id="AM_DENO" class="form-control" value="" readonly="readonly"> 
                <button type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div> 
            
            <!-- Departamento -->
            <div class="form-group">
                    <label>Departamento:</label>
                    <input type="text" id="VD_DED" name="VD_DED"  class="form-control" value="{{ old('VD_DED') }}" >
            </div>
        </div>
        
        
        
            <!-- Fin del formulario de vendedores -->
    <input type="hidden" data-entidad="vendedores" data-campos="id,VD_DENO,VD_CDP,VD_POB,VD_TEL,VD_EMA,VD_DOM,VD_PROV,VD_FAX,VD_CIF,VD_ALM,AM_DENO,AV_DED" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="VD_OBS" data-campos-ajenas="">
    <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VD_ALM,AM_DENO">
    <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VD_CDP,PO_POB|VD_POB,PO_PRV|VD_PROV">
    <div class="buttons-area clearfix">

        <!-- borrar -->
        <a id="teclado-borrar" class="borrar-vendedores btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
            <i class="glyphicon glyphicon-trash"></i> Borrar
        </a>

        <!-- buscar -->
        <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos">
            <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
        </button>

        <!-- nuevo -->
        <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="vendedores">
            <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
        </button>

        <!-- guardar -->
        <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="vendedores">
            <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
        </button>

        <!-- volver -->
        <a class="btn btn-custom btn-custom-blue btn-volver">
            <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
        </a>

    </div>

    </form>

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
    sessionStorage.entidad = 'vendedores';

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
    $('#form-vendedores').attr('action', '/' + sessionStorage.accion + '_en_vendedores');
    
    if (sessionStorage.accion === 'actualizar'){
        // asignamos la ruta y la id del registro al botón de borrar             
        id="{{ old('id') }}";             
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>
@include('layouts.formulario_busqueda')

@endsection