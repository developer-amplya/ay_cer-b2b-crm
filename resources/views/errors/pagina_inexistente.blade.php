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
                    <div class="title">La página a la que está intentado acceder no existe.</div>
                    <!-- volver -->
                    <a class="btn btn-custom btn-custom-blue" onclick="history.back()">
                    <i class="glyphicon glyphicon-step-backward"></i> Volver
                    </a>   
            </div>
        </div>
    </div>
            
@endsection