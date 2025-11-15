<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- CSS only -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"
        integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />


    <title>Ingreso</title>
</head>

<body>
    <div class="wrapper wrapper-full-page ">
        <div class="full-page login-page section-image" filter-color="black"
            data-image="{{ asset('images/logotipo.png') }}">

            <div class="content">
                <div class="container">
                    <div class="col-md-4 m-auto">
                        <form class="form" method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="card card-login card-plain">
                                @if ($imagenlogo == null)
                                    <div class="card-header ">
                                        <div class="logo-container">
                                            <img src="{{ asset('images/sinimagen.jpg') }}"
                                                alt="">
                                        </div>
                                    </div>
                                @else
                                    <div class="card-header ">
                                        <div class="logo-container">
                                            <img src="{{ asset($imagenlogo->url) }}" alt="">
                                        </div>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <div class="input-group no-border form-control-lg mb-3">
                                        <span class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fa-solid fa-user mr-2"></i>
                                            </div>
                                        </span>
                                        <input type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="Correo">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="input-group no-border form-control-lg">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="fa-solid fa-key mr-2"></i>
                                            </div>
                                        </div>
                                        <input type="password" name="password" placeholder="Contraseña"
                                            class="form-control @error('password') is-invalid @enderror">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="card-footer ">
                                    <button type="submit"
                                        class="btn btn-primary btn-round btn-lg btn-block mb-3">Ingresar</button>

                                    <div class="pull-right">
                                        <h6><a href="{{route('password.request')}}" class="link footer-link">Olvide la contraseña</a></h6>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <footer class="footer">
                <div class=" container-fluid ">
                    <div class="copyright" id="copyright">
                        ©
                        <script>
                            document.getElementById('copyright').appendChild(document.createTextNode(new Date().getFullYear()))
                        </script>, Desarrollado Por <a href="">Danny Grefa</a>
                    </div>
                </div>
            </footer>
            <div class="full-page-background"
                style="background-image: url(https://archidona.gob.ec/media/zoo/images/IMG_006_10059803d6d64eca00bf4a786fc18ca2.jpg) ">
            </div>
        </div>
    </div>

    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous">
    </script>



</body>

</html>
