@extends('layouts.marco_bs5')
@section('content')
<div class="auth-wrapper">
    <div class="auth-card text-center">
        <div class="auth-card-header">
            <div class="auth-card-icon"><i class="bi bi-signpost-split"></i></div>
            <h3 class="auth-card-title">Página no encontrada</h3>
            <p class="auth-card-subtitle">La página que buscas no existe.</p>
        </div>
        <a class="btn btn-custom btn-custom-blue btn-auth-submit" href="#" onclick="history.back(); return false;">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
@endsection
