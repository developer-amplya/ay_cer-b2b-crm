@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.archivos_menu')

<div class="container" id="bodyContent">
    
    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Clientes</h2>
    <br>
    <!-- Formulario de clientes -->
    <form method="POST" class="form-horizontal" id="form-clientes" data-entidad="clientes" onsubmit="guardarForm()">
        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">GENERAL</h3></a></li>
            <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">CONDICIONES</h3></a></li>
            <li><a href="#tab3" data-toggle="tab"><h3 class="titulo-pestanya">PRECIOS</h3></a></li>
            <li><a href="#tab4" data-toggle="tab"><h3 class="titulo-pestanya">DOCUMENTAL</h3></a></li>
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
                    <a class="borrar-clientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="clientes">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  title="Abre una nueva ventana emergente" data-entidad="clientes">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>
                    
                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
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
                        <label for="CL_DENO">Denominación:</label>
                        <input type="text" id="CL_DENO" name="CL_DENO" class="form-control" value="{{ old('CL_DENO') }}">
                    </div>

                    <!-- Nombre Comercial -->
                    <div class="form-group">
                        <label for="CL_NOM">Nombre Comercial:</label>
                        <input type="text" id="CL_NOM" name="CL_NOM"  class="form-control" value="{{ old('CL_NOM') }}">
                    </div>

                    <!-- CIF -->
                    <div class="form-group">
                        <label for="CL_CIF"><abbr title="Código de Identificación Fiscal">CIF</abbr>:</label>
                        <input type="text" id="CL_CIF" name="CL_CIF"  class="form-control" value="{{ old('CL_CIF') }}">
                    </div>

                    <!-- Domicilio -->
                    <div class="form-group">
                        <label for="CL_DOM">Domicilio:</label>
                        <input type="text" id="CL_DOM" name="CL_DOM" class="form-control" value="{{ old('CL_DOM') }}">
                    </div>

                    <!-- Código Postal -->
                    <div class="form-group">
                        <label for="CL_CDP">Código Postal:</label>
                        <input type="text" name="CL_CDP" id="CL_CDP" class="form-control" value="{{ old('CL_CDP') }}" readonly="readonly">
                        <!--<input type="text" name="PO_POB" id="PO_POB" class="form-control" value="" readonly="readonly">-->
                        <button type="button" aria-labelledby="CL_CDP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_CDP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida" data-entidad="postal">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div> 

                    <!-- Población -->
                    <div class="form-group">
                        <label for="CL_POB">Población:</label>
                        <input type="text" id="CL_POB" name="CL_POB"  class="form-control" value="{{ old('CL_POB') }}">
                    </div>

                    <!-- Provincia -->
                    <div class="form-group">
                        <label for="CL_PROV">Provincia:</label>
                        <input type="text" id="CL_PROV" name="CL_PROV"  class="form-control" value="{{ old('CL_PROV') }}">
                    </div>

                    <div class="form-group">
                        <label for="PA_PAIS">País:</label>
                        <input type="hidden" name="CL_CDPA" id="CL_CDPA" class="form-control" value="{{ old('CL_CDPA') }}">
                        <input type="text" aria-labelledby="CL_CDPA" name="PA_PAIS" id="PA_PAIS" class="form-control" value="{{ old('PA_PAIS') }}" readonly="readonly"> 
                        <button type="button" aria-labelledby="CL_CDPA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="paises" data-campos-mostrar="id,PA_PAIS" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre País">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_CDPA" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)" data-entidad="paises" data-formulario="form-clientes" data-clave-ajena="CL_CDPA">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_CDPA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"   data-entidad="paises">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div> 

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">

                    <!-- Teléfonos -->
                    <div class="form-group">
                        <label for="CL_TEL">Teléfonos:</label>
                        <input type="text" id="CL_TEL" name="CL_TEL"  class="form-control" value="{{ old('CL_TEL') }}">
                    </div>

                    <!-- Fax -->
                    <div class="form-group">
                        <label for="CL_FAX">Fax:</label>
                        <input type="text" id="CL_FAX" name="CL_FAX"  class="form-control" value="{{ old('CL_FAX') }}">
                    </div>

                    <!-- Tipo -->
                    <div class="form-group">
                        <label for="CL_TIPO">Tipo:</label>
                        <input type="text" id="CL_TIPO" name="CL_TIPO"  class="form-control" value="{{ old('CL_TIPO') }}" maxlength="1">
                    </div>

                    <!-- Web -->
                    <div class="form-group">
                        <label for="CL_WEB">Web:</label>
                        <input type="text" id="CL_WEB" name="CL_WEB"  class="form-control" value="{{ old('CL_WEB') }}">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="CL_EMA">Email:</label>
                        <input type="email" id="CL_EMA" name="CL_EMA"  class="form-control" value="{{ old('CL_EMA') }}">
                    </div>

                    <!-- Sector -->
                    <!--<div class="form-group">
                        <label>Sector:</label>
                        <input type="text" id="CL_SAC" name="CL_SAC"  class="form-control" value="{{ old('CL_SAC') }}">
                    </div>-->

                    <div class="form-group">
                        <label for="CL_SAC_DENO">Sector:</label>
                        <input type="hidden" name="CL_SAC" id="CL_SAC" class="form-control" value="{{ old('CL_SAC') }}">
                        <input type="text" aria-labelledby="CL_SAC" required="required" name="CL_SAC_DENO" id="CL_SAC_DENO" class="form-control" value="{{ old('CL_SAC_DENO') }}" readonly="readonly"> 
                        <button type="button" aria-labelledby="CL_SAC" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="sectores" data-campos-mostrar="id,SC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_SAC" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="sectores" data-formulario="form-clientes" data-clave-ajena="CL_SAC">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_SAC" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="sectores">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div> 

                    <div class="form-group">
                        <label for="CL_SSA_DENO">Actividad:</label>
                        <input type="hidden" name="CL_SSA" id="CL_SSA" class="form-control" value="{{ old('CL_SSA') }}">
                        <input type="text" aria-labelledby="CL_SSA" required="required" name="CL_SSA_DENO" id="CL_SSA_DENO" class="form-control" value="{{ old('CL_SSA_DENO') }}" readonly="readonly"> 
                        <button type="button" aria-labelledby="CL_SSA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="sectores" data-entidad-e="actividad" data-campos-mostrar="id,SC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_SSA" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="sectores" data-formulario="form-clientes" data-clave-ajena="CL_SSA">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_SSA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="actividad">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div> 

                    <div class="form-group">
                        <label for="ZN_DENO"><span class="asterisco">(*)</span> Zona:</label>
                        <input type="hidden" name="CL_ZONA" id="CL_ZONA" class="form-control" value="{{ old('CL_ZONA') }}">
                        <input type="text" aria-labelledby="CL_ZONA" required="required" name="ZN_DENO" id="ZN_DENO" class="form-control" value="{{ old('ZN_DENO') }}" readonly="readonly"> 
                        <button type="button" aria-labelledby="CL_ZONA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="zonas" data-campos-mostrar="id,ZN_DENO" data-campos-clave-ajena="" data-campos-cabecera="Zn, Nombre Zona">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_ZONA" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="zonas" data-formulario="form-clientes" data-clave-ajena="CL_ZONA">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_ZONA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="zonas">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div> 
                    <!-- Observaciones -->
                    <div class="form-group">
                        <label for="CL_OBS">Observaciones:</label>
                        <textarea id="CL_OBS" name="CL_OBS" class="col-sm-9" rows="2">{{ old('CL_OBS') }}</textarea>
                    </div>

                </div>               


                <div class="contenido-pestanya col-sm-12">
                    <!-- Contactos y Cargos -->
                    <div id="contactos_grid" class="form-group">
                        <label for="id_nomcargo">Contactos y Cargos:</label>
                        <input aria-labelledby="contactos_grid" type="hidden" id="CL_CAR_" name="CL_CAR_" class="form-control" value="{{ old('CL_CAR_') }}">
                        <input aria-labelledby="contactos_grid" type="hidden" id="CL_CAR" name="CL_CAR" class="form-control" value="{{ old('CL_CAR') }}" data-tabla="tabla_cl_car">
                        <table class="table" id="form_cl_car">
                            <tbody>
                                <tr data-tipo=form>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_nomcargo" name="id_nomcargo" value="" placeholder="Nombre" data-requerido="required"></td>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_cargo" name="id_cargo" value="" placeholder="Cargo"></td>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_telcargo" name="id_telcargo" value="" placeholder="Teléfono"></td>
                                    <td><input aria-labelledby="contactos_grid" type="email" id="id_mailcargo" name="id_mailcargo" value="" placeholder="Email"></td>
                                    <td><button aria-labelledby="contactos_grid" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_cl_car" data-tabla="tabla_cl_car"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="contactos_grid" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_cl_car" data-tabla="tabla_cl_car"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_cl_car" class="datagrid" data-form="form_cl_car" data-campo-rel="CL_CAR" data-cols-nograbables="" data-cols-novisibles="">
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

                    <!-- Delegaciones -->
                    <div id="delegaciones_grid" class="form-group">
                        <label for="id_nomdel">Delegaciones:</label>
                        <input type="hidden" aria-labelledby="delegaciones_grid" id="CL_DEL_" name="CL_DEL_" class="form-control" value="{{ old('CL_DEL_') }}">
                        <input type="hidden" aria-labelledby="delegaciones_grid" id="CL_DEL" name="CL_DEL" class="form-control" value="{{ old('CL_DEL') }}" data-tabla="tabla_cl_del">
                        <table class="table" id="form_cl_del">    
                            <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_nomdel" name="id_nomdel" value="" placeholder="Nombre" data-requerido="required"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_teldel" name="id_teldel" value="" placeholder="Teléfono"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_faxdel" name="id_faxdel" value="" placeholder="Fax"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="email" id="id_maildel" name="id_maildel" value="" placeholder="Email"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_condel" name="id_condel" value="" placeholder="Contacto"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_domdel" name="id_domdel" value="" placeholder="Domicilio"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_pobdel" name="id_pobdel" value="" placeholder="Población"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_cpdel" name="id_cpdel" value="" placeholder="Cod.Postal"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_provdel" name="id_provdel" value="" placeholder="Provincia"></td>
                                    <td><input aria-labelledby="delegaciones_grid" type="text" id="id_paisdel" name="id_paisdel" value="" placeholder="País"></td>
                                    <td><button aria-labelledby="delegaciones_grid" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_cl_del" data-tabla="tabla_cl_del"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="delegaciones_grid" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_cl_del" data-tabla="tabla_cl_del"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_cl_del" class="datagrid" data-form="form_cl_del" data-campo-rel="CL_DEL" data-cols-nograbables="" data-cols-novisibles="">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Teléfono</th>
                                    <th>Fax</th>
                                    <th>Email</th>
                                    <th>Contacto</th>
                                    <th>Domicilio</th>
                                    <th>Población</th>
                                    <th>Cod.Postal</th>
                                    <th>Provincia</th>
                                    <th>País</th>
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table> 
                    </div>

                </div>

            </div>

            <!-- Pestaña 2 ----------------------------------------------------- -->
            <div id="tab2" class="tab-pane fade" style="padding: 25px">

                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a class="borrar-clientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="clientes">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');"  class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="clientes">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>
                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">

                    <!-- Cuenta Contable Facturas -->
                    <div class="form-group">
                        <label for="CL_CCF">Cuenta Contable Facturas:</label>
                        <input type="text" id="CL_CCF" name="CL_CCF"  class="form-control" value="{{ old('CL_CCF') }}">
                    </div>

                    <!-- Cuenta Contable Efectos -->
                    <div class="form-group">
                        <label for="CL_CCE">Cuenta Contable Efectos:</label>
                        <input type="text" id="CL_CCE" name="CL_CCE"  class="form-control" value="{{ old('CL_CCE') }}">
                    </div>

                    <div class="form-group">
                        <label for="TP_DENO">Tarifa:</label>
                        <input type="hidden" name="CL_TARI" id="CL_TARI" class="form-control" value="{{ old('CL_TARI') }}">
                        <input type="text" aria-labelledby="CL_TARI" required="required" name="TP_DENO" id="TP_DENO" class="form-control" value="{{ old('TP_DENO') }}" readonly="readonly"> 
                        <button type="button" aria-labelledby="CL_TARI" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO" data-campos-clave-ajena="" data-campos-cabecera="Tarifa, Nombre Tarifa">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_TARI" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="tarifas" data-formulario="form-clientes" data-clave-ajena="CL_TARI">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_TARI" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="tarifas">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div> 

                    <!-- Forma Pago -->                
                    <div class="form-group">
                        <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Pago:</label>
                        <input type="hidden" name="CL_FPAG" id="CL_FPAG" class="form-control" value="{{ old('CL_FPAG') }}">
                        <input type="text" aria-labelledby="CL_FPAG" required="required" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly"> 
                        <button type="button" aria-labelledby="CL_FPAG" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_FPAG" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-clientes" data-clave-ajena="CL_FPAG">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_FPAG" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div> 

                    <!-- % Dto General -->
                    <div class="form-group">
                        <label for="CL_DTO">% Dto General:</label>
                        <input type="number" step="0.01" id="CL_DTO" name="CL_DTO"  class="form-control" value="{{ old('CL_DTO') }}">
                    </div>

                    <!-- % Dto Pronto Pago -->
                    <div class="form-group">
                        <label for="CL_DTPP">% Dto Pronto Pago:</label>
                        <input type="number" step="0.01" id="CL_DTPP" name="CL_DTPP"  class="form-control" value="{{ old('CL_DTPP') }}">
                    </div>

                    <!-- Bloqueado  -->
                    <div class="form-group">
                        <label for="CL_BLQ">Bloqueado:</label>               
                        <select id="CL_BLQ" name="CL_BLQ" class="form-control">
                            <option value="">Seleccione una opción</option>
                            <option value="S" {{ (old("CL_BLQ") == "S" ? "selected":"") }}>S</option>                       
                        </select>
                    </div>

                    <!-- Tipo IVA  -->
                    <div class="form-group">
                        <label for="CL_TPIVA">Tipo <abbr title="Impuesto Valor Añadido">IVA</abbr>:</label>               
                        <select id="CL_TPIVA" name="CL_TPIVA" class="form-control">
                            <option value="">Seleccione una opción</option>
                            <option value="0" {{ (old("CL_TPIVA") == "0" ? "selected":"") }}>0 - Depende producto</option>
                            <option value="1" {{ (old("CL_TPIVA") == "1" ? "selected":"") }}>1 - Equivalencia</option>
                            <option value="2" {{ (old("CL_TPIVA") == "2" ? "selected":"") }}>2 - Exento</option>
                            <option value="3" {{ (old("CL_TPIVA") == "3" ? "selected":"") }}>3 - Siempre Iva Normal</option>
                            <option value="4" {{ (old("CL_TPIVA") == "4" ? "selected":"") }}>4 - Siempre Iva Reducido</option>
                        </select>
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">
                    <!-- Cuenta Bancaria -->
                    <div class="form-group">
                        <label for="CL_IBAN">Cuenta Bancaria:</label>
                        <input type="text" id="CL_IBAN" name="CL_IBAN"  class="form-control" value="{{ old('CL_IBAN') }}" >
                    </div>

                    <!-- Fecha Creación -->
                    <div class="form-group">
                        <label for="CL_FCR">Fecha Creación:</label>
                        <input type="text" id="CL_FCR" name="CL_FCR"  class="form-control" value="{{ old('CL_FCR') }}" readonly>
                    </div>

                    <!-- Fecha Ult. Venta -->
                    <div class="form-group">
                        <label for="CL_FUV">Fecha Ult. Venta:</label>
                        <input type="text" id="CL_FUV" name="CL_FUV"  class="form-control" value="{{ old('CL_FUV') }}" readonly>
                    </div>

                    <!-- Vendedor -->
                    <div class="form-group">
                        <label for="VD_DENO"><span class="asterisco">(*)</span> Vendedor:</label>
                        <input type="hidden" id="CL_VEN" name="CL_VEN" class="form-control" value="{{ old('CL_VEN') }}">
                        <input type="text" aria-labelledby="CL_VEN" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly"> 
                        <button type="button" aria-labelledby="CL_VEN" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_VEN" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="vendedores" data-formulario="form-clientes" data-clave-ajena="CL_VEN">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_VEN" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>  

                    <!-- Transportista -->
                    <!--<div class="form-group">
                        <label for="CL_TRS">Transportista:</label>
                        <input type="text" id="CL_TRS" name="CL_TRS"  class="form-control" value="{{ old('CL_TRS') }}">
                    </div>-->
                    <!-- Transportista -->
                    <div class="form-group">
                        <label for="CL_TRS_DENO">Transportista:</label>
                        <input type="hidden" id="CL_TRS" name="CL_TRS" class="form-control" value="{{ old('CL_TRS') }}">
                        <input type="text" aria-labelledby="CL_TRS" name="CL_TRS_DENO" id="CL_TRS_DENO" class="form-control" value="{{ old('CL_TRS_DENO') }}" readonly="readonly"> 
                        <button type="button" aria-labelledby="CL_TRS" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_TRS" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="proveedores" data-formulario="form-clientes" data-clave-ajena="CL_TRS">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="CL_TRS" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Crédito Actual -->
                    <div class="form-group">
                        <label for="CL_CRA">Crédito Actual:</label>
                        <input type="number" step="0.01" id="CL_CRA" name="CL_CRA"  class="form-control" value="{{ old('CL_CRA') }}" readonly="readonly">
                    </div>

                    <!-- Límite Crédito -->
                    <div class="form-group">
                        <label for="CL_LMC">Límite Crédito:</label>
                        <input type="number" step="0.01" id="CL_LMC" name="CL_LMC"  class="form-control" value="{{ old('CL_LMC') }}">
                    </div>

                </div>

            </div>

            <!-- Pestaña 3 ----------------------------------------------------- -->
            <div id="tab3" class="tab-pane fade" style="padding: 25px">

                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a class="borrar-clientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="clientes">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="clientes">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>
                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">
                    <!-- Precios especiales artículos -->
                    <div class="form-group">
                        <label for="id_ardeno">Precios Especiales de Determinados Artículos:</label>
                        <input type="hidden" id="CL_PVES_" name="CL_PVES_" class="form-control" value="{{ old('CL_PVES_') }}">
                        <input type="hidden" id="CL_PVES" name="CL_PVES" class="form-control" value="{{ old('CL_PVES') }}" data-tabla="tabla_cl_pves">
                        <table class="table" id="form_cl_pves">    
                            <tbody><tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_cl_pves" id="id_ar" name="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td>
                                        <button type="button" aria-labelledby="form_cl_pves" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_cl_pves" id="id_ardeno" name="id_ardeno" value="" placeholder="Nombre Artículo" readonly="readonly"></td>
                                    <td><input type="number" aria-labelledby="form_cl_pves" id="id_ardto" name="id_ardto" value="" step="0.01" placeholder="%Dto"></td>
                                    <td><input type="number" aria-labelledby="form_cl_pves" id="id_arpvp" name="id_arpvp" value="" step="0.01" placeholder="PVP"></td>
                                    <td><button type="button" aria-labelledby="form_cl_pves" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_cl_pves" data-tabla="tabla_cl_pves"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_cl_pves" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_cl_pves" data-tabla="tabla_cl_pves"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_cl_pves" class="datagrid" data-form="form_cl_pves" data-campo-rel="CL_PVES" data-cols-nograbables="1" data-cols-novisibles="">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre Artículo</th>
                                    <th>%Dto</th>
                                    <th><abbr title="Precio de Venta al Público">PVP</abbr></th>                                
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table> 
                    </div>
                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">
                    <!-- Descuentos especiales familias -->
                    <div class="form-group">
                        <label for="id_cdfam">Descuentos Especiales por Familias:</label>
                        <input type="hidden" id="CL_DTF_" name="CL_DTF_" class="form-control" value="{{ old('CL_DTF_') }}">
                        <input type="hidden" id="CL_DTF" name="CL_DTF"  class="form-control" value="{{ old('CL_DTF') }}" data-tabla="tabla_cl_dtf">
                        <table class="table" id="form_cl_dtf">    
                            <tbody><tr data-tipo=form>
                                    <td><input type="text" aria-labelledby="form_cl_dtf" id="id_cdfam" name="id_cdfam" value="" placeholder="Familia" data-requerido="required" readonly="readonly"></td>
                                    <td>
                                        <button type="button" aria-labelledby="form_cl_dtf" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Familia, Nombre Familia">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input type="text" aria-labelledby="form_cl_dtf" id="id_famdeno" name="id_famdeno" value="" placeholder="Nombre Familia" readonly="readonly"></td>
                                    <td><input type="number" aria-labelledby="form_cl_dtf" id="id_famdto" name="id_famdto" value="" step="0.01" placeholder="%Dto"></td>
                                    <td><button type="button" aria-labelledby="form_cl_dtf" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_cl_dtf" data-tabla="tabla_cl_dtf"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button type="button" aria-labelledby="form_cl_dtf" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_cl_dtf" data-tabla="tabla_cl_dtf"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_cl_dtf" class="datagrid" data-form="form_cl_dtf" data-campo-rel="CL_DTF" data-cols-nograbables="1" data-cols-novisibles="">
                            <thead>
                                <tr>
                                    <th>Familia</th>
                                    <th>Nombre Familia</th>
                                    <th>%Dto</th>                              
                                </tr>
                            </thead>

                            <tbody class="tbody-grids">
                            </tbody>
                        </table> 
                    </div>
                </div>

            </div>

            <!-- Pestaña 4 ----------------------------------------------------- -->
            <div id="tab4" class="tab-pane fade" style="padding: 25px">
                <!-- Gestión Documental-->
                <div id="cl_ldoc_grid" class="form-group">
                    <label for="id_deno">Gestión Documental</label>
                    <input aria-labelledby="cl_ldoc_grid" type="hidden" id="CL_LDOC_" name="CL_LDOC_" class="form-control" value="{{ old('CL_LDOC_') }}">
                    <input aria-labelledby="cl_ldoc_grid" type="hidden" id="CL_LDOC" name="CL_LDOC"  class="form-control" value="{{ old('CL_LDOC') }}" data-tabla="tabla_cl_ldoc">
                    <table class="table" id="form_cl_ldoc">
                        <tbody>
                            <tr data-tipo=form>
                                <td><input aria-labelledby="cl_ldoc_grid" type="text" id="id_deno" name="id_deno" value="" placeholder="Denominación" data-requerido="required"></td>
                                <td><input aria-labelledby="cl_ldoc_grid" type="text" id="id_fecha" name="id_fecha" value="" placeholder="Fecha" data-requerido="required" readonly="readonly"></td>
                                <td><input aria-labelledby="cl_ldoc_grid" type="text" id="id_autor" name="id_autor" value="" placeholder="Autor" data-requerido="required" readonly="readonly"></td>
                                <td><input aria-labelledby="cl_ldoc_grid" type="text" id="id_path" name="id_path" value="" placeholder="Ruta" data-requerido="required" readonly="readonly"></td>
                                <td><label class="in-form-btn documentacion" title="Abre el diálogo para selección de ficheros"><u>C</u>argar archivo <input aria-labelledby="cl_ldoc_grid" type="file" id="archivo-doc" class="documental" data-form="form_cl_ldoc" data-tabla="tabla_cl_ldoc" data-documental="clientes" data-campo-documental="CL_LDOC"/><i class="glyphicon glyphicon-folder-open"></i></label></td>
                                <td><button aria-labelledby="cl_ldoc_grid" type="button" class="in-form-btn datagrid-ver-fichero" data-form="form_cl_ldoc" data-tabla="tabla_cl_ldoc" data-entidad="clientes" title="Ver el fichero seleccionado"><i class="glyphicon glyphicon-eye-open"></i>
                                    </button></td>
                                <td><button aria-labelledby="cl_ldoc_grid" type="button" class="in-form-btn datagrid-add-documental" data-form="form_cl_ldoc" data-tabla="tabla_cl_ldoc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="cl_ldoc_grid" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_cl_ldoc" data-tabla="tabla_cl_ldoc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                        </tbody>
                    </table>

                    <table id="tabla_cl_ldoc" class="datagrid" data-form="form_cl_ldoc" data-campo-rel="CL_LDOC" data-cols-nograbables="4" data-cols-novisibles="" data-cols-calculadas="4">
                        <thead>
                            <tr>
                                <th>Denominación</th>
                                <th>Fecha</th>
                                <th>Autor</th>
                                <th>Ruta</th>
                                <th data-formula="">Fichero</th>
                            </tr>
                        </thead>

                        <tbody class="tbody-grids">
                        </tbody>
                    </table> 
                </div>

            </div>






            <input type="hidden" data-entidad="clientes" data-campos="id,CL_DENO,CL_NOM,CL_CIF,CL_DOM,CL_CDP,CL_POB,CL_PROV,CL_CDPA,PA_PAIS,CL_TEL,CL_FAX,CL_TIPO,CL_WEB,CL_EMA,CL_SAC,CL_SAC_DENO,CL_SSA,CL_SSA_DENO,CL_ZONA,ZN_DENO,CL_CCF,CL_CCE,CL_TARI,TP_DENO,CL_FPAG,FP_DENO,CL_DTO,CL_DTPP,CL_IBAN,CL_FCR,CL_FUV,CL_VEN,VD_DENO,CL_TRS,CL_TRS_DENO,CL_CRA,CL_LMC" data-campos-boleanos="" data-campos-select="CL_BLQ,CL_TPIVA" data-campos-grid="CL_CAR,CL_DEL,CL_PVES,CL_DTF,CL_LDOC" data-campos-textarea="CL_OBS" data-campos-ajenas="">
            <input type="hidden" data-entidad="paises" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_CDPA,PA_PAIS">
            <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_CDP,PO_POB|CL_POB,PO_PRV|CL_PROV,PO_PAIS|CL_CDPA,PA_PAIS">
            <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_FPAG,FP_DENO">
            <input type="hidden" data-entidad="tarifas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_TARI,TP_DENO">
            <input type="hidden" data-entidad="zonas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_ZONA,ZN_DENO">
            <input type="hidden" data-entidad="sectores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_SAC,SC_DENO|CL_SAC_DENO">
            <input type="hidden" data-entidad="actividad" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_SSA,SC_DENO|CL_SSA_DENO">
            <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_VEN,VD_DENO">
            <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_DTO|id_ardto,AR_PVP|id_arpvp">
            <input type="hidden" data-entidad="familias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_cdfam,FM_DENO|id_famdeno">
            <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|CL_TRS,PR_DENO|CL_TRS_DENO">

            <div class="buttons-area clearfix">
                <!-- borrar -->
                <a id="teclado-borrar" class="borrar-clientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> Borrar
                </a>

                <!-- buscar -->
                <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="clientes" data-campos-mostrar="id,CL_DENO, CL_POB, CL_EMA, CL_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </button>

                <!-- nuevo -->
                <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="clientes">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- guardar -->
                <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="clientes">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>
                <!-- Ayuda del formulario -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_6">
                    <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </a>
            </div>


            <!-- Fin del formulario de clientes --> 
        </div>
    </form>
</div>
<script src="{{asset('js/jquery.base64.min.js')}}"></script>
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
                        sessionStorage.entidad = 'clientes';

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
                        if (sessionStorage.formulario_obj && sessionStorage.origen === 'clientes') {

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
                        $('#form-clientes').attr('action', '/' + sessionStorage.accion + '_en_clientes');

                        if (sessionStorage.accion === 'actualizar') {
                            // asignamos la ruta y la id del registro al botón de borrar             
                            id = "{{ old('id') }}";
                            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
                        }
<?php
//Almacenamos el nombre de usuario para cargarlo, en caso de ser necesario, en el campo 'Autor' de Gestión Documental
echo 'sessionStorage.nombreUsuario = "' . Auth::user()->nombre . '";';
?>

                    });
                                                
</script>
@include('layouts.formulario_busqueda')

@endsection