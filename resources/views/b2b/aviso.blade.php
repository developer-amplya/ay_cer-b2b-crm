@extends('layouts.marco')

@section('content')

@include('layouts.menu')

<div class="container">
    <div class="proximamente-card">
        <div class="proximamente-icono"><i class="bi {{ $icono }}"></i></div>
        <h2>{{ $titulo }}</h2>
        <p>{{ $texto }}</p>
        <a href="{{ $enlace }}" class="btn btn-primary">{{ $textoEnlace }}</a>
    </div>
</div>
@endsection
