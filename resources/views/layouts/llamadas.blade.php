@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.crm_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">CRM <span class="glyphicon glyphicon-menu-right"></span> Llamadas</h2>

    <br>
    <!-- Formulario de llamadas -->
    <form method="POST" class="form-horizontal" id="form-llamadas" data-entidad="llamadas" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-llamadas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="llamadas" data-campos-mostrar="id,LL_NMCL,LL_FEC,LL_HOR,LL_RES" data-campos-cabecera="Código, Cliente, Fecha, Hora, Resuelto?">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="llamadas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="llamadas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line7_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_llamadas" class="alert"></div>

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

            <!-- Cliente -->
            <div class="form-group">
                <label for="CL_DENO"><span class="asterisco">(*)</span> Cliente:</label>
                <input type="hidden" id="LL_CCL" name="LL_CCL"  class="form-control" value="{{ old('LL_CCL') }}">
                <input type="text" aria-labelledby="LL_CCL" required="required" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="LL_CCL" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="LL_CCL" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-llamadas" data-clave-ajena="LL_CCL">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="LL_CCL" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Población -->
            <div class="form-group">
                <label for="CL_POB">Población:</label>
                <input type="text" id="CL_POB" name="CL_POB"  class="form-control" value="{{ old('CL_POB') }}" readonly="readonly">
            </div>

            <!-- Teléfono -->
            <div class="form-group">
                <label for="CL_TEL">Teléfono:</label>
                <input type="text" id="CL_TEL" name="CL_TEL"  class="form-control" value="{{ old('CL_TEL') }}" readonly="readonly">
            </div>

            <!-- Fecha -->
            <div class="form-group">
                <label for="LL_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="LL_FEC" name="LL_FEC"  class="form-control" value="{{ old('LL_FEC') }}" required="required">
                </div>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Hora -->
            <div class="form-group">
                <label for="LL_HOR">Hora:</label>
                <input type="text" id="LL_HOR" name="LL_HOR"  class="form-control" value="{{ old('LL_HOR') }}">
            </div>

            <!-- Vendedor -->
            <div class="form-group">
                <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                <input type="hidden" id="LL_VD" name="LL_VD"  class="form-control" value="{{ old('LL_VD') }}">
                <input type="text" aria-labelledby="LL_VD" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="LL_VD" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="LL_VD" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-llamadas" data-clave-ajena="LL_VD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="LL_VD" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Observaciones -->
            <div class="form-group">
                <label for="LL_INC">Observaciones:</label>
                <textarea id="LL_INC" name="LL_INC" class="col-sm-9" rows="2">{{ old('LL_INC') }}</textarea>
            </div>

            <!-- Resuelto -->
            <div class="form-group">
                <label for="LL_RES"><span class="asterisco">(*)</span> ¿Resuelto?:</label>
                <select id="LL_RES" name="LL_RES" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="S" {{ (old("LL_RES") == "S" ? "selected":"") }}>S - Sí Resuelto</option>
                    <option value="N" {{ (old("LL_RES") == "N" ? "selected":"") }}>N - No Resuelto</option>
                </select>
            </div>

        </div>

        <input type="hidden" data-entidad="llamadas" data-campos="id,LL_CCL,CL_DENO,CL_POB,CL_TEL,LL_FEC,LL_HOR,LL_VD,VD_DENO" data-campos-boleanos="" data-campos-select="LL_RES" data-campos-grid="" data-campos-textarea="LL_INC" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|LL_CCL,CL_DENO,CL_POB,CL_TEL">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|LL_VD,VD_DENO">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-llamadas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="llamadas" data-campos-mostrar="id,LL_NMCL,LL_FEC,LL_HOR,LL_RES" data-campos-cabecera="Código, Cliente, Fecha, Hora, Resuelto?">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="llamadas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="llamadas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line7_1">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de llamadas -->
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
        sessionStorage.entidad = 'llamadas';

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
        if (sessionStorage.registro_activo && sessionStorage.origen === 'llamadas') {

            datos = JSON.parse(sessionStorage.registro_activo);
            //console.log((datos);
            entidad = sessionStorage.entidad;
            sessionStorage.removeItem('origen');
            sessionStorage.accion = 'actualizar';
            escribirDatos(datos, entidad);
        }

        ////////////////////////////////////////////////////////////////////////
        // se establece el 'action' del formulario en función del valor de
        // 'accion' en sessionStorage
        $('#form-llamadas').attr('action', '/' + sessionStorage.accion + '_en_llamadas');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
