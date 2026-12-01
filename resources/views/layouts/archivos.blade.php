@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.archivos_menu')

<div class="container" id="bodyContent">
    @if(session()->has('error') || session()->has('message') || session()->has('warning'))
        <div style="margin-top: 12px;">
            @include('errors.errors-and-messages')
        </div>
    @endif

    <div class="dashboard-hero" style="margin-top: 8px;">
        <div>
            <h2>Archivos Maestros</h2>
            <p>Gestiona las tablas maestras de terceros, catálogo de artículos, estructura de proyectos, tesorería y parámetros comerciales.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Tarjeta 1: Terceros y Comercial -->
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-user"></i></div>
                    <h3 class="module-card-title">Terceros y Comercial</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Fichas de clientes, proveedores, captadores/gestores, actividades de proveedores, zonas y acciones comerciales.
                </p>
                <div class="module-card-links">
                    @if (!in_array('clientes', auth()->user()->accesos))
                        <a href="{{ url('/clientes') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Clientes</a>
                    @endif
                    @if (!in_array('proveedores', auth()->user()->accesos))
                        <a href="{{ url('/proveedores') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Proveedores</a>
                    @endif
                    @if (!in_array('vendedores', auth()->user()->accesos))
                        <a href="{{ url('/vendedores') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Captadores / Gestores</a>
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

        <!-- Tarjeta 2: Catálogo, Estructura y Personal -->
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-th-list"></i></div>
                    <h3 class="module-card-title">Catálogo, Obra y Categorías</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Artículos y partidas, familias y grupos contables, capítulos de presupuestos, almacenes y categorías profesionales.
                </p>
                <div class="module-card-links">
                    @if (!in_array('articulos', auth()->user()->accesos))
                        <a href="{{ url('/articulos') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Artículos</a>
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
                    @if (!in_array('almacenes', auth()->user()->accesos))
                        <a href="{{ url('/almacenes') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Almacenes</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Tesorería y Condiciones Económicas -->
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-euro"></i></div>
                    <h3 class="module-card-title">Tesorería y Tarifas</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Cuentas bancarias y cajas, formas de pago con vencimientos y tarifas de precios con márgenes y comisiones.
                </p>
                <div class="module-card-links">
                    @if (!in_array('bancos', auth()->user()->accesos))
                        <a href="{{ url('/bancos') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Bancos</a>
                    @endif
                    @if (!in_array('fpago', auth()->user()->accesos))
                        <a href="{{ url('/fpago') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">F.Pago</a>
                    @endif
                    @if (!in_array('tarifas', auth()->user()->accesos))
                        <a href="{{ url('/tarifas') }}" class="module-chip quick-nav-link" data-mainmenu="archivos">Tarifas</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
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
