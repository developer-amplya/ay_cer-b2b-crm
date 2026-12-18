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
            <h2>Hola, {{ Auth::user()->nombre }}</h2>
            <p>Tu día a día comercial en un solo sitio: visitas, futuros clientes, pedidos y stock.</p>
        </div>
    </div>

    {{-- Panel (fase 4): datos por AJAX de /inicio/datos; lo pinta public/js/b2b.js --}}
    <div class="row g-3 panel-inicio" id="panel-inicio" data-url="{{ url('/inicio/datos') }}" data-pedidos="{{ url('/pedidos') }}">
        <div class="col-lg-6">
            <div class="panel-card">
                <div class="panel-card-head">
                    <h3><i class="bi bi-pie-chart"></i> Pedidos</h3>
                    <span class="badge-demo d-none" id="demo-pedidos">Datos de demostración</span>
                </div>
                <div class="panel-sub" id="panel-cliente">&nbsp;</div>
                <div class="row g-2 align-items-end panel-filtros">
                    <div class="col-6 col-sm-4">
                        <label for="panel-desde" class="form-label">Desde</label>
                        <input type="text" id="panel-desde" class="form-control form-control-sm calendario" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4">
                        <label for="panel-hasta" class="form-label">Hasta</label>
                        <input type="text" id="panel-hasta" class="form-control form-control-sm calendario" autocomplete="off">
                    </div>
                    <div class="col-sm-4 panel-estados">
                        <div class="form-check"><input class="form-check-input panel-estado" type="checkbox" value="0" id="estado-realizado" checked><label class="form-check-label" for="estado-realizado">Realizados</label></div>
                        <div class="form-check"><input class="form-check-input panel-estado" type="checkbox" value="1" id="estado-parcial" checked><label class="form-check-label" for="estado-parcial">Parcialmente servidos</label></div>
                        <div class="form-check"><input class="form-check-input panel-estado" type="checkbox" value="2" id="estado-servido" checked><label class="form-check-label" for="estado-servido">Servidos</label></div>
                    </div>
                </div>
                <div class="panel-grafico">
                    <canvas id="grafico-pedidos" aria-label="Pedidos por estado" role="img"></canvas>
                    <div class="panel-vacio d-none" id="pedidos-vacio">No hay pedidos en estas fechas.</div>
                </div>
                <p class="panel-ayuda">Pincha en un trozo para ver esos pedidos.</p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="panel-card">
                <div class="panel-card-head">
                    <h3><i class="bi bi-bar-chart"></i> Oportunidades y visitas</h3>
                    <span class="badge-demo d-none" id="demo-actividad">Datos de demostración</span>
                </div>
                <div class="panel-sub">Oportunidades de negocio y visitas pendientes de los últimos 6 meses</div>
                <div class="panel-grafico panel-grafico-barras">
                    <canvas id="grafico-actividad" aria-label="Oportunidades y visitas por mes" role="img"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        @if (!in_array('crm', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="bi bi-megaphone"></i></div>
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
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="bi bi-box-seam"></i></div>
                    <h3 class="module-card-title">B2B</h3>
                </div>
                <div class="module-card-links">
                    <a href="{{ url('/pedidos') }}" class="module-chip">Mis pedidos</a>
                    <a href="{{ url('/stock') }}" class="module-chip">Stock</a>
                    <a href="{{ url('/proximamente/catalogo') }}" class="module-chip">Catálogo</a>
                    <a href="{{ url('/proximamente/ofertas') }}" class="module-chip">Ofertas</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('vendor/chartjs-4.4.7/chart.umd.min.js') }}"></script>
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
