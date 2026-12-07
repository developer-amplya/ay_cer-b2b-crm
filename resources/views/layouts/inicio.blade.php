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
            <p>Gestión comercial y oportunidades: agenda de visitas y cartera de futuros clientes.</p>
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
