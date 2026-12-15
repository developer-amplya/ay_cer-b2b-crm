@extends('layouts.marco_bs5')
@section('content')
<div class="auth-wrapper">
    <div class="auth-card text-center">
        <div class="auth-card-header">
            <div class="auth-card-icon"><i class="bi bi-plug"></i></div>
            <h3 class="auth-card-title">Sin conexión con el servidor</h3>
            <p class="auth-card-subtitle">Ahora mismo no podemos conectar. Vuelve a intentarlo en unos minutos.</p>
        </div>
        <a class="btn btn-custom btn-custom-blue btn-auth-submit" href="#" onclick="history.back(); return false;">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
@endsection
