@extends('layouts.app')

@section('title', 'Nuevo Usuario')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="title">Nuevo Usuario</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('usuarios.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label>Nombre De Usuario (Solo Lectura)</label>
                                        <input type="text" class="form-control" disabled=""
                                            placeholder="Nombre De Usuario" value="">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="nombre">Nombre</label>
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror" placeholder="Nombre"
                                            value="{{ old('name') }}" required>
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
                                            placeholder="Apellido" value="{{ old('lastname') }}" required>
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
                                            class="form-control @error('cedula') is-invalid @enderror" placeholder="Cedula"
                                            value="{{ old('cedula') }}" required>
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
                                            placeholder="Telefono" value="{{ old('telefono') }}" required>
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
                                            placeholder="Correo Electronico" value="{{ old('email') }}" required>
                                        @error('email')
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
                                        <label>Contraseña</label>
                                        <input type="password" name="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Contraseña" value="" required>
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 pl-1">
                                    <div class="form-group">
                                        <label>Confirmar Contraseña</label>
                                        <input type="password" name="password_confirmation" class="form-control"
                                            @error('password_confirmation') is-invalid @enderror placeholder="Confirmar Contraseña"
                                            value="" required>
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
                                        <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- <div class="col-md-4">
                <div class="card card-user">
                    <div class="image">
                        <img src="https://demos.creative-tim.com/now-ui-dashboard-pro/assets/img/bg5.jpg" alt="...">
                    </div>
                    <div class="card-body">
                        <div class="author">
                            <a href="">
                                <img class="avatar border-gray" src="https://assets.stickpng.com/images/585e4beacb11b227491c3399.png" alt="...">
                                <h5 class="title">Nombre Usuario</h5>
                            </a>
                            <p class="description">
                                Correo electronico
                            </p>
                        </div>
                        <p class="description text-center">
                            CC: 000000000 <br>
                            Tel: 000000000 <br>
                        </p>
                    </div>
                    <hr>
                </div>
            </div> --}}
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#cedula").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
            jQuery("#telefono").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });
    </script>
@endsection
