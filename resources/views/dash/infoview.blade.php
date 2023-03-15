@extends('theme.appdash')
@section('titulo')
    Ver Informe
@endsection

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
        @if (!session()->has('fechainfo'))
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                 Debe escoger un Período para el Informe
                            </div>
                            <div class="card-body">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">

                                    </div>
                                    <div class="panel-body">


                                    @if (!session()->has('fechainfo'))
                                        <div class="form-group row">
                                            <div class="col-3"></div>
                                            <div class="col-4">
                                                <form method="POST" action="/periodoinfo">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label" for="datepicker">Escoja un Período</label>
                                                        <input autocomplete="off" type="text" class="form-control" name="periodo" id="periodo" required>
                                                    </div>
                                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                                                </form>
                                            </div>
                                        </div>
                                        @if (session()->has('message'))
                                            <div class="text-center alert alert-success">{{ session('message') }}</div>
                                        @endif
                                        @if (session()->has('messaged'))
                                            <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                                        @endif
                                    @else

                                    @endif


                                    </div>

                                </div>

                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="container mt-5">
                <!--INFORMES EXPEDIDOS -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="p-2 text-white card-header bg-success text-bold ">
                            <h4><b>INFORME SOBRE RESULTADOS DE HALLAZGOS </b></h4>
                        </div>
                        <div class="p-2 text-white card-header bg-info ">
                            <h6>{{ $nom_cliente }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="p-3 mb-2 text-white card-header" style="background-color: #160894;">
                                INFORMES EXPEDIDOS
                            </div>
                        </div>

                        <div class="card-body">
                            <table id="zero_confige" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <td class="text-white text-uppercase bg-success"><b>FECHA DE EMISIÓN</b></td>
                                        <td class="text-white text-uppercase bg-success"><b>ARCHIVO</b></td>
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
                            <div class="p-3 mb-2 text-white card-header" style="background-color: #160894;">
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
                                        <th class="text-white text-uppercase bg-success"></th>
                                        <th class="text-white text-uppercase bg-success"></th>
                                        <th class="text-white text-uppercase bg-success"></th>
                                        <th class="text-white text-uppercase bg-success"></th>
                                        <th class="text-white text-uppercase bg-success" align="center" colspan="3">
                                            SUMARIO TRIMESTRAL DE CUMPLIMIENTO
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-white text-uppercase bg-success" align="center">ID</th>
                                        <th class="text-white text-uppercase bg-success" align="center">RAZÓN</th>
                                        <th class="text-white text-uppercase bg-success" align="center">RUT</th>
                                        <th class="text-white text-uppercase bg-success" align="center">Cantidad de empleados afectados al servicio de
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
                                                <th class="text-white text-uppercase bg-success" align="center">ENERO {{ $anio }} </th>
                                                @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center">FEBRERO {{ $anio }} </th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center">MARZO {{ $anio }} </th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center">ABRIL {{ $anio }} </th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center">MAYO {{ $anio }} </th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center">JUNIO {{ $anio }} </th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center">JULIO {{ $anio }} </th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center">AGOSTO {{ $anio }} </th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center">SEPTIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center">OCTUBRE {{ $anio }} </th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center">NOVIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center">DICIEMBRE {{ $anio }} </th>
                                                @break
                                        @endswitch

                                        @switch($num_mes_1)
                                            @case('1')
                                                <th class="text-white text-uppercase bg-success" align="center">ENERO {{ $anio }} </th>
                                            @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center">FEBRERO {{ $anio }} </th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center">MARZO {{ $anio }} </th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center">ABRIL {{ $anio }} </th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center">MAYO {{ $anio }} </th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center">JUNIO {{ $anio }} </th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center">JULIO {{ $anio }} </th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center">AGOSTO {{ $anio }} </th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center">SEPTIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center">OCTUBRE {{ $anio }} </th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center">NOVIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center">DICIEMBRE {{ $anio }} </th>
                                                @break
                                        @endswitch

                                        @switch($mes)
                                            @case('1')
                                                <th class="text-white text-uppercase bg-success" align="center">ENERO {{ $anio }} </th>
                                                @break
                                            @case('2')
                                                <th class="text-white text-uppercase bg-success" align="center">FEBRERO {{ $anio }} </th>
                                                @break
                                            @case('3')
                                                <th class="text-white text-uppercase bg-success" align="center">MARZO {{ $anio }} </th>
                                                @break
                                            @case('4')
                                                <th class="text-white text-uppercase bg-success" align="center">ABRIL {{ $anio }} </th>
                                                @break
                                            @case('5')
                                                <th class="text-white text-uppercase bg-success" align="center">MAYO {{ $anio }} </th>
                                                @break
                                            @case('6')
                                                <th class="text-white text-uppercase bg-success" align="center">JUNIO {{ $anio }} </th>
                                                @break
                                            @case('7')
                                                <th class="text-white text-uppercase bg-success" align="center">JULIO {{ $anio }} </th>
                                                @break
                                            @case('8')
                                                <th class="text-white text-uppercase bg-success" align="center">AGOSTO {{ $anio }} </th>
                                                @break
                                            @case('9')
                                                <th class="text-white text-uppercase bg-success" align="center">SEPTIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('10')
                                                <th class="text-white text-uppercase bg-success" align="center">OCTUBRE {{ $anio }} </th>
                                                @break
                                            @case('11')
                                                <th class="text-white text-uppercase bg-success" align="center">NOVIEMBRE {{ $anio }} </th>
                                                @break
                                            @case('12')
                                                <th class="text-white text-uppercase bg-success" align="center">DICIEMBRE {{ $anio }} </th>
                                                @break
                                        @endswitch

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($estadoempresas as $estadoempresa)
                                        <tr>
                                            <td>
                                                {{$estadoempresa->id}}
                                            </td>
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
                            (*) En el caso de que las empresas no envíen listado de personal afectado al servicio, se indican en esta columna la cantidad de empleados según recibos de haberes enviados.
                        </div>
                    </div>
                </div>
                <!--REFERENCIAS -->
                <div class="col-md-12">
                    <div class="card">
                            <div class="p-3 mb-2 text-white card-header" style="background-color: #160894;">
                                REFERENCIAS
                            </div>

                        <div class="card-body">
                            <table>
                                <tr>
                                    <td><div class="estado_4" style='width:30px;height:20px;'></div></td>
                                    <td style="background-color: #BE0D02;" WIDTH="50" HEIGHT="50"></td>
                                    <td  WIDTH="10px"></td>
                                    <td><p>Serán señaladas las empresas que no hayan entregado documentación en el período de análisis.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><div class="estado_4" style='width:30px;height:20px;'></div></td>
                                    <td style="background-color: #FB1304;" WIDTH="50" HEIGHT="50"></td>
                                    <td  WIDTH="10px"></td>
                                    <td><p>Serán señaladas con este color aquellas empresas con faltas graves y/o que hayan reiterado faltas graves en más de dos ocasiones.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><div class="estado_3" style='width:30px;height:20px;'></div></td>
                                    <td style="background-color: #F5FC03;" WIDTH="50" HEIGHT="50"></td>
                                    <td  WIDTH="10px"></td>
                                    <td><p>Serán señaladas con este color aquellas empresas que hayan reiterado faltas menores o hayan incurrido en faltas consideradas graves.</p>
                                    </td>
                                </tr>
                                    <tr>
                                        <td><div class="estado_1" style='width:30px;height:20px;'></div></td>
                                        <td style="background-color: #2CB803;" WIDTH="50" HEIGHT="50"></td>
                                        <td  WIDTH="10px"></td>
                                        <td><p>Serán señaladas con este color aquellas empresas que hayan presentado toda la información exigida y que esta cumpla mayormente (faltas menores) con los requisitos previstos. </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><div class="estado_1" style='width:30px;height:20px;'></div></td>
                                        <td style="background-color: #059E2C;" WIDTH="50" HEIGHT="50"></td>
                                        <td  WIDTH="10px"></td>
                                        <td><p>Serán señaladas con este color aquellas empresas que hayan presentado toda la información exigida y que esta cumpla con los requisitos previstos. </p>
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

                            <table style="text-align:center; width:100%;">
                                <tr>
                                    <td width="10%">
                                        @if ( $tercerizada->ESTADO  == 0)
                                            @elseif ($tercerizada->ESTADO  == 1)
                                                <input type="color" value="#2CB803" disabled>
                                            @elseif ($tercerizada->ESTADO  == 2)
                                                <input type="color" value="#F5FC03" disabled>
                                            @elseif ($tercerizada->ESTADO  == 3)
                                                <input type="color" value="#FB1304" disabled>
                                            @elseif ($tercerizada->ESTADO  == 4)
                                                <input type="color" value="#BE0D02" disabled>
                                            @elseif ($tercerizada->ESTADO  == 5)
                                                <input type="color" value="#4FF309" disabled>
                                        @endif
                                    </td>
                                    <td width="90%">
                                        <div class="p-3 mb-2 text-white card-header" style="background-color: #160894;">
                                            {{ $tercerizada->NOMBRE }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            <div class="p-3 mb-2 text-black card-header" style="background-color: #F4F4F9;">
                                <h5><strong>Observaciones:</strong></h5> </br>
                                    @foreach ($permisos as $permiso)
                                        @if ($permiso->permiso == 'OBS')
                                            <p align="justify"><small>{{ $tercerizada->OBSERVACIONES }}</small></p>
                                        @endif
                                    @endforeach
                            </div>
                            <div class="card">
                                <div class="p-3 mb-2 text-white card-header" style="background-color: #958AFB;">
                                    CONTROL DE DOCUMENTOS
                                </div>
                            </div>
                            <div class="card-body">
                                <script>
                                    /****************************************
                                     *       Basic Table                   *
                                     ****************************************/
                                    $(document).ready(function() {
                                        $('#zero_configinfo{{ $tercerizada->id_ter }}').DataTable({
                                                "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                                                "paging": true,
                                                "searching": true,
                                                "ordering": true,
                                                "info": true,
                                                "autoWidth": false,
                                                "responsive": true,
                                                dom: 'Bfrtip',
                                                buttons: [
                                                    'copy', 'csv', 'excel', 'pdf'
                                                ],
                                                language: {
                                                            url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                                                }

                                        });
                                    } );

                                </script>
                                <table id="zero_configinfo{{ $tercerizada->id_ter }}" class="table table-striped table-bordered">
                                    <thead>
                                        <tr style="background-color: #059E2C;">
                                            <th class="text-white text-uppercase">ID </th>
                                            <th class="text-white text-uppercase">Tipo de documentos </th>
                                            <th class="text-white text-uppercase">Observaciones </th>
                                            <th class="text-white text-uppercase">Acciones </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documentos as $documento)
                                            @if ($documento->id_ter === $tercerizada->id_ter)
                                                <tr>
                                                    <td>{{$documento->id}}</td>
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
                                                                <a href="/infodocumento/{{$documento->id_ter}}/{{$documento->id}}" target="_blanck"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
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
                                <div class="p-3 mb-2 text-white card-header" style="background-color: #958AFB;">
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
                                                "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                                                "paging": true,
                                                "searching": true,
                                                "ordering": true,
                                                "info": true,
                                                "autoWidth": false,
                                                "responsive": true,
                                                dom: 'Bfrtip',
                                                buttons: [
                                                    'copy', 'csv', 'excel', 'pdf'
                                                ],
                                                language: {
                                                            url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                                                }

                                        });
                                    } );

                                </script>
                                <table id="zero_configemplact{{ $tercerizada->id_ter }}" class="table table-striped table-bordered">
                                    <thead>

                                        <tr style="background-color: #059E2C;">
                                            <th class="text-white text-uppercase">Nombre</th>
                                            <th class="text-white text-uppercase">CI</th>
                                            <th class="text-white text-uppercase">Ingreso</th>
                                            <th class="text-white text-uppercase">Grupo/subgrupo</th>
                                            <th class="text-white text-uppercase">Datos en planilla mtss completos</th>
                                            <th class="text-white text-uppercase">Incluido en planilla de control de trabajo </th>
                                            <th class="text-white text-uppercase">Consistencia entre recibos de haberes y nómina </th>
                                            <th class="text-white text-uppercase">Control datos de empresa/ empleados en recibo de haberes </th>
                                            <th class="text-white text-uppercase">Cumple laudo </th>
                                            <th class="text-white text-uppercase">Recibo de haberes salariales firmado </th>
                                            <th class="text-white text-uppercase">Categoría/cargo </th>
                                            <th class="text-white text-uppercase">C.salud </th>
                                            <th class="text-white text-uppercase">C.identidad </th>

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
                                                            <td align="center">
                                                                @if ($empleadoactivo->Grupo != "OK")
                                                                    {{$empleadoactivo->Grupo}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->Datos != "OK")
                                                                    {{$empleadoactivo->Datos}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->Incluido != "OK")
                                                                    {{$empleadoactivo->Incluido}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->Consistencia != "OK")
                                                                    {{$empleadoactivo->Consistencia}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->Control != "OK")
                                                                    {{$empleadoactivo->Control}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->CumpleLaudo != "OK")
                                                                    {{$empleadoactivo->CumpleLaudo}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->Recibo != "OK")
                                                                    {{$empleadoactivo->Recibo}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->Categoría != "OK")
                                                                    {{$empleadoactivo->Categoría}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->Csalud != "OK")
                                                                    {{$empleadoactivo->Csalud}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                            <td align="center">
                                                                @if ($empleadoactivo->Cidentidad != "OK")
                                                                    {{$empleadoactivo->Cidentidad}}
                                                                @else
                                                                    <i class="far fa-check-circle text-success"></i>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                            <div class="card">
                                <div class="p-3 mb-2 text-white card-header" style="background-color: #958AFB;">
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
                                                dom: 'Bfrtip',
                                                buttons: [
                                                    'copy', 'csv', 'excel', 'pdf'
                                                ],
                                                language: {
                                                            url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                                                }

                                        });
                                    } );

                                </script>
                                <table id="zero_configemplegre{{ $tercerizada->id_ter }}" class="table table-striped table-bordered">
                                    <thead>

                                        <tr style="background-color: #059E2C;">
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
                                                    <td>{{$empleadosegresado->BAJA}}</td>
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
        @endif

@endsection
