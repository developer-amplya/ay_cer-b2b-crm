@extends('layouts.marco_bs5')
@section('content')
<div class="auth-wrapper">
    <div class="auth-card text-center">
        <div class="auth-card-header">
            <div class="auth-card-icon"><i class="bi bi-clock-history"></i></div>
            <h3 class="auth-card-title">Tu sesión ha caducado</h3>
            <p class="auth-card-subtitle">Vuelve a entrar para seguir donde lo dejaste.</p>
        </div>
        <a class="btn btn-custom btn-custom-blue btn-auth-submit" href="{{ url('/login') }}">
            <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
        </a>
    </div>
</div>
@endsection
