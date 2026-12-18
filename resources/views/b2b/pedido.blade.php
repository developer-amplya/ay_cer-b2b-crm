@extends('layouts.marco')

@section('content')

@include('layouts.menu')

@include('b2b._submenu')

<div class="container b2b-pagina b2b-ventana" id="bodyContent">
    <div class="gs-window-header">
        <h2 class="page-title">B2B <span class="bi bi-chevron-right"></span> Mis pedidos <span class="bi bi-chevron-right"></span> Pedido {{ $pedido['numero'] }}</h2>
        <div class="gs-header-cliente"><i class="bi bi-shop"></i> {{ $cliente['codigo'] }} · {{ $cliente['nombre'] }}</div>
    </div>

    <ul class="nav nav-tabs gs-tabs" id="tabs">
        <li class="nav-item"><span class="nav-link active"><i class="bi bi-receipt"></i> Líneas del pedido</span></li>
    </ul>
    <div class="tab-content">
        <div class="buttons-area clearfix no-print">
            <button type="button" class="btn btn-custom btn-custom-blue" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir</button>
            <a href="{{ url('/pedidos') }}" class="btn btn-custom ayuda-formulario"><i class="bi bi-arrow-left"></i> Volver a Mis pedidos</a>
        </div>
        <div class="gs-panel-body">
            @include('b2b._aviso_demo')

            @if ($pedido['comentario'] !== '')
                <div class="b2b-comentario"><i class="bi bi-chat-left-text"></i> {!! nl2br(e($pedido['comentario'])) !!}</div>
            @endif

            <div class="table-responsive">
                <table class="table align-middle tabla-detalle tabla-apilable">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th class="text-end">Cant. m²</th>
                            <th class="text-end">Precio</th>
                            <th class="text-end">Dto %</th>
                            <th class="text-center">Palets</th>
                            <th class="text-center">Cajas</th>
                            <th class="text-center">Piezas</th>
                            <th class="text-end">Importe</th>
                            <th class="text-end">Peso</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pedido['lineas'] as $l)
                            <tr>
                                <td class="fw-semibold" data-label="Código">{{ $l['codigo'] }}</td>
                                <td data-label="Descripción">{{ $l['descripcion'] }}</td>
                                <td class="text-end" data-label="Cant. m²">{{ $l['cantidad'] }}</td>
                                <td class="text-end" data-label="Precio">{{ $l['precio'] }} €</td>
                                <td class="text-end" data-label="Dto %">{{ $l['dto'] }}</td>
                                <td class="text-center" data-label="Palets">{{ $l['palets'] }}</td>
                                <td class="text-center" data-label="Cajas">{{ $l['cajas'] }}</td>
                                <td class="text-center" data-label="Piezas">{{ $l['piezas'] }}</td>
                                <td class="text-end" data-label="Importe">{{ number_format($l['importe'], 2, ',', '.') }} €</td>
                                <td class="text-end" data-label="Peso">{{ number_format($l['peso'], 2, ',', '.') }} Kg</td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted py-4">Este pedido no tiene líneas.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="8" class="text-end total-etiqueta">Total</td>
                            <td class="text-end" data-label="Total importe">{{ number_format($pedido['total']['importe'], 2, ',', '.') }} €</td>
                            <td class="text-end" data-label="Total peso">{{ number_format($pedido['total']['peso'], 2, ',', '.') }} Kg</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
