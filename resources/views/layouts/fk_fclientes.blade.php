@extends('layouts.marco')

@section('content')


    <div class="container" id="bodyContent">
        <!-- Encabezado de página -->
        <h2 class="page-title">CRM <span class="glyphicon glyphicon-menu-right"></span> Futuros Clientes</h2>
        <br>

        <!-- Formulario de fclientes -->
        <form method="POST" class="form-horizontal" id="form-fclientes" data-entidad="fclientes" onsubmit="guardarForm()">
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
                        <a class="borrar-fclientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                            <i class="glyphicon glyphicon-trash"></i> Borrar
                        </a>

                        <!-- buscar -->
                        <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fclientes" data-campos-mostrar="id,FC_DENO, FC_POB, FC_EMA, FC_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos">
                            <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                        </button>

                        <!-- nuevo -->
                        <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                            <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                        </button>

                        <!-- guardar -->
                        <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="fclientes">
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
                            <label for="FC_DENO">Denominación:</label>
                            <input type="text" id="FC_DENO" name="FC_DENO"  class="form-control" value="{{ old('FC_DENO') }}">
                        </div>

                        <!-- Nombre Comercial -->
                        <div class="form-group">
                            <label for="FC_NOM">Nombre Comercial:</label>
                            <input type="text" id="FC_NOM" name="FC_NOM"  class="form-control" value="{{ old('FC_NOM') }}">
                        </div>

                        <!-- CIF -->
                        <div class="form-group">
                            <label for="FC_CIF">CIF:</label>
                            <input type="text" id="FC_CIF" name="FC_CIF"  class="form-control" value="{{ old('FC_CIF') }}">
                        </div>

                        <!-- Domicilio -->
                        <div class="form-group">
                            <label for="FC_DOM">Domicilio:</label>
                            <input type="text" id="FC_DOM" name="FC_DOM"  class="form-control" value="{{ old('FC_DOM') }}">
                        </div>

                        <!-- Código Postal -->
                        <!--<div class="form-group">
                        <label for="">Código Postal:</label>
                        <input type="text" id="FC_CDP" name="FC_CDP"  class="form-control" value="{{ old('FC_CDP') }}">
                    </div>-->

                        <!-- Código Postal -->
                        <div class="form-group">
                            <label for="FC_CDP">Código Postal:</label>
                            <input type="text" name="FC_CDP" id="FC_CDP" class="form-control" value="{{ old('FC_CDP') }}" readonly="readonly">
                            <!--<input type="text" name="PO_POB" id="PO_POB" class="form-control" value="" readonly="readonly">-->
                            <button aria-labelledby="FC_CDP" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button aria-labelledby="FC_CDP" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="postal">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- Población -->
                        <div class="form-group">
                            <label for="FC_POB">Población:</label>
                            <input type="text" id="FC_POB" name="FC_POB"  class="form-control" value="{{ old('FC_POB') }}">
                        </div>

                        <!-- Provincia -->
                        <div class="form-group">
                            <label for="FC_PROV">Provincia:</label>
                            <input type="text" id="FC_PROV" name="FC_PROV"  class="form-control" value="{{ old('FC_PROV') }}">
                        </div>

                        <!-- País -->
                        <!--<div class="form-group">
                        <label for="">País:</label>
                        <input type="text" id="FC_CDPA" name="FC_CDPA"  class="form-control" value="{{ old('FC_CDPA') }}">
                    </div>-->

                        <div class="form-group">
                            <label for="FC_CDPA">País:</label>
                            <input type="hidden" name="FC_CDPA" id="FC_CDPA" class="form-control" value="{{ old('FC_CDPA') }}">
                            <input aria-labelledby="FC_CDPA" type="text" name="PA_PAIS" id="PA_PAIS" class="form-control" value="{{ old('PA_PAIS') }}" readonly="readonly">
                            <button aria-labelledby="FC_CDPA" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="paises" data-campos-mostrar="id,PA_PAIS" data-campos-cabecera="Código, Nombre País" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button aria-labelledby="FC_CDPA" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"   data-entidad="paises">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">

                        <!-- Teléfonos -->
                        <div class="form-group">
                            <label for="FC_TEL">Teléfonos:</label>
                            <input type="text" id="FC_TEL" name="FC_TEL"  class="form-control" value="{{ old('FC_TEL') }}">
                        </div>

                        <!-- Fax -->
                        <div class="form-group">
                            <label for="FC_FAX">Fax:</label>
                            <input type="text" id="FC_FAX" name="FC_FAX"  class="form-control" value="{{ old('FC_FAX') }}">
                        </div>

                        <!-- Tipo -->
                        <div class="form-group">
                            <label for="FC_TIPO">Tipo:</label>
                            <input type="text" id="FC_TIPO" name="FC_TIPO"  class="form-control" value="{{ old('FC_TIPO') }}" maxlength="1">
                        </div>

                        <!-- Web -->
                        <div class="form-group">
                            <label for="FC_WEB">Web:</label>
                            <input type="text" id="FC_WEB" name="FC_WEB"  class="form-control" value="{{ old('FC_WEB') }}">
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="FC_EMA">Email:</label>
                            <input type="email" id="FC_EMA" name="FC_EMA"  class="form-control" value="{{ old('FC_EMA') }}">
                        </div>

                        <div class="form-group">
                            <label for="FC_SAC">Sector:</label>
                            <input type="hidden" name="FC_SAC" id="FC_SAC" class="form-control" value="{{ old('FC_SAC') }}">
                            <input type="text" aria-labelledby="FC_SAC" required="required" name=FC_SAC_DENO" id="FC_SAC_DENO" class="form-control" value="{{ old('FC_SAC_DENO') }}" readonly="readonly">
                            <button type="button" aria-labelledby="FC_SAC" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="sectores" data-campos-mostrar="id,SC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_SAC" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="sectores">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <div class="form-group">
                            <label for="FC_SSA">Actividad:</label>
                            <input type="hidden" name="FC_SSA" id="FC_SSA" class="form-control" value="{{ old('FC_SSA') }}">
                            <input type="text" aria-labelledby="FC_SSA" required="required" name=FC_SSA_DENO" id="FC_SSA_DENO" class="form-control" value="{{ old('FC_SSA_DENO') }}" readonly="readonly">
                            <button type="button" aria-labelledby="FC_SSA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="sectores" data-entidad-e="actividad" data-campos-mostrar="id,SC_DENO" data-campos-clave-ajena="" data-campos-cabecera="Código, Nombre">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_SSA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="actividad">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <div class="form-group">
                            <label for="FC_ZONA"><span class="asterisco">(*)</span> Zona:</label>
                            <input type="hidden" name="FC_ZONA" id="FC_ZONA" class="form-control" value="{{ old('FC_ZONA') }}">
                            <input type="text" aria-labelledby="FC_ZONA" required="required" name="ZN_DENO" id="ZN_DENO" class="form-control" value="{{ old('ZN_DENO') }}" readonly="readonly">
                            <button type="button" aria-labelledby="FC_ZONA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="zonas" data-campos-mostrar="id,ZN_DENO" data-campos-clave-ajena="" data-campos-cabecera="Zn, Nombre Zona">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_ZONA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="zonas">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- Observaciones -->
                        <div class="form-group">
                            <label for="FC_OBS">Observaciones:</label>
                            <textarea id="FC_OBS" name="FC_OBS" class="col-sm-9" rows="2">{{ old('FC_OBS') }}</textarea>
                        </div>

                    </div>


                    <div class="contenido-pestanya col-sm-12">
                        <!-- Contactos y Cargos -->
                        <div class="form-group">
                            <label for="FC_CAR">Contactos y Cargos:</label>
                            <input type="hidden" id="FC_CAR_" name="FC_CAR_"  class="form-control" value="{{ old('FC_CAR_') }}">
                            <input type="hidden" id="FC_CAR" name="FC_CAR"  class="form-control" value="{{ old('FC_CAR') }}" data-tabla="tabla_fc_car">
                            <table class="table" id="form_fc_car">
                                <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="FC_CAR" type="text" id="id_nomcargo" name="id_nomcargo" value="" placeholder="Nombre" data-requerido="required"></td>
                                    <td><input aria-labelledby="FC_CAR" type="text" id="id_cargo" name="id_cargo" value="" placeholder="Cargo"></td>
                                    <td><input aria-labelledby="FC_CAR" type="text" id="id_telcargo" name="id_telcargo" value="" placeholder="Teléfono"></td>
                                    <td><input aria-labelledby="FC_CAR" type="email" id="id_mailcargo" name="id_mailcargo" value="" placeholder="Email"></td>
                                    <td><button aria-labelledby="FC_CAR" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fc_car" data-tabla="tabla_fc_car"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="FC_CAR" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fc_car" data-tabla="tabla_fc_car"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                                </tbody>
                            </table>

                            <table id="tabla_fc_car" class="datagrid"  data-form="form_fc_car" data-campo-rel="FC_CAR" data-cols-nograbables="" data-cols-novisibles="">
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
                        <div class="form-group">
                            <label for="FC_DEL">Delegaciones:</label>
                            <input type="hidden" id="FC_DEL_" name="FC_DEL_"  class="form-control" value="{{ old('FC_DEL_') }}">
                            <input type="hidden" id="FC_DEL" name="FC_DEL"  class="form-control" value="{{ old('FC_DEL') }}" data-tabla="tabla_fc_del">
                            <table class="table" id="form_fc_del">
                                <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="FC_DEL" type="text" id="id_nomdel" name="id_nomdel" value="" placeholder="Nombre" data-requerido="required"></td>
                                    <td><input aria-labelledby="FC_DEL" type="text" id="id_teldel" name="id_teldel" value="" placeholder="Teléfono"></td>
                                    <td><input aria-labelledby="FC_DEL" type="text" id="id_faxdel" name="id_faxdel" value="" placeholder="Fax"></td>
                                    <td><input aria-labelledby="FC_DEL" type="email" id="id_maildel" name="id_maildel" value="" placeholder="Email"></td>
                                    <td><input aria-labelledby="FC_DEL" type="text" id="id_domdel" name="id_domdel" value="" placeholder="Domicilio"></td>
                                    <td><input aria-labelledby="FC_DEL" type="text" id="id_pobdel" name="id_pobdel" value="" placeholder="Población"></td>
                                    <td><input aria-labelledby="FC_DEL" type="text" id="id_cpdel" name="id_cpdel" value="" placeholder="Cod.Postal"></td>
                                    <td><input aria-labelledby="FC_DEL" type="text" id="id_provdel" name="id_provdel" value="" placeholder="Provincia"></td>
                                    <td><input aria-labelledby="FC_DEL" type="text" id="id_paisdel" name="id_paisdel" value="" placeholder="País"></td>
                                    <td><button aria-labelledby="FC_DEL" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fc_del" data-tabla="tabla_fc_del"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="FC_DEL" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fc_del" data-tabla="tabla_fc_del"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                                </tbody>
                            </table>

                            <table id="tabla_fc_del" class="datagrid"  data-form="form_fc_del" data-campo-rel="FC_DEL" data-cols-nograbables="" data-cols-novisibles="">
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
                        <a class="borrar-fclientes btn btn-custom btn-custom-red" href="#">
                            <i class="glyphicon glyphicon-trash"></i> Borrar
                        </a>

                        <!-- buscar -->
                        <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fclientes" data-campos-mostrar="id,FC_DENO, FC_POB, FC_EMA, FC_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos">
                            <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                        </button>

                        <!-- nuevo -->
                        <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                            <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                        </button>

                        <!-- guardar -->
                        <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');"  class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="fclientes">
                            <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                        </button>

                        <!-- volver -->
                        <a class="btn btn-custom btn-custom-blue btn-volver">
                            <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
                        </a>
                    </div>

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">

                        <!-- Cuenta Contable Facturas -->
                        <div class="form-group">
                            <label for="FC_CCF">Cuenta Contable Facturas:</label>
                            <input type="text" id="FC_CCF" name="FC_CCF"  class="form-control" value="{{ old('FC_CCF') }}">
                        </div>

                        <!-- Cuenta Contable Efectos -->
                        <div class="form-group">
                            <label for="FC_CCE">Cuenta Contable Efectos:</label>
                            <input type="text" id="FC_CCE" name="FC_CCE"  class="form-control" value="{{ old('FC_CCE') }}">
                        </div>

                        <!-- Tarifa -->
                        <div class="form-group">
                            <label for="FC_TARI">Tarifa:</label>
                            <input type="hidden" name="FC_TARI" id="FC_TARI" class="form-control" value="{{ old('FC_TARI') }}">
                            <input aria-labelledby="FC_TARI" type="text" required="required" name="TP_DENO" id="TP_DENO" class="form-control" value="{{ old('TP_DENO') }}" readonly="readonly">
                            <button aria-labelledby="FC_TARI" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="tarifas" data-campos-mostrar="id,TP_DENO" data-campos-clave-ajena="" data-campos-cabecera="Tarifa, Nombre Tarifa">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button aria-labelledby="FC_TARI" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="tarifas">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- Forma Pago -->
                        <div class="form-group">
                            <label for="FC_FPAG"><span class="asterisco">(*)</span> Forma Pago:</label>
                            <input type="hidden" name="FC_FPAG" id="FC_FPAG" class="form-control" value="{{ old('FC_FPAG') }}">
                            <input aria-labelledby="FC_FPAG" type="text" required="required" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly">
                            <button aria-labelledby="FC_FPAG" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button aria-labelledby="FC_FPAG" type="button" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- % Dto General -->
                        <div class="form-group">
                            <label for="FC_DTO">% Dto General:</label>
                            <input type="number" step="0,01" id="FC_DTO" name="FC_DTO"  class="form-control" value="{{ old('FC_DTO') }}">
                        </div>

                        <!-- % Dto Pronto Pago -->
                        <div class="form-group">
                            <label for="FC_DTPP">% Dto Pronto Pago:</label>
                            <input type="number" step="0.01" id="FC_DTPP" name="FC_DTPP"  class="form-control" value="{{ old('FC_DTPP') }}">
                        </div>

                        <!-- Bloqueado  -->
                        <div class="form-group">
                            <label for="FC_BLQ">Bloqueado:</label>
                            <select id="FC_BLQ" name="FC_BLQ" class="form-control">
                                <option value="">Selecciona una opción</option>
                                <option value="S" {{ (old("FC_BLQ") == "S" ? "selected":"") }}>S</option>
                            </select>
                        </div>

                        <!-- Tipo IVA  -->
                        <div class="form-group">
                            <label for="FC_TPIVA">Tipo IVA:</label>
                            <select id="FC_TPIVA" name="FC_TPIVA" class="form-control">
                                <option value="">Selecciona una opción</option>
                                <option value="0" {{ (old("FC_TPIVA") == "0" ? "selected":"") }}>0 - Depende producto</option>
                                <option value="1" {{ (old("FC_TPIVA") == "1" ? "selected":"") }}>1 - Equivalencia</option>
                                <option value="2" {{ (old("FC_TPIVA") == "2" ? "selected":"") }}>2 - Exento</option>
                                <option value="3" {{ (old("FC_TPIVA") == "3" ? "selected":"") }}>3 - Siempre Iva Normal</option>
                                <option value="4" {{ (old("FC_TPIVA") == "4" ? "selected":"") }}>4 - Siempre Iva Reducido</option>
                            </select>
                        </div>

                    </div>

                    <!-- Derecha -->
                    <div class="entity-form-right col-sm-6">
                        <!-- Cuenta Bancaria -->
                        <div class="form-group">
                            <label for="FC_IBAN">Cuenta Bancaria:</label>
                            <input type="text" id="FC_IBAN" name="FC_IBAN"  class="form-control" value="{{ old('FC_IBAN') }}" >
                        </div>

                        <!-- Fecha Creación -->
                        <div class="form-group">
                            <label for="FC_FCR">Fecha Creación:</label>
                            <input type="text" id="FC_FCR" name="FC_FCR"  class="form-control" value="{{ old('FC_FCR') }}" readonly>
                        </div>

                        <!-- Fecha Ult. Venta -->
                        <div class="form-group">
                            <label for="FC_FUV">Fecha Ult. Venta:</label>
                            <input type="text" id="FC_FUV" name="FC_FUV"  class="form-control" value="{{ old('FC_FUV') }}" readonly>
                        </div>

                        <!-- Vendedor -->
                        <div class="form-group">
                            <label for="FC_VEN"><span class="asterisco">(*)</span> Vendedor:</label>
                            <input type="hidden" id="FC_VEN" name="FC_VEN"  class="form-control" value="{{ old('FC_VEN') }}" required="required">
                            <input type="text" aria-labelledby="FC_VEN" required="required" name="VD_DENO" id="VD_DENO" class="form-control" value="{{ old('VD_DENO') }}" readonly="readonly">
                            <button type="button" aria-labelledby="FC_VEN" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="vendedores" data-campos-mostrar="id,VD_DENO, VD_POB, VD_EMA, VD_TEL" data-campos-cabecera="Vd, Nombre Vendedor, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_VEN" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="vendedores">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- Transportista -->
                        <div class="form-group">
                            <label for="FC_TRS">Transportista:</label>
                            <input type="hidden" id="FC_TRS" name="FC_TRS"  class="form-control" value="{{ old('FC_TRS') }}">
                            <input type="text" aria-labelledby="FC_TRS" name="FC_TRS_DENO" id="FC_TRS_DENO" class="form-control" value="{{ old('FC_TRS_DENO') }}" readonly="readonly">
                            <button type="button" aria-labelledby="FC_TRS" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos" data-campos-clave-ajena="">
                                <i class="glyphicon glyphicon-search"></i>
                            </button>
                            <button type="button" aria-labelledby="FC_TRS" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="proveedores">
                                <i class="glyphicon glyphicon-minus-sign"></i>
                            </button>
                        </div>

                        <!-- Crédito Actual -->
                        <div class="form-group">
                            <label for="FC_CRA">Crédito Actual:</label>
                            <input type="number" step="0.01" id="FC_CRA" name="FC_CRA"  class="form-control" value="{{ old('FC_CRA') }}" readonly="readonly">
                        </div>

                        <!-- Límite Crédito -->
                        <div class="form-group">
                            <label for="FC_LMC">Límite Crédito:</label>
                            <input type="number" step="0.01" id="FC_LMC" name="FC_LMC"  class="form-control" value="{{ old('FC_LMC') }}">
                        </div>

                    </div>

                </div>

                <!-- Pestaña 3 ----------------------------------------------------- -->
                <div id="tab3" class="tab-pane fade" style="padding: 25px">

                    <div class="buttons-area clearfix">
                        <!-- borrar -->
                        <a class="borrar-fclientes btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                            <i class="glyphicon glyphicon-trash"></i> Borrar
                        </a>

                        <!-- buscar -->
                        <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fclientes" data-campos-mostrar="id,FC_DENO, FC_POB, FC_EMA, FC_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos">
                            <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                        </button>

                        <!-- nuevo -->
                        <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                            <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                        </button>

                        <!-- guardar -->
                        <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="fclientes">
                            <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                        </button>

                        <!-- volver -->
                        <a class="btn btn-custom btn-custom-blue btn-volver">
                            <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
                        </a>
                    </div>

                    <!-- Izquierda -->
                    <div class="entity-form-left col-sm-6">
                        <!-- Precios especiales artículos -->
                        <div class="form-group">
                            <label for="FC_PVES">Precios Especiales de Determinados Artículos:</label>
                            <input type="hidden" id="FC_PVES_" name="FC_PVES_"  class="form-control" value="{{ old('FC_PVES_') }}">
                            <input type="hidden" id="FC_PVES" name="FC_PVES"  class="form-control" value="{{ old('FC_PVES') }}" data-tabla="tabla_fc_pves">
                            <table class="table" id="form_fc_pves">
                                <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="FC_PVES" type="text" id="id_ar" name="id_ar" value="" placeholder="Artículo" data-requerido="required" readonly="readonly"></td>
                                    <td>
                                        <button aria-labelledby="FC_PVES" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="articulos" data-campos-mostrar="id,AR_DENO, AR_NMF, AR_REF, AR_PVP" data-campos-cabecera="Artículo, Nombre Artículo, Familia, Referencia, PVP" data-campos-clave-ajena="">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input aria-labelledby="FC_PVES" type="text" id="id_ardeno" name="id_ardeno" value="" placeholder="Nombre Artículo" readonly="readonly"></td>
                                    <td><input aria-labelledby="FC_PVES" type="number" id="id_ardto" name="id_ardto" value="" step="0.01" placeholder="%Dto"></td>
                                    <td><input aria-labelledby="FC_PVES" type="number" id="id_arpvp" name="id_arpvp" value="" step="0.01" placeholder="PVP"></td>
                                    <td><button aria-labelledby="FC_PVES" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fc_pves" data-tabla="tabla_fc_pves"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="FC_PVES" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fc_pves" data-tabla="tabla_fc_pves"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                                </tbody>
                            </table>

                            <table id="tabla_fc_pves" class="datagrid"  data-form="form_fc_pves" data-campo-rel="FC_PVES" data-cols-nograbables="1" data-cols-novisibles="">
                                <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Nombre Artículo</th>
                                    <th>%Dto</th>
                                    <th>PVP</th>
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
                            <label for="FC_DTF">Descuentos Especiales por Familias:</label>
                            <input type="hidden" id="FC_DTF_" name="FC_DTF_"  class="form-control" value="{{ old('FC_DTF_') }}">
                            <input type="hidden" id="FC_DTF" name="FC_DTF"  class="form-control" value="{{ old('FC_DTF') }}" data-tabla="tabla_fc_dtf">
                            <table class="table" id="form_fc_dtf">
                                <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="FC_DTF" type="text" id="id_cdfam" name="id_cdfam" value="" placeholder="Familia" data-requerido="required" readonly="readonly"></td>
                                    <td>
                                        <button aria-labelledby="FC_DTF" type="button" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="familias" data-campos-mostrar="id,FM_DENO" data-campos-clave-ajena="" data-campos-cabecera="Familia, Nombre Familia">
                                            <i class="glyphicon glyphicon-search"></i>
                                        </button>
                                    </td>
                                    <td><input aria-labelledby="FC_DTF" type="text" id="id_famdeno" name="id_famdeno" value="" placeholder="Nombre Familia" readonly="readonly"></td>
                                    <td><input aria-labelledby="FC_DTF" type="number" id="id_famdto" name="id_famdto" value="" step="0.01" placeholder="%Dto"></td>
                                    <td><button aria-labelledby="FC_DTF" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_fc_dtf" data-tabla="tabla_fc_dtf"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="FC_DTF" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fc_dtf" data-tabla="tabla_fc_dtf"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                                </tbody>
                            </table>

                            <table id="tabla_fc_dtf" class="datagrid"  data-form="form_fc_dtf" data-campo-rel="FC_DTF" data-cols-nograbables="1" data-cols-novisibles="">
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
                    <div id="fc_ldoc_grid" class="form-group">
                        <label for="id_deno">Gestión Documental</label>
                        <input aria-labelledby="fc_ldoc_grid" type="hidden" id="FC_LDOC_" name="FC_LDOC_" class="form-control" value="{{ old('FC_LDOC_') }}">
                        <input aria-labelledby="fc_ldoc_grid" type="hidden" id="FC_LDOC" name="FC_LDOC"  class="form-control" value="{{ old('FC_LDOC') }}" data-tabla="tabla_fc_ldoc">
                        <table class="table" id="form_fc_ldoc">
                            <tbody>
                            <tr data-tipo=form>
                                <td><input aria-labelledby="fc_ldoc_grid" type="text" id="id_deno" name="id_deno" value="" placeholder="Denominación" data-requerido="required"></td>
                                <td><input aria-labelledby="fc_ldoc_grid" type="text" id="id_fecha" name="id_fecha" value="" placeholder="Fecha" data-requerido="required" readonly="readonly"></td>
                                <td><input aria-labelledby="fc_ldoc_grid" type="text" id="id_autor" name="id_autor" value="" placeholder="Autor" data-requerido="required" readonly="readonly"></td>
                                <td><input aria-labelledby="fc_ldoc_grid" type="text" id="id_path" name="id_path" value="" placeholder="Ruta" data-requerido="required" readonly="readonly"></td>
                                <td><label class="in-form-btn documentacion" title="Abre el diálogo para selección de ficheros"><u>C</u>argar archivo <input aria-labelledby="fc_ldoc_grid" type="file" id="archivo-doc" class="documental" data-form="form_fc_ldoc" data-tabla="tabla_fc_ldoc" data-documental="fclientes" data-campo-documental="FC_LDOC"/><i class="glyphicon glyphicon-folder-open"></i></label></td>
                                <td><button aria-labelledby="fc_ldoc_grid" type="button" class="in-form-btn datagrid-ver-fichero" data-form="form_fc_ldoc" data-tabla="tabla_fc_ldoc" data-entidad="fclientes" title="Ver el fichero seleccionado"><i class="glyphicon glyphicon-eye-open"></i>
                                    </button></td>
                                <td><button aria-labelledby="fc_ldoc_grid" type="button" class="in-form-btn datagrid-add-documental" data-form="form_fc_ldoc" data-tabla="tabla_fc_ldoc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="fc_ldoc_grid" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_fc_ldoc" data-tabla="tabla_fc_ldoc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                            </tr>
                            </tbody>
                        </table>

                        <table id="tabla_fc_ldoc" class="datagrid" data-form="form_fc_ldoc" data-campo-rel="FC_LDOC" data-cols-nograbables="4" data-cols-novisibles="" data-cols-calculadas="4">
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

                <input type="hidden" data-entidad="fclientes" data-campos="id,FC_DENO,FC_NOM,FC_CIF,FC_DOM,FC_CDP,FC_POB,FC_PROV,FC_CDPA,PA_PAIS,FC_TEL,FC_FAX,FC_TIPO,FC_WEB,FC_EMA,FC_SAC,FC_SAC_DENO,FC_SSA,FC_SSA_DENO,FC_ZONA,ZN_DENO,FC_CCF,FC_CCE,FC_TARI,TP_DENO,FC_FPAG,FP_DENO,FC_DTO,FC_DTPP,FC_IBAN,FC_FCR,FC_FUV,FC_VEN,VD_DENO,FC_TRS,FC_TRS_DENO,FC_CRA,FC_LMC" data-campos-boleanos="" data-campos-select="FC_BLQ,FC_TPIVA" data-campos-grid="FC_CAR,FC_DEL,FC_PVES,FC_DTF,FC_LDOC" data-campos-textarea="FC_OBS" data-campos-ajenas="">
                <input type="hidden" data-entidad="paises" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_CDPA,PA_PAIS">
                <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_CDP,PO_POB|FC_POB,PO_PRV|FC_PROV,PO_PAIS|FC_CDPA,PA_PAIS">
                <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_FPAG,FP_DENO">
                <input type="hidden" data-entidad="tarifas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_TARI,TP_DENO">
                <input type="hidden" data-entidad="zonas" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_ZONA,ZN_DENO">
                <input type="hidden" data-entidad="sectores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_SAC,SC_DENO|FC_SAC_DENO">
                <input type="hidden" data-entidad="actividad" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_SSA,SC_DENO|FC_SSA_DENO">
                <input type="hidden" data-entidad="vendedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_VEN,VD_DENO">
                <input type="hidden" data-entidad="articulos" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_ar,AR_DENO|id_ardeno,AR_DTO|id_ardto,AR_PVP|id_arpvp">
                <input type="hidden" data-entidad="familias" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|id_cdfam,FM_DENO|id_famdeno">
                <input type="hidden" data-entidad="proveedores" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|FC_TRS,PR_DENO|FC_TRS_DENO">

                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a id="teclado-borrar" class="borrar-fclientes btn btn-custom btn-custom-red" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fclientes" data-campos-mostrar="id,FC_DENO, FC_POB, FC_EMA, FC_TEL" data-campos-cabecera="Cliente, Nombre Cliente, Población, E-mail, Teléfonos">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="fclientes">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="fclientes">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>

                    <!-- volver -->
                    <a class="btn btn-custom btn-custom-blue btn-volver">
                        <i class="glyphicon glyphicon-step-backward"></i> <u>V</u>olver
                    </a>
                </div>

            </div>

        </form>
        <!-- Fin del formulario de fclientes -->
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
            sessionStorage.entidad = 'fclientes';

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
            $('#form-fclientes').attr('action', '/' + sessionStorage.accion + '_en_fclientes');

            if (sessionStorage.accion === 'actualizar'){
                // asignamos la ruta y la id del registro al botón de borrar
                id="{{ old('id') }}";
                $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
            }
        });
    </script>
    @include('layouts.formulario_busqueda')

@endsection
