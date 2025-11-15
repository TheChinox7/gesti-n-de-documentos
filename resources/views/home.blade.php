@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card-header" style="background-color: #fff">
                    <h5 class="card-category">Sistema de Proyectos</h5>
                    <h4 class="card-title">Bienvenido {{Auth::user()->name}} {{Auth::user()->lastname}}</h4>
                </div>
            </div>
        </div>
    </div>
@endsection
