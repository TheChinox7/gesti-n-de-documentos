@extends('layouts.app')

@section('title', 'Imagenes')

@section('content')
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Imagenes</h4>
                    </div>
                    <div class="card-body">
                        <div>
                            <form class="row" action="{{ route('administradores.imagesup') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if ($imagenlogo == null)
                                    <div class="col">
                                        <label for="" class="form-label">Imagen Logo</label>
                                        <img id="logoimg" src="{{ asset('images/sinimagen.jpg') }}" width="100%">
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Seleccione Imagen</label>
                                        <input accept="image/png,image/jpeg" class="form-control @error('file') is-invalid @enderror"
                                            type="file" name="logo" id="logobtn" required>
                                        @error('file')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <button class="btn btn-primary mt-2" type="submit" name="logobtn">Guardar</button>
                                    </div>
                                @else
                                    <div class="col">
                                        <label for="" class="form-label">Imagen Logo</label>
                                        <img id="logoimg" src="{{ asset($imagenlogo->url) }}" width="100%">
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Seleccione Imagen</label>
                                        <input accept="image/png,image/jpeg" class="form-control @error('file') is-invalid @enderror"
                                            type="file" name="logo" id="logobtn" required>
                                        @error('file')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <button class="btn btn-primary mt-2" type="submit" name="logobtn">Guardar</button>
                                    </div>
                                @endif
            
                            </form>
                        </div>
                        <hr>
                        <div>
                            <form class="row" action="{{ route('administradores.imagesup') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @if ($imagenbaner == null)
                                    <div class="col">
                                        <label for="" class="form-label">Imagen Banner</label>
                                        <img id="banerimg" src="{{ asset('images/sinimagen.jpg') }}" width="100%">
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Seleccione Imagen</label>
                                        <input accept="image/png,image/jpeg" class="form-control @error('logo') is-invalid @enderror"
                                            type="file" name="baner" id="banerbtn" required>
                                        @error('logo')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <button class="btn btn-primary mt-2" type="submit" name="banerbtn">Guardar</button>
                                    </div>
                                @else
                                    <div class="col">
                                        <label for="" class="form-label">Imagen Banner</label>
                                        <img id="banerimg" src="{{ asset($imagenbaner->url) }}" width="100%">
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Seleccione Imagen</label>
                                        <input accept="image/png,image/jpeg" class="form-control @error('baner') is-invalid @enderror"
                                            type="file" name="baner" id="banerbtn" required>
                                        @error('baner')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <button class="btn btn-primary mt-2" type="submit" name="banerbtn">Guardar</button>
                                    </div>
                                @endif
            
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        //cambiar imagen
        document.getElementById("logobtn").addEventListener('change', cambiarImagen);

        function cambiarImagen(event) {
            var file = event.target.files[0];

            var reader = new FileReader();
            reader.onload = (event) => {
                document.getElementById("logoimg").setAttribute('src', event.target.result);
            }
            reader.readAsDataURL(file);
        }
    </script>
    <script>
        //cambiar imagen
        document.getElementById("banerbtn").addEventListener('change', cambiarImagen);

        function cambiarImagen(event) {
            var file = event.target.files[0];

            var reader = new FileReader();
            reader.onload = (event) => {
                document.getElementById("banerimg").setAttribute('src', event.target.result);
            }
            reader.readAsDataURL(file);
        }
    </script>
@endsection
