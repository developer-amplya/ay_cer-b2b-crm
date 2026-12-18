@extends('layouts.marco')

@section('content')

@include('layouts.menu')

<div class="container b2b-pagina">
    @if (!$cliente)
        <div class="proximamente-card">
            <div class="proximamente-icono"><i class="bi bi-shop"></i></div>
            <h2>Mis pedidos</h2>
            <p>Elige un cliente para ver sus pedidos.</p>
            <button type="button" class="btn btn-primary" onclick="abrirSelectorCliente()"><i class="bi bi-shop"></i> Elegir cliente</button>
        </div>
        <script>document.addEventListener('DOMContentLoaded', function () { abrirSelectorCliente(); });</script>
    @else
        <div class="b2b-cabecera">
            <h2>Mis pedidos · {{ $cliente['nombre'] }}</h2>
            <span class="text-muted">{{ $cliente['codigo'] }}</span>
        </div>

        @include('b2b._aviso_demo')

        <form method="GET" action="{{ url('/pedidos') }}" class="b2b-filtros row g-2 align-items-end">
            <div class="col-sm-4 col-md-3">
                <label for="estado" class="form-label">Estado</label>
                <select name="estado" id="estado" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($grupos as $clave => [$texto])
                        <option value="{{ $clave }}" @selected($estado === $clave)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-sm-3 col-md-2">
                <label for="desde" class="form-label">Desde</label>
                <input type="text" name="desde" id="desde" class="form-control calendario" value="{{ $desde }}" placeholder="dd/mm/aaaa" autocomplete="off">
            </div>
            <div class="col-6 col-sm-3 col-md-2">
                <label for="hasta" class="form-label">Hasta</label>
                <input type="text" name="hasta" id="hasta" class="form-control calendario" value="{{ $hasta }}" placeholder="dd/mm/aaaa" autocomplete="off">
            </div>
            <div class="col-sm-2 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrar</button>
                <a href="{{ url('/pedidos') }}" class="btn btn-secondary" title="Quitar filtros"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>

        @if (count($pedidos) === 0)
            <div class="b2b-vacio">No hay pedidos con estos filtros.</div>
        @else
            <div>
                <table class="table table-hover align-middle tabla-b2b tabla-apilable" id="tabla-pedidos" style="width: 100%">
                    <thead class="table-light">
                        <tr>
                            <th>Nº pedido</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th class="text-end">Importe</th>
                            <th class="text-end">Peso</th>
                            <th class="text-center no-orden"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pedidos as $p)
                            @php $f = \App\Services\B2bDatos::leerFecha($p['fecha']); @endphp
                            <tr>
                                <td class="fw-semibold" data-label="Nº pedido"><a href="{{ url('/pedidos/'.rawurlencode($p['numero'])) }}" class="enlace-pedido">{{ $p['numero'] }}</a></td>
                                <td data-label="Fecha" data-order="{{ $f?->format('Ymd') ?? '0' }}">{{ $p['fecha'] }}</td>
                                <td data-label="Estado"><span class="badge {{ $grupos[$p['grupo']][1] }}">{{ $p['estado'] !== '' ? $p['estado'] : $grupos[$p['grupo']][0] }}</span></td>
                                <td class="text-end" data-label="Importe" data-order="{{ $p['importe'] }}">{{ number_format($p['importe'], 2, ',', '.') }} €</td>
                                <td class="text-end" data-label="Peso" data-order="{{ $p['peso'] }}">{{ number_format($p['peso'], 2, ',', '.') }} Kg</td>
                                <td class="text-center celda-accion"><a href="{{ url('/pedidos/'.rawurlencode($p['numero'])) }}" class="btn btn-sm btn-secondary"><i class="bi bi-eye"></i> Ver</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif
</div>
@endsection
