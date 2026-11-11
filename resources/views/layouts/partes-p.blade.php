@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.produccion_menu')

<div class="container">
    <!-- Encabezado de página -->
    <h2 class="page-title">S.A.T & Producción <span class="glyphicon glyphicon-menu-right"></span> Partes de Producción</h2>

    <br>
    <!-- Formulario de partes-p -->
    <form method="POST" class="form-horizontal" id="form-partes-p" data-entidad="partes-p" onsubmit="guardarForm()">

        <!-- Este include muestra los errores de validación a nivel de servidor -->
        @include('errors.errors')

        <!-- Aquí se mostrarán los mensajes flash -->
		@include('errors.errors-and-messages')

        <!-- Token para prevenir el cross-site request forgery o falsificación
        de petición en sitios cruzados -->
        {{ csrf_field() }}

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a class="borrar-partes-p btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="partes-p" data-campos-mostrar="id,PX_FEC,PX_ALM,PX_ALMP,PX_TTT" data-campos-cabecera="Código, Fec/Parte, Alm Destino, Alm Producción, Total Coste">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="partes-p">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="partes-p">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line8_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <!-- Izquierda -->
        <div class="entity-form-left col-sm-6">

            <!-- Código -->
            <div class="form-group">
                <label for="id">Código:</label>
                <input type="text" id="id" name="id"  class="form-control" value="{{ old('id') }}" readonly="readonly">
            </div>

            <!-- Fecha -->
            <div class="form-group">
                <label for="PX_FEC"><span class="asterisco">(*)</span> Fecha:</label>
                <div class="span5 col-md-5 calendario">
                    <input type="text" id="PX_FEC" name="PX_FEC"  class="form-control" value="{{ old('PX_FEC') }}" required="required">
                </div>
            </div>

            <!-- Pedido Por  -->
            <div class="form-group">
                <label for="PX_PDP">Pedido Por:</label>
                <input type="text" id="PX_PDP" name="PX_PDP"  class="form-control" value="{{ old('PX_PDP') }}">
            </div>

            <!-- Aplicado? -->
            <div class="form-group">
                <label for="PX_APL">Aplicado?:</label>
                <select id="PX_APL" name="PX_APL" class="form-control">
                    <option value="">Seleccione una opción</option>
                    <option value="S" {{ (old("PX_APL") == "S" ? "selected":"") }}>S - Sí</option>
                    <option value="N" {{ (old("PX_APL") == "N" ? "selected":"") }}>N - No</option>
                </select>
            </div>

        </div>

        <!-- Derecha -->
        <div class="entity-form-right col-sm-6">

            <!-- Fecha Aplicación -->
            <div class="form-group">
                <label for="PX_FAPL">Fecha Aplicación:</label>
                <input type="text" id="PX_FAPL" name="PX_FAPL"  class="form-control" value="{{ old('PX_FAPL') }}" readonly="readonly">
            </div>

            <!-- Almacén Destino -->
            <div class="form-group">
                <label for="AM_DENO"><span class="asterisco">(*)</span> Almacén Destino:</label>
                <input type="hidden" id="PX_ALM" name="PX_ALM"  class="form-control" value="{{ old('PX_ALM') }}">
                <input type="text" aria-labelledby="PX_ALM" required="required" name="AM_DENO"  id="AM_DENO"  class="form-control" value="{{ old('AM_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PX_ALM" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PX_ALM" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-partes-p" data-clave-ajena="PX_ALM">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PX_ALM" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenes">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Almacén Producción -->
            <div class="form-group">
                <label for="PX_ALMP_DENO"><span class="asterisco">(*)</span> Almacén Producción:</label>
                <input type="hidden" id="PX_ALMP" name="PX_ALMP"  class="form-control" value="{{ old('PX_ALMP') }}">
                <input type="text" aria-labelledby="PX_ALMP" required="required" name="PX_ALMP_DENO"  id="PX_ALMP_DENO"  class="form-control" value="{{ old('PX_ALMP_DENO') }}" readonly="readonly">
                <button type="button" aria-labelledby="PX_ALMP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="almacenes" data-entidad-e="almacenesp" data-campos-mostrar="id,AM_DENO" data-campos-cabecera="Almacén, Nombre Almacén" data-campos-clave-ajena="">
                    <i class="glyphicon glyphicon-search"></i>
                </button>
                <button type="button" aria-labelledby="PX_ALMP" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="almacenes" data-formulario="form-partes-p" data-clave-ajena="PX_ALMP">
                    <i class="glyphicon glyphicon-plus-sign"></i>
                </button>
                <button type="button" aria-labelledby="PX_ALMP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="almacenesp">
                    <i class="glyphicon glyphicon-minus-sign"></i>
                </button>
            </div>

            <!-- Observaciones -->
            <div class="form-group">
                <label for="PX_OBS">Observaciones:</label>
                <textarea id="PX_OBS" name="PX_OBS" class="col-sm-11" rows="2">{{ old('PX_OBS') }}</textarea>
            </div>

        </div>

        <div class="entity-form-left col-sm-12">
            <!-- Artículos Terminados -->
            <div class="form-group">
                <label for="id_codar">Artículos Terminados:</label>
                <input type="hidden" id="PX_LND_" name="PX_LND_"  class="form-control" value="{{ old('PX_LND_') }}">
                <input type="hidden" id="PX_LND" name="PX_LND"  class="form-control" value="{{ old('PX_LND') }}" data-tabla="tabla_px_lnd">
                <table class="table" id="form_px_lnd">
                    <tbody><tr data-tipo=form>
                            <td><input aria-labelledby="form_px_lnd" type="text" id="id_codar" value="" placeholder="Código" data-requerido="required" readonly="readonly"></td>
                            <td><button aria-labelledby="form_px_lnd" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-entidad-e="ar_termi" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </td>
                            <td><input aria-labelledby="form_px_lnd" type="text" id="id_denoar" value="" placeholder="Denominación Artículo" readonly="readonly"></td>
                            <td><input aria-labelledby="form_px_lnd" type="number" id="id_uds" value="" step="0.001" placeholder="Unidades" data-requerido="required"></td>
                            <td><input aria-labelledby="form_px_lnd" type="hidden" id="id_notas" value=""></td>
                            <td><input aria-labelledby="form_px_lnd" type="hidden" id="id_comod" value=""></td>
                            <td><input aria-labelledby="form_px_lnd" type="number" id="id_termin" value="" step="0.001" placeholder="Terminadas" data-requerido="required"></td>
                            <td><button aria-labelledby="form_px_lnd" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_px_lnd" data-tabla="tabla_px_lnd"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button aria-labelledby="form_px_lnd" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_px_lnd" data-tabla="tabla_px_lnd"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_px_lnd" class="datagrid"  data-form="form_px_lnd" data-campo-rel="PX_LND" data-cols-nograbables="1" data-cols-novisibles="3,4">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Denominación Artículo</th>
                            <th>Unidades</th>
                            <th>Notas</th>
                            <th>Comodín</th>
                            <th>Terminadas</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>

            <!-- Artículos Materia Prima -->
            <div class="form-group">
                <label for="id_codarpx">Artículos Materia Prima:</label>
                <input type="hidden" id="PX_LNA_" name="PX_LNA_"  class="form-control" value="{{ old('PX_LNA_') }}">
                <input type="hidden" id="PX_LNA" name="PX_LNA"  class="form-control" value="{{ old('PX_LNA') }}" data-tabla="tabla_px_lna">
                <table class="table" id="form_px_lna">
                    <tbody><tr data-tipo=form>
                            <td><input aria-labelledby="form_px_lnd" type="text" id="id_codarpx" value="" placeholder="Código" data-requerido="required" readonly="readonly"></td>
                            <td><button aria-labelledby="form_px_lnd" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-entidad-e="ar_mat" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                    <i class="glyphicon glyphicon-search"></i>
                                </button>
                            </td>
                            <td><input aria-labelledby="form_px_lnd" type="text" id="id_denoarpx" value="" placeholder="Denominación Artículo" readonly="readonly"></td>
                            <td><input aria-labelledby="form_px_lnd" type="number" id="id_udspx" value="" step="0.001" placeholder="Unidades" data-requerido="required" onblur="calculaValor()"></td>
                            <td><input aria-labelledby="form_px_lnd" type="number" id="id_pcostepx" value="" step="any" placeholder="P.Coste" readonly="readonly"></td>
                            <td><input aria-labelledby="form_px_lnd" type="number" id="id_valorpx" value="" step="any" placeholder="Valor" readonly="readonly"></td>
                            <td><input aria-labelledby="form_px_lnd" type="hidden" id="id_notaspx" value=""></td>
                            <td><button aria-labelledby="form_px_lna" type="button" class="in-form-btn datagrid-add total-partep" data-form="form_px_lna" data-tabla="tabla_px_lna"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                            <td><button aria-labelledby="form_px_lna" type="button" class="in-form-btn datagrid-rem total-partep" data-form="form_px_lna" data-tabla="tabla_px_lna"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                        </tr>
                    </tbody>
                </table>

                <table id="tabla_px_lna" class="datagrid"  data-form="form_px_lna" data-campo-rel="PX_LNA" data-cols-nograbables="1,4" data-cols-novisibles="5" data-cols-calculadas="4">
                    <thead>
                        <tr>
                            <th>CdAr</th>
                            <th>Denominación Artículo</th>
                            <th>Unidades</th>
                            <th>P.Coste</th>
                            <th data-formula="c[2]*c[3]">Valor</th>
                            <th>Notas</th>
                        </tr>
                    </thead>

                    <tbody class="tbody-grids">
                    </tbody>
                </table>
            </div>

        </div>

        <div class="entity-form-left col-sm-9"></div>
        <div class="entity-form-right col-sm-3">
            <!-- Total  -->
            <div class="form-group">
                <label for="PX_TTT">Total:</label>
                <input type="text" id="PX_TTT" name="PX_TTT"  class="form-control" value="{{ old('PX_TTT') }}" readonly="readonly">
            </div>
        </div>

        <div class="buttons-area clearfix">

            <!-- borrar -->
            <a id="teclado-borrar" class="borrar-partes-p btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                <i class="glyphicon glyphicon-trash"></i> Borrar
            </a>

            <!-- buscar -->
            <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="partes-p" data-campos-mostrar="id,PX_FEC,PX_ALM,PX_ALMP,PX_TTT" data-campos-cabecera="Código, Fec/Parte, Alm Destino, Alm Producción, Total Coste">
                <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </button>

            <!-- nuevo -->
            <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="partes-p">
                <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
            </button>

            <!-- guardar -->
            <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="partes-p">
                <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
            </button>

            <!-- Ayuda del formulario -->
            <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line8_3">
                <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
            </a>

        </div>

        <input type="hidden" data-entidad="partes-p" data-campos="id,PX_FEC,PX_PDP,PX_ALM,AM_DENO,PX_ALMP,PX_ALMP_DENO,PX_FAPL,PX_TTT" data-campos-boleanos="" data-campos-select="PX_APL" data-campos-grid="PX_LND,PX_LNA" data-campos-textarea="PX_OBS" data-campos-ajenas="">
        <input type="hidden" data-entidad="almacenes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PX_ALM,AM_DENO">
        <input type="hidden" data-entidad="almacenesp" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PX_ALMP,AM_DENO|PX_ALMP_DENO">
        <input type="hidden" data-entidad="ar_termi" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_codar,AR_DENO|id_denoar">
        <input type="hidden" data-entidad="ar_mat" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_codarpx,AR_DENO|id_denoarpx,AR_PCO|id_pcostepx">

    </form>
    <!-- Fin del formulario de partes-p -->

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
        sessionStorage.entidad = 'partes-p';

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
        $('#form-partes-p').attr('action', '/' + sessionStorage.accion + '_en_partes-p');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
