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

    <title>ay_sumi | Documentación | Amplya</title>

    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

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
                            <h1>Manual ay_sumi</h1>
                            <h2 class="lead">Documentación ay_sumi | Versión 1.0</h2>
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
                            <li><a href="#line2">Archivos</a>
                                <ul class="nav">
                                    <li><a href="#line2_1">Formas de Pago</a></li>
                                    <li><a href="#line2_2">Tarifas</a></li>
                                    <li><a href="#line2_3">Grupos/Familias</a></li>
                                    <li><a href="#line2_4">Sectores</a></li>
                                    <li><a href="#line2_5">Zonas</a></li>
                                    <li><a href="#line2_6">Clientes</a></li>
                                    <li><a href="#line2_7">Proveedores</a></li>
                                    <li><a href="#line2_8">Artículos</a></li>
                                    <li><a href="#line2_9">Almacenes</a></li>
                                    <li><a href="#line2_10">Bancos</a></li>
                                    <li><a href="#line2_11">Vendedores</a></li>
                                    <li><a href="#line2_12">Acciones Comerciales</a></li>
                                    <li><a href="#line2_13">Gestión Documental</a></li>
                                </ul>
                            </li>
                            <li><a href="#line3">Compras</a>
                                 <ul class="nav">
                                    <li><a href="#line3_1">Pedidos</a></li>
                                    <li><a href="#line3_2">Albaranes</a></li>
                                    <li><a href="#line3_3">Facturas</a></li>
                                </ul>
                            </li>
                            <li><a href="#line4">Ventas</a>
                                <ul class="nav">
                                    <li><a href="#line4_0">Estudio Obra</a></li>
                                    <li><a href="#line4_1">Pedidos</a></li>
                                    <li><a href="#line4_2">Albaranes</a></li>
                                    <li><a href="#line4_3">Facturas</a></li>
                                    <li><a href="#line4_4">Impresión Docs. de Ventas</a></li>
                                </ul>
                            </li>
                            <li><a href="#line5">Almacén</a>
                                <ul class="nav">
                                    <li><a href="#line5_1">Inventario</a></li>
                                    <li><a href="#line5_2">Trasvases</a></li>
                                    <li><a href="#line5_3">Reposición Automática</a></li>
                                </ul>
                            </li>
                            <li><a href="#line6">Tesorería</a>
                                <ul class="nav">
                                    <li><a href="#line6_1">Cartera Cobros</a></li>
                                    <li><a href="#line6_2">Remesas Cobros</a></li>
                                    <li><a href="#line6_3">Cartera Pagos</a></li>
                                    <li><a href="#line6_4">Remesas Pagos</a></li>
                                    <li><a href="#line6_5">Movimientos Caja/Bancos</a></li>
                                    <li><a href="#line6_6">Previsión Tesorería</a></li>
                                </ul>
                            </li>
                            @endif
                            @if (in_array(auth()->user()->role, ['crm','administrador', 'almacen', 'comercial']))
                             <li><a href="#line7">CRM</a>
                                <ul class="nav">
                                    <li><a href="#line7_1">Llamadas</a></li>
                                    <li><a href="#line7_2">Visitas</a></li>
                                </ul>
                             @endif
                             @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                            </li>
                             <li><a href="#line8">S.A.T & Producción</a>
                                <ul class="nav">
                                    <li><a href="#line8_1">Apertura de Asistencias</a></li>
                                    <li><a href="#line8_2">Máquinas</a></li>
                                    <li><a href="#line8_3">Partes de Producción</a></li>
                                    <li><a href="#line8_4">Posibilidades de Producción</a></li>
                                    <li><a href="#line8_5">Necesidades de Producción</a></li>
                                </ul>
                            </li>
                            <li><a href="#line9">Utilidades</a>
                                <ul class="nav">
                                    <li><a href="#line9_1">Conexión Contable</a></li>
                                    <li><a href="#line9_2">Importación Tarifas</a></li>
                                    <li><a href="#line9_3">Parámetros</a></li>
                                    <li><a href="#line9_4">E-mails Enviados</a></li>
                                    <li><a href="#line9_5">Incidencias Doc</a></li>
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
                    @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                    <section id="line2" class="section">

                         <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Archivos <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                            <p>Gran parte del esfuerzo de nuestra empresa para el diseño de programas se centra en la ergonomía (en otras palabras, simplificar al máximo las tareas de usuario). Describimos a continuación los archivos básicos de la aplicación así como los atributos pertenecientes a ellos.</p>

                        <div class="row">
                            <h3 id="line2_1">Formas de Pago <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Ventana en la que podemos definir las formas de pago que normalmente utilizaremos.</p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/fpago.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/fpago.png" alt="fpago" class="img-responsive img-thumbnail"></a>
                            </div>
                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Código</strong> - Código único que identificará la forma de pago, será autogenerado.</li>
                                    <li><strong>Denominación</strong> - Nombre con el cuál definiremos la forma de pago.</li>
                                    <li><strong>Nº de Vencimientos</strong> - Indica el número de vencimientos con los que se realizará en pago/cobro.</li>
                                    <li><strong>¿A Cartera?</strong> -  S (sí) o N (no). Indica si la aplicación debe pasar automáticamente los pagos/cobros a la cartera de pagos/cobros cuando se utilice este tipo de pago/cobro.</li>
                                    <li><strong>Tipo</strong> - Tipo de documento.</li>
                                    <li><strong>Días</strong> - Número de días que indicará el final de cada uno de los vencimientos.</li>
                                </ul>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_2">Tarifas de precios <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Ventana en la que podemos definir las distintas tarifas que se podrán aplicar.</p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/tarifa.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/tarifa.png" alt="tarifa" class="img-responsive img-thumbnail"></a>
                            </div>

                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Código</strong> - Código único que identificará la tarifa, será autogenerado.</li>
                                    <li><strong>Denominación</strong> - Nombre con el cuál definiremos la tarifa.</li>
                                </ul>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_3">Grupos/Familias <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En esta ventana se definen las familias y los grupos de forma jerarquizada. Por ejemplo, supongamos que a los grupos les asignamos 2 dígitos y a las familias 4 (si usamos números tendremos posibilidad de 99 grupos y dentro de cada grupo 99 familias), una posible codificación para una empresa que venda productos informáticos sería.</p>
                            <div>
                                <ol>
                                <li><strong>00</strong> Ordenadores portátiles
                                    <ul>
                                      <li><strong><u>00</u></strong>01 HP</li>
                                      <li><strong><u>00</u></strong>02 Dell</li>
                                      <li><strong><u>00</u></strong>03 Toshiba</li>
                                    </ul>
                                </li>
                                <li><strong>01</strong> Periféricos
                                    <ul>
                                      <li><strong><u>01</u></strong>01 Ratón</li>
                                      <li><strong><u>01</u></strong>02 Teclado</li>
                                      <li><strong><u>01</u></strong>03 Impresoras Láser</li>
                                      <li><strong><u>01</u></strong>04 Monitores</li>
                                      <li><strong><u>01</u></strong>05 Módems</li>
                                    </ul>
                                </li>
                                <li><strong>02</strong> Sistemas Operativos
                                    <ul>
                                      <li><strong><u>02</u></strong>01 Linux</li>
                                      <li><strong><u>02</u></strong>02 Windows</li>
                                      <li><strong><u>02</u></strong>03 Otros</li>
                                    </ul>
                                </li>
                                </ol>
                            </div>
                            <p class="parrafos-definicion">En este ejemplo, Ordenadores portátiles, Periféricos y Sistemas Operativos son los grupos, el resto son familias dentro de éstos.
                                Obsérvese que a la hora de contabilizar facturas emitidas o recibidas es posible hacerlo por grupos y familias, además de permitir subdividir las cuentas de ingresos y gastos, por ejemplo, a nivel de grupos.
                            </p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/familia.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/familia.png" alt="familia" class="img-responsive img-thumbnail"></a>
                            </div>

                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Código</strong> - Código único que identificará el/la grupo/familia, será autogenerado.</li>
                                    <li><strong>Denominación</strong> - Nombre con el cuál definiremos el/la grupo/familia.</li>
                                    <li><strong>¿Comercio electrónico?</strong> -  S (sí) o N (no). Indica si la aplicación es un comercio electrónico.</li>
                                </ul>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_4">Sectores <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Ventana en la que podemos definir los distintos sectores que se podrán asociar posteriormente con nuestros clientes, artículos, etc.</p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/sectores.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/sectores.png" alt="sectores" class="img-responsive img-thumbnail"></a>
                            </div>

                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Código</strong> - Código único que identificará el sector, será autogenerado.</li>
                                    <li><strong>Denominación</strong> - Nombre con el cuál definiremos el sector.</li>
                                </ul>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_5">Zonas <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Ventana en la que podemos definir las distintas zonas de actuación de nuestra empresa que se podrán asociar posteriormente con nuestros clientes, etc.</p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/zonas.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/zonas.png" alt="zonas" class="img-responsive img-thumbnail"></a>
                            </div>

                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Código</strong> - Código único que identificará la zona, será autogenerado.</li>
                                    <li><strong>Denominación</strong> - Nombre con el cuál definiremos la zona.</li>
                                </ul>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_6">Clientes <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En esta ventana se almacenan los datos de cada uno de nuestros clientes o deudores.
                                Además de datos de identificación, se incluyen datos de zona, actividad, delegaciones de cliente, contactos y
                                cargos. En la pestaña de condiciones nos permitirá definir los datos referente a las cuentas, tarifas, formas de pago, etc.
                                El archivo se completa con la de precios, dónde podremos definir desde precios especiales para determinados artículos así como
                                descuentos especiales por familias.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                            <!--Falta incluir el resto de imágenes-->
                                <div class="col-md-4">
                                    <a href="images/archivos/clientes_general_1.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/clientes_general_1.png" alt="clientes_general_1" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al cliente, será autogenerado. </li>
                                        <li><strong>Denominación</strong> - Nombre con el cuál definiremos al cliente. </li>
                                        <li><strong>Nombre comercial</strong> - Nombre comercial que asignaremos al cliente. </li>
                                        <li><strong><abbr title="Código de Identificación Fiscal">CIF</abbr></strong> - CIF asignado al cliente. </li>
                                        <li><strong>Domicilio</strong> - Domicilio asignado al cliente. </li>
                                        <li><strong>Código Postal</strong> - Código Postal asignado al cliente. </li>
                                        <li><strong>Población</strong> - Población asignada al cliente. </li>
                                        <li><strong>Provincia</strong> - Provincia asignada al cliente. </li>
                                        <li><strong>País</strong> - País asignado al cliente. </li>
                                        <li><strong>Teléfonos</strong> - Teléfonos asignados al cliente. </li>
                                        <li><strong>Fax</strong> - Fax asignado al cliente. </li>
                                        <!--¿Tipos de cliente?-->
                                        <li><strong>Tipo</strong> - Letra que identificará el tipo de cliente. </li>
                                        <li><strong>Web</strong> - Web asignada al cliente. </li>
                                        <li><strong>Email</strong> - Email asignado al cliente. </li>
                                        <li><strong>Sector</strong> - Sector asignado al cliente. </li>
                                        <li><strong>Actividad</strong> - Actividad asignada al cliente. </li>
                                        <li><strong>Zona</strong> - Zona asignada al cliente. </li>
                                        <li><strong>Observaciones</strong> - Observaciones del cliente. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Contactos y Cargos + Delegaciones</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/clientes_general_2.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/clientes_general_2.png" alt="clientes_general_2" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Contactos y Cargos</strong> - Contactos/Cargos asociados al cliente. </li>
                                        <li><strong>Delelgaciones</strong> - Delegaciones asociadas al cliente. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Condiciones</h4>
                            <!--Esto debe pertenecer a la clase row-->
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/clientes_condiciones.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/clientes_condiciones.png" alt="clientes_condiciones" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Cuenta Contable Facturas</strong> - Cuentas contable facturas asociada al cliente. </li>
                                        <li><strong>Cuenta Contable Efectos</strong> - Cuentas contable efectos asociada al cliente. </li>
                                        <li><strong>Tarifa </strong> - Tarifa de precio sasociada al cliente.</li>
                                        <li><strong>Forma Pago</strong> - Forma de pago asociada al cliente. </li>
                                        <li><strong>% <abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado al cliente. </li>
                                        <li><strong>% <abbr title="Descuento">Dto</abbr> Pronto Pago</strong> - Descuento pronto pago asociada al cliente. </li>
                                        <li><strong>Bloqueado</strong> - S (sí) o vacío. Indica si el cliente está bloqueado.</li>
                                        <li><strong>Tipo <abbr title="Impuesto al Valor Añadido">IVA</abbr></strong> - (0,1,2,3,4) IVA al que se atiene el cliente. </li>
                                        <li><strong>Cuenta Bancaria</strong> - Cuenta bancaria asociada al cliente. </li>
                                        <li><strong>Fecha Creación</strong> - Fecha en la que se creó el cliente. </li>
                                        <li><strong>Fecha Ult. Venta</strong> - Fecha de la última venta asociada al cliente. </li>
                                        <li><strong>Vendedor</strong> - Vendedor asociado al cliente. </li>
                                        <li><strong>Transportista</strong> - Transportista asociado al cliente. </li>
                                        <li><strong>Crédito Actual</strong> - Importe del crédito actual asociado al cliente, calculado de la siguiente manera: albaranes pendientes de facturar, facturas pendientes de cobora y cobros en cartera no vencidos. </li>
                                        <li><strong>Límite Crédito</strong> - Importe del límite crédito donde que se establece al cliente, si se excede este límite no deja realizar ventas. </li>

                                    </ul>
                                </div>
                            </div>

                            <h4>Precios</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/clientes_precios.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/clientes_precios.png" alt="clientes_precios" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Precios Especiales de Determinados Artículos</strong> - Desde esta tabla se pueden crear los precios y
                                            descuentos por línea asociados a determinados artículos, además éstos podrán estar sujetos a una tarifa de precios.

                                        </li>
                                        <li><strong>Descuentos Especiales por Familias</strong> - En esta tabla tenemos la opción de indicar los descuentos especiales
                                            por familias asociadas al cliente. Cuando se calcula el descuento por línea de un artículo, los valores de esta tabla
                                            se tienen en cuenta.

                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_7">Proveedores <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                                <p class="parrafos-definicion">En esta ventana se almacenan los datos de cada uno de nuestros proveedores y acreedores.
                                    Incluye datos de identificación. En la pestaña de condiciones nos permitirá definir los datos referente a las cuentas, tipos de <abbr title="Impuesto al Valor Añadido">IVA</abbr>, formas de pago, etc.
                                    La pestaña otros datos contiene un campo observaciones además de un grid para almacenar contactos/cargos
                                </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/proveedores_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/proveedores_general.png" alt="proveedores_general" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al proveedor, será autogenerado.  </li>
                                        <li><strong>Denominación</strong> - Nombre con el cuál definiremos al proveedor. </li>
                                        <li><strong>Nombre Comercial</strong> - Nombre con el cuál definiremos al proveedor. </li>
                                        <li><strong><abbr title="Código de Identificación Fiscal">CIF</abbr></strong> - CIF asignado al proveedor. </li>
                                        <li><strong>Domicilio</strong> - Domicilio asignado al proveedor. </li>
                                        <li><strong>Código Postal</strong> - Código Postal asignado al proveedor. </li>
                                        <li><strong>Población</strong> - Población asignada al proveedor. </li>
                                        <li><strong>Provincia</strong> - Provincia asignada al proveedor. </li>
                                        <li><strong>País</strong> - País asignado al proveedor. </li>
                                        <li><strong>Teléfonos</strong> - Teléfonos asignados al proveedor. </li>
                                        <li><strong>Fax</strong> - Fax asignado al proveedor. </li>
                                        <li><strong>Tipo</strong> - A (Acreedor). Indica si es proveedor/acreedor. </li>
                                        <li><strong>Actividad</strong> - Actividad asignada al proveedor. </li>
                                        <li><strong>Fecha Última Compra</strong> - Fecha de la última compra realizada por el proveedor.</li>
                                        <li><strong>Web</strong> - Web asignada al proveedor. </li>
                                        <li><strong>Email</strong> - Email asignado al proveedor. </li>

                                    </ul>
                                </div>
                            </div>

                            <h4>Condiciones</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/proveedores_condiciones.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/proveedores_condiciones.png" alt="proveedores_condiciones" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Cuenta Contable Facturas</strong> - Cuentas contable facturas asociada al proveedor. </li>
                                        <li><strong>Cuenta Contable Efectos</strong> - Cuentas contable efectos asociada al proveedor. </li>
                                        <li><strong>Bloqueado</strong> - S (sí) o vacío. Indica si el proveedor está bloqueado.</li>
                                        <li><strong>Tipo <abbr title="Impuesto al Valor Añadido">IVA</abbr></strong> - (0,1,2,3,4,5) IVA al que se atiene el proveedor. </li>
                                        <li><strong>Transportista usual</strong> - Transportista asociado al proveedor. </li>
                                        <li><strong>Nº Días Entrega</strong> - Número de días hábiles en los que el proveedor entrega la mercancía solicitada. </li>
                                        <li><strong>Cuenta Bancaria</strong> - Cuenta bancaria asociada al proveedor. </li>
                                        <li><strong>% <abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado al proveedor. </li>
                                        <li><strong>% <abbr title="Descuento">Dto</abbr> Pronto Pago</strong> - Descuento pronto pago asociada al proveedor. </li>
                                        <li><strong>Forma Pago</strong> - Forma de pago asociada al proveedor. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Otros datos</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/proveedores_otros_datos.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/proveedores_otros_datos.png" alt="proveedores_otros_datos" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Observaciones</strong> - Observaciones del proveedor. </li>
                                        <li><strong>Contactos y Cargos</strong> - Contactos/Cargos asociados al proveedor. </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_8">Artículos <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                                 <p class="parrafos-definicion">En este archivo se registran todos los artículos o productos que la empresa comercializa y/o fabrica.
                                 Al artículo se puede acceder por varias claves: código principal, referencia de proveedor, código de barras y otras referencias
                                 de proveedor, aunque es posible seleccionar por cualquier otro campo: descripción, familia, grupo, proveedor.
                                 </p>
                            <hr>

                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/articulos_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/articulos_general.png" alt="articulos" class="img-responsive img-thumbnail"></a>

                                </div>


                                <div class="col-md-8">
                                     <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al proveedor, será autogenerado.  </li>
                                        <li><strong>Denominación</strong> - Nombre con el cuál definiremos el artículo. </li>
                                        <li><strong>Referencia</strong> - Referencia asociada el artículo. </li>
                                        <li><strong>Código Barras</strong> - Código de barras asociado al artículo. </li>
                                        <li><strong>¿Stock?</strong> - S (sí) o N (no). Indica si hay stock del artículo. </li>
                                        <li><strong>Grupo</strong> - Es una forma de clasificar el artículo, dicho grupo debe de estar definido en el
                                                                    archivo de Familias y Grupos. Los grupos deben ser generales.
                                        </li>
                                        <li><strong>Familia</strong> - Las familias son subdivisiones dentro de los grupos (son menos generales que los grupos),
                                                                        también deben estar previamente definidas en el archivo de Familias y Grupos.
                                                                        Es conveniente definir una estructura jerarquizada para grupos y familias
                                        </li>
                                        <li><strong>Proveedor</strong> - Indica el proveedor principal asociado al artículo. </li>
                                        <li><strong>Precio Tarifa</strong> - Precio recomendado de venta por el fabricante o proveedor
                                                                             (puede ser precio de coste si el fabricante o proveedor trabaja a precios netos).
                                        </li>
                                        <li><strong><abbr title="Descuento">Dto</abbr></strong> - Porcentaje de descuento que el proveedor aplica sobre el precio de tarifa. </li>
                                        <li><strong>Precio Coste</strong> - Valor del precio de las compras realizadas, inicialmente se debe rellenar como el precio de tarifa menos el descuento</li>
                                        <li><strong>Precio Medio Coste</strong> - Precio medio de coste histórico, media ponderada de todas las compras efectuadas.
                                                                                    Puede ser también el número de euros comprados dividido por el número de unidades compradas.
                                        </li>
                                        <li><strong>Tipo <abbr title="Impuesto al Valor Añadido">IVA</abbr></strong> - (0,1,2,3). Tipo de IVA asociado al artículo. </li>
                                        <li><strong>PVP</strong> - Nombre con el cuál definiremos el artículo. </li>
                                        <li id="stock_almacenes"><strong>Stock por Almacenes</strong> - Tabla donde se presenta el stock actual valorado y dividido por los almacenes
                                                                                    de la empresa. Así como máximos, mínimos y cantidad a reponer mínima al realizar pedidos.
                                        </li>

                                    </ul>
                                </div>
                            </div>

                            <h4>Precios</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/articulos_precios.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/articulos_precios.png" alt="articulos_precios" class="img-responsive img-thumbnail"></a>

                                </div>


                                <div class="col-md-8">
                                     <ul class="columnas-diccionario">
                                        <li><strong>Precios Otros Proveedores</strong> - Consta de los precios de coste y descuentos con el cuál nos venden otros proveedor el artículo.  </li>
                                        <li><strong>Tarifas de Precios Especiales</strong> - Contiene otros precios de venta asociados a los clientes por el código de la tarifa
                                                                                            (estas tarifas son definidas en su propio formulario).
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Ofertas</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/articulos_ofertas.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/articulos_ofertas.png" alt="articulos_ofertas" class="img-responsive img-thumbnail"></a>

                                </div>


                                <div class="col-md-8">
                                     <ul class="columnas-diccionario">
                                        <li><strong>Ofertas de Venta</strong> - Si se incluye tarifa sólo se aplica a dicha tarifa, si se incluye tipo de cliente, sólo se aplica a los clientes del tipo especificado,
                                                                                si se incluyen unidades mínimo sólo se aplica la oferta para compras en unidades mayor o igual al número indicado. Los precios especiales
                                                                                en la ficha del cliente mandan sobre los precios de oferta.
                                        </li>
                                        <li><strong>Ofertas de Compra</strong> - Esta tabla se compone de las ofertas en precio y descuento entre dos fechas por proveedor.
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Web</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/articulos_web.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/articulos_web.png" alt="articulos_web" class="img-responsive img-thumbnail"></a>

                                </div>


                                <div class="col-md-8">
                                     <ul class="columnas-diccionario">
                                        <li><strong>Sitio web para descripción detalle</strong> - Descripción en la web asociada al artículo. </li>
                                        <!--Preguntar JC-->
                                        <li><strong>¿Comercio Electrónico?</strong> - Indica si es comercio electrónico</li>
                                        <li><strong>Descripción Extendida</strong> - Descripción extendida asociada al artículo</li>
                                        <!--Preguntar JC -->
                                        <li><strong>Descripción Técnica Comercio Electrónico</strong> - </li>
                                    </ul>
                                </div>
                            </div>


                            <h4>Escandallos</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/articulos_escandallos.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/articulos_escandallos.png" alt="articulos_escandallos" class="img-responsive img-thumbnail"></a>

                                </div>


                                <div class="col-md-8">
                                     <ul class="columnas-diccionario">
                                        <li><strong>Nº Unidades Escandallo</strong> - Indica el número de unidades que conforman la composición del producto. </li>
                                        <li><strong>¿Verificado?</strong> - Indica si ha sido verificado. </li>
                                        <li><strong>Fórmula de composición del producto</strong> - Artículos que compondrán el escandallo. En la imagen de la izquierda, vemos como el artículo 00005 y 00006
                                            (2 uds. ambos) forman una unidad de escandallo de este pack.</li>
                                        <li><strong>Artículos Alternativos</strong> - Posibles artículos alternativos para la elaboración del escandallo.</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_9">Almacenes <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">A través de este formulario se nos permitirá crear los almacenes de los que dispone la empresa.
                                </p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/almacenes.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/almacenes.png" alt="almacenes" class="img-responsive img-thumbnail"></a>
                            </div>

                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Código</strong> - Código único que identificará el almacén, será autogenerado.</li>
                                    <li><strong>Denominación</strong> - Nombre con el cuál definiremos el almacén.</li>
                                </ul>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_10">Bancos <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En esta ventana podemos definir los bancos y cajas con los que opera nuestra empresa.
                                </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/bancos_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/bancos_general.png" alt="bancos_general" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al banco o caja, será autogenerado. </li>
                                        <li><strong>Denominación</strong> - Nombre con el cuál definiremos al banco o caja. </li>
                                        <li><strong>Domicilio</strong> - Domicilio asociado al banco o caja. </li>
                                        <li><strong>Código Postal</strong> - Código Postal asociado al banco o caja. </li>
                                        <li><strong>Población</strong> - Población asociada al banco o caja. </li>
                                        <li><strong>Provincia</strong> - Provincia asociada al banco o caja. </li>
                                        <li><strong>Teléfono</strong> - Teléfonos asociados al banco o caja.. </li>
                                        <li><strong>Fax</strong> - Fax asociado al banco o caja. </li>
                                        <li><strong>Email</strong> - Email asociado al banco o caja.. </li>
                                        <li><strong>Cuenta Bancaria</strong> - Cuenta bancaria asociado al banco o caja. </li>
                                        <li><strong>Riesgo</strong> - Riesgo asociado al banco o caja. </li>
                                        <li><strong>Tipo</strong> - B (Banco) o C (Caja). Letra que identificará si es de tipo banco o caja. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Otros datos</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/archivos/bancos_otros_datos.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/bancos_otros_datos.png" alt="bancos_otros_datos" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al banco o caja. </li>
                                        <li><strong>Contactos</strong> - Contactos asociados al banco o caja. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_11">Vendedores <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este formulario nos permitirá definir y consultar los datos de los vendedores de la empresa.
                                </p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/vendedores.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/vendedores.png" alt="vendedores" class="img-responsive img-thumbnail"></a>
                            </div>

                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Código</strong> - Código único que identificará al vendedor, será autogenerado. </li>
                                    <li><strong>Nombre vendedor</strong> - Nombre con el cuál definiremos al vendedor. </li>
                                    <li><strong>Código Postal</strong> - Código Postal asociado al vendedor.</li>
                                    <li><strong>Población</strong> - Población asociada al vendedor.</li>
                                    <li><strong>Teléfono</strong> - Teléfono asociado al vendedor. </li>
                                    <li><strong>Email</strong> - Email asociado al vendedor. </li>
                                    <li><strong>Observaciones</strong> - Observaciones asociadas al vendedor. </li>
                                    <li><strong>Domicilio</strong> - Domicilio asociado al vendedor. </li>
                                    <li><strong>Provincia</strong> - Provincia asociada al vendedor. </li>
                                    <li><strong>Fax</strong> - Fax asociado al vendedor. </li>
                                    <li><strong><abbr title="Código de Identificación Fiscal">CIF</abbr>/<abbr title="Documental Nacional de Identidad">DNI</abbr></strong> - CIF/DNI asociado al vendedor. </li>
                                    <li><strong>Almacén</strong> - Almacén con el que el vendedor opera normalmente. </li>
                                    <li><strong>Departamento</strong> - Departamento asociado al vendedor. </li>
                                </ul>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->


                        <hr class="separador">

                        <div class="row">
                            <h3 id="line2_12">Acciones comerciales<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Ventana en la que podemos definir las distintas acciones comerciales que pueden realizarse en nuestra empresa.</p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/acciones_comerciales.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/acciones_comerciales.png" alt="zonas" class="img-responsive img-thumbnail"></a>
                            </div>

                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Código</strong> - Código único que identificará la zona, será autogenerado.</li>
                                    <li><strong>Denominación</strong> - Nombre con el cuál definiremos acción comercial.</li>
                                </ul>
                            </div>
                            <!-- end col -->
                        </div>

                         <hr class="separador">

                        <div class="row">
                            <h3 id="line2_13">Gestión Documental<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">El módulo de gestión documental es común a los siguientes ficheros: Clientes, Proveedores y Artículos (acceso subpestaña <a href="images/archivos/gestion_documental.png" data-rel="prettyPhoto">ver imagen</a>).
                            Nos permite relacionar documentos desde nuestro ordenador con las ventanas anteriormente mencionadas. A continuación, mostraremos un ejemplo con la gestión documental de clientes.</p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/archivos/gestion_documental_ejemplo.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/archivos/gestion_documental_ejemplo.png" alt="gestion_documental_ejemplo" class="img-responsive img-thumbnail"></a>
                            </div>

                            <div class="col-md-8">
                                <p class="parrafos-definicion">
                                    Desde el icono de <a href="images/archivos/gestion_documental_cargar.png" data-rel="prettyPhoto">cargar archivo</a> el navegador abrirá el asistente para
                                    cargar un fichero desde nuestro ordenador. Una vez el archivo sea cargado, la aplicación completará los campos fecha/autor/ruta y el usuario tendrá la opción
                                    de completar el campo <a href="images/archivos/gestion_documental_cargar_fichero.png" data-rel="prettyPhoto">denominación</a>. Por último, pulsamos sobre el botón más
                                    y se añadirá a la tabla de abajo tal y como se muestra en la imagen de la izquierda.
                                    <br><br>
                                    Cuando el registro global, en este caso clientes, se grabé (botón 'Guardar'), la aplicación subirá mediante FTP el/los archivo/s añadidos a la gestión documental.

                                </p>
                            </div>
                            <!-- end col -->
                        </div>

                    </section>
                    @endif
                    @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                    <!--COMPRAS-->
                    <section id="line3" class="section">

                         <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Compras <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                            <p>El módulo de compras de ay_sumi se ocupa de los procesos de gestión de compra y pago, disponemos del control de pedidos a proveedor, albaranes
                               de compra, así como las facturas recibidas. A continuación, detallamos los procesos mencionados anteriormente.</p>

                        <div class="row">
                            <h3 id="line3_1">Pedidos<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este apartado permitirá registrar pedidos de los artículos que requieran reposición de stock. Además, permite controlar esta reposición
                            en base a fechas previstas de entrega y material pendiente de recibir. Es posible confeccionar pedidos a proveedor a partir de uno o varios pedidos de cliente de forma
                            automática teniendo en cuenta el stock actual y el pendiente de recibir.
                            <br><br>
                            La particularidad de la que disponemos en esta ventana es la de recepcionar el pedido (botón 'Recepcionar Pedido', <a href="images/compras/pedidos_pr_recepcionar_pedido.png" data-rel="prettyPhoto">ver imagen</a>) el cuál nos generará automáticamente un albarán de compra
                            con las líneas incluidas en el detalle del pedido a proveedor.
                            </p>
                            <hr>
                            <h4>General + Detalle</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/pedidos_pr_detalle.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/pedidos_pr_detalle.png" alt="pedidos_pr_detalle" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al pedido proveedor, será autogenerado. </li>
                                        <li><strong>Proveedor</strong> - Proveedor asociado al pedido. </li>
                                        <li><strong>Población</strong> - Población asociada al proveedor.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al proveedor. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realizará el pedido. </li>
                                        <li><strong>Fecha Servir</strong> - Fecha en la que se servirá el pedido. </li>
                                        <li><strong>Pedido Por</strong> - Contiene el nombre de la persona que va a realizar el pedido. </li>
                                        <li><strong>Referencia</strong> - Referencia asociada al pedido. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado al pedido. </li>
                                        <li><strong>Detalle (artículos)</strong> - Esta tabla dispondrá de los artículos a incluir en el pedido a proveedor. Por defecto, las
                                        características asocidas al artículo (PVP, posibles descuentos, etc) serán las asociadas a ese artículo, pero se permite modificar estas características
                                        a través de sus campos correspondientes. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Totales</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/pedidos_pr_totales.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/pedidos_pr_totales.png" alt="pedidos_pr_totales" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al pedido. </li>
                                        <li><strong>Forma Pago</strong> - Forma de pago asociada al pedido. </li>
                                        <li><strong>Transportisa</strong> - Transportista asociado al pedido.</li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado al pedido. </li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> P.Pago</strong> - Descuento pronto pago asociado al pedido. </li>
                                        <li><strong>Gastos Financieros</strong> - Gastos financeros asociados al pedido. </li>
                                        <li><strong>Estado</strong> -  S (Recibido) o N (No Recibido). Indica si el pedido ha sido o no recibido, este campo controlará la opción de recepcionar el pedido. </li>
                                        <li><strong>Bruto</strong> - Importe bruto asociado al pedido. </li>
                                        <li><strong>Descuento</strong> - Descuento asociado al pedido. </li>
                                        <li><strong>Neto</strong> - Importe neto asociado al pedido. </li>
                                        <li><strong>Impuestos</strong> - Impuestos asociados al pedido. </li>
                                        <li><strong>Total Venta</strong> - Importe total asociado al pedido. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Recepción del pedido</h4>
                            <p class="parrafos-definicion">Para realizar esta opción, debemos disponer de un pedido con la opción de Estado = N - No Recibido <a href="images/compras/pedidos_pr_recepcionar_pedido_proceso_1.png" data-rel="prettyPhoto">ver imagen</a>,
                                al pulsar sobre la opción 'Recepcionar pedido' <a href="images/compras/pedidos_pr_recepcionar_pedido.png" data-rel="prettyPhoto">ver imagen</a>, nos motrará un diálogo modal con los datos
                                que debemos introducir. Una vez los tengamos, al aceptar, si todo ha ido correctamente, la aplicación generará un albarán de compra el cuál tendrá asociado el número del pedido que hemos recepcionado.
                                <br><br>
                                Nos mostrará un mensaje con la confirmación de la creación del albarán <a href="images/compras/pedidos_pr_recepcionar_pedido_proceso_3.png" data-rel="prettyPhoto">ver imagen</a>, y para confirmar que efectivamente se ha generado el albarán,
                                nos dirigimos a albaranes de compra (Compras > Albaranes) y al buscar deberemos visualizar el nuevo albarán generado con el número de pedido proveedor correspondiente (marcado en rojo) y el
                                número de albarán que hemos introducido (marcado en verde) a través del diálogo modal anteriormente mencionado <a href="images/compras/pedidos_pr_recepcionar_pedido_proceso_4.png" data-rel="prettyPhoto">ver imagen</a>.
                            </p>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/pedidos_pr_recepcionar_pedido_proceso_2.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/pedidos_pr_recepcionar_pedido_proceso_2.png" alt="pedidos_pr_recepcionar_pedido_proceso_2" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>ID Pedido</strong> - ID asociado al pedido del proveedor.</li>
                                        <li><strong>Su Nº Albarán</strong> - Código del albarán que deseemos asociado al proveedor. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line3_2">Albaranes<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En este formulario tenemos distintas posibilidades, desde crear un albarán de compra no asociado a pedidos, así
                                como los albaranes asociados a un pedido de proveedor de forma automática (opción 'Recepcionar pedido, disponible en Compras > Pedidos). Además, también podremos
                                asociar desde este apartado el pedido a proveedor que deseemos recepcionar (a través del campo 'Nº Pedido Prov').
                                <br><br>
                                La particularidad de la que disponemos en esta ventana es la de facturar el albarán de compra(botón 'Facturar', <a href="images/compras/alb_compra_facturar.png" data-rel="prettyPhoto">ver imagen</a>) el cuál nos generará automáticamente una factura de compra
                                (facturas recibidas) con las líneas incluidas en el detalle del albarán de compra.
                            </p>
                            <hr>
                            <h4>General + Detalle</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/alb_compra_detalle.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/alb_compra_detalle.png" alt="alb_compra_detalle" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al albarán de compra, será autogenerado. </li>
                                        <li><strong>Nº Pedido Prov</strong> - Nº pedido proveedor asociado al albarán de compra, este número hace referencia al pedido proveedor. </li>
                                        <li><strong>Proveedor</strong> - Proveedor asociado al pedido. </li>
                                        <li><strong>Población</strong> - Población asociada al proveedor.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al proveedor. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realizará el pedido. </li>
                                        <li><strong>Su Nº Albarán</strong> - Fecha en la que se servirá el pedido. </li>
                                        <li><strong>Referencia</strong> - Referencia asociada al pedido. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado al pedido. </li>
                                        <li><strong>Detalle (artículos)</strong> - Esta tabla dispondrá de los artículos a incluir en el albarán de compra. Por defecto, las
                                        características asocidas al artículo (PVP, posibles descuentos, etc) serán las asociadas a ese artículo, pero se permite modificar estas características
                                        a través de sus campos correspondientes. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Totales</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/alb_compra_totales.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/alb_compra_totales.png" alt="alb_compra_totales" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al albarán de compra. </li>
                                        <li><strong>Forma Pago</strong> - Forma de pago asociada al albarán de compra. </li>
                                        <li><strong>Transportisa</strong> - Transportista asociado al albarán de compra.</li>
                                        <li><strong>Peso</strong> - Peso total asociado al albarán de compra. </li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado al albarán de compra. </li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> P.Pago</strong> - Descuento pronto pago asociado al albarán de compra. </li>
                                        <li><strong>Gastos Financieros</strong> - Gastos financeros asociados al albarán de compra. </li>
                                        <li><strong>Coste Transporte</strong> - Coste total del transporte asociados al albarán de compra. </li>
                                        <li><strong>Factura</strong> - Número de la factura generado asociado al albarán de compra. </li>
                                        <li><strong>Fecha Factura</strong> - Fecha en la que se generó la factura a partir del albarán de compra. </li>
                                        <li><strong>Bruto</strong> - Importe bruto asociado al albarán de compra. </li>
                                        <li><strong>Descuento</strong> - Descuento asociado al albarán de compra. </li>
                                        <li><strong>Neto</strong> - Importe neto asociado al albarán de compra. </li>
                                        <li><strong>Impuestos</strong> - Impuestos asociados al albarán de compra. </li>
                                        <li><strong>Total Venta</strong> - Importe total de venta asociado al albarán de compra. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4 id="facturar_alb_venta">Facturación</h4>
                            <p class="parrafos-definicion">Esta opción nos mostrará un diálogo modal donde deberemos completar algunos campos,
                            una vez realizado esto, la aplicación generará la factura de compra correspondiente. Si todo ha funcionando correctamente, deberá aparecer el siguiente mensaje.
                            <a href="images/compras/factura_generada.png" data-rel="prettyPhoto">ver imagen.</a> Dispondremos de esta factura en su formulario correspondiente.
                            </p>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/alb_compra_facturacion.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/alb_compra_facturacion.png" alt="alb_compra_facturacion" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>ID Albarán</strong> - Código del albarán asociado a la factura, se completará automáticamente.</li>
                                        <li><strong>Fecha</strong> - Forma de pago asociada al pedido. </li>
                                        <li><strong>Nº Factura</strong> - Número de factura asociado a la factura que vamos a generar.</li>
                                        <li><strong>Su Nº Factura</strong> - Código de la factura relacionada con el proveedor definido. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line3_3">Facturas<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">La función de este formulario es la de lectura, creación, modificación y borrado de las facturas recibidas. Se
                                controlan las facturas recibidas de mercaderías (<a href="#facturar_alb_venta">generadas automáticamente desde albaranes de compra</a>) o bien facturas recibidas "especiales" (no
                                disponen de albaranes de compra asociados).
                            </p>
                            <hr>
                            <h4>General + Detalle</h4>
                            <div class="row">
                            <!--Falta incluir el resto de imágenes-->
                                <div class="col-md-4">
                                    <a href="images/compras/facturas_r_detalle.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/facturas_r_detalle.png" alt="facturas_r_detalle" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará a la factura recibida, será autogenerado. </li>
                                        <li><strong>Proveedor</strong> - Proveedor asociado a la factura recibida. </li>
                                        <li><strong>Población</strong> - Población asociada al proveedor.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al proveedor. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realizará la factura recibida. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado a la factura recibida. </li>
                                        <li><strong>Detalle (desglose líneas)</strong> - Esta tabla dispondrá del desglose de cuentas de gastos o compras, tendremos la opción de, además de añadir el concepto,
                                            ajustas el tipo de <abbr title="Impuesto al Valor Añadido">IVA</abbr> que deseemos (por ejemplo, al que nos envía el proveedor) así como el importe base.
                                            También nos mostrará los posibles albaranes asociados a la factura recibida.</li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Totales</h4>
                            <!--Esto debe pertenecer a la clase row-->
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/facturas_r_totales.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/facturas_r_totales.png" alt="facturas_r_totales" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Forma Pago</strong> - Forma de pago asociada a la factura recibida. </li>
                                        <li><strong>Gastos Financieros</strong> - Gastos financeros asociados a la factura recibida. </li>
                                        <li><strong>Coste Transporte</strong> - Coste total del transporte asociados a la factura recibida. </li>
                                        <li><strong>%Retención</strong> - Transportista asociado a la factura recibida.</li>
                                        <li><strong>Retención</strong> - Peso total asociado a la factura recibida. </li>
                                        <li><strong>Cobrado o Cartera</strong> - Número de la factura generado asociado a la factura recibida. </li>
                                        <li><strong>Pendiente</strong> - Fecha en la que se generó la factura a partir del a la factura recibida. </li>
                                        <li><strong>Bruto</strong> - Importe bruto asociado a la factura recibida. </li>
                                        <li><strong><abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado a la factura recibida. </li>
                                        <li><strong><abbr title="Descuento">Dto</abbr> P.Pago</strong> - Descuento pronto pago asociado a la factura recibida. </li>
                                        <li><strong>Neto</strong> - Importe neto asociado a la factura recibida. </li>
                                        <li><strong>Impuestos</strong> - Impuestos asociados a la factura recibida. </li>
                                        <li><strong>Total Venta</strong> - Importe total de venta asociado a la factura recibida. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Vencimientos</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/facturas_r_vencimientos.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/facturas_r_vencimientos.png" alt="facturas_r_vencimientos" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Fecha/Importe</strong> - Desde esta tabla se pueden establecer el número de vencimientos indicando la fecha y el importe para,
                                            posteriormente, pueden ser utilizados para el cálculo de previsión de tesorería.

                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                    </section>
                    <!--COMPRAS-->
                    @endif
                    @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                    <!--VENTAS-->
                    <section id="line4" class="section">

                         <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Ventas <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                            <p>El módulo de ventas de ay_sumi incluye la gestión de archivos asociados al proceso de venta así como diferentes módulos que nos permitirán llevar
                                un control minucioso sobre la tarea de vender en nuestra empresa de forma rápida y eficaz. <br>Para poder hacer uso de esta funcionalidad, previamente
                                debemos haber completado los procesos que intervienen como: clientes, proveedores, articulos, etc. Sin embargo, tendremos la opción de completar los procesos
                                anteriormente mencionados al mismo tiempo que elaboramos los archivos asociados a la venta. Por ejemplo, al realizar un presupuesto, es posible crear un cliente, etc.
                            </p>

                        <div class="row">
                            <h3 id="line4_0">Estudio Obra<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este apartado, generalmente, inicia el proceso de la venta aunque no es obligatorio hacer un presupuesto para vender. Mediante
                            este formulario es posible elaborar, modificar, borrar e imprimir presupuestos a clientes.
                            <br><br>
                            La particularidad de la que disponemos en esta ventana es la de aceptar el presupuesto(botón 'Aceptar Ppto.', <a href="images/ventas/presupuestos_aceptar_ppto.png" data-rel="prettyPhoto">ver imagen</a>) el
                            cuál nos generará automáticamente un pedido con el cliente asociado al presupuestos con las íneas incluidas en el detalle del presupuesto a cliente.
                            <br><br>
                            Por último, tenemos la opción de imprimir cualquier documento de venta. <a href="#line4_4">Ir a la impresión. </a>
                            </p>
                            <hr>
                            <h4>General + Detalle</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/presupuestos_detalle.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/presupuestos_detalle.png" alt="presupuestos_detalle" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al presupuesto de cliente, será autogenerado. </li>
                                        <li><strong>Cliente</strong> - Cliente asociado al presupuesto. </li>
                                        <li><strong>Población</strong> - Población asociada al cliente.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al cliente. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realizará el presupuesto. </li>
                                        <li><strong>Fecha Vencimiento</strong> - Fecha en la que vence el presupuesto. </li>
                                        <li><strong>Atención</strong> - Persona responsable del presupuesto. </li>
                                        <li><strong>Vendedor</strong> - Vendedor asociado al presupuesto. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado al presupuesto. </li>
                                        <li><strong>Detalle (artículos)</strong> - Esta tabla dispondrá de los artículos a incluir en el pedido a proveedor. Por defecto, las
                                        características asocidas al artículo (PVP, posibles descuentos, etc) serán las asociadas a ese artículo, pero se permite modificar estas características
                                        a través de sus campos correspondientes. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Totales</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/presupuestos_totales.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/presupuestos_totales.png" alt="presupuestos_totales" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Forma Pago</strong> - Forma de pago asociada al presupuesto. </li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado al presupuesto. </li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> P.Pago</strong> - Descuento pronto pago asociado al presupuesto. </li>
                                        <li><strong>Gastos Financieros</strong> - Gastos financeros asociados al presupuesto. </li>
                                        <li><strong>Estado</strong> -  S (Sí Aceptado) o N (No Aceptado). Indica si el presupuesto ha sido o no aceptado, este campo controlará la opción de <a href="#aceptar_ppto"><i>aceptar el presupuesto.</i></a> </li>
                                        <li><strong>Coste Transporte</strong> - Descuento asociado al presupuesto. </li>
                                        <li><strong>Bruto</strong> - Importe bruto asociado al presupuesto. </li>
                                        <li><strong>Descuento</strong> - Descuento asociado al presupuesto. </li>
                                        <li><strong>Neto</strong> - Importe neto asociado al presupuesto. </li>
                                        <li><strong>Impuestos</strong> - Impuestos asociados al presupuesto. </li>
                                        <li><strong>Total Venta</strong> - Importe total asociado al presupuesto. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Observaciones</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/presupuestos_observaciones.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/presupuestos_observaciones.png" alt="presupuestos_observaciones" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Descripción</strong> - Descripción asociada al presupuesto. </li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al presupuesto. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4 id="aceptar_ppto">Aceptar presupuesto</h4>
                            <p class="parrafos-definicion">Para realizar esta opción, debemos disponer de un presupuesto con la opción de Estado = N - No Aceptado <a href="images/ventas/presupuestos_aceptar_ppto_2.png" data-rel="prettyPhoto">ver imagen</a>,
                                al pulsar sobre la opción 'Aceptar Ppto.' <a href="images/ventas/presupuestos_aceptar_ppto.png" data-rel="prettyPhoto">ver imagen</a>, si todo ha ido correctamente, la aplicación generará un pedido con el cliente asociado al presupuesto.
                                <br><br>
                                Nos mostrará un mensaje con la confirmación de la creación del pedido <a href="images/ventas/presupuestos_aceptar_ppto_3.png" data-rel="prettyPhoto">ver imagen</a>, y para confirmar que efectivamente se ha generado el pedido,
                                nos dirigimos a pedidos de cliente(Ventas > Pedidos) y al buscar, deberemos visualizar el nuevo pedido asociado al número de presupuesto. <a href="images/ventas/presupuestos_aceptar_ppto_4.png" data-rel="prettyPhoto">ver imagen</a>.
                            </p>
                            <!-- end col -->
                        </div>


                        <div class="row">
                            <h3 id="line4_1">Pedidos<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este apartado permitirá elaborar pedidos a clientes y controlar los plazos de entrega así como el control de material reservado y/o productos
                                pendientes de entregar según fechas de servicio. Además, el pedido puede estar enlazado con un presupuesto asociado (campo 'Nº Presupuesto') <a href="images/ventas/pedidos_cl_num_presupuesto.png" data-rel="prettyPhoto">ver imagen</a>, este campo
                                tendrá valor cuando desde <a href="#line4_0"><b>Presupuestos</b></a> utilicemos la opción 'Aceptar Ppto' que ha sido explicado en el punto anterior.
                            <br><br>
                            La particularidad de la que disponemos en esta ventana es la de servir el pedido (botón 'Servir Pedido', <a href="images/ventas/pedidos_cl_servir_pedido.png" data-rel="prettyPhoto">ver imagen</a>) el cuál nos generará automáticamente un albarán de venta
                            con las líneas incluidas en el detalle del pedido a cliente.
                            </p>
                            <hr>
                            <h4>General + Detalle</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/pedidos_cl_detalle.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/pedidos_cl_detalle.png" alt="pedidos_cl_detalle" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al pedido de cliente, será autogenerado. </li>
                                        <li><strong>Nº Presupuesto</strong> - <a href="#aceptar_ppto"><i>Presupuesto</i></a> asociado al pedido. </li>
                                        <li><strong>Cliente</strong> - Cliente asociado al pedido. </li>
                                        <li><strong>Población</strong> - Población asociada al cliente.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al cliente. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realizará el pedido. </li>
                                        <li><strong>Fecha Servir</strong> - Fecha prevista en la que se servirá el pedido. </li>
                                        <li><strong>Referencia</strong> - Referencia asociada al pedido. </li>
                                        <li><strong>Vendedor</strong> - Contiene el nombre de la persona que va a realizar el pedido. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado al pedido. </li>
                                        <li><strong>Delegación</strong> - Código de la delegación. </li>
                                        <li><strong>Denominación Delegación</strong> - Denominación de la delegación. </li>
                                        <li><strong>Detalle (artículos)</strong> - Esta tabla dispondrá de los artículos a incluir en el pedido a cliente. Por defecto, las
                                        características asocidas al artículo (PVP, posibles descuentos, unidades servidas, etc) serán las asociadas a ese artículo, pero se permite modificar estas características
                                        a través de sus campos correspondientes. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Totales</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/pedidos_cl_totales.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/pedidos_cl_totales.png" alt="pedidos_cl_totales" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Forma Pago</strong> - Forma de pago asociada al pedido. </li>
                                        <li><strong>Transportisa</strong> - Transportista asociado al pedido.</li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado al pedido. </li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> P.Pago</strong> - Descuento pronto pago asociado al pedido. </li>
                                        <li><strong>Gastos Financieros</strong> - Gastos financeros asociados al pedido. </li>
                                        <li><strong>Estado</strong> -  S (Servido) o N (No Servido). Indica si el pedido ha sido o no servido, este campo controlará la opción de <a href="#servir_pedido"><i>servir el pedido.</i></a> </li>
                                        <li><strong>Coste Transporte</strong> - Importe asociado al coste del transporte. </li>
                                        <li><strong>Aceptado</strong> - Campo informativo que indicará si el pedido ha sido aceptado o no. Está relacionado con el campo 'Estado' mencionado anteriormente, si éste pasa a 'Servido', Aceptado contendrá 'SI'. </li>
                                        <li><strong>Bruto</strong> - Importe bruto asociado al pedido. </li>
                                        <li><strong>Descuento</strong> - Descuento asociado al pedido. </li>
                                        <li><strong>Neto</strong> - Importe neto asociado al pedido. </li>
                                        <li><strong>Impuestos</strong> - Impuestos asociados al pedido. </li>
                                        <li><strong>Total Venta</strong> - Importe total asociado al pedido. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Observaciones</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/pedidos_cl_observaciones.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/pedidos_cl_observaciones.png" alt="pedidos_cl_observaciones" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Descripción</strong> - Descripción que se incluirá en el pedido a cliente.</li>
                                        <li><strong>Observaciones</strong> - Observaciones que se incluirán en el pedido a cliente. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4 id="servir_pedido">Servir pedido</h4>
                            <p class="parrafos-definicion">Para realizar esta opción, debemos disponer de un pedido con la opción de Estado = N - No Servido <a href="images/ventas/pedidos_cl_servir_pedido_1.png" data-rel="prettyPhoto">ver imagen</a>,
                                al pulsar sobre la opción 'Servir pedido' <a href="images/ventas/pedidos_cl_servir_pedido.png" data-rel="prettyPhoto">ver imagen</a>, si todo ha ido correctamente, la aplicación generará un albarán de venta
                                el cuál tendrá asociado el número del pedido que hemos servido.
                                <br><br>
                                Nos mostrará un mensaje con la confirmación de la creación del albarán <a href="images/ventas/pedidos_cl_servir_pedido_4.png" data-rel="prettyPhoto">ver imagen</a>, y para confirmar que efectivamente se ha generado el albarán,
                                nos dirigimos a albaranes de venta (Ventas > Albaranes) y al buscar deberemos visualizar el nuevo albarán generado con el número de pedido cliente correspondiente (marcado en rojo)
                                <a href="images/ventas/pedidos_cl_servir_pedido_2.png" data-rel="prettyPhoto">ver imagen</a>.
                            </p>
                            <!--<div class="row">
                                <div class="col-md-4">
                                    <a href="images/compras/pedidos_pr_recepcionar_pedido_proceso_2.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/compras/pedidos_pr_recepcionar_pedido_proceso_2.png" alt="pedidos_pr_recepcionar_pedido_proceso_2" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>ID Pedido</strong> - ID asociado al pedido del proveedor.</li>
                                        <li><strong>Su Nº Albarán</strong> - Código del albarán que deseemos asociado al proveedor. </li>
                                    </ul>
                                </div>
                            </div>-->
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line4_2">Albaranes<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En este formulario, como en el de albaranes de compra, tenemos distintas posibilidades, desde crear un albarán de venta no asociado a pedidos, así
                                como los albaranes asociados a un pedido de cliente de forma automática (opción 'Servir pedido, disponible en Ventas > Pedidos). Además, también podremos
                                asociar desde este apartado el pedido a proveedor que deseemos recepcionar (a través del campo 'Nº Pedido Prov').
                                <br><br>
                                <!--Utilizamos la misma imagen que en compras ya que es la misma botonera-->
                                La particularidad de la que disponemos en esta ventana es la de facturar el albarán de venta(botón 'Facturar', <a href="images/ventas/alb_venta_facturar.png" data-rel="prettyPhoto">ver imagen</a>)
                                el cuál nos generará automáticamente una factura de venta (facturas emitidas) con las líneas incluidas en el detalle del albarán de venta.
                            </p>
                            <hr>
                            <h4>General + Detalle</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/alb_venta_detalle.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/alb_venta_detalle.png" alt="alb_venta_detalle" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al albarán de compra, será autogenerado. </li>
                                        <li><strong>Nº Pedido</strong> - Nº pedido proveedor asociado al albarán de venta, este número hace referencia al pedido cliente. </li>
                                        <li><strong>Cliente</strong> - Proveedor asociado al pedido. </li>
                                        <li><strong>Población</strong> - Población asociada al proveedor.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al proveedor. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realizará el pedido. </li>
                                        <li><strong>Tipo</strong> -  X (Venta Normal) o R (Reserva Mercancía). </li>
                                        <li><strong>Referencia</strong> - Referencia asociada al pedido. </li>
                                        <li><strong>Vendedor</strong> - Vendedor asociado al pedido. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado al pedido. </li>
                                        <li><strong>Retirado por</strong> - Persona que ha realizado la venta. </li>
                                        <li><strong>Delegación</strong> - Código de la delegación. </li>
                                        <li><strong>Denominación Delegación</strong> - Denominación de la delegación. </li>
                                        <li><strong>Teléfono Delegación</strong> - Teléfono de la delegación. </li>
                                        <li><strong>Detalle (artículos)</strong> - Esta tabla dispondrá de los artículos a incluir en el albarán de compra. Por defecto, las
                                        características asocidas al artículo (PVP, posibles descuentos, etc) serán las asociadas a ese artículo, pero se permite modificar estas características
                                        a través de sus campos correspondientes. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Totales</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/alb_venta_totales.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/alb_venta_totales.png" alt="alb_venta_totales" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al albarán de venta. </li>
                                        <li><strong>Forma Pago</strong> - Forma de pago asociada al albarán de venta. </li>
                                        <li><strong>Transportisa</strong> - Transportista asociado al albarán de venta.</li>
                                        <li><strong>Paquetes</strong> - Número de paquetes que contiene el albarán de venta. </li>
                                        <li><strong>Peso</strong> - Peso total asociado al albarán de venta. </li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado al albarán de venta. </li>
                                        <li><strong>%<abbr title="Descuento">Dto</abbr> P.Pago</strong> - Descuento pronto pago asociado al albarán de venta. </li>
                                        <li><strong>Gastos Financieros</strong> - Gastos financeros asociados al albarán de venta. </li>
                                        <li><strong>Coste Transporte</strong> - Coste total del transporte asociados al albarán de venta. </li>
                                        <li><strong>Factura</strong> - Número de la factura generado asociado al albarán de venta. </li>
                                        <li><strong>Fecha Factura</strong> - Fecha en la que se generó la factura a partir del albarán de venta. </li>
                                        <li><strong>Bruto</strong> - Importe bruto asociado al albarán de venta. </li>
                                        <li><strong>Descuento</strong> - Descuento asociado al albarán de venta. </li>
                                        <li><strong>Neto</strong> - Importe neto asociado al albarán de venta. </li>
                                        <li><strong>Impuestos</strong> - Impuestos asociados al albarán de venta. </li>
                                        <li><strong>Total Venta</strong> - Importe total de venta asociado al albarán de venta. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4 id="faccturar_alb_venta">Facturación</h4>
                            <p class="parrafos-definicion">
                                Para poder realizar la factura de un albarán de venta, debemos disponer de uno que no tenga 'Factura/Fecha Factura' asociado <a href="images/ventas/alb_venta_facturar_1.png" data-rel="prettyPhoto">ver imagen</a>, al
                                pulsar sobre la opción 'Facturar' <a href="images/compras/alb_compra_facturar.png" data-rel="prettyPhoto">ver imagen</a>, nos mostrará un diálogo modal donde deberemos completar algunos campos,
                                una vez realizado esto, la aplicación generará la factura de venta correspondiente. El albarán pasará a tener 'Factura/Fecha Factura' asociados con los datos introducidos en el diálogo anteriormente mencionado
                                <a href="images/ventas/alb_venta_facturar_4.png" data-rel="prettyPhoto">ver imagen</a>
                                <br><br>
                                Si todo ha funcionando correctamente, deberá aparecer el siguiente mensaje <a href="images/ventas/alb_venta_facturar_3.png" data-rel="prettyPhoto">ver imagen.</a>
                                Dispondremos de esta factura en su formulario correspondiente. Si nos dirigimos a la parte de facturas (Venta > Facturas) y buscamos la última factura generada,
                                comprobamos que tiene asociado el código que hemos introducido, además de los datos del cliente así como los detalles/totales, etc. <a href="images/ventas/alb_venta_facturar_5.png" data-rel="prettyPhoto">ver imagen.</a>
                            </p>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/alb_venta_facturar_2.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/alb_venta_facturar_2.png" alt="alb_venta_facturar_2" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>ID Albarán</strong> - Código del albarán asociado a la factura, se completará automáticamente.</li>
                                        <li><strong>Fecha</strong> - Forma de pago asociada al pedido. </li>
                                        <li><strong>Nº Factura</strong> - Número de factura asociado a la factura que vamos a generar y que posteriormente podremos buscar en su formulario correspondiente (Ventas > Facturas).</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line4_3">Facturas<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">La función de este formulario es la de lectura, creación, modificación y borrado de las facturas emitidas. La numeración
                                de éstas puede ser consecutiva, correlativa e incluso por series numéricas/alfanuméricas.
                                <br>
                                Desde este archivo se controlan las facturas emitidas de mercaderías (<a href="#faccturar_alb_venta">generadas automáticamente desde albaranes de venta</a>) o bien facturas emitidas
                                "especiales" (no disponen de albaranes de venta asociados).
                            </p>
                            <hr>
                            <h4>General + Detalle</h4>
                            <div class="row">
                            <!--Falta incluir el resto de imágenes-->
                                <div class="col-md-4">
                                    <a href="images/ventas/facturas_e_detalle.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/facturas_e_detalle.png" alt="facturas_e_detalle" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará a la factura emitida, será autogenerado. </li>
                                        <li><strong>Cliente</strong> - Proveedor asociado a la factura emitida. </li>
                                        <li><strong>Población</strong> - Población asociada al cliente.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al cliente. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realizará la factura emitida. </li>
                                        <li><strong>Vendedor</strong> - Vendedor asociado a la factura emitida. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado a la factura emitida. </li>
                                        <li><strong>Detalle (desglose líneas)</strong> - Esta tabla dispondrá del desglose de cuentas de gastos o compras, tendremos la opción de, además de añadir el concepto,
                                            ajustas el tipo de <abbr title="Impuesto al Valor Añadido">IVA</abbr> que deseemos (por ejemplo, al que nos envía el proveedor) así como el importe base.
                                            También nos mostrará los posibles albaranes asociados a la factura recibida.</li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Totales</h4>
                            <!--Esto debe pertenecer a la clase row-->
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/facturas_e_totales.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/facturas_e_totales.png" alt="facturas_e_totales" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Forma Cobro</strong> - Forma de cobro asociada a la factura emitida. </li>
                                        <li><strong>Gastos Financieros</strong> - Gastos financeros asociados a la factura emitida. </li>
                                        <li><strong>Coste Transporte</strong> - Coste total del transporte asociados a la factura emitida. </li>
                                        <li><strong>%Retención</strong> - Transportista asociado a la factura emitida.</li>
                                        <li><strong>Retención</strong> - Peso total asociado a la factura emitida. </li>
                                        <li><strong>Cobrado o Cartera</strong> - Número de la factura generado asociado a la factura emitida. </li>
                                        <li><strong>Pendiente</strong> - Fecha en la que se generó la factura a partir de la factura emitida. </li>
                                        <li><strong>Bruto</strong> - Importe bruto asociado a la factura emitida. </li>
                                        <li><strong><abbr title="Descuento">Dto</abbr> General</strong> - Descuento general asociado a la factura emitida. </li>
                                        <li><strong><abbr title="Descuento">Dto</abbr>.Pronto Pago</strong> - Descuento pronto pago asociado a la factura emitida. </li>
                                        <li><strong>Neto</strong> - Importe neto asociado a la factura emitida. </li>
                                        <li><strong>Impuestos</strong> - Impuestos asociados a la factura emitida. </li>
                                        <li><strong>Total Venta</strong> - Importe total de venta asociado a la factura emitida. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Vencimientos</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/ventas/facturas_e_vtos.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/facturas_e_vtos.png" alt="facturas_e_vtos" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Fecha/Importe</strong> - Desde esta tabla se pueden establecer el número de vencimientos indicando la fecha y el importe para,
                                            posteriormente, pueden ser utilizados para el cálculo de previsión de tesorería. Además, si desde algún cobro se ha cancelado parte o totalidad de la factura actual, vendrá
                                            reflejado en esta tabla.

                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>


                        <hr class="separador">

                        <div class="row">
                            <h3 id="line4_4">Impresión Docs. de Ventas<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Desde cualquier archivo de ventas es posible generar un pdf para, si se desasea, imprimirlo posteriormente. Para ello,
                                se ha añadido un botón de 'Impresión' que nos permitirá llevar a cabo está acción. <a href="images/ventas/pedidos_cl_menu.png" data-rel="prettyPhoto">Ver imagen.</a> Al pulsar
                                sobre este botón, si todo ha ido correctamente, generará un documento con la información asociada al pedido de cliente.
                                <br><br>
                                A continuación, mostaremos esta funcionalidad mediante la impresión del presupuesto de un cliente.
                            </p>
                            <hr>
                            <h4>Impresión Pedido Cliente</h4>
                            <div class="row">
                            <!--Falta incluir el resto de imágenes-->
                                <div class="col-md-4">
                                    <a href="images/ventas/imprimir_doc_generado.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/ventas/imprimir_doc_generado.png" alt="imprimir_doc_generado" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Documento</strong> - Documento generado a partir de la información cargada en el formulario de pedidos a cliente. </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="intro2 clearfix">
                                <p><i class="fa fa-exclamation-triangle"></i> Esta funcionalidad es la misma en todos los documentos de venta, por ello solo se ha puesto
                                    a modo de ejemplo la impresión de pedidos a cliente.
                                </p>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                    </section>
                    <!-- end section -->
                    <!--VENTAS-->
                    @endif
                    @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                    <!--ALMACÉN-->
                    <section id="line5" class="section">

                         <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Almacén <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                            <p>El módulo de control de almacén permite llevar un control sobre los artículos o productos de los que disponga nuestra empresa. Es posible modificar
                            de forma manual el stock de un determinado artículo pero, por lo general, se realiza de forma automática y en él intervienen una serie de procesos que
                            detallaremos en los próximos apartados.</p>

                        <div class="row">
                            <h3 id="line5_1">Inventario<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este apartado se utiliza para introducir el inventario inicial, un inventario parcial o recuentos periódicos de inventario
                                durante todo el año o un inventario total en cualquier momento. Además, permite reajustar el stock de almacén controlando posibles pérdidas.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/almacen/inventario_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/almacen/inventario_general.png" alt="inventario_general" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Inventario</strong> - Código único que identificará al número de inventario, será autogenerado. </li>
                                        <li><strong>Fecha</strong> - Fecha que indica la creación del inventario. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado al inventario. </li>
                                        <li><strong>Descripción</strong> - Descripción donde indicaremos el motivo por el cuál se realiza el inventario. </li>
                                        <li><strong>Tabla artículos</strong> - Almacén asociado al pedido. </li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al inventario. </li>
                                        <li><strong>Unidades Diferencia</strong> - La suma total de los artículos real (que había en el sistema en el momento de realizar el inventario) menos las unidades recuento. </li>
                                        <li><strong>Valoración Diferencia</strong> - Importe de valoración respecto a las unidades diferencia. </li>
                                        <li><strong>Unidades Recuento</strong> - Número de unidades de un artículo que el usuario ha contado. </li>
                                        <li><strong>Valoración Recuento</strong> - Importe de valoración respecto a las unidades recuento. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line5_2">Trasvases<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En este apartado se nos permite hacer movimientos de mercancía entre almacenes físicos. A través de los
                                campos 'Almacén Origen/Destino' y los productos que se indiquen en la tabla, estaremos estableciendo la relación de productos a trasvasar.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/almacen/trasvases_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/almacen/trasvases_general.png" alt="trasvases_general" class="img-responsive img-thumbnail"></a>
                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Trasvase</strong> - Código único que identificará al trasvase, será autogenerado. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realiza el trasvase. </li>
                                        <li><strong>Pedido por</strong> - Persona encargada de realizar el trasvase. </li>
                                        <li><strong>Aplicado</strong> - N (No) , S (Si). Permite realizar la acumulación y desacumulación de artículos, cuando aplicado es 'S' y se crea el trasvase, se producen los movimientos.. </li>
                                        <li><strong>Almacén Origen</strong> - Almacén origen desde donde vamos a trasvasar productos. </li>
                                        <li><strong>Almacén Destino</strong> - Almacén destino donde recibiremos los productos trasvasados del almacén origen. </li>
                                        <li><strong>Tabla artículos</strong> - Indicaremos los artículos/productos que deseemos trasvases, también podremos indicar su precio coste y valor. </li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al trasvase. </li>
                                        <li><strong>Total</strong> - Importe total asociado al trasvase. </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line5_3">Reposición automática<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">La reposición automática trabaja a partir de los máximos y mínimnos prefijados por cada artículos
                                y almacén, así como por la cantidad mínima a reponer por producto. Estos máximos y mínimos pueden establacerse manualmente por artículo o de forma automática.

                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                            <!--Falta incluir el resto de imágenes-->
                                <div class="col-md-4">
                                    <a href="images/almacen/reposauto_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/almacen/reposauto_general.png" alt="repos_auto" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Cálculos a partir de</strong> - Máximos/Mínimos | Pedidos Clientes. Indica la opción con la que se calculará la reposición automática.</li>
                                        <li><strong>Desde Artículo</strong> - Artículo desde el que se realizará la reposición automática. </li>
                                        <li><strong>Hasta Artículo</strong> - Artículo hasta el que se realizará la reposición automática. </li>
                                        <li><strong>Desde Familia</strong> - Familia hasta la que se realizará la reposición automática. </li>
                                        <li><strong>Hasta Familia</strong> - Hasta hasta la que se realizará la reposición automática. </li>
                                        <li><strong>Usar Precios</strong> - Más bajos | Proveedor defecto. Indica los precios que usará el cálculo de la reposición automática. </li>
                                        <li><strong>Desde Proveedor</strong> - Proveedor desde el que se realizará la reposición automática. </li>
                                        <li><strong>Hasta Proveedor</strong> - Proveedor desde el que se realizará la reposición automática. </li>
                                        <li><strong>Almacén</strong> - Almacén asociado a la reposición automática que se tendrá en cuenta para su cálculo. </li>
                                        <li><strong>(*) Almacén Generación Pedidos</strong> - Este almacén será el asociado al pedido a proveedor en caso de generarlo. </li>
                                        <li><strong>Tabla artículos</strong> - Posibles artículos asociadoas al cálculo de la reposición automática. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Calcular Reposición + Generar Pedidos</h4>
                            <p class="parrafos-definicion">El programa de cálculo de máximos y mínimos parte de una selección de artículos que se puede hacer manual o
                                automáticamente. La función principal de este apartado es realizar pedidos a proveedor en base al cálculo de reposición de artículos que
                                se haya calculado.
                                <br><br>

                                Por ejemplo: Supongamos que de un producto del periodo seleccionado se han consumido 100 unidades, como se conoce el número de días
                                de dicho periodo (en este caso 57), la media de consumo por día es por ejemplo 1.75, si el mínimo consiste en reponer para 20 días,
                                la propuesta de reposición mínima es de 20x1.75=35 unidades, si el máximo consiste en reponer para 40 días, el stock máximo se calculará
                                como 40 unidades. Lógicamente la reposición se hace para un determinado almacén, pues si hay varios distribuidos geográficamente,
                                los máximos y mínimos serán distintos en cada caso.
                                El cálculo mencionado se realiza a través del botón 'Calcular Reposición'.
                                <a href="images/almacen/reposauto_calcular.png" data-rel="prettyPhoto">ver imagen.</a>
                                Si el cálculo se ha realizado correctamente, nos lo indicará con un mensaje y rellenará la tabla con los posibles
                                <a href="images/almacen/reposauto_calcular_1.png" data-rel="prettyPhoto"><u>artículos.</u></a>
                                <br><br>
                                Por último, disponemos del botón 'Generar Pedidos'. <a href="images/almacen/reposauto_generar.png" data-rel="prettyPhoto">ver imagen</a>, que
                                se ocupa de generar el pedido a proveedor con los artículos que se encuentran en la tabla anterior. Indicamos el <a href="images/almacen/reposauto_generar_almacen.png" data-rel="prettyPhoto"><u>almacén</u></a>
                                donde deseamos realizar la reposición automática, ya que si se dispone de varios almacenes distribuidos geográficamente, los máximos y mínimos serán
                                distintos en cada caso.
                                <br><br>
                                Si todo ha ido correctamente, la aplicación notificará con un <a href="images/almacen/reposauto_generar_conf.png" data-rel="prettyPhoto"><u>mensaje</u></a> indicando que se han generado los pedidos a proveedores,
                                que podremos visualizar en su <a href="images/almacen/reposauto_pedido_generado.png" data-rel="prettyPhoto"><u>ventana</u></a> correspondiente con los datos indicados anteriormente.


                            </p>

                            <!-- end col -->
                        </div>
                        <!-- end row -->
                    </section>
                    <!--ALMACÉN-->
                    @endif
                    @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                    <!--TESORERÍA-->
                    <section id="line6" class="section">

                         <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Tesorería <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                            <p>Este módulo  se ocupa de tesorería de cobro y de pago. Disponemos de la gestión de cobros (cartera y remesas) así como la cartera de pagos.
                            Además, disponemos de los movimientos entre cajas y bancos así como la previsión de tesorería.</p>

                        <div class="row">
                            <h3 id="line6_1">Cartera Cobros<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">
                                Este apartado podremos controlar las finanzas asociadas a los cobros. La gestión de éste, por norma general, puede
                                iniciarse al construir una factura emitida, no obstante, existen otro tipo de cobros que no se asocian a dichas facturas (anticipos). Cualquier cobro
                                realizado por nuestra empresa pasa por el registro de la cartera de cobros.
                            <br><br>
                            Todos los cobros asociados a <a href="#line3_3"><b>Facturas Emitidas</b></a> o anticipos se han de registrar en este archivo. En él se cancelan de forma
                            parcial o total las facturas emitidas. Es posible cancelar varias facturas o una parte de una misma factura/s. Cuando un cobro no cancela facturas,
                            se considera anticipo. Al final de este apartado, explicaremos con detalle este proceso. <a href="#facturas_canceladas">Ir a facturas canceladas</a>
                            </p>
                            <hr>
                            <h4>General + Situación</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/tesoreria/cobros_general_situacion.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/cobros_general_situacion.png" alt="cobros_general_situacion" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Cobro</strong> - Código único que identificará el cobro, será autogenerado. </li>
                                        <li><strong>Cliente</strong> - Cliente asociado al cobro. </li>
                                        <li><strong>Población</strong> - Población asociada al cliente.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al cliente. </li>
                                        <li><strong>Vendedor</strong> - Teléfono asociado al cliente. </li>
                                        <li><strong>Fecha Cobro</strong> - Fecha en la que se realizará el cobro. </li>
                                        <li><strong>Fecha Vencimiento</strong> - Fecha vencimiento asociada al cobro. </li>
                                        <li><strong>Nº Documento</strong> - Número documento asociado al cobro. </li>
                                        <li><strong>Tipo</strong> - C (Efectivo), J (Tarjeta Crédito), T (Talón), E (Efecto), L (Letra Cambio), P (Pagaré), R (Recibo),
                                            X (Transferencia), O (Otros). Indica el tipo de cobro. </li>
                                        <li><strong>Banco Origen Documento Cliente</strong> - Banco asociado al documento del cliente. </li>
                                        <li><strong>Importe Cobro</strong> - Importe total de cobro asociado al cliente para el cobro actual. </li>

                                        <li><strong>Estado Cobro</strong> - S (En cartera), R (Remesado Cobrado), D (Devuelto), E (Efecto), A (Enviar Acepto), E (Enviado Aceptado).
                                            Indica el estado del cobro. </li>
                                        <li><strong>Nº Remesa</strong> - Número de remesa asociado al cobro. Además, identificará a la remesa que haya sido
                                            cancelada y a través del cobro actual. <a href="#cobros_cancelados">Ir a cobros cancelados con remesa.</a> </li>
                                        <li><strong>Fecha Remesa</strong> - Fecha remesa asociada al cobro. </li>
                                        <li><strong>Banco Remesa</strong> - Banco remesa asociado al cobro. </li>
                                        <li><strong>Gastos Devolución</strong> - Importe que indica los gastos de devolución asociado al cobro. </li>
                                        <li><strong>Fecha Devolución</strong> - Fecha devolución asociada al cobro. </li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al cobro. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4 id="facturas_canceladas">Facturas canceladas</h4>
                            <p class="parrafos-definicion">
                                Tal y como hemos mencionando anteriormente, tenemos la opción de cancelar las facturas emitidas de forma parcial o total, para ello, desde el menú
                                de búsqueda de facturas canceladas disponemos de la opción de buscar todas las facturas emitidas almacenadas en nuestro sistema, al seleccionar una,
                                cargará en la tabla el número de factura y el importe 'Pendiente cobro' total que aparecía en el diálogo modal. <a href="images/tesoreria/cobros_fact_cancelada_2.png" data-rel="prettyPhoto">Ver diálogo modal</a>
                                | <a href="images/tesoreria/cobros_fact_cancelada_3.png" data-rel="prettyPhoto">Ver tabla</a> .
                                <br><br>
                                Este importe puede ser modificado siempre y cuando no exceda al importe de cobro. En otras palabras, el importe de cobro (marcado en rojo) debe ser mayor o igual
                                que la suma de los importes cobrados de las facturas emitidas (marcado en verde). <a href="images/tesoreria/cobros_fact_cancelada_4.png" data-rel="prettyPhoto">Ver imagen</a>.
                            </p>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/tesoreria/cobros_facturas_canceladas.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/cobros_facturas_canceladas.png" alt="cobros_facturas_canceladas" class="img-responsive img-thumbnail"></a>


                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Factura / Importe Cobrado</strong> - Indica el número de factura cancelado así como el importe cobrado
                                             </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line6_2">Remesas Cobros<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Desde esta ventana se permite traspasar de los cobros a caja o banco, puede realizarse de manera automática. Las remesas
                                pueden ser de préstamo a corto plazo(efectos, pagarés, etc) o bien de descuento, recibos que se ingresan y se abonan al banco sobre la marcha.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/tesoreria/remesas_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/remesas_general.png" alt="remesas_general" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Remesa</strong> - Código único que identificará al número de remesa, será autogenerado. </li>
                                        <li><strong>Banco</strong> - Banco asociado al cobro. </li>
                                        <li><strong>Cuenta Banco</strong> - Cuenta Banco asociada al cobro. </li>
                                        <li><strong>Fecha Remesa</strong> - Fecha en la que se realiza el cobro. </li>
                                        <li><strong>Tipo</strong> - C (Efectivo), J (Tarjeta Crédito), T (Talón), E (Efecto), L (Letra Cambio), P (Pagaré), R (Recibo), X (Transferencia), O (Otros). Indica el tipo asociado al cobro. </li>
                                        <li><strong>Gastos Financieros</strong> - Importe asociado a los gastos financieros. </li>
                                        <li><strong>Total Remesa</strong> - Importe total remesado. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        <!-- end row -->

                        <h4 id="cobros_cancelados">Cobros cancelados con remesa</h4>
                        <p class="parrafos-definicion">
                            En este apartado tenemos la opción de cancelar los cobros de forma parcial o total, para ello, desde el menú
                            de búsqueda de cobros canceladas con remesa disponemos de la opción de buscar todas los cobros almacenados en nuestro sistema, al seleccionar uno,
                            cargará en la tabla el número de cobro y el importe 'Importe cobro' total que aparecía en el diálogo modal. <a href="images/tesoreria/remesa_cancelar.png" data-rel="prettyPhoto">Ver diálogo modal</a>
                            | <a href="images/tesoreria/remesa_cancelar2.png" data-rel="prettyPhoto">Ver tabla</a> .
                            <br><br>
                        </p>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="images/tesoreria/remesas_cancelar3.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/remesas_cancelar3.png" alt="remesas_cancelar3" class="img-responsive img-thumbnail"></a>


                            </div>
                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Nº Cobro / Importe Remesado</strong> - Indica el número de cobro cancelado así como el importe remesado.
                                         </li>
                                </ul>
                            </div>
                        </div>
                        </div>


                        <hr class="separador">

                        <div class="row">
                            <h3 id="line6_3">Cartera Pagos<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Los pagos asociados a las <a href="#line3_3">Facturas Recibidas</a> (a excepción de lo explicado en el apartado de compras y gastos) se han
                                de registrar en este archivo, ya sean en efectivo o por documento. Nos permite cancelar de forma parcial o total las facturas recibidas.
                                <br><br>
                                La cancelación de facturas se puede hacer de forma automática o manual al introducir el pago, el estado inicial al crear un pago es 'N', esto indica que está en
                                cartera y no ha sido pagado. Cada pago desquita de pendiente de pago de las facturas recibidas relacionadas. El borrado de un pago pone de nuevo las facturas asociadas
                                a pendientes de pago.
                            </p>
                            <hr>
                            <h4>General + Situación</h4>
                            <div class="row">
                            <!--Falta incluir el resto de imágenes-->
                                <div class="col-md-4">
                                    <a href="images/tesoreria/pagos_general_situacion.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/pagos_general_situacion.png" alt="pagos_general_situacion" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Pago</strong> - Código único que identificará el cobro, será autogenerado. </li>
                                        <li><strong>Proveedor</strong> - Cliente asociado al pago. </li>
                                        <li><strong>Población</strong> - Población asociada al proveedor.</li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al proveedor. </li>
                                        <li><strong>Banco</strong> - Banco asociado al pago. </li>
                                        <li><strong>Cuenta Banco</strong> - Cuenta Banco asociada al pago. </li>
                                        <li><strong>Fecha Emisión</strong> - Fecha en la que se emite el pago. </li>
                                        <li><strong>Fecha Vencimiento</strong> - Fecha vencimiento asociada al pago. </li>
                                        <li><strong>Nº Documento</strong> - Número documento asociado al pago. </li>
                                        <li><strong>Tipo</strong> - C (Efectivo), J (Tarjeta Crédito), T (Talón), E (Efecto), L (Letra Cambio), P (Pagaré), R (Recibo),
                                            X (Transferencia), O (Otros). Indica el tipo de cobro. </li>
                                        <li><strong>Importe Pago</strong> - Importe total de pago asociado al proveedor para el pago actual. </li>
                                        <li><strong>Estado Cobro</strong> - N (No pagado), P (Pagado), E (Enviado), F (Fijo Previsto), A (Aproximado).
                                            Indica el estado del cobro. </li>
                                        <li><strong>Nº Remesa</strong> - Número de remesa asociado al pago. Además, identificará a la remesa que haya sido
                                            cancelada y a través de la relación de pagos de transferencia. <a href="#pagos_cancelados">Ir a Relación de pagos de transferencia</a> </li>
                                        <li><strong>Fecha Envio</strong> - Fecha envío asociada al pago. </li>
                                        <li><strong>Fecha Pagado</strong> - Fecha que indica cuando se ha realizado el pago. </li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al pago. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Facturas canceladas</h4>
                            <p class="parrafos-definicion">
                                El funcionamiento es igual que en las facturas canceladas de 'Cartera Cobros'. En este caso, en vez de trabajar con facturas emitidas,
                                lo haríamos con las recibidas y el importe sería 'Pendiente pago'. Diríjase <a href="#facturas_canceladas">a facturas canceladas (Cartera Cobros).</a>
                            </p>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">


                        <div class="row">
                            <h3 id="line6_4">Remesas Pagos<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En este apartado tendremos la opción de generar las cartas de pago a proveedor/acreeder. Nos permite generar una remesa de pago de manera
                            automática mediante la selección de documentos pendientes de pago. Si se desea pagar un día a través de talón y por pagaré es necesario construir dos remesas.

                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/tesoreria/remesas_general2.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/remesas_general2.png" alt="remesas_general2" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Remesa</strong> - Código único que identificará al número de remesa, será autogenerado. </li>
                                        <li><strong>Banco</strong> - Banco asociado al pago. </li>
                                        <li><strong>Cuenta Banco</strong> - Cuenta Banco asociada al pago. </li>
                                        <li><strong>Fecha Remesa</strong> - Fecha en la que se realiza el cobro. </li>
                                        <li><strong>Referencia</strong> - Referencia asociada al pago. </li>
                                        <li><strong>Tipo</strong> - C (Efectivo), J (Tarjeta Crédito), T (Talón), E (Efecto), L (Letra Cambio), P (Pagaré), R (Recibo), X (Transferencia), O (Otros). Indica el tipo asociado al cobro. </li>
                                        <li><strong>Total Remesa</strong> - Importe total remesado. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->


                        <h4 id="pagos_cancelados">Relación de pagos de transferencia</h4>
                        <p class="parrafos-definicion">
                            Desde esta tabla indicaremos la parte total o parcial de los pagos (Cartera Pagos) asociados a la remesa que se genere. Desde el menú correspondiente
                            disponeoms de la opción de buscar todos los pagos almacenados en nuestro sistema, al seleccionar uno, cargará en la tabla el número de pago y el importe 'Importe' total
                            que aparecía en el diálogo modal. <a href="images/tesoreria/remesas_relacion.png" data-rel="prettyPhoto">Ver diálogo modal</a>
                            | <a href="images/tesoreria/remesa_relacion3.png" data-rel="prettyPhoto">Ver tabla</a> .
                            <br><br>
                        </p>

                        <div class="row">
                            <div class="col-md-4">
                                <a href="images/tesoreria/remesa_relacion2.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/remesa_relacion2.png" alt="remesa_relacion" class="img-responsive img-thumbnail"></a>


                            </div>
                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Nº Cobro / Importe </strong> - Indica el número de cobro cancelado así como el importe asociado al pago.
                                         </li>
                                </ul>
                            </div>
                        </div>
                        </div>


                        <hr class="separador">


                        <div class="row">
                            <h3 id="line6_5">Movimientos Caja/Bancos<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">
                            Desde este formulario se permite realizar movimientos de caja/bancos, es decir, asientos de trasvase de dinero entre bancos y cajas.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/tesoreria/movimientos_caja_banco.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/movimientos_caja_banco.png" alt="movimientos_caja_banco" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará el movimiento caja/banco, será autogenerado. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realiza el movimiento. </li>
                                        <li><strong>Concepto</strong> - Concepto asociada al movimiento. </li>
                                        <li><strong>Importe</strong> - Importe total asociado al movimiento. </li>
                                        <li><strong>Banco Origen</strong> - Banco origen desde el que se realiza el movimiento. </li>
                                        <li><strong>Banco Destino</strong> - Banco destino que recibe el importe asociado al movimiento. </li>

                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>



                         <hr class="separador">


                        <div class="row">
                            <h3 id="line6_6">Previsión Tesorería<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">
                            Desde este formulario tendremos la opción de preveer los movimientos futuros, reales o previstos que conformarán el flujo de
                            entradas y salidas de dinero que experimentará la caja o cuenta bancaria, que sumadas al saldo inicial o a un rango de fechas
                            establecido obtendremos dicha previsión arrojando un saldo final.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/tesoreria/prevision_tesoreria_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/tesoreria/prevision_tesoreria_general.png" alt="prevision_tesoreria_general" class="img-responsive img-thumbnail"></a>

                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Filtros</strong> - Marcando las casillas correspondiente, a la hora de recalcular la previsión de tesorería, se tendrán en cuena los documentos marcados. </li>
                                        <li><strong>Fecha Desde</strong> - Fecha desde la que se calculará la previsión de tesorería. </li>
                                        <li><strong>Fecha Hasta</strong> - Fecha hasta que la que se calculará la previsión de tesorería. </li>
                                        <li><strong>Saldo Inicial</strong> - Importe de saldo inicial que se tendrá en cuenta para el cálculo de la previsión. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->


                        <h4 id="relacion_pagos_tr">Cálculo previsión</h4>
                        <p class="parrafos-definicion">
                           Tal y como hemos mencionando anteriormente, cuando pulsemos sobre el botón 'Recalcular' <a href="images/tesoreria/prevision_tesoreria_recalcular.png" data-rel="prettyPhoto">Ver imagen</a>,
                            la aplicación automáticamente calculará nuestra previsión de tesorería mostrando el resultado desglosado por cada documento marcado en la parte de filtros.
                            <a href="images/tesoreria/prevision_tesoreria_resultado.png" data-rel="prettyPhoto">Ver tabla</a>.
                            <br><br>
                        </p>
                        </div>

                    </section>
                    <!--TESORERÍA-->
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
                            <h3 id="line7_1">Llamadas<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este apartado se utiliza para introducir las llamadas que recibamos de nuestros clientes.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/CRM/llamadas_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/CRM/llamadas_general.png" alt="llamadas_general" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará la llamada, será autogenerado. </li>
                                        <li><strong>Cliente</strong> - Cliente asociado a la llamada. </li>
                                        <li><strong>Población</strong> - Población asociada al cliente. </li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al cliente. </li>
                                        <li><strong>Fecha</strong> - Fecha asociada la llamada. Normalmente es la fecha en la que se ha realizado la llamada. </li>
                                        <li><strong>Hora</strong> - Hora asociada a la llamada. </li>
                                        <li><strong>Vendedor</strong> - Persona encargada de gestionar las llamadas, asociodo al formulario de vendedores. </li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas a la llamada. </li>
                                        <li><strong>¿Resuelto?</strong> - S (Sí Resuelto) o N (No Resuelto). Indica si la llamada ha sido o no resulta. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        <hr class="separador">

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
                    @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                    <!--SAT & Producción-->
                    <section id="line8" class="section">

                         <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">S.A.T & Producción <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->
                            <p>El módulo de SAT y Producción engloba el servicio técnico así como la tareas de producción, como puedan ser posibles necesidades/posibilidades de producción hasta llevar
                            un control de éstas mediante sus respectivos partes. </p>

                        <div class="row">
                            <h3 id="line8_1">Apertura de Asistencias<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este apartado se utiliza para la apertura de asistencias, que relaciona nuestras máquinas (posibles incidencias) con los técnicos (vendedor) así como los datos
                                de la posible resolución de las mismas.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/asistencias_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/asistencias_general.png" alt="asistencias_general" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará la asistencia, será autogenerado. </li>
                                        <li><strong>Cliente</strong> - Cliente asociado a la asistencia. </li>
                                        <li><strong>Población</strong> - Población asociada al cliente. </li>
                                        <li><strong>Teléfono</strong> - Teléfono asociado al cliente. </li>
                                        <li><strong>Técnico que recibe</strong> - Técnico que recibe la asistencia para su gestión. </li>
                                        <li><strong>Técnico Asignado</strong> - Técnico asignado para llevar a cabo la resolución de la asistencia. </li>
                                        <li><strong>Ha llamado</strong> - Persona que ha informado de la posible incidencia. </li>
                                        <li><strong>Almacén</strong> - Almacén (situación física) donde se llevará a cabo la resolución de la incidencia. </li>
                                        <li><strong>Estado</strong> - P (Pendiente de resolver) o R (Resuelta). Indica si la asistencia ha sido resuelto. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se realiza la asistencia. </li>
                                        <li><strong>Hora</strong> - Hora en la que se realiza la asistencia. </li>
                                        <li><strong>Descripción Incidencia</strong> - Descripción detallada de la incidencia. </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- end col -->
                            <h4>Máquinas con Incidencias + Resolución Incidencia</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/asistencias_maquina_resolucion.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/asistencias_maquina_resolucion.png" alt="asistencias_maquina_resolucion" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Máquinas con Incidencias</strong> - En esta tabla indicamos las posibles máquinas y sus incidencias. </li>
                                        <li><strong>Resolución de Incidencia</strong> - Los posibes servicios y artículos que se han utilizado para realizar la asistencia. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Fichajes</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/asistencias_maquina_fichajes.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/asistencias_maquina_fichajes.png" alt="asistencias_maquina_fichajes" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Técnicos</strong> - En esta table se irán añadiendo los técnicos (vendedores) que hayan intervenido en la resolución de la incidencia así como las horas empleadas en ella. </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line8_2">Máquinas<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Desde este formulario tendremos la opción de llevar un control de máquinas (artículos) donde dispondremos de los datos de compras y ventas asociados
                                al artículo que estemos indicando.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/maquinas_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/maquinas_general.png" alt="maquinas_general" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Serie</strong> - Nº de serie asociado único que identificará a la máquina, será autogenerado. </li>
                                        <li><strong>Artículo</strong> - Artículo asociado a la máquina. </li>
                                        <li><strong>¿Vendido?</strong> - S (Sí) o N (No). Indica si la máquina ha sido vendida. </li>
                                        <li><strong>Descripción</strong> - Descripción asociada a la máquina. </li>
                                        <li><strong>Vencimiento Garantía</strong> - Fecha que indica el vencimiento de la garantía asociada a la máquina. </li>
                                        <li><strong>Ref. Proveedor</strong> - Referencia del proveedor, código "propio" que pueda establecer el usuario. </li>
                                        <li><strong>Estado</strong> - Indica el estado en el que se encuentra la máquina. </li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas a la máquina. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Datos de Compra</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/maquinas_compra.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/maquinas_compra.png" alt="maquinas_compra" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Proveedor</strong> - Proveedor asociado a la compra de la máquina. </li>
                                        <li><strong>Fecha Compra</strong> - Fecha en la que se realizó la compra de la máquina. </li>
                                        <li><strong>Albarán de Compra</strong> - Código del albarán de compra asociado a la máquina. </li>
                                        <li><strong>Precio Coste</strong> - Importe del precio de coste asociado a la máquina. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Datos de Venta</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/maquinas_venta.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/maquinas_venta.png" alt="maquinas_venta" class="img-responsive img-thumbnail"></a>

                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Cliente</strong> - Cliente asociado a la venta de la máquina. </li>
                                        <li><strong>Población Cliente</strong> - Población asociado al cliente. </li>
                                        <li><strong>Teléfono Cliente</strong> - Teléfono asociado al cliente. </li>
                                        <li><strong>Fecha Venta</strong> - Fecha en la que se realizó la venta de la máquina. </li>
                                        <li><strong>Albarán de Venta</strong> - Código del albarán de venta asociado a la máquina. </li>
                                        <li><strong>Precio Venta</strong> - Importe del precio de venta asociado a la máquina. </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                        <!-- end row -->

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line8_3">Partes de Producción<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Desde este formulario tendremos la opción de llevar un control sobre los artículos que estén terminados y los que estén en materia prima.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/partes_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/partes_general.png" alt="partes_general" class="img-responsive img-thumbnail"></a>
                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único asociado al parte de producción, será autogenerado. </li>
                                        <li><strong>Fecha</strong> - Fecha en la que se elabora el parte de producción. </li>
                                        <li><strong>Pedido Por</strong> - Persona encargada de realizar el parte. </li>
                                        <li><strong>¿Aplicado?</strong> - S (Sí) o N (No). Indica si el parte ha sido aplicado. </li>
                                        <li><strong>Fecha Aplicación</strong> - Fecha en la que se aplica el parte de producción. </li>
                                        <li><strong>Almacén Destino</strong> - Almacén destino donde quedará reflejado el estado de los artículos (stock, valor precio medio, etc). </li>
                                        <li><strong>Almacén Producción</strong> - Almacén en el cuál se elaboran los artículos. </li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al parte de producción. </li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Artículos Terminados/Materia Prima</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/partes_articulos.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/partes_articulos.png" alt="partes_articulos" class="img-responsive img-thumbnail"></a>

                                </div>


                                <div class="col-md-8">

                                    <p class="parrafos-definicion">En la tabla de 'Artículos Terminados' disponemos de la información de los artículos que han sido finalizados.
                                        <br><br>

                                        En 'Articulos Materia Prima' nos encontramos los artículos que se han ido introduciendo en el parte de producción y sus unidades, así como
                                        su precio de coste y su valor. Teniendo en cuenta el 'Almacén Destino' anteriormente mencionado, cuando este registro se grabe, en la ficha del artículo
                                        vendrá reflejado la cantidad de 'Unidades' en la parte de <a href="#stock_almacenes">Stock por Almacenes</a> dispuestas en esta tabla.
                                        <br>
                                        <a href="images/sat_produccion/partes_articulos_materia.png" data-rel="prettyPhoto">Ver Tabla</a> |
                                        <a href="images/sat_produccion/partes_articulos_materia2.png" data-rel="prettyPhoto">Ver Ficha Artículo</a>
                                    </p>
                                </div>
                            </div>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line8_4">Posibilidades de Producción<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En este apartado tenemos la opción de calcular las posibilidades de producción en base a un artículo indicado así como el almacén donde se encuentre. Una vez tengamos
                                estos datos y pulsemos sobre el botón de <a href="images/sat_produccion/posiblidades_produccion.png" data-rel="prettyPhoto"><b>Calcular</b></a> la aplicación calculará automáticamente
                                las posibilidades de producción que tenemos del artículo que hayamos indicado.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/posibilidades_resultado.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/posibilidades_resultado.png" alt="posibilidades_resultado" class="img-responsive img-thumbnail"></a>
                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código asociado al artículo que se tendrá en cuenta para el cálculo de sus posibilidades de producción. </li>
                                        <li><strong>Denominación</strong> - Denominación del artículo. </li>
                                        <li><strong>Almacén</strong> - Almacén que se tendrá en cuenta para el cálculo de posibilidades de producción. </li>
                                        <li><strong>Posibilidades</strong> - Indica las unidades que se pueden fabricar del artículo indicado mencionado anteriormente (campo Código/Denominación). </li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line8_5">Necesidades de Producción<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Desde este formulario tendremos la opción, indicando artículo, almacén y Nº de Unidades, saber las necesidades de producción. Al pulsar sobre
                                el botón de <a href="images/sat_produccion/posiblidades_produccion.png" data-rel="prettyPhoto"><b>Calcular</b></a> la aplicación, si todo ha ido correctamente, mostrará
                                en la tabla los artículos y su cantidad necesaria así como el stock, precios de costes y totales.
                            </p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/sat_produccion/necesidades_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/sat_produccion/necesidades_general.png" alt="necesidades_general" class="img-responsive img-thumbnail"></a>
                                </div>

                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código asociado al artículo que se tendrá en cuenta para el cálculo de sus necesidades de producción. </li>
                                        <li><strong>Denominación</strong> - Denominación del artículo. </li>
                                        <li><strong>Almacén</strong> - Almacén que se tendrá en cuenta para el cálculo de necesidades de producción. </li>
                                        <li><strong>Número de Unidades</strong> - El usuario indicará el número de unidades que necesite producir. </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </section>
                    <!--SAT & Producción-->
                    @endif


                    @if (in_array(auth()->user()->role, ['administrador', 'almacen', 'comercial']))
                    <!--UTILIDADES-->
                    <section id="line9" class="section">
                        <div class="row">
                            <div class="col-md-12 left-align">
                                <h2 class="dark-text">Utilidades<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h2>
                                <hr class="hr-ayuda">
                            </div>

                        </div>

                        <p>En el apartado de utilidades disponemos de la configuración de nuestra empresa (parámetros) además de otras funcionalidades como los históricos
                            de E-mails enviados y de incidencias. También se han añadido la conexión contable y la importación de tarifas.</p>

                        <div class="row">
                            <h3 id="line9_1">Conexión Contable <a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Desde este formulario, procederemos a generar los asientos contables de todos los movimientos de nuestra aplicación.
                                Para ello y en primer lugar, el usuario deberá seleccionar el/los tipo/s de documento/s que quiere contabilizar <a href="images/utilidades/conex_contable_registros.png" data-rel="prettyPhoto">ver imagen</a>. Por defecto, están marcados todos.
                                En segundo lugar, deberá indicar el rango de fechas que quiere contabilizar, es decir, desde qué fecha y hasta qué fecha quiere contabilizar los documentos seleccionados.
                                Seguídamente indicará la fecha que tomarán los asientos (todos la misma), ya que la fecha valor del asiento la tomará de la fecha del documento contabilizado. <a href="images/utilidades/conex_contable_fechas.png" data-rel="prettyPhoto">ver imagen</a>
                            </p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/utilidades/conex_contable_contabilizados.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/conex_contable_contabilizados.png" alt="conex_contable_contabilizados" class="img-responsive img-thumbnail"></a>
                                <sup>1</sup>
                                <a href="images/utilidades/conex_contable_contabilizados_tabla.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/conex_contable_contabilizados_tabla.png" alt="conex_contable_contabilizados_tabla" class="img-responsive img-thumbnail"></a>
                                <sup>2</sup>
                            </div>
                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Prueba Contabilización Registros</strong> - Se realizará una simulación devolviendo una lista de los asientos que se generarían con los parámetros seleccionados, indicando además el número de asientos por cada tipo de documento. <sup>1,2</sup></li>
                                    <li><strong>Contabilizar Registros</strong> - Efectuará el mismo proceso que la primera acción, con la diferencia de marcar los registros contabilizados para que o vuelvan a seleccionarse en la próxima contabilización. <sup>1,2</sup></li>
                                    <li><strong>Exportar</strong> - Una vez ejecutado el proceso 2, se procederá a la generación de un fichero de texto donde se reflejan todos los asientos y apuntes generados, para su posterior importación al sistema contable de la empresa como puede ser gsConta®. Esta opción está disponible desde la opción de 'Exportar' <a href="images/utilidades/conex_contable_exportar.png" data-rel="prettyPhoto">ver imagen</a> </li>
                                </ul>
                            </div>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line9_2">Importación Tarifas<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Aquí tendremos la opción de importar las tarifas desde un fichero de texto. Una vez hemos completados los campos 'Fichero' y 'Separador Decimal' deberemos
                            pulsar sobre el botón 'Cargar Fichero' <a href="images/utilidades/importar_tar_cargar_fichero.png" data-rel="prettyPhoto">ver imagen</a>, buscará por la referencia del proveedor en
                            nuestra base de artículos y rellenará la tabla con los artículos correspondientes. <a href="images/utilidades/importar_tar_cargados.png" data-rel="prettyPhoto">ver imagen</a>
                            <br><br>
                            Una vez dispongamos de los artículos en nuestra tabla, el último paso será pulsar sobre el botón 'Guardar' <a href="images/utilidades/importar_tar_guardar_fichero.png" data-rel="prettyPhoto">ver imagen</a>,
                            si todo ha ido correctamente, la aplicación importará las tarifas y nos avisará con el mensaje pertinente. <a href="images/utilidades/importar_tar_precios_cargados.png" data-rel="prettyPhoto">ver imagen</a>.
                            <br>
                            El campo de 'Artículos' que es modificado cuando se lleva a cabo este proceso es 'Precio Tarifa'.
                            </p>
                            <hr>
                            <div class="col-md-4">
                                <a href="images/utilidades/importar_tarifas_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/importar_tarifas_general.png" alt="importar_tarifas_general" class="img-responsive img-thumbnail"></a>
                            </div>
                            <div class="col-md-8">
                                <ul class="columnas-diccionario">
                                    <li><strong>Fichero</strong> - Fichero en el que se encuentran las tarifas que deseemos importar, vemos que en el propio formulario nos indica el <a href="images/utilidades/importar_tar_estructurafich.png" data-rel="prettyPhoto">formato</a> que debe
                                        tener el fichero, el fichero podría ser algo como <a href="images/utilidades/importar_tar_fichero.png" data-rel="prettyPhoto">esto</a>.</li>
                                    <li><strong>Separador Decimal</strong> - Punto o Coma, dependiendo de como se haya construido el fichero de tarifas a importar.</li>
                                </ul>
                            </div>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line9_3">Parámetros<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Este formulario definirá los parámetros generales de nuestra empresa. Desde los datos esenciales como puedan ser el <abbr title="Código de Identificación Fiscal">CIF</abbr>, Nombre Empresa, Email hasta la URL de nuestro logotipo. Disponemos de la contabilidad
                            de venta y compra así como los datos de configuración para nuestro servidor de correo.</p>
                            <hr>
                            <h4>General</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/utilidades/utilidades_general.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/utilidades_general.png" alt="utilidades_general" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nombre Empresa</strong> - Nombre de nuestra empresa.</li>
                                        <li><strong>Nombre Comercial</strong> - Nombre comercial de nuestra empresa.</li>
                                        <li><strong><abbr title="Código de Identificación Fiscal">CIF</abbr></strong> - CIF asociado a nuestra empresa.</li>
                                        <li><strong>Domicilio</strong> -  Domicilio asociado a nuestra empresa.</li>
                                        <li><strong>Código Postal</strong> - Código Postal de nuestra empresa.</li>
                                        <li><strong>Población</strong> - Población en la que se encuentra nuestra empresa.</li>
                                        <li><strong>Provincia</strong> - Provincia en la que se encuentra nuestra empresa.</li>
                                        <li><strong>Pais</strong> - País en el que se encuentra nuestra empresa.</li>
                                        <li><strong>Teléfonos</strong> - Teléfonos asociados a nuestra emppresa.</li>
                                        <li><strong>Fax</strong> -  Fax asociado a nuestra empresa.</li>
                                        <li><strong>Email</strong> - Email asociado a nuestra empresa.</li>
                                        <li><strong>Registro Mercantil</strong> - Datos del registro mercantil de nuestra empresa.</li>
                                        <li><strong>URL Logotipo Web</strong> - Dirección web donde se encuentra alojado el logotipo de nuestra empresa.</li>
                                    </ul>
                                </div>
                            </div>

                            <h4>Contabilidad Venta/Compra</h4>
                            <p class="parrafos-definicion">En estos apartados disponemos de los datos de contabililidad tanto de venta como de compra.</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <a href="images/utilidades/utilidades_venta.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/utilidades_venta.png" alt="utilidades_venta" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-6">
                                    <a href="images/utilidades/utilidades_compra.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/utilidades_compra.png" alt="utilidades_compra" class="img-responsive img-thumbnail"></a>
                                </div>
                            </div>

                            <h4>Conexión</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/utilidades/utilidades_conexion.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/utilidades_conexion.png" alt="utilidades_conexion" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Servidor Correo Saliente</strong> - Servidor correo saliente asociado a nuestra empresa.</li>
                                        <li><strong>Nombre Usuario</strong> - Nombre de usuario que aparecerá en los correos enviados.</li>
                                        <li><strong>Cuenta Correo</strong> - Cuenta de correo asociada a nuestro servidor de correo.</li>
                                        <li><strong>Usuario</strong> -  Usuario con el que se autenticará en el servidor de correo.</li>
                                        <li><strong>Contraseña</strong> - Contraseña con la que se autenticará en el servidor de correo.</li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line9_4">E-mails Enviados<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">Desde aquí podremos crear/consultar/buscar el histórico de e-mails de nuestra empresa.</p>
                            <hr>

                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/utilidades/mails_historico.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/mails_historico.png" alt="mails_historico" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Nº Email</strong> - Código único que identificará al e-mail, será autogenerado.</li>
                                        <li><strong>Usuario</strong> - Usuario que ha creado el e-mail.</li>
                                        <li><strong>Entidad</strong> - Entidad asociada al e-mail.</li>
                                        <li><strong>Código Documento</strong> -  Código propio que defina el usuario para la localización del e-mail.</li>
                                        <li><strong>Fecha Envío</strong> - Fecha de envío del e-mail.</li>
                                        <li><strong>Hora Envío</strong> - Hora de envío del e-mail.</li>
                                        <li><strong>Enviado Por</strong> - Usuario remitente.</li>
                                        <li><strong>Asunto E-mail</strong> - Asunto del e-mail.</li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al e-mail.</li>
                                        <li><strong>Destinatarios de E-mail?</strong> -  Destinatorios del e-mail.</li>
                                        <li><strong>Adjuntos</strong> - Nombre archivos adjuntos del e-mail.</li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                        <hr class="separador">

                        <div class="row">
                            <h3 id="line9_5">Incidencias Doc<a href="#top"> Ir arriba <i class="glyphicon glyphicon-chevron-up"></i></a></h3>
                            <p class="parrafos-definicion">En este formulario dispondremos del histórico de incidencias.</p>
                            <hr>

                            <div class="row">
                                <div class="col-md-4">
                                    <a href="images/utilidades/incidencias_historico.png" data-rel="prettyPhoto"><img src="https://aycloud.selfip.net/images/utilidades/incidencias_historico.png" alt="incidencias_historico" class="img-responsive img-thumbnail"></a>
                                </div>
                                <div class="col-md-8">
                                    <ul class="columnas-diccionario">
                                        <li><strong>Código</strong> - Código único que identificará al histórico de la incidencia.</li>
                                        <li><strong>Entidad</strong> - Entidad relacionada con la incidencia.</li>
                                        <li><strong>Código Documento</strong> - Código relacionado con la entidad marcada en el campo anterior.</li>
                                        <li><strong>Fecha</strong> -  Fecha en la que se produce el histórico de la incidencia.</li>
                                        <li><strong>Usuario</strong> - Usuario que creado el histórico de la incidencia.</li>
                                        <li><strong>Estado</strong> - S (Sí Resuelto) o N (No Resuelto). Indica si la incidencia ha sido resulta.</li>
                                        <li><strong>Observaciones</strong> - Observaciones asociadas al histórico de la incidencia.</li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                    </section>
                    <!--UTILIDADES-->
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

