<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>{{ $proyecto->nombreproyecto }}</title>
    <style>
        table {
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
        }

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
            margin-left: 2cm;
            margin-right: 2cm;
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
    <!-- Defina bloques de encabezado y pie de página antes de su contenido -->
    <header>
        <img src="{{ asset('images/iniciodepagina.png') }}" alt="" width="100%" height="100%">
    </header>
    <footer>
        <img src="{{asset('images/piedepagina.png')}}" width="100%" height="100%">
    </footer>
    <main>
        <center>
            <h2>Detalles Del Proyecto</h2>
        </center>
        <table border>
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
            <thead>
                <tr>
                    <th style="text-transform: uppercase">Usuario Encargado</th>
                    <th style="text-transform: uppercase">Administrador</th>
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
                            <td align="center"><a target="_blank" href="{{ asset($proyecto->archivocertificadoproyecto) }}">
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
                            <td align="center"><a target="_blank" href="{{ asset($proyecto->archivocetificadobodega) }}">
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
                            <td align="center"><a target="_blank" href="{{ asset($proyecto->archivoestudiodemercado) }}">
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
                            <td align="center"><a target="_blank" href="{{ asset($proyecto->archivoregistrodecompras) }}">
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
                            <td align="center"><a target="_blank" href="{{ asset($proyecto->archivoregistrodebodega) }}">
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
    </main>
    

</body>

</html>
