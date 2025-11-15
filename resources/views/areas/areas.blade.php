@extends('layouts.app')

@section('title', 'Areas')

@section('content')
<div class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Areas</h4>
                    <a class="btn btn-primary" href="{{ route('areas.create') }}"><i class="fas fa-plus"></i> Nueva
                        Area</a>

                </div>
                <div class="card-body">
                    <table id="datatable" class="table table-striped table-bordered dataTable dtr-inline"
                        cellspacing="0" width="100%" role="grid" aria-describedby="datatable_info"
                        style="width: 100%;">
                        <thead>
                            <tr role="row">
                                <th class="sorting sorting_asc" tabindex="0" aria-controls="datatable" rowspan="1"
                                    colspan="1" style="width: 145px;" aria-sort="ascending"
                                    aria-label="Name: activate to sort column descending">Area</th>
                                <th class="disabled-sorting text-right sorting" tabindex="0" aria-controls="datatable"
                                    rowspan="1" colspan="1" style="width: 119px;"
                                    aria-label="Actions: activate to sort column ascending">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($areas as $area)
                                <tr class="odd">
                                    <td>{{ $area->name }}</td>
                                    
                                    <td class="text-right">
                                        <a href="{{ route('areas.edit', $area->id) }}"
                                            class="btn btn-round btn-info btn-icon btn-sm"><i
                                                class="fas fa-edit"></i></a>
                                        <a href="{{route('areas.destroy', $area->id)}}" class="btn btn-round btn-danger btn-icon btn-sm"><i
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
