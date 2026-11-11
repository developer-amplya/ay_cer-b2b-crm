@extends('layouts.marco')

@section('content')

@include('layouts.archivos_menu')

<div class="container">
    <br>
    <!-- Formulario de grupos -->
    <form action="/insertar_grupos" method="POST" class="form-horizontal" id="form-grupos">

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
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly >
            </div>

            <!-- Nombre  -->
            <div class="form-group">
                <label>Denominación:</label>
                <input type="text" id="FM_DENO" name="FM_DENO"  class="form-control" value="{{ old('FM_DENO') }}" required>
            </div>
            
             <!-- Comercio electrónico  -->
            <div class="form-group">
                <label>¿Comercio Electrónico?:</label>
                <div class="input-box">
                    <input type="radio" name="FM_CME" value="1" {{ old('FM_CME')=="1" ? 'checked='.'"'.'checked'.'"' : '' }} > Sí
                    &nbsp;&nbsp;&nbsp;
                    <input type="radio" name="FM_CME" value="0" {{ old('FM_CME')=="0" ? 'checked='.'"'.'checked'.'"' : '' }} > No
                </div>
            </div>
             
             
                <!-- Derecha -->
            <div class="entity-form-right col-sm-6">
                
            </div>

        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="borrar-grupos" class="btn btn-custom btn-custom-red" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="buscar-btn" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="grupos" data-campos-mostrar="id,FM_DENO">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="nuevo-btn" class="btn btn-custom btn-custom-blue" data-entidad="grupos">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="button" id="guardar-btn" class="btn btn-custom btn-custom-blue" data-entidad="grupos">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

        </div>

        <input type="hidden" data-entidad="grupos" data-campos="id,FM_DENO" data-campos-boleanos="FM_CME" data-campos-select="" data-campos-tabla="" >

    </form>
    <!-- Fin del formulario de grupos -->

</div>

@include('layouts.formulario_busqueda')

@endsection