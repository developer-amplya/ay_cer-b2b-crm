@extends('layouts.marco_bs5')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-icon">
                <i class="bi bi-hdd"></i>
            </div>
            <h3 class="auth-card-title">¿Con qué ejercicio trabajas?</h3>
            <p class="auth-card-subtitle">Elige el ejercicio de trabajo</p>
        </div>

        <form role="form" method="POST" action="{{ url('/select_bd') }}">
            {{ csrf_field() }}

            <!-- Este include muestra los errores de validación a nivel de servidor -->
            @include('errors.bs5.errors')

            <!-- Aquí se mostrarán los mensajes flash -->
            @include('errors.bs5.errors-and-messages')

            <div class="auth-meta-row">
                <span>Gestora</span>
                <strong>{{ Auth::user()->gestora }}</strong>
            </div>

            <div class="auth-meta-row" style="margin-bottom: 18px;">
                <span>Usuario</span>
                <strong>{{ Auth::user()->nombre }}</strong>
            </div>

            <div class="mb-3">
                <label for="ejercicio" class="form-label">Ejercicio</label>
                <select id="ejercicio" name="ejercicio" class="form-select" required="required">
                    <option value="">Elige el ejercicio…</option>
                    @foreach (Auth::user()->lista_ejercicios as $ejercicio)
                        <option value="{{strtolower($ejercicio[1])}}">{{ $ejercicio[0] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3" style="margin-top: 22px; margin-bottom: 0;">
                <button type="submit" class="btn btn-custom btn-custom-blue btn-auth-submit" name="submitBtn">
                    <i class="bi bi-box-arrow-in-right"></i> Continuar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
