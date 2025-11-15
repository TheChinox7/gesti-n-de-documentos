@extends('layouts.app')

@section('title', 'Editar Proyecto')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col">
                <div class="card ">
                    <div class="card-header">
                        <h5 class="title">Editar Proyecto - <small class="description">Archivox Anexados</small></h5>
                    </div>
                    <div class="card-body ">
                        @foreach ($proyecto as $proyecto)
                            <ul class="nav nav-pills nav-pills-primary mb-4">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('proyectos.edit', $proyecto->id) }}">
                                        Datos
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" href="{{ route('proyectos.archivos', $proyecto->id) }}">
                                        Archivos
                                    </a>
                                </li>
                            </ul>
                            <form action="{{ route('proyectos.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col">
                                        @if ($proyecto->requerimientoproyecto != 'No')
                                            <label class="text-dark" for="">Requerimiento Del Proyecto</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivorequerimientoproyecto" id="">
                                        @endif
                                    </div>
                                    <div class="col">
                                        @if ($proyecto->certificadoproyecto != 'No')
                                            <label class="text-dark" for="">Certificado Del Proyecto</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivocertificadoproyecto" id="">
                                        @endif
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col">
                                        @if ($proyecto->certificadopoa != 'No')
                                            <label class="text-dark" for="">Certificado Del POA</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivocertificadopoa" id="">
                                        @endif
                                    </div>
                                    <div class="col">
                                        @if ($proyecto->cetificadobodega != 'No')
                                            <label class="text-dark" for="">Certificado De Bodega</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivocetificadobodega" id="">
                                        @endif
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col">
                                        @if ($proyecto->estudiodemercado != 'No')
                                            <label class="text-dark" for="">Estudio De Mercado</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivoestudiodemercado" id="">
                                        @endif
                                    </div>
                                    <div class="col">
                                        @if ($proyecto->tdrespecificaciones != 'No')
                                            <label class="text-dark" for="">TDR Especificaciones</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivotdrespecificaciones" id="">
                                        @endif
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col">
                                        @if ($proyecto->registrodecompras != 'No')
                                            <label class="text-dark" for="">Registro De Compras Publicas</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivoregistrodecompras" id="">
                                        @endif
                                    </div>
                                    <div class="col">
                                        @if ($proyecto->ordendecompra != 'No')
                                            <label class="text-dark" for="">Orden De Compras</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivoordendecompra" id="">
                                        @endif
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col">
                                        @if ($proyecto->registrodebodega != 'No')
                                            <label class="text-dark" for="">Registro A Bodega</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivoregistrodebodega" id="">
                                        @endif
                                    </div>
                                    <div class="col">
                                        @if ($proyecto->informedepago != 'No')
                                            <label class="text-dark" for="">Orden De Pago</label><br>
                                            <a href="" target="_blank"
                                                rel="noopener noreferrer">archivoasdad_adas_asdad_asda_asdasdsfsed</a>
                                            <input class="form-control" type="file" name="archivoinformedepago" id="">
                                        @endif
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col">
                                        <div class="form-group">
                                            <a class="btn btn-secondary" href="{{ route('proyectos.index') }}">Cancelar</a>
                                            <button type="submit" class="btn btn-primary">Actualizar Archivos Del Proyecto</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        {{-- </div>
    <div class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="title">Editar Proyecto</h5>
                    </div>
                    <div class="card-body">
                        @foreach ($proyecto as $proyecto)
                            <form action="{{ route('proyectos.store') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label>Nombre Del Proyecto</label>
                                            <input type="text" name="nombreproyecto"
                                                class="form-control @error('nombreproyecto') is-invalid @enderror"
                                                placeholder="Nombre Del Proyecto" value="{{ $proyecto->nombreproyecto }}"
                                                required>
                                            @error('nombreproyecto')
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
                                            <label for="nombre">Persona Encargada</label>
                                            <select class="form-control @error('user_encargado_id') is-invalid @enderror"
                                                name="user_encargado_id" value="">
                                                @foreach ($usuarios as $usuario)
                                                    @if ($usuario->id == $proyecto->user_encargado_id)
                                                        <option selected value="{{ $usuario->id }}">{{ $usuario->name }}
                                                            {{ $usuario->lastname }}</option>
                                                    @endif
                                                @endforeach
                                                @foreach ($usuarios as $usuario)
                                                    <option selected value="{{ $usuario->id }}">{{ $usuario->name }}
                                                        {{ $usuario->lastname }}</option>
                                                @endforeach
                                            </select>
                                            @error('user_encargado_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="apellido">Requerimiento</label>
                                            <input type="text" name="requerimientoproyecto"
                                                class="form-control @error('requerimientoproyecto') is-invalid @enderror"
                                                placeholder="Requerimiento"
                                                value="{{ $proyecto->requerimientoproyecto }}" required>
                                            @error('requerimientoproyecto')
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
                                            <label>Fecha de Inicio</label>
                                            <input type="date" name="fechainicioproyecto"
                                                class="form-control @error('fechainicioproyecto') is-invalid @enderror"
                                                placeholder="Fecha de Inicio"
                                                value="{{ $proyecto->fechainicioproyecto }}" required>
                                            @error('fechainicioproyecto')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label>Certificacion Presupuestaria</label>
                                            <input type="text" name="certificadoproyecto"
                                                class="form-control @error('certificadoproyecto') is-invalid @enderror"
                                                placeholder="Certificacion Presupuestaria"
                                                value="{{ $proyecto->certificadoproyecto }}" required>
                                            @error('certificadoproyecto')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <label for="">archivo</label>
                                        <input class="form-control" type="file" name="" id="">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <a class="btn btn-secondary"
                                                href="{{ route('proyectos.index') }}">Cancelar</a>
                                            <button type="submit" class="btn btn-primary">Crear Proyecto</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div> --}}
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
