@extends('layouts.marco')

@section('content')


<div class="container" id="bodyContent">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Bancos</h2>
    
    <br>
    <!-- Formulario de bancos -->
    <form method="POST" class="form-horizontal" id="form-bancos" data-entidad="bancos" onsubmit="guardarForm()">
    <!-- Pestañas -->
    <ul class="nav nav-tabs nav-justified" id="tabs">
        <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">GENERAL</h3></a></li>    
        <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">OTROS DATOS</h3></a></li>
    </ul>

    <!-- Contenido de las pestañas -->
    <div class="tab-content clearfix">
        <!-- Pestaña 1 ----------------------------------------------------- -->
        <div id="tab1" class="tab-pane fade in active">

            <!-- Este include muestra los errores de validación a nivel de servidor -->
            @include('errors.errors')

        	<!-- Aquí se mostrarán los mensajes flash -->		
			@include('errors.errors-and-messages')

            

                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a class="borrar-bancos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO, BA_TEL, BA_EMA, BA_IBAN" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="bancos">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="bancos">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>
                    
                    <!-- volver -->
                    <a class="btn btn-custom btn-custom-blue btn-volver">
                        <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
                    </a>
                </div>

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
                        <label for="BA_DENO">Denominación:</label>
                        <input type="text" id="BA_DENO" name="BA_DENO"  class="form-control" value="{{ old('BA_DENO') }}">
                    </div>             

                    <!-- Domicilio -->
                    <div class="form-group">
                        <label for="BA_DOM">Domicilio:</label>
                        <input type="text" id="BA_DOM" name="BA_DOM"  class="form-control" value="{{ old('BA_DOM') }}">
                    </div>

                    <!-- Código Postal -->
                    <div class="form-group">
                        <label for="BA_CDP">Código Postal:</label>
                        <input type="text" id="BA_CDP" name="BA_CDP"  class="form-control" value="{{ old('BA_CDP') }}">
                    </div>

                    <!-- Población -->
                    <div class="form-group">
                        <label for="BA_POB">Población:</label>
                        <input type="text" id="BA_POB" name="BA_POB"  class="form-control" value="{{ old('BA_POB') }}">
                    </div>

                    <!-- Provincia -->
                    <div class="form-group">
                        <label for="BA_PROV">Provincia:</label>
                        <input type="text" id="BA_PROV" name="BA_PROV"  class="form-control" value="{{ old('BA_PROV') }}">
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">                    

                    <!-- Teléfonos -->
                    <div class="form-group">
                        <label for="BA_TEL">Teléfono:</label>
                        <input type="text" id="BA_TEL" name="BA_TEL"  class="form-control" value="{{ old('BA_TEL') }}">
                    </div>

                    <!-- Fax -->
                    <div class="form-group">
                        <label for="BA_FAX">Fax:</label>
                        <input type="text" id="BA_FAX" name="BA_FAX"  class="form-control" value="{{ old('BA_FAX') }}">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="BA_EMA">Email:</label>
                        <input type="email" id="BA_EMA" name="BA_EMA"  class="form-control" value="{{ old('BA_EMA') }}">
                    </div>

                    <!-- IBAN -->
                    <div class="form-group">
                        <label for="BA_IBAN">Cuenta Bancaria:</label>
                        <input type="text" id="BA_IBAN" name="BA_IBAN"  class="form-control" value="{{ old('BA_IBAN') }}">
                    </div>

                    <!-- Riesgo -->
                    <div class="form-group">
                        <label for="BA_RIES">Riesgo:</label>
                        <input type="number" id="BA_RIES" name="BA_RIES"  class="form-control" value="{{ old('BA_RIES') }}">
                    </div>

                    <!-- Tipo -->
                    <div class="form-group">
                        <label for="BA_TIPO">Tipo:</label>               
                        <select required="required" id="BA_TIPO" name="BA_TIPO" class="form-control">
                            <option value="">Selecciona una opción</option>
                            <option value="B" {{ (old("BA_TIPO") == "B" ? "selected":"") }}>B - Banco</option>
                            <option value="C" {{ (old("BA_TIPO") == "C" ? "selected":"") }}>C - Caja</option> 							
                        </select>
                    </div>  

                </div>               

        </div>

        <!-- Pestaña 2 ----------------------------------------------------- -->       
        <div id="tab2" class="tab-pane fade" style="padding: 25px">

            <div class="buttons-area clearfix">
                <!-- borrar -->
                <a class="borrar-bancos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> Borrar
                </a>

                <!-- buscar -->
                <button type="button" id="buscar-btn" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO, BA_TEL, BA_EMA, BA_IBAN" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </button>

                <!-- nuevo -->
                <button type="button" id="nuevo-btn" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="bancos">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- guardar -->
                <button type="button" id="guardar-btn" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="bancos">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>
                
                <!-- volver -->
                <a class="btn btn-custom btn-custom-blue btn-volver">
                    <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
                </a>
            </div>

            <!-- Izquierda -->
            <div class="entity-form-left col-sm-6">
                <!-- Observaciones -->
                <div class="form-group">
                    <label for="BA_OBS">Observaciones:</label>
                    <textarea id="BA_OBS" name="BA_OBS" rows="6" cols="52"> {{ old('BA_OBS') }}</textarea>
                </div>
            </div>

            <!-- Derecha -->
            <!-- Derecha -->
            <div class="entity-form-right col-sm-6">
                <!-- Contactos -->
                <div class="form-group">
                    <label for="BA_CON">Contactos:</label>
                    <input type="hidden" id="BA_CON_" name="BA_CON_"  class="form-control" value="{{ old('BA_CON_') }}">
                    <input type="hidden" id="BA_CON" name="BA_CON"  class="form-control" value="{{ old('BA_CON') }}" data-tabla="tabla_ba_con">
                    <table class="table" id="form_ba_con">    
                        <tbody><tr data-tipo=form>
                                <td><input aria-labelledby="BA_CON" type="text" id="id_nom" name="id_nom" value="" placeholder="Nombre" data-requerido="required"></td>
                                <td><input aria-labelledby="BA_CON" type="text" id="id_cargo" name="id_cargo" value="" placeholder="Cargo"></td>
                                <td><input aria-labelledby="BA_CON" type="text" id="id_tlf" name="id_tlf" value="" placeholder="Teléfono"></td>
                                <td><input aria-labelledby="BA_CON" type="email" id="id_mail" name="id_mail" value="" placeholder="Email"></td>
                                <!--<td><button type="button" class="datagrid-add" data-form="form_ba_con" data-tabla="tabla_ba_con">+</button></td>
                                <td><button type="button" class="datagrid-rem" data-form="form_ba_con" data-tabla="tabla_ba_con">X</button></td>-->
                                <td><button aria-labelledby="BA_CON" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_ba_con" data-tabla="tabla_ba_con"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="BA_CON" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_ba_con" data-tabla="tabla_ba_con"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>

                    <table id="tabla_ba_con" class="datagrid"  data-form="form_ba_con" data-campo-rel="BA_CON" data-cols-nograbables="" data-cols-novisibles="">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Cargo</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                            </tr>
                        </thead>

                        <tbody class="tbody-grids">
                        </tbody>
                    </table> 
                </div>
            </div>

        </div>

        <input type="hidden" data-entidad="bancos" data-campos="id,BA_DENO,BA_DOM,BA_CDP,BA_POB,BA_PROV,BA_TEL,BA_FAX,BA_EMA,BA_IBAN,BA_RIES" data-campos-boleanos="" data-campos-select="BA_TIPO" data-campos-grid="BA_CON" data-campos-textarea="BA_OBS" data-campos-ajenas="">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-nuevo" class="borrar-bancos btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="bancos" data-campos-mostrar="id,BA_DENO, BA_TEL, BA_EMA, BA_IBAN" data-campos-cabecera="Código, Nombre Banco, Teléfono, E-mail, IBAN Bancario">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="bancos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="bancos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>
            
            <!-- volver -->
            <a class="btn btn-custom btn-custom-blue btn-volver">
                <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
            </a>
        </div>

        <!-- Fin del formulario de bancos --> 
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
    sessionStorage.entidad = 'bancos';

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
    $('#form-bancos').attr('action', '/' + sessionStorage.accion + '_en_bancos');
    
    if (sessionStorage.accion === 'actualizar'){
        // asignamos la ruta y la id del registro al botón de borrar             
        id="{{ old('id') }}";             
        $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
    }
});
</script>
@include('layouts.formulario_busqueda')

@endsection