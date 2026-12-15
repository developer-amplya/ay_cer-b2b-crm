@extends('layouts.marco_bs5')

@section('content')
@include('layouts.bs5.menu')
@include('layouts.bs5.crm_menu')

<div class="container" id="bodyContent">
    @if(session()->has('error') || session()->has('message') || session()->has('warning'))
        <div style="margin-top: 12px;">
            @include('errors.bs5.errors-and-messages')
        </div>
    @endif

    <div class="dashboard-hero" style="margin-top: 8px;">
        <div>
            <h2>CRM Comercial</h2>
            <p>Seguimiento de la actividad comercial: agenda de visitas a clientes y gestión de futuros clientes.</p>
        </div>
    </div>

    <div class="dashboard-grid">

        @if (!in_array('visitas', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="bi bi-calendar3"></i></div>
                    <h3 class="module-card-title">Visitas</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Gestión de visitas comerciales a clientes y potenciales, consulta de presupuestos, cobros y facturas asociadas.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/visitas') }}" class="module-chip quick-nav-link" data-mainmenu="crm">
                        <i class="bi bi-calendar3"></i> Abrir Visitas
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('fclientes', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="bi bi-person"></i></div>
                    <h3 class="module-card-title">Futuros Clientes</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Cartera de clientes potenciales, captación comercial, datos de contacto y seguimiento de oportunidades.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/fclientes') }}" class="module-chip quick-nav-link" data-mainmenu="crm">
                        <i class="bi bi-person"></i> Abrir Futuros Clientes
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
