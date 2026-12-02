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

    <title>ayCloud | Mapa Web</title>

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
                            <h1>Mapa Web</h1>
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

                    <ul class="docs-sidebar">
                        @if (!in_array('archivos',auth()->user()->accesos))
                        <li><a href="{{ url('/archivos') }}" target="_blank">Archivos <i class="glyphicon glyphicon-new-window"></i></a>
                                <ul class="nav">
                                    <li><a href="{{ url('/fpago') }}" target="_blank">Formas de Pago <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/tarifas') }}" target="_blank">Tarifas <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/familias') }}" target="_blank">Familias y Grupos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/capitulos') }}" target="_blank">Capítulos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/categorias') }}" target="_blank">Categorías Profesionales <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/actividad-pro') }}" target="_blank">Actividad del Proveedor <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/zonas') }}" target="_blank">Zonas <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/clientes') }}" target="_blank">Clientes <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/proveedores') }}" target="_blank">Proveedores <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/articulos') }}" target="_blank">Artículos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/almacenes') }}" target="_blank">Almacenes <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/bancos') }}" target="_blank">Bancos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/vendedores') }}" target="_blank">Captadores / Gestores <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/fcli_acs') }}" target="_blank">Acciones Comerciales <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                        </li>
                        @endif
                        @if (!in_array('compras',auth()->user()->accesos))
                        <li><a href="{{ url('/compras') }}" target="_blank">Compras <i class="glyphicon glyphicon-new-window"></i></a>
                                 <ul class="nav">
                                    <li><a href="{{ url('/pedidos_pr') }}" target="_blank">Pedidos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/alb-compra') }}" target="_blank">Albaranes <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/facturas-r') }}" target="_blank">Facturas <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                            </li>
                        @endif
                        @if (!in_array('proyectos',auth()->user()->accesos))
                            <li><a href="{{ url('/proyectos') }}" target="_blank">Proyectos <i class="glyphicon glyphicon-new-window"></i></a>
                                <ul class="nav">
                                    <li><a href="{{ url('/obras-visor-global') }}" target="_blank">Visor Global de Proyectos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/capitulos?menu=proyectos') }}" target="_blank">Capítulos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/presupuestos?menu=proyectos') }}" target="_blank">Estudio Obra <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                            </li>
                        @endif
                        @if (!in_array('ventas',auth()->user()->accesos))
                            <li><a href="{{ url('/ventas') }}" target="_blank">Ventas <i class="glyphicon glyphicon-new-window"></i></a>
                                <ul class="nav">
                                    <li><a href="{{ url('/presupuestos') }}" target="_blank">Estudio Obra <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/pedidos_cl') }}" target="_blank">Pedidos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/alb-venta') }}" target="_blank">Albaranes <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/facturas-e') }}" target="_blank">Facturas <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                            </li>
                        @endif
                        @if (!in_array('almacen',auth()->user()->accesos))
                            <li><a href="{{ url('/almacen') }}" target="_blank">Almacén <i class="glyphicon glyphicon-new-window"></i></a>
                                 <ul class="nav">
                                    <li><a href="{{ url('/inventario') }}" target="_blank">Inventario <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/trasvases') }}" target="_blank">Trasvases <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/reposauto') }}" target="_blank">Reposición Automática <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                            </li>
                        @endif
                        @if (!in_array('tesoreria',auth()->user()->accesos))
                            <li><a href="{{ url('/tesoreria') }}" target="_blank">Tesorería <i class="glyphicon glyphicon-new-window"></i></a>
                                <ul class="nav">
                                    <li><a href="{{ url('/cobros') }}" target="_blank">Cartera Cobros <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/remesas') }}" target="_blank">Remesas Cobros <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/pagos') }}" target="_blank">Cartera Pagos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/transferencias') }}" target="_blank">Remesas Pagos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/mvcaja') }}" target="_blank">Movimientos Caja/Bancos <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/prtesoreria') }}" target="_blank">Previsión Tesorería <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                            </li>
                        @endif
                        @if (!in_array('crm',auth()->user()->accesos))
                            <li><a href="{{ url('/crm') }}" target="_blank">CRM <i class="glyphicon glyphicon-new-window"></i></a>
                                <ul class="nav">
                                    <li><a href="{{ url('/llamadas') }}" target="_blank">Llamadas <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/visitas') }}" target="_blank">Visitas <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                            </li>
                        @endif
                        @if (!in_array('produccion',auth()->user()->accesos))
                            <li><a href="{{ url('/produccion') }}" target="_blank">S.A.T & Producción <i class="glyphicon glyphicon-new-window"></i></a>
                                <ul class="nav">
                                    <li><a href="{{ url('/partes') }}" target="_blank">Apertura de Asistencias <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/maquinas') }}" target="_blank">Máquinas <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/partes-p') }}" target="_blank">Partes de Producción <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/posibilidades-produccion') }}" target="_blank">Posibilidades de Producción <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/necesidades-produccion') }}" target="_blank">Necesidades de Producción <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                            </li>
                        @endif
                        @if (!in_array('utilidades',auth()->user()->accesos))
                            <li><a href="{{ url('/utilidades') }}" target="_blank">Utilidades <i class="glyphicon glyphicon-new-window"></i></a>
                                <ul class="nav">
                                    <li><a href="{{ url('/conexcontable') }}" target="_blank">Conexión Contable <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/importatarifas') }}" target="_blank">Importación Tarifas <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/parametros') }}" target="_blank">Parámetros <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/hmail') }}" target="_blank">E-mails Enviados <i class="glyphicon glyphicon-new-window"></i></a></li>
                                    <li><a href="{{ url('/hincidencias') }}" target="_blank">Incidencias Doc <i class="glyphicon glyphicon-new-window"></i></a></li>
                                </ul>
                            </li>
                        @endif
                    </ul>
                </div>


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

</body>

</html>
