@extends('layouts.marco')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-icon">
                <i class="glyphicon glyphicon-envelope"></i>
            </div>
            <h3 class="auth-card-title">Recuperar Contraseña</h3>
            <p class="auth-card-subtitle">Introduce la gestora y tu nombre de usuario</p>
        </div>

        <form class="form-horizontal" role="form" method="POST" action="{{ url('/envia_pass') }}">
            <!-- Este include muestra los errores de validación a nivel de servidor -->
            @include('errors.errors')

            <!-- Aquí se mostrarán los mensajes flash -->
            @include('errors.errors-and-messages')

            {{ csrf_field() }}

            <div class="form-group{{ $errors->has('company') ? ' has-error' : '' }}">
                <label for="company">Gestora</label>
                <input id="company" type="text" class="form-control" name="company" placeholder="Gestora" value="{{ old('company') }}" required autofocus>
                @if ($errors->has('company'))
                <span class="help-block">
                    <strong>{{ $errors->first('company') }}</strong>
                </span>
                @endif
            </div>

            <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                <label for="email">Usuario</label>
                <input id="email" type="text" class="form-control" name="email" placeholder="Usuario" value="{{ old('email') }}" required>
                @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
                @endif
            </div>

            <div class="form-group">
                <label for="respuesta">Verificación: ¿Cuál es la suma de 2 + 7?</label>
                <input id="respuesta" type="text" class="form-control" name="respuesta" placeholder="Escribe el resultado" value="" required>
            </div>

            <div class="form-group" style="margin-top: 22px; margin-bottom: 10px;">
                <button type="submit" class="btn btn-custom btn-custom-blue btn-auth-submit" name="submitBtn">
                    <i class="glyphicon glyphicon-send"></i> Enviar contraseña
                </button>
            </div>

            <div class="text-center">
                <a href="{{ url('/login') }}" style="font-size: 13px; font-weight: 500;">
                    <i class="glyphicon glyphicon-arrow-left"></i> Volver al acceso
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
