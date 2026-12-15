<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!-->
<html lang="es">
<!--<![endif]-->

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ay_cer · CRM Tile Peak | Documentación</title>

    <link rel="shortcut icon" href="images/favicon.ico?v=tilepeak" type="image/x-icon">

    <link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.3.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/stroke.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/prettyPhoto.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <link rel="stylesheet" type="text/css" href="js/syntax-highlighter/styles/shCore.css" media="all">
    <link rel="stylesheet" type="text/css" href="js/syntax-highlighter/styles/shThemeRDark.css" media="all">

    <!-- CUSTOM -->
    <link rel="stylesheet" type="text/css" href="css/custom_ayuda.css">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

    <div id="wrapper">

        <div class="container">

            <section id="top" class="section docs-heading">

                <div class="row">
                    <div class="col-md-12">
                        <div class="big-title text-center">
                            <h1>Manual ay_CRM</h1>
                            <h2 class="lead">Documentación ay_CRM | Versión 1.0</h2>
                            @if ($nombreUsuario == "diego.dvl" || $nombreUsuario == "ximo" || $nombreUsuario == "francisco")
                            <button type="button" id="exportar-pdf" class="exportar-ayuda btn btn-custom btn-custom-blue">
                                <i class="glyphicon glyphicon-print"></i> Exportar PDF
                            </button>
                            @endif
                        </div>
                        <!-- end title -->

                    </div>
                    <!-- end 12 -->
                </div>

                <!-- end row -->

                <hr>

            </section>
            <!-- end section -->

            <div class="row">
                <div class="col-md-3">
                    <nav class="docs-sidebar" data-spy="affix" data-offset-top="300" data-offset-bottom="200" role="navigation">
                        <ul class="nav">
                            @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                            <li><a href="#line1">Descripción</a></li>
                            @endif
                            @if (in_array(auth()->user()->role, ['crm','administrador', 'almacen', 'comercial']))
                            <li><a href="#line7">CRM</a>
                                <ul class="nav">
                                    <li><a href="#line7_2">Visitas</a></li>
                                </ul>
                            </li>
                            @endif
                            @if (in_array(auth()->user()->role, ['crm','administrador', 'almacen', 'comercial']))
                            <li><a href="#line10">Componentes Aplicación</a>
                                <ul class="nav">
                                    <li><a href="#line10_1">Formularios de búsqueda</a></li>
                                    <li><a href="#line10_2">Claves ajenas</a></li>
                                    <li><a href="#line10_3">Tablas / Grids</a></li>
                                    <li><a href="#line10_4">Atajos de teclado</a></li>
                                </ul>
                            </li>
                            @endif
                        </ul>
                    </nav >
                </div>
                <div class="col-md-9">
                    <section class="welcome">

                        <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Introducción</h2>
                                <hr class="hr-ayuda">
                                <div class="row">

                                    <div class="col-md-12 full">

                                        <div>
                                            <p>La aplicación de gestión ay_sumi ha sido diseñada para cubrir los objetivos de software de gestión de empresas comerciales en general.
                                            </p>
                                            <p>
                                                ay_sumi, es multiempresa y multiejercicio, permite por tanto realizar el control y seguimiento de varias empresas o bien de varios ejercicios de la misma empresa. El número de empresas o ejercicios que se pueden gestionar es bastante grande debido a la optimización que usa gsBase para el almacenamiento de datos.
                                            </p>
                                            <p>
                                                Una vez seleccionado el ejercicio o empresa, es posible acceder al menú general de la aplicación. El navegador de cliente gsBase le permite acceder de forma fácil a todos los puntos de la aplicación con un click de ratón. Aquellos puntos que se usan menos frecuentemente están disponibles en el menú desplegable de ay_sumi. Obsérvese cómo los puntos de la aplicación están organizados por columnas y subcolumnas y situados de forma estratégica y perfectamente pensados para recordar más fácilmente.
                                            </p>

                                        </div>
                                    </div>

                                </div>
                                <!-- end row -->
                            </div>
                        </div>
                    </section>
                    @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                    <section id="line1" class="section">

                        <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Descripción<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>

                            <!-- end col -->
                        </div>

                        <!-- end row -->

                        <div class="row">
                            <div class="col-md-12">
                                <p>En primer lugar, mostraremos los principales componentes de la aplicación y como podemos movernos a través de él</p>

                                <h3>Menú Principal</h3>
                                <img src="https://aycloud.selfip.net/images/menu_principal.png" alt="menu_principal" class="img-responsive img-thumbnail">
                                <p>Este es el aspecto que tomará el menú principal una vez entremos a la aplicación con nuestro usuario y contraseña.</p>

                                <h3 id="zona_usuario">Zona Usuario</h3>
                                <img src="https://aycloud.selfip.net/images/menu_usuario.png" alt="menu_usuario" class="img-responsive img-thumbnail">
                                <p>Desde esta zona, podremos salir de la aplicación así como acceder a este documento de ayuda. Disponemos
                                    de un Mapa Web para tener una visión general de los componentes de la aplicación. Además, indica el usuario
                                    con el que hemos accedido a la aplicación</p>

                                <h3>Archivos</h3>
                                <img src="https://aycloud.selfip.net/images/menu_completo.png" alt="menu_completo" class="img-responsive img-thumbnail">
                                <p>Seleccionando cualquier pestaña del menú principal, accederemos a los archivos disponibles. En este caso, hemos seleccionado
                                la opción de 'Archivos' quedando así está marcada y mostrando los elementos disponibles en ella.</p>


                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->


                    </section>
                    <!-- end section -->
                    @endif
                    @if (in_array(auth()->user()->role, ['crm','administrador', 'almacen', 'comercial']))
                    <!--CRM-->
                    <section id="line7" class="section">

                         <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">CRM <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                            <p>El módulo de CRM (Gestión de relaciones con los clientes) nos permite gestionar las capacidades que ayudan a nuestra empresa a gestionar las relaciones
                                con los clientes de una manera organizada. </p>

                        <div class="row">
                            <h3 id="line7_2">Visitas<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Desde este formulario tendremos la opción de llevar un control de visitas que realizamos a nuestro clientes.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/CRM/visitas_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/CRM/visitas_general.png" alt="visitas_general" class="img-responsive img-thumbnail"></a>
                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará la visita, será autogenerado. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realiza la visita. </li>
                                        <li><strong>Hora</strong> - Hora en la que se realiza la visita. </li>
                                        <li><strong>Acción Comercial</strong> - Acción comercial asociada a la visita. </li>
                                        <li><strong>Estado</strong> - P (Pendiente), R (Resuelta), A (Archivada). Indica el estado en el que se encuentra la visita</li>
                                        <li><strong>Fecha Resolución</strong> - Fecha asociada a la resolución de la visita. </li>
                                        <li><strong>¿Visitado?</strong> - S (Sí Visitado) o N (No Visitado). Indica si hemos visitado o no al cliente. </li>
                                        <li><strong>Persona de Contacto</strong> - Persona perteneciente al cliente asociado a la visita. </li>
                                        <li><strong>Cliente</strong> - Cliente asociado a la visita. </li>
                                        <li><strong>Tipo</strong> - Tipo asociado al cliente. </li>
                                        <li><strong>Usuario</strong> - Usuario ay_sumi que genera el registro de la visita. <a href="#zona_usuario"><b>Ir a Zona Usuario</b></a></li>
                                        <li><strong>Vendedor</strong> - Vendedor asociado a la visita. </li>
                                        <li><strong>Hora Real</strong> - Hora en la que se realiza la visita. </li>
                                        <li><strong>Horas</strong> - Número de horas que ocupa la visita. </li>
                                        <li><strong>Kms</strong> - En caso de desplazamiento, kilómetros realizados asociados a la visita.de la visita. </li>
                                        <li><strong>Dietas</strong> - Importe de las posibles dietas asociadas al cliente. </li>
                                        <li><strong>Descripción Tarea Realizada</strong> - Descripción general asociado de la tarea realizada asociada a la visita. </li>
                                        <li><strong>Resultado Observaciones</strong> - Enumeración de las distintas observaciones realizadas en la visita. </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                        <!-- end row -->
                    </section>
                    <!--CRM-->
                    @endif
                    @if (in_array(auth()->user()->role, ['crm','administrador', 'almacen', 'comercial']))
                    <!--COMPONENTES APLICACIÓN-->
                    <section id="line10" class="section">
                        <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Componentes Aplicación<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>

                        </div>

                        <p>En el presente apartado detallaremos los distintos elementos que componene 'ay_sumi'. Desde los formularios de búsqueda hasta los atajos de teclado para realizar las acciones disponibles.

                        </p>

                        <div class="row">
                            <h3 id="line10_1">Formularios de búsqueda <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">La mayoría de entidades disponibles en ay_sumi dispone de un formulario de busqueda a través del botón correspondiente de <a href="images/componentes/form_busqueda_boton.png" data-rel="prettyPhoto">Buscar</a>,
                                si pulsamos en él, se abrirá una ventana emergente donde listará los registros pertenecientes a la entidad donde nos encontremos. Es decir, si estamos dentro de clientes, mostrará
                                un listado de clientes y sus características <a href="images/componentes/busqueda_clientes.png" data-rel="prettyPhoto">ver imagen</a>.
                            </p>
                            <hr>
                            <h4>Búsqueda</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/componentes/busqueda_texto.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/componentes/busqueda_texto.png" alt="busqueda_texto" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <p class="parrafos-definicion">
                                        Como se observa en la imagen de la izquierda, cuando introducimos cualquier palabra en el campo de 'Búsqueda', automáticamente
                                        se filtrarán los registros que dispongan del texto introducido. En este caso, al escribir la palabra 'Castellón', se muestran
                                        los clientes en los que su población tienen dicha palabra.
                                    </p>
                                </div>
                            </div>

                            <h4>Expotar Excel</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/componentes/dialogo_exportar_excel.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/componentes/dialogo_exportar_excel.png" alt="dialogo_exportar_excel" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <p class="parrafos-definicion">
                                        Haciendo click sobre este botón <a href="images/componentes/boton_exportar_excel.png" data-rel="prettyPhoto">ver imagen</a>, la aplicación recogerá automáticamente
                                        todos los registros mostrados en el formulario de búsqueda y abrirá el típico diálogo de navegador de Abrir/Guardar fichero, en este caso un fichero .xls (Hoja de
                                        cálculo de Microsoft Office Excel). En la imgen de la izquierda puede observarse el resultado.
                                    </p>
                                </div>
                            </div>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line10_2">Claves ajenas <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Algunos de los formularios disponibles en la aplicacion disponen de lo que se conoce como 'Claves ajenas', que no son más que entidades que pertenecen a la misma aplicación.
                                Por ejemplo, nos encontamos en el formulario de clientes y al querer asociar un país con este nos aparece el siguiente campo <a href="images/componentes/clave_ajena_general.png" data-rel="prettyPhoto">ver imagen</a>,
                                donde pulsando sobre el icono de la lupa se abrirá una ventana emergente mostrandos los países disponibles. Al seleccionar uno, se cerrará automáticamente el diálogo y cargará en el formulario de clientes
                                el valor correspondiente del pais elegido <a href="images/componentes/clave_ajena_seleccionada.png" data-rel="prettyPhoto">ver imagen</a>.
                                <br><br>
                                Otra de las opciones es quitar la clave ajena asociada al registro, pulsando sobre el botón de '-' <a href="images/componentes/quitar_clave_ajena.png" data-rel="prettyPhoto">ver imagen</a>, esto
                                dejara en blanco el campo país.
                                <br><br>
                                Por ultimo, el icono '+' nos permite añadir/editar esa clave ajena. Al pulsar sobre este boton, nos llevará al formulario corrsepondiente dodne tendremos
                                la opción de añadir/editar el registro <a href="images/componentes/editar_clave_ajena.png" data-rel="prettyPhoto">ver imagen</a>, en este caso estariamos con la opción de editar.
                            </p>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line10_3">Tablas / Grids<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este tipo de campos es muy util cuando se requiere almacenar informacion conjunta de una manera ordenada. Se componene de un número de columnas
                            predefinido así como botones de buscar,añadir y eliminar. Algunas tablas solo disponen de las opciones añadir y eliminar.</p>
                            <hr>
                            <h4>Ejemplo de Tabla con buscar/añadir/eliminar</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/componentes/tabla_tresopciones.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/componentes/tabla_tresopciones.png" alt="tabla_tresopciones" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <p class="parrafos-definicion">
                                        En la imagen de la izquierda se observa una tabla con distintas columnas (algunas editables, otras no) y con botones para búsqueda, añadir o quitar.
                                        <br><br>
                                        En la primera columna, 'Articulo', se encuentra un botón de lupa que al pulsar sobre él, nos mostrará en un lista los artículos disponibles en la aplicación,
                                        al pulsar sobre un registro que deseemos, los trasladará a la tabla rellenando algunos campos y al pulsar sobre el botón de '+' (añadir fila a la tabla) quedará
                                        en la tabla de abajo el registro seleccionado con los campos que se hayan rellenado <a href="images/componentes/tabla_tresopciones_rellena.png" data-rel="prettyPhoto">ver imagen</a>.
                                        <br>
                                        Para modificar o eliminar ese registro de la tabla, deberemos pulsar sobre y éste quedará marcado <a href="images/componentes/tabla_tresopciones_seleccionado.png" data-rel="prettyPhoto">ver imagen</a>, rellenando
                                        así en los campos de entrada el registro seleccionado. Si pulsamos sobre el botón de '+' modificará la línea de la tabla con los datos introducidos, en caso de pulsar sobre
                                        el botón '-' eliminará la fila.
                                    </p>
                                </div>
                            </div>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line10_4">Atajos de teclado<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">A continuación se mostrarán los atajos disponibles de teclado para las distintas opciones/funcionalidades de las que se componen ay_sumi.
                            Típicamente, las teclas de acceso siempre serán tres empezando siempre con Ctrl + Alt y la letra subrayada que se observer en el botón. En los ejemplos siguientes se detallarán.</p>
                            <hr>
                            <h4>Atajos</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/componentes/atajo_guardar.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/componentes/atajo_guardar.png" alt="atajo_guardar" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Teclas</strong> - Por ejemplo, la opción de guardar será Ctrl + Alt + G (imagen izquierda). Para el resto de opciones, pulsar la tecla correspondiente señalada.</li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Atajos en tablas/grids</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/componentes/teclado_qwerty_esp.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/componentes/teclado_qwerty_esp.png" alt="teclado_qwerty_esp" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Añadir Fila</strong> - Para añadir una fila a la tabla, debemos pulsar la combinación Ctrl + Alt + '+' (marcado en rojo).</li>
                                        <li><strong>Quitar Fila</strong> - Para quitar una fila de la tabla, debemos pulsar la combinación Ctrl + Alt + '-' (marcado en amarillo).</li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Navegación</h4>
                            <p class="parrafos-definicion">
                                        Cuando se entra a la aplicación ay_sumi y nos movemos con la tecla 'TABULADOR' en las opciones que esten disponibles, se punteara indicando que el foco
                                        se encuentra en esa opción las opciones del menú y los campos de entrada, resutlados de una búsqueda o cualquier otro tipo, tendrán un fondo predefinido.(ejemplos en las imágenes de abajo).
                            </p>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/componentes/navegacion_1.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/componentes/navegacion_1.png" alt="navegacion_1" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-4">
                                    <a href="images/componentes/navegacion_2.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/componentes/navegacion_2.png" alt="navegacion_2" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-4">
                                    <a href="images/componentes/navegacion_3.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/componentes/navegacion_3.png" alt="navegacion_3" class="img-responsive img-thumbnail"></a>
                                </div>
                            </div>

                        </div>
                    </section>
                    <!--COMPONENTES APLICACIÓN-->
                    @endif
                </div>
                <!-- // end .col -->

            </div>
            <!-- // end .row -->

        </div>
        <!-- // end container -->

    </div>
    <!-- end wrapper -->

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/retina.js"></script>
    <script src="js/jquery.fitvids.js"></script>
    <script src="js/wow.js"></script>
    <script src="js/jquery.prettyPhoto.js"></script>

    <!-- CUSTOM PLUGINS -->
    <script src="js/custom.js"></script>
    <script src="js/main.js"></script>

    <script src="js/syntax-highlighter/scripts/shCore.js"></script>
    <script src="js/syntax-highlighter/scripts/shBrushXml.js"></script>
    <script src="js/syntax-highlighter/scripts/shBrushCss.js"></script>
    <script src="js/syntax-highlighter/scripts/shBrushJScript.js"></script>
    <script>
        ////////////////////////////////////////////////////////////////////////////////
        // evento: clic en exportar PDF el manual ----------------------------------------------
        $('#exportar-pdf').on('click', function () {
            var documento = document;
            var s = new XMLSerializer();
            var string = s.serializeToString(documento);

            $.ajaxSetup({
            headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: 'POST',
                url: '/exportar_pdf_paso_1',
                data: {htmlString: string},
                success: function (data) {

                    //console.log((data);
                    location.assign('/exportar_pdf_paso_2');

                }, error: function (textStatus, errorThrown) {

                    //console.log((JSON.stringify(textStatus) + ' ' + errorThrown);
                }
            });
        });

    </script>
</body>

</html>

