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
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:14px;
                position: fixed;
                top: 0cm;
                left: 0cm;
                right: 0cm;
                height: 1cm;
                background-color: #008000;
                color: white;
                text-align: center;
                line-height: 10px;
            }

            footer {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:10px;
                position: fixed;
                bottom: 0cm;
                left: 0cm;
                right: 0cm;
                height: 1cm;
                background-color: #008000;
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
                font-size:10px;
                text-decoration:none;
                color:#FFFFFF;
                font-weight:bold;
                border:1;
                background-color:#008000;
            }

            .a1 {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:2px;
                text-decoration:none;
                color:#FFFFFF;
                font-weight:bold;
                border:1;
                background-color:#008000;
                word-wrap: break-word;
            }

            .b {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:15px;
                text-decoration:none;
                color:#FFFFFF;
                font-weight:bold;
                border:0;
                background-color:#008cc4;
            }

            .b1 {
                font:Arial, Helvetica, sans-serif;
                font-family:Arial, Helvetica, sans-serif;
                font-size:18px;
                text-decoration:none;
                color:#FFFFFF;
                font-weight:normal;
                border:0;
                background-color:#008cc4;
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
                word-wrap: break-word;
                page-break-inside: avoid;
			}

			th {
                border: 1px solid #FFFFFF;
                text-align: center;
                font-size: 8px;
                color:#FFFFFF;
                background-color:#008000;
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

            p  {
                margin: 1px auto;
                padding: 1px;
                font: normal 13px arial, helvetica, sans-serif;
            }
            p#normal  {
                white-space: normal;
            }
            p#pre  {
                white-space: pre;
            }
            p#nowrap  {
                white-space: nowrap;
            }
            p#prewrap  {
                white-space: pre-wrap;
            }
            p#preline  {
                white-space: pre-line;
            }

        </style>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 14px;
                line-height: 1.6;
                color: #000;
            }

            p {
                margin: 0 0 12px;
            }

            ul, ol {
                margin: 0 0 12px;
                padding-left: 20px;
            }

            li {
                margin-bottom: 6px;
            }

            strong {
                font-weight: bold;
            }

            em {
                font-style: italic;
            }

            u {
                text-decoration: underline;
            }

            span[style*="background-color"] {
                display: inline-block;
                padding: 2px 4px;
                border-radius: 3px;
                line-height: 1.2;
            }

            span[style*="color"] {
                /* Fallback for colored text */
            }
        </style>
        <style>
            .ocultar-prioridad {
                display: none !important;
            }
        </style>

    </head>
    <body>
        <header>
            <h5>INFORME SOBRE RESULTADOS DE HALLAZGOS - {{ $nom_cliente }} </h5>
            <img src="{{ ("assets/images/logos/logorsm.png") }}"
            style="height: 50px; width:90px;" align="right"/>
        </header>
        <footer>
            <script type="text/php">
                if ( isset($pdf) ) {
                    $pdf->page_script('
                        $font = $fontMetrics->get_font("Arial, Helvetica, sans-serif", "normal");
                        $color = array(255,255,255);
                        $pdf->text(280, 770, "$PAGE_NUM    ", $font, 9, $color);
                    ');
                }
            </script>
        </footer>
        <!--LOGO -->
        </br>
        <main>
            <!-- ============================================================== -->
            <!-- IMÁGENES-->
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
            <!-- FIN IMÁGENES-->
            <!--RESULTADOS DE LOS PROCEDIMIENTOS ACORDADOS Y SUS HALLAZGOS -->
            <div class="page-break">
                <div class="col-md-12">
                    <div class="card">
                        <div class="b">
                            &nbsp; RESULTADOS DE LOS PROCEDIMIENTOS ACORDADOS Y SUS HALLAZGOS
                        </div>
                        <div class="card-header">
                            <p aling="justify" class="texto">
                            </br>
                                En los siguientes cuadros se presenta un resumen de cumplimiento de cada empresa subcontratada de acuerdo a lo establecido en las Leyes 18.099
                                y 18.251, para el mes de análisis y para los dos meses anteriores.</br></br>
                                En caso de recepción de información una vez emitido el informe del mes, la misma se analiza y se incorpora a los registros de la empresa controlada.</br>
                            </p>
                        </div>
                    </br>
                        <div class="card-body">
                            <table id="tabla1" class="default"  width="100%" border="0">
                                <thead>
                                    <tr style="border: inset 0pt;">
                                        <th style="background-color: white;"></th>
                                        <th style="background-color: white;"></th>
                                        <th style="background-color: white;"></th>
                                        <th colspan="3" style="font-size:10px; text-align: center;">
                                            SUMARIO TRIMESTRAL DE CUMPLIMIENTO
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">RAZÓN SOCIAL</th>
                                        <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">RUT</th>
                                        <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">EMPLEADOS CONTROLADOS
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
                                            &nbsp; DE {{ $anio }} (*)
                                        </th>

                                        @switch($num_mes_2)
                                            @case('1')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">ENERO</th>
                                                @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">FEBRERO</th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">MARZO</th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">ABRIL</th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">MAYO</th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">JUNIO</th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">JULIO</th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">AGOSTO</th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">SEPTIEMBRE</th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">OCTUBRE</th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">NOVIEMBRE</th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">DICIEMBRE</th>
                                                @break
                                        @endswitch

                                        @switch($num_mes_1)
                                            @case('1')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">ENERO</th>
                                            @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">FEBRERO</th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">MARZO</th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">ABRIL</th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">MAYO</th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">JUNIO</th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">JULIO</th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">AGOSTO</th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">SEPTIEMBRE</th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">OCTUBRE</th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">NOVIEMBRE</th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">DICIEMBRE</th>
                                                @break
                                        @endswitch

                                        @switch($mes)
                                            @case('1')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">ENERO</th>
                                                @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">FEBRERO</th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">MARZO</th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">ABRIL</th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">MAYO</th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">JUNIO</th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">JULIO</th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">AGOSTO</th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">SEPTIEMBRE</th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">OCTUBRE</th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">NOVIEMBRE</th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center" style="font-size:10px; text-uppercase; text-align: center;">DICIEMBRE</th>
                                                @break
                                        @endswitch

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($estadoempresas as $estadoempresa)
                                        <tr>

                                            <td style="height:25px; font-size:10px;">
                                                {{$estadoempresa->razon}}
                                            </td>
                                            <td style="height:25px; font-size:10px;">
                                                {{$estadoempresa->rut}}
                                            </td>
                                            <td align="center" style="height:25px; font-size:10px;">
                                                <?php
                                                    $cantidad = 0;
                                                    $cantidademp = 0;
                                                    $cantidadegre = 0;
                                                ?>
                                                @foreach ($cantidadempleados as $cantidadempleado)
                                                    @if ($cantidadempleado->id_ter === $estadoempresa->id)
                                                        <?php
                                                            $cantidademp = $cantidademp + 1;
                                                        ?>
                                                    @endif
                                                @endforeach
                                                @foreach ($cantidadempleadosegre as $cantidadempleadoegre)
                                                    @if ($cantidadempleadoegre->id_ter === $estadoempresa->id)
                                                        <?php
                                                            $cantidadegre = $cantidadegre + 1;
                                                        ?>
                                                    @endif
                                                @endforeach
                                                <?php
                                                    $cantidad = $cantidademp + $cantidadegre;
                                                ?>
                                                {{ $cantidad }}

                                            </td>

                                            @foreach ($categoriashace_2 as $categoriahace_2)
                                                @if ($estadoempresa->hace_2 == $categoriahace_2->valor)
                                                    <td style="background-color: {{ $categoriahace_2->color }}; height: 3%;"></td>
                                                @endif
                                            @endforeach
                                            @foreach ($categoriashace_1 as $categoriahace_1)
                                                @if ($estadoempresa->hace_1 == $categoriahace_1->valor)
                                                <td style="background-color: {{ $categoriahace_1->color }}; height: 3%;"></td>
                                                @endif
                                            @endforeach
                                            @foreach ($categorias as $categoria)
                                                @if ($estadoempresa->estado == $categoria->valor)
                                                <td style="background-color: {{ $categoria->color }}; height: 3%;"></td>
                                                @endif
                                            @endforeach


                                        </tr>
                                    @endforeach
                                    <tr>
                                        <th class="text-white text-uppercase bg-info" align="center" style="font-size:10px; text-uppercase; text-align: center; border: medium transparent;">TOTAL EMPLEADOS</th>
                                        <th style="border: medium transparent;"></th>
                                        <th class="text-white text-uppercase bg-info" align="center" style="font-size:10px; text-uppercase; text-align: center; border: medium transparent;">
                                            <?php $total = 0;
                                                $totalemp = 0;
                                                $totalegre = 0;
                                            ?>
                                            @foreach ($cantidadempleados as $cantidadempleado)
                                                <?php
                                                        $totalemp = $totalemp + 1;
                                                    ?>
                                            @endforeach
                                            @foreach ($cantidadempleadosegre as $cantidadempleadoegre)
                                                <?php
                                                        $totalegre = $totalegre + 1;
                                                ?>
                                            @endforeach
                                            <?php
                                                $total = $totalemp + $totalegre;
                                            ?>
                                            {{ $total }}
                                        </th>
                                        <th style="border: medium transparent;"></th>
                                        <th style="border: medium transparent;"></th>
                                        <th style="border: medium transparent;"></th>
                                    </tr>
                                </tbody>
                            </table>
                        </br>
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
            <!--FIN RESULTADOS DE LOS PROCEDIMIENTOS ACORDADOS Y SUS HALLAZGOS -->
            <!--REFERENCIAS -->
            <div class="page-break">
                <div class="card">
                    <div class="b">
                        &nbsp; REFERENCIAS
                    </div>
                    </br>
                    <div class="card-body">
                        <table id="tabla2" class="default" width="100%">
                            @foreach ($categorias as $categoria)
                                @if ($categoria->valor == 0)

                                @else
                                    <tr>
                                        <td style="background-color: {{ $categoria->color }}; width: 5%; height: 5%;" ></td>
                                        <td style="font-size:12px; text-align: left; overflow-wrap: break-word;"><p>{{ $categoria->descrip }}</p>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach

                        </table>
                        </br>
                        <p aling="justify" class="texto">
                            <small>
                                (*) El detalle de los documentos faltantes y/o incumplimientos en los mismos correspondientes a cada categoría se encuentran detallados en el Anexo I del presente informe.
                            </small>
                        </p>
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
                            <table id="tabla3" style="text-align:left; width:100%;">
                                <tr>
                                    @foreach ($categorias as $categoria)
                                        @if ($tercerizada->ESTADO == $categoria->valor)
                                        <td style="background-color: {{ $categoria->color }}; width: 10%; higth: 10%;" ></td>
                                        @endif
                                    @endforeach

                                    <td class="b1" COLSPAN=8 style="text-align:left;">
                                        &nbsp; {{ $tercerizada->RAZON }}
                                    </td>
                                </tr>
                            </table>
                        </br>
                            <div class="b">
                                &nbsp; OBSERVACIONES
                            </div>
                                <p id="preline">
                                    {!! $tercerizada->OBSERVACIONES !!}
                                </p>
                            </br>
                            <div class="card">
                                <div class="b">
                                    &nbsp; CONTROL DE DOCUMENTOS
                                </div>
                            </div>
                            </br>
                            <div class="card-body">
                                <table id="tabla4" style="width:100%; table-layout: fixed;" class="default" width="100%" border="0">
                                    <thead>
                                        <tr class="a">
                                            <th class="ocultar-prioridad">PRIORIDAD </th>
                                            <th style="width: 45%; font-size:10px;">TIPO DE DOCUMENTOS </th>
                                            <th style="width: 10%; font-size:10px;">ESTADO </th>
                                            <th style="width: 40%; font-size:10px;">OBSERVACIONES </th>
                                        </tr>
                                    </thead>
                                    <tbody style="page-break-inside: auto;">
                                        @foreach($documentos as $documento)
                                            @foreach ($documentosper as $documentoper)
                                                @if ($documentoper->id_tipo_doc === $documento->id)
                                                    @if ($documento->id_ter === $tercerizada->id_ter)
                                                        <tr>
                                                            <td class="ocultar-prioridad">{{$documento->prioridad}}</td>
                                                            <td style="width: 45%; font-size:11px; text-align:left;">{{$documento->tipo_documento}}</td>
                                                            <td style="width: 10%; font-size:10px; text-align:center; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                                                @if (strtoupper($documento->estado) === 'OK')
                                                                    <img src="{{ ("assets/images/ok_check.png") }}"
                                                                    style="height: 10px; width:10px;">
                                                                @elseif (strtoupper($documento->estado) === 'FALTANTE')
                                                                    <img src="{{ ("assets/images/off_check.png") }}"
                                                                    style="height: 10px; width:10px;">
                                                                @else
                                                                    <span style="display:inline-block; max-width:100%; overflow:hidden; text-overflow:ellipsis;">{{ $documento->estado }}</span>
                                                                @endif
                                                            </td>
                                                            <td style="width: 40%; font-size:11px;">
                                                                {{$documento->valor}}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </br>
                        <p style="page-break-before: auto;"></p>
                            <div class="page-break">
                                <?php $cantidad = 0;?>
                                    @foreach ($cantidadempleados as $cantidadempleado)
                                        @if ($cantidadempleado->id_ter === $tercerizada->id_ter)
                                            <?php
                                                $cantidad = $cantidad + 1;
                                            ?>
                                        @endif
                                    @endforeach
                                <?php
                                    if ($cantidad == 0) {
                                        # code...
                                        ?>

                                        <?php
                                    }else {
                                        # code...
                                        ?>
                                            <div class="card">
                                                <div class="b">
                                                    &nbsp; CONTROL DE PERSONAL AFECTADO AL SERVICIO
                                                </div>
                                            </div>
                                            </br>
                                        <?php
                                    }
                                ?>
                                <div class="card-body">
                                    <table id="tabla5" class="default"  width="100%" border="0">
                                        <thead>
                                            <?php $cantidad = 0;?>
                                                @foreach ($cantidadempleados as $cantidadempleado)
                                                    @if ($cantidadempleado->id_ter === $tercerizada->id_ter)
                                                        <?php
                                                            $cantidad = $cantidad + 1;
                                                        ?>

                                                    @endif
                                                @endforeach
                                            <?php
                                                if ($cantidad == 0) {
                                                    # code...
                                                    ?>

                                                    <?php
                                                }else {
                                                    # code...
                                                    ?>
                                                        <tr>
                                                            <th style="font-size:9px;">Funcionario</th>
                                                            <th style="font-size:9px;">Nro. CI</th>
                                                            <th style="font-size:9px;">Fecha Ingreso</th>
                                                            @foreach($listacontroles as $listacontrol)
                                                                <th>{{ $listacontrol->tipo_control }}</th>
                                                            @endforeach
                                                        </tr>
                                                    <?php
                                                }
                                            ?>

                                        </thead>
                                        <tbody style="page-break-inside: auto;">
                                            <?php $cantidadempser = 0;?>
                                            @foreach($empleadosactivos as $empleadoactivo)
                                                    @if ($empleadoactivo->id_ter === $tercerizada->id_ter)
                                                        <?php $cantidadempser = $cantidadempser + 1;?>
                                                            <tr>
                                                                <td style="width:20px; height:12px; font-size:8px;">{{$empleadoactivo->nombre}}</td>
                                                                <td style="width:8px; height:12px; font-size:8px;">{{$empleadoactivo->ci}}</td>
                                                                <td style="width:7px; height:12px; font-size:8px;">{{$empleadoactivo->ingreso}}</td>
                                                                @foreach($listacontroles as $listacontrol)
                                                                    <?php $idtipo = $listacontrol->id_tipo_control; ?>
                                                                    <td align="center" style="width:7px; height:12px; font-size:8px;">
                                                                        @if ($empleadoactivo->$idtipo  != "OK")
                                                                            @if ($empleadoactivo->$idtipo  != "Falta")
                                                                                @if($empleadoactivo->$idtipo  != "FALTA")
                                                                                    {{$empleadoactivo->$idtipo}}
                                                                                @else
                                                                                    <img src="{{ ("assets/images/off_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            @else
                                                                                <img src="{{ ("assets/images/off_check.png") }}"
                                                                                style="height: 10px; width:10px;">
                                                                            @endif
                                                                        @else
                                                                            <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                style="height: 10px; width:10px;">
                                                                        @endif
                                                                    </td>
                                                                @endforeach
                                                            </tr>
                                                    @endif
                                            @endforeach
                                            <?php
                                                if ($cantidad == 0) {
                                                    # code...
                                                    ?>

                                                    <?php
                                                }else {
                                                    # code...
                                                    ?>
                                                         <tr>
                                                            <th colspan="2" class="text-white text-uppercase bg-info" align="center" style="font-size:10px; text-uppercase; text-align: center; border: medium transparent;">TOTAL EMPLEADOS</th>

                                                            <th class="text-white text-uppercase bg-info" align="center" style="font-size:10px; text-uppercase; text-align: center; border: medium transparent;">
                                                                {{ $cantidad }}
                                                            </th>

                                                        </tr>
                                                    <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <p style="page-break-before: auto;"></p>
                            </br>
                            <div class="page-break">
                                <?php $cantidad = 0;?>
                                @foreach ($cantidadempleadosegre as $cantidadempleadoegre)
                                    @if ($cantidadempleadoegre->id_ter === $tercerizada->id_ter)
                                        <?php
                                            $cantidad = $cantidad + 1;
                                        ?>

                                    @endif
                                @endforeach
                                <?php
                                    if ($cantidad == 0) {
                                        # code...
                                        ?>
                                        <?php
                                    }else {
                                        # code...
                                        ?>
                                            <div class="card">
                                                <div class="b">
                                                    &nbsp; CONTROL SOBRE BAJAS DEL PERSONAL
                                                </div>
                                            </div>
                                            </br>
                                <?php
                                    }
                                ?>
                                <div class="card-body">
                                    <table id="tabla6" class="default"  width="100%" border="0">
                                        <thead>
                                            <?php $cantidad = 0;?>
                                                @foreach ($cantidadempleadosegre as $cantidadempleadoegre)
                                                    @if ($cantidadempleadoegre->id_ter === $tercerizada->id_ter)
                                                        <?php
                                                            $cantidad = $cantidad + 1;
                                                        ?>

                                                    @endif
                                                @endforeach
                                            <?php
                                                if ($cantidad == 0) {
                                                    # code...
                                                    ?>

                                                    <?php
                                                }else {
                                                    # code...
                                                    ?>
                                                        <tr>
                                                            <th style="font-size:9px;">Funcionario</th>
                                                            <th style="font-size:9px;">Nro. CI</th>
                                                            <th style="font-size:9px;">Fecha Ingreso</th>
                                                            @foreach($listacontrolees as $listacontrole)
                                                                <th>{{ $listacontrole->tipo_control }}</th>
                                                            @endforeach
                                                            <th style="font-size:9px;">Fecha Egreso</th>
                                                        </tr>
                                                    <?php
                                                }
                                            ?>

                                        </thead>
                                        <tbody style="page-break-inside: auto;">
                                            <?php $cantidadempser = 0;?>
                                            @foreach($empleadosegresados as $empleadosegresado)
                                                    @if ($empleadosegresado->id_ter === $tercerizada->id_ter)
                                                        <?php $cantidadempser = $cantidadempser + 1;?>
                                                            <tr>
                                                                <td style="width:20px; height:12px; font-size:8px;">{{$empleadosegresado->nombre}}</td>
                                                                <td style="width:8px; height:12px; font-size:8px;">{{$empleadosegresado->ci}}</td>
                                                                <td style="width:7px; height:12px; font-size:8px;">{{$empleadosegresado->ingreso}}</td>
                                                                @foreach($listacontrolees as $listacontrole)
                                                                    <?php $idtipo = $listacontrole->id_tipo_control; ?>
                                                                    <td align="center" style="width:7px; height:12px; font-size:8px;">
                                                                        @if ($empleadosegresado->$idtipo  != "OK")
                                                                            @if ($empleadosegresado->$idtipo  != "Falta")
                                                                                @if($empleadosegresado->$idtipo  != "FALTA")
                                                                                    {{$empleadosegresado->$idtipo}}
                                                                                @else
                                                                                    <img src="{{ ("assets/images/off_check.png") }}"
                                                                                    style="height: 10px; width:10px;">
                                                                                @endif
                                                                            @else
                                                                                <img src="{{ ("assets/images/off_check.png") }}"
                                                                                style="height: 10px; width:10px;">
                                                                            @endif
                                                                        @else
                                                                            <img src="{{ ("assets/images/ok_check.png") }}"
                                                                                style="height: 10px; width:10px;">
                                                                        @endif
                                                                    </td>
                                                                @endforeach
                                                                <td style="width:7px; height:12px; font-size:8px;">{{$empleadosegresado->egreso}}</td>
                                                            </tr>
                                                    @endif
                                            @endforeach
                                            <?php
                                                if ($cantidad == 0) {
                                                    # code...
                                                    ?>

                                                    <?php
                                                }else {
                                                    # code...
                                                    ?>
                                                         <tr>
                                                            <th colspan="2" class="text-white text-uppercase bg-info" align="center" style="font-size:10px; text-uppercase; text-align: center; border: medium transparent;">TOTAL EMPLEADOS</th>

                                                            <th class="text-white text-uppercase bg-info" align="center" style="font-size:10px; text-uppercase; text-align: center; border: medium transparent;">
                                                                {{ $cantidad }}
                                                            </th>

                                                        </tr>
                                                    <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    {{-- <table id="tabla6" class="default"  width="100%" border="0">
                                        <thead>
                                            <?php $cantidad = 0;?>
                                            @foreach ($cantidadempleadosegre as $cantidadempleadoegre)
                                                @if ($cantidadempleadoegre->id_ter === $tercerizada->id_ter)
                                                    <?php
                                                        $cantidad = $cantidad + 1;
                                                    ?>

                                                @endif
                                            @endforeach
                                            <?php
                                                if ($cantidad == 0) {
                                                    # code...
                                                    ?>

                                                    <?php
                                                }else {
                                                    # code...
                                                    ?>
                                                        <tr class="a">
                                                            <th style="font-size:9px;">Nombre</th>
                                                            <th style="font-size:9px;">CI</th>
                                                            <th style="font-size:9px;">Ingreso</th>
                                                            <th style="font-size:9px;">Egreso</th>
                                                            <th style="font-size:9px;">Baja bps</th>
                                                        </tr>
                                                    <?php
                                                }
                                            ?>
                                        </thead>
                                        <tbody style="page-break-inside: auto;">
                                            @foreach($empleadosegresados as $empleadosegresado)
                                                @if ($empleadosegresado->id_ter === $tercerizada->id_ter)
                                                    <tr>
                                                        <td style="width:7px; height:12px; font-size:8px;">{{$empleadosegresado->nombre}}</td>
                                                        <td style="width:7px; height:12px; font-size:8px;">{{$empleadosegresado->ci}}</td>
                                                        <td style="width:7px; height:12px; font-size:8px;">{{$empleadosegresado->ingreso}}</td>
                                                        <td style="width:7px; height:12px; font-size:8px;">{{$empleadosegresado->egreso}}</td>
                                                        <td style="width:7px; height:12px; font-size:8px;">
                                                            @if ($empleadosegresado->BAJA  != "OK")
                                                                @if ($empleadosegresado->BAJA  != "Falta")
                                                                    @if ($empleadosegresado->BAJA  != "Faltante")
                                                                        {{$empleadosegresado->BAJA}}
                                                                    @else
                                                                        <img src="{{ ("assets/images/off_check.png") }}"
                                                                        style="height: 10px; width:10px;">
                                                                    @endif
                                                                @else
                                                                    <img src="{{ ("assets/images/off_check.png") }}"
                                                                    style="height: 10px; width:10px;">
                                                                @endif
                                                            @else
                                                                    <img src="{{ ("assets/images/ok_check.png") }}"
                                                                        style="height: 10px; width:10px;">
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                            <?php
                                                if ($cantidad == 0) {
                                                    # code...
                                                    ?>

                                                    <?php
                                                }else {
                                                    # code...
                                                    ?>
                                                         <tr>
                                                            <th class="text-white text-uppercase bg-info" align="center" style="font-size:10px; text-uppercase; text-align: center; border: medium transparent;">TOTAL EMPLEADOS</th>

                                                            <th class="text-white text-uppercase bg-info" align="center" style="font-size:10px; text-uppercase; text-align: center; border: medium transparent;">
                                                                {{ $cantidad }}
                                                            </th>

                                                        </tr>
                                                    <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($tercerizada === end($tercerizadas) )

                    @else
                        <p style="page-break-before: always;"></p>
                    @endif
                @endforeach
            </div>
        </main>
    </body>
</html>
