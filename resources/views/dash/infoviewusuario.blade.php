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
                    <h5 class="font-bold text-info">{{ $nom_cliente }}</h5>
                    @if (session()->has('fechainfo'))
                        <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fechainfo') }}</h6>
                    @endif
                </div>
                <div class="col-md-7 align-self-center text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                            <li class="breadcrumb-item active">@yield("titulo")</li>
                        </ol>
                        <a href='javascript:history.back()'>
                            <button type="button" class="text-white btn btn-info d-none d-lg-block m-l-15" data-toggle="tooltip" data-placement="top" title="Volver atrás"><i
                                    class="mdi mdi-sync mdi-12px"></i>
                            </button>
                        </a>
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
                                                <form method="POST" action="/periodoinfoview">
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
        @hasPermission('reports.view')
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
                                            <td class="text-white text-uppercase" style="background-color: #008000;"><b>IDENTIFICADOR</b></td>
                                            <td class="text-white text-uppercase" style="background-color: #008000;"><b>ARCHIVO</b></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @hasPermission('reports.view')
                                            @foreach($informespdf as $informepdf)
                                                <tr>
                                                    <td>{{$informepdf->creacion}}</td>
                                                    <td>{{$informepdf->nombre_archivo}}</td>
                                                    @if ($informepdf->nombre !== '')
                                                        <td><a href="/storage/pdf/{{$informepdf->nombre_archivo}}.pdf" target="_blank" style='color: black'>{{$informepdf->nombre}}.pdf</a></td>
                                                    @else
                                                        <td></td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        @endhasPermission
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
                                                    <a href="#{{$estadoempresa->razon}}" style='color: black'> {{$estadoempresa->razon}}</a>
                                                </td>
                                                <td>
                                                    {{$estadoempresa->rut}}
                                                </td>
                                                <td align="center">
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
                                                            <td style="background-color: {{ $categoriahace_2->color }};">{{ $categoriahace_2->estado }}</td>
                                                        @endif
                                                    @endforeach
                                                    @foreach ($categoriashace_1 as $categoriahace_1)
                                                        @if ($estadoempresa->hace_1 == $categoriahace_1->valor)
                                                            <td style="background-color: {{ $categoriahace_1->color }};">{{ $categoriahace_1->estado }}</td>
                                                        @endif
                                                    @endforeach
                                                    @foreach ($categorias as $categoria)
                                                        @if ($estadoempresa->estado == $categoria->valor)
                                                            <td style="background-color: {{ $categoria->color }};">{{ $categoria->estado }}</td>
                                                        @endif
                                                    @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                (*) En el caso de que las empresas no envíen listado de personal afectado al servicio, se indican en esta columna la cantidad de empleados según recibos de haberes enviados.</br>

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
                                    @foreach ($categorias as $categoria)
                                        @if ($categoria->valor == 0)

                                        @else
                                            <tr>
                                                <td><div class="estado_4" style='width:30px;height:20px;'></div></td>
                                                <td style="background-color: {{ $categoria->color }}" WIDTH="50" HEIGHT="50"></td>
                                                <td  WIDTH="10px"></td>
                                                <td><p>{{ $categoria->descrip }}</p>
                                                </td>
                                            </tr>
                                        @endif

                                    @endforeach
                                        <tr HEIGHT="10px"></tr>

                                        <tr HEIGHT="10px"></tr>

                                </table>
                                (*) El detalle de los documentos faltantes y/o incumplimientos en los mismos correspondientes a cada categoría se encuentran detallados en el Anexo I del presente informe.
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

                                            @foreach ($categorias as $categoria)
                                                @if ($tercerizada->ESTADO == $categoria->valor)
                                                <input type="color" value="{{ $categoria->color }}" disabled>
                                                @endif
                                            @endforeach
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
                                                <p id="preline">
                                                    {!! $tercerizada->OBSERVACIONES !!}
                                                </p>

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
                                                    "order": [[0, 'asc']],
                                                    language: {
                                                                url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                                                    }

                                            });
                                        } );

                                    </script>
                                    <table id="zero_configinfoter{{ $tercerizada->id_ter }}" class="table table-striped table-bordered">
                                        <thead>
                                            <tr style="background-color: #008000;">
                                                <th class="ocultar-prioridad">Prioridad</th>
                                                <th class="text-white text-uppercase">Tipo de documentos </th>
                                                <th class="text-white text-uppercase">Estados </th>
                                                <th class="text-white text-uppercase">Observaciones </th>
                                                <th class="text-white text-uppercase">Acciones </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($documentos as $documento)
                                                @foreach ($documentosper as $documentoper)
                                                    @if ($documentoper->id_tipo_doc === $documento->id)
                                                        @if ($documento->id_ter === $tercerizada->id_ter)
                                                            <tr>
                                                                <td class="ocultar-prioridad">{{$documento->prioridad}}</td>
                                                                <td>{{$documento->tipo_documento}}</td>
                                                                <td align="center">
                                                                    @if ($documento->estado == "OK")
                                                                        <i class="far fa-check-circle text-success"></i>
                                                                    @elseif ($documento->estado == "FALTANTE")
                                                                        <i class="fas fa-times-circle text-danger"></i>
                                                                    @else
                                                                        {{$documento->estado}}
                                                                    @endif
                                                                </td>
                                                                <td align="center">
                                                                    {{$documento->valor}}
                                                                </td>
                                                                <td align="center">
                                                                        @if ($documento->valor != "OK" OR $documento->valor == "")
                                                                            @if ($documento->ARCHIVO == "")

                                                                            @else
                                                                                @hasPermission('documents.view')
                                                                                    <a href="/infodocumentoview/{{$documento->id_ter}}/{{$documento->id}}" target="_blanck"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                                                @endhasPermission
                                                                            @endif
                                                                        @else
                                                                            @hasPermission('documents.view')
                                                                                <a href="/infodocumentoview/{{$documento->id_ter}}/{{$documento->id}}" target="_blanck"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                                            @endhasPermission
                                                                        @endif
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endif
                                                @endforeach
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
                                                @foreach($listacontrolees as $listacontrole)
                                                    <th class="text-white text-uppercase">{{ $listacontrole->tipo_control }}</th>
                                                @endforeach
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
                                                                @foreach($listacontrolees as $listacontrole)
                                                                    <?php $idtipo = $listacontrole->id_tipo_control; ?>
                                                                    <td align="center">
                                                                        @if ($empleadosegresado->$idtipo  != "OK")
                                                                            @if ($empleadosegresado->$idtipo  != "Falta")
                                                                                @if($empleadosegresado->$idtipo  != "FALTA")
                                                                                    {{$empleadosegresado->$idtipo}}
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
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endhasPermission
        @endif

@endsection
