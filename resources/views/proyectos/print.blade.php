<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> --}}


    <!-- CSS Files -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous"> --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous">
    </script>
    {{-- <link rel="stylesheet" type="text/css"
        href="{{ asset('vendor/datatables/datatables-bs4/css/dataTables.bootstrap4.min.css') }}" /> --}}


    <title>Proyectos</title>
    <style>
        /* table {
            width: 100%;
            border: 1px solid #999;
            text-align: left;
            border-collapse: collapse;
            margin: 0 0 1em 0;
            caption-side: top;
        }

        caption,
        td,
        th {
            padding: 0.3em;
        }

        th,
        td {
            border-bottom: 1px solid #999;
            width: 25%;
        }

        .titulo {
            background-color: #9BB2D4
        } */

        /**
                Establezca los márgenes de la página en 0, por lo que el pie de página y el encabezado
                puede ser de altura y anchura completas.
             **/
        @page {
            margin: 0cm 0cm;
        }

        /** Defina ahora los márgenes reales de cada página en el PDF **/
        body {
            margin-top: 3cm;
            margin-left: 2%;
            margin-right: 2%;
            margin-bottom: 2cm;
        }

        /** Definir las reglas del encabezado **/
        header {
            position: fixed;
            top: 0cm;
            left: 0cm;
            right: 0cm;
            height: 3cm;
        }

        /** Definir las reglas del pie de página **/
        footer {
            position: fixed;
            bottom: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
        }
    </style>
</head>

<body>
    <header>
        <img src="{{ asset('images/iniciodepagina.png') }}" alt="" width="100%" height="100%">
    </header>
    <footer>
        <img src="{{ asset('images/piedepagina.png') }}" width="100%" height="100%">
    </footer>
    <main>
        <table class="table table-bordered">
            <caption class="aling-center">Proyectos</caption>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Tec. Encargado</th>
                    <th scope="col">Nombre De Proceso</th>
                    <th scope="col">Fecha Inicio</th>
                    <th scope="col">Fecha Final</th>
                    <th scope="col">Avance</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($proyectos as $proyecto)
                    <tr>
                        <th scope="row">{{ $proyecto->id }}</th>
                        @foreach ($usuarios as $usuario)
                            @if ($usuario->id == $proyecto->user_encargado_id)
                                <td>{{ $usuario->name }} {{ $usuario->lastname }}</td>
                            @endif
                        @endforeach
                        <td>{{ $proyecto->nombreproyecto }}</td>
                        <td align="center">{{ $fecha = date('d M Y', strtotime($proyecto->fechainicioproyecto)) }}</td>
                        <td align="center">{{ $fecha = date('d M Y', strtotime($proyecto->fechafinalproyecto)) }}</td>
                        <td align="center">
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
                            {{ $contador }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>







        {{-- @foreach ($proyectos as $proyecto)
        <center>
            <h2>Detalles Del Proyecto</h2>
        </center>
            <table border>
                <thead style="background-color: #9BB2D4">
                    <tr>
                        <th style="text-transform: uppercase">Nombre Del Poryecto</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-transform: uppercase" align="center">{{ $proyecto->nombreproyecto }}</td>
                    </tr>
                </tbody>
            </table>
            <table border>
                <thead>
                    <tr>
                        <th style="text-transform: uppercase">Area</th>
                        <th style="text-transform: uppercase">Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        @foreach ($areas as $area)
                            @if ($area->id == $proyecto->areaproyecto_id)
                                <td align="center">{{ $area->name }}</td>
                            @endif
                        @endforeach
                        <td align="center">{{ $fecha = date('d F Y', strtotime($proyecto->fechainicioproyecto)) }}</td>
                    </tr>
                </tbody>
            </table>
            <table border>
                <thead>
                    <tr>
                        <th colspan="2" style="text-transform: uppercase">Personas encargadas</th>
                    </tr>
                </thead>
                <thead>
                    <tr>
                        <th style="text-transform: uppercase">Usuario Encargado</th>
                        <th style="text-transform: uppercase">Administrador</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $tecencargado)
                        @if ($tecencargado->id == $proyecto->user_encargado_id)
                            <td align="center">{{ $tecencargado->name }} {{ $tecencargado->lastname }}</td>
                        @endif
                    @endforeach
                    @foreach ($usuarios as $administrador)
                        @if ($administrador->id == $proyecto->user_administrador_id)
                            <td align="center">{{ $administrador->name }} {{ $administrador->lastname }}</td>
                        @endif
                    @endforeach
                </tbody>
            </table>
            <table border>
                <thead>
                    <tr>
                        <th colspan="2" style="text-transform: uppercase">Documentos del proyecto</th>
                    </tr>
                    <tr>
                        <th style="text-transform: uppercase">Documento</th>
                        <th style="text-transform: uppercase">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-transform: uppercase">Requerimiento</td>
                        @if ($proyecto->requerimientoproyecto == 'si')
                            @if ($proyecto->archivorequerimientoproyecto == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank"
                                        href="{{ asset($proyecto->archivorequerimientoproyecto) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">Certificacion Presupuestaria</td>
                        @if ($proyecto->certificadoproyecto == 'si')
                            @if ($proyecto->archivocertificadoproyecto == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank"
                                        href="{{ asset($proyecto->archivocertificadoproyecto) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">Certificado POA</td>
                        @if ($proyecto->certificadopoa == 'si')
                            @if ($proyecto->archivocertificadopoa == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank" href="{{ asset($proyecto->archivocertificadopoa) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">Certificado Bodega</td>
                        @if ($proyecto->cetificadobodega == 'si')
                            @if ($proyecto->archivocetificadobodega == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank"
                                        href="{{ asset($proyecto->archivocetificadobodega) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">Estudio De Mercado</td>
                        @if ($proyecto->estudiodemercado == 'si')
                            @if ($proyecto->archivoestudiodemercado == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank"
                                        href="{{ asset($proyecto->archivoestudiodemercado) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">TDR Especificaciones</td>
                        @if ($proyecto->tdrespecificaciones == 'si')
                            @if ($proyecto->archivotdrespecificaciones == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank"
                                        href="{{ asset($proyecto->archivotdrespecificaciones) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">Registro De Compras Publicas</td>
                        @if ($proyecto->registrodecompras == 'si')
                            @if ($proyecto->archivoregistrodecompras == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank"
                                        href="{{ asset($proyecto->archivoregistrodecompras) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">Orden De Compras</td>
                        @if ($proyecto->ordendecompra == 'si')
                            @if ($proyecto->archivoordendecompra == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank" href="{{ asset($proyecto->archivoordendecompra) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">Registro A Bodega</td>
                        @if ($proyecto->registrodebodega == 'si')
                            @if ($proyecto->archivoregistrodebodega == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank"
                                        href="{{ asset($proyecto->archivoregistrodebodega) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="text-transform: uppercase">Informe De Pago</td>
                        @if ($proyecto->informedepago == 'si')
                            @if ($proyecto->archivoinformedepago == null)
                                <td align="center">No Disponible</td>
                            @else
                                <td align="center"><a target="_blank" href="{{ asset($proyecto->archivoinformedepago) }}">
                                        Disponible </a></td>
                            @endif
                        @else
                            <td align="center">No Disponible</td>
                        @endif
                    </tr>
                </tbody>
            </table>
            <br><br><br><br><br><br><br><br><br><br>
        @endforeach --}}
    </main>


    {{-- <table border>
        <thead>
            <tr>
                <th style="text-transform: uppercase">Nombre Del Poryecto</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-transform: uppercase" align="center">{{ $proyecto->nombreproyecto }}</td>
            </tr>
        </tbody>
    </table>
    <table border>
        <thead>
            <tr>
                <th style="text-transform: uppercase">Area</th>
                <th style="text-transform: uppercase">Fecha</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">{{ $area->name }}</td>
                <td align="center">{{ $fecha = date('d F Y', strtotime($proyecto->fechainicioproyecto)) }}</td>
            </tr>
        </tbody>
    </table>
    <table border>
        <thead>
            <tr>
                <th colspan="2" style="text-transform: uppercase">Personas encargadas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">{{ $tecencargado->name }} {{ $tecencargado->lastname }}</td>
                <td align="center">{{ $admencargado->name }} {{ $admencargado->lastname }}</td>
            </tr>
        </tbody>
    </table>
    <table border>
        <thead>
            <tr>
                <th colspan="2" style="text-transform: uppercase">Documentos del proyecto</th>
            </tr>
            <tr>
                <th style="text-transform: uppercase">Documento</th>
                <th style="text-transform: uppercase">Estado</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-transform: uppercase">Requerimiento</td>
                @if ($proyecto->requerimientoproyecto == 'si')
                    @if ($proyecto->archivorequerimientoproyecto == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivorequerimientoproyecto) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">Certificacion Presupuestaria</td>
                @if ($proyecto->certificadoproyecto == 'si')
                    @if ($proyecto->archivocertificadoproyecto == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivocertificadoproyecto) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">Certificado POA</td>
                @if ($proyecto->certificadopoa == 'si')
                    @if ($proyecto->archivocertificadopoa == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivocertificadopoa) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">Certificado Bodega</td>
                @if ($proyecto->cetificadobodega == 'si')
                    @if ($proyecto->archivocetificadobodega == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivocetificadobodega) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">Estudio De Mercado</td>
                @if ($proyecto->estudiodemercado == 'si')
                    @if ($proyecto->archivoestudiodemercado == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivoestudiodemercado) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">TDR Especificaciones</td>
                @if ($proyecto->tdrespecificaciones == 'si')
                    @if ($proyecto->archivotdrespecificaciones == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivotdrespecificaciones) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">Registro De Compras Publicas</td>
                @if ($proyecto->registrodecompras == 'si')
                    @if ($proyecto->archivoregistrodecompras == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivoregistrodecompras) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">Orden De Compras</td>
                @if ($proyecto->ordendecompra == 'si')
                    @if ($proyecto->archivoordendecompra == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivoordendecompra) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">Registro A Bodega</td>
                @if ($proyecto->registrodebodega == 'si')
                    @if ($proyecto->archivoregistrodebodega == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivoregistrodebodega) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
            <tr>
                <td style="text-transform: uppercase">Informe De Pago</td>
                @if ($proyecto->informedepago == 'si')
                    @if ($proyecto->archivoinformedepago == null)
                        <td align="center">No Disponible</td>
                    @else
                        <td align="center"><a target="_blank"
                                href="{{ asset($proyecto->archivoinformedepago) }}">
                                Disponible </a></td>
                    @endif
                @else
                    <td align="center">No Disponible</td>
                @endif
            </tr>
        </tbody>
    </table> --}}
    <script src="{{ asset('vendor/datatables/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                language: {
                    url: "https://cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json",
                },
            });
        });
    </script>

</body>

</html>
