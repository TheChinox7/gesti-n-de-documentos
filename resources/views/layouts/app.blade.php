<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    @if ($imagenlogo == null)
    @else
        <link rel="icon" type="image/png" href="{{ asset($imagenlogo->url) }}">
    @endif

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

    <title>@yield('title')</title>

    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
        name='viewport' />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"
        integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CSS Files -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link href="{{ asset('demo/demo.css') }}" rel="stylesheet" />


    <link rel="stylesheet" type="text/css"
        href="{{ asset('vendor/datatables/datatables-bs4/css/dataTables.bootstrap4.min.css') }}" />




</head>

<body class="">
    <div class="wrapper ">
        <div class="sidebar" data-color="blue">
            <div class="logo">
                @if ($imagenbaner == null)
                    <a href="{{ route('home') }}" class="simple-text logo-normal">
                        <img src="{{ asset('images/sinimagen.jpg') }}" alt="">
                    </a>
                @else
                    <a href="{{ route('home') }}" class="simple-text logo-normal">
                        <img src="{{ asset($imagenbaner->url) }}" alt="">
                    </a>
                @endif
            </div>
            <div class="sidebar-wrapper" id="sidebar-wrapper">
                <ul class="nav">
                    @can('accesofull')
                        <li class="{{ Route::is('home') ? 'active' : '' }} ">
                            <a href="{{ route('home') }}">
                                <i class="fa-solid fa-solar-panel"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="{{ Route::is('proyectos.index') ? 'active' : '' }}">
                            <a href="{{ route('proyectos.index') }}">
                                <i class="fa-solid fa-folder-open"></i>
                                <p>Proyectos</p>
                            </a>
                        </li>
                    @endcan
                    @can('usuario')
                        <li class="{{ Route::is('proyectos.misproyectos') ? 'active' : '' }}">
                            <a href="{{ route('proyectos.misproyectos') }}">
                                <i class="fa-solid fa-folder-open"></i>
                                <p>Mis Proyectos</p>
                            </a>
                        </li>
                    @endcan
                    @can('accesofull')
                        <li class="{{ Route::is('areas.index') ? 'active' : '' }}">
                            <a href="{{ route('areas.index') }}">
                                <i class="fa-solid fa-layer-group"></i>
                                <p>Areas</p>
                            </a>
                        </li>
                        <li class="{{ Route::is('usuarios.index') ? 'active' : '' }}">
                            <a href="{{ route('usuarios.index') }}">
                                <i class="fa-solid fa-users"></i>
                                <p>Usuarios</p>
                            </a>
                        </li>
                        <li class="{{ Route::is('administradores.index') ? 'active' : '' }}">
                            <a href="{{ route('administradores.index') }}">
                                <i class="fa-solid fa-users"></i>
                                <p>Administradores</p>
                            </a>
                        </li>
                        <li class="{{ Route::is('administradores.images') ? 'active' : '' }}">
                            <a href="{{ route('administradores.images') }}">
                                <i class="far fa-image"></i>
                                <p>Imagenes</p>
                            </a>
                        </li>
                    @endcan
                    {{-- <li class="{{ Route::is('admin') ? 'active' : '' }}">
                        <a href="{{ route('proyectos.index') }}">
                            <i class="fa-solid fa-gears"></i>
                            <p>Configuracion</p>
                        </a>
                    </li> --}}
                </ul>
            </div>
        </div>
        <div class="main-panel" id="main-panel">
            <nav class="navbar navbar-expand-lg navbar-transparent  bg-primary  navbar-absolute">
                <div class="container-fluid">
                    <div class="navbar-wrapper">
                        <div class="navbar-toggle">
                            <button type="button" class="navbar-toggler">
                                <span class="navbar-toggler-bar bar1"></span>
                                <span class="navbar-toggler-bar bar2"></span>
                                <span class="navbar-toggler-bar bar3"></span>
                            </button>
                        </div>
                    </div>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
                        aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-bar navbar-kebab"></span>
                        <span class="navbar-toggler-bar navbar-kebab"></span>
                        <span class="navbar-toggler-bar navbar-kebab"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-end" id="navigation">
                        <ul class="navbar-nav" style="cursor: pointer;">
                            <li class="nav-item dropdown" style="cursor: pointer;">
                                <a class="nav-link dropdown-toggle" id="navbarDropdownMenuLink" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false" style="cursor: pointer;">
                                    <i class="fa-solid fa-user"></i>
                                    <p>
                                        {{ Auth::user()->name }} {{ Auth::user()->lastname }}
                                    </p>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right"
                                    aria-labelledby="navbarDropdownMenuLink">
                                    <a class="dropdown-item"
                                        href="{{ route('usuarios.perfil', Auth::user()->id) }}"><i
                                            class="fas fa-user"></i> Mi Perfil</a>
                                    <a href="{{ route('logout') }}" class="dropdown-item"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                            class="fas fa-door-open"></i> Salir</a>
                                    <form id="logout-form" class="d-none" action="{{ route('logout') }}"
                                        method="post">
                                        @csrf
                                    </form>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </nav>
            <!-- End Navbar -->
            <div class="panel-header panel-header-sm">
                <canvas id="bigDashboardChart"></canvas>
            </div>
            @yield('content')
            <footer class="footer">
                <div class="container-fluid">
                    <div class="copyright" id="copyright">
                        ©
                        <script>
                            document.getElementById('copyright').appendChild(document.createTextNode(new Date().getFullYear()))
                        </script>, Desarrollado Por <a href="">Danny Grefa</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('js/core/jquery.min.js') }}"></script>
    <script src="{{ asset('js/core/popper.min.js') }}"></script>
    <script src="{{ asset('js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap4.min.js"></script>

    <!--  Google Maps Plugin    -->
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
    <!-- Chart JS -->
    <script src="{{ asset('js/plugins/chartjs.min.js') }}"></script>
    <!--  Notifications Plugin    -->
    <script src="{{ asset('js/plugins/bootstrap-notify.js') }}"></script>
    <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('js/now-ui-dashboard.min.js?v=1.5.0') }}" type="text/javascript"></script><!-- Now Ui Dashboard DEMO methods, don't include it in your project! -->
    <script src="{{ asset('js/demo/demo.js') }}"></script>

    @yield('scripts')
    {{-- <script src="https://code.jquery.com/jquery-3.6.1.min.js"
        integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script> --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('vendor/datatables/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

    <script>
        // $(document).ready(function() {
        //     // Javascript method's body can be found in assets/js/demos.js
        //     demo.initDashboardPageCharts();

        // });
    </script>
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                language: {
                    url: "https://cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json",
                },
            });
        });


        // $(document).ready(function() {
        // $('#datatable').DataTable({
        //     "pagingType": "full_numbers",
        //     "lengthMenu": [
        //         [10, 25, 50, -1],
        //         [10, 25, 50, "All"]
        //     ],
        //     search: true,
        //     // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
        //     responsive: true,
        //     // language: {
        //     //     url: "https://cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json",
        //     // }

        // });
        // });
    </script>

</body>

</html>
