@extends('theme.appdashblank')
    @section('titulo')
      Fecha de Vencimiento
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
                    <h2 class="font-bold text-info">@yield("titulo") </h2>
                    <h6 class="font-bold text-info">{{ $nom_ter }} - {{ $nom_cliente }}</h6>
                    <h6 class="text-info">{{ $tipo }}</h6>
                    @if (session()->has('fechadocum'))
                        <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fechadocum') }}</h6>
                    @else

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
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                        </div>
                        <div class="card-header">
                            <strong>Listado de Empelados con fechas de vencimiento de {{ $tipo }}.</strong>
                        </div>
                        <div class="card-body">
                            @if (session()->has('messagecont'))
                                <div class="text-center alert alert-success">{{ session('messagecont') }}</div>
                            @endif
                            @if (session()->has('messagedcont'))
                                <div class="text-center alert alert-danger">{{ session('messagedcont') }}</div>
                            @endif
                            <form class="form-horizontal" name="empconting" method="POST" action="/storeformvencim">
                                @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                @endforeach
                                    {!! csrf_field() !!}
                                    <input type="hidden" id="id_cli" name="id_cli" value="{{ $id_cli }}">
                                    <input type="hidden" id="id_ter" name="id_ter" value="{{ $id_ter }}">
                                    <input type="hidden" id="tipo" name="tipo" value="{{ $tipo }}">
                                    <input type="hidden" id="id_tipo" name="id_tipo" value="{{ $id_tipo }}">
                                    <div class="card-body">
                                        <table id="zero_confige" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase">Nombre y Apellidos </th>
                                                    <th class="text-uppercase">Fecha Vencimiento {{ $tipo }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($empleados as $empleado)
                                                    <tr>
                                                        <td>{{$empleado->nombre}} {{$empleado->apellido}}</td>
                                                        <td>
                                                            @if ($id_tipo == 229)
                                                                <input type="hidden" class="form-control" id="id_empl[]" name="id_empl[]" value="{{ $empleado->id_empl }}">
                                                                @if ($empleado->fecha_altabps == null)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-warning">FALTA</span>
                                                                @elseif ($empleado->fecha_altabps > $fechadocum)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]" >
                                                                    <span class="label label-success">VIGENTE</span> {{ \Carbon\Carbon::parse($empleado->fecha_altabps)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @else
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]" >
                                                                    <span class="label label-danger">VENCIDO</span> {{ \Carbon\Carbon::parse($empleado->fecha_altabps)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @endif
                                                            @endif
                                                            @if ($id_tipo == 232)
                                                                <input type="hidden" class="form-control" id="id_empl[]" name="id_empl[]" value="{{ $empleado->id_empl }}">
                                                                @if ($empleado->fecha_csalud == null)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-warning">FALTA</span>
                                                                @elseif ($empleado->fecha_csalud > $fechadocum)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]" >
                                                                    <span class="label label-success">VIGENTE</span> {{ \Carbon\Carbon::parse($empleado->fecha_csalud)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @else
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]" >
                                                                    <span class="label label-danger">VENCIDO</span> {{ \Carbon\Carbon::parse($empleado->fecha_csalud)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @endif
                                                            @endif
                                                            @if ($id_tipo == 233)
                                                                <input type="hidden" class="form-control" id="id_empl[]" name="id_empl[]" value="{{ $empleado->id_empl }}">
                                                                @if ($empleado->fecha_didentidad == null)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-warning">FALTA</span>
                                                                @elseif ($empleado->fecha_didentidad > $fechadocum)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-success">VIGENTE</span> {{ \Carbon\Carbon::parse($empleado->fecha_didentidad)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @else
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-danger">VENCIDO</span> {{ \Carbon\Carbon::parse($empleado->fecha_didentidad)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @endif
                                                            @endif
                                                            @if ($id_tipo == 236)
                                                            <input type="hidden" class="form-control" id="id_empl[]" name="id_empl[]" value="{{ $empleado->id_empl }}">
                                                                @if ($empleado->fecha_cbconducta == null)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-warning">FALTA</span>
                                                                @elseif ($empleado->fecha_cbconducta > $fechadocum)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-success">VIGENTE</span> {{ \Carbon\Carbon::parse($empleado->fecha_cbconducta)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @else
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-danger">VENCIDO</span> {{ \Carbon\Carbon::parse($empleado->fecha_cbconducta)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @endif
                                                            @endif
                                                            @if ($id_tipo == 245)
                                                                <input type="hidden" class="form-control" id="id_empl[]" name="id_empl[]" value="{{ $empleado->id_empl }}">
                                                                @if ($empleado->fecha_lconducir == null)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-warning">FALTA</span>
                                                                @elseif ($empleado->fecha_lconducir > $fechadocum)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-success">VIGENTE</span> {{ \Carbon\Carbon::parse($empleado->fecha_lconducir)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @else
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-danger">VENCIDO</span> {{ \Carbon\Carbon::parse($empleado->fecha_lconducir)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @endif
                                                            @endif
                                                            @if ($id_tipo == 246)
                                                                <input type="hidden" class="form-control" id="id_empl[]" name="id_empl[]" value="{{ $empleado->id_empl }}">
                                                                @if ($empleado->fecha_dparentesco == null)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-warning">FALTA</span>
                                                                @elseif ($empleado->fecha_dparentesco > $fechadocum)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-success">VIGENTE</span> {{ \Carbon\Carbon::parse($empleado->fecha_dparentesco)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @else
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-danger">VENCIDO</span> {{ \Carbon\Carbon::parse($empleado->fecha_dparentesco)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @endif
                                                            @endif
                                                            @if ($id_tipo == 247)
                                                                <input type="hidden" class="form-control" id="id_empl[]" name="id_empl[]" value="{{ $empleado->id_empl }}">
                                                                @if ($empleado->fecha_cmanipulacion == null)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-warning">FALTA</span>
                                                                @elseif ($empleado->fecha_cmanipulacion > $fechadocum)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-success">VIGENTE</span> {{ \Carbon\Carbon::parse($empleado->fecha_cmanipulacion)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @else
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-danger">VENCIDO</span> {{ \Carbon\Carbon::parse($empleado->fecha_cmanipulacion)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @endif
                                                            @endif
                                                            @if ($id_tipo == 248)
                                                                <input type="hidden" class="form-control" id="id_empl[]" name="id_empl[]" value="{{ $empleado->id_empl }}">
                                                                @if ($empleado->fecha_fingreso == null)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-warning">FALTA</span>
                                                                @elseif ($empleado->fecha_fingreso > $fechadocum)
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-success">VIGENTE</span> {{ \Carbon\Carbon::parse($empleado->fecha_fingreso)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @else
                                                                    <input autocomplete="off" type="date" class="form-control" name="fecha[]" id="fecha[]">
                                                                    <span class="label label-danger">VENCIDO</span> {{ \Carbon\Carbon::parse($empleado->fecha_fingreso)->format('d-m-Y')}}
                                                                    <label for="estado" >Eliminar Fecha:</label> <input type="checkbox" name="estado[]" id="estado[]" value="{{ $empleado->id_empl }}"/>
                                                                @endif
                                                            @endif
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <div class="mb-3">
                                            <button onclick="guardar()"  class="text-white btn btn-success">GUARDAR</button>
                                        </div>
                                    </div>
                            </form>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <strong class="font-bold">Listado de Totales.</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="row page-titles">
                                            <div class="col-md-5 align-self-center">
                                                <h6 class="font-bold">FALTANTE = {{$datafalta}}</h6>
                                                <h6 class="font-bold">VENCIDOS = {{$datavencido}}</h6>
                                                <h6 class="font-bold">VIGENTES = {{$datavigente}}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
<script>
    function guardar() {

        //obtengo mi formulario por ID
        form = document.getElementById('empconting');
        form.submit();
    }
</script>
