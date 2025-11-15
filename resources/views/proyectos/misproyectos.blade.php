@extends('layouts.app')

@section('title', 'Mis Proyectos')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Mis Proyectos</h4>
                    </div>
                    <div class="card-body">
                        <table id="datatable" class="table table-striped table-bordered dataTable dtr-inline"
                            cellspacing="0" width="100%" role="grid" aria-describedby="datatable_info"
                            style="width: 100%;">
                            <thead>
                                <tr role="row">
                                    <th class="sorting sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1"
                                        colspan="1" style="width: 145px;" aria-sort="ascending"
                                        aria-label="Name: activate to sort column descending">Tec. Encargado</th>
                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                        colspan="1" style="width: 122px;"
                                        aria-label="Position: activate to sort column ascending">Nombre De Proceso</th>
                                    <th class="sorting" tabindex="0" aria-controls="datatable" rowspan="1"
                                        colspan="1" style="width: 105px;"
                                        aria-label="Age: activate to sort column ascending">Fecha De Inicio</th>
                                    <th class="disabled-sorting text-right sorting" tabindex="0" aria-controls="datatable"
                                        rowspan="1" colspan="1" style="width: 119px;"
                                        aria-label="Actions: activate to sort column ascending">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($proyectos as $proyecto)
                                    <tr class="odd">
                                        @foreach ($usuarios as $usuario)
                                            @if ($usuario->id == $proyecto->user_encargado_id)
                                                <td class="dtr-control sorting_1" tabindex="0">{{ $usuario->name }}
                                                    {{ $usuario->lastname }}</td>
                                            @endif
                                        @endforeach
                                        <td>{{ $proyecto->nombreproyecto }}</td>
                                        <td>{{ $fecha = date('d M Y', strtotime($proyecto->fechainicioproyecto)) }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('proyecto.edit', $proyecto->id) }}"
                                                class="btn btn-round btn-info btn-icon btn-sm"><i
                                                    class="fas fa-edit"></i></a>
                                            <a target="_blank" href="{{route('proyectos.export', $proyecto->id)}}"
                                                class="btn btn-round btn-secondary btn-sm"><i
                                                    class="fa-solid fa-print"></i></a>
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
