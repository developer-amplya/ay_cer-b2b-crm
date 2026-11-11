@extends('layouts.marco')

@section('content')

@include('layouts.archivos_menu')

<div class="container">
    <br>
    <!-- Formulario de forma de pago -->
    <form action="/insertar_fpago" method="POST" class="form-horizontal" id="form-fpago">

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
        @if (session()->has('flash_notification.message'))
        <div class="alert alert-{{ session('flash_notification.level') }}">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>

            {!! session('flash_notification.message') !!}
        </div>
        @endif

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label>Código:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}">
            </div>

            <!-- Nombre  -->
            <div class="form-group">
                <label>Denominación:</label>
                <input type="text" id="FP_DENO" name="FP_DENO"  class="form-control" value="{{ old('FP_DENO') }}" required>
            </div>

            <!-- Num Vencimientos  -->
            <div class="form-group">
                <label>Nº de Vencimientos:</label>
                <input type="number" min="0" id="FP_NVT" name="FP_NVT"  class="form-control" value="{{ old('FP_NVT') }}">
            </div>

            <!-- A Cartera  -->
            <div class="form-group">
                <label>A Cartera?:</label>               
                <select id="FP_CART" name="FP_CART" class="form-control" required>
                    <option value="">Seleccione una opción</option>
                    <option value="S" {{ (old("FP_CART") == "S" ? "selected":"") }}>S</option>
                    <option value="N" {{ (old("FP_CART") == "N" ? "selected":"") }}>N</option>
                </select>
            </div>

            <!-- Tipo  -->
            <div class="form-group">
                <label>Tipo:</label>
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

            <!-- Días  -->
            <div class="form-group"> 
                <input type="text" id="FP_DIAS" name="FP_DIAS"  class="form-control" value="">
                <div id="tabla_fp_dias" class="table-editable" data-campo-rel="FP_DIAS">
                    <span class="table-add glyphicon glyphicon-plus" data-tabla="tabla_fp_dias"></span>
                    <table class="table">
                        <tr>
                            <th>Días</th>
                            <th></th>
                        </tr>
                        <tr>
                            <td contenteditable="true"></td>
                            <td>
                                <span class="table-remove glyphicon glyphicon-remove"></span>
                            </td>
                        </tr>
                        <!-- This is our clonable table line -->
                        <tr class="hide">
                            <td contenteditable="true"></td>
                            <td>
                                <span class="table-remove glyphicon glyphicon-remove"></span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>



        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="borrar-fpago" class="btn btn-custom btn-custom-red" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="buscar-btn" class="btn btn-custom btn-custom-blue" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="nuevo-btn" class="btn btn-custom btn-custom-blue" data-entidad="fpago">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="button" id="guardar-btn" class="btn btn-custom btn-custom-blue" data-entidad="fpago">
                <i class="glyphicon glyphicon-save"></i> Guardar
            </button>

        </div>

        <input type="hidden" data-entidad="fpago" data-campos="id,FP_DENO,FP_NVT" data-campos-boleanos="" data-campos-select="" data-campos-tabla="" >

    </form>
    <!-- Fin del formulario de forma de pago -->

</div>

@include('layouts.formulario_busqueda')

@endsection