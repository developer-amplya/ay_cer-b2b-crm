@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.ventas_menu')

<div class="container" id="bodyContent">
    @if(session()->has('error') || session()->has('message') || session()->has('warning'))
        <div style="margin-top: 12px;">
            @include('errors.errors-and-messages')
        </div>
    @endif

    <div class="dashboard-hero" style="margin-top: 8px;">
        <div>
            <h2>Ventas</h2>
            <p>Gestión comercial completa: estudios de obra en árbol, pedidos de clientes, albaranes de entrega y facturación emitida.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        @if (!in_array('presupuestos', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-tree-conifer"></i></div>
                    <h3 class="module-card-title">Estudio Obra</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Elaboración de estudios y presupuestos de obra en 3 opciones (A/B/C), editor jerárquico en árbol (capítulos, subcapítulos, partidas y descompuestos), mediciones, revisiones e impresión PDF.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/presupuestos') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">
                        <i class="glyphicon glyphicon-open"></i> Abrir Estudio Obra
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('pedidos_cl', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-list-alt"></i></div>
                    <h3 class="module-card-title">Pedidos</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Registro y seguimiento de pedidos de clientes, control de líneas pendientes de servir y generación directa de albaranes de venta.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/pedidos_cl') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">
                        <i class="glyphicon glyphicon-open"></i> Abrir Pedidos
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('alb-venta', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-send"></i></div>
                    <h3 class="module-card-title">Albaranes</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Control de entregas y albaranes de venta valorados, descuentos comerciales, gastos financieros, porte y facturación automática.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/alb-venta') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">
                        <i class="glyphicon glyphicon-open"></i> Abrir Albaranes
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if (!in_array('facturas-e', auth()->user()->accesos))
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-euro"></i></div>
                    <h3 class="module-card-title">Facturas</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Emisión y consulta de facturas a clientes, desglose de bases e impuestos, impresión PDF, envío por correo y enlace con cartera de cobros.
                </p>
                <div class="module-card-links">
                    <a href="{{ url('/facturas-e') }}" class="module-chip quick-nav-link" data-mainmenu="ventas">
                        <i class="glyphicon glyphicon-open"></i> Abrir Facturas
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
