@extends('layouts.marco')
@section('content')
<style>

            .title {
                font-size: 42px;
                align-content: center;
            }

            
</style>
    <div class="container" id="bodyContent">
        <div class="tab-content clearfix">
            <div class="form-group">
                    <div class="title">Tu sesión ha caducado.</div>
                    <!-- volver -->
                    <a class="btn btn-custom btn-custom-blue" href="{{ url('/login') }}">
                    <i class="glyphicon glyphicon-step-backward"></i> Iniciar Sesión
                    </a>   
            </div>
        </div>
    </div>
            
@endsection