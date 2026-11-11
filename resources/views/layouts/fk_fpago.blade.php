@extends('layouts.marco')

@section('content')


<div class<!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Formas de pago</h2>
    <br>
    <!-- Formulario de forma de pago -->
    <form method="POST" class="form-horizontal" id="form-fpago" data-entidad="fpago" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a class="borrar-fpago btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fpago">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="fpago">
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
                <label for="id">Código:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Nombre  -->
            <div class="form-group">
                <label for="FP_DENO">Denominación:</label>
                <input type="text" id="FP_DENO" name="FP_DENO"  class="form-control" value="{{ old('FP_DENO') }}">
            </div>

            <!-- Num Vencimientos  -->
            <div class="form-group">
                <label for="FP_NVT">Nº de Vencimientos:</label>
                <input type="number" min="0" id="FP_NVT" name="FP_NVT"  class="form-control" value="{{ old('FP_NVT') }}">
            </div>

            <!-- A Cartera  -->
            <div class="form-group">
                <label for="FP_CART"><span class="asterisco">(*)</span> A Cartera?:</label>               
                <select id="FP_CART" name="FP_CART" class="form-control" required>
                    <option value="">Seleccione una opción</option>
                    <option value="S" {{ (old("FP_CART") == "S" ? "selected":"") }}>S</option>
                    <option value="N" {{ (old("FP_CART") == "N" ? "selected":"") }}>N</option>
                </select>
            </div>

            <!-- Tipo  -->
            <div class="form-group">
                <label for="FP_TIPO"><span class="asterisco">(*)</span> Tipo:</label>
                <select id="FP_TIPO" name="FP_TIPO" class="form-control" required>
                    <option value="">Seleccione una opción</option>
                    <option value="C" {{ (old("FP_TIPO") == "C" ? "selected":"") }}>C - Efectivo</option>
                    <option value="J" {{ (old("FP_TIPO") == "J" ? "selected":"") }}>J - Tarjeta de Crédito</option>
                    <option value="T" {{ (old("FP_TIPO") == "T" ? "selected":"") }}>T - Talón</option>
                    <option value="E" {{ (old("FP_TIPO") == "E" ? "selected":"") }}>E - Efecto</option>
                    <option value="L" {{ (old("FP_TIPO") == "L" ? "selected":"") }}>L - Letra Cambio</option>
                    <option value="P" {{ (old("FP_TIPO") == "P" ? "selected":"") }}>P - Pagaré</option>
                    <option value="R" {{ (old("FP_TIPO") == "R" ? "selected":"") }}>R - Recibo</option>
                    <option value="X" {{ (old("FP_TIPO") == "X" ? "selected":"") }}>X - Transferencia</option>
                    <option value="O" {{ (old("FP_TIPO") == "O" ? "selected":"") }}>O - Otros</option>
                </select>
            </div>

            <!-- Días -->
            <div class="form-group">
                <label for="FP_DIAS">Días:</label>
                <input type="hidden" id="FP_DIAS_" name="FP_DIAS_"  class="form-control" value="{{ old('FP_DIAS_') }}">
                <input type="hidden" id="FP_DIAS" name="FP_DIAS"  class="form-control" value="{{ old('FP_DIAS') }}" data-tabla="tabla_fp_dias">
                <table class="table" id="form_fp_dias">    
                    <tbody><tr data-tipo=form>
                            <td><input aria-labelledby="FP_DIAS" type="number" id="id_dias" min="1" max="31" step="1" placeholder="Días" data-requerido="required"></td>
                            <td><button aria-labelledby="FP_DIAS" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fp_dias" data-tabla="tabla_fp_dias"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button aria-labelledby="FP_DIAS" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fp_dias" data-tabla="tabla_fp_dias"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_fp_dias" class="datagrid"  data-form="form_fp_dias" data-campo-rel="FP_DIAS" data-cols-nograbables="" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>Días</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table> 
            </div>

        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-fpago btn btn-custom btn-custom-red" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fpago">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="fpago">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>
            
            <!-- volver -->
            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>

        </div>

        <input type="hidden" data-entidad="fpago" data-campos="id,FP_DENO,FP_NVT" data-campos-boleanos="" data-campos-select="FP_CART,FP_TIPO" data-campos-grid="FP_DIAS" data-campos-textarea="" data-campos-ajenas="">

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
    sessionStorage.entidad = 'fpago';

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
    $('#form-fpago').attr('action', '/' + sessionStorage.accion + '_en_fpago');
    
    if (sessionStorage.accion === 'actualizar'){
        // asignamos la ruta y la id del registro al botón de borrar             
        id="{{ old('id') }}";             
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>

@include('layouts.formulario_busqueda')

@endsection