@extends('layouts.marco')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-icon">
                <i class="glyphicon glyphicon-lock"></i>
            </div>
            <h3 class="auth-card-title">ay_CRM: Gestión Comercial y Oportunidades</h3>
            <p class="auth-card-subtitle">Introduce tus credenciales para continuar</p>
        </div>

        <form class="form-horizontal" role="form" method="POST" action="{{ url('/login') }}">
            {{ csrf_field() }}

            <!-- Este include muestra los errores de validación a nivel de servidor -->
            @include('errors.errors')

            <!-- Aquí se mostrarán los mensajes flash -->
            @include('errors.errors-and-messages')

            <div class="form-group{{ $errors->has('company') ? ' has-error' : '' }}">
                <label for="company">Gestora</label>
                <input id="company" type="text" class="form-control" name="company" placeholder="Ej. amplya" value="{{ old('company') }}" required autofocus>
                @if ($errors->has('company'))
                <span class="help-block">
                    <strong>{{ $errors->first('company') }}</strong>
                </span>
                @endif
            </div>

            <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                <label for="email">Usuario</label>
                <input id="email" type="text" class="form-control" name="email" placeholder="Nombre de usuario" value="{{ old('email') }}" required>
                @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
                @endif
            </div>

            <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                <label for="password">Contraseña</label>
                <input id="password" type="password" class="form-control" name="password" placeholder="••••••••" required autocomplete="off">
                @if ($errors->has('password'))
                <span class="help-block">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
                @endif
            </div>

            <div class="form-group" style="margin-top: 22px;">
                <button type="submit" class="btn btn-custom btn-custom-blue btn-auth-submit" name="submitBtn">
                    <i class="glyphicon glyphicon-log-in"></i> Acceder
                </button>
            </div>

            <div class="text-center" style="margin-top: 12px;">
                <a href="{{ url('/recupera_pass') }}" style="font-size: 13px; font-weight: 500;">¿Has olvidado tu contraseña?</a>
            </div>
        </form>
    </div>
</div>
@endsection
