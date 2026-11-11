@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.utilidades_menu')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">Utilidades <span class="glyphicon glyphicon-menu-right"></span> Histórico E-mails enviados</h2>

    <br>
    <!-- Formulario de hmail -->
    <form method="POST" class="form-horizontal" id="form-hmail" data-entidad="hmail" onsubmit="guardarForm()">

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a class="borrar-hmail btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="hmail" data-campos-mostrar="id,HM_FEC,HM_HOR,HM_USU,HM_DE,HM_ASU" data-campos-cabecera="Código, Fecha Envío, Hora, Usuario, Enviado por, Asunto E-mail">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="hmail">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="hmail">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_4">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="id">Nº Email:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Usuario -->
            <div class="form-group">
                <label for="HM_USU">Usuario:</label>
                <input type="text" id="HM_USU" name="HM_USU"  class="form-control" value="{{ old('HM_USU') ? old('HM_USU') : Auth::user()->nombre }}" readonly="readonly">
            </div>

            <!-- Entidad -->
            <div class="form-group">
                <label for="HM_ENT">Entidad:</label>
                <input type="text" id="HM_ENT" name="HM_ENT"  class="form-control" value="{{ old('HM_ENT') }}" readonly="readonly">
            </div>

            <!-- Código Documento -->
            <div class="form-group">
                <label for="HM_IDX">Código Documento:</label>
                <input type="text" id="HM_IDX" name="HM_IDX"  class="form-control" value="{{ old('HM_IDX') }}" readonly="readonly">
            </div>

            <!-- Fecha Envío -->
            <div class="form-group">
                <label for="HM_FEC">Fecha Envío:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="HM_FEC" name="HM_FEC"  class="form-control" value="{{ old('HM_FEC') }}">
                </div>
            </div>


            <div class="form-group">
                <label for="id_email">Destinatarios de E-mail</label>
                <input type="hidden" id="HM_A_" name="HM_A_"  class="form-control" value="{{ old('HM_A_') }}">
                <input type="hidden" id="HM_A" name="HM_A"  class="form-control" value="{{ old('HM_A') }}" data-tabla="tabla_hm_a">
                <table class="table" id="form_hm_a">
                    <tbody>
                        <tr data-tipo=form>
                            <td><input type="email" aria-labelledby="form_hm_a" id="id_email" value="" placeholder="Correo Electrónico" data-requerido="required"></td>
                            <td><input type="text" aria-labelledby="form_hm_a" id="id_nombre" value="" placeholder="Nombre Destinatario">
                            <td><button type="button" aria-labelledby="form_hm_a" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_hm_a" data-tabla="tabla_hm_a"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button type="button" aria-labelledby="form_hm_a" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_hm_a" data-tabla="tabla_hm_a"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_hm_a" class="datagrid"  data-form="form_hm_a" data-campo-rel="HM_A" data-cols-nograbables="" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>Correo Electrónico</th>
                            <th>Nombre Destinatario</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Centro -->
        <div class="entity-form-center col-sm-1">
        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-5">

            <!-- Hora Envío -->
            <div class="form-group">
                <label for="HM_HOR">Hora Envío:</label>
                <input type="text" id="HM_HOR" name="HM_HOR"  class="form-control" value="{{ old('HM_HOR') }}">
            </div>

            <!-- Enviado por  -->
            <div class="form-group">
                <label for="HM_DE">Enviado Por:</label>
                <input type="text" id="HM_DE" name="HM_DE"  class="form-control" value="{{ old('HM_DE') }}">
            </div>

            <!-- Asunto E-mail  -->
            <div class="form-group">
                <label for="HM_ASU">Asunto E-mail:</label>
                <input type="text" id="HM_ASU" name="HM_ASU"  class="form-control" value="{{ old('HM_ASU') }}">
            </div>

            <!-- Observaciones -->
            <div class="form-group">
                <label for="HM_TXT">Observaciones:</label>
                <textarea id="HM_TXT" name="HM_TXT" class="col-sm-9" rows="3">{{ old('HM_TXT') }}</textarea>
            </div>

            <br>
            <div class="form-group">
                <label for="id_nomadj">Adjuntos</label>
                <input type="hidden" id="HM_ADJ_" name="HM_ADJ_"  class="form-control" value="{{ old('HM_ADJ_') }}">
                <input type="hidden" id="HM_ADJ" name="HM_ADJ"  class="form-control" value="{{ old('HM_ADJ') }}" data-tabla="tabla_hm_adj">
                <table class="table" id="form_hm_adj">
                    <tbody>
                        <tr data-tipo=form>
                            <td><input type="text" aria-labelledby="form_hm_adj" id="id_nomadj" value="" placeholder="Adjunto" data-requerido="required">
                            <td><button type="button" aria-labelledby="form_hm_adj" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_hm_adj" data-tabla="tabla_hm_adj"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button type="button" aria-labelledby="form_hm_adj" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_hm_adj" data-tabla="tabla_hm_adj"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_hm_adj" class="datagrid"  data-form="form_hm_adj" data-campo-rel="HM_ADJ" data-cols-nograbables="" data-cols-novisibles="">
                    <thead>
                        <tr>
                            <th>Adjunto</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>

        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-hmail btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="hmail" data-campos-mostrar="id,HM_FEC,HM_HOR,HM_USU,HM_DE,HM_ASU" data-campos-cabecera="Código, Fecha Envío, Hora, Usuario, Enviado por, Asunto E-mail">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="hmail">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="hmail">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line9_4">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <input type="hidden" data-entidad="hmail" data-campos="id,HM_USU,HM_ENT,HM_IDX,HM_FEC,HM_HOR,HM_DE,HM_ASU" data-campos-boleanos="" data-campos-select="" data-campos-grid="HM_A,HM_ADJ" data-campos-textarea="HM_TXT" data-campos-ajenas="">


    </form>
    <!-- Fin del formulario de hmail -->

</div>
<script>
    $(document).ready(function () {
        // establecemos la entidad activa
        sessionStorage.entidad = 'hmail';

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
        $('#form-hmail').attr('action', '/' + sessionStorage.accion + '_en_hmail');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
