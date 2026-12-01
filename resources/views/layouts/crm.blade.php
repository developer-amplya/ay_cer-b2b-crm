@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.crm_menu')

<div class="container" id="bodyContent">
    @if(session()->has('error') || session()->has('message') || session()->has('warning'))
        <div style="margin-top: 12px;">
            @include('errors.errors-and-messages')
        </div>
    @endif

    <div class="dashboard-hero" style="margin-top: 8px;">
        <div>
            <h2>CRM Comercial</h2>
            <p>Seguimiento de la actividad comercial: registro de llamadas, agenda de visitas a clientes y gestión de futuros clientes.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        @if (!in_array('llamadas', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-earphone"></i></div>
                    <h3 class="module-card-title">Llamadas</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Control de llamadas comerciales realizadas y recibidas, seguimiento de contactos y avisos pendientes.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/llamadas') }}" class="module-chip quick-nav-link" data-mainmenu="crm">
                        <i class="glyphicon glyphicon-earphone"></i> Abrir Llamadas
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('visitas', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-calendar"></i></div>
                    <h3 class="module-card-title">Visitas</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Gestión de visitas comerciales a clientes y potenciales, consulta de presupuestos, cobros y facturas asociadas.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/visitas') }}" class="module-chip quick-nav-link" data-mainmenu="crm">
                        <i class="glyphicon glyphicon-calendar"></i> Abrir Visitas
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('fclientes', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-user"></i></div>
                    <h3 class="module-card-title">Futuros Clientes</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Cartera de clientes potenciales, captación comercial, datos de contacto y seguimiento de oportunidades.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/fclientes') }}" class="module-chip quick-nav-link" data-mainmenu="crm">
                        <i class="glyphicon glyphicon-user"></i> Abrir Futuros Clientes
                    </a>
                </div>
            </div>
        </div>
        @endif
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
