<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- Tell the browser to be responsive to screen width -->
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="keywords"
            content="RSM SGT, admin dashboard, Sistema de Gestión de Tercerización">
        <meta name="description"
            content="RSM SGT, admin dashboard, Sistema de Gestión de Tercerización">
        <meta name="robots" content="noindex,nofollow">

        <title>Informe PDF | RSM-UY SGT</title>
        <!-- Favicon
        <link rel="icon" type="image/png" sizes="16x16" href="/images/favicon.png"> -->
        <style>
            @page {
                margin: 0cm 0cm;
                font-family: Arial;
            }

            #margendiv    {
                margin-top: 10px;
                margin-right: 40px;
                margin-bottom: 10px;
                margin-left: 20px;
            }

            body {
                margin: 1cm 1cm 1cm;
            }

            header {
                position: fixed;
                top: 0cm;
                left: 0cm;
                right: 0cm;
                height: 1cm;
                background-color: #06BE3A;
                color: white;
                text-align: center;
                line-height: 10px;
            }

            footer {
                position: fixed;
                bottom: 0cm;
                left: 0cm;
                right: 0cm;
                height: 1cm;
                background-color: #06BE3A;
                color: white;
                text-align: center;
                line-height: 10px;
            }

            footer .page:after {
                content: counter(page);
            }

            .a {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:11px;
                text-decoration:none;
                color:#FFFFFF;
                font-weight:bold;
                border:1;
                background-color:#06BE3A;
            }

            .a1 {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:2px;
                text-decoration:none;
                color:#FFFFFF;
                font-weight:bold;
                border:1;
                background-color:#06BE3A;
                word-wrap: break-word;
            }

            .b {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:14px;
                text-decoration:none;
                color:#FFFFFF;
                font-weight:bold;
                border:0;
                background-color:#5F61F1;
            }

            .b1 {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:18px;
                text-decoration:none;
                color:#FFFFFF;
                font-weight:bold;
                border:0;
                background-color:#070BF1;
            }

            .texto {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:12px;
                color:#000000;
            }

            .personal {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:14px;
                color:#F6F1F1;
                background-color:#080808;
            }

			table {
                font-family: arial, sans-serif;
                border-collapse: collapse;
                table-layout: fixed;
			}

			td {
                border: 1px solid #DDDDDD;
                text-align: center;
                font-size: 8px;
                width: 100px;
                table-layout: auto;
                page-break-inside: avoid;
			}

			th {
                border: 1px solid #06BE3A;
                text-align: center;
                font-size: 8px;
                color:#FFFFFF;
                background-color:#06BE3A;
                width: 250px;
                table-layout: auto;
                word-wrap: break-word;
			}

			tr {

			}

			thead {
				border: 1px solid #dddddd;
				background:#E5E7E9;
			}

            thead:before, thead:after { display: none; }
            tbody:before, tbody:after { display: none; }

            .page-break {
                page-break-after: auto;
            }
            main {
                position: relative;
                top: 70px;
                left: 0cm;
                right: 0cm;
                margin-bottom: 2cm;
            }

        </style>

    </head>
    <body>
        <header>
            <h6>INFORME SOBRE RESULTADOS DE HALLAZGOS </h6>
            <img src="{{ ("assets/images/logos/logorsm.png") }}"
            style="height: 50px; width:90px;" align="right"/>
        </header>
        <footer>
            <script type="text/php">
                if ( isset($pdf) ) {
                    $pdf->page_script('
                        $font = $fontMetrics->get_font("Arial, Helvetica, sans-serif", "normal");
                        $color = array(255,255,255);
                        $pdf->text(270, 820, "$PAGE_NUM", $font, 9, $color);
                    ');
                }
            </script>
            <h6>{{ $nom_cliente }}</h6>
        </footer>
        <!--LOGO -->

        </br>
        <main>

            <!-- ============================================================== -->
            <!-- IMAGENES-->
            <!-- ============================================================== -->
            <div class="page-break">
                <div class="" id="margendiv">
                    @empty ($imagenes)
                        <h1 class="" ></h1>
                    @else
                        <h1 class="" ></h1>
                    @endempty
                    @foreach ($imagenes as $imagen)
                        @php
                            $nombre = substr($imagen,14)
                        @endphp
                    </br>
                        <img src="{{ public_path("storage/images/".$nombre) }}"
                             style="height: 850px; width:720px;"/>
                        <p style="page-break-before: always;"></p>
                    </br>
                     @endforeach
                </div>
            </div>

            <!-- FIN IMAGENES-->
            <!--RESULTADOS DE LOS PROCEDIMIENTOS ACORDADOS Y SUS HALLAZGOS ok-->
            <div class="page-break">
                <div class="col-md-12">
                    <div class="card">
                        <div class="b">
                            RESULTADOS DE LOS PROCEDIMIENTOS ACORDADOS Y SUS HALLAZGOS
                        </div>
                        <div class="card-header">
                            <p aling="justify" class="texto">
                                En los siguientes cuadros se presenta un resumen de cumplimiento de cada empresa subcontratada de acuerdo a lo establecido en las Leyes 18.099 y 18.251, para el mes de análisis y para los dos meses anteriores.
                                En caso de recepción de información una vez emitido el informe del mes, la misma se analiza y se incorpora a los registros de la empresa controlada.
                            </p>
                        </div>
                        <div class="card-body">
                            <table id="tabla1" class="default"  width="100%" border="1">
                                <thead>
                                    <tr>
                                        <th ></th>
                                        <th ></th>
                                        <th ></th>
                                        <th colspan="3" style="font-size:12px; text-align: center;">
                                            SUMARIO TRIMESTRAL DE CUMPLIMIENTO
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">RAZÓN SOCIAL</th>
                                        <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">RUT</th>
                                        <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">CANTIDAD DE EMPLEADOS AFECTADOS AL SERVICIO DE
                                            @switch($mes)
                                                @case('1')
                                                    ENERO
                                                    @break
                                                @case('2')
                                                    FEBRERO
                                                    @break
                                                @case('3')
                                                    MARZO
                                                    @break
                                                @case('4')
                                                    ABRIL
                                                    @break
                                                @case('5')
                                                    MAYO
                                                    @break
                                                @case('6')
                                                    JUNIO
                                                    @break
                                                @case('7')
                                                    JULIO
                                                    @break
                                                @case('8')
                                                    AGOSTO
                                                    @break
                                                @case('9')
                                                    SEPTIEMBRE
                                                    @break
                                                @case('10')
                                                    OCTUBRE
                                                    @break
                                                @case('11')
                                                    NOVIEMBRE
                                                    @break
                                                @case('12')
                                                    DICIEMBRE
                                                    @break
                                            @endswitch
                                            DE {{ $anio }} (*)
                                        </th>

                                        @switch($num_mes_2)
                                            @case('1')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">ENERO {{ $anio }} </th>
                                                @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">FEBRERO {{ $anio }} </th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">MARZO {{ $anio }} </th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">ABRIL {{ $anio }} </th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">MAYO {{ $anio }} </th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">JUNIO {{ $anio }} </th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">JULIO {{ $anio }} </th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">AGOSTO {{ $anio }} </th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">SEPTIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">OCTUBRE {{ $anio }} </th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">NOVIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">DICIEMBRE {{ $anio }} </th>
                                                @break
                                        @endswitch

                                        @switch($num_mes_1)
                                            @case('1')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">ENERO {{ $anio }} </th>
                                            @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">FEBRERO {{ $anio }} </th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">MARZO {{ $anio }} </th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">ABRIL {{ $anio }} </th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">MAYO {{ $anio }} </th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">JUNIO {{ $anio }} </th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">JULIO {{ $anio }} </th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">AGOSTO {{ $anio }} </th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">SEPTIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">OCTUBRE {{ $anio }} </th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">NOVIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">DICIEMBRE {{ $anio }} </th>
                                                @break
                                        @endswitch

                                        @switch($mes)
                                            @case('1')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">ENERO {{ $anio }} </th>
                                                @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">FEBRERO {{ $anio }} </th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">MARZO {{ $anio }} </th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">ABRIL {{ $anio }} </th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">MAYO {{ $anio }} </th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">JUNIO {{ $anio }} </th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">JULIO {{ $anio }} </th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">AGOSTO {{ $anio }} </th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">SEPTIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">OCTUBRE {{ $anio }} </th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">NOVIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:12px; text-uppercase; text-align: center;">DICIEMBRE {{ $anio }} </th>
                                                @break
                                        @endswitch

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($estadoempresas as $estadoempresa)
                                        <tr>

                                            <td>
                                                {{$estadoempresa->razon}}
                                            </td>
                                            <td>
                                                {{$estadoempresa->rut}}
                                            </td>
                                            <td align="center">
                                                {{$estadoempresa->accion}}
                                            </td>

                                                @if ( $estadoempresa->hace_2  == 0)
                                                    <td style="background-color: #f6f9f7;"></td>
                                                @elseif ($estadoempresa->hace_2  == 1)
                                                    <td style="background-color: #2CB803;"></td>

                                                @elseif ($estadoempresa->hace_2  == 2)
                                                    <td style="background-color: #F5FC03;"></td>

                                                @elseif ($estadoempresa->hace_2  == 3)
                                                    <td style="background-color: #FB1304;"></td>

                                                @elseif ($estadoempresa->hace_2  == 4)
                                                    <td style="background-color: #BE0D02;"></td>
                                                @elseif ($estadoempresa->hace_2  == 5)
                                                    <td style="background-color: #4FF309;"></td>
                                                @endif

                                                @if ( $estadoempresa->hace_1  == 0)
                                                    <td style="background-color: #f6f9f7;"></td>
                                                @elseif ($estadoempresa->hace_1  == 1)
                                                    <td style="background-color: #2CB803;"></td>
                                                @elseif ($estadoempresa->hace_1  == 2)
                                                    <td style="background-color: #F5FC03;"></td>
                                                @elseif ($estadoempresa->hace_1  == 3)
                                                    <td style="background-color: #FB1304;"></td>
                                                @elseif ($estadoempresa->hace_1  == 4)
                                                    <td style="background-color: #BE0D02;"></td>
                                                @elseif ($estadoempresa->hace_1  == 5)
                                                    <td style="background-color: #4FF309;"></td>

                                                @endif

                                                @if ( $estadoempresa->estado  == 0)
                                                    <td style="background-color: #f6f9f7;"></td>
                                                @elseif ($estadoempresa->estado  == 1)
                                                    <td style="background-color: #2CB803;"></td>
                                                @elseif ($estadoempresa->estado  == 2)
                                                    <td style="background-color: #F5FC03;"></td>
                                                @elseif ($estadoempresa->estado  == 3)
                                                    <td style="background-color: #FB1304;"></td>
                                                @elseif ($estadoempresa->estado  == 4)
                                                    <td style="background-color: #BE0D02;"></td>
                                                @elseif ($estadoempresa->estado  == 5)
                                                    <td style="background-color: #4FF309;"></td>
                                            @endif


                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <p aling="justify" class="texto">
                                <small>
                                    (*) En el caso de que las empresas no envíen listado de personal afectado al servicio, se indican en esta columna la cantidad de empleados según recibos de haberes enviados.
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <p style="page-break-before: always;"></p>
            <!--FIN RESULTADOS DE LOS PROCEDIMIENTOS ACORDADOS Y SUS HALLAZGOS ok-->
            <!--REFERENCIAS -->
            <div class="page-break">
                <div class="card">
                    <div class="b">
                        REFERENCIAS
                    </div>
                    </br>
                    <div class="card-body">
                        <table id="tabla2" class="default" width="100%">
                                <tr>
                                    <td style="background-color: #BE0D02; width: 10%; higth: 15%;" ></td>
                                    <td style="width: 90%; font-size:12px; text-align: left;"><p>Serán señaladas las empresas que no hayan entregado documentación en el período de análisis.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: #FB1304; width: 10%; higth: 10%;" ></td>
                                    <td style="width: 90%; font-size:12px; text-align: left;"><p>Serán señaladas con este color aquellas empresas con faltas graves y/o que hayan reiterado faltas graves en más de dos ocasiones.</p>
                                    </td>
                                </tr>
                                <tr>

                                    <td style="background-color: #E5F504; width: 10%; higth: 10%;" ></td>
                                    <td style="width: 90%; font-size:12px; text-align: left;"><p>Serán señaladas con este color aquellas empresas que hayan reiterado faltas menores o hayan incurrido en faltas consideradas graves.</p>
                                    </td>
                                </tr>
                                    <tr>
                                        <td style="background-color: #FCCA03; width: 10%; higth: 10%;"></td>
                                        <td style="width: 90%; font-size:12px; text-align: left;"><p>Serán señaladas con este color aquellas empresas que hayan reiterado faltas menores o hayan incurrido en faltas de mayor gravedad. </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="background-color: #2CB803; width: 10%; higth: 10%;" ></td>
                                        <td style="width: 90%; font-size:12px; text-align: left;"><p>Serán señaladas con este color aquellas empresas que hayan presentado toda la información exigida y que esta cumpla con los requisitos previstos. </p>
                                        </td>
                                    </tr>


                        </table>
                    </div>
                </div>
            </div>
            <!--FIN REFERENCIAS -->
            <p style="page-break-before: always;"></p>
            <!--RESUMEN TERCERIZADAS -->
            <div class="page-break">
                @foreach ($tercerizadas as $tercerizada)
                                    <div class="card">
                                        <div class="page-break">
                                            <table id="tabla3" style="text-align:center; width:100%;">
                                                <tr>

                                                        @if ( $tercerizada->ESTADO  == 0)
                                                            <td style="background-color: #F7F9F6; width: 10%; higth: 10%;" ></td>
                                                        @elseif ($tercerizada->ESTADO  == 1)
                                                            <td style="background-color: #2CB803; width: 10%; higth: 10%;" ></td>
                                                        @elseif ($tercerizada->ESTADO  == 2)
                                                            <td style="background-color: #F5FC03; width: 10%; higth: 10%;" ></td>
                                                        @elseif ($tercerizada->ESTADO  == 3)
                                                            <td style="background-color: #FB1304; width: 10%; higth: 10%;" ></td>
                                                        @elseif ($tercerizada->ESTADO  == 4)
                                                            <td style="background-color: #BE0D02; width: 10%; higth: 10%;" ></td>
                                                        @elseif ($tercerizada->ESTADO  == 5)
                                                            <td style="background-color: #4FF309; width: 10%; higth: 10%;" ></td>
                                                        @endif

                                                    <td class="b1" COLSPAN=8>
                                                            {{ $tercerizada->NOMBRE }}
                                                    </td>
                                                </tr>
                                            </table>
                                            <div>
                                                <h5><strong>Observaciones:</strong></h5>
                                                <p align="justify" class="texto">
                                                        {{ $tercerizada->OBSERVACIONES }}
                                                </p>
                                            </div>

                                            <div class="card">
                                                <div class="b">
                                                    CONTROL DE DOCUMENTOS
                                                </div>
                                            </div>
                                            </br>
                                            <div class="card-body">
                                                <table id="tabla4" class="default"  width="100%" border="0">
                                                    <thead>
                                                        <tr class="a">

                                                            <th style="font-size:14px;">TIPO DE DOCUMENTOS </th>
                                                            <th style="font-size:14px;">OBSERVACIONES </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody style="page-break-inside: auto;">
                                                        @foreach($documentos as $documento)
                                                            @if ($documento->id_ter === $tercerizada->id_ter)
                                                                <tr>
                                                                    <td style="font-size:11px; text-align:left;">{{$documento->tipo_documento}}</td>
                                                                    <td style="font-size:11px;">
                                                                        @if ($documento->valor != "OK")
                                                                            {{$documento->valor}}
                                                                        @else
                                                                            <img src="{{ ("assets/images/ok_check.png") }}"
                                                                            style="height: 10px; width:10px;">
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <p style="page-break-before: auto;"></p>

                                            <div class="page-break">
                                                <div class="card">
                                                    <div class="b">
                                                        CONTROL DE PERSONAL AFECTADO AL SERVICIO
                                                    </div>
                                                </div>
                                                </br>

                                                <div class="card-body">
                                                    <table id="tabla5" class="default"  width="100%" border="0">
                                                        <thead>
                                                            <tr>
                                                                <th style="font-size:9px;">Nombre</th>
                                                                <th style="font-size:9px;">CI</th>
                                                                <th style="font-size:9px;">Ingreso</th>
                                                                <th style="font-size:9px;">Grupo </th>
                                                                <th>Datos en planilla mtss completos</th>
                                                                <th>Incluido en planilla de control de trabajo </th>
                                                                <th>Consistencia entre recibos de haberes y nómina </th>
                                                                <th style="font-size:9px;">Control datos de empresa / empleados en recibo de haberes </th>
                                                                <th style="font-size:9px;">Cumple laudo </th>
                                                                <th>Recibo de haberes salariales firmado </th>
                                                                <th style="font-size:9px;">Cargo </th>
                                                                <th style="font-size:9px;">Salud </th>
                                                                <th style="font-size:9px;">Identidad </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody style="page-break-inside: auto;">
                                                            @foreach($empleadosactivos as $empleadoactivo)
                                                                @if ($empleadoactivo->id_ter === $tercerizada->id_ter)
                                                                        <tr>
                                                                            <td style="width:9px;height:12px;">{{$empleadoactivo->nombre}}</td>
                                                                            <td style="width:8px;height:12px;">{{$empleadoactivo->ci}}</td>
                                                                            <td style="width:7px;height:12px;">{{$empleadoactivo->ingreso}}</td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Grupo != "OK")
                                                                                    {{$empleadoactivo->Grupo}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Datos != "OK")
                                                                                    {{$empleadoactivo->Datos}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Incluido != "OK")
                                                                                    {{$empleadoactivo->Incluido}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Consistencia != "OK")
                                                                                    {{$empleadoactivo->Consistencia}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Control != "OK")
                                                                                    {{$empleadoactivo->Control}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->CumpleLaudo != "OK")
                                                                                    {{$empleadoactivo->CumpleLaudo}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Recibo != "OK")
                                                                                    {{$empleadoactivo->Recibo}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Categoría != "OK")
                                                                                    {{$empleadoactivo->Categoría}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Csalud != "OK")
                                                                                    {{$empleadoactivo->Csalud}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                            <td align="center">
                                                                                @if ($empleadoactivo->Cidentidad != "OK")
                                                                                    {{$empleadoactivo->Cidentidad}}
                                                                                @else
                                                                                <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            </td>
                                                                        </tr>

                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <p style="page-break-before: auto;"></p>
                                            </br></br>
                                            <div class="page-break">
                                                        <div class="card">
                                                            <div class="b">
                                                                CONTROL SOBRE BAJAS DEL PERSONAL
                                                            </div>
                                                        </div>
                                                        </br>
                                                        <div class="card-body">
                                                            </br>
                                                            <table id="tabla6" class="default"  width="100%" border="0">
                                                                <thead>
                                                                    <tr class="a">
                                                                        <th style="font-size:9px;">Nombre</th>
                                                                        <th style="font-size:9px;">CI</th>
                                                                        <th style="font-size:9px;">Ingreso</th>
                                                                        <th style="font-size:9px;">Egreso</th>
                                                                        <th style="font-size:9px;">Baja bps</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody style="page-break-inside: auto;">
                                                                    @foreach($empleadosegresados as $empleadosegresado)
                                                                        @if ($empleadosegresado->id_ter === $tercerizada->id_ter)
                                                                            <tr>
                                                                                <td>{{$empleadosegresado->nombre}}</td>
                                                                                <td>{{$empleadosegresado->ci}}</td>
                                                                                <td>{{$empleadosegresado->ingreso}}</td>
                                                                                <td>{{$empleadosegresado->egreso}}</td>
                                                                                <td>{{$empleadosegresado->BAJA}}</td>
                                                                            </tr>
                                                                        @endif
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p style="page-break-before: always;"></p>

                @endforeach

            </div>
        </main>

    </body>
</html>
