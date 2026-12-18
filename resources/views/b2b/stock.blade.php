@extends('layouts.marco')

@section('content')

@include('layouts.menu')

<div class="container b2b-pagina">
    <div class="b2b-cabecera">
        <h2>Stock</h2>
        <span class="text-muted">Existencias disponibles en almacén</span>
    </div>

    <form method="GET" action="{{ url('/stock') }}" class="b2b-filtros row g-2 align-items-end">
        <div class="col-md-6">
            <label for="texto" class="form-label">Artículo</label>
            <input type="search" name="texto" id="texto" class="form-control" value="{{ $texto }}" placeholder="Parte del nombre o del código (p. ej. porcelánico, 60x60…)" autofocus>
        </div>
        <div class="col-auto">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="tonos" id="tonos" value="1" @checked($tonos)>
                <label class="form-check-label text-nowrap" for="tonos">Por tonos</label>
            </div>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
        </div>
    </form>

    @include('b2b._aviso_demo')

    @if (!$buscado)
        <div class="b2b-vacio">Escribe parte del nombre o del código para buscar.</div>
    @elseif (count($articulos) === 0)
        <div class="b2b-vacio">No hemos encontrado artículos con esa búsqueda.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle tabla-b2b-stock tabla-apilable">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>EAN</th>
                        <th>Tono/Calibre</th>
                        <th class="text-end">Uds. disponibles</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($articulos as $a)
                        <tr>
                            <td class="fw-semibold" data-label="Código">{{ $a['codigo'] }}</td>
                            <td data-label="Nombre">{{ $a['nombre'] }}</td>
                            <td data-label="EAN">{{ $a['ean'] }}</td>
                            <td data-label="Tono/Calibre">{{ $a['tono'] }}</td>
                            <td class="text-end" data-label="Uds. disponibles">{{ $a['unidades'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-muted small">{{ count($articulos) }} {{ count($articulos) === 1 ? 'artículo' : 'artículos' }}</p>
    @endif
</div>
@endsection
