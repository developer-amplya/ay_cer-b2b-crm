@extends('layouts.marco')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-icon">
                <i class="bi bi-envelope"></i>
            </div>
            <h3 class="auth-card-title">Recuperar contraseña</h3>
            <p class="auth-card-subtitle">Escribe la gestora y tu usuario y te enviaremos un correo</p>
        </div>

        <form role="form" method="POST" action="{{ url('/envia_pass') }}">
            {{ csrf_field() }}

            <!-- Los errores de validación salen bajo cada campo (invalid-feedback) -->
            <!-- Aquí se mostrarán los mensajes flash -->
            @include('errors.errors-and-messages')

            <div class="mb-3">
                <label for="company" class="form-label">Gestora</label>
                <input id="company" type="text" class="form-control{{ $errors->has('company') ? ' is-invalid' : '' }}" name="company" placeholder="Por ejemplo, amplya" value="{{ old('company') }}" required autofocus>
                @if ($errors->has('company'))
                <div class="invalid-feedback">
                    <strong>{{ $errors->first('company') }}</strong>
                </div>
                @endif
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Usuario</label>
                <input id="email" type="text" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" placeholder="Tu usuario" value="{{ old('email') }}" required>
                @if ($errors->has('email'))
                <div class="invalid-feedback">
                    <strong>{{ $errors->first('email') }}</strong>
                </div>
                @endif
            </div>

            @include('auth.altcha')

            <div class="mb-3" style="margin-top: 22px;">
                <button type="submit" class="btn btn-custom btn-custom-blue btn-auth-submit" name="submitBtn">
                    <i class="bi bi-send"></i> Enviar
                </button>
            </div>

            <div class="text-center" style="margin-top: 12px;">
                <a href="{{ url('/login') }}" style="font-size: 13px; font-weight: 500;">
                    <i class="bi bi-arrow-left"></i> Volver al acceso
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
