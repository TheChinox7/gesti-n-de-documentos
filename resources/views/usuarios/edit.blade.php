@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
    <div class="content">
        <div class="row">
            @foreach ($usuarios as $usuario)
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="title">Editar Usuario</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label>Nombre De Usuario (Solo Lectura)</label>
                                            <input type="text" class="form-control" disabled=""
                                                placeholder="Nombre De Usuario" style="text-transform: uppercase;"
                                                value="{{ $usuario->name }} {{ $usuario->lastname }}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nombre">Nombre</label>
                                            <input type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Nombre" value="{{ $usuario->name }}" required>
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="apellido">Apellido</label>
                                            <input type="text" name="lastname"
                                                class="form-control @error('lastname') is-invalid @enderror"
                                                placeholder="Apellido" value="{{ $usuario->lastname }}" required>
                                            @error('lastname')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 pr-1">
                                        <div class="form-group">
                                            <label>Cedula</label>
                                            <input type="text" id="cedula" name="cedula"
                                                class="form-control @error('cedula') is-invalid @enderror"
                                                placeholder="Cedula" value="{{ $usuario->cedula }}" required>
                                            @error('cedula')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 pl-1">
                                        <div class="form-group">
                                            <label>Telefono</label>
                                            <input type="text" id="telefono" name="telefono"
                                                class="form-control @error('telefono') is-invalid @enderror"
                                                placeholder="Telefono" value="{{ $usuario->telefono }}" required>
                                            @error('telefono')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Correo Electronico</label>
                                            <input type="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="Correo Electronico" value="{{ $usuario->email }}" required>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-5">
                                    <div class="col-12">
                                        <h6>Restaurar Contraseña</h6>
                                    </div>
                                    
                                    <div class="col-md-6 pr-1">
                                        <div class="form-group">
                                            <label>Nueva Contraseña</label>
                                            <input type="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="Nueva Contraseña" value="">
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 pl-1">
                                        <div class="form-group">
                                            <label>Confirmar Nueva Contraseña</label>
                                            <input type="password" name="password_confirmation" class="form-control"
                                                @error('password_confirmation') is-invalid @enderror
                                                placeholder="Confirmar Nueva Contraseña" value="">
                                            @error('password_confirmation')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <a class="btn btn-secondary" href="{{ route('usuarios.index') }}">Cancelar</a>
                                            <button type="submit" name="admin" class="btn btn-primary">Actualizar Usuario</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-user">
                        <div class="image">
                            <img src="https://demos.creative-tim.com/now-ui-dashboard-pro/assets/img/bg5.jpg"
                                alt="...">
                        </div>
                        <div class="card-body">
                            <div class="author">
                                <img class="avatar border-gray"
                                    src="https://assets.stickpng.com/images/585e4beacb11b227491c3399.png" alt="...">
                                <h5 class="title">{{ $usuario->name }} {{ $usuario->lastname }}</h5>
                                <p class="description">
                                    {{ $usuario->email }}
                                </p>
                            </div>
                            <p class="description text-center">
                                CC: {{ $usuario->cedula }} <br>
                                Tel: {{ $usuario->telefono }} <br>
                            </p>
                        </div>
                        <hr>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
