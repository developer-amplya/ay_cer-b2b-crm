@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.crm_menu')

<div class="container" id="bodyContent">
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Visitas</h2>

    <br>
    <!-- Formulario de visitas -->
    <form method="POST" class="form-horizontal" id="form-visitas" data-entidad="visitas" onsubmit="guardarForm()">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a class="borrar-visitas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="visitas" data-campos-mostrar="id,VI_TIPC,VI_CCL,CL_DENO,VI_FEC,VI_HORA" data-campos-cabecera="Visita, Tipo, Cliente, Nombre Cliente, Fecha, Hora">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="visitas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line7_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>
        </div>

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <div id="alert_visitas" class="alert"></div>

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
                <label for="VI_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="VI_FEC" name="VI_FEC"  class="form-control" value="{{ old('VI_FEC') }}" required="required">
                </div>
            </div>

            <!-- Hora -->
            <div class="form-group">
                <label for="VI_HORA"><span class="asterisco">(*)</span> Hora:</label>
                <input type="text" id="VI_HORA" name="VI_HORA"  class="form-control" value="{{ old('VI_HORA') }}" required="required">
            </div>

            <!-- Acción Comercial -->
            <div class="form-group">
                <label for="AX_DENO"><span class="asterisco">(*)</span> Acción Comercial:</label>
                <input type="hidden" id="VI_TPAC" name="VI_TPAC"  class="form-control" value="{{ old('VI_TPAC') }}">
                <input type="text" aria-labelledby="VI_TPAC" required="required" name="AX_DENO"  id="AX_DENO"  class="form-control" value="{{ old('AX_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="VI_TPAC" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fcli_acs" data-campos-mostrar="id,AX_DENO" data-campos-cabecera="Código, Denominación" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="VI_TPAC" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fcli_acs" data-formulario="form-visitas" data-clave-ajena="VI_TPAC">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="VI_TPAC" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fcli_acs">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Estado -->
            <div class="form-group">
                <label for="VI_EST"><span class="asterisco">(*)</span> Estado:</label>
                <select id="VI_EST" name="VI_EST" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    <option value="P" {{ (old("VI_EST") == "P" ? "selected":"") }}>P - Pendiente</option>
                    <option value="R" {{ (old("VI_EST") == "R" ? "selected":"") }}>R - Resuelta</option>
                    <option value="A" {{ (old("VI_EST") == "A" ? "selected":"") }}>A - Archivada</option>
                </select>
            </div>

            <!-- Fecha Resolución -->
            <div class="form-group">
                <label for="VI_FRES">Fecha Resolución:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="VI_FRES" name="VI_FRES"  class="form-control" value="{{ old('VI_FRES') }}">
                </div>
            </div>

            <!-- Visitado -->
            <div class="form-group">
                <label for="VI_VISI">¿Visitado?:</label>
                <select id="VI_VISI" name="VI_VISI" class="form-control">
                    <option value="">Seleccione una opción</option>
                    <option value="1" {{ (old("VI_VISI") == "1" ? "selected":"") }}>S - Sí Visitado</option>
                    <option value="0" {{ (old("VI_VISI") == "0" ? "selected":"") }}>N - No Visitado</option>
                </select>
            </div>

            <!-- Persona de Contacto -->
            <div class="form-group">
                <label for="VI_PCON">Persona de Contacto:</label>
                <input type="text" id="VI_PCON" name="VI_PCON"  class="form-control" value="{{ old('VI_PCON') }}">
            </div>

            <!-- Cliente -->
            <div class="form-group">
                <label for="CL_DENO">Cliente:</label>
                <input type="hidden" id="VI_CCL" name="VI_CCL"  class="form-control" value="{{ old('VI_CCL') }}">
                <input type="text" aria-labelledby="VI_CCL" name="CL_DENO"  id="CL_DENO"  class="form-control" value="{{ old('CL_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="VI_CCL" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="VI_CCL" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="clientes" data-formulario="form-visitas" data-clave-ajena="VI_CCL">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="VI_CCL" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="clientes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Tipo  -->
            <div class="form-group">
                <label for="CL_TIPO">Tipo:</label>
                <input type="text" id="CL_TIPO" name="CL_TIPO"  class="form-control" value="{{ old('CL_TIPO') }}" readonly="readonly">
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Usuario -->
             <div class="form-group">
                <label for="VI_USU">Usuario:</label>
                <input type="text" id="VI_USU" name="VI_USU"  class="form-control" value="{{ old('VI_USU') ? old('VI_USU') : Auth::user()->nombre }}" readonly="readonly">
            </div>

            <!-- Vendedor -->
            <div class="form-group">
                <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                <input type="hidden" id="VI_VD" name="VI_VD"  class="form-control" value="{{ old('VI_VD') }}">
                <input type="text" aria-labelledby="VI_VD" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="VI_VD" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="VI_VD" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-visitas" data-clave-ajena="VI_VD">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="VI_VD" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Hora Real -->
            <div class="form-group">
                <label for="VI_HORAR">Hora Real:</label>
                <input type="text" id="VI_HORAR" name="VI_HORAR"  class="form-control" value="{{ old('VI_HORAR') }}">
            </div>

            <!-- Horas -->
            <div class="form-group">
                <label for="VI_HORAS">Horas:</label>
                <input type="number" id="VI_HORAS" step="0.01" name="VI_HORAS"  class="form-control" value="{{ old('VI_HORAS') }}">
            </div>

            <!-- Kms -->
            <div class="form-group">
                <label for="VI_KMS">Kms:</label>
                <input type="number" id="VI_KMS" step="1" name="VI_KMS"  class="form-control" value="{{ old('VI_KMS') }}">
            </div>

            <!-- Dietas -->
            <div class="form-group">
                <label for="VI_DIETAS">Dietas:</label>
                <input type="number" id="VI_DIETAS" step="0.01" name="VI_DIETAS"  class="form-control" value="{{ old('VI_DIETAS') }}">
            </div>

            <!-- Descripción Tarea Realizada -->
            <div class="form-group">
                <label for="VI_TAREA">Descripción Tarea Realizada:</label>
                <textarea id="VI_TAREA" name="VI_TAREA" class="col-sm-9" rows="5">{{ old('VI_TAREA') }}</textarea>
            </div>

            <!-- Resultado Observaciones -->
            <div class="form-group">
                <label for="VI_OBS">Resultado Observaciones:</label>
                <textarea id="VI_OBS" name="VI_OBS" class="col-sm-9" rows="5">{{ old('VI_OBS') }}</textarea>
            </div>

        </div>

        <input type="hidden" data-entidad="visitas" data-campos="id,VI_FEC,VI_HORA,VI_TPAC,AX_DENO,VI_FRES,VI_PCON,VI_USU,VI_CCL,CL_DENO,CL_TIPO,VI_VD,VD_DENO,VI_HORAR,VI_HORAS,VI_KMS,VI_DIETAS" data-campos-boleanos="" data-campos-select="VI_EST,VI_VISI" data-campos-grid="" data-campos-textarea="VI_TAREA,VI_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="clientes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_CCL,CL_DENO,CL_TIPO">
        <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_VD,VD_DENO">
        <input type="hidden" data-entidad="fcli_acs" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|VI_TPAC,AX_DENO">

        <div class="buttons-area clearfix">
            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-visitas btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="visitas" data-campos-mostrar="id,VI_TIPC,VI_CCL,CL_DENO,VI_FEC,VI_HORA" data-campos-cabecera="Visita, Tipo, Cliente, Nombre Cliente, Fecha, Hora">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="visitas">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="visitas">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line7_2">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

    </form>
    <!-- Fin del formulario de visitas -->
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
        sessionStorage.entidad = 'visitas';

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
        console.log("entro");
        ////////////////////////////////////////////////////////////////////////
        // se carga la página tras haber hecho clic en el botón "volver" de una
        //  vista de edición--> Main()
        //NOTA: registro_activo_empleados ha sido sustituido por registro_activo. REVISAR
        if (sessionStorage.registro_activo && sessionStorage.origen === 'visitas') {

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
        $('#form-visitas').attr('action', '/' + sessionStorage.accion + '_en_visitas');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
        if (sessionStorage.accion === 'inicio') {
            console.log("voy por inicio");
            id = "{{ $valor_inicial ?? 1 }}";
            obtenerUnRegistro(id,sessionStorage.entidad);
        }
    });

</script>
@push('scripts')
<script>
    $(document).ready(function() {
        if (sessionStorage.datos_nueva_visita) {
            var heredados = JSON.parse(sessionStorage.datos_nueva_visita);
            
            $('#V_FEC').val(heredados.V_FEC);
            $('#V_HOR').val(heredados.V_HOR);
            $('#V_TPV').val(heredados.V_TPV);
            $('#V_TPV_DENO').val(heredados.V_TPV_DENO);
            $('#V_CCL').val(heredados.V_CCL);
            
            sessionStorage.removeItem('datos_nueva_visita');
        }
    });
</script>
@endpush

@include('layouts.formulario_busqueda')

@endsection
