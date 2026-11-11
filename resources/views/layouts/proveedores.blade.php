@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.archivos_menu')

<div class="container" id="bodyContent">

    <!-- Encabezado de página -->
    <h2 class="page-title">Archivos <span class="glyphicon glyphicon-menu-right"></span> Proveedores</h2>
    <br>

    <!-- Formulario de proveedores -->
    <form method="POST" class="form-horizontal" id="form-proveedores" data-entidad="proveedores" onsubmit="guardarForm()">
        <!-- Pestañas -->
        <ul class="nav nav-tabs nav-justified" id="tabs">
            <li class="active"><a href="#tab1" data-toggle="tab"><h3 class="titulo-pestanya">GENERAL</h3></a></li>
            <li><a href="#tab2" data-toggle="tab"><h3 class="titulo-pestanya">CONDICIONES</h3></a></li>
            <li><a href="#tab3" data-toggle="tab"><h3 class="titulo-pestanya">OTROS DATOS</h3></a></li>
            <li><a href="#tab4" data-toggle="tab"><h3 class="titulo-pestanya">DOCUMENTAL</h3></a></li>
        </ul>

        <!-- Contenido de las pestañas -->
        <div class="tab-content clearfix">
            <!-- Pestaña 1 ------------------------------------------------------->
            <div id="tab1" class="tab-pane fade in active">

                <!-- Este include muestra los errores de validación a nivel de servidor -->
                @include('errors.errors')

				<!-- Aquí se mostrarán los mensajes flash -->
				@include('errors.errors-and-messages')

                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a class="borrar-proveedores btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="proveedores">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="proveedores">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>

                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_7">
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
                        <label for="PR_DENO">Denominación:</label>
                        <input type="text" id="PR_DENO" name="PR_DENO"  class="form-control" value="{{ old('PR_DENO') }}">
                    </div>

                    <!-- Nombre Comercial -->
                    <div class="form-group">
                        <label for="PR_NOM">Nombre Comercial:</label>
                        <input type="text" id="PR_NOM" name="PR_NOM"  class="form-control" value="{{ old('PR_NOM') }}">
                    </div>

                    <!-- CIF -->
                    <div class="form-group">
                        <label for="PR_CIF"><abbr title="Código de Identificación Fiscal">CIF</abbr>:</label>
                        <input type="text" id="PR_CIF" name="PR_CIF"  class="form-control" value="{{ old('PR_CIF') }}">
                    </div>

                    <!-- Domicilio -->
                    <div class="form-group">
                        <label for="PR_DOM">Domicilio:</label>
                        <input type="text" id="PR_DOM" name="PR_DOM"  class="form-control" value="{{ old('PR_DOM') }}">
                    </div>

                    <!-- Código Postal -->
                    <div class="form-group">
                        <label for="PR_CDP">Código Postal:</label>
                        <input type="text" name="PR_CDP" id="PR_CDP" class="form-control" value="{{ old('PR_CDP') }}" readonly="readonly">
                        <button type="button" aria-labelledby="PR_CDP" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="postal" data-campos-mostrar="id,PO_PAIS,PO_POB,PO_PRV" data-campos-cabecera="Código, País, Población, Provincia" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="PR_CDP" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="postal">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Población -->
                    <div class="form-group">
                        <label for="PR_POB">Población:</label>
                        <input type="text" id="PR_POB" name="PR_POB"  class="form-control" value="{{ old('PR_POB') }}">
                    </div>

                    <!-- Provincia -->
                    <div class="form-group">
                        <label for="PR_PROV">Provincia:</label>
                        <input type="text" id="PR_PROV" name="PR_PROV"  class="form-control" value="{{ old('PR_PROV') }}">
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">
                    <!-- País -->
                    <div class="form-group">
                        <label for="PA_PAIS">País:</label>
                        <input type="hidden" name="PR_CDPA" id="PR_CDPA" class="form-control" value="{{ old('PR_CDPA') }}">
                        <input type="text" aria-labelledby="PR_CDPA"  name="PA_PAIS" id="PA_PAIS" class="form-control" value="{{ old('PA_PAIS') }}" readonly="readonly">
                        <button type="button" aria-labelledby="PR_CDPA" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="paises" data-campos-mostrar="id,PA_PAIS" data-campos-cabecera="Código, Nombre País" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="PR_CDPA" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="paises" data-formulario="form-proveedores" data-clave-ajena="PR_CDPA">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="PR_CDPA" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="paises">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                    <!-- Teléfonos -->
                    <div class="form-group">
                        <label for="PR_TEL">Teléfonos:</label>
                        <input type="text" id="PR_TEL" name="PR_TEL"  class="form-control" value="{{ old('PR_TEL') }}">
                    </div>

                    <!-- Fax -->
                    <div class="form-group">
                        <label for="PR_FAX">Fax:</label>
                        <input type="text" id="PR_FAX" name="PR_FAX"  class="form-control" value="{{ old('PR_FAX') }}">
                    </div>
                    <!-- Tipo -->
                    <div class="form-group">
                        <label for="PR_TIPO">Tipo:</label>
                        <select id="PR_TIPO" name="PR_TIPO" class="form-control">
                            <option value="">Selecciona una opción</option>
                            <option value="A" {{ (old("PR_TIPO") == "A" ? "selected":"") }}>A - Acreedor</option>
                        </select>
                    </div>

                    <!-- Actividad -->
                    <div class="form-group">
                        <label for="PR_ACTI">Actividad:</label>
                        <input type="text" id="PR_ACTI" name="PR_ACTI"  class="form-control" value="{{ old('PR_ACTI') }}">
                    </div>

                    <!-- Fecha Última Compra -->
                    <div class="form-group">
                        <label for="PR_FUC">Fecha Última Compra:</label>
                        <input type="date" id="PR_FUC" name="PR_FUC"  class="form-control" value="{{ old('PR_FUC') }}" readonly="readonly">
                    </div>

                    <!-- Web -->
                    <div class="form-group">
                        <label for="PR_WEB">Web:</label>
                        <input type="text" id="PR_WEB" name="PR_WEB"  class="form-control" value="{{ old('PR_WEB') }}">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="PR_EMA">Email:</label>
                        <input type="email" id="PR_EMA" name="PR_EMA"  class="form-control" value="{{ old('PR_EMA') }}">
                    </div>

                </div>

            </div>

            <!-- Pestaña 2 ------------------------------------------------------->
            <div id="tab2" class="tab-pane fade" style="padding: 25px">

                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a class="borrar-proveedores btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="proveedores">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="proveedores">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>

                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_7">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">

                    <!-- Cuenta Contable Facturas -->
                    <div class="form-group">
                        <label for="PR_CCF">Cuenta Contable Facturas:</label>
                        <input type="text" id="PR_CCF" name="PR_CCF"  class="form-control" value="{{ old('PR_CCF') }}">
                    </div>

                    <!-- Cuenta Contable Efectos -->
                    <div class="form-group">
                        <label for="PR_CCE">Cuenta Contable Efectos:</label>
                        <input type="text" id="PR_CCE" name="PR_CCE"  class="form-control" value="{{ old('PR_CCE') }}">
                    </div>

                    <!-- Bloqueado  -->
                    <div class="form-group">
                        <label for="PR_BLQ">Bloqueado:</label>
                        <select id="PR_BLQ" name="PR_BLQ" class="form-control">
                            <option value="">Selecciona una opción</option>
                            <option value="S" {{ (old("PR_BLQ") == "S" ? "selected":"") }}>S</option>
                        </select>
                    </div>

                    <!-- Tipo IVA  -->
                    <div class="form-group">
                        <label for="PR_TIV">Tipo <abbr title="Impuesto Valor Añadido">IVA</abbr>:</label>
                        <select id="PR_TIV" name="PR_TIV" class="form-control">
                            <option value="">Selecciona una opción</option>
                            <option value="0" {{ (old("PR_TIV") == "0" ? "selected":"") }}>0 - Según Producto</option>
                            <option value="1" {{ (old("PR_TIV") == "1" ? "selected":"") }}>1 - Exento Iva</option>
                            <option value="2" {{ (old("PR_TIV") == "2" ? "selected":"") }}>2 - Siempre Normal</option>
                            <option value="3" {{ (old("PR_TIV") == "3" ? "selected":"") }}>3 - Siempre Reducido</option>
                            <option value="4" {{ (old("PR_TIV") == "4" ? "selected":"") }}>4 - Intracomunitario</option>
                            <option value="5" {{ (old("PR_TIV") == "5" ? "selected":"") }}>5 - Equivalencia en Compras</option>
                        </select>
                    </div>

                    <!-- Transportista Usual -->
                    <div class="form-group">
                        <label for="PR_TRS">Transportista Usual:</label>
                        <input type="text" id="PR_TRS" name="PR_TRS"  class="form-control" value="{{ old('PR_TRS') }}">
                    </div>

                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">

                    <!-- Días Entrega -->
                    <div class="form-group">
                        <label for="PR_DEN">Nº Días Entrega:</label>
                        <input type="number" id="PR_DEN" name="PR_DEN"  class="form-control" value="{{ old('PR_DEN') }}">
                    </div>

                    <!-- Cuenta Bancaria -->
                    <div class="form-group">
                        <label for="PR_IBAN">Cuenta Bancaria:</label>
                        <input type="text" id="PR_IBAN" name="PR_IBAN"  class="form-control" value="{{ old('PR_IBAN') }}" >
                    </div>

                    <!-- SWI -->
                    <div class="form-group">
                        <label for="PR_SWI">Swift:</label>
                        <input type="text" id="PR_SWI" name="PR_SWI"  class="form-control" value="{{ old('PR_SWI') }}" >
                    </div>

                    <!-- % Dto General -->
                    <div class="form-group">
                        <label for="PR_DTG">% Dto General:</label>
                        <input type="number" id="PR_DTG" step="0.01" min="0" max="100" name="PR_DTG"  class="form-control" value="{{ old('PR_DTG') }}">
                    </div>

                    <!-- % Dto Pronto Pago -->
                    <div class="form-group">
                        <label for="PR_DPP">% Dto Pronto Pago:</label>
                        <input type="number" id="PR_DPP" step="0.01" min="0" max="100" name="PR_DPP"  class="form-control" value="{{ old('PR_DPP') }}">
                    </div>

                    <!-- Forma Pago -->
                    <div class="form-group">
                        <label for="FP_DENO"><span class="asterisco">(*)</span> Forma Pago:</label>
                        <input type="hidden" name="PR_FPG" id="PR_FPG" class="form-control" value="{{ old('PR_FPG') }}">
                        <input type="text" aria-labelledby="PR_FPG" required="required" name="FP_DENO" id="FP_DENO" class="form-control" value="{{ old('FP_DENO') }}" readonly="readonly">
                        <button type="button" aria-labelledby="PR_FPG" class="in-form-btn buscar-clave-ajena" title="Búsqueda en ventana emergente"  data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="fpago" data-campos-mostrar="id,FP_DENO, FP_NVT, FP_CART, FP_TIPO" data-campos-cabecera="Código, Nombre F.Pago, Nº Vencimientos, ¿A Cartera?, Tipo" data-campos-clave-ajena="">
                            <i class="glyphicon glyphicon-search"></i>
                        </button>
                        <button type="button" aria-labelledby="PR_FPG" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)"  data-entidad="fpago" data-formulario="form-proveedores" data-clave-ajena="PR_FPG">
                            <i class="glyphicon glyphicon-plus-sign"></i>
                        </button>
                        <button type="button" aria-labelledby="PR_FPG" class="in-form-btn btn-borrar-campo" title="Quitar clave añadida"  data-entidad="fpago">
                            <i class="glyphicon glyphicon-minus-sign"></i>
                        </button>
                    </div>

                </div>

            </div>

            <!-- Pestaña 3 ------------------------------------------------------->
            <div id="tab3" class="tab-pane fade" style="padding: 25px">

                <div class="buttons-area clearfix">
                    <!-- borrar -->
                    <a class="borrar-proveedores btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                        <i class="glyphicon glyphicon-trash"></i> Borrar
                    </a>

                    <!-- buscar -->
                    <button type="button" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos">
                        <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </button>

                    <!-- nuevo -->
                    <button type="button" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="proveedores">
                        <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                    </button>

                    <!-- guardar -->
                    <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="proveedores">
                        <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                    </button>

                    <!-- Ayuda del formulario -->
                    <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_7">
                        <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                    </a>
                </div>

                <!-- Izquierda -->
                <div class="entity-form-left col-sm-6">
                    <!-- Observaciones -->
                    <div class="form-group">
                        <label for="PR_OBS">Observaciones:</label>
                        <textarea class="textarea-clase" id="PR_OBS" name="PR_OBS" rows="6" cols="52"> {{ old('PR_OBS') }}</textarea>
                    </div>
                </div>

                <!-- Derecha -->
                <div class="entity-form-right col-sm-6">
                    <!-- Contactos y Cargos -->
                    <div id="contactos_grid" class="form-group">
                        <label for="id_nombrecargo">Contactos y Cargos:</label>
                        <input aria-labelledby="contactos_grid" type="hidden" id="PR_CAR_" name="PR_CAR_"  class="form-control" value="{{ old('PR_CAR_') }}">
                        <input aria-labelledby="contactos_grid" type="hidden" id="PR_CAR" name="PR_CAR"  class="form-control" value="{{ old('PR_CAR') }}" data-tabla="tabla_pr_car">
                        <table class="table" id="form_pr_car">
                            <tbody><tr data-tipo=form>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_nombrecargo" placeholder="Nombre" data-requerido="required"></td>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_cargo" placeholder="Cargo"></td>
                                    <td><input aria-labelledby="contactos_grid" type="text" id="id_tlf" placeholder="Teléfono"></td>
                                    <td><input aria-labelledby="contactos_grid" type="email" id="id_email" placeholder="Email"></td>
                                    <td><button aria-labelledby="contactos_grid" type="button" class="in-form-btn datagrid-add" title="Añade los datos a la tabla de abajo correspondiente" data-form="form_pr_car" data-tabla="tabla_pr_car"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                    <td><button aria-labelledby="contactos_grid" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pr_car" data-tabla="tabla_pr_car"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                </tr>
                            </tbody>
                        </table>

                        <table id="tabla_pr_car" class="datagrid" data-form="form_pr_car" data-campo-rel="PR_CAR" data-cols-nograbables="" data-cols-novisibles="">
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


            <!-- Pestaña 4 ------------------------------------------------------->
            <div id="tab4" class="tab-pane fade" style="padding: 25px">
                <!-- Gestión Documental-->
                <div id="pr_ldoc_grid" class="form-group">
                    <label for="id_deno">Gestión Documental</label>
                    <input aria-labelledby="pr_ldoc_grid" type="hidden" id="PR_LDOC_" name="PR_LDOC_"  class="form-control" value="{{ old('PR_LDOC_') }}">
                    <input aria-labelledby="pr_ldoc_grid" type="hidden" id="PR_LDOC" name="PR_LDOC"  class="form-control" value="{{ old('PR_LDOC') }}" data-tabla="tabla_pr_ldoc">
                    <table class="table" id="form_pr_ldoc">
                        <tbody>
                            <tr data-tipo=form>
                                <td><input aria-labelledby="pr_ldoc_grid" type="text" id="id_deno" name="id_deno" value="" placeholder="Denominación" data-requerido="required"></td>
                                <td><input aria-labelledby="pr_ldoc_grid" type="text" id="id_fecha" name="id_fecha" value="" placeholder="Fecha" data-requerido="required" readonly="readonly"></td>
                                <td><input aria-labelledby="pr_ldoc_grid" type="text" id="id_autor" name="id_autor" value="" placeholder="Autor" data-requerido="required" readonly="readonly"></td>
                                <td><input aria-labelledby="pr_ldoc_grid" type="text" id="id_path" name="id_path" value="" placeholder="Ruta" data-requerido="required" readonly="readonly"></td>
                                <td><label class="in-form-btn documentacion" title="Abre el diálogo para selección de ficheros"><u>C</u>argar archivo <input aria-labelledby="pr_ldoc_grid" type="file" id="archivo-doc" class="documental" data-form="form_pr_ldoc" data-tabla="tabla_pr_ldoc" data-documental="proveedores" data-campo-documental="PR_LDOC"/><i class="glyphicon glyphicon-folder-open"></i></label></td>
                                <td><button aria-labelledby="pr_ldoc_grid" type="button" class="in-form-btn datagrid-ver-fichero" data-form="form_pr_ldoc" data-tabla="tabla_pr_ldoc" data-entidad="proveedores" title="Ver el fichero seleccionado"><i class="glyphicon glyphicon-eye-open"></i>
                                    </button></td>
                                <td><button aria-labelledby="pr_ldoc_grid" type="button" class="in-form-btn datagrid-add-documental" data-form="form_pr_ldoc" data-tabla="tabla_pr_ldoc"><i class="glyphicon glyphicon-plus-sign"></i></button></td>
                                <td><button aria-labelledby="pr_ldoc_grid" type="button" class="in-form-btn datagrid-rem" title="Elimina los datos de la fila seleccionada en la tabla correspondiente" data-form="form_pr_ldoc" data-tabla="tabla_pr_ldoc"><i class="glyphicon glyphicon-minus-sign"></i></button></td>
                                              </tr>
                        </tbody>
                    </table>

                    <table id="tabla_pr_ldoc" class="datagrid" data-form="form_pr_ldoc" data-campo-rel="PR_LDOC" data-cols-nograbables="4" data-cols-novisibles="" data-cols-calculadas="4">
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


            <input type="hidden" data-entidad="proveedores" data-campos="id,PR_DENO,PR_CIF,PR_DOM,PR_CDP,PR_POB,PR_PROV,PR_CDPA,PA_PAIS,PR_TEL,PR_FAX,PR_ACTI,PR_FUC,PR_WEB,PR_EMA,PR_CCF,PR_CCE,PR_TRS,PR_DEN,PR_IBAN,PR_SWI,PR_DTG,PR_DPP,PR_FPG,FP_DENO" data-campos-boleanos="" data-campos-select="PR_TIPO,PR_BLQ,PR_TIV" data-campos-grid="PR_CAR,PR_LDOC" data-campos-textarea="PR_OBS" data-campos-ajenas="">
            <input type="hidden" data-entidad="fpago" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PR_FPG,FP_DENO">
            <input type="hidden" data-entidad="paises" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PR_CDPA,PA_PAIS">
            <input type="hidden" data-entidad="postal" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea="" data-campos-ajenas="id|PR_CDP,PO_POB|PR_POB,PO_PRV|PR_PROV,PO_PAIS|PR_CDPA,PA_PAIS">
            <!--<input type="hidden" data-entidad="clietes" data-campos="" data-campos-boleanos="" data-campos-select="" data-campos-grid="" data-campos-textarea=""data-campos-ajenas="id|AV_CCL,CL_DENO,CL_POB,CL_TEL,CL_FPAG|AV_FP,FP_DENO,CL_DTO|AV_DTG,CL_DTPP|AV_DTP,CL_VEN|AV_VD,VD_DENO,CL_TRS|AV_TRS,PR_DENO">-->

            <div class="buttons-area clearfix">
                <!-- borrar -->
                <a id="teclado-borrar" class="borrar-proveedores btn btn-custom btn-custom-red" onClick="javascript: return confirm('¿Desea eliminar este registro?');" href="#">
                    <i class="glyphicon glyphicon-trash"></i> Borrar
                </a>

                <!-- buscar -->
                <button type="button" id="teclado-buscar" class="buscar-btn btn btn-custom btn-custom-blue" title="Abre una nueva ventana emergente" data-toggle="modal" data-target="#formulario-busqueda" data-backdrop="static" data-keyboard="false" data-entidad="proveedores" data-campos-mostrar="id,PR_DENO, PR_DOM, PR_POB, PR_EMA, PR_TEL" data-campos-cabecera="Proveedor, Nombre Proveedor, Domicilio, Población, E-mail, Teléfonos">
                    <i class="glyphicon glyphicon-search"></i> <u>B</u>uscar&nbsp;&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </button>

                <!-- nuevo -->
                <button type="button" id="teclado-nuevo" class="nuevo-btn btn btn-custom btn-custom-blue" data-entidad="proveedores">
                    <i class="glyphicon glyphicon-plus-sign"></i> <u>N</u>uevo
                </button>

                <!-- guardar -->
                <button type="submit" onClick="javascript: return confirm('¿Desea guardar este registro?');" id="teclado-guardar" class="guardar-btn btn btn-custom btn-custom-blue"  data-entidad="proveedores">
                    <i class="glyphicon glyphicon-save"></i> <u>G</u>uardar
                </button>

                <!-- Ayuda del formulario -->
                <a class="btn btn-custom ayuda-formulario" target="_blank" href="/ayuda#line2_7">
                    <i class="glyphicon glyphicon-question-sign"></i> Ayuda del formulario&nbsp;<i class="glyphicon glyphicon-new-window"></i>
                </a>

            </div>
            <!-- Fin del formulario de proveedores -->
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
        sessionStorage.entidad = 'proveedores';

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
        if (sessionStorage.formulario_obj && sessionStorage.origen === 'proveedores') {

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
        $('#form-proveedores').attr('action', '/' + sessionStorage.accion + '_en_proveedores');

        if (sessionStorage.accion === 'actualizar') {
            // asignamos la ruta y la id del registro al botón de borrar
            id = "{{ old('id') }}";
            $('.borrar-' + sessionStorage.entidad).attr('href', '/borrar_en_' + sessionStorage.entidad + '/' + id);
        }
    });
</script>
@include('layouts.formulario_busqueda')

@endsection
