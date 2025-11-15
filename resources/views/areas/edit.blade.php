@extends('layouts.app')

@section('title', 'Editar Area')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="title">Editar Area</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('areas.update', $area->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Nombre Del Area</label>
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            placeholder="Nombre Del Area" value="{{ $area->name }}" required>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <div class="form-group">
                                        <a class="btn btn-secondary" href="{{ route('areas.index') }}">Cancelar</a>
                                        <button type="submit" class="btn btn-primary">Actualizar Area</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#staticBackdrop">
                            <i class="fas fa-plus"></i> Agregar Usuario A Esta Area
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false"
                            tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Agregar Usuario A Esta Area</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <table id="datatable"
                                            class="table table-striped table-bordered dataTable dtr-inline mt-3"
                                            cellspacing="0" width="100%" role="grid" aria-describedby="datatable_info"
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
                                                        aria-label="Actions: activate to sort column ascending">Acciones
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($usuarios as $usuario)
                                                    @if (count($areasdeusuario) >= 1)
                                                        @foreach ($areasdeusuario as $areasdeusuarios)
                                                            @if ($usuario->id != $areasdeusuarios->user_id && $area->id == $areasdeusuarios->area_id)
                                                                <tr class="odd">
                                                                    <td>{{ $usuario->name }} {{ $usuario->lastname }}</td>
                                                                    <td class="text-right">
                                                                        <a href="{{ route('areas.user', [$area->id, $usuario->id]) }}"
                                                                            class="btn btn-round btn-info btn-icon btn-sm"><i
                                                                                class="fas fa-edit"></i></a>
                                                                    </td>
                                                                </tr>
                                                            @elseif ($usuario->id == $areasdeusuarios->user_id && $area->id == $areasdeusuarios->area_id)
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        <tr class="odd">
                                                            <td>{{ $usuario->name }} {{ $usuario->lastname }}</td>

                                                            <td class="text-right">
                                                                <a href="{{ route('areas.user', [$area->id, $usuario->id]) }}"
                                                                    class="btn btn-round btn-info btn-icon btn-sm"><i
                                                                        class="fas fa-edit"></i></a>
                                                            </td>
                                                        </tr>
                                                    @endif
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
                        {{-- <a class="btn btn-primary" href="{{ route('areas.user') }}"><i class="fas fa-plus"></i> Agregar
                            Usuario A Esta Area</a> --}}
                        <table id="datatable" class="table table-striped table-bordered dataTable dtr-inline mt-3"
                            cellspacing="0" width="100%" role="grid" aria-describedby="datatable_info"
                            style="width: 100%;">
                            <thead>
                                <tr role="row">
                                    <th class="sorting sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1"
                                        colspan="1" style="width: 145px;" aria-sort="ascending"
                                        aria-label="Name: activate to sort column descending">Usuario</th>
                                    <th class="disabled-sorting text-right sorting" tabindex="0"
                                        aria-controls="datatable" rowspan="1" colspan="1" style="width: 119px;"
                                        aria-label="Actions: activate to sort column ascending">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($areasdeusuario as $areasdeusuario)
                                    @foreach ($usuarios as $usuario)
                                        @if ($usuario->id == $areasdeusuario->user_id && $area->id == $areasdeusuario->area_id)
                                            <tr class="odd">
                                                <td>{{ $usuario->name }} {{ $usuario->lastname }}</td>

                                                <td class="text-right">
                                                    <a href="{{ route('areas.userdelete', [$area->id, $usuario->id]) }}"
                                                        class="btn btn-round btn-danger btn-icon btn-sm"><i
                                                            class="fas fa-times"></i></a>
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
