@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Usuarios</h4>
                        <a class="btn btn-primary" href="{{ route('usuarios.create') }}"><i class="fas fa-plus"></i> Nuevo
                            Usuario</a>
                        {{-- <a class="btn btn-primary" href="{{route('usuarios.create')}}"><i class="fa-solid fa-user-gear"></i> Administradores</a>
                        <a class="btn btn-primary" href="{{route('usuarios.create')}}"><i class="fas fa-plus"></i> Nuevo Usuario</a> --}}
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
                                    <th class="disabled-sorting text-right sorting" tabindex="0" aria-controls="datatable"
                                        rowspan="1" colspan="1" style="width: 119px;"
                                        aria-label="Actions: activate to sort column ascending">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($usuarios as $usuario)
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


                                            <a href="{{ route('usuarios.destroy', $usuario->id) }}"
                                                class="btn btn-round btn-danger btn-icon btn-sm remove"><i
                                                    class="fas fa-times"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
