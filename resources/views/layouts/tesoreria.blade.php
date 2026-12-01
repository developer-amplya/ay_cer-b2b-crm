@extends('layouts.marco')

@section('content')
@include('layouts.menu')
@include('layouts.tesoreria_menu')

<div class="container" id="bodyContent">
    @if(session()->has('error') || session()->has('message') || session()->has('warning'))
        <div style="margin-top: 12px;">
            @include('errors.errors-and-messages')
        </div>
    @endif

    <div class="dashboard-hero" style="margin-top: 8px;">
        <div>
            <h2>Tesorería</h2>
            <p>Control integral de cartera de cobros y pagos, remesas bancarias, movimientos de caja/bancos y previsión de liquidez.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Tarjeta 1: Cobros de Clientes -->
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-download-alt"></i></div>
                    <h3 class="module-card-title">Cobros y Remesas</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Gestión de vencimientos de facturas emitidas, anticipos de clientes, control de morosidad y remesas de cobro bancarias.
                </p>
                <div class="module-card-links">
                    @if (!in_array('cobros', auth()->user()->accesos))
                        <a href="{{ url('/cobros') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Cartera Cobros</a>
                    @endif
                    @if (!in_array('remesas', auth()->user()->accesos))
                        <a href="{{ url('/remesas') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Remesas Cobros</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Pagos a Proveedores -->
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-upload"></i></div>
                    <h3 class="module-card-title">Pagos y Transferencias</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Seguimiento de cartera de pagos a proveedores, efectos pendientes y generación de remesas de pago y transferencias.
                </p>
                <div class="module-card-links">
                    @if (!in_array('pagos', auth()->user()->accesos))
                        <a href="{{ url('/pagos') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Cartera Pagos</a>
                    @endif
                    @if (!in_array('transferencias', auth()->user()->accesos))
                        <a href="{{ url('/transferencias') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Remesas Pagos</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Caja, Bancos y Previsión -->
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-euro"></i></div>
                    <h3 class="module-card-title">Caja, Bancos y Previsión</h3>
                </div>
                <p style="font-size: 13px; color: #57534e; margin-bottom: 14px;">
                    Registro de movimientos de caja y cuentas bancarias, conciliación de saldos y cálculo de previsión de tesorería.
                </p>
                <div class="module-card-links">
                    @if (!in_array('mvcaja', auth()->user()->accesos))
                        <a href="{{ url('/mvcaja') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Movimientos Caja/Bancos</a>
                    @endif
                    @if (!in_array('prtesoreria', auth()->user()->accesos))
                        <a href="{{ url('/prtesoreria') }}" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Previsión Tesorería</a>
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
