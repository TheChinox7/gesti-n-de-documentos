@extends('layouts.app')

@section('title', 'Nuevo Proyecto')

@section('content')

    <div class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="title">Nuevo Proyecto</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('proyectos.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Nombre Del Proyecto</label>
                                        <input type="text" name="nombreproyecto"
                                            class="form-control @error('nombreproyecto') is-invalid @enderror"
                                            placeholder="Nombre Del Proyecto" value="{{ old('nombreproyecto') }}" required>
                                        @error('nombreproyecto')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Area De Proyecto</label>
                                        <select class="form-control @error('areaproyecto_id') is-invalid @enderror"
                                            name="areaproyecto_id" value="{{ old('areaproyecto_id') }}">
                                            @foreach ($areas as $area)
                                                <option value="{{ $area->id }}">{{ $area->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('areaproyecto_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark" for="nombre">Persona Encargada</label>
                                        <select class="form-control @error('user_encargado_id') is-invalid @enderror"
                                            name="user_encargado_id" value="">
                                            @foreach ($usuarios as $usuario)
                                                <option value="{{ $usuario->id }}">{{ $usuario->name }}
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
                            </div>
                            <div class="row mt-3">

                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark" for="apellido">Requerimiento</label>

                                        <select class="form-control @error('requerimientoproyecto') is-invalid @enderror"
                                            name="requerimientoproyecto" value="{{ old('requerimientoproyecto') }}">
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
                                        @error('requerimientoproyecto')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Fecha de Inicio</label>
                                        <input type="date" name="fechainicioproyecto"
                                            class="form-control @error('fechainicioproyecto') is-invalid @enderror"
                                            placeholder="Fecha de Inicio" value="{{ old('fechainicioproyecto') }}"
                                            required>
                                        @error('fechainicioproyecto')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Fecha De Finalizacdion</label>
                                        <input id="fechafinalproyecto" type="date" name="fechafinalproyecto"
                                            class="form-control @error('fechafinalproyecto') is-invalid @enderror"
                                            placeholder="" value="{{ old('fechafinalproyecto') }}" required>
                                        @error('fechafinalproyecto')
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
                                        <label class="text-dark">Certificacion Presupuestaria</label>
                                        <select class="form-control @error('certificadoproyecto') is-invalid @enderror"
                                            name="certificadoproyecto" value="{{ old('certificadoproyecto') }}">
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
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
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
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
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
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
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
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
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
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
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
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
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
                                        @error('ordendecompra')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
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
                                <div class="col">
                                    <div class="form-group">
                                        <label class="text-dark">Registro A Bodega</label>
                                        <select class="form-control @error('registrodebodega') is-invalid @enderror"
                                            name="registrodebodega" value="{{ old('registrodebodega') }}">
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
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
                                            <option value="no">NO</option>
                                            <option value="si">SI</option>
                                        </select>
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
                                        <input id="costototalproyecto" type="number" step="any" name="costototalproyecto"
                                            class="form-control @error('costototalproyecto') is-invalid @enderror"
                                            placeholder="" value="{{ old('costototalproyecto') }}" required>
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
                                    <div class="form-group">
                                        <a class="btn btn-secondary" href="{{ route('proyectos.index') }}">Cancelar</a>
                                        <button type="submit" class="btn btn-primary">Crear Proyecto</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#avanceproyecto").on('input', function(evt) {
                jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g, ''));
            });
        });
    </script>
@endsection
