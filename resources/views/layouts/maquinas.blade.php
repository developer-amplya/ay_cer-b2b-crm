@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.produccion_menu')

<div class="container" id="bodyContent">
    <!-- Encabezado de página -->
    <h2 class="page-title">S.A.T & Producción <span class="glyphicon glyphicon-menu-right"></span> Máquinas</h2>
    <br>
    <!-- Formulario de maquinas -->
    <form method="POST" class="form-horizontal" id="form-maquinas" data-entidad="maquinas" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-maquinas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="maquinas" data-campos-mostrar="id,MQ_CDA,MQ_NAR,MQ_DES,MQ_CLIEN,MQ_FV" data-campos-cabecera="NºSerie, Artículo, Nombre Artículo, Descripción, Nombre Cliente, Fecha Venta">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="maquinas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="maquinas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line8_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_maquinas" class="alert"></div>

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="id"><span class="asterisco">(*)</span> Nº Serie:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" required="required">
            </div>

            <!-- Artículo -->
            <div class="form-group">
                <label for="AR_DENO"><span class="asterisco">(*)</span> Artículo:</label>
                <input type="hidden" id="MQ_CDA" name="MQ_CDA"  class="form-control" value="{{ old('MQ_CDA') }}">
                <input type="text" aria-labelledby="AR_DENO" required="required" name="AR_DENO"  id="AR_DENO"  class="form-control" value="{{ old('AR_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="AR_DENO" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="AR_DENO" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="articulos" data-formulario="form-maquinas" data-clave-ajena="MQ_CDA">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="AR_DENO" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="articulos">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Vendido? -->
            <div class="form-group">
                <label for="MQ_VDO"><span class="asterisco">(*)</span> ¿Vendido?:</label>
                <select id="MQ_VDO" name="MQ_VDO" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="S" {{ (old("MQ_VDO") == "S" ? "selected":"") }}>S - Sí</option>
                    <option value="N" {{ (old("MQ_VDO") == "N" ? "selected":"") }}>N - No</option>
                </select>
            </div>

            <!-- Descripción -->
            <div class="form-group">
                <label for="MQ_DES">Descripción:</label>
                <input type="text" id="MQ_DES" name="MQ_DES"  class="form-control" value="{{ old('MQ_DES') }}">
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Vencimiento Garantía -->
            <div class="form-group">
                <label for="MQ_GAR">Vencimiento Garantía:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="MQ_GAR" name="MQ_GAR"  class="form-control" value="{{ old('MQ_GAR') }}">
                </div>
            </div>

            <!-- Ref. Proveedor -->
            <div class="form-group">
                <label for="MQ_REF">Ref. Proveedor:</label>
                <input type="text" id="MQ_REF" name="MQ_REF"  class="form-control" value="{{ old('MQ_REF') }}">
            </div>

            <!-- Estado -->
            <div class="form-group">
                <label for="MQ_ES"><span class="asterisco">(*)</span> Estado:</label>
                <select id="MQ_ES" name="MQ_ES" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="0" {{ (old("MQ_ES") == "0" ? "selected":"") }}>Normal en Funcionamiento</option>
                    <option value="1" {{ (old("MQ_ES") == "1" ? "selected":"") }}>Averiada en Cliente</option>
                    <option value="2" {{ (old("MQ_ES") == "2" ? "selected":"") }}>Enviada a Nuestro ST</option>
                    <option value="3" {{ (old("MQ_ES") == "3" ? "selected":"") }}>Enviada a ST Fabricante</option>
                </select>
            </div>

            <!-- Observaciones -->
            <div class="form-group">
                <label for="MQ_OBS">Observaciones:</label>
                <textarea id="MQ_OBS" name="MQ_OBS" class="col-sm-12" rows="2">{{ old('MQ_OBS') }}</textarea>
            </div>

        </div>

        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab">DATOS COMPRA</a></li>
            <li><a href="#tab2" data-toggle="tab">DATOS VENTA</a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ----------------------------------------------------- -->
            <div id="tab1" class="tab-pane fade in active">

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">

                    <!-- Proveedor -->
                    <div class="form-group">
                        <label for="PR_DENO"><span class="asterisco">(*)</span> Proveedor:</label>
                        <input type="hidden" id="MQ_CDP" name="MQ_CDP"  class="form-control" value="{{ old('MQ_CDP') }}">
                        <input type="text" aria-labelledby="MQ_CDP" required="required" name="PR_DENO"  id="PR_DENO"  class="form-control" value="{{ old('PR_DENO') }}" readonly="readonly">
                        <button type="button" aria-labelledby="MQ_CDP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="MQ_CDP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-maquinas" data-clave-ajena="MQ_CDP">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="MQ_CDP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Fecha Compra -->
                    <div class="form-group">
                        <label for="MQ_FCO">Fecha Compra:</label>
                        <div class="span5 col-md-5 calendario">
                            <input type="text" id="MQ_FCO" name="MQ_FCO"  class="form-control" value="{{ old('MQ_FCO') }}">
                        </div>
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">

                    <!-- Albarán de Compra -->
                    <div class="form-group">
                        <label for="MQ_ALC">Albarán de Compra:</label>
                        <input type="text" id="MQ_ALC" name="MQ_ALC"  class="form-control" value="{{ old('MQ_ALC') }}" readonly="readonly">
                    </div>

                    <!-- Precio Coste -->
                    <div class="form-group">
                        <label for="MQ_PCOS">Precio Coste:</label>
                        <input type="number" id="MQ_PCOS" step="0.01" name="MQ_PCOS" min="0" max="100"  class="form-control" value="{{ old('MQ_PCOS') }}" readonly="readonly">
                    </div>

                </div>

            </div>

            <!-- Pestaña 2 ----------------------------------------------------- -->
            <div id="tab2" class="tab-pane fade" style="padding: 25px">

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">

                    <!-- Cliente -->
                    <div class="form-group">
                        <label for="CL_DENO">Cliente:</label>
                        <input type="hidden" id="MQ_CCL" name="MQ_CCL"  class="form-control" value="{{ old('MQ_CCL') }}">
                        <input type="text" aria-labelledby="MQ_CCL" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                        <button type="button" aria-labelledby="MQ_CCL" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="MQ_CCL" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-maquinas" data-clave-ajena="MQ_CCL">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="MQ_CCL" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Población Cliente -->
                    <div class="form-group">
                        <label for="CL_POB">Población Cliente:</label>
                        <input type="text" id="CL_POB" name="CL_POB"  class="form-control" value="{{ old('CL_POB') }}">
                    </div>

                    <!-- Teléfono Cliente -->
                    <div class="form-group">
                        <label for="CL_TEL">Teléfono Cliente:</label>
                        <input type="text" id="CL_TEL" name="CL_TEL"  class="form-control" value="{{ old('CL_TEL') }}">
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">

                    <!-- Fecha Venta -->
                    <div class="form-group">
                        <label for="MQ_FV">Fecha Venta:</label>
                        <div class="span5 col-md-5 calendario">
                            <input type="text" id="MQ_FV" name="MQ_FV"  class="form-control" value="{{ old('MQ_FV') }}">
                        </div>
                    </div>

                    <!-- Albarán de Venta -->
                    <div class="form-group">
                        <label for="MQ_ALV">Albarán de Venta:</label>
                        <input type="text" id="MQ_ALV" name="MQ_ALV"  class="form-control" value="{{ old('MQ_ALV') }}" readonly="readonly">
                    </div>

                    <!-- Precio Venta -->
                    <div class="form-group">
                        <label for="MQ_PVEN">Precio Venta:</label>
                        <input type="number" id="MQ_PVEN" step="0.01" name="MQ_PVEN" min="0" max="100"  class="form-control" value="{{ old('MQ_PVEN') }}" readonly="readonly">
                    </div>

                </div>

            </div>

        </div>
        <input type="hidden" data-entidad="maquinas" data-campos="id,MQ_CDA,AR_DENO,MQ_DES,MQ_GAR,MQ_REF,MQ_CDP,PR_DENO,MQ_FCO,MQ_ALC,MQ_PCOS,MQ_CCL,CL_DENO,CL_POB,CL_TEL,MQ_FV,MQ_ALV,MQ_PVEN" data-campos-boleanos="" data-campos-select="MQ_VDO,MQ_ES" data-campos-grid="" data-campos-textarea="MQ_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MQ_CDA,AR_DENO">
        <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MQ_CDP,PR_DENO">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|MQ_CCL,CL_DENO,CL_POB,CL_TEL">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-maquinas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="maquinas" data-campos-mostrar="id,MQ_CDA,MQ_NAR,MQ_DES,MQ_CLIEN,MQ_FV" data-campos-cabecera="NºSerie, Artículo, Nombre Artículo, Descripción, Nombre Cliente, Fecha Venta">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="maquinas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="maquinas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line8_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de maquinas -->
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
        sessionStorage.entidad = 'maquinas';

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
        //console.log((sessionStorage);
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'maquinas') {

            datos = JSON.parse(sessionStorage.formulario_obj);
            //console.log((datos);
            entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, entidad);
        }

        ////////////////////////////////////////////////////////////////////////
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-maquinas').attr('action', '/' + sessionStorage.accion + '_en_maquinas');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
