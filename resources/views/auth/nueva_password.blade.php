@extends('layouts.marco')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-icon">
                <i class="bi bi-key"></i>
            </div>
            <h3 class="auth-card-title">Nueva contraseña</h3>
            <p class="auth-card-subtitle">Escribe la contraseña nueva dos veces</p>
        </div>

        <form role="form" method="POST" action="{{ url('/nueva-password') }}">
            {{ csrf_field() }}
            <input type="hidden" name="token" value="{{ $token }}">

            @include('errors.errors-and-messages')

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña nueva</label>
                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="Al menos 8 caracteres" minlength="8" required autofocus autocomplete="new-password">
                @if ($errors->has('password'))
                <div class="invalid-feedback">
                    <strong>{{ $errors->first('password') }}</strong>
                </div>
                @endif
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Repite la contraseña</label>
                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" placeholder="La misma otra vez" minlength="8" required autocomplete="new-password">
            </div>

            @include('auth.altcha')

            <div class="mb-3" style="margin-top: 22px;">
                <button type="submit" class="btn btn-custom btn-custom-blue btn-auth-submit" name="submitBtn">
                    <i class="bi bi-check-lg"></i> Cambiar contraseña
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
