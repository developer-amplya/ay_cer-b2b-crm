@extends('layouts.marco')

@section('content')

@include('layouts.menu')

<div class="container">
    <div class="proximamente-card">
        <div class="proximamente-icono"><i class="bi {{ $icono }}"></i></div>
        <h2>{{ $titulo }}</h2>
        <p>Lo estamos preparando. Muy pronto lo tendrás aquí.</p>
        <a href="{{ url('/inicio') }}" class="btn btn-primary"><i class="bi bi-house"></i> Volver al inicio</a>
    </div>
</div>
@endsection
