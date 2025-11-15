@extends('layouts.app')

@section('title', 'Administradores')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Administradores</h4>
                        {{-- <a class="btn btn-primary" href="{{ route('usuarios.create') }}"><i class="fas fa-plus"></i> Nuevo
                            Administrador</a> --}}
                        {{-- <a class="btn btn-primary" href="{{route('usuarios.create')}}"><i class="fa-solid fa-user-gear"></i> Administradores</a>
                        <a class="btn btn-primary" href="{{route('usuarios.create')}}"><i class="fas fa-plus"></i> Nuevo Usuario</a> --}}
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                            <i class="fas fa-plus"></i> Nuevo Administrador
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Agregar Administrador</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <table id="datatable"
                                            class="table table-striped table-bordered dataTable dtr-inline" cellspacing="0"
                                            width="100%" role="grid" aria-describedby="datatable_info"
                                            style="width: 100%;">
                                            <thead>
                                                <tr role="row">
                                                    <th class="sorting sorting_asc" tabindex="0" aria-controls="datatable"
                                                        rowspan="1" colspan="1" style="width: 145px;"
                                                        aria-sort="ascending"
                                                        aria-label="Name: activate to sort column descending">Usuario</th>

                                                    <th class="disabled-sorting text-right sorting" tabindex="0"
                                                        aria-controls="datatable" rowspan="1" colspan="1"
                                                        style="width: 119px;"
                                                        aria-label="Actions: activate to sort column ascending">
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($roles as $rol)
                                                    @foreach ($usuarios as $usuario)
                                                        @if ($rol->model_id == $usuario->id)
                                                            @if ($rol->model_id != 1)
                                                                <tr class="odd">
                                                                    <td class="dtr-control sorting_1" tabindex="0">
                                                                        {{ $usuario->cedula }} - {{ $usuario->name }}
                                                                        {{ $usuario->lastname }}</td>
                                                                    <td class="text-right">
                                                                        <a href="{{ route('administradores.store', $usuario->id) }}"
                                                                            class="btn btn-round btn-info btn-icon btn-sm"><i
                                                                                class="fa-solid fa-user-plus"></i></a>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="datatable" class="table table-striped table-bordered dataTable dtr-inline"
                            cellspacing="0" width="100%" role="grid" aria-describedby="datatable_info"
                            style="width: 100%;">
                            <thead>
                                <tr role="row">
                                    <th class="sorting sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1"
                                        colspan="1" style="width: 145px;" aria-sort="ascending"
                                        aria-label="Name: activate to sort column descending">Nombre</th>
                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                        colspan="1" style="width: 122px;"
                                        aria-label="Position: activate to sort column ascending">Documento (CC)</th>
                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                        colspan="1" style="width: 116px;"
                                        aria-label="Office: activate to sort column ascending">Correo</th>
                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                        colspan="1" style="width: 105px;"
                                        aria-label="Age: activate to sort column ascending">Telefono</th>
                                    <th class="disabled-sorting text-right sorting" tabindex="0"
                                        aria-controls="datatable" rowspan="1" colspan="1" style="width: 119px;"
                                        aria-label="Actions: activate to sort column ascending">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rolesadm as $rol)
                                    @foreach ($usuarios as $usuario)
                                        @if ($rol->model_id == $usuario->id)
                                            <tr class="odd">
                                                <td class="dtr-control sorting_1" tabindex="0">{{ $usuario->name }}
                                                    {{ $usuario->lastname }}</td>
                                                <td>{{ $usuario->cedula }}</td>
                                                <td>{{ $usuario->email }}</td>
                                                <td>{{ $usuario->telefono }}</td>
                                                <td class="text-right">
                                                    <a href="{{ route('usuarios.edit', $usuario->id) }}"
                                                        class="btn btn-round btn-info btn-icon btn-sm"><i
                                                            class="fas fa-edit"></i></a>
                                                    @if (count($rolesadm) > 1)
                                                        <a href="{{ route('administradores.destroy', $usuario->id) }}"
                                                            class="btn btn-round btn-danger btn-icon btn-sm remove"><i
                                                                class="fas fa-times"></i></a>
                                                    @endif


                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
