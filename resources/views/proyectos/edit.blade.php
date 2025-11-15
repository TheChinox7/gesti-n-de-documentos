@extends('layouts.app')

@section('title', 'Editar Proyecto')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col">
                <div class="card ">
                    <div class="card-header">
                        <h5 class="title">Editar Proyecto - <small class="description">Datos Del Proyecto</small></h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('proyectos.update', $proyecto->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                @can('accesofull')
                                    <div class="col">
                                        <div class="form-group">
                                            <label class="text-dark">Nombre Del Proyecto</label>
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
                                @endcan
                                @can('accesofull')
                                    <div class="col">
                                        <div class="form-group">
                                            <label class="text-dark">Area De Proyecto</label>
                                            <select class="form-control @error('areaproyecto_id') is-invalid @enderror"
                                                name="areaproyecto_id" value="{{ old('areaproyecto_id') }}">
                                                @foreach ($areas as $area)
                                                    @if ($area->id == $proyecto->areaproyecto_id)
                                                        <option value="{{ $area->id }}">{{ $area->name }}</option>
                                                    @endif
                                                @endforeach
                                                @foreach ($areas as $area)
                                                    @if ($area->id != $proyecto->areaproyecto_id)
                                                        <option value="{{ $area->id }}">{{ $area->name }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('areaproyecto_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endcan
                                @can('accesofull')
                                    <div class="col">
                                        <div class="form-group">
                                            <label class="text-dark" for="nombre">Persona Encargada</label>
                                            <select class="form-control @error('user_encargado_id') is-invalid @enderror"
                                                name="user_encargado_id" value="">
                                                @foreach ($usuarios as $usuario)
                                                    @if ($usuario->id == $proyecto->user_encargado_id)
                                                        <option value="{{ $usuario->id }}">{{ $usuario->name }}
                                                            {{ $usuario->lastname }}</option>
                                                    @endif
                                                @endforeach
                                                @foreach ($usuarios as $usuario)
                                                    @if ($usuario->id != $proyecto->user_encargado_id)
                                                        <option value="{{ $usuario->id }}">{{ $usuario->name }}
                                                            {{ $usuario->lastname }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('user_encargado_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endcan
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark" for="apellido">Requerimiento</label>
                                        <select class="form-control @error('requerimientoproyecto') is-invalid @enderror"
                                            name="requerimientoproyecto" value="{{ $proyecto->requerimientoproyecto }}">
                                            @if ($proyecto->requerimientoproyecto == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->requerimientoproyecto == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->requerimientoproyecto == 'si')
                                            @if ($proyecto->archivorequerimientoproyecto == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivorequerimientoproyecto">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivorequerimientoproyecto) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    Requerimiento.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivorequerimientoproyecto">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif

                                        @error('requerimientoproyecto')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                @can('accesofull')
                                    <div class="col">
                                        <div class="form-group">
                                            <label class="text-dark">Fecha de Inicio</label>
                                            <input type="date" name="fechainicioproyecto"
                                                class="form-control @error('fechainicioproyecto') is-invalid @enderror"
                                                placeholder="Fecha de Inicio" value="{{ $proyecto->fechainicioproyecto }}"
                                                required>
                                            @error('fechainicioproyecto')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endcan
                                @can('accesofull')
                                    <div class="col">
                                        <div class="form-group">
                                            <label class="text-dark">Fecha De Finalizacdion</label>
                                            <input id="fechafinalproyecto" type="date" name="fechafinalproyecto"
                                                class="form-control @error('fechafinalproyecto') is-invalid @enderror"
                                                placeholder="" value="{{ $proyecto->fechafinalproyecto }}" required>
                                            @error('fechafinalproyecto')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endcan
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Certificacion Presupuestaria</label>
                                        <select class="form-control @error('certificadoproyecto') is-invalid @enderror"
                                            name="certificadoproyecto" value="{{ old('certificadoproyecto') }}">
                                            @if ($proyecto->certificadoproyecto == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->certificadoproyecto == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->certificadoproyecto == 'si')
                                            @if ($proyecto->archivocertificadoproyecto == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivocertificadoproyecto">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivocertificadoproyecto) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    C. Presupuestaria.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivocertificadoproyecto">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('certificadoproyecto')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Certificado POA</label>
                                        <select class="form-control @error('certificadopoa') is-invalid @enderror"
                                            name="certificadopoa" value="{{ old('certificadopoa') }}">
                                            @if ($proyecto->certificadopoa == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->certificadopoa == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->certificadopoa == 'si')
                                            @if ($proyecto->archivocertificadopoa == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivocertificadopoa">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivocertificadopoa) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    C. POA.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivocertificadopoa">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('certificadopoa')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Certificado Bodega</label>
                                        <select class="form-control @error('cetificadobodega') is-invalid @enderror"
                                            name="cetificadobodega" value="">
                                            @if ($proyecto->cetificadobodega == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->cetificadobodega == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->cetificadobodega == 'si')
                                            @if ($proyecto->archivocetificadobodega == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivocetificadobodega">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivocetificadobodega) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    C. Bodega.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivocetificadobodega">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('cetificadobodega')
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
                                        <label class="text-dark">Estudio De Mercado</label>
                                        <select class="form-control @error('estudiodemercado') is-invalid @enderror"
                                            name="estudiodemercado" value="">
                                            @if ($proyecto->estudiodemercado == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->estudiodemercado == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->estudiodemercado == 'si')
                                            @if ($proyecto->archivoestudiodemercado == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivoestudiodemercado">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivoestudiodemercado) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    Estudio De Mercado.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivoestudiodemercado">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('estudiodemercado')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">TDR Especificaciones</label>
                                        <select class="form-control @error('tdrespecificaciones') is-invalid @enderror"
                                            name="tdrespecificaciones" value="">
                                            @if ($proyecto->tdrespecificaciones == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->tdrespecificaciones == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->tdrespecificaciones == 'si')
                                            @if ($proyecto->archivotdrespecificaciones == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivotdrespecificaciones">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivotdrespecificaciones) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    TDR Especificaciones.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivotdrespecificaciones">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('tdrespecificaciones')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Registro De Compras Publicas</label>
                                        <select class="form-control @error('registrodecompras') is-invalid @enderror"
                                            name="registrodecompras" value="{{ old('registrodecompras') }}">
                                            @if ($proyecto->registrodecompras == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->registrodecompras == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->registrodecompras == 'si')
                                            @if ($proyecto->archivoregistrodecompras == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivoregistrodecompras">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivoregistrodecompras) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    R. C. Publicas.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivoregistrodecompras">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('registrodecompras')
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
                                        <label class="text-dark">Orden De Compras</label>
                                        <select class="form-control @error('ordendecompra') is-invalid @enderror"
                                            name="ordendecompra" value="{{ old('ordendecompra') }}">
                                            @if ($proyecto->ordendecompra == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->ordendecompra == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->ordendecompra == 'si')
                                            @if ($proyecto->archivoordendecompra == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivoordendecompra">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivoordendecompra) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    O. De Compras.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivoordendecompra">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('ordendecompra')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                @can('accesofull')
                                    <div class="col">
                                        <div class="form-group">
                                            <label class="text-dark">Administrador De Proyecto</label>
                                            <select class="form-control @error('user_administrador_id') is-invalid @enderror"
                                                name="user_administrador_id" value="">
                                                @foreach ($usuarios as $usuario)
                                                    <option value="{{ $usuario->id }}">{{ $usuario->name }}
                                                        {{ $usuario->lastname }}</option>
                                                @endforeach
                                            </select>
                                            @error('fechainicioproyecto')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endcan

                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Registro A Bodega</label>
                                        <select class="form-control @error('registrodebodega') is-invalid @enderror"
                                            name="registrodebodega" value="{{ old('registrodebodega') }}">
                                            @if ($proyecto->registrodebodega == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->registrodebodega == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->registrodebodega == 'si')
                                            @if ($proyecto->archivoregistrodebodega == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivoregistrodebodega">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivoregistrodebodega) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    R. A Bodega.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivoregistrodebodega">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('registrodebodega')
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
                                        <label class="text-dark">Informe De Pago</label>
                                        <select class="form-control @error('informedepago') is-invalid @enderror"
                                            name="informedepago" value="{{ old('informedepago') }}">
                                            @if ($proyecto->informedepago == 'si')
                                                <option value="si">SI</option>
                                                <option value="no">NO</option>
                                            @elseif ($proyecto->informedepago == 'no')
                                                <option value="no">NO</option>
                                                <option value="si">SI</option>
                                            @endif
                                        </select>
                                        @if ($proyecto->informedepago == 'si')
                                            @if ($proyecto->archivoinformedepago == null)
                                                <!-- Button trigger modal -->
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#archivoinformedepago">
                                                    <i class="fa-solid fa-upload"></i> Subir Archivo
                                                </button>
                                            @else
                                                <a class="btn btn-primary" target="_blank"
                                                    href="{{ asset($proyecto->archivoinformedepago) }}"><i
                                                        class="fa-solid fa-file-arrow-down"></i>
                                                    Informe De Pago.pdf </a>
                                                <button type="button" class="btn btn-primary float-right"
                                                    data-toggle="modal" data-target="#archivoinformedepago">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </button>
                                            @endif
                                        @endif
                                        @error('informedepago')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Estado De Pago</label>
                                        <select class="form-control @error('estadodepago') is-invalid @enderror"
                                            name="estadodepago" value="{{ old('estadodepago') }}">
                                            <option value="no pagado">NO Pagado</option>
                                            <option value="pagado">Pagado</option>
                                        </select>
                                        @error('estadodepago')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Costo total del proyecto</label>
                                        <input id="costototalproyecto" type="number" step="any"
                                            name="costototalproyecto"
                                            class="form-control @error('costototalproyecto') is-invalid @enderror"
                                            placeholder="" value="{{ $proyecto->costototalproyecto }}" required>
                                        @error('costototalproyecto')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    @php
                                        $avance = 0;
                                        $contador = 0;
                                        if ($proyecto->archivorequerimientoproyecto != null) {
                                            $avance = $avance + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivoestudiodemercado != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivocertificadoproyecto != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivocertificadopoa != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivocetificadobodega != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivotdrespecificaciones != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivoregistrodecompras != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivoordendecompra != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivoregistrodebodega != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                        if ($proyecto->archivoinformedepago != null) {
                                            $avance = $contador + 10;
                                            $contador = $avance;
                                        }
                                    @endphp
                                    <label class="text-dark">Avance Del Proyecto</label>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                            role="progressbar" style="width: {{ $contador }}%"
                                            aria-valuenow="{{ $avance }}" aria-valuemin="0" aria-valuemax="100">
                                            {{ $avance }}%</div>
                                    </div>
                                </div>

                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <div class="form-group">
                                        <a class="btn btn-secondary" href="{{ route('proyectos.index') }}">Cancelar</a>
                                        @can('accesofull')
                                            <button type="submit" name="admin" class="btn btn-primary">Actualizar
                                                Proyecto</button>
                                        @endcan

                                        <a class="btn btn-info" target="_blank"
                                            href="{{ route('proyectos.export', $proyecto->id) }}">Imprimir</a>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivorequerimientoproyecto" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Archivo De Requerimiento
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Archivo De Requerimiento</label>
                                    <input type="file" name="archivorequerimientoproyecto" id=""
                                        accept=".pdf" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirrequerimientoproyecto" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivocertificadoproyecto" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Certificacion Presupuestaria
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Certificacion Presupuestaria</label>
                                    <input type="file" name="archivocertificadoproyecto" id=""
                                        accept=".pdf" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivocertificadoproyecto" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivocertificadopoa" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Certificado POA
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Certificado POA </label>
                                    <input type="file" name="archivocertificadopoa" id="" accept=".pdf"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivocertificadopoa" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivocetificadobodega" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Certificado Bodega
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Certificado Bodega</label>
                                    <input type="file" name="archivocetificadobodega" id="" accept=".pdf"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivocetificadobodega" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivoestudiodemercado" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Estudio De Mercado
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Estudio De Mercado</label>
                                    <input type="file" name="archivoestudiodemercado" id="" accept=".pdf"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivoestudiodemercado" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivotdrespecificaciones" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">TDR Especificaciones
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">TDR Especificaciones</label>
                                    <input type="file" name="archivotdrespecificaciones" id=""
                                        accept=".pdf" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivotdrespecificaciones" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivoregistrodecompras" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Registro De Compras Publicas
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Registro De Compras Publicas</label>
                                    <input type="file" name="archivoregistrodecompras" id="" accept=".pdf"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivoregistrodecompras" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivoordendecompra" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Orden De Compras
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Orden De Compras</label>
                                    <input type="file" name="archivoordendecompra" id="" accept=".pdf"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivoordendecompra" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivoregistrodebodega" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Registro A Bodega
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Registro A Bodega</label>
                                    <input type="file" name="archivoregistrodebodega" id="" accept=".pdf"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivoregistrodebodega" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="archivoinformedepago" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <form action="{{ route('proyectos.archivos', $proyecto->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Informe De Pago
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col">
                                    <label for="">Informe De Pago (PDF)</label>
                                    <input type="file" name="archivoinformedepago" id="" accept=".pdf"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" name="subirarchivoinformedepago" class="btn btn-primary">Subir
                                Archivo</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @endsection

    @section('scripts')
        @if (session('editado') == 'ok')
            <script>
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Proyecto actualizado',
                    showConfirmButton: false,
                    timer: 1500
                })
            </script>
        @endif
        <script>
            $('.deletearchivorequerimientoproyecto').submit(function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Estas seguro?',
                    text: "Borraras este producto!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, borrar!'
                }).then((result) => {
                    if (result.isConfirmed) {

                        this.submit();
                    }
                })

            });
        </script>
    @endsection
