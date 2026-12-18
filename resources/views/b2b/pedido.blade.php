@extends('layouts.marco')

@section('content')

@include('layouts.menu')

<div class="container b2b-pagina">
    <div class="b2b-cabecera">
        <h2>Pedido {{ $pedido['numero'] }}</h2>
        <span class="text-muted">{{ $cliente['codigo'] }} · {{ $cliente['nombre'] }}</span>
        <div class="ms-auto d-flex gap-2 no-print">
            <a href="{{ url('/pedidos') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir</button>
        </div>
    </div>

    @include('b2b._aviso_demo')

    @if ($pedido['comentario'] !== '')
        <div class="b2b-comentario"><i class="bi bi-chat-left-text"></i> {!! nl2br(e($pedido['comentario'])) !!}</div>
    @endif

    <div class="table-responsive">
        <table class="table align-middle tabla-detalle">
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
                        <td class="fw-semibold">{{ $l['codigo'] }}</td>
                        <td>{{ $l['descripcion'] }}</td>
                        <td class="text-end">{{ $l['cantidad'] }}</td>
                        <td class="text-end">{{ $l['precio'] }} €</td>
                        <td class="text-end">{{ $l['dto'] }}</td>
                        <td class="text-center">{{ $l['palets'] }}</td>
                        <td class="text-center">{{ $l['cajas'] }}</td>
                        <td class="text-center">{{ $l['piezas'] }}</td>
                        <td class="text-end">{{ number_format($l['importe'], 2, ',', '.') }} €</td>
                        <td class="text-end">{{ number_format($l['peso'], 2, ',', '.') }} Kg</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">Este pedido no tiene líneas.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="8" class="text-end">Total</td>
                    <td class="text-end">{{ number_format($pedido['total']['importe'], 2, ',', '.') }} €</td>
                    <td class="text-end">{{ number_format($pedido['total']['peso'], 2, ',', '.') }} Kg</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
