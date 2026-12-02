@extends('layouts.marco')

@section('content')

@include('layouts.menu')

<div class="container">
    @if(session()->has('error') || session()->has('message') || session()->has('warning'))
        <div style="margin-top: 16px;">
            @include('errors.errors-and-messages')
        </div>
    @endif

    <div class="dashboard-hero">
        <div>
            <h2>Bienvenido, {{ Auth::user()->nombre }}</h2>
            <p>Selecciona un módulo del menú superior o accede directamente desde los accesos rápidos.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        @if (!in_array('archivos', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-folder-open"></i></div>
                    <h3 class="module-card-title">Archivos Maestros</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('clientes', auth()->user()->accesos))
                        <a href="{{ url('/clientes') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Clientes</a>
                    @endif
                    @if (!in_array('proveedores', auth()->user()->accesos))
                        <a href="{{ url('/proveedores') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Proveedores</a>
                    @endif
                    @if (!in_array('articulos', auth()->user()->accesos))
                        <a href="{{ url('/articulos') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Artículos</a>
                    @endif
                    @if (!in_array('almacenes', auth()->user()->accesos))
                        <a href="{{ url('/almacenes') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Almacenes</a>
                    @endif
                    @if (!in_array('bancos', auth()->user()->accesos))
                        <a href="{{ url('/bancos') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Bancos</a>
                    @endif
                    @if (!in_array('vendedores', auth()->user()->accesos))
                        <a href="{{ url('/vendedores') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Captadores / Gestores</a>
                    @endif
                    @if (!in_array('fpago', auth()->user()->accesos))
                        <a href="{{ url('/fpago') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">F.Pago</a>
                    @endif
                    @if (!in_array('tarifas', auth()->user()->accesos))
                        <a href="{{ url('/tarifas') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Tarifas</a>
                    @endif
                    @if (!in_array('familias', auth()->user()->accesos))
                        <a href="{{ url('/familias') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Familias y Grupos</a>
                    @endif
                    @if (!in_array('capitulos', auth()->user()->accesos))
                        <a href="{{ url('/capitulos') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Capítulos</a>
                    @endif
                    @if (!in_array('categorias', auth()->user()->accesos))
                        <a href="{{ url('/categorias') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Categorías Profesionales</a>
                    @endif
                    @if (!in_array('actividad-pro', auth()->user()->accesos))
                        <a href="{{ url('/actividad-pro') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Actividad del Proveedor</a>
                    @endif
                    @if (!in_array('zonas', auth()->user()->accesos))
                        <a href="{{ url('/zonas') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Zonas</a>
                    @endif
                    @if (!in_array('fcli_acs', auth()->user()->accesos))
                        <a href="{{ url('/fcli_acs') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Ac. Comerciales</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('proyectos', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-stats"></i></div>
                    <h3 class="module-card-title">Proyectos</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('obras-visor-global', auth()->user()->accesos))
                        <a href="{{ url('/obras-visor-global') }}" class="module-chip quick-nav-link" data-mainmenu="proyectos">Visor Global de Proyectos</a>
                    @endif
                    @if (!in_array('capitulos', auth()->user()->accesos))
                        <a href="{{ url('/capitulos?menu=proyectos') }}" class="module-chip quick-nav-link" data-mainmenu="proyectos">Capítulos</a>
                    @endif
                    @if (!in_array('presupuestos', auth()->user()->accesos))
                        <a href="{{ url('/presupuestos?menu=proyectos') }}" class="module-chip quick-nav-link" data-mainmenu="proyectos">Estudio Obra</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('crm', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-bullhorn"></i></div>
                    <h3 class="module-card-title">CRM Comercial</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('fclientes', auth()->user()->accesos))
                        <a href="{{ url('/fclientes') }}" class="module-chip quick-nav-link" data-mainmenu="crm">Futuros Clientes</a>
                    @endif
                    @if (!in_array('visitas', auth()->user()->accesos))
                        <a href="{{ url('/visitas') }}" class="module-chip quick-nav-link" data-mainmenu="crm">Visitas</a>
                    @endif
                    @if (!in_array('llamadas', auth()->user()->accesos))
                        <a href="{{ url('/llamadas') }}" class="module-chip quick-nav-link" data-mainmenu="crm">Llamadas</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('ventas', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-shopping-cart"></i></div>
                    <h3 class="module-card-title">Ventas</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('presupuestos', auth()->user()->accesos))
                        <a href="{{ url('/presupuestos') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">Estudio Obra</a>
                    @endif
                    @if (!in_array('pedidos_cl', auth()->user()->accesos))
                        <a href="{{ url('/pedidos_cl') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">Pedidos</a>
                    @endif
                    @if (!in_array('alb-venta', auth()->user()->accesos))
                        <a href="{{ url('/alb-venta') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">Albaranes</a>
                    @endif
                    @if (!in_array('facturas-e', auth()->user()->accesos))
                        <a href="{{ url('/facturas-e') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">Facturas</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('compras', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-inbox"></i></div>
                    <h3 class="module-card-title">Compras</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('pedidos_pr', auth()->user()->accesos))
                        <a href="{{ url('/pedidos_pr') }}" class="module-chip quick-nav-link" data-mainmenu="compras">Pedidos</a>
                    @endif
                    @if (!in_array('alb-compra', auth()->user()->accesos))
                        <a href="{{ url('/alb-compra') }}" class="module-chip quick-nav-link" data-mainmenu="compras">Albaranes</a>
                    @endif
                    @if (!in_array('facturas-r', auth()->user()->accesos))
                        <a href="{{ url('/facturas-r') }}" class="module-chip quick-nav-link" data-mainmenu="compras">Facturas</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('almacen', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-th-large"></i></div>
                    <h3 class="module-card-title">Almacén</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('inventario', auth()->user()->accesos))
                        <a href="{{ url('/inventario') }}" class="module-chip quick-nav-link" data-mainmenu="almacen">Inventario</a>
                    @endif
                    @if (!in_array('trasvases', auth()->user()->accesos))
                        <a href="{{ url('/trasvases') }}" class="module-chip quick-nav-link" data-mainmenu="almacen">Trasvases</a>
                    @endif
                    @if (!in_array('reposauto', auth()->user()->accesos))
                        <a href="{{ url('/reposauto') }}" class="module-chip quick-nav-link" data-mainmenu="almacen">Reposición Automática</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('tesoreria', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-euro"></i></div>
                    <h3 class="module-card-title">Tesorería</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('cobros', auth()->user()->accesos))
                        <a href="{{ url('/cobros') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Cartera Cobros</a>
                    @endif
                    @if (!in_array('remesas', auth()->user()->accesos))
                        <a href="{{ url('/remesas') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Remesas Cobros</a>
                    @endif
                    @if (!in_array('pagos', auth()->user()->accesos))
                        <a href="{{ url('/pagos') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Cartera Pagos</a>
                    @endif
                    @if (!in_array('transferencias', auth()->user()->accesos))
                        <a href="{{ url('/transferencias') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Remesas Pagos</a>
                    @endif
                    @if (!in_array('mvcaja', auth()->user()->accesos))
                        <a href="{{ url('/mvcaja') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Movimientos Caja/Bancos</a>
                    @endif
                    @if (!in_array('prtesoreria', auth()->user()->accesos))
                        <a href="{{ url('/prtesoreria') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Previsión Tesorería</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('produccion', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-wrench"></i></div>
                    <h3 class="module-card-title">S.A.T. & Producción</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('partes', auth()->user()->accesos))
                        <a href="{{ url('/partes') }}" class="module-chip quick-nav-link" data-mainmenu="produccion">Apertura de Asistencias</a>
                    @endif
                    @if (!in_array('maquinas', auth()->user()->accesos))
                        <a href="{{ url('/maquinas') }}" class="module-chip quick-nav-link" data-mainmenu="produccion">Máquinas</a>
                    @endif
                    @if (!in_array('partes-p', auth()->user()->accesos))
                        <a href="{{ url('/partes-p') }}" class="module-chip quick-nav-link" data-mainmenu="produccion">Partes de Producción</a>
                    @endif
                    @if (!in_array('posibilidades-produccion', auth()->user()->accesos))
                        <a href="{{ url('/posibilidades-produccion') }}" class="module-chip quick-nav-link" data-mainmenu="produccion">Posibilidades de Producción</a>
                    @endif
                    @if (!in_array('necesidades-produccion', auth()->user()->accesos))
                        <a href="{{ url('/necesidades-produccion') }}" class="module-chip quick-nav-link" data-mainmenu="produccion">Necesidades de Producción</a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('utilidades', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-cog"></i></div>
                    <h3 class="module-card-title">Utilidades</h3>
                </div>
                <div class="module-card-links">
                    @if (!in_array('conexcontable', auth()->user()->accesos))
                        <a href="{{ url('/conexcontable') }}" class="module-chip quick-nav-link" data-mainmenu="utilidades">Conexión Contable</a>
                    @endif
                    @if (!in_array('importatarifas', auth()->user()->accesos))
                        <a href="{{ url('/importatarifas') }}" class="module-chip quick-nav-link" data-mainmenu="utilidades">Importación Tarifas</a>
                    @endif
                    @if (!in_array('parametros', auth()->user()->accesos))
                        <a href="{{ url('/parametros') }}" class="module-chip quick-nav-link" data-mainmenu="utilidades">Parámetros</a>
                    @endif
                    @if (!in_array('hmail', auth()->user()->accesos))
                        <a href="{{ url('/hmail') }}" class="module-chip quick-nav-link" data-mainmenu="utilidades">E-mails Enviados</a>
                    @endif
                    @if (!in_array('hincidencias', auth()->user()->accesos))
                        <a href="{{ url('/hincidencias') }}" class="module-chip quick-nav-link" data-mainmenu="utilidades">Incidencias Doc</a>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    $(document).ready(function () {
        var rutas_origen = [];
        rutas_origen.push(window.location.href);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);

        $('.quick-nav-link').on('click', function () {
            sessionStorage.removeItem('entidad');
            sessionStorage.removeItem('registro_activo');
            sessionStorage.removeItem('registros_entidad_relacionada');
            sessionStorage.removeItem('formulario_obj');
            sessionStorage.accion = 'insertar';
            sessionStorage.mainmenu_item = $(this).data('mainmenu');
        });
    });
</script>
@endsection
