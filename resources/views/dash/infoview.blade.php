@extends('theme.appdash')
    @section('titulo')
        Ver Informe
    @endsection
    @inject('carbon', 'Carbon\Carbon')
@section('contenido')
<!-- ============================================================== -->
        <!-- Container fluid  -->
        <!-- ============================================================== -->
        <div class="container-fluid">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h2 class="font-bold text-info">@yield("titulo")</h2>
                    <h6 class="font-bold text-info">{{ $nom_cliente }}</h6>
                    @if (session()->has('fechainfo'))
                        <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fechainfo') }}</h6>
                    @else

                    @endif
                </div>
                <div class="col-md-7 align-self-center text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                            <li class="breadcrumb-item active">@yield("titulo")</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->

            <div class="container mt-5">
                <!--INFORMES EXPEDIDOS -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="p-2 text-white card-header text-bold " style="background-color: #008000;">
                            <h4><b>INFORME SOBRE RESULTADOS DE HALLAZGOS </b></h4>
                        </div>
                        <div class="p-2 text-white card-header" style="background-color: #008cc4;">
                            <h6>{{ $nom_cliente }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="p-3 mb-2 text-white card-header" style="background-color: #008cc4;">
                                INFORMES EXPEDIDOS
                            </div>
                        </div>

                        <div class="card-body">
                            <table id="zero_confige" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <td class="text-white text-uppercase" style="background-color: #008000;"><b>FECHA DE EMISIÓN</b></td>
                                        <td class="text-white text-uppercase" style="background-color: #008000;"><b>ARCHIVO</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($permisos as $permiso)
                                        @if ($permiso->permiso == 'PDF')
                                            @foreach($informespdf as $informepdf)
                                            <tr>
                                                <td>{{$informepdf->creacion}}</td>
                                                <td><a href="/storage/pdf/{{$informepdf->nombre_archivo}}.pdf" target="_blank" style='color: black'>{{$informepdf->nombre_archivo}}.pdf</a></td>
                                            </tr>
                                            @endforeach


                                        @endif
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!--RESULTADOS DE LOS PROCEDIMIENTOS ACORDADOS Y SUS HALLAZGOS -->
                <div class="col-md-12">
                    <div class="card">

                        <div class="card-body">
                            <div class="p-3 mb-2 text-white card-header" style="background-color: #008cc4;">
                                 RESULTADOS DE LOS PROCEDIMIENTOS ACORDADOS Y SUS HALLAZGOS
                            </div>
                        </div>
                        <div class="card-header">
                            En los siguientes cuadros se presenta un resumen de cumplimiento de cada empresa subcontratada de acuerdo a lo establecido en las Leyes 18.099 y 18.251, para el mes de análisis y para los dos meses anteriores.
                            En caso de recepción de información una vez emitido el informe del mes, la misma se analiza y se incorpora a los registros de la empresa controlada.
                        </div>
                        <div class="card-body">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th style="background-color: white; border: medium transparent;"></th>
                                        <th style="background-color: white; border: medium transparent;"></th>
                                        <th style="background-color: white; border: medium transparent;"></th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center" colspan="3">
                                            SUMARIO TRIMESTRAL DE CUMPLIMIENTO
                                        </th>
                                    </tr>
                                    <tr>

                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">RAZÓN SOCIAL</th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">RUT</th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">EMPLEADOS CONTROLADOS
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
                                            de {{ $anio }} (*)
                                        </th>

                                        @switch($num_mes_2)
                                            @case('1')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">ENERO  </th>
                                                @break
                                            @case('2')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">FEBRERO  </th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">MARZO  </th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">ABRIL  </th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">MAYO  </th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">JUNIO  </th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">JULIO  </th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">AGOSTO  </th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">SEPTIEMBRE  </th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">OCTUBRE  </th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">NOVIEMBRE  </th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">DICIEMBRE  </th>
                                                @break
                                        @endswitch

                                        @switch($num_mes_1)
                                            @case('1')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">ENERO  </th>
                                            @break
                                            @case('2')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">FEBRERO  </th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">MARZO  </th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">ABRIL  </th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">MAYO  </th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">JUNIO  </th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">JULIO  </th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">AGOSTO  </th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">SEPTIEMBRE  </th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">OCTUBRE  </th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">NOVIEMBRE  </th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center" style="font-size:12px; text-uppercase; text-align: center;">DICIEMBRE  </th>
                                                @break
                                        @endswitch

                                        @switch($mes)
                                            @case('1')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">ENERO</th>
                                                @break
                                            @case('2')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">FEBRERO</th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">MARZO</th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">ABRIL</th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">MAYO</th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">JUNIO</th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">JULIO</th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">AGOSTO</th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">SEPTIEMBRE</th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">OCTUBRE</th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">NOVIEMBRE</th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase" style="background-color: #008000;" align="center">DICIEMBRE</th>
                                                @break
                                        @endswitch

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($estadoempresas as $estadoempresa)
                                        <tr>

                                            <td>
                                                <a href="#{{$estadoempresa->razon}}" style='color: black'>{{$estadoempresa->razon}}</a>
                                            </td>
                                            <td>
                                                {{$estadoempresa->rut}}
                                            </td>
                                            <td align="center">
                                                <?php $cantidad = 0;?>
                                                @foreach ($cantidadempleados as $cantidadempleado)
                                                    @if ($cantidadempleado->id_ter === $estadoempresa->id)
                                                        <?php
                                                            $cantidad = $cantidad + 1;
                                                        ?>

                                                    @endif
                                                @endforeach
                                                {{ $cantidad }}
                                            </td>

                                                @if ( $estadoempresa->hace_2  == 0)
                                                    <td style="background-color: #F7F9F6;"></td>
                                                @elseif ($estadoempresa->hace_2  == 1)
                                                    <td style="background-color: #2CB803;"></td>

                                                @elseif ($estadoempresa->hace_2  == 2)
                                                    <td style="background-color: #FCCA03;"></td>

                                                @elseif ($estadoempresa->hace_2  == 3)
                                                    <td style="background-color: #FB1304;"></td>

                                                @elseif ($estadoempresa->hace_2  == 4)
                                                    <td style="background-color: #BE0D02;"></td>
                                                @elseif ($estadoempresa->hace_2  == 5)
                                                    <td style="background-color: #E5F504;"></td>
                                                @endif

                                                @if ( $estadoempresa->hace_1  == 0)
                                                    <td style="background-color: #F7F9F6;"></td>
                                                @elseif ($estadoempresa->hace_1  == 1)
                                                    <td style="background-color: #2CB803;"></td>
                                                @elseif ($estadoempresa->hace_1  == 2)
                                                    <td style="background-color: #FCCA03;"></td>
                                                @elseif ($estadoempresa->hace_1  == 3)
                                                    <td style="background-color: #FB1304;"></td>
                                                @elseif ($estadoempresa->hace_1  == 4)
                                                    <td style="background-color: #BE0D02;"></td>
                                                @elseif ($estadoempresa->hace_1  == 5)
                                                    <td style="background-color: #E5F504;"></td>

                                                @endif

                                                @if ( $estadoempresa->estado  == 0)
                                                    <td style="background-color: #F7F9F6;"></td>
                                                @elseif ($estadoempresa->estado  == 1)
                                                    <td style="background-color: #2CB803;"></td>
                                                @elseif ($estadoempresa->estado  == 2)
                                                    <td style="background-color: #FCCA03;"></td>
                                                @elseif ($estadoempresa->estado  == 3)
                                                    <td style="background-color: #FB1304;"></td>
                                                @elseif ($estadoempresa->estado  == 4)
                                                    <td style="background-color: #BE0D02;"></td>
                                                @elseif ($estadoempresa->estado  == 5)
                                                    <td style="background-color: #E5F504;"></td>
                                                @endif

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            (*) En el caso de que las empresas no envíen listado de personal afectado al servicio, se indican en esta columna la cantidad de empleados según recibos de haberes enviados.
                        </div>
                    </div>
                </div>
                <!--REFERENCIAS -->
                <div class="col-md-12">
                    <div class="card">
                            <div class="p-3 mb-2 text-white card-header" style="background-color: #008cc4;">
                                REFERENCIAS
                            </div>

                        <div class="card-body">
                            <table>
                                <tr>
                                    <td><div class="estado_4" style='width:30px;height:20px;'></div></td>
                                    <td style="background-color: #BE0D02;" WIDTH="50" HEIGHT="50"></td>
                                    <td  WIDTH="10px"></td>
                                    <td><p>Serán señaladas con este color aquellas empresas que no hayan entregado documentación en el período de análisis.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><div class="estado_4" style='width:30px;height:20px;'></div></td>
                                    <td style="background-color: #FB1304;" WIDTH="50" HEIGHT="50"></td>
                                    <td  WIDTH="10px"></td>
                                    <td><p>Serán señaladas con este color aquellas empresas con faltas graves y/o que hayan reiterado faltas de similar jerarquía en más de dos ocasiones.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><div class="estado_1" style='width:30px;height:20px;'></div></td>
                                    <td style="background-color: #FCCA03;" WIDTH="50" HEIGHT="50"></td>
                                    <td  WIDTH="10px"></td>
                                    <td><p>Serán señaladas con este color aquellas empresas con faltas moderadas y/o que hayan reiterado faltas de similar jerarquía en más de dos ocasiones.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><div class="estado_3" style='width:30px;height:20px;'></div></td>
                                    <td style="background-color: #E5F504;" WIDTH="50" HEIGHT="50"></td>
                                    <td  WIDTH="10px"></td>
                                    <td><p>Serán señaladas con este color aquellas empresas con faltas menores y/o que hayan reiterado faltas de similar jerarquía en más de dos ocasiones.</p>
                                    </td>
                                </tr>
                                    <tr>
                                        <td><div class="estado_1" style='width:30px;height:20px;'></div></td>
                                        <td style="background-color: #2CB803;" WIDTH="50" HEIGHT="50"></td>
                                        <td  WIDTH="10px"></td>
                                        <td><p>Serán señaladas con este color aquellas empresas que hayan presentado toda la información exigida y que esta cumpla con los requisitos previstos.</p>
                                        </td>
                                    </tr>
                                    <tr HEIGHT="10px"></tr>

                                    <tr HEIGHT="10px"></tr>

                            </table>
                        </div>
                    </div>
                </div>
                <!--RESUMEN TERCERIZADAS -->
                <div class="col-md-12">
                    @foreach ($tercerizadas as $tercerizada)
                        <div class="card">
                            <a name="{{ $tercerizada->RAZON }}" id="{{ $tercerizada->RAZON }}"></a>
                            <table style="text-align:center; width:100%;">
                                <tr>
                                    <td width="10%">
                                        @if ( $tercerizada->ESTADO  == 0)
                                            <input type="color" value="#F7F9F6" disabled>
                                            @elseif ($tercerizada->ESTADO  == 1)
                                                <input type="color" value="#2CB803" disabled>
                                            @elseif ($tercerizada->ESTADO  == 2)
                                                <input type="color" value="#FCCA03" disabled>
                                            @elseif ($tercerizada->ESTADO  == 3)
                                                <input type="color" value="#FB1304" disabled>
                                            @elseif ($tercerizada->ESTADO  == 4)
                                                <input type="color" value="#BE0D02" disabled>
                                            @elseif ($tercerizada->ESTADO  == 5)
                                                <input type="color" value="#E5F504" disabled>
                                        @endif
                                    </td>
                                    <td width="90%">
                                        <div class="p-3 mb-2 text-white card-header" style="background-color: #008cc4;">
                                            {{ $tercerizada->RAZON }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            <div class="p-3 mb-2 text-black card-header" style="background-color: #F4F4F9;">
                                <h5><strong>Observaciones:</strong></h5> </br>
                                    @foreach ($permisos as $permiso)
                                        @if ($permiso->permiso == 'OBS')
                                            <p id="preline">
                                                {{ $tercerizada->OBSERVACIONES }}
                                            </p>

                                        @endif
                                    @endforeach
                            </div>
                            <div class="card">
                                <div class="p-3 mb-2 text-white card-header" style="background-color: #008cc4;">
                                    CONTROL DE DOCUMENTOS
                                </div>
                            </div>
                            <div class="card-body">
                                <script>
                                    /****************************************
                                     *       Basic Table                   *
                                     ****************************************/
                                    $(document).ready(function() {
                                        $('#zero_configinfoter{{ $tercerizada->id_ter }}').DataTable({
                                                "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                                                "paging": true,
                                                "searching": true,
                                                "ordering": true,
                                                "info": true,
                                                "autoWidth": false,
                                                "responsive": true,
                                                "bDestroy": true,
                                                language: {
                                                            url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                                                }

                                        });
                                    } );

                                </script>
                                <table id="zero_configinfoter{{ $tercerizada->id_ter }}" class="table table-striped table-bordered">
                                    <thead>
                                        <tr style="background-color: #008000;">

                                            <th class="text-white text-uppercase">Tipo de documentos </th>
                                            <th class="text-white text-uppercase">Observaciones </th>
                                            <th class="text-white text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documentos as $documento)
                                            @if ($documento->id_ter === $tercerizada->id_ter)
                                                <tr>

                                                    <td>{{$documento->tipo_documento}}</td>
                                                    <td align="center">
                                                        @if ($documento->valor != "OK")
                                                            {{$documento->valor}}
                                                        @else
                                                            <i class="far fa-check-circle text-success"></i>
                                                        @endif
                                                    </td>
                                                    <td align="center">
                                                        @foreach ($permisos as $permiso)
                                                            @if ($permiso->permiso == 'DOC')
                                                                @if ($documento->valor != "OK" OR $documento->valor == "")
                                                                    @if ($documento->ARCHIVO == "")

                                                                    @else
                                                                        <a href="/infodocumento/{{$documento->id_ter}}/{{$documento->id}}" target="_blanck"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                                    @endif
                                                                @else
                                                                    <a href="/infodocumento/{{$documento->id_ter}}/{{$documento->id}}" target="_blanck"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                                @endif

                                                            @endif
                                                        @endforeach

                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card">
                                <div class="p-3 mb-2 text-white card-header" style="background-color: #008cc4;">
                                    CONTROL DE PERSONAL AFECTADO AL SERVICIO
                                </div>
                            </div>
                            <div class="card-body">
                                <script>
                                    /****************************************
                                     *       Basic Table                   *
                                     ****************************************/
                                    $(document).ready(function() {
                                        $('#zero_configemplact{{ $tercerizada->id_ter }}').DataTable({
                                                "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                                                "paging": true,
                                                "searching": true,
                                                "ordering": true,
                                                "info": true,
                                                "autoWidth": false,
                                                "responsive": true,
                                                "bDestroy": true,
                                                language: {
                                                            url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                                                }

                                        });
                                    } );

                                </script>
                                <table id="zero_configemplact{{ $tercerizada->id_ter }}" class="table table-striped table-bordered">
                                    <thead>

                                        <tr style="background-color: #008000;">
                                            <th class="text-white text-uppercase">Nombre</th>
                                            <th class="text-white text-uppercase">CI</th>
                                            <th class="text-white text-uppercase">Ingreso</th>
                                            @foreach($listacontroles as $listacontrol)
                                                <th class="text-white text-uppercase">{{ $listacontrol->tipo_control }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($permisos as $permiso)
                                            @if ($permiso->permiso == 'EMP')
                                                @foreach($empleadosactivos as $empleadoactivo)
                                                    @if ($empleadoactivo->id_ter === $tercerizada->id_ter)
                                                        <tr>
                                                            <td>{{$empleadoactivo->nombre}}</td>
                                                            <td>{{$empleadoactivo->ci}}</td>
                                                            <td>{{$empleadoactivo->ingreso}}</td>
                                                            @foreach($listacontroles as $listacontrol)
                                                                <?php $idtipo = $listacontrol->id_tipo_control; ?>
                                                                <td align="center">
                                                                    @if ($empleadoactivo->$idtipo  != "OK")
                                                                        @if ($empleadoactivo->$idtipo  != "Falta")
                                                                            @if($empleadoactivo->$idtipo  != "FALTA")
                                                                                {{$empleadoactivo->$idtipo}}
                                                                            @else
                                                                                <i class="fas fa-times-circle text-danger"></i>
                                                                            @endif
                                                                        @else
                                                                            <i class="fas fa-times-circle text-danger"></i>
                                                                        @endif
                                                                    @else
                                                                        <i class="far fa-check-circle text-success"></i>
                                                                    @endif
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                            <div class="card">
                                <div class="p-3 mb-2 text-white card-header" style="background-color: #008cc4;">
                                    CONTROL SOBRE BAJAS DEL PERSONAL
                                </div>
                            </div>
                            <div class="card-body">
                                <script>
                                    /****************************************
                                     *       Basic Table                   *
                                     ****************************************/
                                    $(document).ready(function() {
                                        $('#zero_configemplegre{{ $tercerizada->id_ter }}').DataTable({
                                                "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                                                "paging": true,
                                                "searching": true,
                                                "ordering": true,
                                                "info": true,
                                                "autoWidth": false,
                                                "responsive": true,
                                                "bDestroy": true,
                                                language: {
                                                            url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                                                }

                                        });
                                    } );

                                </script>
                                <table id="zero_configemplegre{{ $tercerizada->id_ter }}" class="table table-striped table-bordered">
                                    <thead>

                                        <tr style="background-color: #008000;">
                                            <th class="text-white text-uppercase">Nombre</th>
                                            <th class="text-white text-uppercase">CI</th>
                                            <th class="text-white text-uppercase">Ingreso</th>
                                            <th class="text-white text-uppercase">Egreso</th>
                                            <th class="text-white text-uppercase">Baja bps</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($empleadosegresados as $empleadosegresado)
                                            @if ($empleadosegresado->id_ter === $tercerizada->id_ter)
                                                <tr>
                                                    <td>{{$empleadosegresado->nombre}}</td>
                                                    <td>{{$empleadosegresado->ci}}</td>
                                                    <td>{{$empleadosegresado->ingreso}}</td>
                                                    <td>{{$empleadosegresado->egreso}}</td>
                                                    <td>
                                                        @if ($empleadosegresado->BAJA  != "OK")
                                                            @if ($empleadosegresado->BAJA  != "Falta")
                                                                @if ($empleadosegresado->BAJA  != "Faltante")
                                                                    {{$empleadosegresado->BAJA}}
                                                                @else
                                                                    <i class="fas fa-times-circle text-danger"></i>
                                                                @endif
                                                            @else
                                                                <i class="fas fa-times-circle text-danger"></i>
                                                            @endif
                                                        @else
                                                            <i class="far fa-check-circle text-success"></i>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>


@endsection
