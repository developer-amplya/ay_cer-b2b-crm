@extends('layouts.marco')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-icon">
                <i class="glyphicon glyphicon-hdd"></i>
            </div>
            <h3 class="auth-card-title">Selección de Base de Datos</h3>
            <p class="auth-card-subtitle">Elige la empresa o ejercicio de trabajo</p>
        </div>

        <form class="form-horizontal" role="form" method="POST" action="{{ url('/select_bd') }}">
            {{ csrf_field() }}

            <!-- Este include muestra los errores de validación a nivel de servidor -->
            @include('errors.errors')

            <!-- Aquí se mostrarán los mensajes flash -->
            @include('errors.errors-and-messages')

            <div class="auth-meta-row">
                <span>Gestora</span>
                <strong>{{ Auth::user()->gestora }}</strong>
            </div>

            <div class="auth-meta-row" style="margin-bottom: 18px;">
                <span>Usuario</span>
                <strong>{{ Auth::user()->nombre }}</strong>
            </div>

            <div class="form-group">
                <label for="ejercicio">Ejercicio</label>
                <select id="ejercicio" name="ejercicio" class="form-control" required="required">
                    <option value="">Seleccione una opción</option>
                    @foreach (Auth::user()->lista_ejercicios as $ejercicio)
                        <option value="{{strtolower($ejercicio[1])}}">{{ $ejercicio[0] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-top: 22px; margin-bottom: 0;">
                <button type="submit" class="btn btn-custom btn-custom-blue btn-auth-submit" name="submitBtn">
                    <i class="glyphicon glyphicon-log-in"></i> Continuar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
