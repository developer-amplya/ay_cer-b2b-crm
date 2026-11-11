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
                    @if (!in_array('vendedores', auth()->user()->accesos))
                        <a href="{{ url('/vendedores') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Vendedores</a>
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
                        <a href="{{ url('/presupuestos') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">Presupuestos</a>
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

        @if (!in_array('tesoreria', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-euro"></i></div>
                    <h3 class="module-card-title">Tesorería</h3>
                </div>
                <div class="module-card-links">
                    <a href="{{ url('/cobros') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Cobros</a>
                    <a href="{{ url('/pagos') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Pagos</a>
                    <a href="{{ url('/remesas') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Remesas</a>
                    <a href="{{ url('/prtesoreria') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Previsión</a>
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
                    <a href="{{ url('/partes') }}" class="module-chip quick-nav-link" data-mainmenu="produccion">Asistencias</a>
                    <a href="{{ url('/maquinas') }}" class="module-chip quick-nav-link" data-mainmenu="produccion">Máquinas</a>
                    <a href="{{ url('/partes-p') }}" class="module-chip quick-nav-link" data-mainmenu="produccion">Partes Prod.</a>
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
                    <a href="{{ url('/parametros') }}" class="module-chip quick-nav-link" data-mainmenu="utilidades">Parámetros</a>
                    <a href="{{ url('/conexcontable') }}" class="module-chip quick-nav-link" data-mainmenu="utilidades">Contabilidad</a>
                    <a href="{{ url('/hmail') }}" class="module-chip quick-nav-link" data-mainmenu="utilidades">E-mails</a>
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
